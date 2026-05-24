<?php
/**
 * Invoices admin view.
 *
 * @var array  $rows
 * @var string $status
 * @var array  $fee_types
 * @var array  $classes
 * @var array  $students
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$tabs = array(
	''               => __( 'All', 'make-school' ),
	'unpaid'         => __( 'Unpaid', 'make-school' ),
	'partially_paid' => __( 'Partially Paid', 'make-school' ),
	'paid'           => __( 'Paid', 'make-school' ),
);
?>
<div class="wrap ms-admin-wrap">
	<h1><?php esc_html_e( 'Invoices & Payments', 'make-school' ); ?></h1>

	<div class="ms-row">
		<div class="ms-col ms-col-1of2">
			<div class="ms-card">
				<h2><?php esc_html_e( 'Bulk Invoice Generator', 'make-school' ); ?></h2>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="ms-form">
					<?php wp_nonce_field( 'make_school_generate_invoices' ); ?>
					<input type="hidden" name="action" value="make_school_generate_invoices" />

					<p><label><?php esc_html_e( 'Mode', 'make-school' ); ?></label>
						<select name="mode" class="ms-mode-switch">
							<option value="class"><?php esc_html_e( 'Class / Section (bulk)', 'make-school' ); ?></option>
							<option value="student"><?php esc_html_e( 'Single Student', 'make-school' ); ?></option>
						</select></p>

					<div class="ms-mode-class">
						<p><label><?php esc_html_e( 'Class', 'make-school' ); ?></label>
							<select name="class_id" class="ms-class-select">
								<option value="0"><?php esc_html_e( '— All classes —', 'make-school' ); ?></option>
								<?php foreach ( $classes as $c ) : ?>
									<option value="<?php echo (int) $c->id; ?>"><?php echo esc_html( $c->name ); ?></option>
								<?php endforeach; ?>
							</select></p>
						<p><label><?php esc_html_e( 'Section', 'make-school' ); ?></label>
							<select name="section_id" class="ms-section-select">
								<option value="0"><?php esc_html_e( '— All sections —', 'make-school' ); ?></option>
							</select></p>
					</div>

					<div class="ms-mode-student" style="display:none">
						<p><label><?php esc_html_e( 'Student', 'make-school' ); ?></label>
							<select name="student_id">
								<option value="0">—</option>
								<?php foreach ( $students as $s ) : ?>
									<option value="<?php echo (int) $s->id; ?>"><?php echo esc_html( $s->full_name ); ?> (<?php echo esc_html( $s->roll_no ); ?>)</option>
								<?php endforeach; ?>
							</select></p>
					</div>

					<p><label><?php esc_html_e( 'Fee Type', 'make-school' ); ?></label>
						<select name="fee_type_id" required>
							<option value="">—</option>
							<?php foreach ( $fee_types as $f ) : ?>
								<option value="<?php echo (int) $f->id; ?>" data-amount="<?php echo esc_attr( $f->default_amount ); ?>"><?php echo esc_html( $f->name ); ?> &middot; <?php echo esc_html( Make_School_Helper::format_money( $f->default_amount ) ); ?></option>
							<?php endforeach; ?>
						</select></p>

					<p><label><?php esc_html_e( 'Amount Override', 'make-school' ); ?></label>
						<input type="number" min="0" step="0.01" name="amount" value="0" /> <span class="ms-muted"><?php esc_html_e( '(0 = use default)', 'make-school' ); ?></span></p>

					<p><label><?php esc_html_e( 'Due Date', 'make-school' ); ?></label>
						<input type="date" name="due_date" value="" /></p>

					<p><button class="button button-primary"><?php esc_html_e( 'Generate Invoices', 'make-school' ); ?></button></p>
				</form>
			</div>
		</div>

		<div class="ms-col ms-col-1of2">
			<div class="ms-card">
				<h2><?php esc_html_e( 'Record Payment', 'make-school' ); ?></h2>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="ms-form">
					<?php wp_nonce_field( 'make_school_record_payment' ); ?>
					<input type="hidden" name="action" value="make_school_record_payment" />

					<p><label><?php esc_html_e( 'Invoice ID', 'make-school' ); ?></label>
						<input type="number" name="invoice_id" required /></p>
					<p><label><?php esc_html_e( 'Amount', 'make-school' ); ?></label>
						<input type="number" min="0" step="0.01" name="amount" required /></p>
					<p><label><?php esc_html_e( 'Method', 'make-school' ); ?></label>
						<select name="method">
							<option value="manual"><?php esc_html_e( 'Manual / Cash', 'make-school' ); ?></option>
							<option value="bank"><?php esc_html_e( 'Bank Transfer', 'make-school' ); ?></option>
							<option value="card"><?php esc_html_e( 'Card', 'make-school' ); ?></option>
							<option value="upi"><?php esc_html_e( 'UPI', 'make-school' ); ?></option>
							<option value="stripe"><?php esc_html_e( 'Stripe', 'make-school' ); ?></option>
							<option value="razorpay"><?php esc_html_e( 'Razorpay', 'make-school' ); ?></option>
						</select></p>
					<p><label><?php esc_html_e( 'Transaction Ref', 'make-school' ); ?></label>
						<input type="text" name="transaction_ref" /></p>
					<p><label><?php esc_html_e( 'Notes', 'make-school' ); ?></label>
						<textarea name="notes" rows="2" class="large-text"></textarea></p>
					<p><button class="button button-primary"><?php esc_html_e( 'Record Payment', 'make-school' ); ?></button></p>
				</form>
			</div>
		</div>
	</div>

	<ul class="subsubsub" style="margin-top:1em">
		<?php $i = 0; foreach ( $tabs as $key => $label ) : $i++; ?>
			<li><a class="<?php echo $status === $key ? 'current' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-invoices' . ( $key ? '&status=' . $key : '' ) ) ); ?>"><?php echo esc_html( $label ); ?></a><?php echo $i < count( $tabs ) ? ' |' : ''; ?></li>
		<?php endforeach; ?>
	</ul>

	<div class="ms-card" style="clear:both">
		<table class="widefat striped">
			<thead><tr>
				<th>ID</th>
				<th><?php esc_html_e( 'Invoice #', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Student', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Fee', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Amount', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Paid', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Due', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Status', 'make-school' ); ?></th>
				<th></th>
			</tr></thead>
			<tbody>
			<?php if ( empty( $rows ) ) : ?>
				<tr><td colspan="9"><?php esc_html_e( 'No invoices.', 'make-school' ); ?></td></tr>
			<?php else : foreach ( $rows as $r ) : ?>
				<tr>
					<td><?php echo esc_html( $r->id ); ?></td>
					<td><code><?php echo esc_html( $r->invoice_number ); ?></code></td>
					<td><?php echo esc_html( $r->student_name ); ?> <span class="ms-muted">(<?php echo esc_html( $r->roll_no ); ?>)</span></td>
					<td><?php echo esc_html( $r->fee_name ); ?></td>
					<td><?php echo esc_html( Make_School_Helper::format_money( $r->amount ) ); ?></td>
					<td><?php echo esc_html( Make_School_Helper::format_money( $r->paid_amount ) ); ?></td>
					<td><?php echo esc_html( $r->due_date ? $r->due_date : '-' ); ?></td>
					<td><span class="ms-pill ms-pill-<?php echo esc_attr( $r->status ); ?>"><?php echo esc_html( str_replace( '_', ' ', ucfirst( $r->status ) ) ); ?></span></td>
					<td>
						<a class="button button-small" target="_blank" href="<?php echo esc_url( add_query_arg( array( 'ms_print' => 'receipt', 'id' => (int) $r->id ), home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Receipt', 'make-school' ); ?></a>
						<a class="button button-small ms-confirm" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=make_school_delete_invoice&id=' . (int) $r->id ), 'make_school_delete_invoice_' . (int) $r->id ) ); ?>"><?php esc_html_e( 'Delete', 'make-school' ); ?></a>
					</td>
				</tr>
			<?php endforeach; endif; ?>
			</tbody>
		</table>
	</div>
</div>
