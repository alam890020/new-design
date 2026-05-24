<?php
/**
 * Parent dashboard.
 *
 * @var array $students Children rows.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="ms-public-wrap ms-dashboard">
	<div class="ms-dash-header">
		<div>
			<h2 class="ms-section-title"><?php esc_html_e( 'Parent Dashboard', 'make-school' ); ?></h2>
			<p class="ms-muted"><?php esc_html_e( 'Track your children\'s academic progress.', 'make-school' ); ?></p>
		</div>
		<div class="ms-dash-actions"><a class="ms-btn" href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Logout', 'make-school' ); ?></a></div>
	</div>

	<?php if ( empty( $students ) ) : ?>
		<div class="ms-card ms-notice ms-notice-info"><p><?php esc_html_e( 'No children are linked to this parent account yet.', 'make-school' ); ?></p></div>
	<?php else : foreach ( $students as $student ) :
		$class    = Make_School_Helper::get_class( (int) $student->class_id );
		$section  = Make_School_Helper::get_section( (int) $student->section_id );
		$invoices = Make_School_Fees::invoices_for_student( (int) $student->id );
		$stats    = Make_School_Attendance::monthly_stats( (int) $student->id );
	?>
	<div class="ms-card">
		<div class="ms-row">
			<div class="ms-col">
				<h3><?php echo esc_html( $student->full_name ); ?></h3>
				<p class="ms-muted">
					<?php echo esc_html( $class ? $class->name : '' ); ?><?php echo $section ? ' / ' . esc_html( $section->name ) : ''; ?>
					&middot; <?php esc_html_e( 'Roll No', 'make-school' ); ?>: <?php echo esc_html( $student->roll_no ); ?>
					&middot; <?php esc_html_e( 'Enrollment', 'make-school' ); ?>: <?php echo esc_html( $student->enrollment_id ); ?>
				</p>
			</div>
			<div class="ms-col">
				<div class="ms-stat-grid">
					<div class="ms-stat-card"><span class="ms-stat-num"><?php echo esc_html( $stats['percent'] ); ?>%</span><span class="ms-stat-label"><?php esc_html_e( 'Attendance', 'make-school' ); ?></span></div>
					<div class="ms-stat-card"><span class="ms-stat-num"><?php echo esc_html( count( $invoices ) ); ?></span><span class="ms-stat-label"><?php esc_html_e( 'Invoices', 'make-school' ); ?></span></div>
				</div>
			</div>
		</div>

		<h4><?php esc_html_e( 'Recent Invoices', 'make-school' ); ?></h4>
		<table class="ms-table">
			<thead><tr><th><?php esc_html_e( 'Invoice', 'make-school' ); ?></th><th><?php esc_html_e( 'Fee', 'make-school' ); ?></th><th><?php esc_html_e( 'Amount', 'make-school' ); ?></th><th><?php esc_html_e( 'Status', 'make-school' ); ?></th><th></th></tr></thead>
			<tbody>
			<?php if ( empty( $invoices ) ) : ?>
				<tr><td colspan="5"><?php esc_html_e( 'No invoices.', 'make-school' ); ?></td></tr>
			<?php else : foreach ( array_slice( $invoices, 0, 5 ) as $inv ) : ?>
				<tr>
					<td><code><?php echo esc_html( $inv->invoice_number ); ?></code></td>
					<td><?php echo esc_html( $inv->fee_name ); ?></td>
					<td><?php echo esc_html( Make_School_Helper::format_money( $inv->amount ) ); ?></td>
					<td><span class="ms-pill ms-pill-<?php echo esc_attr( $inv->status ); ?>"><?php echo esc_html( str_replace( '_', ' ', ucfirst( $inv->status ) ) ); ?></span></td>
					<td><a class="ms-btn ms-btn-small" target="_blank" href="<?php echo esc_url( add_query_arg( array( 'ms_print' => 'receipt', 'id' => (int) $inv->id ), home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Receipt', 'make-school' ); ?></a></td>
				</tr>
			<?php endforeach; endif; ?>
			</tbody>
		</table>
	</div>
	<?php endforeach; endif; ?>
</div>
