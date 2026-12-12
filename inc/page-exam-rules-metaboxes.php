<?php
/**
 * Bilingual Template Exam Rules Metaboxes (Evaluation Intro, Exam Steps Repeater, Grading Table & Rules Repeater)
 * File: inc/page-exam-rules-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_exam_rules_mb_get_lang_mode' ) ) {
	/**
	 * Resolve active site language mode ('both', 'bn_only', or 'en_only').
	 *
	 * @return string
	 */
	function devnahian_exam_rules_mb_get_lang_mode() {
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

if ( ! function_exists( 'devnahian_is_exam_rules_template_assigned' ) ) {
	/**
	 * Check if Template Exam Rules is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_exam_rules_template_assigned( $post_id ) {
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
				'template-exam-rules.php',
				'exam-rules.php',
			),
			true
		);
	}
}

if ( ! function_exists( 'devnahian_get_exam_rules_bilingual_val' ) ) {
	/**
	 * Pick value based on current active language (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_exam_rules_bilingual_val( $bn_val, $en_val ) {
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

if ( ! function_exists( 'devnahian_get_template_exam_rules_meta' ) ) {
	/**
	 * Retrieve saved bilingual Template Exam Rules meta values.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_exam_rules_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'eval_heading_bn'   => '',
			'eval_heading_en'   => '',
			'eval_intro_bn'     => '',
			'eval_intro_en'     => '',
			'steps'             => array(),
			'grading_heading_bn' => '',
			'grading_heading_en' => '',
			'grading_intro_bn'  => '',
			'grading_intro_en'  => '',
			'rules_heading_bn'  => '',
			'rules_heading_en'  => '',
			'rules'             => array(),
		);

		if ( ! $post_id ) {
			return $empty;
		}

		$steps_saved = get_post_meta( $post_id, '_dnt_exam_rules_steps', true );
		$steps       = array();
		if ( is_array( $steps_saved ) ) {
			foreach ( $steps_saved as $step ) {
				if ( ! is_array( $step ) ) {
					continue;
				}
				$title_bn = isset( $step['title_bn'] ) ? sanitize_text_field( (string) $step['title_bn'] ) : '';
				$title_en = isset( $step['title_en'] ) ? sanitize_text_field( (string) $step['title_en'] ) : '';
				$desc_bn  = isset( $step['desc_bn'] ) ? sanitize_textarea_field( (string) $step['desc_bn'] ) : '';
				$desc_en  = isset( $step['desc_en'] ) ? sanitize_textarea_field( (string) $step['desc_en'] ) : '';
				if ( '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$steps[] = array(
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'desc_bn'  => $desc_bn,
						'desc_en'  => $desc_en,
					);
				}
			}
		}

		$rules_saved = get_post_meta( $post_id, '_dnt_exam_rules_list', true );
		$rules       = array();
		if ( is_array( $rules_saved ) ) {
			foreach ( $rules_saved as $rule ) {
				if ( ! is_array( $rule ) ) {
					continue;
				}
				$bn = isset( $rule['bn'] ) ? sanitize_text_field( (string) $rule['bn'] ) : '';
				$en = isset( $rule['en'] ) ? sanitize_text_field( (string) $rule['en'] ) : '';
				if ( '' !== $bn || '' !== $en ) {
					$rules[] = array(
						'bn' => $bn,
						'en' => $en,
					);
				}
			}
		}

		return array(
			'eval_heading_bn'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_exam_eval_heading_bn', true ) ),
			'eval_heading_en'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_exam_eval_heading_en', true ) ),
			'eval_intro_bn'      => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_exam_eval_intro_bn', true ) ),
			'eval_intro_en'      => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_exam_eval_intro_en', true ) ),
			'steps'              => $steps,
			'grading_heading_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_exam_grading_heading_bn', true ) ),
			'grading_heading_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_exam_grading_heading_en', true ) ),
			'grading_intro_bn'   => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_exam_grading_intro_bn', true ) ),
			'grading_intro_en'   => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_exam_grading_intro_en', true ) ),
			'rules_heading_bn'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_exam_rules_heading_bn', true ) ),
			'rules_heading_en'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_exam_rules_heading_en', true ) ),
			'rules'              => $rules,
		);
	}
}

if ( ! function_exists( 'devnahian_add_template_exam_rules_metabox' ) ) {
	/**
	 * Register meta box only when Template Exam Rules is assigned to the page.
	 */
	function devnahian_add_template_exam_rules_metabox() {
		$post_id = 0;
		if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_id = absint( wp_unslash( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		} elseif ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$post_id = absint( wp_unslash( $_POST['post_ID'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		if ( ! devnahian_is_exam_rules_template_assigned( $post_id ) ) {
			return;
		}

		add_meta_box(
			'devnahian_template_exam_rules_metabox',
			__( 'পরীক্ষা পদ্ধতি সেটিংস — Template Exam Rules (বাংলা / English)', 'devnahian-school-website' ),
			'devnahian_render_template_exam_rules_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes_page', 'devnahian_add_template_exam_rules_metabox' );
}

if ( ! function_exists( 'devnahian_render_template_exam_rules_metabox' ) ) {
	/**
	 * Render bilingual Template Exam Rules meta box fields and repeaters.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_exam_rules_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_exam_rules_meta_action', 'devnahian_template_exam_rules_nonce' );
		$lang_mode = devnahian_exam_rules_mb_get_lang_mode();
		$show_bn   = ( 'en_only' !== $lang_mode );
		$show_en   = ( 'bn_only' !== $lang_mode );
		$is_single = ! ( $show_bn && $show_en );
		$data      = devnahian_get_template_exam_rules_meta( $post->ID );
		?>
		<style>
			.dnt-er-wrap { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding: 6px 0; }
			.dnt-er-note { background: #ecfdf5; border: 1px solid #a7f3d0; border-left: 4px solid #006a4e; color: #065f46; padding: 10px 14px; border-radius: 6px; font-size: 12.5px; margin-bottom: 16px; }
			.dnt-er-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 18px; }
			.dnt-er-box-title { margin: 0 0 14px 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; font-size: 14px; font-weight: 700; color: #0f172a; }
			.dnt-er-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
			.dnt-er-grid-2.is-single { grid-template-columns: 1fr; }
			.dnt-er-lang-col { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; }
			.dnt-er-pill { display: inline-block; font-size: 11px; font-weight: 700; padding: 2px 9px; border-radius: 999px; margin-bottom: 10px; }
			.dnt-er-pill-bn { background: #dcfce7; color: #166534; }
			.dnt-er-pill-en { background: #dbeafe; color: #1e40af; }
			.dnt-er-field { margin-bottom: 10px; }
			.dnt-er-field:last-child { margin-bottom: 0; }
			.dnt-er-field label { display: block; font-weight: 600; font-size: 12px; color: #334155; margin-bottom: 4px; }
			.dnt-er-field input[type="text"], .dnt-er-field textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 10px; font-size: 13px; background: #fff; box-sizing: border-box; }
			.dnt-er-card { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px; margin-bottom: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.03); }
			.dnt-er-card-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding-bottom: 10px; margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; }
			.dnt-er-badge { background: #006a4e; color: #fff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; }
			.dnt-er-btn-add { background: #006a4e !important; border-color: #005a42 !important; color: #fff !important; font-weight: 600 !important; border-radius: 6px !important; padding: 4px 14px !important; }
			.dnt-er-btn-del { color: #dc2626 !important; border-color: #fecaca !important; background: #fef2f2 !important; border-radius: 6px !important; }
			@media screen and (max-width: 782px) { .dnt-er-grid-2 { grid-template-columns: 1fr; } }
		</style>

		<div class="dnt-er-wrap">
			<div class="dnt-er-note">
				<?php esc_html_e( 'নোট: ব্যানার ও ব্রেডক্রাম্ব Appearance → School Settings → পেইজেস থেকে সেট করা থাকলে স্বয়ংক্রিয়ভাবে লোড হবে; খালি থাকলে ডিফল্ট ব্যানার ব্যবহৃত হবে। ডান পাশে Sidebar দেখাবে।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. EVALUATION STRUCTURE INTRO -->
			<div class="dnt-er-box">
				<h4 class="dnt-er-box-title"><?php esc_html_e( '১. মূল্যায়ন কাঠামো পরিচিতি (বাংলা / English)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-er-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-er-lang-col">
							<?php if ( $show_en ) : ?>
								<span class="dnt-er-pill dnt-er-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-er-field">
								<label><?php esc_html_e( 'মূল্যায়ন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_exam_eval_heading_bn" value="<?php echo esc_attr( $data['eval_heading_bn'] ); ?>">
							</div>
							<div class="dnt-er-field">
								<label><?php esc_html_e( 'পরিচিতি বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_exam_eval_intro_bn" rows="3"><?php echo esc_textarea( $data['eval_intro_bn'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_exam_eval_heading_bn" value="<?php echo esc_attr( $data['eval_heading_bn'] ); ?>">
						<input type="hidden" name="dnt_exam_eval_intro_bn" value="<?php echo esc_attr( $data['eval_intro_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-er-lang-col">
							<?php if ( $show_bn ) : ?>
								<span class="dnt-er-pill dnt-er-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-er-field">
								<label><?php esc_html_e( 'Evaluation Heading (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_exam_eval_heading_en" value="<?php echo esc_attr( $data['eval_heading_en'] ); ?>">
							</div>
							<div class="dnt-er-field">
								<label><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_exam_eval_intro_en" rows="3"><?php echo esc_textarea( $data['eval_intro_en'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_exam_eval_heading_en" value="<?php echo esc_attr( $data['eval_heading_en'] ); ?>">
						<input type="hidden" name="dnt_exam_eval_intro_en" value="<?php echo esc_attr( $data['eval_intro_en'] ); ?>">
					<?php endif; ?>
				</div>
			</div>

			<!-- 2. EXAM STEPS REPEATER -->
			<div class="dnt-er-box">
				<h4 class="dnt-er-box-title"><?php esc_html_e( '২. পরীক্ষার ধাপসমূহ (Exam Steps Repeater)', 'devnahian-school-website' ); ?></h4>
				<div id="dnt-er-steps-list">
					<?php foreach ( $data['steps'] as $index => $step ) : ?>
						<div class="dnt-er-card dnt-er-step-item">
							<div class="dnt-er-card-top">
								<span class="dnt-er-badge"><?php echo esc_html( sprintf( __( 'ধাপ #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
								<button type="button" class="button dnt-er-btn-del dnt-er-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>
							<div class="dnt-er-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-er-lang-col">
										<?php if ( $show_en ) : ?>
											<span class="dnt-er-pill dnt-er-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
										<?php endif; ?>
										<div class="dnt-er-field">
											<label><?php esc_html_e( 'ধাপের শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_exam_rules_steps[<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $step['title_bn'] ); ?>">
										</div>
										<div class="dnt-er-field">
											<label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
											<textarea name="dnt_exam_rules_steps[<?php echo esc_attr( $index ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $step['desc_bn'] ); ?></textarea>
										</div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_exam_rules_steps[<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $step['title_bn'] ); ?>">
									<input type="hidden" name="dnt_exam_rules_steps[<?php echo esc_attr( $index ); ?>][desc_bn]" value="<?php echo esc_attr( $step['desc_bn'] ); ?>">
								<?php endif; ?>

								<?php if ( $show_en ) : ?>
									<div class="dnt-er-lang-col">
										<?php if ( $show_bn ) : ?>
											<span class="dnt-er-pill dnt-er-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
										<?php endif; ?>
										<div class="dnt-er-field">
											<label><?php esc_html_e( 'Step Title (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_exam_rules_steps[<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $step['title_en'] ); ?>">
										</div>
										<div class="dnt-er-field">
											<label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label>
											<textarea name="dnt_exam_rules_steps[<?php echo esc_attr( $index ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $step['desc_en'] ); ?></textarea>
										</div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_exam_rules_steps[<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $step['title_en'] ); ?>">
									<input type="hidden" name="dnt_exam_rules_steps[<?php echo esc_attr( $index ); ?>][desc_en]" value="<?php echo esc_attr( $step['desc_en'] ); ?>">
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-er-btn-add" id="dnt-er-add-step"><?php esc_html_e( '+ নতুন পরীক্ষার ধাপ যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 3. GRADING SECTION HEADING & INTRO -->
			<div class="dnt-er-box">
				<h4 class="dnt-er-box-title"><?php esc_html_e( '৩. লেটার গ্রেডিং সিস্টেম শিরোনাম ও পরিচিতি (বাংলা / English)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-er-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-er-lang-col">
							<?php if ( $show_en ) : ?>
								<span class="dnt-er-pill dnt-er-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-er-field">
								<label><?php esc_html_e( 'গ্রেডিং সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_exam_grading_heading_bn" value="<?php echo esc_attr( $data['grading_heading_bn'] ); ?>">
							</div>
							<div class="dnt-er-field">
								<label><?php esc_html_e( 'গ্রেডিং পরিচিতি (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_exam_grading_intro_bn" rows="2"><?php echo esc_textarea( $data['grading_intro_bn'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_exam_grading_heading_bn" value="<?php echo esc_attr( $data['grading_heading_bn'] ); ?>">
						<input type="hidden" name="dnt_exam_grading_intro_bn" value="<?php echo esc_attr( $data['grading_intro_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-er-lang-col">
							<?php if ( $show_bn ) : ?>
								<span class="dnt-er-pill dnt-er-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-er-field">
								<label><?php esc_html_e( 'Grading Section Heading (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_exam_grading_heading_en" value="<?php echo esc_attr( $data['grading_heading_en'] ); ?>">
							</div>
							<div class="dnt-er-field">
								<label><?php esc_html_e( 'Grading Intro (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_exam_grading_intro_en" rows="2"><?php echo esc_textarea( $data['grading_intro_en'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_exam_grading_heading_en" value="<?php echo esc_attr( $data['grading_heading_en'] ); ?>">
						<input type="hidden" name="dnt_exam_grading_intro_en" value="<?php echo esc_attr( $data['grading_intro_en'] ); ?>">
					<?php endif; ?>
				</div>
			</div>

			<!-- 4. GENERAL EXAM RULES REPEATER -->
			<div class="dnt-er-box" style="margin-bottom:0;">
				<h4 class="dnt-er-box-title"><?php esc_html_e( '৪. পরীক্ষা সংক্রান্ত সাধারণ নিয়মাবলী (Rules Repeater)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-er-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom: 14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-er-field">
							<label><?php esc_html_e( 'নিয়মাবলী সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_exam_rules_heading_bn" value="<?php echo esc_attr( $data['rules_heading_bn'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_exam_rules_heading_bn" value="<?php echo esc_attr( $data['rules_heading_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-er-field">
							<label><?php esc_html_e( 'Rules Section Heading (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_exam_rules_heading_en" value="<?php echo esc_attr( $data['rules_heading_en'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_exam_rules_heading_en" value="<?php echo esc_attr( $data['rules_heading_en'] ); ?>">
					<?php endif; ?>
				</div>

				<div id="dnt-er-rules-list">
					<?php foreach ( $data['rules'] as $index => $rule ) : ?>
						<div class="dnt-er-card dnt-er-rule-item">
							<div class="dnt-er-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-er-field">
										<label><?php esc_html_e( 'নিয়ম (বাংলা)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_exam_rules_list[<?php echo esc_attr( $index ); ?>][bn]" value="<?php echo esc_attr( $rule['bn'] ); ?>">
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_exam_rules_list[<?php echo esc_attr( $index ); ?>][bn]" value="<?php echo esc_attr( $rule['bn'] ); ?>">
								<?php endif; ?>

								<?php if ( $show_en ) : ?>
									<div class="dnt-er-field">
										<label><?php esc_html_e( 'Rule (English)', 'devnahian-school-website' ); ?></label>
										<input type="text" name="dnt_exam_rules_list[<?php echo esc_attr( $index ); ?>][en]" value="<?php echo esc_attr( $rule['en'] ); ?>">
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_exam_rules_list[<?php echo esc_attr( $index ); ?>][en]" value="<?php echo esc_attr( $rule['en'] ); ?>">
								<?php endif; ?>
							</div>
							<div style="margin-top:8px;text-align:right;">
								<button type="button" class="button dnt-er-btn-del dnt-er-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-er-btn-add" id="dnt-er-add-rule"><?php esc_html_e( '+ নতুন নিয়ম যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>
		</div>

		<script>
		jQuery(function($) {
			var langMode = <?php echo wp_json_encode( $lang_mode ); ?>;
			var showBn = (langMode !== 'en_only');
			var showEn = (langMode !== 'bn_only');
			var stepIdx = $('#dnt-er-steps-list .dnt-er-step-item').length;
			var ruleIdx = $('#dnt-er-rules-list .dnt-er-rule-item').length;

			function buildStepCols(i) {
				var html = '<div class="dnt-er-grid-2' + (!(showBn && showEn) ? ' is-single' : '') + '">';
				if (showBn) {
					html += '<div class="dnt-er-lang-col">' +
						(showEn ? '<span class="dnt-er-pill dnt-er-pill-bn">বাংলা (Primary)</span>' : '') +
						'<div class="dnt-er-field"><label>ধাপের শিরোনাম (বাংলা)</label><input type="text" name="dnt_exam_rules_steps[' + i + '][title_bn]"></div>' +
						'<div class="dnt-er-field"><label>বিবরণ (বাংলা)</label><textarea name="dnt_exam_rules_steps[' + i + '][desc_bn]" rows="2"></textarea></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="dnt_exam_rules_steps[' + i + '][title_bn]" value="">' +
						'<input type="hidden" name="dnt_exam_rules_steps[' + i + '][desc_bn]" value="">';
				}
				if (showEn) {
					html += '<div class="dnt-er-lang-col">' +
						(showBn ? '<span class="dnt-er-pill dnt-er-pill-en">English (Secondary)</span>' : '') +
						'<div class="dnt-er-field"><label>Step Title (English)</label><input type="text" name="dnt_exam_rules_steps[' + i + '][title_en]"></div>' +
						'<div class="dnt-er-field"><label>Description (English)</label><textarea name="dnt_exam_rules_steps[' + i + '][desc_en]" rows="2"></textarea></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="dnt_exam_rules_steps[' + i + '][title_en]" value="">' +
						'<input type="hidden" name="dnt_exam_rules_steps[' + i + '][desc_en]" value="">';
				}
				html += '</div>';
				return html;
			}

			function buildRuleCols(i) {
				var html = '<div class="dnt-er-grid-2' + (!(showBn && showEn) ? ' is-single' : '') + '">';
				if (showBn) {
					html += '<div class="dnt-er-field"><label>নিয়ম (বাংলা)</label><input type="text" name="dnt_exam_rules_list[' + i + '][bn]"></div>';
				} else {
					html += '<input type="hidden" name="dnt_exam_rules_list[' + i + '][bn]" value="">';
				}
				if (showEn) {
					html += '<div class="dnt-er-field"><label>Rule (English)</label><input type="text" name="dnt_exam_rules_list[' + i + '][en]"></div>';
				} else {
					html += '<input type="hidden" name="dnt_exam_rules_list[' + i + '][en]" value="">';
				}
				html += '</div>';
				return html;
			}

			$('#dnt-er-add-step').on('click', function() {
				var i = stepIdx++;
				var num = $('#dnt-er-steps-list .dnt-er-step-item').length + 1;
				$('#dnt-er-steps-list').append(
					'<div class="dnt-er-card dnt-er-step-item">' +
						'<div class="dnt-er-card-top">' +
							'<span class="dnt-er-badge">ধাপ #' + num + '</span>' +
							'<button type="button" class="button dnt-er-btn-del dnt-er-remove">মুছুন</button>' +
						'</div>' +
						buildStepCols(i) +
					'</div>'
				);
			});

			$('#dnt-er-add-rule').on('click', function() {
				var i = ruleIdx++;
				$('#dnt-er-rules-list').append(
					'<div class="dnt-er-card dnt-er-rule-item">' +
						buildRuleCols(i) +
						'<div style="margin-top:8px;text-align:right;"><button type="button" class="button dnt-er-btn-del dnt-er-remove">মুছুন</button></div>' +
					'</div>'
				);
			});

			$(document).on('click', '.dnt-er-remove', function() {
				$(this).closest('.dnt-er-card').remove();
			});
		});
		</script>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_exam_rules_metabox' ) ) {
	/**
	 * Save bilingual Template Exam Rules meta box fields only when Template Exam Rules is assigned.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_save_template_exam_rules_metabox( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST['devnahian_template_exam_rules_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_exam_rules_nonce'] ) ), 'devnahian_save_template_exam_rules_meta_action' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		if ( ! devnahian_is_exam_rules_template_assigned( $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, '_dnt_exam_eval_heading_bn', isset( $_POST['dnt_exam_eval_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_exam_eval_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_exam_eval_heading_en', isset( $_POST['dnt_exam_eval_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_exam_eval_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_exam_eval_intro_bn', isset( $_POST['dnt_exam_eval_intro_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_exam_eval_intro_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_exam_eval_intro_en', isset( $_POST['dnt_exam_eval_intro_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_exam_eval_intro_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_exam_grading_heading_bn', isset( $_POST['dnt_exam_grading_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_exam_grading_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_exam_grading_heading_en', isset( $_POST['dnt_exam_grading_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_exam_grading_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_exam_grading_intro_bn', isset( $_POST['dnt_exam_grading_intro_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_exam_grading_intro_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_exam_grading_intro_en', isset( $_POST['dnt_exam_grading_intro_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_exam_grading_intro_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_exam_rules_heading_bn', isset( $_POST['dnt_exam_rules_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_exam_rules_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_exam_rules_heading_en', isset( $_POST['dnt_exam_rules_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_exam_rules_heading_en'] ) ) : '' );

		$clean_steps = array();
		if ( isset( $_POST['dnt_exam_rules_steps'] ) && is_array( $_POST['dnt_exam_rules_steps'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_exam_rules_steps'] ) as $step ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $step ) ) {
					continue;
				}
				$title_bn = isset( $step['title_bn'] ) ? sanitize_text_field( (string) $step['title_bn'] ) : '';
				$title_en = isset( $step['title_en'] ) ? sanitize_text_field( (string) $step['title_en'] ) : '';
				$desc_bn  = isset( $step['desc_bn'] ) ? sanitize_textarea_field( (string) $step['desc_bn'] ) : '';
				$desc_en  = isset( $step['desc_en'] ) ? sanitize_textarea_field( (string) $step['desc_en'] ) : '';
				if ( '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_steps[] = array(
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'desc_bn'  => $desc_bn,
						'desc_en'  => $desc_en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_exam_rules_steps', $clean_steps );

		$clean_rules = array();
		if ( isset( $_POST['dnt_exam_rules_list'] ) && is_array( $_POST['dnt_exam_rules_list'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_exam_rules_list'] ) as $rule ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $rule ) ) {
					continue;
				}
				$bn = isset( $rule['bn'] ) ? sanitize_text_field( (string) $rule['bn'] ) : '';
				$en = isset( $rule['en'] ) ? sanitize_text_field( (string) $rule['en'] ) : '';
				if ( '' !== $bn || '' !== $en ) {
					$clean_rules[] = array(
						'bn' => $bn,
						'en' => $en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_exam_rules_list', $clean_rules );
	}
	add_action( 'save_post_page', 'devnahian_save_template_exam_rules_metabox' );
}