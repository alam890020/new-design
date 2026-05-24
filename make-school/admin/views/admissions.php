<?php
/**
 * Admissions queue view.
 *
 * @var array  $rows
 * @var string $status
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$tabs = array(
	'pending'  => __( 'Pending', 'make-school' ),
	'approved' => __( 'Approved', 'make-school' ),
	'rejected' => __( 'Rejected', 'make-school' ),
	'all'      => __( 'All', 'make-school' ),
);
?>
<div class="wrap ms-admin-wrap">
	<h1 class="wp-heading-inline"><?php esc_html_e( 'Admissions Queue', 'make-school' ); ?></h1>

	<ul class="subsubsub">
		<?php $i = 0; foreach ( $tabs as $key => $label ) : $i++; ?>
			<li>
				<a class="<?php echo $status === $key ? 'current' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-admissions&status=' . $key ) ); ?>"><?php echo esc_html( $label ); ?></a><?php echo $i < count( $tabs ) ? ' |' : ''; ?>
			</li>
		<?php endforeach; ?>
	</ul>

	<div class="ms-card" style="clear:both">
		<table class="widefat striped">
			<thead><tr>
				<th>#</th>
				<th><?php esc_html_e( 'Applicant', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Class', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Contact', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Documents', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Submitted', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Status', 'make-school' ); ?></th>
				<th></th>
			</tr></thead>
			<tbody>
			<?php if ( empty( $rows ) ) : ?>
				<tr><td colspan="8"><?php esc_html_e( 'No admissions found.', 'make-school' ); ?></td></tr>
			<?php else : foreach ( $rows as $r ) :
				$class = (int) $r->class_id ? Make_School_Helper::get_class( (int) $r->class_id ) : null;
			?>
				<tr>
					<td><?php echo esc_html( $r->id ); ?></td>
					<td>
						<strong><?php echo esc_html( $r->full_name ); ?></strong><br />
						<span class="ms-muted">
							<?php echo esc_html( $r->gender ); ?><?php echo $r->dob ? ' &middot; DOB: ' . esc_html( $r->dob ) : ''; ?>
						</span><br />
						<span class="ms-muted">
							<?php
							/* translators: 1: father, 2: mother */
							printf( esc_html__( 'Father: %1$s | Mother: %2$s', 'make-school' ), esc_html( $r->father_name ), esc_html( $r->mother_name ) );
							?>
						</span>
					</td>
					<td><?php echo esc_html( $class ? $class->name : '-' ); ?></td>
					<td>
						<?php echo esc_html( $r->email ); ?><br />
						<span class="ms-muted"><?php echo esc_html( $r->mobile ); ?></span>
					</td>
					<td>
						<?php if ( ! empty( $r->photo_url ) ) : ?>
							<a target="_blank" href="<?php echo esc_url( $r->photo_url ); ?>"><?php esc_html_e( 'Photo', 'make-school' ); ?></a><br />
						<?php endif; ?>
						<?php if ( ! empty( $r->document_url ) ) : ?>
							<a target="_blank" href="<?php echo esc_url( $r->document_url ); ?>"><?php esc_html_e( 'Document', 'make-school' ); ?></a>
						<?php endif; ?>
					</td>
					<td><?php echo esc_html( $r->created_at ); ?></td>
					<td><span class="ms-pill ms-pill-<?php echo esc_attr( $r->status ); ?>"><?php echo esc_html( ucfirst( $r->status ) ); ?></span></td>
					<td>
						<?php if ( 'pending' === $r->status ) : ?>
							<a class="button button-primary button-small" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=make_school_approve_admission&id=' . (int) $r->id ), 'make_school_approve_admission_' . (int) $r->id ) ); ?>"><?php esc_html_e( 'Approve', 'make-school' ); ?></a>
							<a class="button button-small ms-confirm" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=make_school_reject_admission&id=' . (int) $r->id ), 'make_school_reject_admission_' . (int) $r->id ) ); ?>"><?php esc_html_e( 'Reject', 'make-school' ); ?></a>
						<?php else : ?>
							<span class="ms-muted"><?php echo esc_html( $r->processed_at ); ?></span>
						<?php endif; ?>
					</td>
				</tr>
			<?php endforeach; endif; ?>
			</tbody>
		</table>
	</div>
</div>
