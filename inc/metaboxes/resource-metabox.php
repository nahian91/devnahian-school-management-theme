<?php
/**
 * Bilingual Template Resource Metaboxes (with Font Awesome Icon Picker & Language Mode).
 * File: inc/page-resource-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_is_resource_template_assigned' ) ) {
	/**
	 * Check if Template Resource is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_resource_template_assigned( $post_id ) {
		return devnahian_mb_is_template_assigned(
			$post_id,
			array( 'template-resource.php', 'resource.php' ),
			'resource'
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
		return devnahian_mb_pick_bilingual( $bn_val, $en_val );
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

if ( ! function_exists( 'devnahian_resource_sanitize_rules' ) ) {
	/**
	 * Sanitize bilingual rules items array.
	 *
	 * @param mixed $raw_rules Raw rules array.
	 * @return array<int, array{bn: string, en: string}>
	 */
	function devnahian_resource_sanitize_rules( $raw_rules ) {
		$clean = array();
		if ( ! is_array( $raw_rules ) ) {
			return $clean;
		}
		foreach ( $raw_rules as $rule ) {
			if ( ! is_array( $rule ) ) {
				continue;
			}
			$bn = sanitize_text_field( (string) ( $rule['bn'] ?? '' ) );
			$en = sanitize_text_field( (string) ( $rule['en'] ?? '' ) );
			if ( '' !== $bn || '' !== $en ) {
				$clean[] = array(
					'bn' => $bn,
					'en' => $en,
				);
			}
		}
		return $clean;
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
				$icon_raw = sanitize_text_field( (string) ( $item['icon'] ?? '' ) );
				$icon     = in_array( $icon_raw, $allowed_icons, true ) ? $icon_raw : '';
				$title_bn = sanitize_text_field( (string) ( $item['title_bn'] ?? '' ) );
				$title_en = sanitize_text_field( (string) ( $item['title_en'] ?? '' ) );
				$desc_bn  = sanitize_textarea_field( (string) ( $item['desc_bn'] ?? '' ) );
				$desc_en  = sanitize_textarea_field( (string) ( $item['desc_en'] ?? '' ) );

				if ( '' !== $icon || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$features[] = compact( 'icon', 'title_bn', 'title_en', 'desc_bn', 'desc_en' );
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
			'rules'               => devnahian_resource_sanitize_rules( get_post_meta( $post_id, '_dnt_resource_rules', true ) ),
		);
	}
}

add_action(
	'add_meta_boxes_page',
	static function () {
		if ( ! devnahian_is_resource_template_assigned( devnahian_mb_get_current_page_id() ) ) {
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
);

add_action(
	'admin_enqueue_scripts',
	static function ( $hook_suffix ) {
		if ( in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) && devnahian_is_resource_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			devnahian_mb_enqueue_shared_assets( false, true );
		}
	}
);

if ( ! function_exists( 'devnahian_render_template_resource_metabox' ) ) {
	/**
	 * Render clean, easy-to-maintain bilingual Template Resource meta box respecting site language mode.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_resource_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_resource_meta_action', 'devnahian_template_resource_nonce' );
		$lang_mode = devnahian_mb_get_lang_mode();
		$show_bn   = ( 'en_only' !== $lang_mode );
		$show_en   = ( 'bn_only' !== $lang_mode );
		$grid_cls  = ( $show_bn && $show_en ) ? 'dnt-mb-grid-2' : 'dnt-mb-grid-2 is-single';
		$data      = devnahian_get_template_resource_meta( $post->ID );
		$icons     = devnahian_get_resource_fa_icons();
		?>
		<div class="dnt-mb-wrap">
			<div class="dnt-mb-note">
				<?php esc_html_e( 'নোট: এই পেইজের মূল ফিচার্ড ইমেজ (Featured Image) একদম শুরুতে দেখাবে এবং ব্রেডক্রাম্ব ব্যানার ও শিরোনাম Appearance → School Settings → পেইজেস (Pages) থেকে স্বয়ংক্রিয়ভাবে লোড হবে।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. INTRO SECTION -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '১. পরিচিতি সেকশন (Introduction)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'পরিচিতি শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_resource_intro_heading_bn" value="<?php echo esc_attr( $data['intro_heading_bn'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'পরিচিতি বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_resource_intro_text_bn" rows="3"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
					<?php if ( $show_en ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Intro Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_resource_intro_heading_en" value="<?php echo esc_attr( $data['intro_heading_en'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_resource_intro_text_en" rows="3"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<!-- 2. FEATURES / LABS CARDS WITH FONT AWESOME DROPDOWN -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '২. সুবিধাসমূহ / ল্যাব আইটেম (Icon + Bilingual Content)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mb-md">
					<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_resource_features_heading_bn" value="<?php echo esc_attr( $data['features_heading_bn'] ); ?>"></div><?php endif; ?>
					<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_resource_features_heading_en" value="<?php echo esc_attr( $data['features_heading_en'] ); ?>"></div><?php endif; ?>
				</div>

				<div id="dnt-res-features-list">
					<?php foreach ( $data['features'] as $index => $feature ) : ?>
						<div class="dnt-mb-card">
							<div class="dnt-mb-card-top">
								<span class="dnt-mb-badge"><?php echo esc_html( sprintf( __( 'আইটেম #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
								<div class="dnt-mb-icon-picker">
									<span class="dnt-mb-icon-preview"><i class="<?php echo esc_attr( '' !== $feature['icon'] ? $feature['icon'] : 'fa-solid fa-flask' ); ?>"></i></span>
									<div class="dnt-mb-field dnt-mb-flex-1"><select name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][icon]" class="dnt-mb-icon-select" data-default-icon="fa-solid fa-flask"><?php echo devnahian_mb_render_icon_options( $icons, $feature['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select></div>
								</div>
								<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>
							<div class="<?php echo esc_attr( $grid_cls ); ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-mb-lang-col">
										<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'আইটেম শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $feature['title_bn'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'আইটেম বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $feature['desc_bn'] ); ?></textarea></div>
									</div>
								<?php endif; ?>
								<?php if ( $show_en ) : ?>
									<div class="dnt-mb-lang-col">
										<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'Item Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $feature['title_en'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'Item Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_resource_features[<?php echo esc_attr( $index ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $feature['desc_en'] ); ?></textarea></div>
									</div>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-res-features-list" data-tpl="#dnt-res-feature-tpl"><?php esc_html_e( '+ নতুন আইটেম যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 3. RULES LIST -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '৩. নিয়মাবলী ও নির্দেশনা (Rules & Guidelines)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mb-md">
					<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'নিয়মাবলী শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_resource_rules_heading_bn" value="<?php echo esc_attr( $data['rules_heading_bn'] ); ?>"></div><?php endif; ?>
					<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Rules Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_resource_rules_heading_en" value="<?php echo esc_attr( $data['rules_heading_en'] ); ?>"></div><?php endif; ?>
				</div>

				<div id="dnt-res-rules-list">
					<?php foreach ( $data['rules'] as $index => $rule ) : ?>
						<div class="dnt-mb-card">
							<div class="<?php echo esc_attr( $grid_cls ); ?>">
								<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'নিয়ম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_resource_rules[<?php echo esc_attr( $index ); ?>][bn]" value="<?php echo esc_attr( $rule['bn'] ); ?>"></div><?php endif; ?>
								<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Rule (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_resource_rules[<?php echo esc_attr( $index ); ?>][en]" value="<?php echo esc_attr( $rule['en'] ); ?>"></div><?php endif; ?>
							</div>
							<div class="dnt-mb-right"><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button></div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-res-rules-list" data-tpl="#dnt-res-rule-tpl"><?php esc_html_e( '+ নতুন নিয়ম যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<script type="text/template" id="dnt-res-feature-tpl">
				<div class="dnt-mb-card">
					<div class="dnt-mb-card-top">
						<span class="dnt-mb-badge">আইটেম #__NUM__</span>
						<div class="dnt-mb-icon-picker">
							<span class="dnt-mb-icon-preview"><i class="fa-solid fa-flask"></i></span>
							<div class="dnt-mb-field dnt-mb-flex-1"><select name="dnt_resource_features[__INDEX__][icon]" class="dnt-mb-icon-select" data-default-icon="fa-solid fa-flask"><?php echo devnahian_mb_render_icon_options( $icons, '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select></div>
						</div>
						<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছুন</button>
					</div>
					<div class="<?php echo esc_attr( $grid_cls ); ?>">
						<?php if ( $show_bn ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>আইটেম শিরোনাম (বাংলা)</label><input type="text" name="dnt_resource_features[__INDEX__][title_bn]"></div><div class="dnt-mb-field"><label>আইটেম বিবরণ (বাংলা)</label><textarea name="dnt_resource_features[__INDEX__][desc_bn]" rows="2"></textarea></div></div><?php endif; ?>
						<?php if ( $show_en ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>Item Title (English)</label><input type="text" name="dnt_resource_features[__INDEX__][title_en]"></div><div class="dnt-mb-field"><label>Item Description (English)</label><textarea name="dnt_resource_features[__INDEX__][desc_en]" rows="2"></textarea></div></div><?php endif; ?>
					</div>
				</div>
			</script>

			<script type="text/template" id="dnt-res-rule-tpl">
				<div class="dnt-mb-card">
					<div class="<?php echo esc_attr( $grid_cls ); ?>">
						<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label>নিয়ম (বাংলা)</label><input type="text" name="dnt_resource_rules[__INDEX__][bn]"></div><?php endif; ?>
						<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label>Rule (English)</label><input type="text" name="dnt_resource_rules[__INDEX__][en]"></div><?php endif; ?>
					</div>
					<div class="dnt-mb-right"><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছুন</button></div>
				</div>
			</script>
		</div>
		<?php
	}
}

add_action(
	'save_post_page',
	static function ( $post_id ) {
		if ( ! devnahian_mb_can_save_page( $post_id, 'devnahian_template_resource_nonce', 'devnahian_save_template_resource_meta_action' ) ) {
			return;
		}
		if ( ! devnahian_is_resource_template_assigned( $post_id ) ) {
			return;
		}

		$single_map = array(
			'_dnt_resource_intro_heading_bn'    => array( 'dnt_resource_intro_heading_bn', 'text' ),
			'_dnt_resource_intro_heading_en'    => array( 'dnt_resource_intro_heading_en', 'text' ),
			'_dnt_resource_intro_text_bn'       => array( 'dnt_resource_intro_text_bn', 'textarea' ),
			'_dnt_resource_intro_text_en'       => array( 'dnt_resource_intro_text_en', 'textarea' ),
			'_dnt_resource_features_heading_bn' => array( 'dnt_resource_features_heading_bn', 'text' ),
			'_dnt_resource_features_heading_en' => array( 'dnt_resource_features_heading_en', 'text' ),
			'_dnt_resource_rules_heading_bn'    => array( 'dnt_resource_rules_heading_bn', 'text' ),
			'_dnt_resource_rules_heading_en'    => array( 'dnt_resource_rules_heading_en', 'text' ),
		);

		foreach ( $single_map as $meta_key => $cfg ) {
			$raw = isset( $_POST[ $cfg[0] ] ) ? wp_unslash( $_POST[ $cfg[0] ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$val = ( 'textarea' === $cfg[1] ) ? sanitize_textarea_field( (string) $raw ) : sanitize_text_field( (string) $raw );
			update_post_meta( $post_id, $meta_key, $val );
		}

		$allowed_icons  = array_keys( devnahian_get_resource_fa_icons() );
		$clean_features = array();
		if ( isset( $_POST['dnt_resource_features'] ) && is_array( $_POST['dnt_resource_features'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			foreach ( wp_unslash( $_POST['dnt_resource_features'] ) as $item ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $item ) ) {
					continue;
				}
				$icon_raw = sanitize_text_field( (string) ( $item['icon'] ?? '' ) );
				$icon     = in_array( $icon_raw, $allowed_icons, true ) ? $icon_raw : '';
				$title_bn = sanitize_text_field( (string) ( $item['title_bn'] ?? '' ) );
				$title_en = sanitize_text_field( (string) ( $item['title_en'] ?? '' ) );
				$desc_bn  = sanitize_textarea_field( (string) ( $item['desc_bn'] ?? '' ) );
				$desc_en  = sanitize_textarea_field( (string) ( $item['desc_en'] ?? '' ) );

				if ( '' !== $icon || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_features[] = compact( 'icon', 'title_bn', 'title_en', 'desc_bn', 'desc_en' );
				}
			}
		}
		update_post_meta( $post_id, '_dnt_resource_features', $clean_features );

		$raw_rules = isset( $_POST['dnt_resource_rules'] ) ? wp_unslash( $_POST['dnt_resource_rules'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		update_post_meta( $post_id, '_dnt_resource_rules', devnahian_resource_sanitize_rules( $raw_rules ) );
	}
);