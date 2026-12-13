<?php
/**
 * Template Name: Student Uniform.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$uniform_metabox_file = get_template_directory() . '/inc/page-uniform-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_uniform_meta' ) && file_exists( $uniform_metabox_file ) ) {
	require_once $uniform_metabox_file;
}

$uniform_page_id = get_queried_object_id();
if ( ! $uniform_page_id ) {
	global $post;
	$uniform_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_un = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_uniform_bilingual_val' ) ) {
		return devnahian_get_uniform_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$meta = function_exists( 'devnahian_get_template_uniform_meta' )
	? devnahian_get_template_uniform_meta( $uniform_page_id )
	: array();

$intro_heading  = $pick_un( $meta['intro_heading_bn'] ?? '', $meta['intro_heading_en'] ?? '' );
$intro_text     = $pick_un( $meta['intro_text_bn'] ?? '', $meta['intro_text_en'] ?? '' );
$boys_title     = $pick_un( $meta['boys_title_bn'] ?? '', $meta['boys_title_en'] ?? '' );
$boys_items     = ! empty( $meta['boys_items'] ) && is_array( $meta['boys_items'] ) ? $meta['boys_items'] : array();
$girls_title    = $pick_un( $meta['girls_title_bn'] ?? '', $meta['girls_title_en'] ?? '' );
$girls_items    = ! empty( $meta['girls_items'] ) && is_array( $meta['girls_items'] ) ? $meta['girls_items'] : array();
$winter_heading = $pick_un( $meta['winter_heading_bn'] ?? '', $meta['winter_heading_en'] ?? '' );
$winter_intro   = $pick_un( $meta['winter_intro_bn'] ?? '', $meta['winter_intro_en'] ?? '' );
$winter_items   = ! empty( $meta['winter_items'] ) && is_array( $meta['winter_items'] ) ? $meta['winter_items'] : array();
$guardian_title = $pick_un( $meta['guardian_title_bn'] ?? '', $meta['guardian_title_en'] ?? '' );
$guardian_text  = $pick_un( $meta['guardian_text_bn'] ?? '', $meta['guardian_text_en'] ?? '' );

$bc_settings   = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $uniform_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $uniform_page_id, '', '' );
}
?>

	<!-- মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: পোশাক বিধি কন্টেন্ট -->
			<main class="dnt-page-content">
				<?php if ( '' !== $intro_heading ) : ?>
					<h2 class="dnt-section-heading"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> <?php echo esc_html( $intro_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== $intro_text ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $intro_text ) ) ); ?>
					</p>
				<?php endif; ?>

				<!-- ছাত্র ও ছাত্রীদের ইউনিফর্ম গ্রিড -->
				<?php if ( ! empty( $boys_items ) || ! empty( $girls_items ) ) : ?>
					<div class="dnt-uniform-grid">

						<!-- ছাত্রদের ইউনিফর্ম -->
						<?php if ( ! empty( $boys_items ) ) : ?>
							<div class="dnt-uniform-box dnt-boys">
								<?php if ( '' !== $boys_title ) : ?>
									<div class="dnt-box-title">
										<i class="fa-solid fa-user-tie" aria-hidden="true"></i>
										<span><?php echo esc_html( $boys_title ); ?></span>
									</div>
								<?php endif; ?>
								<ul class="dnt-uniform-list">
									<?php foreach ( $boys_items as $b_item ) : ?>
										<?php
										$b_label = $pick_un( $b_item['label_bn'] ?? '', $b_item['label_en'] ?? '' );
										$b_desc  = $pick_un( $b_item['desc_bn'] ?? '', $b_item['desc_en'] ?? '' );
										$b_icon  = isset( $b_item['icon'] ) ? (string) $b_item['icon'] : '';
										if ( '' === $b_label && '' === $b_desc ) {
											continue;
										}
										?>
										<li>
											<?php if ( '' !== $b_icon ) : ?>
												<i class="<?php echo esc_attr( $b_icon ); ?>" aria-hidden="true"></i>
											<?php endif; ?>
											<?php if ( '' !== $b_label ) : ?>
												<strong><?php echo esc_html( $b_label ); ?>:</strong>
											<?php endif; ?>
											<?php if ( '' !== $b_desc ) : ?>
												<?php echo esc_html( $b_desc ); ?>
											<?php endif; ?>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>

						<!-- ছাত্রীদের ইউনিফর্ম -->
						<?php if ( ! empty( $girls_items ) ) : ?>
							<div class="dnt-uniform-box dnt-girls">
								<?php if ( '' !== $girls_title ) : ?>
									<div class="dnt-box-title">
										<i class="fa-solid fa-user-nurse" aria-hidden="true"></i>
										<span><?php echo esc_html( $girls_title ); ?></span>
									</div>
								<?php endif; ?>
								<ul class="dnt-uniform-list">
									<?php foreach ( $girls_items as $g_item ) : ?>
										<?php
										$g_label = $pick_un( $g_item['label_bn'] ?? '', $g_item['label_en'] ?? '' );
										$g_desc  = $pick_un( $g_item['desc_bn'] ?? '', $g_item['desc_en'] ?? '' );
										$g_icon  = isset( $g_item['icon'] ) ? (string) $g_item['icon'] : '';
										if ( '' === $g_label && '' === $g_desc ) {
											continue;
										}
										?>
										<li>
											<?php if ( '' !== $g_icon ) : ?>
												<i class="<?php echo esc_attr( $g_icon ); ?>" aria-hidden="true"></i>
											<?php endif; ?>
											<?php if ( '' !== $g_label ) : ?>
												<strong><?php echo esc_html( $g_label ); ?>:</strong>
											<?php endif; ?>
											<?php if ( '' !== $g_desc ) : ?>
												<?php echo esc_html( $g_desc ); ?>
											<?php endif; ?>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>

					</div>
				<?php endif; ?>

				<?php if ( '' !== $winter_heading ) : ?>
					<h2 class="dnt-section-heading"><i class="fa-solid fa-snowflake" aria-hidden="true"></i> <?php echo esc_html( $winter_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== $winter_intro ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $winter_intro ) ) ); ?>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $winter_items ) ) : ?>
					<ul class="dnt-uniform-list dnt-uniform-winter-list">
						<?php foreach ( $winter_items as $w_item ) : ?>
							<?php
							$w_label = $pick_un( $w_item['label_bn'] ?? '', $w_item['label_en'] ?? '' );
							$w_desc  = $pick_un( $w_item['desc_bn'] ?? '', $w_item['desc_en'] ?? '' );
							$w_icon  = isset( $w_item['icon'] ) ? (string) $w_item['icon'] : '';
							if ( '' === $w_label && '' === $w_desc ) {
								continue;
							}
							?>
							<li>
								<?php if ( '' !== $w_icon ) : ?>
									<i class="<?php echo esc_attr( $w_icon ); ?> dnt-uniform-check" aria-hidden="true"></i>
								<?php endif; ?>
								<?php if ( '' !== $w_label ) : ?>
									<strong><?php echo esc_html( $w_label ); ?>:</strong>
								<?php endif; ?>
								<?php if ( '' !== $w_desc ) : ?>
									<?php echo esc_html( $w_desc ); ?>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<!-- বিশেষ নির্দেশিকা বক্স -->
				<?php if ( '' !== $guardian_title || '' !== $guardian_text ) : ?>
					<div class="dnt-notice-block">
						<?php if ( '' !== $guardian_title ) : ?>
							<h4><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <?php echo esc_html( $guardian_title ); ?></h4>
						<?php endif; ?>
						<?php if ( '' !== $guardian_text ) : ?>
							<p>
								<?php echo wp_kses_post( nl2br( esc_html( $guardian_text ) ) ); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>