<?php
/**
 * Template Name: Template Resource
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_get_resource_bilingual_val' ) ) {
	/**
	 * Pick value based on current locale (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_resource_bilingual_val( $bn_val, $en_val ) {
		$locale = determine_locale();
		if ( 0 === strpos( strtolower( (string) $locale ), 'en' ) && '' !== $en_val ) {
			return $en_val;
		}
		if ( '' !== $bn_val ) {
			return $bn_val;
		}
		return $en_val;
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
			'banner_bg'           => '',
			'page_title_bn'       => '',
			'page_title_en'       => '',
			'breadcrumb_label_bn' => '',
			'breadcrumb_label_en' => '',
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
				$title_bn = isset( $item['title_bn'] ) ? sanitize_text_field( (string) $item['title_bn'] ) : '';
				$title_en = isset( $item['title_en'] ) ? sanitize_text_field( (string) $item['title_en'] ) : '';
				$desc_bn  = isset( $item['desc_bn'] ) ? sanitize_textarea_field( (string) $item['desc_bn'] ) : '';
				$desc_en  = isset( $item['desc_en'] ) ? sanitize_textarea_field( (string) $item['desc_en'] ) : '';
				if ( '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$features[] = array(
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
			'banner_bg'           => esc_url_raw( (string) get_post_meta( $post_id, '_dnt_resource_banner_bg', true ) ),
			'page_title_bn'       => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_resource_page_title_bn', true ) ),
			'page_title_en'       => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_resource_page_title_en', true ) ),
			'breadcrumb_label_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_resource_breadcrumb_label_bn', true ) ),
			'breadcrumb_label_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_resource_breadcrumb_label_en', true ) ),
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

if ( ! function_exists( 'devnahian_add_template_resource_metabox' ) ) {
	/**
	 * Register meta box on page edit screen.
	 */
	function devnahian_add_template_resource_metabox() {
		add_meta_box(
			'devnahian_template_resource_metabox',
			__( 'Template Resource Settings (BN / EN)', 'devnahian-school-website' ),
			'devnahian_render_template_resource_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes', 'devnahian_add_template_resource_metabox' );
}

if ( ! function_exists( 'devnahian_render_template_resource_metabox' ) ) {
	/**
	 * Render simple bilingual Template Resource meta box.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_resource_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_resource_meta_action', 'devnahian_template_resource_nonce' );
		$data = devnahian_get_template_resource_meta( $post->ID );
		?>
		<p>
			<label><strong><?php esc_html_e( 'ব্যানার শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label><br>
			<input type="text" name="dnt_resource_page_title_bn" class="widefat" value="<?php echo esc_attr( $data['page_title_bn'] ); ?>">
		</p>
		<p>
			<label><strong><?php esc_html_e( 'Banner Title (English)', 'devnahian-school-website' ); ?></strong></label><br>
			<input type="text" name="dnt_resource_page_title_en" class="widefat" value="<?php echo esc_attr( $data['page_title_en'] ); ?>">
		</p>
		<p>
			<label><strong><?php esc_html_e( 'ব্রেডক্রাম্ব লেবেল (বাংলা)', 'devnahian-school-website' ); ?></strong></label><br>
			<input type="text" name="dnt_resource_breadcrumb_label_bn" class="widefat" value="<?php echo esc_attr( $data['breadcrumb_label_bn'] ); ?>">
		</p>
		<p>
			<label><strong><?php esc_html_e( 'Breadcrumb Label (English)', 'devnahian-school-website' ); ?></strong></label><br>
			<input type="text" name="dnt_resource_breadcrumb_label_en" class="widefat" value="<?php echo esc_attr( $data['breadcrumb_label_en'] ); ?>">
		</p>
		<p>
			<label><strong><?php esc_html_e( 'ব্যানার ব্যাকগ্রাউন্ড ছবি URL', 'devnahian-school-website' ); ?></strong></label><br>
			<input type="url" name="dnt_resource_banner_bg" class="widefat" value="<?php echo esc_url( $data['banner_bg'] ); ?>">
		</p>

		<hr>

		<p>
			<label><strong><?php esc_html_e( 'পরিচিতি শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label><br>
			<input type="text" name="dnt_resource_intro_heading_bn" class="widefat" value="<?php echo esc_attr( $data['intro_heading_bn'] ); ?>">
		</p>
		<p>
			<label><strong><?php esc_html_e( 'Intro Heading (English)', 'devnahian-school-website' ); ?></strong></label><br>
			<input type="text" name="dnt_resource_intro_heading_en" class="widefat" value="<?php echo esc_attr( $data['intro_heading_en'] ); ?>">
		</p>
		<p>
			<label><strong><?php esc_html_e( 'পরিচিতি বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></strong></label><br>
			<textarea name="dnt_resource_intro_text_bn" rows="3" class="widefat"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea>
		</p>
		<p>
			<label><strong><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></strong></label><br>
			<textarea name="dnt_resource_intro_text_en" rows="3" class="widefat"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea>
		</p>

		<hr>

		<p>
			<label><strong><?php esc_html_e( 'সংগ্রহ/সুবিধা শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label><br>
			<input type="text" name="dnt_resource_features_heading_bn" class="widefat" value="<?php echo esc_attr( $data['features_heading_bn'] ); ?>">
		</p>
		<p>
			<label><strong><?php esc_html_e( 'Features Heading (English)', 'devnahian-school-website' ); ?></strong></label><br>
			<input type="text" name="dnt_resource_features_heading_en" class="widefat" value="<?php echo esc_attr( $data['features_heading_en'] ); ?>">
		</p>

		<div id="dnt-res-features-list">
			<?php foreach ( $data['features'] as $index => $feature ) : ?>
				<div class="dnt-res-item" style="border:1px solid #ccc;padding:10px;margin-bottom:10px;">
					<input type="text" name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][title_bn]" class="widefat" placeholder="শিরোনাম (বাংলা)" value="<?php echo esc_attr( $feature['title_bn'] ); ?>"><br><br>
					<input type="text" name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][title_en]" class="widefat" placeholder="Title (English)" value="<?php echo esc_attr( $feature['title_en'] ); ?>"><br><br>
					<textarea name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][desc_bn]" rows="2" class="widefat" placeholder="বিবরণ (বাংলা)"><?php echo esc_textarea( $feature['desc_bn'] ); ?></textarea><br><br>
					<textarea name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][desc_en]" rows="2" class="widefat" placeholder="Description (English)"><?php echo esc_textarea( $feature['desc_en'] ); ?></textarea><br><br>
					<button type="button" class="button dnt-res-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
				</div>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button" id="dnt-res-add-feature"><?php esc_html_e( '+ আইটেম যুক্ত করুন', 'devnahian-school-website' ); ?></button>

		<hr>

		<p>
			<label><strong><?php esc_html_e( 'নিয়মাবলী শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label><br>
			<input type="text" name="dnt_resource_rules_heading_bn" class="widefat" value="<?php echo esc_attr( $data['rules_heading_bn'] ); ?>">
		</p>
		<p>
			<label><strong><?php esc_html_e( 'Rules Heading (English)', 'devnahian-school-website' ); ?></strong></label><br>
			<input type="text" name="dnt_resource_rules_heading_en" class="widefat" value="<?php echo esc_attr( $data['rules_heading_en'] ); ?>">
		</p>

		<div id="dnt-res-rules-list">
			<?php foreach ( $data['rules'] as $index => $rule ) : ?>
				<div class="dnt-res-item" style="border:1px solid #ccc;padding:10px;margin-bottom:10px;">
					<input type="text" name="dnt_resource_rules[<?php echo esc_attr( $index ); ?>][bn]" class="widefat" placeholder="নিয়ম (বাংলা)" value="<?php echo esc_attr( $rule['bn'] ); ?>"><br><br>
					<input type="text" name="dnt_resource_rules[<?php echo esc_attr( $index ); ?>][en]" class="widefat" placeholder="Rule (English)" value="<?php echo esc_attr( $rule['en'] ); ?>"><br><br>
					<button type="button" class="button dnt-res-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
				</div>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button" id="dnt-res-add-rule"><?php esc_html_e( '+ নিয়ম যুক্ত করুন', 'devnahian-school-website' ); ?></button>

		<script>
		jQuery(function($) {
			$('#dnt-res-add-feature').on('click', function() {
				var i = $('#dnt-res-features-list .dnt-res-item').length;
				$('#dnt-res-features-list').append(
					'<div class="dnt-res-item" style="border:1px solid #ccc;padding:10px;margin-bottom:10px;">' +
						'<input type="text" name="dnt_resource_features[' + i + '][title_bn]" class="widefat" placeholder="শিরোনাম (বাংলা)"><br><br>' +
						'<input type="text" name="dnt_resource_features[' + i + '][title_en]" class="widefat" placeholder="Title (English)"><br><br>' +
						'<textarea name="dnt_resource_features[' + i + '][desc_bn]" rows="2" class="widefat" placeholder="বিবরণ (বাংলা)"></textarea><br><br>' +
						'<textarea name="dnt_resource_features[' + i + '][desc_en]" rows="2" class="widefat" placeholder="Description (English)"></textarea><br><br>' +
						'<button type="button" class="button dnt-res-remove">মুছুন</button>' +
					'</div>'
				);
			});

			$('#dnt-res-add-rule').on('click', function() {
				var i = $('#dnt-res-rules-list .dnt-res-item').length;
				$('#dnt-res-rules-list').append(
					'<div class="dnt-res-item" style="border:1px solid #ccc;padding:10px;margin-bottom:10px;">' +
						'<input type="text" name="dnt_resource_rules[' + i + '][bn]" class="widefat" placeholder="নিয়ম (বাংলা)"><br><br>' +
						'<input type="text" name="dnt_resource_rules[' + i + '][en]" class="widefat" placeholder="Rule (English)"><br><br>' +
						'<button type="button" class="button dnt-res-remove">মুছুন</button>' +
					'</div>'
				);
			});

			$(document).on('click', '.dnt-res-remove', function() {
				$(this).closest('.dnt-res-item').remove();
			});
		});
		</script>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_resource_metabox' ) ) {
	/**
	 * Save bilingual Template Resource meta box fields.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_save_template_resource_metabox( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST['devnahian_template_resource_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_resource_nonce'] ) ), 'devnahian_save_template_resource_meta_action' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, '_dnt_resource_banner_bg', isset( $_POST['dnt_resource_banner_bg'] ) ? esc_url_raw( wp_unslash( $_POST['dnt_resource_banner_bg'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_page_title_bn', isset( $_POST['dnt_resource_page_title_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_resource_page_title_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_page_title_en', isset( $_POST['dnt_resource_page_title_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_resource_page_title_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_breadcrumb_label_bn', isset( $_POST['dnt_resource_breadcrumb_label_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_resource_breadcrumb_label_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_breadcrumb_label_en', isset( $_POST['dnt_resource_breadcrumb_label_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_resource_breadcrumb_label_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_intro_heading_bn', isset( $_POST['dnt_resource_intro_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_resource_intro_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_intro_heading_en', isset( $_POST['dnt_resource_intro_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_resource_intro_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_intro_text_bn', isset( $_POST['dnt_resource_intro_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_resource_intro_text_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_intro_text_en', isset( $_POST['dnt_resource_intro_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_resource_intro_text_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_features_heading_bn', isset( $_POST['dnt_resource_features_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_resource_features_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_features_heading_en', isset( $_POST['dnt_resource_features_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_resource_features_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_rules_heading_bn', isset( $_POST['dnt_resource_rules_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_resource_rules_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_rules_heading_en', isset( $_POST['dnt_resource_rules_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_resource_rules_heading_en'] ) ) : '' );

		$clean_features = array();
		if ( isset( $_POST['dnt_resource_features'] ) && is_array( $_POST['dnt_resource_features'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_resource_features'] ) as $item ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $item ) ) {
					continue;
				}
				$title_bn = isset( $item['title_bn'] ) ? sanitize_text_field( (string) $item['title_bn'] ) : '';
				$title_en = isset( $item['title_en'] ) ? sanitize_text_field( (string) $item['title_en'] ) : '';
				$desc_bn  = isset( $item['desc_bn'] ) ? sanitize_textarea_field( (string) $item['desc_bn'] ) : '';
				$desc_en  = isset( $item['desc_en'] ) ? sanitize_textarea_field( (string) $item['desc_en'] ) : '';
				if ( '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_features[] = array(
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'desc_bn'  => $desc_bn,
						'desc_en'  => $desc_en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_resource_features', $clean_features );

		$clean_rules = array();
		if ( isset( $_POST['dnt_resource_rules'] ) && is_array( $_POST['dnt_resource_rules'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_resource_rules'] ) as $rule ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $rule ) ) {
					continue;
				}
				$rule_bn = isset( $rule['bn'] ) ? sanitize_text_field( (string) $rule['bn'] ) : '';
				$rule_en = isset( $rule['en'] ) ? sanitize_text_field( (string) $rule['en'] ) : '';
				if ( '' !== $rule_bn || '' !== $rule_en ) {
					$clean_rules[] = array(
						'bn' => $rule_bn,
						'en' => $rule_en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_resource_rules', $clean_rules );
	}
	add_action( 'save_post_page', 'devnahian_save_template_resource_metabox' );
}

$resource_id   = get_queried_object_id();
$resource_data = devnahian_get_template_resource_meta( $resource_id );

$active_page_title       = devnahian_get_resource_bilingual_val( $resource_data['page_title_bn'], $resource_data['page_title_en'] );
$active_breadcrumb_label = devnahian_get_resource_bilingual_val( $resource_data['breadcrumb_label_bn'], $resource_data['breadcrumb_label_en'] );
$active_intro_heading    = devnahian_get_resource_bilingual_val( $resource_data['intro_heading_bn'], $resource_data['intro_heading_en'] );
$active_intro_text       = devnahian_get_resource_bilingual_val( $resource_data['intro_text_bn'], $resource_data['intro_text_en'] );
$active_features_heading = devnahian_get_resource_bilingual_val( $resource_data['features_heading_bn'], $resource_data['features_heading_en'] );
$active_rules_heading    = devnahian_get_resource_bilingual_val( $resource_data['rules_heading_bn'], $resource_data['rules_heading_en'] );

get_header();
?>
	<?php if ( '' !== $active_page_title || '' !== $active_breadcrumb_label || '' !== $resource_data['banner_bg'] ) : ?>
		<section class="dnt-page-banner dnt-resource-banner" style="<?php echo '' !== $resource_data['banner_bg'] ? esc_attr( 'background-image:url(' . esc_url( $resource_data['banner_bg'] ) . ');background-size:cover;background-position:center;' ) : ''; ?>">
			<div class="dnt-container">
				<?php if ( '' !== $active_page_title ) : ?>
					<h1 class="dnt-page-title"><?php echo esc_html( $active_page_title ); ?></h1>
				<?php endif; ?>

				<?php if ( '' !== $active_breadcrumb_label ) : ?>
					<div class="dnt-breadcrumb">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'প্রথম পাতা', 'devnahian-school-website' ); ?>">
							<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
								<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
							</svg>
						</a>
						<span>/</span>
						<span><?php echo esc_html( $active_breadcrumb_label ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">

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
							$f_title = devnahian_get_resource_bilingual_val( $feature['title_bn'], $feature['title_en'] );
							$f_desc  = devnahian_get_resource_bilingual_val( $feature['desc_bn'], $feature['desc_en'] );
							?>
							<div class="dnt-instrument-card">
								<?php if ( '' !== $f_title ) : ?>
									<h4><?php echo esc_html( $f_title ); ?></h4>
								<?php endif; ?>
								<?php if ( '' !== $f_desc ) : ?>
									<p><?php echo esc_html( $f_desc ); ?></p>
								<?php endif; ?>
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
							$rule_text = devnahian_get_resource_bilingual_val( $rule['bn'], $rule['en'] );
							if ( '' === $rule_text ) {
								continue;
							}
							?>
							<li><?php echo esc_html( $rule_text ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>