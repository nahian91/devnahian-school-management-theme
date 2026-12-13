<?php
/**
 * Template Name: Template Rules
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rules_metabox_file = get_template_directory() . '/inc/page-rules-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_rules_meta' ) && file_exists( $rules_metabox_file ) ) {
	require_once $rules_metabox_file;
}

$rules_page_id = get_queried_object_id();
if ( ! $rules_page_id ) {
	global $post;
	$rules_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_rl = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_rules_bilingual_val' ) ) {
		return devnahian_get_rules_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$meta = function_exists( 'devnahian_get_template_rules_meta' )
	? devnahian_get_template_rules_meta( $rules_page_id )
	: array();

$intro_heading = $pick_rl( $meta['intro_heading_bn'] ?? '', $meta['intro_heading_en'] ?? '' );
$intro_text    = $pick_rl( $meta['intro_text_bn'] ?? '', $meta['intro_text_en'] ?? '' );
$rule_blocks   = ! empty( $meta['rule_blocks'] ) && is_array( $meta['rule_blocks'] ) ? $meta['rule_blocks'] : array();
$warning_title = $pick_rl( $meta['warning_title_bn'] ?? '', $meta['warning_title_en'] ?? '' );
$warning_text  = $pick_rl( $meta['warning_text_bn'] ?? '', $meta['warning_text_en'] ?? '' );

$bc_settings   = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $rules_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $rules_page_id, '', '' );
}
?>

	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">
				<?php if ( '' !== $intro_heading ) : ?>
					<h2 class="dnt-section-heading"><i class="fa-solid fa-gavel" aria-hidden="true"></i> <?php echo esc_html( $intro_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== $intro_text ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $intro_text ) ) ); ?>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $rule_blocks ) ) : ?>
					<?php foreach ( $rule_blocks as $blk ) : ?>
						<?php
						$b_title  = $pick_rl( $blk['title_bn'] ?? '', $blk['title_en'] ?? '' );
						$b_icon   = isset( $blk['icon'] ) ? (string) $blk['icon'] : '';
						$b_points = ! empty( $blk['points'] ) && is_array( $blk['points'] ) ? $blk['points'] : array();
						if ( '' === $b_title && empty( $b_points ) ) {
							continue;
						}
						?>
						<div class="dnt-rule-block">
							<?php if ( '' !== $b_title ) : ?>
								<div class="dnt-rule-block-header">
									<?php if ( '' !== $b_icon ) : ?>
										<i class="<?php echo esc_attr( $b_icon ); ?>" aria-hidden="true"></i>
									<?php endif; ?>
									<span><?php echo esc_html( $b_title ); ?></span>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $b_points ) ) : ?>
								<ul>
									<?php foreach ( $b_points as $pt ) : ?>
										<?php $pt_text = $pick_rl( $pt['bn'] ?? '', $pt['en'] ?? '' ); ?>
										<?php if ( '' !== $pt_text ) : ?>
											<li><?php echo wp_kses_post( nl2br( esc_html( $pt_text ) ) ); ?></li>
										<?php endif; ?>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>

				<?php if ( '' !== $warning_title || '' !== $warning_text ) : ?>
					<div class="dnt-warning-block">
						<?php if ( '' !== $warning_title ) : ?>
							<h4><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <?php echo esc_html( $warning_title ); ?></h4>
						<?php endif; ?>
						<?php if ( '' !== $warning_text ) : ?>
							<p>
								<?php echo wp_kses_post( nl2br( esc_html( $warning_text ) ) ); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>