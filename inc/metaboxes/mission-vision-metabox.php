<?php
/**
 * Bilingual Template Mission & Vision Metaboxes (Mission Items Repeater & Vision Rows Repeater).
 * File: inc/page-mission-vision-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_is_mv_template_assigned' ) ) {
	/**
	 * Check if Mission & Vision template is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_mv_template_assigned( $post_id ) {
		return devnahian_mb_is_template_assigned(
			$post_id,
			array(
				'template-mission-vision.php',
				'mission-vision.php',
				'mission-vission.php',
				'template-mission-vission.php',
			),
			'mission'
		);
	}
}

if ( ! function_exists( 'devnahian_get_mv_bilingual_val' ) ) {
	/**
	 * Pick value based on current active language (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_mv_bilingual_val( $bn_val, $en_val ) {
		return devnahian_mb_pick_bilingual( $bn_val, $en_val );
	}
}

if ( ! function_exists( 'devnahian_mv_sanitize_mission_items' ) ) {
	/**
	 * Sanitize mission items repeater array.
	 *
	 * @param mixed $raw Raw mission items.
	 * @return array<int, array{bn: string, en: string}>
	 */
	function devnahian_mv_sanitize_mission_items( $raw ) {
		$clean = array();
		if ( ! is_array( $raw ) ) {
			return $clean;
		}
		foreach ( $raw as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$bn = sanitize_textarea_field( (string) ( $item['bn'] ?? '' ) );
			$en = sanitize_textarea_field( (string) ( $item['en'] ?? '' ) );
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

if ( ! function_exists( 'devnahian_mv_sanitize_vision_items' ) ) {
	/**
	 * Sanitize vision items repeater array.
	 *
	 * @param mixed $raw Raw vision items.
	 * @return array<int, array<string, string>>
	 */
	function devnahian_mv_sanitize_vision_items( $raw ) {
		$clean = array();
		if ( ! is_array( $raw ) ) {
			return $clean;
		}
		foreach ( $raw as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$title_bn = sanitize_text_field( (string) ( $item['title_bn'] ?? '' ) );
			$title_en = sanitize_text_field( (string) ( $item['title_en'] ?? '' ) );
			$desc_bn  = sanitize_textarea_field( (string) ( $item['desc_bn'] ?? '' ) );
			$desc_en  = sanitize_textarea_field( (string) ( $item['desc_en'] ?? '' ) );
			if ( '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
				$clean[] = compact( 'title_bn', 'title_en', 'desc_bn', 'desc_en' );
			}
		}
		return $clean;
	}
}

if ( ! function_exists( 'devnahian_get_template_mv_meta' ) ) {
	/**
	 * Retrieve saved bilingual Template Mission & Vision meta values.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_mv_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'section_heading_bn' => '',
			'section_heading_en' => '',
			'mission_title_bn'   => '',
			'mission_title_en'   => '',
			'mission_motto_bn'   => '',
			'mission_motto_en'   => '',
			'mission_items'      => array(),
			'vision_title_bn'    => '',
			'vision_title_en'    => '',
			'vision_items'       => array(),
		);

		if ( ! $post_id ) {
			return $empty;
		}

		return array(
			'section_heading_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_mv_section_heading_bn', true ) ),
			'section_heading_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_mv_section_heading_en', true ) ),
			'mission_title_bn'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_mv_mission_title_bn', true ) ),
			'mission_title_en'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_mv_mission_title_en', true ) ),
			'mission_motto_bn'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_mv_mission_motto_bn', true ) ),
			'mission_motto_en'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_mv_mission_motto_en', true ) ),
			'mission_items'      => devnahian_mv_sanitize_mission_items( get_post_meta( $post_id, '_dnt_mv_mission_items', true ) ),
			'vision_title_bn'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_mv_vision_title_bn', true ) ),
			'vision_title_en'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_mv_vision_title_en', true ) ),
			'vision_items'       => devnahian_mv_sanitize_vision_items( get_post_meta( $post_id, '_dnt_mv_vision_items', true ) ),
		);
	}
}

add_action(
	'add_meta_boxes_page',
	static function () {
		if ( devnahian_is_mv_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			add_meta_box(
				'devnahian_template_mv_metabox',
				__( 'লক্ষ্য ও উদ্দেশ্য সেটিংস — Mission & Vision (বাংলা / English)', 'devnahian-school-website' ),
				'devnahian_render_template_mv_metabox',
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
		if ( in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) && devnahian_is_mv_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			devnahian_mb_enqueue_shared_assets( false, false );
		}
	}
);

if ( ! function_exists( 'devnahian_render_template_mv_metabox' ) ) {
	/**
	 * Render bilingual Mission & Vision meta box fields and row repeaters.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_mv_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_mv_meta_action', 'devnahian_template_mv_nonce' );
		$lang_mode = devnahian_mb_get_lang_mode();
		$show_bn   = ( 'en_only' !== $lang_mode );
		$show_en   = ( 'bn_only' !== $lang_mode );
		$grid_cls  = ( $show_bn && $show_en ) ? 'dnt-mb-grid-2' : 'dnt-mb-grid-2 is-single';
		$data      = devnahian_get_template_mv_meta( $post->ID );
		?>
		<div class="dnt-mb-wrap">
			<div class="dnt-mb-note">
				<?php esc_html_e( 'নোট: মিশন ও ভিশনের প্রতিটি আইটেম রো (Row) আকারে প্রদর্শিত হবে। কোনো ডিফল্ট বা ডেমো কন্টেন্ট যুক্ত নেই—শুধুমাত্র এখানে সেভ করা তথ্য পেজে দেখাবে।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. SECTION HEADING & MISSION -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '১. মূল শিরোনাম ও মিশন (Section Heading & Mission)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mb-md">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'মূল সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_section_heading_bn" value="<?php echo esc_attr( $data['section_heading_bn'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'মিশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_mission_title_bn" value="<?php echo esc_attr( $data['mission_title_bn'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'মিশন মূলমন্ত্র / Motto (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_mission_motto_bn" value="<?php echo esc_attr( $data['mission_motto_bn'] ); ?>"></div>
						</div>
					<?php endif; ?>
					<?php if ( $show_en ) : ?>
						<div class="dnt-mb-lang-col">
							<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Main Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_section_heading_en" value="<?php echo esc_attr( $data['section_heading_en'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Mission Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_mission_title_en" value="<?php echo esc_attr( $data['mission_title_en'] ); ?>"></div>
							<div class="dnt-mb-field"><label><?php esc_html_e( 'Mission Motto (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_mission_motto_en" value="<?php echo esc_attr( $data['mission_motto_en'] ); ?>"></div>
						</div>
					<?php endif; ?>
				</div>

				<div id="dnt-mv-mission-list">
					<?php foreach ( $data['mission_items'] as $idx => $m_item ) : ?>
						<div class="dnt-mb-card">
							<span class="dnt-mb-badge"><?php echo esc_html( sprintf( __( 'মিশন রো #%d', 'devnahian-school-website' ), $idx + 1 ) ); ?></span>
							<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mt-sm">
								<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'মিশন বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_mv_mission_items[<?php echo esc_attr( $idx ); ?>][bn]" rows="2"><?php echo esc_textarea( $m_item['bn'] ); ?></textarea></div><?php endif; ?>
								<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Mission Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_mv_mission_items[<?php echo esc_attr( $idx ); ?>][en]" rows="2"><?php echo esc_textarea( $m_item['en'] ); ?></textarea></div><?php endif; ?>
							</div>
							<div class="dnt-mb-right"><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button></div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-mv-mission-list" data-tpl="#dnt-mv-mission-tpl"><?php esc_html_e( '+ মিশন রো যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 2. VISION ROWS REPEATER -->
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '২. ভিশন রোসমূহ (Vision Rows Repeater)', 'devnahian-school-website' ); ?></h4>
				<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mb-md">
					<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'ভিশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_vision_title_bn" value="<?php echo esc_attr( $data['vision_title_bn'] ); ?>"></div><?php endif; ?>
					<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Vision Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_vision_title_en" value="<?php echo esc_attr( $data['vision_title_en'] ); ?>"></div><?php endif; ?>
				</div>

				<div id="dnt-mv-vision-list">
					<?php foreach ( $data['vision_items'] as $v_idx => $v_item ) : ?>
						<div class="dnt-mb-card">
							<span class="dnt-mb-badge"><?php echo esc_html( sprintf( __( 'ভিশন রো #%d', 'devnahian-school-website' ), $v_idx + 1 ) ); ?></span>
							<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mt-sm">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-mb-lang-col">
										<div class="dnt-mb-field"><label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_vision_items[<?php echo esc_attr( $v_idx ); ?>][title_bn]" value="<?php echo esc_attr( $v_item['title_bn'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_mv_vision_items[<?php echo esc_attr( $v_idx ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $v_item['desc_bn'] ); ?></textarea></div>
									</div>
								<?php endif; ?>
								<?php if ( $show_en ) : ?>
									<div class="dnt-mb-lang-col">
										<div class="dnt-mb-field"><label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_vision_items[<?php echo esc_attr( $v_idx ); ?>][title_en]" value="<?php echo esc_attr( $v_item['title_en'] ); ?>"></div>
										<div class="dnt-mb-field"><label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_mv_vision_items[<?php echo esc_attr( $v_idx ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $v_item['desc_en'] ); ?></textarea></div>
									</div>
								<?php endif; ?>
							</div>
							<div class="dnt-mb-right"><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button></div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-mv-vision-list" data-tpl="#dnt-mv-vision-tpl"><?php esc_html_e( '+ ভিশন রো যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<script type="text/template" id="dnt-mv-mission-tpl">
				<div class="dnt-mb-card">
					<span class="dnt-mb-badge">মিশন রো #__NUM__</span>
					<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mt-sm">
						<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label>মিশন বিবরণ (বাংলা)</label><textarea name="dnt_mv_mission_items[__INDEX__][bn]" rows="2"></textarea></div><?php endif; ?>
						<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label>Mission Description (English)</label><textarea name="dnt_mv_mission_items[__INDEX__][en]" rows="2"></textarea></div><?php endif; ?>
					</div>
					<div class="dnt-mb-right"><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছুন</button></div>
				</div>
			</script>

			<script type="text/template" id="dnt-mv-vision-tpl">
				<div class="dnt-mb-card">
					<span class="dnt-mb-badge">ভিশন রো #__NUM__</span>
					<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mt-sm">
						<?php if ( $show_bn ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>শিরোনাম (বাংলা)</label><input type="text" name="dnt_mv_vision_items[__INDEX__][title_bn]"></div><div class="dnt-mb-field"><label>বিবরণ (বাংলা)</label><textarea name="dnt_mv_vision_items[__INDEX__][desc_bn]" rows="2"></textarea></div></div><?php endif; ?>
						<?php if ( $show_en ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>Title (English)</label><input type="text" name="dnt_mv_vision_items[__INDEX__][title_en]"></div><div class="dnt-mb-field"><label>Description (English)</label><textarea name="dnt_mv_vision_items[__INDEX__][desc_en]" rows="2"></textarea></div></div><?php endif; ?>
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
		if ( ! devnahian_mb_can_save_page( $post_id, 'devnahian_template_mv_nonce', 'devnahian_save_template_mv_meta_action' ) ) {
			return;
		}
		if ( ! devnahian_is_mv_template_assigned( $post_id ) ) {
			return;
		}

		$text_map = array(
			'_dnt_mv_section_heading_bn' => 'dnt_mv_section_heading_bn',
			'_dnt_mv_section_heading_en' => 'dnt_mv_section_heading_en',
			'_dnt_mv_mission_title_bn'   => 'dnt_mv_mission_title_bn',
			'_dnt_mv_mission_title_en'   => 'dnt_mv_mission_title_en',
			'_dnt_mv_mission_motto_bn'   => 'dnt_mv_mission_motto_bn',
			'_dnt_mv_mission_motto_en'   => 'dnt_mv_mission_motto_en',
			'_dnt_mv_vision_title_bn'    => 'dnt_mv_vision_title_bn',
			'_dnt_mv_vision_title_en'    => 'dnt_mv_vision_title_en',
		);

		foreach ( $text_map as $meta_key => $post_key ) {
			$raw = isset( $_POST[ $post_key ] ) ? wp_unslash( $_POST[ $post_key ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
			update_post_meta( $post_id, $meta_key, sanitize_text_field( (string) $raw ) );
		}

		$raw_mission = isset( $_POST['dnt_mv_mission_items'] ) ? wp_unslash( $_POST['dnt_mv_mission_items'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$raw_vision  = isset( $_POST['dnt_mv_vision_items'] ) ? wp_unslash( $_POST['dnt_mv_vision_items'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		update_post_meta( $post_id, '_dnt_mv_mission_items', devnahian_mv_sanitize_mission_items( $raw_mission ) );
		update_post_meta( $post_id, '_dnt_mv_vision_items', devnahian_mv_sanitize_vision_items( $raw_vision ) );
	}
);