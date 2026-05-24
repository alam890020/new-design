<?php
/**
 * Fees & invoices module.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_Fees.
 *
 * Manages fee types, single & bulk invoice generation, and payment recording.
 */
class Make_School_Fees {

	/**
	 * Singleton.
	 *
	 * @var Make_School_Fees|null
	 */
	private static $instance = null;

	/**
	 * Get singleton.
	 *
	 * @return Make_School_Fees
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
		add_action( 'admin_post_make_school_save_fee_type', array( $this, 'handle_save_fee_type' ) );
		add_action( 'admin_post_make_school_delete_fee_type', array( $this, 'handle_delete_fee_type' ) );
		add_action( 'admin_post_make_school_generate_invoices', array( $this, 'handle_generate_invoices' ) );
		add_action( 'admin_post_make_school_record_payment', array( $this, 'handle_record_payment' ) );
		add_action( 'admin_post_make_school_delete_invoice', array( $this, 'handle_delete_invoice' ) );
	}

	/**
	 * Cap guard.
	 *
	 * @return void
	 */
	private function guard() {
		if ( ! current_user_can( 'make_school_manage_fees' ) && ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission.', 'make-school' ) );
		}
	}

	/**
	 * Save fee type.
	 *
	 * @return void
	 */
	public function handle_save_fee_type() {
		$this->guard();
		check_admin_referer( 'make_school_save_fee_type' );
		global $wpdb;
		$table = Make_School_DB::table( 'fee_types' );

		$id        = isset( $_POST['id'] ) ? (int) $_POST['id'] : 0;
		$branch_id = isset( $_POST['branch_id'] ) ? (int) $_POST['branch_id'] : 0;
		$name      = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$amount    = isset( $_POST['default_amount'] ) ? (float) $_POST['default_amount'] : 0.0;
		$frequency = isset( $_POST['frequency'] ) ? sanitize_key( wp_unslash( $_POST['frequency'] ) ) : 'one_time';

		if ( '' === $name ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-fees', 'message' => 'invalid' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		$data = array(
			'branch_id'      => $branch_id,
			'name'           => $name,
			'default_amount' => $amount,
			'frequency'      => in_array( $frequency, array( 'one_time', 'monthly', 'quarterly', 'yearly' ), true ) ? $frequency : 'one_time',
		);
		$fmt  = array( '%d', '%s', '%f', '%s' );

		if ( $id > 0 ) {
			$wpdb->update( $table, $data, array( 'id' => $id ), $fmt, array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$msg = 'updated';
		} else {
			$data['created_at'] = current_time( 'mysql' );
			$fmt[]              = '%s';
			$wpdb->insert( $table, $data, $fmt ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$msg = 'created';
		}
		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-fees', 'message' => $msg ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Delete fee type.
	 *
	 * @return void
	 */
	public function handle_delete_fee_type() {
		$this->guard();
		$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
		check_admin_referer( 'make_school_delete_fee_type_' . $id );
		global $wpdb;
		$wpdb->delete( Make_School_DB::table( 'fee_types' ), array( 'id' => $id ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-fees', 'message' => 'deleted' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Generate invoices: single student or whole class/section.
	 *
	 * @return void
	 */
	public function handle_generate_invoices() {
		$this->guard();
		check_admin_referer( 'make_school_generate_invoices' );

		global $wpdb;
		$students_t = Make_School_DB::table( 'students' );
		$inv_t      = Make_School_DB::table( 'invoices' );
		$ft_t       = Make_School_DB::table( 'fee_types' );

		$mode        = isset( $_POST['mode'] ) ? sanitize_key( wp_unslash( $_POST['mode'] ) ) : 'class';
		$student_id  = isset( $_POST['student_id'] ) ? (int) $_POST['student_id'] : 0;
		$class_id    = isset( $_POST['class_id'] ) ? (int) $_POST['class_id'] : 0;
		$section_id  = isset( $_POST['section_id'] ) ? (int) $_POST['section_id'] : 0;
		$fee_type_id = isset( $_POST['fee_type_id'] ) ? (int) $_POST['fee_type_id'] : 0;
		$amount      = isset( $_POST['amount'] ) ? (float) $_POST['amount'] : 0.0;
		$due_date    = isset( $_POST['due_date'] ) ? sanitize_text_field( wp_unslash( $_POST['due_date'] ) ) : '';

		$fee_type = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$ft_t} WHERE id = %d", $fee_type_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		if ( ! $fee_type ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-invoices', 'message' => 'invalid' ), admin_url( 'admin.php' ) ) );
			exit;
		}
		if ( $amount <= 0 ) {
			$amount = (float) $fee_type->default_amount;
		}

		$students = array();
		if ( 'student' === $mode && $student_id > 0 ) {
			$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$students_t} WHERE id = %d", $student_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			if ( $row ) {
				$students[] = $row;
			}
		} else {
			$query = "SELECT * FROM {$students_t} WHERE 1=1";
			$args  = array();
			if ( $class_id > 0 ) {
				$query .= ' AND class_id = %d';
				$args[] = $class_id;
			}
			if ( $section_id > 0 ) {
				$query .= ' AND section_id = %d';
				$args[] = $section_id;
			}
			if ( ! empty( $args ) ) {
				$students = $wpdb->get_results( $wpdb->prepare( $query, $args ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
			} else {
				$students = $wpdb->get_results( $query ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
			}
		}

		$created = 0;
		$now     = current_time( 'mysql' );
		foreach ( $students as $s ) {
			$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$inv_t,
				array(
					'invoice_number' => Make_School_Helper::generate_invoice_number(),
					'branch_id'      => (int) $s->branch_id,
					'session_id'     => (int) $s->session_id,
					'student_id'     => (int) $s->id,
					'fee_type_id'    => (int) $fee_type_id,
					'amount'         => $amount,
					'paid_amount'    => 0,
					'due_date'       => $due_date ? $due_date : null,
					'status'         => 'unpaid',
					'notes'          => '',
					'created_at'     => $now,
					'updated_at'     => $now,
				),
				array( '%s', '%d', '%d', '%d', '%d', '%f', '%f', '%s', '%s', '%s', '%s', '%s' )
			);
			$created++;
		}

		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-invoices', 'message' => 'generated', 'count' => $created ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Record a payment against an invoice. Recalculates status.
	 *
	 * @return void
	 */
	public function handle_record_payment() {
		$this->guard();
		check_admin_referer( 'make_school_record_payment' );
		global $wpdb;

		$invoice_id      = isset( $_POST['invoice_id'] ) ? (int) $_POST['invoice_id'] : 0;
		$amount          = isset( $_POST['amount'] ) ? (float) $_POST['amount'] : 0.0;
		$method          = isset( $_POST['method'] ) ? sanitize_text_field( wp_unslash( $_POST['method'] ) ) : 'manual';
		$transaction_ref = isset( $_POST['transaction_ref'] ) ? sanitize_text_field( wp_unslash( $_POST['transaction_ref'] ) ) : '';
		$notes           = isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '';

		$inv_t = Make_School_DB::table( 'invoices' );
		$pay_t = Make_School_DB::table( 'payments' );

		$inv = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$inv_t} WHERE id = %d", $invoice_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		if ( ! $inv || $amount <= 0 ) {
			wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-invoices', 'message' => 'invalid' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$pay_t,
			array(
				'invoice_id'      => $invoice_id,
				'amount'          => $amount,
				'method'          => $method,
				'transaction_ref' => $transaction_ref,
				'paid_at'         => current_time( 'mysql' ),
				'recorded_by'     => get_current_user_id(),
				'notes'           => $notes,
			),
			array( '%d', '%f', '%s', '%s', '%s', '%d', '%s' )
		);

		$new_paid = (float) $inv->paid_amount + $amount;
		$status   = 'partially_paid';
		if ( $new_paid <= 0 ) {
			$status = 'unpaid';
		} elseif ( $new_paid >= (float) $inv->amount ) {
			$status = 'paid';
		}
		$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$inv_t,
			array( 'paid_amount' => $new_paid, 'status' => $status, 'updated_at' => current_time( 'mysql' ) ),
			array( 'id' => $invoice_id ),
			array( '%f', '%s', '%s' ),
			array( '%d' )
		);

		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-invoices', 'message' => 'paid' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Delete invoice (and associated payments).
	 *
	 * @return void
	 */
	public function handle_delete_invoice() {
		$this->guard();
		$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
		check_admin_referer( 'make_school_delete_invoice_' . $id );
		global $wpdb;
		$wpdb->delete( Make_School_DB::table( 'payments' ), array( 'invoice_id' => $id ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->delete( Make_School_DB::table( 'invoices' ), array( 'id' => $id ), array( '%d' ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		wp_safe_redirect( add_query_arg( array( 'page' => 'make-school-invoices', 'message' => 'deleted' ), admin_url( 'admin.php' ) ) );
		exit;
	}

	/**
	 * Returns invoices for a given student (joined with fee type name).
	 *
	 * @param int $student_id Student row id.
	 * @return array
	 */
	public static function invoices_for_student( $student_id ) {
		global $wpdb;
		$student_id = (int) $student_id;
		$inv        = Make_School_DB::table( 'invoices' );
		$ft         = Make_School_DB::table( 'fee_types' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return $wpdb->get_results( $wpdb->prepare( "SELECT i.*, f.name AS fee_name FROM {$inv} i LEFT JOIN {$ft} f ON i.fee_type_id = f.id WHERE i.student_id = %d ORDER BY i.id DESC", $student_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}
}
