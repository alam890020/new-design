<?php
/**
 * Built-in LMS module (videos & study materials).
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_LMS.
 */
class Make_School_LMS {

	/**
	 * Singleton.
	 *
	 * @var Make_School_LMS|null
	 */
	private static $instance = null;

	/**
	 * Singleton accessor.
	 *
	 * @return Make_School_LMS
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
		add_action( 'admin_post_make_school_save_lms', array( $this, 'handle_save' ) );
		add_action( 'admin_post_make_school_delete_lms', array( $this, 'handle_delete' ) );
	}

	/**
	 * Cap guard.
	 *
	 * @return void
	 */
	private function guard() {
		if ( ! current_user_can( 'make_school_manage_lms' ) && ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission.', 'make-school' ) );
		}
	}

	/**
	 * Save LMS material.
	 *
	 * @return void
	 */
	public function handle_save() {
		$this->guard();
		check_admin_referer( 'make_school_save_lms' );
		global $wpdb;
		$table = Make_School_DB::table( 'lms_materials' );

		$id          = isset( $_POST['id'] ) ? (int) $_POST['id'] : 0;
		$branch_id   = isset( $_POST['branch_id'] ) ? (int) $_POST['branch_id'] : 0;
		$class_id    = isset( $_POST['class_id'] ) ? (int) $_POST['class_id'] : 0;
		$section_id  = isset( $_POST['section_id'] ) ? (int) $_POST['section_id'] : 0;
		$subject     = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '';
		$type        = isset( $_POST['type'] ) ? sanitize_key( wp_unslash( $_POST['type'] ) ) : 'video';
		$title       = isset( $_POST['title'] ) ? sanitize_text_field( wp_unslash( $_POST['title'] ) ) : '';
		$description = isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '';
		$youtube_url = isset( $_POST['youtube_url'] ) ? esc_url_raw( wp_unslash( $_POST['youtube_url'] ) ) : '';
		$file_url    = isset( $_POST['file_url'] ) ? esc_url_raw( wp_unslash( $_POST['file_url'] ) ) : '';
		$type        = in_array( $type, array( 'video', 'document' ), true ) ? $type : 'video';

		// Allow inline file upload of PDF.
		if ( ! empty( $_FILES['file'] ) && ! empty( $_FILES['file']['name'] ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			$result = wp_handle_upload( $_FILES['file'], array( 'test_form' => false ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			if ( ! isset( $result['error'] ) && isset( $result['url'] ) ) {
				$file_url = esc_url_raw( $result['url'] );
			}
		}

		if ( '' === $title ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-lms', 'message' => 'invalid' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		$data = array(
			'branch_id'   => $branch_id,
			'class_id'    => $class_id,
			'section_id'  => $section_id,
			'subject'     => $subject,
			'type'        => $type,
			'title'       => $title,
			'description' => $description,
			'youtube_url' => $youtube_url,
			'file_url'    => $file_url,
		);
		$fmt  = array( '%d', '%d', '%d', '%s', '%s', '%s', '%s', '%s', '%s' );

		if ( $id > 0 ) {
			$wpdb->update( $table, $data, array( 'id' => $id ), $fmt, array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$msg = 'updated';
		} else {
			$data['created_by'] = get_current_user_id();
			$data['created_at'] = current_time( 'mysql' );
			$fmt[]              = '%d';
			$fmt[]              = '%s';
			$wpdb->insert( $table, $data, $fmt ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$msg = 'created';
		}

		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-lms', 'message' => $msg ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Delete LMS material.
	 *
	 * @return void
	 */
	public function handle_delete() {
		$this->guard();
		$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
		check_admin_referer( 'make_school_delete_lms_' . $id );
		global $wpdb;
		$wpdb->delete( Make_School_DB::table( 'lms_materials' ), array( 'id' => $id ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-lms', 'message' => 'deleted' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Materials accessible to a student (their class+section, with optional subject filter).
	 *
	 * @param int    $class_id   Class id.
	 * @param int    $section_id Section id.
	 * @param string $subject    Optional subject filter.
	 * @return array
	 */
	public static function materials_for( $class_id, $section_id = 0, $subject = '' ) {
		global $wpdb;
		$class_id   = (int) $class_id;
		$section_id = (int) $section_id;
		$table      = Make_School_DB::table( 'lms_materials' );

		$query = "SELECT * FROM {$table} WHERE class_id = %d";
		$args  = array( $class_id );
		if ( $section_id > 0 ) {
			$query .= ' AND (section_id = %d OR section_id = 0)';
			$args[] = $section_id;
		}
		if ( '' !== $subject ) {
			$query .= ' AND subject = %s';
			$args[] = $subject;
		}
		$query .= ' ORDER BY id DESC';
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return $wpdb->get_results( $wpdb->prepare( $query, $args ) );
	}

	/**
	 * Returns embeddable YouTube URL from any URL string.
	 *
	 * @param string $url URL.
	 * @return string
	 */
	public static function youtube_embed_url( $url ) {
		if ( '' === $url ) {
			return '';
		}
		$id = '';
		if ( preg_match( '#(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/)([A-Za-z0-9_\-]{6,})#', $url, $m ) ) {
			$id = $m[1];
		}
		if ( '' === $id ) {
			return $url;
		}
		return 'https://www.youtube.com/embed/' . $id;
	}
}
