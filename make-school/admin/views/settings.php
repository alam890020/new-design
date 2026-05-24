<?php
/**
 * Settings view.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap ms-admin-wrap">
	<h1><?php esc_html_e( 'MAKE SCHOOL Settings', 'make-school' ); ?></h1>

	<div class="ms-card" style="max-width:780px">
		<form method="post" action="">
			<?php wp_nonce_field( 'make_school_settings', 'make_school_settings_nonce' ); ?>

			<p><label><?php esc_html_e( 'School Name', 'make-school' ); ?></label>
				<input type="text" name="school_name" class="regular-text" value="<?php echo esc_attr( get_option( 'make_school_school_name', get_bloginfo( 'name' ) ) ); ?>" /></p>

			<p><label><?php esc_html_e( 'Currency Symbol', 'make-school' ); ?></label>
				<input type="text" name="currency_symbol" value="<?php echo esc_attr( get_option( 'make_school_currency_symbol', '$' ) ); ?>" /></p>

			<p><label><?php esc_html_e( 'School Address', 'make-school' ); ?></label>
				<textarea name="school_address" rows="3" class="large-text"><?php echo esc_textarea( get_option( 'make_school_school_address', '' ) ); ?></textarea></p>

			<p><label><?php esc_html_e( 'School Logo URL', 'make-school' ); ?></label>
				<input type="text" name="school_logo" class="regular-text ms-media-input" value="<?php echo esc_attr( get_option( 'make_school_school_logo', '' ) ); ?>" />
				<button type="button" class="button ms-media-pick"><?php esc_html_e( 'Choose Image', 'make-school' ); ?></button></p>

			<p><button class="button button-primary"><?php esc_html_e( 'Save Settings', 'make-school' ); ?></button></p>
		</form>
	</div>

	<div class="ms-card" style="max-width:780px">
		<h2><?php esc_html_e( 'Pages', 'make-school' ); ?></h2>
		<p><?php esc_html_e( 'Pages auto-created on activation. Edit them in WordPress > Pages.', 'make-school' ); ?></p>
		<table class="widefat striped">
			<tbody>
				<tr><td><?php esc_html_e( 'Login Page', 'make-school' ); ?></td><td><?php echo esc_url( Make_School_Helper::get_page_url( 'make_school_login_page_id' ) ); ?></td></tr>
				<tr><td><?php esc_html_e( 'Admission Page', 'make-school' ); ?></td><td><?php echo esc_url( Make_School_Helper::get_page_url( 'make_school_admission_page_id' ) ); ?></td></tr>
				<tr><td><?php esc_html_e( 'Student Dashboard', 'make-school' ); ?></td><td><?php echo esc_url( Make_School_Helper::get_page_url( 'make_school_student_dashboard_page_id' ) ); ?></td></tr>
				<tr><td><?php esc_html_e( 'Teacher Dashboard', 'make-school' ); ?></td><td><?php echo esc_url( Make_School_Helper::get_page_url( 'make_school_teacher_dashboard_page_id' ) ); ?></td></tr>
				<tr><td><?php esc_html_e( 'Parent Dashboard', 'make-school' ); ?></td><td><?php echo esc_url( Make_School_Helper::get_page_url( 'make_school_parent_dashboard_page_id' ) ); ?></td></tr>
			</tbody>
		</table>
	</div>
</div>
