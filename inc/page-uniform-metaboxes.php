<?php
/**
 * Bilingual Template Student Uniform Metaboxes (Intro, Boys Repeater, Girls Repeater, Winter Guidelines Repeater & Guardian Note)
 * File: inc/page-uniform-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_uniform_mb_get_lang_mode' ) ) {
	/**
	 * Resolve active site language mode ('both', 'bn_only', or 'en_only').
	 *
	 * @return string
	 */
	function devnahian_uniform_mb_get_lang_mode() {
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

if ( ! function_exists( 'devnahian_is_uniform_template_assigned' ) ) {
	/**
	 * Check if Template Student Uniform is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_uniform_template_assigned( $post_id ) {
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
				'template-uniform.php',
				'uniform.php',
				'template-student-uniform.php',
				'student-uniform.php',
			),
			true
		);
	}
}

if ( ! function_exists( 'devnahian_get_uniform_bilingual_val' ) ) {
	/**
	 * Pick value based on current active language (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_uniform_bilingual_val( $bn_val, $en_val ) {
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

if ( ! function_exists( 'devnahian_get_uniform_fa_icons' ) ) {
	/**
	 * Curated Font Awesome 6 Free icons for student uniform items & guidelines.
	 *
	 * @return array<string, string>
	 */
	function devnahian_get_uniform_fa_icons() {
		return array(
			''                         => __( '-- আইকন নির্বাচন করুন (Select Icon) --', 'devnahian-school-website' ),
			'fa-solid fa-circle'       => __( 'Bullet / বৃত্ত আইকন (Circle)', 'devnahian-school-website' ),
			'fa-solid fa-check'        => __( 'Check / টিক চিহ্ন (Check)', 'devnahian-school-website' ),
			'fa-solid fa-shirt'        => __( 'Shirt / শার্ট বা কামিজ (Shirt)', 'devnahian-school-website' ),
			'fa-solid fa-user-tie'     => __( 'Boys Uniform / ছাত্রদের পোশাক (User Tie)', 'devnahian-school-website' ),
			'fa-solid fa-user-nurse'   => __( 'Girls Uniform / ছাত্রীদের পোশাক (User Nurse)', 'devnahian-school-website' ),
			'fa-solid fa-snowflake'    => __( 'Winter Wear / শীতকালীন পোশাক (Snowflake)', 'devnahian-school-website' ),
			'fa-solid fa-id-card'      => __( 'ID Card / পরিচয়পত্র (ID Card)', 'devnahian-school-website' ),
			'fa-solid fa-certificate'  => __( 'Badge & Crest / ব্যাজ ও মনোগ্রাম (Badge)', 'devnahian-school-website' ),
			'fa-solid fa-shoe-prints'  => __( 'Shoes & Socks / জুতো ও মোজা (Shoes)', 'devnahian-school-website' ),
		);
	}
}

if ( ! function_exists( 'devnahian_get_template_uniform_meta' ) ) {
	/**
	 * Retrieve saved bilingual Template Student Uniform meta values.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_uniform_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'intro_heading_bn'  => '',
			'intro_heading_en'  => '',
			'intro_text_bn'     => '',
			'intro_text_en'     => '',
			'boys_title_bn'     => '',
			'boys_title_en'     => '',
			'boys_items'        => array(),
			'girls_title_bn'    => '',
			'girls_title_en'    => '',
			'girls_items'       => array(),
			'winter_heading_bn' => '',
			'winter_heading_en' => '',
			'winter_intro_bn'   => '',
			'winter_intro_en'   => '',
			'winter_items'      => array(),
			'guardian_title_bn' => '',
			'guardian_title_en' => '',
			'guardian_text_bn'  => '',
			'guardian_text_en'  => '',
		);

		if ( ! $post_id ) {
			return $empty;
		}

		$allowed_icons = array_keys( devnahian_get_uniform_fa_icons() );

		$sanitize_items = static function ( $raw_items ) use ( $allowed_icons ) {
			$clean = array();
			if ( ! is_array( $raw_items ) ) {
				return $clean;
			}
			foreach ( $raw_items as $item ) {
				if ( ! is_array( $item ) ) {
					continue;
				}
				$icon     = isset( $item['icon'] ) ? sanitize_text_field( (string) $item['icon'] ) : '';
				$icon     = in_array( $icon, $allowed_icons, true ) ? $icon : '';
				$label_bn = isset( $item['label_bn'] ) ? sanitize_text_field( (string) $item['label_bn'] ) : '';
				$label_en = isset( $item['label_en'] ) ? sanitize_text_field( (string) $item['label_en'] ) : '';
				$desc_bn  = isset( $item['desc_bn'] ) ? sanitize_textarea_field( (string) $item['desc_bn'] ) : '';
				$desc_en  = isset( $item['desc_en'] ) ? sanitize_textarea_field( (string) $item['desc_en'] ) : '';

				if ( '' !== $icon || '' !== $label_bn || '' !== $label_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean[] = array(
						'icon'     => $icon,
						'label_bn' => $label_bn,
						'label_en' => $label_en,
						'desc_bn'  => $desc_bn,
						'desc_en'  => $desc_en,
					);
				}
			}
			return $clean;
		};

		return array(
			'intro_heading_bn'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_intro_heading_bn', true ) ),
			'intro_heading_en'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_intro_heading_en', true ) ),
			'intro_text_bn'     => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_uniform_intro_text_bn', true ) ),
			'intro_text_en'     => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_uniform_intro_text_en', true ) ),
			'boys_title_bn'     => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_boys_title_bn', true ) ),
			'boys_title_en'     => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_boys_title_en', true ) ),
			'boys_items'        => $sanitize_items( get_post_meta( $post_id, '_dnt_uniform_boys_items', true ) ),
			'girls_title_bn'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_girls_title_bn', true ) ),
			'girls_title_en'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_girls_title_en', true ) ),
			'girls_items'       => $sanitize_items( get_post_meta( $post_id, '_dnt_uniform_girls_items', true ) ),
			'winter_heading_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_winter_heading_bn', true ) ),
			'winter_heading_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_winter_heading_en', true ) ),
			'winter_intro_bn'   => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_uniform_winter_intro_bn', true ) ),
			'winter_intro_en'   => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_uniform_winter_intro_en', true ) ),
			'winter_items'      => $sanitize_items( get_post_meta( $post_id, '_dnt_uniform_winter_items', true ) ),
			'guardian_title_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_guardian_title_bn', true ) ),
			'guardian_title_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_uniform_guardian_title_en', true ) ),
			'guardian_text_bn'  => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_uniform_guardian_text_bn', true ) ),
			'guardian_text_en'  => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_uniform_guardian_text_en', true ) ),
		);
	}
}

if ( ! function_exists( 'devnahian_add_template_uniform_metabox' ) ) {
	/**
	 * Register meta box only when Template Student Uniform is assigned to the page.
	 */
	function devnahian_add_template_uniform_metabox() {
		$post_id = 0;
		if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_id = absint( wp_unslash( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		} elseif ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$post_id = absint( wp_unslash( $_POST['post_ID'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		if ( ! devnahian_is_uniform_template_assigned( $post_id ) ) {
			return;
		}

		add_meta_box(
			'devnahian_template_uniform_metabox',
			__( 'শিক্ষার্থীদের ইউনিফর্ম সেটিংস — Template Student Uniform (বাংলা / English)', 'devnahian-school-website' ),
			'devnahian_render_template_uniform_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes_page', 'devnahian_add_template_uniform_metabox' );
}

if ( ! function_exists( 'devnahian_enqueue_uniform_admin_assets' ) ) {
	/**
	 * Enqueue Font Awesome 6 Free on Template Student Uniform page edit screen.
	 *
	 * @param string $hook_suffix Current admin screen hook.
	 */
	function devnahian_enqueue_uniform_admin_assets( $hook_suffix ) {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! devnahian_is_uniform_template_assigned( $post_id ) ) {
			return;
		}

		wp_enqueue_style(
			'devnahian-fontawesome-admin',
			'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
			array(),
			'6.5.2'
		);
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_uniform_admin_assets' );
}

if ( ! function_exists( 'devnahian_render_uniform_repeater_section' ) ) {
	/**
	 * Render a reusable bilingual repeater block with Font Awesome icon picker.
	 *
	 * @param array<string, mixed> $args Section configuration.
	 */
	function devnahian_render_uniform_repeater_section( $args ) {
		$list_id      = (string) $args['list_id'];
		$add_btn_id   = (string) $args['add_btn_id'];
		$item_class   = (string) $args['item_class'];
		$name_prefix  = (string) $args['name_prefix'];
		$badge_label  = (string) $args['badge_label'];
		$add_label    = (string) $args['add_label'];
		$default_icon = (string) $args['default_icon'];
		$items        = (array) $args['items'];
		$icons        = (array) $args['icons'];
		$show_bn      = (bool) $args['show_bn'];
		$show_en      = (bool) $args['show_en'];
		$is_single    = (bool) $args['is_single'];
		?>
		<div id="<?php echo esc_attr( $list_id ); ?>">
			<?php foreach ( $items as $index => $item ) : ?>
				<?php $icon_val = ! empty( $item['icon'] ) ? (string) $item['icon'] : $default_icon; ?>
				<div class="dnt-un-card <?php echo esc_attr( $item_class ); ?>">
					<div class="dnt-un-card-top">
						<span class="dnt-un-badge"><?php echo esc_html( sprintf( $badge_label, $index + 1 ) ); ?></span>
						<div class="dnt-un-icon-picker">
							<span class="dnt-un-icon-preview">
								<i class="<?php echo esc_attr( $icon_val ); ?>"></i>
							</span>
							<div class="dnt-un-field" style="flex:1;margin:0;">
								<label><?php esc_html_e( 'আইকন নির্বাচন করুন (Font Awesome)', 'devnahian-school-website' ); ?></label>
								<select name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( $index ); ?>][icon]" class="dnt-un-icon-select">
									<?php foreach ( $icons as $class_val => $label_text ) : ?>
										<option value="<?php echo esc_attr( $class_val ); ?>" <?php selected( $item['icon'], $class_val ); ?>>
											<?php echo esc_html( $label_text ); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>
						<button type="button" class="button dnt-un-btn-del dnt-un-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
					</div>

					<div class="dnt-un-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
						<?php if ( $show_bn ) : ?>
							<div class="dnt-un-lang-col">
								<?php if ( $show_en ) : ?>
									<span class="dnt-un-pill dnt-un-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
								<?php endif; ?>
								<div class="dnt-un-field">
									<label><?php esc_html_e( 'শিরোনাম / লেবেল (বাংলা)', 'devnahian-school-website' ); ?></label>
									<input type="text" name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( $index ); ?>][label_bn]" value="<?php echo esc_attr( $item['label_bn'] ); ?>">
								</div>
								<div class="dnt-un-field">
									<label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
									<textarea name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( $index ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $item['desc_bn'] ); ?></textarea>
								</div>
							</div>
						<?php else : ?>
							<input type="hidden" name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( $index ); ?>][label_bn]" value="<?php echo esc_attr( $item['label_bn'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( $index ); ?>][desc_bn]" value="<?php echo esc_attr( $item['desc_bn'] ); ?>">
						<?php endif; ?>

						<?php if ( $show_en ) : ?>
							<div class="dnt-un-lang-col">
								<?php if ( $show_bn ) : ?>
									<span class="dnt-un-pill dnt-un-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
								<?php endif; ?>
								<div class="dnt-un-field">
									<label><?php esc_html_e( 'Label / Title (English)', 'devnahian-school-website' ); ?></label>
									<input type="text" name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( $index ); ?>][label_en]" value="<?php echo esc_attr( $item['label_en'] ); ?>">
								</div>
								<div class="dnt-un-field">
									<label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label>
									<textarea name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( $index ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $item['desc_en'] ); ?></textarea>
								</div>
							</div>
						<?php else : ?>
							<input type="hidden" name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( $index ); ?>][label_en]" value="<?php echo esc_attr( $item['label_en'] ); ?>">
							<input type="hidden" name="<?php echo esc_attr( $name_prefix ); ?>[<?php echo esc_attr( $index ); ?>][desc_en]" value="<?php echo esc_attr( $item['desc_en'] ); ?>">
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button dnt-un-btn-add" id="<?php echo esc_attr( $add_btn_id ); ?>"><?php echo esc_html( $add_label ); ?></button>
		<?php
	}
}

if ( ! function_exists( 'devnahian_render_template_uniform_metabox' ) ) {
	/**
	 * Render bilingual Template Student Uniform meta box fields and repeaters.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_uniform_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_uniform_meta_action', 'devnahian_template_uniform_nonce' );
		$lang_mode = devnahian_uniform_mb_get_lang_mode();
		$show_bn   = ( 'en_only' !== $lang_mode );
		$show_en   = ( 'bn_only' !== $lang_mode );
		$is_single = ! ( $show_bn && $show_en );
		$data      = devnahian_get_template_uniform_meta( $post->ID );
		$icons     = devnahian_get_uniform_fa_icons();
		$options   = '';
		foreach ( $icons as $class_val => $label_text ) {
			$options .= sprintf( '<option value="%s">%s</option>', esc_attr( $class_val ), esc_html( $label_text ) );
		}
		?>
		<style>
			.dnt-un-wrap { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding: 6px 0; }
			.dnt-un-note { background: #ecfdf5; border: 1px solid #a7f3d0; border-left: 4px solid #006a4e; color: #065f46; padding: 10px 14px; border-radius: 6px; font-size: 12.5px; margin-bottom: 16px; }
			.dnt-un-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 18px; }
			.dnt-un-box-title { margin: 0 0 14px 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; font-size: 14px; font-weight: 700; color: #0f172a; }
			.dnt-un-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
			.dnt-un-grid-2.is-single { grid-template-columns: 1fr; }
			.dnt-un-lang-col { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; }
			.dnt-un-pill { display: inline-block; font-size: 11px; font-weight: 700; padding: 2px 9px; border-radius: 999px; margin-bottom: 10px; }
			.dnt-un-pill-bn { background: #dcfce7; color: #166534; }
			.dnt-un-pill-en { background: #dbeafe; color: #1e40af; }
			.dnt-un-field { margin-bottom: 10px; }
			.dnt-un-field:last-child { margin-bottom: 0; }
			.dnt-un-field label { display: block; font-weight: 600; font-size: 12px; color: #334155; margin-bottom: 4px; }
			.dnt-un-field input[type="text"], .dnt-un-field select, .dnt-un-field textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 10px; font-size: 13px; background: #fff; box-sizing: border-box; }
			.dnt-un-card { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px; margin-bottom: 12px; box-shadow: 0 1px 2px rgba(0,0,0,0.03); }
			.dnt-un-card-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding-bottom: 10px; margin-bottom: 12px; border-bottom: 1px solid #f1f5f9; flex-wrap: wrap; }
			.dnt-un-badge { background: #006a4e; color: #fff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 6px; }
			.dnt-un-icon-picker { display: flex; align-items: center; gap: 10px; flex: 1; min-width: 260px; }
			.dnt-un-icon-preview { width: 38px; height: 38px; border-radius: 8px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #006a4e; display: inline-flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0; }
			.dnt-un-btn-add { background: #006a4e !important; border-color: #005a42 !important; color: #fff !important; font-weight: 600 !important; border-radius: 6px !important; padding: 4px 14px !important; }
			.dnt-un-btn-del { color: #dc2626 !important; border-color: #fecaca !important; background: #fef2f2 !important; border-radius: 6px !important; }
			@media screen and (max-width: 782px) { .dnt-un-grid-2 { grid-template-columns: 1fr; } }
		</style>

		<div class="dnt-un-wrap">
			<div class="dnt-un-note">
				<?php esc_html_e( 'নোট: ব্যানার ও ব্রেডক্রাম্ব Appearance → School Settings → পেইজেস থেকে সেট করা থাকলে স্বয়ংক্রিয়ভাবে লোড হবে; খালি থাকলে ডিফল্ট ব্যানার ব্যবহৃত হবে। ডান পাশে Sidebar দেখাবে।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. INTRO SECTION -->
			<div class="dnt-un-box">
				<h4 class="dnt-un-box-title"><?php esc_html_e( '১. ইউনিফর্ম ভূমিকা (বাংলা / English)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-un-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-un-lang-col">
							<?php if ( $show_en ) : ?>
								<span class="dnt-un-pill dnt-un-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-un-field">
								<label><?php esc_html_e( 'ভূমিকা শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_uniform_intro_heading_bn" value="<?php echo esc_attr( $data['intro_heading_bn'] ); ?>">
							</div>
							<div class="dnt-un-field">
								<label><?php esc_html_e( 'ভূমিকা বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_uniform_intro_text_bn" rows="3"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_uniform_intro_heading_bn" value="<?php echo esc_attr( $data['intro_heading_bn'] ); ?>">
						<input type="hidden" name="dnt_uniform_intro_text_bn" value="<?php echo esc_attr( $data['intro_text_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-un-lang-col">
							<?php if ( $show_bn ) : ?>
								<span class="dnt-un-pill dnt-un-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-un-field">
								<label><?php esc_html_e( 'Intro Heading (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_uniform_intro_heading_en" value="<?php echo esc_attr( $data['intro_heading_en'] ); ?>">
							</div>
							<div class="dnt-un-field">
								<label><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_uniform_intro_text_en" rows="3"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_uniform_intro_heading_en" value="<?php echo esc_attr( $data['intro_heading_en'] ); ?>">
						<input type="hidden" name="dnt_uniform_intro_text_en" value="<?php echo esc_attr( $data['intro_text_en'] ); ?>">
					<?php endif; ?>
				</div>
			</div>

			<!-- 2. BOYS UNIFORM REPEATER -->
			<div class="dnt-un-box">
				<h4 class="dnt-un-box-title"><?php esc_html_e( '২. ছাত্রদের পোশাক / Boys Uniform Repeater', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-un-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom: 14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-un-field">
							<label><?php esc_html_e( 'ছাত্রদের বক্স শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_uniform_boys_title_bn" value="<?php echo esc_attr( $data['boys_title_bn'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_uniform_boys_title_bn" value="<?php echo esc_attr( $data['boys_title_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-un-field">
							<label><?php esc_html_e( 'Boys Box Title (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_uniform_boys_title_en" value="<?php echo esc_attr( $data['boys_title_en'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_uniform_boys_title_en" value="<?php echo esc_attr( $data['boys_title_en'] ); ?>">
					<?php endif; ?>
				</div>

				<?php
				devnahian_render_uniform_repeater_section(
					array(
						'list_id'      => 'dnt-un-boys-list',
						'add_btn_id'   => 'dnt-un-add-boys',
						'item_class'   => 'dnt-un-boys-item',
						'name_prefix'  => 'dnt_uniform_boys_items',
						'badge_label'  => __( 'ছাত্রদের আইটেম #%d', 'devnahian-school-website' ),
						'add_label'    => __( '+ ছাত্রদের পোশাকের আইটেম যুক্ত করুন', 'devnahian-school-website' ),
						'default_icon' => 'fa-solid fa-circle',
						'items'        => $data['boys_items'],
						'icons'        => $icons,
						'show_bn'      => $show_bn,
						'show_en'      => $show_en,
						'is_single'    => $is_single,
					)
				);
				?>
			</div>

			<!-- 3. GIRLS UNIFORM REPEATER -->
			<div class="dnt-un-box">
				<h4 class="dnt-un-box-title"><?php esc_html_e( '৩. ছাত্রীদের পোশাক / Girls Uniform Repeater', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-un-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom: 14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-un-field">
							<label><?php esc_html_e( 'ছাত্রীদের বক্স শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_uniform_girls_title_bn" value="<?php echo esc_attr( $data['girls_title_bn'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_uniform_girls_title_bn" value="<?php echo esc_attr( $data['girls_title_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-un-field">
							<label><?php esc_html_e( 'Girls Box Title (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_uniform_girls_title_en" value="<?php echo esc_attr( $data['girls_title_en'] ); ?>">
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_uniform_girls_title_en" value="<?php echo esc_attr( $data['girls_title_en'] ); ?>">
					<?php endif; ?>
				</div>

				<?php
				devnahian_render_uniform_repeater_section(
					array(
						'list_id'      => 'dnt-un-girls-list',
						'add_btn_id'   => 'dnt-un-add-girls',
						'item_class'   => 'dnt-un-girls-item',
						'name_prefix'  => 'dnt_uniform_girls_items',
						'badge_label'  => __( 'ছাত্রীদের আইটেম #%d', 'devnahian-school-website' ),
						'add_label'    => __( '+ ছাত্রীদের পোশাকের আইটেম যুক্ত করুন', 'devnahian-school-website' ),
						'default_icon' => 'fa-solid fa-circle',
						'items'        => $data['girls_items'],
						'icons'        => $icons,
						'show_bn'      => $show_bn,
						'show_en'      => $show_en,
						'is_single'    => $is_single,
					)
				);
				?>
			</div>

			<!-- 4. WINTER & OTHER GUIDELINES REPEATER -->
			<div class="dnt-un-box">
				<h4 class="dnt-un-box-title"><?php esc_html_e( '৪. শীতকালীন পোশাক ও অন্যান্য নির্দেশনা (Repeater)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-un-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom: 14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-un-lang-col">
							<?php if ( $show_en ) : ?>
								<span class="dnt-un-pill dnt-un-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-un-field">
								<label><?php esc_html_e( 'শীতকালীন সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_uniform_winter_heading_bn" value="<?php echo esc_attr( $data['winter_heading_bn'] ); ?>">
							</div>
							<div class="dnt-un-field">
								<label><?php esc_html_e( 'শীতকালীন ভূমিকা বাক্য (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_uniform_winter_intro_bn" rows="2"><?php echo esc_textarea( $data['winter_intro_bn'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_uniform_winter_heading_bn" value="<?php echo esc_attr( $data['winter_heading_bn'] ); ?>">
						<input type="hidden" name="dnt_uniform_winter_intro_bn" value="<?php echo esc_attr( $data['winter_intro_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-un-lang-col">
							<?php if ( $show_bn ) : ?>
								<span class="dnt-un-pill dnt-un-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-un-field">
								<label><?php esc_html_e( 'Winter Section Heading (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_uniform_winter_heading_en" value="<?php echo esc_attr( $data['winter_heading_en'] ); ?>">
							</div>
							<div class="dnt-un-field">
								<label><?php esc_html_e( 'Winter Intro Text (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_uniform_winter_intro_en" rows="2"><?php echo esc_textarea( $data['winter_intro_en'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_uniform_winter_heading_en" value="<?php echo esc_attr( $data['winter_heading_en'] ); ?>">
						<input type="hidden" name="dnt_uniform_winter_intro_en" value="<?php echo esc_attr( $data['winter_intro_en'] ); ?>">
					<?php endif; ?>
				</div>

				<?php
				devnahian_render_uniform_repeater_section(
					array(
						'list_id'      => 'dnt-un-winter-list',
						'add_btn_id'   => 'dnt-un-add-winter',
						'item_class'   => 'dnt-un-winter-item',
						'name_prefix'  => 'dnt_uniform_winter_items',
						'badge_label'  => __( 'নির্দেশনা #%d', 'devnahian-school-website' ),
						'add_label'    => __( '+ নতুন নির্দেশনা যুক্ত করুন', 'devnahian-school-website' ),
						'default_icon' => 'fa-solid fa-check',
						'items'        => $data['winter_items'],
						'icons'        => $icons,
						'show_bn'      => $show_bn,
						'show_en'      => $show_en,
						'is_single'    => $is_single,
					)
				);
				?>
			</div>

			<!-- 5. GUARDIAN REQUEST BOX -->
			<div class="dnt-un-box" style="margin-bottom:0;">
				<h4 class="dnt-un-box-title"><?php esc_html_e( '৫. অভিভাবকদের প্রতি অনুরোধ (Guardian Note)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-un-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-un-lang-col">
							<?php if ( $show_en ) : ?>
								<span class="dnt-un-pill dnt-un-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-un-field">
								<label><?php esc_html_e( 'বক্স শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_uniform_guardian_title_bn" value="<?php echo esc_attr( $data['guardian_title_bn'] ); ?>">
							</div>
							<div class="dnt-un-field">
								<label><?php esc_html_e( 'অনুরোধ বার্তা (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_uniform_guardian_text_bn" rows="3"><?php echo esc_textarea( $data['guardian_text_bn'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_uniform_guardian_title_bn" value="<?php echo esc_attr( $data['guardian_title_bn'] ); ?>">
						<input type="hidden" name="dnt_uniform_guardian_text_bn" value="<?php echo esc_attr( $data['guardian_text_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-un-lang-col">
							<?php if ( $show_bn ) : ?>
								<span class="dnt-un-pill dnt-un-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-un-field">
								<label><?php esc_html_e( 'Box Title (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_uniform_guardian_title_en" value="<?php echo esc_attr( $data['guardian_title_en'] ); ?>">
							</div>
							<div class="dnt-un-field">
								<label><?php esc_html_e( 'Request Note (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_uniform_guardian_text_en" rows="3"><?php echo esc_textarea( $data['guardian_text_en'] ); ?></textarea>
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_uniform_guardian_title_en" value="<?php echo esc_attr( $data['guardian_title_en'] ); ?>">
						<input type="hidden" name="dnt_uniform_guardian_text_en" value="<?php echo esc_attr( $data['guardian_text_en'] ); ?>">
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

			var indices = {
				boys: $('#dnt-un-boys-list .dnt-un-boys-item').length,
				girls: $('#dnt-un-girls-list .dnt-un-girls-item').length,
				winter: $('#dnt-un-winter-list .dnt-un-winter-item').length
			};

			function buildItemCols(namePrefix, i) {
				var html = '<div class="dnt-un-grid-2' + (!(showBn && showEn) ? ' is-single' : '') + '">';
				if (showBn) {
					html += '<div class="dnt-un-lang-col">' +
						(showEn ? '<span class="dnt-un-pill dnt-un-pill-bn">বাংলা (Primary)</span>' : '') +
						'<div class="dnt-un-field"><label>শিরোনাম / লেবেল (বাংলা)</label><input type="text" name="' + namePrefix + '[' + i + '][label_bn]"></div>' +
						'<div class="dnt-un-field"><label>বিবরণ (বাংলা)</label><textarea name="' + namePrefix + '[' + i + '][desc_bn]" rows="2"></textarea></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="' + namePrefix + '[' + i + '][label_bn]" value="">' +
						'<input type="hidden" name="' + namePrefix + '[' + i + '][desc_bn]" value="">';
				}
				if (showEn) {
					html += '<div class="dnt-un-lang-col">' +
						(showBn ? '<span class="dnt-un-pill dnt-un-pill-en">English (Secondary)</span>' : '') +
						'<div class="dnt-un-field"><label>Label / Title (English)</label><input type="text" name="' + namePrefix + '[' + i + '][label_en]"></div>' +
						'<div class="dnt-un-field"><label>Description (English)</label><textarea name="' + namePrefix + '[' + i + '][desc_en]" rows="2"></textarea></div>' +
					'</div>';
				} else {
					html += '<input type="hidden" name="' + namePrefix + '[' + i + '][label_en]" value="">' +
						'<input type="hidden" name="' + namePrefix + '[' + i + '][desc_en]" value="">';
				}
				html += '</div>';
				return html;
			}

			function appendRepeaterCard(cfg) {
				var i = indices[cfg.key]++;
				var num = $(cfg.listSelector + ' ' + cfg.itemSelector).length + 1;
				$(cfg.listSelector).append(
					'<div class="dnt-un-card ' + cfg.itemClass + '">' +
						'<div class="dnt-un-card-top">' +
							'<span class="dnt-un-badge">' + cfg.badgePrefix + ' #' + num + '</span>' +
							'<div class="dnt-un-icon-picker">' +
								'<span class="dnt-un-icon-preview"><i class="' + cfg.defaultIcon + '"></i></span>' +
								'<div class="dnt-un-field" style="flex:1;margin:0;">' +
									'<label>আইকন নির্বাচন করুন (Font Awesome)</label>' +
									'<select name="' + cfg.namePrefix + '[' + i + '][icon]" class="dnt-un-icon-select">' + iconOptionsHtml + '</select>' +
								'</div>' +
							'</div>' +
							'<button type="button" class="button dnt-un-btn-del dnt-un-remove">মুছুন</button>' +
						'</div>' +
						buildItemCols(cfg.namePrefix, i) +
					'</div>'
				);
			}

			$(document).on('change', '.dnt-un-icon-select', function() {
				var cls = $(this).val() || 'fa-solid fa-circle';
				$(this).closest('.dnt-un-icon-picker').find('.dnt-un-icon-preview i').attr('class', cls);
			});

			$('#dnt-un-add-boys').on('click', function() {
				appendRepeaterCard({
					key: 'boys',
					listSelector: '#dnt-un-boys-list',
					itemSelector: '.dnt-un-boys-item',
					itemClass: 'dnt-un-boys-item',
					namePrefix: 'dnt_uniform_boys_items',
					badgePrefix: 'ছাত্রদের আইটেম',
					defaultIcon: 'fa-solid fa-circle'
				});
			});

			$('#dnt-un-add-girls').on('click', function() {
				appendRepeaterCard({
					key: 'girls',
					listSelector: '#dnt-un-girls-list',
					itemSelector: '.dnt-un-girls-item',
					itemClass: 'dnt-un-girls-item',
					namePrefix: 'dnt_uniform_girls_items',
					badgePrefix: 'ছাত্রীদের আইটেম',
					defaultIcon: 'fa-solid fa-circle'
				});
			});

			$('#dnt-un-add-winter').on('click', function() {
				appendRepeaterCard({
					key: 'winter',
					listSelector: '#dnt-un-winter-list',
					itemSelector: '.dnt-un-winter-item',
					itemClass: 'dnt-un-winter-item',
					namePrefix: 'dnt_uniform_winter_items',
					badgePrefix: 'নির্দেশনা',
					defaultIcon: 'fa-solid fa-check'
				});
			});

			$(document).on('click', '.dnt-un-remove', function() {
				$(this).closest('.dnt-un-card').remove();
			});
		});
		</script>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_uniform_metabox' ) ) {
	/**
	 * Save bilingual Template Student Uniform meta box fields only when assigned.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_save_template_uniform_metabox( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST['devnahian_template_uniform_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_uniform_nonce'] ) ), 'devnahian_save_template_uniform_meta_action' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		if ( ! devnahian_is_uniform_template_assigned( $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, '_dnt_uniform_intro_heading_bn', isset( $_POST['dnt_uniform_intro_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_uniform_intro_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_uniform_intro_heading_en', isset( $_POST['dnt_uniform_intro_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_uniform_intro_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_uniform_intro_text_bn', isset( $_POST['dnt_uniform_intro_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_uniform_intro_text_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_uniform_intro_text_en', isset( $_POST['dnt_uniform_intro_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_uniform_intro_text_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_uniform_boys_title_bn', isset( $_POST['dnt_uniform_boys_title_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_uniform_boys_title_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_uniform_boys_title_en', isset( $_POST['dnt_uniform_boys_title_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_uniform_boys_title_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_uniform_girls_title_bn', isset( $_POST['dnt_uniform_girls_title_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_uniform_girls_title_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_uniform_girls_title_en', isset( $_POST['dnt_uniform_girls_title_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_uniform_girls_title_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_uniform_winter_heading_bn', isset( $_POST['dnt_uniform_winter_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_uniform_winter_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_uniform_winter_heading_en', isset( $_POST['dnt_uniform_winter_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_uniform_winter_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_uniform_winter_intro_bn', isset( $_POST['dnt_uniform_winter_intro_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_uniform_winter_intro_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_uniform_winter_intro_en', isset( $_POST['dnt_uniform_winter_intro_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_uniform_winter_intro_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_uniform_guardian_title_bn', isset( $_POST['dnt_uniform_guardian_title_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_uniform_guardian_title_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_uniform_guardian_title_en', isset( $_POST['dnt_uniform_guardian_title_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_uniform_guardian_title_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_uniform_guardian_text_bn', isset( $_POST['dnt_uniform_guardian_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_uniform_guardian_text_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_uniform_guardian_text_en', isset( $_POST['dnt_uniform_guardian_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_uniform_guardian_text_en'] ) ) : '' );

		$allowed_icons = array_keys( devnahian_get_uniform_fa_icons() );

		$clean_group = static function ( $post_key ) use ( $allowed_icons ) {
			$clean = array();
			if ( isset( $_POST[ $post_key ] ) && is_array( $_POST[ $post_key ] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				foreach ( wp_unslash( $_POST[ $post_key ] ) as $item ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
					if ( ! is_array( $item ) ) {
						continue;
					}
					$icon     = isset( $item['icon'] ) ? sanitize_text_field( (string) $item['icon'] ) : '';
					$icon     = in_array( $icon, $allowed_icons, true ) ? $icon : '';
					$label_bn = isset( $item['label_bn'] ) ? sanitize_text_field( (string) $item['label_bn'] ) : '';
					$label_en = isset( $item['label_en'] ) ? sanitize_text_field( (string) $item['label_en'] ) : '';
					$desc_bn  = isset( $item['desc_bn'] ) ? sanitize_textarea_field( (string) $item['desc_bn'] ) : '';
					$desc_en  = isset( $item['desc_en'] ) ? sanitize_textarea_field( (string) $item['desc_en'] ) : '';

					if ( '' !== $icon || '' !== $label_bn || '' !== $label_en || '' !== $desc_bn || '' !== $desc_en ) {
						$clean[] = array(
							'icon'     => $icon,
							'label_bn' => $label_bn,
							'label_en' => $label_en,
							'desc_bn'  => $desc_bn,
							'desc_en'  => $desc_en,
						);
					}
				}
			}
			return $clean;
		};

		update_post_meta( $post_id, '_dnt_uniform_boys_items', $clean_group( 'dnt_uniform_boys_items' ) );
		update_post_meta( $post_id, '_dnt_uniform_girls_items', $clean_group( 'dnt_uniform_girls_items' ) );
		update_post_meta( $post_id, '_dnt_uniform_winter_items', $clean_group( 'dnt_uniform_winter_items' ) );
	}
	add_action( 'save_post_page', 'devnahian_save_template_uniform_metabox' );
}