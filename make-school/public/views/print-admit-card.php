<?php
/**
 * Printable admit card.
 *
 * @var object $exam
 * @var object $student
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$logo     = get_option( 'make_school_school_logo', '' );
$school   = get_option( 'make_school_school_name', get_bloginfo( 'name' ) );
$address  = get_option( 'make_school_school_address', '' );
$class    = Make_School_Helper::get_class( (int) $student->class_id );
$section  = Make_School_Helper::get_section( (int) $student->section_id );
$subjects = json_decode( (string) $exam->subjects, true );
$subjects = is_array( $subjects ) ? $subjects : array();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<title><?php /* translators: %s: exam name */ printf( esc_html__( 'Admit Card - %s', 'make-school' ), esc_html( $exam->name ) ); ?></title>
<link rel="stylesheet" href="<?php echo esc_url( MAKE_SCHOOL_PLUGIN_URL . 'public/css/print.css' ); ?>?v=<?php echo esc_attr( MAKE_SCHOOL_VERSION ); ?>" />
</head>
<body class="ms-print">
<div class="ms-print-wrap ms-admit-card">
	<header class="ms-print-head">
		<?php if ( $logo ) : ?><img src="<?php echo esc_url( $logo ); ?>" alt="" class="ms-print-logo" /><?php endif; ?>
		<div>
			<h1><?php echo esc_html( $school ); ?></h1>
			<?php if ( $address ) : ?><p><?php echo esc_html( $address ); ?></p><?php endif; ?>
			<h2><?php esc_html_e( 'ADMIT CARD', 'make-school' ); ?></h2>
		</div>
	</header>

	<section class="ms-print-section">
		<div class="ms-row">
			<div class="ms-col">
				<table class="ms-print-table">
					<tr><th><?php esc_html_e( 'Exam', 'make-school' ); ?></th><td><?php echo esc_html( $exam->name ); ?></td></tr>
					<tr><th><?php esc_html_e( 'Student', 'make-school' ); ?></th><td><?php echo esc_html( $student->full_name ); ?></td></tr>
					<tr><th><?php esc_html_e( 'Roll No', 'make-school' ); ?></th><td><?php echo esc_html( $student->roll_no ); ?></td></tr>
					<tr><th><?php esc_html_e( 'Enrollment', 'make-school' ); ?></th><td><?php echo esc_html( $student->enrollment_id ); ?></td></tr>
					<tr><th><?php esc_html_e( 'Class', 'make-school' ); ?></th><td><?php echo esc_html( $class ? $class->name : '' ); ?> <?php echo $section ? '/ ' . esc_html( $section->name ) : ''; ?></td></tr>
					<tr><th><?php esc_html_e( 'Period', 'make-school' ); ?></th><td><?php echo esc_html( $exam->start_date ); ?> &rarr; <?php echo esc_html( $exam->end_date ); ?></td></tr>
				</table>
			</div>
			<?php if ( ! empty( $student->photo_url ) ) : ?>
				<div class="ms-col ms-col-photo"><img src="<?php echo esc_url( $student->photo_url ); ?>" alt="" /></div>
			<?php endif; ?>
		</div>
	</section>

	<section class="ms-print-section">
		<h3><?php esc_html_e( 'Schedule', 'make-school' ); ?></h3>
		<pre class="ms-pre"><?php echo esc_html( $exam->schedule ); ?></pre>
		<?php if ( ! empty( $subjects ) ) : ?>
			<p><strong><?php esc_html_e( 'Subjects:', 'make-school' ); ?></strong> <?php echo esc_html( implode( ', ', $subjects ) ); ?></p>
		<?php endif; ?>
	</section>

	<section class="ms-print-section ms-rules">
		<h3><?php esc_html_e( 'Instructions', 'make-school' ); ?></h3>
		<ol>
			<li><?php esc_html_e( 'Bring this admit card to the examination hall.', 'make-school' ); ?></li>
			<li><?php esc_html_e( 'Reach the venue at least 15 minutes before the start time.', 'make-school' ); ?></li>
			<li><?php esc_html_e( 'Electronic devices are strictly prohibited.', 'make-school' ); ?></li>
			<li><?php esc_html_e( 'Follow all invigilator instructions.', 'make-school' ); ?></li>
		</ol>
	</section>

	<footer class="ms-print-foot">
		<button onclick="window.print()" class="ms-btn ms-btn-primary"><?php esc_html_e( 'Print Admit Card', 'make-school' ); ?></button>
	</footer>
</div>
</body>
</html>
