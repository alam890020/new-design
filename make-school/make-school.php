<?php
/**
 * Plugin Name:       MAKE SCHOOL
 * Plugin URI:        https://example.com/make-school
 * Description:       Enterprise-grade School Management System for WordPress: Multi-branch, Admissions, Fees & Invoicing, Attendance, Exams, Report Cards, and built-in LMS.
 * Version:           1.0.0
 * Requires at least: 5.6
 * Requires PHP:      7.4
 * Author:            MAKE SCHOOL Team
 * Author URI:        https://example.com
 * License:           GPL-2.0+
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       make-school
 * Domain Path:       /languages
 *
 * @package MakeSchool
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin constants.
 */
define( 'MAKE_SCHOOL_VERSION', '1.0.0' );
define( 'MAKE_SCHOOL_PLUGIN_FILE', __FILE__ );
define( 'MAKE_SCHOOL_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'MAKE_SCHOOL_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'MAKE_SCHOOL_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
define( 'MAKE_SCHOOL_DB_VERSION', '1.0.0' );

/**
 * Load all required class files.
 */
require_once MAKE_SCHOOL_PLUGIN_DIR . 'includes/class-make-school-db.php';
require_once MAKE_SCHOOL_PLUGIN_DIR . 'includes/class-make-school-roles.php';
require_once MAKE_SCHOOL_PLUGIN_DIR . 'includes/class-make-school-activator.php';
require_once MAKE_SCHOOL_PLUGIN_DIR . 'includes/class-make-school-deactivator.php';
require_once MAKE_SCHOOL_PLUGIN_DIR . 'includes/class-make-school-helper.php';
require_once MAKE_SCHOOL_PLUGIN_DIR . 'includes/class-make-school-branches.php';
require_once MAKE_SCHOOL_PLUGIN_DIR . 'includes/class-make-school-sessions.php';
require_once MAKE_SCHOOL_PLUGIN_DIR . 'includes/class-make-school-classes.php';
require_once MAKE_SCHOOL_PLUGIN_DIR . 'includes/class-make-school-admission.php';
require_once MAKE_SCHOOL_PLUGIN_DIR . 'includes/class-make-school-login.php';
require_once MAKE_SCHOOL_PLUGIN_DIR . 'includes/class-make-school-fees.php';
require_once MAKE_SCHOOL_PLUGIN_DIR . 'includes/class-make-school-attendance.php';
require_once MAKE_SCHOOL_PLUGIN_DIR . 'includes/class-make-school-exams.php';
require_once MAKE_SCHOOL_PLUGIN_DIR . 'includes/class-make-school-lms.php';
require_once MAKE_SCHOOL_PLUGIN_DIR . 'includes/class-make-school-shortcodes.php';
require_once MAKE_SCHOOL_PLUGIN_DIR . 'admin/class-make-school-admin.php';
require_once MAKE_SCHOOL_PLUGIN_DIR . 'public/class-make-school-public.php';

/**
 * Activation hook.
 *
 * @return void
 */
function make_school_activate() {
	Make_School_Activator::activate();
}
register_activation_hook( __FILE__, 'make_school_activate' );

/**
 * Deactivation hook.
 *
 * @return void
 */
function make_school_deactivate() {
	Make_School_Deactivator::deactivate();
}
register_deactivation_hook( __FILE__, 'make_school_deactivate' );

/**
 * Main plugin bootstrap class.
 */
final class Make_School {

	/**
	 * Singleton instance.
	 *
	 * @var Make_School|null
	 */
	private static $instance = null;

	/**
	 * Returns the singleton instance.
	 *
	 * @return Make_School
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor: hooks initialization.
	 */
	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );
		add_action( 'plugins_loaded', array( $this, 'maybe_upgrade_db' ) );
		add_action( 'init', array( $this, 'init_modules' ), 5 );
	}

	/**
	 * Load plugin translations.
	 *
	 * @return void
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'make-school',
			false,
			dirname( MAKE_SCHOOL_PLUGIN_BASENAME ) . '/languages/'
		);
	}

	/**
	 * Run database upgrades when plugin version changes.
	 *
	 * @return void
	 */
	public function maybe_upgrade_db() {
		$installed = get_option( 'make_school_db_version' );
		if ( $installed !== MAKE_SCHOOL_DB_VERSION ) {
			Make_School_DB::create_tables();
			update_option( 'make_school_db_version', MAKE_SCHOOL_DB_VERSION );
		}
	}

	/**
	 * Initialize modules and admin/public bootstrap.
	 *
	 * @return void
	 */
	public function init_modules() {
		Make_School_Branches::instance();
		Make_School_Sessions::instance();
		Make_School_Classes::instance();
		Make_School_Admission::instance();
		Make_School_Login::instance();
		Make_School_Fees::instance();
		Make_School_Attendance::instance();
		Make_School_Exams::instance();
		Make_School_LMS::instance();
		Make_School_Shortcodes::instance();

		if ( is_admin() ) {
			Make_School_Admin::instance();
		}

		Make_School_Public::instance();
	}
}

/**
 * Bootstrap the plugin.
 *
 * @return Make_School
 */
function make_school() {
	return Make_School::instance();
}
make_school();
