<?php
/**
 * Template Name: Template Guidelines.
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_is_guidelines_template_assigned' ) ) {
	/**
	 * Check if Template Guidelines is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_guidelines_template_assigned( $post_id ) {
		$post_id = absint( $post_id );
		if ( ! $post_id ) {
			return false;
		}
		$template = get_page_template_slug( $post_id );
		if ( ! is_string( $template ) || '' === $template ) {
			return false;
		}
		$file = basename( $template );
		return (
			'template-guidelines.php' === $file ||
			'rules.php' === $file ||
			'student-uniform.php' === $file
		);
	}
}

if ( ! function_exists( 'devnahian_get_guidelines_bilingual_val' ) ) {
	/**
	 * Pick value based on current locale (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_guidelines_bilingual_val( $bn_val, $en_val ) {
		$locale = determine_locale();
		if ( 0 === strpos( strtolower( (string) $locale ), 'en' ) && '' !== $en_val ) {
			return $en_val;
		}
		if ( '' !== $bn_val ) {
			return $bn_val;
		}
		return $en_val;
	}
}

if ( ! function_exists( 'devnahian_get_template_guidelines_meta' ) ) {
	/**
	 * Retrieve saved bilingual Template Guidelines meta values without default/demo data.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_guidelines_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'banner_bg'           => '',
			'page_title_bn'       => '',
			'page_title_en'       => '',
			'breadcrumb_label_bn' => '',
			'breadcrumb_label_en' => '',
			'intro_heading_bn'    => '',
			'intro_heading_en'    => '',
			'intro_text_bn'       => '',
			'intro_text_en'       => '',
			'grid_blocks'         => array(),
			'rule_blocks'         => array(),
			'notice_heading_bn'   => '',
			'notice_heading_en'   => '',
			'notice_text_bn'      => '',
			'notice_text_en'      => '',
			'notice_type'         => 'notice',
		);

		if ( ! $post_id ) {
			return $empty;
		}

		$banner_bg           = get_post_meta( $post_id, '_dnt_guidelines_banner_bg', true );
		$page_title_bn       = get_post_meta( $post_id, '_dnt_guidelines_page_title_bn', true );
		$page_title_en       = get_post_meta( $post_id, '_dnt_guidelines_page_title_en', true );
		$breadcrumb_label_bn = get_post_meta( $post_id, '_dnt_guidelines_breadcrumb_label_bn', true );
		$breadcrumb_label_en = get_post_meta( $post_id, '_dnt_guidelines_breadcrumb_label_en', true );
		$intro_heading_bn    = get_post_meta( $post_id, '_dnt_guidelines_intro_heading_bn', true );
		$intro_heading_en    = get_post_meta( $post_id, '_dnt_guidelines_intro_heading_en', true );
		$intro_text_bn       = get_post_meta( $post_id, '_dnt_guidelines_intro_text_bn', true );
		$intro_text_en       = get_post_meta( $post_id, '_dnt_guidelines_intro_text_en', true );
		$grid_blocks_saved   = get_post_meta( $post_id, '_dnt_guidelines_grid_blocks', true );
		$rule_blocks_saved   = get_post_meta( $post_id, '_dnt_guidelines_rule_blocks', true );
		$notice_heading_bn   = get_post_meta( $post_id, '_dnt_guidelines_notice_heading_bn', true );
		$notice_heading_en   = get_post_meta( $post_id, '_dnt_guidelines_notice_heading_en', true );
		$notice_text_bn      = get_post_meta( $post_id, '_dnt_guidelines_notice_text_bn', true );
		$notice_text_en      = get_post_meta( $post_id, '_dnt_guidelines_notice_text_en', true );
		$notice_type         = get_post_meta( $post_id, '_dnt_guidelines_notice_type', true );

		$grid_blocks = array();
		if ( is_array( $grid_blocks_saved ) ) {
			foreach ( $grid_blocks_saved as $block ) {
				if ( ! is_array( $block ) ) {
					continue;
				}
				$title_bn = isset( $block['title_bn'] ) ? sanitize_text_field( (string) $block['title_bn'] ) : '';
				$title_en = isset( $block['title_en'] ) ? sanitize_text_field( (string) $block['title_en'] ) : '';
				$items_bn = isset( $block['items_bn'] ) ? sanitize_textarea_field( (string) $block['items_bn'] ) : '';
				$items_en = isset( $block['items_en'] ) ? sanitize_textarea_field( (string) $block['items_en'] ) : '';

				if ( '' !== $title_bn || '' !== $title_en || '' !== $items_bn || '' !== $items_en ) {
					$grid_blocks[] = array(
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'items_bn' => $items_bn,
						'items_en' => $items_en,
					);
				}
			}
		}

		$rule_blocks = array();
		if ( is_array( $rule_blocks_saved ) ) {
			foreach ( $rule_blocks_saved as $rblock ) {
				if ( ! is_array( $rblock ) ) {
					continue;
				}
				$title_bn = isset( $rblock['title_bn'] ) ? sanitize_text_field( (string) $rblock['title_bn'] ) : '';
				$title_en = isset( $rblock['title_en'] ) ? sanitize_text_field( (string) $rblock['title_en'] ) : '';
				$rules_bn = isset( $rblock['rules_bn'] ) ? sanitize_textarea_field( (string) $rblock['rules_bn'] ) : '';
				$rules_en = isset( $rblock['rules_en'] ) ? sanitize_textarea_field( (string) $rblock['rules_en'] ) : '';

				if ( '' !== $title_bn || '' !== $title_en || '' !== $rules_bn || '' !== $rules_en ) {
					$rule_blocks[] = array(
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'rules_bn' => $rules_bn,
						'rules_en' => $rules_en,
					);
				}
			}
		}

		$clean_notice_type = ( 'warning' === $notice_type ) ? 'warning' : 'notice';

		return array(
			'banner_bg'           => is_string( $banner_bg ) ? esc_url_raw( $banner_bg ) : '',
			'page_title_bn'       => is_string( $page_title_bn ) ? sanitize_text_field( $page_title_bn ) : '',
			'page_title_en'       => is_string( $page_title_en ) ? sanitize_text_field( $page_title_en ) : '',
			'breadcrumb_label_bn' => is_string( $breadcrumb_label_bn ) ? sanitize_text_field( $breadcrumb_label_bn ) : '',
			'breadcrumb_label_en' => is_string( $breadcrumb_label_en ) ? sanitize_text_field( $breadcrumb_label_en ) : '',
			'intro_heading_bn'    => is_string( $intro_heading_bn ) ? sanitize_text_field( $intro_heading_bn ) : '',
			'intro_heading_en'    => is_string( $intro_heading_en ) ? sanitize_text_field( $intro_heading_en ) : '',
			'intro_text_bn'       => is_string( $intro_text_bn ) ? sanitize_textarea_field( $intro_text_bn ) : '',
			'intro_text_en'       => is_string( $intro_text_en ) ? sanitize_textarea_field( $intro_text_en ) : '',
			'grid_blocks'         => $grid_blocks,
			'rule_blocks'         => $rule_blocks,
			'notice_heading_bn'   => is_string( $notice_heading_bn ) ? sanitize_text_field( $notice_heading_bn ) : '',
			'notice_heading_en'   => is_string( $notice_heading_en ) ? sanitize_text_field( $notice_heading_en ) : '',
			'notice_text_bn'      => is_string( $notice_text_bn ) ? sanitize_textarea_field( $notice_text_bn ) : '',
			'notice_text_en'      => is_string( $notice_text_en ) ? sanitize_textarea_field( $notice_text_en ) : '',
			'notice_type'         => $clean_notice_type,
		);
	}
}

if ( ! function_exists( 'devnahian_add_template_guidelines_metabox' ) ) {
	/**
	 * Register meta box only when Template Guidelines is assigned to the page.
	 */
	function devnahian_add_template_guidelines_metabox() {
		$post_id = 0;
		if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_id = absint( wp_unslash( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		} elseif ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$post_id = absint( wp_unslash( $_POST['post_ID'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		if ( ! devnahian_is_guidelines_template_assigned( $post_id ) ) {
			return;
		}

		add_meta_box(
			'devnahian_template_guidelines_metabox',
			__( 'Template Guidelines Settings (BN / EN)', 'devnahian-school-website' ),
			'devnahian_render_template_guidelines_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes_page', 'devnahian_add_template_guidelines_metabox' );
}

if ( ! function_exists( 'devnahian_enqueue_template_guidelines_admin_assets' ) ) {
	/**
	 * Enqueue admin inline styles and scripts for Template Guidelines metabox.
	 *
	 * @param string $hook Current admin screen hook.
	 */
	function devnahian_enqueue_template_guidelines_admin_assets( $hook ) {
		if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
			return;
		}

		$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! devnahian_is_guidelines_template_assigned( $post_id ) ) {
			return;
		}

		$admin_css = '.dnt-gl-mb-row{margin-bottom:12px;}.dnt-gl-mb-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;}.dnt-gl-block-item{background:#f9fafb;border:1px solid #dcdcde;padding:12px;margin-bottom:10px;border-radius:4px;}.dnt-gl-block-item input,.dnt-gl-block-item textarea{margin-bottom:8px;}@media (max-width:782px){.dnt-gl-mb-grid{grid-template-columns:1fr;}}';
		wp_add_inline_style( 'wp-admin', $admin_css );

		$g_title_bn_ph = esc_js( __( 'ব্লক শিরোনাম (বাংলা)', 'devnahian-school-website' ) );
		$g_title_en_ph = esc_js( __( 'Block Title (English)', 'devnahian-school-website' ) );
		$g_items_bn_ph = esc_js( __( 'প্রতি লাইনে একটি পয়েন্ট লিখুন (বাংলা)', 'devnahian-school-website' ) );
		$g_items_en_ph = esc_js( __( 'One point per line (English)', 'devnahian-school-website' ) );
		$r_title_bn_ph = esc_js( __( 'নিয়ম ব্লক শিরোনাম (বাংলা)', 'devnahian-school-website' ) );
		$r_title_en_ph = esc_js( __( 'Rule Block Title (English)', 'devnahian-school-website' ) );
		$r_list_bn_ph  = esc_js( __( 'প্রতি লাইনে একটি নিয়ম লিখুন (বাংলা)', 'devnahian-school-website' ) );
		$r_list_en_ph  = esc_js( __( 'One rule per line (English)', 'devnahian-school-website' ) );
		$remove_label  = esc_js( __( 'মুছুন', 'devnahian-school-website' ) );

		$admin_js = "jQuery(document).ready(function($){$('#dnt-gl-add-grid-block').on('click',function(){var idx=$('#dnt-gl-grid-blocks-list .dnt-gl-block-item').length;var html='<div class=\"dnt-gl-block-item\"><div class=\"dnt-gl-mb-grid\"><input type=\"text\" name=\"dnt_guidelines_grid_blocks['+idx+'][title_bn]\" class=\"widefat\" placeholder=\"" . $g_title_bn_ph . "\" value=\"\"><input type=\"text\" name=\"dnt_guidelines_grid_blocks['+idx+'][title_en]\" class=\"widefat\" placeholder=\"" . $g_title_en_ph . "\" value=\"\"></div><div class=\"dnt-gl-mb-grid\"><textarea name=\"dnt_guidelines_grid_blocks['+idx+'][items_bn]\" rows=\"4\" class=\"widefat\" placeholder=\"" . $g_items_bn_ph . "\"></textarea><textarea name=\"dnt_guidelines_grid_blocks['+idx+'][items_en]\" rows=\"4\" class=\"widefat\" placeholder=\"" . $g_items_en_ph . "\"></textarea></div><button type=\"button\" class=\"button dnt-gl-remove-item\">" . $remove_label . "</button></div>';$('#dnt-gl-grid-blocks-list').append(html);});$('#dnt-gl-add-rule-block').on('click',function(){var idx=$('#dnt-gl-rule-blocks-list .dnt-gl-block-item').length;var html='<div class=\"dnt-gl-block-item\"><div class=\"dnt-gl-mb-grid\"><input type=\"text\" name=\"dnt_guidelines_rule_blocks['+idx+'][title_bn]\" class=\"widefat\" placeholder=\"" . $r_title_bn_ph . "\" value=\"\"><input type=\"text\" name=\"dnt_guidelines_rule_blocks['+idx+'][title_en]\" class=\"widefat\" placeholder=\"" . $r_title_en_ph . "\" value=\"\"></div><div class=\"dnt-gl-mb-grid\"><textarea name=\"dnt_guidelines_rule_blocks['+idx+'][rules_bn]\" rows=\"4\" class=\"widefat\" placeholder=\"" . $r_list_bn_ph . "\"></textarea><textarea name=\"dnt_guidelines_rule_blocks['+idx+'][rules_en]\" rows=\"4\" class=\"widefat\" placeholder=\"" . $r_list_en_ph . "\"></textarea></div><button type=\"button\" class=\"button dnt-gl-remove-item\">" . $remove_label . "</button></div>';$('#dnt-gl-rule-blocks-list').append(html);});$(document).on('click','.dnt-gl-remove-item',function(){$(this).parent().remove();});});";
		wp_add_inline_script( 'jquery', $admin_js );
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_template_guidelines_admin_assets' );
}

if ( ! function_exists( 'devnahian_render_template_guidelines_metabox' ) ) {
	/**
	 * Render bilingual Template Guidelines meta box fields.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_guidelines_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_guidelines_meta_action', 'devnahian_template_guidelines_nonce' );
		$data = devnahian_get_template_guidelines_meta( $post->ID );
		?>
		<div class="dnt-gl-mb">
			<div class="dnt-gl-mb-grid dnt-gl-mb-row">
				<div>
					<label for="dnt_gl_page_title_bn"><strong><?php esc_html_e( 'ব্যানার শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_gl_page_title_bn" name="dnt_guidelines_page_title_bn" class="widefat" value="<?php echo esc_attr( $data['page_title_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_gl_page_title_en"><strong><?php esc_html_e( 'Banner Title (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_gl_page_title_en" name="dnt_guidelines_page_title_en" class="widefat" value="<?php echo esc_attr( $data['page_title_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-gl-mb-grid dnt-gl-mb-row">
				<div>
					<label for="dnt_gl_breadcrumb_label_bn"><strong><?php esc_html_e( 'ব্রেডক্রাম্ব লেবেল (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_gl_breadcrumb_label_bn" name="dnt_guidelines_breadcrumb_label_bn" class="widefat" value="<?php echo esc_attr( $data['breadcrumb_label_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_gl_breadcrumb_label_en"><strong><?php esc_html_e( 'Breadcrumb Label (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_gl_breadcrumb_label_en" name="dnt_guidelines_breadcrumb_label_en" class="widefat" value="<?php echo esc_attr( $data['breadcrumb_label_en'] ); ?>">
				</div>
			</div>

			<p class="dnt-gl-mb-row">
				<label for="dnt_gl_banner_bg"><strong><?php esc_html_e( 'ব্যানার ব্যাকগ্রাউন্ড ছবি URL', 'devnahian-school-website' ); ?></strong></label>
				<input type="url" id="dnt_gl_banner_bg" name="dnt_guidelines_banner_bg" class="widefat" value="<?php echo esc_url( $data['banner_bg'] ); ?>">
			</p>

			<hr>

			<div class="dnt-gl-mb-grid dnt-gl-mb-row">
				<div>
					<label for="dnt_gl_intro_heading_bn"><strong><?php esc_html_e( 'ভূমিকা শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_gl_intro_heading_bn" name="dnt_guidelines_intro_heading_bn" class="widefat" value="<?php echo esc_attr( $data['intro_heading_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_gl_intro_heading_en"><strong><?php esc_html_e( 'Intro Heading (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_gl_intro_heading_en" name="dnt_guidelines_intro_heading_en" class="widefat" value="<?php echo esc_attr( $data['intro_heading_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-gl-mb-grid dnt-gl-mb-row">
				<div>
					<label for="dnt_gl_intro_text_bn"><strong><?php esc_html_e( 'ভূমিকা বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<textarea id="dnt_gl_intro_text_bn" name="dnt_guidelines_intro_text_bn" rows="3" class="widefat"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea>
				</div>
				<div>
					<label for="dnt_gl_intro_text_en"><strong><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></strong></label>
					<textarea id="dnt_gl_intro_text_en" name="dnt_guidelines_intro_text_en" rows="3" class="widefat"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea>
				</div>
			</div>

			<hr>

			<p class="dnt-gl-mb-row"><strong><?php esc_html_e( 'গ্রিড কার্ড ব্লকসমূহ (যেমন: ইউনিফর্ম বিভাগসমূহ)', 'devnahian-school-website' ); ?></strong></p>
			<div id="dnt-gl-grid-blocks-list">
				<?php foreach ( $data['grid_blocks'] as $index => $block ) : ?>
					<div class="dnt-gl-block-item">
						<div class="dnt-gl-mb-grid">
							<input type="text" name="dnt_guidelines_grid_blocks[<?php echo esc_attr( $index ); ?>][title_bn]" class="widefat" placeholder="<?php esc_attr_e( 'ব্লক শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?>" value="<?php echo esc_attr( $block['title_bn'] ); ?>">
							<input type="text" name="dnt_guidelines_grid_blocks[<?php echo esc_attr( $index ); ?>][title_en]" class="widefat" placeholder="<?php esc_attr_e( 'Block Title (English)', 'devnahian-school-website' ); ?>" value="<?php echo esc_attr( $block['title_en'] ); ?>">
						</div>
						<div class="dnt-gl-mb-grid">
							<textarea name="dnt_guidelines_grid_blocks[<?php echo esc_attr( $index ); ?>][items_bn]" rows="4" class="widefat" placeholder="<?php esc_attr_e( 'প্রতি লাইনে একটি পয়েন্ট লিখুন (বাংলা)', 'devnahian-school-website' ); ?>"><?php echo esc_textarea( $block['items_bn'] ); ?></textarea>
							<textarea name="dnt_guidelines_grid_blocks[<?php echo esc_attr( $index ); ?>][items_en]" rows="4" class="widefat" placeholder="<?php esc_attr_e( 'One point per line (English)', 'devnahian-school-website' ); ?>"><?php echo esc_textarea( $block['items_en'] ); ?></textarea>
						</div>
						<button type="button" class="button dnt-gl-remove-item"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button button-secondary" id="dnt-gl-add-grid-block"><?php esc_html_e( '+ গ্রিড ব্লক যুক্ত করুন', 'devnahian-school-website' ); ?></button>

			<hr>

			<p class="dnt-gl-mb-row"><strong><?php esc_html_e( 'নিয়মাবলী ব্লকসমূহ', 'devnahian-school-website' ); ?></strong></p>
			<div id="dnt-gl-rule-blocks-list">
				<?php foreach ( $data['rule_blocks'] as $index => $rblock ) : ?>
					<div class="dnt-gl-block-item">
						<div class="dnt-gl-mb-grid">
							<input type="text" name="dnt_guidelines_rule_blocks[<?php echo esc_attr( $index ); ?>][title_bn]" class="widefat" placeholder="<?php esc_attr_e( 'নিয়ম ব্লক শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?>" value="<?php echo esc_attr( $rblock['title_bn'] ); ?>">
							<input type="text" name="dnt_guidelines_rule_blocks[<?php echo esc_attr( $index ); ?>][title_en]" class="widefat" placeholder="<?php esc_attr_e( 'Rule Block Title (English)', 'devnahian-school-website' ); ?>" value="<?php echo esc_attr( $rblock['title_en'] ); ?>">
						</div>
						<div class="dnt-gl-mb-grid">
							<textarea name="dnt_guidelines_rule_blocks[<?php echo esc_attr( $index ); ?>][rules_bn]" rows="4" class="widefat" placeholder="<?php esc_attr_e( 'প্রতি লাইনে একটি নিয়ম লিখুন (বাংলা)', 'devnahian-school-website' ); ?>"><?php echo esc_textarea( $rblock['rules_bn'] ); ?></textarea>
							<textarea name="dnt_guidelines_rule_blocks[<?php echo esc_attr( $index ); ?>][rules_en]" rows="4" class="widefat" placeholder="<?php esc_attr_e( 'One rule per line (English)', 'devnahian-school-website' ); ?>"><?php echo esc_textarea( $rblock['rules_en'] ); ?></textarea>
						</div>
						<button type="button" class="button dnt-gl-remove-item"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button button-secondary" id="dnt-gl-add-rule-block"><?php esc_html_e( '+ নিয়ম ব্লক যুক্ত করুন', 'devnahian-school-website' ); ?></button>

			<hr>

			<p class="dnt-gl-mb-row">
				<label for="dnt_gl_notice_type"><strong><?php esc_html_e( 'বিশেষ বক্সের ধরন', 'devnahian-school-website' ); ?></strong></label>
				<select id="dnt_gl_notice_type" name="dnt_guidelines_notice_type">
					<option value="notice" <?php selected( $data['notice_type'], 'notice' ); ?>><?php esc_html_e( 'নির্দেশিকা / অনুরোধ (Notice Box)', 'devnahian-school-website' ); ?></option>
					<option value="warning" <?php selected( $data['notice_type'], 'warning' ); ?>><?php esc_html_e( 'বিশেষ সতর্কতা / নিষেধাজ্ঞা (Warning Box)', 'devnahian-school-website' ); ?></option>
				</select>
			</p>

			<div class="dnt-gl-mb-grid dnt-gl-mb-row">
				<div>
					<label for="dnt_gl_notice_heading_bn"><strong><?php esc_html_e( 'বিশেষ বক্স শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_gl_notice_heading_bn" name="dnt_guidelines_notice_heading_bn" class="widefat" value="<?php echo esc_attr( $data['notice_heading_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_gl_notice_heading_en"><strong><?php esc_html_e( 'Notice/Warning Heading (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_gl_notice_heading_en" name="dnt_guidelines_notice_heading_en" class="widefat" value="<?php echo esc_attr( $data['notice_heading_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-gl-mb-grid dnt-gl-mb-row">
				<div>
					<label for="dnt_gl_notice_text_bn"><strong><?php esc_html_e( 'বিশেষ বক্স বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<textarea id="dnt_gl_notice_text_bn" name="dnt_guidelines_notice_text_bn" rows="3" class="widefat"><?php echo esc_textarea( $data['notice_text_bn'] ); ?></textarea>
				</div>
				<div>
					<label for="dnt_gl_notice_text_en"><strong><?php esc_html_e( 'Notice/Warning Description (English)', 'devnahian-school-website' ); ?></strong></label>
					<textarea id="dnt_gl_notice_text_en" name="dnt_guidelines_notice_text_en" rows="3" class="widefat"><?php echo esc_textarea( $data['notice_text_en'] ); ?></textarea>
				</div>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_guidelines_metabox' ) ) {
	/**
	 * Save bilingual Template Guidelines meta box fields.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_save_template_guidelines_metabox( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST['devnahian_template_guidelines_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_guidelines_nonce'] ) ), 'devnahian_save_template_guidelines_meta_action' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		if ( ! devnahian_is_guidelines_template_assigned( $post_id ) ) {
			return;
		}

		$banner_bg           = isset( $_POST['dnt_guidelines_banner_bg'] ) ? esc_url_raw( wp_unslash( $_POST['dnt_guidelines_banner_bg'] ) ) : '';
		$page_title_bn       = isset( $_POST['dnt_guidelines_page_title_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_guidelines_page_title_bn'] ) ) : '';
		$page_title_en       = isset( $_POST['dnt_guidelines_page_title_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_guidelines_page_title_en'] ) ) : '';
		$breadcrumb_label_bn = isset( $_POST['dnt_guidelines_breadcrumb_label_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_guidelines_breadcrumb_label_bn'] ) ) : '';
		$breadcrumb_label_en = isset( $_POST['dnt_guidelines_breadcrumb_label_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_guidelines_breadcrumb_label_en'] ) ) : '';
		$intro_heading_bn    = isset( $_POST['dnt_guidelines_intro_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_guidelines_intro_heading_bn'] ) ) : '';
		$intro_heading_en    = isset( $_POST['dnt_guidelines_intro_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_guidelines_intro_heading_en'] ) ) : '';
		$intro_text_bn       = isset( $_POST['dnt_guidelines_intro_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_guidelines_intro_text_bn'] ) ) : '';
		$intro_text_en       = isset( $_POST['dnt_guidelines_intro_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_guidelines_intro_text_en'] ) ) : '';
		$notice_heading_bn   = isset( $_POST['dnt_guidelines_notice_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_guidelines_notice_heading_bn'] ) ) : '';
		$notice_heading_en   = isset( $_POST['dnt_guidelines_notice_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_guidelines_notice_heading_en'] ) ) : '';
		$notice_text_bn      = isset( $_POST['dnt_guidelines_notice_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_guidelines_notice_text_bn'] ) ) : '';
		$notice_text_en      = isset( $_POST['dnt_guidelines_notice_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_guidelines_notice_text_en'] ) ) : '';
		$raw_notice_type     = isset( $_POST['dnt_guidelines_notice_type'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_guidelines_notice_type'] ) ) : 'notice';
		$notice_type         = ( 'warning' === $raw_notice_type ) ? 'warning' : 'notice';

		update_post_meta( $post_id, '_dnt_guidelines_banner_bg', $banner_bg );
		update_post_meta( $post_id, '_dnt_guidelines_page_title_bn', $page_title_bn );
		update_post_meta( $post_id, '_dnt_guidelines_page_title_en', $page_title_en );
		update_post_meta( $post_id, '_dnt_guidelines_breadcrumb_label_bn', $breadcrumb_label_bn );
		update_post_meta( $post_id, '_dnt_guidelines_breadcrumb_label_en', $breadcrumb_label_en );
		update_post_meta( $post_id, '_dnt_guidelines_intro_heading_bn', $intro_heading_bn );
		update_post_meta( $post_id, '_dnt_guidelines_intro_heading_en', $intro_heading_en );
		update_post_meta( $post_id, '_dnt_guidelines_intro_text_bn', $intro_text_bn );
		update_post_meta( $post_id, '_dnt_guidelines_intro_text_en', $intro_text_en );
		update_post_meta( $post_id, '_dnt_guidelines_notice_heading_bn', $notice_heading_bn );
		update_post_meta( $post_id, '_dnt_guidelines_notice_heading_en', $notice_heading_en );
		update_post_meta( $post_id, '_dnt_guidelines_notice_text_bn', $notice_text_bn );
		update_post_meta( $post_id, '_dnt_guidelines_notice_text_en', $notice_text_en );
		update_post_meta( $post_id, '_dnt_guidelines_notice_type', $notice_type );

		$clean_grid_blocks = array();
		if ( isset( $_POST['dnt_guidelines_grid_blocks'] ) && is_array( $_POST['dnt_guidelines_grid_blocks'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_guidelines_grid_blocks'] ) as $block ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $block ) ) {
					continue;
				}
				$title_bn = isset( $block['title_bn'] ) ? sanitize_text_field( (string) $block['title_bn'] ) : '';
				$title_en = isset( $block['title_en'] ) ? sanitize_text_field( (string) $block['title_en'] ) : '';
				$items_bn = isset( $block['items_bn'] ) ? sanitize_textarea_field( (string) $block['items_bn'] ) : '';
				$items_en = isset( $block['items_en'] ) ? sanitize_textarea_field( (string) $block['items_en'] ) : '';

				if ( '' !== $title_bn || '' !== $title_en || '' !== $items_bn || '' !== $items_en ) {
					$clean_grid_blocks[] = array(
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'items_bn' => $items_bn,
						'items_en' => $items_en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_guidelines_grid_blocks', $clean_grid_blocks );

		$clean_rule_blocks = array();
		if ( isset( $_POST['dnt_guidelines_rule_blocks'] ) && is_array( $_POST['dnt_guidelines_rule_blocks'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_guidelines_rule_blocks'] ) as $rblock ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $rblock ) ) {
					continue;
				}
				$title_bn = isset( $rblock['title_bn'] ) ? sanitize_text_field( (string) $rblock['title_bn'] ) : '';
				$title_en = isset( $rblock['title_en'] ) ? sanitize_text_field( (string) $rblock['title_en'] ) : '';
				$rules_bn = isset( $rblock['rules_bn'] ) ? sanitize_textarea_field( (string) $rblock['rules_bn'] ) : '';
				$rules_en = isset( $rblock['rules_en'] ) ? sanitize_textarea_field( (string) $rblock['rules_en'] ) : '';

				if ( '' !== $title_bn || '' !== $title_en || '' !== $rules_bn || '' !== $rules_en ) {
					$clean_rule_blocks[] = array(
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'rules_bn' => $rules_bn,
						'rules_en' => $rules_en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_guidelines_rule_blocks', $clean_rule_blocks );
	}
	add_action( 'save_post_page', 'devnahian_save_template_guidelines_metabox' );
}

$guidelines_id   = get_queried_object_id();
$guidelines_data = devnahian_get_template_guidelines_meta( $guidelines_id );

$active_page_title       = devnahian_get_guidelines_bilingual_val( $guidelines_data['page_title_bn'], $guidelines_data['page_title_en'] );
$active_breadcrumb_label = devnahian_get_guidelines_bilingual_val( $guidelines_data['breadcrumb_label_bn'], $guidelines_data['breadcrumb_label_en'] );
$active_intro_heading    = devnahian_get_guidelines_bilingual_val( $guidelines_data['intro_heading_bn'], $guidelines_data['intro_heading_en'] );
$active_intro_text       = devnahian_get_guidelines_bilingual_val( $guidelines_data['intro_text_bn'], $guidelines_data['intro_text_en'] );
$active_notice_heading   = devnahian_get_guidelines_bilingual_val( $guidelines_data['notice_heading_bn'], $guidelines_data['notice_heading_en'] );
$active_notice_text      = devnahian_get_guidelines_bilingual_val( $guidelines_data['notice_text_bn'], $guidelines_data['notice_text_en'] );

$guidelines_inline_css = '.dnt-breadcrumb-sep svg{opacity:0.7;}.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}.dnt-gl-card-list{list-style:none;padding:0;margin:12px 0 0 0;}.dnt-gl-card-list li{margin-bottom:8px;}.dnt-gl-card-list li:last-child{margin-bottom:0;}';
if ( '' !== $guidelines_data['banner_bg'] ) {
	$guidelines_inline_css .= sprintf(
		'.dnt-guidelines-banner{background-image:url("%1$s");background-size:cover;background-position:center;}',
		esc_url( $guidelines_data['banner_bg'] )
	);
}
wp_add_inline_style( 'devnahian-main-style', $guidelines_inline_css );

get_header();
?>
	<?php if ( '' !== $active_page_title || '' !== $active_breadcrumb_label || '' !== $guidelines_data['banner_bg'] ) : ?>
		<section class="dnt-page-banner dnt-guidelines-banner">
			<div class="dnt-container">
				<?php if ( '' !== $active_page_title ) : ?>
					<h1 class="dnt-page-title"><?php echo esc_html( $active_page_title ); ?></h1>
				<?php endif; ?>

				<?php if ( '' !== $active_breadcrumb_label ) : ?>
					<div class="dnt-breadcrumb">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'প্রথম পাতা', 'devnahian-school-website' ); ?>">
							<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
								<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
							</svg>
						</a>
						<span class="dnt-breadcrumb-sep">
							<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" aria-hidden="true">
								<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
							</svg>
						</span>
						<span class="dnt-breadcrumb-current"><?php echo esc_html( $active_breadcrumb_label ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">

				<?php if ( '' !== $active_intro_heading ) : ?>
					<h2 class="dnt-section-heading">
						<i class="fa-solid fa-circle-info" aria-hidden="true"></i>
						<?php echo esc_html( $active_intro_heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( '' !== $active_intro_text ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $active_intro_text ) ) ); ?>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $guidelines_data['grid_blocks'] ) ) : ?>
					<div class="dnt-uniform-grid">
						<?php
						foreach ( $guidelines_data['grid_blocks'] as $block ) :
							$b_title = devnahian_get_guidelines_bilingual_val( $block['title_bn'], $block['title_en'] );
							$b_items = devnahian_get_guidelines_bilingual_val( $block['items_bn'], $block['items_en'] );
							$lines   = preg_split( '/\r\n|\r|\n/', (string) $b_items );
							?>
							<div class="dnt-uniform-box">
								<?php if ( '' !== $b_title ) : ?>
									<div class="dnt-box-title">
										<i class="fa-solid fa-list-check" aria-hidden="true"></i>
										<span><?php echo esc_html( $b_title ); ?></span>
									</div>
								<?php endif; ?>

								<?php if ( is_array( $lines ) && ! empty( $lines ) ) : ?>
									<ul class="dnt-gl-card-list">
										<?php
										foreach ( $lines as $line ) :
											$line_clean = sanitize_text_field( trim( (string) $line ) );
											if ( '' === $line_clean ) {
												continue;
											}
											?>
											<li><i class="fa-solid fa-circle" aria-hidden="true"></i> <?php echo esc_html( $line_clean ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $guidelines_data['rule_blocks'] ) ) : ?>
					<?php
					foreach ( $guidelines_data['rule_blocks'] as $rblock ) :
						$r_title = devnahian_get_guidelines_bilingual_val( $rblock['title_bn'], $rblock['title_en'] );
						$r_rules = devnahian_get_guidelines_bilingual_val( $rblock['rules_bn'], $rblock['rules_en'] );
						$rlines  = preg_split( '/\r\n|\r|\n/', (string) $r_rules );
						?>
						<div class="dnt-rule-block">
							<?php if ( '' !== $r_title ) : ?>
								<div class="dnt-rule-block-header">
									<i class="fa-solid fa-gavel" aria-hidden="true"></i>
									<span><?php echo esc_html( $r_title ); ?></span>
								</div>
							<?php endif; ?>

							<?php if ( is_array( $rlines ) && ! empty( $rlines ) ) : ?>
								<ul>
									<?php
									foreach ( $rlines as $rline ) :
										$rline_clean = sanitize_text_field( trim( (string) $rline ) );
										if ( '' === $rline_clean ) {
											continue;
										}
										?>
										<li><?php echo esc_html( $rline_clean ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>

				<?php if ( '' !== $active_notice_heading || '' !== $active_notice_text ) : ?>
					<?php $box_class = ( 'warning' === $guidelines_data['notice_type'] ) ? 'dnt-warning-block' : 'dnt-notice-block'; ?>
					<div class="<?php echo esc_attr( $box_class ); ?>">
						<?php if ( '' !== $active_notice_heading ) : ?>
							<h4><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <?php echo esc_html( $active_notice_heading ); ?></h4>
						<?php endif; ?>
						<?php if ( '' !== $active_notice_text ) : ?>
							<p><?php echo wp_kses_post( nl2br( esc_html( $active_notice_text ) ) ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>