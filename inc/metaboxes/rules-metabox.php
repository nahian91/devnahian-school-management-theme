<?php
/**
 * Bilingual Template Rules Metaboxes (Intro, Nested Rule Blocks Repeater & Warning Block).
 * File: inc/page-rules-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_is_rules_template_assigned' ) ) {
	function devnahian_is_rules_template_assigned( $post_id ) {
		return devnahian_mb_is_template_assigned( $post_id, array( 'template-rules.php', 'rules.php' ), 'rules' );
	}
}

if ( ! function_exists( 'devnahian_get_rules_bilingual_val' ) ) {
	function devnahian_get_rules_bilingual_val( $bn_val, $en_val ) {
		return devnahian_mb_pick_bilingual( $bn_val, $en_val );
	}
}

if ( ! function_exists( 'devnahian_get_rules_fa_icons' ) ) {
	function devnahian_get_rules_fa_icons() {
		return array(
			''                            => __( '-- আইকন নির্বাচন করুন (Select Icon) --', 'devnahian-school-website' ),
			'fa-solid fa-clock'           => __( 'Punctuality & Attendance / সময়ানুবর্তিতা (Clock)', 'devnahian-school-website' ),
			'fa-solid fa-shirt'           => __( 'Dress Code & Cleanliness / পোশাক বিধি (Shirt)', 'devnahian-school-website' ),
			'fa-solid fa-chalkboard-user' => __( 'Classroom & Exam / শ্রেণীকক্ষ ও পরীক্ষা (Chalkboard User)', 'devnahian-school-website' ),
			'fa-solid fa-gavel'           => __( 'Discipline & Code / আচরণবিধি (Gavel)', 'devnahian-school-website' ),
			'fa-solid fa-shield-halved'   => __( 'Safety & Security / নিরাপত্তা (Shield)', 'devnahian-school-website' ),
			'fa-solid fa-book'            => __( 'Library & Study / পাঠাগার ও অধ্যয়ন (Book)', 'devnahian-school-website' ),
		);
	}
}

if ( ! function_exists( 'devnahian_get_template_rules_meta' ) ) {
	function devnahian_get_template_rules_meta( $post_id ) {
		$post_id = absint( $post_id );
		$empty   = array(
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
		$rule_blocks   = array();
		$blocks_saved  = get_post_meta( $post_id, '_dnt_rules_blocks', true );

		if ( is_array( $blocks_saved ) ) {
			foreach ( $blocks_saved as $blk ) {
				if ( ! is_array( $blk ) ) {
					continue;
				}
				$icon     = sanitize_text_field( (string) ( $blk['icon'] ?? '' ) );
				$icon     = in_array( $icon, $allowed_icons, true ) ? $icon : '';
				$title_bn = sanitize_text_field( (string) ( $blk['title_bn'] ?? '' ) );
				$title_en = sanitize_text_field( (string) ( $blk['title_en'] ?? '' ) );
				$points   = array();

				if ( isset( $blk['points'] ) && is_array( $blk['points'] ) ) {
					foreach ( $blk['points'] as $pt ) {
						if ( ! is_array( $pt ) ) {
							continue;
						}
						$pt_bn = sanitize_textarea_field( (string) ( $pt['bn'] ?? '' ) );
						$pt_en = sanitize_textarea_field( (string) ( $pt['en'] ?? '' ) );
						if ( '' !== $pt_bn || '' !== $pt_en ) {
							$points[] = array( 'bn' => $pt_bn, 'en' => $pt_en );
						}
					}
				}

				if ( '' !== $icon || '' !== $title_bn || '' !== $title_en || ! empty( $points ) ) {
					$rule_blocks[] = compact( 'icon', 'title_bn', 'title_en', 'points' );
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

add_action(
	'add_meta_boxes_page',
	static function () {
		if ( devnahian_is_rules_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			add_meta_box(
				'devnahian_template_rules_metabox',
				__( 'নিয়ম ও বিধিমালা সেটিংস — Template Rules (বাংলা / English)', 'devnahian-school-website' ),
				'devnahian_render_template_rules_metabox',
				'page',
				'normal',
				'high'
			);
		}
	}
);

add_action(
	'admin_enqueue_scripts',
	static function ( $hook_suffix ) {
		if ( in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) && devnahian_is_rules_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			devnahian_mb_enqueue_shared_assets( false, true );
		}
	}
);

function devnahian_render_template_rules_metabox( $post ) {
	wp_nonce_field( 'devnahian_save_template_rules_meta_action', 'devnahian_template_rules_nonce' );
	$lang_mode = devnahian_mb_get_lang_mode();
	$show_bn   = ( 'en_only' !== $lang_mode );
	$show_en   = ( 'bn_only' !== $lang_mode );
	$grid_cls  = ( $show_bn && $show_en ) ? 'dnt-mb-grid-2' : 'dnt-mb-grid-2 is-single';
	$data      = devnahian_get_template_rules_meta( $post->ID );
	$icons     = devnahian_get_rules_fa_icons();
	?>
	<div class="dnt-mb-wrap">
		<div class="dnt-mb-box">
			<h4 class="dnt-mb-box-title"><?php esc_html_e( '১. সাধারণ আচরণবিধি ও ভূমিকা (বাংলা / English)', 'devnahian-school-website' ); ?></h4>
			<div class="<?php echo esc_attr( $grid_cls ); ?>">
				<?php if ( $show_bn ) : ?>
					<div class="dnt-mb-lang-col">
						<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'ভূমিকা শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_rules_intro_heading_bn" value="<?php echo esc_attr( $data['intro_heading_bn'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'ভূমিকা বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_rules_intro_text_bn" rows="3"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea></div>
					</div>
				<?php endif; ?>
				<?php if ( $show_en ) : ?>
					<div class="dnt-mb-lang-col">
						<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Intro Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_rules_intro_heading_en" value="<?php echo esc_attr( $data['intro_heading_en'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_rules_intro_text_en" rows="3"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea></div>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="dnt-mb-box">
			<h4 class="dnt-mb-box-title"><?php esc_html_e( '২. নিয়মাবলী ব্লক ও পয়েন্টসমূহ (Nested Repeater + Icon)', 'devnahian-school-website' ); ?></h4>
			<div id="dnt-rl-blocks-list">
				<?php foreach ( $data['rule_blocks'] as $b_idx => $blk ) : ?>
					<div class="dnt-mb-card" data-block-index="<?php echo esc_attr( $b_idx ); ?>">
						<div class="dnt-mb-card-top">
							<span class="dnt-mb-badge"><?php echo esc_html( sprintf( __( 'নিয়ম সেকশন #%d', 'devnahian-school-website' ), $b_idx + 1 ) ); ?></span>
							<div class="dnt-mb-icon-picker">
								<span class="dnt-mb-icon-preview"><i class="<?php echo esc_attr( '' !== $blk['icon'] ? $blk['icon'] : 'fa-solid fa-clock' ); ?>"></i></span>
								<div class="dnt-mb-field dnt-mb-flex-1"><select name="dnt_rules_blocks[<?php echo esc_attr( $b_idx ); ?>][icon]" class="dnt-mb-icon-select" data-default-icon="fa-solid fa-clock"><?php echo devnahian_mb_render_icon_options( $icons, $blk['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select></div>
							</div>
							<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'সেকশন মুছুন', 'devnahian-school-website' ); ?></button>
						</div>

						<div class="<?php echo esc_attr( $grid_cls ); ?>">
							<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_rules_blocks[<?php echo esc_attr( $b_idx ); ?>][title_bn]" value="<?php echo esc_attr( $blk['title_bn'] ); ?>"></div><?php endif; ?>
							<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Section Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_rules_blocks[<?php echo esc_attr( $b_idx ); ?>][title_en]" value="<?php echo esc_attr( $blk['title_en'] ); ?>"></div><?php endif; ?>
						</div>

						<div class="dnt-mb-nested-wrap">
							<div class="dnt-mb-nested-list">
								<?php foreach ( (array) ( $blk['points'] ?? array() ) as $p_idx => $pt ) : ?>
									<div class="dnt-mb-nested-row">
										<div class="<?php echo esc_attr( $grid_cls ); ?>">
											<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'নিয়ম পয়েন্ট (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_rules_blocks[<?php echo esc_attr( $b_idx ); ?>][points][<?php echo esc_attr( $p_idx ); ?>][bn]" rows="2"><?php echo esc_textarea( $pt['bn'] ); ?></textarea></div><?php endif; ?>
											<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Rule Point (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_rules_blocks[<?php echo esc_attr( $b_idx ); ?>][points][<?php echo esc_attr( $p_idx ); ?>][en]" rows="2"><?php echo esc_textarea( $pt['en'] ); ?></textarea></div><?php endif; ?>
										</div>
										<div class="dnt-mb-right"><button type="button" class="button button-small dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'পয়েন্ট মুছুন', 'devnahian-school-website' ); ?></button></div>
									</div>
								<?php endforeach; ?>
							</div>
							<button type="button" class="button button-secondary dnt-mb-add-nested" data-tpl="#dnt-rl-point-tpl"><?php esc_html_e( '+ নতুন নিয়ম পয়েন্ট যুক্ত করুন', 'devnahian-school-website' ); ?></button>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-rl-blocks-list" data-tpl="#dnt-rl-block-tpl"><?php esc_html_e( '+ নতুন নিয়ম সেকশন যুক্ত করুন', 'devnahian-school-website' ); ?></button>
		</div>

		<div class="dnt-mb-box">
			<h4 class="dnt-mb-box-title"><?php esc_html_e( '৩. বিশেষ সতর্কতা ও নিষেধাজ্ঞা ব্লক (Warning Block)', 'devnahian-school-website' ); ?></h4>
			<div class="<?php echo esc_attr( $grid_cls ); ?>">
				<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'সতর্কতা শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_rules_warning_title_bn" value="<?php echo esc_attr( $data['warning_title_bn'] ); ?>"></div><div class="dnt-mb-field"><label><?php esc_html_e( 'সতর্কতা বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_rules_warning_text_bn" rows="3"><?php echo esc_textarea( $data['warning_text_bn'] ); ?></textarea></div><?php endif; ?>
				<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Warning Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_rules_warning_title_en" value="<?php echo esc_attr( $data['warning_title_en'] ); ?>"></div><div class="dnt-mb-field"><label><?php esc_html_e( 'Warning Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_rules_warning_text_en" rows="3"><?php echo esc_textarea( $data['warning_text_en'] ); ?></textarea></div><?php endif; ?>
			</div>
		</div>

		<script type="text/template" id="dnt-rl-point-tpl">
			<div class="dnt-mb-nested-row">
				<div class="<?php echo esc_attr( $grid_cls ); ?>">
					<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label>নিয়ম পয়েন্ট (বাংলা)</label><textarea name="dnt_rules_blocks[__B_INDEX__][points][__P_INDEX__][bn]" rows="2"></textarea></div><?php endif; ?>
					<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label>Rule Point (English)</label><textarea name="dnt_rules_blocks[__B_INDEX__][points][__P_INDEX__][en]" rows="2"></textarea></div><?php endif; ?>
				</div>
				<div class="dnt-mb-right"><button type="button" class="button button-small dnt-mb-btn-del dnt-mb-remove-btn">পয়েন্ট মুছুন</button></div>
			</div>
		</script>

		<script type="text/template" id="dnt-rl-block-tpl">
			<div class="dnt-mb-card" data-block-index="__INDEX__">
				<div class="dnt-mb-card-top">
					<span class="dnt-mb-badge">নিয়ম সেকশন #__NUM__</span>
					<div class="dnt-mb-icon-picker">
						<span class="dnt-mb-icon-preview"><i class="fa-solid fa-clock"></i></span>
						<div class="dnt-mb-field dnt-mb-flex-1"><select name="dnt_rules_blocks[__INDEX__][icon]" class="dnt-mb-icon-select" data-default-icon="fa-solid fa-clock"><?php echo devnahian_mb_render_icon_options( $icons ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select></div>
					</div>
					<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">সেকশন মুছুন</button>
				</div>
				<div class="<?php echo esc_attr( $grid_cls ); ?>">
					<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label>সেকশন শিরোনাম (বাংলা)</label><input type="text" name="dnt_rules_blocks[__INDEX__][title_bn]"></div><?php endif; ?>
					<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label>Section Title (English)</label><input type="text" name="dnt_rules_blocks[__INDEX__][title_en]"></div><?php endif; ?>
				</div>
				<div class="dnt-mb-nested-wrap">
					<div class="dnt-mb-nested-list"></div>
					<button type="button" class="button button-secondary dnt-mb-add-nested" data-tpl="#dnt-rl-point-tpl">+ নতুন নিয়ম পয়েন্ট যুক্ত করুন</button>
				</div>
			</div>
		</script>
	</div>
	<?php
}

add_action(
	'save_post_page',
	static function ( $post_id ) {
		if ( ! devnahian_mb_can_save_page( $post_id, 'devnahian_template_rules_nonce', 'devnahian_save_template_rules_meta_action' ) ) {
			return;
		}
		if ( ! devnahian_is_rules_template_assigned( $post_id ) ) {
			return;
		}

		$single_map = array(
			'_dnt_rules_intro_heading_bn' => array( 'dnt_rules_intro_heading_bn', 'text' ),
			'_dnt_rules_intro_heading_en' => array( 'dnt_rules_intro_heading_en', 'text' ),
			'_dnt_rules_intro_text_bn'    => array( 'dnt_rules_intro_text_bn', 'textarea' ),
			'_dnt_rules_intro_text_en'    => array( 'dnt_rules_intro_text_en', 'textarea' ),
			'_dnt_rules_warning_title_bn' => array( 'dnt_rules_warning_title_bn', 'text' ),
			'_dnt_rules_warning_title_en' => array( 'dnt_rules_warning_title_en', 'text' ),
			'_dnt_rules_warning_text_bn'  => array( 'dnt_rules_warning_text_bn', 'textarea' ),
			'_dnt_rules_warning_text_en'  => array( 'dnt_rules_warning_text_en', 'textarea' ),
		);
		foreach ( $single_map as $meta_key => $cfg ) {
			$raw = isset( $_POST[ $cfg[0] ] ) ? wp_unslash( $_POST[ $cfg[0] ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$val = ( 'textarea' === $cfg[1] ) ? sanitize_textarea_field( (string) $raw ) : sanitize_text_field( (string) $raw );
			update_post_meta( $post_id, $meta_key, $val );
		}

		$allowed_icons = array_keys( devnahian_get_rules_fa_icons() );
		$clean_blocks  = array();
		if ( isset( $_POST['dnt_rules_blocks'] ) && is_array( $_POST['dnt_rules_blocks'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			foreach ( wp_unslash( $_POST['dnt_rules_blocks'] ) as $blk ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $blk ) ) {
					continue;
				}
				$icon         = sanitize_text_field( (string) ( $blk['icon'] ?? '' ) );
				$icon         = in_array( $icon, $allowed_icons, true ) ? $icon : '';
				$title_bn     = sanitize_text_field( (string) ( $blk['title_bn'] ?? '' ) );
				$title_en     = sanitize_text_field( (string) ( $blk['title_en'] ?? '' ) );
				$clean_points = array();
				if ( isset( $blk['points'] ) && is_array( $blk['points'] ) ) {
					foreach ( $blk['points'] as $pt ) {
						if ( ! is_array( $pt ) ) {
							continue;
						}
						$pt_bn = sanitize_textarea_field( (string) ( $pt['bn'] ?? '' ) );
						$pt_en = sanitize_textarea_field( (string) ( $pt['en'] ?? '' ) );
						if ( '' !== $pt_bn || '' !== $pt_en ) {
							$clean_points[] = array( 'bn' => $pt_bn, 'en' => $pt_en );
						}
					}
				}
				if ( '' !== $icon || '' !== $title_bn || '' !== $title_en || ! empty( $clean_points ) ) {
					$clean_blocks[] = array( 'icon' => $icon, 'title_bn' => $title_bn, 'title_en' => $title_en, 'points' => $clean_points );
				}
			}
		}
		update_post_meta( $post_id, '_dnt_rules_blocks', $clean_blocks );
	}
);