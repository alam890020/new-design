<?php
/**
 * Students directory view.
 *
 * @var array $rows
 *
 * @package MakeSchool
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap ms-admin-wrap">
	<h1><?php esc_html_e( 'Students Directory', 'make-school' ); ?></h1>
	<div class="ms-card">
		<table class="widefat striped">
			<thead><tr>
				<th>#</th>
				<th><?php esc_html_e( 'Enrollment', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Roll No', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Name', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Class / Section', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Email', 'make-school' ); ?></th>
				<th><?php esc_html_e( 'Mobile', 'make-school' ); ?></th>
			</tr></thead>
			<tbody>
			<?php if ( empty( $rows ) ) : ?>
				<tr><td colspan="7"><?php esc_html_e( 'No students yet.', 'make-school' ); ?></td></tr>
			<?php else : foreach ( $rows as $r ) : ?>
				<tr>
					<td><?php echo esc_html( $r->id ); ?></td>
					<td><code><?php echo esc_html( $r->enrollment_id ); ?></code></td>
					<td><?php echo esc_html( $r->roll_no ); ?></td>
					<td><strong><?php echo esc_html( $r->full_name ); ?></strong></td>
					<td><?php echo esc_html( $r->class_name ); ?> / <?php echo esc_html( $r->section_name ); ?></td>
					<td><?php echo esc_html( $r->email ); ?></td>
					<td><?php echo esc_html( $r->mobile ); ?></td>
				</tr>
			<?php endforeach; endif; ?>
			</tbody>
		</table>
	</div>
</div>
