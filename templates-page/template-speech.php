<?php
/**
 * Template Name: Template Speech.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$speech_metabox_file = get_template_directory() . '/inc/page-speech-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_speech_meta' ) && file_exists( $speech_metabox_file ) ) {
	require_once $speech_metabox_file;
}

$speech_page_id = get_queried_object_id();
if ( ! $speech_page_id ) {
	global $post;
	$speech_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$is_en = function_exists( 'devnahian_get_current_lang' )
	? ( 'en' === devnahian_get_current_lang() )
	: ( 0 === strpos( strtolower( (string) determine_locale() ), 'en' ) );

$pick_sp = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_speech_bilingual_val' ) ) {
		return devnahian_get_speech_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$school_settings    = function_exists( 'devnahian_get_theme_school_settings' ) ? devnahian_get_theme_school_settings() : array();
$site_fallback_name = (string) get_bloginfo( 'name' );
$school_name_bn     = ! empty( $school_settings['school_name_bn'] )
	? (string) $school_settings['school_name_bn']
	: ( ! empty( $school_settings['school_name'] ) ? (string) $school_settings['school_name'] : $site_fallback_name );
$school_name_en     = ! empty( $school_settings['school_name_en'] )
	? (string) $school_settings['school_name_en']
	: ( ! empty( $school_settings['school_name'] ) ? (string) $school_settings['school_name'] : $site_fallback_name );
$active_school_name = $is_en ? $school_name_en : $school_name_bn;

$meta       = function_exists( 'devnahian_get_template_speech_meta' ) ? devnahian_get_template_speech_meta( $speech_page_id ) : array();
$categories = function_exists( 'devnahian_get_speech_categories' ) ? devnahian_get_speech_categories() : array();

$cat_key    = isset( $meta['category'] ) ? (string) $meta['category'] : '';
$cat_labels = isset( $categories[ $cat_key ] ) ? $categories[ $cat_key ] : array( 'bn' => '', 'en' => '' );
$cat_title  = $pick_sp( $cat_labels['bn'] ?? '', $cat_labels['en'] ?? '' );

$custom_heading = $pick_sp( $meta['heading_bn'] ?? '', $meta['heading_en'] ?? '' );
$page_heading   = '' !== $custom_heading
	? $custom_heading
	: ( '' !== $cat_title ? $cat_title : (string) get_the_title( $speech_page_id ) );

$speaker_name = $pick_sp( $meta['speaker_name_bn'] ?? '', $meta['speaker_name_en'] ?? '' );
$designation  = $pick_sp( $meta['designation_bn'] ?? '', $meta['designation_en'] ?? '' );
$photo_url    = ! empty( $meta['photo_url'] ) ? esc_url( $meta['photo_url'] ) : '';
$quote_text   = $pick_sp( $meta['quote_bn'] ?? '', $meta['quote_en'] ?? '' );
$paragraphs   = ! empty( $meta['paragraphs'] ) && is_array( $meta['paragraphs'] ) ? $meta['paragraphs'] : array();

$home_label = $pick_sp( 'প্রথম পাতা', 'Home' );

$bc_settings = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $speech_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

$speech_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$speech_inline_css = sprintf(
	'.dnt-chairman-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:#d1d5db;}
	.dnt-heading-icon{margin-right:8px;vertical-align:text-bottom;}
	.dnt-quote-icon-open{opacity:0.3;font-size:1.5rem;vertical-align:top;margin-right:5px;}
	.dnt-quote-icon-close{opacity:0.3;font-size:1.5rem;vertical-align:bottom;margin-left:5px;}
	.dnt-chairman-img{transition:transform 0.25s ease,box-shadow 0.25s ease;}
	.dnt-chairman-img.is-loaded{opacity:1;}
	.dnt-signature-box{margin-top:24px;padding-top:16px;border-top:1px solid #e5e7eb;}',
	$speech_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $speech_inline_css );

$speech_inline_js = "document.addEventListener('DOMContentLoaded',function(){var chairmanImg=document.querySelector('.dnt-chairman-img');if(chairmanImg){chairmanImg.classList.add('is-loaded');}});";
wp_add_inline_script( 'devnahian-main', $speech_inline_js );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $speech_page_id, $page_heading, $page_heading );
} else {
	?>
	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-chairman-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php echo esc_html( $page_heading ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> <?php echo esc_html( $home_label ); ?>
				</a>
				<span>
					<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" class="dnt-breadcrumb-sep" aria-hidden="true">
						<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
					</svg>
				</span>
				<span class="dnt-breadcrumb-current"><?php echo esc_html( $page_heading ); ?></span>
			</div>
		</div>
	</section>
	<?php
}
?>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: বাণী কন্টেন্ট -->
			<main class="dnt-page-content">

				<h2 class="dnt-section-heading">
					<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dnt-heading-icon" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
					<?php echo esc_html( $page_heading ); ?>
				</h2>

				<div class="dnt-chairman-box dnt-clearfix">
					<?php if ( '' !== $photo_url ) : ?>
						<img src="<?php echo $photo_url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" alt="<?php echo esc_attr( $speaker_name ? $speaker_name : $page_heading ); ?>" class="dnt-chairman-img">
					<?php endif; ?>

					<?php if ( ! empty( $paragraphs ) ) : ?>
						<?php foreach ( $paragraphs as $p ) : ?>
							<?php $p_text = $pick_sp( $p['bn'] ?? '', $p['en'] ?? '' ); ?>
							<?php if ( '' !== $p_text ) : ?>
								<p class="dnt-message-text">
									<?php echo wp_kses_post( nl2br( esc_html( $p_text ) ) ); ?>
								</p>
							<?php endif; ?>
						<?php endforeach; ?>
					<?php endif; ?>

					<?php if ( '' !== $quote_text ) : ?>
						<div class="dnt-message-quote">
							<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="currentColor" class="dnt-quote-icon-open" aria-hidden="true"><path d="M10 11h-4a3 3 0 0 1 3-3v-2a5 5 0 0 0-5 5v7h6v-7zm10 0h-4a3 3 0 0 1 3-3v-2a5 5 0 0 0-5 5v7h6v-7z"/></svg>
							<?php echo wp_kses_post( nl2br( esc_html( $quote_text ) ) ); ?>
							<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="currentColor" class="dnt-quote-icon-close" aria-hidden="true"><path d="M14 13h4a3 3 0 0 1-3 3v2a5 5 0 0 0 5-5v-7h-6v7zm-10 0h4a3 3 0 0 1-3 3v2a5 5 0 0 0 5-5v-7H4v7z"/></svg>
						</div>
					<?php endif; ?>

					<?php if ( '' !== $speaker_name || '' !== $designation || '' !== $active_school_name ) : ?>
						<div class="dnt-signature-box">
							<?php if ( '' !== $speaker_name ) : ?>
								<div class="dnt-signature-name"><?php echo esc_html( $speaker_name ); ?></div>
							<?php endif; ?>
							<?php if ( '' !== $designation ) : ?>
								<div class="dnt-signature-desig"><?php echo esc_html( $designation ); ?></div>
							<?php endif; ?>
							<?php if ( '' !== $active_school_name ) : ?>
								<div class="dnt-signature-inst"><?php echo esc_html( $active_school_name ); ?></div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</main>

			<!-- Right Sidebar -->
			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>