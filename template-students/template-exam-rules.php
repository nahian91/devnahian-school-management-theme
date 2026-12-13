<?php
/**
 * Template Name: Template Exam Rules
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$exam_rules_metabox_file = get_template_directory() . '/inc/page-exam-rules-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_exam_rules_meta' ) && file_exists( $exam_rules_metabox_file ) ) {
	require_once $exam_rules_metabox_file;
}

$exam_page_id = get_queried_object_id();
if ( ! $exam_page_id ) {
	global $post;
	$exam_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_er = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_exam_rules_bilingual_val' ) ) {
		return devnahian_get_exam_rules_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$meta = function_exists( 'devnahian_get_template_exam_rules_meta' )
	? devnahian_get_template_exam_rules_meta( $exam_page_id )
	: array();

$eval_heading    = $pick_er( $meta['eval_heading_bn'] ?? '', $meta['eval_heading_en'] ?? '' );
$eval_intro      = $pick_er( $meta['eval_intro_bn'] ?? '', $meta['eval_intro_en'] ?? '' );
$steps_list      = ! empty( $meta['steps'] ) && is_array( $meta['steps'] ) ? $meta['steps'] : array();
$grading_heading = $pick_er( $meta['grading_heading_bn'] ?? '', $meta['grading_heading_en'] ?? '' );
$grading_intro   = $pick_er( $meta['grading_intro_bn'] ?? '', $meta['grading_intro_en'] ?? '' );
$grading_rows    = ! empty( $meta['grading_rows'] ) && is_array( $meta['grading_rows'] ) ? $meta['grading_rows'] : array();
$rules_heading   = $pick_er( $meta['rules_heading_bn'] ?? '', $meta['rules_heading_en'] ?? '' );
$rules_list      = ! empty( $meta['rules'] ) && is_array( $meta['rules'] ) ? $meta['rules'] : array();

$col_marks   = $pick_er( $meta['col_marks_bn'] ?? '', $meta['col_marks_en'] ?? '' );
$col_grade   = $pick_er( $meta['col_grade_bn'] ?? '', $meta['col_grade_en'] ?? '' );
$col_gp      = $pick_er( $meta['col_gp_bn'] ?? '', $meta['col_gp_en'] ?? '' );
$col_remarks = $pick_er( $meta['col_remarks_bn'] ?? '', $meta['col_remarks_en'] ?? '' );

$bc_settings   = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $exam_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $exam_page_id, '', '' );
}
?>

	<!-- মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: পরীক্ষা পদ্ধতি কন্টেন্ট -->
			<main class="dnt-page-content">
				<?php if ( '' !== $eval_heading ) : ?>
					<h2 class="dnt-section-heading"><i class="fa-solid fa-square-poll-vertical" aria-hidden="true"></i> <?php echo esc_html( $eval_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== $eval_intro ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $eval_intro ) ) ); ?>
					</p>
				<?php endif; ?>

				<!-- পরীক্ষার ধাপসমূহ -->
				<?php if ( ! empty( $steps_list ) ) : ?>
					<div class="dnt-exam-step-grid">
						<?php foreach ( $steps_list as $step ) : ?>
							<?php
							$s_title = $pick_er( $step['title_bn'] ?? '', $step['title_en'] ?? '' );
							$s_desc  = $pick_er( $step['desc_bn'] ?? '', $step['desc_en'] ?? '' );
							if ( '' === $s_title && '' === $s_desc ) {
								continue;
							}
							?>
							<div class="dnt-exam-card">
								<?php if ( '' !== $s_title ) : ?>
									<h4><?php echo esc_html( $s_title ); ?></h4>
								<?php endif; ?>
								<?php if ( '' !== $s_desc ) : ?>
									<p><?php echo wp_kses_post( nl2br( esc_html( $s_desc ) ) ); ?></p>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $grading_heading ) : ?>
					<h2 class="dnt-section-heading"><i class="fa-solid fa-table-list" aria-hidden="true"></i> <?php echo esc_html( $grading_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== $grading_intro ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $grading_intro ) ) ); ?>
					</p>
				<?php endif; ?>

				<!-- গ্রেডিং টেবিল -->
				<?php if ( ! empty( $grading_rows ) ) : ?>
					<div class="dnt-table-wrapper">
						<table class="dnt-table">
							<thead>
								<tr>
									<th><?php echo esc_html( $col_marks ); ?></th>
									<th><?php echo esc_html( $col_grade ); ?></th>
									<th><?php echo esc_html( $col_gp ); ?></th>
									<th><?php echo esc_html( $col_remarks ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $grading_rows as $g_row ) : ?>
									<tr>
										<td><?php echo esc_html( $pick_er( $g_row['marks_bn'] ?? '', $g_row['marks_en'] ?? '' ) ); ?></td>
										<td><?php echo esc_html( $pick_er( $g_row['grade_bn'] ?? '', $g_row['grade_en'] ?? '' ) ); ?></td>
										<td><?php echo esc_html( $pick_er( $g_row['gp_bn'] ?? '', $g_row['gp_en'] ?? '' ) ); ?></td>
										<td><?php echo esc_html( $pick_er( $g_row['remark_bn'] ?? '', $g_row['remark_en'] ?? '' ) ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $rules_heading ) : ?>
					<h2 class="dnt-section-heading"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i> <?php echo esc_html( $rules_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( ! empty( $rules_list ) ) : ?>
					<ul class="dnt-rule-list">
						<?php foreach ( $rules_list as $rule ) : ?>
							<?php $r_text = $pick_er( $rule['bn'] ?? '', $rule['en'] ?? '' ); ?>
							<?php if ( '' !== $r_text ) : ?>
								<li><i class="fa-solid fa-circle-chevron-right" aria-hidden="true"></i> <?php echo esc_html( $r_text ); ?></li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>