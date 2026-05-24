<?php
/**
 * Database schema manager for MAKE SCHOOL.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_DB.
 *
 * Creates and maintains all custom tables via dbDelta().
 */
class Make_School_DB {

	/**
	 * Returns the table name with WP prefix.
	 *
	 * @param string $key Table key (without prefix).
	 * @return string
	 */
	public static function table( $key ) {
		global $wpdb;
		return $wpdb->prefix . 'make_school_' . $key;
	}

	/**
	 * Creates / upgrades all custom tables.
	 *
	 * @return void
	 */
	public static function create_tables() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset_collate = $wpdb->get_charset_collate();

		$branches      = self::table( 'branches' );
		$sessions      = self::table( 'sessions' );
		$classes       = self::table( 'classes' );
		$sections      = self::table( 'sections' );
		$students      = self::table( 'students' );
		$teachers      = self::table( 'teachers' );
		$admissions    = self::table( 'admissions' );
		$fee_types     = self::table( 'fee_types' );
		$invoices      = self::table( 'invoices' );
		$payments      = self::table( 'payments' );
		$attendance    = self::table( 'attendance' );
		$exams         = self::table( 'exams' );
		$marks         = self::table( 'marks' );
		$lms_materials = self::table( 'lms_materials' );

		$queries = array();

		$queries[] = "CREATE TABLE {$branches} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			name VARCHAR(191) NOT NULL,
			code VARCHAR(50) NOT NULL DEFAULT '',
			email VARCHAR(191) NOT NULL DEFAULT '',
			phone VARCHAR(50) NOT NULL DEFAULT '',
			address TEXT NOT NULL,
			logo_url TEXT NOT NULL,
			status VARCHAR(20) NOT NULL DEFAULT 'active',
			created_at DATETIME NOT NULL,
			updated_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			KEY status (status)
		) {$charset_collate};";

		$queries[] = "CREATE TABLE {$sessions} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			branch_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			name VARCHAR(100) NOT NULL,
			start_date DATE NOT NULL,
			end_date DATE NOT NULL,
			is_current TINYINT(1) NOT NULL DEFAULT 0,
			created_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			KEY branch_id (branch_id),
			KEY is_current (is_current)
		) {$charset_collate};";

		$queries[] = "CREATE TABLE {$classes} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			branch_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			name VARCHAR(100) NOT NULL,
			created_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			KEY branch_id (branch_id)
		) {$charset_collate};";

		$queries[] = "CREATE TABLE {$sections} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			class_id BIGINT(20) UNSIGNED NOT NULL,
			name VARCHAR(100) NOT NULL,
			subjects LONGTEXT NOT NULL,
			created_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			KEY class_id (class_id)
		) {$charset_collate};";

		$queries[] = "CREATE TABLE {$students} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			user_id BIGINT(20) UNSIGNED NOT NULL,
			branch_id BIGINT(20) UNSIGNED NOT NULL,
			session_id BIGINT(20) UNSIGNED NOT NULL,
			class_id BIGINT(20) UNSIGNED NOT NULL,
			section_id BIGINT(20) UNSIGNED NOT NULL,
			roll_no VARCHAR(50) NOT NULL,
			enrollment_id VARCHAR(50) NOT NULL,
			full_name VARCHAR(191) NOT NULL,
			dob DATE DEFAULT NULL,
			gender VARCHAR(20) NOT NULL DEFAULT '',
			blood_group VARCHAR(10) NOT NULL DEFAULT '',
			father_name VARCHAR(191) NOT NULL DEFAULT '',
			mother_name VARCHAR(191) NOT NULL DEFAULT '',
			email VARCHAR(191) NOT NULL DEFAULT '',
			mobile VARCHAR(50) NOT NULL DEFAULT '',
			address TEXT NOT NULL,
			photo_url TEXT NOT NULL,
			parent_user_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			created_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY enrollment_id (enrollment_id),
			KEY user_id (user_id),
			KEY class_section (class_id, section_id),
			KEY session_id (session_id)
		) {$charset_collate};";

		$queries[] = "CREATE TABLE {$teachers} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			user_id BIGINT(20) UNSIGNED NOT NULL,
			branch_id BIGINT(20) UNSIGNED NOT NULL,
			full_name VARCHAR(191) NOT NULL,
			email VARCHAR(191) NOT NULL DEFAULT '',
			mobile VARCHAR(50) NOT NULL DEFAULT '',
			subjects LONGTEXT NOT NULL,
			created_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			KEY user_id (user_id),
			KEY branch_id (branch_id)
		) {$charset_collate};";

		$queries[] = "CREATE TABLE {$admissions} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			branch_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			session_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			class_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			full_name VARCHAR(191) NOT NULL,
			dob DATE DEFAULT NULL,
			gender VARCHAR(20) NOT NULL DEFAULT '',
			blood_group VARCHAR(10) NOT NULL DEFAULT '',
			father_name VARCHAR(191) NOT NULL DEFAULT '',
			mother_name VARCHAR(191) NOT NULL DEFAULT '',
			email VARCHAR(191) NOT NULL DEFAULT '',
			mobile VARCHAR(50) NOT NULL DEFAULT '',
			address TEXT NOT NULL,
			photo_url TEXT NOT NULL,
			document_url TEXT NOT NULL,
			status VARCHAR(20) NOT NULL DEFAULT 'pending',
			notes TEXT NOT NULL,
			created_at DATETIME NOT NULL,
			processed_at DATETIME DEFAULT NULL,
			PRIMARY KEY  (id),
			KEY status (status),
			KEY branch_id (branch_id)
		) {$charset_collate};";

		$queries[] = "CREATE TABLE {$fee_types} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			branch_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			name VARCHAR(191) NOT NULL,
			default_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
			frequency VARCHAR(50) NOT NULL DEFAULT 'one_time',
			created_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			KEY branch_id (branch_id)
		) {$charset_collate};";

		$queries[] = "CREATE TABLE {$invoices} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			invoice_number VARCHAR(50) NOT NULL,
			branch_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			session_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			student_id BIGINT(20) UNSIGNED NOT NULL,
			fee_type_id BIGINT(20) UNSIGNED NOT NULL,
			amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
			paid_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
			due_date DATE DEFAULT NULL,
			status VARCHAR(20) NOT NULL DEFAULT 'unpaid',
			notes TEXT NOT NULL,
			created_at DATETIME NOT NULL,
			updated_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY invoice_number (invoice_number),
			KEY student_id (student_id),
			KEY status (status)
		) {$charset_collate};";

		$queries[] = "CREATE TABLE {$payments} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			invoice_id BIGINT(20) UNSIGNED NOT NULL,
			amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
			method VARCHAR(50) NOT NULL DEFAULT 'manual',
			transaction_ref VARCHAR(191) NOT NULL DEFAULT '',
			paid_at DATETIME NOT NULL,
			recorded_by BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			notes TEXT NOT NULL,
			PRIMARY KEY  (id),
			KEY invoice_id (invoice_id)
		) {$charset_collate};";

		$queries[] = "CREATE TABLE {$attendance} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			student_id BIGINT(20) UNSIGNED NOT NULL,
			class_id BIGINT(20) UNSIGNED NOT NULL,
			section_id BIGINT(20) UNSIGNED NOT NULL,
			session_id BIGINT(20) UNSIGNED NOT NULL,
			date DATE NOT NULL,
			status VARCHAR(20) NOT NULL DEFAULT 'present',
			marked_by BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			created_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY student_date (student_id, date),
			KEY class_section_date (class_id, section_id, date)
		) {$charset_collate};";

		$queries[] = "CREATE TABLE {$exams} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			branch_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			session_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			class_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			section_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			name VARCHAR(191) NOT NULL,
			start_date DATE DEFAULT NULL,
			end_date DATE DEFAULT NULL,
			subjects LONGTEXT NOT NULL,
			schedule LONGTEXT NOT NULL,
			is_published TINYINT(1) NOT NULL DEFAULT 0,
			created_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			KEY class_section (class_id, section_id)
		) {$charset_collate};";

		$queries[] = "CREATE TABLE {$marks} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			exam_id BIGINT(20) UNSIGNED NOT NULL,
			student_id BIGINT(20) UNSIGNED NOT NULL,
			subject VARCHAR(191) NOT NULL,
			marks_obtained DECIMAL(6,2) NOT NULL DEFAULT 0.00,
			max_marks DECIMAL(6,2) NOT NULL DEFAULT 100.00,
			created_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			UNIQUE KEY exam_student_subject (exam_id, student_id, subject),
			KEY student_id (student_id)
		) {$charset_collate};";

		$queries[] = "CREATE TABLE {$lms_materials} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			branch_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			class_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			section_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			subject VARCHAR(191) NOT NULL DEFAULT '',
			type VARCHAR(20) NOT NULL DEFAULT 'video',
			title VARCHAR(191) NOT NULL,
			description TEXT NOT NULL,
			youtube_url TEXT NOT NULL,
			file_url TEXT NOT NULL,
			created_by BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			created_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			KEY class_section (class_id, section_id)
		) {$charset_collate};";

		foreach ( $queries as $sql ) {
			dbDelta( $sql );
		}

		update_option( 'make_school_db_version', MAKE_SCHOOL_DB_VERSION );
	}

	/**
	 * Drops every plugin table. Used by uninstall hook.
	 *
	 * @return void
	 */
	public static function drop_tables() {
		global $wpdb;
		$tables = array(
			'branches', 'sessions', 'classes', 'sections', 'students', 'teachers',
			'admissions', 'fee_types', 'invoices', 'payments', 'attendance',
			'exams', 'marks', 'lms_materials',
		);
		foreach ( $tables as $key ) {
			$table = self::table( $key );
			$wpdb->query( "DROP TABLE IF EXISTS {$table}" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		}
	}
}
