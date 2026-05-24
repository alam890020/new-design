<?php
/**
 * Fee types view.
 *
 * @var array       $rows
 * @var object|null $editing
 * @var array       $branches
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$frequencies = array(
	'one_time'  => __( 'One time', 'make-school' ),
	'monthly'   => __( 'Monthly', 'make-school' ),
	'quarterly' => __( 'Quarterly', 'make-school' ),
	'yearly'    => __( 'Yearly', 'make-school' ),
);
?>
<div class="wrap ms-admin-wrap">
	<h1><?php esc_html_e( 'Fee Types', 'make-school' ); ?></h1>
	<div class="ms-row">
		<div class="ms-col ms-col-1of3">
			<div class="ms-card">
				<h2><?php echo $editing ? esc_html__( 'Edit Fee Type', 'make-school' ) : esc_html__( 'Add Fee Type', 'make-school' ); ?></h2>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'make_school_save_fee_type' ); ?>
					<input type="hidden" name="action" value="make_school_save_fee_type" />
					<input type="hidden" name="id" value="<?php echo $editing ? (int) $editing->id : 0; ?>" />

					<p><label><?php esc_html_e( 'Branch', 'make-school' ); ?></label>
						<select name="branch_id">
							<option value="0"><?php esc_html_e( 'All branches', 'make-school' ); ?></option>
							<?php foreach ( $branches as $b ) : ?>
								<option value="<?php echo (int) $b->id; ?>" <?php selected( $editing && (int) $editing->branch_id === (int) $b->id ); ?>><?php echo esc_html( $b->name ); ?></option>
							<?php endforeach; ?>
						</select></p>

					<p><label><?php esc_html_e( 'Name', 'make-school' ); ?> <span class="required">*</span></label>
						<input type="text" name="name" required class="regular-text" value="<?php echo $editing ? esc_attr( $editing->name ) : ''; ?>" /></p>

					<p><label><?php esc_html_e( 'Default Amount', 'make-school' ); ?></label>
						<input type="number" min="0" step="0.01" name="default_amount" value="<?php echo $editing ? esc_attr( $editing->default_amount ) : '0'; ?>" /></p>

					<p><label><?php esc_html_e( 'Frequency', 'make-school' ); ?></label>
						<select name="frequency">
							<?php foreach ( $frequencies as $val => $lbl ) : ?>
								<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $editing && $editing->frequency === $val ); ?>><?php echo esc_html( $lbl ); ?></option>
							<?php endforeach; ?>
						</select></p>

					<p><button class="button button-primary"><?php echo $editing ? esc_html__( 'Update', 'make-school' ) : esc_html__( 'Add Fee Type', 'make-school' ); ?></button></p>
				</form>
			</div>
		</div>
		<div class="ms-col ms-col-2of3">
			<div class="ms-card">
				<h2><?php esc_html_e( 'Defined Fee Types', 'make-school' ); ?></h2>
				<table class="widefat striped">
					<thead><tr><th>#</th><th><?php esc_html_e( 'Name', 'make-school' ); ?></th><th><?php esc_html_e( 'Default Amount', 'make-school' ); ?></th><th><?php esc_html_e( 'Frequency', 'make-school' ); ?></th><th></th></tr></thead>
					<tbody>
					<?php if ( empty( $rows ) ) : ?>
						<tr><td colspan="5"><?php esc_html_e( 'No fee types yet.', 'make-school' ); ?></td></tr>
					<?php else : foreach ( $rows as $r ) : ?>
						<tr>
							<td><?php echo esc_html( $r->id ); ?></td>
							<td><strong><?php echo esc_html( $r->name ); ?></strong></td>
							<td><?php echo esc_html( Make_School_Helper::format_money( $r->default_amount ) ); ?></td>
							<td><?php echo esc_html( $frequencies[ $r->frequency ] ?? $r->frequency ); ?></td>
							<td>
								<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-fees&edit=' . (int) $r->id ) ); ?>"><?php esc_html_e( 'Edit', 'make-school' ); ?></a>
								<a class="button button-small ms-confirm" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=make_school_delete_fee_type&id=' . (int) $r->id ), 'make_school_delete_fee_type_' . (int) $r->id ) ); ?>"><?php esc_html_e( 'Delete', 'make-school' ); ?></a>
							</td>
						</tr>
					<?php endforeach; endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
