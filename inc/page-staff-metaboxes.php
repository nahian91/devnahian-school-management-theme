<?php
/**
 * Bilingual Template Staff Metaboxes (Auto Category Detection + 4 Pre-defined Categories + Language Mode)
 * File: inc/page-staff-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_staff_mb_get_lang_mode' ) ) {
	/**
	 * Resolve active site language mode ('both', 'bn_only', or 'en_only').
	 *
	 * @return string
	 */
	function devnahian_staff_mb_get_lang_mode() {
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

if ( ! function_exists( 'devnahian_get_predefined_staff_categories' ) ) {
	/**
	 * Four pre-defined staff categories ready automatically when Template Staff loads.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	function devnahian_get_predefined_staff_categories() {
		return array(
			'Teacher (School)'  => array(
				'key'      => 'teacher_school',
				'db_value' => 'Teacher (School)',
				'label_bn' => 'স্কুল শিক্ষক',
				'label_en' => 'School Teachers',
				'keywords' => array( 'teacher-school', 'teachers-school', 'school-teacher', 'teacher_school', 'school', 'স্কুল' ),
			),
			'Teacher (College)' => array(
				'key'      => 'teacher_college',
				'db_value' => 'Teacher (College)',
				'label_bn' => 'কলেজ শিক্ষক',
				'label_en' => 'College Teachers',
				'keywords' => array( 'teacher-college', 'teachers-college', 'college-teacher', 'teacher_college', 'college', 'কলেজ' ),
			),
			'Officer'           => array(
				'key'      => 'officer',
				'db_value' => 'Officer',
				'label_bn' => 'প্রশাসনিক কর্মকর্তা',
				'label_en' => 'Administrative Officers',
				'keywords' => array( 'officer', 'officers', 'admin', 'অফিসার', 'কর্মকর্তা', 'প্রশাসনিক' ),
			),
			'Staff'             => array(
				'key'      => 'staff',
				'db_value' => 'Staff',
				'label_bn' => 'সাধারণ স্টাফ',
				'label_en' => 'General Staff',
				'keywords' => array( 'staff', 'general-staff', 'স্টাফ', 'কর্মচারী', 'সাধারণ' ),
			),
		);
	}
}

if ( ! function_exists( 'devnahian_normalize_staff_category_value' ) ) {
	/**
	 * Normalize a saved or queried category key/label to standard staff_type value.
	 *
	 * @param string $raw_val Input value.
	 * @return string
	 */
	function devnahian_normalize_staff_category_value( $raw_val ) {
		$val = trim( (string) $raw_val );
		if ( '' === $val ) {
			return '';
		}
		if ( 'all' === strtolower( $val ) ) {
			return 'all';
		}

		$categories = devnahian_get_predefined_staff_categories();
		foreach ( $categories as $db_type => $meta ) {
			if ( strtolower( $db_type ) === strtolower( $val ) || strtolower( (string) $meta['key'] ) === strtolower( $val ) ) {
				return $db_type;
			}
		}

		return $val;
	}
}

if ( ! function_exists( 'devnahian_is_staff_directory_template_assigned' ) ) {
	/**
	 * Check if Template Staff is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_staff_directory_template_assigned( $post_id ) {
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
				'template-staff.php',
				'template-staff-directory.php',
				'teachers-school.php',
				'teachers-college.php',
				'offices-list.php',
				'staff-list.php',
			),
			true
		);
	}
}

if ( ! function_exists( 'devnahian_get_staff_dir_bilingual_val' ) ) {
	/**
	 * Pick value based on active language (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_staff_dir_bilingual_val( $bn_val, $en_val ) {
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

if ( ! function_exists( 'devnahian_resolve_staff_type_for_page' ) ) {
	/**
	 * Auto-resolve one of the 4 pre-defined staff categories from query, meta, or page slug/title.
	 *
	 * @param int $post_id Page ID.
	 * @return string
	 */
	function devnahian_resolve_staff_type_for_page( $post_id ) {
		if ( isset( $_GET['type'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$q_type = devnahian_normalize_staff_category_value( sanitize_text_field( wp_unslash( $_GET['type'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( '' !== $q_type ) {
				return $q_type;
			}
		}

		$saved_type = get_post_meta( absint( $post_id ), '_dnt_staff_dir_staff_type', true );
		$saved_type = is_string( $saved_type ) ? devnahian_normalize_staff_category_value( $saved_type ) : '';
		if ( '' !== $saved_type ) {
			return $saved_type;
		}

		$post = get_post( absint( $post_id ) );
		if ( ! $post ) {
			return '';
		}

		$haystack   = strtolower( (string) $post->post_name . ' ' . (string) $post->post_title );
		$categories = devnahian_get_predefined_staff_categories();

		foreach ( $categories as $db_type => $cat_meta ) {
			foreach ( (array) $cat_meta['keywords'] as $kw ) {
				if ( '' !== $kw && false !== strpos( $haystack, strtolower( (string) $kw ) ) ) {
					return $db_type;
				}
			}
		}

		return '';
	}
}

if ( ! function_exists( 'devnahian_get_template_staff_directory_meta' ) ) {
	/**
	 * Retrieve saved bilingual Template Staff meta values with automatic category resolution.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, string>
	 */
	function devnahian_get_template_staff_directory_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'heading_bn'       => '',
			'heading_en'       => '',
			'intro_text_bn'    => '',
			'intro_text_en'    => '',
			'staff_type'       => '',
			'empty_message_bn' => '',
			'empty_message_en' => '',
		);

		if ( ! $post_id ) {
			return $empty;
		}

		return array(
			'heading_bn'       => (string) sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_staff_dir_heading_bn', true ) ),
			'heading_en'       => (string) sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_staff_dir_heading_en', true ) ),
			'intro_text_bn'    => (string) sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_staff_dir_intro_text_bn', true ) ),
			'intro_text_en'    => (string) sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_staff_dir_intro_text_en', true ) ),
			'staff_type'       => devnahian_resolve_staff_type_for_page( $post_id ),
			'empty_message_bn' => (string) sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_staff_dir_empty_message_bn', true ) ),
			'empty_message_en' => (string) sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_staff_dir_empty_message_en', true ) ),
		);
	}
}

if ( ! function_exists( 'devnahian_add_template_staff_directory_metabox' ) ) {
	/**
	 * Register meta box when Template Staff is assigned to the page.
	 */
	function devnahian_add_template_staff_directory_metabox() {
		$post_id = 0;
		if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_id = absint( wp_unslash( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		} elseif ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$post_id = absint( wp_unslash( $_POST['post_ID'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		if ( ! devnahian_is_staff_directory_template_assigned( $post_id ) ) {
			return;
		}

		add_meta_box(
			'devnahian_template_staff_directory_metabox',
			__( 'স্টাফ পেইজ সেটিংস — Template Staff (বাংলা / English)', 'devnahian-school-website' ),
			'devnahian_render_template_staff_directory_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes_page', 'devnahian_add_template_staff_directory_metabox' );
}

if ( ! function_exists( 'devnahian_enqueue_template_staff_directory_admin_assets' ) ) {
	/**
	 * Enqueue admin inline styles for Template Staff metabox.
	 *
	 * @param string $hook Current admin screen hook.
	 */
	function devnahian_enqueue_template_staff_directory_admin_assets( $hook ) {
		if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
			return;
		}

		$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! devnahian_is_staff_directory_template_assigned( $post_id ) ) {
			return;
		}

		$admin_css = '.dnt-sd-mb{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;padding:4px 0;}.dnt-sd-mb-box{background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:14px 16px;margin-bottom:14px;}.dnt-sd-mb-box-title{margin:0 0 12px 0;padding-bottom:8px;border-bottom:1px solid #e2e8f0;font-size:13.5px;font-weight:700;color:#0f172a;}.dnt-sd-mb-row{margin-bottom:12px;}.dnt-sd-mb-row:last-child{margin-bottom:0;}.dnt-sd-mb-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}.dnt-sd-mb-grid.is-single{grid-template-columns:1fr;}.dnt-sd-lang-col{background:#ffffff;border:1px solid #e2e8f0;border-radius:6px;padding:12px;}.dnt-sd-pill{display:inline-block;font-size:11px;font-weight:700;padding:2px 9px;border-radius:999px;margin-bottom:10px;}.dnt-sd-pill-bn{background:#dcfce7;color:#166534;}.dnt-sd-pill-en{background:#dbeafe;color:#1e40af;}.dnt-sd-mb label{display:block;font-weight:600;font-size:12.5px;color:#334155;margin-bottom:5px;}.dnt-sd-mb input[type="text"],.dnt-sd-mb select,.dnt-sd-mb textarea{border:1px solid #cbd5e1;border-radius:6px;padding:7px 10px;font-size:13px;background:#ffffff;box-sizing:border-box;}.dnt-sd-cat-pills{display:flex;flex-wrap:wrap;gap:6px;margin-top:8px;}.dnt-sd-cat-pill{background:#f1f5f9;border:1px solid #cbd5e1;color:#334155;padding:3px 9px;border-radius:999px;font-size:11.5px;font-weight:600;}.dnt-sd-cat-pill.is-active{background:#006a4e;border-color:#006a4e;color:#fff;}@media (max-width:782px){.dnt-sd-mb-grid{grid-template-columns:1fr;}}';
		wp_add_inline_style( 'wp-admin', $admin_css );
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_template_staff_directory_admin_assets' );
}

if ( ! function_exists( 'devnahian_render_template_staff_directory_metabox' ) ) {
	/**
	 * Render bilingual Template Staff meta box fields respecting site language mode.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_staff_directory_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_staff_directory_meta_action', 'devnahian_template_staff_directory_nonce' );
		$lang_mode  = devnahian_staff_mb_get_lang_mode();
		$show_bn    = ( 'en_only' !== $lang_mode );
		$show_en    = ( 'bn_only' !== $lang_mode );
		$saved_type = devnahian_normalize_staff_category_value( (string) get_post_meta( $post->ID, '_dnt_staff_dir_staff_type', true ) );
		$resolved   = devnahian_resolve_staff_type_for_page( $post->ID );
		$data       = devnahian_get_template_staff_directory_meta( $post->ID );
		$categories = devnahian_get_predefined_staff_categories();
		?>
		<div class="dnt-sd-mb">
			<div class="dnt-sd-mb-box">
				<h4 class="dnt-sd-mb-box-title"><?php esc_html_e( '১. স্টাফ ক্যাটাগরি নির্বাচন (Staff Category)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-sd-mb-row">
					<label for="dnt_sd_staff_type"><?php esc_html_e( 'এই পেইজে কোন ক্যাটাগরির স্টাফ লোড হবে?', 'devnahian-school-website' ); ?></label>
					<select id="dnt_sd_staff_type" name="dnt_staff_dir_staff_type" class="widefat">
						<option value="" <?php selected( $saved_type, '' ); ?>><?php esc_html_e( '-- স্বয়ংক্রিয় (Auto Detect from Page Slug / Title) --', 'devnahian-school-website' ); ?></option>
						<?php foreach ( $categories as $db_type => $cat_meta ) : ?>
							<option value="<?php echo esc_attr( $db_type ); ?>" <?php selected( $saved_type, $db_type ); ?>>
								<?php echo esc_html( $cat_meta['label_bn'] . ' / ' . $cat_meta['label_en'] . ' (' . $db_type . ')' ); ?>
							</option>
						<?php endforeach; ?>
						<option value="all" <?php selected( $saved_type, 'all' ); ?>><?php esc_html_e( 'সকল সক্রিয় স্টাফ / All Active Staff (all)', 'devnahian-school-website' ); ?></option>
					</select>
					<div class="dnt-sd-cat-pills">
						<?php foreach ( $categories as $db_type => $cat_meta ) : ?>
							<?php $is_cur = ( $resolved === $db_type ); ?>
							<span class="dnt-sd-cat-pill <?php echo $is_cur ? 'is-active' : ''; ?>">
								<?php echo esc_html( $cat_meta['label_bn'] . ' (' . $db_type . ')' ); ?>
							</span>
						<?php endforeach; ?>
					</div>
				</div>
			</div>

			<div class="dnt-sd-mb-box">
				<h4 class="dnt-sd-mb-box-title"><?php esc_html_e( '২. সেকশন শিরোনাম ও পরিচিতি', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-sd-mb-grid <?php echo ( $show_bn && $show_en ) ? '' : 'is-single'; ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-sd-lang-col">
							<?php if ( $show_en ) : ?>
								<span class="dnt-sd-pill dnt-sd-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-sd-mb-row">
								<label for="dnt_sd_heading_bn"><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" id="dnt_sd_heading_bn" name="dnt_staff_dir_heading_bn" class="widefat" value="<?php echo esc_attr( $data['heading_bn'] ); ?>">
							</div>
							<div class="dnt-sd-mb-row">
								<label for="dnt_sd_intro_text_bn"><?php esc_html_e( 'পরিচিতি বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea id="dnt_sd_intro_text_bn" name="dnt_staff_dir_intro_text_bn" rows="3" class="widefat"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea>
							</div>
							<div class="dnt-sd-mb-row">
								<label for="dnt_sd_empty_bn"><?php esc_html_e( 'তথ্য না থাকলে বার্তা (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" id="dnt_sd_empty_bn" name="dnt_staff_dir_empty_message_bn" class="widefat" value="<?php echo esc_attr( $data['empty_message_bn'] ); ?>">
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_staff_dir_heading_bn" value="<?php echo esc_attr( $data['heading_bn'] ); ?>">
						<input type="hidden" name="dnt_staff_dir_intro_text_bn" value="<?php echo esc_attr( $data['intro_text_bn'] ); ?>">
						<input type="hidden" name="dnt_staff_dir_empty_message_bn" value="<?php echo esc_attr( $data['empty_message_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-sd-lang-col">
							<?php if ( $show_bn ) : ?>
								<span class="dnt-sd-pill dnt-sd-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
							<div class="dnt-sd-mb-row">
								<label for="dnt_sd_heading_en"><?php esc_html_e( 'Section Heading (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" id="dnt_sd_heading_en" name="dnt_staff_dir_heading_en" class="widefat" value="<?php echo esc_attr( $data['heading_en'] ); ?>">
							</div>
							<div class="dnt-sd-mb-row">
								<label for="dnt_sd_intro_text_en"><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></label>
								<textarea id="dnt_sd_intro_text_en" name="dnt_staff_dir_intro_text_en" rows="3" class="widefat"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea>
							</div>
							<div class="dnt-sd-mb-row">
								<label for="dnt_sd_empty_en"><?php esc_html_e( 'Empty State Message (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" id="dnt_sd_empty_en" name="dnt_staff_dir_empty_message_en" class="widefat" value="<?php echo esc_attr( $data['empty_message_en'] ); ?>">
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_staff_dir_heading_en" value="<?php echo esc_attr( $data['heading_en'] ); ?>">
						<input type="hidden" name="dnt_staff_dir_intro_text_en" value="<?php echo esc_attr( $data['intro_text_en'] ); ?>">
						<input type="hidden" name="dnt_staff_dir_empty_message_en" value="<?php echo esc_attr( $data['empty_message_en'] ); ?>">
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_staff_directory_metabox' ) ) {
	/**
	 * Save bilingual Template Staff meta box fields.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_save_template_staff_directory_metabox( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST['devnahian_template_staff_directory_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_staff_directory_nonce'] ) ), 'devnahian_save_template_staff_directory_meta_action' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		if ( ! devnahian_is_staff_directory_template_assigned( $post_id ) ) {
			return;
		}

		$raw_type   = isset( $_POST['dnt_staff_dir_staff_type'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_staff_dir_staff_type'] ) ) : '';
		$staff_type = devnahian_normalize_staff_category_value( $raw_type );

		update_post_meta( $post_id, '_dnt_staff_dir_staff_type', $staff_type );
		update_post_meta( $post_id, '_dnt_staff_dir_heading_bn', isset( $_POST['dnt_staff_dir_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_staff_dir_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_staff_dir_heading_en', isset( $_POST['dnt_staff_dir_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_staff_dir_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_staff_dir_intro_text_bn', isset( $_POST['dnt_staff_dir_intro_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_staff_dir_intro_text_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_staff_dir_intro_text_en', isset( $_POST['dnt_staff_dir_intro_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_staff_dir_intro_text_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_staff_dir_empty_message_bn', isset( $_POST['dnt_staff_dir_empty_message_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_staff_dir_empty_message_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_staff_dir_empty_message_en', isset( $_POST['dnt_staff_dir_empty_message_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_staff_dir_empty_message_en'] ) ) : '' );
	}
	add_action( 'save_post_page', 'devnahian_save_template_staff_directory_metabox' );
}