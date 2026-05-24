<?php
/**
 * Sessions admin view.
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
?>
<div class="wrap ms-admin-wrap">
	<h1 class="wp-heading-inline"><?php esc_html_e( 'Academic Sessions', 'make-school' ); ?></h1>

	<div class="ms-row">
		<div class="ms-col ms-col-1of3">
			<div class="ms-card">
				<h2><?php echo $editing ? esc_html__( 'Edit Session', 'make-school' ) : esc_html__( 'Add Session', 'make-school' ); ?></h2>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'make_school_save_session' ); ?>
					<input type="hidden" name="action" value="make_school_save_session" />
					<input type="hidden" name="id" value="<?php echo $editing ? (int) $editing->id : 0; ?>" />

					<p><label><?php esc_html_e( 'Branch', 'make-school' ); ?></label>
						<select name="branch_id">
							<option value="0"><?php esc_html_e( 'All branches', 'make-school' ); ?></option>
							<?php foreach ( $branches as $b ) : ?>
								<option value="<?php echo (int) $b->id; ?>" <?php selected( $editing && (int) $editing->branch_id === (int) $b->id ); ?>><?php echo esc_html( $b->name ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>

					<p><label><?php esc_html_e( 'Name', 'make-school' ); ?> <span class="required">*</span></label>
						<input type="text" name="name" required class="regular-text" value="<?php echo $editing ? esc_attr( $editing->name ) : ''; ?>" placeholder="2026-2027" /></p>

					<p><label><?php esc_html_e( 'Start Date', 'make-school' ); ?> <span class="required">*</span></label>
						<input type="date" name="start_date" required value="<?php echo $editing ? esc_attr( $editing->start_date ) : ''; ?>" /></p>

					<p><label><?php esc_html_e( 'End Date', 'make-school' ); ?> <span class="required">*</span></label>
						<input type="date" name="end_date" required value="<?php echo $editing ? esc_attr( $editing->end_date ) : ''; ?>" /></p>

					<p><label><input type="checkbox" name="is_current" value="1" <?php checked( $editing && (int) $editing->is_current === 1 ); ?> /> <?php esc_html_e( 'Set as current operational session', 'make-school' ); ?></label></p>

					<p><button class="button button-primary"><?php echo $editing ? esc_html__( 'Update Session', 'make-school' ) : esc_html__( 'Add Session', 'make-school' ); ?></button>
					<?php if ( $editing ) : ?>
						<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-sessions' ) ); ?>"><?php esc_html_e( 'Cancel', 'make-school' ); ?></a>
					<?php endif; ?></p>
				</form>
			</div>
		</div>

		<div class="ms-col ms-col-2of3">
			<div class="ms-card">
				<h2><?php esc_html_e( 'All Sessions', 'make-school' ); ?></h2>
				<table class="widefat striped">
					<thead><tr>
						<th>#</th>
						<th><?php esc_html_e( 'Name', 'make-school' ); ?></th>
						<th><?php esc_html_e( 'Period', 'make-school' ); ?></th>
						<th><?php esc_html_e( 'Branch', 'make-school' ); ?></th>
						<th><?php esc_html_e( 'Current?', 'make-school' ); ?></th>
						<th></th>
					</tr></thead>
					<tbody>
					<?php if ( empty( $rows ) ) : ?>
						<tr><td colspan="6"><?php esc_html_e( 'No sessions yet.', 'make-school' ); ?></td></tr>
					<?php else : foreach ( $rows as $r ) :
						$branch = (int) $r->branch_id ? Make_School_Helper::get_branch( (int) $r->branch_id ) : null;
					?>
						<tr>
							<td><?php echo esc_html( $r->id ); ?></td>
							<td><strong><?php echo esc_html( $r->name ); ?></strong></td>
							<td><?php echo esc_html( $r->start_date ); ?> &rarr; <?php echo esc_html( $r->end_date ); ?></td>
							<td><?php echo esc_html( $branch ? $branch->name : __( 'All', 'make-school' ) ); ?></td>
							<td>
								<?php if ( (int) $r->is_current === 1 ) : ?>
									<span class="ms-pill ms-pill-active"><?php esc_html_e( 'Current', 'make-school' ); ?></span>
								<?php else : ?>
									<a class="button button-small" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=make_school_set_current_session&id=' . (int) $r->id ), 'make_school_set_current_session_' . (int) $r->id ) ); ?>"><?php esc_html_e( 'Set Current', 'make-school' ); ?></a>
								<?php endif; ?>
							</td>
							<td>
								<a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-sessions&edit=' . (int) $r->id ) ); ?>"><?php esc_html_e( 'Edit', 'make-school' ); ?></a>
								<a class="button button-small ms-confirm" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=make_school_delete_session&id=' . (int) $r->id ), 'make_school_delete_session_' . (int) $r->id ) ); ?>"><?php esc_html_e( 'Delete', 'make-school' ); ?></a>
							</td>
						</tr>
					<?php endforeach; endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
