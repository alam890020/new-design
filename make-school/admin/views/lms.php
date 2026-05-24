<?php
/**
 * LMS materials admin view.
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
	<h1><?php esc_html_e( 'LMS Materials', 'make-school' ); ?></h1>

	<div class="ms-row">
		<div class="ms-col ms-col-1of3">
			<div class="ms-card">
				<h2><?php echo $editing ? esc_html__( 'Edit Material', 'make-school' ) : esc_html__( 'Add Material', 'make-school' ); ?></h2>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
					<?php wp_nonce_field( 'make_school_save_lms' ); ?>
					<input type="hidden" name="action" value="make_school_save_lms" />
					<input type="hidden" name="id" value="<?php echo $editing ? (int) $editing->id : 0; ?>" />

					<p><label><?php esc_html_e( 'Branch', 'make-school' ); ?></label>
						<select name="branch_id">
							<option value="0">—</option>
							<?php foreach ( $branches as $b ) : ?>
								<option value="<?php echo (int) $b->id; ?>" <?php selected( $editing && (int) $editing->branch_id === (int) $b->id ); ?>><?php echo esc_html( $b->name ); ?></option>
							<?php endforeach; ?>
						</select></p>

					<p><label><?php esc_html_e( 'Class', 'make-school' ); ?></label>
						<select name="class_id" class="ms-class-select">
							<option value="0">—</option>
							<?php foreach ( $classes as $c ) : ?>
								<option value="<?php echo (int) $c->id; ?>" <?php selected( $editing && (int) $editing->class_id === (int) $c->id ); ?>><?php echo esc_html( $c->name ); ?></option>
							<?php endforeach; ?>
						</select></p>

					<p><label><?php esc_html_e( 'Section', 'make-school' ); ?></label>
						<select name="section_id" class="ms-section-select">
							<option value="0"><?php esc_html_e( 'All sections', 'make-school' ); ?></option>
						</select></p>

					<p><label><?php esc_html_e( 'Subject', 'make-school' ); ?></label>
						<input type="text" name="subject" class="regular-text" value="<?php echo $editing ? esc_attr( $editing->subject ) : ''; ?>" /></p>

					<p><label><?php esc_html_e( 'Type', 'make-school' ); ?></label>
						<select name="type">
							<option value="video" <?php selected( $editing && 'video' === $editing->type ); ?>><?php esc_html_e( 'YouTube Video', 'make-school' ); ?></option>
							<option value="document" <?php selected( $editing && 'document' === $editing->type ); ?>><?php esc_html_e( 'Document (PDF)', 'make-school' ); ?></option>
						</select></p>

					<p><label><?php esc_html_e( 'Title', 'make-school' ); ?> <span class="required">*</span></label>
						<input type="text" name="title" required class="regular-text" value="<?php echo $editing ? esc_attr( $editing->title ) : ''; ?>" /></p>

					<p><label><?php esc_html_e( 'Description', 'make-school' ); ?></label>
						<textarea name="description" rows="3" class="large-text"><?php echo $editing ? esc_textarea( $editing->description ) : ''; ?></textarea></p>

					<p><label><?php esc_html_e( 'YouTube URL', 'make-school' ); ?></label>
						<input type="url" name="youtube_url" class="regular-text" value="<?php echo $editing ? esc_attr( $editing->youtube_url ) : ''; ?>" /></p>

					<p><label><?php esc_html_e( 'File URL', 'make-school' ); ?></label>
						<input type="text" name="file_url" class="regular-text ms-media-input" value="<?php echo $editing ? esc_attr( $editing->file_url ) : ''; ?>" />
						<button type="button" class="button ms-media-pick"><?php esc_html_e( 'Choose File', 'make-school' ); ?></button></p>

					<p><label><?php esc_html_e( 'Or upload file directly', 'make-school' ); ?></label>
						<input type="file" name="file" /></p>

					<p><button class="button button-primary"><?php echo $editing ? esc_html__( 'Update', 'make-school' ) : esc_html__( 'Add Material', 'make-school' ); ?></button></p>
				</form>
			</div>
		</div>

		<div class="ms-col ms-col-2of3">
			<div class="ms-card">
				<h2><?php esc_html_e( 'All Materials', 'make-school' ); ?></h2>
				<table class="widefat striped">
					<thead><tr><th>#</th><th><?php esc_html_e( 'Title', 'make-school' ); ?></th><th><?php esc_html_e( 'Type', 'make-school' ); ?></th><th><?php esc_html_e( 'Class', 'make-school' ); ?></th><th><?php esc_html_e( 'Subject', 'make-school' ); ?></th><th></th></tr></thead>
					<tbody>
					<?php if ( empty( $rows ) ) : ?>
						<tr><td colspan="6"><?php esc_html_e( 'No materials yet.', 'make-school' ); ?></td></tr>
					<?php else : foreach ( $rows as $r ) :
						$cls = (int) $r->class_id ? Make_School_Helper::get_class( (int) $r->class_id ) : null;
					?>
						<tr>
							<td><?php echo esc_html( $r->id ); ?></td>
							<td><strong><?php echo esc_html( $r->title ); ?></strong></td>
							<td><?php echo esc_html( ucfirst( $r->type ) ); ?></td>
							<td><?php echo esc_html( $cls ? $cls->name : '—' ); ?></td>
							<td><?php echo esc_html( $r->subject ); ?></td>
							<td>
								<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-lms&edit=' . (int) $r->id ) ); ?>"><?php esc_html_e( 'Edit', 'make-school' ); ?></a>
								<a class="button button-small ms-confirm" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=make_school_delete_lms&id=' . (int) $r->id ), 'make_school_delete_lms_' . (int) $r->id ) ); ?>"><?php esc_html_e( 'Delete', 'make-school' ); ?></a>
							</td>
						</tr>
					<?php endforeach; endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
