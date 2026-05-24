<?php
/**
 * Academic sessions module.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_Sessions.
 *
 * CRUD for academic sessions and switching the current session.
 */
class Make_School_Sessions {

	/**
	 * Singleton.
	 *
	 * @var Make_School_Sessions|null
	 */
	private static $instance = null;

	/**
	 * Returns singleton.
	 *
	 * @return Make_School_Sessions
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
		add_action( 'admin_post_make_school_save_session', array( $this, 'handle_save' ) );
		add_action( 'admin_post_make_school_delete_session', array( $this, 'handle_delete' ) );
		add_action( 'admin_post_make_school_set_current_session', array( $this, 'handle_set_current' ) );
	}

	/**
	 * Capability check.
	 *
	 * @return void
	 */
	private function guard() {
		if ( ! current_user_can( 'make_school_manage' ) && ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission.', 'make-school' ) );
		}
	}

	/**
	 * Save / update.
	 *
	 * @return void
	 */
	public function handle_save() {
		$this->guard();
		check_admin_referer( 'make_school_save_session' );

		global $wpdb;
		$table = Make_School_DB::table( 'sessions' );

		$id         = isset( $_POST['id'] ) ? (int) $_POST['id'] : 0;
		$branch_id  = isset( $_POST['branch_id'] ) ? (int) $_POST['branch_id'] : 0;
		$name       = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$start_date = isset( $_POST['start_date'] ) ? sanitize_text_field( wp_unslash( $_POST['start_date'] ) ) : '';
		$end_date   = isset( $_POST['end_date'] ) ? sanitize_text_field( wp_unslash( $_POST['end_date'] ) ) : '';
		$is_current = isset( $_POST['is_current'] ) ? 1 : 0;

		if ( '' === $name || '' === $start_date || '' === $end_date ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-sessions', 'message' => 'invalid' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		$data = array(
			'branch_id'  => $branch_id,
			'name'       => $name,
			'start_date' => $start_date,
			'end_date'   => $end_date,
			'is_current' => $is_current,
		);
		$fmt  = array( '%d', '%s', '%s', '%s', '%d' );

		if ( $is_current ) {
			$wpdb->query( "UPDATE {$table} SET is_current = 0" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		}

		if ( $id > 0 ) {
			$wpdb->update( $table, $data, array( 'id' => $id ), $fmt, array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$msg = 'updated';
		} else {
			$data['created_at'] = current_time( 'mysql' );
			$fmt[]              = '%s';
			$wpdb->insert( $table, $data, $fmt ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$msg = 'created';
		}

		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-sessions', 'message' => $msg ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Set current.
	 *
	 * @return void
	 */
	public function handle_set_current() {
		$this->guard();
		$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
		check_admin_referer( 'make_school_set_current_session_' . $id );

		global $wpdb;
		$table = Make_School_DB::table( 'sessions' );
		$wpdb->query( "UPDATE {$table} SET is_current = 0" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$wpdb->update( $table, array( 'is_current' => 1 ), array( 'id' => $id ), array( '%d' ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-sessions', 'message' => 'switched' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Delete.
	 *
	 * @return void
	 */
	public function handle_delete() {
		$this->guard();
		$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
		check_admin_referer( 'make_school_delete_session_' . $id );

		global $wpdb;
		$table = Make_School_DB::table( 'sessions' );
		$wpdb->delete( $table, array( 'id' => $id ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-sessions', 'message' => 'deleted' ), admin_url( 'admin.php' ) ) );
		exit;
	}
}
