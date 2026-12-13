<?php
/**
 * Bilingual Template Rules Metaboxes (Intro, Nested Rule Blocks Repeater & Warning Block)
 * File: inc/page-rules-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_rules_mb_get_lang_mode' ) ) {
	/**
	 * Resolve active site language mode ('both', 'bn_only', or 'en_only').
	 *
	 * @return string
	 */
	function devnahian_rules_mb_get_lang_mode() {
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

if ( ! function_exists( 'devnahian_is_rules_template_assigned' ) ) {
	/**
	 * Check if Template Rules is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_rules_template_assigned( $post_id ) {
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
				'template-rules.php',
				'rules.php',
			),
			true
		);
	}
}

if ( ! function_exists( 'devnahian_get_rules_bilingual_val' ) ) {
	/**
	 * Pick value based on current active language (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_rules_bilingual_val( $bn_val, $en_val ) {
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

if ( ! function_exists( 'devnahian_get_rules_fa_icons' ) ) {
	/**
	 * Curated Font Awesome 6 Free icons for rules sections.
	 *
	 * @return array<string, string>
	 */
	function devnahian_get_rules_fa_icons() {
		return array(
			''                           => __( '-- আইকন নির্বাচন করুন (Select Icon) --', 'devnahian-school-website' ),
			'fa-solid fa-clock'          => __( 'Punctuality & Attendance / সময়ানুবর্তিতা (Clock)', 'devnahian-school-website' ),
			'fa-solid fa-shirt'          => __( 'Dress Code & Cleanliness / পোশাক বিধি (Shirt)', 'devnahian-school-website' ),
			'fa-solid fa-chalkboard-user'=> __( 'Classroom & Exam / শ্রেণীকক্ষ ও পরীক্ষা (Chalkboard User)', 'devnahian-school-website' ),
			'fa-solid fa-gavel'          => __( 'Discipline & Code / আচরণবিধি (Gavel)', 'devnahian-school-website' ),
			'fa-solid fa-shield-halved'  => __( 'Safety & Security / নিরাপত্তা (Shield)', 'devnahian-school-website' ),
			'fa-solid fa-book'           => __( 'Library & Study / পাঠাগার ও অধ্যয়ন (Book)', 'devnahian-school-website' ),
		);
	}
}

if ( ! function_exists( 'devnahian_get_template_rules_meta' ) ) {
	/**
	 * Retrieve saved bilingual Template Rules meta values.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_rules_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'intro_heading_bn' => '',
			'intro_heading_en' => '',
			'intro_text_bn'    => '',
			'intro_text_en'    => '',
			'rule_blocks'      => array(),
			'warning_title_bn' => '',
			'warning_title_en' => '',
			'warning_text_bn'  => '',
			'warning_text_en'  => '',
		);

		if ( ! $post_id ) {
			return $empty;
		}

		$allowed_icons = array_keys( devnahian_get_rules_fa_icons() );
		$blocks_saved  = get_post_meta( $post_id, '_dnt_rules_blocks', true );
		$rule_blocks   = array();

		if ( is_array( $blocks_saved ) ) {
			foreach ( $blocks_saved as $blk ) {
				if ( ! is_array( $blk ) ) {
					continue;
				}
				$icon     = isset( $blk['icon'] ) ? sanitize_text_field( (string) $blk['icon'] ) : '';
				$icon     = in_array( $icon, $allowed_icons, true ) ? $icon : '';
				$title_bn = isset( $blk['title_bn'] ) ? sanitize_text_field( (string) $blk['title_bn'] ) : '';
				$title_en = isset( $blk['title_en'] ) ? sanitize_text_field( (string) $blk['title_en'] ) : '';

				$points = array();
				if ( isset( $blk['points'] ) && is_array( $blk['points'] ) ) {
					foreach ( $blk['points'] as $pt ) {
						if ( ! is_array( $pt ) ) {
							continue;
						}
						$pt_bn = isset( $pt['bn'] ) ? sanitize_textarea_field( (string) $pt['bn'] ) : '';
						$pt_en = isset( $pt['en'] ) ? sanitize_textarea_field( (string) $pt['en'] ) : '';
						if ( '' !== $pt_bn || '' !== $pt_en ) {
							$points[] = array(
								'bn' => $pt_bn,
								'en' => $pt_en,
							);
						}
					}
				}

				if ( '' !== $icon || '' !== $title_bn || '' !== $title_en || ! empty( $points ) ) {
					$rule_blocks[] = array(
						'icon'     => $icon,
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'points'   => $points,
					);
				}
			}
		}

		return array(
			'intro_heading_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_rules_intro_heading_bn', true ) ),
			'intro_heading_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_rules_intro_heading_en', true ) ),
			'intro_text_bn'    => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_rules_intro_text_bn', true ) ),
			'intro_text_en'    => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_rules_intro_text_en', true ) ),
			'rule_blocks'      => $rule_blocks,
			'warning_title_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_rules_warning_title_bn', true ) ),
			'warning_title_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_rules_warning_title_en', true ) ),
			'warning_text_bn'  => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_rules_warning_text_bn', true ) ),
			'warning_text_en'  => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_rules_warning_text_en', true ) ),
		);
	}
}

if ( ! function_exists( 'devnahian_add_template_rules_metabox' ) ) {
	/**
	 * Register meta box only when Template Rules is assigned to the page.
	 */
	function devnahian_add_template_rules_metabox() {
		$post_id = 0;
		if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_id = absint( wp_unslash( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		} elseif ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$post_id = absint( wp_unslash( $_POST['post_ID'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		if ( ! devnahian_is_rules_template_assigned( $post_id ) ) {
			return;
		}

		add_meta_box(
			'devnahian_template_rules_metabox',
			__( 'নিয়ম ও বিধিমালা সেটিংস — Template Rules (বাংলা / English)', 'devnahian-school-website' ),
			'devnahian_render_template_rules_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes_page', 'devnahian_add_template_rules_metabox' );
}

if ( ! function_exists( 'devnahian_enqueue_rules_admin_assets' ) ) {
	/**
	 * Enqueue Font Awesome 6 Free on Template Rules page edit screen.
	 *
	 * @param string $hook_suffix Current admin screen hook.
	 */
	function devnahian_enqueue_rules_admin_assets( $hook_suffix ) {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! devnahian_is_rules_template_assigned( $post_id ) ) {
			return;
		}

		wp_enqueue_style(
			'devnahian-fontawesome-admin',
			'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
			array(),
			'6.5.2'
		);
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_rules_admin_assets' );
}

if ( ! function_exists( 'devnahian_render_template_rules_metabox' ) ) {
	/**
	 * Render bilingual Template Rules meta box fields and nested repeaters.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_rules_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_rules_meta_action', 'devnahian_template_rules_nonce' );
		$lang_mode = devnahian_rules_mb_get_lang_mode();
		$show_bn   = ( 'en_only' !== $lang_mode );
		$show_en   = ( 'bn_only' !== $lang_mode );
		$is_single = ! ( $show_bn && $show_en );
		$data      = devnahian_get_template_rules_meta( $post->ID );
		$icons     = devnahian_get_rules_fa_icons();
		$options   = '';
		foreach ( $icons as $class_val => $label_text ) {
			$options .= sprintf( '<option value="%s">%s</option>', esc_attr( $class_val ), esc_html( $label_text ) );
		}
		?>
		<style>
			.dnt-rl-wrap { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding: 6px 0; }
			.dnt-rl-note { background: #ecfdf5; border: 1px solid #a7f3d0; border-left: 4px solid #006a4e; color: #065f46; padding: 10px 14px; border-radius: 6px; font-size: 12.5px; margin-bottom: 16px; }
			.dnt-rl-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 18px; }
			.dnt-rl-box-title { margin: 0 0 14px 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; font-size: 14px; font-weight: 700; color: #0f172a; }
			.dnt-rl-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
			.dnt-rl-grid-2.is-single { grid-template-columns: 1fr; }
			.dnt-rl-lang-col { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; }
			.dnt-rl-pill { display: inline-block; font-size: 11px; font-weight: 700; padding: 2px 9px; border-radius: 999px; margin-bottom: 10px; }
			.dnt-rl-pill-bn { background: #dcfce7; color: #166534; }
			.dnt-rl-pill-en { background: #dbeafe; color: #1e40af; }
			.dnt-rl-field { margin-bottom: 10px; }
			.dnt-rl-field:last-child { margin-bottom: 0; }
			.dnt-rl-field label { display: block; font-weight: 600; font-size: 12px; color: #334155; margin-bottom: 4px; }
			.dnt-rl-field input[type="text"], .dnt-rl-field select, .dnt-rl-field textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 10px; font-size: 13px; background: #fff; box-sizing: border-box; }
			.dnt-rl-card { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px; margin-bottom: 14px; box-shadow: 0 1px 2px rgba(0,0,0,0.03); }
			.dnt-rl-card-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding-bottom: 10px; margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; flex-wrap: wrap; }
			.dnt-rl-badge { background: #006a4e; color: #fff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; }
			.dnt-rl-icon-picker { display: flex; align-items: center; gap: 10px; flex: 1; min-width: 260px; }
			.dnt-rl-icon-preview { width: 38px; height: 38px; border-radius: 8px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #006a4e; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
			.dnt-rl-points-wrap { background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 12px; margin-top: 12px; }
			.dnt-rl-points-title { font-size: 12.5px; font-weight: 700; color: #1e293b; margin: 0 0 10px 0; }
			.dnt-rl-point-row { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px; margin-bottom: 8px; }
			.dnt-rl-btn-add { background: #006a4e !important; border-color: #005a42 !important; color: #fff !important; font-weight: 600 !important; border-radius: 6px !important; padding: 4px 14px !important; }
			.dnt-rl-btn-del { color: #dc2626 !important; border-color: #fecaca !important; background: #fef2f2 !important; border-radius: 6px !important; }
			@media screen and (max-width: 782px) { .dnt-rl-grid-2 { grid-template-columns: 1fr; } }
		</style>

		<div class="dnt-rl-wrap">
			<div class="dnt-rl-note">
				<?php esc_html_e( 'নোট: ব্যানার ও ব্রেডক্রাম্ব Appearance → School Settings → পেইজেস থেকে সেট করা থাকলে স্বয়ংক্রিয়ভাবে লোড হবে; খালি থাকলে ডিফল্ট ব্যানার ব্যবহৃত হবে। ডান পাশে Sidebar দেখাবে।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. INTRO SECTION -->
			<div class="dnt-rl-box">
				<h4 class="dnt-rl-box-title"><?php esc_html_e( '১. সাধারণ আচরণবিধি ও ভূমিকা (বাংলা / English)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-rl-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-rl-lang-col">
							<?php if ( $show_en ) : ?>
								<span class="dnt-rl-pill dnt-rl-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-rl-field">
								<label><?php esc_html_e( 'ভূমিকা শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_rules_intro_heading_bn" value="<?php echo esc_attr( $data['intro_heading_bn'] ); ?>">
							</div>
							<div class="dnt-rl-field">
								<label><?php esc_html_e( 'ভূমিকা বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_rules_intro_text_bn" rows="3"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_rules_intro_heading_bn" value="<?php echo esc_attr( $data['intro_heading_bn'] ); ?>">
						<input type="hidden" name="dnt_rules_intro_text_bn" value="<?php echo esc_attr( $data['intro_text_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-rl-lang-col">
							<?php if ( $show_bn ) : ?>
								<span class="dnt-rl-pill dnt-rl-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-rl-field">
								<label><?php esc_html_e( 'Intro Heading (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_rules_intro_heading_en" value="<?php echo esc_attr( $data['intro_heading_en'] ); ?>">
							</div>
							<div class="dnt-rl-field">
								<label><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_rules_intro_text_en" rows="3"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_rules_intro_heading_en" value="<?php echo esc_attr( $data['intro_heading_en'] ); ?>">
						<input type="hidden" name="dnt_rules_intro_text_en" value="<?php echo esc_attr( $data['intro_text_en'] ); ?>">
					<?php endif; ?>
				</div>
			</div>

			<!-- 2. RULE BLOCKS & POINTS REPEATER -->
			<div class="dnt-rl-box">
				<h4 class="dnt-rl-box-title"><?php esc_html_e( '২. নিয়মাবলী ব্লক ও পয়েন্টসমূহ (Nested Repeater + Icon)', 'devnahian-school-website' ); ?></h4>

				<div id="dnt-rl-blocks-list">
					<?php foreach ( $data['rule_blocks'] as $b_idx => $blk ) : ?>
						<?php $b_icon = ! empty( $blk['icon'] ) ? (string) $blk['icon'] : 'fa-solid fa-clock'; ?>
						<div class="dnt-rl-card dnt-rl-block-item" data-block-index="<?php echo esc_attr( $b_idx ); ?>">
							<div class="dnt-rl-card-top">
								<span class="dnt-rl-badge"><?php echo esc_html( sprintf( __( 'নিয়ম সেকশন #%d', 'devnahian-school-website' ), $b_idx + 1 ) ); ?></span>
								<div class="dnt-rl-icon-picker">
									<span class="dnt-rl-icon-preview">
										<i class="<?php echo esc_attr( $b_icon ); ?>"></i>
									</span>
									<div class="dnt-rl-field" style="flex:1;margin:0;">
										<label><?php esc_html_e( 'আইকন নির্বাচন করুন (Font Awesome)', 'devnahian-school-website' ); ?></label>
										<select name="dnt_rules_blocks[<?php echo esc_attr( $b_idx ); ?>][icon]" class="dnt-rl-icon-select">
											<?php foreach ( $icons as $class_val => $label_text ) : ?>
												<option value="<?php echo esc_attr( $class_val ); ?>" <?php selected( $blk['icon'], $class_val ); ?>>
													<?php echo esc_html( $label_text ); ?>
												</option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
								<button type="button" class="button dnt-rl-btn-del dnt-rl-remove-block"><?php esc_html_e( 'সেকশন মুছুন', 'devnahian-school-website' ); ?></button>
							</div>

							<div class="dnt-rl-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-rl-field">
										<label><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_rules_blocks[<?php echo esc_attr( $b_idx ); ?>][title_bn]" value="<?php echo esc_attr( $blk['title_bn'] ); ?>">
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_rules_blocks[<?php echo esc_attr( $b_idx ); ?>][title_bn]" value="<?php echo esc_attr( $blk['title_bn'] ); ?>">
								<?php endif; ?>

								<?php if ( $show_en ) : ?>
									<div class="dnt-rl-field">
										<label><?php esc_html_e( 'Section Title (English)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_rules_blocks[<?php echo esc_attr( $b_idx ); ?>][title_en]" value="<?php echo esc_attr( $blk['title_en'] ); ?>">
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_rules_blocks[<?php echo esc_attr( $b_idx ); ?>][title_en]" value="<?php echo esc_attr( $blk['title_en'] ); ?>">
								<?php endif; ?>
							</div>

							<div class="dnt-rl-points-wrap">
								<p class="dnt-rl-points-title"><?php esc_html_e( 'এই সেকশনের নিয়ম পয়েন্টসমূহ', 'devnahian-school-website' ); ?></p>
								<div class="dnt-rl-points-list">
									<?php $pts = ! empty( $blk['points'] ) && is_array( $blk['points'] ) ? $blk['points'] : array(); ?>
									<?php foreach ( $pts as $p_idx => $pt ) : ?>
										<div class="dnt-rl-point-row dnt-rl-point-item">
											<div class="dnt-rl-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
												<?php if ( $show_bn ) : ?>
													<div class="dnt-rl-field">
														<label><?php esc_html_e( 'নিয়ম পয়েন্ট (বাংলা)', 'devnahian-school-website' ); ?></label>
														<textarea name="dnt_rules_blocks[<?php echo esc_attr( $b_idx ); ?>][points][<?php echo esc_attr( $p_idx ); ?>][bn]" rows="2"><?php echo esc_textarea( $pt['bn'] ); ?></textarea>
													</div>
												<?php else : ?>
													<input type="hidden" name="dnt_rules_blocks[<?php echo esc_attr( $b_idx ); ?>][points][<?php echo esc_attr( $p_idx ); ?>][bn]" value="<?php echo esc_attr( $pt['bn'] ); ?>">
												<?php endif; ?>

												<?php if ( $show_en ) : ?>
													<div class="dnt-rl-field">
														<label><?php esc_html_e( 'Rule Point (English)', 'devnahian-school-website' ); ?></label>
														<textarea name="dnt_rules_blocks[<?php echo esc_attr( $b_idx ); ?>][points][<?php echo esc_attr( $p_idx ); ?>][en]" rows="2"><?php echo esc_textarea( $pt['en'] ); ?></textarea>
													</div>
												<?php else : ?>
													<input type="hidden" name="dnt_rules_blocks[<?php echo esc_attr( $b_idx ); ?>][points][<?php echo esc_attr( $p_idx ); ?>][en]" value="<?php echo esc_attr( $pt['en'] ); ?>">
												<?php endif; ?>
											</div>
											<div style="margin-top:6px;text-align:right;">
												<button type="button" class="button button-small dnt-rl-btn-del dnt-rl-remove-point"><?php esc_html_e( 'পয়েন্ট মুছুন', 'devnahian-school-website' ); ?></button>
											</div>
										</div>
									<?php endforeach; ?>
								</div>
								<button type="button" class="button button-secondary dnt-rl-add-point"><?php esc_html_e( '+ নতুন নিয়ম পয়েন্ট যুক্ত করুন', 'devnahian-school-website' ); ?></button>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<button type="button" class="button dnt-rl-btn-add" id="dnt-rl-add-block"><?php esc_html_e( '+ নতুন নিয়ম সেকশন যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 3. WARNING BLOCK -->
			<div class="dnt-rl-box" style="margin-bottom:0;">
				<h4 class="dnt-rl-box-title"><?php esc_html_e( '৩. বিশেষ সতর্কতা ও নিষেধাজ্ঞা ব্লক (Warning Block)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-rl-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-rl-lang-col">
							<?php if ( $show_en ) : ?>
								<span class="dnt-rl-pill dnt-rl-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-rl-field">
								<label><?php esc_html_e( 'সতর্কতা শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_rules_warning_title_bn" value="<?php echo esc_attr( $data['warning_title_bn'] ); ?>">
							</div>
							<div class="dnt-rl-field">
								<label><?php esc_html_e( 'সতর্কতা বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_rules_warning_text_bn" rows="3"><?php echo esc_textarea( $data['warning_text_bn'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_rules_warning_title_bn" value="<?php echo esc_attr( $data['warning_title_bn'] ); ?>">
						<input type="hidden" name="dnt_rules_warning_text_bn" value="<?php echo esc_attr( $data['warning_text_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-rl-lang-col">
							<?php if ( $show_bn ) : ?>
								<span class="dnt-rl-pill dnt-rl-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-rl-field">
								<label><?php esc_html_e( 'Warning Title (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_rules_warning_title_en" value="<?php echo esc_attr( $data['warning_title_en'] ); ?>">
							</div>
							<div class="dnt-rl-field">
								<label><?php esc_html_e( 'Warning Description (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_rules_warning_text_en" rows="3"><?php echo esc_textarea( $data['warning_text_en'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_rules_warning_title_en" value="<?php echo esc_attr( $data['warning_title_en'] ); ?>">
						<input type="hidden" name="dnt_rules_warning_text_en" value="<?php echo esc_attr( $data['warning_text_en'] ); ?>">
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
			var isSingle = !(showBn && showEn);
			var blockIdx = $('#dnt-rl-blocks-list .dnt-rl-block-item').length;

			function buildPointHtml(bIdx, pIdx) {
				var html = '<div class="dnt-rl-point-row dnt-rl-point-item">' +
					'<div class="dnt-rl-grid-2' + (isSingle ? ' is-single' : '') + '">';
				if (showBn) {
					html += '<div class="dnt-rl-field"><label>নিয়ম পয়েন্ট (বাংলা)</label><textarea name="dnt_rules_blocks[' + bIdx + '][points][' + pIdx + '][bn]" rows="2"></textarea></div>';
				} else {
					html += '<input type="hidden" name="dnt_rules_blocks[' + bIdx + '][points][' + pIdx + '][bn]" value="">';
				}
				if (showEn) {
					html += '<div class="dnt-rl-field"><label>Rule Point (English)</label><textarea name="dnt_rules_blocks[' + bIdx + '][points][' + pIdx + '][en]" rows="2"></textarea></div>';
				} else {
					html += '<input type="hidden" name="dnt_rules_blocks[' + bIdx + '][points][' + pIdx + '][en]" value="">';
				}
				html += '</div>' +
					'<div style="margin-top:6px;text-align:right;"><button type="button" class="button button-small dnt-rl-btn-del dnt-rl-remove-point">পয়েন্ট মুছুন</button></div>' +
				'</div>';
				return html;
			}

			function buildBlockHtml(bIdx, num) {
				var titleRow = '<div class="dnt-rl-grid-2' + (isSingle ? ' is-single' : '') + '">';
				if (showBn) {
					titleRow += '<div class="dnt-rl-field"><label>সেকশন শিরোনাম (বাংলা)</label><input type="text" name="dnt_rules_blocks[' + bIdx + '][title_bn]"></div>';
				} else {
					titleRow += '<input type="hidden" name="dnt_rules_blocks[' + bIdx + '][title_bn]" value="">';
				}
				if (showEn) {
					titleRow += '<div class="dnt-rl-field"><label>Section Title (English)</label><input type="text" name="dnt_rules_blocks[' + bIdx + '][title_en]"></div>';
				} else {
					titleRow += '<input type="hidden" name="dnt_rules_blocks[' + bIdx + '][title_en]" value="">';
				}
				titleRow += '</div>';

				return '<div class="dnt-rl-card dnt-rl-block-item" data-block-index="' + bIdx + '">' +
					'<div class="dnt-rl-card-top">' +
						'<span class="dnt-rl-badge">নিয়ম সেকশন #' + num + '</span>' +
						'<div class="dnt-rl-icon-picker">' +
							'<span class="dnt-rl-icon-preview"><i class="fa-solid fa-clock"></i></span>' +
							'<div class="dnt-rl-field" style="flex:1;margin:0;">' +
								'<label>আইকন নির্বাচন করুন (Font Awesome)</label>' +
								'<select name="dnt_rules_blocks[' + bIdx + '][icon]" class="dnt-rl-icon-select">' + iconOptionsHtml + '</select>' +
							'</div>' +
						'</div>' +
						'<button type="button" class="button dnt-rl-btn-del dnt-rl-remove-block">সেকশন মুছুন</button>' +
					'</div>' +
					titleRow +
					'<div class="dnt-rl-points-wrap">' +
						'<p class="dnt-rl-points-title">এই সেকশনের নিয়ম পয়েন্টসমূহ</p>' +
						'<div class="dnt-rl-points-list">' + buildPointHtml(bIdx, 0) + '</div>' +
						'<button type="button" class="button button-secondary dnt-rl-add-point">+ নতুন নিয়ম পয়েন্ট যুক্ত করুন</button>' +
					'</div>' +
				'</div>';
			}

			$(document).on('change', '.dnt-rl-icon-select', function() {
				var cls = $(this).val() || 'fa-solid fa-clock';
				$(this).closest('.dnt-rl-icon-picker').find('.dnt-rl-icon-preview i').attr('class', cls);
			});

			$('#dnt-rl-add-block').on('click', function() {
				var idx = blockIdx++;
				var num = $('#dnt-rl-blocks-list .dnt-rl-block-item').length + 1;
				$('#dnt-rl-blocks-list').append(buildBlockHtml(idx, num));
			});

			$(document).on('click', '.dnt-rl-add-point', function() {
				var blockEl = $(this).closest('.dnt-rl-block-item');
				var bIdx = parseInt(blockEl.attr('data-block-index'), 10);
				if (isNaN(bIdx)) {
					bIdx = blockEl.index();
				}
				var pointsList = blockEl.find('.dnt-rl-points-list');
				var pIdx = pointsList.find('.dnt-rl-point-item').length;
				pointsList.append(buildPointHtml(bIdx, pIdx));
			});

			$(document).on('click', '.dnt-rl-remove-point', function() {
				$(this).closest('.dnt-rl-point-item').remove();
			});

			$(document).on('click', '.dnt-rl-remove-block', function() {
				$(this).closest('.dnt-rl-block-item').remove();
			});
		});
		</script>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_rules_metabox' ) ) {
	/**
	 * Save bilingual Template Rules meta box fields only when Template Rules is assigned.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_save_template_rules_metabox( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST['devnahian_template_rules_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_rules_nonce'] ) ), 'devnahian_save_template_rules_meta_action' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		if ( ! devnahian_is_rules_template_assigned( $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, '_dnt_rules_intro_heading_bn', isset( $_POST['dnt_rules_intro_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_rules_intro_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_rules_intro_heading_en', isset( $_POST['dnt_rules_intro_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_rules_intro_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_rules_intro_text_bn', isset( $_POST['dnt_rules_intro_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_rules_intro_text_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_rules_intro_text_en', isset( $_POST['dnt_rules_intro_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_rules_intro_text_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_rules_warning_title_bn', isset( $_POST['dnt_rules_warning_title_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_rules_warning_title_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_rules_warning_title_en', isset( $_POST['dnt_rules_warning_title_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_rules_warning_title_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_rules_warning_text_bn', isset( $_POST['dnt_rules_warning_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_rules_warning_text_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_rules_warning_text_en', isset( $_POST['dnt_rules_warning_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_rules_warning_text_en'] ) ) : '' );

		$allowed_icons = array_keys( devnahian_get_rules_fa_icons() );
		$clean_blocks  = array();

		if ( isset( $_POST['dnt_rules_blocks'] ) && is_array( $_POST['dnt_rules_blocks'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_rules_blocks'] ) as $blk ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $blk ) ) {
					continue;
				}
				$icon     = isset( $blk['icon'] ) ? sanitize_text_field( (string) $blk['icon'] ) : '';
				$icon     = in_array( $icon, $allowed_icons, true ) ? $icon : '';
				$title_bn = isset( $blk['title_bn'] ) ? sanitize_text_field( (string) $blk['title_bn'] ) : '';
				$title_en = isset( $blk['title_en'] ) ? sanitize_text_field( (string) $blk['title_en'] ) : '';

				$clean_points = array();
				if ( isset( $blk['points'] ) && is_array( $blk['points'] ) ) {
					foreach ( $blk['points'] as $pt ) {
						if ( ! is_array( $pt ) ) {
							continue;
						}
						$pt_bn = isset( $pt['bn'] ) ? sanitize_textarea_field( (string) $pt['bn'] ) : '';
						$pt_en = isset( $pt['en'] ) ? sanitize_textarea_field( (string) $pt['en'] ) : '';
						if ( '' !== $pt_bn || '' !== $pt_en ) {
							$clean_points[] = array(
								'bn' => $pt_bn,
								'en' => $pt_en,
							);
						}
					}
				}

				if ( '' !== $icon || '' !== $title_bn || '' !== $title_en || ! empty( $clean_points ) ) {
					$clean_blocks[] = array(
						'icon'     => $icon,
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'points'   => $clean_points,
					);
				}
			}
		}

		update_post_meta( $post_id, '_dnt_rules_blocks', $clean_blocks );
	}
	add_action( 'save_post_page', 'devnahian_save_template_rules_metabox' );
}