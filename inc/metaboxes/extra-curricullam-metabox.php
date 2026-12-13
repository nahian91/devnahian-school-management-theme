<?php
/**
 * Bilingual Template Extra Curricullam Metaboxes (Intro, Clubs Repeater, Events Repeater & Achievements Repeater).
 * File: inc/page-extra-curricullam-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_is_extra_template_assigned' ) ) {
	/**
	 * Check if Template Extra Curricullam is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_extra_template_assigned( $post_id ) {
		return devnahian_mb_is_template_assigned(
			$post_id,
			array(
				'template-extra-curricullam.php',
				'extra-curricullam.php',
				'template-extra-curriculum.php',
				'extra-curriculum.php',
			),
			'curricul'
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
		return devnahian_mb_pick_bilingual( $bn_val, $en_val );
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
			''                    => __( '-- আইকন নির্বাচন করুন (Select Icon) --', 'devnahian-school-website' ),
			'fa-solid fa-flask-vial' => __( 'Science Club / সায়েন্স ক্লাব (Flask Vial)', 'devnahian-school-website' ),
			'fa-solid fa-pen-nib'    => __( 'Debating Club / ডিবেটিং ক্লাব (Pen Nib)', 'devnahian-school-website' ),
			'fa-solid fa-camera'     => __( 'Photo & Media Club / ফটো ও মিডিয়া ক্লাব (Camera)', 'devnahian-school-website' ),
			'fa-solid fa-music'      => __( 'Cultural & Music / সাংস্কৃতিক ও সংগীত (Music)', 'devnahian-school-website' ),
			'fa-solid fa-futbol'     => __( 'Sports & Games / ক্রীড়া ও খেলাধুলা (Football)', 'devnahian-school-website' ),
			'fa-solid fa-robot'      => __( 'Robotics & ICT / রোবটিক্স ও আইসিটি (Robot)', 'devnahian-school-website' ),
			'fa-solid fa-compass'    => __( 'Scouts & Leadership / স্কাউট ও নেতৃত্ব (Compass)', 'devnahian-school-website' ),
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
			''                   => __( '-- আইকন নির্বাচন করুন (Select Icon) --', 'devnahian-school-website' ),
			'fa-solid fa-award'  => __( 'Award & Olympiad / অলিম্পিয়াড ও পুরস্কার (Award)', 'devnahian-school-website' ),
			'fa-solid fa-trophy' => __( 'Trophy & Scout Medal / ট্রফি ও মেডেল (Trophy)', 'devnahian-school-website' ),
			'fa-solid fa-medal'  => __( 'Medal / পদক (Medal)', 'devnahian-school-website' ),
			'fa-solid fa-star'   => __( 'Special Honor / বিশেষ সম্মাননা (Star)', 'devnahian-school-website' ),
		);
	}
}

if ( ! function_exists( 'devnahian_extra_sanitize_icon_items' ) ) {
	/**
	 * Sanitize icon-backed bilingual repeater items (clubs or achievements).
	 *
	 * @param mixed         $raw_items     Raw repeater array.
	 * @param array<string> $allowed_icons Allowed icon class keys.
	 * @param string        $name_key      Title key name ('name' or 'title').
	 * @return array<int, array<string, string>>
	 */
	function devnahian_extra_sanitize_icon_items( $raw_items, $allowed_icons, $name_key = 'name' ) {
		$clean = array();
		if ( ! is_array( $raw_items ) ) {
			return $clean;
		}
		foreach ( $raw_items as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$icon    = isset( $item['icon'] ) ? sanitize_text_field( (string) $item['icon'] ) : '';
			$icon    = in_array( $icon, $allowed_icons, true ) ? $icon : '';
			$t_bn    = sanitize_text_field( (string) ( $item[ $name_key . '_bn' ] ?? '' ) );
			$t_en    = sanitize_text_field( (string) ( $item[ $name_key . '_en' ] ?? '' ) );
			$desc_bn = sanitize_textarea_field( (string) ( $item['desc_bn'] ?? '' ) );
			$desc_en = sanitize_textarea_field( (string) ( $item['desc_en'] ?? '' ) );

			if ( '' !== $icon || '' !== $t_bn || '' !== $t_en || '' !== $desc_bn || '' !== $desc_en ) {
				$clean[] = array(
					'icon'                 => $icon,
					$name_key . '_bn'      => $t_bn,
					$name_key . '_en'      => $t_en,
					'desc_bn'              => $desc_bn,
					'desc_en'              => $desc_en,
				);
			}
		}
		return $clean;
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

		$events       = array();
		$events_saved = get_post_meta( $post_id, '_dnt_extra_events', true );
		if ( is_array( $events_saved ) ) {
			foreach ( $events_saved as $ev ) {
				if ( ! is_array( $ev ) ) {
					continue;
				}
				$name_bn = sanitize_text_field( (string) ( $ev['name_bn'] ?? '' ) );
				$name_en = sanitize_text_field( (string) ( $ev['name_en'] ?? '' ) );
				$time_bn = sanitize_text_field( (string) ( $ev['time_bn'] ?? '' ) );
				$time_en = sanitize_text_field( (string) ( $ev['time_en'] ?? '' ) );
				$part_bn = sanitize_text_field( (string) ( $ev['part_bn'] ?? '' ) );
				$part_en = sanitize_text_field( (string) ( $ev['part_en'] ?? '' ) );
				$high    = ! empty( $ev['highlight'] ) ? '1' : '0';

				if ( '' !== $name_bn || '' !== $name_en || '' !== $time_bn || '' !== $time_en || '' !== $part_bn || '' !== $part_en ) {
					$events[] = compact( 'name_bn', 'name_en', 'time_bn', 'time_en', 'part_bn', 'part_en' ) + array( 'highlight' => $high );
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
			'clubs'             => devnahian_extra_sanitize_icon_items( get_post_meta( $post_id, '_dnt_extra_clubs', true ), array_keys( devnahian_get_extra_club_icons() ), 'name' ),
			'events_heading_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_extra_events_heading_bn', true ) ),
			'events_heading_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_extra_events_heading_en', true ) ),
			'events'            => $events,
			'ach_heading_bn'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_extra_ach_heading_bn', true ) ),
			'ach_heading_en'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_extra_ach_heading_en', true ) ),
			'ach_intro_bn'      => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_extra_ach_intro_bn', true ) ),
			'ach_intro_en'      => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_extra_ach_intro_en', true ) ),
			'achievements'      => devnahian_extra_sanitize_icon_items( get_post_meta( $post_id, '_dnt_extra_achievements', true ), array_keys( devnahian_get_extra_achievement_icons() ), 'title' ),
		);
	}
}

add_action(
	'add_meta_boxes_page',
	static function () {
		if ( ! devnahian_is_extra_template_assigned( devnahian_mb_get_current_page_id() ) ) {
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
);

add_action(
	'admin_enqueue_scripts',
	static function ( $hook_suffix ) {
		if ( in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) && devnahian_is_extra_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			devnahian_mb_enqueue_shared_assets( false, true );
		}
	}
);

if ( ! function_exists( 'devnahian_render_template_extra_metabox' ) ) {
	/**
	 * Render bilingual Template Extra Curricullam meta box fields and repeaters.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_extra_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_extra_meta_action', 'devnahian_template_extra_nonce' );
		$lang_mode  = devnahian_mb_get_lang_mode();
		$show_bn    = ( 'en_only' !== $lang_mode );
		$show_en    = ( 'bn_only' !== $lang_mode );
		$grid_cls   = ( $show_bn && $show_en ) ? 'dnt-mb-grid-2' : 'dnt-mb-grid-2 is-single';
		$data       = devnahian_get_template_extra_meta( $post->ID );
		$club_icons = devnahian_get_extra_club_icons();
		$ach_icons  = devnahian_get_extra_achievement_icons();
		?>
		<div class="dnt-mb-wrap">
			<div class="dnt-mb-note">
				<?php esc_html_e( 'নোট: ব্যানার ও ব্রেডক্রাম্ব Appearance → School Settings → পেইজেস থেকে সেট করা থাকলে স্বয়ংক্রিয়ভাবে লোড হবে; খালি থাকলে ডিফল্ট ব্যানার ব্যবহৃত হবে। ডান পাশে Sidebar দেখাবে।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. MAIN SECTION & INTRO -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '১. মূল শিরোনাম ও পরিচিতি (বাংলা / English)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'মূল শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_main_heading_bn" value="<?php echo esc_attr( $data['main_heading_bn'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'পরিচিতি বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_extra_intro_text_bn" rows="3"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
					<?php if ( $show_en ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Main Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_main_heading_en" value="<?php echo esc_attr( $data['main_heading_en'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_extra_intro_text_en" rows="3"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<!-- 2. ACTIVE CLUBS REPEATER -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '২. সক্রিয় ক্লাবসমূহ (Clubs Repeater + Icon)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mb-md">
					<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'ক্লাব সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_clubs_heading_bn" value="<?php echo esc_attr( $data['clubs_heading_bn'] ); ?>"></div><?php endif; ?>
					<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Clubs Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_clubs_heading_en" value="<?php echo esc_attr( $data['clubs_heading_en'] ); ?>"></div><?php endif; ?>
				</div>

				<div id="dnt-ec-clubs-list">
					<?php foreach ( $data['clubs'] as $index => $club ) : ?>
						<div class="dnt-mb-card">
							<div class="dnt-mb-card-top">
								<span class="dnt-mb-badge"><?php echo esc_html( sprintf( __( 'ক্লাব #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
								<div class="dnt-mb-icon-picker">
									<span class="dnt-mb-icon-preview"><i class="<?php echo esc_attr( '' !== $club['icon'] ? $club['icon'] : 'fa-solid fa-flask-vial' ); ?>"></i></span>
									<div class="dnt-mb-field dnt-mb-flex-1"><select name="dnt_extra_clubs[<?php echo esc_attr( $index ); ?>][icon]" class="dnt-mb-icon-select" data-default-icon="fa-solid fa-flask-vial"><?php echo devnahian_mb_render_icon_options( $club_icons, $club['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select></div>
								</div>
								<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>
							<div class="<?php echo esc_attr( $grid_cls ); ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-mb-lang-col">
										<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'ক্লাবের নাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_clubs[<?php echo esc_attr( $index ); ?>][name_bn]" value="<?php echo esc_attr( $club['name_bn'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'ক্লাবের বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_extra_clubs[<?php echo esc_attr( $index ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $club['desc_bn'] ); ?></textarea></div>
									</div>
								<?php endif; ?>
								<?php if ( $show_en ) : ?>
									<div class="dnt-mb-lang-col">
										<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'Club Name (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_clubs[<?php echo esc_attr( $index ); ?>][name_en]" value="<?php echo esc_attr( $club['name_en'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'Club Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_extra_clubs[<?php echo esc_attr( $index ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $club['desc_en'] ); ?></textarea></div>
									</div>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-ec-clubs-list" data-tpl="#dnt-ec-club-tpl"><?php esc_html_e( '+ নতুন ক্লাব যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 3. ANNUAL EVENTS CALENDAR REPEATER -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '৩. বার্ষিক ইভেন্ট ক্যালেন্ডার (Events Table Repeater)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mb-md">
					<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'ইভেন্ট সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_events_heading_bn" value="<?php echo esc_attr( $data['events_heading_bn'] ); ?>"></div><?php endif; ?>
					<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Events Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_events_heading_en" value="<?php echo esc_attr( $data['events_heading_en'] ); ?>"></div><?php endif; ?>
				</div>

				<div id="dnt-ec-events-list">
					<?php foreach ( $data['events'] as $index => $ev ) : ?>
						<div class="dnt-mb-card">
							<div class="dnt-mb-card-top">
								<span class="dnt-mb-badge"><?php echo esc_html( sprintf( __( 'ইভেন্ট #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
								<label><input type="checkbox" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][highlight]" value="1" <?php checked( $ev['highlight'] ?? '0', '1' ); ?>> <?php esc_html_e( 'হাইলাইট সারি (Highlight Row)', 'devnahian-school-website' ); ?></label>
								<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>
							<div class="<?php echo esc_attr( $grid_cls ); ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-mb-lang-col">
										<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'ইভেন্টের নাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][name_bn]" value="<?php echo esc_attr( $ev['name_bn'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'সময়কাল (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][time_bn]" value="<?php echo esc_attr( $ev['time_bn'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'অংশগ্রহণকারী (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][part_bn]" value="<?php echo esc_attr( $ev['part_bn'] ); ?>"></div>
									</div>
								<?php endif; ?>
								<?php if ( $show_en ) : ?>
									<div class="dnt-mb-lang-col">
										<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'Event Name (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][name_en]" value="<?php echo esc_attr( $ev['name_en'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'Schedule / Period (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][time_en]" value="<?php echo esc_attr( $ev['time_en'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'Participants (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_events[<?php echo esc_attr( $index ); ?>][part_en]" value="<?php echo esc_attr( $ev['part_en'] ); ?>"></div>
									</div>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-ec-events-list" data-tpl="#dnt-ec-event-tpl"><?php esc_html_e( '+ নতুন ইভেন্ট যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 4. ACHIEVEMENTS TIMELINE REPEATER -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '৪. সাফল্যের সংক্ষিপ্ত ঝলক (Achievements Repeater + Icon)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mb-md">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'সাফল্য সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_ach_heading_bn" value="<?php echo esc_attr( $data['ach_heading_bn'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'ভূমিকা বাক্য (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_extra_ach_intro_bn" rows="2"><?php echo esc_textarea( $data['ach_intro_bn'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
					<?php if ( $show_en ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Achievements Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_ach_heading_en" value="<?php echo esc_attr( $data['ach_heading_en'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Intro Sentence (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_extra_ach_intro_en" rows="2"><?php echo esc_textarea( $data['ach_intro_en'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
				</div>

				<div id="dnt-ec-ach-list">
					<?php foreach ( $data['achievements'] as $index => $ach ) : ?>
						<div class="dnt-mb-card">
							<div class="dnt-mb-card-top">
								<span class="dnt-mb-badge"><?php echo esc_html( sprintf( __( 'সাফল্য #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
								<div class="dnt-mb-icon-picker">
									<span class="dnt-mb-icon-preview"><i class="<?php echo esc_attr( '' !== $ach['icon'] ? $ach['icon'] : 'fa-solid fa-award' ); ?>"></i></span>
									<div class="dnt-mb-field dnt-mb-flex-1"><select name="dnt_extra_achievements[<?php echo esc_attr( $index ); ?>][icon]" class="dnt-mb-icon-select" data-default-icon="fa-solid fa-award"><?php echo devnahian_mb_render_icon_options( $ach_icons, $ach['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select></div>
								</div>
								<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>
							<div class="<?php echo esc_attr( $grid_cls ); ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-mb-lang-col">
										<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_achievements[<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $ach['title_bn'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_extra_achievements[<?php echo esc_attr( $index ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $ach['desc_bn'] ); ?></textarea></div>
									</div>
								<?php endif; ?>
								<?php if ( $show_en ) : ?>
									<div class="dnt-mb-lang-col">
										<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_extra_achievements[<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $ach['title_en'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_extra_achievements[<?php echo esc_attr( $index ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $ach['desc_en'] ); ?></textarea></div>
									</div>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-ec-ach-list" data-tpl="#dnt-ec-ach-tpl"><?php esc_html_e( '+ নতুন সাফল্য যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<script type="text/template" id="dnt-ec-club-tpl">
				<div class="dnt-mb-card">
					<div class="dnt-mb-card-top">
						<span class="dnt-mb-badge">ক্লাব #__NUM__</span>
						<div class="dnt-mb-icon-picker">
							<span class="dnt-mb-icon-preview"><i class="fa-solid fa-flask-vial"></i></span>
							<div class="dnt-mb-field dnt-mb-flex-1"><select name="dnt_extra_clubs[__INDEX__][icon]" class="dnt-mb-icon-select" data-default-icon="fa-solid fa-flask-vial"><?php echo devnahian_mb_render_icon_options( $club_icons ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select></div>
						</div>
						<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছুন</button>
					</div>
					<div class="<?php echo esc_attr( $grid_cls ); ?>">
						<?php if ( $show_bn ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>ক্লাবের নাম (বাংলা)</label><input type="text" name="dnt_extra_clubs[__INDEX__][name_bn]"></div><div class="dnt-mb-field"><label>ক্লাবের বিবরণ (বাংলা)</label><textarea name="dnt_extra_clubs[__INDEX__][desc_bn]" rows="2"></textarea></div></div><?php endif; ?>
						<?php if ( $show_en ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>Club Name (English)</label><input type="text" name="dnt_extra_clubs[__INDEX__][name_en]"></div><div class="dnt-mb-field"><label>Club Description (English)</label><textarea name="dnt_extra_clubs[__INDEX__][desc_en]" rows="2"></textarea></div></div><?php endif; ?>
					</div>
				</div>
			</script>

			<script type="text/template" id="dnt-ec-event-tpl">
				<div class="dnt-mb-card">
					<div class="dnt-mb-card-top">
						<span class="dnt-mb-badge">ইভেন্ট #__NUM__</span>
						<label><input type="checkbox" name="dnt_extra_events[__INDEX__][highlight]" value="1"> হাইলাইট সারি (Highlight Row)</label>
						<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছুন</button>
					</div>
					<div class="<?php echo esc_attr( $grid_cls ); ?>">
						<?php if ( $show_bn ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>ইভেন্টের নাম (বাংলা)</label><input type="text" name="dnt_extra_events[__INDEX__][name_bn]"></div><div class="dnt-mb-field"><label>সময়কাল (বাংলা)</label><input type="text" name="dnt_extra_events[__INDEX__][time_bn]"></div><div class="dnt-mb-field"><label>অংশগ্রহণকারী (বাংলা)</label><input type="text" name="dnt_extra_events[__INDEX__][part_bn]"></div></div><?php endif; ?>
						<?php if ( $show_en ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>Event Name (English)</label><input type="text" name="dnt_extra_events[__INDEX__][name_en]"></div><div class="dnt-mb-field"><label>Schedule / Period (English)</label><input type="text" name="dnt_extra_events[__INDEX__][time_en]"></div><div class="dnt-mb-field"><label>Participants (English)</label><input type="text" name="dnt_extra_events[__INDEX__][part_en]"></div></div><?php endif; ?>
					</div>
				</div>
			</script>

			<script type="text/template" id="dnt-ec-ach-tpl">
				<div class="dnt-mb-card">
					<div class="dnt-mb-card-top">
						<span class="dnt-mb-badge">সাফল্য #__NUM__</span>
						<div class="dnt-mb-icon-picker">
							<span class="dnt-mb-icon-preview"><i class="fa-solid fa-award"></i></span>
							<div class="dnt-mb-field dnt-mb-flex-1"><select name="dnt_extra_achievements[__INDEX__][icon]" class="dnt-mb-icon-select" data-default-icon="fa-solid fa-award"><?php echo devnahian_mb_render_icon_options( $ach_icons ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select></div>
						</div>
						<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছুন</button>
					</div>
					<div class="<?php echo esc_attr( $grid_cls ); ?>">
						<?php if ( $show_bn ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>শিরোনাম (বাংলা)</label><input type="text" name="dnt_extra_achievements[__INDEX__][title_bn]"></div><div class="dnt-mb-field"><label>বিবরণ (বাংলা)</label><textarea name="dnt_extra_achievements[__INDEX__][desc_bn]" rows="2"></textarea></div></div><?php endif; ?>
						<?php if ( $show_en ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>Title (English)</label><input type="text" name="dnt_extra_achievements[__INDEX__][title_en]"></div><div class="dnt-mb-field"><label>Description (English)</label><textarea name="dnt_extra_achievements[__INDEX__][desc_en]" rows="2"></textarea></div></div><?php endif; ?>
					</div>
				</div>
			</script>
		</div>
		<?php
	}
}

add_action(
	'save_post_page',
	static function ( $post_id ) {
		if ( ! devnahian_mb_can_save_page( $post_id, 'devnahian_template_extra_nonce', 'devnahian_save_template_extra_meta_action' ) ) {
			return;
		}
		if ( ! devnahian_is_extra_template_assigned( $post_id ) ) {
			return;
		}

		$single_map = array(
			'_dnt_extra_main_heading_bn'   => array( 'dnt_extra_main_heading_bn', 'text' ),
			'_dnt_extra_main_heading_en'   => array( 'dnt_extra_main_heading_en', 'text' ),
			'_dnt_extra_intro_text_bn'     => array( 'dnt_extra_intro_text_bn', 'textarea' ),
			'_dnt_extra_intro_text_en'     => array( 'dnt_extra_intro_text_en', 'textarea' ),
			'_dnt_extra_clubs_heading_bn'  => array( 'dnt_extra_clubs_heading_bn', 'text' ),
			'_dnt_extra_clubs_heading_en'  => array( 'dnt_extra_clubs_heading_en', 'text' ),
			'_dnt_extra_events_heading_bn' => array( 'dnt_extra_events_heading_bn', 'text' ),
			'_dnt_extra_events_heading_en' => array( 'dnt_extra_events_heading_en', 'text' ),
			'_dnt_extra_ach_heading_bn'    => array( 'dnt_extra_ach_heading_bn', 'text' ),
			'_dnt_extra_ach_heading_en'    => array( 'dnt_extra_ach_heading_en', 'text' ),
			'_dnt_extra_ach_intro_bn'      => array( 'dnt_extra_ach_intro_bn', 'textarea' ),
			'_dnt_extra_ach_intro_en'      => array( 'dnt_extra_ach_intro_en', 'textarea' ),
		);

		foreach ( $single_map as $meta_key => $cfg ) {
			$raw = isset( $_POST[ $cfg[0] ] ) ? wp_unslash( $_POST[ $cfg[0] ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$val = ( 'textarea' === $cfg[1] ) ? sanitize_textarea_field( (string) $raw ) : sanitize_text_field( (string) $raw );
			update_post_meta( $post_id, $meta_key, $val );
		}

		$raw_clubs = isset( $_POST['dnt_extra_clubs'] ) ? wp_unslash( $_POST['dnt_extra_clubs'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		update_post_meta( $post_id, '_dnt_extra_clubs', devnahian_extra_sanitize_icon_items( $raw_clubs, array_keys( devnahian_get_extra_club_icons() ), 'name' ) );

		$clean_events = array();
		if ( isset( $_POST['dnt_extra_events'] ) && is_array( $_POST['dnt_extra_events'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			foreach ( wp_unslash( $_POST['dnt_extra_events'] ) as $ev ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $ev ) ) {
					continue;
				}
				$name_bn = sanitize_text_field( (string) ( $ev['name_bn'] ?? '' ) );
				$name_en = sanitize_text_field( (string) ( $ev['name_en'] ?? '' ) );
				$time_bn = sanitize_text_field( (string) ( $ev['time_bn'] ?? '' ) );
				$time_en = sanitize_text_field( (string) ( $ev['time_en'] ?? '' ) );
				$part_bn = sanitize_text_field( (string) ( $ev['part_bn'] ?? '' ) );
				$part_en = sanitize_text_field( (string) ( $ev['part_en'] ?? '' ) );
				$high    = ! empty( $ev['highlight'] ) ? '1' : '0';
				if ( '' !== $name_bn || '' !== $name_en || '' !== $time_bn || '' !== $time_en || '' !== $part_bn || '' !== $part_en ) {
					$clean_events[] = compact( 'name_bn', 'name_en', 'time_bn', 'time_en', 'part_bn', 'part_en' ) + array( 'highlight' => $high );
				}
			}
		}
		update_post_meta( $post_id, '_dnt_extra_events', $clean_events );

		$raw_ach = isset( $_POST['dnt_extra_achievements'] ) ? wp_unslash( $_POST['dnt_extra_achievements'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		update_post_meta( $post_id, '_dnt_extra_achievements', devnahian_extra_sanitize_icon_items( $raw_ach, array_keys( devnahian_get_extra_achievement_icons() ), 'title' ) );
	}
);