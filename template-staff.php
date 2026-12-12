<?php
/**
 * Template Name: Template Staff Directory.
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_is_staff_directory_template_assigned' ) ) {
	/**
	 * Check if Template Staff Directory is assigned to the given page ID.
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
		return (
			'template-staff-directory.php' === $file ||
			'teachers-school.php' === $file ||
			'teachers-college.php' === $file ||
			'offices-list.php' === $file ||
			'staff-list.php' === $file
		);
	}
}

if ( ! function_exists( 'devnahian_get_staff_dir_bilingual_val' ) ) {
	/**
	 * Pick value based on current locale (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_staff_dir_bilingual_val( $bn_val, $en_val ) {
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

if ( ! function_exists( 'devnahian_get_template_staff_directory_meta' ) ) {
	/**
	 * Retrieve saved bilingual Template Staff Directory meta values without default/demo data.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, string>
	 */
	function devnahian_get_template_staff_directory_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'banner_bg'           => '',
			'page_title_bn'       => '',
			'page_title_en'       => '',
			'breadcrumb_label_bn' => '',
			'breadcrumb_label_en' => '',
			'heading_bn'          => '',
			'heading_en'          => '',
			'intro_text_bn'       => '',
			'intro_text_en'       => '',
			'staff_type'          => '',
			'empty_message_bn'    => '',
			'empty_message_en'    => '',
		);

		if ( ! $post_id ) {
			return $empty;
		}

		$banner_bg           = get_post_meta( $post_id, '_dnt_staff_dir_banner_bg', true );
		$page_title_bn       = get_post_meta( $post_id, '_dnt_staff_dir_page_title_bn', true );
		$page_title_en       = get_post_meta( $post_id, '_dnt_staff_dir_page_title_en', true );
		$breadcrumb_label_bn = get_post_meta( $post_id, '_dnt_staff_dir_breadcrumb_label_bn', true );
		$breadcrumb_label_en = get_post_meta( $post_id, '_dnt_staff_dir_breadcrumb_label_en', true );
		$heading_bn          = get_post_meta( $post_id, '_dnt_staff_dir_heading_bn', true );
		$heading_en          = get_post_meta( $post_id, '_dnt_staff_dir_heading_en', true );
		$intro_text_bn       = get_post_meta( $post_id, '_dnt_staff_dir_intro_text_bn', true );
		$intro_text_en       = get_post_meta( $post_id, '_dnt_staff_dir_intro_text_en', true );
		$staff_type          = get_post_meta( $post_id, '_dnt_staff_dir_staff_type', true );
		$empty_message_bn    = get_post_meta( $post_id, '_dnt_staff_dir_empty_message_bn', true );
		$empty_message_en    = get_post_meta( $post_id, '_dnt_staff_dir_empty_message_en', true );

		return array(
			'banner_bg'           => is_string( $banner_bg ) ? esc_url_raw( $banner_bg ) : '',
			'page_title_bn'       => is_string( $page_title_bn ) ? sanitize_text_field( $page_title_bn ) : '',
			'page_title_en'       => is_string( $page_title_en ) ? sanitize_text_field( $page_title_en ) : '',
			'breadcrumb_label_bn' => is_string( $breadcrumb_label_bn ) ? sanitize_text_field( $breadcrumb_label_bn ) : '',
			'breadcrumb_label_en' => is_string( $breadcrumb_label_en ) ? sanitize_text_field( $breadcrumb_label_en ) : '',
			'heading_bn'          => is_string( $heading_bn ) ? sanitize_text_field( $heading_bn ) : '',
			'heading_en'          => is_string( $heading_en ) ? sanitize_text_field( $heading_en ) : '',
			'intro_text_bn'       => is_string( $intro_text_bn ) ? sanitize_textarea_field( $intro_text_bn ) : '',
			'intro_text_en'       => is_string( $intro_text_en ) ? sanitize_textarea_field( $intro_text_en ) : '',
			'staff_type'          => is_string( $staff_type ) ? sanitize_text_field( $staff_type ) : '',
			'empty_message_bn'    => is_string( $empty_message_bn ) ? sanitize_text_field( $empty_message_bn ) : '',
			'empty_message_en'    => is_string( $empty_message_en ) ? sanitize_text_field( $empty_message_en ) : '',
		);
	}
}

if ( ! function_exists( 'devnahian_add_template_staff_directory_metabox' ) ) {
	/**
	 * Register meta box only when Template Staff Directory is assigned to the page.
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
			__( 'Template Staff Directory Settings (BN / EN)', 'devnahian-school-website' ),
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
	 * Enqueue admin inline styles for Template Staff Directory metabox.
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

		$admin_css = '.dnt-sd-mb-row{margin-bottom:12px;}.dnt-sd-mb-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;}@media (max-width:782px){.dnt-sd-mb-grid{grid-template-columns:1fr;}}';
		wp_add_inline_style( 'wp-admin', $admin_css );
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_template_staff_directory_admin_assets' );
}

if ( ! function_exists( 'devnahian_render_template_staff_directory_metabox' ) ) {
	/**
	 * Render bilingual Template Staff Directory meta box fields.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_staff_directory_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_staff_directory_meta_action', 'devnahian_template_staff_directory_nonce' );
		$data = devnahian_get_template_staff_directory_meta( $post->ID );
		?>
		<div class="dnt-sd-mb">
			<div class="dnt-sd-mb-grid dnt-sd-mb-row">
				<div>
					<label for="dnt_sd_page_title_bn"><strong><?php esc_html_e( 'ব্যানার শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sd_page_title_bn" name="dnt_staff_dir_page_title_bn" class="widefat" value="<?php echo esc_attr( $data['page_title_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_sd_page_title_en"><strong><?php esc_html_e( 'Banner Title (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sd_page_title_en" name="dnt_staff_dir_page_title_en" class="widefat" value="<?php echo esc_attr( $data['page_title_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-sd-mb-grid dnt-sd-mb-row">
				<div>
					<label for="dnt_sd_breadcrumb_label_bn"><strong><?php esc_html_e( 'ব্রেডক্রাম্ব লেবেল (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sd_breadcrumb_label_bn" name="dnt_staff_dir_breadcrumb_label_bn" class="widefat" value="<?php echo esc_attr( $data['breadcrumb_label_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_sd_breadcrumb_label_en"><strong><?php esc_html_e( 'Breadcrumb Label (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sd_breadcrumb_label_en" name="dnt_staff_dir_breadcrumb_label_en" class="widefat" value="<?php echo esc_attr( $data['breadcrumb_label_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-sd-mb-grid dnt-sd-mb-row">
				<div>
					<label for="dnt_sd_banner_bg"><strong><?php esc_html_e( 'ব্যানার ব্যাকগ্রাউন্ড ছবি URL', 'devnahian-school-website' ); ?></strong></label>
					<input type="url" id="dnt_sd_banner_bg" name="dnt_staff_dir_banner_bg" class="widefat" value="<?php echo esc_url( $data['banner_bg'] ); ?>">
				</div>
				<div>
					<label for="dnt_sd_staff_type"><strong><?php esc_html_e( 'স্টাফ ক্যাটাগরি / Staff Type', 'devnahian-school-website' ); ?></strong></label>
					<select id="dnt_sd_staff_type" name="dnt_staff_dir_staff_type" class="widefat">
						<option value="" <?php selected( $data['staff_type'], '' ); ?>><?php esc_html_e( '-- নির্বাচন করুন --', 'devnahian-school-website' ); ?></option>
						<option value="all" <?php selected( $data['staff_type'], 'all' ); ?>><?php esc_html_e( 'সকল সক্রিয় স্টাফ (All Active)', 'devnahian-school-website' ); ?></option>
						<option value="Teacher (School)" <?php selected( $data['staff_type'], 'Teacher (School)' ); ?>>Teacher (School)</option>
						<option value="Teacher (College)" <?php selected( $data['staff_type'], 'Teacher (College)' ); ?>>Teacher (College)</option>
						<option value="Officer" <?php selected( $data['staff_type'], 'Officer' ); ?>>Officer</option>
						<option value="Staff" <?php selected( $data['staff_type'], 'Staff' ); ?>>Staff</option>
					</select>
				</div>
			</div>

			<hr>

			<div class="dnt-sd-mb-grid dnt-sd-mb-row">
				<div>
					<label for="dnt_sd_heading_bn"><strong><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sd_heading_bn" name="dnt_staff_dir_heading_bn" class="widefat" value="<?php echo esc_attr( $data['heading_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_sd_heading_en"><strong><?php esc_html_e( 'Section Heading (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sd_heading_en" name="dnt_staff_dir_heading_en" class="widefat" value="<?php echo esc_attr( $data['heading_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-sd-mb-grid dnt-sd-mb-row">
				<div>
					<label for="dnt_sd_intro_text_bn"><strong><?php esc_html_e( 'পরিচিতি বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<textarea id="dnt_sd_intro_text_bn" name="dnt_staff_dir_intro_text_bn" rows="3" class="widefat"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea>
				</div>
				<div>
					<label for="dnt_sd_intro_text_en"><strong><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></strong></label>
					<textarea id="dnt_sd_intro_text_en" name="dnt_staff_dir_intro_text_en" rows="3" class="widefat"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea>
				</div>
			</div>

			<div class="dnt-sd-mb-grid dnt-sd-mb-row">
				<div>
					<label for="dnt_sd_empty_bn"><strong><?php esc_html_e( 'তথ্য না থাকলে বার্তা (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sd_empty_bn" name="dnt_staff_dir_empty_message_bn" class="widefat" value="<?php echo esc_attr( $data['empty_message_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_sd_empty_en"><strong><?php esc_html_e( 'Empty State Message (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sd_empty_en" name="dnt_staff_dir_empty_message_en" class="widefat" value="<?php echo esc_attr( $data['empty_message_en'] ); ?>">
				</div>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_staff_directory_metabox' ) ) {
	/**
	 * Save bilingual Template Staff Directory meta box fields.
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

		$allowed_types = array( '', 'all', 'Teacher (School)', 'Teacher (College)', 'Officer', 'Staff' );
		$raw_type      = isset( $_POST['dnt_staff_dir_staff_type'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_staff_dir_staff_type'] ) ) : '';
		$staff_type    = in_array( $raw_type, $allowed_types, true ) ? $raw_type : '';

		$banner_bg           = isset( $_POST['dnt_staff_dir_banner_bg'] ) ? esc_url_raw( wp_unslash( $_POST['dnt_staff_dir_banner_bg'] ) ) : '';
		$page_title_bn       = isset( $_POST['dnt_staff_dir_page_title_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_staff_dir_page_title_bn'] ) ) : '';
		$page_title_en       = isset( $_POST['dnt_staff_dir_page_title_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_staff_dir_page_title_en'] ) ) : '';
		$breadcrumb_label_bn = isset( $_POST['dnt_staff_dir_breadcrumb_label_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_staff_dir_breadcrumb_label_bn'] ) ) : '';
		$breadcrumb_label_en = isset( $_POST['dnt_staff_dir_breadcrumb_label_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_staff_dir_breadcrumb_label_en'] ) ) : '';
		$heading_bn          = isset( $_POST['dnt_staff_dir_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_staff_dir_heading_bn'] ) ) : '';
		$heading_en          = isset( $_POST['dnt_staff_dir_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_staff_dir_heading_en'] ) ) : '';
		$intro_text_bn       = isset( $_POST['dnt_staff_dir_intro_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_staff_dir_intro_text_bn'] ) ) : '';
		$intro_text_en       = isset( $_POST['dnt_staff_dir_intro_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_staff_dir_intro_text_en'] ) ) : '';
		$empty_message_bn    = isset( $_POST['dnt_staff_dir_empty_message_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_staff_dir_empty_message_bn'] ) ) : '';
		$empty_message_en    = isset( $_POST['dnt_staff_dir_empty_message_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_staff_dir_empty_message_en'] ) ) : '';

		update_post_meta( $post_id, '_dnt_staff_dir_banner_bg', $banner_bg );
		update_post_meta( $post_id, '_dnt_staff_dir_page_title_bn', $page_title_bn );
		update_post_meta( $post_id, '_dnt_staff_dir_page_title_en', $page_title_en );
		update_post_meta( $post_id, '_dnt_staff_dir_breadcrumb_label_bn', $breadcrumb_label_bn );
		update_post_meta( $post_id, '_dnt_staff_dir_breadcrumb_label_en', $breadcrumb_label_en );
		update_post_meta( $post_id, '_dnt_staff_dir_heading_bn', $heading_bn );
		update_post_meta( $post_id, '_dnt_staff_dir_heading_en', $heading_en );
		update_post_meta( $post_id, '_dnt_staff_dir_intro_text_bn', $intro_text_bn );
		update_post_meta( $post_id, '_dnt_staff_dir_intro_text_en', $intro_text_en );
		update_post_meta( $post_id, '_dnt_staff_dir_staff_type', $staff_type );
		update_post_meta( $post_id, '_dnt_staff_dir_empty_message_bn', $empty_message_bn );
		update_post_meta( $post_id, '_dnt_staff_dir_empty_message_en', $empty_message_en );
	}
	add_action( 'save_post_page', 'devnahian_save_template_staff_directory_metabox' );
}

global $wpdb;
$table_staff = esc_sql( $wpdb->prefix . 'sms_staff' );

$directory_id   = get_queried_object_id();
$directory_data = devnahian_get_template_staff_directory_meta( $directory_id );

$active_page_title       = devnahian_get_staff_dir_bilingual_val( $directory_data['page_title_bn'], $directory_data['page_title_en'] );
$active_breadcrumb_label = devnahian_get_staff_dir_bilingual_val( $directory_data['breadcrumb_label_bn'], $directory_data['breadcrumb_label_en'] );
$active_heading          = devnahian_get_staff_dir_bilingual_val( $directory_data['heading_bn'], $directory_data['heading_en'] );
$active_intro_text       = devnahian_get_staff_dir_bilingual_val( $directory_data['intro_text_bn'], $directory_data['intro_text_en'] );
$active_empty_message    = devnahian_get_staff_dir_bilingual_val( $directory_data['empty_message_bn'], $directory_data['empty_message_en'] );

$staff_members = array();
if ( 'all' === $directory_data['staff_type'] ) {
	$staff_members = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT * FROM `{$table_staff}` WHERE status = %s ORDER BY id ASC",
			'Active'
		)
	);
} elseif ( '' !== $directory_data['staff_type'] ) {
	$staff_members = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT * FROM `{$table_staff}` WHERE status = %s AND staff_type = %s ORDER BY id ASC",
			'Active',
			$directory_data['staff_type']
		)
	);
}

$is_english_locale     = ( 0 === strpos( strtolower( (string) determine_locale() ), 'en' ) );
$directory_inline_css  = '.dnt-breadcrumb-sep svg{opacity:0.7;}.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}.dnt-sd-empty{grid-column:1 / -1;text-align:center;}.dnt-sd-empty p{margin:0;}';
if ( '' !== $directory_data['banner_bg'] ) {
	$directory_inline_css .= sprintf(
		'.dnt-staff-dir-banner{background-image:url("%1$s");background-size:cover;background-position:center;}',
		esc_url( $directory_data['banner_bg'] )
	);
}
wp_add_inline_style( 'devnahian-main-style', $directory_inline_css );

get_header();
?>
	<?php if ( '' !== $active_page_title || '' !== $active_breadcrumb_label || '' !== $directory_data['banner_bg'] ) : ?>
		<section class="dnt-page-banner dnt-staff-dir-banner">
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
		<div class="dnt-container">

			<main class="dnt-page-content">

				<?php if ( '' !== $active_heading ) : ?>
					<h2 class="dnt-section-heading">
						<svg class="dnt-icon dnt-icon-lg dnt-text-primary" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 3H3c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h7v2H8v2h8v-2h-2v-2h7c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 14H3V5h18v12z"/><circle cx="12" cy="9" r="2.5"/><path d="M16 16v-1.5c0-1.67-3.33-2.5-5-2.5s-5 .83-5 2.5V16h10z"/></svg>
						<?php echo esc_html( $active_heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( '' !== $active_intro_text ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $active_intro_text ) ) ); ?>
					</p>
				<?php endif; ?>

				<?php if ( '' !== $directory_data['staff_type'] ) : ?>
					<div class="dnt-teacher-grid dnt-grid-3">
						<?php
						if ( ! empty( $staff_members ) ) :
							foreach ( $staff_members as $member ) :
								$has_bn_name  = ! empty( $member->name_bn );
								$has_en_name  = ! empty( $member->full_name );
								$display_name = '';
								if ( $is_english_locale && $has_en_name ) {
									$display_name = $member->full_name;
								} elseif ( $has_bn_name ) {
									$display_name = $member->name_bn;
								} elseif ( $has_en_name ) {
									$display_name = $member->full_name;
								}
								?>
								<div class="dnt-teacher-card">
									<div class="dnt-teacher-img">
										<?php if ( ! empty( $member->profile_image ) ) : ?>
											<img src="<?php echo esc_url( $member->profile_image ); ?>" alt="<?php echo esc_attr( $display_name ); ?>">
										<?php else : ?>
											<svg class="dnt-icon dnt-icon-xl dnt-text-muted" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
										<?php endif; ?>
									</div>

									<?php if ( '' !== $display_name ) : ?>
										<h3 class="dnt-teacher-name">
											<?php echo esc_html( $display_name ); ?>
										</h3>
									<?php endif; ?>

									<?php if ( ! empty( $member->designation ) || ! empty( $member->subject_expert ) ) : ?>
										<div class="dnt-teacher-desig">
											<?php echo ! empty( $member->designation ) ? esc_html( $member->designation ) : ''; ?>
											<?php echo ! empty( $member->subject_expert ) ? ' (' . esc_html( $member->subject_expert ) . ')' : ''; ?>
										</div>
									<?php endif; ?>

									<?php if ( ! empty( $member->highest_degree ) ) : ?>
										<div class="dnt-teacher-edu">
											<?php echo esc_html( $member->highest_degree ); ?>
										</div>
									<?php endif; ?>

									<div class="dnt-teacher-social">
										<?php if ( ! empty( $member->email ) ) : ?>
											<a href="mailto:<?php echo esc_attr( $member->email ); ?>" title="<?php esc_attr_e( 'Email', 'devnahian-school-website' ); ?>">
												<svg class="dnt-icon dnt-icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
											</a>
										<?php endif; ?>

										<?php if ( ! empty( $member->facebook_url ) ) : ?>
											<a href="<?php echo esc_url( $member->facebook_url ); ?>" target="_blank" rel="noopener noreferrer" title="<?php esc_attr_e( 'Facebook', 'devnahian-school-website' ); ?>">
												<svg class="dnt-icon dnt-icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
											</a>
										<?php endif; ?>

										<?php if ( ! empty( $member->linkedin_url ) ) : ?>
											<a href="<?php echo esc_url( $member->linkedin_url ); ?>" target="_blank" rel="noopener noreferrer" title="<?php esc_attr_e( 'LinkedIn', 'devnahian-school-website' ); ?>">
												<svg class="dnt-icon dnt-icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
											</a>
										<?php endif; ?>
									</div>
								</div>
								<?php
							endforeach;
						elseif ( '' !== $active_empty_message ) :
							?>
							<div class="dnt-notice-alert dnt-sd-empty">
								<p><?php echo esc_html( $active_empty_message ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

			</main>

		</div>
	</section>

<?php get_footer(); ?>