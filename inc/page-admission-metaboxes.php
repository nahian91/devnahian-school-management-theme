<?php
/**
 * Bilingual Template Admission Info Metaboxes (Intro, Primary Notice, Classes Repeater, Documents Repeater, Warning & Guidelines Repeater)
 * File: inc/page-admission-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_admission_mb_get_lang_mode' ) ) {
	/**
	 * Resolve active site language mode ('both', 'bn_only', or 'en_only').
	 *
	 * @return string
	 */
	function devnahian_admission_mb_get_lang_mode() {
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

if ( ! function_exists( 'devnahian_is_admission_template_assigned' ) ) {
	/**
	 * Check if Template Admission Info is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_admission_template_assigned( $post_id ) {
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
				'template-admission.php',
				'admission.php',
				'admission-info.php',
			),
			true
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
			'main_heading_bn'   => '',
			'main_heading_en'   => '',
			'intro_text_bn'     => '',
			'intro_text_en'     => '',
			'notice_title_bn'   => '',
			'notice_title_en'   => '',
			'notice_body_bn'    => '',
			'notice_body_en'    => '',
			'classes_heading_bn' => '',
			'classes_heading_en' => '',
			'classes'           => array(),
			'docs_heading_bn'   => '',
			'docs_heading_en'   => '',
			'docs_lead_bn'      => '',
			'docs_lead_en'      => '',
			'documents'         => array(),
			'warning_text_bn'   => '',
			'warning_text_en'   => '',
			'guides_heading_bn' => '',
			'guides_heading_en' => '',
			'guidelines'        => array(),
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
				$icon     = isset( $item['icon'] ) ? sanitize_text_field( (string) $item['icon'] ) : '';
				$icon     = in_array( $icon, $allowed_icons, true ) ? $icon : '';
				$name_bn  = isset( $item['name_bn'] ) ? sanitize_text_field( (string) $item['name_bn'] ) : '';
				$name_en  = isset( $item['name_en'] ) ? sanitize_text_field( (string) $item['name_en'] ) : '';
				$role_bn  = isset( $item['role_bn'] ) ? sanitize_text_field( (string) $item['role_bn'] ) : '';
				$role_en  = isset( $item['role_en'] ) ? sanitize_text_field( (string) $item['role_en'] ) : '';
				$desc_bn  = isset( $item['desc_bn'] ) ? sanitize_text_field( (string) $item['desc_bn'] ) : '';
				$desc_en  = isset( $item['desc_en'] ) ? sanitize_text_field( (string) $item['desc_en'] ) : '';

				if ( '' !== $icon || '' !== $name_bn || '' !== $name_en || '' !== $role_bn || '' !== $role_en || '' !== $desc_bn || '' !== $desc_en ) {
					$classes[] = array(
						'icon'    => $icon,
						'name_bn' => $name_bn,
						'name_en' => $name_en,
						'role_bn' => $role_bn,
						'role_en' => $role_en,
						'desc_bn' => $desc_bn,
						'desc_en' => $desc_en,
					);
				}
			}
		}

		$docs_saved = get_post_meta( $post_id, '_dnt_admission_documents', true );
		$documents  = array();
		if ( is_array( $docs_saved ) ) {
			foreach ( $docs_saved as $doc ) {
				if ( ! is_array( $doc ) ) {
					continue;
				}
				$bn = isset( $doc['bn'] ) ? sanitize_text_field( (string) $doc['bn'] ) : '';
				$en = isset( $doc['en'] ) ? sanitize_text_field( (string) $doc['en'] ) : '';
				if ( '' !== $bn || '' !== $en ) {
					$documents[] = array(
						'bn' => $bn,
						'en' => $en,
					);
				}
			}
		}

		$guides_saved = get_post_meta( $post_id, '_dnt_admission_guidelines', true );
		$guidelines   = array();
		if ( is_array( $guides_saved ) ) {
			foreach ( $guides_saved as $guide ) {
				if ( ! is_array( $guide ) ) {
					continue;
				}
				$bn = isset( $guide['bn'] ) ? sanitize_text_field( (string) $guide['bn'] ) : '';
				$en = isset( $guide['en'] ) ? sanitize_text_field( (string) $guide['en'] ) : '';
				if ( '' !== $bn || '' !== $en ) {
					$guidelines[] = array(
						'bn' => $bn,
						'en' => $en,
					);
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
			'documents'          => $documents,
			'warning_text_bn'    => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_admission_warning_text_bn', true ) ),
			'warning_text_en'    => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_admission_warning_text_en', true ) ),
			'guides_heading_bn'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_admission_guides_heading_bn', true ) ),
			'guides_heading_en'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_admission_guides_heading_en', true ) ),
			'guidelines'         => $guidelines,
		);
	}
}

if ( ! function_exists( 'devnahian_add_template_admission_metabox' ) ) {
	/**
	 * Register meta box only when Template Admission Info is assigned to the page.
	 */
	function devnahian_add_template_admission_metabox() {
		$post_id = 0;
		if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_id = absint( wp_unslash( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		} elseif ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$post_id = absint( wp_unslash( $_POST['post_ID'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		if ( ! devnahian_is_admission_template_assigned( $post_id ) ) {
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
	add_action( 'add_meta_boxes_page', 'devnahian_add_template_admission_metabox' );
}

if ( ! function_exists( 'devnahian_enqueue_admission_admin_assets' ) ) {
	/**
	 * Enqueue Font Awesome 6 Free on Template Admission Info page edit screen.
	 *
	 * @param string $hook_suffix Current admin screen hook.
	 */
	function devnahian_enqueue_admission_admin_assets( $hook_suffix ) {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! devnahian_is_admission_template_assigned( $post_id ) ) {
			return;
		}

		wp_enqueue_style(
			'devnahian-fontawesome-admin',
			'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
			array(),
			'6.5.2'
		);
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_admission_admin_assets' );
}

if ( ! function_exists( 'devnahian_render_template_admission_metabox' ) ) {
	/**
	 * Render bilingual Template Admission Info meta box fields and repeaters.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_admission_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_admission_meta_action', 'devnahian_template_admission_nonce' );
		$lang_mode = devnahian_admission_mb_get_lang_mode();
		$show_bn   = ( 'en_only' !== $lang_mode );
		$show_en   = ( 'bn_only' !== $lang_mode );
		$is_single = ! ( $show_bn && $show_en );
		$data      = devnahian_get_template_admission_meta( $post->ID );
		$icons     = devnahian_get_admission_fa_icons();
		$options   = '';
		foreach ( $icons as $class_val => $label_text ) {
			$options .= sprintf( '<option value="%s">%s</option>', esc_attr( $class_val ), esc_html( $label_text ) );
		}
		?>
		<style>
			.dnt-adm-wrap { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding: 6px 0; }
			.dnt-adm-note { background: #ecfdf5; border: 1px solid #a7f3d0; border-left: 4px solid #006a4e; color: #065f46; padding: 10px 14px; border-radius: 6px; font-size: 12.5px; margin-bottom: 16px; }
			.dnt-adm-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 18px; }
			.dnt-adm-box-title { margin: 0 0 14px 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; font-size: 14px; font-weight: 700; color: #0f172a; }
			.dnt-adm-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
			.dnt-adm-grid-2.is-single { grid-template-columns: 1fr; }
			.dnt-adm-lang-col { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; }
			.dnt-adm-pill { display: inline-block; font-size: 11px; font-weight: 700; padding: 2px 9px; border-radius: 999px; margin-bottom: 10px; }
			.dnt-adm-pill-bn { background: #dcfce7; color: #166534; }
			.dnt-adm-pill-en { background: #dbeafe; color: #1e40af; }
			.dnt-adm-field { margin-bottom: 10px; }
			.dnt-adm-field:last-child { margin-bottom: 0; }
			.dnt-adm-field label { display: block; font-weight: 600; font-size: 12px; color: #334155; margin-bottom: 4px; }
			.dnt-adm-field input[type="text"], .dnt-adm-field select, .dnt-adm-field textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 10px; font-size: 13px; background: #fff; box-sizing: border-box; }
			.dnt-adm-card { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px; margin-bottom: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.03); }
			.dnt-adm-card-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding-bottom: 10px; margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; flex-wrap: wrap; }
			.dnt-adm-badge { background: #006a4e; color: #fff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; }
			.dnt-adm-icon-picker { display: flex; align-items: center; gap: 10px; flex: 1; min-width: 260px; }
			.dnt-adm-icon-preview { width: 38px; height: 38px; border-radius: 8px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #006a4e; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
			.dnt-adm-btn-add { background: #006a4e !important; border-color: #005a42 !important; color: #fff !important; font-weight: 600 !important; border-radius: 6px !important; padding: 4px 14px !important; }
			.dnt-adm-btn-del { color: #dc2626 !important; border-color: #fecaca !important; background: #fef2f2 !important; border-radius: 6px !important; }
			@media screen and (max-width: 782px) { .dnt-adm-grid-2 { grid-template-columns: 1fr; } }
		</style>

		<div class="dnt-adm-wrap">
			<div class="dnt-adm-note">
				<?php esc_html_e( 'নোট: ব্যানার ও ব্রেডক্রাম্ব Appearance → School Settings → পেইজেস থেকে সেট করা থাকলে স্বয়ংক্রিয়ভাবে লোড হবে; খালি থাকলে ডিফল্ট ব্যানার ব্যবহৃত হবে। ডান পাশে Sidebar দেখাবে।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. MAIN HEADING, INTRO & PRIMARY NOTICE -->
			<div class="dnt-adm-box">
				<h4 class="dnt-adm-box-title"><?php esc_html_e( '১. মূল বিজ্ঞপ্তি, পরিচিতি ও ঘোষণা (বাংলা / English)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-adm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-adm-lang-col">
							<?php if ( $show_en ) : ?>
								<span class="dnt-adm-pill dnt-adm-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-adm-field">
								<label><?php esc_html_e( 'মূল শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_admission_main_heading_bn" value="<?php echo esc_attr( $data['main_heading_bn'] ); ?>">
							</div>
							<div class="dnt-adm-field">
								<label><?php esc_html_e( 'প্রতিষ্ঠান পরিচিতি (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_admission_intro_text_bn" rows="3"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea>
							</div>
							<div class="dnt-adm-field">
								<label><?php esc_html_e( 'ঘোষণা শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_admission_notice_title_bn" value="<?php echo esc_attr( $data['notice_title_bn'] ); ?>">
							</div>
							<div class="dnt-adm-field">
								<label><?php esc_html_e( 'ঘোষণা বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_admission_notice_body_bn" rows="3"><?php echo esc_textarea( $data['notice_body_bn'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_admission_main_heading_bn" value="<?php echo esc_attr( $data['main_heading_bn'] ); ?>">
						<input type="hidden" name="dnt_admission_intro_text_bn" value="<?php echo esc_attr( $data['intro_text_bn'] ); ?>">
						<input type="hidden" name="dnt_admission_notice_title_bn" value="<?php echo esc_attr( $data['notice_title_bn'] ); ?>">
						<input type="hidden" name="dnt_admission_notice_body_bn" value="<?php echo esc_attr( $data['notice_body_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-adm-lang-col">
							<?php if ( $show_bn ) : ?>
								<span class="dnt-adm-pill dnt-adm-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-adm-field">
								<label><?php esc_html_e( 'Main Heading (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_admission_main_heading_en" value="<?php echo esc_attr( $data['main_heading_en'] ); ?>">
							</div>
							<div class="dnt-adm-field">
								<label><?php esc_html_e( 'Institution Intro (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_admission_intro_text_en" rows="3"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea>
							</div>
							<div class="dnt-adm-field">
								<label><?php esc_html_e( 'Notice Title (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_admission_notice_title_en" value="<?php echo esc_attr( $data['notice_title_en'] ); ?>">
							</div>
							<div class="dnt-adm-field">
								<label><?php esc_html_e( 'Notice Description (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_admission_notice_body_en" rows="3"><?php echo esc_textarea( $data['notice_body_en'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_admission_main_heading_en" value="<?php echo esc_attr( $data['main_heading_en'] ); ?>">
						<input type="hidden" name="dnt_admission_intro_text_en" value="<?php echo esc_attr( $data['intro_text_en'] ); ?>">
						<input type="hidden" name="dnt_admission_notice_title_en" value="<?php echo esc_attr( $data['notice_title_en'] ); ?>">
						<input type="hidden" name="dnt_admission_notice_body_en" value="<?php echo esc_attr( $data['notice_body_en'] ); ?>">
					<?php endif; ?>
				</div>
			</div>

			<!-- 2. CLASSES REPEATER -->
			<div class="dnt-adm-box">
				<h4 class="dnt-adm-box-title"><?php esc_html_e( '২. ভর্তির শ্রেণিসমূহ (Classes Repeater + Icon)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-adm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom: 14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-adm-field">
							<label><?php esc_html_e( 'শ্রেণি সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_admission_classes_heading_bn" value="<?php echo esc_attr( $data['classes_heading_bn'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_admission_classes_heading_bn" value="<?php echo esc_attr( $data['classes_heading_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-adm-field">
							<label><?php esc_html_e( 'Classes Section Heading (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_admission_classes_heading_en" value="<?php echo esc_attr( $data['classes_heading_en'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_admission_classes_heading_en" value="<?php echo esc_attr( $data['classes_heading_en'] ); ?>">
					<?php endif; ?>
				</div>

				<div id="dnt-adm-classes-list">
					<?php foreach ( $data['classes'] as $index => $cls ) : ?>
						<div class="dnt-adm-card dnt-adm-class-item">
							<div class="dnt-adm-card-top">
								<span class="dnt-adm-badge"><?php echo esc_html( sprintf( __( 'শ্রেণি #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
								<div class="dnt-adm-icon-picker">
									<span class="dnt-adm-icon-preview">
										<i class="<?php echo esc_attr( '' !== $cls['icon'] ? $cls['icon'] : 'fa-solid fa-graduation-cap' ); ?>"></i>
									</span>
									<div class="dnt-adm-field" style="flex:1;margin:0;">
										<label><?php esc_html_e( 'আইকন নির্বাচন করুন (Font Awesome)', 'devnahian-school-website' ); ?></label>
										<select name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][icon]" class="dnt-adm-icon-select">
											<?php foreach ( $icons as $class_val => $label_text ) : ?>
												<option value="<?php echo esc_attr( $class_val ); ?>" <?php selected( $cls['icon'], $class_val ); ?>>
													<?php echo esc_html( $label_text ); ?>
												</option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
								<button type="button" class="button dnt-adm-btn-del dnt-adm-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>

							<div class="dnt-adm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-adm-lang-col">
										<?php if ( $show_en ) : ?>
											<span class="dnt-adm-pill dnt-adm-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
										<?php endif; ?>
										<div class="dnt-adm-field">
											<label><?php esc_html_e( 'শ্রেণির নাম (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][name_bn]" value="<?php echo esc_attr( $cls['name_bn'] ); ?>">
										</div>
										<div class="dnt-adm-field">
											<label><?php esc_html_e( 'ভর্তির ধরন / স্ট্যাটাস (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][role_bn]" value="<?php echo esc_attr( $cls['role_bn'] ); ?>">
										</div>
										<div class="dnt-adm-field">
											<label><?php esc_html_e( 'সংক্ষিপ্ত বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][desc_bn]" value="<?php echo esc_attr( $cls['desc_bn'] ); ?>">
										</div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][name_bn]" value="<?php echo esc_attr( $cls['name_bn'] ); ?>">
									<input type="hidden" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][role_bn]" value="<?php echo esc_attr( $cls['role_bn'] ); ?>">
									<input type="hidden" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][desc_bn]" value="<?php echo esc_attr( $cls['desc_bn'] ); ?>">
								<?php endif; ?>

								<?php if ( $show_en ) : ?>
									<div class="dnt-adm-lang-col">
										<?php if ( $show_bn ) : ?>
											<span class="dnt-adm-pill dnt-adm-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
										<?php endif; ?>
										<div class="dnt-adm-field">
											<label><?php esc_html_e( 'Class Name (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][name_en]" value="<?php echo esc_attr( $cls['name_en'] ); ?>">
										</div>
										<div class="dnt-adm-field">
											<label><?php esc_html_e( 'Admission Type / Status (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][role_en]" value="<?php echo esc_attr( $cls['role_en'] ); ?>">
										</div>
										<div class="dnt-adm-field">
											<label><?php esc_html_e( 'Short Description (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][desc_en]" value="<?php echo esc_attr( $cls['desc_en'] ); ?>">
										</div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][name_en]" value="<?php echo esc_attr( $cls['name_en'] ); ?>">
									<input type="hidden" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][role_en]" value="<?php echo esc_attr( $cls['role_en'] ); ?>">
									<input type="hidden" name="dnt_admission_classes[<?php echo esc_attr( $index ); ?>][desc_en]" value="<?php echo esc_attr( $cls['desc_en'] ); ?>">
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-adm-btn-add" id="dnt-adm-add-class"><?php esc_html_e( '+ নতুন শ্রেণি যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 3. DOCUMENTS REPEATER & WARNING -->
			<div class="dnt-adm-box">
				<h4 class="dnt-adm-box-title"><?php esc_html_e( '৩. প্রয়োজনীয় কাগজপত্র ও বিশেষ দ্রষ্টব্য (Documents Repeater)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-adm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom: 14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-adm-lang-col">
							<?php if ( $show_en ) : ?>
								<span class="dnt-adm-pill dnt-adm-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-adm-field">
								<label><?php esc_html_e( 'কাগজপত্র সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_admission_docs_heading_bn" value="<?php echo esc_attr( $data['docs_heading_bn'] ); ?>">
							</div>
							<div class="dnt-adm-field">
								<label><?php esc_html_e( 'ভূমিকা বাক্য (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_admission_docs_lead_bn" value="<?php echo esc_attr( $data['docs_lead_bn'] ); ?>">
							</div>
							<div class="dnt-adm-field">
								<label><?php esc_html_e( 'বিশেষ দ্রষ্টব্য (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_admission_warning_text_bn" rows="2"><?php echo esc_textarea( $data['warning_text_bn'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_admission_docs_heading_bn" value="<?php echo esc_attr( $data['docs_heading_bn'] ); ?>">
						<input type="hidden" name="dnt_admission_docs_lead_bn" value="<?php echo esc_attr( $data['docs_lead_bn'] ); ?>">
						<input type="hidden" name="dnt_admission_warning_text_bn" value="<?php echo esc_attr( $data['warning_text_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-adm-lang-col">
							<?php if ( $show_bn ) : ?>
								<span class="dnt-adm-pill dnt-adm-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-adm-field">
								<label><?php esc_html_e( 'Documents Section Heading (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_admission_docs_heading_en" value="<?php echo esc_attr( $data['docs_heading_en'] ); ?>">
							</div>
							<div class="dnt-adm-field">
								<label><?php esc_html_e( 'Lead Note (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_admission_docs_lead_en" value="<?php echo esc_attr( $data['docs_lead_en'] ); ?>">
							</div>
							<div class="dnt-adm-field">
								<label><?php esc_html_e( 'Special Note / Warning (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_admission_warning_text_en" rows="2"><?php echo esc_textarea( $data['warning_text_en'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_admission_docs_heading_en" value="<?php echo esc_attr( $data['docs_heading_en'] ); ?>">
						<input type="hidden" name="dnt_admission_docs_lead_en" value="<?php echo esc_attr( $data['docs_lead_en'] ); ?>">
						<input type="hidden" name="dnt_admission_warning_text_en" value="<?php echo esc_attr( $data['warning_text_en'] ); ?>">
					<?php endif; ?>
				</div>

				<div id="dnt-adm-docs-list">
					<?php foreach ( $data['documents'] as $index => $doc ) : ?>
						<div class="dnt-adm-card dnt-adm-doc-item">
							<div class="dnt-adm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-adm-field">
										<label><?php esc_html_e( 'কাগজপত্রের তথ্য (বাংলা)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_admission_documents[<?php echo esc_attr( $index ); ?>][bn]" value="<?php echo esc_attr( $doc['bn'] ); ?>">
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_admission_documents[<?php echo esc_attr( $index ); ?>][bn]" value="<?php echo esc_attr( $doc['bn'] ); ?>">
								<?php endif; ?>

								<?php if ( $show_en ) : ?>
									<div class="dnt-adm-field">
										<label><?php esc_html_e( 'Document Requirement (English)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_admission_documents[<?php echo esc_attr( $index ); ?>][en]" value="<?php echo esc_attr( $doc['en'] ); ?>">
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_admission_documents[<?php echo esc_attr( $index ); ?>][en]" value="<?php echo esc_attr( $doc['en'] ); ?>">
								<?php endif; ?>
							</div>
							<div style="margin-top:8px;text-align:right;">
								<button type="button" class="button dnt-adm-btn-del dnt-adm-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-adm-btn-add" id="dnt-adm-add-doc"><?php esc_html_e( '+ নতুন কাগজপত্র যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 4. PHOTO & DOCUMENT GUIDELINES REPEATER -->
			<div class="dnt-adm-box" style="margin-bottom:0;">
				<h4 class="dnt-adm-box-title"><?php esc_html_e( '৪. ছবি ও কাগজপত্র নির্দেশনা (Guidelines Repeater)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-adm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom: 14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-adm-field">
							<label><?php esc_html_e( 'নির্দেশনা সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_admission_guides_heading_bn" value="<?php echo esc_attr( $data['guides_heading_bn'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_admission_guides_heading_bn" value="<?php echo esc_attr( $data['guides_heading_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-adm-field">
							<label><?php esc_html_e( 'Guidelines Section Heading (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_admission_guides_heading_en" value="<?php echo esc_attr( $data['guides_heading_en'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_admission_guides_heading_en" value="<?php echo esc_attr( $data['guides_heading_en'] ); ?>">
					<?php endif; ?>
				</div>

				<div id="dnt-adm-guides-list">
					<?php foreach ( $data['guidelines'] as $index => $guide ) : ?>
						<div class="dnt-adm-card dnt-adm-guide-item">
							<div class="dnt-adm-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-adm-field">
										<label><?php esc_html_e( 'নির্দেশনা (বাংলা)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_admission_guidelines[<?php echo esc_attr( $index ); ?>][bn]" value="<?php echo esc_attr( $guide['bn'] ); ?>">
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_admission_guidelines[<?php echo esc_attr( $index ); ?>][bn]" value="<?php echo esc_attr( $guide['bn'] ); ?>">
								<?php endif; ?>

								<?php if ( $show_en ) : ?>
									<div class="dnt-adm-field">
										<label><?php esc_html_e( 'Guideline (English)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_admission_guidelines[<?php echo esc_attr( $index ); ?>][en]" value="<?php echo esc_attr( $guide['en'] ); ?>">
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_admission_guidelines[<?php echo esc_attr( $index ); ?>][en]" value="<?php echo esc_attr( $guide['en'] ); ?>">
								<?php endif; ?>
							</div>
							<div style="margin-top:8px;text-align:right;">
								<button type="button" class="button dnt-adm-btn-del dnt-adm-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-adm-btn-add" id="dnt-adm-add-guide"><?php esc_html_e( '+ নতুন নির্দেশনা যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>
		</div>

		<script>
		jQuery(function($) {
			var iconOptionsHtml = <?php echo wp_json_encode( $options ); ?>;
			var langMode = <?php echo wp_json_encode( $lang_mode ); ?>;
			var showBn = (langMode !== 'en_only');
			var showEn = (langMode !== 'bn_only');
			var classIdx = $('#dnt-adm-classes-list .dnt-adm-class-item').length;
			var docIdx = $('#dnt-adm-docs-list .dnt-adm-doc-item').length;
			var guideIdx = $('#dnt-adm-guides-list .dnt-adm-guide-item').length;

			function buildClassCols(i) {
				var html = '<div class="dnt-adm-grid-2' + (!(showBn && showEn) ? ' is-single' : '') + '">';
				if (showBn) {
					html += '<div class="dnt-adm-lang-col">' +
						(showEn ? '<span class="dnt-adm-pill dnt-adm-pill-bn">বাংলা (Primary)</span>' : '') +
						'<div class="dnt-adm-field"><label>শ্রেণির নাম (বাংলা)</label><input type="text" name="dnt_admission_classes[' + i + '][name_bn]"></div>' +
						'<div class="dnt-adm-field"><label>ভর্তির ধরন / স্ট্যাটাস (বাংলা)</label><input type="text" name="dnt_admission_classes[' + i + '][role_bn]"></div>' +
						'<div class="dnt-adm-field"><label>সংক্ষিপ্ত বিবরণ (বাংলা)</label><input type="text" name="dnt_admission_classes[' + i + '][desc_bn]"></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="dnt_admission_classes[' + i + '][name_bn]" value="">' +
						'<input type="hidden" name="dnt_admission_classes[' + i + '][role_bn]" value="">' +
						'<input type="hidden" name="dnt_admission_classes[' + i + '][desc_bn]" value="">';
				}
				if (showEn) {
					html += '<div class="dnt-adm-lang-col">' +
						(showBn ? '<span class="dnt-adm-pill dnt-adm-pill-en">English (Secondary)</span>' : '') +
						'<div class="dnt-adm-field"><label>Class Name (English)</label><input type="text" name="dnt_admission_classes[' + i + '][name_en]"></div>' +
						'<div class="dnt-adm-field"><label>Admission Type / Status (English)</label><input type="text" name="dnt_admission_classes[' + i + '][role_en]"></div>' +
						'<div class="dnt-adm-field"><label>Short Description (English)</label><input type="text" name="dnt_admission_classes[' + i + '][desc_en]"></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="dnt_admission_classes[' + i + '][name_en]" value="">' +
						'<input type="hidden" name="dnt_admission_classes[' + i + '][role_en]" value="">' +
						'<input type="hidden" name="dnt_admission_classes[' + i + '][desc_en]" value="">';
				}
				html += '</div>';
				return html;
			}

			function buildBulletCols(namePrefix, i, bnLabel, enLabel) {
				var html = '<div class="dnt-adm-grid-2' + (!(showBn && showEn) ? ' is-single' : '') + '">';
				if (showBn) {
					html += '<div class="dnt-adm-field"><label>' + bnLabel + '</label><input type="text" name="' + namePrefix + '[' + i + '][bn]"></div>';
				} else {
					html += '<input type="hidden" name="' + namePrefix + '[' + i + '][bn]" value="">';
				}
				if (showEn) {
					html += '<div class="dnt-adm-field"><label>' + enLabel + '</label><input type="text" name="' + namePrefix + '[' + i + '][en]"></div>';
				} else {
					html += '<input type="hidden" name="' + namePrefix + '[' + i + '][en]" value="">';
				}
				html += '</div>';
				return html;
			}

			$(document).on('change', '.dnt-adm-icon-select', function() {
				var cls = $(this).val() || 'fa-solid fa-graduation-cap';
				$(this).closest('.dnt-adm-icon-picker').find('.dnt-adm-icon-preview i').attr('class', cls);
			});

			$('#dnt-adm-add-class').on('click', function() {
				var i = classIdx++;
				var num = $('#dnt-adm-classes-list .dnt-adm-class-item').length + 1;
				$('#dnt-adm-classes-list').append(
					'<div class="dnt-adm-card dnt-adm-class-item">' +
						'<div class="dnt-adm-card-top">' +
							'<span class="dnt-adm-badge">শ্রেণি #' + num + '</span>' +
							'<div class="dnt-adm-icon-picker">' +
								'<span class="dnt-adm-icon-preview"><i class="fa-solid fa-graduation-cap"></i></span>' +
								'<div class="dnt-adm-field" style="flex:1;margin:0;">' +
									'<label>আইকন নির্বাচন করুন (Font Awesome)</label>' +
									'<select name="dnt_admission_classes[' + i + '][icon]" class="dnt-adm-icon-select">' + iconOptionsHtml + '</select>' +
								'</div>' +
							'</div>' +
							'<button type="button" class="button dnt-adm-btn-del dnt-adm-remove">মুছুন</button>' +
						'</div>' +
						buildClassCols(i) +
					'</div>'
				);
			});

			$('#dnt-adm-add-doc').on('click', function() {
				var i = docIdx++;
				$('#dnt-adm-docs-list').append(
					'<div class="dnt-adm-card dnt-adm-doc-item">' +
						buildBulletCols('dnt_admission_documents', i, 'কাগজপত্রের তথ্য (বাংলা)', 'Document Requirement (English)') +
						'<div style="margin-top:8px;text-align:right;"><button type="button" class="button dnt-adm-btn-del dnt-adm-remove">মুছুন</button></div>' +
					'</div>'
				);
			});

			$('#dnt-adm-add-guide').on('click', function() {
				var i = guideIdx++;
				$('#dnt-adm-guides-list').append(
					'<div class="dnt-adm-card dnt-adm-guide-item">' +
						buildBulletCols('dnt_admission_guidelines', i, 'নির্দেশনা (বাংলা)', 'Guideline (English)') +
						'<div style="margin-top:8px;text-align:right;"><button type="button" class="button dnt-adm-btn-del dnt-adm-remove">মুছুন</button></div>' +
					'</div>'
				);
			});

			$(document).on('click', '.dnt-adm-remove', function() {
				$(this).closest('.dnt-adm-card').remove();
			});
		});
		</script>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_admission_metabox' ) ) {
	/**
	 * Save bilingual Template Admission Info meta box fields only when Template Admission Info is assigned.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_save_template_admission_metabox( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST['devnahian_template_admission_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_admission_nonce'] ) ), 'devnahian_save_template_admission_meta_action' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		if ( ! devnahian_is_admission_template_assigned( $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, '_dnt_admission_main_heading_bn', isset( $_POST['dnt_admission_main_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_admission_main_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_main_heading_en', isset( $_POST['dnt_admission_main_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_admission_main_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_intro_text_bn', isset( $_POST['dnt_admission_intro_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_admission_intro_text_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_intro_text_en', isset( $_POST['dnt_admission_intro_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_admission_intro_text_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_notice_title_bn', isset( $_POST['dnt_admission_notice_title_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_admission_notice_title_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_notice_title_en', isset( $_POST['dnt_admission_notice_title_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_admission_notice_title_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_notice_body_bn', isset( $_POST['dnt_admission_notice_body_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_admission_notice_body_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_notice_body_en', isset( $_POST['dnt_admission_notice_body_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_admission_notice_body_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_classes_heading_bn', isset( $_POST['dnt_admission_classes_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_admission_classes_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_classes_heading_en', isset( $_POST['dnt_admission_classes_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_admission_classes_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_docs_heading_bn', isset( $_POST['dnt_admission_docs_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_admission_docs_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_docs_heading_en', isset( $_POST['dnt_admission_docs_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_admission_docs_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_docs_lead_bn', isset( $_POST['dnt_admission_docs_lead_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_admission_docs_lead_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_docs_lead_en', isset( $_POST['dnt_admission_docs_lead_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_admission_docs_lead_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_warning_text_bn', isset( $_POST['dnt_admission_warning_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_admission_warning_text_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_warning_text_en', isset( $_POST['dnt_admission_warning_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_admission_warning_text_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_guides_heading_bn', isset( $_POST['dnt_admission_guides_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_admission_guides_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_admission_guides_heading_en', isset( $_POST['dnt_admission_guides_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_admission_guides_heading_en'] ) ) : '' );

		$allowed_icons = array_keys( devnahian_get_admission_fa_icons() );
		$clean_classes = array();
		if ( isset( $_POST['dnt_admission_classes'] ) && is_array( $_POST['dnt_admission_classes'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_admission_classes'] ) as $item ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $item ) ) {
					continue;
				}
				$icon    = isset( $item['icon'] ) ? sanitize_text_field( (string) $item['icon'] ) : '';
				$icon    = in_array( $icon, $allowed_icons, true ) ? $icon : '';
				$name_bn = isset( $item['name_bn'] ) ? sanitize_text_field( (string) $item['name_bn'] ) : '';
				$name_en = isset( $item['name_en'] ) ? sanitize_text_field( (string) $item['name_en'] ) : '';
				$role_bn = isset( $item['role_bn'] ) ? sanitize_text_field( (string) $item['role_bn'] ) : '';
				$role_en = isset( $item['role_en'] ) ? sanitize_text_field( (string) $item['role_en'] ) : '';
				$desc_bn = isset( $item['desc_bn'] ) ? sanitize_text_field( (string) $item['desc_bn'] ) : '';
				$desc_en = isset( $item['desc_en'] ) ? sanitize_text_field( (string) $item['desc_en'] ) : '';

				if ( '' !== $icon || '' !== $name_bn || '' !== $name_en || '' !== $role_bn || '' !== $role_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_classes[] = array(
						'icon'    => $icon,
						'name_bn' => $name_bn,
						'name_en' => $name_en,
						'role_bn' => $role_bn,
						'role_en' => $role_en,
						'desc_bn' => $desc_bn,
						'desc_en' => $desc_en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_admission_classes', $clean_classes );

		$clean_docs = array();
		if ( isset( $_POST['dnt_admission_documents'] ) && is_array( $_POST['dnt_admission_documents'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_admission_documents'] ) as $doc ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $doc ) ) {
					continue;
				}
				$bn = isset( $doc['bn'] ) ? sanitize_text_field( (string) $doc['bn'] ) : '';
				$en = isset( $doc['en'] ) ? sanitize_text_field( (string) $doc['en'] ) : '';
				if ( '' !== $bn || '' !== $en ) {
					$clean_docs[] = array(
						'bn' => $bn,
						'en' => $en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_admission_documents', $clean_docs );

		$clean_guides = array();
		if ( isset( $_POST['dnt_admission_guidelines'] ) && is_array( $_POST['dnt_admission_guidelines'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_admission_guidelines'] ) as $guide ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $guide ) ) {
					continue;
				}
				$bn = isset( $guide['bn'] ) ? sanitize_text_field( (string) $guide['bn'] ) : '';
				$en = isset( $guide['en'] ) ? sanitize_text_field( (string) $guide['en'] ) : '';
				if ( '' !== $bn || '' !== $en ) {
					$clean_guides[] = array(
						'bn' => $bn,
						'en' => $en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_admission_guidelines', $clean_guides );
	}
	add_action( 'save_post_page', 'devnahian_save_template_admission_metabox' );
}