<?php
/**
 * Teacher dashboard view (attendance grid).
 *
 * @var array $classes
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
			<h2 class="ms-section-title"><?php esc_html_e( 'Teacher Dashboard', 'make-school' ); ?></h2>
			<p class="ms-muted"><?php esc_html_e( 'Take attendance and review your classes.', 'make-school' ); ?></p>
		</div>
		<div class="ms-dash-actions">
			<a class="ms-btn" href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Logout', 'make-school' ); ?></a>
		</div>
	</div>

	<div class="ms-card">
		<h3><?php esc_html_e( 'Attendance Roster', 'make-school' ); ?></h3>
		<form class="ms-form ms-attendance-filter" id="ms-attendance-filter">
			<label class="ms-field">
				<span><?php esc_html_e( 'Class', 'make-school' ); ?></span>
				<select class="ms-class-select" required>
					<option value="0">—</option>
					<?php foreach ( $classes as $c ) : ?>
						<option value="<?php echo (int) $c->id; ?>"><?php echo esc_html( $c->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="ms-field">
				<span><?php esc_html_e( 'Section', 'make-school' ); ?></span>
				<select class="ms-section-select" required>
					<option value="0">—</option>
				</select>
			</label>
			<label class="ms-field">
				<span><?php esc_html_e( 'Date', 'make-school' ); ?></span>
				<input type="date" class="ms-att-date" value="<?php echo esc_attr( current_time( 'Y-m-d' ) ); ?>" />
			</label>
			<div class="ms-field ms-field-button">
				<button type="submit" class="ms-btn ms-btn-primary"><?php esc_html_e( 'Load Roster', 'make-school' ); ?></button>
			</div>
		</form>

		<div id="ms-attendance-grid" class="ms-roster-wrap"></div>
	</div>
</div>
