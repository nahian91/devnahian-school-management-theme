<?php
/**
 * Template Name: Template Vacation
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$page_id = get_queried_object_id();
if ( ! $page_id ) {
	global $post;
	$page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_vc = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$meta = array();
if ( $page_id && function_exists( 'devnahian_get_template_vacation_meta' ) ) {
	$fetched_meta = devnahian_get_template_vacation_meta( $page_id );
	if ( is_array( $fetched_meta ) ) {
		$meta = $fetched_meta;
	}
}

$main_heading   = $pick_vc( $meta['main_heading_bn'] ?? '', $meta['main_heading_en'] ?? '' );
$intro_text     = $pick_vc( $meta['intro_text_bn'] ?? '', $meta['intro_text_en'] ?? '' );
$categories     = ! empty( $meta['categories'] ) && is_array( $meta['categories'] ) ? $meta['categories'] : array();
$schedule_title = $pick_vc( $meta['schedule_title_bn'] ?? '', $meta['schedule_title_en'] ?? '' );
$col_name       = $pick_vc( $meta['col_name_bn'] ?? '', $meta['col_name_en'] ?? '' );
$col_start      = $pick_vc( $meta['col_start_bn'] ?? '', $meta['col_start_en'] ?? '' );
$col_end        = $pick_vc( $meta['col_end_bn'] ?? '', $meta['col_end_en'] ?? '' );
$col_days       = $pick_vc( $meta['col_days_bn'] ?? '', $meta['col_days_en'] ?? '' );
$vacation_rows  = ! empty( $meta['vacations'] ) && is_array( $meta['vacations'] ) ? $meta['vacations'] : array();
$note_heading   = $pick_vc( $meta['note_heading_bn'] ?? '', $meta['note_heading_en'] ?? '' );
$note_items     = ! empty( $meta['notes'] ) && is_array( $meta['notes'] ) ? $meta['notes'] : array();

$bc_settings   = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $page_id, '', '' );
}
?>

	<!-- মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">
				<?php if ( '' !== $main_heading ) : ?>
					<h2 class="dnt-section-heading">
						<svg class="dnt-icon dnt-icon-lg dnt-text-primary" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/></svg>
						<?php echo esc_html( $main_heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( '' !== $intro_text ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $intro_text ) ) ); ?>
					</p>
				<?php endif; ?>

				<!-- ছুটির ক্যাটাগরি কার্ড -->
				<?php if ( ! empty( $categories ) ) : ?>
					<div class="dnt-gb-grid">
						<?php foreach ( $categories as $cat ) : ?>
							<?php
							$c_name = $pick_vc( $cat['name_bn'] ?? '', $cat['name_en'] ?? '' );
							$c_desc = $pick_vc( $cat['desc_bn'] ?? '', $cat['desc_en'] ?? '' );
							if ( '' === $c_name && '' === $c_desc ) {
								continue;
							}
							?>
							<div class="dnt-gb-card">
								<?php if ( '' !== $c_name ) : ?>
									<div class="dnt-gb-name"><?php echo esc_html( $c_name ); ?></div>
								<?php endif; ?>
								<?php if ( '' !== $c_desc ) : ?>
									<div class="dnt-gb-desc"><?php echo wp_kses_post( nl2br( esc_html( $c_desc ) ) ); ?></div>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $schedule_title ) : ?>
					<h3 class="dnt-gb-category-title"><?php echo esc_html( $schedule_title ); ?></h3>
				<?php endif; ?>

				<?php if ( ! empty( $vacation_rows ) ) : ?>
					<div class="dnt-routine-table-wrapper">
						<table class="dnt-routine-table">
							<thead>
								<tr>
									<th><?php echo esc_html( $col_name ); ?></th>
									<th><?php echo esc_html( $col_start ); ?></th>
									<th><?php echo esc_html( $col_end ); ?></th>
									<th><?php echo esc_html( $col_days ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $vacation_rows as $item ) : ?>
									<?php
									$v_name  = $pick_vc( $item['name_bn'] ?? ( $item['name'] ?? '' ), $item['name_en'] ?? '' );
									$v_start = $pick_vc( $item['start_bn'] ?? ( $item['start'] ?? '' ), $item['start_en'] ?? '' );
									$v_end   = $pick_vc( $item['end_bn'] ?? ( $item['end'] ?? '' ), $item['end_en'] ?? '' );
									$v_days  = $pick_vc( $item['days_bn'] ?? ( $item['days'] ?? '' ), $item['days_en'] ?? '' );
									$is_hi   = ! empty( $item['highlight'] );
									if ( '' === $v_name && '' === $v_start && '' === $v_end && '' === $v_days ) {
										continue;
									}
									?>
									<tr<?php echo $is_hi ? ' class="dnt-row-highlight"' : ''; ?>>
										<td><?php echo esc_html( $v_name ); ?></td>
										<td><?php echo esc_html( $v_start ); ?></td>
										<td><?php echo esc_html( $v_end ); ?></td>
										<td><?php echo esc_html( $v_days ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				<?php endif; ?>

				<!-- সতর্কতা ও নির্দেশিকা -->
				<?php if ( '' !== $note_heading || ! empty( $note_items ) ) : ?>
					<div class="dnt-notice-alert dnt-vacation-alert">
						<svg class="dnt-icon dnt-icon-md dnt-vacation-alert-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
						<div>
							<?php if ( '' !== $note_heading ) : ?>
								<strong><?php echo esc_html( $note_heading ); ?></strong>
							<?php endif; ?>
							<?php if ( ! empty( $note_items ) ) : ?>
								<ul class="dnt-vacation-alert-list">
									<?php foreach ( $note_items as $note ) : ?>
										<?php $n_text = $pick_vc( $note['bn'] ?? ( $note['text_bn'] ?? '' ), $note['en'] ?? ( $note['text_en'] ?? '' ) ); ?>
										<?php if ( '' !== $n_text ) : ?>
											<li><?php echo esc_html( $n_text ); ?></li>
										<?php endif; ?>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>