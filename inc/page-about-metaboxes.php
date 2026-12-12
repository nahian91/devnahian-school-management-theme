<?php
/**
 * Bilingual Template About Metaboxes (Intro, Quote, Founders Repeater & Timeline Repeater)
 * File: inc/page-about-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_about_mb_get_lang_mode' ) ) {
	/**
	 * Resolve active site language mode ('both', 'bn_only', or 'en_only').
	 *
	 * @return string
	 */
	function devnahian_about_mb_get_lang_mode() {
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

if ( ! function_exists( 'devnahian_is_about_template_assigned' ) ) {
	/**
	 * Check if Template About is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_about_template_assigned( $post_id ) {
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
				'template-about.php',
				'about.php',
			),
			true
		);
	}
}

if ( ! function_exists( 'devnahian_get_about_bilingual_val' ) ) {
	/**
	 * Pick value based on current active language (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_about_bilingual_val( $bn_val, $en_val ) {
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

if ( ! function_exists( 'devnahian_get_about_fa_icons' ) ) {
	/**
	 * Curated Font Awesome 6 Free icons for About highlights / founders cards.
	 *
	 * @return array<string, string>
	 */
	function devnahian_get_about_fa_icons() {
		return array(
			''                           => __( '-- আইকন নির্বাচন করুন (Select Icon) --', 'devnahian-school-website' ),
			'fa-solid fa-users'          => __( 'Collective Effort / সম্মিলিত প্রয়াস (Users)', 'devnahian-school-website' ),
			'fa-solid fa-layer-group'    => __( 'Core Goal / মূল লক্ষ্য (Layer Group)', 'devnahian-school-website' ),
			'fa-solid fa-award'          => __( 'Excellence & Achievement / সাফল্য ও শ্রেষ্ঠত্ব (Award)', 'devnahian-school-website' ),
			'fa-solid fa-graduation-cap' => __( 'Quality Education / মানসম্মত শিক্ষা (Graduation Cap)', 'devnahian-school-website' ),
			'fa-solid fa-lightbulb'      => __( 'Vision & Innovation / স্বপ্ন ও উদ্ভাবন (Lightbulb)', 'devnahian-school-website' ),
			'fa-solid fa-book-open'      => __( 'Moral & Academic Values / নৈতিক ও পাঠ্যজ্ঞান (Book Open)', 'devnahian-school-website' ),
			'fa-solid fa-handshake'      => __( 'Community Trust / আস্থা ও অঙ্গীকার (Handshake)', 'devnahian-school-website' ),
			'fa-solid fa-star'           => __( 'Milestone / মাইলফলক (Star)', 'devnahian-school-website' ),
		);
	}
}

if ( ! function_exists( 'devnahian_get_template_about_meta' ) ) {
	/**
	 * Retrieve saved bilingual Template About meta values.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_about_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'intro_heading_bn'    => '',
			'intro_heading_en'    => '',
			'intro_p1_bn'         => '',
			'intro_p1_en'         => '',
			'quote_text_bn'       => '',
			'quote_text_en'       => '',
			'intro_p2_bn'         => '',
			'intro_p2_en'         => '',
			'founders'            => array(),
			'timeline_heading_bn' => '',
			'timeline_heading_en' => '',
			'timeline'            => array(),
			'closing_text_bn'     => '',
			'closing_text_en'     => '',
		);

		if ( ! $post_id ) {
			return $empty;
		}

		$allowed_icons  = array_keys( devnahian_get_about_fa_icons() );
		$founders_saved = get_post_meta( $post_id, '_dnt_about_founders', true );
		$founders       = array();

		if ( is_array( $founders_saved ) ) {
			foreach ( $founders_saved as $item ) {
				if ( ! is_array( $item ) ) {
					continue;
				}
				$icon     = isset( $item['icon'] ) ? sanitize_text_field( (string) $item['icon'] ) : '';
				$icon     = in_array( $icon, $allowed_icons, true ) ? $icon : '';
				$title_bn = isset( $item['title_bn'] ) ? sanitize_text_field( (string) $item['title_bn'] ) : '';
				$title_en = isset( $item['title_en'] ) ? sanitize_text_field( (string) $item['title_en'] ) : '';
				$desc_bn  = isset( $item['desc_bn'] ) ? sanitize_text_field( (string) $item['desc_bn'] ) : '';
				$desc_en  = isset( $item['desc_en'] ) ? sanitize_text_field( (string) $item['desc_en'] ) : '';

				if ( '' !== $icon || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$founders[] = array(
						'icon'     => $icon,
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'desc_bn'  => $desc_bn,
						'desc_en'  => $desc_en,
					);
				}
			}
		}

		$timeline_saved = get_post_meta( $post_id, '_dnt_about_timeline', true );
		$timeline       = array();

		if ( is_array( $timeline_saved ) ) {
			foreach ( $timeline_saved as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$year_bn  = isset( $row['year_bn'] ) ? sanitize_text_field( (string) $row['year_bn'] ) : '';
				$year_en  = isset( $row['year_en'] ) ? sanitize_text_field( (string) $row['year_en'] ) : '';
				$title_bn = isset( $row['title_bn'] ) ? sanitize_text_field( (string) $row['title_bn'] ) : '';
				$title_en = isset( $row['title_en'] ) ? sanitize_text_field( (string) $row['title_en'] ) : '';
				$desc_bn  = isset( $row['desc_bn'] ) ? sanitize_textarea_field( (string) $row['desc_bn'] ) : '';
				$desc_en  = isset( $row['desc_en'] ) ? sanitize_textarea_field( (string) $row['desc_en'] ) : '';

				if ( '' !== $year_bn || '' !== $year_en || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$timeline[] = array(
						'year_bn'  => $year_bn,
						'year_en'  => $year_en,
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'desc_bn'  => $desc_bn,
						'desc_en'  => $desc_en,
					);
				}
			}
		}

		return array(
			'intro_heading_bn'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_about_intro_heading_bn', true ) ),
			'intro_heading_en'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_about_intro_heading_en', true ) ),
			'intro_p1_bn'         => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_about_intro_p1_bn', true ) ),
			'intro_p1_en'         => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_about_intro_p1_en', true ) ),
			'quote_text_bn'       => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_about_quote_text_bn', true ) ),
			'quote_text_en'       => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_about_quote_text_en', true ) ),
			'intro_p2_bn'         => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_about_intro_p2_bn', true ) ),
			'intro_p2_en'         => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_about_intro_p2_en', true ) ),
			'founders'            => $founders,
			'timeline_heading_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_about_timeline_heading_bn', true ) ),
			'timeline_heading_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_about_timeline_heading_en', true ) ),
			'timeline'            => $timeline,
			'closing_text_bn'     => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_about_closing_text_bn', true ) ),
			'closing_text_en'     => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_about_closing_text_en', true ) ),
		);
	}
}

if ( ! function_exists( 'devnahian_add_template_about_metabox' ) ) {
	/**
	 * Register meta box only when Template About is assigned to the page.
	 */
	function devnahian_add_template_about_metabox() {
		$post_id = 0;
		if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_id = absint( wp_unslash( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		} elseif ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$post_id = absint( wp_unslash( $_POST['post_ID'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		if ( ! devnahian_is_about_template_assigned( $post_id ) ) {
			return;
		}

		add_meta_box(
			'devnahian_template_about_metabox',
			__( 'প্রতিষ্ঠানের ইতিহাস সেটিংস — Template About (বাংলা / English)', 'devnahian-school-website' ),
			'devnahian_render_template_about_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes_page', 'devnahian_add_template_about_metabox' );
}

if ( ! function_exists( 'devnahian_enqueue_about_admin_assets' ) ) {
	/**
	 * Enqueue Font Awesome 6 Free on Template About page edit screen.
	 *
	 * @param string $hook_suffix Current admin screen hook.
	 */
	function devnahian_enqueue_about_admin_assets( $hook_suffix ) {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! devnahian_is_about_template_assigned( $post_id ) ) {
			return;
		}

		wp_enqueue_style(
			'devnahian-fontawesome-admin',
			'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
			array(),
			'6.5.2'
		);
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_about_admin_assets' );
}

if ( ! function_exists( 'devnahian_render_template_about_metabox' ) ) {
	/**
	 * Render bilingual Template About meta box fields and repeaters.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_about_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_about_meta_action', 'devnahian_template_about_nonce' );
		$lang_mode = devnahian_about_mb_get_lang_mode();
		$show_bn   = ( 'en_only' !== $lang_mode );
		$show_en   = ( 'bn_only' !== $lang_mode );
		$is_single = ! ( $show_bn && $show_en );
		$data      = devnahian_get_template_about_meta( $post->ID );
		$icons     = devnahian_get_about_fa_icons();
		$options   = '';
		foreach ( $icons as $class_val => $label_text ) {
			$options .= sprintf( '<option value="%s">%s</option>', esc_attr( $class_val ), esc_html( $label_text ) );
		}
		?>
		<style>
			.dnt-am-wrap { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding: 6px 0; }
			.dnt-am-note { background: #ecfdf5; border: 1px solid #a7f3d0; border-left: 4px solid #006a4e; color: #065f46; padding: 10px 14px; border-radius: 6px; font-size: 12.5px; margin-bottom: 16px; }
			.dnt-am-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 18px; }
			.dnt-am-box-title { margin: 0 0 14px 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; font-size: 14px; font-weight: 700; color: #0f172a; }
			.dnt-am-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
			.dnt-am-grid-2.is-single { grid-template-columns: 1fr; }
			.dnt-am-lang-col { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; }
			.dnt-am-pill { display: inline-block; font-size: 11px; font-weight: 700; padding: 2px 9px; border-radius: 999px; margin-bottom: 10px; }
			.dnt-am-pill-bn { background: #dcfce7; color: #166534; }
			.dnt-am-pill-en { background: #dbeafe; color: #1e40af; }
			.dnt-am-field { margin-bottom: 10px; }
			.dnt-am-field:last-child { margin-bottom: 0; }
			.dnt-am-field label { display: block; font-weight: 600; font-size: 12px; color: #334155; margin-bottom: 4px; }
			.dnt-am-field input[type="text"], .dnt-am-field select, .dnt-am-field textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 10px; font-size: 13px; background: #fff; box-sizing: border-box; }
			.dnt-am-card { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px; margin-bottom: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.03); }
			.dnt-am-card-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding-bottom: 10px; margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; flex-wrap: wrap; }
			.dnt-am-badge { background: #006a4e; color: #fff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; }
			.dnt-am-icon-picker { display: flex; align-items: center; gap: 10px; flex: 1; min-width: 260px; }
			.dnt-am-icon-preview { width: 38px; height: 38px; border-radius: 8px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #006a4e; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
			.dnt-am-btn-add { background: #006a4e !important; border-color: #005a42 !important; color: #fff !important; font-weight: 600 !important; border-radius: 6px !important; padding: 4px 14px !important; }
			.dnt-am-btn-del { color: #dc2626 !important; border-color: #fecaca !important; background: #fef2f2 !important; border-radius: 6px !important; }
			@media screen and (max-width: 782px) { .dnt-am-grid-2 { grid-template-columns: 1fr; } }
		</style>

		<div class="dnt-am-wrap">
			<div class="dnt-am-note">
				<?php esc_html_e( 'নোট: ব্যানার শিরোনাম ও ব্রেডক্রাম্ব Appearance → School Settings → পেইজেস থেকে সেট করা থাকলে স্বয়ংক্রিয়ভাবে লোড হবে; খালি থাকলে নিচের ডিফল্ট পেইজ হেডার ব্যবহৃত হবে। ডান পাশে Sidebar প্রদর্শিত হবে।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. INTRODUCTION & QUOTE -->
			<div class="dnt-am-box">
				<h4 class="dnt-am-box-title"><?php esc_html_e( '১. পরিচিতি, কোটেশন ও ঐতিহাসিক প্রেক্ষাপট (বাংলা / English)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-am-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-am-lang-col">
							<?php if ( $show_en ) : ?>
								<span class="dnt-am-pill dnt-am-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-am-field">
								<label><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_about_intro_heading_bn" value="<?php echo esc_attr( $data['intro_heading_bn'] ); ?>">
							</div>
							<div class="dnt-am-field">
								<label><?php esc_html_e( 'প্রথম অনুচ্ছেদ (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_about_intro_p1_bn" rows="3"><?php echo esc_textarea( $data['intro_p1_bn'] ); ?></textarea>
							</div>
							<div class="dnt-am-field">
								<label><?php esc_html_e( 'কোটেশন / মূলমন্ত্র (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_about_quote_text_bn" rows="2"><?php echo esc_textarea( $data['quote_text_bn'] ); ?></textarea>
							</div>
							<div class="dnt-am-field">
								<label><?php esc_html_e( 'দ্বিতীয় অনুচ্ছেদ (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_about_intro_p2_bn" rows="3"><?php echo esc_textarea( $data['intro_p2_bn'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_about_intro_heading_bn" value="<?php echo esc_attr( $data['intro_heading_bn'] ); ?>">
						<input type="hidden" name="dnt_about_intro_p1_bn" value="<?php echo esc_attr( $data['intro_p1_bn'] ); ?>">
						<input type="hidden" name="dnt_about_quote_text_bn" value="<?php echo esc_attr( $data['quote_text_bn'] ); ?>">
						<input type="hidden" name="dnt_about_intro_p2_bn" value="<?php echo esc_attr( $data['intro_p2_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-am-lang-col">
							<?php if ( $show_bn ) : ?>
								<span class="dnt-am-pill dnt-am-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-am-field">
								<label><?php esc_html_e( 'Section Heading (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_about_intro_heading_en" value="<?php echo esc_attr( $data['intro_heading_en'] ); ?>">
							</div>
							<div class="dnt-am-field">
								<label><?php esc_html_e( 'First Paragraph (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_about_intro_p1_en" rows="3"><?php echo esc_textarea( $data['intro_p1_en'] ); ?></textarea>
							</div>
							<div class="dnt-am-field">
								<label><?php esc_html_e( 'Quote / Motto (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_about_quote_text_en" rows="2"><?php echo esc_textarea( $data['quote_text_en'] ); ?></textarea>
							</div>
							<div class="dnt-am-field">
								<label><?php esc_html_e( 'Second Paragraph (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_about_intro_p2_en" rows="3"><?php echo esc_textarea( $data['intro_p2_en'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_about_intro_heading_en" value="<?php echo esc_attr( $data['intro_heading_en'] ); ?>">
						<input type="hidden" name="dnt_about_intro_p1_en" value="<?php echo esc_attr( $data['intro_p1_en'] ); ?>">
						<input type="hidden" name="dnt_about_quote_text_en" value="<?php echo esc_attr( $data['quote_text_en'] ); ?>">
						<input type="hidden" name="dnt_about_intro_p2_en" value="<?php echo esc_attr( $data['intro_p2_en'] ); ?>">
					<?php endif; ?>
				</div>
			</div>

			<!-- 2. FOUNDERS / HIGHLIGHTS REPEATER -->
			<div class="dnt-am-box">
				<h4 class="dnt-am-box-title"><?php esc_html_e( '২. উদ্যোক্তা ও মূল বৈশিষ্ট্য কার্ড (Founders / Highlights Repeater)', 'devnahian-school-website' ); ?></h4>

				<div id="dnt-about-founders-list">
					<?php foreach ( $data['founders'] as $index => $founder ) : ?>
						<div class="dnt-am-card dnt-about-founder-item">
							<div class="dnt-am-card-top">
								<span class="dnt-am-badge"><?php echo esc_html( sprintf( __( 'কার্ড #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
								<div class="dnt-am-icon-picker">
									<span class="dnt-am-icon-preview">
										<i class="<?php echo esc_attr( '' !== $founder['icon'] ? $founder['icon'] : 'fa-solid fa-users' ); ?>"></i>
									</span>
									<div class="dnt-am-field" style="flex:1;margin:0;">
										<label><?php esc_html_e( 'আইকন নির্বাচন করুন (Font Awesome)', 'devnahian-school-website' ); ?></label>
										<select name="dnt_about_founders[<?php echo esc_attr( $index ); ?>][icon]" class="dnt-am-icon-select">
											<?php foreach ( $icons as $class_val => $label_text ) : ?>
												<option value="<?php echo esc_attr( $class_val ); ?>" <?php selected( $founder['icon'], $class_val ); ?>>
													<?php echo esc_html( $label_text ); ?>
												</option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
								<button type="button" class="button dnt-am-btn-del dnt-about-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>

							<div class="dnt-am-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-am-lang-col">
										<?php if ( $show_en ) : ?>
											<span class="dnt-am-pill dnt-am-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
										<?php endif; ?>
										<div class="dnt-am-field">
											<label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_about_founders[<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $founder['title_bn'] ); ?>">
										</div>
										<div class="dnt-am-field">
											<label><?php esc_html_e( 'সংক্ষিপ্ত বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_about_founders[<?php echo esc_attr( $index ); ?>][desc_bn]" value="<?php echo esc_attr( $founder['desc_bn'] ); ?>">
										</div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_about_founders[<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $founder['title_bn'] ); ?>">
									<input type="hidden" name="dnt_about_founders[<?php echo esc_attr( $index ); ?>][desc_bn]" value="<?php echo esc_attr( $founder['desc_bn'] ); ?>">
								<?php endif; ?>

								<?php if ( $show_en ) : ?>
									<div class="dnt-am-lang-col">
										<?php if ( $show_bn ) : ?>
											<span class="dnt-am-pill dnt-am-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
										<?php endif; ?>
										<div class="dnt-am-field">
											<label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_about_founders[<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $founder['title_en'] ); ?>">
										</div>
										<div class="dnt-am-field">
											<label><?php esc_html_e( 'Short Description (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_about_founders[<?php echo esc_attr( $index ); ?>][desc_en]" value="<?php echo esc_attr( $founder['desc_en'] ); ?>">
										</div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_about_founders[<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $founder['title_en'] ); ?>">
									<input type="hidden" name="dnt_about_founders[<?php echo esc_attr( $index ); ?>][desc_en]" value="<?php echo esc_attr( $founder['desc_en'] ); ?>">
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-am-btn-add" id="dnt-about-add-founder"><?php esc_html_e( '+ নতুন কার্ড যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 3. TIMELINE REPEATER -->
			<div class="dnt-am-box">
				<h4 class="dnt-am-box-title"><?php esc_html_e( '৩. সাফল্যের কালপঞ্জি (Timeline Repeater)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-am-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom: 14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-am-field">
							<label><?php esc_html_e( 'কালপঞ্জি সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_about_timeline_heading_bn" value="<?php echo esc_attr( $data['timeline_heading_bn'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_about_timeline_heading_bn" value="<?php echo esc_attr( $data['timeline_heading_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-am-field">
							<label><?php esc_html_e( 'Timeline Section Heading (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_about_timeline_heading_en" value="<?php echo esc_attr( $data['timeline_heading_en'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_about_timeline_heading_en" value="<?php echo esc_attr( $data['timeline_heading_en'] ); ?>">
					<?php endif; ?>
				</div>

				<div id="dnt-about-timeline-list">
					<?php foreach ( $data['timeline'] as $index => $row ) : ?>
						<div class="dnt-am-card dnt-about-timeline-item">
							<div class="dnt-am-card-top">
								<span class="dnt-am-badge"><?php echo esc_html( sprintf( __( 'ধাপ #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
								<button type="button" class="button dnt-am-btn-del dnt-about-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>

							<div class="dnt-am-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-am-lang-col">
										<?php if ( $show_en ) : ?>
											<span class="dnt-am-pill dnt-am-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
										<?php endif; ?>
										<div class="dnt-am-field">
											<label><?php esc_html_e( 'বছর / সময়কাল (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][year_bn]" value="<?php echo esc_attr( $row['year_bn'] ); ?>">
										</div>
										<div class="dnt-am-field">
											<label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $row['title_bn'] ); ?>">
										</div>
										<div class="dnt-am-field">
											<label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
											<textarea name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][desc_bn]" rows="3"><?php echo esc_textarea( $row['desc_bn'] ); ?></textarea>
										</div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][year_bn]" value="<?php echo esc_attr( $row['year_bn'] ); ?>">
									<input type="hidden" name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $row['title_bn'] ); ?>">
									<input type="hidden" name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][desc_bn]" value="<?php echo esc_attr( $row['desc_bn'] ); ?>">
								<?php endif; ?>

								<?php if ( $show_en ) : ?>
									<div class="dnt-am-lang-col">
										<?php if ( $show_bn ) : ?>
											<span class="dnt-am-pill dnt-am-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
										<?php endif; ?>
										<div class="dnt-am-field">
											<label><?php esc_html_e( 'Year / Period (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][year_en]" value="<?php echo esc_attr( $row['year_en'] ); ?>">
										</div>
										<div class="dnt-am-field">
											<label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $row['title_en'] ); ?>">
										</div>
										<div class="dnt-am-field">
											<label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label>
											<textarea name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][desc_en]" rows="3"><?php echo esc_textarea( $row['desc_en'] ); ?></textarea>
										</div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][year_en]" value="<?php echo esc_attr( $row['year_en'] ); ?>">
									<input type="hidden" name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $row['title_en'] ); ?>">
									<input type="hidden" name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][desc_en]" value="<?php echo esc_attr( $row['desc_en'] ); ?>">
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-am-btn-add" id="dnt-about-add-timeline"><?php esc_html_e( '+ নতুন কালপঞ্জি ধাপ যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 4. CLOSING STATEMENT -->
			<div class="dnt-am-box" style="margin-bottom:0;">
				<h4 class="dnt-am-box-title"><?php esc_html_e( '৪. সমাপনী বক্তব্য (Closing Statement)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-am-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-am-lang-col">
							<?php if ( $show_en ) : ?>
								<span class="dnt-am-pill dnt-am-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-am-field">
								<label><?php esc_html_e( 'সমাপনী অনুচ্ছেদ (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_about_closing_text_bn" rows="3"><?php echo esc_textarea( $data['closing_text_bn'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_about_closing_text_bn" value="<?php echo esc_attr( $data['closing_text_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-am-lang-col">
							<?php if ( $show_bn ) : ?>
								<span class="dnt-am-pill dnt-am-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-am-field">
								<label><?php esc_html_e( 'Closing Paragraph (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_about_closing_text_en" rows="3"><?php echo esc_textarea( $data['closing_text_en'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_about_closing_text_en" value="<?php echo esc_attr( $data['closing_text_en'] ); ?>">
					<?php endif; ?>
				</div>
			</div>
		</div>

		<script>
		jQuery(function($) {
			var iconOptionsHtml = <?php echo wp_json_encode( $options ); ?>;
			var langMode = <?php echo wp_json_encode( $lang_mode ); ?>;
			var showBn = (langMode !== 'en_only');
			var showEn = (langMode !== 'bn_only');
			var founderIdx = $('#dnt-about-founders-list .dnt-about-founder-item').length;
			var timelineIdx = $('#dnt-about-timeline-list .dnt-about-timeline-item').length;

			function buildFounderCols(i) {
				var html = '<div class="dnt-am-grid-2' + (!(showBn && showEn) ? ' is-single' : '') + '">';
				if (showBn) {
					html += '<div class="dnt-am-lang-col">' +
						(showEn ? '<span class="dnt-am-pill dnt-am-pill-bn">বাংলা (Primary)</span>' : '') +
						'<div class="dnt-am-field"><label>শিরোনাম (বাংলা)</label><input type="text" name="dnt_about_founders[' + i + '][title_bn]"></div>' +
						'<div class="dnt-am-field"><label>সংক্ষিপ্ত বিবরণ (বাংলা)</label><input type="text" name="dnt_about_founders[' + i + '][desc_bn]"></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="dnt_about_founders[' + i + '][title_bn]" value="">' +
						'<input type="hidden" name="dnt_about_founders[' + i + '][desc_bn]" value="">';
				}
				if (showEn) {
					html += '<div class="dnt-am-lang-col">' +
						(showBn ? '<span class="dnt-am-pill dnt-am-pill-en">English (Secondary)</span>' : '') +
						'<div class="dnt-am-field"><label>Title (English)</label><input type="text" name="dnt_about_founders[' + i + '][title_en]"></div>' +
						'<div class="dnt-am-field"><label>Short Description (English)</label><input type="text" name="dnt_about_founders[' + i + '][desc_en]"></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="dnt_about_founders[' + i + '][title_en]" value="">' +
						'<input type="hidden" name="dnt_about_founders[' + i + '][desc_en]" value="">';
				}
				html += '</div>';
				return html;
			}

			function buildTimelineCols(i) {
				var html = '<div class="dnt-am-grid-2' + (!(showBn && showEn) ? ' is-single' : '') + '">';
				if (showBn) {
					html += '<div class="dnt-am-lang-col">' +
						(showEn ? '<span class="dnt-am-pill dnt-am-pill-bn">বাংলা (Primary)</span>' : '') +
						'<div class="dnt-am-field"><label>বছর / সময়কাল (বাংলা)</label><input type="text" name="dnt_about_timeline[' + i + '][year_bn]"></div>' +
						'<div class="dnt-am-field"><label>শিরোনাম (বাংলা)</label><input type="text" name="dnt_about_timeline[' + i + '][title_bn]"></div>' +
						'<div class="dnt-am-field"><label>বিবরণ (বাংলা)</label><textarea name="dnt_about_timeline[' + i + '][desc_bn]" rows="3"></textarea></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="dnt_about_timeline[' + i + '][year_bn]" value="">' +
						'<input type="hidden" name="dnt_about_timeline[' + i + '][title_bn]" value="">' +
						'<input type="hidden" name="dnt_about_timeline[' + i + '][desc_bn]" value="">';
				}
				if (showEn) {
					html += '<div class="dnt-am-lang-col">' +
						(showBn ? '<span class="dnt-am-pill dnt-am-pill-en">English (Secondary)</span>' : '') +
						'<div class="dnt-am-field"><label>Year / Period (English)</label><input type="text" name="dnt_about_timeline[' + i + '][year_en]"></div>' +
						'<div class="dnt-am-field"><label>Title (English)</label><input type="text" name="dnt_about_timeline[' + i + '][title_en]"></div>' +
						'<div class="dnt-am-field"><label>Description (English)</label><textarea name="dnt_about_timeline[' + i + '][desc_en]" rows="3"></textarea></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="dnt_about_timeline[' + i + '][year_en]" value="">' +
						'<input type="hidden" name="dnt_about_timeline[' + i + '][title_en]" value="">' +
						'<input type="hidden" name="dnt_about_timeline[' + i + '][desc_en]" value="">';
				}
				html += '</div>';
				return html;
			}

			$(document).on('change', '.dnt-am-icon-select', function() {
				var cls = $(this).val() || 'fa-solid fa-users';
				$(this).closest('.dnt-am-icon-picker').find('.dnt-am-icon-preview i').attr('class', cls);
			});

			$('#dnt-about-add-founder').on('click', function() {
				var i = founderIdx++;
				var num = $('#dnt-about-founders-list .dnt-about-founder-item').length + 1;
				$('#dnt-about-founders-list').append(
					'<div class="dnt-am-card dnt-about-founder-item">' +
						'<div class="dnt-am-card-top">' +
							'<span class="dnt-am-badge">কার্ড #' + num + '</span>' +
							'<div class="dnt-am-icon-picker">' +
								'<span class="dnt-am-icon-preview"><i class="fa-solid fa-users"></i></span>' +
								'<div class="dnt-am-field" style="flex:1;margin:0;">' +
									'<label>আইকন নির্বাচন করুন (Font Awesome)</label>' +
									'<select name="dnt_about_founders[' + i + '][icon]" class="dnt-am-icon-select">' + iconOptionsHtml + '</select>' +
								'</div>' +
							'</div>' +
							'<button type="button" class="button dnt-am-btn-del dnt-about-remove">মুছুন</button>' +
						'</div>' +
						buildFounderCols(i) +
					'</div>'
				);
			});

			$('#dnt-about-add-timeline').on('click', function() {
				var i = timelineIdx++;
				var num = $('#dnt-about-timeline-list .dnt-about-timeline-item').length + 1;
				$('#dnt-about-timeline-list').append(
					'<div class="dnt-am-card dnt-about-timeline-item">' +
						'<div class="dnt-am-card-top">' +
							'<span class="dnt-am-badge">ধাপ #' + num + '</span>' +
							'<button type="button" class="button dnt-am-btn-del dnt-about-remove">মুছুন</button>' +
						'</div>' +
						buildTimelineCols(i) +
					'</div>'
				);
			});

			$(document).on('click', '.dnt-about-remove', function() {
				$(this).closest('.dnt-am-card').remove();
			});
		});
		</script>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_about_metabox' ) ) {
	/**
	 * Save bilingual Template About meta box fields only when Template About is assigned.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_save_template_about_metabox( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST['devnahian_template_about_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_about_nonce'] ) ), 'devnahian_save_template_about_meta_action' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		if ( ! devnahian_is_about_template_assigned( $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, '_dnt_about_intro_heading_bn', isset( $_POST['dnt_about_intro_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_about_intro_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_about_intro_heading_en', isset( $_POST['dnt_about_intro_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_about_intro_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_about_intro_p1_bn', isset( $_POST['dnt_about_intro_p1_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_about_intro_p1_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_about_intro_p1_en', isset( $_POST['dnt_about_intro_p1_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_about_intro_p1_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_about_quote_text_bn', isset( $_POST['dnt_about_quote_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_about_quote_text_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_about_quote_text_en', isset( $_POST['dnt_about_quote_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_about_quote_text_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_about_intro_p2_bn', isset( $_POST['dnt_about_intro_p2_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_about_intro_p2_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_about_intro_p2_en', isset( $_POST['dnt_about_intro_p2_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_about_intro_p2_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_about_timeline_heading_bn', isset( $_POST['dnt_about_timeline_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_about_timeline_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_about_timeline_heading_en', isset( $_POST['dnt_about_timeline_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_about_timeline_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_about_closing_text_bn', isset( $_POST['dnt_about_closing_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_about_closing_text_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_about_closing_text_en', isset( $_POST['dnt_about_closing_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_about_closing_text_en'] ) ) : '' );

		$allowed_icons  = array_keys( devnahian_get_about_fa_icons() );
		$clean_founders = array();
		if ( isset( $_POST['dnt_about_founders'] ) && is_array( $_POST['dnt_about_founders'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_about_founders'] ) as $item ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $item ) ) {
					continue;
				}
				$icon     = isset( $item['icon'] ) ? sanitize_text_field( (string) $item['icon'] ) : '';
				$icon     = in_array( $icon, $allowed_icons, true ) ? $icon : '';
				$title_bn = isset( $item['title_bn'] ) ? sanitize_text_field( (string) $item['title_bn'] ) : '';
				$title_en = isset( $item['title_en'] ) ? sanitize_text_field( (string) $item['title_en'] ) : '';
				$desc_bn  = isset( $item['desc_bn'] ) ? sanitize_text_field( (string) $item['desc_bn'] ) : '';
				$desc_en  = isset( $item['desc_en'] ) ? sanitize_text_field( (string) $item['desc_en'] ) : '';

				if ( '' !== $icon || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_founders[] = array(
						'icon'     => $icon,
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'desc_bn'  => $desc_bn,
						'desc_en'  => $desc_en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_about_founders', $clean_founders );

		$clean_timeline = array();
		if ( isset( $_POST['dnt_about_timeline'] ) && is_array( $_POST['dnt_about_timeline'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_about_timeline'] ) as $row ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $row ) ) {
					continue;
				}
				$year_bn  = isset( $row['year_bn'] ) ? sanitize_text_field( (string) $row['year_bn'] ) : '';
				$year_en  = isset( $row['year_en'] ) ? sanitize_text_field( (string) $row['year_en'] ) : '';
				$title_bn = isset( $row['title_bn'] ) ? sanitize_text_field( (string) $row['title_bn'] ) : '';
				$title_en = isset( $row['title_en'] ) ? sanitize_text_field( (string) $row['title_en'] ) : '';
				$desc_bn  = isset( $row['desc_bn'] ) ? sanitize_textarea_field( (string) $row['desc_bn'] ) : '';
				$desc_en  = isset( $row['desc_en'] ) ? sanitize_textarea_field( (string) $row['desc_en'] ) : '';

				if ( '' !== $year_bn || '' !== $year_en || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_timeline[] = array(
						'year_bn'  => $year_bn,
						'year_en'  => $year_en,
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'desc_bn'  => $desc_bn,
						'desc_en'  => $desc_en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_about_timeline', $clean_timeline );
	}
	add_action( 'save_post_page', 'devnahian_save_template_about_metabox' );
}