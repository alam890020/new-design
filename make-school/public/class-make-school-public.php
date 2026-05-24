<?php
/**
 * Public-facing bootstrap.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_Public.
 *
 * Enqueues frontend CSS/JS, registers printable endpoints (receipt, admit card, report card).
 */
class Make_School_Public {

	/**
	 * Singleton.
	 *
	 * @var Make_School_Public|null
	 */
	private static $instance = null;

	/**
	 * Singleton.
	 *
	 * @return Make_School_Public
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
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
		add_action( 'init', array( $this, 'add_rewrites' ) );
		add_action( 'template_redirect', array( $this, 'maybe_render_print_view' ) );
	}

	/**
	 * Enqueue assets.
	 *
	 * @return void
	 */
	public function enqueue() {
		wp_register_style( 'make-school-public', MAKE_SCHOOL_PLUGIN_URL . 'public/css/public.css', array(), MAKE_SCHOOL_VERSION );
		wp_register_script( 'make-school-public', MAKE_SCHOOL_PLUGIN_URL . 'public/js/public.js', array( 'jquery' ), MAKE_SCHOOL_VERSION, true );

		wp_enqueue_style( 'make-school-public' );
		wp_enqueue_script( 'make-school-public' );

		wp_localize_script(
			'make-school-public',
			'MakeSchool',
			array(
				'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'make_school_public_nonce' ),
				'i18n'     => array(
					'present'        => __( 'Present', 'make-school' ),
					'absent'         => __( 'Absent', 'make-school' ),
					'late'           => __( 'Late', 'make-school' ),
					'rollNo'         => __( 'Roll No', 'make-school' ),
					'name'           => __( 'Name', 'make-school' ),
					'status'         => __( 'Status', 'make-school' ),
					'noStudents'     => __( 'No students found for this class/section.', 'make-school' ),
					'saved'          => __( 'Saved.', 'make-school' ),
					'saveFailed'     => __( 'Save failed. Please try again.', 'make-school' ),
					'subject'        => __( 'Subject', 'make-school' ),
					'marks'          => __( 'Marks', 'make-school' ),
					'max'            => __( 'Max', 'make-school' ),
				),
			)
		);
	}

	/**
	 * Register print-view query var.
	 *
	 * @return void
	 */
	public function add_rewrites() {
		add_rewrite_endpoint( 'ms_print', EP_ROOT );
	}

	/**
	 * If ?ms_print=receipt|admit|report&id=... is in the URL, render the print template.
	 *
	 * @return void
	 */
	public function maybe_render_print_view() {
		if ( ! isset( $_GET['ms_print'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		$type = sanitize_key( wp_unslash( $_GET['ms_print'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		if ( 'receipt' === $type ) {
			$this->render_receipt();
		} elseif ( 'admit' === $type ) {
			$this->render_admit_card();
		} elseif ( 'report' === $type ) {
			$this->render_report_card();
		}
	}

	/**
	 * Print invoice receipt.
	 *
	 * @return void
	 */
	private function render_receipt() {
		if ( ! is_user_logged_in() ) {
			wp_die( esc_html__( 'Please log in to view this receipt.', 'make-school' ) );
		}
		$invoice_id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		global $wpdb;
		$inv_t  = Make_School_DB::table( 'invoices' );
		$ft_t   = Make_School_DB::table( 'fee_types' );
		$pay_t  = Make_School_DB::table( 'payments' );
		$stu_t  = Make_School_DB::table( 'students' );

		$invoice = $wpdb->get_row( $wpdb->prepare( "SELECT i.*, f.name AS fee_name, s.full_name AS student_name, s.enrollment_id, s.roll_no FROM {$inv_t} i LEFT JOIN {$ft_t} f ON i.fee_type_id = f.id LEFT JOIN {$stu_t} s ON i.student_id = s.id WHERE i.id = %d", $invoice_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		if ( ! $invoice ) {
			wp_die( esc_html__( 'Invoice not found.', 'make-school' ) );
		}

		// Permission: must be admin/teacher OR own student / parent.
		if ( ! $this->user_can_view_student( (int) $invoice->student_id ) ) {
			wp_die( esc_html__( 'You do not have permission to view this receipt.', 'make-school' ) );
		}

		$payments = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$pay_t} WHERE invoice_id = %d ORDER BY id ASC", $invoice_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		include MAKE_SCHOOL_PLUGIN_DIR . 'public/views/print-receipt.php';
		exit;
	}

	/**
	 * Print admit card.
	 *
	 * @return void
	 */
	private function render_admit_card() {
		if ( ! is_user_logged_in() ) {
			wp_die( esc_html__( 'Please log in.', 'make-school' ) );
		}
		$exam_id    = isset( $_GET['exam_id'] ) ? (int) $_GET['exam_id'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$student_id = isset( $_GET['student_id'] ) ? (int) $_GET['student_id'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		global $wpdb;
		$exam_t = Make_School_DB::table( 'exams' );
		$stu_t  = Make_School_DB::table( 'students' );

		$exam    = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$exam_t} WHERE id = %d AND is_published = 1", $exam_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$student = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$stu_t} WHERE id = %d", $student_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		if ( ! $exam || ! $student ) {
			wp_die( esc_html__( 'Admit card not available.', 'make-school' ) );
		}
		if ( ! $this->user_can_view_student( (int) $student->id ) ) {
			wp_die( esc_html__( 'Permission denied.', 'make-school' ) );
		}

		include MAKE_SCHOOL_PLUGIN_DIR . 'public/views/print-admit-card.php';
		exit;
	}

	/**
	 * Print report card.
	 *
	 * @return void
	 */
	private function render_report_card() {
		if ( ! is_user_logged_in() ) {
			wp_die( esc_html__( 'Please log in.', 'make-school' ) );
		}
		$exam_id    = isset( $_GET['exam_id'] ) ? (int) $_GET['exam_id'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$student_id = isset( $_GET['student_id'] ) ? (int) $_GET['student_id'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! $this->user_can_view_student( $student_id ) ) {
			wp_die( esc_html__( 'Permission denied.', 'make-school' ) );
		}
		$report = Make_School_Exams::report_card_data( $exam_id, $student_id );
		if ( ! $report['exam'] || ! $report['student'] ) {
			wp_die( esc_html__( 'Report card not found.', 'make-school' ) );
		}
		include MAKE_SCHOOL_PLUGIN_DIR . 'public/views/print-report-card.php';
		exit;
	}

	/**
	 * Authorization check: admin/teacher OR matching student/parent.
	 *
	 * @param int $student_id Student id.
	 * @return bool
	 */
	private function user_can_view_student( $student_id ) {
		if ( current_user_can( 'manage_options' ) || current_user_can( 'make_school_manage' ) || current_user_can( 'make_school_take_attendance' ) ) {
			return true;
		}
		$user = wp_get_current_user();
		if ( in_array( Make_School_Roles::ROLE_STUDENT, (array) $user->roles, true ) ) {
			$me = Make_School_Helper::get_student_by_user( $user->ID );
			return $me && (int) $me->id === (int) $student_id;
		}
		if ( in_array( Make_School_Roles::ROLE_PARENT, (array) $user->roles, true ) ) {
			$kids = Make_School_Helper::get_students_by_parent( $user->ID );
			foreach ( $kids as $kid ) {
				if ( (int) $kid->id === (int) $student_id ) {
					return true;
				}
			}
		}
		return false;
	}
}
