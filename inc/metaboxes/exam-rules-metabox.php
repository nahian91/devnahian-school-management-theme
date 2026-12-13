<?php
/**
 * Bilingual Template Exam Rules Metaboxes (Evaluation Intro, Exam Steps Repeater, Grading Table & Rules Repeater).
 * File: inc/page-exam-rules-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_is_exam_rules_template_assigned' ) ) {
	/**
	 * Check if Template Exam Rules is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_exam_rules_template_assigned( $post_id ) {
		return devnahian_mb_is_template_assigned(
			$post_id,
			array( 'template-exam-rules.php', 'exam-rules.php' ),
			'exam-rules'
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
		return devnahian_mb_pick_bilingual( $bn_val, $en_val );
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
			'eval_heading_bn'    => '',
			'eval_heading_en'    => '',
			'eval_intro_bn'      => '',
			'eval_intro_en'      => '',
			'steps'              => array(),
			'grading_heading_bn' => '',
			'grading_heading_en' => '',
			'grading_intro_bn'   => '',
			'grading_intro_en'   => '',
			'rules_heading_bn'   => '',
			'rules_heading_en'   => '',
			'rules'              => array(),
		);

		if ( ! $post_id ) {
			return $empty;
		}

		$steps        = array();
		$steps_saved  = get_post_meta( $post_id, '_dnt_exam_rules_steps', true );
		if ( is_array( $steps_saved ) ) {
			foreach ( $steps_saved as $step ) {
				if ( ! is_array( $step ) ) {
					continue;
				}
				$title_bn = sanitize_text_field( (string) ( $step['title_bn'] ?? '' ) );
				$title_en = sanitize_text_field( (string) ( $step['title_en'] ?? '' ) );
				$desc_bn  = sanitize_textarea_field( (string) ( $step['desc_bn'] ?? '' ) );
				$desc_en  = sanitize_textarea_field( (string) ( $step['desc_en'] ?? '' ) );
				if ( '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$steps[] = compact( 'title_bn', 'title_en', 'desc_bn', 'desc_en' );
				}
			}
		}

		$rules       = array();
		$rules_saved = get_post_meta( $post_id, '_dnt_exam_rules_list', true );
		if ( is_array( $rules_saved ) ) {
			foreach ( $rules_saved as $rule ) {
				if ( ! is_array( $rule ) ) {
					continue;
				}
				$bn = sanitize_text_field( (string) ( $rule['bn'] ?? '' ) );
				$en = sanitize_text_field( (string) ( $rule['en'] ?? '' ) );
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

add_action(
	'add_meta_boxes_page',
	static function () {
		if ( ! devnahian_is_exam_rules_template_assigned( devnahian_mb_get_current_page_id() ) ) {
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
);

add_action(
	'admin_enqueue_scripts',
	static function ( $hook_suffix ) {
		if ( in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) && devnahian_is_exam_rules_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			devnahian_mb_enqueue_shared_assets( false, false );
		}
	}
);

if ( ! function_exists( 'devnahian_render_template_exam_rules_metabox' ) ) {
	/**
	 * Render bilingual Template Exam Rules meta box fields and repeaters.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_exam_rules_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_exam_rules_meta_action', 'devnahian_template_exam_rules_nonce' );
		$lang_mode = devnahian_mb_get_lang_mode();
		$show_bn   = ( 'en_only' !== $lang_mode );
		$show_en   = ( 'bn_only' !== $lang_mode );
		$grid_cls  = ( $show_bn && $show_en ) ? 'dnt-mb-grid-2' : 'dnt-mb-grid-2 is-single';
		$data      = devnahian_get_template_exam_rules_meta( $post->ID );
		?>
		<div class="dnt-mb-wrap">
			<div class="dnt-mb-note">
				<?php esc_html_e( 'নোট: ব্যানার ও ব্রেডক্রাম্ব Appearance → School Settings → পেইজেস থেকে সেট করা থাকলে স্বয়ংক্রিয়ভাবে লোড হবে; খালি থাকলে ডিফল্ট ব্যানার ব্যবহৃত হবে। ডান পাশে Sidebar দেখাবে।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. EVALUATION STRUCTURE INTRO -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '১. মূল্যায়ন কাঠামো পরিচিতি (বাংলা / English)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'মূল্যায়ন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_exam_eval_heading_bn" value="<?php echo esc_attr( $data['eval_heading_bn'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'পরিচিতি বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_exam_eval_intro_bn" rows="3"><?php echo esc_textarea( $data['eval_intro_bn'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
					<?php if ( $show_en ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Evaluation Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_exam_eval_heading_en" value="<?php echo esc_attr( $data['eval_heading_en'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_exam_eval_intro_en" rows="3"><?php echo esc_textarea( $data['eval_intro_en'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<!-- 2. EXAM STEPS REPEATER -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '২. পরীক্ষার ধাপসমূহ (Exam Steps Repeater)', 'devnahian-school-website' ); ?></h4>
				<div id="dnt-er-steps-list">
					<?php foreach ( $data['steps'] as $index => $step ) : ?>
						<div class="dnt-mb-card">
							<div class="dnt-mb-card-top">
								<span class="dnt-mb-badge"><?php echo esc_html( sprintf( __( 'ধাপ #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
								<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>
							<div class="<?php echo esc_attr( $grid_cls ); ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-mb-lang-col">
										<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'ধাপের শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_exam_rules_steps[<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $step['title_bn'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_exam_rules_steps[<?php echo esc_attr( $index ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $step['desc_bn'] ); ?></textarea></div>
									</div>
								<?php endif; ?>
								<?php if ( $show_en ) : ?>
									<div class="dnt-mb-lang-col">
										<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'Step Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_exam_rules_steps[<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $step['title_en'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_exam_rules_steps[<?php echo esc_attr( $index ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $step['desc_en'] ); ?></textarea></div>
									</div>
								<?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-er-steps-list" data-tpl="#dnt-er-step-tpl"><?php esc_html_e( '+ নতুন পরীক্ষার ধাপ যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 3. GRADING SECTION HEADING & INTRO -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '৩. লেটার গ্রেডিং সিস্টেম শিরোনাম ও পরিচিতি (বাংলা / English)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'গ্রেডিং সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_exam_grading_heading_bn" value="<?php echo esc_attr( $data['grading_heading_bn'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'গ্রেডিং পরিচিতি (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_exam_grading_intro_bn" rows="2"><?php echo esc_textarea( $data['grading_intro_bn'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
					<?php if ( $show_en ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Grading Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_exam_grading_heading_en" value="<?php echo esc_attr( $data['grading_heading_en'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Grading Intro (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_exam_grading_intro_en" rows="2"><?php echo esc_textarea( $data['grading_intro_en'] ); ?></textarea></div>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<!-- 4. GENERAL EXAM RULES REPEATER -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '৪. পরীক্ষা সংক্রান্ত সাধারণ নিয়মাবলী (Rules Repeater)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mb-md">
					<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'নিয়মাবলী সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_exam_rules_heading_bn" value="<?php echo esc_attr( $data['rules_heading_bn'] ); ?>"></div><?php endif; ?>
					<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Rules Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_exam_rules_heading_en" value="<?php echo esc_attr( $data['rules_heading_en'] ); ?>"></div><?php endif; ?>
				</div>

				<div id="dnt-er-rules-list">
					<?php foreach ( $data['rules'] as $index => $rule ) : ?>
						<div class="dnt-mb-card">
							<div class="<?php echo esc_attr( $grid_cls ); ?>">
								<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'নিয়ম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_exam_rules_list[<?php echo esc_attr( $index ); ?>][bn]" value="<?php echo esc_attr( $rule['bn'] ); ?>"></div><?php endif; ?>
								<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Rule (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_exam_rules_list[<?php echo esc_attr( $index ); ?>][en]" value="<?php echo esc_attr( $rule['en'] ); ?>"></div><?php endif; ?>
							</div>
							<div class="dnt-mb-right"><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button></div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-er-rules-list" data-tpl="#dnt-er-rule-tpl"><?php esc_html_e( '+ নতুন নিয়ম যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<script type="text/template" id="dnt-er-step-tpl">
				<div class="dnt-mb-card">
					<div class="dnt-mb-card-top"><span class="dnt-mb-badge">ধাপ #__NUM__</span><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছুন</button></div>
					<div class="<?php echo esc_attr( $grid_cls ); ?>">
						<?php if ( $show_bn ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>ধাপের শিরোনাম (বাংলা)</label><input type="text" name="dnt_exam_rules_steps[__INDEX__][title_bn]"></div><div class="dnt-mb-field"><label>বিবরণ (বাংলা)</label><textarea name="dnt_exam_rules_steps[__INDEX__][desc_bn]" rows="2"></textarea></div></div><?php endif; ?>
						<?php if ( $show_en ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>Step Title (English)</label><input type="text" name="dnt_exam_rules_steps[__INDEX__][title_en]"></div><div class="dnt-mb-field"><label>Description (English)</label><textarea name="dnt_exam_rules_steps[__INDEX__][desc_en]" rows="2"></textarea></div></div><?php endif; ?>
					</div>
				</div>
			</script>

			<script type="text/template" id="dnt-er-rule-tpl">
				<div class="dnt-mb-card">
					<div class="<?php echo esc_attr( $grid_cls ); ?>">
						<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label>নিয়ম (বাংলা)</label><input type="text" name="dnt_exam_rules_list[__INDEX__][bn]"></div><?php endif; ?>
						<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label>Rule (English)</label><input type="text" name="dnt_exam_rules_list[__INDEX__][en]"></div><?php endif; ?>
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
		if ( ! devnahian_mb_can_save_page( $post_id, 'devnahian_template_exam_rules_nonce', 'devnahian_save_template_exam_rules_meta_action' ) ) {
			return;
		}
		if ( ! devnahian_is_exam_rules_template_assigned( $post_id ) ) {
			return;
		}

		$single_map = array(
			'_dnt_exam_eval_heading_bn'    => array( 'dnt_exam_eval_heading_bn', 'text' ),
			'_dnt_exam_eval_heading_en'    => array( 'dnt_exam_eval_heading_en', 'text' ),
			'_dnt_exam_eval_intro_bn'      => array( 'dnt_exam_eval_intro_bn', 'textarea' ),
			'_dnt_exam_eval_intro_en'      => array( 'dnt_exam_eval_intro_en', 'textarea' ),
			'_dnt_exam_grading_heading_bn' => array( 'dnt_exam_grading_heading_bn', 'text' ),
			'_dnt_exam_grading_heading_en' => array( 'dnt_exam_grading_heading_en', 'text' ),
			'_dnt_exam_grading_intro_bn'   => array( 'dnt_exam_grading_intro_bn', 'textarea' ),
			'_dnt_exam_grading_intro_en'   => array( 'dnt_exam_grading_intro_en', 'textarea' ),
			'_dnt_exam_rules_heading_bn'   => array( 'dnt_exam_rules_heading_bn', 'text' ),
			'_dnt_exam_rules_heading_en'   => array( 'dnt_exam_rules_heading_en', 'text' ),
		);

		foreach ( $single_map as $meta_key => $cfg ) {
			$raw = isset( $_POST[ $cfg[0] ] ) ? wp_unslash( $_POST[ $cfg[0] ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$val = ( 'textarea' === $cfg[1] ) ? sanitize_textarea_field( (string) $raw ) : sanitize_text_field( (string) $raw );
			update_post_meta( $post_id, $meta_key, $val );
		}

		$clean_steps = array();
		if ( isset( $_POST['dnt_exam_rules_steps'] ) && is_array( $_POST['dnt_exam_rules_steps'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			foreach ( wp_unslash( $_POST['dnt_exam_rules_steps'] ) as $step ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $step ) ) {
					continue;
				}
				$title_bn = sanitize_text_field( (string) ( $step['title_bn'] ?? '' ) );
				$title_en = sanitize_text_field( (string) ( $step['title_en'] ?? '' ) );
				$desc_bn  = sanitize_textarea_field( (string) ( $step['desc_bn'] ?? '' ) );
				$desc_en  = sanitize_textarea_field( (string) ( $step['desc_en'] ?? '' ) );
				if ( '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_steps[] = compact( 'title_bn', 'title_en', 'desc_bn', 'desc_en' );
				}
			}
		}
		update_post_meta( $post_id, '_dnt_exam_rules_steps', $clean_steps );

		$raw_rules = isset( $_POST['dnt_exam_rules_list'] ) ? wp_unslash( $_POST['dnt_exam_rules_list'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		update_post_meta( $post_id, '_dnt_exam_rules_list', devnahian_admission_sanitize_bullet_list( $raw_rules ) );
	}
);