<?php
/**
 * Bilingual Template Staff Metaboxes (Auto Category Detection + 4 Pre-defined Categories + Language Mode).
 * File: inc/page-staff-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_get_predefined_staff_categories' ) ) {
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
	function devnahian_normalize_staff_category_value( $raw_val ) {
		$val = trim( (string) $raw_val );
		if ( '' === $val ) {
			return '';
		}
		if ( 'all' === strtolower( $val ) ) {
			return 'all';
		}
		foreach ( devnahian_get_predefined_staff_categories() as $db_type => $meta ) {
			if ( strtolower( $db_type ) === strtolower( $val ) || strtolower( (string) $meta['key'] ) === strtolower( $val ) ) {
				return $db_type;
			}
		}
		return $val;
	}
}

if ( ! function_exists( 'devnahian_is_staff_directory_template_assigned' ) ) {
	function devnahian_is_staff_directory_template_assigned( $post_id ) {
		return devnahian_mb_is_template_assigned(
			$post_id,
			array( 'template-staff.php', 'template-staff-directory.php', 'teachers-school.php', 'teachers-college.php', 'offices-list.php', 'staff-list.php' ),
			'staff'
		);
	}
}

if ( ! function_exists( 'devnahian_get_staff_dir_bilingual_val' ) ) {
	function devnahian_get_staff_dir_bilingual_val( $bn_val, $en_val ) {
		return devnahian_mb_pick_bilingual( $bn_val, $en_val );
	}
}

if ( ! function_exists( 'devnahian_resolve_staff_type_for_page' ) ) {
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
		$haystack = strtolower( (string) $post->post_name . ' ' . (string) $post->post_title );
		foreach ( devnahian_get_predefined_staff_categories() as $db_type => $cat_meta ) {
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
	function devnahian_get_template_staff_directory_meta( $post_id ) {
		$post_id = absint( $post_id );
		$empty   = array(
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
			'heading_bn'       => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_staff_dir_heading_bn', true ) ),
			'heading_en'       => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_staff_dir_heading_en', true ) ),
			'intro_text_bn'    => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_staff_dir_intro_text_bn', true ) ),
			'intro_text_en'    => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_staff_dir_intro_text_en', true ) ),
			'staff_type'       => devnahian_resolve_staff_type_for_page( $post_id ),
			'empty_message_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_staff_dir_empty_message_bn', true ) ),
			'empty_message_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_staff_dir_empty_message_en', true ) ),
		);
	}
}

add_action(
	'add_meta_boxes_page',
	static function () {
		if ( devnahian_is_staff_directory_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			add_meta_box(
				'devnahian_template_staff_directory_metabox',
				__( 'স্টাফ পেইজ সেটিংস — Template Staff (বাংলা / English)', 'devnahian-school-website' ),
				'devnahian_render_template_staff_directory_metabox',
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
		if ( in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) && devnahian_is_staff_directory_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			devnahian_mb_enqueue_shared_assets( false, false );
		}
	}
);

function devnahian_render_template_staff_directory_metabox( $post ) {
	wp_nonce_field( 'devnahian_save_template_staff_directory_meta_action', 'devnahian_template_staff_directory_nonce' );
	$lang_mode  = devnahian_mb_get_lang_mode();
	$show_bn    = ( 'en_only' !== $lang_mode );
	$show_en    = ( 'bn_only' !== $lang_mode );
	$grid_cls   = ( $show_bn && $show_en ) ? 'dnt-mb-grid-2' : 'dnt-mb-grid-2 is-single';
	$saved_type = devnahian_normalize_staff_category_value( (string) get_post_meta( $post->ID, '_dnt_staff_dir_staff_type', true ) );
	$resolved   = devnahian_resolve_staff_type_for_page( $post->ID );
	$data       = devnahian_get_template_staff_directory_meta( $post->ID );
	$categories = devnahian_get_predefined_staff_categories();
	?>
	<div class="dnt-mb-wrap">
		<div class="dnt-mb-box">
			<h4 class="dnt-mb-box-title"><?php esc_html_e( '১. স্টাফ ক্যাটাগরি নির্বাচন (Staff Category)', 'devnahian-school-website' ); ?></h4>
			<div class="dnt-mb-field">
				<label for="dnt_sd_staff_type"><?php esc_html_e( 'এই পেইজে কোন ক্যাটাগরির স্টাফ লোড হবে?', 'devnahian-school-website' ); ?></label>
				<select id="dnt_sd_staff_type" name="dnt_staff_dir_staff_type" class="widefat">
					<option value="" <?php selected( $saved_type, '' ); ?>><?php esc_html_e( '-- স্বয়ংক্রিয় (Auto Detect from Page Slug / Title) --', 'devnahian-school-website' ); ?></option>
					<?php foreach ( $categories as $db_type => $cat_meta ) : ?>
						<option value="<?php echo esc_attr( $db_type ); ?>" <?php selected( $saved_type, $db_type ); ?>><?php echo esc_html( $cat_meta['label_bn'] . ' / ' . $cat_meta['label_en'] . ' (' . $db_type . ')' ); ?></option>
					<?php endforeach; ?>
					<option value="all" <?php selected( $saved_type, 'all' ); ?>><?php esc_html_e( 'সকল সক্রিয় স্টাফ / All Active Staff (all)', 'devnahian-school-website' ); ?></option>
				</select>
				<div class="dnt-mb-flex-row dnt-mb-mt-sm">
					<?php foreach ( $categories as $db_type => $cat_meta ) : ?>
						<span class="dnt-mb-pill <?php echo ( $resolved === $db_type ) ? 'dnt-mb-pill-bn' : 'dnt-mb-pill-en'; ?>"><?php echo esc_html( $cat_meta['label_bn'] . ' (' . $db_type . ')' ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

		<div class="dnt-mb-box">
			<h4 class="dnt-mb-box-title"><?php esc_html_e( '২. সেকশন শিরোনাম ও পরিচিতি', 'devnahian-school-website' ); ?></h4>
			<div class="<?php echo esc_attr( $grid_cls ); ?>">
				<?php if ( $show_bn ) : ?>
					<div class="dnt-mb-lang-col">
						<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_staff_dir_heading_bn" value="<?php echo esc_attr( $data['heading_bn'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'পরিচিতি বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_staff_dir_intro_text_bn" rows="3"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'তথ্য না থাকলে বার্তা (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_staff_dir_empty_message_bn" value="<?php echo esc_attr( $data['empty_message_bn'] ); ?>"></div>
					</div>
				<?php endif; ?>
				<?php if ( $show_en ) : ?>
					<div class="dnt-mb-lang-col">
						<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_staff_dir_heading_en" value="<?php echo esc_attr( $data['heading_en'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_staff_dir_intro_text_en" rows="3"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Empty State Message (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_staff_dir_empty_message_en" value="<?php echo esc_attr( $data['empty_message_en'] ); ?>"></div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
}

add_action(
	'save_post_page',
	static function ( $post_id ) {
		if ( ! devnahian_mb_can_save_page( $post_id, 'devnahian_template_staff_directory_nonce', 'devnahian_save_template_staff_directory_meta_action' ) ) {
			return;
		}
		if ( ! devnahian_is_staff_directory_template_assigned( $post_id ) ) {
			return;
		}

		$map = array(
			'_dnt_staff_dir_heading_bn'       => array( 'dnt_staff_dir_heading_bn', 'text' ),
			'_dnt_staff_dir_heading_en'       => array( 'dnt_staff_dir_heading_en', 'text' ),
			'_dnt_staff_dir_intro_text_bn'    => array( 'dnt_staff_dir_intro_text_bn', 'textarea' ),
			'_dnt_staff_dir_intro_text_en'    => array( 'dnt_staff_dir_intro_text_en', 'textarea' ),
			'_dnt_staff_dir_empty_message_bn' => array( 'dnt_staff_dir_empty_message_bn', 'text' ),
			'_dnt_staff_dir_empty_message_en' => array( 'dnt_staff_dir_empty_message_en', 'text' ),
		);
		foreach ( $map as $meta_key => $cfg ) {
			$raw = isset( $_POST[ $cfg[0] ] ) ? wp_unslash( $_POST[ $cfg[0] ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$val = ( 'textarea' === $cfg[1] ) ? sanitize_textarea_field( (string) $raw ) : sanitize_text_field( (string) $raw );
			update_post_meta( $post_id, $meta_key, $val );
		}

		$raw_type = isset( $_POST['dnt_staff_dir_staff_type'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_staff_dir_staff_type'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		update_post_meta( $post_id, '_dnt_staff_dir_staff_type', devnahian_normalize_staff_category_value( $raw_type ) );
	}
);