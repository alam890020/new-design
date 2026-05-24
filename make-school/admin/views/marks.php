<?php
/**
 * Marks entry view.
 *
 * @var array $exams
 * @var int   $exam_id
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap ms-admin-wrap">
	<h1><?php esc_html_e( 'Marks Entry', 'make-school' ); ?></h1>

	<div class="ms-card">
		<form method="get" action="">
			<input type="hidden" name="page" value="make-school-marks" />
			<label><?php esc_html_e( 'Choose an exam:', 'make-school' ); ?>
				<select name="exam_id" onchange="this.form.submit()">
					<option value="0">—</option>
					<?php foreach ( $exams as $e ) : ?>
						<option value="<?php echo (int) $e->id; ?>" <?php selected( (int) $exam_id === (int) $e->id ); ?>><?php echo esc_html( $e->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
		</form>
	</div>

	<?php if ( $exam_id > 0 ) : ?>
	<div class="ms-card">
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="ms-marks-form">
			<?php wp_nonce_field( 'make_school_save_marks' ); ?>
			<input type="hidden" name="action" value="make_school_save_marks" />
			<input type="hidden" name="exam_id" value="<?php echo (int) $exam_id; ?>" />

			<div id="ms-marks-grid" data-exam="<?php echo (int) $exam_id; ?>"><p><?php esc_html_e( 'Loading roster…', 'make-school' ); ?></p></div>

			<p><button class="button button-primary"><?php esc_html_e( 'Save All Marks', 'make-school' ); ?></button></p>
		</form>
	</div>
	<?php endif; ?>
</div>
