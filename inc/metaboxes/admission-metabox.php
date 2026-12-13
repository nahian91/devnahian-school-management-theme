<?php
/**
 * Bilingual Template Admission Info Metaboxes (Intro, Primary Notice, Classes Repeater, Documents Repeater, Warning & Guidelines Repeater).
 * File: inc/page-admission-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_is_admission_template_assigned' ) ) {
	/**
	 * Check if Template Admission Info is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_admission_template_assigned( $post_id ) {
		return devnahian_mb_is_template_assigned(
			$post_id,
			array( 'template-admission.php', 'admission.php', 'admission-info.php' ),
			'admission'
		);
	}
}

if ( ! function_exists( 'devnahian_get_admission_bilingual_val' ) ) {
	/**
	 * Pick value based on current active language (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_admission_bilingual_val( $bn_val, $en_val ) {
		return devnahian_mb_pick_bilingual( $bn_val, $en_val );
	}
}

if ( ! function_exists( 'devnahian_get_admission_fa_icons' ) ) {
	/**
	 * Curated Font Awesome 6 Free icons for admission classes.
	 *
	 * @return array<string, string>
	 */
	function devnahian_get_admission_fa_icons() {
		return array(
			''                           => __( '-- আইকন নির্বাচন করুন (Select Icon) --', 'devnahian-school-website' ),
			'fa-solid fa-file-lines'     => __( 'Play Group / প্লে গ্রুপ (File Lines)', 'devnahian-school-website' ),
			'fa-solid fa-chart-line'     => __( 'KG / কেজি শ্রেণি (Chart Line)', 'devnahian-school-website' ),
			'fa-solid fa-book-open'      => __( 'Class 1-9 / প্রথম থেকে নবম শ্রেণি (Book Open)', 'devnahian-school-website' ),
			'fa-solid fa-graduation-cap' => __( 'Academic Admission / একাডেমিক ভর্তি (Graduation Cap)', 'devnahian-school-website' ),
			'fa-solid fa-user-plus'      => __( 'New Admission / নতুন ভর্তি (User Plus)', 'devnahian-school-website' ),
			'fa-solid fa-school'         => __( 'Campus / শ্রেণিকক্ষ (School)', 'devnahian-school-website' ),
		);
	}
}

if ( ! function_exists( 'devnahian_admission_sanitize_bullet_list' ) ) {
	/**
	 * Sanitize bilingual bullet list items (documents or guidelines).
	 *
	 * @param mixed $raw_items Raw input array.
	 * @return array<int, array{bn: string, en: string}>
	 */
	function devnahian_admission_sanitize_bullet_list( $raw_items ) {
		$clean = array();
		if ( ! is_array( $raw_items ) ) {
			return $clean;
		}
		foreach ( $raw_items as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$bn = isset( $item['bn'] ) ? sanitize_text_field( (string) $item['bn'] ) : '';
			$en = isset( $item['en'] ) ? sanitize_text_field( (string) $item['en'] ) : '';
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

if ( ! function_exists( 'devnahian_get_template_admission_meta' ) ) {
	/**
	 * Retrieve saved bilingual Template Admission meta values.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_admission_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'main_heading_bn'    => '',
			'main_heading_en'    => '',
			'intro_text_bn'      => '',
			'intro_text_en'      => '',
			'notice_title_bn'    => '',
			'notice_title_en'    => '',
			'notice_body_bn'     => '',
			'notice_body_en'     => '',
			'classes_heading_bn' => '',
			'classes_heading_en' => '',
			'classes'            => array(),
			'docs_heading_bn'    => '',
			'docs_heading_en'    => '',
			'docs_lead_bn'       => '',
			'docs_lead_en'       => '',
			'documents'          => array(),
			'warning_text_bn'    => '',
			'warning_text_en'    => '',
			'guides_heading_bn'  => '',
			'guides_heading_en'  => '',
			'guidelines'         => array(),
		);

		if ( ! $post_id ) {
			return $empty;
		}

		$allowed_icons = array_keys( devnahian_get_admission_fa_icons() );
		$classes_saved = get_post_meta( $post_id, '_dnt_admission_classes', true );
		$classes       = array();

		if ( is_array( $classes_saved ) ) {
			foreach ( $classes_saved as $item ) {
				if ( ! is_array( $item ) ) {
					continue;
				}
				$icon    = isset( $item['icon'] ) ? sanitize_text_field( (string) $item['icon'] ) : '';
				$icon    = in_array( $icon, $allowed_icons, true ) ? $icon : '';
				$name_bn = sanitize_text_field( (string) ( $item['name_bn'] ?? '' ) );
				$name_en = sanitize_text_field( (string) ( $item['name_en'] ?? '' ) );
				$role_bn = sanitize_text_field( (string) ( $item['role_bn'] ?? '' ) );
				$role_en = sanitize_text_field( (string) ( $item['role_en'] ?? '' ) );
				$desc_bn = sanitize_text_field( (string) ( $item['desc_bn'] ?? '' ) );
				$desc_en = sanitize_text_field( (string) ( $item['desc_en'] ?? '' ) );

				if ( '' !== $icon || '' !== $name_bn || '' !== $name_en || '' !== $role_bn || '' !== $role_en || '' !== $desc_bn || '' !== $desc_en ) {
					$classes[] = compact( 'icon', 'name_bn', 'name_en', 'role_bn', 'role_en', 'desc_bn', 'desc_en' );
				}
			}
		}

		return array(
			'main_heading_bn'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_admission_main_heading_bn', true ) ),
			'main_heading_en'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_admission_main_heading_en', true ) ),
			'intro_text_bn'      => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_admission_intro_text_bn', true ) ),
			'intro_text_en'      => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_admission_intro_text_en', true ) ),
			'notice_title_bn'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_admission_notice_title_bn', true ) ),
			'notice_title_en'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_admission_notice_title_en', true ) ),
			'notice_body_bn'     => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_admission_notice_body_bn', true ) ),
			'notice_body_en'     => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_admission_notice_body_en', true ) ),
			'classes_heading_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_admission_classes_heading_bn', true ) ),
			'classes_heading_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_admission_classes_heading_en', true ) ),
			'classes'            => $classes,
			'docs_heading_bn'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_admission_docs_heading_bn', true ) ),
			'docs_heading_en'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_admission_docs_heading_en', true ) ),
			'docs_lead_bn'       => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_admission_docs_lead_bn', true ) ),
			'docs_lead_en'       => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_admission_docs_lead_en', true ) ),
			'documents'          => devnahian_admission_sanitize_bullet_list( get_post_meta( $post_id, '_dnt_admission_documents', true ) ),
			'warning_text_bn'    => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_admission_warning_text_bn', true ) ),
			'warning_text_en'    => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_admission_warning_text_en', true ) ),
			'guides_heading_bn'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_admission_guides_heading_bn', true ) ),
			'guides_heading_en'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_admission_guides_heading_en', true ) ),
			'guidelines'         => devnahian_admission_sanitize_bullet_list( get_post_meta( $post_id, '_dnt_admission_guidelines', true ) ),
		);
	}
}

add_action(
	'add_meta_boxes_page',
	static function () {
		if ( ! devnahian_is_admission_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			return;
		}
		add_meta_box(
			'devnahian_template_admission_metabox',
			__( 'ভর্তি তথ্য সেটিংস — Template Admission Info (বাংলা / English)', 'devnahian-school-website' ),
			'devnahian_render_template_admission_metabox',
			'page',
			'normal',
			'high'
		);
	}
);

add_action(
	'admin_enqueue_scripts',
	static function ( $hook_suffix ) {
		if ( in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) && devnahian_is_admission_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			devnahian_mb_enqueue_shared_assets( false, true );
		}
	}
);

if ( ! function_exists( 'devnahian_render_template_admission_metabox' ) ) {
	/**
	 * Render bilingual Template Admission Info meta box fields and repeaters.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_admission_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_admission_meta_action', 'devnahian_template_admission_nonce' );
		$lang_mode = devnahian_mb_get_lang_mode();
		$show_bn   = ( 'en_only' !== $lang_mode );
		$show_en   = ( 'bn_only' !== $lang_mode );
		$grid_cls  = ( $show_bn && $show_en ) ? 'dnt-mb-grid-2' : 'dnt-mb-grid-2 is-single';
		$data      = devnahian_get_template_admission_meta( $post->ID );
		$icons     = devnahian_get_admission_fa_icons();
		?>
		<div class="dnt-mb-wrap">
			<div class="dnt-mb-note">
				<?php esc_html_e( 'নোট: ব্যানার ও ব্রেডক্রাম্ব Appearance → School Settings → পেইজেস থেকে সেট করা থাকলে স্বয়ংক্রিয়ভাবে লোড হবে; খালি থাকলে ডিফল্ট ব্যানার ব্যবহৃত হবে। ডান পাশে Sidebar দেখাবে।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. MAIN HEADING, INTRO & PRIMARY NOTICE -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '১. মূল বিজ্ঞপ্তি, পরিচিতি ও ঘোষণা (বাংলা / English)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'মূল শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_main_heading_bn" value="<?php echo esc_attr( $data['main_heading_bn'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'প্রতিষ্ঠান পরিচিতি (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_admission_intro_text_bn" rows="3"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'ঘোষণা শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_notice_title_bn" value="<?php echo esc_attr( $data['notice_title_bn'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'ঘোষণা বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_admission_notice_body_bn" rows="3"><?php echo esc_textarea( $data['notice_body_bn'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
					<?php if ( $show_en ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Main Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_main_heading_en" value="<?php echo esc_attr( $data['main_heading_en'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Institution Intro (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_admission_intro_text_en" rows="3"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Notice Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_notice_title_en" value="<?php echo esc_attr( $data['notice_title_en'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Notice Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_admission_notice_body_en" rows="3"><?php echo esc_textarea( $data['notice_body_en'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<!-- 2. CLASSES REPEATER -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '২. ভর্তির শ্রেণিসমূহ (Classes Repeater + Icon)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mb-md">
					<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'শ্রেণি সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_classes_heading_bn" value="<?php echo esc_attr( $data['classes_heading_bn'] ); ?>"></div><?php endif; ?>
					<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Classes Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_classes_heading_en" value="<?php echo esc_attr( $data['classes_heading_en'] ); ?>"></div><?php endif; ?>
				</div>

				<div id="dnt-adm-classes-list">
					<?php foreach ( $data['classes'] as $index => $cls ) : ?>
						<div class="dnt-mb-card">
							<div class="dnt-mb-card-top">
								<span class="dnt-mb-badge"><?php echo esc_html( sprintf( __( 'শ্রেণি #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
								<div class="dnt-mb-icon-picker">
									<span class="dnt-mb-icon-preview"><i class="<?php echo esc_attr( '' !== $cls['icon'] ? $cls['icon'] : 'fa-solid fa-graduation-cap' ); ?>"></i></span>
									<div class="dnt-mb-field dnt-mb-flex-1"><select name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][icon]" class="dnt-mb-icon-select" data-default-icon="fa-solid fa-graduation-cap"><?php echo devnahian_mb_render_icon_options( $icons, $cls['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select></div>
								</div>
								<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>
							<div class="<?php echo esc_attr( $grid_cls ); ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-mb-lang-col">
										<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'শ্রেণির নাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][name_bn]" value="<?php echo esc_attr( $cls['name_bn'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'ভর্তির ধরন / স্ট্যাটাস (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][role_bn]" value="<?php echo esc_attr( $cls['role_bn'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'সংক্ষিপ্ত বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][desc_bn]" value="<?php echo esc_attr( $cls['desc_bn'] ); ?>"></div>
									</div>
								<?php endif; ?>
								<?php if ( $show_en ) : ?>
									<div class="dnt-mb-lang-col">
										<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'Class Name (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][name_en]" value="<?php echo esc_attr( $cls['name_en'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'Admission Type / Status (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][role_en]" value="<?php echo esc_attr( $cls['role_en'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'Short Description (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][desc_en]" value="<?php echo esc_attr( $cls['desc_en'] ); ?>"></div>
									</div>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-adm-classes-list" data-tpl="#dnt-adm-class-tpl"><?php esc_html_e( '+ নতুন শ্রেণি যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 3. DOCUMENTS REPEATER & WARNING -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '৩. প্রয়োজনীয় কাগজপত্র ও বিশেষ দ্রষ্টব্য (Documents Repeater)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mb-md">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'কাগজপত্র সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_docs_heading_bn" value="<?php echo esc_attr( $data['docs_heading_bn'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'ভূমিকা বাক্য (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_docs_lead_bn" value="<?php echo esc_attr( $data['docs_lead_bn'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'বিশেষ দ্রষ্টব্য (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_admission_warning_text_bn" rows="2"><?php echo esc_textarea( $data['warning_text_bn'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
					<?php if ( $show_en ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Documents Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_docs_heading_en" value="<?php echo esc_attr( $data['docs_heading_en'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Lead Note (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_docs_lead_en" value="<?php echo esc_attr( $data['docs_lead_en'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Special Note / Warning (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_admission_warning_text_en" rows="2"><?php echo esc_textarea( $data['warning_text_en'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
				</div>

				<div id="dnt-adm-docs-list">
					<?php foreach ( $data['documents'] as $index => $doc ) : ?>
						<div class="dnt-mb-card">
							<div class="<?php echo esc_attr( $grid_cls ); ?>">
								<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'কাগজপত্রের তথ্য (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_documents[<?php echo esc_attr( $index ); ?>][bn]" value="<?php echo esc_attr( $doc['bn'] ); ?>"></div><?php endif; ?>
								<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Document Requirement (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_documents[<?php echo esc_attr( $index ); ?>][en]" value="<?php echo esc_attr( $doc['en'] ); ?>"></div><?php endif; ?>
							</div>
							<div class="dnt-mb-right"><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button></div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-adm-docs-list" data-tpl="#dnt-adm-doc-tpl"><?php esc_html_e( '+ নতুন কাগজপত্র যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 4. PHOTO & DOCUMENT GUIDELINES REPEATER -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '৪. ছবি ও কাগজপত্র নির্দেশনা (Guidelines Repeater)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mb-md">
					<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'নির্দেশনা সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_guides_heading_bn" value="<?php echo esc_attr( $data['guides_heading_bn'] ); ?>"></div><?php endif; ?>
					<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Guidelines Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_guides_heading_en" value="<?php echo esc_attr( $data['guides_heading_en'] ); ?>"></div><?php endif; ?>
				</div>

				<div id="dnt-adm-guides-list">
					<?php foreach ( $data['guidelines'] as $index => $guide ) : ?>
						<div class="dnt-mb-card">
							<div class="<?php echo esc_attr( $grid_cls ); ?>">
								<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'নির্দেশনা (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_guidelines[<?php echo esc_attr( $index ); ?>][bn]" value="<?php echo esc_attr( $guide['bn'] ); ?>"></div><?php endif; ?>
								<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Guideline (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_admission_guidelines[<?php echo esc_attr( $index ); ?>][en]" value="<?php echo esc_attr( $guide['en'] ); ?>"></div><?php endif; ?>
							</div>
							<div class="dnt-mb-right"><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button></div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-adm-guides-list" data-tpl="#dnt-adm-guide-tpl"><?php esc_html_e( '+ নতুন নির্দেশনা যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<script type="text/template" id="dnt-adm-class-tpl">
				<div class="dnt-mb-card">
					<div class="dnt-mb-card-top">
						<span class="dnt-mb-badge">শ্রেণি #__NUM__</span>
						<div class="dnt-mb-icon-picker">
							<span class="dnt-mb-icon-preview"><i class="fa-solid fa-graduation-cap"></i></span>
							<div class="dnt-mb-field dnt-mb-flex-1"><select name="dnt_admission_classes[__INDEX__][icon]" class="dnt-mb-icon-select" data-default-icon="fa-solid fa-graduation-cap"><?php echo devnahian_mb_render_icon_options( $icons ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select></div>
						</div>
						<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছুন</button>
					</div>
					<div class="<?php echo esc_attr( $grid_cls ); ?>">
						<?php if ( $show_bn ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>শ্রেণির নাম (বাংলা)</label><input type="text" name="dnt_admission_classes[__INDEX__][name_bn]"></div><div class="dnt-mb-field"><label>ভর্তির ধরন / স্ট্যাটাস (বাংলা)</label><input type="text" name="dnt_admission_classes[__INDEX__][role_bn]"></div><div class="dnt-mb-field"><label>সংক্ষিপ্ত বিবরণ (বাংলা)</label><input type="text" name="dnt_admission_classes[__INDEX__][desc_bn]"></div></div><?php endif; ?>
						<?php if ( $show_en ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>Class Name (English)</label><input type="text" name="dnt_admission_classes[__INDEX__][name_en]"></div><div class="dnt-mb-field"><label>Admission Type / Status (English)</label><input type="text" name="dnt_admission_classes[__INDEX__][role_en]"></div><div class="dnt-mb-field"><label>Short Description (English)</label><input type="text" name="dnt_admission_classes[__INDEX__][desc_en]"></div></div><?php endif; ?>
					</div>
				</div>
			</script>

			<script type="text/template" id="dnt-adm-doc-tpl">
				<div class="dnt-mb-card">
					<div class="<?php echo esc_attr( $grid_cls ); ?>">
						<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label>কাগজপত্রের তথ্য (বাংলা)</label><input type="text" name="dnt_admission_documents[__INDEX__][bn]"></div><?php endif; ?>
						<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label>Document Requirement (English)</label><input type="text" name="dnt_admission_documents[__INDEX__][en]"></div><?php endif; ?>
					</div>
					<div class="dnt-mb-right"><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছুন</button></div>
				</div>
			</script>

			<script type="text/template" id="dnt-adm-guide-tpl">
				<div class="dnt-mb-card">
					<div class="<?php echo esc_attr( $grid_cls ); ?>">
						<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label>নির্দেশনা (বাংলা)</label><input type="text" name="dnt_admission_guidelines[__INDEX__][bn]"></div><?php endif; ?>
						<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label>Guideline (English)</label><input type="text" name="dnt_admission_guidelines[__INDEX__][en]"></div><?php endif; ?>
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
		if ( ! devnahian_mb_can_save_page( $post_id, 'devnahian_template_admission_nonce', 'devnahian_save_template_admission_meta_action' ) ) {
			return;
		}
		if ( ! devnahian_is_admission_template_assigned( $post_id ) ) {
			return;
		}

		$single_map = array(
			'_dnt_admission_main_heading_bn'    => array( 'dnt_admission_main_heading_bn', 'text' ),
			'_dnt_admission_main_heading_en'    => array( 'dnt_admission_main_heading_en', 'text' ),
			'_dnt_admission_intro_text_bn'      => array( 'dnt_admission_intro_text_bn', 'textarea' ),
			'_dnt_admission_intro_text_en'      => array( 'dnt_admission_intro_text_en', 'textarea' ),
			'_dnt_admission_notice_title_bn'    => array( 'dnt_admission_notice_title_bn', 'text' ),
			'_dnt_admission_notice_title_en'    => array( 'dnt_admission_notice_title_en', 'text' ),
			'_dnt_admission_notice_body_bn'     => array( 'dnt_admission_notice_body_bn', 'textarea' ),
			'_dnt_admission_notice_body_en'     => array( 'dnt_admission_notice_body_en', 'textarea' ),
			'_dnt_admission_classes_heading_bn' => array( 'dnt_admission_classes_heading_bn', 'text' ),
			'_dnt_admission_classes_heading_en' => array( 'dnt_admission_classes_heading_en', 'text' ),
			'_dnt_admission_docs_heading_bn'    => array( 'dnt_admission_docs_heading_bn', 'text' ),
			'_dnt_admission_docs_heading_en'    => array( 'dnt_admission_docs_heading_en', 'text' ),
			'_dnt_admission_docs_lead_bn'       => array( 'dnt_admission_docs_lead_bn', 'text' ),
			'_dnt_admission_docs_lead_en'       => array( 'dnt_admission_docs_lead_en', 'text' ),
			'_dnt_admission_warning_text_bn'    => array( 'dnt_admission_warning_text_bn', 'textarea' ),
			'_dnt_admission_warning_text_en'    => array( 'dnt_admission_warning_text_en', 'textarea' ),
			'_dnt_admission_guides_heading_bn'  => array( 'dnt_admission_guides_heading_bn', 'text' ),
			'_dnt_admission_guides_heading_en'  => array( 'dnt_admission_guides_heading_en', 'text' ),
		);

		foreach ( $single_map as $meta_key => $cfg ) {
			$raw = isset( $_POST[ $cfg[0] ] ) ? wp_unslash( $_POST[ $cfg[0] ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$val = ( 'textarea' === $cfg[1] ) ? sanitize_textarea_field( (string) $raw ) : sanitize_text_field( (string) $raw );
			update_post_meta( $post_id, $meta_key, $val );
		}

		$allowed_icons = array_keys( devnahian_get_admission_fa_icons() );
		$clean_classes = array();
		if ( isset( $_POST['dnt_admission_classes'] ) && is_array( $_POST['dnt_admission_classes'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			foreach ( wp_unslash( $_POST['dnt_admission_classes'] ) as $item ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $item ) ) {
					continue;
				}
				$icon    = sanitize_text_field( (string) ( $item['icon'] ?? '' ) );
				$icon    = in_array( $icon, $allowed_icons, true ) ? $icon : '';
				$name_bn = sanitize_text_field( (string) ( $item['name_bn'] ?? '' ) );
				$name_en = sanitize_text_field( (string) ( $item['name_en'] ?? '' ) );
				$role_bn = sanitize_text_field( (string) ( $item['role_bn'] ?? '' ) );
				$role_en = sanitize_text_field( (string) ( $item['role_en'] ?? '' ) );
				$desc_bn = sanitize_text_field( (string) ( $item['desc_bn'] ?? '' ) );
				$desc_en = sanitize_text_field( (string) ( $item['desc_en'] ?? '' ) );

				if ( '' !== $icon || '' !== $name_bn || '' !== $name_en || '' !== $role_bn || '' !== $role_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_classes[] = compact( 'icon', 'name_bn', 'name_en', 'role_bn', 'role_en', 'desc_bn', 'desc_en' );
				}
			}
		}
		update_post_meta( $post_id, '_dnt_admission_classes', $clean_classes );

		$raw_docs   = isset( $_POST['dnt_admission_documents'] ) ? wp_unslash( $_POST['dnt_admission_documents'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$raw_guides = isset( $_POST['dnt_admission_guidelines'] ) ? wp_unslash( $_POST['dnt_admission_guidelines'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		update_post_meta( $post_id, '_dnt_admission_documents', devnahian_admission_sanitize_bullet_list( $raw_docs ) );
		update_post_meta( $post_id, '_dnt_admission_guidelines', devnahian_admission_sanitize_bullet_list( $raw_guides ) );
	}
);