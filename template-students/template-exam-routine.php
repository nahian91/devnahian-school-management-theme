<?php
/**
 * Template Name: Exam Routine.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$exam_routine_page_id = get_queried_object_id();
if ( ! $exam_routine_page_id ) {
	global $post;
	$exam_routine_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$bc_settings   = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $exam_routine_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

global $wpdb;
$table_exam_routine = $wpdb->prefix . 'devnahian_exam_routine';
$table_exams        = $wpdb->prefix . 'devnahian_exams';
$table_subjects     = $wpdb->prefix . 'devnahian_subjects';
$table_units        = $wpdb->prefix . 'devnahian_academic_units';

$routine_exists  = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_exam_routine ) ) === $table_exam_routine );
$exams_exists    = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_exams ) ) === $table_exams );
$subjects_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_subjects ) ) === $table_subjects );
$units_exists    = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_units ) ) === $table_units );

$exam_routine_rows = array();

if ( $routine_exists ) {
	$select_sql = 'SELECT er.id, er.exam_id, er.class_id, er.subject_id, er.shift, er.exam_date, er.start_time, er.end_time, er.room_no';
	$join_sql   = " FROM `{$table_exam_routine}` er"; // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared

	if ( $exams_exists ) {
		$select_sql .= ', e.exam_name';
		$join_sql   .= " LEFT JOIN `{$table_exams}` e ON er.exam_id = e.id"; // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}

	if ( $units_exists ) {
		$select_sql .= ', u.class_name';
		$join_sql   .= " LEFT JOIN `{$table_units}` u ON er.class_id = u.id"; // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}

	if ( $subjects_exists ) {
		$select_sql .= ', s.subject_name, s.subject_code';
		$join_sql   .= " LEFT JOIN `{$table_subjects}` s ON er.subject_id = s.id"; // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}

	$sql               = $select_sql . $join_sql . ' ORDER BY er.exam_date ASC, er.start_time ASC, er.id ASC';
	$exam_routine_rows = $wpdb->get_results( $sql, ARRAY_A ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	if ( ! is_array( $exam_routine_rows ) ) {
		$exam_routine_rows = array();
	}
}

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $exam_routine_page_id, '', '' );
}
?>

	<!-- মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: পরীক্ষার সময়সূচী কন্টেন্ট -->
			<main class="dnt-page-content">
				<?php if ( ! empty( $exam_routine_rows ) ) : ?>
					<div class="dnt-routine-table-wrapper">
						<table class="dnt-routine-table">
							<thead>
								<tr>
									<?php if ( $exams_exists ) : ?>
										<th><?php esc_html_e( 'পরীক্ষা', 'devnahian-school-website' ); ?></th>
									<?php endif; ?>
									<?php if ( $units_exists ) : ?>
										<th><?php esc_html_e( 'শ্রেণি', 'devnahian-school-website' ); ?></th>
									<?php endif; ?>
									<?php if ( $subjects_exists ) : ?>
										<th><?php esc_html_e( 'বিষয়', 'devnahian-school-website' ); ?></th>
									<?php endif; ?>
									<th><?php esc_html_e( 'তারিখ', 'devnahian-school-website' ); ?></th>
									<th><?php esc_html_e( 'সময়', 'devnahian-school-website' ); ?></th>
									<th><?php esc_html_e( 'শিফট / রুম', 'devnahian-school-website' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $exam_routine_rows as $row ) : ?>
									<?php
									$time_range = trim( (string) ( $row['start_time'] ?? '' ) );
									$end_time   = trim( (string) ( $row['end_time'] ?? '' ) );
									if ( '' !== $end_time ) {
										$time_range .= ( '' !== $time_range ? ' - ' : '' ) . $end_time;
									}
									$shift_room = trim( (string) ( $row['shift'] ?? '' ) );
									$room_no    = trim( (string) ( $row['room_no'] ?? '' ) );
									if ( '' !== $room_no ) {
										$shift_room .= ( '' !== $shift_room ? ' | ' : '' ) . $room_no;
									}
									?>
									<tr>
										<?php if ( $exams_exists ) : ?>
											<td><?php echo esc_html( (string) ( $row['exam_name'] ?? '' ) ); ?></td>
										<?php endif; ?>
										<?php if ( $units_exists ) : ?>
											<td><?php echo esc_html( (string) ( $row['class_name'] ?? '' ) ); ?></td>
										<?php endif; ?>
										<?php if ( $subjects_exists ) : ?>
											<td><?php echo esc_html( (string) ( $row['subject_name'] ?? '' ) ); ?></td>
										<?php endif; ?>
										<td><?php echo esc_html( (string) ( $row['exam_date'] ?? '' ) ); ?></td>
										<td><?php echo esc_html( $time_range ); ?></td>
										<td><?php echo esc_html( $shift_room ); ?></td>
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