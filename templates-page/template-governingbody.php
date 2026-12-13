<?php
/**
 * Template Name: Template Governing Body.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$gb_metabox_file = get_template_directory() . '/inc/page-governing-body-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_gb_meta' ) && file_exists( $gb_metabox_file ) ) {
	require_once $gb_metabox_file;
}

$gb_page_id = get_queried_object_id();
if ( ! $gb_page_id ) {
	global $post;
	$gb_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_gb = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_gb_bilingual_val' ) ) {
		return devnahian_get_gb_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$meta = function_exists( 'devnahian_get_template_gb_meta' )
	? devnahian_get_template_gb_meta( $gb_page_id )
	: array();

$section_heading  = $pick_gb( $meta['heading_bn'] ?? '', $meta['heading_en'] ?? '' );
$intro_text       = $pick_gb( $meta['intro_bn'] ?? '', $meta['intro_en'] ?? '' );
$chairman_members = ! empty( $meta['chairman_members'] ) && is_array( $meta['chairman_members'] ) ? $meta['chairman_members'] : array();
$donor_title      = $pick_gb( $meta['donor_title_bn'] ?? '', $meta['donor_title_en'] ?? '' );
$donor_members    = ! empty( $meta['donor_members'] ) && is_array( $meta['donor_members'] ) ? $meta['donor_members'] : array();
$teacher_title    = $pick_gb( $meta['teacher_title_bn'] ?? '', $meta['teacher_title_en'] ?? '' );
$teacher_members  = ! empty( $meta['teacher_members'] ) && is_array( $meta['teacher_members'] ) ? $meta['teacher_members'] : array();
$guardian_title   = $pick_gb( $meta['guardian_title_bn'] ?? '', $meta['guardian_title_en'] ?? '' );
$guardian_members = ! empty( $meta['guardian_members'] ) && is_array( $meta['guardian_members'] ) ? $meta['guardian_members'] : array();

$page_title_default = (string) get_the_title( $gb_page_id );
$home_label         = $pick_gb( 'প্রথম পাতা', 'Home' );

$bc_settings = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $gb_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

$gb_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$gb_inline_css = sprintf(
	'.dnt-gb-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:#d1d5db;}
	.dnt-gb-container{width:100%%;}
	.dnt-gb-main{width:100%%;}
	.dnt-icon-heading{margin-right:8px;vertical-align:text-bottom;}
	.dnt-gb-chairman{display:flex;justify-content:center;flex-wrap:wrap;gap:24px;margin-bottom:28px;}
	.dnt-gb-chairman .dnt-gb-card{max-width:360px;width:100%%;}
	.dnt-gb-category-title{margin:28px 0 16px;font-size:1.3rem;font-weight:700;color:#0f172a;}
	.dnt-gb-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px;align-items:stretch;}
	.dnt-gb-card{background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:22px 18px;text-align:center;box-shadow:0 2px 10px rgba(0,0,0,0.04);display:flex;flex-direction:column;align-items:center;height:100%%;cursor:pointer;transition:transform 0.2s ease,box-shadow 0.2s ease,border-color 0.2s ease;}
	.dnt-gb-card:hover,.dnt-gb-card.is-selected{transform:translateY(-2px);box-shadow:0 8px 20px rgba(0,0,0,0.08);border-color:#a7f3d0;}
	.dnt-gb-img{width:88px;height:88px;border-radius:50%%;background:#f1f5f9;color:var(--dnt-color-primary, #006a4e);display:flex;align-items:center;justify-content:center;font-size:36px;margin-bottom:14px;overflow:hidden;border:2px solid #e2e8f0;flex-shrink:0;}
	.dnt-gb-img img{width:100%%;height:100%%;object-fit:cover;border-radius:50%%;display:block;}
	.dnt-gb-name{font-size:1.08rem;font-weight:700;color:#0f172a;margin-bottom:4px;}
	.dnt-gb-role{font-size:0.9rem;font-weight:600;color:var(--dnt-color-primary, #006a4e);margin-bottom:6px;}
	.dnt-gb-desc{font-size:0.86rem;color:#64748b;line-height:1.5;}
	@media screen and (max-width:992px){
		.dnt-gb-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
	}
	@media screen and (max-width:576px){
		.dnt-gb-grid{grid-template-columns:1fr;}
	}',
	$gb_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $gb_inline_css );

$gb_inline_js = "document.addEventListener('DOMContentLoaded',function(){var cards=document.querySelectorAll('.dnt-gb-card');cards.forEach(function(card){card.addEventListener('click',function(){cards.forEach(function(item){item.classList.remove('is-selected');});card.classList.add('is-selected');});});});";
wp_add_inline_script( 'devnahian-main', $gb_inline_js );

/**
 * Render a single Governing Body member card.
 *
 * @param array<string,string> $member   Member item.
 * @param callable             $pick_fn  Bilingual resolver.
 * @param string               $icon_svg Fallback SVG markup.
 */
$render_gb_card = static function ( $member, $pick_fn, $icon_svg ) {
	if ( ! is_array( $member ) ) {
		return;
	}
	$m_name  = $pick_fn( $member['name_bn'] ?? '', $member['name_en'] ?? '' );
	$m_role  = $pick_fn( $member['role_bn'] ?? '', $member['role_en'] ?? '' );
	$m_desc  = $pick_fn( $member['desc_bn'] ?? '', $member['desc_en'] ?? '' );
	$m_photo = ! empty( $member['photo_url'] ) ? esc_url( $member['photo_url'] ) : '';

	if ( '' === $m_name && '' === $m_role && '' === $m_desc && '' === $m_photo ) {
		return;
	}
	?>
	<div class="dnt-gb-card">
		<div class="dnt-gb-img">
			<?php if ( '' !== $m_photo ) : ?>
				<img src="<?php echo $m_photo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" alt="<?php echo esc_attr( $m_name ? $m_name : $m_role ); ?>">
			<?php else : ?>
				<?php echo $icon_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>
		</div>
		<?php if ( '' !== $m_name ) : ?>
			<div class="dnt-gb-name"><?php echo esc_html( $m_name ); ?></div>
		<?php endif; ?>
		<?php if ( '' !== $m_role ) : ?>
			<div class="dnt-gb-role"><?php echo esc_html( $m_role ); ?></div>
		<?php endif; ?>
		<?php if ( '' !== $m_desc ) : ?>
			<div class="dnt-gb-desc"><?php echo esc_html( $m_desc ); ?></div>
		<?php endif; ?>
	</div>
	<?php
};

$svg_user_group = '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';
$svg_user       = '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>';
$svg_teacher    = '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>';
$svg_guardian   = '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $gb_page_id, $page_title_default, $page_title_default );
} else {
	?>
	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-gb-banner">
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

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-gb-container">

			<main class="dnt-page-content dnt-gb-main">
				<?php if ( '' !== $section_heading ) : ?>
					<h2 class="dnt-section-heading">
						<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dnt-icon-heading" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
						<?php echo esc_html( $section_heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( '' !== $intro_text ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $intro_text ) ) ); ?>
					</p>
				<?php endif; ?>

				<!-- সভাপতি (চেয়ারম্যান) -->
				<?php if ( ! empty( $chairman_members ) ) : ?>
					<div class="dnt-gb-chairman">
						<?php foreach ( $chairman_members as $c_member ) : ?>
							<?php $render_gb_card( $c_member, $pick_gb, $svg_user_group ); ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<!-- সদস্য সচিব ও দাতা সদস্য -->
				<?php if ( '' !== $donor_title || ! empty( $donor_members ) ) : ?>
					<?php if ( '' !== $donor_title ) : ?>
						<h3 class="dnt-gb-category-title"><?php echo esc_html( $donor_title ); ?></h3>
					<?php endif; ?>
					<?php if ( ! empty( $donor_members ) ) : ?>
						<div class="dnt-gb-grid">
							<?php foreach ( $donor_members as $d_member ) : ?>
								<?php $render_gb_card( $d_member, $pick_gb, $svg_user ); ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				<?php endif; ?>

				<!-- শিক্ষক প্রতিনিধি -->
				<?php if ( '' !== $teacher_title || ! empty( $teacher_members ) ) : ?>
					<?php if ( '' !== $teacher_title ) : ?>
						<h3 class="dnt-gb-category-title"><?php echo esc_html( $teacher_title ); ?></h3>
					<?php endif; ?>
					<?php if ( ! empty( $teacher_members ) ) : ?>
						<div class="dnt-gb-grid">
							<?php foreach ( $teacher_members as $t_member ) : ?>
								<?php $render_gb_card( $t_member, $pick_gb, $svg_teacher ); ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				<?php endif; ?>

				<!-- অভিভাবক সদস্য -->
				<?php if ( '' !== $guardian_title || ! empty( $guardian_members ) ) : ?>
					<?php if ( '' !== $guardian_title ) : ?>
						<h3 class="dnt-gb-category-title"><?php echo esc_html( $guardian_title ); ?></h3>
					<?php endif; ?>
					<?php if ( ! empty( $guardian_members ) ) : ?>
						<div class="dnt-gb-grid">
							<?php foreach ( $guardian_members as $g_member ) : ?>
								<?php $render_gb_card( $g_member, $pick_gb, $svg_guardian ); ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				<?php endif; ?>
			</main>

		</div>
	</section>

<?php get_footer(); ?>