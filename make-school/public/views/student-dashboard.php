<?php
/**
 * Student dashboard view.
 *
 * @var object|null $student
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( ! $student ) {
	echo '<div class="ms-card ms-notice ms-notice-error"><p>' . esc_html__( 'No student profile is linked to your account. Please contact admin.', 'make-school' ) . '</p></div>';
	return;
}
$class    = Make_School_Helper::get_class( (int) $student->class_id );
$section  = Make_School_Helper::get_section( (int) $student->section_id );
$branch   = Make_School_Helper::get_branch( (int) $student->branch_id );
$invoices = Make_School_Fees::invoices_for_student( (int) $student->id );
$stats    = Make_School_Attendance::monthly_stats( (int) $student->id );
$mats     = Make_School_LMS::materials_for( (int) $student->class_id, (int) $student->section_id );
global $wpdb;
$exam_t = Make_School_DB::table( 'exams' );
$exams  = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$exam_t} WHERE class_id = %d AND is_published = 1 ORDER BY id DESC", (int) $student->class_id ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
?>
<div class="ms-public-wrap ms-dashboard">
	<div class="ms-dash-header">
		<div>
			<h2 class="ms-section-title"><?php /* translators: %s: name */ printf( esc_html__( 'Hello, %s', 'make-school' ), esc_html( $student->full_name ) ); ?></h2>
			<p class="ms-muted">
				<?php echo esc_html( $class ? $class->name : '' ); ?><?php echo $section ? ' / ' . esc_html( $section->name ) : ''; ?>
				&middot; <?php esc_html_e( 'Roll No', 'make-school' ); ?>: <strong><?php echo esc_html( $student->roll_no ); ?></strong>
				&middot; <?php esc_html_e( 'Enrollment', 'make-school' ); ?>: <strong><?php echo esc_html( $student->enrollment_id ); ?></strong>
			</p>
		</div>
		<div class="ms-dash-actions">
			<a class="ms-btn" href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Logout', 'make-school' ); ?></a>
		</div>
	</div>

	<div class="ms-stat-grid">
		<div class="ms-stat-card"><span class="ms-stat-num"><?php echo esc_html( $stats['percent'] ); ?>%</span><span class="ms-stat-label"><?php esc_html_e( 'Attendance (this month)', 'make-school' ); ?></span></div>
		<div class="ms-stat-card"><span class="ms-stat-num"><?php echo esc_html( $stats['present'] ); ?></span><span class="ms-stat-label"><?php esc_html_e( 'Days Present', 'make-school' ); ?></span></div>
		<div class="ms-stat-card"><span class="ms-stat-num"><?php echo esc_html( $stats['absent'] ); ?></span><span class="ms-stat-label"><?php esc_html_e( 'Days Absent', 'make-school' ); ?></span></div>
		<div class="ms-stat-card"><span class="ms-stat-num"><?php echo esc_html( count( $invoices ) ); ?></span><span class="ms-stat-label"><?php esc_html_e( 'Invoices', 'make-school' ); ?></span></div>
	</div>

	<div class="ms-tabs" data-tabs>
		<nav class="ms-tab-nav">
			<a class="active" data-tab="att"><?php esc_html_e( 'Attendance', 'make-school' ); ?></a>
			<a data-tab="fees"><?php esc_html_e( 'Fees', 'make-school' ); ?></a>
			<a data-tab="exam"><?php esc_html_e( 'Exams & Reports', 'make-school' ); ?></a>
			<a data-tab="lms"><?php esc_html_e( 'Lessons', 'make-school' ); ?></a>
		</nav>

		<section class="ms-tab-pane active" data-pane="att">
			<div class="ms-card">
				<h3><?php /* translators: %s: month */ printf( esc_html__( 'Attendance log — %s', 'make-school' ), esc_html( $stats['month'] ) ); ?></h3>
				<?php if ( empty( $stats['days'] ) ) : ?>
					<p class="ms-muted"><?php esc_html_e( 'No attendance entries yet for this month.', 'make-school' ); ?></p>
				<?php else : ?>
					<div class="ms-attendance-row">
					<?php foreach ( $stats['days'] as $day => $st ) : ?>
						<span class="ms-att-day ms-att-<?php echo esc_attr( $st ); ?>" title="<?php echo esc_attr( $day . ' - ' . $st ); ?>"><?php echo esc_html( substr( $day, -2 ) ); ?></span>
					<?php endforeach; ?>
					</div>
					<p class="ms-muted">
						<span class="ms-att-key ms-att-present"></span> <?php esc_html_e( 'Present', 'make-school' ); ?>
						&nbsp;&nbsp;<span class="ms-att-key ms-att-late"></span> <?php esc_html_e( 'Late', 'make-school' ); ?>
						&nbsp;&nbsp;<span class="ms-att-key ms-att-absent"></span> <?php esc_html_e( 'Absent', 'make-school' ); ?>
					</p>
				<?php endif; ?>
			</div>
		</section>

		<section class="ms-tab-pane" data-pane="fees">
			<div class="ms-card">
				<h3><?php esc_html_e( 'Fees & Invoices', 'make-school' ); ?></h3>
				<table class="ms-table">
					<thead><tr>
						<th><?php esc_html_e( 'Invoice #', 'make-school' ); ?></th>
						<th><?php esc_html_e( 'Fee', 'make-school' ); ?></th>
						<th><?php esc_html_e( 'Amount', 'make-school' ); ?></th>
						<th><?php esc_html_e( 'Paid', 'make-school' ); ?></th>
						<th><?php esc_html_e( 'Due', 'make-school' ); ?></th>
						<th><?php esc_html_e( 'Status', 'make-school' ); ?></th>
						<th></th>
					</tr></thead>
					<tbody>
					<?php if ( empty( $invoices ) ) : ?>
						<tr><td colspan="7"><?php esc_html_e( 'No invoices yet.', 'make-school' ); ?></td></tr>
					<?php else : foreach ( $invoices as $inv ) : ?>
						<tr>
							<td><code><?php echo esc_html( $inv->invoice_number ); ?></code></td>
							<td><?php echo esc_html( $inv->fee_name ); ?></td>
							<td><?php echo esc_html( Make_School_Helper::format_money( $inv->amount ) ); ?></td>
							<td><?php echo esc_html( Make_School_Helper::format_money( $inv->paid_amount ) ); ?></td>
							<td><?php echo esc_html( $inv->due_date ? $inv->due_date : '—' ); ?></td>
							<td><span class="ms-pill ms-pill-<?php echo esc_attr( $inv->status ); ?>"><?php echo esc_html( str_replace( '_', ' ', ucfirst( $inv->status ) ) ); ?></span></td>
							<td>
								<a class="ms-btn ms-btn-small" target="_blank" href="<?php echo esc_url( add_query_arg( array( 'ms_print' => 'receipt', 'id' => (int) $inv->id ), home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Print Receipt', 'make-school' ); ?></a>
								<?php if ( 'paid' !== $inv->status ) : ?>
									<button class="ms-btn ms-btn-small ms-btn-pay" data-amount="<?php echo esc_attr( max( 0, (float) $inv->amount - (float) $inv->paid_amount ) ); ?>" disabled title="<?php esc_attr_e( 'Online gateway integration coming soon', 'make-school' ); ?>"><?php esc_html_e( 'Pay Online', 'make-school' ); ?></button>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; endif; ?>
					</tbody>
				</table>
				<p class="ms-muted ms-muted-small"><?php esc_html_e( 'Online payments via Stripe / Razorpay are pluggable through the do_action( "make_school_pay_invoice", $invoice ) hook.', 'make-school' ); ?></p>
			</div>
		</section>

		<section class="ms-tab-pane" data-pane="exam">
			<div class="ms-card">
				<h3><?php esc_html_e( 'Published Exams', 'make-school' ); ?></h3>
				<?php if ( empty( $exams ) ) : ?>
					<p class="ms-muted"><?php esc_html_e( 'No published exams yet.', 'make-school' ); ?></p>
				<?php else : ?>
				<table class="ms-table">
					<thead><tr><th><?php esc_html_e( 'Name', 'make-school' ); ?></th><th><?php esc_html_e( 'Schedule', 'make-school' ); ?></th><th></th></tr></thead>
					<tbody>
					<?php foreach ( $exams as $e ) : ?>
						<tr>
							<td><strong><?php echo esc_html( $e->name ); ?></strong><br /><span class="ms-muted"><?php echo esc_html( $e->start_date ); ?> &rarr; <?php echo esc_html( $e->end_date ); ?></span></td>
							<td><pre class="ms-pre"><?php echo esc_html( $e->schedule ); ?></pre></td>
							<td>
								<a class="ms-btn ms-btn-small" target="_blank" href="<?php echo esc_url( add_query_arg( array( 'ms_print' => 'admit', 'exam_id' => (int) $e->id, 'student_id' => (int) $student->id ), home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Admit Card', 'make-school' ); ?></a>
								<a class="ms-btn ms-btn-small" target="_blank" href="<?php echo esc_url( add_query_arg( array( 'ms_print' => 'report', 'exam_id' => (int) $e->id, 'student_id' => (int) $student->id ), home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Report Card', 'make-school' ); ?></a>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
				<?php endif; ?>
			</div>
		</section>

		<section class="ms-tab-pane" data-pane="lms">
			<div class="ms-card">
				<h3><?php esc_html_e( 'Lessons & Materials', 'make-school' ); ?></h3>
				<?php if ( empty( $mats ) ) : ?>
					<p class="ms-muted"><?php esc_html_e( 'No lessons yet for your class.', 'make-school' ); ?></p>
				<?php else : ?>
					<div class="ms-lms-grid">
					<?php foreach ( $mats as $m ) :
						$embed = 'video' === $m->type ? Make_School_LMS::youtube_embed_url( $m->youtube_url ) : '';
					?>
						<div class="ms-lms-item">
							<header><strong><?php echo esc_html( $m->title ); ?></strong>
								<span class="ms-pill ms-pill-active"><?php echo esc_html( ucfirst( $m->type ) ); ?></span>
							</header>
							<p class="ms-muted"><?php echo esc_html( $m->subject ); ?></p>
							<?php if ( 'video' === $m->type && $embed ) : ?>
								<div class="ms-video-wrap"><iframe loading="lazy" src="<?php echo esc_url( $embed ); ?>" allowfullscreen></iframe></div>
							<?php elseif ( ! empty( $m->file_url ) ) : ?>
								<a class="ms-btn ms-btn-small" href="<?php echo esc_url( $m->file_url ); ?>" target="_blank"><?php esc_html_e( 'Download', 'make-school' ); ?></a>
							<?php endif; ?>
							<?php if ( ! empty( $m->description ) ) : ?>
								<p><?php echo esc_html( $m->description ); ?></p>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	</div>
</div>
