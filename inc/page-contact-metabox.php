<?php
/**
 * Dedicated Bilingual Meta Box for Contact Page Template.
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_is_contact_template' ) ) {
	/**
	 * Check if the current page uses Contact template.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_contact_template( $post_id ) {
		if ( isset( $_POST['page_template'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$posted = strtolower( basename( sanitize_text_field( wp_unslash( $_POST['page_template'] ) ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			if ( 'template-contact.php' === $posted || 'contact.php' === $posted || false !== strpos( $posted, 'contact' ) ) {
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
			if ( 'template-contact.php' === $file || 'contact.php' === $file || false !== strpos( $file, 'contact' ) ) {
				return true;
			}
		}

		$meta_tpl = get_post_meta( $post_id, '_wp_page_template', true );
		if ( is_string( $meta_tpl ) && '' !== $meta_tpl && 'default' !== $meta_tpl ) {
			$file = strtolower( basename( $meta_tpl ) );
			if ( 'template-contact.php' === $file || 'contact.php' === $file || false !== strpos( $file, 'contact' ) ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'devnahian_get_contact_bilingual_val' ) ) {
	/**
	 * Pick value based on active locale (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_contact_bilingual_val( $bn_val, $en_val ) {
		$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
		if ( 0 === strpos( strtolower( (string) $locale ), 'en' ) && '' !== $en_val ) {
			return $en_val;
		}
		if ( '' !== $bn_val ) {
			return $bn_val;
		}
		return $en_val;
	}
}

if ( ! function_exists( 'devnahian_get_template_contact_meta' ) ) {
	/**
	 * Retrieve saved bilingual Contact template meta values without default/demo data.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, string>
	 */
	function devnahian_get_template_contact_meta( $post_id ) {
		$post_id = absint( $post_id );

		$keys = array(
			'banner_bg'             => 'url',
			'map_embed_url'         => 'url',
			'phone_raw'             => 'text',
			'email_address'         => 'email',
			'page_title_bn'         => 'text',
			'page_title_en'         => 'text',
			'breadcrumb_label_bn'   => 'text',
			'breadcrumb_label_en'   => 'text',
			'info_heading_bn'       => 'text',
			'info_heading_en'       => 'text',
			'address_title_bn'      => 'text',
			'address_title_en'      => 'text',
			'address_text_bn'       => 'textarea',
			'address_text_en'       => 'textarea',
			'phone_title_bn'        => 'text',
			'phone_title_en'        => 'text',
			'phone_label_bn'        => 'text',
			'phone_label_en'        => 'text',
			'phone_display_bn'      => 'text',
			'phone_display_en'      => 'text',
			'email_title_bn'        => 'text',
			'email_title_en'        => 'text',
			'hours_title_bn'        => 'text',
			'hours_title_en'        => 'text',
			'hours_text_bn'         => 'textarea',
			'hours_text_en'         => 'textarea',
			'form_heading_bn'       => 'text',
			'form_heading_en'       => 'text',
			'label_name_bn'         => 'text',
			'label_name_en'         => 'text',
			'ph_name_bn'            => 'text',
			'ph_name_en'            => 'text',
			'label_phone_bn'        => 'text',
			'label_phone_en'        => 'text',
			'ph_phone_bn'           => 'text',
			'ph_phone_en'           => 'text',
			'label_email_bn'        => 'text',
			'label_email_en'        => 'text',
			'ph_email_bn'           => 'text',
			'ph_email_en'           => 'text',
			'label_subject_bn'      => 'text',
			'label_subject_en'      => 'text',
			'ph_subject_bn'         => 'text',
			'ph_subject_en'         => 'text',
			'label_message_bn'      => 'text',
			'label_message_en'      => 'text',
			'ph_message_bn'         => 'text',
			'ph_message_en'         => 'text',
			'btn_reset_bn'          => 'text',
			'btn_reset_en'          => 'text',
			'btn_submit_bn'         => 'text',
			'btn_submit_en'         => 'text',
			'feedback_notice_bn'    => 'text',
			'feedback_notice_en'    => 'text',
			'map_heading_bn'        => 'text',
			'map_heading_en'        => 'text',
			'map_title_bn'          => 'text',
			'map_title_en'          => 'text',
		);

		$data = array();
		foreach ( $keys as $key => $type ) {
			if ( ! $post_id ) {
				$data[ $key ] = '';
				continue;
			}
			$raw = (string) get_post_meta( $post_id, '_dnt_contact_' . $key, true );
			if ( 'url' === $type ) {
				$data[ $key ] = esc_url_raw( $raw );
			} elseif ( 'email' === $type ) {
				$data[ $key ] = sanitize_email( $raw );
			} elseif ( 'textarea' === $type ) {
				$data[ $key ] = sanitize_textarea_field( $raw );
			} else {
				$data[ $key ] = sanitize_text_field( $raw );
			}
		}

		return $data;
	}
}

add_action(
	'add_meta_boxes',
	function ( $post_type, $post ) {
		if ( 'page' !== $post_type || ! isset( $post->ID ) ) {
			return;
		}
		if ( ! devnahian_is_contact_template( $post->ID ) ) {
			return;
		}

		add_meta_box(
			'template-contact-metabox',
			__( 'Contact Page Settings', 'devnahian-school-website' ),
			'devnahian_render_template_contact_metabox',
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
		if ( ! devnahian_is_contact_template( $post_id ) ) {
			return;
		}

		wp_enqueue_media();

		$admin_css = '
			#template-contact-metabox .inside { padding: 0; margin: 0; background: #f8fafc; }
			.dnt-cnt-mb-wrap { padding: 20px; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, sans-serif; }
			.dnt-cnt-header-bar { background: linear-gradient(135deg, #006a4e 0%, #047857 100%); color: #ffffff; padding: 16px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 6px rgba(0, 106, 78, 0.15); }
			.dnt-cnt-header-bar h3 { margin: 0; color: #ffffff; font-size: 16px; font-weight: 600; line-height: 1.3; }
			.dnt-cnt-header-bar span { font-size: 12px; background: rgba(255,255,255,0.18); padding: 4px 12px; border-radius: 20px; line-height: 1.4; }
			.dnt-cnt-panel-box { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 18px 20px; margin-bottom: 18px; box-shadow: 0 1px 2px rgba(0,0,0,0.03); }
			.dnt-cnt-panel-box h4 { margin: 0 0 14px 0; padding-bottom: 10px; border-bottom: 1px solid #f1f5f9; font-size: 14px; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 8px; line-height: 1.3; }
			.dnt-cnt-panel-box h4 .dashicons { color: #006a4e; font-size: 18px; width: 18px; height: 18px; line-height: 1; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; margin: 0; }
			.dnt-cnt-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
			.dnt-cnt-media-box { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; }
			.dnt-cnt-media-preview { width: 220px; height: 110px; border: 2px dashed #cbd5e1; border-radius: 8px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; overflow: hidden; color: #64748b; font-size: 12px; text-align: center; padding: 8px; box-sizing: border-box; }
			.dnt-cnt-media-preview img { width: 100%; height: 100%; object-fit: cover; display: block; border-radius: 6px; }
			.dnt-cnt-media-controls { flex: 1; min-width: 240px; }
			.dnt-cnt-media-btns { display: flex; align-items: center; gap: 10px; margin-top: 10px; flex-wrap: wrap; }
			.dnt-cnt-mb-wrap .button.dnt-cnt-btn-primary,
			.dnt-cnt-mb-wrap .button.dnt-cnt-btn-danger {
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
			.dnt-cnt-mb-wrap .button.dnt-cnt-btn-primary .dashicons,
			.dnt-cnt-mb-wrap .button.dnt-cnt-btn-danger .dashicons {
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
			.dnt-cnt-mb-wrap .button.dnt-cnt-btn-primary { background: #006a4e; border-color: #005a42; color: #ffffff; }
			.dnt-cnt-mb-wrap .button.dnt-cnt-btn-primary:hover,
			.dnt-cnt-mb-wrap .button.dnt-cnt-btn-primary:focus { background: #00543e; border-color: #004734; color: #ffffff; }
			.dnt-cnt-mb-wrap .button.dnt-cnt-btn-danger { color: #dc2626; border-color: #fecaca; background: #fef2f2; }
			.dnt-cnt-mb-wrap .button.dnt-cnt-btn-danger:hover,
			.dnt-cnt-mb-wrap .button.dnt-cnt-btn-danger:focus { background: #fee2e2; border-color: #fca5a5; color: #b91c1c; }
			.dnt-cnt-tabs { display: flex; gap: 6px; border-bottom: 2px solid #e2e8f0; margin-bottom: 18px; }
			.dnt-cnt-tab-btn { background: #e2e8f0; border: none; padding: 10px 20px; font-weight: 600; font-size: 13px; line-height: 1.2; cursor: pointer; border-radius: 8px 8px 0 0; color: #475569; transition: all 0.2s ease; display: inline-flex; align-items: center; justify-content: center; gap: 7px; }
			.dnt-cnt-tab-btn .dashicons { font-size: 16px; width: 16px; height: 16px; line-height: 1; display: inline-flex; align-items: center; justify-content: center; margin: 0; flex-shrink: 0; }
			.dnt-cnt-tab-btn:hover { background: #cbd5e1; color: #1e293b; }
			.dnt-cnt-tab-btn.active { background: #006a4e; color: #ffffff; }
			.dnt-cnt-tab-panel { display: none; }
			.dnt-cnt-tab-panel.active { display: block; }
			.dnt-cnt-field { margin-bottom: 14px; }
			.dnt-cnt-field:last-child { margin-bottom: 0; }
			.dnt-cnt-field label { display: block; font-weight: 600; margin-bottom: 6px; color: #334155; font-size: 13px; }
			.dnt-cnt-field input[type="text"], .dnt-cnt-field input[type="url"], .dnt-cnt-field input[type="email"], .dnt-cnt-field textarea { border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; font-size: 13px; transition: border-color 0.2s; }
			.dnt-cnt-field input:focus, .dnt-cnt-field textarea:focus { border-color: #006a4e; box-shadow: 0 0 0 1px #006a4e; outline: none; }
			@media (max-width: 782px) { .dnt-cnt-grid-2 { grid-template-columns: 1fr; } }
		';
		wp_add_inline_style( 'wp-admin', $admin_css );

		$media_title = esc_js( __( 'ব্যানার ব্যাকগ্রাউন্ড ছবি নির্বাচন করুন', 'devnahian-school-website' ) );
		$media_btn   = esc_js( __( 'ছবি ব্যবহার করুন', 'devnahian-school-website' ) );
		$no_img_text = esc_js( __( 'কোনো ছবি নির্বাচিত নেই', 'devnahian-school-website' ) );

		$admin_js = "
			jQuery(function($) {
				var mediaFrame;
				$('#dnt-cnt-upload-banner').on('click', function(e) {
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
						$('#dnt_contact_banner_bg').val(attachment.url);
						$('#dnt-cnt-banner-preview').html('<img src=\"' + attachment.url + '\" alt=\"Banner Preview\">');
						$('#dnt-cnt-remove-banner').css('display', 'inline-flex');
					});
					mediaFrame.open();
				});

				$('#dnt-cnt-remove-banner').on('click', function(e) {
					e.preventDefault();
					$('#dnt_contact_banner_bg').val('');
					$('#dnt-cnt-banner-preview').html('<span>" . $no_img_text . "</span>');
					$(this).hide();
				});

				$('.dnt-cnt-tab-btn').on('click', function() {
					var target = $(this).data('tab');
					$('.dnt-cnt-tab-btn').removeClass('active');
					$(this).addClass('active');
					$('.dnt-cnt-tab-panel').removeClass('active');
					$('#' + target).addClass('active');
				});
			});
		";
		wp_add_inline_script( 'jquery', $admin_js );
	}
);

/**
 * Render dedicated bilingual Contact template metabox.
 *
 * @param WP_Post $post Current post object.
 */
function devnahian_render_template_contact_metabox( $post ) {
	wp_nonce_field( 'devnahian_save_template_contact_meta_action', 'devnahian_template_contact_nonce' );
	$data = devnahian_get_template_contact_meta( $post->ID );
	?>
	<div class="dnt-cnt-mb-wrap">

		<div class="dnt-cnt-header-bar">
			<h3><?php esc_html_e( 'যোগাযোগ পেজ সেটিংস (Contact Page Settings)', 'devnahian-school-website' ); ?></h3>
			<span><?php esc_html_e( 'Bilingual: বাংলা & English', 'devnahian-school-website' ); ?></span>
		</div>

		<!-- COMMON SETTINGS (MEDIA, PHONE, EMAIL, MAP URL) -->
		<div class="dnt-cnt-panel-box">
			<h4><span class="dashicons dashicons-admin-generic"></span><span><?php esc_html_e( 'সাধারণ সেটিংস (Common Settings)', 'devnahian-school-website' ); ?></span></h4>

			<div class="dnt-cnt-field">
				<label><?php esc_html_e( 'ব্যানার ব্যাকগ্রাউন্ড ছবি (Banner Background Image)', 'devnahian-school-website' ); ?></label>
				<div class="dnt-cnt-media-box">
					<div class="dnt-cnt-media-preview" id="dnt-cnt-banner-preview">
						<?php if ( '' !== $data['banner_bg'] ) : ?>
							<img src="<?php echo esc_url( $data['banner_bg'] ); ?>" alt="<?php esc_attr_e( 'Banner Preview', 'devnahian-school-website' ); ?>">
						<?php else : ?>
							<span><?php esc_html_e( 'কোনো ছবি নির্বাচিত নেই', 'devnahian-school-website' ); ?></span>
						<?php endif; ?>
					</div>
					<div class="dnt-cnt-media-controls">
						<input type="url" id="dnt_contact_banner_bg" name="dnt_contact_banner_bg" class="widefat" value="<?php echo esc_url( $data['banner_bg'] ); ?>" readonly>
						<div class="dnt-cnt-media-btns">
							<button type="button" class="button dnt-cnt-btn-primary" id="dnt-cnt-upload-banner">
								<span class="dashicons dashicons-upload"></span>
								<span><?php esc_html_e( 'ছবি নির্বাচন / আপলোড করুন', 'devnahian-school-website' ); ?></span>
							</button>
							<button type="button" class="button dnt-cnt-btn-danger" id="dnt-cnt-remove-banner" style="<?php echo '' === $data['banner_bg'] ? 'display:none;' : ''; ?>">
								<span class="dashicons dashicons-trash"></span>
								<span><?php esc_html_e( 'ছবি সরান', 'devnahian-school-website' ); ?></span>
							</button>
						</div>
					</div>
				</div>
			</div>

			<div class="dnt-cnt-grid-2" style="margin-top: 16px;">
				<div class="dnt-cnt-field">
					<label for="dnt_contact_phone_raw"><?php esc_html_e( 'ডায়াল ফোন নম্বর (Tel Link Number, e.g. +8801755592295)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_contact_phone_raw" name="dnt_contact_phone_raw" class="widefat" value="<?php echo esc_attr( $data['phone_raw'] ); ?>">
				</div>
				<div class="dnt-cnt-field">
					<label for="dnt_contact_email_address"><?php esc_html_e( 'ইমেইল ঠিকানা (Email Address)', 'devnahian-school-website' ); ?></label>
					<input type="email" id="dnt_contact_email_address" name="dnt_contact_email_address" class="widefat" value="<?php echo esc_attr( $data['email_address'] ); ?>">
				</div>
			</div>

			<div class="dnt-cnt-field" style="margin-top: 14px;">
				<label for="dnt_contact_map_embed_url"><?php esc_html_e( 'Google Map Embed URL (iframe src)', 'devnahian-school-website' ); ?></label>
				<input type="url" id="dnt_contact_map_embed_url" name="dnt_contact_map_embed_url" class="widefat" value="<?php echo esc_url( $data['map_embed_url'] ); ?>">
			</div>
		</div>

		<!-- LANGUAGE TABS -->
		<div class="dnt-cnt-tabs">
			<button type="button" class="dnt-cnt-tab-btn active" data-tab="dnt-cnt-tab-bn">
				<span class="dashicons dashicons-translation"></span>
				<span><?php esc_html_e( 'বাংলা কন্টেন্ট (Primary)', 'devnahian-school-website' ); ?></span>
			</button>
			<button type="button" class="dnt-cnt-tab-btn" data-tab="dnt-cnt-tab-en">
				<span class="dashicons dashicons-admin-site-alt3"></span>
				<span><?php esc_html_e( 'English Content (Secondary)', 'devnahian-school-website' ); ?></span>
			</button>
		</div>

		<!-- TAB 1: BANGLA CONTENT -->
		<div id="dnt-cnt-tab-bn" class="dnt-cnt-tab-panel active">
			<div class="dnt-cnt-panel-box">
				<h4><span class="dashicons dashicons-flag"></span><span><?php esc_html_e( '১. ব্যানার ও ব্রেডক্রাম্ব (বাংলা)', 'devnahian-school-website' ); ?></span></h4>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_page_title_bn"><?php esc_html_e( 'ব্যানার শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_page_title_bn" name="dnt_contact_page_title_bn" class="widefat" value="<?php echo esc_attr( $data['page_title_bn'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_breadcrumb_label_bn"><?php esc_html_e( 'ব্রেডক্রাম্ব লেবেল (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_breadcrumb_label_bn" name="dnt_contact_breadcrumb_label_bn" class="widefat" value="<?php echo esc_attr( $data['breadcrumb_label_bn'] ); ?>">
					</div>
				</div>
			</div>

			<div class="dnt-cnt-panel-box">
				<h4><span class="dashicons dashicons-location"></span><span><?php esc_html_e( '২. যোগাযোগের তথ্য কার্ডসমূহ (বাংলা)', 'devnahian-school-website' ); ?></span></h4>
				<div class="dnt-cnt-field">
					<label for="dnt_contact_info_heading_bn"><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_contact_info_heading_bn" name="dnt_contact_info_heading_bn" class="widefat" value="<?php echo esc_attr( $data['info_heading_bn'] ); ?>">
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_address_title_bn"><?php esc_html_e( 'ঠিকানা কার্ড শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_address_title_bn" name="dnt_contact_address_title_bn" class="widefat" value="<?php echo esc_attr( $data['address_title_bn'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_email_title_bn"><?php esc_html_e( 'ইমেইল কার্ড শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_email_title_bn" name="dnt_contact_email_title_bn" class="widefat" value="<?php echo esc_attr( $data['email_title_bn'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-field">
					<label for="dnt_contact_address_text_bn"><?php esc_html_e( 'প্রতিষ্ঠানের ঠিকানা (বাংলা - নতুন লাইনে লিখতে পারেন)', 'devnahian-school-website' ); ?></label>
					<textarea id="dnt_contact_address_text_bn" name="dnt_contact_address_text_bn" rows="2" class="widefat"><?php echo esc_textarea( $data['address_text_bn'] ); ?></textarea>
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_phone_title_bn"><?php esc_html_e( 'ফোন কার্ড শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_phone_title_bn" name="dnt_contact_phone_title_bn" class="widefat" value="<?php echo esc_attr( $data['phone_title_bn'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_phone_label_bn"><?php esc_html_e( 'ফোন প্রিফিক্স লেবেল (বাংলা, যেমন: হটলাইন:)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_phone_label_bn" name="dnt_contact_phone_label_bn" class="widefat" value="<?php echo esc_attr( $data['phone_label_bn'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_phone_display_bn"><?php esc_html_e( 'প্রদর্শিত ফোন নম্বর (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_phone_display_bn" name="dnt_contact_phone_display_bn" class="widefat" value="<?php echo esc_attr( $data['phone_display_bn'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_hours_title_bn"><?php esc_html_e( 'অফিস সময়সূচি কার্ড শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_hours_title_bn" name="dnt_contact_hours_title_bn" class="widefat" value="<?php echo esc_attr( $data['hours_title_bn'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-field">
					<label for="dnt_contact_hours_text_bn"><?php esc_html_e( 'অফিস সময়সূচি বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
					<textarea id="dnt_contact_hours_text_bn" name="dnt_contact_hours_text_bn" rows="2" class="widefat"><?php echo esc_textarea( $data['hours_text_bn'] ); ?></textarea>
				</div>
			</div>

			<div class="dnt-cnt-panel-box">
				<h4><span class="dashicons dashicons-email-alt"></span><span><?php esc_html_e( '৩. যোগাযোগ ফর্ম লেবেল ও প্লেসহোল্ডার (বাংলা)', 'devnahian-school-website' ); ?></span></h4>
				<div class="dnt-cnt-field">
					<label for="dnt_contact_form_heading_bn"><?php esc_html_e( 'ফর্ম সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_contact_form_heading_bn" name="dnt_contact_form_heading_bn" class="widefat" value="<?php echo esc_attr( $data['form_heading_bn'] ); ?>">
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_label_name_bn"><?php esc_html_e( 'নাম ফিল্ড লেবেল (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_label_name_bn" name="dnt_contact_label_name_bn" class="widefat" value="<?php echo esc_attr( $data['label_name_bn'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_ph_name_bn"><?php esc_html_e( 'নাম প্লেসহোল্ডার (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_ph_name_bn" name="dnt_contact_ph_name_bn" class="widefat" value="<?php echo esc_attr( $data['ph_name_bn'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_label_phone_bn"><?php esc_html_e( 'মোবাইল ফিল্ড লেবেল (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_label_phone_bn" name="dnt_contact_label_phone_bn" class="widefat" value="<?php echo esc_attr( $data['label_phone_bn'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_ph_phone_bn"><?php esc_html_e( 'মোবাইল প্লেসহোল্ডার (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_ph_phone_bn" name="dnt_contact_ph_phone_bn" class="widefat" value="<?php echo esc_attr( $data['ph_phone_bn'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_label_email_bn"><?php esc_html_e( 'ইমেইল ফিল্ড লেবেল (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_label_email_bn" name="dnt_contact_label_email_bn" class="widefat" value="<?php echo esc_attr( $data['label_email_bn'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_ph_email_bn"><?php esc_html_e( 'ইমেইল প্লেসহোল্ডার (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_ph_email_bn" name="dnt_contact_ph_email_bn" class="widefat" value="<?php echo esc_attr( $data['ph_email_bn'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_label_subject_bn"><?php esc_html_e( 'বিষয় ফিল্ড লেবেল (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_label_subject_bn" name="dnt_contact_label_subject_bn" class="widefat" value="<?php echo esc_attr( $data['label_subject_bn'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_ph_subject_bn"><?php esc_html_e( 'বিষয় প্লেসহোল্ডার (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_ph_subject_bn" name="dnt_contact_ph_subject_bn" class="widefat" value="<?php echo esc_attr( $data['ph_subject_bn'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_label_message_bn"><?php esc_html_e( 'বার্তা ফিল্ড লেবেল (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_label_message_bn" name="dnt_contact_label_message_bn" class="widefat" value="<?php echo esc_attr( $data['label_message_bn'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_ph_message_bn"><?php esc_html_e( 'বার্তা প্লেসহোল্ডার (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_ph_message_bn" name="dnt_contact_ph_message_bn" class="widefat" value="<?php echo esc_attr( $data['ph_message_bn'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_btn_reset_bn"><?php esc_html_e( 'রিসেট বাটন টেক্সট (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_btn_reset_bn" name="dnt_contact_btn_reset_bn" class="widefat" value="<?php echo esc_attr( $data['btn_reset_bn'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_btn_submit_bn"><?php esc_html_e( 'সাবমিট বাটন টেক্সট (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_btn_submit_bn" name="dnt_contact_btn_submit_bn" class="widefat" value="<?php echo esc_attr( $data['btn_submit_bn'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-field">
					<label for="dnt_contact_feedback_notice_bn"><?php esc_html_e( 'ফর্ম ফিডব্যাক বার্তা (বাংলা)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_contact_feedback_notice_bn" name="dnt_contact_feedback_notice_bn" class="widefat" value="<?php echo esc_attr( $data['feedback_notice_bn'] ); ?>">
				</div>
			</div>

			<div class="dnt-cnt-panel-box">
				<h4><span class="dashicons dashicons-location-alt"></span><span><?php esc_html_e( '৪. ম্যাপ সেকশন (বাংলা)', 'devnahian-school-website' ); ?></span></h4>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_map_heading_bn"><?php esc_html_e( 'ম্যাপ সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_map_heading_bn" name="dnt_contact_map_heading_bn" class="widefat" value="<?php echo esc_attr( $data['map_heading_bn'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_map_title_bn"><?php esc_html_e( 'ম্যাপ Iframe Title (বাংলা)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_map_title_bn" name="dnt_contact_map_title_bn" class="widefat" value="<?php echo esc_attr( $data['map_title_bn'] ); ?>">
					</div>
				</div>
			</div>
		</div>

		<!-- TAB 2: ENGLISH CONTENT -->
		<div id="dnt-cnt-tab-en" class="dnt-cnt-tab-panel">
			<div class="dnt-cnt-panel-box">
				<h4><span class="dashicons dashicons-flag"></span><span><?php esc_html_e( '1. Banner & Breadcrumb (English)', 'devnahian-school-website' ); ?></span></h4>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_page_title_en"><?php esc_html_e( 'Banner Title (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_page_title_en" name="dnt_contact_page_title_en" class="widefat" value="<?php echo esc_attr( $data['page_title_en'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_breadcrumb_label_en"><?php esc_html_e( 'Breadcrumb Label (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_breadcrumb_label_en" name="dnt_contact_breadcrumb_label_en" class="widefat" value="<?php echo esc_attr( $data['breadcrumb_label_en'] ); ?>">
					</div>
				</div>
			</div>

			<div class="dnt-cnt-panel-box">
				<h4><span class="dashicons dashicons-location"></span><span><?php esc_html_e( '2. Contact Info Cards (English)', 'devnahian-school-website' ); ?></span></h4>
				<div class="dnt-cnt-field">
					<label for="dnt_contact_info_heading_en"><?php esc_html_e( 'Section Heading (English)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_contact_info_heading_en" name="dnt_contact_info_heading_en" class="widefat" value="<?php echo esc_attr( $data['info_heading_en'] ); ?>">
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_address_title_en"><?php esc_html_e( 'Address Card Title (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_address_title_en" name="dnt_contact_address_title_en" class="widefat" value="<?php echo esc_attr( $data['address_title_en'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_email_title_en"><?php esc_html_e( 'Email Card Title (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_email_title_en" name="dnt_contact_email_title_en" class="widefat" value="<?php echo esc_attr( $data['email_title_en'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-field">
					<label for="dnt_contact_address_text_en"><?php esc_html_e( 'Institution Address (English)', 'devnahian-school-website' ); ?></label>
					<textarea id="dnt_contact_address_text_en" name="dnt_contact_address_text_en" rows="2" class="widefat"><?php echo esc_textarea( $data['address_text_en'] ); ?></textarea>
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_phone_title_en"><?php esc_html_e( 'Phone Card Title (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_phone_title_en" name="dnt_contact_phone_title_en" class="widefat" value="<?php echo esc_attr( $data['phone_title_en'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_phone_label_en"><?php esc_html_e( 'Phone Prefix Label (English, e.g. Hotline:)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_phone_label_en" name="dnt_contact_phone_label_en" class="widefat" value="<?php echo esc_attr( $data['phone_label_en'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_phone_display_en"><?php esc_html_e( 'Displayed Phone Number (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_phone_display_en" name="dnt_contact_phone_display_en" class="widefat" value="<?php echo esc_attr( $data['phone_display_en'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_hours_title_en"><?php esc_html_e( 'Office Hours Card Title (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_hours_title_en" name="dnt_contact_hours_title_en" class="widefat" value="<?php echo esc_attr( $data['hours_title_en'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-field">
					<label for="dnt_contact_hours_text_en"><?php esc_html_e( 'Office Hours Details (English)', 'devnahian-school-website' ); ?></label>
					<textarea id="dnt_contact_hours_text_en" name="dnt_contact_hours_text_en" rows="2" class="widefat"><?php echo esc_textarea( $data['hours_text_en'] ); ?></textarea>
				</div>
			</div>

			<div class="dnt-cnt-panel-box">
				<h4><span class="dashicons dashicons-email-alt"></span><span><?php esc_html_e( '3. Contact Form Labels & Placeholders (English)', 'devnahian-school-website' ); ?></span></h4>
				<div class="dnt-cnt-field">
					<label for="dnt_contact_form_heading_en"><?php esc_html_e( 'Form Section Heading (English)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_contact_form_heading_en" name="dnt_contact_form_heading_en" class="widefat" value="<?php echo esc_attr( $data['form_heading_en'] ); ?>">
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_label_name_en"><?php esc_html_e( 'Name Field Label (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_label_name_en" name="dnt_contact_label_name_en" class="widefat" value="<?php echo esc_attr( $data['label_name_en'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_ph_name_en"><?php esc_html_e( 'Name Placeholder (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_ph_name_en" name="dnt_contact_ph_name_en" class="widefat" value="<?php echo esc_attr( $data['ph_name_en'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_label_phone_en"><?php esc_html_e( 'Phone Field Label (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_label_phone_en" name="dnt_contact_label_phone_en" class="widefat" value="<?php echo esc_attr( $data['label_phone_en'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_ph_phone_en"><?php esc_html_e( 'Phone Placeholder (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_ph_phone_en" name="dnt_contact_ph_phone_en" class="widefat" value="<?php echo esc_attr( $data['ph_phone_en'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_label_email_en"><?php esc_html_e( 'Email Field Label (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_label_email_en" name="dnt_contact_label_email_en" class="widefat" value="<?php echo esc_attr( $data['label_email_en'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_ph_email_en"><?php esc_html_e( 'Email Placeholder (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_ph_email_en" name="dnt_contact_ph_email_en" class="widefat" value="<?php echo esc_attr( $data['ph_email_en'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_label_subject_en"><?php esc_html_e( 'Subject Field Label (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_label_subject_en" name="dnt_contact_label_subject_en" class="widefat" value="<?php echo esc_attr( $data['label_subject_en'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_ph_subject_en"><?php esc_html_e( 'Subject Placeholder (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_ph_subject_en" name="dnt_contact_ph_subject_en" class="widefat" value="<?php echo esc_attr( $data['ph_subject_en'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_label_message_en"><?php esc_html_e( 'Message Field Label (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_label_message_en" name="dnt_contact_label_message_en" class="widefat" value="<?php echo esc_attr( $data['label_message_en'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_ph_message_en"><?php esc_html_e( 'Message Placeholder (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_ph_message_en" name="dnt_contact_ph_message_en" class="widefat" value="<?php echo esc_attr( $data['ph_message_en'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_btn_reset_en"><?php esc_html_e( 'Reset Button Label (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_btn_reset_en" name="dnt_contact_btn_reset_en" class="widefat" value="<?php echo esc_attr( $data['btn_reset_en'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_btn_submit_en"><?php esc_html_e( 'Submit Button Label (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_btn_submit_en" name="dnt_contact_btn_submit_en" class="widefat" value="<?php echo esc_attr( $data['btn_submit_en'] ); ?>">
					</div>
				</div>
				<div class="dnt-cnt-field">
					<label for="dnt_contact_feedback_notice_en"><?php esc_html_e( 'Form Feedback Message (English)', 'devnahian-school-website' ); ?></label>
					<input type="text" id="dnt_contact_feedback_notice_en" name="dnt_contact_feedback_notice_en" class="widefat" value="<?php echo esc_attr( $data['feedback_notice_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-cnt-panel-box">
				<h4><span class="dashicons dashicons-location-alt"></span><span><?php esc_html_e( '4. Map Section (English)', 'devnahian-school-website' ); ?></span></h4>
				<div class="dnt-cnt-grid-2">
					<div class="dnt-cnt-field">
						<label for="dnt_contact_map_heading_en"><?php esc_html_e( 'Map Section Heading (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_map_heading_en" name="dnt_contact_map_heading_en" class="widefat" value="<?php echo esc_attr( $data['map_heading_en'] ); ?>">
					</div>
					<div class="dnt-cnt-field">
						<label for="dnt_contact_map_title_en"><?php esc_html_e( 'Map Iframe Title (English)', 'devnahian-school-website' ); ?></label>
						<input type="text" id="dnt_contact_map_title_en" name="dnt_contact_map_title_en" class="widefat" value="<?php echo esc_attr( $data['map_title_en'] ); ?>">
					</div>
				</div>
			</div>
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
		if ( ! isset( $_POST['devnahian_template_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_contact_nonce'] ) ), 'devnahian_save_template_contact_meta_action' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		if ( ! devnahian_is_contact_template( $post_id ) ) {
			return;
		}

		$fields = array(
			'banner_bg'           => 'url',
			'map_embed_url'       => 'url',
			'phone_raw'           => 'text',
			'email_address'       => 'email',
			'page_title_bn'       => 'text',
			'page_title_en'       => 'text',
			'breadcrumb_label_bn' => 'text',
			'breadcrumb_label_en' => 'text',
			'info_heading_bn'     => 'text',
			'info_heading_en'     => 'text',
			'address_title_bn'    => 'text',
			'address_title_en'    => 'text',
			'address_text_bn'     => 'textarea',
			'address_text_en'     => 'textarea',
			'phone_title_bn'      => 'text',
			'phone_title_en'      => 'text',
			'phone_label_bn'      => 'text',
			'phone_label_en'      => 'text',
			'phone_display_bn'    => 'text',
			'phone_display_en'    => 'text',
			'email_title_bn'      => 'text',
			'email_title_en'      => 'text',
			'hours_title_bn'      => 'text',
			'hours_title_en'      => 'text',
			'hours_text_bn'       => 'textarea',
			'hours_text_en'       => 'textarea',
			'form_heading_bn'     => 'text',
			'form_heading_en'     => 'text',
			'label_name_bn'       => 'text',
			'label_name_en'       => 'text',
			'ph_name_bn'          => 'text',
			'ph_name_en'          => 'text',
			'label_phone_bn'      => 'text',
			'label_phone_en'      => 'text',
			'ph_phone_bn'         => 'text',
			'ph_phone_en'         => 'text',
			'label_email_bn'      => 'text',
			'label_email_en'      => 'text',
			'ph_email_bn'         => 'text',
			'ph_email_en'         => 'text',
			'label_subject_bn'    => 'text',
			'label_subject_en'    => 'text',
			'ph_subject_bn'       => 'text',
			'ph_subject_en'       => 'text',
			'label_message_bn'    => 'text',
			'label_message_en'    => 'text',
			'ph_message_bn'       => 'text',
			'ph_message_en'       => 'text',
			'btn_reset_bn'        => 'text',
			'btn_reset_en'        => 'text',
			'btn_submit_bn'       => 'text',
			'btn_submit_en'       => 'text',
			'feedback_notice_bn'  => 'text',
			'feedback_notice_en'  => 'text',
			'map_heading_bn'      => 'text',
			'map_heading_en'      => 'text',
			'map_title_bn'        => 'text',
			'map_title_en'        => 'text',
		);

		foreach ( $fields as $key => $type ) {
			$post_key = 'dnt_contact_' . $key;
			if ( ! isset( $_POST[ $post_key ] ) ) {
				update_post_meta( $post_id, '_dnt_contact_' . $key, '' );
				continue;
			}
			$raw = wp_unslash( $_POST[ $post_key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			if ( 'url' === $type ) {
				$clean = esc_url_raw( (string) $raw );
			} elseif ( 'email' === $type ) {
				$clean = sanitize_email( (string) $raw );
			} elseif ( 'textarea' === $type ) {
				$clean = sanitize_textarea_field( (string) $raw );
			} else {
				$clean = sanitize_text_field( (string) $raw );
			}
			update_post_meta( $post_id, '_dnt_contact_' . $key, $clean );
		}
	}
);