<?php
/**
 * Plugin deactivation handler.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Make_School_Deactivator.
 *
 * Runs on plugin deactivation. Tables and roles are intentionally preserved
 * (only removed via uninstall.php).
 */
class Make_School_Deactivator {

	/**
	 * Deactivation entry point.
	 *
	 * @return void
	 */
	public static function deactivate() {
		flush_rewrite_rules();
	}
}
