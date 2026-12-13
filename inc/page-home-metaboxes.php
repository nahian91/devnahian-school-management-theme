<?php
/**
 * Custom Bilingual Meta Boxes for Home Page Template (Bangladesh School/College Standard)
 * File: inc/page-home-metaboxes.php
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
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
		$bn = (string) $bn;
		$en = (string) $en;

		if ( function_exists( 'devnahian_t' ) ) {
			return devnahian_t( $bn, $en );
		}

		$is_en = function_exists( 'devnahian_get_current_lang' )
			? ( 'en' === devnahian_get_current_lang() )
			: ( 0 === strpos( strtolower( (string) get_locale() ), 'en' ) );

		if ( $is_en && '' !== $en ) {
			return $en;
		}
		return '' !== $bn ? $bn : $en;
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
			// Hero Section.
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

			// About Section.
			'about_title_bn'    => '',
			'about_title_en'    => '',
			'about_p1_bn'       => '',
			'about_p1_en'       => '',
			'about_p2_bn'       => '',
			'about_p2_en'       => '',
			'about_more_url'    => '',
			'features'          => array(),

			// Speeches (Chairman, Principal, Vice Principal).
			'speeches'          => array(),

			// Academic Quick Links Corner.
			'corner_heading_bn' => '',
			'corner_heading_en' => '',
			'corner_sub_bn'     => '',
			'corner_sub_en'     => '',
			'corners'           => array(),

			// Facilities Section.
			'fac_heading_bn'    => '',
			'fac_heading_en'    => '',
			'fac_subtitle_bn'   => '',
			'fac_subtitle_en'   => '',
			'facilities'        => array(),

			// Bottom Admission CTA Banner.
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

if ( ! function_exists( 'devnahian_register_home_page_metabox' ) ) {
	/**
	 * Register Home Page Metabox when Home template or Front Page is edited.
	 *
	 * @param string  $post_type Post type.
	 * @param WP_Post $post      Post object.
	 */
	function devnahian_register_home_page_metabox( $post_type, $post ) {
		if ( 'page' !== $post_type || ! $post instanceof WP_Post ) {
			return;
		}

		$template      = strtolower( (string) get_page_template_slug( $post->ID ) );
		$front_page_id = (int) get_option( 'page_on_front' );

		if ( (int) $post->ID !== $front_page_id && false === strpos( $template, 'home' ) ) {
			return;
		}

		add_meta_box(
			'devnahian_home_page_metabox',
			__( 'হোম পেইজ সেটিংস (Home Page Builder — বাংলা & English)', 'devnahian-school-website' ),
			'devnahian_render_home_page_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes', 'devnahian_register_home_page_metabox', 10, 2 );
}

if ( ! function_exists( 'devnahian_enqueue_home_metabox_assets' ) ) {
	/**
	 * Enqueue media uploader and inline JS/CSS for Home Page metabox.
	 *
	 * @param string $hook Current admin hook.
	 */
	function devnahian_enqueue_home_metabox_assets( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		global $post;
		if ( ! $post instanceof WP_Post || 'page' !== $post->post_type ) {
			return;
		}

		$template      = strtolower( (string) get_page_template_slug( $post->ID ) );
		$front_page_id = (int) get_option( 'page_on_front' );
		if ( (int) $post->ID !== $front_page_id && false === strpos( $template, 'home' ) ) {
			return;
		}

		if ( function_exists( 'wp_enqueue_media' ) ) {
			wp_enqueue_media();
		}

		$css = '
			.dnt-hm-mb-wrap{padding:6px 0;}
			.dnt-hm-mb-tabs{display:flex;flex-wrap:wrap;gap:6px;background:#f1f5f9;padding:8px;border-radius:8px;margin-bottom:16px;border:1px solid #e2e8f0;}
			.dnt-hm-mb-tab{background:#ffffff;border:1px solid #cbd5e1;border-radius:6px;padding:8px 14px;font-size:12.5px;font-weight:700;color:#334155;cursor:pointer;transition:all 0.18s;}
			.dnt-hm-mb-tab:hover{border-color:#006a4e;color:#006a4e;}
			.dnt-hm-mb-tab.is-active{background:#006a4e;border-color:#005a42;color:#ffffff;}
			.dnt-hm-mb-panel{background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:16px;}
			.dnt-hm-mb-sec-title{margin:0 0 14px;padding-bottom:8px;border-bottom:1px solid #e2e8f0;font-size:14px;font-weight:700;color:#006a4e;}
			.dnt-hm-mb-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
			.dnt-hm-mb-grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;}
			.dnt-hm-mb-field{margin-bottom:12px;}
			.dnt-hm-mb-field:last-child{margin-bottom:0;}
			.dnt-hm-mb-field label{display:block;font-weight:600;font-size:12.5px;color:#334155;margin-bottom:5px;}
			.dnt-hm-mb-field input[type="text"],
			.dnt-hm-mb-field input[type="url"],
			.dnt-hm-mb-field select,
			.dnt-hm-mb-field textarea{width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:7px 10px;background:#ffffff;}
			.dnt-hm-mb-img-row{display:flex;align-items:center;gap:12px;flex-wrap:wrap;}
			.dnt-hm-mb-prev{width:140px;height:80px;border:1px dashed #cbd5e1;border-radius:6px;background:#ffffff;display:flex;align-items:center;justify-content:center;overflow:hidden;font-size:11px;color:#64748b;}
			.dnt-hm-mb-prev img{width:100%;height:100%;object-fit:cover;display:block;}
			.dnt-hm-rep-card{background:#ffffff;border:1px solid #cbd5e1;border-left:4px solid #006a4e;border-radius:8px;padding:14px;margin-bottom:12px;}
			.dnt-hm-rep-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;padding-bottom:8px;border-bottom:1px solid #f1f5f9;}
			@media(max-width:782px){.dnt-hm-mb-grid,.dnt-hm-mb-grid-3{grid-template-columns:1fr;}}
		';
		wp_add_inline_style( 'wp-admin', $css );

		$js = "
			jQuery(document).ready(function($) {
				$('.dnt-hm-mb-tab').on('click', function(e) {
					e.preventDefault();
					var tab = $(this).data('tab');
					$('.dnt-hm-mb-tab').removeClass('is-active');
					$(this).addClass('is-active');
					$('.dnt-hm-mb-panel').hide();
					$('.dnt-hm-mb-panel[data-panel=\"' + tab + '\"]').show();
				});

				$(document).on('click', '.dnt-hm-upload-btn', function(e) {
					e.preventDefault();
					if (typeof wp === 'undefined' || !wp.media) return;
					var wrap = $(this).closest('.dnt-hm-mb-img-row');
					var input = wrap.find('.dnt-hm-img-input');
					var prev = wrap.find('.dnt-hm-mb-prev');
					var rem = wrap.find('.dnt-hm-remove-btn');
					var frame = wp.media({ title: 'ছবি নির্বাচন করুন', button: { text: 'ব্যবহার করুন' }, library: { type: 'image' }, multiple: false });
					frame.on('select', function() {
						var att = frame.state().get('selection').first().toJSON();
						if (att && att.url) {
							input.val(att.url);
							prev.html('<img src=\"' + att.url + '\" alt=\"\">');
							rem.show();
						}
					});
					frame.open();
				});

				$(document).on('click', '.dnt-hm-remove-btn', function(e) {
					e.preventDefault();
					var wrap = $(this).closest('.dnt-hm-mb-img-row');
					wrap.find('.dnt-hm-img-input').val('');
					wrap.find('.dnt-hm-mb-prev').html('<span>কোনো ছবি নেই</span>');
					$(this).hide();
				});

				$(document).on('click', '.dnt-hm-add-rep', function(e) {
					e.preventDefault();
					var list = $($(this).data('list'));
					var tpl = $($(this).data('tpl')).html();
					var idx = list.find('.dnt-hm-rep-card').length;
					list.append(tpl.replace(/__INDEX__/g, idx));
				});

				$(document).on('click', '.dnt-hm-del-rep', function(e) {
					e.preventDefault();
					$(this).closest('.dnt-hm-rep-card').remove();
				});
			});
		";
		wp_add_inline_script( 'jquery', $js );
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_home_metabox_assets' );
}

if ( ! function_exists( 'devnahian_render_home_page_metabox' ) ) {
	/**
	 * Render Home Page Metabox UI.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_home_page_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_home_meta_action', 'devnahian_home_meta_nonce' );
		$m = devnahian_get_template_home_meta( $post->ID );

		$features   = is_array( $m['features'] ) ? $m['features'] : array();
		$speeches   = is_array( $m['speeches'] ) ? $m['speeches'] : array();
		$corners    = is_array( $m['corners'] ) ? $m['corners'] : array();
		$facilities = is_array( $m['facilities'] ) ? $m['facilities'] : array();

		$icon_choices = array(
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
		?>
		<div class="dnt-hm-mb-wrap">
			<div class="dnt-hm-mb-tabs">
				<button type="button" class="dnt-hm-mb-tab is-active" data-tab="hero"><?php esc_html_e( '১. হিরো ব্যানার', 'devnahian-school-website' ); ?></button>
				<button type="button" class="dnt-hm-mb-tab" data-tab="about"><?php esc_html_e( '২. প্রতিষ্ঠান পরিচিতি', 'devnahian-school-website' ); ?></button>
				<button type="button" class="dnt-hm-mb-tab" data-tab="speeches"><?php esc_html_e( '৩. বাণীসমূহ (Speeches)', 'devnahian-school-website' ); ?></button>
				<button type="button" class="dnt-hm-mb-tab" data-tab="corners"><?php esc_html_e( '৪. একাডেমিক কর্নার', 'devnahian-school-website' ); ?></button>
				<button type="button" class="dnt-hm-mb-tab" data-tab="facilities"><?php esc_html_e( '৫. ক্যাম্পাস সুবিধাসমূহ', 'devnahian-school-website' ); ?></button>
				<button type="button" class="dnt-hm-mb-tab" data-tab="cta"><?php esc_html_e( '৬. ভর্তি CTA ব্যানার', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- PANEL 1: HERO -->
			<div class="dnt-hm-mb-panel" data-panel="hero">
				<h4 class="dnt-hm-mb-sec-title"><?php esc_html_e( 'হিরো ব্যানার সেটিংস (Hero Banner Settings)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-hm-mb-field">
					<label><?php esc_html_e( 'হিরো ব্যাকগ্রাউন্ড ছবি (Hero Background Image)', 'devnahian-school-website' ); ?></label>
					<div class="dnt-hm-mb-img-row">
						<div class="dnt-hm-mb-prev">
							<?php if ( ! empty( $m['hero_bg_url'] ) ) : ?>
								<img src="<?php echo esc_url( $m['hero_bg_url'] ); ?>" alt="">
							<?php else : ?>
								<span><?php esc_html_e( 'কোনো ছবি নেই', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
						</div>
						<div style="flex:1;min-width:200px;">
							<input type="url" class="dnt-hm-img-input" name="dnt_hm[hero_bg_url]" value="<?php echo esc_url( $m['hero_bg_url'] ); ?>" readonly>
							<div style="margin-top:6px;display:flex;gap:8px;">
								<button type="button" class="button button-primary dnt-hm-upload-btn"><?php esc_html_e( 'ছবি নির্বাচন করুন', 'devnahian-school-website' ); ?></button>
								<button type="button" class="button dnt-hm-remove-btn" style="<?php echo empty( $m['hero_bg_url'] ) ? 'display:none;' : ''; ?>"><?php esc_html_e( 'সরান', 'devnahian-school-website' ); ?></button>
							</div>
						</div>
					</div>
				</div>

				<div class="dnt-hm-mb-grid" style="margin-top:14px;">
					<div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'ব্যাজ টেক্সট (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[hero_badge_bn]" value="<?php echo esc_attr( $m['hero_badge_bn'] ); ?>" placeholder="আদর্শ শিক্ষার নির্ভরযোগ্য প্রতিষ্ঠান">
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'প্রধান শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[hero_title_bn]" value="<?php echo esc_attr( $m['hero_title_bn'] ); ?>" placeholder="জ্ঞান, নৈতিকতা ও আধুনিক প্রযুক্তির সমন্বয়ে উজ্জ্বল ভবিষ্যৎ">
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'সংক্ষিপ্ত বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_hm[hero_desc_bn]" rows="3"><?php echo esc_textarea( $m['hero_desc_bn'] ); ?></textarea>
						</div>
						<div class="dnt-hm-mb-grid">
							<div class="dnt-hm-mb-field">
								<label><?php esc_html_e( 'প্রথম বাটন লেখা (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_hm[hero_btn1_text_bn]" value="<?php echo esc_attr( $m['hero_btn1_text_bn'] ); ?>" placeholder="ভর্তি তথ্য জানুন">
							</div>
							<div class="dnt-hm-mb-field">
								<label><?php esc_html_e( 'দ্বিতীয় বাটন লেখা (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_hm[hero_btn2_text_bn]" value="<?php echo esc_attr( $m['hero_btn2_text_bn'] ); ?>" placeholder="যোগাযোগ করুন">
							</div>
						</div>
					</div>

					<div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'Badge Text (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[hero_badge_en]" value="<?php echo esc_attr( $m['hero_badge_en'] ); ?>" placeholder="A Trusted Institution for Quality Education">
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'Main Title (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[hero_title_en]" value="<?php echo esc_attr( $m['hero_title_en'] ); ?>" placeholder="Shaping Bright Futures with Knowledge & Morality">
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'Short Description (English)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_hm[hero_desc_en]" rows="3"><?php echo esc_textarea( $m['hero_desc_en'] ); ?></textarea>
						</div>
						<div class="dnt-hm-mb-grid">
							<div class="dnt-hm-mb-field">
								<label><?php esc_html_e( 'First Button Label (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_hm[hero_btn1_text_en]" value="<?php echo esc_attr( $m['hero_btn1_text_en'] ); ?>" placeholder="Admission Info">
							</div>
							<div class="dnt-hm-mb-field">
								<label><?php esc_html_e( 'Second Button Label (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_hm[hero_btn2_text_en]" value="<?php echo esc_attr( $m['hero_btn2_text_en'] ); ?>" placeholder="Contact Us">
							</div>
						</div>
					</div>
				</div>

				<div class="dnt-hm-mb-grid" style="margin-top:10px;">
					<div class="dnt-hm-mb-field">
						<label><?php esc_html_e( 'প্রথম বাটন লিংক (Button 1 URL)', 'devnahian-school-website' ); ?></label>
						<input type="url" name="dnt_hm[hero_btn1_url]" value="<?php echo esc_url( $m['hero_btn1_url'] ); ?>" placeholder="<?php echo esc_attr( home_url( '/admission/' ) ); ?>">
					</div>
					<div class="dnt-hm-mb-field">
						<label><?php esc_html_e( 'দ্বিতীয় বাটন লিংক (Button 2 URL)', 'devnahian-school-website' ); ?></label>
						<input type="url" name="dnt_hm[hero_btn2_url]" value="<?php echo esc_url( $m['hero_btn2_url'] ); ?>" placeholder="<?php echo esc_attr( home_url( '/contact/' ) ); ?>">
					</div>
				</div>
			</div>

			<!-- PANEL 2: ABOUT -->
			<div class="dnt-hm-mb-panel" data-panel="about" style="display:none;">
				<h4 class="dnt-hm-mb-sec-title"><?php esc_html_e( 'প্রতিষ্ঠান পরিচিতি ও মূল বৈশিষ্ট্যসমূহ (About Institution)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-hm-mb-grid">
					<div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[about_title_bn]" value="<?php echo esc_attr( $m['about_title_bn'] ); ?>" placeholder="প্রতিষ্ঠান পরিচিতি">
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'প্রথম অনুচ্ছেদ (বাংলা)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_hm[about_p1_bn]" rows="3"><?php echo esc_textarea( $m['about_p1_bn'] ); ?></textarea>
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'দ্বিতীয় অনুচ্ছেদ (বাংলা)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_hm[about_p2_bn]" rows="3"><?php echo esc_textarea( $m['about_p2_bn'] ); ?></textarea>
						</div>
					</div>
					<div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'Section Title (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[about_title_en]" value="<?php echo esc_attr( $m['about_title_en'] ); ?>" placeholder="About Our Institution">
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'First Paragraph (English)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_hm[about_p1_en]" rows="3"><?php echo esc_textarea( $m['about_p1_en'] ); ?></textarea>
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'Second Paragraph (English)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_hm[about_p2_en]" rows="3"><?php echo esc_textarea( $m['about_p2_en'] ); ?></textarea>
						</div>
					</div>
				</div>

				<div class="dnt-hm-mb-field" style="margin-top:10px;">
					<label><?php esc_html_e( 'বিস্তারিত পেজ লিংক (Read More URL)', 'devnahian-school-website' ); ?></label>
					<input type="url" name="dnt_hm[about_more_url]" value="<?php echo esc_url( $m['about_more_url'] ); ?>" placeholder="<?php echo esc_attr( home_url( '/about-us/' ) ); ?>">
				</div>

				<div style="display:flex;align-items:center;justify-content:space-between;margin:16px 0 10px;">
					<strong><?php esc_html_e( 'মূল বৈশিষ্ট্য কার্ডসমূহ (Key Highlights)', 'devnahian-school-website' ); ?></strong>
					<button type="button" class="button button-primary dnt-hm-add-rep" data-list="#dnt-hm-features-list" data-tpl="#dnt-hm-feature-tpl"><?php esc_html_e( '+ বৈশিষ্ট্য যোগ করুন', 'devnahian-school-website' ); ?></button>
				</div>

				<div id="dnt-hm-features-list">
					<?php foreach ( $features as $idx => $feat ) : ?>
						<div class="dnt-hm-rep-card">
							<div class="dnt-hm-rep-head">
								<strong><?php echo esc_html( sprintf( __( 'বৈশিষ্ট্য #%d', 'devnahian-school-website' ), (int) $idx + 1 ) ); ?></strong>
								<button type="button" class="button button-link-delete dnt-hm-del-rep"><?php esc_html_e( 'মুছে ফেলুন', 'devnahian-school-website' ); ?></button>
							</div>
							<div class="dnt-hm-mb-grid">
								<div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_hm[features][<?php echo esc_attr( $idx ); ?>][title_bn]" value="<?php echo esc_attr( $feat['title_bn'] ?? '' ); ?>">
									</div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_hm[features][<?php echo esc_attr( $idx ); ?>][desc_bn]" value="<?php echo esc_attr( $feat['desc_bn'] ?? '' ); ?>">
									</div>
								</div>
								<div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_hm[features][<?php echo esc_attr( $idx ); ?>][title_en]" value="<?php echo esc_attr( $feat['title_en'] ?? '' ); ?>">
									</div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_hm[features][<?php echo esc_attr( $idx ); ?>][desc_en]" value="<?php echo esc_attr( $feat['desc_en'] ?? '' ); ?>">
									</div>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- PANEL 3: SPEECHES -->
			<div class="dnt-hm-mb-panel" data-panel="speeches" style="display:none;">
				<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
					<h4 class="dnt-hm-mb-sec-title" style="margin:0;border:none;padding:0;"><?php esc_html_e( 'সভাপতি, অধ্যক্ষ ও উপাধ্যক্ষের বাণী (Messages / Speeches)', 'devnahian-school-website' ); ?></h4>
					<button type="button" class="button button-primary dnt-hm-add-rep" data-list="#dnt-hm-speeches-list" data-tpl="#dnt-hm-speech-tpl"><?php esc_html_e( '+ নতুন বাণী যোগ করুন', 'devnahian-school-website' ); ?></button>
				</div>

				<div id="dnt-hm-speeches-list">
					<?php foreach ( $speeches as $idx => $sp ) : ?>
						<div class="dnt-hm-rep-card">
							<div class="dnt-hm-rep-head">
								<strong><?php echo esc_html( sprintf( __( 'বাণী কার্ড #%d', 'devnahian-school-website' ), (int) $idx + 1 ) ); ?></strong>
								<button type="button" class="button button-link-delete dnt-hm-del-rep"><?php esc_html_e( 'মুছে ফেলুন', 'devnahian-school-website' ); ?></button>
							</div>
							<div class="dnt-hm-mb-grid" style="margin-bottom:10px;">
								<div class="dnt-hm-mb-field">
									<label><?php esc_html_e( 'ছবি (Photo)', 'devnahian-school-website' ); ?></label>
									<div class="dnt-hm-mb-img-row">
										<div class="dnt-hm-mb-prev">
											<?php if ( ! empty( $sp['photo_url'] ) ) : ?>
												<img src="<?php echo esc_url( $sp['photo_url'] ); ?>" alt="">
											<?php else : ?>
												<span><?php esc_html_e( 'কোনো ছবি নেই', 'devnahian-school-website' ); ?></span>
											<?php endif; ?>
										</div>
										<div style="flex:1;min-width:160px;">
											<input type="url" class="dnt-hm-img-input" name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][photo_url]" value="<?php echo esc_url( $sp['photo_url'] ?? '' ); ?>" readonly>
											<div style="margin-top:6px;display:flex;gap:6px;">
												<button type="button" class="button dnt-hm-upload-btn"><?php esc_html_e( 'নির্বাচন', 'devnahian-school-website' ); ?></button>
												<button type="button" class="button dnt-hm-remove-btn" style="<?php echo empty( $sp['photo_url'] ) ? 'display:none;' : ''; ?>"><?php esc_html_e( 'সরান', 'devnahian-school-website' ); ?></button>
											</div>
										</div>
									</div>
								</div>
								<div class="dnt-hm-mb-field">
									<label><?php esc_html_e( 'সম্পূর্ণ বাণী পেজের লিংক (Full Message URL)', 'devnahian-school-website' ); ?></label>
									<input type="url" name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][link_url]" value="<?php echo esc_url( $sp['link_url'] ?? '' ); ?>">
								</div>
							</div>

							<div class="dnt-hm-mb-grid">
								<div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'কার্ড শিরোনাম (বাংলা) — যেমন: সভাপতির বাণী', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][heading_bn]" value="<?php echo esc_attr( $sp['heading_bn'] ?? '' ); ?>">
									</div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'নাম (বাংলা)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][name_bn]" value="<?php echo esc_attr( $sp['name_bn'] ?? '' ); ?>">
									</div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'পদবি (বাংলা)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][role_bn]" value="<?php echo esc_attr( $sp['role_bn'] ?? '' ); ?>">
									</div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'সংক্ষিপ্ত বাণী (বাংলা)', 'devnahian-school-website' ); ?></label>
										<textarea name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][quote_bn]" rows="3"><?php echo esc_textarea( $sp['quote_bn'] ?? '' ); ?></textarea>
									</div>
								</div>

								<div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'Card Heading (English)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][heading_en]" value="<?php echo esc_attr( $sp['heading_en'] ?? '' ); ?>">
									</div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'Name (English)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][name_en]" value="<?php echo esc_attr( $sp['name_en'] ?? '' ); ?>">
									</div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'Designation (English)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][role_en]" value="<?php echo esc_attr( $sp['role_en'] ?? '' ); ?>">
									</div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'Short Message (English)', 'devnahian-school-website' ); ?></label>
										<textarea name="dnt_hm[speeches][<?php echo esc_attr( $idx ); ?>][quote_en]" rows="3"><?php echo esc_textarea( $sp['quote_en'] ?? '' ); ?></textarea>
									</div>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- PANEL 4: ACADEMIC QUICK LINKS CORNER -->
			<div class="dnt-hm-mb-panel" data-panel="corners" style="display:none;">
				<h4 class="dnt-hm-mb-sec-title"><?php esc_html_e( 'একাডেমিক ও প্রশাসনিক তথ্য কর্নার (Quick Information Portal)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-hm-mb-grid">
					<div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[corner_heading_bn]" value="<?php echo esc_attr( $m['corner_heading_bn'] ); ?>" placeholder="একাডেমিক ও প্রশাসনিক কর্নার">
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'উপ-শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[corner_sub_bn]" value="<?php echo esc_attr( $m['corner_sub_bn'] ); ?>">
						</div>
					</div>
					<div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'Section Heading (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[corner_heading_en]" value="<?php echo esc_attr( $m['corner_heading_en'] ); ?>" placeholder="Academic & Administrative Corner">
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'Subtitle (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[corner_sub_en]" value="<?php echo esc_attr( $m['corner_sub_en'] ); ?>">
						</div>
					</div>
				</div>

				<div style="display:flex;align-items:center;justify-content:space-between;margin:14px 0 10px;">
					<strong><?php esc_html_e( 'কর্নার কার্ডসমূহ (Quick Portal Cards)', 'devnahian-school-website' ); ?></strong>
					<button type="button" class="button button-primary dnt-hm-add-rep" data-list="#dnt-hm-corners-list" data-tpl="#dnt-hm-corner-tpl"><?php esc_html_e( '+ নতুন কর্নার কার্ড', 'devnahian-school-website' ); ?></button>
				</div>

				<div id="dnt-hm-corners-list">
					<?php foreach ( $corners as $idx => $cr ) : ?>
						<div class="dnt-hm-rep-card">
							<div class="dnt-hm-rep-head">
								<strong><?php echo esc_html( sprintf( __( 'কর্নার কার্ড #%d', 'devnahian-school-website' ), (int) $idx + 1 ) ); ?></strong>
								<button type="button" class="button button-link-delete dnt-hm-del-rep"><?php esc_html_e( 'মুছে ফেলুন', 'devnahian-school-website' ); ?></button>
							</div>
							<div class="dnt-hm-mb-grid">
								<div class="dnt-hm-mb-field">
									<label><?php esc_html_e( 'আইকন (Icon)', 'devnahian-school-website' ); ?></label>
									<select name="dnt_hm[corners][<?php echo esc_attr( $idx ); ?>][icon]">
										<?php foreach ( $icon_choices as $k => $lbl ) : ?>
											<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $cr['icon'] ?? 'admission', $k ); ?>><?php echo esc_html( $lbl ); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="dnt-hm-mb-field">
									<label><?php esc_html_e( 'পেজ লিংক (Page URL)', 'devnahian-school-website' ); ?></label>
									<input type="url" name="dnt_hm[corners][<?php echo esc_attr( $idx ); ?>][url]" value="<?php echo esc_url( $cr['url'] ?? '' ); ?>">
								</div>
							</div>
							<div class="dnt-hm-mb-grid">
								<div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_hm[corners][<?php echo esc_attr( $idx ); ?>][title_bn]" value="<?php echo esc_attr( $cr['title_bn'] ?? '' ); ?>">
									</div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'সংক্ষিপ্ত বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_hm[corners][<?php echo esc_attr( $idx ); ?>][desc_bn]" value="<?php echo esc_attr( $cr['desc_bn'] ?? '' ); ?>">
									</div>
								</div>
								<div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_hm[corners][<?php echo esc_attr( $idx ); ?>][title_en]" value="<?php echo esc_attr( $cr['title_en'] ?? '' ); ?>">
									</div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'Short Description (English)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_hm[corners][<?php echo esc_attr( $idx ); ?>][desc_en]" value="<?php echo esc_attr( $cr['desc_en'] ?? '' ); ?>">
									</div>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- PANEL 5: FACILITIES -->
			<div class="dnt-hm-mb-panel" data-panel="facilities" style="display:none;">
				<h4 class="dnt-hm-mb-sec-title"><?php esc_html_e( 'আমাদের ক্যাম্পাস সুবিধাসমূহ (Facilities Section)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-hm-mb-grid">
					<div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[fac_heading_bn]" value="<?php echo esc_attr( $m['fac_heading_bn'] ); ?>" placeholder="আধুনিক সুযোগ-সুবিধাসমূহ">
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'উপ-শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_hm[fac_subtitle_bn]" rows="2"><?php echo esc_textarea( $m['fac_subtitle_bn'] ); ?></textarea>
						</div>
					</div>
					<div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'Section Heading (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[fac_heading_en]" value="<?php echo esc_attr( $m['fac_heading_en'] ); ?>" placeholder="Modern Campus Facilities">
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'Subtitle (English)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_hm[fac_subtitle_en]" rows="2"><?php echo esc_textarea( $m['fac_subtitle_en'] ); ?></textarea>
						</div>
					</div>
				</div>

				<div style="display:flex;align-items:center;justify-content:space-between;margin:14px 0 10px;">
					<strong><?php esc_html_e( 'সুবিধাসমূহের কার্ড (Facility Cards)', 'devnahian-school-website' ); ?></strong>
					<button type="button" class="button button-primary dnt-hm-add-rep" data-list="#dnt-hm-facilities-list" data-tpl="#dnt-hm-facility-tpl"><?php esc_html_e( '+ নতুন সুবিধা যোগ করুন', 'devnahian-school-website' ); ?></button>
				</div>

				<div id="dnt-hm-facilities-list">
					<?php foreach ( $facilities as $idx => $fac ) : ?>
						<div class="dnt-hm-rep-card">
							<div class="dnt-hm-rep-head">
								<strong><?php echo esc_html( sprintf( __( 'সুবিধা কার্ড #%d', 'devnahian-school-website' ), (int) $idx + 1 ) ); ?></strong>
								<button type="button" class="button button-link-delete dnt-hm-del-rep"><?php esc_html_e( 'মুছে ফেলুন', 'devnahian-school-website' ); ?></button>
							</div>
							<div class="dnt-hm-mb-grid">
								<div class="dnt-hm-mb-field">
									<label><?php esc_html_e( 'আইকন (SVG Icon)', 'devnahian-school-website' ); ?></label>
									<select name="dnt_hm[facilities][<?php echo esc_attr( $idx ); ?>][icon]">
										<?php foreach ( $icon_choices as $k => $lbl ) : ?>
											<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $fac['icon'] ?? 'building', $k ); ?>><?php echo esc_html( $lbl ); ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="dnt-hm-mb-field">
									<label><?php esc_html_e( 'বিস্তারিত লিংক (URL)', 'devnahian-school-website' ); ?></label>
									<input type="url" name="dnt_hm[facilities][<?php echo esc_attr( $idx ); ?>][url]" value="<?php echo esc_url( $fac['url'] ?? '' ); ?>">
								</div>
							</div>
							<div class="dnt-hm-mb-grid">
								<div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_hm[facilities][<?php echo esc_attr( $idx ); ?>][title_bn]" value="<?php echo esc_attr( $fac['title_bn'] ?? '' ); ?>">
									</div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
										<textarea name="dnt_hm[facilities][<?php echo esc_attr( $idx ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $fac['desc_bn'] ?? '' ); ?></textarea>
									</div>
								</div>
								<div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_hm[facilities][<?php echo esc_attr( $idx ); ?>][title_en]" value="<?php echo esc_attr( $fac['title_en'] ?? '' ); ?>">
									</div>
									<div class="dnt-hm-mb-field">
										<label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label>
										<textarea name="dnt_hm[facilities][<?php echo esc_attr( $idx ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $fac['desc_en'] ?? '' ); ?></textarea>
									</div>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<!-- PANEL 6: ADMISSION CTA -->
			<div class="dnt-hm-mb-panel" data-panel="cta" style="display:none;">
				<h4 class="dnt-hm-mb-sec-title"><?php esc_html_e( 'ভর্তি ও যোগাযোগ কল-টু-অ্যাকশন ব্যানার (Admission CTA)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-hm-mb-grid">
					<div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'ব্যাজ টেক্সট (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[cta_badge_bn]" value="<?php echo esc_attr( $m['cta_badge_bn'] ); ?>" placeholder="ভর্তি চলছে ২০২৭ শিক্ষাবর্ষ">
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[cta_title_bn]" value="<?php echo esc_attr( $m['cta_title_bn'] ); ?>" placeholder="আপনার সন্তানের উজ্জ্বল ভবিষ্যৎ গড়তে আজই আবেদন করুন">
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_hm[cta_desc_bn]" rows="2"><?php echo esc_textarea( $m['cta_desc_bn'] ); ?></textarea>
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'বাটন লেখা (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[cta_btn_text_bn]" value="<?php echo esc_attr( $m['cta_btn_text_bn'] ); ?>" placeholder="অনলাইন ভর্তি আবেদন">
						</div>
					</div>
					<div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'Badge Text (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[cta_badge_en]" value="<?php echo esc_attr( $m['cta_badge_en'] ); ?>" placeholder="Admission Open 2027 Session">
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[cta_title_en]" value="<?php echo esc_attr( $m['cta_title_en'] ); ?>" placeholder="Apply Today to Shape Your Child's Bright Future">
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_hm[cta_desc_en]" rows="2"><?php echo esc_textarea( $m['cta_desc_en'] ); ?></textarea>
						</div>
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'Button Label (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_hm[cta_btn_text_en]" value="<?php echo esc_attr( $m['cta_btn_text_en'] ); ?>" placeholder="Apply for Admission">
						</div>
					</div>
				</div>
				<div class="dnt-hm-mb-field" style="margin-top:10px;">
					<label><?php esc_html_e( 'CTA বাটন লিংক (CTA Button URL)', 'devnahian-school-website' ); ?></label>
					<input type="url" name="dnt_hm[cta_btn_url]" value="<?php echo esc_url( $m['cta_btn_url'] ); ?>" placeholder="<?php echo esc_attr( home_url( '/admission/' ) ); ?>">
				</div>
			</div>

			<!-- REPEATER TEMPLATES -->
			<script type="text/template" id="dnt-hm-feature-tpl">
				<div class="dnt-hm-rep-card">
					<div class="dnt-hm-rep-head">
						<strong><?php esc_html_e( 'নতুন বৈশিষ্ট্য', 'devnahian-school-website' ); ?></strong>
						<button type="button" class="button button-link-delete dnt-hm-del-rep"><?php esc_html_e( 'মুছে ফেলুন', 'devnahian-school-website' ); ?></button>
					</div>
					<div class="dnt-hm-mb-grid">
						<div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[features][__INDEX__][title_bn]"></div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[features][__INDEX__][desc_bn]"></div>
						</div>
						<div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[features][__INDEX__][title_en]"></div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[features][__INDEX__][desc_en]"></div>
						</div>
					</div>
				</div>
			</script>

			<script type="text/template" id="dnt-hm-speech-tpl">
				<div class="dnt-hm-rep-card">
					<div class="dnt-hm-rep-head">
						<strong><?php esc_html_e( 'নতুন বাণী কার্ড', 'devnahian-school-website' ); ?></strong>
						<button type="button" class="button button-link-delete dnt-hm-del-rep"><?php esc_html_e( 'মুছে ফেলুন', 'devnahian-school-website' ); ?></button>
					</div>
					<div class="dnt-hm-mb-grid" style="margin-bottom:10px;">
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'ছবি (Photo)', 'devnahian-school-website' ); ?></label>
							<div class="dnt-hm-mb-img-row">
								<div class="dnt-hm-mb-prev"><span><?php esc_html_e( 'কোনো ছবি নেই', 'devnahian-school-website' ); ?></span></div>
								<div style="flex:1;min-width:160px;">
									<input type="url" class="dnt-hm-img-input" name="dnt_hm[speeches][__INDEX__][photo_url]" readonly>
									<div style="margin-top:6px;display:flex;gap:6px;">
										<button type="button" class="button dnt-hm-upload-btn"><?php esc_html_e( 'নির্বাচন', 'devnahian-school-website' ); ?></button>
										<button type="button" class="button dnt-hm-remove-btn" style="display:none;"><?php esc_html_e( 'সরান', 'devnahian-school-website' ); ?></button>
									</div>
								</div>
							</div>
						</div>
						<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'সম্পূর্ণ বাণী লিংক (URL)', 'devnahian-school-website' ); ?></label><input type="url" name="dnt_hm[speeches][__INDEX__][link_url]"></div>
					</div>
					<div class="dnt-hm-mb-grid">
						<div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'কার্ড শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[speeches][__INDEX__][heading_bn]"></div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'নাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[speeches][__INDEX__][name_bn]"></div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'পদবি (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[speeches][__INDEX__][role_bn]"></div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'সংক্ষিপ্ত বাণী (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[speeches][__INDEX__][quote_bn]" rows="3"></textarea></div>
						</div>
						<div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'Card Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[speeches][__INDEX__][heading_en]"></div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'Name (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[speeches][__INDEX__][name_en]"></div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'Designation (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[speeches][__INDEX__][role_en]"></div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'Short Message (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[speeches][__INDEX__][quote_en]" rows="3"></textarea></div>
						</div>
					</div>
				</div>
			</script>

			<script type="text/template" id="dnt-hm-corner-tpl">
				<div class="dnt-hm-rep-card">
					<div class="dnt-hm-rep-head">
						<strong><?php esc_html_e( 'নতুন কর্নার কার্ড', 'devnahian-school-website' ); ?></strong>
						<button type="button" class="button button-link-delete dnt-hm-del-rep"><?php esc_html_e( 'মুছে ফেলুন', 'devnahian-school-website' ); ?></button>
					</div>
					<div class="dnt-hm-mb-grid">
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'আইকন (Icon)', 'devnahian-school-website' ); ?></label>
							<select name="dnt_hm[corners][__INDEX__][icon]">
								<?php foreach ( $icon_choices as $k => $lbl ) : ?>
									<option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $lbl ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'পেজ লিংক (Page URL)', 'devnahian-school-website' ); ?></label><input type="url" name="dnt_hm[corners][__INDEX__][url]"></div>
					</div>
					<div class="dnt-hm-mb-grid">
						<div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[corners][__INDEX__][title_bn]"></div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'সংক্ষিপ্ত বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[corners][__INDEX__][desc_bn]"></div>
						</div>
						<div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[corners][__INDEX__][title_en]"></div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'Short Description (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[corners][__INDEX__][desc_en]"></div>
						</div>
					</div>
				</div>
			</script>

			<script type="text/template" id="dnt-hm-facility-tpl">
				<div class="dnt-hm-rep-card">
					<div class="dnt-hm-rep-head">
						<strong><?php esc_html_e( 'নতুন সুবিধা কার্ড', 'devnahian-school-website' ); ?></strong>
						<button type="button" class="button button-link-delete dnt-hm-del-rep"><?php esc_html_e( 'মুছে ফেলুন', 'devnahian-school-website' ); ?></button>
					</div>
					<div class="dnt-hm-mb-grid">
						<div class="dnt-hm-mb-field">
							<label><?php esc_html_e( 'আইকন (SVG Icon)', 'devnahian-school-website' ); ?></label>
							<select name="dnt_hm[facilities][__INDEX__][icon]">
								<?php foreach ( $icon_choices as $k => $lbl ) : ?>
									<option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $lbl ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'বিস্তারিত লিংক (URL)', 'devnahian-school-website' ); ?></label><input type="url" name="dnt_hm[facilities][__INDEX__][url]"></div>
					</div>
					<div class="dnt-hm-mb-grid">
						<div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[facilities][__INDEX__][title_bn]"></div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[facilities][__INDEX__][desc_bn]" rows="2"></textarea></div>
						</div>
						<div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_hm[facilities][__INDEX__][title_en]"></div>
							<div class="dnt-hm-mb-field"><label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_hm[facilities][__INDEX__][desc_en]" rows="2"></textarea></div>
						</div>
					</div>
				</div>
			</script>
		</div>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_home_page_metabox' ) ) {
	/**
	 * Save Home Page Metabox data on save_post_page.
	 *
	 * @param int $post_id Page ID.
	 */
	function devnahian_save_home_page_metabox( $post_id ) {
		if ( ! isset( $_POST['devnahian_home_meta_nonce'] ) ) {
			return;
		}
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_home_meta_nonce'] ) ), 'devnahian_save_home_meta_action' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}

		$raw = isset( $_POST['dnt_hm'] ) && is_array( $_POST['dnt_hm'] ) ? wp_unslash( $_POST['dnt_hm'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		$clean_features = array();
		if ( ! empty( $raw['features'] ) && is_array( $raw['features'] ) ) {
			foreach ( $raw['features'] as $item ) {
				if ( ! is_array( $item ) ) {
					continue;
				}
				$t_bn = sanitize_text_field( (string) ( $item['title_bn'] ?? '' ) );
				$t_en = sanitize_text_field( (string) ( $item['title_en'] ?? '' ) );
				$d_bn = sanitize_text_field( (string) ( $item['desc_bn'] ?? '' ) );
				$d_en = sanitize_text_field( (string) ( $item['desc_en'] ?? '' ) );
				if ( '' !== $t_bn || '' !== $t_en || '' !== $d_bn || '' !== $d_en ) {
					$clean_features[] = array(
						'title_bn' => $t_bn,
						'title_en' => $t_en,
						'desc_bn'  => $d_bn,
						'desc_en'  => $d_en,
					);
				}
			}
		}

		$clean_speeches = array();
		if ( ! empty( $raw['speeches'] ) && is_array( $raw['speeches'] ) ) {
			foreach ( $raw['speeches'] as $item ) {
				if ( ! is_array( $item ) ) {
					continue;
				}
				$h_bn = sanitize_text_field( (string) ( $item['heading_bn'] ?? '' ) );
				$h_en = sanitize_text_field( (string) ( $item['heading_en'] ?? '' ) );
				$n_bn = sanitize_text_field( (string) ( $item['name_bn'] ?? '' ) );
				$n_en = sanitize_text_field( (string) ( $item['name_en'] ?? '' ) );
				$r_bn = sanitize_text_field( (string) ( $item['role_bn'] ?? '' ) );
				$r_en = sanitize_text_field( (string) ( $item['role_en'] ?? '' ) );
				$q_bn = sanitize_textarea_field( (string) ( $item['quote_bn'] ?? '' ) );
				$q_en = sanitize_textarea_field( (string) ( $item['quote_en'] ?? '' ) );
				$ph   = esc_url_raw( (string) ( $item['photo_url'] ?? '' ) );
				$lnk  = esc_url_raw( (string) ( $item['link_url'] ?? '' ) );
				if ( '' !== $h_bn || '' !== $h_en || '' !== $n_bn || '' !== $n_en || '' !== $q_bn || '' !== $q_en ) {
					$clean_speeches[] = array(
						'heading_bn' => $h_bn,
						'heading_en' => $h_en,
						'name_bn'    => $n_bn,
						'name_en'    => $n_en,
						'role_bn'    => $r_bn,
						'role_en'    => $r_en,
						'quote_bn'   => $q_bn,
						'quote_en'   => $q_en,
						'photo_url'  => $ph,
						'link_url'   => $lnk,
					);
				}
			}
		}

		$clean_corners = array();
		if ( ! empty( $raw['corners'] ) && is_array( $raw['corners'] ) ) {
			foreach ( $raw['corners'] as $item ) {
				if ( ! is_array( $item ) ) {
					continue;
				}
				$icon = sanitize_key( (string) ( $item['icon'] ?? 'admission' ) );
				$url  = esc_url_raw( (string) ( $item['url'] ?? '' ) );
				$t_bn = sanitize_text_field( (string) ( $item['title_bn'] ?? '' ) );
				$t_en = sanitize_text_field( (string) ( $item['title_en'] ?? '' ) );
				$d_bn = sanitize_text_field( (string) ( $item['desc_bn'] ?? '' ) );
				$d_en = sanitize_text_field( (string) ( $item['desc_en'] ?? '' ) );
				if ( '' !== $t_bn || '' !== $t_en || '' !== $d_bn || '' !== $d_en ) {
					$clean_corners[] = array(
						'icon'     => $icon,
						'url'      => $url,
						'title_bn' => $t_bn,
						'title_en' => $t_en,
						'desc_bn'  => $d_bn,
						'desc_en'  => $d_en,
					);
				}
			}
		}

		$clean_facilities = array();
		if ( ! empty( $raw['facilities'] ) && is_array( $raw['facilities'] ) ) {
			foreach ( $raw['facilities'] as $item ) {
				if ( ! is_array( $item ) ) {
					continue;
				}
				$icon = sanitize_key( (string) ( $item['icon'] ?? 'building' ) );
				$url  = esc_url_raw( (string) ( $item['url'] ?? '' ) );
				$t_bn = sanitize_text_field( (string) ( $item['title_bn'] ?? '' ) );
				$t_en = sanitize_text_field( (string) ( $item['title_en'] ?? '' ) );
				$d_bn = sanitize_textarea_field( (string) ( $item['desc_bn'] ?? '' ) );
				$d_en = sanitize_textarea_field( (string) ( $item['desc_en'] ?? '' ) );
				if ( '' !== $t_bn || '' !== $t_en || '' !== $d_bn || '' !== $d_en ) {
					$clean_facilities[] = array(
						'icon'     => $icon,
						'url'      => $url,
						'title_bn' => $t_bn,
						'title_en' => $t_en,
						'desc_bn'  => $d_bn,
						'desc_en'  => $d_en,
					);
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
			'corners'           => $clean_corners,

			'fac_heading_bn'    => sanitize_text_field( (string) ( $raw['fac_heading_bn'] ?? '' ) ),
			'fac_heading_en'    => sanitize_text_field( (string) ( $raw['fac_heading_en'] ?? '' ) ),
			'fac_subtitle_bn'   => sanitize_textarea_field( (string) ( $raw['fac_subtitle_bn'] ?? '' ) ),
			'fac_subtitle_en'   => sanitize_textarea_field( (string) ( $raw['fac_subtitle_en'] ?? '' ) ),
			'facilities'        => $clean_facilities,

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
	add_action( 'save_post_page', 'devnahian_save_home_page_metabox' );
}