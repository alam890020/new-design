<?php
/**
 * Common helper utilities for MAKE SCHOOL.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_Helper.
 *
 * Static formatters, role checks, and lookup helpers used across modules.
 */
class Make_School_Helper {

	/**
	 * Returns the configured currency symbol.
	 *
	 * @return string
	 */
	public static function currency() {
		return (string) get_option( 'make_school_currency_symbol', '$' );
	}

	/**
	 * Formats a numeric amount as currency.
	 *
	 * @param float|string $amount Amount.
	 * @return string
	 */
	public static function format_money( $amount ) {
		return self::currency() . number_format( (float) $amount, 2 );
	}

	/**
	 * Returns the page URL for a stored option-id page.
	 *
	 * @param string $option_key Option key holding the page id.
	 * @return string
	 */
	public static function get_page_url( $option_key ) {
		$id = (int) get_option( $option_key );
		if ( $id ) {
			$url = get_permalink( $id );
			if ( $url ) {
				return $url;
			}
		}
		return home_url( '/' );
	}

	/**
	 * True if the current user has any of the supplied roles.
	 *
	 * @param array $roles Role slugs.
	 * @return bool
	 */
	public static function user_has_role( $roles ) {
		if ( ! is_user_logged_in() ) {
			return false;
		}
		$user = wp_get_current_user();
		foreach ( (array) $roles as $role ) {
			if ( in_array( $role, (array) $user->roles, true ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Fetch the current academic session row.
	 *
	 * @return object|null
	 */
	public static function get_current_session() {
		global $wpdb;
		$table = Make_School_DB::table( 'sessions' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return $wpdb->get_row( "SELECT * FROM {$table} WHERE is_current = 1 ORDER BY id DESC LIMIT 1" );
	}

	/**
	 * Returns all branches.
	 *
	 * @return array
	 */
	public static function get_branches() {
		global $wpdb;
		$table = Make_School_DB::table( 'branches' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return $wpdb->get_results( "SELECT * FROM {$table} ORDER BY name ASC" );
	}

	/**
	 * Returns all classes (optionally scoped by branch).
	 *
	 * @param int $branch_id Optional branch.
	 * @return array
	 */
	public static function get_classes( $branch_id = 0 ) {
		global $wpdb;
		$table = Make_School_DB::table( 'classes' );
		if ( $branch_id > 0 ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			return $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table} WHERE branch_id = %d ORDER BY name ASC", $branch_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		}
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		return $wpdb->get_results( "SELECT * FROM {$table} ORDER BY name ASC" );
	}

	/**
	 * Returns sections for a class.
	 *
	 * @param int $class_id Class id.
	 * @return array
	 */
	public static function get_sections( $class_id ) {
		global $wpdb;
		$class_id = (int) $class_id;
		$table    = Make_School_DB::table( 'sections' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table} WHERE class_id = %d ORDER BY name ASC", $class_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}

	/**
	 * Loads the student row for a user.
	 *
	 * @param int $user_id User id.
	 * @return object|null
	 */
	public static function get_student_by_user( $user_id ) {
		global $wpdb;
		$user_id = (int) $user_id;
		$table   = Make_School_DB::table( 'students' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE user_id = %d LIMIT 1", $user_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}

	/**
	 * Loads the parent's child student records.
	 *
	 * @param int $user_id Parent user id.
	 * @return array
	 */
	public static function get_students_by_parent( $user_id ) {
		global $wpdb;
		$user_id = (int) $user_id;
		$table   = Make_School_DB::table( 'students' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table} WHERE parent_user_id = %d", $user_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}

	/**
	 * Get a class row.
	 *
	 * @param int $class_id Class id.
	 * @return object|null
	 */
	public static function get_class( $class_id ) {
		global $wpdb;
		$class_id = (int) $class_id;
		$table    = Make_School_DB::table( 'classes' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $class_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}

	/**
	 * Get a section row.
	 *
	 * @param int $section_id Section id.
	 * @return object|null
	 */
	public static function get_section( $section_id ) {
		global $wpdb;
		$section_id = (int) $section_id;
		$table      = Make_School_DB::table( 'sections' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $section_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}

	/**
	 * Get a branch row.
	 *
	 * @param int $branch_id Branch id.
	 * @return object|null
	 */
	public static function get_branch( $branch_id ) {
		global $wpdb;
		$branch_id = (int) $branch_id;
		$table     = Make_School_DB::table( 'branches' );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d", $branch_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}

	/**
	 * Convert a numeric percentage to a letter grade.
	 *
	 * @param float $percent Percentage 0-100.
	 * @return string
	 */
	public static function percent_to_grade( $percent ) {
		$percent = (float) $percent;
		if ( $percent >= 90 ) {
			return 'A+';
		}
		if ( $percent >= 80 ) {
			return 'A';
		}
		if ( $percent >= 70 ) {
			return 'B+';
		}
		if ( $percent >= 60 ) {
			return 'B';
		}
		if ( $percent >= 50 ) {
			return 'C';
		}
		if ( $percent >= 40 ) {
			return 'D';
		}
		return 'F';
	}

	/**
	 * Generates a unique enrollment id.
	 *
	 * @return string
	 */
	public static function generate_enrollment_id() {
		global $wpdb;
		$table = Make_School_DB::table( 'students' );
		do {
			$candidate = 'STU-' . gmdate( 'Y' ) . '-' . wp_generate_password( 6, false, false );
			$candidate = strtoupper( $candidate );
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$exists = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE enrollment_id = %s", $candidate ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		} while ( $exists );
		return $candidate;
	}

	/**
	 * Generates a unique invoice number.
	 *
	 * @return string
	 */
	public static function generate_invoice_number() {
		global $wpdb;
		$table = Make_School_DB::table( 'invoices' );
		do {
			$candidate = 'INV-' . gmdate( 'Ymd' ) . '-' . wp_generate_password( 5, false, false );
			$candidate = strtoupper( $candidate );
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$exists = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$table} WHERE invoice_number = %s", $candidate ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		} while ( $exists );
		return $candidate;
	}

	/**
	 * Renders a notice box (used by admin/public views).
	 *
	 * @param string $type Type: success, error, warning, info.
	 * @param string $message HTML escaped message.
	 * @return void
	 */
	public static function render_notice( $type, $message ) {
		$type    = in_array( $type, array( 'success', 'error', 'warning', 'info' ), true ) ? $type : 'info';
		$message = wp_kses_post( $message );
		echo '<div class="ms-notice ms-notice-' . esc_attr( $type ) . '">' . $message . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
