<?php
/**
 * Admin dashboard view.
 *
 * @var array $stats Stats associative array.
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$session = Make_School_Helper::get_current_session();
?>
<div class="wrap ms-admin-wrap">
	<h1 class="wp-heading-inline"><?php esc_html_e( 'MAKE SCHOOL Dashboard', 'make-school' ); ?></h1>
	<p class="ms-muted">
		<?php
		printf(
			/* translators: %s: school name */
			esc_html__( 'Welcome back to %s.', 'make-school' ),
			esc_html( get_option( 'make_school_school_name', get_bloginfo( 'name' ) ) )
		);
		?>
		<?php if ( $session ) : ?>
			&middot; <?php esc_html_e( 'Current Session:', 'make-school' ); ?> <strong><?php echo esc_html( $session->name ); ?></strong>
		<?php endif; ?>
	</p>

	<div class="ms-stat-grid">
		<div class="ms-stat-card"><span class="ms-stat-num"><?php echo esc_html( $stats['branches'] ); ?></span><span class="ms-stat-label"><?php esc_html_e( 'Branches', 'make-school' ); ?></span></div>
		<div class="ms-stat-card"><span class="ms-stat-num"><?php echo esc_html( $stats['students'] ); ?></span><span class="ms-stat-label"><?php esc_html_e( 'Students', 'make-school' ); ?></span></div>
		<div class="ms-stat-card"><span class="ms-stat-num"><?php echo esc_html( $stats['pending'] ); ?></span><span class="ms-stat-label"><?php esc_html_e( 'Pending Admissions', 'make-school' ); ?></span></div>
		<div class="ms-stat-card"><span class="ms-stat-num"><?php echo esc_html( $stats['invoices'] ); ?></span><span class="ms-stat-label"><?php esc_html_e( 'Invoices', 'make-school' ); ?></span></div>
		<div class="ms-stat-card"><span class="ms-stat-num"><?php echo esc_html( $stats['unpaid'] ); ?></span><span class="ms-stat-label"><?php esc_html_e( 'Unpaid Invoices', 'make-school' ); ?></span></div>
		<div class="ms-stat-card"><span class="ms-stat-num"><?php echo esc_html( Make_School_Helper::format_money( $stats['collected'] ) ); ?></span><span class="ms-stat-label"><?php esc_html_e( 'Collected', 'make-school' ); ?></span></div>
	</div>

	<div class="ms-row">
		<div class="ms-col">
			<div class="ms-card">
				<h2><?php esc_html_e( 'Quick Links', 'make-school' ); ?></h2>
				<ul class="ms-quick-links">
					<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-branches' ) ); ?>"><?php esc_html_e( 'Manage Branches', 'make-school' ); ?></a></li>
					<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-sessions' ) ); ?>"><?php esc_html_e( 'Manage Sessions', 'make-school' ); ?></a></li>
					<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-classes' ) ); ?>"><?php esc_html_e( 'Classes & Sections', 'make-school' ); ?></a></li>
					<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-admissions' ) ); ?>"><?php esc_html_e( 'Review Admissions', 'make-school' ); ?></a></li>
					<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-invoices' ) ); ?>"><?php esc_html_e( 'Generate Invoices', 'make-school' ); ?></a></li>
					<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-exams' ) ); ?>"><?php esc_html_e( 'Setup Exams', 'make-school' ); ?></a></li>
					<li><a href="<?php echo esc_url( admin_url( 'admin.php?page=make-school-lms' ) ); ?>"><?php esc_html_e( 'LMS Materials', 'make-school' ); ?></a></li>
				</ul>
			</div>
		</div>
		<div class="ms-col">
			<div class="ms-card">
				<h2><?php esc_html_e( 'Shortcodes', 'make-school' ); ?></h2>
				<table class="widefat striped">
					<tbody>
						<tr><td><code>[make_school_login_form]</code></td><td><?php esc_html_e( 'Custom login portal', 'make-school' ); ?></td></tr>
						<tr><td><code>[make_school_admission_form]</code></td><td><?php esc_html_e( 'Public admission/registration form', 'make-school' ); ?></td></tr>
						<tr><td><code>[make_school_student_dashboard]</code></td><td><?php esc_html_e( 'Student dashboard', 'make-school' ); ?></td></tr>
						<tr><td><code>[make_school_teacher_dashboard]</code></td><td><?php esc_html_e( 'Teacher dashboard', 'make-school' ); ?></td></tr>
						<tr><td><code>[make_school_parent_dashboard]</code></td><td><?php esc_html_e( 'Parent dashboard', 'make-school' ); ?></td></tr>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
