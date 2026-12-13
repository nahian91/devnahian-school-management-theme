<?php
/**
 * Template Name: Template Resource
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$resource_metabox_file = get_template_directory() . '/inc/page-resource-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_resource_meta' ) && file_exists( $resource_metabox_file ) ) {
	require_once $resource_metabox_file;
}

if ( ! function_exists( 'devnahian_get_resource_bilingual_val' ) ) {
	/**
	 * Pick value based on current active language (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_resource_bilingual_val( $bn_val, $en_val ) {
		if ( function_exists( 'devnahian_t' ) ) {
			return devnahian_t( $bn_val, $en_val );
		}
		$locale = determine_locale();
		if ( 0 === strpos( strtolower( (string) $locale ), 'en' ) && '' !== $en_val ) {
			return $en_val;
		}
		return '' !== $bn_val ? $bn_val : $en_val;
	}
}

if ( ! function_exists( 'devnahian_get_template_resource_meta' ) ) {
	/**
	 * Retrieve saved bilingual Template Resource meta values without default/demo data.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_resource_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'intro_heading_bn'    => '',
			'intro_heading_en'    => '',
			'intro_text_bn'       => '',
			'intro_text_en'       => '',
			'features_heading_bn' => '',
			'features_heading_en' => '',
			'features'            => array(),
			'rules_heading_bn'    => '',
			'rules_heading_en'    => '',
			'rules'               => array(),
		);

		if ( ! $post_id ) {
			return $empty;
		}

		$features_saved = get_post_meta( $post_id, '_dnt_resource_features', true );
		$features       = array();

		if ( is_array( $features_saved ) ) {
			foreach ( $features_saved as $item ) {
				if ( ! is_array( $item ) ) {
					continue;
				}
				$icon     = isset( $item['icon'] ) ? sanitize_text_field( (string) $item['icon'] ) : '';
				$title_bn = isset( $item['title_bn'] ) ? sanitize_text_field( (string) $item['title_bn'] ) : '';
				$title_en = isset( $item['title_en'] ) ? sanitize_text_field( (string) $item['title_en'] ) : '';
				$desc_bn  = isset( $item['desc_bn'] ) ? sanitize_textarea_field( (string) $item['desc_bn'] ) : '';
				$desc_en  = isset( $item['desc_en'] ) ? sanitize_textarea_field( (string) $item['desc_en'] ) : '';

				if ( '' !== $icon || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$features[] = array(
						'icon'     => $icon,
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'desc_bn'  => $desc_bn,
						'desc_en'  => $desc_en,
					);
				}
			}
		}

		$rules_saved = get_post_meta( $post_id, '_dnt_resource_rules', true );
		$rules       = array();
		if ( is_array( $rules_saved ) ) {
			foreach ( $rules_saved as $rule ) {
				if ( ! is_array( $rule ) ) {
					continue;
				}
				$rule_bn = isset( $rule['bn'] ) ? sanitize_text_field( (string) $rule['bn'] ) : '';
				$rule_en = isset( $rule['en'] ) ? sanitize_text_field( (string) $rule['en'] ) : '';
				if ( '' !== $rule_bn || '' !== $rule_en ) {
					$rules[] = array(
						'bn' => $rule_bn,
						'en' => $rule_en,
					);
				}
			}
		}

		return array(
			'intro_heading_bn'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_resource_intro_heading_bn', true ) ),
			'intro_heading_en'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_resource_intro_heading_en', true ) ),
			'intro_text_bn'       => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_resource_intro_text_bn', true ) ),
			'intro_text_en'       => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_resource_intro_text_en', true ) ),
			'features_heading_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_resource_features_heading_bn', true ) ),
			'features_heading_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_resource_features_heading_en', true ) ),
			'features'            => $features,
			'rules_heading_bn'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_resource_rules_heading_bn', true ) ),
			'rules_heading_en'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_resource_rules_heading_en', true ) ),
			'rules'               => $rules,
		);
	}
}

$resource_id = get_queried_object_id();
if ( ! $resource_id ) {
	global $post;
	$resource_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$resource_data           = devnahian_get_template_resource_meta( $resource_id );
$active_intro_heading    = devnahian_get_resource_bilingual_val( $resource_data['intro_heading_bn'], $resource_data['intro_heading_en'] );
$active_intro_text       = devnahian_get_resource_bilingual_val( $resource_data['intro_text_bn'], $resource_data['intro_text_en'] );
$active_features_heading = devnahian_get_resource_bilingual_val( $resource_data['features_heading_bn'], $resource_data['features_heading_en'] );
$active_rules_heading    = devnahian_get_resource_bilingual_val( $resource_data['rules_heading_bn'], $resource_data['rules_heading_en'] );

$featured_img_url = $resource_id ? get_the_post_thumbnail_url( $resource_id, 'large' ) : '';
$featured_img_alt = $resource_id ? get_the_title( $resource_id ) : '';

wp_enqueue_style(
	'devnahian-fontawesome',
	'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
	array(),
	'6.5.2'
);

$resource_inline_css = '
	.dnt-resource-hero-thumb{
		width:100%;
		max-height:380px;
		border-radius:12px;
		overflow:hidden;
		margin-bottom:24px;
		border:1px solid #e2e8f0;
		box-shadow:0 8px 24px rgba(15,23,42,0.06);
		background:#f8fafc;
	}
	.dnt-resource-hero-thumb img{
		width:100%;
		height:380px;
		object-fit:cover;
		display:block;
	}
	.dnt-instrument-grid{
		display:grid;
		grid-template-columns:1fr;
		gap:16px;
		margin-top:14px;
	}
	.dnt-instrument-card{
		padding:0;
		border-radius:12px;
		border:1px solid #e2e8f0;
		background:#ffffff;
		box-shadow:0 4px 14px rgba(15,23,42,0.04);
		transition:transform 0.22s ease,box-shadow 0.22s ease,border-color 0.22s ease;
		display:flex;
		flex-direction:row;
		align-items:stretch;
		overflow:hidden;
	}
	.dnt-instrument-card:hover{
		transform:translateY(-2px);
		box-shadow:0 10px 22px rgba(0,106,78,0.10);
		border-color:#a7f3d0;
	}
	.dnt-instrument-card-icon{
		width:88px;
		min-width:88px;
		background:var(--dnt-color-primary, #006a4e);
		color:#ffffff;
		display:inline-flex;
		align-items:center;
		justify-content:center;
		font-size:28px;
		flex-shrink:0;
	}
	.dnt-instrument-card-content{
		flex:1;
		padding:18px 22px;
		display:flex;
		flex-direction:column;
		justify-content:center;
		gap:6px;
	}
	.dnt-instrument-card-content h4{
		margin:0;
		font-size:17px;
		font-weight:700;
		color:#0f172a;
		line-height:1.35;
	}
	.dnt-instrument-card-content p{
		margin:0;
		font-size:14.5px;
		color:#475569;
		line-height:1.65;
	}
	.dnt-rules-list{
		list-style:none;
		margin:14px 0 0 0;
		padding:0;
		display:flex;
		flex-direction:column;
		gap:10px;
	}
	.dnt-rules-list li{
		display:flex;
		align-items:flex-start;
		gap:10px;
		padding:12px 16px;
		border-radius:10px;
		background:#f8fafc;
		border:1px solid #e2e8f0;
		color:#1e293b;
		font-size:14.5px;
		line-height:1.6;
	}
	.dnt-rules-list li i{
		color:var(--dnt-color-primary, #006a4e);
		margin-top:4px;
		flex-shrink:0;
	}
	@media screen and (max-width:768px){
		.dnt-resource-hero-thumb,.dnt-resource-hero-thumb img{max-height:240px;height:240px;}
		.dnt-instrument-card{flex-direction:column;}
		.dnt-instrument-card-icon{width:100%;min-width:0;height:68px;font-size:24px;}
		.dnt-instrument-card-content{padding:16px;}
	}
';
wp_add_inline_style( 'devnahian-main-style', $resource_inline_css );

get_header();

// Dynamic Page Breadcrumb Banner from School Settings -> Pages.
if ( function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $resource_id );
}
?>

	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">

				<?php if ( ! empty( $featured_img_url ) ) : ?>
					<div class="dnt-resource-hero-thumb">
						<img src="<?php echo esc_url( $featured_img_url ); ?>" alt="<?php echo esc_attr( $featured_img_alt ); ?>">
					</div>
				<?php endif; ?>

				<?php if ( '' !== $active_intro_heading ) : ?>
					<h2 class="dnt-section-heading"><?php echo esc_html( $active_intro_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== $active_intro_text ) : ?>
					<p class="dnt-intro-text"><?php echo wp_kses_post( nl2br( esc_html( $active_intro_text ) ) ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $active_features_heading ) : ?>
					<h2 class="dnt-section-heading"><?php echo esc_html( $active_features_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( ! empty( $resource_data['features'] ) ) : ?>
					<div class="dnt-instrument-grid">
						<?php
						foreach ( $resource_data['features'] as $feature ) :
							$f_icon  = isset( $feature['icon'] ) ? (string) $feature['icon'] : 'fa-solid fa-flask';
							$f_title = devnahian_get_resource_bilingual_val( $feature['title_bn'] ?? '', $feature['title_en'] ?? '' );
							$f_desc  = devnahian_get_resource_bilingual_val( $feature['desc_bn'] ?? '', $feature['desc_en'] ?? '' );
							if ( '' === $f_icon && '' === $f_title && '' === $f_desc ) {
								continue;
							}
							?>
							<div class="dnt-instrument-card">
								<div class="dnt-instrument-card-icon" aria-hidden="true">
									<i class="<?php echo esc_attr( '' !== $f_icon ? $f_icon : 'fa-solid fa-flask' ); ?>"></i>
								</div>

								<div class="dnt-instrument-card-content">
									<?php if ( '' !== $f_title ) : ?>
										<h4><?php echo esc_html( $f_title ); ?></h4>
									<?php endif; ?>

									<?php if ( '' !== $f_desc ) : ?>
										<p><?php echo wp_kses_post( nl2br( esc_html( $f_desc ) ) ); ?></p>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $active_rules_heading ) : ?>
					<h2 class="dnt-section-heading"><?php echo esc_html( $active_rules_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( ! empty( $resource_data['rules'] ) ) : ?>
					<ul class="dnt-rules-list">
						<?php
						foreach ( $resource_data['rules'] as $rule ) :
							$rule_text = devnahian_get_resource_bilingual_val( $rule['bn'] ?? '', $rule['en'] ?? '' );
							if ( '' === $rule_text ) {
								continue;
							}
							?>
							<li>
								<i class="fa-solid fa-circle-check" aria-hidden="true"></i>
								<span><?php echo esc_html( $rule_text ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>