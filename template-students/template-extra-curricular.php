<?php
/**
 * Template Name: Template Extra Curricullam.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$extra_metabox_file = get_template_directory() . '/inc/page-extra-curricullam-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_extra_meta' ) && file_exists( $extra_metabox_file ) ) {
	require_once $extra_metabox_file;
}

$extra_page_id = get_queried_object_id();
if ( ! $extra_page_id ) {
	global $post;
	$extra_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_ec = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_extra_bilingual_val' ) ) {
		return devnahian_get_extra_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

/**
 * Resolve clean inline SVG icon from icon key/class or fallback type.
 *
 * @param string $icon_key Icon class or slug.
 * @param string $fallback Fallback icon type ('club' or 'achievement').
 * @return string
 */
$render_ec_svg = static function ( $icon_key, $fallback = 'club' ) {
	$key = strtolower( trim( (string) $icon_key ) );
	if ( '' === $key ) {
		return '';
	}

	$svgs = array(
		'flask'  => '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 2v7.31"/><path d="M14 9.3V1.99"/><path d="M8.5 2h7"/><path d="M14 9.3a6.5 6.5 0 1 1-4 0"/><path d="M5.52 16h12.96"/></svg>',
		'debate' => '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>',
		'camera' => '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/></svg>',
		'sports' => '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M11.9 6.7s-3 1.3-5 3.6c0 0 0 3.6 1.9 5.9 0 0 3.1.7 6.2 0 0 0 1.9-2.3 1.9-5.9 0 .1-2-2.3-5-3.6"/><path d="M11.9 6.7V2"/><path d="M16.9 10.3l4.5-1.5"/><path d="M15 16.2l2.8 3.8"/><path d="M8.8 16.2L6 20"/><path d="M6.9 10.3L2.4 8.8"/></svg>',
		'music'  => '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>',
		'book'   => '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/></svg>',
		'scout'  => '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>',
		'award'  => '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>',
		'trophy' => '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>',
		'star'   => '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
	);

	if ( false !== strpos( $key, 'flask' ) || false !== strpos( $key, 'science' ) || false !== strpos( $key, 'atom' ) ) {
		return $svgs['flask'];
	}
	if ( false !== strpos( $key, 'pen' ) || false !== strpos( $key, 'debate' ) || false !== strpos( $key, 'mic' ) || false !== strpos( $key, 'comment' ) ) {
		return $svgs['debate'];
	}
	if ( false !== strpos( $key, 'camera' ) || false !== strpos( $key, 'photo' ) || false !== strpos( $key, 'video' ) || false !== strpos( $key, 'media' ) ) {
		return $svgs['camera'];
	}
	if ( false !== strpos( $key, 'sport' ) || false !== strpos( $key, 'futbol' ) || false !== strpos( $key, 'ball' ) ) {
		return $svgs['sports'];
	}
	if ( false !== strpos( $key, 'music' ) || false !== strpos( $key, 'art' ) || false !== strpos( $key, 'palette' ) ) {
		return $svgs['music'];
	}
	if ( false !== strpos( $key, 'book' ) || false !== strpos( $key, 'read' ) ) {
		return $svgs['book'];
	}
	if ( false !== strpos( $key, 'scout' ) || false !== strpos( $key, 'compass' ) ) {
		return $svgs['scout'];
	}
	if ( false !== strpos( $key, 'trophy' ) ) {
		return $svgs['trophy'];
	}
	if ( false !== strpos( $key, 'award' ) || false !== strpos( $key, 'medal' ) ) {
		return $svgs['award'];
	}

	return ( 'achievement' === $fallback ) ? $svgs['award'] : $svgs['star'];
};

$meta = function_exists( 'devnahian_get_template_extra_meta' )
	? devnahian_get_template_extra_meta( $extra_page_id )
	: array();

$main_heading    = $pick_ec( $meta['main_heading_bn'] ?? '', $meta['main_heading_en'] ?? '' );
$intro_text      = $pick_ec( $meta['intro_text_bn'] ?? '', $meta['intro_text_en'] ?? '' );
$clubs_heading   = $pick_ec( $meta['clubs_heading_bn'] ?? '', $meta['clubs_heading_en'] ?? '' );
$clubs_list      = ! empty( $meta['clubs'] ) && is_array( $meta['clubs'] ) ? $meta['clubs'] : array();
$events_heading  = $pick_ec( $meta['events_heading_bn'] ?? '', $meta['events_heading_en'] ?? '' );
$col_event       = $pick_ec( $meta['col_event_bn'] ?? '', $meta['col_event_en'] ?? '' );
$col_time        = $pick_ec( $meta['col_time_bn'] ?? '', $meta['col_time_en'] ?? '' );
$col_part        = $pick_ec( $meta['col_part_bn'] ?? '', $meta['col_part_en'] ?? '' );
$events_list     = ! empty( $meta['events'] ) && is_array( $meta['events'] ) ? $meta['events'] : array();
$ach_heading     = $pick_ec( $meta['ach_heading_bn'] ?? '', $meta['ach_heading_en'] ?? '' );
$ach_intro       = $pick_ec( $meta['ach_intro_bn'] ?? '', $meta['ach_intro_en'] ?? '' );
$achievements_list = ! empty( $meta['achievements'] ) && is_array( $meta['achievements'] ) ? $meta['achievements'] : array();

$bc_settings   = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $extra_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $extra_page_id, '', '' );
}
?>

	<!-- মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">
				<?php if ( '' !== $main_heading ) : ?>
					<h2 class="dnt-section-heading">
						<svg class="dnt-icon dnt-icon-lg dnt-text-primary" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
						<?php echo esc_html( $main_heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( '' !== $intro_text ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $intro_text ) ) ); ?>
					</p>
				<?php endif; ?>

				<!-- ক্লাবসমূহের কার্ড -->
				<?php if ( '' !== $clubs_heading || ! empty( $clubs_list ) ) : ?>
					<?php if ( '' !== $clubs_heading ) : ?>
						<h3 class="dnt-gb-category-title"><?php echo esc_html( $clubs_heading ); ?></h3>
					<?php endif; ?>

					<?php if ( ! empty( $clubs_list ) ) : ?>
						<div class="dnt-gb-grid">
							<?php foreach ( $clubs_list as $club ) : ?>
								<?php
								$c_name = $pick_ec( $club['name_bn'] ?? '', $club['name_en'] ?? '' );
								$c_desc = $pick_ec( $club['desc_bn'] ?? '', $club['desc_en'] ?? '' );
								$c_icon = isset( $club['icon'] ) ? (string) $club['icon'] : '';
								if ( '' === $c_name && '' === $c_desc ) {
									continue;
								}
								$icon_svg = $render_ec_svg( $c_icon, 'club' );
								?>
								<div class="dnt-gb-card">
									<?php if ( '' !== $icon_svg ) : ?>
										<div class="dnt-gb-img">
											<?php echo $icon_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</div>
									<?php endif; ?>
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
				<?php endif; ?>

				<!-- বার্ষিক ইভেন্ট টেবিল -->
				<?php if ( '' !== $events_heading || ! empty( $events_list ) ) : ?>
					<?php if ( '' !== $events_heading ) : ?>
						<h3 class="dnt-gb-category-title"><?php echo esc_html( $events_heading ); ?></h3>
					<?php endif; ?>

					<?php if ( ! empty( $events_list ) ) : ?>
						<div class="dnt-routine-table-wrapper">
							<table class="dnt-routine-table">
								<thead>
									<tr>
										<th><?php echo esc_html( $col_event ); ?></th>
										<th><?php echo esc_html( $col_time ); ?></th>
										<th><?php echo esc_html( $col_part ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $events_list as $ev ) : ?>
										<?php
										$e_name = $pick_ec( $ev['name_bn'] ?? '', $ev['name_en'] ?? '' );
										$e_time = $pick_ec( $ev['time_bn'] ?? '', $ev['time_en'] ?? '' );
										$e_part = $pick_ec( $ev['part_bn'] ?? '', $ev['part_en'] ?? '' );
										$is_hi  = ! empty( $ev['highlight'] ) && '1' === (string) $ev['highlight'];
										if ( '' === $e_name && '' === $e_time && '' === $e_part ) {
											continue;
										}
										?>
										<tr<?php echo $is_hi ? ' class="dnt-row-highlight"' : ''; ?>>
											<td><?php echo esc_html( $e_name ); ?></td>
											<td><?php echo esc_html( $e_time ); ?></td>
											<td><?php echo esc_html( $e_part ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					<?php endif; ?>
				<?php endif; ?>

				<!-- সাফল্যের গ্যালারি -->
				<?php if ( '' !== $ach_heading || '' !== $ach_intro || ! empty( $achievements_list ) ) : ?>
					<?php if ( '' !== $ach_heading ) : ?>
						<h3 class="dnt-gb-category-title"><?php echo esc_html( $ach_heading ); ?></h3>
					<?php endif; ?>
					<?php if ( '' !== $ach_intro ) : ?>
						<p><?php echo wp_kses_post( nl2br( esc_html( $ach_intro ) ) ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $achievements_list ) ) : ?>
						<div class="dnt-activity-timeline">
							<?php foreach ( $achievements_list as $ach ) : ?>
								<?php
								$a_title = $pick_ec( $ach['title_bn'] ?? '', $ach['title_en'] ?? '' );
								$a_desc  = $pick_ec( $ach['desc_bn'] ?? '', $ach['desc_en'] ?? '' );
								$a_icon  = isset( $ach['icon'] ) ? (string) $ach['icon'] : '';
								if ( '' === $a_title && '' === $a_desc ) {
									continue;
								}
								$ach_svg = $render_ec_svg( $a_icon, 'achievement' );
								?>
								<div class="dnt-timeline-item">
									<?php if ( '' !== $ach_svg ) : ?>
										<div class="dnt-timeline-icon">
											<?php echo $ach_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</div>
									<?php endif; ?>
									<div class="dnt-timeline-content">
										<?php if ( '' !== $a_title ) : ?>
											<h4><?php echo esc_html( $a_title ); ?></h4>
										<?php endif; ?>
										<?php if ( '' !== $a_desc ) : ?>
											<p><?php echo wp_kses_post( nl2br( esc_html( $a_desc ) ) ); ?></p>
										<?php endif; ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				<?php endif; ?>
			</main>

			<?php get_sidebar(); ?>
		</div>
	</section>

<?php get_footer(); ?>