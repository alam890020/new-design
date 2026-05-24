<?php
/**
 * Uninstall handler for MAKE SCHOOL.
 *
 * Drops all tables, options and roles when the plugin is deleted from WordPress.
 *
 * @package MakeSchool
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Pull in helpers we need to drop tables and remove roles.
require_once plugin_dir_path( __FILE__ ) . 'includes/class-make-school-db.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-make-school-roles.php';

if ( class_exists( 'Make_School_DB' ) ) {
	Make_School_DB::drop_tables();
}
if ( class_exists( 'Make_School_Roles' ) ) {
	Make_School_Roles::remove_roles();
}

$options = array(
	'make_school_db_version',
	'make_school_school_name',
	'make_school_currency_symbol',
	'make_school_school_address',
	'make_school_school_logo',
	'make_school_login_page_id',
	'make_school_admission_page_id',
	'make_school_student_dashboard_page_id',
	'make_school_teacher_dashboard_page_id',
	'make_school_parent_dashboard_page_id',
);
foreach ( $options as $opt ) {
	delete_option( $opt );
}
