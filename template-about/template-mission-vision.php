<?php
/**
 * Template Name: Template Mission & Vission
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mv_metabox_file = get_template_directory() . '/inc/page-mission-vision-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_mv_meta' ) && file_exists( $mv_metabox_file ) ) {
	require_once $mv_metabox_file;
}

$mv_page_id = get_queried_object_id();
if ( ! $mv_page_id ) {
	global $post;
	$mv_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_mv = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_mv_bilingual_val' ) ) {
		return devnahian_get_mv_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$meta = function_exists( 'devnahian_get_template_mv_meta' )
	? devnahian_get_template_mv_meta( $mv_page_id )
	: array();

$section_heading = $pick_mv( $meta['section_heading_bn'] ?? '', $meta['section_heading_en'] ?? '' );
$mission_title   = $pick_mv( $meta['mission_title_bn'] ?? '', $meta['mission_title_en'] ?? '' );
$mission_motto   = $pick_mv( $meta['mission_motto_bn'] ?? '', $meta['mission_motto_en'] ?? '' );
$mission_items   = ! empty( $meta['mission_items'] ) && is_array( $meta['mission_items'] ) ? $meta['mission_items'] : array();
$vision_title    = $pick_mv( $meta['vision_title_bn'] ?? '', $meta['vision_title_en'] ?? '' );
$vision_items    = ! empty( $meta['vision_items'] ) && is_array( $meta['vision_items'] ) ? $meta['vision_items'] : array();

$page_title_default = (string) get_the_title( $mv_page_id );
$home_label         = $pick_mv( 'প্রথম পাতা', 'Home' );

$bc_settings = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $mv_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

$mv_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$mv_inline_css = sprintf(
	'.dnt-mv-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}
	.dnt-heading-icon{margin-right:8px;vertical-align:text-bottom;}
	.dnt-mission-box{margin-bottom:36px;}
	.dnt-mv-header{display:flex;align-items:center;gap:14px;margin-bottom:16px;}
	.dnt-mv-header--vision{margin-bottom:20px;}
	.dnt-mv-badge{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 10px rgba(0,0,0,0.06);}
	.dnt-mv-badge--mission{background-color:var(--dnt-color-primary-light, #ecfdf5);color:var(--dnt-color-primary, #006a4e);border:1px solid #a7f3d0;}
	.dnt-mv-badge--vision{background-color:#fef2f2;color:var(--dnt-color-secondary, #b91c1c);border:1px solid #fecaca;}
	.dnt-mv-title{color:var(--dnt-color-primary-dark, #004d38);margin:0;font-size:1.5rem;font-weight:700;}
	.dnt-mv-highlight{margin-top:0;background-color:#ffffff;border:1px solid #e2e8f0;border-left:4px solid var(--dnt-color-primary, #006a4e);border-radius:10px;padding:20px 22px;box-shadow:0 2px 10px rgba(15,23,42,0.04);}
	.dnt-mv-motto{font-size:1.08rem;color:var(--dnt-color-primary, #006a4e);font-weight:700;font-style:italic;margin:0 0 12px;}
	.dnt-mv-rows{display:flex;flex-direction:column;gap:10px;}
	.dnt-mv-mission-row{margin:0;color:#334155;line-height:1.7;font-size:0.96rem;padding-left:12px;border-left:2px solid #cbd5e1;}
	.dnt-vision-box{margin-bottom:24px;}
	.dnt-vision-rows{display:grid;grid-template-columns:1fr;gap:14px;}
	.dnt-vision-card{margin:0;padding:18px 20px;border-radius:10px;background:#ffffff;border:1px solid #e2e8f0;border-left:4px solid var(--dnt-color-primary, #006a4e);box-shadow:0 2px 8px rgba(15,23,42,0.04);transition:transform 0.2s ease,box-shadow 0.2s ease;}
	.dnt-vision-card:hover{transform:translateY(-2px);box-shadow:0 8px 18px rgba(15,23,42,0.06);}
	.dnt-vision-card-head{display:flex;align-items:center;gap:10px;font-weight:700;font-size:1.05rem;color:#0f172a;margin-bottom:6px;}
	.dnt-vision-num{display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:50%%;background:var(--dnt-color-primary, #006a4e);color:#ffffff;font-size:0.8rem;font-weight:700;flex-shrink:0;}
	.dnt-vision-desc{margin:0;padding-left:34px;font-size:0.94rem;color:#475569;line-height:1.65;}
	@media screen and (max-width:576px){
		.dnt-vision-desc{padding-left:0;margin-top:6px;}
	}',
	$mv_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $mv_inline_css );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $mv_page_id, $page_title_default, $page_title_default );
} else {
	?>
	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-mv-banner">
		<div class="dnt-container">
			<?php if ( '' !== $page_title_default ) : ?>
				<h1 class="dnt-page-title"><?php echo esc_html( $page_title_default ); ?></h1>
			<?php endif; ?>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> <?php echo esc_html( $home_label ); ?>
				</a>
				<?php if ( '' !== $page_title_default ) : ?>
					<span>
						<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" class="dnt-breadcrumb-sep" aria-hidden="true">
							<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
						</svg>
					</span>
					<span class="dnt-breadcrumb-current"><?php echo esc_html( $page_title_default ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
}
?>

	<!-- 5. MAIN CONTENT -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">
				<?php if ( '' !== $section_heading ) : ?>
					<h2 class="dnt-section-heading">
						<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dnt-heading-icon" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m16.24 7.76-2.12 2.12"/><path d="m10.16 13.84-2.12 2.12"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m20 12 2 0"/><path d="M2 12h2"/></svg>
						<?php echo esc_html( $section_heading ); ?>
					</h2>
				<?php endif; ?>

				<!-- Mission Section (Row Layout) -->
				<?php if ( '' !== $mission_title || '' !== $mission_motto || ! empty( $mission_items ) ) : ?>
					<div class="dnt-mission-box">
						<?php if ( '' !== $mission_title ) : ?>
							<div class="dnt-mv-header">
								<div class="dnt-mv-badge dnt-mv-badge--mission">
									<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 7.07 16.97 2.51-7.39 7.39-2.51L3 3z"/><path d="m13 13 6 6"/></svg>
								</div>
								<h3 class="dnt-mv-title"><?php echo esc_html( $mission_title ); ?></h3>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $mission_motto || ! empty( $mission_items ) ) : ?>
							<div class="dnt-mv-highlight">
								<?php if ( '' !== $mission_motto ) : ?>
									<p class="dnt-mv-motto"><?php echo esc_html( $mission_motto ); ?></p>
								<?php endif; ?>

								<?php if ( ! empty( $mission_items ) ) : ?>
									<div class="dnt-mv-rows">
										<?php foreach ( $mission_items as $m_item ) : ?>
											<?php $m_text = $pick_mv( $m_item['bn'] ?? '', $m_item['en'] ?? '' ); ?>
											<?php if ( '' !== $m_text ) : ?>
												<p class="dnt-mv-mission-row"><?php echo wp_kses_post( nl2br( esc_html( $m_text ) ) ); ?></p>
											<?php endif; ?>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<!-- Vision Section (Row Repeater Layout) -->
				<?php if ( '' !== $vision_title || ! empty( $vision_items ) ) : ?>
					<div class="dnt-vision-box">
						<?php if ( '' !== $vision_title ) : ?>
							<div class="dnt-mv-header dnt-mv-header--vision">
								<div class="dnt-mv-badge dnt-mv-badge--vision">
									<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
								</div>
								<h3 class="dnt-mv-title"><?php echo esc_html( $vision_title ); ?></h3>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $vision_items ) ) : ?>
							<div class="dnt-vision-rows">
								<?php $row_num = 1; ?>
								<?php foreach ( $vision_items as $v_item ) : ?>
									<?php
									$v_title = $pick_mv( $v_item['title_bn'] ?? '', $v_item['title_en'] ?? '' );
									$v_desc  = $pick_mv( $v_item['desc_bn'] ?? '', $v_item['desc_en'] ?? '' );
									if ( '' === $v_title && '' === $v_desc ) {
										continue;
									}
									?>
									<div class="dnt-vision-card">
										<div class="dnt-vision-card-head">
											<span class="dnt-vision-num"><?php echo esc_html( (string) $row_num ); ?></span>
											<?php if ( '' !== $v_title ) : ?>
												<span><?php echo esc_html( $v_title ); ?></span>
											<?php endif; ?>
										</div>
										<?php if ( '' !== $v_desc ) : ?>
											<p class="dnt-vision-desc"><?php echo wp_kses_post( nl2br( esc_html( $v_desc ) ) ); ?></p>
										<?php endif; ?>
									</div>
									<?php $row_num++; ?>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</main>

			<?php get_sidebar(); ?>
		</div>
	</section>

<?php get_footer(); ?>