<?php
/**
 * Template Name: Template Admission Info.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$admission_metabox_file = get_template_directory() . '/inc/page-admission-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_admission_meta' ) && file_exists( $admission_metabox_file ) ) {
	require_once $admission_metabox_file;
}

$admission_page_id = get_queried_object_id();
if ( ! $admission_page_id ) {
	global $post;
	$admission_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_adm = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_admission_bilingual_val' ) ) {
		return devnahian_get_admission_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$meta = function_exists( 'devnahian_get_template_admission_meta' )
	? devnahian_get_template_admission_meta( $admission_page_id )
	: array();

$main_heading    = $pick_adm( $meta['main_heading_bn'] ?? '', $meta['main_heading_en'] ?? '' );
$intro_text      = $pick_adm( $meta['intro_text_bn'] ?? '', $meta['intro_text_en'] ?? '' );
$notice_title    = $pick_adm( $meta['notice_title_bn'] ?? '', $meta['notice_title_en'] ?? '' );
$notice_body     = $pick_adm( $meta['notice_body_bn'] ?? '', $meta['notice_body_en'] ?? '' );
$classes_heading = $pick_adm( $meta['classes_heading_bn'] ?? '', $meta['classes_heading_en'] ?? '' );
$classes_list    = ! empty( $meta['classes'] ) && is_array( $meta['classes'] ) ? $meta['classes'] : array();
$docs_heading    = $pick_adm( $meta['docs_heading_bn'] ?? '', $meta['docs_heading_en'] ?? '' );
$docs_lead       = $pick_adm( $meta['docs_lead_bn'] ?? '', $meta['docs_lead_en'] ?? '' );
$documents_list  = ! empty( $meta['documents'] ) && is_array( $meta['documents'] ) ? $meta['documents'] : array();
$warning_text    = $pick_adm( $meta['warning_text_bn'] ?? '', $meta['warning_text_en'] ?? '' );
$guides_heading  = $pick_adm( $meta['guides_heading_bn'] ?? '', $meta['guides_heading_en'] ?? '' );
$guidelines_list = ! empty( $meta['guidelines'] ) && is_array( $meta['guidelines'] ) ? $meta['guidelines'] : array();

$bc_settings   = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $admission_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $admission_page_id, '', '' );
}
?>

	<!-- মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: ভর্তি সংক্রান্ত মূল কন্টেন্ট -->
			<main class="dnt-page-content">

				<!-- মূল শিরোনাম -->
				<?php if ( '' !== $main_heading ) : ?>
					<h2 class="dnt-section-heading">
						<svg class="dnt-icon dnt-icon-lg dnt-text-primary" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="M12 18v-6"/><path d="m9 15 3 3 3-3"/></svg>
						<?php echo esc_html( $main_heading ); ?>
					</h2>
				<?php endif; ?>

				<!-- প্রতিষ্ঠান পরিচিতি -->
				<?php if ( '' !== $intro_text ) : ?>
					<div class="dnt-intro-box">
						<p class="dnt-intro-text">
							<?php echo wp_kses_post( nl2br( esc_html( $intro_text ) ) ); ?>
						</p>
					</div>
				<?php endif; ?>

				<!-- জরুরি নোটিশ / ঘোষণা অ্যালার্ট -->
				<?php if ( '' !== $notice_title || '' !== $notice_body ) : ?>
					<div class="dnt-notice-alert dnt-notice-primary">
						<svg class="dnt-icon dnt-icon-md dnt-notice-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
						<div>
							<?php if ( '' !== $notice_title ) : ?>
								<strong class="dnt-notice-title"><?php echo esc_html( $notice_title ); ?></strong>
							<?php endif; ?>
							<?php if ( '' !== $notice_body ) : ?>
								<?php echo wp_kses_post( nl2br( esc_html( $notice_body ) ) ); ?>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>

				<!-- ১. ভর্তির শ্রেণিসমূহ -->
				<?php if ( '' !== $classes_heading || ! empty( $classes_list ) ) : ?>
					<?php if ( '' !== $classes_heading ) : ?>
						<h3 class="dnt-gb-category-title"><?php echo esc_html( $classes_heading ); ?></h3>
					<?php endif; ?>

					<?php if ( ! empty( $classes_list ) ) : ?>
						<div class="dnt-gb-grid">
							<?php foreach ( $classes_list as $cls ) : ?>
								<?php
								$c_name = $pick_adm( $cls['name_bn'] ?? '', $cls['name_en'] ?? '' );
								$c_role = $pick_adm( $cls['role_bn'] ?? '', $cls['role_en'] ?? '' );
								$c_desc = $pick_adm( $cls['desc_bn'] ?? '', $cls['desc_en'] ?? '' );
								$c_icon = ! empty( $cls['icon'] ) ? (string) $cls['icon'] : '';
								if ( '' === $c_name && '' === $c_role && '' === $c_desc ) {
									continue;
								}
								?>
								<div class="dnt-gb-card">
									<?php if ( '' !== $c_icon ) : ?>
										<div class="dnt-gb-img">
											<i class="<?php echo esc_attr( $c_icon ); ?>" aria-hidden="true"></i>
										</div>
									<?php endif; ?>
									<?php if ( '' !== $c_name ) : ?>
										<div class="dnt-gb-name"><?php echo esc_html( $c_name ); ?></div>
									<?php endif; ?>
									<?php if ( '' !== $c_role ) : ?>
										<div class="dnt-gb-role"><?php echo esc_html( $c_role ); ?></div>
									<?php endif; ?>
									<?php if ( '' !== $c_desc ) : ?>
										<div class="dnt-gb-desc"><?php echo esc_html( $c_desc ); ?></div>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				<?php endif; ?>

				<!-- ২. ভর্তির জন্য প্রয়োজনীয় কাগজপত্র -->
				<?php if ( '' !== $docs_heading || '' !== $docs_lead || ! empty( $documents_list ) ) : ?>
					<?php if ( '' !== $docs_heading ) : ?>
						<h3 class="dnt-gb-category-title dnt-section-spaced"><?php echo esc_html( $docs_heading ); ?></h3>
					<?php endif; ?>
					<?php if ( '' !== $docs_lead ) : ?>
						<p class="dnt-lead-note"><?php echo esc_html( $docs_lead ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $documents_list ) ) : ?>
						<ul class="dnt-doc-list">
							<?php foreach ( $documents_list as $doc ) : ?>
								<?php $d_text = $pick_adm( $doc['bn'] ?? '', $doc['en'] ?? '' ); ?>
								<?php if ( '' !== $d_text ) : ?>
									<li>
										<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
										<span><?php echo esc_html( $d_text ); ?></span>
									</li>
								<?php endif; ?>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				<?php endif; ?>

				<!-- বিশেষ দ্রষ্টব্য -->
				<?php if ( '' !== $warning_text ) : ?>
					<div class="dnt-notice-alert dnt-notice-warning">
						<svg class="dnt-icon dnt-icon-md dnt-notice-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
						<div>
							<?php echo wp_kses_post( nl2br( esc_html( $warning_text ) ) ); ?>
						</div>
					</div>
				<?php endif; ?>

				<!-- ৩. ছবি ও কাগজপত্র সম্পর্কে নির্দেশনা -->
				<?php if ( '' !== $guides_heading || ! empty( $guidelines_list ) ) : ?>
					<?php if ( '' !== $guides_heading ) : ?>
						<h3 class="dnt-gb-category-title dnt-section-spaced"><?php echo esc_html( $guides_heading ); ?></h3>
					<?php endif; ?>
					<?php if ( ! empty( $guidelines_list ) ) : ?>
						<ul class="dnt-doc-list">
							<?php foreach ( $guidelines_list as $guide ) : ?>
								<?php $g_text = $pick_adm( $guide['bn'] ?? '', $guide['en'] ?? '' ); ?>
								<?php if ( '' !== $g_text ) : ?>
									<li>
										<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
										<span><?php echo esc_html( $g_text ); ?></span>
									</li>
								<?php endif; ?>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				<?php endif; ?>

			</main>

			<?php get_sidebar(); ?>
		</div>
	</section>

<?php get_footer(); ?>