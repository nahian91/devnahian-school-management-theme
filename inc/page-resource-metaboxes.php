<?php
/**
 * Bilingual Template Resource Metaboxes (with Feature Image Uploader, Font Awesome Icon Picker & Language Mode)
 * File: inc/page-resource-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_resource_mb_get_lang_mode' ) ) {
	/**
	 * Resolve active site language mode ('both', 'bn_only', or 'en_only').
	 *
	 * @return string
	 */
	function devnahian_resource_mb_get_lang_mode() {
		if ( function_exists( 'devnahian_get_language_mode' ) ) {
			$mode = sanitize_key( (string) devnahian_get_language_mode() );
			if ( in_array( $mode, array( 'both', 'bn_only', 'en_only' ), true ) ) {
				return $mode;
			}
		}
		$opt = sanitize_key( (string) get_option( 'devnahian_language_mode', 'both' ) );
		return in_array( $opt, array( 'both', 'bn_only', 'en_only' ), true ) ? $opt : 'both';
	}
}

if ( ! function_exists( 'devnahian_is_resource_template_assigned' ) ) {
	/**
	 * Check if Template Resource is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_resource_template_assigned( $post_id ) {
		$post_id = absint( $post_id );
		if ( ! $post_id ) {
			return false;
		}
		$template = get_page_template_slug( $post_id );
		if ( ! is_string( $template ) || '' === $template ) {
			return false;
		}
		$file = basename( $template );
		return in_array(
			$file,
			array(
				'template-resource.php',
				'resource.php',
			),
			true
		);
	}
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

if ( ! function_exists( 'devnahian_get_resource_fa_icons' ) ) {
	/**
	 * Curated Font Awesome 6 Free icons related to school labs, library, playground & facilities.
	 *
	 * @return array<string, string>
	 */
	function devnahian_get_resource_fa_icons() {
		return array(
			''                             => __( '-- আইকন নির্বাচন করুন (Select Icon) --', 'devnahian-school-website' ),
			'fa-solid fa-atom'             => __( 'Physics Lab / পদার্থবিজ্ঞান ল্যাব (Atom)', 'devnahian-school-website' ),
			'fa-solid fa-magnet'           => __( 'Physics / চুম্বক ও বলবিদ্যা (Magnet)', 'devnahian-school-website' ),
			'fa-solid fa-flask'            => __( 'Chemistry Lab / রসায়ন ল্যাব (Flask)', 'devnahian-school-website' ),
			'fa-solid fa-vial'             => __( 'Chemical Testing / কেমিক্যাল টেস্ট (Vial)', 'devnahian-school-website' ),
			'fa-solid fa-microscope'       => __( 'Biology Lab / জীববিজ্ঞান ল্যাব (Microscope)', 'devnahian-school-website' ),
			'fa-solid fa-dna'              => __( 'Botany & Zoology / উদ্ভিদ ও প্রাণিবিজ্ঞান (DNA)', 'devnahian-school-website' ),
			'fa-solid fa-desktop'          => __( 'Computer Lab / কম্পিউটার ল্যাব (Desktop)', 'devnahian-school-website' ),
			'fa-solid fa-laptop-code'      => __( 'ICT & Programming / আইসিটি ও কোডিং (Laptop Code)', 'devnahian-school-website' ),
			'fa-solid fa-wifi'             => __( 'High-Speed Internet / ওয়াই-ফাই নেটওয়ার্ক (Wi-Fi)', 'devnahian-school-website' ),
			'fa-solid fa-book-open'        => __( 'Library & Reading / লাইব্রেরি ও পাঠকক্ষ (Book Open)', 'devnahian-school-website' ),
			'fa-solid fa-book-bookmark'    => __( 'Reference Books / রেফারেন্স বই (Bookmark)', 'devnahian-school-website' ),
			'fa-solid fa-futbol'           => __( 'Playground & Sports / খেলার মাঠ ও ক্রীড়া (Football)', 'devnahian-school-website' ),
			'fa-solid fa-trophy'           => __( 'Annual Sports & Awards / বার্ষিক ক্রীড়া ও পুরস্কার (Trophy)', 'devnahian-school-website' ),
			'fa-solid fa-chalkboard-user'  => __( 'Smart Classroom / ডিজিটাল শ্রেণিকক্ষ (Smart Board)', 'devnahian-school-website' ),
			'fa-solid fa-microphone-lines' => __( 'Auditorium & Cultural / অডিটোরিয়াম ও সাংস্কৃতিক (Mic)', 'devnahian-school-website' ),
			'fa-solid fa-kit-medical'      => __( 'Medical & First Aid / প্রাথমিক চিকিৎসা কেন্দ্র (Medical)', 'devnahian-school-website' ),
			'fa-solid fa-bus'              => __( 'School Transport / পরিবহন সুবিধা (School Bus)', 'devnahian-school-website' ),
			'fa-solid fa-utensils'         => __( 'Hygienic Canteen / স্বাস্থ্যসম্মত ক্যান্টিন (Canteen)', 'devnahian-school-website' ),
			'fa-solid fa-mosque'           => __( 'Prayer Room / নামাজের স্থান (Prayer Room)', 'devnahian-school-website' ),
			'fa-solid fa-shield-halved'    => __( 'Campus Security & CCTV / নিরাপত্তা ও সিসিটিভি (Shield)', 'devnahian-school-website' ),
		);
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

		$allowed_icons  = array_keys( devnahian_get_resource_fa_icons() );
		$features_saved = get_post_meta( $post_id, '_dnt_resource_features', true );
		$features       = array();

		if ( is_array( $features_saved ) ) {
			foreach ( $features_saved as $item ) {
				if ( ! is_array( $item ) ) {
					continue;
				}
				$image_url = isset( $item['image_url'] ) ? esc_url_raw( (string) $item['image_url'] ) : '';
				$icon      = isset( $item['icon'] ) ? sanitize_text_field( (string) $item['icon'] ) : '';
				$icon      = in_array( $icon, $allowed_icons, true ) ? $icon : '';
				$title_bn  = isset( $item['title_bn'] ) ? sanitize_text_field( (string) $item['title_bn'] ) : '';
				$title_en  = isset( $item['title_en'] ) ? sanitize_text_field( (string) $item['title_en'] ) : '';
				$desc_bn   = isset( $item['desc_bn'] ) ? sanitize_textarea_field( (string) $item['desc_bn'] ) : '';
				$desc_en   = isset( $item['desc_en'] ) ? sanitize_textarea_field( (string) $item['desc_en'] ) : '';

				if ( '' !== $image_url || '' !== $icon || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$features[] = array(
						'image_url' => $image_url,
						'icon'      => $icon,
						'title_bn'  => $title_bn,
						'title_en'  => $title_en,
						'desc_bn'   => $desc_bn,
						'desc_en'   => $desc_en,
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

if ( ! function_exists( 'devnahian_add_template_resource_metabox' ) ) {
	/**
	 * Register meta box only when Template Resource is assigned to the page.
	 */
	function devnahian_add_template_resource_metabox() {
		$post_id = 0;
		if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_id = absint( wp_unslash( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		} elseif ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$post_id = absint( wp_unslash( $_POST['post_ID'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		if ( ! devnahian_is_resource_template_assigned( $post_id ) ) {
			return;
		}

		add_meta_box(
			'devnahian_template_resource_metabox',
			__( 'রিসোর্স ও ল্যাব সেটিংস — Template Resource (বাংলা / English)', 'devnahian-school-website' ),
			'devnahian_render_template_resource_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes_page', 'devnahian_add_template_resource_metabox' );
}

if ( ! function_exists( 'devnahian_enqueue_resource_admin_assets' ) ) {
	/**
	 * Enqueue WP Media & Font Awesome 6 Free only on Template Resource page edit screen.
	 *
	 * @param string $hook_suffix Current admin screen hook.
	 */
	function devnahian_enqueue_resource_admin_assets( $hook_suffix ) {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! devnahian_is_resource_template_assigned( $post_id ) ) {
			return;
		}

		if ( function_exists( 'wp_enqueue_media' ) ) {
			wp_enqueue_media();
		}
		wp_enqueue_style(
			'devnahian-fontawesome-admin',
			'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
			array(),
			'6.5.2'
		);
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_resource_admin_assets' );
}

if ( ! function_exists( 'devnahian_render_template_resource_metabox' ) ) {
	/**
	 * Render clean, easy-to-maintain bilingual Template Resource meta box respecting site language mode.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_resource_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_resource_meta_action', 'devnahian_template_resource_nonce' );
		$lang_mode = devnahian_resource_mb_get_lang_mode();
		$show_bn   = ( 'en_only' !== $lang_mode );
		$show_en   = ( 'bn_only' !== $lang_mode );
		$is_single = ! ( $show_bn && $show_en );
		$data      = devnahian_get_template_resource_meta( $post->ID );
		$icons     = devnahian_get_resource_fa_icons();
		$options   = '';
		foreach ( $icons as $class_val => $label_text ) {
			$options .= sprintf( '<option value="%s">%s</option>', esc_attr( $class_val ), esc_html( $label_text ) );
		}
		?>
		<style>
			.dnt-rm-wrap { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding: 6px 0; }
			.dnt-rm-note { background: #ecfdf5; border: 1px solid #a7f3d0; border-left: 4px solid #006a4e; color: #065f46; padding: 10px 14px; border-radius: 6px; font-size: 12.5px; margin-bottom: 16px; }
			.dnt-rm-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 18px; }
			.dnt-rm-box-title { margin: 0 0 14px 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; font-size: 14px; font-weight: 700; color: #0f172a; }
			.dnt-rm-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
			.dnt-rm-grid-2.is-single { grid-template-columns: 1fr; }
			.dnt-rm-lang-col { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; }
			.dnt-rm-pill { display: inline-block; font-size: 11px; font-weight: 700; padding: 2px 9px; border-radius: 999px; margin-bottom: 10px; }
			.dnt-rm-pill-bn { background: #dcfce7; color: #166534; }
			.dnt-rm-pill-en { background: #dbeafe; color: #1e40af; }
			.dnt-rm-field { margin-bottom: 10px; }
			.dnt-rm-field:last-child { margin-bottom: 0; }
			.dnt-rm-field label { display: block; font-weight: 600; font-size: 12px; color: #334155; margin-bottom: 4px; }
			.dnt-rm-field input[type="text"], .dnt-rm-field input[type="url"], .dnt-rm-field select, .dnt-rm-field textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 10px; font-size: 13px; background: #fff; box-sizing: border-box; }
			.dnt-rm-card { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px; margin-bottom: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.03); }
			.dnt-rm-card-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding-bottom: 10px; margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; flex-wrap: wrap; }
			.dnt-rm-item-badge { background: #006a4e; color: #fff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; }
			.dnt-rm-icon-picker { display: flex; align-items: center; gap: 10px; flex: 1; min-width: 260px; }
			.dnt-rm-icon-preview { width: 38px; height: 38px; border-radius: 8px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #006a4e; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
			.dnt-rm-img-row { display: flex; align-items: center; gap: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px; margin-bottom: 12px; flex-wrap: wrap; }
			.dnt-rm-img-thumb { width: 96px; height: 56px; border: 1px dashed #cbd5e1; border-radius: 6px; background: #fff; display: flex; align-items: center; justify-content: center; overflow: hidden; font-size: 11px; color: #64748b; }
			.dnt-rm-img-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
			.dnt-rm-btn-add { background: #006a4e !important; border-color: #005a42 !important; color: #fff !important; font-weight: 600 !important; border-radius: 6px !important; padding: 4px 14px !important; }
			.dnt-rm-btn-del { color: #dc2626 !important; border-color: #fecaca !important; background: #fef2f2 !important; border-radius: 6px !important; }
			@media screen and (max-width: 782px) { .dnt-rm-grid-2 { grid-template-columns: 1fr; } }
		</style>

		<div class="dnt-rm-wrap">
			<div class="dnt-rm-note">
				<?php esc_html_e( 'নোট: এই পেইজের ব্রেডক্রাম্ব ব্যানার ছবি ও শিরোনাম Appearance → School Settings → পেইজেস (Pages) থেকে স্বয়ংক্রিয়ভাবে লোড হবে। প্রতিটি আইটেমের ফিচার ইমেজ অপশনাল।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. INTRO SECTION -->
			<div class="dnt-rm-box">
				<h4 class="dnt-rm-box-title"><?php esc_html_e( '১. পরিচিতি সেকশন (Introduction)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-rm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-rm-lang-col">
							<?php if ( $show_en ) : ?>
								<span class="dnt-rm-pill dnt-rm-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-rm-field">
								<label><?php esc_html_e( 'পরিচিতি শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_resource_intro_heading_bn" value="<?php echo esc_attr( $data['intro_heading_bn'] ); ?>">
							</div>
							<div class="dnt-rm-field">
								<label><?php esc_html_e( 'পরিচিতি বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_resource_intro_text_bn" rows="3"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_resource_intro_heading_bn" value="<?php echo esc_attr( $data['intro_heading_bn'] ); ?>">
						<input type="hidden" name="dnt_resource_intro_text_bn" value="<?php echo esc_attr( $data['intro_text_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-rm-lang-col">
							<?php if ( $show_bn ) : ?>
								<span class="dnt-rm-pill dnt-rm-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-rm-field">
								<label><?php esc_html_e( 'Intro Heading (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_resource_intro_heading_en" value="<?php echo esc_attr( $data['intro_heading_en'] ); ?>">
							</div>
							<div class="dnt-rm-field">
								<label><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_resource_intro_text_en" rows="3"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_resource_intro_heading_en" value="<?php echo esc_attr( $data['intro_heading_en'] ); ?>">
						<input type="hidden" name="dnt_resource_intro_text_en" value="<?php echo esc_attr( $data['intro_text_en'] ); ?>">
					<?php endif; ?>
				</div>
			</div>

			<!-- 2. FEATURES / LABS CARDS WITH OPTIONAL FEATURE IMAGE & FONT AWESOME DROPDOWN -->
			<div class="dnt-rm-box">
				<h4 class="dnt-rm-box-title"><?php esc_html_e( '২. সুবিধাসমূহ / ল্যাব আইটেম (Feature Image + Icon)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-rm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom: 14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-rm-field">
							<label><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_resource_features_heading_bn" value="<?php echo esc_attr( $data['features_heading_bn'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_resource_features_heading_bn" value="<?php echo esc_attr( $data['features_heading_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-rm-field">
							<label><?php esc_html_e( 'Section Heading (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_resource_features_heading_en" value="<?php echo esc_attr( $data['features_heading_en'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_resource_features_heading_en" value="<?php echo esc_attr( $data['features_heading_en'] ); ?>">
					<?php endif; ?>
				</div>

				<div id="dnt-res-features-list">
					<?php foreach ( $data['features'] as $index => $feature ) : ?>
						<?php $img_val = isset( $feature['image_url'] ) ? $feature['image_url'] : ''; ?>
						<div class="dnt-rm-card dnt-res-item">
							<div class="dnt-rm-card-top">
								<span class="dnt-rm-item-badge"><?php echo esc_html( sprintf( __( 'আইটেম #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
								<div class="dnt-rm-icon-picker">
									<span class="dnt-rm-icon-preview">
										<i class="<?php echo esc_attr( '' !== $feature['icon'] ? $feature['icon'] : 'fa-solid fa-flask' ); ?>"></i>
									</span>
									<div class="dnt-rm-field" style="flex:1;margin:0;">
										<label><?php esc_html_e( 'আইকন নির্বাচন করুন (Font Awesome)', 'devnahian-school-website' ); ?></label>
										<select name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][icon]" class="dnt-rm-icon-select">
											<?php foreach ( $icons as $class_val => $label_text ) : ?>
												<option value="<?php echo esc_attr( $class_val ); ?>" <?php selected( $feature['icon'], $class_val ); ?>>
													<?php echo esc_html( $label_text ); ?>
												</option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
								<button type="button" class="button dnt-rm-btn-del dnt-res-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>

							<div class="dnt-rm-img-row">
								<div class="dnt-rm-img-thumb">
									<?php if ( '' !== $img_val ) : ?>
										<img src="<?php echo esc_url( $img_val ); ?>" alt="">
									<?php else : ?>
										<span><?php esc_html_e( 'ছবি নেই', 'devnahian-school-website' ); ?></span>
									<?php endif; ?>
								</div>
								<div style="flex:1;min-width:220px;">
									<div class="dnt-rm-field" style="margin-bottom:6px;">
										<label><?php esc_html_e( 'ফিচার ইমেজ (ঐচ্ছিক — অ্যাড করলে কার্ডের একদম শুরুতে দেখাবে)', 'devnahian-school-website' ); ?></label>
										<input type="url" class="dnt-rm-img-input" name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][image_url]" value="<?php echo esc_url( $img_val ); ?>" readonly>
									</div>
									<div style="display:flex;gap:8px;flex-wrap:wrap;">
										<button type="button" class="button dnt-rm-upload-img"><?php esc_html_e( 'ছবি নির্বাচন / আপলোড', 'devnahian-school-website' ); ?></button>
										<button type="button" class="button dnt-rm-btn-del dnt-rm-clear-img" style="<?php echo '' === $img_val ? 'display:none;' : ''; ?>"><?php esc_html_e( 'ছবি সরান', 'devnahian-school-website' ); ?></button>
									</div>
								</div>
							</div>

							<div class="dnt-rm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-rm-lang-col">
										<?php if ( $show_en ) : ?>
											<span class="dnt-rm-pill dnt-rm-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
										<?php endif; ?>
										<div class="dnt-rm-field">
											<label><?php esc_html_e( 'আইটেম শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $feature['title_bn'] ); ?>">
										</div>
										<div class="dnt-rm-field">
											<label><?php esc_html_e( 'আইটেম বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
											<textarea name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $feature['desc_bn'] ); ?></textarea>
										</div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $feature['title_bn'] ); ?>">
									<input type="hidden" name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][desc_bn]" value="<?php echo esc_attr( $feature['desc_bn'] ); ?>">
								<?php endif; ?>

								<?php if ( $show_en ) : ?>
									<div class="dnt-rm-lang-col">
										<?php if ( $show_bn ) : ?>
											<span class="dnt-rm-pill dnt-rm-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
										<?php endif; ?>
										<div class="dnt-rm-field">
											<label><?php esc_html_e( 'Item Title (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $feature['title_en'] ); ?>">
										</div>
										<div class="dnt-rm-field">
											<label><?php esc_html_e( 'Item Description (English)', 'devnahian-school-website' ); ?></label>
											<textarea name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $feature['desc_en'] ); ?></textarea>
										</div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $feature['title_en'] ); ?>">
									<input type="hidden" name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][desc_en]" value="<?php echo esc_attr( $feature['desc_en'] ); ?>">
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-rm-btn-add" id="dnt-res-add-feature"><?php esc_html_e( '+ নতুন আইটেম যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 3. RULES LIST -->
			<div class="dnt-rm-box" style="margin-bottom:0;">
				<h4 class="dnt-rm-box-title"><?php esc_html_e( '৩. নিয়মাবলী ও নির্দেশনা (Rules & Guidelines)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-rm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom: 14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-rm-field">
							<label><?php esc_html_e( 'নিয়মাবলী শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_resource_rules_heading_bn" value="<?php echo esc_attr( $data['rules_heading_bn'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_resource_rules_heading_bn" value="<?php echo esc_attr( $data['rules_heading_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-rm-field">
							<label><?php esc_html_e( 'Rules Heading (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_resource_rules_heading_en" value="<?php echo esc_attr( $data['rules_heading_en'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_resource_rules_heading_en" value="<?php echo esc_attr( $data['rules_heading_en'] ); ?>">
					<?php endif; ?>
				</div>

				<div id="dnt-res-rules-list">
					<?php foreach ( $data['rules'] as $index => $rule ) : ?>
						<div class="dnt-rm-card dnt-res-item">
							<div class="dnt-rm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-rm-field">
										<label><?php esc_html_e( 'নিয়ম (বাংলা)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_resource_rules[<?php echo esc_attr( $index ); ?>][bn]" value="<?php echo esc_attr( $rule['bn'] ); ?>">
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_resource_rules[<?php echo esc_attr( $index ); ?>][bn]" value="<?php echo esc_attr( $rule['bn'] ); ?>">
								<?php endif; ?>

								<?php if ( $show_en ) : ?>
									<div class="dnt-rm-field">
										<label><?php esc_html_e( 'Rule (English)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_resource_rules[<?php echo esc_attr( $index ); ?>][en]" value="<?php echo esc_attr( $rule['en'] ); ?>">
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_resource_rules[<?php echo esc_attr( $index ); ?>][en]" value="<?php echo esc_attr( $rule['en'] ); ?>">
								<?php endif; ?>
							</div>
							<div style="margin-top:8px;text-align:right;">
								<button type="button" class="button dnt-rm-btn-del dnt-res-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-rm-btn-add" id="dnt-res-add-rule"><?php esc_html_e( '+ নতুন নিয়ম যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>
		</div>

		<script>
		jQuery(function($) {
			var iconOptionsHtml = <?php echo wp_json_encode( $options ); ?>;
			var langMode = <?php echo wp_json_encode( $lang_mode ); ?>;
			var showBn = (langMode !== 'en_only');
			var showEn = (langMode !== 'bn_only');
			var featureIdx = $('#dnt-res-features-list .dnt-res-item').length;
			var ruleIdx = $('#dnt-res-rules-list .dnt-res-item').length;

			function buildFeatureCols(i) {
				var html = '<div class="dnt-rm-grid-2' + (!(showBn && showEn) ? ' is-single' : '') + '">';
				if (showBn) {
					html += '<div class="dnt-rm-lang-col">' +
						(showEn ? '<span class="dnt-rm-pill dnt-rm-pill-bn">বাংলা (Primary)</span>' : '') +
						'<div class="dnt-rm-field"><label>আইটেম শিরোনাম (বাংলা)</label><input type="text" name="dnt_resource_features[' + i + '][title_bn]"></div>' +
						'<div class="dnt-rm-field"><label>আইটেম বিবরণ (বাংলা)</label><textarea name="dnt_resource_features[' + i + '][desc_bn]" rows="2"></textarea></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="dnt_resource_features[' + i + '][title_bn]" value="">' +
						'<input type="hidden" name="dnt_resource_features[' + i + '][desc_bn]" value="">';
				}
				if (showEn) {
					html += '<div class="dnt-rm-lang-col">' +
						(showBn ? '<span class="dnt-rm-pill dnt-rm-pill-en">English (Secondary)</span>' : '') +
						'<div class="dnt-rm-field"><label>Item Title (English)</label><input type="text" name="dnt_resource_features[' + i + '][title_en]"></div>' +
						'<div class="dnt-rm-field"><label>Item Description (English)</label><textarea name="dnt_resource_features[' + i + '][desc_en]" rows="2"></textarea></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="dnt_resource_features[' + i + '][title_en]" value="">' +
						'<input type="hidden" name="dnt_resource_features[' + i + '][desc_en]" value="">';
				}
				html += '</div>';
				return html;
			}

			function buildRuleCols(i) {
				var html = '<div class="dnt-rm-grid-2' + (!(showBn && showEn) ? ' is-single' : '') + '">';
				if (showBn) {
					html += '<div class="dnt-rm-field"><label>নিয়ম (বাংলা)</label><input type="text" name="dnt_resource_rules[' + i + '][bn]"></div>';
				} else {
					html += '<input type="hidden" name="dnt_resource_rules[' + i + '][bn]" value="">';
				}
				if (showEn) {
					html += '<div class="dnt-rm-field"><label>Rule (English)</label><input type="text" name="dnt_resource_rules[' + i + '][en]"></div>';
				} else {
					html += '<input type="hidden" name="dnt_resource_rules[' + i + '][en]" value="">';
				}
				html += '</div>';
				return html;
			}

			$(document).on('change', '.dnt-rm-icon-select', function() {
				var cls = $(this).val() || 'fa-solid fa-flask';
				$(this).closest('.dnt-rm-icon-picker').find('.dnt-rm-icon-preview i').attr('class', cls);
			});

			$(document).on('click', '.dnt-rm-upload-img', function(e) {
				e.preventDefault();
				if (typeof wp === 'undefined' || !wp.media) {
					return;
				}
				var row = $(this).closest('.dnt-rm-img-row');
				var input = row.find('.dnt-rm-img-input');
				var thumb = row.find('.dnt-rm-img-thumb');
				var clearBtn = row.find('.dnt-rm-clear-img');
				var frame = wp.media({
					title: '<?php echo esc_js( __( 'ফিচার ইমেজ নির্বাচন করুন', 'devnahian-school-website' ) ); ?>',
					button: { text: '<?php echo esc_js( __( 'ছবি ব্যবহার করুন', 'devnahian-school-website' ) ); ?>' },
					library: { type: 'image' },
					multiple: false
				});
				frame.on('select', function() {
					var att = frame.state().get('selection').first().toJSON();
					if (att && att.url) {
						input.val(att.url);
						thumb.html('<img src="' + att.url + '" alt="">');
						clearBtn.show();
					}
				});
				frame.open();
			});

			$(document).on('click', '.dnt-rm-clear-img', function(e) {
				e.preventDefault();
				var row = $(this).closest('.dnt-rm-img-row');
				row.find('.dnt-rm-img-input').val('');
				row.find('.dnt-rm-img-thumb').html('<span><?php echo esc_js( __( 'ছবি নেই', 'devnahian-school-website' ) ); ?></span>');
				$(this).hide();
			});

			$('#dnt-res-add-feature').on('click', function() {
				var i = featureIdx++;
				var num = $('#dnt-res-features-list .dnt-res-item').length + 1;
				$('#dnt-res-features-list').append(
					'<div class="dnt-rm-card dnt-res-item">' +
						'<div class="dnt-rm-card-top">' +
							'<span class="dnt-rm-item-badge">আইটেম #' + num + '</span>' +
							'<div class="dnt-rm-icon-picker">' +
								'<span class="dnt-rm-icon-preview"><i class="fa-solid fa-flask"></i></span>' +
								'<div class="dnt-rm-field" style="flex:1;margin:0;">' +
									'<label>আইকন নির্বাচন করুন (Font Awesome)</label>' +
									'<select name="dnt_resource_features[' + i + '][icon]" class="dnt-rm-icon-select">' + iconOptionsHtml + '</select>' +
								'</div>' +
							'</div>' +
							'<button type="button" class="button dnt-rm-btn-del dnt-res-remove">মুছুন</button>' +
						'</div>' +
						'<div class="dnt-rm-img-row">' +
							'<div class="dnt-rm-img-thumb"><span>ছবি নেই</span></div>' +
							'<div style="flex:1;min-width:220px;">' +
								'<div class="dnt-rm-field" style="margin-bottom:6px;">' +
									'<label>ফিচার ইমেজ (ঐচ্ছিক — অ্যাড করলে কার্ডের একদম শুরুতে দেখাবে)</label>' +
									'<input type="url" class="dnt-rm-img-input" name="dnt_resource_features[' + i + '][image_url]" value="" readonly>' +
								'</div>' +
								'<div style="display:flex;gap:8px;flex-wrap:wrap;">' +
									'<button type="button" class="button dnt-rm-upload-img">ছবি নির্বাচন / আপলোড</button>' +
									'<button type="button" class="button dnt-rm-btn-del dnt-rm-clear-img" style="display:none;">ছবি সরান</button>' +
								'</div>' +
							'</div>' +
						'</div>' +
						buildFeatureCols(i) +
					'</div>'
				);
			});

			$('#dnt-res-add-rule').on('click', function() {
				var i = ruleIdx++;
				$('#dnt-res-rules-list').append(
					'<div class="dnt-rm-card dnt-res-item">' +
						buildRuleCols(i) +
						'<div style="margin-top:8px;text-align:right;"><button type="button" class="button dnt-rm-btn-del dnt-res-remove">মুছুন</button></div>' +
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
	 * Save bilingual Template Resource meta box fields only when Template Resource is assigned.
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
		if ( ! devnahian_is_resource_template_assigned( $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, '_dnt_resource_intro_heading_bn', isset( $_POST['dnt_resource_intro_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_resource_intro_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_intro_heading_en', isset( $_POST['dnt_resource_intro_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_resource_intro_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_intro_text_bn', isset( $_POST['dnt_resource_intro_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_resource_intro_text_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_intro_text_en', isset( $_POST['dnt_resource_intro_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_resource_intro_text_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_features_heading_bn', isset( $_POST['dnt_resource_features_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_resource_features_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_features_heading_en', isset( $_POST['dnt_resource_features_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_resource_features_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_rules_heading_bn', isset( $_POST['dnt_resource_rules_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_resource_rules_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_resource_rules_heading_en', isset( $_POST['dnt_resource_rules_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_resource_rules_heading_en'] ) ) : '' );

		$allowed_icons  = array_keys( devnahian_get_resource_fa_icons() );
		$clean_features = array();
		if ( isset( $_POST['dnt_resource_features'] ) && is_array( $_POST['dnt_resource_features'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_resource_features'] ) as $item ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $item ) ) {
					continue;
				}
				$image_url = isset( $item['image_url'] ) ? esc_url_raw( (string) $item['image_url'] ) : '';
				$icon      = isset( $item['icon'] ) ? sanitize_text_field( (string) $item['icon'] ) : '';
				$icon      = in_array( $icon, $allowed_icons, true ) ? $icon : '';
				$title_bn  = isset( $item['title_bn'] ) ? sanitize_text_field( (string) $item['title_bn'] ) : '';
				$title_en  = isset( $item['title_en'] ) ? sanitize_text_field( (string) $item['title_en'] ) : '';
				$desc_bn   = isset( $item['desc_bn'] ) ? sanitize_textarea_field( (string) $item['desc_bn'] ) : '';
				$desc_en   = isset( $item['desc_en'] ) ? sanitize_textarea_field( (string) $item['desc_en'] ) : '';

				if ( '' !== $image_url || '' !== $icon || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_features[] = array(
						'image_url' => $image_url,
						'icon'      => $icon,
						'title_bn'  => $title_bn,
						'title_en'  => $title_en,
						'desc_bn'   => $desc_bn,
						'desc_en'   => $desc_en,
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