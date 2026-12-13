<?php
/**
 * Bilingual Home Template Metaboxes (Hero, About & Features, Speeches, Stats & Facilities)
 * File: inc/page-home-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_home_mb_get_lang_mode' ) ) {
	/**
	 * Resolve active site language mode ('both', 'bn_only', or 'en_only').
	 *
	 * @return string
	 */
	function devnahian_home_mb_get_lang_mode() {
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

if ( ! function_exists( 'devnahian_is_home_template_assigned' ) ) {
	/**
	 * Check if Home template is assigned to the given page ID or set as front page.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_home_template_assigned( $post_id ) {
		$post_id = absint( $post_id );
		if ( ! $post_id ) {
			return false;
		}
		if ( (int) get_option( 'page_on_front' ) === $post_id ) {
			return true;
		}
		$template = get_page_template_slug( $post_id );
		if ( ! is_string( $template ) || '' === $template ) {
			return false;
		}
		$file = basename( $template );
		return in_array(
			$file,
			array(
				'template-home.php',
				'home.php',
				'front-page.php',
			),
			true
		);
	}
}

if ( ! function_exists( 'devnahian_get_home_bilingual_val' ) ) {
	/**
	 * Pick value based on current active language (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_home_bilingual_val( $bn_val, $en_val ) {
		if ( function_exists( 'devnahian_t' ) ) {
			return devnahian_t( $bn_val, $en_val );
		}
		$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
		if ( 0 === strpos( strtolower( (string) $locale ), 'en' ) && '' !== $en_val ) {
			return $en_val;
		}
		return '' !== $bn_val ? $bn_val : $en_val;
	}
}

if ( ! function_exists( 'devnahian_get_template_home_meta' ) ) {
	/**
	 * Retrieve saved bilingual Home template meta values.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_home_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'hero_badge_bn'    => '',
			'hero_badge_en'    => '',
			'hero_title_bn'    => '',
			'hero_title_en'    => '',
			'hero_desc_bn'     => '',
			'hero_desc_en'     => '',
			'hero_bg_url'      => '',
			'about_title_bn'   => '',
			'about_title_en'   => '',
			'about_p1_bn'      => '',
			'about_p1_en'      => '',
			'about_p2_bn'      => '',
			'about_p2_en'      => '',
			'features'         => array(),
			'speeches'         => array(),
			'stat_rooms_bn'    => '',
			'stat_rooms_en'    => '',
			'stat_pass_bn'     => '',
			'stat_pass_en'     => '',
			'fac_heading_bn'   => '',
			'fac_heading_en'   => '',
			'fac_subtitle_bn'  => '',
			'fac_subtitle_en'  => '',
			'facilities'       => array(),
		);

		if ( ! $post_id ) {
			return $empty;
		}

		$features_saved = get_post_meta( $post_id, '_dnt_home_features', true );
		$features       = array();
		if ( is_array( $features_saved ) ) {
			foreach ( $features_saved as $f ) {
				if ( ! is_array( $f ) ) {
					continue;
				}
				$t_bn = isset( $f['title_bn'] ) ? sanitize_text_field( (string) $f['title_bn'] ) : '';
				$t_en = isset( $f['title_en'] ) ? sanitize_text_field( (string) $f['title_en'] ) : '';
				$d_bn = isset( $f['desc_bn'] ) ? sanitize_text_field( (string) $f['desc_bn'] ) : '';
				$d_en = isset( $f['desc_en'] ) ? sanitize_text_field( (string) $f['desc_en'] ) : '';
				if ( '' !== $t_bn || '' !== $t_en || '' !== $d_bn || '' !== $d_en ) {
					$features[] = array(
						'title_bn' => $t_bn,
						'title_en' => $t_en,
						'desc_bn'  => $d_bn,
						'desc_en'  => $d_en,
					);
				}
			}
		}

		$speeches_saved = get_post_meta( $post_id, '_dnt_home_speeches', true );
		$speeches       = array();
		if ( is_array( $speeches_saved ) ) {
			foreach ( $speeches_saved as $sp ) {
				if ( ! is_array( $sp ) ) {
					continue;
				}
				$speeches[] = array(
					'heading_bn' => isset( $sp['heading_bn'] ) ? sanitize_text_field( (string) $sp['heading_bn'] ) : '',
					'heading_en' => isset( $sp['heading_en'] ) ? sanitize_text_field( (string) $sp['heading_en'] ) : '',
					'name_bn'    => isset( $sp['name_bn'] ) ? sanitize_text_field( (string) $sp['name_bn'] ) : '',
					'name_en'    => isset( $sp['name_en'] ) ? sanitize_text_field( (string) $sp['name_en'] ) : '',
					'role_bn'    => isset( $sp['role_bn'] ) ? sanitize_text_field( (string) $sp['role_bn'] ) : '',
					'role_en'    => isset( $sp['role_en'] ) ? sanitize_text_field( (string) $sp['role_en'] ) : '',
					'quote_bn'   => isset( $sp['quote_bn'] ) ? sanitize_textarea_field( (string) $sp['quote_bn'] ) : '',
					'quote_en'   => isset( $sp['quote_en'] ) ? sanitize_textarea_field( (string) $sp['quote_en'] ) : '',
					'photo_url'  => isset( $sp['photo_url'] ) ? esc_url_raw( (string) $sp['photo_url'] ) : '',
					'link_url'   => isset( $sp['link_url'] ) ? esc_url_raw( (string) $sp['link_url'] ) : '',
				);
			}
		}

		$fac_saved  = get_post_meta( $post_id, '_dnt_home_facilities', true );
		$facilities = array();
		if ( is_array( $fac_saved ) ) {
			foreach ( $fac_saved as $item ) {
				if ( ! is_array( $item ) ) {
					continue;
				}
				$t_bn = isset( $item['title_bn'] ) ? sanitize_text_field( (string) $item['title_bn'] ) : '';
				$t_en = isset( $item['title_en'] ) ? sanitize_text_field( (string) $item['title_en'] ) : '';
				$d_bn = isset( $item['desc_bn'] ) ? sanitize_textarea_field( (string) $item['desc_bn'] ) : '';
				$d_en = isset( $item['desc_en'] ) ? sanitize_textarea_field( (string) $item['desc_en'] ) : '';
				$url  = isset( $item['url'] ) ? esc_url_raw( (string) $item['url'] ) : '';
				if ( '' !== $t_bn || '' !== $t_en || '' !== $d_bn || '' !== $d_en ) {
					$facilities[] = array(
						'title_bn' => $t_bn,
						'title_en' => $t_en,
						'desc_bn'  => $d_bn,
						'desc_en'  => $d_en,
						'url'      => $url,
					);
				}
			}
		}

		return array(
			'hero_badge_bn'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_home_hero_badge_bn', true ) ),
			'hero_badge_en'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_home_hero_badge_en', true ) ),
			'hero_title_bn'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_home_hero_title_bn', true ) ),
			'hero_title_en'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_home_hero_title_en', true ) ),
			'hero_desc_bn'    => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_home_hero_desc_bn', true ) ),
			'hero_desc_en'    => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_home_hero_desc_en', true ) ),
			'hero_bg_url'     => esc_url_raw( (string) get_post_meta( $post_id, '_dnt_home_hero_bg_url', true ) ),
			'about_title_bn'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_home_about_title_bn', true ) ),
			'about_title_en'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_home_about_title_en', true ) ),
			'about_p1_bn'     => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_home_about_p1_bn', true ) ),
			'about_p1_en'     => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_home_about_p1_en', true ) ),
			'about_p2_bn'     => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_home_about_p2_bn', true ) ),
			'about_p2_en'     => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_home_about_p2_en', true ) ),
			'features'        => $features,
			'speeches'        => $speeches,
			'stat_rooms_bn'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_home_stat_rooms_bn', true ) ),
			'stat_rooms_en'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_home_stat_rooms_en', true ) ),
			'stat_pass_bn'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_home_stat_pass_bn', true ) ),
			'stat_pass_en'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_home_stat_pass_en', true ) ),
			'fac_heading_bn'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_home_fac_heading_bn', true ) ),
			'fac_heading_en'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_home_fac_heading_en', true ) ),
			'fac_subtitle_bn' => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_home_fac_subtitle_bn', true ) ),
			'fac_subtitle_en' => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_home_fac_subtitle_en', true ) ),
			'facilities'      => $facilities,
		);
	}
}

if ( ! function_exists( 'devnahian_add_template_home_metabox' ) ) {
	/**
	 * Register meta box only when Home template or front page is assigned.
	 */
	function devnahian_add_template_home_metabox() {
		$post_id = 0;
		if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_id = absint( wp_unslash( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		} elseif ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$post_id = absint( wp_unslash( $_POST['post_ID'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		if ( ! devnahian_is_home_template_assigned( $post_id ) ) {
			return;
		}

		add_meta_box(
			'devnahian_template_home_metabox',
			__( 'হোম পেজ সেটিংস — Template Home (বাংলা / English)', 'devnahian-school-website' ),
			'devnahian_render_template_home_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes_page', 'devnahian_add_template_home_metabox' );
}

if ( ! function_exists( 'devnahian_enqueue_home_admin_assets' ) ) {
	/**
	 * Enqueue WP Media on Home page edit screen.
	 *
	 * @param string $hook_suffix Current admin screen hook.
	 */
	function devnahian_enqueue_home_admin_assets( $hook_suffix ) {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( devnahian_is_home_template_assigned( $post_id ) && function_exists( 'wp_enqueue_media' ) ) {
			wp_enqueue_media();
		}
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_home_admin_assets' );
}

if ( ! function_exists( 'devnahian_render_template_home_metabox' ) ) {
	/**
	 * Render bilingual Home template meta box fields.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_home_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_home_meta_action', 'devnahian_template_home_nonce' );
		$lang_mode = devnahian_home_mb_get_lang_mode();
		$show_bn   = ( 'en_only' !== $lang_mode );
		$show_en   = ( 'bn_only' !== $lang_mode );
		$is_single = ! ( $show_bn && $show_en );
		$data      = devnahian_get_template_home_meta( $post->ID );

		$speech_defaults = array(
			array( 'label' => __( 'চেয়ারম্যানের বাণী', 'devnahian-school-website' ), 'heading_bn' => 'চেয়ারম্যানের বাণী', 'heading_en' => 'Chairman’s Message', 'role_bn' => 'চেয়ারম্যান', 'role_en' => 'Chairman', 'link' => '/chairman-speech' ),
			array( 'label' => __( 'ম্যানেজিং ডিরেক্টরের বাণী', 'devnahian-school-website' ), 'heading_bn' => 'ম্যানেজিং ডিরেক্টরের বাণী', 'heading_en' => 'Managing Director’s Message', 'role_bn' => 'ম্যানেজিং ডিরেক্টর', 'role_en' => 'Managing Director', 'link' => '/principle-speech' ),
			array( 'label' => __( 'অধ্যক্ষের বাণী', 'devnahian-school-website' ), 'heading_bn' => 'অধ্যক্ষের বাণী', 'heading_en' => 'Principal’s Message', 'role_bn' => 'অধ্যক্ষ', 'role_en' => 'Principal', 'link' => '/principal-message' ),
		);
		?>
		<style>
			.dnt-hm-wrap { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding: 6px 0; }
			.dnt-hm-note { background: #ecfdf5; border: 1px solid #a7f3d0; border-left: 4px solid #006a4e; color: #065f46; padding: 10px 14px; border-radius: 6px; font-size: 12.5px; margin-bottom: 16px; }
			.dnt-hm-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 18px; }
			.dnt-hm-box-title { margin: 0 0 14px 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; font-size: 14px; font-weight: 700; color: #0f172a; }
			.dnt-hm-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
			.dnt-hm-grid-2.is-single { grid-template-columns: 1fr; }
			.dnt-hm-lang-col { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; }
			.dnt-hm-pill { display: inline-block; font-size: 11px; font-weight: 700; padding: 2px 9px; border-radius: 999px; margin-bottom: 10px; }
			.dnt-hm-pill-bn { background: #dcfce7; color: #166534; }
			.dnt-hm-pill-en { background: #dbeafe; color: #1e40af; }
			.dnt-hm-field { margin-bottom: 10px; }
			.dnt-hm-field:last-child { margin-bottom: 0; }
			.dnt-hm-field label { display: block; font-weight: 600; font-size: 12px; color: #334155; margin-bottom: 4px; }
			.dnt-hm-field input[type="text"], .dnt-hm-field input[type="url"], .dnt-hm-field textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 10px; font-size: 13px; background: #fff; box-sizing: border-box; }
			.dnt-hm-card { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px; margin-bottom: 12px; }
			.dnt-hm-badge { background: #006a4e; color: #fff; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 6px; display: inline-block; margin-bottom: 10px; }
			.dnt-hm-btn-add { background: #006a4e !important; border-color: #005a42 !important; color: #fff !important; font-weight: 600 !important; border-radius: 6px !important; padding: 4px 14px !important; }
			.dnt-hm-btn-del { color: #dc2626 !important; border-color: #fecaca !important; background: #fef2f2 !important; border-radius: 6px !important; }
			@media screen and (max-width: 782px) { .dnt-hm-grid-2 { grid-template-columns: 1fr; } }
		</style>

		<div class="dnt-hm-wrap">
			<div class="dnt-hm-note">
				<?php esc_html_e( 'নোট: খালি রাখা ফিল্ডগুলোতে প্রতিষ্ঠানের সেটিংস ও ভাষা অনুযায়ী স্বয়ংক্রিয় ডিফল্ট কন্টেন্ট প্রদর্শিত হবে।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. HERO SECTION -->
			<div class="dnt-hm-box">
				<h4 class="dnt-hm-box-title"><?php esc_html_e( '১. হিরো ব্যানার সেকশন (Hero Section)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-hm-field" style="margin-bottom:14px;">
					<label><?php esc_html_e( 'হিরো ব্যাকগ্রাউন্ড ছবির URL (ঐচ্ছিক)', 'devnahian-school-website' ); ?></label>
					<div style="display:flex;gap:8px;flex-wrap:wrap;">
						<input type="url" id="dnt-hm-hero-bg" name="dnt_home_hero_bg_url" value="<?php echo esc_url( $data['hero_bg_url'] ); ?>" style="flex:1;min-width:240px;">
						<button type="button" class="button dnt-hm-pick-media" data-target="#dnt-hm-hero-bg"><?php esc_html_e( 'ছবি নির্বাচন', 'devnahian-school-website' ); ?></button>
					</div>
				</div>
				<div class="dnt-hm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-hm-lang-col">
							<?php if ( $show_en ) : ?><span class="dnt-hm-pill dnt-hm-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'ব্যাজ টেক্সট (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_hero_badge_bn" value="<?php echo esc_attr( $data['hero_badge_bn'] ); ?>"></div>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'হিরো শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_hero_title_bn" value="<?php echo esc_attr( $data['hero_title_bn'] ); ?>"></div>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'হিরো বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_home_hero_desc_bn" rows="2"><?php echo esc_textarea( $data['hero_desc_bn'] ); ?></textarea></div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_home_hero_badge_bn" value="<?php echo esc_attr( $data['hero_badge_bn'] ); ?>">
						<input type="hidden" name="dnt_home_hero_title_bn" value="<?php echo esc_attr( $data['hero_title_bn'] ); ?>">
						<input type="hidden" name="dnt_home_hero_desc_bn" value="<?php echo esc_attr( $data['hero_desc_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-hm-lang-col">
							<?php if ( $show_bn ) : ?><span class="dnt-hm-pill dnt-hm-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'Badge Text (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_hero_badge_en" value="<?php echo esc_attr( $data['hero_badge_en'] ); ?>"></div>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'Hero Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_hero_title_en" value="<?php echo esc_attr( $data['hero_title_en'] ); ?>"></div>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'Hero Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_home_hero_desc_en" rows="2"><?php echo esc_textarea( $data['hero_desc_en'] ); ?></textarea></div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_home_hero_badge_en" value="<?php echo esc_attr( $data['hero_badge_en'] ); ?>">
						<input type="hidden" name="dnt_home_hero_title_en" value="<?php echo esc_attr( $data['hero_title_en'] ); ?>">
						<input type="hidden" name="dnt_home_hero_desc_en" value="<?php echo esc_attr( $data['hero_desc_en'] ); ?>">
					<?php endif; ?>
				</div>
			</div>

			<!-- 2. ABOUT & FEATURES -->
			<div class="dnt-hm-box">
				<h4 class="dnt-hm-box-title"><?php esc_html_e( '২. প্রতিষ্ঠান পরিচিতি ও বৈশিষ্ট্য (About & Features)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-hm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom:14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-hm-lang-col">
							<?php if ( $show_en ) : ?><span class="dnt-hm-pill dnt-hm-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'পরিচিতি শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_about_title_bn" value="<?php echo esc_attr( $data['about_title_bn'] ); ?>"></div>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'প্রথম প্যারাগ্রাফ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_home_about_p1_bn" rows="2"><?php echo esc_textarea( $data['about_p1_bn'] ); ?></textarea></div>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'দ্বিতীয় প্যারাগ্রাফ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_home_about_p2_bn" rows="2"><?php echo esc_textarea( $data['about_p2_bn'] ); ?></textarea></div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_home_about_title_bn" value="<?php echo esc_attr( $data['about_title_bn'] ); ?>">
						<input type="hidden" name="dnt_home_about_p1_bn" value="<?php echo esc_attr( $data['about_p1_bn'] ); ?>">
						<input type="hidden" name="dnt_home_about_p2_bn" value="<?php echo esc_attr( $data['about_p2_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-hm-lang-col">
							<?php if ( $show_bn ) : ?><span class="dnt-hm-pill dnt-hm-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'About Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_about_title_en" value="<?php echo esc_attr( $data['about_title_en'] ); ?>"></div>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'First Paragraph (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_home_about_p1_en" rows="2"><?php echo esc_textarea( $data['about_p1_en'] ); ?></textarea></div>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'Second Paragraph (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_home_about_p2_en" rows="2"><?php echo esc_textarea( $data['about_p2_en'] ); ?></textarea></div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_home_about_title_en" value="<?php echo esc_attr( $data['about_title_en'] ); ?>">
						<input type="hidden" name="dnt_home_about_p1_en" value="<?php echo esc_attr( $data['about_p1_en'] ); ?>">
						<input type="hidden" name="dnt_home_about_p2_en" value="<?php echo esc_attr( $data['about_p2_en'] ); ?>">
					<?php endif; ?>
				</div>

				<div id="dnt-hm-features-list">
					<?php foreach ( $data['features'] as $idx => $f ) : ?>
						<div class="dnt-hm-card dnt-hm-feat-item">
							<span class="dnt-hm-badge"><?php echo esc_html( sprintf( __( 'বৈশিষ্ট্য #%d', 'devnahian-school-website' ), $idx + 1 ) ); ?></span>
							<div class="dnt-hm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-hm-lang-col">
										<div class="dnt-hm-field"><label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_features[<?php echo esc_attr( $idx ); ?>][title_bn]" value="<?php echo esc_attr( $f['title_bn'] ); ?>"></div>
										<div class="dnt-hm-field"><label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_features[<?php echo esc_attr( $idx ); ?>][desc_bn]" value="<?php echo esc_attr( $f['desc_bn'] ); ?>"></div>
									</div>
								<?php endif; ?>
								<?php if ( $show_en ) : ?>
									<div class="dnt-hm-lang-col">
										<div class="dnt-hm-field"><label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_features[<?php echo esc_attr( $idx ); ?>][title_en]" value="<?php echo esc_attr( $f['title_en'] ); ?>"></div>
										<div class="dnt-hm-field"><label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_features[<?php echo esc_attr( $idx ); ?>][desc_en]" value="<?php echo esc_attr( $f['desc_en'] ); ?>"></div>
									</div>
								<?php endif; ?>
							</div>
							<div style="margin-top:8px;text-align:right;"><button type="button" class="button dnt-hm-btn-del dnt-hm-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button></div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-hm-btn-add" id="dnt-hm-add-feature"><?php esc_html_e( '+ বৈশিষ্ট্য যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 3. SPEECHES (3 BOXES) -->
			<div class="dnt-hm-box">
				<h4 class="dnt-hm-box-title"><?php esc_html_e( '৩. বাণীসমূহ (Chairman, MD & Principal)', 'devnahian-school-website' ); ?></h4>
				<?php foreach ( $speech_defaults as $s_idx => $s_def ) : ?>
					<?php $sp = isset( $data['speeches'][ $s_idx ] ) ? $data['speeches'][ $s_idx ] : array(); ?>
					<div class="dnt-hm-card">
						<span class="dnt-hm-badge"><?php echo esc_html( $s_def['label'] ); ?></span>
						<div class="dnt-hm-grid-2" style="margin-bottom:10px;">
							<div class="dnt-hm-field"><label><?php esc_html_e( 'ছবির URL (ঐচ্ছিক)', 'devnahian-school-website' ); ?></label><input type="url" id="dnt-hm-sp-photo-<?php echo esc_attr( $s_idx ); ?>" name="dnt_home_speeches[<?php echo esc_attr( $s_idx ); ?>][photo_url]" value="<?php echo esc_url( $sp['photo_url'] ?? '' ); ?>"></div>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'সম্পূর্ণ বাণীর লিংক (ঐচ্ছিক)', 'devnahian-school-website' ); ?></label><input type="url" name="dnt_home_speeches[<?php echo esc_attr( $s_idx ); ?>][link_url]" value="<?php echo esc_url( $sp['link_url'] ?? '' ); ?>"></div>
						</div>
						<div class="dnt-hm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
							<?php if ( $show_bn ) : ?>
								<div class="dnt-hm-lang-col">
									<div class="dnt-hm-field"><label><?php esc_html_e( 'বক্স শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_speeches[<?php echo esc_attr( $s_idx ); ?>][heading_bn]" value="<?php echo esc_attr( $sp['heading_bn'] ?? '' ); ?>"></div>
									<div class="dnt-hm-field"><label><?php esc_html_e( 'নাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_speeches[<?php echo esc_attr( $s_idx ); ?>][name_bn]" value="<?php echo esc_attr( $sp['name_bn'] ?? '' ); ?>"></div>
									<div class="dnt-hm-field"><label><?php esc_html_e( 'পদবি (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_speeches[<?php echo esc_attr( $s_idx ); ?>][role_bn]" value="<?php echo esc_attr( $sp['role_bn'] ?? '' ); ?>"></div>
									<div class="dnt-hm-field"><label><?php esc_html_e( 'বাণী (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_home_speeches[<?php echo esc_attr( $s_idx ); ?>][quote_bn]" rows="2"><?php echo esc_textarea( $sp['quote_bn'] ?? '' ); ?></textarea></div>
								</div>
							<?php endif; ?>
							<?php if ( $show_en ) : ?>
								<div class="dnt-hm-lang-col">
									<div class="dnt-hm-field"><label><?php esc_html_e( 'Box Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_speeches[<?php echo esc_attr( $s_idx ); ?>][heading_en]" value="<?php echo esc_attr( $sp['heading_en'] ?? '' ); ?>"></div>
									<div class="dnt-hm-field"><label><?php esc_html_e( 'Name (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_speeches[<?php echo esc_attr( $s_idx ); ?>][name_en]" value="<?php echo esc_attr( $sp['name_en'] ?? '' ); ?>"></div>
									<div class="dnt-hm-field"><label><?php esc_html_e( 'Designation (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_speeches[<?php echo esc_attr( $s_idx ); ?>][role_en]" value="<?php echo esc_attr( $sp['role_en'] ?? '' ); ?>"></div>
									<div class="dnt-hm-field"><label><?php esc_html_e( 'Message (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_home_speeches[<?php echo esc_attr( $s_idx ); ?>][quote_en]" rows="2"><?php echo esc_textarea( $sp['quote_en'] ?? '' ); ?></textarea></div>
								</div>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<!-- 4. STATS & FACILITIES -->
			<div class="dnt-hm-box" style="margin-bottom:0;">
				<h4 class="dnt-hm-box-title"><?php esc_html_e( '৪. পরিসংখ্যান ও অবকাঠামো (Stats & Facilities)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-hm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom:14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-hm-lang-col">
							<div class="dnt-hm-field"><label><?php esc_html_e( 'শ্রেণিকক্ষ ও ল্যাব সংখ্যা (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_stat_rooms_bn" value="<?php echo esc_attr( $data['stat_rooms_bn'] ); ?>"></div>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'পাসের হার (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_stat_pass_bn" value="<?php echo esc_attr( $data['stat_pass_bn'] ); ?>"></div>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'অবকাঠামো শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_fac_heading_bn" value="<?php echo esc_attr( $data['fac_heading_bn'] ); ?>"></div>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'অবকাঠামো সাবটাইটেল (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_home_fac_subtitle_bn" rows="2"><?php echo esc_textarea( $data['fac_subtitle_bn'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
					<?php if ( $show_en ) : ?>
						<div class="dnt-hm-lang-col">
							<div class="dnt-hm-field"><label><?php esc_html_e( 'Classrooms & Labs (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_stat_rooms_en" value="<?php echo esc_attr( $data['stat_rooms_en'] ); ?>"></div>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'Board Pass Rate (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_stat_pass_en" value="<?php echo esc_attr( $data['stat_pass_en'] ); ?>"></div>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'Facilities Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_fac_heading_en" value="<?php echo esc_attr( $data['fac_heading_en'] ); ?>"></div>
							<div class="dnt-hm-field"><label><?php esc_html_e( 'Facilities Subtitle (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_home_fac_subtitle_en" rows="2"><?php echo esc_textarea( $data['fac_subtitle_en'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
				</div>

				<div id="dnt-hm-fac-list">
					<?php foreach ( $data['facilities'] as $f_idx => $fac ) : ?>
						<div class="dnt-hm-card dnt-hm-fac-item">
							<span class="dnt-hm-badge"><?php echo esc_html( sprintf( __( 'সুবিধা #%d', 'devnahian-school-website' ), $f_idx + 1 ) ); ?></span>
							<div class="dnt-hm-field" style="margin-bottom:8px;"><label><?php esc_html_e( 'লিংক URL (ঐচ্ছিক)', 'devnahian-school-website' ); ?></label><input type="url" name="dnt_home_facilities[<?php echo esc_attr( $f_idx ); ?>][url]" value="<?php echo esc_url( $fac['url'] ); ?>"></div>
							<div class="dnt-hm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-hm-lang-col">
										<div class="dnt-hm-field"><label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_facilities[<?php echo esc_attr( $f_idx ); ?>][title_bn]" value="<?php echo esc_attr( $fac['title_bn'] ); ?>"></div>
										<div class="dnt-hm-field"><label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_home_facilities[<?php echo esc_attr( $f_idx ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $fac['desc_bn'] ); ?></textarea></div>
									</div>
								<?php endif; ?>
								<?php if ( $show_en ) : ?>
									<div class="dnt-hm-lang-col">
										<div class="dnt-hm-field"><label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_home_facilities[<?php echo esc_attr( $f_idx ); ?>][title_en]" value="<?php echo esc_attr( $fac['title_en'] ); ?>"></div>
										<div class="dnt-hm-field"><label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_home_facilities[<?php echo esc_attr( $f_idx ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $fac['desc_en'] ); ?></textarea></div>
									</div>
								<?php endif; ?>
							</div>
							<div style="margin-top:8px;text-align:right;"><button type="button" class="button dnt-hm-btn-del dnt-hm-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button></div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-hm-btn-add" id="dnt-hm-add-fac"><?php esc_html_e( '+ সুবিধা কার্ড যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>
		</div>

		<script>
		jQuery(function($) {
			var langMode = <?php echo wp_json_encode( $lang_mode ); ?>;
			var showBn = (langMode !== 'en_only');
			var showEn = (langMode !== 'bn_only');
			var featIdx = $('#dnt-hm-features-list .dnt-hm-feat-item').length;
			var facIdx = $('#dnt-hm-fac-list .dnt-hm-fac-item').length;

			$(document).on('click', '.dnt-hm-pick-media', function(e) {
				e.preventDefault();
				if (typeof wp === 'undefined' || !wp.media) return;
				var target = $($(this).data('target'));
				var frame = wp.media({ title: 'ছবি নির্বাচন করুন', button: { text: 'ব্যবহার করুন' }, library: { type: 'image' }, multiple: false });
				frame.on('select', function() {
					var att = frame.state().get('selection').first().toJSON();
					if (att && att.url && target.length) target.val(att.url);
				});
				frame.open();
			});

			$('#dnt-hm-add-feature').on('click', function() {
				var i = featIdx++;
				var cols = '<div class="dnt-hm-grid-2' + (!(showBn && showEn) ? ' is-single' : '') + '">';
				if (showBn) cols += '<div class="dnt-hm-lang-col"><div class="dnt-hm-field"><label>শিরোনাম (বাংলা)</label><input type="text" name="dnt_home_features[' + i + '][title_bn]"></div><div class="dnt-hm-field"><label>বিবরণ (বাংলা)</label><input type="text" name="dnt_home_features[' + i + '][desc_bn]"></div></div>';
				if (showEn) cols += '<div class="dnt-hm-lang-col"><div class="dnt-hm-field"><label>Title (English)</label><input type="text" name="dnt_home_features[' + i + '][title_en]"></div><div class="dnt-hm-field"><label>Description (English)</label><input type="text" name="dnt_home_features[' + i + '][desc_en]"></div></div>';
				cols += '</div>';
				$('#dnt-hm-features-list').append('<div class="dnt-hm-card dnt-hm-feat-item"><span class="dnt-hm-badge">বৈশিষ্ট্য #' + (i + 1) + '</span>' + cols + '<div style="margin-top:8px;text-align:right;"><button type="button" class="button dnt-hm-btn-del dnt-hm-remove">মুছুন</button></div></div>');
			});

			$('#dnt-hm-add-fac').on('click', function() {
				var i = facIdx++;
				var cols = '<div class="dnt-hm-grid-2' + (!(showBn && showEn) ? ' is-single' : '') + '">';
				if (showBn) cols += '<div class="dnt-hm-lang-col"><div class="dnt-hm-field"><label>শিরোনাম (বাংলা)</label><input type="text" name="dnt_home_facilities[' + i + '][title_bn]"></div><div class="dnt-hm-field"><label>বিবরণ (বাংলা)</label><textarea name="dnt_home_facilities[' + i + '][desc_bn]" rows="2"></textarea></div></div>';
				if (showEn) cols += '<div class="dnt-hm-lang-col"><div class="dnt-hm-field"><label>Title (English)</label><input type="text" name="dnt_home_facilities[' + i + '][title_en]"></div><div class="dnt-hm-field"><label>Description (English)</label><textarea name="dnt_home_facilities[' + i + '][desc_en]" rows="2"></textarea></div></div>';
				cols += '</div>';
				$('#dnt-hm-fac-list').append('<div class="dnt-hm-card dnt-hm-fac-item"><span class="dnt-hm-badge">সুবিধা #' + (i + 1) + '</span><div class="dnt-hm-field" style="margin-bottom:8px;"><label>লিংক URL (ঐচ্ছিক)</label><input type="url" name="dnt_home_facilities[' + i + '][url]"></div>' + cols + '<div style="margin-top:8px;text-align:right;"><button type="button" class="button dnt-hm-btn-del dnt-hm-remove">মুছুন</button></div></div>');
			});

			$(document).on('click', '.dnt-hm-remove', function() {
				$(this).closest('.dnt-hm-card').remove();
			});
		});
		</script>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_home_metabox' ) ) {
	/**
	 * Save bilingual Home template meta box fields.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_save_template_home_metabox( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
		if ( wp_is_post_revision( $post_id ) ) return;
		if ( ! isset( $_POST['devnahian_template_home_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_home_nonce'] ) ), 'devnahian_save_template_home_meta_action' ) ) return;
		if ( ! current_user_can( 'edit_page', $post_id ) ) return;
		if ( ! devnahian_is_home_template_assigned( $post_id ) ) return;

		$text_fields = array(
			'_dnt_home_hero_badge_bn'  => 'dnt_home_hero_badge_bn',
			'_dnt_home_hero_badge_en'  => 'dnt_home_hero_badge_en',
			'_dnt_home_hero_title_bn'  => 'dnt_home_hero_title_bn',
			'_dnt_home_hero_title_en'  => 'dnt_home_hero_title_en',
			'_dnt_home_about_title_bn' => 'dnt_home_about_title_bn',
			'_dnt_home_about_title_en' => 'dnt_home_about_title_en',
			'_dnt_home_stat_rooms_bn'  => 'dnt_home_stat_rooms_bn',
			'_dnt_home_stat_rooms_en'  => 'dnt_home_stat_rooms_en',
			'_dnt_home_stat_pass_bn'   => 'dnt_home_stat_pass_bn',
			'_dnt_home_stat_pass_en'   => 'dnt_home_stat_pass_en',
			'_dnt_home_fac_heading_bn' => 'dnt_home_fac_heading_bn',
			'_dnt_home_fac_heading_en' => 'dnt_home_fac_heading_en',
		);
		foreach ( $text_fields as $meta_key => $post_key ) {
			update_post_meta( $post_id, $meta_key, isset( $_POST[ $post_key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) : '' );
		}

		$area_fields = array(
			'_dnt_home_hero_desc_bn'     => 'dnt_home_hero_desc_bn',
			'_dnt_home_hero_desc_en'     => 'dnt_home_hero_desc_en',
			'_dnt_home_about_p1_bn'      => 'dnt_home_about_p1_bn',
			'_dnt_home_about_p1_en'      => 'dnt_home_about_p1_en',
			'_dnt_home_about_p2_bn'      => 'dnt_home_about_p2_bn',
			'_dnt_home_about_p2_en'      => 'dnt_home_about_p2_en',
			'_dnt_home_fac_subtitle_bn' => 'dnt_home_fac_subtitle_bn',
			'_dnt_home_fac_subtitle_en' => 'dnt_home_fac_subtitle_en',
		);
		foreach ( $area_fields as $meta_key => $post_key ) {
			update_post_meta( $post_id, $meta_key, isset( $_POST[ $post_key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $post_key ] ) ) : '' );
		}

		update_post_meta( $post_id, '_dnt_home_hero_bg_url', isset( $_POST['dnt_home_hero_bg_url'] ) ? esc_url_raw( wp_unslash( $_POST['dnt_home_hero_bg_url'] ) ) : '' );

		$clean_features = array();
		if ( isset( $_POST['dnt_home_features'] ) && is_array( $_POST['dnt_home_features'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_home_features'] ) as $f ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $f ) ) continue;
				$clean_features[] = array(
					'title_bn' => isset( $f['title_bn'] ) ? sanitize_text_field( (string) $f['title_bn'] ) : '',
					'title_en' => isset( $f['title_en'] ) ? sanitize_text_field( (string) $f['title_en'] ) : '',
					'desc_bn'  => isset( $f['desc_bn'] ) ? sanitize_text_field( (string) $f['desc_bn'] ) : '',
					'desc_en'  => isset( $f['desc_en'] ) ? sanitize_text_field( (string) $f['desc_en'] ) : '',
				);
			}
		}
		update_post_meta( $post_id, '_dnt_home_features', $clean_features );

		$clean_speeches = array();
		if ( isset( $_POST['dnt_home_speeches'] ) && is_array( $_POST['dnt_home_speeches'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_home_speeches'] ) as $sp ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $sp ) ) continue;
				$clean_speeches[] = array(
					'heading_bn' => isset( $sp['heading_bn'] ) ? sanitize_text_field( (string) $sp['heading_bn'] ) : '',
					'heading_en' => isset( $sp['heading_en'] ) ? sanitize_text_field( (string) $sp['heading_en'] ) : '',
					'name_bn'    => isset( $sp['name_bn'] ) ? sanitize_text_field( (string) $sp['name_bn'] ) : '',
					'name_en'    => isset( $sp['name_en'] ) ? sanitize_text_field( (string) $sp['name_en'] ) : '',
					'role_bn'    => isset( $sp['role_bn'] ) ? sanitize_text_field( (string) $sp['role_bn'] ) : '',
					'role_en'    => isset( $sp['role_en'] ) ? sanitize_text_field( (string) $sp['role_en'] ) : '',
					'quote_bn'   => isset( $sp['quote_bn'] ) ? sanitize_textarea_field( (string) $sp['quote_bn'] ) : '',
					'quote_en'   => isset( $sp['quote_en'] ) ? sanitize_textarea_field( (string) $sp['quote_en'] ) : '',
					'photo_url'  => isset( $sp['photo_url'] ) ? esc_url_raw( (string) $sp['photo_url'] ) : '',
					'link_url'   => isset( $sp['link_url'] ) ? esc_url_raw( (string) $sp['link_url'] ) : '',
				);
			}
		}
		update_post_meta( $post_id, '_dnt_home_speeches', $clean_speeches );

		$clean_fac = array();
		if ( isset( $_POST['dnt_home_facilities'] ) && is_array( $_POST['dnt_home_facilities'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_home_facilities'] ) as $item ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $item ) ) continue;
				$clean_fac[] = array(
					'title_bn' => isset( $item['title_bn'] ) ? sanitize_text_field( (string) $item['title_bn'] ) : '',
					'title_en' => isset( $item['title_en'] ) ? sanitize_text_field( (string) $item['title_en'] ) : '',
					'desc_bn'  => isset( $item['desc_bn'] ) ? sanitize_textarea_field( (string) $item['desc_bn'] ) : '',
					'desc_en'  => isset( $item['desc_en'] ) ? sanitize_textarea_field( (string) $item['desc_en'] ) : '',
					'url'      => isset( $item['url'] ) ? esc_url_raw( (string) $item['url'] ) : '',
				);
			}
		}
		update_post_meta( $post_id, '_dnt_home_facilities', $clean_fac );
	}
	add_action( 'save_post_page', 'devnahian_save_template_home_metabox' );
}