<?php
/**
 * Bilingual Template Student Uniform Metaboxes (Intro, Boys Repeater, Girls Repeater, Winter Guidelines Repeater & Guardian Note).
 * File: inc/page-uniform-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_is_uniform_template_assigned' ) ) {
	/**
	 * Check if Template Student Uniform is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_uniform_template_assigned( $post_id ) {
		return devnahian_mb_is_template_assigned(
			$post_id,
			array(
				'template-uniform.php',
				'uniform.php',
				'template-student-uniform.php',
				'student-uniform.php',
			),
			'uniform'
		);
	}
}

if ( ! function_exists( 'devnahian_get_uniform_bilingual_val' ) ) {
	/**
	 * Pick value based on current active language (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_uniform_bilingual_val( $bn_val, $en_val ) {
		return devnahian_mb_pick_bilingual( $bn_val, $en_val );
	}
}

if ( ! function_exists( 'devnahian_get_uniform_fa_icons' ) ) {
	/**
	 * Curated Font Awesome 6 Free icons for student uniform items & guidelines.
	 *
	 * @return array<string, string>
	 */
	function devnahian_get_uniform_fa_icons() {
		return array(
			''                        => __( '-- আইকন নির্বাচন করুন (Select Icon) --', 'devnahian-school-website' ),
			'fa-solid fa-circle'      => __( 'Bullet / বৃত্ত আইকন (Circle)', 'devnahian-school-website' ),
			'fa-solid fa-check'       => __( 'Check / টিক চিহ্ন (Check)', 'devnahian-school-website' ),
			'fa-solid fa-shirt'       => __( 'Shirt / শার্ট বা কামিজ (Shirt)', 'devnahian-school-website' ),
			'fa-solid fa-user-tie'    => __( 'Boys Uniform / ছাত্রদের পোশাক (User Tie)', 'devnahian-school-website' ),
			'fa-solid fa-user-nurse'  => __( 'Girls Uniform / ছাত্রীদের পোশাক (User Nurse)', 'devnahian-school-website' ),
			'fa-solid fa-snowflake'   => __( 'Winter Wear / শীতকালীন পোশাক (Snowflake)', 'devnahian-school-website' ),
			'fa-solid fa-id-card'     => __( 'ID Card / পরিচয়পত্র (ID Card)', 'devnahian-school-website' ),
			'fa-solid fa-certificate' => __( 'Badge & Crest / ব্যাজ ও মনোগ্রাম (Badge)', 'devnahian-school-website' ),
			'fa-solid fa-shoe-prints' => __( 'Shoes & Socks / জুতো ও মোজা (Shoes)', 'devnahian-school-website' ),
		);
	}
}

if ( ! function_exists( 'devnahian_uniform_sanitize_items' ) ) {
	/**
	 * Sanitize uniform repeater items array.
	 *
	 * @param mixed         $raw_items     Raw items array.
	 * @param array<string> $allowed_icons Allowed icon class keys.
	 * @return array<int, array<string, string>>
	 */
	function devnahian_uniform_sanitize_items( $raw_items, $allowed_icons ) {
		$clean = array();
		if ( ! is_array( $raw_items ) ) {
			return $clean;
		}
		foreach ( $raw_items as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$icon_raw = sanitize_text_field( (string) ( $item['icon'] ?? '' ) );
			$icon     = in_array( $icon_raw, $allowed_icons, true ) ? $icon_raw : '';
			$label_bn = sanitize_text_field( (string) ( $item['label_bn'] ?? '' ) );
			$label_en = sanitize_text_field( (string) ( $item['label_en'] ?? '' ) );
			$desc_bn  = sanitize_textarea_field( (string) ( $item['desc_bn'] ?? '' ) );
			$desc_en  = sanitize_textarea_field( (string) ( $item['desc_en'] ?? '' ) );

			if ( '' !== $icon || '' !== $label_bn || '' !== $label_en || '' !== $desc_bn || '' !== $desc_en ) {
				$clean[] = compact( 'icon', 'label_bn', 'label_en', 'desc_bn', 'desc_en' );
			}
		}
		return $clean;
	}
}

if ( ! function_exists( 'devnahian_get_template_uniform_meta' ) ) {
	/**
	 * Retrieve saved bilingual Template Student Uniform meta values.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_uniform_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'intro_heading_bn'  => '',
			'intro_heading_en'  => '',
			'intro_text_bn'     => '',
			'intro_text_en'     => '',
			'boys_title_bn'     => '',
			'boys_title_en'     => '',
			'boys_items'        => array(),
			'girls_title_bn'    => '',
			'girls_title_en'    => '',
			'girls_items'       => array(),
			'winter_heading_bn' => '',
			'winter_heading_en' => '',
			'winter_intro_bn'   => '',
			'winter_intro_en'   => '',
			'winter_items'      => array(),
			'guardian_title_bn' => '',
			'guardian_title_en' => '',
			'guardian_text_bn'  => '',
			'guardian_text_en'  => '',
		);

		if ( ! $post_id ) {
			return $empty;
		}

		$allowed_icons = array_keys( devnahian_get_uniform_fa_icons() );

		return array(
			'intro_heading_bn'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_intro_heading_bn', true ) ),
			'intro_heading_en'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_intro_heading_en', true ) ),
			'intro_text_bn'     => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_uniform_intro_text_bn', true ) ),
			'intro_text_en'     => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_uniform_intro_text_en', true ) ),
			'boys_title_bn'     => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_boys_title_bn', true ) ),
			'boys_title_en'     => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_boys_title_en', true ) ),
			'boys_items'        => devnahian_uniform_sanitize_items( get_post_meta( $post_id, '_dnt_uniform_boys_items', true ), $allowed_icons ),
			'girls_title_bn'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_girls_title_bn', true ) ),
			'girls_title_en'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_girls_title_en', true ) ),
			'girls_items'       => devnahian_uniform_sanitize_items( get_post_meta( $post_id, '_dnt_uniform_girls_items', true ), $allowed_icons ),
			'winter_heading_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_winter_heading_bn', true ) ),
			'winter_heading_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_winter_heading_en', true ) ),
			'winter_intro_bn'   => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_uniform_winter_intro_bn', true ) ),
			'winter_intro_en'   => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_uniform_winter_intro_en', true ) ),
			'winter_items'      => devnahian_uniform_sanitize_items( get_post_meta( $post_id, '_dnt_uniform_winter_items', true ), $allowed_icons ),
			'guardian_title_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_guardian_title_bn', true ) ),
			'guardian_title_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_guardian_title_en', true ) ),
			'guardian_text_bn'  => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_uniform_guardian_text_bn', true ) ),
			'guardian_text_en'  => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_uniform_guardian_text_en', true ) ),
		);
	}
}

add_action(
	'add_meta_boxes_page',
	static function () {
		if ( ! devnahian_is_uniform_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			return;
		}
		add_meta_box(
			'devnahian_template_uniform_metabox',
			__( 'শিক্ষার্থীদের ইউনিফর্ম সেটিংস — Template Student Uniform (বাংলা / English)', 'devnahian-school-website' ),
			'devnahian_render_template_uniform_metabox',
			'page',
			'normal',
			'high'
		);
	}
);

add_action(
	'admin_enqueue_scripts',
	static function ( $hook_suffix ) {
		if ( in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) && devnahian_is_uniform_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			devnahian_mb_enqueue_shared_assets( false, true );
		}
	}
);

if ( ! function_exists( 'devnahian_uniform_render_repeater_card' ) ) {
	/**
	 * Render a single uniform repeater card (saved item or JS template blueprint).
	 *
	 * @param string               $name_prefix  Field name prefix.
	 * @param string|int           $index        Item index or __INDEX__.
	 * @param array<string,string> $item         Item values.
	 * @param string               $badge_text   Badge text.
	 * @param string               $default_icon Default icon class.
	 * @param array<string,string> $icons        Icon choices.
	 * @param bool                 $show_bn      Show Bangla fields.
	 * @param bool                 $show_en      Show English fields.
	 * @param string               $grid_cls     Grid CSS class.
	 */
	function devnahian_uniform_render_repeater_card( $name_prefix, $index, $item, $badge_text, $default_icon, $icons, $show_bn, $show_en, $grid_cls ) {
		$item_icon = ! empty( $item['icon'] ) ? (string) $item['icon'] : $default_icon;
		$label_bn  = (string) ( $item['label_bn'] ?? '' );
		$label_en  = (string) ( $item['label_en'] ?? '' );
		$desc_bn   = (string) ( $item['desc_bn'] ?? '' );
		$desc_en   = (string) ( $item['desc_en'] ?? '' );
		?>
		<div class="dnt-mb-card">
			<div class="dnt-mb-card-top">
				<span class="dnt-mb-badge"><?php echo esc_html( $badge_text ); ?></span>
				<div class="dnt-mb-icon-picker">
					<span class="dnt-mb-icon-preview"><i class="<?php echo esc_attr( $item_icon ); ?>"></i></span>
					<div class="dnt-mb-field dnt-mb-flex-1">
						<select name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( (string) $index ); ?>][icon]" class="dnt-mb-icon-select" data-default-icon="<?php echo esc_attr( $default_icon ); ?>">
							<?php echo devnahian_mb_render_icon_options( $icons, $item['icon'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</select>
					</div>
				</div>
				<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
			</div>
			<div class="<?php echo esc_attr( $grid_cls ); ?>">
				<?php if ( $show_bn ) : ?>
					<div class="dnt-mb-lang-col">
						<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'শিরোনাম / লেবেল (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( (string) $index ); ?>][label_bn]" value="<?php echo esc_attr( $label_bn ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( (string) $index ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $desc_bn ); ?></textarea></div>
					</div>
				<?php endif; ?>
				<?php if ( $show_en ) : ?>
					<div class="dnt-mb-lang-col">
						<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Label / Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( (string) $index ); ?>][label_en]" value="<?php echo esc_attr( $label_en ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label><textarea name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( (string) $index ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $desc_en ); ?></textarea></div>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'devnahian_render_template_uniform_metabox' ) ) {
	/**
	 * Render bilingual Template Student Uniform meta box fields and repeaters.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_uniform_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_uniform_meta_action', 'devnahian_template_uniform_nonce' );
		$lang_mode = devnahian_mb_get_lang_mode();
		$show_bn   = ( 'en_only' !== $lang_mode );
		$show_en   = ( 'bn_only' !== $lang_mode );
		$grid_cls  = ( $show_bn && $show_en ) ? 'dnt-mb-grid-2' : 'dnt-mb-grid-2 is-single';
		$data      = devnahian_get_template_uniform_meta( $post->ID );
		$icons     = devnahian_get_uniform_fa_icons();

		$groups = array(
			array(
				'title'        => __( '২. ছাত্রদের পোশাক / Boys Uniform Repeater', 'devnahian-school-website' ),
				'title_bn_key' => 'boys_title_bn',
				'title_bn_lbl' => __( 'ছাত্রদের বক্স শিরোনাম (বাংলা)', 'devnahian-school-website' ),
				'title_en_key' => 'boys_title_en',
				'title_en_lbl' => __( 'Boys Box Title (English)', 'devnahian-school-website' ),
				'list_id'      => 'dnt-un-boys-list',
				'tpl_id'       => 'dnt-un-boys-tpl',
				'prefix'       => 'dnt_uniform_boys_items',
				'items'        => $data['boys_items'],
				'badge_fmt'    => __( 'ছাত্রদের আইটেম #%d', 'devnahian-school-website' ),
				'badge_tpl'    => __( 'ছাত্রদের আইটেম #__NUM__', 'devnahian-school-website' ),
				'default_icon' => 'fa-solid fa-circle',
				'add_label'    => __( '+ ছাত্রদের পোশাকের আইটেম যুক্ত করুন', 'devnahian-school-website' ),
			),
			array(
				'title'        => __( '৩. ছাত্রীদের পোশাক / Girls Uniform Repeater', 'devnahian-school-website' ),
				'title_bn_key' => 'girls_title_bn',
				'title_bn_lbl' => __( 'ছাত্রীদের বক্স শিরোনাম (বাংলা)', 'devnahian-school-website' ),
				'title_en_key' => 'girls_title_en',
				'title_en_lbl' => __( 'Girls Box Title (English)', 'devnahian-school-website' ),
				'list_id'      => 'dnt-un-girls-list',
				'tpl_id'       => 'dnt-un-girls-tpl',
				'prefix'       => 'dnt_uniform_girls_items',
				'items'        => $data['girls_items'],
				'badge_fmt'    => __( 'ছাত্রীদের আইটেম #%d', 'devnahian-school-website' ),
				'badge_tpl'    => __( 'ছাত্রীদের আইটেম #__NUM__', 'devnahian-school-website' ),
				'default_icon' => 'fa-solid fa-circle',
				'add_label'    => __( '+ ছাত্রীদের পোশাকের আইটেম যুক্ত করুন', 'devnahian-school-website' ),
			),
		);
		?>
		<div class="dnt-mb-wrap">
			<div class="dnt-mb-note">
				<?php esc_html_e( 'নোট: ব্যানার ও ব্রেডক্রাম্ব Appearance → School Settings → পেইজেস থেকে সেট করা থাকলে স্বয়ংক্রিয়ভাবে লোড হবে; খালি থাকলে ডিফল্ট ব্যানার ব্যবহৃত হবে। ডান পাশে Sidebar দেখাবে।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. INTRO SECTION -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '১. ইউনিফর্ম ভূমিকা (বাংলা / English)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'ভূমিকা শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_uniform_intro_heading_bn" value="<?php echo esc_attr( $data['intro_heading_bn'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'ভূমিকা বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_uniform_intro_text_bn" rows="3"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
					<?php if ( $show_en ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Intro Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_uniform_intro_heading_en" value="<?php echo esc_attr( $data['intro_heading_en'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_uniform_intro_text_en" rows="3"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<!-- 2 & 3. BOYS & GIRLS UNIFORM REPEATERS -->
			<?php foreach ( $groups as $grp ) : ?>
				<div class="dnt-mb-box">
					<h4 class="dnt-mb-box-title"><?php echo esc_html( $grp['title'] ); ?></h4>
					<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mb-md">
						<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php echo esc_html( $grp['title_bn_lbl'] ); ?></label><input type="text" name="<?php echo esc_attr( $grp['title_bn_key'] ); ?>" value="<?php echo esc_attr( $data[ $grp['title_bn_key'] ] ); ?>"></div><?php endif; ?>
						<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php echo esc_html( $grp['title_en_lbl'] ); ?></label><input type="text" name="<?php echo esc_attr( $grp['title_en_key'] ); ?>" value="<?php echo esc_attr( $data[ $grp['title_en_key'] ] ); ?>"></div><?php endif; ?>
					</div>

					<div id="<?php echo esc_attr( $grp['list_id'] ); ?>">
						<?php foreach ( $grp['items'] as $index => $item ) : ?>
							<?php devnahian_uniform_render_repeater_card( $grp['prefix'], $index, $item, sprintf( $grp['badge_fmt'], $index + 1 ), $grp['default_icon'], $icons, $show_bn, $show_en, $grid_cls ); ?>
						<?php endforeach; ?>
					</div>
					<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#<?php echo esc_attr( $grp['list_id'] ); ?>" data-tpl="#<?php echo esc_attr( $grp['tpl_id'] ); ?>"><?php echo esc_html( $grp['add_label'] ); ?></button>
				</div>

				<script type="text/template" id="<?php echo esc_attr( $grp['tpl_id'] ); ?>">
					<?php devnahian_uniform_render_repeater_card( $grp['prefix'], '__INDEX__', array(), $grp['badge_tpl'], $grp['default_icon'], $icons, $show_bn, $show_en, $grid_cls ); ?>
				</script>
			<?php endforeach; ?>

			<!-- 4. WINTER & OTHER GUIDELINES REPEATER -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '৪. শীতকালীন পোশাক ও অন্যান্য নির্দেশনা (Repeater)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mb-md">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'শীতকালীন সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_uniform_winter_heading_bn" value="<?php echo esc_attr( $data['winter_heading_bn'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'শীতকালীন ভূমিকা বাক্য (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_uniform_winter_intro_bn" rows="2"><?php echo esc_textarea( $data['winter_intro_bn'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
					<?php if ( $show_en ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Winter Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_uniform_winter_heading_en" value="<?php echo esc_attr( $data['winter_heading_en'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Winter Intro Text (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_uniform_winter_intro_en" rows="2"><?php echo esc_textarea( $data['winter_intro_en'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
				</div>

				<div id="dnt-un-winter-list">
					<?php foreach ( $data['winter_items'] as $index => $item ) : ?>
						<?php devnahian_uniform_render_repeater_card( 'dnt_uniform_winter_items', $index, $item, sprintf( __( 'নির্দেশনা #%d', 'devnahian-school-website' ), $index + 1 ), 'fa-solid fa-check', $icons, $show_bn, $show_en, $grid_cls ); ?>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-un-winter-list" data-tpl="#dnt-un-winter-tpl"><?php esc_html_e( '+ নতুন নির্দেশনা যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 5. GUARDIAN REQUEST BOX -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '৫. অভিভাবকদের প্রতি অনুরোধ (Guardian Note)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'বক্স শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_uniform_guardian_title_bn" value="<?php echo esc_attr( $data['guardian_title_bn'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'অনুরোধ বার্তা (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_uniform_guardian_text_bn" rows="3"><?php echo esc_textarea( $data['guardian_text_bn'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
					<?php if ( $show_en ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Box Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_uniform_guardian_title_en" value="<?php echo esc_attr( $data['guardian_title_en'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Request Note (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_uniform_guardian_text_en" rows="3"><?php echo esc_textarea( $data['guardian_text_en'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<script type="text/template" id="dnt-un-winter-tpl">
				<?php devnahian_uniform_render_repeater_card( 'dnt_uniform_winter_items', '__INDEX__', array(), __( 'নির্দেশনা #__NUM__', 'devnahian-school-website' ), 'fa-solid fa-check', $icons, $show_bn, $show_en, $grid_cls ); ?>
			</script>
		</div>
		<?php
	}
}

add_action(
	'save_post_page',
	static function ( $post_id ) {
		if ( ! devnahian_mb_can_save_page( $post_id, 'devnahian_template_uniform_nonce', 'devnahian_save_template_uniform_meta_action' ) ) {
			return;
		}
		if ( ! devnahian_is_uniform_template_assigned( $post_id ) ) {
			return;
		}

		$single_map = array(
			'_dnt_uniform_intro_heading_bn'  => array( 'dnt_uniform_intro_heading_bn', 'text' ),
			'_dnt_uniform_intro_heading_en'  => array( 'dnt_uniform_intro_heading_en', 'text' ),
			'_dnt_uniform_intro_text_bn'     => array( 'dnt_uniform_intro_text_bn', 'textarea' ),
			'_dnt_uniform_intro_text_en'     => array( 'dnt_uniform_intro_text_en', 'textarea' ),
			'_dnt_uniform_boys_title_bn'     => array( 'dnt_uniform_boys_title_bn', 'text' ),
			'_dnt_uniform_boys_title_en'     => array( 'dnt_uniform_boys_title_en', 'text' ),
			'_dnt_uniform_girls_title_bn'    => array( 'dnt_uniform_girls_title_bn', 'text' ),
			'_dnt_uniform_girls_title_en'    => array( 'dnt_uniform_girls_title_en', 'text' ),
			'_dnt_uniform_winter_heading_bn' => array( 'dnt_uniform_winter_heading_bn', 'text' ),
			'_dnt_uniform_winter_heading_en' => array( 'dnt_uniform_winter_heading_en', 'text' ),
			'_dnt_uniform_winter_intro_bn'   => array( 'dnt_uniform_winter_intro_bn', 'textarea' ),
			'_dnt_uniform_winter_intro_en'   => array( 'dnt_uniform_winter_intro_en', 'textarea' ),
			'_dnt_uniform_guardian_title_bn' => array( 'dnt_uniform_guardian_title_bn', 'text' ),
			'_dnt_uniform_guardian_title_en' => array( 'dnt_uniform_guardian_title_en', 'text' ),
			'_dnt_uniform_guardian_text_bn'  => array( 'dnt_uniform_guardian_text_bn', 'textarea' ),
			'_dnt_uniform_guardian_text_en'  => array( 'dnt_uniform_guardian_text_en', 'textarea' ),
		);

		foreach ( $single_map as $meta_key => $cfg ) {
			$raw = isset( $_POST[ $cfg[0] ] ) ? wp_unslash( $_POST[ $cfg[0] ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$val = ( 'textarea' === $cfg[1] ) ? sanitize_textarea_field( (string) $raw ) : sanitize_text_field( (string) $raw );
			update_post_meta( $post_id, $meta_key, $val );
		}

		$allowed_icons = array_keys( devnahian_get_uniform_fa_icons() );
		$groups_map    = array(
			'_dnt_uniform_boys_items'   => 'dnt_uniform_boys_items',
			'_dnt_uniform_girls_items'  => 'dnt_uniform_girls_items',
			'_dnt_uniform_winter_items' => 'dnt_uniform_winter_items',
		);

		foreach ( $groups_map as $meta_key => $post_key ) {
			$raw_items = isset( $_POST[ $post_key ] ) ? wp_unslash( $_POST[ $post_key ] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			update_post_meta( $post_id, $meta_key, devnahian_uniform_sanitize_items( $raw_items, $allowed_icons ) );
		}
	}
);