<?php
/**
 * Custom login form view.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$error = '';
if ( isset( $_GET['ms_login'] ) && 'error' === $_GET['ms_login'] && ! empty( $_GET['msg'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$error = sanitize_text_field( wp_unslash( $_GET['msg'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
}
$logo = get_option( 'make_school_school_logo', '' );
?>
<div class="ms-auth-wrap">
	<div class="ms-auth-card">
		<?php if ( $logo ) : ?>
			<img src="<?php echo esc_url( $logo ); ?>" alt="" class="ms-auth-logo" />
		<?php endif; ?>
		<h2 class="ms-auth-title"><?php echo esc_html( get_option( 'make_school_school_name', get_bloginfo( 'name' ) ) ); ?></h2>
		<p class="ms-auth-sub"><?php esc_html_e( 'Sign in to your school portal', 'make-school' ); ?></p>

		<?php if ( $error ) : ?>
			<div class="ms-notice ms-notice-error"><?php echo esc_html( $error ); ?></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="ms-form ms-auth-form">
			<?php wp_nonce_field( 'make_school_login', 'make_school_login_nonce' ); ?>
			<input type="hidden" name="action" value="make_school_login" />

			<label class="ms-field">
				<span><?php esc_html_e( 'Username or Email', 'make-school' ); ?></span>
				<input type="text" name="log" required autocomplete="username" />
			</label>

			<label class="ms-field">
				<span><?php esc_html_e( 'Password', 'make-school' ); ?></span>
				<input type="password" name="pwd" required autocomplete="current-password" />
			</label>

			<label class="ms-checkbox">
				<input type="checkbox" name="rememberme" value="1" /> <?php esc_html_e( 'Remember me', 'make-school' ); ?>
			</label>

			<button type="submit" class="ms-btn ms-btn-primary ms-btn-block"><?php esc_html_e( 'Sign In', 'make-school' ); ?></button>
		</form>

		<p class="ms-auth-foot">
			<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Forgot password?', 'make-school' ); ?></a>
			<span class="ms-sep">&middot;</span>
			<a href="<?php echo esc_url( Make_School_Helper::get_page_url( 'make_school_admission_page_id' ) ); ?>"><?php esc_html_e( 'Apply for admission', 'make-school' ); ?></a>
		</p>
	</div>
</div>
