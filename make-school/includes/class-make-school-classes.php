<?php
/**
 * Classes & sections module.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_Classes.
 *
 * Handles classes, sections, and the JSON-encoded subjects list per section.
 */
class Make_School_Classes {

	/**
	 * Singleton.
	 *
	 * @var Make_School_Classes|null
	 */
	private static $instance = null;

	/**
	 * Get singleton.
	 *
	 * @return Make_School_Classes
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
		add_action( 'admin_post_make_school_save_class', array( $this, 'handle_save_class' ) );
		add_action( 'admin_post_make_school_delete_class', array( $this, 'handle_delete_class' ) );
		add_action( 'admin_post_make_school_save_section', array( $this, 'handle_save_section' ) );
		add_action( 'admin_post_make_school_delete_section', array( $this, 'handle_delete_section' ) );
		add_action( 'wp_ajax_make_school_get_sections', array( $this, 'ajax_get_sections' ) );
	}

	/**
	 * Cap guard.
	 *
	 * @return void
	 */
	private function guard() {
		if ( ! current_user_can( 'make_school_manage' ) && ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission.', 'make-school' ) );
		}
	}

	/**
	 * Save class.
	 *
	 * @return void
	 */
	public function handle_save_class() {
		$this->guard();
		check_admin_referer( 'make_school_save_class' );
		global $wpdb;
		$table = Make_School_DB::table( 'classes' );

		$id        = isset( $_POST['id'] ) ? (int) $_POST['id'] : 0;
		$branch_id = isset( $_POST['branch_id'] ) ? (int) $_POST['branch_id'] : 0;
		$name      = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';

		if ( '' === $name ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-classes', 'message' => 'invalid' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		if ( $id > 0 ) {
			$wpdb->update( $table, array( 'branch_id' => $branch_id, 'name' => $name ), array( 'id' => $id ), array( '%d', '%s' ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$msg = 'updated';
		} else {
			$wpdb->insert( $table, array( 'branch_id' => $branch_id, 'name' => $name, 'created_at' => current_time( 'mysql' ) ), array( '%d', '%s', '%s' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$msg = 'created';
		}
		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-classes', 'message' => $msg ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Delete class.
	 *
	 * @return void
	 */
	public function handle_delete_class() {
		$this->guard();
		$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
		check_admin_referer( 'make_school_delete_class_' . $id );
		global $wpdb;
		$wpdb->delete( Make_School_DB::table( 'classes' ), array( 'id' => $id ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->delete( Make_School_DB::table( 'sections' ), array( 'class_id' => $id ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-classes', 'message' => 'deleted' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Save section.
	 *
	 * @return void
	 */
	public function handle_save_section() {
		$this->guard();
		check_admin_referer( 'make_school_save_section' );
		global $wpdb;
		$table = Make_School_DB::table( 'sections' );

		$id            = isset( $_POST['id'] ) ? (int) $_POST['id'] : 0;
		$class_id      = isset( $_POST['class_id'] ) ? (int) $_POST['class_id'] : 0;
		$name          = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$subjects_text = isset( $_POST['subjects'] ) ? sanitize_textarea_field( wp_unslash( $_POST['subjects'] ) ) : '';

		$subjects = array();
		foreach ( preg_split( '/[\r\n,]+/', $subjects_text ) as $s ) {
			$s = trim( $s );
			if ( '' !== $s ) {
				$subjects[] = $s;
			}
		}

		if ( '' === $name || $class_id <= 0 ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-classes', 'message' => 'invalid' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		$data = array(
			'class_id' => $class_id,
			'name'     => $name,
			'subjects' => wp_json_encode( $subjects ),
		);
		$fmt  = array( '%d', '%s', '%s' );

		if ( $id > 0 ) {
			$wpdb->update( $table, $data, array( 'id' => $id ), $fmt, array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$msg = 'updated';
		} else {
			$data['created_at'] = current_time( 'mysql' );
			$fmt[]              = '%s';
			$wpdb->insert( $table, $data, $fmt ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$msg = 'created';
		}
		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-classes', 'message' => $msg ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Delete section.
	 *
	 * @return void
	 */
	public function handle_delete_section() {
		$this->guard();
		$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
		check_admin_referer( 'make_school_delete_section_' . $id );
		global $wpdb;
		$wpdb->delete( Make_School_DB::table( 'sections' ), array( 'id' => $id ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-classes', 'message' => 'deleted' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * AJAX: list sections for a class. Used by attendance / fees / marks dropdowns.
	 *
	 * @return void
	 */
	public function ajax_get_sections() {
		check_ajax_referer( 'make_school_public_nonce', 'nonce' );
		$class_id = isset( $_POST['class_id'] ) ? (int) $_POST['class_id'] : 0;
		$sections = Make_School_Helper::get_sections( $class_id );
		$out      = array();
		foreach ( $sections as $s ) {
			$out[] = array( 'id' => (int) $s->id, 'name' => $s->name );
		}
		wp_send_json_success( $out );
	}
}
