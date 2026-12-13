<?php
/**
 * Bilingual Template Mission & Vision Metaboxes (Mission Items Repeater & Vision Rows Repeater)
 * File: inc/page-mission-vision-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_mv_mb_get_lang_mode' ) ) {
	/**
	 * Resolve active site language mode ('both', 'bn_only', or 'en_only').
	 *
	 * @return string
	 */
	function devnahian_mv_mb_get_lang_mode() {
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

if ( ! function_exists( 'devnahian_is_mv_template_assigned' ) ) {
	/**
	 * Check if Mission & Vision template is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_mv_template_assigned( $post_id ) {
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
				'template-mission-vision.php',
				'mission-vision.php',
				'mission-vission.php',
				'template-mission-vission.php',
			),
			true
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

		$mission_saved = get_post_meta( $post_id, '_dnt_mv_mission_items', true );
		$mission_items = array();
		if ( is_array( $mission_saved ) ) {
			foreach ( $mission_saved as $m ) {
				if ( ! is_array( $m ) ) {
					continue;
				}
				$m_bn = isset( $m['bn'] ) ? sanitize_textarea_field( (string) $m['bn'] ) : '';
				$m_en = isset( $m['en'] ) ? sanitize_textarea_field( (string) $m['en'] ) : '';
				if ( '' !== $m_bn || '' !== $m_en ) {
					$mission_items[] = array(
						'bn' => $m_bn,
						'en' => $m_en,
					);
				}
			}
		}

		$vision_saved = get_post_meta( $post_id, '_dnt_mv_vision_items', true );
		$vision_items = array();
		if ( is_array( $vision_saved ) ) {
			foreach ( $vision_saved as $v ) {
				if ( ! is_array( $v ) ) {
					continue;
				}
				$t_bn = isset( $v['title_bn'] ) ? sanitize_text_field( (string) $v['title_bn'] ) : '';
				$t_en = isset( $v['title_en'] ) ? sanitize_text_field( (string) $v['title_en'] ) : '';
				$d_bn = isset( $v['desc_bn'] ) ? sanitize_textarea_field( (string) $v['desc_bn'] ) : '';
				$d_en = isset( $v['desc_en'] ) ? sanitize_textarea_field( (string) $v['desc_en'] ) : '';
				if ( '' !== $t_bn || '' !== $t_en || '' !== $d_bn || '' !== $d_en ) {
					$vision_items[] = array(
						'title_bn' => $t_bn,
						'title_en' => $t_en,
						'desc_bn'  => $d_bn,
						'desc_en'  => $d_en,
					);
				}
			}
		}

		return array(
			'section_heading_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_mv_section_heading_bn', true ) ),
			'section_heading_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_mv_section_heading_en', true ) ),
			'mission_title_bn'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_mv_mission_title_bn', true ) ),
			'mission_title_en'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_mv_mission_title_en', true ) ),
			'mission_motto_bn'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_mv_mission_motto_bn', true ) ),
			'mission_motto_en'   => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_mv_mission_motto_en', true ) ),
			'mission_items'      => $mission_items,
			'vision_title_bn'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_mv_vision_title_bn', true ) ),
			'vision_title_en'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_mv_vision_title_en', true ) ),
			'vision_items'       => $vision_items,
		);
	}
}

if ( ! function_exists( 'devnahian_add_template_mv_metabox' ) ) {
	/**
	 * Register meta box only when Mission & Vision template is assigned to the page.
	 */
	function devnahian_add_template_mv_metabox() {
		$post_id = 0;
		if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_id = absint( wp_unslash( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		} elseif ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$post_id = absint( wp_unslash( $_POST['post_ID'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		if ( ! devnahian_is_mv_template_assigned( $post_id ) ) {
			return;
		}

		add_meta_box(
			'devnahian_template_mv_metabox',
			__( 'লক্ষ্য ও উদ্দেশ্য সেটিংস — Mission & Vision (বাংলা / English)', 'devnahian-school-website' ),
			'devnahian_render_template_mv_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes_page', 'devnahian_add_template_mv_metabox' );
}

if ( ! function_exists( 'devnahian_render_template_mv_metabox' ) ) {
	/**
	 * Render bilingual Mission & Vision meta box fields and row repeaters.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_mv_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_mv_meta_action', 'devnahian_template_mv_nonce' );
		$lang_mode = devnahian_mv_mb_get_lang_mode();
		$show_bn   = ( 'en_only' !== $lang_mode );
		$show_en   = ( 'bn_only' !== $lang_mode );
		$is_single = ! ( $show_bn && $show_en );
		$data      = devnahian_get_template_mv_meta( $post->ID );
		?>
		<style>
			.dnt-mv-wrap { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding: 6px 0; }
			.dnt-mv-note { background: #ecfdf5; border: 1px solid #a7f3d0; border-left: 4px solid #006a4e; color: #065f46; padding: 10px 14px; border-radius: 6px; font-size: 12.5px; margin-bottom: 16px; }
			.dnt-mv-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 18px; }
			.dnt-mv-box-title { margin: 0 0 14px 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; font-size: 14px; font-weight: 700; color: #0f172a; }
			.dnt-mv-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
			.dnt-mv-grid-2.is-single { grid-template-columns: 1fr; }
			.dnt-mv-lang-col { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; }
			.dnt-mv-pill { display: inline-block; font-size: 11px; font-weight: 700; padding: 2px 9px; border-radius: 999px; margin-bottom: 10px; }
			.dnt-mv-pill-bn { background: #dcfce7; color: #166534; }
			.dnt-mv-pill-en { background: #dbeafe; color: #1e40af; }
			.dnt-mv-field { margin-bottom: 10px; }
			.dnt-mv-field:last-child { margin-bottom: 0; }
			.dnt-mv-field label { display: block; font-weight: 600; font-size: 12px; color: #334155; margin-bottom: 4px; }
			.dnt-mv-field input[type="text"], .dnt-mv-field textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 10px; font-size: 13px; background: #fff; box-sizing: border-box; }
			.dnt-mv-card { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px; margin-bottom: 12px; }
			.dnt-mv-badge { background: #006a4e; color: #fff; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 6px; display: inline-block; margin-bottom: 10px; }
			.dnt-mv-btn-add { background: #006a4e !important; border-color: #005a42 !important; color: #fff !important; font-weight: 600 !important; border-radius: 6px !important; padding: 4px 14px !important; }
			.dnt-mv-btn-del { color: #dc2626 !important; border-color: #fecaca !important; background: #fef2f2 !important; border-radius: 6px !important; }
			@media screen and (max-width: 782px) { .dnt-mv-grid-2 { grid-template-columns: 1fr; } }
		</style>

		<div class="dnt-mv-wrap">
			<div class="dnt-mv-note">
				<?php esc_html_e( 'নোট: মিশন ও ভিশনের প্রতিটি আইটেম রো (Row) আকারে প্রদর্শিত হবে। কোনো ডিফল্ট বা ডেমো কন্টেন্ট যুক্ত নেই—শুধুমাত্র এখানে সেভ করা তথ্য পেজে দেখাবে।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. SECTION HEADING & MISSION -->
			<div class="dnt-mv-box">
				<h4 class="dnt-mv-box-title"><?php esc_html_e( '১. মূল শিরোনাম ও মিশন (Section Heading & Mission)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-mv-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom:14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-mv-lang-col">
							<?php if ( $show_en ) : ?><span class="dnt-mv-pill dnt-mv-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mv-field"><label><?php esc_html_e( 'মূল সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_section_heading_bn" value="<?php echo esc_attr( $data['section_heading_bn'] ); ?>"></div>
							<div class="dnt-mv-field"><label><?php esc_html_e( 'মিশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_mission_title_bn" value="<?php echo esc_attr( $data['mission_title_bn'] ); ?>"></div>
							<div class="dnt-mv-field"><label><?php esc_html_e( 'মিশন মূলমন্ত্র / Motto (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_mission_motto_bn" value="<?php echo esc_attr( $data['mission_motto_bn'] ); ?>"></div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_mv_section_heading_bn" value="<?php echo esc_attr( $data['section_heading_bn'] ); ?>">
						<input type="hidden" name="dnt_mv_mission_title_bn" value="<?php echo esc_attr( $data['mission_title_bn'] ); ?>">
						<input type="hidden" name="dnt_mv_mission_motto_bn" value="<?php echo esc_attr( $data['mission_motto_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-mv-lang-col">
							<?php if ( $show_bn ) : ?><span class="dnt-mv-pill dnt-mv-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-mv-field"><label><?php esc_html_e( 'Main Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_section_heading_en" value="<?php echo esc_attr( $data['section_heading_en'] ); ?>"></div>
							<div class="dnt-mv-field"><label><?php esc_html_e( 'Mission Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_mission_title_en" value="<?php echo esc_attr( $data['mission_title_en'] ); ?>"></div>
							<div class="dnt-mv-field"><label><?php esc_html_e( 'Mission Motto (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_mission_motto_en" value="<?php echo esc_attr( $data['mission_motto_en'] ); ?>"></div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_mv_section_heading_en" value="<?php echo esc_attr( $data['section_heading_en'] ); ?>">
						<input type="hidden" name="dnt_mv_mission_title_en" value="<?php echo esc_attr( $data['mission_title_en'] ); ?>">
						<input type="hidden" name="dnt_mv_mission_motto_en" value="<?php echo esc_attr( $data['mission_motto_en'] ); ?>">
					<?php endif; ?>
				</div>

				<div id="dnt-mv-mission-list">
					<?php foreach ( $data['mission_items'] as $idx => $m_item ) : ?>
						<div class="dnt-mv-card dnt-mv-mission-item">
							<span class="dnt-mv-badge"><?php echo esc_html( sprintf( __( 'মিশন রো #%d', 'devnahian-school-website' ), $idx + 1 ) ); ?></span>
							<div class="dnt-mv-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-mv-field"><label><?php esc_html_e( 'মিশন বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_mv_mission_items[<?php echo esc_attr( $idx ); ?>][bn]" rows="2"><?php echo esc_textarea( $m_item['bn'] ); ?></textarea></div>
								<?php else : ?>
									<input type="hidden" name="dnt_mv_mission_items[<?php echo esc_attr( $idx ); ?>][bn]" value="<?php echo esc_attr( $m_item['bn'] ); ?>">
								<?php endif; ?>
								<?php if ( $show_en ) : ?>
									<div class="dnt-mv-field"><label><?php esc_html_e( 'Mission Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_mv_mission_items[<?php echo esc_attr( $idx ); ?>][en]" rows="2"><?php echo esc_textarea( $m_item['en'] ); ?></textarea></div>
								<?php else : ?>
									<input type="hidden" name="dnt_mv_mission_items[<?php echo esc_attr( $idx ); ?>][en]" value="<?php echo esc_attr( $m_item['en'] ); ?>">
								<?php endif; ?>
							</div>
							<div style="margin-top:8px;text-align:right;"><button type="button" class="button dnt-mv-btn-del dnt-mv-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button></div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-mv-btn-add" id="dnt-mv-add-mission"><?php esc_html_e( '+ মিশন রো যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 2. VISION ROWS REPEATER -->
			<div class="dnt-mv-box" style="margin-bottom:0;">
				<h4 class="dnt-mv-box-title"><?php esc_html_e( '২. ভিশন রোসমূহ (Vision Rows Repeater)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-mv-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom:14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-mv-field"><label><?php esc_html_e( 'ভিশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_vision_title_bn" value="<?php echo esc_attr( $data['vision_title_bn'] ); ?>"></div>
					<?php else : ?>
						<input type="hidden" name="dnt_mv_vision_title_bn" value="<?php echo esc_attr( $data['vision_title_bn'] ); ?>">
					<?php endif; ?>
					<?php if ( $show_en ) : ?>
						<div class="dnt-mv-field"><label><?php esc_html_e( 'Vision Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_vision_title_en" value="<?php echo esc_attr( $data['vision_title_en'] ); ?>"></div>
					<?php else : ?>
						<input type="hidden" name="dnt_mv_vision_title_en" value="<?php echo esc_attr( $data['vision_title_en'] ); ?>">
					<?php endif; ?>
				</div>

				<div id="dnt-mv-vision-list">
					<?php foreach ( $data['vision_items'] as $v_idx => $v_item ) : ?>
						<div class="dnt-mv-card dnt-mv-vision-item">
							<span class="dnt-mv-badge"><?php echo esc_html( sprintf( __( 'ভিশন রো #%d', 'devnahian-school-website' ), $v_idx + 1 ) ); ?></span>
							<div class="dnt-mv-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-mv-lang-col">
										<div class="dnt-mv-field"><label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_vision_items[<?php echo esc_attr( $v_idx ); ?>][title_bn]" value="<?php echo esc_attr( $v_item['title_bn'] ); ?>"></div>
										<div class="dnt-mv-field"><label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_mv_vision_items[<?php echo esc_attr( $v_idx ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $v_item['desc_bn'] ); ?></textarea></div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_mv_vision_items[<?php echo esc_attr( $v_idx ); ?>][title_bn]" value="<?php echo esc_attr( $v_item['title_bn'] ); ?>">
									<input type="hidden" name="dnt_mv_vision_items[<?php echo esc_attr( $v_idx ); ?>][desc_bn]" value="<?php echo esc_attr( $v_item['desc_bn'] ); ?>">
								<?php endif; ?>
								<?php if ( $show_en ) : ?>
									<div class="dnt-mv-lang-col">
										<div class="dnt-mv-field"><label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_mv_vision_items[<?php echo esc_attr( $v_idx ); ?>][title_en]" value="<?php echo esc_attr( $v_item['title_en'] ); ?>"></div>
										<div class="dnt-mv-field"><label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_mv_vision_items[<?php echo esc_attr( $v_idx ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $v_item['desc_en'] ); ?></textarea></div>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_mv_vision_items[<?php echo esc_attr( $v_idx ); ?>][title_en]" value="<?php echo esc_attr( $v_item['title_en'] ); ?>">
									<input type="hidden" name="dnt_mv_vision_items[<?php echo esc_attr( $v_idx ); ?>][desc_en]" value="<?php echo esc_attr( $v_item['desc_en'] ); ?>">
								<?php endif; ?>
							</div>
							<div style="margin-top:8px;text-align:right;"><button type="button" class="button dnt-mv-btn-del dnt-mv-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button></div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-mv-btn-add" id="dnt-mv-add-vision"><?php esc_html_e( '+ ভিশন রো যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>
		</div>

		<script>
		jQuery(function($) {
			var langMode = <?php echo wp_json_encode( $lang_mode ); ?>;
			var showBn = (langMode !== 'en_only');
			var showEn = (langMode !== 'bn_only');
			var isSingle = !(showBn && showEn);
			var mIdx = $('#dnt-mv-mission-list .dnt-mv-mission-item').length;
			var vIdx = $('#dnt-mv-vision-list .dnt-mv-vision-item').length;

			$('#dnt-mv-add-mission').on('click', function() {
				var i = mIdx++;
				var num = $('#dnt-mv-mission-list .dnt-mv-mission-item').length + 1;
				var cols = '<div class="dnt-mv-grid-2' + (isSingle ? ' is-single' : '') + '">';
				if (showBn) cols += '<div class="dnt-mv-field"><label>মিশন বিবরণ (বাংলা)</label><textarea name="dnt_mv_mission_items[' + i + '][bn]" rows="2"></textarea></div>';
				else cols += '<input type="hidden" name="dnt_mv_mission_items[' + i + '][bn]" value="">';
				if (showEn) cols += '<div class="dnt-mv-field"><label>Mission Description (English)</label><textarea name="dnt_mv_mission_items[' + i + '][en]" rows="2"></textarea></div>';
				else cols += '<input type="hidden" name="dnt_mv_mission_items[' + i + '][en]" value="">';
				cols += '</div>';
				$('#dnt-mv-mission-list').append('<div class="dnt-mv-card dnt-mv-mission-item"><span class="dnt-mv-badge">মিশন রো #' + num + '</span>' + cols + '<div style="margin-top:8px;text-align:right;"><button type="button" class="button dnt-mv-btn-del dnt-mv-remove">মুছুন</button></div></div>');
			});

			$('#dnt-mv-add-vision').on('click', function() {
				var i = vIdx++;
				var num = $('#dnt-mv-vision-list .dnt-mv-vision-item').length + 1;
				var cols = '<div class="dnt-mv-grid-2' + (isSingle ? ' is-single' : '') + '">';
				if (showBn) cols += '<div class="dnt-mv-lang-col"><div class="dnt-mv-field"><label>শিরোনাম (বাংলা)</label><input type="text" name="dnt_mv_vision_items[' + i + '][title_bn]"></div><div class="dnt-mv-field"><label>বিবরণ (বাংলা)</label><textarea name="dnt_mv_vision_items[' + i + '][desc_bn]" rows="2"></textarea></div></div>';
				else cols += '<input type="hidden" name="dnt_mv_vision_items[' + i + '][title_bn]" value=""><input type="hidden" name="dnt_mv_vision_items[' + i + '][desc_bn]" value="">';
				if (showEn) cols += '<div class="dnt-mv-lang-col"><div class="dnt-mv-field"><label>Title (English)</label><input type="text" name="dnt_mv_vision_items[' + i + '][title_en]"></div><div class="dnt-mv-field"><label>Description (English)</label><textarea name="dnt_mv_vision_items[' + i + '][desc_en]" rows="2"></textarea></div></div>';
				else cols += '<input type="hidden" name="dnt_mv_vision_items[' + i + '][title_en]" value=""><input type="hidden" name="dnt_mv_vision_items[' + i + '][desc_en]" value="">';
				cols += '</div>';
				$('#dnt-mv-vision-list').append('<div class="dnt-mv-card dnt-mv-vision-item"><span class="dnt-mv-badge">ভিশন রো #' + num + '</span>' + cols + '<div style="margin-top:8px;text-align:right;"><button type="button" class="button dnt-mv-btn-del dnt-mv-remove">মুছুন</button></div></div>');
			});

			$(document).on('click', '.dnt-mv-remove', function() {
				$(this).closest('.dnt-mv-card').remove();
			});
		});
		</script>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_mv_metabox' ) ) {
	/**
	 * Save bilingual Mission & Vision meta box fields only when assigned.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_save_template_mv_metabox( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
		if ( wp_is_post_revision( $post_id ) ) return;
		if ( ! isset( $_POST['devnahian_template_mv_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_mv_nonce'] ) ), 'devnahian_save_template_mv_meta_action' ) ) return;
		if ( ! current_user_can( 'edit_page', $post_id ) ) return;
		if ( ! devnahian_is_mv_template_assigned( $post_id ) ) return;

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
			update_post_meta( $post_id, $meta_key, isset( $_POST[ $post_key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) : '' );
		}

		$clean_mission = array();
		if ( isset( $_POST['dnt_mv_mission_items'] ) && is_array( $_POST['dnt_mv_mission_items'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_mv_mission_items'] ) as $m ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $m ) ) continue;
				$m_bn = isset( $m['bn'] ) ? sanitize_textarea_field( (string) $m['bn'] ) : '';
				$m_en = isset( $m['en'] ) ? sanitize_textarea_field( (string) $m['en'] ) : '';
				if ( '' !== $m_bn || '' !== $m_en ) {
					$clean_mission[] = array( 'bn' => $m_bn, 'en' => $m_en );
				}
			}
		}
		update_post_meta( $post_id, '_dnt_mv_mission_items', $clean_mission );

		$clean_vision = array();
		if ( isset( $_POST['dnt_mv_vision_items'] ) && is_array( $_POST['dnt_mv_vision_items'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_mv_vision_items'] ) as $v ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $v ) ) continue;
				$t_bn = isset( $v['title_bn'] ) ? sanitize_text_field( (string) $v['title_bn'] ) : '';
				$t_en = isset( $v['title_en'] ) ? sanitize_text_field( (string) $v['title_en'] ) : '';
				$d_bn = isset( $v['desc_bn'] ) ? sanitize_textarea_field( (string) $v['desc_bn'] ) : '';
				$d_en = isset( $v['desc_en'] ) ? sanitize_textarea_field( (string) $v['desc_en'] ) : '';
				if ( '' !== $t_bn || '' !== $t_en || '' !== $d_bn || '' !== $d_en ) {
					$clean_vision[] = array(
						'title_bn' => $t_bn,
						'title_en' => $t_en,
						'desc_bn'  => $d_bn,
						'desc_en'  => $d_en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_mv_vision_items', $clean_vision );
	}
	add_action( 'save_post_page', 'devnahian_save_template_mv_metabox' );
}