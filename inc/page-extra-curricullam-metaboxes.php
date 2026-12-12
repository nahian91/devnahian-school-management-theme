<?php
/**
 * Bilingual Template Extra Curricullam Metaboxes (Intro, Clubs Repeater, Events Repeater & Achievements Repeater)
 * File: inc/page-extra-curricullam-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_extra_mb_get_lang_mode' ) ) {
	/**
	 * Resolve active site language mode ('both', 'bn_only', or 'en_only').
	 *
	 * @return string
	 */
	function devnahian_extra_mb_get_lang_mode() {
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

if ( ! function_exists( 'devnahian_is_extra_template_assigned' ) ) {
	/**
	 * Check if Template Extra Curricullam is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_extra_template_assigned( $post_id ) {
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
				'template-extra-curricullam.php',
				'extra-curricullam.php',
				'template-extra-curriculum.php',
				'extra-curriculum.php',
			),
			true
		);
	}
}

if ( ! function_exists( 'devnahian_get_extra_bilingual_val' ) ) {
	/**
	 * Pick value based on current active language (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_extra_bilingual_val( $bn_val, $en_val ) {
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

if ( ! function_exists( 'devnahian_get_extra_club_icons' ) ) {
	/**
	 * Curated Font Awesome 6 Free icons for extra-curricular clubs.
	 *
	 * @return array<string, string>
	 */
	function devnahian_get_extra_club_icons() {
		return array(
			''                           => __( '-- আইকন নির্বাচন করুন (Select Icon) --', 'devnahian-school-website' ),
			'fa-solid fa-flask-vial'     => __( 'Science Club / সায়েন্স ক্লাব (Flask Vial)', 'devnahian-school-website' ),
			'fa-solid fa-pen-nib'        => __( 'Debating Club / ডিবেটিং ক্লাব (Pen Nib)', 'devnahian-school-website' ),
			'fa-solid fa-camera'         => __( 'Photo & Media Club / ফটো ও মিডিয়া ক্লাব (Camera)', 'devnahian-school-website' ),
			'fa-solid fa-music'          => __( 'Cultural & Music / সাংস্কৃতিক ও সংগীত (Music)', 'devnahian-school-website' ),
			'fa-solid fa-futbol'         => __( 'Sports & Games / ক্রীড়া ও খেলাধুলা (Football)', 'devnahian-school-website' ),
			'fa-solid fa-robot'          => __( 'Robotics & ICT / রোবটিক্স ও আইসিটি (Robot)', 'devnahian-school-website' ),
			'fa-solid fa-compass'        => __( 'Scouts & Leadership / স্কাউট ও নেতৃত্ব (Compass)', 'devnahian-school-website' ),
		);
	}
}

if ( ! function_exists( 'devnahian_get_extra_achievement_icons' ) ) {
	/**
	 * Curated Font Awesome 6 Free icons for achievements timeline.
	 *
	 * @return array<string, string>
	 */
	function devnahian_get_extra_achievement_icons() {
		return array(
			''                       => __( '-- আইকন নির্বাচন করুন (Select Icon) --', 'devnahian-school-website' ),
			'fa-solid fa-award'      => __( 'Award & Olympiad / অলিম্পিয়াড ও পুরস্কার (Award)', 'devnahian-school-website' ),
			'fa-solid fa-trophy'     => __( 'Trophy & Scout Medal / ট্রফি ও মেডেল (Trophy)', 'devnahian-school-website' ),
			'fa-solid fa-medal'      => __( 'Medal / পদক (Medal)', 'devnahian-school-website' ),
			'fa-solid fa-star'       => __( 'Special Honor / বিশেষ সম্মাননা (Star)', 'devnahian-school-website' ),
		);
	}
}

if ( ! function_exists( 'devnahian_get_template_extra_meta' ) ) {
	/**
	 * Retrieve saved bilingual Template Extra Curricullam meta values.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_extra_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'main_heading_bn'   => '',
			'main_heading_en'   => '',
			'intro_text_bn'     => '',
			'intro_text_en'     => '',
			'clubs_heading_bn'  => '',
			'clubs_heading_en'  => '',
			'clubs'             => array(),
			'events_heading_bn' => '',
			'events_heading_en' => '',
			'events'            => array(),
			'ach_heading_bn'    => '',
			'ach_heading_en'    => '',
			'ach_intro_bn'      => '',
			'ach_intro_en'      => '',
			'achievements'      => array(),
		);

		if ( ! $post_id ) {
			return $empty;
		}

		$allowed_club_icons = array_keys( devnahian_get_extra_club_icons() );
		$clubs_saved        = get_post_meta( $post_id, '_dnt_extra_clubs', true );
		$clubs              = array();
		if ( is_array( $clubs_saved ) ) {
			foreach ( $clubs_saved as $club ) {
				if ( ! is_array( $club ) ) {
					continue;
				}
				$icon    = isset( $club['icon'] ) ? sanitize_text_field( (string) $club['icon'] ) : '';
				$icon    = in_array( $icon, $allowed_club_icons, true ) ? $icon : '';
				$name_bn = isset( $club['name_bn'] ) ? sanitize_text_field( (string) $club['name_bn'] ) : '';
				$name_en = isset( $club['name_en'] ) ? sanitize_text_field( (string) $club['name_en'] ) : '';
				$desc_bn = isset( $club['desc_bn'] ) ? sanitize_textarea_field( (string) $club['desc_bn'] ) : '';
				$desc_en = isset( $club['desc_en'] ) ? sanitize_textarea_field( (string) $club['desc_en'] ) : '';
				if ( '' !== $icon || '' !== $name_bn || '' !== $name_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clubs[] = array(
						'icon'    => $icon,
						'name_bn' => $name_bn,
						'name_en' => $name_en,
						'desc_bn' => $desc_bn,
						'desc_en' => $desc_en,
					);
				}
			}
		}

		$events_saved = get_post_meta( $post_id, '_dnt_extra_events', true );
		$events       = array();
		if ( is_array( $events_saved ) ) {
			foreach ( $events_saved as $ev ) {
				if ( ! is_array( $ev ) ) {
					continue;
				}
				$name_bn = isset( $ev['name_bn'] ) ? sanitize_text_field( (string) $ev['name_bn'] ) : '';
				$name_en = isset( $ev['name_en'] ) ? sanitize_text_field( (string) $ev['name_en'] ) : '';
				$time_bn = isset( $ev['time_bn'] ) ? sanitize_text_field( (string) $ev['time_bn'] ) : '';
				$time_en = isset( $ev['time_en'] ) ? sanitize_text_field( (string) $ev['time_en'] ) : '';
				$part_bn = isset( $ev['part_bn'] ) ? sanitize_text_field( (string) $ev['part_bn'] ) : '';
				$part_en = isset( $ev['part_en'] ) ? sanitize_text_field( (string) $ev['part_en'] ) : '';
				$high    = ! empty( $ev['highlight'] ) ? '1' : '0';

				if ( '' !== $name_bn || '' !== $name_en || '' !== $time_bn || '' !== $time_en || '' !== $part_bn || '' !== $part_en ) {
					$events[] = array(
						'name_bn'   => $name_bn,
						'name_en'   => $name_en,
						'time_bn'   => $time_bn,
						'time_en'   => $time_en,
						'part_bn'   => $part_bn,
						'part_en'   => $part_en,
						'highlight' => $high,
					);
				}
			}
		}

		$allowed_ach_icons = array_keys( devnahian_get_extra_achievement_icons() );
		$ach_saved         = get_post_meta( $post_id, '_dnt_extra_achievements', true );
		$achievements      = array();
		if ( is_array( $ach_saved ) ) {
			foreach ( $ach_saved as $ach ) {
				if ( ! is_array( $ach ) ) {
					continue;
				}
				$icon     = isset( $ach['icon'] ) ? sanitize_text_field( (string) $ach['icon'] ) : '';
				$icon     = in_array( $icon, $allowed_ach_icons, true ) ? $icon : '';
				$title_bn = isset( $ach['title_bn'] ) ? sanitize_text_field( (string) $ach['title_bn'] ) : '';
				$title_en = isset( $ach['title_en'] ) ? sanitize_text_field( (string) $ach['title_en'] ) : '';
				$desc_bn  = isset( $ach['desc_bn'] ) ? sanitize_textarea_field( (string) $ach['desc_bn'] ) : '';
				$desc_en  = isset( $ach['desc_en'] ) ? sanitize_textarea_field( (string) $ach['desc_en'] ) : '';
				if ( '' !== $icon || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$achievements[] = array(
						'icon'     => $icon,
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'desc_bn'  => $desc_bn,
						'desc_en'  => $desc_en,
					);
				}
			}
		}

		return array(
			'main_heading_bn'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_extra_main_heading_bn', true ) ),
			'main_heading_en'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_extra_main_heading_en', true ) ),
			'intro_text_bn'     => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_extra_intro_text_bn', true ) ),
			'intro_text_en'     => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_extra_intro_text_en', true ) ),
			'clubs_heading_bn'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_extra_clubs_heading_bn', true ) ),
			'clubs_heading_en'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_extra_clubs_heading_en', true ) ),
			'clubs'             => $clubs,
			'events_heading_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_extra_events_heading_bn', true ) ),
			'events_heading_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_extra_events_heading_en', true ) ),
			'events'            => $events,
			'ach_heading_bn'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_extra_ach_heading_bn', true ) ),
			'ach_heading_en'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_extra_ach_heading_en', true ) ),
			'ach_intro_bn'      => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_extra_ach_intro_bn', true ) ),
			'ach_intro_en'      => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_extra_ach_intro_en', true ) ),
			'achievements'      => $achievements,
		);
	}
}

if ( ! function_exists( 'devnahian_add_template_extra_metabox' ) ) {
	/**
	 * Register meta box only when Template Extra Curricullam is assigned to the page.
	 */
	function devnahian_add_template_extra_metabox() {
		$post_id = 0;
		if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_id = absint( wp_unslash( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		} elseif ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$post_id = absint( wp_unslash( $_POST['post_ID'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		if ( ! devnahian_is_extra_template_assigned( $post_id ) ) {
			return;
		}

		add_meta_box(
			'devnahian_template_extra_metabox',
			__( 'কো-কারিকুলার কার্যক্রম সেটিংস — Template Extra Curricullam (বাংলা / English)', 'devnahian-school-website' ),
			'devnahian_render_template_extra_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes_page', 'devnahian_add_template_extra_metabox' );
}

if ( ! function_exists( 'devnahian_enqueue_extra_admin_assets' ) ) {
	/**
	 * Enqueue Font Awesome 6 Free on Template Extra Curricullam page edit screen.
	 *
	 * @param string $hook_suffix Current admin screen hook.
	 */
	function devnahian_enqueue_extra_admin_assets( $hook_suffix ) {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! devnahian_is_extra_template_assigned( $post_id ) ) {
			return;
		}

		wp_enqueue_style(
			'devnahian-fontawesome-admin',
			'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
			array(),
			'6.5.2'
		);
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_extra_admin_assets' );
}

if ( ! function_exists( 'devnahian_render_template_extra_metabox' ) ) {
	/**
	 * Render bilingual Template Extra Curricullam meta box fields and repeaters.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_extra_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_extra_meta_action', 'devnahian_template_extra_nonce' );
		$lang_mode    = devnahian_extra_mb_get_lang_mode();
		$show_bn      = ( 'en_only' !== $lang_mode );
		$show_en      = ( 'bn_only' !== $lang_mode );
		$is_single    = ! ( $show_bn && $show_en );
		$data         = devnahian_get_template_extra_meta( $post->ID );
		$club_icons   = devnahian_get_extra_club_icons();
		$ach_icons    = devnahian_get_extra_achievement_icons();
		$club_opts    = '';
		foreach ( $club_icons as $class_val => $label_text ) {
			$club_opts .= sprintf( '<option value="%s">%s</option>', esc_attr( $class_val ), esc_html( $label_text ) );
		}
		$ach_opts = '';
		foreach ( $ach_icons as $class_val => $label_text ) {
			$ach_opts .= sprintf( '<option value="%s">%s</option>', esc_attr( $class_val ), esc_html( $label_text ) );
		}
		?>
		<style>
			.dnt-ec-wrap { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding: 6px 0; }
			.dnt-ec-note { background: #ecfdf5; border: 1px solid #a7f3d0; border-left: 4px solid #006a4e; color: #065f46; padding: 10px 14px; border-radius: 6px; font-size: 12.5px; margin-bottom: 16px; }
			.dnt-ec-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 18px; }
			.dnt-ec-box-title { margin: 0 0 14px 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; font-size: 14px; font-weight: 700; color: #0f172a; }
			.dnt-ec-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
			.dnt-ec-grid-2.is-single { grid-template-columns: 1fr; }
			.dnt-ec-lang-col { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; }
			.dnt-ec-pill { display: inline-block; font-size: 11px; font-weight: 700; padding: 2px 9px; border-radius: 999px; margin-bottom: 10px; }
			.dnt-ec-pill-bn { background: #dcfce7; color: #166534; }
			.dnt-ec-pill-en { background: #dbeafe; color: #1e40af; }
			.dnt-ec-field { margin-bottom: 10px; }
			.dnt-ec-field:last-child { margin-bottom: 0; }
			.dnt-ec-field label { display: block; font-weight: 600; font-size: 12px; color: #334155; margin-bottom: 4px; }
			.dnt-ec-field input[type="text"], .dnt-ec-field select, .dnt-ec-field textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 10px; font-size: 13px; background: #fff; box-sizing: border-box; }
			.dnt-ec-card { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px; margin-bottom: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.03); }
			.dnt-ec-card-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding-bottom: 10px; margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; flex-wrap: wrap; }
			.dnt-ec-badge { background: #006a4e; color: #fff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; }
			.dnt-ec-icon-picker { display: flex; align-items: center; gap: 10px; flex: 1; min-width: 260px; }
			.dnt-ec-icon-preview { width: 38px; height: 38px; border-radius: 8px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #006a4e; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
			.dnt-ec-check-inline { display: inline-flex !important; align-items: center; gap: 6px; font-size: 12.5px; font-weight: 600; color: #334155; cursor: pointer; }
			.dnt-ec-btn-add { background: #006a4e !important; border-color: #005a42 !important; color: #fff !important; font-weight: 600 !important; border-radius: 6px !important; padding: 4px 14px !important; }
			.dnt-ec-btn-del { color: #dc2626 !important; border-color: #fecaca !important; background: #fef2f2 !important; border-radius: 6px !important; }
			@media screen and (max-width: 782px) { .dnt-ec-grid-2 { grid-template-columns: 1fr; } }
		</style>

		<div class="dnt-ec-wrap">
			<div class="dnt-ec-note">
				<?php esc_html_e( 'নোট: ব্যানার ও ব্রেডক্রাম্ব Appearance → School Settings → পেইজেস থেকে সেট করা থাকলে স্বয়ংক্রিয়ভাবে লোড হবে; খালি থাকলে ডিফল্ট ব্যানার ব্যবহৃত হবে। ডান পাশে Sidebar দেখাবে।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. MAIN SECTION & INTRO -->
			<div class="dnt-ec-box">
				<h4 class="dnt-ec-box-title"><?php esc_html_e( '১. মূল শিরোনাম ও পরিচিতি (বাংলা / English)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-ec-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-ec-lang-col">
							<?php if ( $show_en ) : ?>
								<span class="dnt-ec-pill dnt-ec-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-ec-field">
								<label><?php esc_html_e( 'মূল শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_extra_main_heading_bn" value="<?php echo esc_attr( $data['main_heading_bn'] ); ?>">
							</div>
							<div class="dnt-ec-field">
								<label><?php esc_html_e( 'পরিচিতি বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_extra_intro_text_bn" rows="3"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_extra_main_heading_bn" value="<?php echo esc_attr( $data['main_heading_bn'] ); ?>">
						<input type="hidden" name="dnt_extra_intro_text_bn" value="<?php echo esc_attr( $data['intro_text_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-ec-lang-col">
							<?php if ( $show_bn ) : ?>
								<span class="dnt-ec-pill dnt-ec-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-ec-field">
								<label><?php esc_html_e( 'Main Heading (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_extra_main_heading_en" value="<?php echo esc_attr( $data['main_heading_en'] ); ?>">
							</div>
							<div class="dnt-ec-field">
								<label><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_extra_intro_text_en" rows="3"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_extra_main_heading_en" value="<?php echo esc_attr( $data['main_heading_en'] ); ?>">
						<input type="hidden" name="dnt_extra_intro_text_en" value="<?php echo esc_attr( $data['intro_text_en'] ); ?>">
					<?php endif; ?>
				</div>
			</div>

			<!-- 2. ACTIVE CLUBS REPEATER -->
			<div class="dnt-ec-box">
				<h4 class="dnt-ec-box-title"><?php esc_html_e( '২. সক্রিয় ক্লাবসমূহ (Clubs Repeater + Icon)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-ec-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom: 14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-ec-field">
							<label><?php esc_html_e( 'ক্লাব সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_extra_clubs_heading_bn" value="<?php echo esc_attr( $data['clubs_heading_bn'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_extra_clubs_heading_bn" value="<?php echo esc_attr( $data['clubs_heading_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-ec-field">
							<label><?php esc_html_e( 'Clubs Section Heading (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_extra_clubs_heading_en" value="<?php echo esc_attr( $data['clubs_heading_en'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_extra_clubs_heading_en" value="<?php echo esc_attr( $data['clubs_heading_en'] ); ?>">
					<?php endif; ?>
				</div>

				<div id="dnt-ec-clubs-list">
					<?php foreach ( $data['clubs'] as $index => $club ) : ?>
						<div class="dnt-ec-card dnt-ec-club-item">
							<div class="dnt-ec-card-top">
								<span class="dnt-ec-badge"><?php echo esc_html( sprintf( __( 'ক্লাব #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
								<div class="dnt-ec-icon-picker">
									<span class="dnt-ec-icon-preview">
										<i class="<?php echo esc_attr( '' !== $club['icon'] ? $club['icon'] : 'fa-solid fa-flask-vial' ); ?>"></i>
									</span>
									<div class="dnt-ec-field" style="flex:1;margin:0;">
										<label><?php esc_html_e( 'আইকন নির্বাচন করুন (Font Awesome)', 'devnahian-school-website' ); ?></label>
										<select name="dnt_extra_clubs[<?php echo esc_attr( $index ); ?>][icon]" class="dnt-ec-icon-select">
											<?php foreach ( $club_icons as $class_val => $label_text ) : ?>
												<option value="<?php echo esc_attr( $class_val ); ?>" <?php selected( $club['icon'], $class_val ); ?>>
													<?php echo esc_html( $label_text ); ?>
												</option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
								<button type="button" class="button dnt-ec-btn-del dnt-ec-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>

							<div class="dnt-ec-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-ec-lang-col">
										<?php if ( $show_en ) : ?>
											<span class="dnt-ec-pill dnt-ec-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
										<?php endif; ?>
										<div class="dnt-ec-field">
											<label><?php esc_html_e( 'ক্লাবের নাম (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_extra_clubs[<?php echo esc_attr( $index ); ?>][name_bn]" value="<?php echo esc_attr( $club['name_bn'] ); ?>">
										</div>
										<div class="dnt-ec-field">
											<label><?php esc_html_e( 'ক্লাবের বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
											<textarea name="dnt_extra_clubs[<?php echo esc_attr( $index ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $club['desc_bn'] ); ?></textarea>
										</div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_extra_clubs[<?php echo esc_attr( $index ); ?>][name_bn]" value="<?php echo esc_attr( $club['name_bn'] ); ?>">
									<input type="hidden" name="dnt_extra_clubs[<?php echo esc_attr( $index ); ?>][desc_bn]" value="<?php echo esc_attr( $club['desc_bn'] ); ?>">
								<?php endif; ?>

								<?php if ( $show_en ) : ?>
									<div class="dnt-ec-lang-col">
										<?php if ( $show_bn ) : ?>
											<span class="dnt-ec-pill dnt-ec-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
										<?php endif; ?>
										<div class="dnt-ec-field">
											<label><?php esc_html_e( 'Club Name (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_extra_clubs[<?php echo esc_attr( $index ); ?>][name_en]" value="<?php echo esc_attr( $club['name_en'] ); ?>">
										</div>
										<div class="dnt-ec-field">
											<label><?php esc_html_e( 'Club Description (English)', 'devnahian-school-website' ); ?></label>
											<textarea name="dnt_extra_clubs[<?php echo esc_attr( $index ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $club['desc_en'] ); ?></textarea>
										</div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_extra_clubs[<?php echo esc_attr( $index ); ?>][name_en]" value="<?php echo esc_attr( $club['name_en'] ); ?>">
									<input type="hidden" name="dnt_extra_clubs[<?php echo esc_attr( $index ); ?>][desc_en]" value="<?php echo esc_attr( $club['desc_en'] ); ?>">
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-ec-btn-add" id="dnt-ec-add-club"><?php esc_html_e( '+ নতুন ক্লাব যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 3. ANNUAL EVENTS CALENDAR REPEATER -->
			<div class="dnt-ec-box">
				<h4 class="dnt-ec-box-title"><?php esc_html_e( '৩. বার্ষিক ইভেন্ট ক্যালেন্ডার (Events Table Repeater)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-ec-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom: 14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-ec-field">
							<label><?php esc_html_e( 'ইভেন্ট সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_extra_events_heading_bn" value="<?php echo esc_attr( $data['events_heading_bn'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_extra_events_heading_bn" value="<?php echo esc_attr( $data['events_heading_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-ec-field">
							<label><?php esc_html_e( 'Events Section Heading (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_extra_events_heading_en" value="<?php echo esc_attr( $data['events_heading_en'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_extra_events_heading_en" value="<?php echo esc_attr( $data['events_heading_en'] ); ?>">
					<?php endif; ?>
				</div>

				<div id="dnt-ec-events-list">
					<?php foreach ( $data['events'] as $index => $ev ) : ?>
						<div class="dnt-ec-card dnt-ec-event-item">
							<div class="dnt-ec-card-top">
								<span class="dnt-ec-badge"><?php echo esc_html( sprintf( __( 'ইভেন্ট #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
								<label class="dnt-ec-check-inline">
									<input type="checkbox" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][highlight]" value="1" <?php checked( $ev['highlight'] ?? '0', '1' ); ?>>
									<span><?php esc_html_e( 'হাইলাইট সারি (Highlight Row)', 'devnahian-school-website' ); ?></span>
								</label>
								<button type="button" class="button dnt-ec-btn-del dnt-ec-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>

							<div class="dnt-ec-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-ec-lang-col">
										<?php if ( $show_en ) : ?>
											<span class="dnt-ec-pill dnt-ec-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
										<?php endif; ?>
										<div class="dnt-ec-field">
											<label><?php esc_html_e( 'ইভেন্টের নাম (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][name_bn]" value="<?php echo esc_attr( $ev['name_bn'] ); ?>">
										</div>
										<div class="dnt-ec-field">
											<label><?php esc_html_e( 'সময়কাল (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][time_bn]" value="<?php echo esc_attr( $ev['time_bn'] ); ?>">
										</div>
										<div class="dnt-ec-field">
											<label><?php esc_html_e( 'অংশগ্রহণকারী (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][part_bn]" value="<?php echo esc_attr( $ev['part_bn'] ); ?>">
										</div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][name_bn]" value="<?php echo esc_attr( $ev['name_bn'] ); ?>">
									<input type="hidden" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][time_bn]" value="<?php echo esc_attr( $ev['time_bn'] ); ?>">
									<input type="hidden" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][part_bn]" value="<?php echo esc_attr( $ev['part_bn'] ); ?>">
								<?php endif; ?>

								<?php if ( $show_en ) : ?>
									<div class="dnt-ec-lang-col">
										<?php if ( $show_bn ) : ?>
											<span class="dnt-ec-pill dnt-ec-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
										<?php endif; ?>
										<div class="dnt-ec-field">
											<label><?php esc_html_e( 'Event Name (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][name_en]" value="<?php echo esc_attr( $ev['name_en'] ); ?>">
										</div>
										<div class="dnt-ec-field">
											<label><?php esc_html_e( 'Schedule / Period (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][time_en]" value="<?php echo esc_attr( $ev['time_en'] ); ?>">
										</div>
										<div class="dnt-ec-field">
											<label><?php esc_html_e( 'Participants (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][part_en]" value="<?php echo esc_attr( $ev['part_en'] ); ?>">
										</div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][name_en]" value="<?php echo esc_attr( $ev['name_en'] ); ?>">
									<input type="hidden" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][time_en]" value="<?php echo esc_attr( $ev['time_en'] ); ?>">
									<input type="hidden" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][part_en]" value="<?php echo esc_attr( $ev['part_en'] ); ?>">
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-ec-btn-add" id="dnt-ec-add-event"><?php esc_html_e( '+ নতুন ইভেন্ট যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 4. ACHIEVEMENTS TIMELINE REPEATER -->
			<div class="dnt-ec-box" style="margin-bottom:0;">
				<h4 class="dnt-ec-box-title"><?php esc_html_e( '৪. সাফল্যের সংক্ষিপ্ত ঝলক (Achievements Repeater + Icon)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-ec-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom: 14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-ec-lang-col">
							<?php if ( $show_en ) : ?>
								<span class="dnt-ec-pill dnt-ec-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-ec-field">
								<label><?php esc_html_e( 'সাফল্য সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_extra_ach_heading_bn" value="<?php echo esc_attr( $data['ach_heading_bn'] ); ?>">
							</div>
							<div class="dnt-ec-field">
								<label><?php esc_html_e( 'ভূমিকা বাক্য (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_extra_ach_intro_bn" rows="2"><?php echo esc_textarea( $data['ach_intro_bn'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_extra_ach_heading_bn" value="<?php echo esc_attr( $data['ach_heading_bn'] ); ?>">
						<input type="hidden" name="dnt_extra_ach_intro_bn" value="<?php echo esc_attr( $data['ach_intro_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-ec-lang-col">
							<?php if ( $show_bn ) : ?>
								<span class="dnt-ec-pill dnt-ec-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-ec-field">
								<label><?php esc_html_e( 'Achievements Section Heading (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_extra_ach_heading_en" value="<?php echo esc_attr( $data['ach_heading_en'] ); ?>">
							</div>
							<div class="dnt-ec-field">
								<label><?php esc_html_e( 'Intro Sentence (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_extra_ach_intro_en" rows="2"><?php echo esc_textarea( $data['ach_intro_en'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_extra_ach_heading_en" value="<?php echo esc_attr( $data['ach_heading_en'] ); ?>">
						<input type="hidden" name="dnt_extra_ach_intro_en" value="<?php echo esc_attr( $data['ach_intro_en'] ); ?>">
					<?php endif; ?>
				</div>

				<div id="dnt-ec-ach-list">
					<?php foreach ( $data['achievements'] as $index => $ach ) : ?>
						<div class="dnt-ec-card dnt-ec-ach-item">
							<div class="dnt-ec-card-top">
								<span class="dnt-ec-badge"><?php echo esc_html( sprintf( __( 'সাফল্য #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
								<div class="dnt-ec-icon-picker">
									<span class="dnt-ec-icon-preview">
										<i class="<?php echo esc_attr( '' !== $ach['icon'] ? $ach['icon'] : 'fa-solid fa-award' ); ?>"></i>
									</span>
									<div class="dnt-ec-field" style="flex:1;margin:0;">
										<label><?php esc_html_e( 'আইকন নির্বাচন করুন (Font Awesome)', 'devnahian-school-website' ); ?></label>
										<select name="dnt_extra_achievements[<?php echo esc_attr( $index ); ?>][icon]" class="dnt-ec-icon-select">
											<?php foreach ( $ach_icons as $class_val => $label_text ) : ?>
												<option value="<?php echo esc_attr( $class_val ); ?>" <?php selected( $ach['icon'], $class_val ); ?>>
													<?php echo esc_html( $label_text ); ?>
												</option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
								<button type="button" class="button dnt-ec-btn-del dnt-ec-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>

							<div class="dnt-ec-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-ec-lang-col">
										<?php if ( $show_en ) : ?>
											<span class="dnt-ec-pill dnt-ec-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
										<?php endif; ?>
										<div class="dnt-ec-field">
											<label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_extra_achievements[<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $ach['title_bn'] ); ?>">
										</div>
										<div class="dnt-ec-field">
											<label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
											<textarea name="dnt_extra_achievements[<?php echo esc_attr( $index ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $ach['desc_bn'] ); ?></textarea>
										</div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_extra_achievements[<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $ach['title_bn'] ); ?>">
									<input type="hidden" name="dnt_extra_achievements[<?php echo esc_attr( $index ); ?>][desc_bn]" value="<?php echo esc_attr( $ach['desc_bn'] ); ?>">
								<?php endif; ?>

								<?php if ( $show_en ) : ?>
									<div class="dnt-ec-lang-col">
										<?php if ( $show_bn ) : ?>
											<span class="dnt-ec-pill dnt-ec-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
										<?php endif; ?>
										<div class="dnt-ec-field">
											<label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_extra_achievements[<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $ach['title_en'] ); ?>">
										</div>
										<div class="dnt-ec-field">
											<label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label>
											<textarea name="dnt_extra_achievements[<?php echo esc_attr( $index ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $ach['desc_en'] ); ?></textarea>
										</div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_extra_achievements[<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $ach['title_en'] ); ?>">
									<input type="hidden" name="dnt_extra_achievements[<?php echo esc_attr( $index ); ?>][desc_en]" value="<?php echo esc_attr( $ach['desc_en'] ); ?>">
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-ec-btn-add" id="dnt-ec-add-ach"><?php esc_html_e( '+ নতুন সাফল্য যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>
		</div>

		<script>
		jQuery(function($) {
			var clubOptsHtml = <?php echo wp_json_encode( $club_opts ); ?>;
			var achOptsHtml = <?php echo wp_json_encode( $ach_opts ); ?>;
			var langMode = <?php echo wp_json_encode( $lang_mode ); ?>;
			var showBn = (langMode !== 'en_only');
			var showEn = (langMode !== 'bn_only');
			var clubIdx = $('#dnt-ec-clubs-list .dnt-ec-club-item').length;
			var eventIdx = $('#dnt-ec-events-list .dnt-ec-event-item').length;
			var achIdx = $('#dnt-ec-ach-list .dnt-ec-ach-item').length;

			function buildClubCols(i) {
				var html = '<div class="dnt-ec-grid-2' + (!(showBn && showEn) ? ' is-single' : '') + '">';
				if (showBn) {
					html += '<div class="dnt-ec-lang-col">' +
						(showEn ? '<span class="dnt-ec-pill dnt-ec-pill-bn">বাংলা (Primary)</span>' : '') +
						'<div class="dnt-ec-field"><label>ক্লাবের নাম (বাংলা)</label><input type="text" name="dnt_extra_clubs[' + i + '][name_bn]"></div>' +
						'<div class="dnt-ec-field"><label>ক্লাবের বিবরণ (বাংলা)</label><textarea name="dnt_extra_clubs[' + i + '][desc_bn]" rows="2"></textarea></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="dnt_extra_clubs[' + i + '][name_bn]" value="">' +
						'<input type="hidden" name="dnt_extra_clubs[' + i + '][desc_bn]" value="">';
				}
				if (showEn) {
					html += '<div class="dnt-ec-lang-col">' +
						(showBn ? '<span class="dnt-ec-pill dnt-ec-pill-en">English (Secondary)</span>' : '') +
						'<div class="dnt-ec-field"><label>Club Name (English)</label><input type="text" name="dnt_extra_clubs[' + i + '][name_en]"></div>' +
						'<div class="dnt-ec-field"><label>Club Description (English)</label><textarea name="dnt_extra_clubs[' + i + '][desc_en]" rows="2"></textarea></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="dnt_extra_clubs[' + i + '][name_en]" value="">' +
						'<input type="hidden" name="dnt_extra_clubs[' + i + '][desc_en]" value="">';
				}
				html += '</div>';
				return html;
			}

			function buildEventCols(i) {
				var html = '<div class="dnt-ec-grid-2' + (!(showBn && showEn) ? ' is-single' : '') + '">';
				if (showBn) {
					html += '<div class="dnt-ec-lang-col">' +
						(showEn ? '<span class="dnt-ec-pill dnt-ec-pill-bn">বাংলা (Primary)</span>' : '') +
						'<div class="dnt-ec-field"><label>ইভেন্টের নাম (বাংলা)</label><input type="text" name="dnt_extra_events[' + i + '][name_bn]"></div>' +
						'<div class="dnt-ec-field"><label>সময়কাল (বাংলা)</label><input type="text" name="dnt_extra_events[' + i + '][time_bn]"></div>' +
						'<div class="dnt-ec-field"><label>অংশগ্রহণকারী (বাংলা)</label><input type="text" name="dnt_extra_events[' + i + '][part_bn]"></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="dnt_extra_events[' + i + '][name_bn]" value="">' +
						'<input type="hidden" name="dnt_extra_events[' + i + '][time_bn]" value="">' +
						'<input type="hidden" name="dnt_extra_events[' + i + '][part_bn]" value="">';
				}
				if (showEn) {
					html += '<div class="dnt-ec-lang-col">' +
						(showBn ? '<span class="dnt-ec-pill dnt-ec-pill-en">English (Secondary)</span>' : '') +
						'<div class="dnt-ec-field"><label>Event Name (English)</label><input type="text" name="dnt_extra_events[' + i + '][name_en]"></div>' +
						'<div class="dnt-ec-field"><label>Schedule / Period (English)</label><input type="text" name="dnt_extra_events[' + i + '][time_en]"></div>' +
						'<div class="dnt-ec-field"><label>Participants (English)</label><input type="text" name="dnt_extra_events[' + i + '][part_en]"></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="dnt_extra_events[' + i + '][name_en]" value="">' +
						'<input type="hidden" name="dnt_extra_events[' + i + '][time_en]" value="">' +
						'<input type="hidden" name="dnt_extra_events[' + i + '][part_en]" value="">';
				}
				html += '</div>';
				return html;
			}

			function buildAchCols(i) {
				var html = '<div class="dnt-ec-grid-2' + (!(showBn && showEn) ? ' is-single' : '') + '">';
				if (showBn) {
					html += '<div class="dnt-ec-lang-col">' +
						(showEn ? '<span class="dnt-ec-pill dnt-ec-pill-bn">বাংলা (Primary)</span>' : '') +
						'<div class="dnt-ec-field"><label>শিরোনাম (বাংলা)</label><input type="text" name="dnt_extra_achievements[' + i + '][title_bn]"></div>' +
						'<div class="dnt-ec-field"><label>বিবরণ (বাংলা)</label><textarea name="dnt_extra_achievements[' + i + '][desc_bn]" rows="2"></textarea></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="dnt_extra_achievements[' + i + '][title_bn]" value="">' +
						'<input type="hidden" name="dnt_extra_achievements[' + i + '][desc_bn]" value="">';
				}
				if (showEn) {
					html += '<div class="dnt-ec-lang-col">' +
						(showBn ? '<span class="dnt-ec-pill dnt-ec-pill-en">English (Secondary)</span>' : '') +
						'<div class="dnt-ec-field"><label>Title (English)</label><input type="text" name="dnt_extra_achievements[' + i + '][title_en]"></div>' +
						'<div class="dnt-ec-field"><label>Description (English)</label><textarea name="dnt_extra_achievements[' + i + '][desc_en]" rows="2"></textarea></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="dnt_extra_achievements[' + i + '][title_en]" value="">' +
						'<input type="hidden" name="dnt_extra_achievements[' + i + '][desc_en]" value="">';
				}
				html += '</div>';
				return html;
			}

			$(document).on('change', '.dnt-ec-icon-select', function() {
				var cls = $(this).val() || 'fa-solid fa-star';
				$(this).closest('.dnt-ec-icon-picker').find('.dnt-ec-icon-preview i').attr('class', cls);
			});

			$('#dnt-ec-add-club').on('click', function() {
				var i = clubIdx++;
				var num = $('#dnt-ec-clubs-list .dnt-ec-club-item').length + 1;
				$('#dnt-ec-clubs-list').append(
					'<div class="dnt-ec-card dnt-ec-club-item">' +
						'<div class="dnt-ec-card-top">' +
							'<span class="dnt-ec-badge">ক্লাব #' + num + '</span>' +
							'<div class="dnt-ec-icon-picker">' +
								'<span class="dnt-ec-icon-preview"><i class="fa-solid fa-flask-vial"></i></span>' +
								'<div class="dnt-ec-field" style="flex:1;margin:0;">' +
									'<label>আইকন নির্বাচন করুন (Font Awesome)</label>' +
									'<select name="dnt_extra_clubs[' + i + '][icon]" class="dnt-ec-icon-select">' + clubOptsHtml + '</select>' +
								'</div>' +
							'</div>' +
							'<button type="button" class="button dnt-ec-btn-del dnt-ec-remove">মুছুন</button>' +
						'</div>' +
						buildClubCols(i) +
					'</div>'
				);
			});

			$('#dnt-ec-add-event').on('click', function() {
				var i = eventIdx++;
				var num = $('#dnt-ec-events-list .dnt-ec-event-item').length + 1;
				$('#dnt-ec-events-list').append(
					'<div class="dnt-ec-card dnt-ec-event-item">' +
						'<div class="dnt-ec-card-top">' +
							'<span class="dnt-ec-badge">ইভেন্ট #' + num + '</span>' +
							'<label class="dnt-ec-check-inline"><input type="checkbox" name="dnt_extra_events[' + i + '][highlight]" value="1"><span>হাইলাইট সারি (Highlight Row)</span></label>' +
							'<button type="button" class="button dnt-ec-btn-del dnt-ec-remove">মুছুন</button>' +
						'</div>' +
						buildEventCols(i) +
					'</div>'
				);
			});

			$('#dnt-ec-add-ach').on('click', function() {
				var i = achIdx++;
				var num = $('#dnt-ec-ach-list .dnt-ec-ach-item').length + 1;
				$('#dnt-ec-ach-list').append(
					'<div class="dnt-ec-card dnt-ec-ach-item">' +
						'<div class="dnt-ec-card-top">' +
							'<span class="dnt-ec-badge">সাফল্য #' + num + '</span>' +
							'<div class="dnt-ec-icon-picker">' +
								'<span class="dnt-ec-icon-preview"><i class="fa-solid fa-award"></i></span>' +
								'<div class="dnt-ec-field" style="flex:1;margin:0;">' +
									'<label>আইকন নির্বাচন করুন (Font Awesome)</label>' +
									'<select name="dnt_extra_achievements[' + i + '][icon]" class="dnt-ec-icon-select">' + achOptsHtml + '</select>' +
								'</div>' +
							'</div>' +
							'<button type="button" class="button dnt-ec-btn-del dnt-ec-remove">মুছুন</button>' +
						'</div>' +
						buildAchCols(i) +
					'</div>'
				);
			});

			$(document).on('click', '.dnt-ec-remove', function() {
				$(this).closest('.dnt-ec-card').remove();
			});
		});
		</script>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_extra_metabox' ) ) {
	/**
	 * Save bilingual Template Extra Curricullam meta box fields only when assigned.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_save_template_extra_metabox( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST['devnahian_template_extra_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_extra_nonce'] ) ), 'devnahian_save_template_extra_meta_action' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		if ( ! devnahian_is_extra_template_assigned( $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, '_dnt_extra_main_heading_bn', isset( $_POST['dnt_extra_main_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_extra_main_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_extra_main_heading_en', isset( $_POST['dnt_extra_main_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_extra_main_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_extra_intro_text_bn', isset( $_POST['dnt_extra_intro_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_extra_intro_text_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_extra_intro_text_en', isset( $_POST['dnt_extra_intro_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_extra_intro_text_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_extra_clubs_heading_bn', isset( $_POST['dnt_extra_clubs_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_extra_clubs_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_extra_clubs_heading_en', isset( $_POST['dnt_extra_clubs_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_extra_clubs_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_extra_events_heading_bn', isset( $_POST['dnt_extra_events_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_extra_events_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_extra_events_heading_en', isset( $_POST['dnt_extra_events_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_extra_events_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_extra_ach_heading_bn', isset( $_POST['dnt_extra_ach_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_extra_ach_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_extra_ach_heading_en', isset( $_POST['dnt_extra_ach_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_extra_ach_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_extra_ach_intro_bn', isset( $_POST['dnt_extra_ach_intro_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_extra_ach_intro_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_extra_ach_intro_en', isset( $_POST['dnt_extra_ach_intro_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_extra_ach_intro_en'] ) ) : '' );

		$allowed_club_icons = array_keys( devnahian_get_extra_club_icons() );
		$clean_clubs        = array();
		if ( isset( $_POST['dnt_extra_clubs'] ) && is_array( $_POST['dnt_extra_clubs'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_extra_clubs'] ) as $club ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $club ) ) {
					continue;
				}
				$icon    = isset( $club['icon'] ) ? sanitize_text_field( (string) $club['icon'] ) : '';
				$icon    = in_array( $icon, $allowed_club_icons, true ) ? $icon : '';
				$name_bn = isset( $club['name_bn'] ) ? sanitize_text_field( (string) $club['name_bn'] ) : '';
				$name_en = isset( $club['name_en'] ) ? sanitize_text_field( (string) $club['name_en'] ) : '';
				$desc_bn = isset( $club['desc_bn'] ) ? sanitize_textarea_field( (string) $club['desc_bn'] ) : '';
				$desc_en = isset( $club['desc_en'] ) ? sanitize_textarea_field( (string) $club['desc_en'] ) : '';
				if ( '' !== $icon || '' !== $name_bn || '' !== $name_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_clubs[] = array(
						'icon'    => $icon,
						'name_bn' => $name_bn,
						'name_en' => $name_en,
						'desc_bn' => $desc_bn,
						'desc_en' => $desc_en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_extra_clubs', $clean_clubs );

		$clean_events = array();
		if ( isset( $_POST['dnt_extra_events'] ) && is_array( $_POST['dnt_extra_events'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_extra_events'] ) as $ev ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $ev ) ) {
					continue;
				}
				$name_bn = isset( $ev['name_bn'] ) ? sanitize_text_field( (string) $ev['name_bn'] ) : '';
				$name_en = isset( $ev['name_en'] ) ? sanitize_text_field( (string) $ev['name_en'] ) : '';
				$time_bn = isset( $ev['time_bn'] ) ? sanitize_text_field( (string) $ev['time_bn'] ) : '';
				$time_en = isset( $ev['time_en'] ) ? sanitize_text_field( (string) $ev['time_en'] ) : '';
				$part_bn = isset( $ev['part_bn'] ) ? sanitize_text_field( (string) $ev['part_bn'] ) : '';
				$part_en = isset( $ev['part_en'] ) ? sanitize_text_field( (string) $ev['part_en'] ) : '';
				$high    = ! empty( $ev['highlight'] ) ? '1' : '0';
				if ( '' !== $name_bn || '' !== $name_en || '' !== $time_bn || '' !== $time_en || '' !== $part_bn || '' !== $part_en ) {
					$clean_events[] = array(
						'name_bn'   => $name_bn,
						'name_en'   => $name_en,
						'time_bn'   => $time_bn,
						'time_en'   => $time_en,
						'part_bn'   => $part_bn,
						'part_en'   => $part_en,
						'highlight' => $high,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_extra_events', $clean_events );

		$allowed_ach_icons = array_keys( devnahian_get_extra_achievement_icons() );
		$clean_ach         = array();
		if ( isset( $_POST['dnt_extra_achievements'] ) && is_array( $_POST['dnt_extra_achievements'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_extra_achievements'] ) as $ach ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $ach ) ) {
					continue;
				}
				$icon     = isset( $ach['icon'] ) ? sanitize_text_field( (string) $ach['icon'] ) : '';
				$icon     = in_array( $icon, $allowed_ach_icons, true ) ? $icon : '';
				$title_bn = isset( $ach['title_bn'] ) ? sanitize_text_field( (string) $ach['title_bn'] ) : '';
				$title_en = isset( $ach['title_en'] ) ? sanitize_text_field( (string) $ach['title_en'] ) : '';
				$desc_bn  = isset( $ach['desc_bn'] ) ? sanitize_textarea_field( (string) $ach['desc_bn'] ) : '';
				$desc_en  = isset( $ach['desc_en'] ) ? sanitize_textarea_field( (string) $ach['desc_en'] ) : '';
				if ( '' !== $icon || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_ach[] = array(
						'icon'     => $icon,
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'desc_bn'  => $desc_bn,
						'desc_en'  => $desc_en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_extra_achievements', $clean_ach );
	}
	add_action( 'save_post_page', 'devnahian_save_template_extra_metabox' );
}