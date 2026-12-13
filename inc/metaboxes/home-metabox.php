<?php
/**
 * Custom Bilingual Meta Boxes for Home Page Template (Bangladesh School/College Standard).
 * File: inc/page-home-metaboxes.php
 *
 * @package Devnahian_School_Website
 * @subpackage DNT_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_get_home_bilingual_val' ) ) {
	/**
	 * Resolve bilingual text based on active site language.
	 *
	 * @param string $bn Bangla text.
	 * @param string $en English text.
	 * @return string
	 */
	function devnahian_get_home_bilingual_val( $bn, $en = '' ) {
		return devnahian_mb_pick_bilingual( $bn, $en );
	}
}

if ( ! function_exists( 'devnahian_is_home_page_builder_target' ) ) {
	/**
	 * Check whether the given page ID uses a Home template or is set as the static Front Page.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_home_page_builder_target( $post_id ) {
		$post_id = absint( $post_id );
		if ( ! $post_id ) {
			return false;
		}
		$front_page_id = (int) get_option( 'page_on_front' );
		if ( $post_id === $front_page_id && $front_page_id > 0 ) {
			return true;
		}
		return devnahian_mb_is_template_assigned( $post_id, array( 'template-home.php', 'home.php' ), 'home' );
	}
}

if ( ! function_exists( 'devnahian_home_icon_choices' ) ) {
	/**
	 * Shared icon choices map for Home Corners and Facilities.
	 *
	 * @return array<string, string>
	 */
	function devnahian_home_icon_choices() {
		return array(
			'building'   => 'Academic Building (ভবন)',
			'science'    => 'Science Lab (বিজ্ঞানাগার)',
			'ict'        => 'ICT / Computer Lab (আইসিটি)',
			'library'    => 'Library (লাইব্রেরি)',
			'playground' => 'Playground / Sports (মাঠ)',
			'auditorium' => 'Auditorium (মিলনায়তন)',
			'mosque'     => 'Mosque / Security (মসজিদ/নিরাপত্তা)',
			'transport'  => 'Transport (পরিবহন)',
			'admission'  => 'Admission (ভর্তি তথ্য)',
			'result'     => 'Exam Result (ফলাফল)',
			'routine'    => 'Class / Exam Routine (রুটিন)',
			'calendar'   => 'Academic Calendar / Holiday (ছুটি)',
			'teacher'    => 'Teachers & Staff (শিক্ষকবৃন্দ)',
			'gallery'    => 'Photo Gallery (গ্যালারি)',
		);
	}
}

if ( ! function_exists( 'devnahian_home_sanitize_icon_link_items' ) ) {
	/**
	 * Sanitize repeater items containing icon, url, bilingual title, and bilingual description.
	 *
	 * @param mixed  $raw_items    Raw items array.
	 * @param string $default_icon Default icon key.
	 * @param string $desc_type    Description sanitization type ('text' or 'textarea').
	 * @return array<int, array<string, string>>
	 */
	function devnahian_home_sanitize_icon_link_items( $raw_items, $default_icon, $desc_type = 'text' ) {
		$clean = array();
		if ( ! is_array( $raw_items ) ) {
			return $clean;
		}
		foreach ( $raw_items as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$icon     = sanitize_key( (string) ( $item['icon'] ?? $default_icon ) );
			$url      = esc_url_raw( (string) ( $item['url'] ?? '' ) );
			$title_bn = sanitize_text_field( (string) ( $item['title_bn'] ?? '' ) );
			$title_en = sanitize_text_field( (string) ( $item['title_en'] ?? '' ) );
			$raw_d_bn = (string) ( $item['desc_bn'] ?? '' );
			$raw_d_en = (string) ( $item['desc_en'] ?? '' );
			$desc_bn  = ( 'textarea' === $desc_type ) ? sanitize_textarea_field( $raw_d_bn ) : sanitize_text_field( $raw_d_bn );
			$desc_en  = ( 'textarea' === $desc_type ) ? sanitize_textarea_field( $raw_d_en ) : sanitize_text_field( $raw_d_en );

			if ( '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
				$clean[] = compact( 'icon', 'url', 'title_bn', 'title_en', 'desc_bn', 'desc_en' );
			}
		}
		return $clean;
	}
}

if ( ! function_exists( 'devnahian_get_template_home_meta' ) ) {
	/**
	 * Retrieve saved Home Page meta settings for a given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_home_meta( $post_id ) {
		$post_id = absint( $post_id );
		$saved   = $post_id ? get_post_meta( $post_id, '_devnahian_home_page_data', true ) : array();
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}

		$defaults = array(
			'hero_bg_url'       => '',
			'hero_badge_bn'     => '',
			'hero_badge_en'     => '',
			'hero_title_bn'     => '',
			'hero_title_en'     => '',
			'hero_desc_bn'      => '',
			'hero_desc_en'      => '',
			'hero_btn1_text_bn' => '',
			'hero_btn1_text_en' => '',
			'hero_btn1_url'     => '',
			'hero_btn2_text_bn' => '',
			'hero_btn2_text_en' => '',
			'hero_btn2_url'     => '',
			'about_title_bn'    => '',
			'about_title_en'    => '',
			'about_p1_bn'       => '',
			'about_p1_en'       => '',
			'about_p2_bn'       => '',
			'about_p2_en'       => '',
			'about_more_url'    => '',
			'features'          => array(),
			'speeches'          => array(),
			'corner_heading_bn' => '',
			'corner_heading_en' => '',
			'corner_sub_bn'     => '',
			'corner_sub_en'     => '',
			'corners'           => array(),
			'fac_heading_bn'    => '',
			'fac_heading_en'    => '',
			'fac_subtitle_bn'   => '',
			'fac_subtitle_en'   => '',
			'facilities'        => array(),
			'cta_badge_bn'      => '',
			'cta_badge_en'      => '',
			'cta_title_bn'      => '',
			'cta_title_en'      => '',
			'cta_desc_bn'       => '',
			'cta_desc_en'       => '',
			'cta_btn_text_bn'   => '',
			'cta_btn_text_en'   => '',
			'cta_btn_url'       => '',
		);

		return wp_parse_args( $saved, $defaults );
	}
}

add_action(
	'add_meta_boxes',
	static function ( $post_type, $post ) {
		if ( 'page' === $post_type && $post instanceof WP_Post && devnahian_is_home_page_builder_target( $post->ID ) ) {
			add_meta_box(
				'devnahian_home_page_metabox',
				__( 'হোম পেইজ সেটিংস (Home Page Builder — বাংলা & English)', 'devnahian-school-website' ),
				'devnahian_render_home_page_metabox',
				'page',
				'normal',
				'high'
			);
		}
	},
	10,
	2
);

add_action(
	'admin_enqueue_scripts',
	static function ( $hook ) {
		if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) && devnahian_is_home_page_builder_target( devnahian_mb_get_current_page_id() ) ) {
			devnahian_mb_enqueue_shared_assets( true, false );
		}
	}
);

if ( ! function_exists( 'devnahian_home_render_image_picker' ) ) {
	/**
	 * Render reusable image picker row for Home metabox.
	 *
	 * @param string $label     Field label.
	 * @param string $input_name Input name attribute.
	 * @param string $value     Current image URL.
	 * @param string $size_cls  Preview size class ('is-sm' or 'is-md').
	 */
	function devnahian_home_render_image_picker( $label, $input_name, $value, $size_cls = 'is-md' ) {
		?>
		<div class="dnt-mb-field">
			<label><?php echo esc_html( $label ); ?></label>
			<div class="dnt-mb-img-row">
				<div class="dnt-mb-prev <?php echo esc_attr( $size_cls ); ?>">
					<?php if ( '' !== $value ) : ?>
						<img src="<?php echo esc_url( $value ); ?>" alt="">
					<?php else : ?>
						<span><?php esc_html_e( 'কোনো ছবি নেই', 'devnahian-school-website' ); ?></span>
					<?php endif; ?>
				</div>
				<div class="dnt-mb-flex-1">
					<input type="url" class="dnt-mb-img-input" name="<?php echo esc_attr( $input_name ); ?>" value="<?php echo esc_url( $value ); ?>" readonly>
					<div class="dnt-mb-flex-row dnt-mb-mt-sm">
						<button type="button" class="button dnt-mb-btn-add dnt-mb-upload-btn"><?php esc_html_e( 'ছবি নির্বাচন করুন', 'devnahian-school-website' ); ?></button>
						<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn <?php echo '' === $value ? 'dnt-mb-hidden' : ''; ?>" data-remove-target=".dnt-mb-img-row"><?php esc_html_e( 'সরান', 'devnahian-school-website' ); ?></button>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'devnahian_render_home_page_metabox' ) ) {
	/**
	 * Render Home Page Metabox UI.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_home_page_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_home_meta_action', 'devnahian_home_meta_nonce' );
		$m            = devnahian_get_template_home_meta( $post->ID );
		$features     = is_array( $m['features'] ) ? $m['features'] : array();
		$speeches     = is_array( $m['speeches'] ) ? $m['speeches'] : array();
		$corners      = is_array( $m['corners'] ) ? $m['corners'] : array();
		$facilities   = is_array( $m['facilities'] ) ? $m['facilities'] : array();
		$icon_choices = devnahian_home_icon_choices();

		$sub_tabs = array(
			'hero'       => __( '১. হিরো ব্যানার', 'devnahian-school-website' ),
			'about'      => __( '২. প্রতিষ্ঠান পরিচিতি', 'devnahian-school-website' ),
			'speeches'   => __( '৩. বাণীসমূহ (Speeches)', 'devnahian-school-website' ),
			'corners'    => __( '৪. একাডেমিক কর্নার', 'devnahian-school-website' ),
			'facilities' => __( '৫. ক্যাম্পাস সুবিধাসমূহ', 'devnahian-school-website' ),
			'cta'        => __( '৬. ভর্তি CTA ব্যানার', 'devnahian-school-website' ),
		);
		?>
		<div class="dnt-mb-wrap">
			<div class="dnt-mb-sub-tabs">
				<?php $first = true; ?>
				<?php foreach ( $sub_tabs as $tab_key => $tab_label ) : ?>
					<button type="button" class="dnt-mb-sub-tab <?php echo $first ? 'is-active' : ''; ?>" data-tab="<?php echo esc_attr( $tab_key ); ?>"><?php echo esc_html( $tab_label ); ?></button>
					<?php $first = false; ?>
				<?php endforeach; ?>
			</div>

			<!-- 1. HERO -->
			<div class="dnt-mb-box dnt-mb-sub-panel" data-panel="hero">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( 'হিরো ব্যানার সেটিংস (Hero Banner Settings)', 'devnahian-school-website' ); ?></h4>
				<?php devnahian_home_render_image_picker( __( 'হিরো ব্যাকগ্রাউন্ড ছবি (Hero Background Image)', 'devnahian-school-website' ), 'dnt_hm[hero_bg_url]', $m['hero_bg_url'] ); ?>

				<div class="dnt-mb-grid-2 dnt-mb-mt-md">
					<div class="dnt-mb-lang-col">
						<span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'ব্যাজ টেক্সট (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[hero_badge_bn]" value="<?php echo esc_attr( $m['hero_badge_bn'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'প্রধান শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[hero_title_bn]" value="<?php echo esc_attr( $m['hero_title_bn'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'সংক্ষিপ্ত বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[hero_desc_bn]" rows="3"><?php echo esc_textarea( $m['hero_desc_bn'] ); ?></textarea></div>
						<div class="dnt-mb-grid-2">
							<div class="dnt-mb-field"><label><?php esc_html_e( 'প্রথম বাটন লেখা (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[hero_btn1_text_bn]" value="<?php echo esc_attr( $m['hero_btn1_text_bn'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'দ্বিতীয় বাটন লেখা (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[hero_btn2_text_bn]" value="<?php echo esc_attr( $m['hero_btn2_text_bn'] ); ?>"></div>
						</div>
					</div>
					<div class="dnt-mb-lang-col">
						<span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Badge Text (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[hero_badge_en]" value="<?php echo esc_attr( $m['hero_badge_en'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Main Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[hero_title_en]" value="<?php echo esc_attr( $m['hero_title_en'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Short Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[hero_desc_en]" rows="3"><?php echo esc_textarea( $m['hero_desc_en'] ); ?></textarea></div>
						<div class="dnt-mb-grid-2">
							<div class="dnt-mb-field"><label><?php esc_html_e( 'First Button Label (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[hero_btn1_text_en]" value="<?php echo esc_attr( $m['hero_btn1_text_en'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Second Button Label (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[hero_btn2_text_en]" value="<?php echo esc_attr( $m['hero_btn2_text_en'] ); ?>"></div>
						</div>
					</div>
				</div>

				<div class="dnt-mb-grid-2 dnt-mb-mt-md">
					<div class="dnt-mb-field"><label><?php esc_html_e( 'প্রথম বাটন লিংক (Button 1 URL)', 'devnahian-school-website' ); ?></label><input type="url" name="dnt_hm[hero_btn1_url]" value="<?php echo esc_url( $m['hero_btn1_url'] ); ?>"></div>
					<div class="dnt-mb-field"><label><?php esc_html_e( 'দ্বিতীয় বাটন লিংক (Button 2 URL)', 'devnahian-school-website' ); ?></label><input type="url" name="dnt_hm[hero_btn2_url]" value="<?php echo esc_url( $m['hero_btn2_url'] ); ?>"></div>
				</div>
			</div>

			<!-- 2. ABOUT -->
			<div class="dnt-mb-box dnt-mb-sub-panel dnt-mb-hidden" data-panel="about">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( 'প্রতিষ্ঠান পরিচিতি ও মূল বৈশিষ্ট্যসমূহ (About Institution)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-mb-grid-2">
					<div class="dnt-mb-lang-col">
						<span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[about_title_bn]" value="<?php echo esc_attr( $m['about_title_bn'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'প্রথম অনুচ্ছেদ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[about_p1_bn]" rows="3"><?php echo esc_textarea( $m['about_p1_bn'] ); ?></textarea></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'দ্বিতীয় অনুচ্ছেদ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[about_p2_bn]" rows="3"><?php echo esc_textarea( $m['about_p2_bn'] ); ?></textarea></div>
					</div>
					<div class="dnt-mb-lang-col">
						<span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Section Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[about_title_en]" value="<?php echo esc_attr( $m['about_title_en'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'First Paragraph (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[about_p1_en]" rows="3"><?php echo esc_textarea( $m['about_p1_en'] ); ?></textarea></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Second Paragraph (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[about_p2_en]" rows="3"><?php echo esc_textarea( $m['about_p2_en'] ); ?></textarea></div>
					</div>
				</div>

				<div class="dnt-mb-field dnt-mb-mt-md">
					<label><?php esc_html_e( 'বিস্তারিত পেজ লিংক (Read More URL)', 'devnahian-school-website' ); ?></label>
					<input type="url" name="dnt_hm[about_more_url]" value="<?php echo esc_url( $m['about_more_url'] ); ?>">
				</div>

				<div class="dnt-mb-box-header dnt-mb-mt-md">
					<strong><?php esc_html_e( 'মূল বৈশিষ্ট্য কার্ডসমূহ (Key Highlights)', 'devnahian-school-website' ); ?></strong>
					<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-hm-features-list" data-tpl="#dnt-hm-feature-tpl"><?php esc_html_e( '+ বৈশিষ্ট্য যোগ করুন', 'devnahian-school-website' ); ?></button>
				</div>

				<div id="dnt-hm-features-list">
					<?php foreach ( $features as $idx => $feat ) : ?>
						<div class="dnt-mb-card">
							<div class="dnt-mb-card-top">
								<span class="dnt-mb-badge"><?php echo esc_html( sprintf( __( 'বৈশিষ্ট্য #%d', 'devnahian-school-website' ), (int) $idx + 1 ) ); ?></span>
								<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছে ফেলুন', 'devnahian-school-website' ); ?></button>
							</div>
							<div class="dnt-mb-grid-2">
								<div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[features][<?php echo esc_attr( $idx ); ?>][title_bn]" value="<?php echo esc_attr( $feat['title_bn'] ?? '' ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[features][<?php echo esc_attr( $idx ); ?>][desc_bn]" value="<?php echo esc_attr( $feat['desc_bn'] ?? '' ); ?>"></div>
								</div>
								<div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[features][<?php echo esc_attr( $idx ); ?>][title_en]" value="<?php echo esc_attr( $feat['title_en'] ?? '' ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[features][<?php echo esc_attr( $idx ); ?>][desc_en]" value="<?php echo esc_attr( $feat['desc_en'] ?? '' ); ?>"></div>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- 3. SPEECHES -->
			<div class="dnt-mb-box dnt-mb-sub-panel dnt-mb-hidden" data-panel="speeches">
				<div class="dnt-mb-box-header">
					<h4 class="dnt-mb-box-title"><?php esc_html_e( 'সভাপতি, অধ্যক্ষ ও উপাধ্যক্ষের বাণী (Messages / Speeches)', 'devnahian-school-website' ); ?></h4>
					<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-hm-speeches-list" data-tpl="#dnt-hm-speech-tpl"><?php esc_html_e( '+ নতুন বাণী যোগ করুন', 'devnahian-school-website' ); ?></button>
				</div>

				<div id="dnt-hm-speeches-list">
					<?php foreach ( $speeches as $idx => $sp ) : ?>
						<div class="dnt-mb-card">
							<div class="dnt-mb-card-top">
								<span class="dnt-mb-badge"><?php echo esc_html( sprintf( __( 'বাণী কার্ড #%d', 'devnahian-school-website' ), (int) $idx + 1 ) ); ?></span>
								<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছে ফেলুন', 'devnahian-school-website' ); ?></button>
							</div>
							<div class="dnt-mb-grid-2 dnt-mb-mb-md">
								<?php devnahian_home_render_image_picker( __( 'ছবি (Photo)', 'devnahian-school-website' ), 'dnt_hm[speeches][' . $idx . '][photo_url]', $sp['photo_url'] ?? '' ); ?>
								<div class="dnt-mb-field"><label><?php esc_html_e( 'সম্পূর্ণ বাণী পেজের লিংক (Full Message URL)', 'devnahian-school-website' ); ?></label><input type="url" name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][link_url]" value="<?php echo esc_url( $sp['link_url'] ?? '' ); ?>"></div>
							</div>
							<div class="dnt-mb-grid-2">
								<div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'কার্ড শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][heading_bn]" value="<?php echo esc_attr( $sp['heading_bn'] ?? '' ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'নাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][name_bn]" value="<?php echo esc_attr( $sp['name_bn'] ?? '' ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'পদবি (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][role_bn]" value="<?php echo esc_attr( $sp['role_bn'] ?? '' ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'সংক্ষিপ্ত বাণী (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][quote_bn]" rows="3"><?php echo esc_textarea( $sp['quote_bn'] ?? '' ); ?></textarea></div>
								</div>
								<div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Card Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][heading_en]" value="<?php echo esc_attr( $sp['heading_en'] ?? '' ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Name (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][name_en]" value="<?php echo esc_attr( $sp['name_en'] ?? '' ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Designation (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][role_en]" value="<?php echo esc_attr( $sp['role_en'] ?? '' ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Short Message (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][quote_en]" rows="3"><?php echo esc_textarea( $sp['quote_en'] ?? '' ); ?></textarea></div>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- 4. ACADEMIC QUICK LINKS CORNER -->
			<div class="dnt-mb-box dnt-mb-sub-panel dnt-mb-hidden" data-panel="corners">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( 'একাডেমিক ও প্রশাসনিক তথ্য কর্নার (Quick Information Portal)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-mb-grid-2">
					<div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[corner_heading_bn]" value="<?php echo esc_attr( $m['corner_heading_bn'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'উপ-শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[corner_sub_bn]" value="<?php echo esc_attr( $m['corner_sub_bn'] ); ?>"></div>
					</div>
					<div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[corner_heading_en]" value="<?php echo esc_attr( $m['corner_heading_en'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Subtitle (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[corner_sub_en]" value="<?php echo esc_attr( $m['corner_sub_en'] ); ?>"></div>
					</div>
				</div>

				<div class="dnt-mb-box-header dnt-mb-mt-md">
					<strong><?php esc_html_e( 'কর্নার কার্ডসমূহ (Quick Portal Cards)', 'devnahian-school-website' ); ?></strong>
					<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-hm-corners-list" data-tpl="#dnt-hm-corner-tpl"><?php esc_html_e( '+ নতুন কর্নার কার্ড', 'devnahian-school-website' ); ?></button>
				</div>

				<div id="dnt-hm-corners-list">
					<?php foreach ( $corners as $idx => $cr ) : ?>
						<div class="dnt-mb-card">
							<div class="dnt-mb-card-top">
								<span class="dnt-mb-badge"><?php echo esc_html( sprintf( __( 'কর্নার কার্ড #%d', 'devnahian-school-website' ), (int) $idx + 1 ) ); ?></span>
								<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছে ফেলুন', 'devnahian-school-website' ); ?></button>
							</div>
							<div class="dnt-mb-grid-2">
								<div class="dnt-mb-field"><label><?php esc_html_e( 'আইকন (Icon)', 'devnahian-school-website' ); ?></label><select name="dnt_hm[corners][<?php echo esc_attr( $idx ); ?>][icon]"><?php echo devnahian_mb_render_icon_options( $icon_choices, $cr['icon'] ?? 'admission' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select></div>
								<div class="dnt-mb-field"><label><?php esc_html_e( 'পেজ লিংক (Page URL)', 'devnahian-school-website' ); ?></label><input type="url" name="dnt_hm[corners][<?php echo esc_attr( $idx ); ?>][url]" value="<?php echo esc_url( $cr['url'] ?? '' ); ?>"></div>
							</div>
							<div class="dnt-mb-grid-2">
								<div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[corners][<?php echo esc_attr( $idx ); ?>][title_bn]" value="<?php echo esc_attr( $cr['title_bn'] ?? '' ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'সংক্ষিপ্ত বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[corners][<?php echo esc_attr( $idx ); ?>][desc_bn]" value="<?php echo esc_attr( $cr['desc_bn'] ?? '' ); ?>"></div>
								</div>
								<div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[corners][<?php echo esc_attr( $idx ); ?>][title_en]" value="<?php echo esc_attr( $cr['title_en'] ?? '' ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Short Description (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[corners][<?php echo esc_attr( $idx ); ?>][desc_en]" value="<?php echo esc_attr( $cr['desc_en'] ?? '' ); ?>"></div>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- 5. FACILITIES -->
			<div class="dnt-mb-box dnt-mb-sub-panel dnt-mb-hidden" data-panel="facilities">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( 'আমাদের ক্যাম্পাস সুবিধাসমূহ (Facilities Section)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-mb-grid-2">
					<div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[fac_heading_bn]" value="<?php echo esc_attr( $m['fac_heading_bn'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'উপ-শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[fac_subtitle_bn]" rows="2"><?php echo esc_textarea( $m['fac_subtitle_bn'] ); ?></textarea></div>
					</div>
					<div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[fac_heading_en]" value="<?php echo esc_attr( $m['fac_heading_en'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Subtitle (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[fac_subtitle_en]" rows="2"><?php echo esc_textarea( $m['fac_subtitle_en'] ); ?></textarea></div>
					</div>
				</div>

				<div class="dnt-mb-box-header dnt-mb-mt-md">
					<strong><?php esc_html_e( 'সুবিধাসমূহের কার্ড (Facility Cards)', 'devnahian-school-website' ); ?></strong>
					<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-hm-facilities-list" data-tpl="#dnt-hm-facility-tpl"><?php esc_html_e( '+ নতুন সুবিধা যোগ করুন', 'devnahian-school-website' ); ?></button>
				</div>

				<div id="dnt-hm-facilities-list">
					<?php foreach ( $facilities as $idx => $fac ) : ?>
						<div class="dnt-mb-card">
							<div class="dnt-mb-card-top">
								<span class="dnt-mb-badge"><?php echo esc_html( sprintf( __( 'সুবিধা কার্ড #%d', 'devnahian-school-website' ), (int) $idx + 1 ) ); ?></span>
								<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছে ফেলুন', 'devnahian-school-website' ); ?></button>
							</div>
							<div class="dnt-mb-grid-2">
								<div class="dnt-mb-field"><label><?php esc_html_e( 'আইকন (SVG Icon)', 'devnahian-school-website' ); ?></label><select name="dnt_hm[facilities][<?php echo esc_attr( $idx ); ?>][icon]"><?php echo devnahian_mb_render_icon_options( $icon_choices, $fac['icon'] ?? 'building' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select></div>
								<div class="dnt-mb-field"><label><?php esc_html_e( 'বিস্তারিত লিংক (URL)', 'devnahian-school-website' ); ?></label><input type="url" name="dnt_hm[facilities][<?php echo esc_attr( $idx ); ?>][url]" value="<?php echo esc_url( $fac['url'] ?? '' ); ?>"></div>
							</div>
							<div class="dnt-mb-grid-2">
								<div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[facilities][<?php echo esc_attr( $idx ); ?>][title_bn]" value="<?php echo esc_attr( $fac['title_bn'] ?? '' ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[facilities][<?php echo esc_attr( $idx ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $fac['desc_bn'] ?? '' ); ?></textarea></div>
								</div>
								<div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[facilities][<?php echo esc_attr( $idx ); ?>][title_en]" value="<?php echo esc_attr( $fac['title_en'] ?? '' ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[facilities][<?php echo esc_attr( $idx ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $fac['desc_en'] ?? '' ); ?></textarea></div>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- 6. ADMISSION CTA -->
			<div class="dnt-mb-box dnt-mb-sub-panel dnt-mb-hidden" data-panel="cta">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( 'ভর্তি ও যোগাযোগ কল-টু-অ্যাকশন ব্যানার (Admission CTA)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-mb-grid-2">
					<div class="dnt-mb-lang-col">
						<span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'ব্যাজ টেক্সট (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[cta_badge_bn]" value="<?php echo esc_attr( $m['cta_badge_bn'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[cta_title_bn]" value="<?php echo esc_attr( $m['cta_title_bn'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[cta_desc_bn]" rows="2"><?php echo esc_textarea( $m['cta_desc_bn'] ); ?></textarea></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'বাটন লেখা (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[cta_btn_text_bn]" value="<?php echo esc_attr( $m['cta_btn_text_bn'] ); ?>"></div>
					</div>
					<div class="dnt-mb-lang-col">
						<span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Badge Text (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[cta_badge_en]" value="<?php echo esc_attr( $m['cta_badge_en'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[cta_title_en]" value="<?php echo esc_attr( $m['cta_title_en'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[cta_desc_en]" rows="2"><?php echo esc_textarea( $m['cta_desc_en'] ); ?></textarea></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Button Label (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[cta_btn_text_en]" value="<?php echo esc_attr( $m['cta_btn_text_en'] ); ?>"></div>
					</div>
				</div>
				<div class="dnt-mb-field dnt-mb-mt-md">
					<label><?php esc_html_e( 'CTA বাটন লিংক (CTA Button URL)', 'devnahian-school-website' ); ?></label>
					<input type="url" name="dnt_hm[cta_btn_url]" value="<?php echo esc_url( $m['cta_btn_url'] ); ?>">
				</div>
			</div>

			<!-- REPEATER TEMPLATES -->
			<script type="text/template" id="dnt-hm-feature-tpl">
				<div class="dnt-mb-card">
					<div class="dnt-mb-card-top"><span class="dnt-mb-badge">বৈশিষ্ট্য #__NUM__</span><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছে ফেলুন</button></div>
					<div class="dnt-mb-grid-2">
						<div><div class="dnt-mb-field"><label>শিরোনাম (বাংলা)</label><input type="text" name="dnt_hm[features][__INDEX__][title_bn]"></div><div class="dnt-mb-field"><label>বিবরণ (বাংলা)</label><input type="text" name="dnt_hm[features][__INDEX__][desc_bn]"></div></div>
						<div><div class="dnt-mb-field"><label>Title (English)</label><input type="text" name="dnt_hm[features][__INDEX__][title_en]"></div><div class="dnt-mb-field"><label>Description (English)</label><input type="text" name="dnt_hm[features][__INDEX__][desc_en]"></div></div>
					</div>
				</div>
			</script>

			<script type="text/template" id="dnt-hm-speech-tpl">
				<div class="dnt-mb-card">
					<div class="dnt-mb-card-top"><span class="dnt-mb-badge">বাণী কার্ড #__NUM__</span><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছে ফেলুন</button></div>
					<div class="dnt-mb-grid-2 dnt-mb-mb-md">
						<?php devnahian_home_render_image_picker( __( 'ছবি (Photo)', 'devnahian-school-website' ), 'dnt_hm[speeches][__INDEX__][photo_url]', '' ); ?>
						<div class="dnt-mb-field"><label>সম্পূর্ণ বাণী লিংক (URL)</label><input type="url" name="dnt_hm[speeches][__INDEX__][link_url]"></div>
					</div>
					<div class="dnt-mb-grid-2">
						<div><div class="dnt-mb-field"><label>কার্ড শিরোনাম (বাংলা)</label><input type="text" name="dnt_hm[speeches][__INDEX__][heading_bn]"></div><div class="dnt-mb-field"><label>নাম (বাংলা)</label><input type="text" name="dnt_hm[speeches][__INDEX__][name_bn]"></div><div class="dnt-mb-field"><label>পদবি (বাংলা)</label><input type="text" name="dnt_hm[speeches][__INDEX__][role_bn]"></div><div class="dnt-mb-field"><label>সংক্ষিপ্ত বাণী (বাংলা)</label><textarea name="dnt_hm[speeches][__INDEX__][quote_bn]" rows="3"></textarea></div></div>
						<div><div class="dnt-mb-field"><label>Card Heading (English)</label><input type="text" name="dnt_hm[speeches][__INDEX__][heading_en]"></div><div class="dnt-mb-field"><label>Name (English)</label><input type="text" name="dnt_hm[speeches][__INDEX__][name_en]"></div><div class="dnt-mb-field"><label>Designation (English)</label><input type="text" name="dnt_hm[speeches][__INDEX__][role_en]"></div><div class="dnt-mb-field"><label>Short Message (English)</label><textarea name="dnt_hm[speeches][__INDEX__][quote_en]" rows="3"></textarea></div></div>
					</div>
				</div>
			</script>

			<script type="text/template" id="dnt-hm-corner-tpl">
				<div class="dnt-mb-card">
					<div class="dnt-mb-card-top"><span class="dnt-mb-badge">কর্নার কার্ড #__NUM__</span><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছে ফেলুন</button></div>
					<div class="dnt-mb-grid-2"><div class="dnt-mb-field"><label>আইকন (Icon)</label><select name="dnt_hm[corners][__INDEX__][icon]"><?php echo devnahian_mb_render_icon_options( $icon_choices, 'admission' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select></div><div class="dnt-mb-field"><label>পেজ লিংক (Page URL)</label><input type="url" name="dnt_hm[corners][__INDEX__][url]"></div></div>
					<div class="dnt-mb-grid-2">
						<div><div class="dnt-mb-field"><label>শিরোনাম (বাংলা)</label><input type="text" name="dnt_hm[corners][__INDEX__][title_bn]"></div><div class="dnt-mb-field"><label>সংক্ষিপ্ত বিবরণ (বাংলা)</label><input type="text" name="dnt_hm[corners][__INDEX__][desc_bn]"></div></div>
						<div><div class="dnt-mb-field"><label>Title (English)</label><input type="text" name="dnt_hm[corners][__INDEX__][title_en]"></div><div class="dnt-mb-field"><label>Short Description (English)</label><input type="text" name="dnt_hm[corners][__INDEX__][desc_en]"></div></div>
					</div>
				</div>
			</script>

			<script type="text/template" id="dnt-hm-facility-tpl">
				<div class="dnt-mb-card">
					<div class="dnt-mb-card-top"><span class="dnt-mb-badge">সুবিধা কার্ড #__NUM__</span><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছে ফেলুন</button></div>
					<div class="dnt-mb-grid-2"><div class="dnt-mb-field"><label>আইকন (SVG Icon)</label><select name="dnt_hm[facilities][__INDEX__][icon]"><?php echo devnahian_mb_render_icon_options( $icon_choices, 'building' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select></div><div class="dnt-mb-field"><label>বিস্তারিত লিংক (URL)</label><input type="url" name="dnt_hm[facilities][__INDEX__][url]"></div></div>
					<div class="dnt-mb-grid-2">
						<div><div class="dnt-mb-field"><label>শিরোনাম (বাংলা)</label><input type="text" name="dnt_hm[facilities][__INDEX__][title_bn]"></div><div class="dnt-mb-field"><label>বিবরণ (বাংলা)</label><textarea name="dnt_hm[facilities][__INDEX__][desc_bn]" rows="2"></textarea></div></div>
						<div><div class="dnt-mb-field"><label>Title (English)</label><input type="text" name="dnt_hm[facilities][__INDEX__][title_en]"></div><div class="dnt-mb-field"><label>Description (English)</label><textarea name="dnt_hm[facilities][__INDEX__][desc_en]" rows="2"></textarea></div></div>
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
		if ( ! devnahian_mb_can_save_page( $post_id, 'devnahian_home_meta_nonce', 'devnahian_save_home_meta_action' ) ) {
			return;
		}
		if ( ! devnahian_is_home_page_builder_target( $post_id ) ) {
			return;
		}

		$raw = isset( $_POST['dnt_hm'] ) && is_array( $_POST['dnt_hm'] ) ? wp_unslash( $_POST['dnt_hm'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		$clean_features = array();
		if ( ! empty( $raw['features'] ) && is_array( $raw['features'] ) ) {
			foreach ( $raw['features'] as $item ) {
				if ( ! is_array( $item ) ) {
					continue;
				}
				$title_bn = sanitize_text_field( (string) ( $item['title_bn'] ?? '' ) );
				$title_en = sanitize_text_field( (string) ( $item['title_en'] ?? '' ) );
				$desc_bn  = sanitize_text_field( (string) ( $item['desc_bn'] ?? '' ) );
				$desc_en  = sanitize_text_field( (string) ( $item['desc_en'] ?? '' ) );
				if ( '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_features[] = compact( 'title_bn', 'title_en', 'desc_bn', 'desc_en' );
				}
			}
		}

		$clean_speeches = array();
		if ( ! empty( $raw['speeches'] ) && is_array( $raw['speeches'] ) ) {
			foreach ( $raw['speeches'] as $item ) {
				if ( ! is_array( $item ) ) {
					continue;
				}
				$heading_bn = sanitize_text_field( (string) ( $item['heading_bn'] ?? '' ) );
				$heading_en = sanitize_text_field( (string) ( $item['heading_en'] ?? '' ) );
				$name_bn    = sanitize_text_field( (string) ( $item['name_bn'] ?? '' ) );
				$name_en    = sanitize_text_field( (string) ( $item['name_en'] ?? '' ) );
				$role_bn    = sanitize_text_field( (string) ( $item['role_bn'] ?? '' ) );
				$role_en    = sanitize_text_field( (string) ( $item['role_en'] ?? '' ) );
				$quote_bn   = sanitize_textarea_field( (string) ( $item['quote_bn'] ?? '' ) );
				$quote_en   = sanitize_textarea_field( (string) ( $item['quote_en'] ?? '' ) );
				$photo_url  = esc_url_raw( (string) ( $item['photo_url'] ?? '' ) );
				$link_url   = esc_url_raw( (string) ( $item['link_url'] ?? '' ) );
				if ( '' !== $heading_bn || '' !== $heading_en || '' !== $name_bn || '' !== $name_en || '' !== $quote_bn || '' !== $quote_en ) {
					$clean_speeches[] = compact( 'heading_bn', 'heading_en', 'name_bn', 'name_en', 'role_bn', 'role_en', 'quote_bn', 'quote_en', 'photo_url', 'link_url' );
				}
			}
		}

		$clean_data = array(
			'hero_bg_url'       => esc_url_raw( (string) ( $raw['hero_bg_url'] ?? '' ) ),
			'hero_badge_bn'     => sanitize_text_field( (string) ( $raw['hero_badge_bn'] ?? '' ) ),
			'hero_badge_en'     => sanitize_text_field( (string) ( $raw['hero_badge_en'] ?? '' ) ),
			'hero_title_bn'     => sanitize_text_field( (string) ( $raw['hero_title_bn'] ?? '' ) ),
			'hero_title_en'     => sanitize_text_field( (string) ( $raw['hero_title_en'] ?? '' ) ),
			'hero_desc_bn'      => sanitize_textarea_field( (string) ( $raw['hero_desc_bn'] ?? '' ) ),
			'hero_desc_en'      => sanitize_textarea_field( (string) ( $raw['hero_desc_en'] ?? '' ) ),
			'hero_btn1_text_bn' => sanitize_text_field( (string) ( $raw['hero_btn1_text_bn'] ?? '' ) ),
			'hero_btn1_text_en' => sanitize_text_field( (string) ( $raw['hero_btn1_text_en'] ?? '' ) ),
			'hero_btn1_url'     => esc_url_raw( (string) ( $raw['hero_btn1_url'] ?? '' ) ),
			'hero_btn2_text_bn' => sanitize_text_field( (string) ( $raw['hero_btn2_text_bn'] ?? '' ) ),
			'hero_btn2_text_en' => sanitize_text_field( (string) ( $raw['hero_btn2_text_en'] ?? '' ) ),
			'hero_btn2_url'     => esc_url_raw( (string) ( $raw['hero_btn2_url'] ?? '' ) ),
			'about_title_bn'    => sanitize_text_field( (string) ( $raw['about_title_bn'] ?? '' ) ),
			'about_title_en'    => sanitize_text_field( (string) ( $raw['about_title_en'] ?? '' ) ),
			'about_p1_bn'       => sanitize_textarea_field( (string) ( $raw['about_p1_bn'] ?? '' ) ),
			'about_p1_en'       => sanitize_textarea_field( (string) ( $raw['about_p1_en'] ?? '' ) ),
			'about_p2_bn'       => sanitize_textarea_field( (string) ( $raw['about_p2_bn'] ?? '' ) ),
			'about_p2_en'       => sanitize_textarea_field( (string) ( $raw['about_p2_en'] ?? '' ) ),
			'about_more_url'    => esc_url_raw( (string) ( $raw['about_more_url'] ?? '' ) ),
			'features'          => $clean_features,
			'speeches'          => $clean_speeches,
			'corner_heading_bn' => sanitize_text_field( (string) ( $raw['corner_heading_bn'] ?? '' ) ),
			'corner_heading_en' => sanitize_text_field( (string) ( $raw['corner_heading_en'] ?? '' ) ),
			'corner_sub_bn'     => sanitize_text_field( (string) ( $raw['corner_sub_bn'] ?? '' ) ),
			'corner_sub_en'     => sanitize_text_field( (string) ( $raw['corner_sub_en'] ?? '' ) ),
			'corners'           => devnahian_home_sanitize_icon_link_items( $raw['corners'] ?? array(), 'admission', 'text' ),
			'fac_heading_bn'    => sanitize_text_field( (string) ( $raw['fac_heading_bn'] ?? '' ) ),
			'fac_heading_en'    => sanitize_text_field( (string) ( $raw['fac_heading_en'] ?? '' ) ),
			'fac_subtitle_bn'   => sanitize_textarea_field( (string) ( $raw['fac_subtitle_bn'] ?? '' ) ),
			'fac_subtitle_en'   => sanitize_textarea_field( (string) ( $raw['fac_subtitle_en'] ?? '' ) ),
			'facilities'        => devnahian_home_sanitize_icon_link_items( $raw['facilities'] ?? array(), 'building', 'textarea' ),
			'cta_badge_bn'      => sanitize_text_field( (string) ( $raw['cta_badge_bn'] ?? '' ) ),
			'cta_badge_en'      => sanitize_text_field( (string) ( $raw['cta_badge_en'] ?? '' ) ),
			'cta_title_bn'      => sanitize_text_field( (string) ( $raw['cta_title_bn'] ?? '' ) ),
			'cta_title_en'      => sanitize_text_field( (string) ( $raw['cta_title_en'] ?? '' ) ),
			'cta_desc_bn'       => sanitize_textarea_field( (string) ( $raw['cta_desc_bn'] ?? '' ) ),
			'cta_desc_en'       => sanitize_textarea_field( (string) ( $raw['cta_desc_en'] ?? '' ) ),
			'cta_btn_text_bn'   => sanitize_text_field( (string) ( $raw['cta_btn_text_bn'] ?? '' ) ),
			'cta_btn_text_en'   => sanitize_text_field( (string) ( $raw['cta_btn_text_en'] ?? '' ) ),
			'cta_btn_url'       => esc_url_raw( (string) ( $raw['cta_btn_url'] ?? '' ) ),
		);

		update_post_meta( $post_id, '_devnahian_home_page_data', $clean_data );
	}
);