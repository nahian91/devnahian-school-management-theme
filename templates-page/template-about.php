<?php
/**
 * Template Name: Template About
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$about_metabox_file = get_template_directory() . '/inc/page-about-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_about_meta' ) && file_exists( $about_metabox_file ) ) {
	require_once $about_metabox_file;
}

$about_page_id = get_queried_object_id();
if ( ! $about_page_id ) {
	global $post;
	$about_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_about = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_about_bilingual_val' ) ) {
		return devnahian_get_about_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$meta = function_exists( 'devnahian_get_template_about_meta' )
	? devnahian_get_template_about_meta( $about_page_id )
	: array();

$intro_heading    = $pick_about( $meta['intro_heading_bn'] ?? '', $meta['intro_heading_en'] ?? '' );
$intro_p1         = $pick_about( $meta['intro_p1_bn'] ?? '', $meta['intro_p1_en'] ?? '' );
$quote_text       = $pick_about( $meta['quote_text_bn'] ?? '', $meta['quote_text_en'] ?? '' );
$intro_p2         = $pick_about( $meta['intro_p2_bn'] ?? '', $meta['intro_p2_en'] ?? '' );
$founders_list    = ! empty( $meta['founders'] ) && is_array( $meta['founders'] ) ? $meta['founders'] : array();
$timeline_heading = $pick_about( $meta['timeline_heading_bn'] ?? '', $meta['timeline_heading_en'] ?? '' );
$timeline_list    = ! empty( $meta['timeline'] ) && is_array( $meta['timeline'] ) ? $meta['timeline'] : array();
$closing_text     = $pick_about( $meta['closing_text_bn'] ?? '', $meta['closing_text_en'] ?? '' );

$default_banner_title = (string) get_the_title( $about_page_id );
$default_banner_crumb = (string) get_the_title( $about_page_id );
$home_label           = $pick_about( 'প্রথম পাতা', 'Home' );

$bc_settings = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $about_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

if ( ! $has_custom_bc ) {
	$about_banner_css = sprintf(
		'.dnt-about-banner{background-image:url("%s");background-size:cover;background-position:center;}',
		esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' )
	);
	wp_add_inline_style( 'devnahian-main-style', $about_banner_css );
}

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $about_page_id, $default_banner_title, $default_banner_crumb );
} else {
	?>
	<!-- PAGE BREADCRUMB BANNER -->
	<section class="dnt-page-banner dnt-about-banner">
		<div class="dnt-container">
			<?php if ( '' !== $default_banner_title ) : ?>
				<h1 class="dnt-page-title"><?php echo esc_html( $default_banner_title ); ?></h1>
			<?php endif; ?>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> <?php echo esc_html( $home_label ); ?>
				</a>
				<?php if ( '' !== $default_banner_crumb ) : ?>
					<span class="dnt-breadcrumb-sep">
						<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" aria-hidden="true">
							<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
						</svg>
					</span>
					<span class="dnt-breadcrumb-current"><?php echo esc_html( $default_banner_crumb ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
}
?>

	<!-- MAIN CONTENT -->
	<section class="dnt-page-section dnt-about-section">
		<div class="dnt-container dnt-page-grid">

			<!-- Left Side: History Details -->
			<main class="dnt-history-content">

				<!-- Section 1: Introduction -->
				<?php if ( '' !== $intro_heading ) : ?>
					<h2 class="dnt-section-heading">
						<svg class="dnt-heading-icon" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11h18"/><path d="M4 11v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="m9 11 1-7 4 1-1 6"/><path d="m18 11-2-2m-4 0 2 2"/></svg>
						<?php echo esc_html( $intro_heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( '' !== $intro_p1 ) : ?>
					<p>
						<?php echo wp_kses_post( nl2br( esc_html( $intro_p1 ) ) ); ?>
					</p>
				<?php endif; ?>

				<!-- Highlighted Quote Box -->
				<?php if ( '' !== $quote_text ) : ?>
					<div class="dnt-quote-box">
						<?php echo wp_kses_post( nl2br( esc_html( $quote_text ) ) ); ?>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $intro_p2 ) : ?>
					<p>
						<?php echo wp_kses_post( nl2br( esc_html( $intro_p2 ) ) ); ?>
					</p>
				<?php endif; ?>

				<!-- Founders Info Grid -->
				<?php if ( ! empty( $founders_list ) ) : ?>
					<div class="dnt-founders-grid">
						<?php foreach ( $founders_list as $founder ) : ?>
							<?php
							$f_title = $pick_about( $founder['title_bn'] ?? '', $founder['title_en'] ?? '' );
							$f_desc  = $pick_about( $founder['desc_bn'] ?? '', $founder['desc_en'] ?? '' );
							$f_icon  = ! empty( $founder['icon'] ) ? (string) $founder['icon'] : 'fa-solid fa-users';
							if ( '' === $f_title && '' === $f_desc ) {
								continue;
							}
							?>
							<div class="dnt-founder-card">
								<div class="dnt-founder-icon">
									<i class="<?php echo esc_attr( $f_icon ); ?>" aria-hidden="true"></i>
								</div>
								<div class="dnt-founder-info">
									<?php if ( '' !== $f_title ) : ?>
										<h4><?php echo esc_html( $f_title ); ?></h4>
									<?php endif; ?>
									<?php if ( '' !== $f_desc ) : ?>
										<p><?php echo esc_html( $f_desc ); ?></p>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<!-- Timeline Section -->
				<?php if ( '' !== $timeline_heading || ! empty( $timeline_list ) ) : ?>
					<div class="dnt-timeline-container">
						<?php if ( '' !== $timeline_heading ) : ?>
							<h2>
								<svg class="dnt-heading-icon" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
								<?php echo esc_html( $timeline_heading ); ?>
							</h2>
						<?php endif; ?>

						<?php if ( ! empty( $timeline_list ) ) : ?>
							<div class="dnt-timeline">
								<?php foreach ( $timeline_list as $row ) : ?>
									<?php
									$t_year  = $pick_about( $row['year_bn'] ?? '', $row['year_en'] ?? '' );
									$t_title = $pick_about( $row['title_bn'] ?? '', $row['title_en'] ?? '' );
									$t_desc  = $pick_about( $row['desc_bn'] ?? '', $row['desc_en'] ?? '' );
									if ( '' === $t_year && '' === $t_title && '' === $t_desc ) {
										continue;
									}
									?>
									<div class="dnt-timeline-item">
										<?php if ( '' !== $t_year ) : ?>
											<div class="dnt-timeline-year"><?php echo esc_html( $t_year ); ?></div>
										<?php endif; ?>
										<?php if ( '' !== $t_title ) : ?>
											<h4 class="dnt-timeline-title"><?php echo esc_html( $t_title ); ?></h4>
										<?php endif; ?>
										<?php if ( '' !== $t_desc ) : ?>
											<p class="dnt-timeline-desc"><?php echo wp_kses_post( nl2br( esc_html( $t_desc ) ) ); ?></p>
										<?php endif; ?>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $closing_text ) : ?>
					<p class="dnt-about-closing">
						<?php echo wp_kses_post( nl2br( esc_html( $closing_text ) ) ); ?>
					</p>
				<?php endif; ?>
			</main>

			<!-- Right Sidebar -->
			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>