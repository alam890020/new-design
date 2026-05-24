<?php
/**
 * Frontend admission form.
 *
 * @var array $classes
 * @var array $branches
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$state = isset( $_GET['ms_admission'] ) ? sanitize_key( wp_unslash( $_GET['ms_admission'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$msg   = isset( $_GET['msg'] ) ? sanitize_text_field( wp_unslash( $_GET['msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>
<div class="ms-public-wrap">
	<div class="ms-card ms-card-wide">
		<h2 class="ms-section-title"><?php esc_html_e( 'Online Admission Application', 'make-school' ); ?></h2>
		<p class="ms-muted"><?php esc_html_e( 'Please fill all required fields. Our team will review your application and contact you.', 'make-school' ); ?></p>

		<?php if ( 'success' === $state ) : ?>
			<div class="ms-notice ms-notice-success"><?php esc_html_e( 'Your application has been submitted. We will email you once it is reviewed.', 'make-school' ); ?></div>
		<?php elseif ( 'error' === $state && $msg ) : ?>
			<div class="ms-notice ms-notice-error"><?php echo esc_html( $msg ); ?></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" class="ms-form ms-grid-form">
			<?php wp_nonce_field( 'make_school_admission', 'make_school_admission_nonce' ); ?>
			<input type="hidden" name="action" value="make_school_submit_admission" />

			<label class="ms-field">
				<span><?php esc_html_e( 'Full Name', 'make-school' ); ?> *</span>
				<input type="text" name="full_name" required maxlength="190" />
			</label>

			<label class="ms-field">
				<span><?php esc_html_e( 'Date of Birth', 'make-school' ); ?></span>
				<input type="date" name="dob" />
			</label>

			<label class="ms-field">
				<span><?php esc_html_e( 'Gender', 'make-school' ); ?></span>
				<select name="gender">
					<option value=""><?php esc_html_e( '— Select —', 'make-school' ); ?></option>
					<option value="male"><?php esc_html_e( 'Male', 'make-school' ); ?></option>
					<option value="female"><?php esc_html_e( 'Female', 'make-school' ); ?></option>
					<option value="other"><?php esc_html_e( 'Other', 'make-school' ); ?></option>
				</select>
			</label>

			<label class="ms-field">
				<span><?php esc_html_e( 'Blood Group', 'make-school' ); ?></span>
				<select name="blood_group">
					<option value="">—</option>
					<?php foreach ( array( 'A+','A-','B+','B-','AB+','AB-','O+','O-' ) as $bg ) : ?>
						<option value="<?php echo esc_attr( $bg ); ?>"><?php echo esc_html( $bg ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>

			<label class="ms-field">
				<span><?php esc_html_e( 'Father\'s Name', 'make-school' ); ?></span>
				<input type="text" name="father_name" maxlength="190" />
			</label>

			<label class="ms-field">
				<span><?php esc_html_e( 'Mother\'s Name', 'make-school' ); ?></span>
				<input type="text" name="mother_name" maxlength="190" />
			</label>

			<label class="ms-field">
				<span><?php esc_html_e( 'Email', 'make-school' ); ?> *</span>
				<input type="email" name="email" required />
			</label>

			<label class="ms-field">
				<span><?php esc_html_e( 'Mobile Number', 'make-school' ); ?> *</span>
				<input type="text" name="mobile" required />
			</label>

			<label class="ms-field ms-field-wide">
				<span><?php esc_html_e( 'Address', 'make-school' ); ?></span>
				<textarea name="address" rows="2"></textarea>
			</label>

			<label class="ms-field">
				<span><?php esc_html_e( 'Apply for Class', 'make-school' ); ?> *</span>
				<select name="class_id" required>
					<option value="0"><?php esc_html_e( '— Select Class —', 'make-school' ); ?></option>
					<?php foreach ( $classes as $c ) : ?>
						<option value="<?php echo (int) $c->id; ?>"><?php echo esc_html( $c->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>

			<?php if ( ! empty( $branches ) ) : ?>
			<label class="ms-field">
				<span><?php esc_html_e( 'Branch', 'make-school' ); ?></span>
				<select name="branch_id">
					<option value="0"><?php esc_html_e( '— Any —', 'make-school' ); ?></option>
					<?php foreach ( $branches as $b ) : ?>
						<option value="<?php echo (int) $b->id; ?>"><?php echo esc_html( $b->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<?php endif; ?>

			<label class="ms-field">
				<span><?php esc_html_e( 'Photo', 'make-school' ); ?></span>
				<input type="file" name="photo" accept="image/*" />
			</label>

			<label class="ms-field">
				<span><?php esc_html_e( 'Document (PDF/Image)', 'make-school' ); ?></span>
				<input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" />
			</label>

			<div class="ms-field ms-field-wide ms-form-actions">
				<button type="submit" class="ms-btn ms-btn-primary"><?php esc_html_e( 'Submit Application', 'make-school' ); ?></button>
			</div>
		</form>
	</div>
</div>
