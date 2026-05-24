<?php
/**
 * Classes & sections admin view.
 *
 * @var array       $classes
 * @var array       $sections
 * @var int         $class_id
 * @var object|null $editing_class
 * @var object|null $editing_section
 * @var array       $branches
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap ms-admin-wrap">
	<h1 class="wp-heading-inline"><?php esc_html_e( 'Classes & Sections', 'make-school' ); ?></h1>

	<div class="ms-row">
		<div class="ms-col ms-col-1of2">
			<div class="ms-card">
				<h2><?php echo $editing_class ? esc_html__( 'Edit Class', 'make-school' ) : esc_html__( 'Add Class', 'make-school' ); ?></h2>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'make_school_save_class' ); ?>
					<input type="hidden" name="action" value="make_school_save_class" />
					<input type="hidden" name="id" value="<?php echo $editing_class ? (int) $editing_class->id : 0; ?>" />

					<p><label><?php esc_html_e( 'Branch', 'make-school' ); ?></label>
						<select name="branch_id">
							<option value="0"><?php esc_html_e( 'All branches', 'make-school' ); ?></option>
							<?php foreach ( $branches as $b ) : ?>
								<option value="<?php echo (int) $b->id; ?>" <?php selected( $editing_class && (int) $editing_class->branch_id === (int) $b->id ); ?>><?php echo esc_html( $b->name ); ?></option>
							<?php endforeach; ?>
						</select></p>

					<p><label><?php esc_html_e( 'Class Name', 'make-school' ); ?> <span class="required">*</span></label>
						<input type="text" name="name" required class="regular-text" value="<?php echo $editing_class ? esc_attr( $editing_class->name ) : ''; ?>" placeholder="Grade 5" /></p>

					<p><button class="button button-primary"><?php echo $editing_class ? esc_html__( 'Update Class', 'make-school' ) : esc_html__( 'Add Class', 'make-school' ); ?></button></p>
				</form>

				<hr />

				<h3><?php esc_html_e( 'All Classes', 'make-school' ); ?></h3>
				<table class="widefat striped">
					<thead><tr><th>#</th><th><?php esc_html_e( 'Name', 'make-school' ); ?></th><th></th></tr></thead>
					<tbody>
					<?php if ( empty( $classes ) ) : ?>
						<tr><td colspan="3"><?php esc_html_e( 'No classes yet.', 'make-school' ); ?></td></tr>
					<?php else : foreach ( $classes as $c ) : ?>
						<tr>
							<td><?php echo esc_html( $c->id ); ?></td>
							<td><strong><?php echo esc_html( $c->name ); ?></strong></td>
							<td>
								<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-classes&class_id=' . (int) $c->id ) ); ?>"><?php esc_html_e( 'Sections', 'make-school' ); ?></a>
								<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-classes&edit_class=' . (int) $c->id ) ); ?>"><?php esc_html_e( 'Edit', 'make-school' ); ?></a>
								<a class="button button-small ms-confirm" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=make_school_delete_class&id=' . (int) $c->id ), 'make_school_delete_class_' . (int) $c->id ) ); ?>"><?php esc_html_e( 'Delete', 'make-school' ); ?></a>
							</td>
						</tr>
					<?php endforeach; endif; ?>
					</tbody>
				</table>
			</div>
		</div>

		<div class="ms-col ms-col-1of2">
			<div class="ms-card">
				<h2><?php
				if ( $class_id > 0 ) {
					$cls = Make_School_Helper::get_class( $class_id );
					/* translators: %s: class name */
					echo esc_html( sprintf( __( 'Sections of %s', 'make-school' ), $cls ? $cls->name : '#' . $class_id ) );
				} else {
					esc_html_e( 'Sections', 'make-school' );
				}
				?></h2>

				<?php if ( $class_id > 0 ) : ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'make_school_save_section' ); ?>
					<input type="hidden" name="action" value="make_school_save_section" />
					<input type="hidden" name="class_id" value="<?php echo (int) $class_id; ?>" />
					<input type="hidden" name="id" value="<?php echo $editing_section ? (int) $editing_section->id : 0; ?>" />

					<p><label><?php esc_html_e( 'Section Name', 'make-school' ); ?> <span class="required">*</span></label>
						<input type="text" name="name" required class="regular-text" value="<?php echo $editing_section ? esc_attr( $editing_section->name ) : ''; ?>" placeholder="A" /></p>

					<p><label><?php esc_html_e( 'Subjects (one per line or comma separated)', 'make-school' ); ?></label>
						<textarea name="subjects" rows="4" class="large-text"><?php
						if ( $editing_section ) {
							$subs = json_decode( $editing_section->subjects, true );
							if ( is_array( $subs ) ) {
								echo esc_textarea( implode( "\n", $subs ) );
							}
						}
						?></textarea></p>

					<p><button class="button button-primary"><?php echo $editing_section ? esc_html__( 'Update Section', 'make-school' ) : esc_html__( 'Add Section', 'make-school' ); ?></button>
					<?php if ( $editing_section ) : ?>
						<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-classes&class_id=' . (int) $class_id ) ); ?>"><?php esc_html_e( 'Cancel', 'make-school' ); ?></a>
					<?php endif; ?></p>
				</form>
				<hr />

				<table class="widefat striped">
					<thead><tr><th>#</th><th><?php esc_html_e( 'Section', 'make-school' ); ?></th><th><?php esc_html_e( 'Subjects', 'make-school' ); ?></th><th></th></tr></thead>
					<tbody>
					<?php if ( empty( $sections ) ) : ?>
						<tr><td colspan="4"><?php esc_html_e( 'No sections yet for this class.', 'make-school' ); ?></td></tr>
					<?php else : foreach ( $sections as $s ) :
						$subs = json_decode( $s->subjects, true );
						$subs = is_array( $subs ) ? $subs : array();
					?>
						<tr>
							<td><?php echo esc_html( $s->id ); ?></td>
							<td><strong><?php echo esc_html( $s->name ); ?></strong></td>
							<td><?php echo esc_html( implode( ', ', $subs ) ); ?></td>
							<td>
								<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-classes&class_id=' . (int) $class_id . '&edit_section=' . (int) $s->id ) ); ?>"><?php esc_html_e( 'Edit', 'make-school' ); ?></a>
								<a class="button button-small ms-confirm" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=make_school_delete_section&id=' . (int) $s->id ), 'make_school_delete_section_' . (int) $s->id ) ); ?>"><?php esc_html_e( 'Delete', 'make-school' ); ?></a>
							</td>
						</tr>
					<?php endforeach; endif; ?>
					</tbody>
				</table>
				<?php else : ?>
					<p class="ms-muted"><?php esc_html_e( 'Select a class on the left to manage its sections.', 'make-school' ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
