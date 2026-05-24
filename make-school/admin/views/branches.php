<?php
/**
 * Branches admin view.
 *
 * @var array       $rows
 * @var object|null $editing
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap ms-admin-wrap">
	<h1 class="wp-heading-inline"><?php esc_html_e( 'School Branches', 'make-school' ); ?></h1>

	<div class="ms-row">
		<div class="ms-col ms-col-1of3">
			<div class="ms-card">
				<h2><?php echo $editing ? esc_html__( 'Edit Branch', 'make-school' ) : esc_html__( 'Add Branch', 'make-school' ); ?></h2>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'make_school_save_branch' ); ?>
					<input type="hidden" name="action" value="make_school_save_branch" />
					<input type="hidden" name="id" value="<?php echo $editing ? (int) $editing->id : 0; ?>" />

					<p><label><?php esc_html_e( 'Name', 'make-school' ); ?> <span class="required">*</span></label>
						<input type="text" name="name" class="regular-text" required value="<?php echo $editing ? esc_attr( $editing->name ) : ''; ?>" /></p>

					<p><label><?php esc_html_e( 'Code', 'make-school' ); ?></label>
						<input type="text" name="code" class="regular-text" value="<?php echo $editing ? esc_attr( $editing->code ) : ''; ?>" /></p>

					<p><label><?php esc_html_e( 'Email', 'make-school' ); ?></label>
						<input type="email" name="email" class="regular-text" value="<?php echo $editing ? esc_attr( $editing->email ) : ''; ?>" /></p>

					<p><label><?php esc_html_e( 'Phone', 'make-school' ); ?></label>
						<input type="text" name="phone" class="regular-text" value="<?php echo $editing ? esc_attr( $editing->phone ) : ''; ?>" /></p>

					<p><label><?php esc_html_e( 'Address', 'make-school' ); ?></label>
						<textarea name="address" rows="3" class="large-text"><?php echo $editing ? esc_textarea( $editing->address ) : ''; ?></textarea></p>

					<p><label><?php esc_html_e( 'Logo URL', 'make-school' ); ?></label>
						<input type="text" name="logo_url" class="regular-text ms-media-input" value="<?php echo $editing ? esc_attr( $editing->logo_url ) : ''; ?>" />
						<button type="button" class="button ms-media-pick"><?php esc_html_e( 'Choose Image', 'make-school' ); ?></button></p>

					<p><label><?php esc_html_e( 'Status', 'make-school' ); ?></label>
						<select name="status">
							<option value="active" <?php selected( $editing && 'active' === $editing->status ); ?>><?php esc_html_e( 'Active', 'make-school' ); ?></option>
							<option value="inactive" <?php selected( $editing && 'inactive' === $editing->status ); ?>><?php esc_html_e( 'Inactive', 'make-school' ); ?></option>
						</select></p>

					<p><button class="button button-primary"><?php echo $editing ? esc_html__( 'Update Branch', 'make-school' ) : esc_html__( 'Add Branch', 'make-school' ); ?></button>
					<?php if ( $editing ) : ?>
						<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-branches' ) ); ?>"><?php esc_html_e( 'Cancel', 'make-school' ); ?></a>
					<?php endif; ?>
					</p>
				</form>
			</div>
		</div>
		<div class="ms-col ms-col-2of3">
			<div class="ms-card">
				<h2><?php esc_html_e( 'All Branches', 'make-school' ); ?></h2>
				<table class="widefat striped">
					<thead><tr>
						<th>#</th>
						<th><?php esc_html_e( 'Name', 'make-school' ); ?></th>
						<th><?php esc_html_e( 'Code', 'make-school' ); ?></th>
						<th><?php esc_html_e( 'Phone', 'make-school' ); ?></th>
						<th><?php esc_html_e( 'Status', 'make-school' ); ?></th>
						<th></th>
					</tr></thead>
					<tbody>
					<?php if ( empty( $rows ) ) : ?>
						<tr><td colspan="6"><?php esc_html_e( 'No branches yet.', 'make-school' ); ?></td></tr>
					<?php else : foreach ( $rows as $r ) : ?>
						<tr>
							<td><?php echo esc_html( $r->id ); ?></td>
							<td><strong><?php echo esc_html( $r->name ); ?></strong><br /><span class="ms-muted"><?php echo esc_html( $r->email ); ?></span></td>
							<td><?php echo esc_html( $r->code ); ?></td>
							<td><?php echo esc_html( $r->phone ); ?></td>
							<td><span class="ms-pill ms-pill-<?php echo esc_attr( $r->status ); ?>"><?php echo esc_html( ucfirst( $r->status ) ); ?></span></td>
							<td>
								<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-branches&edit=' . (int) $r->id ) ); ?>"><?php esc_html_e( 'Edit', 'make-school' ); ?></a>
								<a class="button button-small ms-confirm" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=make_school_delete_branch&id=' . (int) $r->id ), 'make_school_delete_branch_' . (int) $r->id ) ); ?>"><?php esc_html_e( 'Delete', 'make-school' ); ?></a>
							</td>
						</tr>
					<?php endforeach; endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
