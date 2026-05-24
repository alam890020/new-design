<?php
/**
 * Custom login & redirection module.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_Login.
 *
 * Handles the [make_school_login_form] submit, role-based redirects,
 * and blocking front-end roles from /wp-admin/.
 */
class Make_School_Login {

	/**
	 * Singleton.
	 *
	 * @var Make_School_Login|null
	 */
	private static $instance = null;

	/**
	 * Get singleton.
	 *
	 * @return Make_School_Login
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Hooks.
	 */
	private function __construct() {
		add_action( 'admin_post_nopriv_make_school_login', array( $this, 'handle_login' ) );
		add_action( 'admin_post_make_school_login', array( $this, 'handle_login' ) );
		add_filter( 'login_redirect', array( $this, 'login_redirect' ), 10, 3 );
		add_action( 'admin_init', array( $this, 'block_wp_admin' ) );
		add_action( 'wp_login', array( $this, 'after_wp_login_redirect' ), 10, 2 );
	}

	/**
	 * Handle the front-end login form post.
	 *
	 * @return void
	 */
	public function handle_login() {
		if ( ! isset( $_POST['make_school_login_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['make_school_login_nonce'] ) ), 'make_school_login' ) ) {
			wp_die( esc_html__( 'Security check failed.', 'make-school' ) );
		}

		$username = isset( $_POST['log'] ) ? sanitize_text_field( wp_unslash( $_POST['log'] ) ) : '';
		$password = isset( $_POST['pwd'] ) ? (string) wp_unslash( $_POST['pwd'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$remember = isset( $_POST['rememberme'] );

		$user = wp_signon(
			array(
				'user_login'    => $username,
				'user_password' => $password,
				'remember'      => $remember,
			),
			is_ssl()
		);

		$login_url = Make_School_Helper::get_page_url( 'make_school_login_page_id' );

		if ( is_wp_error( $user ) ) {
			$msg = $user->get_error_message();
			wp_safe_redirect( add_query_arg( array( 'ms_login' => 'error', 'msg' => rawurlencode( wp_strip_all_tags( $msg ) ) ), $login_url ) );
			exit;
		}

		wp_set_current_user( $user->ID );
		wp_safe_redirect( $this->dashboard_for_user( $user ) );
		exit;
	}

	/**
	 * Filter wp default login_redirect to push roles to their dashboard.
	 *
	 * @param string           $redirect_to       Default redirect URL.
	 * @param string           $requested_redirect Requested redirect URL.
	 * @param WP_User|WP_Error $user              Logged-in user.
	 * @return string
	 */
	public function login_redirect( $redirect_to, $requested_redirect, $user ) {
		if ( $user instanceof WP_User && ! is_wp_error( $user ) ) {
			return $this->dashboard_for_user( $user );
		}
		return $redirect_to;
	}

	/**
	 * Belt-and-braces post-login redirect (covers wp-login.php path).
	 *
	 * @param string  $user_login Login.
	 * @param WP_User $user       User.
	 * @return void
	 */
	public function after_wp_login_redirect( $user_login, $user ) {
		if ( ! $user instanceof WP_User ) {
			return;
		}
		// Only redirect for our front-end-only roles to ensure they don't slip into wp-admin.
		if ( array_intersect( Make_School_Roles::frontend_only_roles(), (array) $user->roles ) ) {
			wp_safe_redirect( $this->dashboard_for_user( $user ) );
			exit;
		}
	}

	/**
	 * Resolve the proper dashboard URL for a user based on role.
	 *
	 * @param WP_User $user User.
	 * @return string
	 */
	public function dashboard_for_user( $user ) {
		$roles = (array) $user->roles;

		if ( in_array( Make_School_Roles::ROLE_ADMIN, $roles, true ) || in_array( 'administrator', $roles, true ) ) {
			return admin_url( 'admin.php?page=make-school' );
		}
		if ( in_array( Make_School_Roles::ROLE_TEACHER, $roles, true ) ) {
			return Make_School_Helper::get_page_url( 'make_school_teacher_dashboard_page_id' );
		}
		if ( in_array( Make_School_Roles::ROLE_STUDENT, $roles, true ) ) {
			return Make_School_Helper::get_page_url( 'make_school_student_dashboard_page_id' );
		}
		if ( in_array( Make_School_Roles::ROLE_PARENT, $roles, true ) ) {
			return Make_School_Helper::get_page_url( 'make_school_parent_dashboard_page_id' );
		}
		return home_url( '/' );
	}

	/**
	 * Block frontend roles from /wp-admin/ pages.
	 *
	 * @return void
	 */
	public function block_wp_admin() {
		if ( ! is_user_logged_in() ) {
			return;
		}
		// Allow AJAX through (frontend code may post to admin-ajax.php).
		if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) {
			return;
		}

		$user = wp_get_current_user();
		if ( ! array_intersect( Make_School_Roles::frontend_only_roles(), (array) $user->roles ) ) {
			return; // Admin/editor users can use wp-admin.
		}

		wp_safe_redirect( $this->dashboard_for_user( $user ) );
		exit;
	}
}
