<?php
/**
 * Attendance module.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_Attendance.
 *
 * Teacher AJAX endpoints to fetch a roster + submit a daily attendance grid,
 * plus monthly analytics for the student dashboard widget.
 */
class Make_School_Attendance {

	/**
	 * Singleton.
	 *
	 * @var Make_School_Attendance|null
	 */
	private static $instance = null;

	/**
	 * Get singleton.
	 *
	 * @return Make_School_Attendance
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
		add_action( 'wp_ajax_make_school_get_roster', array( $this, 'ajax_get_roster' ) );
		add_action( 'wp_ajax_make_school_save_attendance', array( $this, 'ajax_save_attendance' ) );
	}

	/**
	 * Cap guard.
	 *
	 * @return void
	 */
	private function guard() {
		if ( ! current_user_can( 'make_school_take_attendance' ) && ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'make-school' ) ), 403 );
		}
	}

	/**
	 * AJAX: return students for class+section + any saved attendance for the date.
	 *
	 * @return void
	 */
	public function ajax_get_roster() {
		check_ajax_referer( 'make_school_public_nonce', 'nonce' );
		$this->guard();

		global $wpdb;
		$class_id   = isset( $_POST['class_id'] ) ? (int) $_POST['class_id'] : 0;
		$section_id = isset( $_POST['section_id'] ) ? (int) $_POST['section_id'] : 0;
		$date       = isset( $_POST['date'] ) ? sanitize_text_field( wp_unslash( $_POST['date'] ) ) : current_time( 'Y-m-d' );

		$students_t = Make_School_DB::table( 'students' );
		$att_t      = Make_School_DB::table( 'attendance' );

		$students = $wpdb->get_results( $wpdb->prepare( "SELECT id, full_name, roll_no FROM {$students_t} WHERE class_id = %d AND section_id = %d ORDER BY roll_no ASC", $class_id, $section_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		$existing = array();
		if ( ! empty( $students ) ) {
			$ids         = wp_list_pluck( $students, 'id' );
			$placeholders = implode( ',', array_fill( 0, count( $ids ), '%d' ) );
			$args         = array_merge( array( $date ), $ids );
			$rows         = $wpdb->get_results( $wpdb->prepare( "SELECT student_id, status FROM {$att_t} WHERE date = %s AND student_id IN ({$placeholders})", $args ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared
			foreach ( $rows as $r ) {
				$existing[ (int) $r->student_id ] = $r->status;
			}
		}

		$out = array();
		foreach ( $students as $s ) {
			$out[] = array(
				'id'        => (int) $s->id,
				'full_name' => $s->full_name,
				'roll_no'   => $s->roll_no,
				'status'    => isset( $existing[ (int) $s->id ] ) ? $existing[ (int) $s->id ] : 'present',
			);
		}

		wp_send_json_success( array( 'students' => $out, 'date' => $date ) );
	}

	/**
	 * AJAX: save attendance grid (upsert per student/date).
	 *
	 * @return void
	 */
	public function ajax_save_attendance() {
		check_ajax_referer( 'make_school_public_nonce', 'nonce' );
		$this->guard();

		global $wpdb;
		$att_t      = Make_School_DB::table( 'attendance' );
		$students_t = Make_School_DB::table( 'students' );

		$class_id   = isset( $_POST['class_id'] ) ? (int) $_POST['class_id'] : 0;
		$section_id = isset( $_POST['section_id'] ) ? (int) $_POST['section_id'] : 0;
		$date       = isset( $_POST['date'] ) ? sanitize_text_field( wp_unslash( $_POST['date'] ) ) : current_time( 'Y-m-d' );
		$rows       = isset( $_POST['rows'] ) ? (array) wp_unslash( $_POST['rows'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

		$session    = Make_School_Helper::get_current_session();
		$session_id = $session ? (int) $session->id : 0;
		$now        = current_time( 'mysql' );
		$marked_by  = get_current_user_id();
		$saved      = 0;

		foreach ( $rows as $student_id => $status ) {
			$student_id = (int) $student_id;
			$status     = sanitize_key( $status );
			if ( ! in_array( $status, array( 'present', 'absent', 'late' ), true ) ) {
				continue;
			}
			$student = $wpdb->get_row( $wpdb->prepare( "SELECT id, class_id, section_id FROM {$students_t} WHERE id = %d", $student_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			if ( ! $student ) {
				continue;
			}

			$existing_id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$att_t} WHERE student_id = %d AND date = %s", $student_id, $date ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

			if ( $existing_id > 0 ) {
				$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$att_t,
					array( 'status' => $status, 'marked_by' => $marked_by ),
					array( 'id' => $existing_id ),
					array( '%s', '%d' ),
					array( '%d' )
				);
			} else {
				$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$att_t,
					array(
						'student_id' => $student_id,
						'class_id'   => (int) $student->class_id,
						'section_id' => (int) $student->section_id,
						'session_id' => $session_id,
						'date'       => $date,
						'status'     => $status,
						'marked_by'  => $marked_by,
						'created_at' => $now,
					),
					array( '%d', '%d', '%d', '%d', '%s', '%s', '%d', '%s' )
				);
			}
			$saved++;
		}

		wp_send_json_success( array( 'saved' => $saved, 'date' => $date ) );
	}

	/**
	 * Compute monthly stats for a student.
	 *
	 * @param int    $student_id Student id.
	 * @param string $month YYYY-MM. Defaults to current month.
	 * @return array{ present:int, absent:int, late:int, total:int, percent:float, days:array }
	 */
	public static function monthly_stats( $student_id, $month = '' ) {
		global $wpdb;
		$student_id = (int) $student_id;
		if ( '' === $month ) {
			$month = current_time( 'Y-m' );
		}
		$start = $month . '-01';
		$end   = gmdate( 'Y-m-t', strtotime( $start ) );

		$att_t = Make_School_DB::table( 'attendance' );
		$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT date, status FROM {$att_t} WHERE student_id = %d AND date BETWEEN %s AND %s ORDER BY date ASC", $student_id, $start, $end ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		$counts = array( 'present' => 0, 'absent' => 0, 'late' => 0 );
		$days   = array();
		foreach ( $rows as $r ) {
			$status = in_array( $r->status, array( 'present', 'absent', 'late' ), true ) ? $r->status : 'present';
			$counts[ $status ]++;
			$days[ $r->date ] = $status;
		}
		$total   = $counts['present'] + $counts['absent'] + $counts['late'];
		$percent = $total > 0 ? round( ( ( $counts['present'] + $counts['late'] * 0.5 ) / $total ) * 100, 2 ) : 0.0;

		return array(
			'present' => $counts['present'],
			'absent'  => $counts['absent'],
			'late'    => $counts['late'],
			'total'   => $total,
			'percent' => $percent,
			'days'    => $days,
			'month'   => $month,
		);
	}
}
