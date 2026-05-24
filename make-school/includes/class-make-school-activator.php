<?php
/**
 * Plugin activation handler.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_Activator.
 *
 * Runs once on plugin activation: creates schemas, registers roles,
 * creates the front-end dashboard pages, and seeds default options.
 */
class Make_School_Activator {

	/**
	 * Activation entry point.
	 *
	 * @return void
	 */
	public static function activate() {
		Make_School_DB::create_tables();
		Make_School_Roles::add_roles();
		self::create_dashboard_pages();
		self::seed_defaults();
		flush_rewrite_rules();
	}

	/**
	 * Creates frontend pages used for role-based redirection if they don't exist.
	 *
	 * @return void
	 */
	private static function create_dashboard_pages() {
		$pages = array(
			'make_school_login_page_id'             => array(
				'title'   => __( 'School Login', 'make-school' ),
				'slug'    => 'school-login',
				'content' => '[make_school_login_form]',
			),
			'make_school_admission_page_id'         => array(
				'title'   => __( 'Online Admission', 'make-school' ),
				'slug'    => 'online-admission',
				'content' => '[make_school_admission_form]',
			),
			'make_school_student_dashboard_page_id' => array(
				'title'   => __( 'Student Dashboard', 'make-school' ),
				'slug'    => 'student-dashboard',
				'content' => '[make_school_student_dashboard]',
			),
			'make_school_teacher_dashboard_page_id' => array(
				'title'   => __( 'Teacher Dashboard', 'make-school' ),
				'slug'    => 'teacher-dashboard',
				'content' => '[make_school_teacher_dashboard]',
			),
			'make_school_parent_dashboard_page_id'  => array(
				'title'   => __( 'Parent Dashboard', 'make-school' ),
				'slug'    => 'parent-dashboard',
				'content' => '[make_school_parent_dashboard]',
			),
		);

		foreach ( $pages as $option_key => $page ) {
			$existing_id = (int) get_option( $option_key );
			if ( $existing_id && get_post( $existing_id ) ) {
				continue;
			}

			$existing = get_page_by_path( $page['slug'] );
			if ( $existing ) {
				update_option( $option_key, (int) $existing->ID );
				continue;
			}

			$id = wp_insert_post(
				array(
					'post_title'   => $page['title'],
					'post_name'    => $page['slug'],
					'post_content' => $page['content'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
				),
				true
			);

			if ( ! is_wp_error( $id ) ) {
				update_option( $option_key, (int) $id );
			}
		}
	}

	/**
	 * Seeds default fee types and options on first activation.
	 *
	 * @return void
	 */
	private static function seed_defaults() {
		global $wpdb;

		// Default options.
		if ( ! get_option( 'make_school_currency_symbol' ) ) {
			update_option( 'make_school_currency_symbol', '$' );
		}
		if ( ! get_option( 'make_school_school_name' ) ) {
			update_option( 'make_school_school_name', get_bloginfo( 'name' ) );
		}

		$fee_types_table = Make_School_DB::table( 'fee_types' );
		$existing        = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$fee_types_table}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		if ( 0 === $existing ) {
			$now      = current_time( 'mysql' );
			$defaults = array(
				array( 'Tuition Fee', 100.00, 'monthly' ),
				array( 'Admission Fee', 250.00, 'one_time' ),
				array( 'Transport Fee', 50.00, 'monthly' ),
				array( 'Exam Fee', 75.00, 'one_time' ),
			);
			foreach ( $defaults as $fee ) {
				$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
					$fee_types_table,
					array(
						'branch_id'      => 0,
						'name'           => $fee[0],
						'default_amount' => $fee[1],
						'frequency'      => $fee[2],
						'created_at'     => $now,
					),
					array( '%d', '%s', '%f', '%s', '%s' )
				);
			}
		}
	}
}
