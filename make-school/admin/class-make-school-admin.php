<?php
/**
 * Admin bootstrap (menus, asset enqueueing, view router).
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_Admin.
 */
class Make_School_Admin {

	/**
	 * Singleton.
	 *
	 * @var Make_School_Admin|null
	 */
	private static $instance = null;

	/**
	 * Singleton.
	 *
	 * @return Make_School_Admin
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
		add_action( 'admin_menu', array( $this, 'register_menus' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
		add_action( 'admin_notices', array( $this, 'admin_notices' ) );
		add_filter( 'plugin_action_links_' . MAKE_SCHOOL_PLUGIN_BASENAME, array( $this, 'plugin_action_links' ) );
	}

	/**
	 * Plugin row links.
	 *
	 * @param array $links Links.
	 * @return array
	 */
	public function plugin_action_links( $links ) {
		$url            = admin_url( 'admin.php?page=make-school' );
		$links['ms']    = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Dashboard', 'make-school' ) . '</a>';
		$links['ms_st'] = '<a href="' . esc_url( admin_url( 'admin.php?page=make-school-settings' ) ) . '">' . esc_html__( 'Settings', 'make-school' ) . '</a>';
		return $links;
	}

	/**
	 * Enqueue admin assets only on plugin pages.
	 *
	 * @param string $hook Hook suffix.
	 * @return void
	 */
	public function enqueue( $hook ) {
		if ( false === strpos( (string) $hook, 'make-school' ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style( 'make-school-admin', MAKE_SCHOOL_PLUGIN_URL . 'admin/css/admin.css', array(), MAKE_SCHOOL_VERSION );
		wp_enqueue_script( 'make-school-admin', MAKE_SCHOOL_PLUGIN_URL . 'admin/js/admin.js', array( 'jquery' ), MAKE_SCHOOL_VERSION, true );
		wp_localize_script(
			'make-school-admin',
			'MakeSchoolAdmin',
			array(
				'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
				'nonce'        => wp_create_nonce( 'make_school_public_nonce' ),
				'mediaTitle'   => __( 'Choose Image', 'make-school' ),
				'mediaButton'  => __( 'Use this Image', 'make-school' ),
				'confirmDelete' => __( 'Are you sure you want to delete this item?', 'make-school' ),
			)
		);
	}

	/**
	 * Register top-level menu and submenus.
	 *
	 * @return void
	 */
	public function register_menus() {
		$cap = current_user_can( 'make_school_manage' ) ? 'make_school_manage' : 'manage_options';

		add_menu_page(
			__( 'MAKE SCHOOL', 'make-school' ),
			__( 'MAKE SCHOOL', 'make-school' ),
			$cap,
			'make-school',
			array( $this, 'render_dashboard' ),
			'dashicons-welcome-learn-more',
			3
		);

		$pages = array(
			'make-school'             => array( __( 'Dashboard', 'make-school' ), 'render_dashboard' ),
			'make-school-branches'    => array( __( 'Branches', 'make-school' ), 'render_branches' ),
			'make-school-sessions'    => array( __( 'Sessions', 'make-school' ), 'render_sessions' ),
			'make-school-classes'     => array( __( 'Classes & Sections', 'make-school' ), 'render_classes' ),
			'make-school-admissions'  => array( __( 'Admissions', 'make-school' ), 'render_admissions' ),
			'make-school-students'    => array( __( 'Students', 'make-school' ), 'render_students' ),
			'make-school-fees'        => array( __( 'Fee Types', 'make-school' ), 'render_fees' ),
			'make-school-invoices'    => array( __( 'Invoices', 'make-school' ), 'render_invoices' ),
			'make-school-exams'       => array( __( 'Exams', 'make-school' ), 'render_exams' ),
			'make-school-marks'       => array( __( 'Marks Entry', 'make-school' ), 'render_marks' ),
			'make-school-lms'         => array( __( 'LMS Materials', 'make-school' ), 'render_lms' ),
			'make-school-settings'    => array( __( 'Settings', 'make-school' ), 'render_settings' ),
		);

		foreach ( $pages as $slug => $info ) {
			add_submenu_page( 'make-school', $info[0], $info[0], $cap, $slug, array( $this, $info[1] ) );
		}
	}

	/**
	 * Render an admin view safely.
	 *
	 * @param string $view View basename.
	 * @param array  $vars Vars.
	 * @return void
	 */
	private function view( $view, $vars = array() ) {
		$file = MAKE_SCHOOL_PLUGIN_DIR . 'admin/views/' . $view . '.php';
		if ( ! file_exists( $file ) ) {
			echo '<div class="wrap"><h1>' . esc_html__( 'View not found', 'make-school' ) . '</h1></div>';
			return;
		}
		// phpcs:ignore WordPress.PHP.DontExtract.extract_extract
		extract( $vars, EXTR_SKIP );
		include $file;
	}

	/**
	 * Show transient-style messages from admin-post redirects.
	 *
	 * @return void
	 */
	public function admin_notices() {
		if ( empty( $_GET['page'] ) || false === strpos( (string) $_GET['page'], 'make-school' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		if ( empty( $_GET['message'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}
		$message = sanitize_key( wp_unslash( $_GET['message'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$map     = array(
			'created'   => array( 'success', __( 'Record created successfully.', 'make-school' ) ),
			'updated'   => array( 'success', __( 'Record updated successfully.', 'make-school' ) ),
			'deleted'   => array( 'success', __( 'Record deleted.', 'make-school' ) ),
			'switched'  => array( 'success', __( 'Current session switched.', 'make-school' ) ),
			'approved'  => array( 'success', __( 'Admission approved and student account created.', 'make-school' ) ),
			'rejected'  => array( 'success', __( 'Admission rejected.', 'make-school' ) ),
			'paid'      => array( 'success', __( 'Payment recorded.', 'make-school' ) ),
			'generated' => array( 'success', __( 'Invoices generated.', 'make-school' ) ),
			'saved'     => array( 'success', __( 'Saved.', 'make-school' ) ),
			'invalid'   => array( 'error',   __( 'Please complete all required fields.', 'make-school' ) ),
			'notfound'  => array( 'error',   __( 'Record not found.', 'make-school' ) ),
			'usererror' => array( 'error',   __( 'Could not create user account.', 'make-school' ) ),
		);
		if ( isset( $map[ $message ] ) ) {
			echo '<div class="notice notice-' . esc_attr( $map[ $message ][0] ) . ' is-dismissible"><p>' . esc_html( $map[ $message ][1] ) . '</p></div>';
		}
	}

	/* ------------------- Page renderers ------------------- */

	/**
	 * Dashboard renderer.
	 *
	 * @return void
	 */
	public function render_dashboard() {
		global $wpdb;
		$stats = array(
			'branches'   => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . Make_School_DB::table( 'branches' ) ), // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
			'students'   => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . Make_School_DB::table( 'students' ) ), // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
			'pending'    => (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . Make_School_DB::table( 'admissions' ) . " WHERE status = 'pending'" ), // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
			'invoices'   => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . Make_School_DB::table( 'invoices' ) ), // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
			'unpaid'     => (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . Make_School_DB::table( 'invoices' ) . " WHERE status != 'paid'" ), // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
			'collected'  => (float) $wpdb->get_var( 'SELECT COALESCE(SUM(paid_amount),0) FROM ' . Make_School_DB::table( 'invoices' ) ), // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared
		);
		$this->view( 'dashboard', array( 'stats' => $stats ) );
	}

	/**
	 * Branches admin.
	 *
	 * @return void
	 */
	public function render_branches() {
		global $wpdb;
		$table   = Make_School_DB::table( 'branches' );
		$id      = isset( $_GET['edit'] ) ? (int) $_GET['edit'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$editing = $id ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ) ) : null; // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$rows    = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY id DESC" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$this->view( 'branches', array( 'rows' => $rows, 'editing' => $editing ) );
	}

	/**
	 * Sessions admin.
	 *
	 * @return void
	 */
	public function render_sessions() {
		global $wpdb;
		$table   = Make_School_DB::table( 'sessions' );
		$id      = isset( $_GET['edit'] ) ? (int) $_GET['edit'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$editing = $id ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ) ) : null; // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$rows    = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY id DESC" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$this->view(
			'sessions',
			array(
				'rows'     => $rows,
				'editing'  => $editing,
				'branches' => Make_School_Helper::get_branches(),
			)
		);
	}

	/**
	 * Classes & sections.
	 *
	 * @return void
	 */
	public function render_classes() {
		global $wpdb;
		$class_t = Make_School_DB::table( 'classes' );
		$sec_t   = Make_School_DB::table( 'sections' );

		$class_id    = isset( $_GET['class_id'] ) ? (int) $_GET['class_id'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$edit_class  = isset( $_GET['edit_class'] ) ? (int) $_GET['edit_class'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$edit_sec    = isset( $_GET['edit_section'] ) ? (int) $_GET['edit_section'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		$classes  = $wpdb->get_results( "SELECT * FROM {$class_t} ORDER BY name ASC" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$sections = $class_id > 0 ? $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$sec_t} WHERE class_id = %d ORDER BY name ASC", $class_id ) ) : array(); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		$editing_class   = $edit_class ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$class_t} WHERE id = %d", $edit_class ) ) : null; // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$editing_section = $edit_sec ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$sec_t} WHERE id = %d", $edit_sec ) ) : null; // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		$this->view(
			'classes',
			array(
				'classes'         => $classes,
				'sections'        => $sections,
				'class_id'        => $class_id,
				'editing_class'   => $editing_class,
				'editing_section' => $editing_section,
				'branches'        => Make_School_Helper::get_branches(),
			)
		);
	}

	/**
	 * Admissions queue.
	 *
	 * @return void
	 */
	public function render_admissions() {
		global $wpdb;
		$table  = Make_School_DB::table( 'admissions' );
		$status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : 'pending'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! in_array( $status, array( 'pending', 'approved', 'rejected', 'all' ), true ) ) {
			$status = 'pending';
		}
		if ( 'all' === $status ) {
			$rows = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY id DESC" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		} else {
			$rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table} WHERE status = %s ORDER BY id DESC", $status ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		}
		$this->view( 'admissions', array( 'rows' => $rows, 'status' => $status ) );
	}

	/**
	 * Students directory.
	 *
	 * @return void
	 */
	public function render_students() {
		global $wpdb;
		$students_t = Make_School_DB::table( 'students' );
		$class_t    = Make_School_DB::table( 'classes' );
		$sec_t      = Make_School_DB::table( 'sections' );
		$rows       = $wpdb->get_results( "SELECT s.*, c.name AS class_name, sec.name AS section_name FROM {$students_t} s LEFT JOIN {$class_t} c ON s.class_id = c.id LEFT JOIN {$sec_t} sec ON s.section_id = sec.id ORDER BY s.id DESC" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$this->view( 'students', array( 'rows' => $rows ) );
	}

	/**
	 * Fee types.
	 *
	 * @return void
	 */
	public function render_fees() {
		global $wpdb;
		$table   = Make_School_DB::table( 'fee_types' );
		$id      = isset( $_GET['edit'] ) ? (int) $_GET['edit'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$editing = $id ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ) ) : null; // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$rows    = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY id DESC" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$this->view(
			'fees',
			array(
				'rows'     => $rows,
				'editing'  => $editing,
				'branches' => Make_School_Helper::get_branches(),
			)
		);
	}

	/**
	 * Invoices.
	 *
	 * @return void
	 */
	public function render_invoices() {
		global $wpdb;
		$inv_t = Make_School_DB::table( 'invoices' );
		$ft_t  = Make_School_DB::table( 'fee_types' );
		$stu_t = Make_School_DB::table( 'students' );

		$status = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$where  = '1=1';
		$args   = array();
		if ( in_array( $status, array( 'unpaid', 'paid', 'partially_paid' ), true ) ) {
			$where  = 'i.status = %s';
			$args[] = $status;
		}
		$sql = "SELECT i.*, f.name AS fee_name, s.full_name AS student_name, s.enrollment_id, s.roll_no FROM {$inv_t} i LEFT JOIN {$ft_t} f ON i.fee_type_id = f.id LEFT JOIN {$stu_t} s ON i.student_id = s.id WHERE {$where} ORDER BY i.id DESC LIMIT 200";
		$rows = empty( $args ) ? $wpdb->get_results( $sql ) : $wpdb->get_results( $wpdb->prepare( $sql, $args ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		$this->view(
			'invoices',
			array(
				'rows'      => $rows,
				'status'    => $status,
				'fee_types' => $wpdb->get_results( "SELECT * FROM {$ft_t} ORDER BY name ASC" ), // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'classes'   => Make_School_Helper::get_classes(),
				'students'  => $wpdb->get_results( "SELECT id, full_name, roll_no FROM {$stu_t} ORDER BY full_name ASC LIMIT 500" ), // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			)
		);
	}

	/**
	 * Exams admin.
	 *
	 * @return void
	 */
	public function render_exams() {
		global $wpdb;
		$exam_t = Make_School_DB::table( 'exams' );
		$id     = isset( $_GET['edit'] ) ? (int) $_GET['edit'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$editing = $id ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$exam_t} WHERE id = %d", $id ) ) : null; // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$rows    = $wpdb->get_results( "SELECT * FROM {$exam_t} ORDER BY id DESC" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$this->view(
			'exams',
			array(
				'rows'     => $rows,
				'editing'  => $editing,
				'classes'  => Make_School_Helper::get_classes(),
				'branches' => Make_School_Helper::get_branches(),
			)
		);
	}

	/**
	 * Marks entry.
	 *
	 * @return void
	 */
	public function render_marks() {
		global $wpdb;
		$exam_t  = Make_School_DB::table( 'exams' );
		$exam_id = isset( $_GET['exam_id'] ) ? (int) $_GET['exam_id'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$exams   = $wpdb->get_results( "SELECT * FROM {$exam_t} ORDER BY id DESC" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$this->view( 'marks', array( 'exams' => $exams, 'exam_id' => $exam_id ) );
	}

	/**
	 * LMS materials.
	 *
	 * @return void
	 */
	public function render_lms() {
		global $wpdb;
		$table  = Make_School_DB::table( 'lms_materials' );
		$id     = isset( $_GET['edit'] ) ? (int) $_GET['edit'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$editing = $id ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $id ) ) : null; // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$rows    = $wpdb->get_results( "SELECT * FROM {$table} ORDER BY id DESC" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$this->view(
			'lms',
			array(
				'rows'     => $rows,
				'editing'  => $editing,
				'classes'  => Make_School_Helper::get_classes(),
				'branches' => Make_School_Helper::get_branches(),
			)
		);
	}

	/**
	 * Settings page.
	 *
	 * @return void
	 */
	public function render_settings() {
		if ( isset( $_POST['make_school_settings_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['make_school_settings_nonce'] ) ), 'make_school_settings' ) && current_user_can( 'manage_options' ) ) {
			update_option( 'make_school_school_name', sanitize_text_field( wp_unslash( $_POST['school_name'] ?? '' ) ) );
			update_option( 'make_school_currency_symbol', sanitize_text_field( wp_unslash( $_POST['currency_symbol'] ?? '$' ) ) );
			update_option( 'make_school_school_address', sanitize_textarea_field( wp_unslash( $_POST['school_address'] ?? '' ) ) );
			update_option( 'make_school_school_logo', esc_url_raw( wp_unslash( $_POST['school_logo'] ?? '' ) ) );
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Settings saved.', 'make-school' ) . '</p></div>';
		}
		$this->view( 'settings' );
	}
}
