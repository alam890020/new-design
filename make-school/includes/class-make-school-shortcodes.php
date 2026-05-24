<?php
/**
 * Frontend shortcodes.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_Shortcodes.
 *
 * Registers all front-end shortcodes that render forms / dashboards.
 */
class Make_School_Shortcodes {

	/**
	 * Singleton.
	 *
	 * @var Make_School_Shortcodes|null
	 */
	private static $instance = null;

	/**
	 * Singleton.
	 *
	 * @return Make_School_Shortcodes
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Register shortcodes.
	 */
	private function __construct() {
		add_shortcode( 'make_school_login_form',         array( $this, 'render_login' ) );
		add_shortcode( 'make_school_admission_form',     array( $this, 'render_admission' ) );
		add_shortcode( 'make_school_student_dashboard',  array( $this, 'render_student_dashboard' ) );
		add_shortcode( 'make_school_teacher_dashboard',  array( $this, 'render_teacher_dashboard' ) );
		add_shortcode( 'make_school_parent_dashboard',   array( $this, 'render_parent_dashboard' ) );
	}

	/**
	 * Render a view file with extracted args, returning string.
	 *
	 * @param string $view View basename in public/views/.
	 * @param array  $args Args.
	 * @return string
	 */
	private function view( $view, $args = array() ) {
		$file = MAKE_SCHOOL_PLUGIN_DIR . 'public/views/' . $view . '.php';
		if ( ! file_exists( $file ) ) {
			return '';
		}
		ob_start();
		// phpcs:ignore WordPress.PHP.DontExtract.extract_extract
		extract( $args, EXTR_SKIP );
		include $file;
		return (string) ob_get_clean();
	}

	/**
	 * [make_school_login_form]
	 *
	 * @return string
	 */
	public function render_login() {
		if ( is_user_logged_in() ) {
			$login = Make_School_Login::instance();
			$url   = $login->dashboard_for_user( wp_get_current_user() );
			return '<div class="ms-card"><p>' . esc_html__( 'You are already logged in.', 'make-school' ) . '</p>'
				. '<p><a class="ms-btn ms-btn-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Go to Dashboard', 'make-school' ) . '</a> '
				. '<a class="ms-btn" href="' . esc_url( wp_logout_url( get_permalink() ) ) . '">' . esc_html__( 'Logout', 'make-school' ) . '</a></p></div>';
		}
		return $this->view( 'login-form' );
	}

	/**
	 * [make_school_admission_form]
	 *
	 * @return string
	 */
	public function render_admission() {
		return $this->view(
			'admission-form',
			array(
				'classes'  => Make_School_Helper::get_classes(),
				'branches' => Make_School_Helper::get_branches(),
			)
		);
	}

	/**
	 * Student dashboard.
	 *
	 * @return string
	 */
	public function render_student_dashboard() {
		if ( ! is_user_logged_in() ) {
			return $this->login_required_box();
		}
		if ( ! Make_School_Helper::user_has_role( array( Make_School_Roles::ROLE_STUDENT ) ) && ! current_user_can( 'manage_options' ) ) {
			return $this->access_denied_box();
		}
		$student = Make_School_Helper::get_student_by_user( get_current_user_id() );
		return $this->view( 'student-dashboard', array( 'student' => $student ) );
	}

	/**
	 * Teacher dashboard.
	 *
	 * @return string
	 */
	public function render_teacher_dashboard() {
		if ( ! is_user_logged_in() ) {
			return $this->login_required_box();
		}
		if ( ! Make_School_Helper::user_has_role( array( Make_School_Roles::ROLE_TEACHER ) ) && ! current_user_can( 'manage_options' ) ) {
			return $this->access_denied_box();
		}
		return $this->view(
			'teacher-dashboard',
			array(
				'classes' => Make_School_Helper::get_classes(),
			)
		);
	}

	/**
	 * Parent dashboard.
	 *
	 * @return string
	 */
	public function render_parent_dashboard() {
		if ( ! is_user_logged_in() ) {
			return $this->login_required_box();
		}
		if ( ! Make_School_Helper::user_has_role( array( Make_School_Roles::ROLE_PARENT ) ) && ! current_user_can( 'manage_options' ) ) {
			return $this->access_denied_box();
		}
		$students = Make_School_Helper::get_students_by_parent( get_current_user_id() );
		return $this->view( 'parent-dashboard', array( 'students' => $students ) );
	}

	/**
	 * Helper notice.
	 *
	 * @return string
	 */
	private function login_required_box() {
		$url = Make_School_Helper::get_page_url( 'make_school_login_page_id' );
		return '<div class="ms-card"><p>' . esc_html__( 'Please log in to access this page.', 'make-school' ) . '</p>'
			. '<p><a class="ms-btn ms-btn-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Go to Login', 'make-school' ) . '</a></p></div>';
	}

	/**
	 * Helper notice.
	 *
	 * @return string
	 */
	private function access_denied_box() {
		return '<div class="ms-card ms-notice ms-notice-error"><p>' . esc_html__( 'You do not have access to this dashboard.', 'make-school' ) . '</p></div>';
	}
}
