<?php
/**
 * Exams, marks, admit cards, report cards.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_Exams.
 *
 * Handles exam setup, marks entry, admit cards & report card calculations.
 */
class Make_School_Exams {

	/**
	 * Singleton.
	 *
	 * @var Make_School_Exams|null
	 */
	private static $instance = null;

	/**
	 * Get singleton.
	 *
	 * @return Make_School_Exams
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
		add_action( 'admin_post_make_school_save_exam', array( $this, 'handle_save_exam' ) );
		add_action( 'admin_post_make_school_delete_exam', array( $this, 'handle_delete_exam' ) );
		add_action( 'admin_post_make_school_publish_exam', array( $this, 'handle_publish_exam' ) );
		add_action( 'admin_post_make_school_save_marks', array( $this, 'handle_save_marks' ) );
		add_action( 'wp_ajax_make_school_get_exam_roster', array( $this, 'ajax_get_exam_roster' ) );
	}

	/**
	 * Cap guard.
	 *
	 * @return void
	 */
	private function guard() {
		if ( ! current_user_can( 'make_school_manage_exams' ) && ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission.', 'make-school' ) );
		}
	}

	/**
	 * Save exam.
	 *
	 * @return void
	 */
	public function handle_save_exam() {
		$this->guard();
		check_admin_referer( 'make_school_save_exam' );
		global $wpdb;
		$table = Make_School_DB::table( 'exams' );

		$id         = isset( $_POST['id'] ) ? (int) $_POST['id'] : 0;
		$branch_id  = isset( $_POST['branch_id'] ) ? (int) $_POST['branch_id'] : 0;
		$session_id = isset( $_POST['session_id'] ) ? (int) $_POST['session_id'] : 0;
		$class_id   = isset( $_POST['class_id'] ) ? (int) $_POST['class_id'] : 0;
		$section_id = isset( $_POST['section_id'] ) ? (int) $_POST['section_id'] : 0;
		$name       = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$start_date = isset( $_POST['start_date'] ) ? sanitize_text_field( wp_unslash( $_POST['start_date'] ) ) : '';
		$end_date   = isset( $_POST['end_date'] ) ? sanitize_text_field( wp_unslash( $_POST['end_date'] ) ) : '';
		$schedule   = isset( $_POST['schedule'] ) ? sanitize_textarea_field( wp_unslash( $_POST['schedule'] ) ) : '';
		$subjects   = array();

		if ( isset( $_POST['subjects'] ) ) {
			foreach ( preg_split( '/[\r\n,]+/', sanitize_textarea_field( wp_unslash( $_POST['subjects'] ) ) ) as $s ) {
				$s = trim( $s );
				if ( '' !== $s ) {
					$subjects[] = $s;
				}
			}
		}

		if ( '' === $name || $class_id <= 0 ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-exams', 'message' => 'invalid' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		$data = array(
			'branch_id'  => $branch_id,
			'session_id' => $session_id,
			'class_id'   => $class_id,
			'section_id' => $section_id,
			'name'       => $name,
			'start_date' => $start_date ? $start_date : null,
			'end_date'   => $end_date ? $end_date : null,
			'subjects'   => wp_json_encode( $subjects ),
			'schedule'   => $schedule,
		);
		$fmt  = array( '%d', '%d', '%d', '%d', '%s', '%s', '%s', '%s', '%s' );

		if ( $id > 0 ) {
			$wpdb->update( $table, $data, array( 'id' => $id ), $fmt, array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$msg = 'updated';
		} else {
			$data['is_published'] = 0;
			$data['created_at']   = current_time( 'mysql' );
			$fmt[]                = '%d';
			$fmt[]                = '%s';
			$wpdb->insert( $table, $data, $fmt ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$msg = 'created';
		}

		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-exams', 'message' => $msg ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Toggle publish.
	 *
	 * @return void
	 */
	public function handle_publish_exam() {
		$this->guard();
		$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
		check_admin_referer( 'make_school_publish_exam_' . $id );

		global $wpdb;
		$table = Make_School_DB::table( 'exams' );
		$cur   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT is_published FROM {$table} WHERE id = %d", $id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$wpdb->update( $table, array( 'is_published' => $cur ? 0 : 1 ), array( 'id' => $id ), array( '%d' ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-exams', 'message' => 'updated' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Delete exam (and its marks).
	 *
	 * @return void
	 */
	public function handle_delete_exam() {
		$this->guard();
		$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
		check_admin_referer( 'make_school_delete_exam_' . $id );
		global $wpdb;
		$wpdb->delete( Make_School_DB::table( 'marks' ), array( 'exam_id' => $id ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->delete( Make_School_DB::table( 'exams' ), array( 'id' => $id ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-exams', 'message' => 'deleted' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * AJAX: roster of students for a given exam (used by marks entry screen).
	 *
	 * @return void
	 */
	public function ajax_get_exam_roster() {
		check_ajax_referer( 'make_school_public_nonce', 'nonce' );
		if ( ! current_user_can( 'make_school_enter_marks' ) && ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Permission denied.', 'make-school' ) ), 403 );
		}
		global $wpdb;
		$exam_id = isset( $_POST['exam_id'] ) ? (int) $_POST['exam_id'] : 0;
		$exam_t  = Make_School_DB::table( 'exams' );
		$stu_t   = Make_School_DB::table( 'students' );
		$marks_t = Make_School_DB::table( 'marks' );

		$exam = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$exam_t} WHERE id = %d", $exam_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		if ( ! $exam ) {
			wp_send_json_error( array( 'message' => __( 'Exam not found.', 'make-school' ) ) );
		}

		$students = $wpdb->get_results( $wpdb->prepare( "SELECT id, full_name, roll_no FROM {$stu_t} WHERE class_id = %d" . ( (int) $exam->section_id > 0 ? ' AND section_id = ' . (int) $exam->section_id : '' ) . ' ORDER BY roll_no ASC', (int) $exam->class_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$marks    = $wpdb->get_results( $wpdb->prepare( "SELECT student_id, subject, marks_obtained, max_marks FROM {$marks_t} WHERE exam_id = %d", $exam_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		$marks_map = array();
		foreach ( $marks as $m ) {
			$marks_map[ (int) $m->student_id ][ $m->subject ] = array(
				'marks' => (float) $m->marks_obtained,
				'max'   => (float) $m->max_marks,
			);
		}

		$subjects = json_decode( (string) $exam->subjects, true );
		if ( ! is_array( $subjects ) ) {
			$subjects = array();
		}

		$out = array(
			'exam_id'  => (int) $exam->id,
			'name'     => $exam->name,
			'subjects' => $subjects,
			'students' => array(),
		);

		foreach ( $students as $s ) {
			$row = array(
				'id'        => (int) $s->id,
				'full_name' => $s->full_name,
				'roll_no'   => $s->roll_no,
				'marks'     => array(),
			);
			foreach ( $subjects as $subject ) {
				$row['marks'][ $subject ] = isset( $marks_map[ (int) $s->id ][ $subject ] ) ? $marks_map[ (int) $s->id ][ $subject ] : array( 'marks' => '', 'max' => 100 );
			}
			$out['students'][] = $row;
		}

		wp_send_json_success( $out );
	}

	/**
	 * Save marks (bulk upsert per exam).
	 *
	 * @return void
	 */
	public function handle_save_marks() {
		if ( ! current_user_can( 'make_school_enter_marks' ) && ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission.', 'make-school' ) );
		}
		check_admin_referer( 'make_school_save_marks' );

		global $wpdb;
		$marks_t = Make_School_DB::table( 'marks' );
		$exam_id = isset( $_POST['exam_id'] ) ? (int) $_POST['exam_id'] : 0;
		$rows    = isset( $_POST['marks'] ) ? (array) wp_unslash( $_POST['marks'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

		$now   = current_time( 'mysql' );
		$saved = 0;
		foreach ( $rows as $student_id => $subjects ) {
			$student_id = (int) $student_id;
			if ( ! is_array( $subjects ) ) {
				continue;
			}
			foreach ( $subjects as $subject_raw => $vals ) {
				$subject = sanitize_text_field( $subject_raw );
				$marks   = isset( $vals['marks'] ) ? (float) $vals['marks'] : 0.0;
				$max     = isset( $vals['max'] ) ? (float) $vals['max'] : 100.0;
				if ( $max <= 0 ) {
					$max = 100.0;
				}
				if ( $marks < 0 ) {
					$marks = 0;
				}
				if ( $marks > $max ) {
					$marks = $max;
				}

				$existing_id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$marks_t} WHERE exam_id = %d AND student_id = %d AND subject = %s", $exam_id, $student_id, $subject ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				if ( $existing_id > 0 ) {
					$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
						$marks_t,
						array( 'marks_obtained' => $marks, 'max_marks' => $max ),
						array( 'id' => $existing_id ),
						array( '%f', '%f' ),
						array( '%d' )
					);
				} else {
					$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
						$marks_t,
						array(
							'exam_id'        => $exam_id,
							'student_id'     => $student_id,
							'subject'        => $subject,
							'marks_obtained' => $marks,
							'max_marks'      => $max,
							'created_at'     => $now,
						),
						array( '%d', '%d', '%s', '%f', '%f', '%s' )
					);
				}
				$saved++;
			}
		}

		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-marks', 'exam_id' => $exam_id, 'message' => 'saved' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Compute and return a structured report card for a student in an exam.
	 *
	 * @param int $exam_id Exam id.
	 * @param int $student_id Student id.
	 * @return array
	 */
	public static function report_card_data( $exam_id, $student_id ) {
		global $wpdb;
		$exam_id    = (int) $exam_id;
		$student_id = (int) $student_id;

		$marks_t = Make_School_DB::table( 'marks' );
		$exam_t  = Make_School_DB::table( 'exams' );
		$stu_t   = Make_School_DB::table( 'students' );

		$exam    = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$exam_t} WHERE id = %d", $exam_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$student = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$stu_t} WHERE id = %d", $student_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$marks   = $wpdb->get_results( $wpdb->prepare( "SELECT subject, marks_obtained, max_marks FROM {$marks_t} WHERE exam_id = %d AND student_id = %d", $exam_id, $student_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		$total_obt = 0.0;
		$total_max = 0.0;
		$lines     = array();
		foreach ( $marks as $m ) {
			$pct        = ( (float) $m->max_marks > 0 ) ? round( ( (float) $m->marks_obtained / (float) $m->max_marks ) * 100, 2 ) : 0.0;
			$lines[]    = array(
				'subject' => $m->subject,
				'marks'   => (float) $m->marks_obtained,
				'max'     => (float) $m->max_marks,
				'percent' => $pct,
				'grade'   => Make_School_Helper::percent_to_grade( $pct ),
			);
			$total_obt += (float) $m->marks_obtained;
			$total_max += (float) $m->max_marks;
		}

		$overall_pct = $total_max > 0 ? round( ( $total_obt / $total_max ) * 100, 2 ) : 0.0;

		return array(
			'exam'         => $exam,
			'student'      => $student,
			'lines'        => $lines,
			'total_obt'    => $total_obt,
			'total_max'    => $total_max,
			'overall_pct'  => $overall_pct,
			'overall_grade' => Make_School_Helper::percent_to_grade( $overall_pct ),
			'result'       => $overall_pct >= 40 ? __( 'PASS', 'make-school' ) : __( 'FAIL', 'make-school' ),
		);
	}
}
