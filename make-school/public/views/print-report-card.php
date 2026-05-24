<?php
/**
 * Printable report card.
 *
 * @var array $report Report data structure from Make_School_Exams::report_card_data().
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$exam    = $report['exam'];
$student = $report['student'];
$logo    = get_option( 'make_school_school_logo', '' );
$school  = get_option( 'make_school_school_name', get_bloginfo( 'name' ) );
$address = get_option( 'make_school_school_address', '' );
$class   = Make_School_Helper::get_class( (int) $student->class_id );
$section = Make_School_Helper::get_section( (int) $student->section_id );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<title><?php esc_html_e( 'Report Card', 'make-school' ); ?> &middot; <?php echo esc_html( $student->full_name ); ?></title>
<link rel="stylesheet" href="<?php echo esc_url( MAKE_SCHOOL_PLUGIN_URL . 'public/css/print.css' ); ?>?v=<?php echo esc_attr( MAKE_SCHOOL_VERSION ); ?>" />
</head>
<body class="ms-print">
<div class="ms-print-wrap ms-report-card">
	<header class="ms-print-head">
		<?php if ( $logo ) : ?><img src="<?php echo esc_url( $logo ); ?>" alt="" class="ms-print-logo" /><?php endif; ?>
		<div>
			<h1><?php echo esc_html( $school ); ?></h1>
			<?php if ( $address ) : ?><p><?php echo esc_html( $address ); ?></p><?php endif; ?>
			<h2><?php esc_html_e( 'REPORT CARD', 'make-school' ); ?></h2>
			<p class="ms-muted"><?php echo esc_html( $exam->name ); ?></p>
		</div>
	</header>

	<section class="ms-print-section">
		<table class="ms-print-table">
			<tr><th><?php esc_html_e( 'Student', 'make-school' ); ?></th><td><?php echo esc_html( $student->full_name ); ?></td>
				<th><?php esc_html_e( 'Roll No', 'make-school' ); ?></th><td><?php echo esc_html( $student->roll_no ); ?></td></tr>
			<tr><th><?php esc_html_e( 'Class', 'make-school' ); ?></th><td><?php echo esc_html( $class ? $class->name : '' ); ?><?php echo $section ? ' / ' . esc_html( $section->name ) : ''; ?></td>
				<th><?php esc_html_e( 'Enrollment', 'make-school' ); ?></th><td><?php echo esc_html( $student->enrollment_id ); ?></td></tr>
		</table>
	</section>

	<section class="ms-print-section">
		<table class="ms-print-table ms-marks-table">
			<thead><tr>
				<th><?php esc_html_e( 'Subject', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Marks', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Max', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Percent', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Grade', 'make-school' ); ?></th>
			</tr></thead>
			<tbody>
			<?php if ( empty( $report['lines'] ) ) : ?>
				<tr><td colspan="5"><?php esc_html_e( 'No marks entered yet.', 'make-school' ); ?></td></tr>
			<?php else : foreach ( $report['lines'] as $line ) : ?>
				<tr>
					<td><?php echo esc_html( $line['subject'] ); ?></td>
					<td><?php echo esc_html( $line['marks'] ); ?></td>
					<td><?php echo esc_html( $line['max'] ); ?></td>
					<td><?php echo esc_html( $line['percent'] ); ?>%</td>
					<td><strong><?php echo esc_html( $line['grade'] ); ?></strong></td>
				</tr>
			<?php endforeach; endif; ?>
			</tbody>
			<tfoot>
				<tr>
					<th><?php esc_html_e( 'Total', 'make-school' ); ?></th>
					<th><?php echo esc_html( $report['total_obt'] ); ?></th>
					<th><?php echo esc_html( $report['total_max'] ); ?></th>
					<th><?php echo esc_html( $report['overall_pct'] ); ?>%</th>
					<th><?php echo esc_html( $report['overall_grade'] ); ?></th>
				</tr>
			</tfoot>
		</table>
	</section>

	<section class="ms-print-section ms-result-banner">
		<div><strong><?php esc_html_e( 'Overall:', 'make-school' ); ?></strong> <?php echo esc_html( $report['overall_pct'] ); ?>% (<?php echo esc_html( $report['overall_grade'] ); ?>)</div>
		<div class="ms-result-<?php echo esc_attr( strtolower( $report['result'] ) ); ?>"><?php echo esc_html( $report['result'] ); ?></div>
	</section>

	<footer class="ms-print-foot">
		<button onclick="window.print()" class="ms-btn ms-btn-primary"><?php esc_html_e( 'Print Report Card', 'make-school' ); ?></button>
	</footer>
</div>
</body>
</html>
