<?php
/**
 * Branches (multi-school) module.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_Branches.
 *
 * Handles CRUD operations for school branches/institutes.
 */
class Make_School_Branches {

	/**
	 * Singleton.
	 *
	 * @var Make_School_Branches|null
	 */
	private static $instance = null;

	/**
	 * Returns singleton.
	 *
	 * @return Make_School_Branches
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Hook setup.
	 */
	private function __construct() {
		add_action( 'admin_post_make_school_save_branch', array( $this, 'handle_save' ) );
		add_action( 'admin_post_make_school_delete_branch', array( $this, 'handle_delete' ) );
	}

	/**
	 * Permissions guard for branch routes.
	 *
	 * @return void
	 */
	private function guard() {
		if ( ! current_user_can( 'make_school_manage_branch' ) && ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to manage branches.', 'make-school' ) );
		}
	}

	/**
	 * Handles the create/update form submit.
	 *
	 * @return void
	 */
	public function handle_save() {
		$this->guard();
		check_admin_referer( 'make_school_save_branch' );

		global $wpdb;
		$table = Make_School_DB::table( 'branches' );

		$id      = isset( $_POST['id'] ) ? (int) $_POST['id'] : 0;
		$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$code    = isset( $_POST['code'] ) ? sanitize_text_field( wp_unslash( $_POST['code'] ) ) : '';
		$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
		$address = isset( $_POST['address'] ) ? sanitize_textarea_field( wp_unslash( $_POST['address'] ) ) : '';
		$logo    = isset( $_POST['logo_url'] ) ? esc_url_raw( wp_unslash( $_POST['logo_url'] ) ) : '';
		$status  = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : 'active';

		if ( '' === $name ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-branches', 'message' => 'invalid' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		$now  = current_time( 'mysql' );
		$data = array(
			'name'       => $name,
			'code'       => $code,
			'email'      => $email,
			'phone'      => $phone,
			'address'    => $address,
			'logo_url'   => $logo,
			'status'     => in_array( $status, array( 'active', 'inactive' ), true ) ? $status : 'active',
			'updated_at' => $now,
		);
		$fmt  = array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' );

		if ( $id > 0 ) {
			$wpdb->update( $table, $data, array( 'id' => $id ), $fmt, array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$msg = 'updated';
		} else {
			$data['created_at'] = $now;
			$fmt[]              = '%s';
			$wpdb->insert( $table, $data, $fmt ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$msg = 'created';
		}

		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-branches', 'message' => $msg ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Handles delete request.
	 *
	 * @return void
	 */
	public function handle_delete() {
		$this->guard();
		$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
		check_admin_referer( 'make_school_delete_branch_' . $id );

		global $wpdb;
		$table = Make_School_DB::table( 'branches' );
		$wpdb->delete( $table, array( 'id' => $id ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-branches', 'message' => 'deleted' ), admin_url( 'admin.php' ) ) );
		exit;
	}
}
