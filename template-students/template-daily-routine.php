<?php
/**
 * Template Name: Daily Routine.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$routine_page_id = get_queried_object_id();
if ( ! $routine_page_id ) {
	global $post;
	$routine_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$bc_settings   = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $routine_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

global $wpdb;
$table_routine = $wpdb->prefix . 'devnahian_routine';
$routine_rows  = array();

$table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_routine ) ) === $table_routine );
if ( $table_exists ) {
	$routine_rows = $wpdb->get_results(
		"SELECT id, class_id, section_id, subject_id, teacher_id, day_name, shift, start_time, end_time, room_no, academic_year FROM `{$table_routine}` ORDER BY start_time ASC, id ASC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		ARRAY_A
	);
	if ( ! is_array( $routine_rows ) ) {
		$routine_rows = array();
	}
}

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $routine_page_id, '', '' );
}
?>

	<!-- মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: দৈনন্দিন কার্যাবলী কন্টেন্ট -->
			<main class="dnt-page-content">
				<?php if ( ! empty( $routine_rows ) ) : ?>
					<div class="dnt-routine-table-wrapper">
						<table class="dnt-routine-table">
							<thead>
								<tr>
									<th><?php esc_html_e( 'দিন', 'devnahian-school-website' ); ?></th>
									<th><?php esc_html_e( 'শুরুর সময়', 'devnahian-school-website' ); ?></th>
									<th><?php esc_html_e( 'শেষের সময়', 'devnahian-school-website' ); ?></th>
									<th><?php esc_html_e( 'রুম', 'devnahian-school-website' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $routine_rows as $row ) : ?>
									<tr>
										<td><?php echo esc_html( (string) ( $row['day_name'] ?? '' ) ); ?></td>
										<td><?php echo esc_html( (string) ( $row['start_time'] ?? '' ) ); ?></td>
										<td><?php echo esc_html( (string) ( $row['end_time'] ?? '' ) ); ?></td>
										<td><?php echo esc_html( (string) ( $row['room_no'] ?? '' ) ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>