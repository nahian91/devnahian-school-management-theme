<?php
/**
 * Dynamic Bilingual Meta Box for Template Resource with WP Media Uploader.
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_is_only_resource_template' ) ) {
	/**
	 * Check if the current page strictly uses Template Resource.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_only_resource_template( $post_id ) {
		if ( isset( $_POST['page_template'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$posted = strtolower( basename( sanitize_text_field( wp_unslash( $_POST['page_template'] ) ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			if ( 'template-resource.php' === $posted || false !== strpos( $posted, 'resource' ) ) {
				return true;
			}
		}

		$post_id = absint( $post_id );
		if ( ! $post_id ) {
			return false;
		}

		$slug = get_page_template_slug( $post_id );
		if ( is_string( $slug ) && '' !== $slug && 'default' !== $slug ) {
			$file = strtolower( basename( $slug ) );
			if ( 'template-resource.php' === $file || false !== strpos( $file, 'resource' ) ) {
				return true;
			}
		}

		$meta_tpl = get_post_meta( $post_id, '_wp_page_template', true );
		if ( is_string( $meta_tpl ) && '' !== $meta_tpl && 'default' !== $meta_tpl ) {
			$file = strtolower( basename( $meta_tpl ) );
			if ( 'template-resource.php' === $file || false !== strpos( $file, 'resource' ) ) {
				return true;
			}
		}

		return false;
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

add_action(
	'add_meta_boxes',
	function ( $post_type, $post ) {
		if ( 'page' !== $post_type || ! isset( $post->ID ) ) {
			return;
		}
		if ( ! devnahian_is_only_resource_template( $post->ID ) ) {
			return;
		}

		add_meta_box(
			'devnahian_template_resource_metabox',
			__( 'Template Resource Settings', 'devnahian-school-website' ),
			'devnahian_render_template_resource_metabox',
			'page',
			'normal',
			'high'
		);
	},
	10,
	2
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
			return;
		}

		$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! devnahian_is_only_resource_template( $post_id ) ) {
			return;
		}

		wp_enqueue_media();

		$admin_css = '
			#devnahian_template_resource_metabox .inside { padding: 0; margin: 0; background: #f8fafc; }
			.dnt-res-mb-wrap { padding: 20px; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, sans-serif; }
			.dnt-res-header-bar { background: linear-gradient(135deg, #006a4e 0%, #047857 100%); color: #ffffff; padding: 16px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 6px rgba(0, 106, 78, 0.15); }
			.dnt-res-header-bar h3 { margin: 0; color: #ffffff; font-size: 16px; font-weight: 600; line-height: 1.3; }
			.dnt-res-header-bar span { font-size: 12px; background: rgba(255,255,255,0.18); padding: 4px 12px; border-radius: 20px; line-height: 1.4; }
			.dnt-res-panel-box { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px 20px; margin-bottom: 18px; box-shadow: 0 1px 2px rgba(0,0,0,0.03); }
			.dnt-res-panel-box h4 { margin: 0 0 14px 0; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9; font-size: 14px; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 8px; line-height: 1.3; }
			.dnt-res-panel-box h4 .dashicons { color: #006a4e; font-size: 18px; width: 18px; height: 18px; line-height: 1; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; margin: 0; }
			.dnt-res-media-box { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; }
			.dnt-res-media-preview { width: 220px; height: 110px; border: 2px dashed #cbd5e1; border-radius: 8px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative; color: #64748b; font-size: 12px; text-align: center; padding: 8px; box-sizing: border-box; }
			.dnt-res-media-preview img { width: 100%; height: 100%; object-fit: cover; display: block; border-radius: 6px; }
			.dnt-res-media-controls { flex: 1; min-width: 240px; }
			.dnt-res-media-btns { display: flex; align-items: center; gap: 10px; margin-top: 10px; flex-wrap: wrap; }
			.dnt-res-mb-wrap .button.dnt-res-btn-primary,
			.dnt-res-mb-wrap .button.dnt-res-btn-danger {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				gap: 6px;
				min-height: 36px;
				padding: 6px 14px;
				font-size: 13px;
				font-weight: 600;
				line-height: 1.2;
				border-radius: 6px;
				box-shadow: none;
				transition: all 0.2s ease;
			}
			.dnt-res-mb-wrap .button.dnt-res-btn-primary .dashicons,
			.dnt-res-mb-wrap .button.dnt-res-btn-danger .dashicons {
				font-size: 16px;
				width: 16px;
				height: 16px;
				line-height: 1;
				display: inline-flex;
				align-items: center;
				justify-content: center;
				margin: 0;
				flex-shrink: 0;
			}
			.dnt-res-mb-wrap .button.dnt-res-btn-primary { background: #006a4e; border-color: #005a42; color: #ffffff; }
			.dnt-res-mb-wrap .button.dnt-res-btn-primary:hover,
			.dnt-res-mb-wrap .button.dnt-res-btn-primary:focus { background: #00543e; border-color: #004734; color: #ffffff; }
			.dnt-res-mb-wrap .button.dnt-res-btn-danger { color: #dc2626; border-color: #fecaca; background: #fef2f2; }
			.dnt-res-mb-wrap .button.dnt-res-btn-danger:hover,
			.dnt-res-mb-wrap .button.dnt-res-btn-danger:focus { background: #fee2e2; border-color: #fca5a5; color: #b91c1c; }
			.dnt-res-mb-wrap .button.dnt-res-btn-sm { min-height: 30px; padding: 4px 10px; font-size: 12px; }
			.dnt-res-mb-wrap .button.dnt-res-btn-sm .dashicons { font-size: 14px; width: 14px; height: 14px; }
			.dnt-res-tabs { display: flex; gap: 6px; border-bottom: 2px solid #e2e8f0; margin-bottom: 18px; }
			.dnt-res-tab-btn { background: #e2e8f0; border: none; padding: 10px 20px; font-weight: 600; font-size: 13px; line-height: 1.2; cursor: pointer; border-radius: 8px 8px 0 0; color: #475569; transition: all 0.2s ease; display: inline-flex; align-items: center; justify-content: center; gap: 7px; }
			.dnt-res-tab-btn .dashicons { font-size: 16px; width: 16px; height: 16px; line-height: 1; display: inline-flex; align-items: center; justify-content: center; margin: 0; flex-shrink: 0; }
			.dnt-res-tab-btn:hover { background: #cbd5e1; color: #1e293b; }
			.dnt-res-tab-btn.active { background: #006a4e; color: #ffffff; }
			.dnt-res-tab-panel { display: none; }
			.dnt-res-tab-panel.active { display: block; }
			.dnt-res-field { margin-bottom: 14px; }
			.dnt-res-field:last-child { margin-bottom: 0; }
			.dnt-res-field label { display: block; font-weight: 600; margin-bottom: 6px; color: #334155; font-size: 13px; }
			.dnt-res-field input[type="text"], .dnt-res-field input[type="url"], .dnt-res-field textarea { border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; font-size: 13px; transition: border-color 0.2s; }
			.dnt-res-field input:focus, .dnt-res-field textarea:focus { border-color: #006a4e; box-shadow: 0 0 0 1px #006a4e; outline: none; }
			.dnt-res-repeater-card { background: #f8fafc; border: 1px solid #cbd5e1; border-left: 4px solid #006a4e; border-radius: 6px; padding: 16px; margin-bottom: 14px; }
			.dnt-res-repeater-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; }
			.dnt-res-repeater-num { font-weight: 700; font-size: 12px; color: #006a4e; text-transform: uppercase; letter-spacing: 0.5px; }
			.dnt-res-repeater-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
			.dnt-res-lang-col { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; }
			.dnt-res-lang-tag { display: inline-block; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 12px; margin-bottom: 10px; line-height: 1.3; }
			.dnt-res-lang-bn { background: #dcfce7; color: #166534; }
			.dnt-res-lang-en { background: #dbeafe; color: #1e40af; }
			@media (max-width: 782px) { .dnt-res-repeater-grid { grid-template-columns: 1fr; } }
		';
		wp_add_inline_style( 'wp-admin', $admin_css );

		$media_title  = esc_js( __( 'ব্যানার ব্যাকগ্রাউন্ড ছবি নির্বাচন করুন', 'devnahian-school-website' ) );
		$media_btn    = esc_js( __( 'ছবি ব্যবহার করুন', 'devnahian-school-website' ) );
		$no_img_text  = esc_js( __( 'কোনো ছবি নির্বাচিত নেই', 'devnahian-school-website' ) );
		$item_label   = esc_js( __( 'আইটেম #', 'devnahian-school-website' ) );
		$rule_label   = esc_js( __( 'নিয়ম #', 'devnahian-school-website' ) );
		$remove_label = esc_js( __( 'মুছুন', 'devnahian-school-website' ) );

		$admin_js = "
			jQuery(function($) {
				var mediaFrame;
				$('#dnt-res-upload-banner').on('click', function(e) {
					e.preventDefault();
					if (mediaFrame) {
						mediaFrame.open();
						return;
					}
					mediaFrame = wp.media({
						title: '" . $media_title . "',
						button: { text: '" . $media_btn . "' },
						library: { type: 'image' },
						multiple: false
					});
					mediaFrame.on('select', function() {
						var attachment = mediaFrame.state().get('selection').first().toJSON();
						$('#dnt_resource_banner_bg').val(attachment.url);
						$('#dnt-res-banner-preview').html('<img src=\"' + attachment.url + '\" alt=\"Banner Preview\">');
						$('#dnt-res-remove-banner').css('display', 'inline-flex');
					});
					mediaFrame.open();
				});

				$('#dnt-res-remove-banner').on('click', function(e) {
					e.preventDefault();
					$('#dnt_resource_banner_bg').val('');
					$('#dnt-res-banner-preview').html('<span>" . $no_img_text . "</span>');
					$(this).hide();
				});

				$('.dnt-res-tab-btn').on('click', function() {
					var target = $(this).data('tab');
					$('.dnt-res-tab-btn').removeClass('active');
					$(this).addClass('active');
					$('.dnt-res-tab-panel').removeClass('active');
					$('#' + target).addClass('active');
				});

				$('#dnt-res-add-feature').on('click', function() {
					var i = $('#dnt-res-features-list .dnt-res-feature-item').length;
					var num = i + 1;
					var html = '<div class=\"dnt-res-repeater-card dnt-res-feature-item\">' +
						'<div class=\"dnt-res-repeater-header\">' +
							'<span class=\"dnt-res-repeater-num\">" . $item_label . "' + num + '</span>' +
							'<button type=\"button\" class=\"button dnt-res-btn-danger dnt-res-btn-sm dnt-res-remove\"><span class=\"dashicons dashicons-trash\"></span><span>" . $remove_label . "</span></button>' +
						'</div>' +
						'<div class=\"dnt-res-repeater-grid\">' +
							'<div class=\"dnt-res-lang-col\">' +
								'<span class=\"dnt-res-lang-tag dnt-res-lang-bn\">বাংলা (Primary)</span>' +
								'<div class=\"dnt-res-field\"><label>আইটেম শিরোনাম (বাংলা)</label><input type=\"text\" name=\"dnt_resource_features[' + i + '][title_bn]\" class=\"widefat\" value=\"\"></div>' +
								'<div class=\"dnt-res-field\"><label>আইটেম বিবরণ (বাংলা)</label><textarea name=\"dnt_resource_features[' + i + '][desc_bn]\" rows=\"2\" class=\"widefat\"></textarea></div>' +
							'</div>' +
							'<div class=\"dnt-res-lang-col\">' +
								'<span class=\"dnt-res-lang-tag dnt-res-lang-en\">English (Secondary)</span>' +
								'<div class=\"dnt-res-field\"><label>Item Title (English)</label><input type=\"text\" name=\"dnt_resource_features[' + i + '][title_en]\" class=\"widefat\" value=\"\"></div>' +
								'<div class=\"dnt-res-field\"><label>Item Description (English)</label><textarea name=\"dnt_resource_features[' + i + '][desc_en]\" rows=\"2\" class=\"widefat\"></textarea></div>' +
							'</div>' +
						'</div>' +
					'</div>';
					$('#dnt-res-features-list').append(html);
				});

				$('#dnt-res-add-rule').on('click', function() {
					var i = $('#dnt-res-rules-list .dnt-res-rule-item').length;
					var num = i + 1;
					var html = '<div class=\"dnt-res-repeater-card dnt-res-rule-item\">' +
						'<div class=\"dnt-res-repeater-header\">' +
							'<span class=\"dnt-res-repeater-num\">" . $rule_label . "' + num + '</span>' +
							'<button type=\"button\" class=\"button dnt-res-btn-danger dnt-res-btn-sm dnt-res-remove\"><span class=\"dashicons dashicons-trash\"></span><span>" . $remove_label . "</span></button>' +
						'</div>' +
						'<div class=\"dnt-res-repeater-grid\">' +
							'<div class=\"dnt-res-lang-col\">' +
								'<span class=\"dnt-res-lang-tag dnt-res-lang-bn\">বাংলা (Primary)</span>' +
								'<div class=\"dnt-res-field\"><label>নিয়ম (বাংলা)</label><input type=\"text\" name=\"dnt_resource_rules[' + i + '][bn]\" class=\"widefat\" value=\"\"></div>' +
							'</div>' +
							'<div class=\"dnt-res-lang-col\">' +
								'<span class=\"dnt-res-lang-tag dnt-res-lang-en\">English (Secondary)</span>' +
								'<div class=\"dnt-res-field\"><label>Rule (English)</label><input type=\"text\" name=\"dnt_resource_rules[' + i + '][en]\" class=\"widefat\" value=\"\"></div>' +
							'</div>' +
						'</div>' +
					'</div>';
					$('#dnt-res-rules-list').append(html);
				});

				$(document).on('click', '.dnt-res-remove', function() {
					$(this).closest('.dnt-res-repeater-card').remove();
				});
			});
		";
		wp_add_inline_script( 'jquery', $admin_js );
	}
);

/**
 * Render Template Resource metabox with Media Uploader and separated Bangla & English sections.
 *
 * @param WP_Post $post Current post object.
 */
function devnahian_render_template_resource_metabox( $post ) {
	wp_nonce_field( 'devnahian_save_template_resource_meta_action', 'devnahian_template_resource_nonce' );
	$data = devnahian_get_template_resource_meta( $post->ID );
	?>
	<div class="dnt-res-mb-wrap">

		<div class="dnt-res-header-bar">
			<h3><?php esc_html_e( 'রিসোর্স ও অবকাঠামো পেজ সেটিংস', 'devnahian-school-website' ); ?></h3>
			<span><?php esc_html_e( 'Bilingual: বাংলা & English', 'devnahian-school-website' ); ?></span>
		</div>

		<!-- BANNER BACKGROUND IMAGE UPLOADER -->
		<div class="dnt-res-panel-box">
			<h4><span class="dashicons dashicons-format-image"></span><span><?php esc_html_e( 'ব্যানার ব্যাকগ্রাউন্ড ছবি (Banner Background Image)', 'devnahian-school-website' ); ?></span></h4>
			<div class="dnt-res-media-box">
				<div class="dnt-res-media-preview" id="dnt-res-banner-preview">
					<?php if ( '' !== $data['banner_bg'] ) : ?>
						<img src="<?php echo esc_url( $data['banner_bg'] ); ?>" alt="<?php esc_attr_e( 'Banner Preview', 'devnahian-school-website' ); ?>">
					<?php else : ?>
						<span><?php esc_html_e( 'কোনো ছবি নির্বাচিত নেই', 'devnahian-school-website' ); ?></span>
					<?php endif; ?>
				</div>

				<div class="dnt-res-media-controls">
					<div class="dnt-res-field">
						<label for="dnt_resource_banner_bg"><?php esc_html_e( 'ছবির লিংক (Image URL)', 'devnahian-school-website' ); ?></label>
						<input type="url" id="dnt_resource_banner_bg" name="dnt_resource_banner_bg" class="widefat" value="<?php echo esc_url( $data['banner_bg'] ); ?>" readonly>
					</div>
					<div class="dnt-res-media-btns">
						<button type="button" class="button dnt-res-btn-primary" id="dnt-res-upload-banner">
							<span class="dashicons dashicons-upload"></span>
							<span><?php esc_html_e( 'ছবি নির্বাচন / আপলোড করুন', 'devnahian-school-website' ); ?></span>
						</button>
						<button type="button" class="button dnt-res-btn-danger" id="dnt-res-remove-banner" style="<?php echo '' === $data['banner_bg'] ? 'display:none;' : ''; ?>">
							<span class="dashicons dashicons-trash"></span>
							<span><?php esc_html_e( 'ছবি সরান', 'devnahian-school-website' ); ?></span>
						</button>
					</div>
				</div>
			</div>
		</div>

		<!-- LANGUAGE TABS -->
		<div class="dnt-res-tabs">
			<button type="button" class="dnt-res-tab-btn active" data-tab="dnt-res-tab-bn">
				<span class="dashicons dashicons-translation"></span>
				<span><?php esc_html_e( 'বাংলা কন্টেন্ট (Primary)', 'devnahian-school-website' ); ?></span>
			</button>
			<button type="button" class="dnt-res-tab-btn" data-tab="dnt-res-tab-en">
				<span class="dashicons dashicons-admin-site-alt3"></span>
				<span><?php esc_html_e( 'English Content (Secondary)', 'devnahian-school-website' ); ?></span>
			</button>
		</div>

		<!-- TAB 1: BANGLA CONTENT -->
		<div id="dnt-res-tab-bn" class="dnt-res-tab-panel active">
			<div class="dnt-res-panel-box">
				<h4><span class="dashicons dashicons-flag"></span><span><?php esc_html_e( '১. ব্যানার ও ব্রেডক্রাম্ব (বাংলা)', 'devnahian-school-website' ); ?></span></h4>
				<div class="dnt-res-field">
					<label for="dnt_resource_page_title_bn"><?php esc_html_e( 'ব্যানার শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_resource_page_title_bn" name="dnt_resource_page_title_bn" class="widefat" value="<?php echo esc_attr( $data['page_title_bn'] ); ?>">
				</div>
				<div class="dnt-res-field">
					<label for="dnt_resource_breadcrumb_label_bn"><?php esc_html_e( 'ব্রেডক্রাম্ব লেবেল (বাংলা)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_resource_breadcrumb_label_bn" name="dnt_resource_breadcrumb_label_bn" class="widefat" value="<?php echo esc_attr( $data['breadcrumb_label_bn'] ); ?>">
				</div>
			</div>

			<div class="dnt-res-panel-box">
				<h4><span class="dashicons dashicons-info-outline"></span><span><?php esc_html_e( '২. পরিচিতি অংশ (বাংলা)', 'devnahian-school-website' ); ?></span></h4>
				<div class="dnt-res-field">
					<label for="dnt_resource_intro_heading_bn"><?php esc_html_e( 'পরিচিতি শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_resource_intro_heading_bn" name="dnt_resource_intro_heading_bn" class="widefat" value="<?php echo esc_attr( $data['intro_heading_bn'] ); ?>">
				</div>
				<div class="dnt-res-field">
					<label for="dnt_resource_intro_text_bn"><?php esc_html_e( 'পরিচিতি বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
					<textarea id="dnt_resource_intro_text_bn" name="dnt_resource_intro_text_bn" rows="4" class="widefat"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea>
				</div>
			</div>

			<div class="dnt-res-panel-box">
				<h4><span class="dashicons dashicons-grid-view"></span><span><?php esc_html_e( '৩. সংগ্রহ ও সুবিধা সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></span></h4>
				<div class="dnt-res-field">
					<label for="dnt_resource_features_heading_bn"><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_resource_features_heading_bn" name="dnt_resource_features_heading_bn" class="widefat" value="<?php echo esc_attr( $data['features_heading_bn'] ); ?>">
				</div>
			</div>

			<div class="dnt-res-panel-box">
				<h4><span class="dashicons dashicons-yes-alt"></span><span><?php esc_html_e( '৪. নিয়মাবলী সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></span></h4>
				<div class="dnt-res-field">
					<label for="dnt_resource_rules_heading_bn"><?php esc_html_e( 'নিয়মাবলী শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_resource_rules_heading_bn" name="dnt_resource_rules_heading_bn" class="widefat" value="<?php echo esc_attr( $data['rules_heading_bn'] ); ?>">
				</div>
			</div>
		</div>

		<!-- TAB 2: ENGLISH CONTENT -->
		<div id="dnt-res-tab-en" class="dnt-res-tab-panel">
			<div class="dnt-res-panel-box">
				<h4><span class="dashicons dashicons-flag"></span><span><?php esc_html_e( '1. Banner & Breadcrumb (English)', 'devnahian-school-website' ); ?></span></h4>
				<div class="dnt-res-field">
					<label for="dnt_resource_page_title_en"><?php esc_html_e( 'Banner Title (English)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_resource_page_title_en" name="dnt_resource_page_title_en" class="widefat" value="<?php echo esc_attr( $data['page_title_en'] ); ?>">
				</div>
				<div class="dnt-res-field">
					<label for="dnt_resource_breadcrumb_label_en"><?php esc_html_e( 'Breadcrumb Label (English)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_resource_breadcrumb_label_en" name="dnt_resource_breadcrumb_label_en" class="widefat" value="<?php echo esc_attr( $data['breadcrumb_label_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-res-panel-box">
				<h4><span class="dashicons dashicons-info-outline"></span><span><?php esc_html_e( '2. Introduction Section (English)', 'devnahian-school-website' ); ?></span></h4>
				<div class="dnt-res-field">
					<label for="dnt_resource_intro_heading_en"><?php esc_html_e( 'Intro Heading (English)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_resource_intro_heading_en" name="dnt_resource_intro_heading_en" class="widefat" value="<?php echo esc_attr( $data['intro_heading_en'] ); ?>">
				</div>
				<div class="dnt-res-field">
					<label for="dnt_resource_intro_text_en"><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></label>
					<textarea id="dnt_resource_intro_text_en" name="dnt_resource_intro_text_en" rows="4" class="widefat"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea>
				</div>
			</div>

			<div class="dnt-res-panel-box">
				<h4><span class="dashicons dashicons-grid-view"></span><span><?php esc_html_e( '3. Features / Facilities Heading (English)', 'devnahian-school-website' ); ?></span></h4>
				<div class="dnt-res-field">
					<label for="dnt_resource_features_heading_en"><?php esc_html_e( 'Section Heading (English)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_resource_features_heading_en" name="dnt_resource_features_heading_en" class="widefat" value="<?php echo esc_attr( $data['features_heading_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-res-panel-box">
				<h4><span class="dashicons dashicons-yes-alt"></span><span><?php esc_html_e( '4. Rules Heading (English)', 'devnahian-school-website' ); ?></span></h4>
				<div class="dnt-res-field">
					<label for="dnt_resource_rules_heading_en"><?php esc_html_e( 'Rules Section Heading (English)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_resource_rules_heading_en" name="dnt_resource_rules_heading_en" class="widefat" value="<?php echo esc_attr( $data['rules_heading_en'] ); ?>">
				</div>
			</div>
		</div>

		<!-- REPEATER 1: FEATURES / ITEMS -->
		<div class="dnt-res-panel-box">
			<h4><span class="dashicons dashicons-screenoptions"></span><span><?php esc_html_e( 'সংগ্রহ / সুবিধা / যন্ত্রপাতি তালিকা (Items List)', 'devnahian-school-website' ); ?></span></h4>
			<div id="dnt-res-features-list">
				<?php foreach ( $data['features'] as $index => $feature ) : ?>
					<div class="dnt-res-repeater-card dnt-res-feature-item">
						<div class="dnt-res-repeater-header">
							<span class="dnt-res-repeater-num"><?php echo esc_html( sprintf( __( 'আইটেম #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
							<button type="button" class="button dnt-res-btn-danger dnt-res-btn-sm dnt-res-remove">
								<span class="dashicons dashicons-trash"></span>
								<span><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></span>
							</button>
						</div>
						<div class="dnt-res-repeater-grid">
							<div class="dnt-res-lang-col">
								<span class="dnt-res-lang-tag dnt-res-lang-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
								<div class="dnt-res-field">
									<label><?php esc_html_e( 'আইটেম শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
									<input type="text" name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][title_bn]" class="widefat" value="<?php echo esc_attr( $feature['title_bn'] ); ?>">
								</div>
								<div class="dnt-res-field">
									<label><?php esc_html_e( 'আইটেম বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
									<textarea name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][desc_bn]" rows="2" class="widefat"><?php echo esc_textarea( $feature['desc_bn'] ); ?></textarea>
								</div>
							</div>
							<div class="dnt-res-lang-col">
								<span class="dnt-res-lang-tag dnt-res-lang-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
								<div class="dnt-res-field">
									<label><?php esc_html_e( 'Item Title (English)', 'devnahian-school-website' ); ?></label>
									<input type="text" name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][title_en]" class="widefat" value="<?php echo esc_attr( $feature['title_en'] ); ?>">
								</div>
								<div class="dnt-res-field">
									<label><?php esc_html_e( 'Item Description (English)', 'devnahian-school-website' ); ?></label>
									<textarea name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][desc_en]" rows="2" class="widefat"><?php echo esc_textarea( $feature['desc_en'] ); ?></textarea>
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button dnt-res-btn-primary" id="dnt-res-add-feature">
				<span class="dashicons dashicons-plus-alt2"></span>
				<span><?php esc_html_e( 'নতুন আইটেম যুক্ত করুন', 'devnahian-school-website' ); ?></span>
			</button>
		</div>

		<!-- REPEATER 2: RULES LIST -->
		<div class="dnt-res-panel-box">
			<h4><span class="dashicons dashicons-editor-ul"></span><span><?php esc_html_e( 'নিয়মাবলী তালিকা (Rules List)', 'devnahian-school-website' ); ?></span></h4>
			<div id="dnt-res-rules-list">
				<?php foreach ( $data['rules'] as $index => $rule ) : ?>
					<div class="dnt-res-repeater-card dnt-res-rule-item">
						<div class="dnt-res-repeater-header">
							<span class="dnt-res-repeater-num"><?php echo esc_html( sprintf( __( 'নিয়ম #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
							<button type="button" class="button dnt-res-btn-danger dnt-res-btn-sm dnt-res-remove">
								<span class="dashicons dashicons-trash"></span>
								<span><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></span>
							</button>
						</div>
						<div class="dnt-res-repeater-grid">
							<div class="dnt-res-lang-col">
								<span class="dnt-res-lang-tag dnt-res-lang-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
								<div class="dnt-res-field">
									<label><?php esc_html_e( 'নিয়ম (বাংলা)', 'devnahian-school-website' ); ?></label>
									<input type="text" name="dnt_resource_rules[<?php echo esc_attr( $index ); ?>][bn]" class="widefat" value="<?php echo esc_attr( $rule['bn'] ); ?>">
								</div>
							</div>
							<div class="dnt-res-lang-col">
								<span class="dnt-res-lang-tag dnt-res-lang-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
								<div class="dnt-res-field">
									<label><?php esc_html_e( 'Rule (English)', 'devnahian-school-website' ); ?></label>
									<input type="text" name="dnt_resource_rules[<?php echo esc_attr( $index ); ?>][en]" class="widefat" value="<?php echo esc_attr( $rule['en'] ); ?>">
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button dnt-res-btn-primary" id="dnt-res-add-rule">
				<span class="dashicons dashicons-plus-alt2"></span>
				<span><?php esc_html_e( 'নতুন নিয়ম যুক্ত করুন', 'devnahian-school-website' ); ?></span>
			</button>
		</div>

	</div>
	<?php
}

add_action(
	'save_post_page',
	function ( $post_id ) {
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
		if ( ! devnahian_is_only_resource_template( $post_id ) ) {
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
);