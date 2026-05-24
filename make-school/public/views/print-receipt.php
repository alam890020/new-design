<?php
/**
 * Printable invoice receipt.
 *
 * @var object $invoice
 * @var array  $payments
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$logo    = get_option( 'make_school_school_logo', '' );
$school  = get_option( 'make_school_school_name', get_bloginfo( 'name' ) );
$address = get_option( 'make_school_school_address', '' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<title><?php echo esc_html( $invoice->invoice_number ); ?></title>
<link rel="stylesheet" href="<?php echo esc_url( MAKE_SCHOOL_PLUGIN_URL . 'public/css/print.css' ); ?>?v=<?php echo esc_attr( MAKE_SCHOOL_VERSION ); ?>" />
</head>
<body class="ms-print">
<div class="ms-print-wrap">
	<header class="ms-print-head">
		<?php if ( $logo ) : ?><img src="<?php echo esc_url( $logo ); ?>" alt="" class="ms-print-logo" /><?php endif; ?>
		<div>
			<h1><?php echo esc_html( $school ); ?></h1>
			<?php if ( $address ) : ?><p><?php echo esc_html( $address ); ?></p><?php endif; ?>
		</div>
		<div class="ms-print-meta">
			<strong><?php esc_html_e( 'INVOICE', 'make-school' ); ?></strong>
			<div><?php echo esc_html( $invoice->invoice_number ); ?></div>
			<div><?php echo esc_html( $invoice->created_at ); ?></div>
		</div>
	</header>

	<section class="ms-print-section">
		<table class="ms-print-table">
			<tr><th><?php esc_html_e( 'Student', 'make-school' ); ?></th><td><?php echo esc_html( $invoice->student_name ); ?> (<?php echo esc_html( $invoice->roll_no ); ?>)</td></tr>
			<tr><th><?php esc_html_e( 'Enrollment', 'make-school' ); ?></th><td><?php echo esc_html( $invoice->enrollment_id ); ?></td></tr>
			<tr><th><?php esc_html_e( 'Fee', 'make-school' ); ?></th><td><?php echo esc_html( $invoice->fee_name ); ?></td></tr>
			<tr><th><?php esc_html_e( 'Due Date', 'make-school' ); ?></th><td><?php echo esc_html( $invoice->due_date ? $invoice->due_date : '-' ); ?></td></tr>
		</table>
	</section>

	<section class="ms-print-section">
		<table class="ms-print-table ms-print-amounts">
			<tr><th><?php esc_html_e( 'Total Amount', 'make-school' ); ?></th><td><?php echo esc_html( Make_School_Helper::format_money( $invoice->amount ) ); ?></td></tr>
			<tr><th><?php esc_html_e( 'Paid Amount', 'make-school' ); ?></th><td><?php echo esc_html( Make_School_Helper::format_money( $invoice->paid_amount ) ); ?></td></tr>
			<tr><th><?php esc_html_e( 'Balance', 'make-school' ); ?></th><td><strong><?php echo esc_html( Make_School_Helper::format_money( max( 0, (float) $invoice->amount - (float) $invoice->paid_amount ) ) ); ?></strong></td></tr>
			<tr><th><?php esc_html_e( 'Status', 'make-school' ); ?></th><td><?php echo esc_html( str_replace( '_', ' ', ucfirst( $invoice->status ) ) ); ?></td></tr>
		</table>
	</section>

	<?php if ( ! empty( $payments ) ) : ?>
	<section class="ms-print-section">
		<h3><?php esc_html_e( 'Payment History', 'make-school' ); ?></h3>
		<table class="ms-print-table">
			<thead><tr><th><?php esc_html_e( 'Date', 'make-school' ); ?></th><th><?php esc_html_e( 'Method', 'make-school' ); ?></th><th><?php esc_html_e( 'Reference', 'make-school' ); ?></th><th><?php esc_html_e( 'Amount', 'make-school' ); ?></th></tr></thead>
			<tbody>
			<?php foreach ( $payments as $p ) : ?>
				<tr><td><?php echo esc_html( $p->paid_at ); ?></td><td><?php echo esc_html( $p->method ); ?></td><td><?php echo esc_html( $p->transaction_ref ); ?></td><td><?php echo esc_html( Make_School_Helper::format_money( $p->amount ) ); ?></td></tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</section>
	<?php endif; ?>

	<footer class="ms-print-foot">
		<button onclick="window.print()" class="ms-btn ms-btn-primary"><?php esc_html_e( 'Print', 'make-school' ); ?></button>
		<p class="ms-muted"><?php esc_html_e( 'Thank you for your payment.', 'make-school' ); ?></p>
	</footer>
</div>
</body>
</html>
