<?php
/**
 * Exams admin view.
 *
 * @var array       $rows
 * @var object|null $editing
 * @var array       $classes
 * @var array       $branches
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap ms-admin-wrap">
	<h1><?php esc_html_e( 'Exam Manager', 'make-school' ); ?></h1>

	<div class="ms-row">
		<div class="ms-col ms-col-1of3">
			<div class="ms-card">
				<h2><?php echo $editing ? esc_html__( 'Edit Exam', 'make-school' ) : esc_html__( 'Add Exam', 'make-school' ); ?></h2>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'make_school_save_exam' ); ?>
					<input type="hidden" name="action" value="make_school_save_exam" />
					<input type="hidden" name="id" value="<?php echo $editing ? (int) $editing->id : 0; ?>" />

					<p><label><?php esc_html_e( 'Branch', 'make-school' ); ?></label>
						<select name="branch_id">
							<option value="0">—</option>
							<?php foreach ( $branches as $b ) : ?>
								<option value="<?php echo (int) $b->id; ?>" <?php selected( $editing && (int) $editing->branch_id === (int) $b->id ); ?>><?php echo esc_html( $b->name ); ?></option>
							<?php endforeach; ?>
						</select></p>

					<p><label><?php esc_html_e( 'Class', 'make-school' ); ?> <span class="required">*</span></label>
						<select name="class_id" class="ms-class-select" required>
							<option value="0">—</option>
							<?php foreach ( $classes as $c ) : ?>
								<option value="<?php echo (int) $c->id; ?>" <?php selected( $editing && (int) $editing->class_id === (int) $c->id ); ?>><?php echo esc_html( $c->name ); ?></option>
							<?php endforeach; ?>
						</select></p>

					<p><label><?php esc_html_e( 'Section', 'make-school' ); ?></label>
						<select name="section_id" class="ms-section-select">
							<option value="0">—</option>
						</select></p>

					<p><label><?php esc_html_e( 'Exam Name', 'make-school' ); ?> <span class="required">*</span></label>
						<input type="text" name="name" required class="regular-text" value="<?php echo $editing ? esc_attr( $editing->name ) : ''; ?>" /></p>

					<p><label><?php esc_html_e( 'Start Date', 'make-school' ); ?></label>
						<input type="date" name="start_date" value="<?php echo $editing ? esc_attr( $editing->start_date ) : ''; ?>" /></p>
					<p><label><?php esc_html_e( 'End Date', 'make-school' ); ?></label>
						<input type="date" name="end_date" value="<?php echo $editing ? esc_attr( $editing->end_date ) : ''; ?>" /></p>

					<p><label><?php esc_html_e( 'Subjects (one per line)', 'make-school' ); ?></label>
						<textarea name="subjects" rows="4" class="large-text"><?php
						if ( $editing ) {
							$subs = json_decode( $editing->subjects, true );
							if ( is_array( $subs ) ) {
								echo esc_textarea( implode( "\n", $subs ) );
							}
						}
						?></textarea></p>

					<p><label><?php esc_html_e( 'Schedule / Timings', 'make-school' ); ?></label>
						<textarea name="schedule" rows="4" class="large-text" placeholder="<?php esc_attr_e( 'e.g. Math - 25 May 2026 9:00 AM', 'make-school' ); ?>"><?php echo $editing ? esc_textarea( $editing->schedule ) : ''; ?></textarea></p>

					<p><button class="button button-primary"><?php echo $editing ? esc_html__( 'Update Exam', 'make-school' ) : esc_html__( 'Add Exam', 'make-school' ); ?></button></p>
				</form>
			</div>
		</div>

		<div class="ms-col ms-col-2of3">
			<div class="ms-card">
				<h2><?php esc_html_e( 'All Exams', 'make-school' ); ?></h2>
				<table class="widefat striped">
					<thead><tr><th>#</th><th><?php esc_html_e( 'Name', 'make-school' ); ?></th><th><?php esc_html_e( 'Class', 'make-school' ); ?></th><th><?php esc_html_e( 'Schedule', 'make-school' ); ?></th><th><?php esc_html_e( 'Status', 'make-school' ); ?></th><th></th></tr></thead>
					<tbody>
					<?php if ( empty( $rows ) ) : ?>
						<tr><td colspan="6"><?php esc_html_e( 'No exams yet.', 'make-school' ); ?></td></tr>
					<?php else : foreach ( $rows as $r ) :
						$cls = (int) $r->class_id ? Make_School_Helper::get_class( (int) $r->class_id ) : null;
					?>
						<tr>
							<td><?php echo esc_html( $r->id ); ?></td>
							<td><strong><?php echo esc_html( $r->name ); ?></strong></td>
							<td><?php echo esc_html( $cls ? $cls->name : '-' ); ?></td>
							<td><?php echo esc_html( $r->start_date ); ?> &rarr; <?php echo esc_html( $r->end_date ); ?></td>
							<td>
								<?php if ( (int) $r->is_published === 1 ) : ?>
									<span class="ms-pill ms-pill-active"><?php esc_html_e( 'Published', 'make-school' ); ?></span>
								<?php else : ?>
									<span class="ms-pill ms-pill-inactive"><?php esc_html_e( 'Draft', 'make-school' ); ?></span>
								<?php endif; ?>
							</td>
							<td>
								<a class="button button-small" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=make_school_publish_exam&id=' . (int) $r->id ), 'make_school_publish_exam_' . (int) $r->id ) ); ?>"><?php echo (int) $r->is_published === 1 ? esc_html__( 'Unpublish', 'make-school' ) : esc_html__( 'Publish', 'make-school' ); ?></a>
								<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-marks&exam_id=' . (int) $r->id ) ); ?>"><?php esc_html_e( 'Marks', 'make-school' ); ?></a>
								<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-exams&edit=' . (int) $r->id ) ); ?>"><?php esc_html_e( 'Edit', 'make-school' ); ?></a>
								<a class="button button-small ms-confirm" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=make_school_delete_exam&id=' . (int) $r->id ), 'make_school_delete_exam_' . (int) $r->id ) ); ?>"><?php esc_html_e( 'Delete', 'make-school' ); ?></a>
							</td>
						</tr>
					<?php endforeach; endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
