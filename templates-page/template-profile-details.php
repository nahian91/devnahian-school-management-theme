<?php
/**
 * Template Name: Template Profile Details.
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_is_profile_details_template_assigned' ) ) {
	/**
	 * Check if Template Profile Details is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_profile_details_template_assigned( $post_id ) {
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
			'template-profile-details.php' === $file ||
			'teacher-profile.php' === $file ||
			'staff-profile.php' === $file
		);
	}
}

if ( ! function_exists( 'devnahian_get_profile_bilingual_val' ) ) {
	/**
	 * Pick value based on current locale (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_profile_bilingual_val( $bn_val, $en_val ) {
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

if ( ! function_exists( 'devnahian_get_template_profile_details_meta' ) ) {
	/**
	 * Retrieve saved bilingual Template Profile Details meta values without default/demo data.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_profile_details_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'banner_bg'           => '',
			'page_title_bn'       => '',
			'page_title_en'       => '',
			'breadcrumb_label_bn' => '',
			'breadcrumb_label_en' => '',
			'profile_photo'       => '',
			'photo_alt_bn'        => '',
			'photo_alt_en'        => '',
			'facebook_url'        => '',
			'linkedin_url'        => '',
			'contact_email_link'  => '',
			'dept_badge_bn'       => '',
			'dept_badge_en'       => '',
			'person_name_bn'      => '',
			'person_name_en'      => '',
			'designation_bn'      => '',
			'designation_en'      => '',
			'email_text'          => '',
			'phone_text_bn'       => '',
			'phone_text_en'       => '',
			'location_text_bn'    => '',
			'location_text_en'    => '',
			'bio_heading_bn'      => '',
			'bio_heading_en'      => '',
			'bio_text_bn'         => '',
			'bio_text_en'         => '',
			'left_heading_bn'     => '',
			'left_heading_en'     => '',
			'left_items'          => array(),
			'right_heading_bn'    => '',
			'right_heading_en'    => '',
			'right_items'         => array(),
			'back_url'            => '',
			'back_label_bn'       => '',
			'back_label_en'       => '',
			'print_label_bn'      => '',
			'print_label_en'      => '',
		);

		if ( ! $post_id ) {
			return $empty;
		}

		$banner_bg           = get_post_meta( $post_id, '_dnt_profile_banner_bg', true );
		$page_title_bn       = get_post_meta( $post_id, '_dnt_profile_page_title_bn', true );
		$page_title_en       = get_post_meta( $post_id, '_dnt_profile_page_title_en', true );
		$breadcrumb_label_bn = get_post_meta( $post_id, '_dnt_profile_breadcrumb_label_bn', true );
		$breadcrumb_label_en = get_post_meta( $post_id, '_dnt_profile_breadcrumb_label_en', true );
		$profile_photo       = get_post_meta( $post_id, '_dnt_profile_photo', true );
		$photo_alt_bn        = get_post_meta( $post_id, '_dnt_profile_photo_alt_bn', true );
		$photo_alt_en        = get_post_meta( $post_id, '_dnt_profile_photo_alt_en', true );
		$facebook_url        = get_post_meta( $post_id, '_dnt_profile_facebook_url', true );
		$linkedin_url        = get_post_meta( $post_id, '_dnt_profile_linkedin_url', true );
		$contact_email_link  = get_post_meta( $post_id, '_dnt_profile_contact_email_link', true );
		$dept_badge_bn       = get_post_meta( $post_id, '_dnt_profile_dept_badge_bn', true );
		$dept_badge_en       = get_post_meta( $post_id, '_dnt_profile_dept_badge_en', true );
		$person_name_bn      = get_post_meta( $post_id, '_dnt_profile_person_name_bn', true );
		$person_name_en      = get_post_meta( $post_id, '_dnt_profile_person_name_en', true );
		$designation_bn      = get_post_meta( $post_id, '_dnt_profile_designation_bn', true );
		$designation_en      = get_post_meta( $post_id, '_dnt_profile_designation_en', true );
		$email_text          = get_post_meta( $post_id, '_dnt_profile_email_text', true );
		$phone_text_bn       = get_post_meta( $post_id, '_dnt_profile_phone_text_bn', true );
		$phone_text_en       = get_post_meta( $post_id, '_dnt_profile_phone_text_en', true );
		$location_text_bn    = get_post_meta( $post_id, '_dnt_profile_location_text_bn', true );
		$location_text_en    = get_post_meta( $post_id, '_dnt_profile_location_text_en', true );
		$bio_heading_bn      = get_post_meta( $post_id, '_dnt_profile_bio_heading_bn', true );
		$bio_heading_en      = get_post_meta( $post_id, '_dnt_profile_bio_heading_en', true );
		$bio_text_bn         = get_post_meta( $post_id, '_dnt_profile_bio_text_bn', true );
		$bio_text_en         = get_post_meta( $post_id, '_dnt_profile_bio_text_en', true );
		$left_heading_bn     = get_post_meta( $post_id, '_dnt_profile_left_heading_bn', true );
		$left_heading_en     = get_post_meta( $post_id, '_dnt_profile_left_heading_en', true );
		$left_items_saved    = get_post_meta( $post_id, '_dnt_profile_left_items', true );
		$right_heading_bn    = get_post_meta( $post_id, '_dnt_profile_right_heading_bn', true );
		$right_heading_en    = get_post_meta( $post_id, '_dnt_profile_right_heading_en', true );
		$right_items_saved   = get_post_meta( $post_id, '_dnt_profile_right_items', true );
		$back_url            = get_post_meta( $post_id, '_dnt_profile_back_url', true );
		$back_label_bn       = get_post_meta( $post_id, '_dnt_profile_back_label_bn', true );
		$back_label_en       = get_post_meta( $post_id, '_dnt_profile_back_label_en', true );
		$print_label_bn      = get_post_meta( $post_id, '_dnt_profile_print_label_bn', true );
		$print_label_en      = get_post_meta( $post_id, '_dnt_profile_print_label_en', true );

		$left_items = array();
		if ( is_array( $left_items_saved ) ) {
			foreach ( $left_items_saved as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$title_bn = isset( $row['title_bn'] ) ? sanitize_text_field( (string) $row['title_bn'] ) : '';
				$title_en = isset( $row['title_en'] ) ? sanitize_text_field( (string) $row['title_en'] ) : '';
				$sub_bn   = isset( $row['sub_bn'] ) ? sanitize_text_field( (string) $row['sub_bn'] ) : '';
				$sub_en   = isset( $row['sub_en'] ) ? sanitize_text_field( (string) $row['sub_en'] ) : '';
				if ( '' !== $title_bn || '' !== $title_en || '' !== $sub_bn || '' !== $sub_en ) {
					$left_items[] = array(
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'sub_bn'   => $sub_bn,
						'sub_en'   => $sub_en,
					);
				}
			}
		}

		$right_items = array();
		if ( is_array( $right_items_saved ) ) {
			foreach ( $right_items_saved as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$title_bn = isset( $row['title_bn'] ) ? sanitize_text_field( (string) $row['title_bn'] ) : '';
				$title_en = isset( $row['title_en'] ) ? sanitize_text_field( (string) $row['title_en'] ) : '';
				$sub_bn   = isset( $row['sub_bn'] ) ? sanitize_text_field( (string) $row['sub_bn'] ) : '';
				$sub_en   = isset( $row['sub_en'] ) ? sanitize_text_field( (string) $row['sub_en'] ) : '';
				if ( '' !== $title_bn || '' !== $title_en || '' !== $sub_bn || '' !== $sub_en ) {
					$right_items[] = array(
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'sub_bn'   => $sub_bn,
						'sub_en'   => $sub_en,
					);
				}
			}
		}

		$clean_email = is_string( $contact_email_link ) ? sanitize_email( $contact_email_link ) : '';

		return array(
			'banner_bg'           => is_string( $banner_bg ) ? esc_url_raw( $banner_bg ) : '',
			'page_title_bn'       => is_string( $page_title_bn ) ? sanitize_text_field( $page_title_bn ) : '',
			'page_title_en'       => is_string( $page_title_en ) ? sanitize_text_field( $page_title_en ) : '',
			'breadcrumb_label_bn' => is_string( $breadcrumb_label_bn ) ? sanitize_text_field( $breadcrumb_label_bn ) : '',
			'breadcrumb_label_en' => is_string( $breadcrumb_label_en ) ? sanitize_text_field( $breadcrumb_label_en ) : '',
			'profile_photo'       => is_string( $profile_photo ) ? esc_url_raw( $profile_photo ) : '',
			'photo_alt_bn'        => is_string( $photo_alt_bn ) ? sanitize_text_field( $photo_alt_bn ) : '',
			'photo_alt_en'        => is_string( $photo_alt_en ) ? sanitize_text_field( $photo_alt_en ) : '',
			'facebook_url'        => is_string( $facebook_url ) ? esc_url_raw( $facebook_url ) : '',
			'linkedin_url'        => is_string( $linkedin_url ) ? esc_url_raw( $linkedin_url ) : '',
			'contact_email_link'  => $clean_email,
			'dept_badge_bn'       => is_string( $dept_badge_bn ) ? sanitize_text_field( $dept_badge_bn ) : '',
			'dept_badge_en'       => is_string( $dept_badge_en ) ? sanitize_text_field( $dept_badge_en ) : '',
			'person_name_bn'      => is_string( $person_name_bn ) ? sanitize_text_field( $person_name_bn ) : '',
			'person_name_en'      => is_string( $person_name_en ) ? sanitize_text_field( $person_name_en ) : '',
			'designation_bn'      => is_string( $designation_bn ) ? sanitize_text_field( $designation_bn ) : '',
			'designation_en'      => is_string( $designation_en ) ? sanitize_text_field( $designation_en ) : '',
			'email_text'          => is_string( $email_text ) ? sanitize_text_field( $email_text ) : '',
			'phone_text_bn'       => is_string( $phone_text_bn ) ? sanitize_text_field( $phone_text_bn ) : '',
			'phone_text_en'       => is_string( $phone_text_en ) ? sanitize_text_field( $phone_text_en ) : '',
			'location_text_bn'    => is_string( $location_text_bn ) ? sanitize_text_field( $location_text_bn ) : '',
			'location_text_en'    => is_string( $location_text_en ) ? sanitize_text_field( $location_text_en ) : '',
			'bio_heading_bn'      => is_string( $bio_heading_bn ) ? sanitize_text_field( $bio_heading_bn ) : '',
			'bio_heading_en'      => is_string( $bio_heading_en ) ? sanitize_text_field( $bio_heading_en ) : '',
			'bio_text_bn'         => is_string( $bio_text_bn ) ? sanitize_textarea_field( $bio_text_bn ) : '',
			'bio_text_en'         => is_string( $bio_text_en ) ? sanitize_textarea_field( $bio_text_en ) : '',
			'left_heading_bn'     => is_string( $left_heading_bn ) ? sanitize_text_field( $left_heading_bn ) : '',
			'left_heading_en'     => is_string( $left_heading_en ) ? sanitize_text_field( $left_heading_en ) : '',
			'left_items'          => $left_items,
			'right_heading_bn'    => is_string( $right_heading_bn ) ? sanitize_text_field( $right_heading_bn ) : '',
			'right_heading_en'    => is_string( $right_heading_en ) ? sanitize_text_field( $right_heading_en ) : '',
			'right_items'         => $right_items,
			'back_url'            => is_string( $back_url ) ? esc_url_raw( $back_url ) : '',
			'back_label_bn'       => is_string( $back_label_bn ) ? sanitize_text_field( $back_label_bn ) : '',
			'back_label_en'       => is_string( $back_label_en ) ? sanitize_text_field( $back_label_en ) : '',
			'print_label_bn'      => is_string( $print_label_bn ) ? sanitize_text_field( $print_label_bn ) : '',
			'print_label_en'      => is_string( $print_label_en ) ? sanitize_text_field( $print_label_en ) : '',
		);
	}
}

if ( ! function_exists( 'devnahian_add_template_profile_details_metabox' ) ) {
	/**
	 * Register meta box only when Template Profile Details is assigned to the page.
	 */
	function devnahian_add_template_profile_details_metabox() {
		$post_id = 0;
		if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_id = absint( wp_unslash( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		} elseif ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$post_id = absint( wp_unslash( $_POST['post_ID'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		if ( ! devnahian_is_profile_details_template_assigned( $post_id ) ) {
			return;
		}

		add_meta_box(
			'devnahian_template_profile_details_metabox',
			__( 'Template Profile Details Settings (BN / EN)', 'devnahian-school-website' ),
			'devnahian_render_template_profile_details_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes_page', 'devnahian_add_template_profile_details_metabox' );
}

if ( ! function_exists( 'devnahian_enqueue_template_profile_details_admin_assets' ) ) {
	/**
	 * Enqueue admin inline styles and scripts for Template Profile Details metabox.
	 *
	 * @param string $hook Current admin screen hook.
	 */
	function devnahian_enqueue_template_profile_details_admin_assets( $hook ) {
		if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
			return;
		}

		$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! devnahian_is_profile_details_template_assigned( $post_id ) ) {
			return;
		}

		$admin_css = '.dnt-pd-mb-row{margin-bottom:12px;}.dnt-pd-mb-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;}.dnt-pd-item-box{background:#f9fafb;border:1px solid #dcdcde;padding:12px;margin-bottom:10px;border-radius:4px;}.dnt-pd-item-box input{margin-bottom:8px;}@media (max-width:782px){.dnt-pd-mb-grid{grid-template-columns:1fr;}}';
		wp_add_inline_style( 'wp-admin', $admin_css );

		$t_bn_ph      = esc_js( __( 'শিরোনাম / ডিগ্রি (বাংলা)', 'devnahian-school-website' ) );
		$t_en_ph      = esc_js( __( 'Title / Degree (English)', 'devnahian-school-website' ) );
		$s_bn_ph      = esc_js( __( 'বিস্তারিত / প্রতিষ্ঠান (বাংলা)', 'devnahian-school-website' ) );
		$s_en_ph      = esc_js( __( 'Details / Institution (English)', 'devnahian-school-website' ) );
		$remove_label = esc_js( __( 'মুছুন', 'devnahian-school-website' ) );

		$admin_js = "jQuery(document).ready(function($){$('#dnt-pd-add-left').on('click',function(){var idx=$('#dnt-pd-left-list .dnt-pd-item-box').length;var html='<div class=\"dnt-pd-item-box\"><div class=\"dnt-pd-mb-grid\"><input type=\"text\" name=\"dnt_profile_left_items['+idx+'][title_bn]\" class=\"widefat\" placeholder=\"" . $t_bn_ph . "\" value=\"\"><input type=\"text\" name=\"dnt_profile_left_items['+idx+'][title_en]\" class=\"widefat\" placeholder=\"" . $t_en_ph . "\" value=\"\"></div><div class=\"dnt-pd-mb-grid\"><input type=\"text\" name=\"dnt_profile_left_items['+idx+'][sub_bn]\" class=\"widefat\" placeholder=\"" . $s_bn_ph . "\" value=\"\"><input type=\"text\" name=\"dnt_profile_left_items['+idx+'][sub_en]\" class=\"widefat\" placeholder=\"" . $s_en_ph . "\" value=\"\"></div><button type=\"button\" class=\"button dnt-pd-remove-item\">" . $remove_label . "</button></div>';$('#dnt-pd-left-list').append(html);});$('#dnt-pd-add-right').on('click',function(){var idx=$('#dnt-pd-right-list .dnt-pd-item-box').length;var html='<div class=\"dnt-pd-item-box\"><div class=\"dnt-pd-mb-grid\"><input type=\"text\" name=\"dnt_profile_right_items['+idx+'][title_bn]\" class=\"widefat\" placeholder=\"" . $t_bn_ph . "\" value=\"\"><input type=\"text\" name=\"dnt_profile_right_items['+idx+'][title_en]\" class=\"widefat\" placeholder=\"" . $t_en_ph . "\" value=\"\"></div><div class=\"dnt-pd-mb-grid\"><input type=\"text\" name=\"dnt_profile_right_items['+idx+'][sub_bn]\" class=\"widefat\" placeholder=\"" . $s_bn_ph . "\" value=\"\"><input type=\"text\" name=\"dnt_profile_right_items['+idx+'][sub_en]\" class=\"widefat\" placeholder=\"" . $s_en_ph . "\" value=\"\"></div><button type=\"button\" class=\"button dnt-pd-remove-item\">" . $remove_label . "</button></div>';$('#dnt-pd-right-list').append(html);});$(document).on('click','.dnt-pd-remove-item',function(){$(this).parent().remove();});});";
		wp_add_inline_script( 'jquery', $admin_js );
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_template_profile_details_admin_assets' );
}

if ( ! function_exists( 'devnahian_render_template_profile_details_metabox' ) ) {
	/**
	 * Render bilingual Template Profile Details meta box fields.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_profile_details_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_profile_details_meta_action', 'devnahian_template_profile_details_nonce' );
		$data = devnahian_get_template_profile_details_meta( $post->ID );
		?>
		<div class="dnt-pd-mb">
			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_page_title_bn"><strong><?php esc_html_e( 'ব্যানার শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_page_title_bn" name="dnt_profile_page_title_bn" class="widefat" value="<?php echo esc_attr( $data['page_title_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_pd_page_title_en"><strong><?php esc_html_e( 'Banner Title (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_page_title_en" name="dnt_profile_page_title_en" class="widefat" value="<?php echo esc_attr( $data['page_title_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_breadcrumb_label_bn"><strong><?php esc_html_e( 'ব্রেডক্রাম্ব লেবেল (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_breadcrumb_label_bn" name="dnt_profile_breadcrumb_label_bn" class="widefat" value="<?php echo esc_attr( $data['breadcrumb_label_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_pd_breadcrumb_label_en"><strong><?php esc_html_e( 'Breadcrumb Label (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_breadcrumb_label_en" name="dnt_profile_breadcrumb_label_en" class="widefat" value="<?php echo esc_attr( $data['breadcrumb_label_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_banner_bg"><strong><?php esc_html_e( 'ব্যানার ব্যাকগ্রাউন্ড ছবি URL', 'devnahian-school-website' ); ?></strong></label>
					<input type="url" id="dnt_pd_banner_bg" name="dnt_profile_banner_bg" class="widefat" value="<?php echo esc_url( $data['banner_bg'] ); ?>">
				</div>
				<div>
					<label for="dnt_pd_profile_photo"><strong><?php esc_html_e( 'প্রোফাইল ছবি URL', 'devnahian-school-website' ); ?></strong></label>
					<input type="url" id="dnt_pd_profile_photo" name="dnt_profile_photo" class="widefat" value="<?php echo esc_url( $data['profile_photo'] ); ?>">
				</div>
			</div>

			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_photo_alt_bn"><strong><?php esc_html_e( 'ছবির Alt টেক্সট (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_photo_alt_bn" name="dnt_profile_photo_alt_bn" class="widefat" value="<?php echo esc_attr( $data['photo_alt_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_pd_photo_alt_en"><strong><?php esc_html_e( 'Photo Alt Text (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_photo_alt_en" name="dnt_profile_photo_alt_en" class="widefat" value="<?php echo esc_attr( $data['photo_alt_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_facebook_url"><strong><?php esc_html_e( 'Facebook URL', 'devnahian-school-website' ); ?></strong></label>
					<input type="url" id="dnt_pd_facebook_url" name="dnt_profile_facebook_url" class="widefat" value="<?php echo esc_url( $data['facebook_url'] ); ?>">
				</div>
				<div>
					<label for="dnt_pd_linkedin_url"><strong><?php esc_html_e( 'LinkedIn URL', 'devnahian-school-website' ); ?></strong></label>
					<input type="url" id="dnt_pd_linkedin_url" name="dnt_profile_linkedin_url" class="widefat" value="<?php echo esc_url( $data['linkedin_url'] ); ?>">
				</div>
			</div>

			<hr>

			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_dept_badge_bn"><strong><?php esc_html_e( 'বিভাগ / ব্যাজ (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_dept_badge_bn" name="dnt_profile_dept_badge_bn" class="widefat" value="<?php echo esc_attr( $data['dept_badge_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_pd_dept_badge_en"><strong><?php esc_html_e( 'Department / Badge (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_dept_badge_en" name="dnt_profile_dept_badge_en" class="widefat" value="<?php echo esc_attr( $data['dept_badge_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_person_name_bn"><strong><?php esc_html_e( 'নাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_person_name_bn" name="dnt_profile_person_name_bn" class="widefat" value="<?php echo esc_attr( $data['person_name_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_pd_person_name_en"><strong><?php esc_html_e( 'Name (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_person_name_en" name="dnt_profile_person_name_en" class="widefat" value="<?php echo esc_attr( $data['person_name_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_designation_bn"><strong><?php esc_html_e( 'পদবি (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_designation_bn" name="dnt_profile_designation_bn" class="widefat" value="<?php echo esc_attr( $data['designation_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_pd_designation_en"><strong><?php esc_html_e( 'Designation (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_designation_en" name="dnt_profile_designation_en" class="widefat" value="<?php echo esc_attr( $data['designation_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_email_text"><strong><?php esc_html_e( 'ইমেইল ঠিকানা', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_email_text" name="dnt_profile_email_text" class="widefat" value="<?php echo esc_attr( $data['email_text'] ); ?>">
				</div>
				<div>
					<label for="dnt_pd_contact_email_link"><strong><?php esc_html_e( 'Mailto লিংক ইমেইল', 'devnahian-school-website' ); ?></strong></label>
					<input type="email" id="dnt_pd_contact_email_link" name="dnt_profile_contact_email_link" class="widefat" value="<?php echo esc_attr( $data['contact_email_link'] ); ?>">
				</div>
			</div>

			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_phone_text_bn"><strong><?php esc_html_e( 'ফোন নম্বর (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_phone_text_bn" name="dnt_profile_phone_text_bn" class="widefat" value="<?php echo esc_attr( $data['phone_text_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_pd_phone_text_en"><strong><?php esc_html_e( 'Phone Number (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_phone_text_en" name="dnt_profile_phone_text_en" class="widefat" value="<?php echo esc_attr( $data['phone_text_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_location_text_bn"><strong><?php esc_html_e( 'অবস্থান / কক্ষ (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_location_text_bn" name="dnt_profile_location_text_bn" class="widefat" value="<?php echo esc_attr( $data['location_text_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_pd_location_text_en"><strong><?php esc_html_e( 'Location / Room (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_location_text_en" name="dnt_profile_location_text_en" class="widefat" value="<?php echo esc_attr( $data['location_text_en'] ); ?>">
				</div>
			</div>

			<hr>

			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_bio_heading_bn"><strong><?php esc_html_e( 'পরিচিতি শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_bio_heading_bn" name="dnt_profile_bio_heading_bn" class="widefat" value="<?php echo esc_attr( $data['bio_heading_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_pd_bio_heading_en"><strong><?php esc_html_e( 'Bio Heading (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_bio_heading_en" name="dnt_profile_bio_heading_en" class="widefat" value="<?php echo esc_attr( $data['bio_heading_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_bio_text_bn"><strong><?php esc_html_e( 'পরিচিতি / জীবনবৃত্তান্ত (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<textarea id="dnt_pd_bio_text_bn" name="dnt_profile_bio_text_bn" rows="4" class="widefat"><?php echo esc_textarea( $data['bio_text_bn'] ); ?></textarea>
				</div>
				<div>
					<label for="dnt_pd_bio_text_en"><strong><?php esc_html_e( 'Biography / Overview (English)', 'devnahian-school-website' ); ?></strong></label>
					<textarea id="dnt_pd_bio_text_en" name="dnt_profile_bio_text_en" rows="4" class="widefat"><?php echo esc_textarea( $data['bio_text_en'] ); ?></textarea>
				</div>
			</div>

			<hr>

			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_left_heading_bn"><strong><?php esc_html_e( 'বাম কলাম শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_left_heading_bn" name="dnt_profile_left_heading_bn" class="widefat" value="<?php echo esc_attr( $data['left_heading_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_pd_left_heading_en"><strong><?php esc_html_e( 'Left Column Heading (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_left_heading_en" name="dnt_profile_left_heading_en" class="widefat" value="<?php echo esc_attr( $data['left_heading_en'] ); ?>">
				</div>
			</div>

			<div id="dnt-pd-left-list">
				<?php foreach ( $data['left_items'] as $index => $row ) : ?>
					<div class="dnt-pd-item-box">
						<div class="dnt-pd-mb-grid">
							<input type="text" name="dnt_profile_left_items[<?php echo esc_attr( $index ); ?>][title_bn]" class="widefat" placeholder="<?php esc_attr_e( 'শিরোনাম / ডিগ্রি (বাংলা)', 'devnahian-school-website' ); ?>" value="<?php echo esc_attr( $row['title_bn'] ); ?>">
							<input type="text" name="dnt_profile_left_items[<?php echo esc_attr( $index ); ?>][title_en]" class="widefat" placeholder="<?php esc_attr_e( 'Title / Degree (English)', 'devnahian-school-website' ); ?>" value="<?php echo esc_attr( $row['title_en'] ); ?>">
						</div>
						<div class="dnt-pd-mb-grid">
							<input type="text" name="dnt_profile_left_items[<?php echo esc_attr( $index ); ?>][sub_bn]" class="widefat" placeholder="<?php esc_attr_e( 'বিস্তারিত / প্রতিষ্ঠান (বাংলা)', 'devnahian-school-website' ); ?>" value="<?php echo esc_attr( $row['sub_bn'] ); ?>">
							<input type="text" name="dnt_profile_left_items[<?php echo esc_attr( $index ); ?>][sub_en]" class="widefat" placeholder="<?php esc_attr_e( 'Details / Institution (English)', 'devnahian-school-website' ); ?>" value="<?php echo esc_attr( $row['sub_en'] ); ?>">
						</div>
						<button type="button" class="button dnt-pd-remove-item"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button button-secondary" id="dnt-pd-add-left"><?php esc_html_e( '+ বাম কলাম আইটেম যুক্ত করুন', 'devnahian-school-website' ); ?></button>

			<hr>

			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_right_heading_bn"><strong><?php esc_html_e( 'ডান কলাম শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_right_heading_bn" name="dnt_profile_right_heading_bn" class="widefat" value="<?php echo esc_attr( $data['right_heading_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_pd_right_heading_en"><strong><?php esc_html_e( 'Right Column Heading (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_right_heading_en" name="dnt_profile_right_heading_en" class="widefat" value="<?php echo esc_attr( $data['right_heading_en'] ); ?>">
				</div>
			</div>

			<div id="dnt-pd-right-list">
				<?php foreach ( $data['right_items'] as $index => $row ) : ?>
					<div class="dnt-pd-item-box">
						<div class="dnt-pd-mb-grid">
							<input type="text" name="dnt_profile_right_items[<?php echo esc_attr( $index ); ?>][title_bn]" class="widefat" placeholder="<?php esc_attr_e( 'শিরোনাম / ডিগ্রি (বাংলা)', 'devnahian-school-website' ); ?>" value="<?php echo esc_attr( $row['title_bn'] ); ?>">
							<input type="text" name="dnt_profile_right_items[<?php echo esc_attr( $index ); ?>][title_en]" class="widefat" placeholder="<?php esc_attr_e( 'Title / Degree (English)', 'devnahian-school-website' ); ?>" value="<?php echo esc_attr( $row['title_en'] ); ?>">
						</div>
						<div class="dnt-pd-mb-grid">
							<input type="text" name="dnt_profile_right_items[<?php echo esc_attr( $index ); ?>][sub_bn]" class="widefat" placeholder="<?php esc_attr_e( 'বিস্তারিত / প্রতিষ্ঠান (বাংলা)', 'devnahian-school-website' ); ?>" value="<?php echo esc_attr( $row['sub_bn'] ); ?>">
							<input type="text" name="dnt_profile_right_items[<?php echo esc_attr( $index ); ?>][sub_en]" class="widefat" placeholder="<?php esc_attr_e( 'Details / Institution (English)', 'devnahian-school-website' ); ?>" value="<?php echo esc_attr( $row['sub_en'] ); ?>">
						</div>
						<button type="button" class="button dnt-pd-remove-item"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button button-secondary" id="dnt-pd-add-right"><?php esc_html_e( '+ ডান কলাম আইটেম যুক্ত করুন', 'devnahian-school-website' ); ?></button>

			<hr>

			<p class="dnt-pd-mb-row">
				<label for="dnt_pd_back_url"><strong><?php esc_html_e( 'তালিকায় ফেরার লিংক URL', 'devnahian-school-website' ); ?></strong></label>
				<input type="url" id="dnt_pd_back_url" name="dnt_profile_back_url" class="widefat" value="<?php echo esc_url( $data['back_url'] ); ?>">
			</p>

			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_back_label_bn"><strong><?php esc_html_e( 'ফিরে যাওয়ার বাটন টেক্সট (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_back_label_bn" name="dnt_profile_back_label_bn" class="widefat" value="<?php echo esc_attr( $data['back_label_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_pd_back_label_en"><strong><?php esc_html_e( 'Back Button Label (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_back_label_en" name="dnt_profile_back_label_en" class="widefat" value="<?php echo esc_attr( $data['back_label_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-pd-mb-grid dnt-pd-mb-row">
				<div>
					<label for="dnt_pd_print_label_bn"><strong><?php esc_html_e( 'প্রিন্ট বাটন টেক্সট (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_print_label_bn" name="dnt_profile_print_label_bn" class="widefat" value="<?php echo esc_attr( $data['print_label_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_pd_print_label_en"><strong><?php esc_html_e( 'Print Button Label (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_pd_print_label_en" name="dnt_profile_print_label_en" class="widefat" value="<?php echo esc_attr( $data['print_label_en'] ); ?>">
				</div>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_profile_details_metabox' ) ) {
	/**
	 * Save bilingual Template Profile Details meta box fields.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_save_template_profile_details_metabox( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST['devnahian_template_profile_details_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_profile_details_nonce'] ) ), 'devnahian_save_template_profile_details_meta_action' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		if ( ! devnahian_is_profile_details_template_assigned( $post_id ) ) {
			return;
		}

		$banner_bg           = isset( $_POST['dnt_profile_banner_bg'] ) ? esc_url_raw( wp_unslash( $_POST['dnt_profile_banner_bg'] ) ) : '';
		$page_title_bn       = isset( $_POST['dnt_profile_page_title_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_page_title_bn'] ) ) : '';
		$page_title_en       = isset( $_POST['dnt_profile_page_title_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_page_title_en'] ) ) : '';
		$breadcrumb_label_bn = isset( $_POST['dnt_profile_breadcrumb_label_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_breadcrumb_label_bn'] ) ) : '';
		$breadcrumb_label_en = isset( $_POST['dnt_profile_breadcrumb_label_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_breadcrumb_label_en'] ) ) : '';
		$profile_photo       = isset( $_POST['dnt_profile_photo'] ) ? esc_url_raw( wp_unslash( $_POST['dnt_profile_photo'] ) ) : '';
		$photo_alt_bn        = isset( $_POST['dnt_profile_photo_alt_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_photo_alt_bn'] ) ) : '';
		$photo_alt_en        = isset( $_POST['dnt_profile_photo_alt_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_photo_alt_en'] ) ) : '';
		$facebook_url        = isset( $_POST['dnt_profile_facebook_url'] ) ? esc_url_raw( wp_unslash( $_POST['dnt_profile_facebook_url'] ) ) : '';
		$linkedin_url        = isset( $_POST['dnt_profile_linkedin_url'] ) ? esc_url_raw( wp_unslash( $_POST['dnt_profile_linkedin_url'] ) ) : '';
		$contact_email_link  = isset( $_POST['dnt_profile_contact_email_link'] ) ? sanitize_email( wp_unslash( $_POST['dnt_profile_contact_email_link'] ) ) : '';
		$dept_badge_bn       = isset( $_POST['dnt_profile_dept_badge_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_dept_badge_bn'] ) ) : '';
		$dept_badge_en       = isset( $_POST['dnt_profile_dept_badge_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_dept_badge_en'] ) ) : '';
		$person_name_bn      = isset( $_POST['dnt_profile_person_name_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_person_name_bn'] ) ) : '';
		$person_name_en      = isset( $_POST['dnt_profile_person_name_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_person_name_en'] ) ) : '';
		$designation_bn      = isset( $_POST['dnt_profile_designation_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_designation_bn'] ) ) : '';
		$designation_en      = isset( $_POST['dnt_profile_designation_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_designation_en'] ) ) : '';
		$email_text          = isset( $_POST['dnt_profile_email_text'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_email_text'] ) ) : '';
		$phone_text_bn       = isset( $_POST['dnt_profile_phone_text_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_phone_text_bn'] ) ) : '';
		$phone_text_en       = isset( $_POST['dnt_profile_phone_text_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_phone_text_en'] ) ) : '';
		$location_text_bn    = isset( $_POST['dnt_profile_location_text_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_location_text_bn'] ) ) : '';
		$location_text_en    = isset( $_POST['dnt_profile_location_text_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_location_text_en'] ) ) : '';
		$bio_heading_bn      = isset( $_POST['dnt_profile_bio_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_bio_heading_bn'] ) ) : '';
		$bio_heading_en      = isset( $_POST['dnt_profile_bio_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_bio_heading_en'] ) ) : '';
		$bio_text_bn         = isset( $_POST['dnt_profile_bio_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_profile_bio_text_bn'] ) ) : '';
		$bio_text_en         = isset( $_POST['dnt_profile_bio_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_profile_bio_text_en'] ) ) : '';
		$left_heading_bn     = isset( $_POST['dnt_profile_left_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_left_heading_bn'] ) ) : '';
		$left_heading_en     = isset( $_POST['dnt_profile_left_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_left_heading_en'] ) ) : '';
		$right_heading_bn    = isset( $_POST['dnt_profile_right_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_right_heading_bn'] ) ) : '';
		$right_heading_en    = isset( $_POST['dnt_profile_right_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_right_heading_en'] ) ) : '';
		$back_url            = isset( $_POST['dnt_profile_back_url'] ) ? esc_url_raw( wp_unslash( $_POST['dnt_profile_back_url'] ) ) : '';
		$back_label_bn       = isset( $_POST['dnt_profile_back_label_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_back_label_bn'] ) ) : '';
		$back_label_en       = isset( $_POST['dnt_profile_back_label_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_back_label_en'] ) ) : '';
		$print_label_bn      = isset( $_POST['dnt_profile_print_label_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_print_label_bn'] ) ) : '';
		$print_label_en      = isset( $_POST['dnt_profile_print_label_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_profile_print_label_en'] ) ) : '';

		update_post_meta( $post_id, '_dnt_profile_banner_bg', $banner_bg );
		update_post_meta( $post_id, '_dnt_profile_page_title_bn', $page_title_bn );
		update_post_meta( $post_id, '_dnt_profile_page_title_en', $page_title_en );
		update_post_meta( $post_id, '_dnt_profile_breadcrumb_label_bn', $breadcrumb_label_bn );
		update_post_meta( $post_id, '_dnt_profile_breadcrumb_label_en', $breadcrumb_label_en );
		update_post_meta( $post_id, '_dnt_profile_photo', $profile_photo );
		update_post_meta( $post_id, '_dnt_profile_photo_alt_bn', $photo_alt_bn );
		update_post_meta( $post_id, '_dnt_profile_photo_alt_en', $photo_alt_en );
		update_post_meta( $post_id, '_dnt_profile_facebook_url', $facebook_url );
		update_post_meta( $post_id, '_dnt_profile_linkedin_url', $linkedin_url );
		update_post_meta( $post_id, '_dnt_profile_contact_email_link', $contact_email_link );
		update_post_meta( $post_id, '_dnt_profile_dept_badge_bn', $dept_badge_bn );
		update_post_meta( $post_id, '_dnt_profile_dept_badge_en', $dept_badge_en );
		update_post_meta( $post_id, '_dnt_profile_person_name_bn', $person_name_bn );
		update_post_meta( $post_id, '_dnt_profile_person_name_en', $person_name_en );
		update_post_meta( $post_id, '_dnt_profile_designation_bn', $designation_bn );
		update_post_meta( $post_id, '_dnt_profile_designation_en', $designation_en );
		update_post_meta( $post_id, '_dnt_profile_email_text', $email_text );
		update_post_meta( $post_id, '_dnt_profile_phone_text_bn', $phone_text_bn );
		update_post_meta( $post_id, '_dnt_profile_phone_text_en', $phone_text_en );
		update_post_meta( $post_id, '_dnt_profile_location_text_bn', $location_text_bn );
		update_post_meta( $post_id, '_dnt_profile_location_text_en', $location_text_en );
		update_post_meta( $post_id, '_dnt_profile_bio_heading_bn', $bio_heading_bn );
		update_post_meta( $post_id, '_dnt_profile_bio_heading_en', $bio_heading_en );
		update_post_meta( $post_id, '_dnt_profile_bio_text_bn', $bio_text_bn );
		update_post_meta( $post_id, '_dnt_profile_bio_text_en', $bio_text_en );
		update_post_meta( $post_id, '_dnt_profile_left_heading_bn', $left_heading_bn );
		update_post_meta( $post_id, '_dnt_profile_left_heading_en', $left_heading_en );
		update_post_meta( $post_id, '_dnt_profile_right_heading_bn', $right_heading_bn );
		update_post_meta( $post_id, '_dnt_profile_right_heading_en', $right_heading_en );
		update_post_meta( $post_id, '_dnt_profile_back_url', $back_url );
		update_post_meta( $post_id, '_dnt_profile_back_label_bn', $back_label_bn );
		update_post_meta( $post_id, '_dnt_profile_back_label_en', $back_label_en );
		update_post_meta( $post_id, '_dnt_profile_print_label_bn', $print_label_bn );
		update_post_meta( $post_id, '_dnt_profile_print_label_en', $print_label_en );

		$clean_left = array();
		if ( isset( $_POST['dnt_profile_left_items'] ) && is_array( $_POST['dnt_profile_left_items'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_profile_left_items'] ) as $row ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $row ) ) {
					continue;
				}
				$title_bn = isset( $row['title_bn'] ) ? sanitize_text_field( (string) $row['title_bn'] ) : '';
				$title_en = isset( $row['title_en'] ) ? sanitize_text_field( (string) $row['title_en'] ) : '';
				$sub_bn   = isset( $row['sub_bn'] ) ? sanitize_text_field( (string) $row['sub_bn'] ) : '';
				$sub_en   = isset( $row['sub_en'] ) ? sanitize_text_field( (string) $row['sub_en'] ) : '';
				if ( '' !== $title_bn || '' !== $title_en || '' !== $sub_bn || '' !== $sub_en ) {
					$clean_left[] = array(
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'sub_bn'   => $sub_bn,
						'sub_en'   => $sub_en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_profile_left_items', $clean_left );

		$clean_right = array();
		if ( isset( $_POST['dnt_profile_right_items'] ) && is_array( $_POST['dnt_profile_right_items'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_profile_right_items'] ) as $row ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $row ) ) {
					continue;
				}
				$title_bn = isset( $row['title_bn'] ) ? sanitize_text_field( (string) $row['title_bn'] ) : '';
				$title_en = isset( $row['title_en'] ) ? sanitize_text_field( (string) $row['title_en'] ) : '';
				$sub_bn   = isset( $row['sub_bn'] ) ? sanitize_text_field( (string) $row['sub_bn'] ) : '';
				$sub_en   = isset( $row['sub_en'] ) ? sanitize_text_field( (string) $row['sub_en'] ) : '';
				if ( '' !== $title_bn || '' !== $title_en || '' !== $sub_bn || '' !== $sub_en ) {
					$clean_right[] = array(
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'sub_bn'   => $sub_bn,
						'sub_en'   => $sub_en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_profile_right_items', $clean_right );
	}
	add_action( 'save_post_page', 'devnahian_save_template_profile_details_metabox' );
}

$profile_id   = get_queried_object_id();
$profile_data = devnahian_get_template_profile_details_meta( $profile_id );

$active_page_title       = devnahian_get_profile_bilingual_val( $profile_data['page_title_bn'], $profile_data['page_title_en'] );
$active_breadcrumb_label = devnahian_get_profile_bilingual_val( $profile_data['breadcrumb_label_bn'], $profile_data['breadcrumb_label_en'] );
$active_photo_alt        = devnahian_get_profile_bilingual_val( $profile_data['photo_alt_bn'], $profile_data['photo_alt_en'] );
$active_dept_badge       = devnahian_get_profile_bilingual_val( $profile_data['dept_badge_bn'], $profile_data['dept_badge_en'] );
$active_person_name      = devnahian_get_profile_bilingual_val( $profile_data['person_name_bn'], $profile_data['person_name_en'] );
$active_designation      = devnahian_get_profile_bilingual_val( $profile_data['designation_bn'], $profile_data['designation_en'] );
$active_phone_text       = devnahian_get_profile_bilingual_val( $profile_data['phone_text_bn'], $profile_data['phone_text_en'] );
$active_location_text    = devnahian_get_profile_bilingual_val( $profile_data['location_text_bn'], $profile_data['location_text_en'] );
$active_bio_heading      = devnahian_get_profile_bilingual_val( $profile_data['bio_heading_bn'], $profile_data['bio_heading_en'] );
$active_bio_text         = devnahian_get_profile_bilingual_val( $profile_data['bio_text_bn'], $profile_data['bio_text_en'] );
$active_left_heading     = devnahian_get_profile_bilingual_val( $profile_data['left_heading_bn'], $profile_data['left_heading_en'] );
$active_right_heading    = devnahian_get_profile_bilingual_val( $profile_data['right_heading_bn'], $profile_data['right_heading_en'] );
$active_back_label       = devnahian_get_profile_bilingual_val( $profile_data['back_label_bn'], $profile_data['back_label_en'] );
$active_print_label      = devnahian_get_profile_bilingual_val( $profile_data['print_label_bn'], $profile_data['print_label_en'] );

$profile_inline_css = '.dnt-breadcrumb-sep svg{opacity:0.7;}.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}.dnt-pd-wrapper{max-width:1000px;margin:0 auto;}.dnt-pd-card{background:#ffffff;border-radius:20px;box-shadow:0 20px 40px rgba(0,0,0,0.05);overflow:hidden;margin-bottom:30px;}.dnt-pd-header-grid{display:grid;grid-template-columns:320px 1fr;background:linear-gradient(135deg,#f8fafc 0%%,#edf2f7 100%%);border-bottom:1px solid #e2e8f0;}.dnt-pd-image-area{padding:40px;text-align:center;background:#ffffff;border-right:1px solid #e2e8f0;}.dnt-pd-img{width:210px;height:210px;border-radius:16px;object-fit:cover;border:5px solid #f1f5f9;box-shadow:0 10px 25px rgba(0,0,0,0.08);margin-bottom:20px;}.dnt-pd-social{display:flex;justify-content:center;gap:12px;}.dnt-pd-social a{display:flex;align-items:center;justify-content:center;width:40px;height:40px;background:#f1f5f9;color:#64748b;border-radius:10px;transition:0.3s;text-decoration:none;}.dnt-pd-social a:hover{background:var(--dnt-color-primary,#2563eb);color:#ffffff;transform:translateY(-2px);}.dnt-pd-core-info{padding:45px 40px;}.dnt-pd-badge{display:inline-block;background:rgba(16,185,129,0.1);color:#059669;padding:6px 16px;border-radius:50px;font-size:0.9rem;font-weight:600;margin-bottom:15px;border:1px solid #a7f3d0;}.dnt-pd-name{font-size:2.1rem;color:var(--dnt-color-primary-dark,#1e293b);margin:0 0 8px 0;line-height:1.2;}.dnt-pd-designation{font-size:1.15rem;color:#475569;font-weight:500;margin-bottom:25px;}.dnt-pd-contact-list{list-style:none;padding:0;margin:0;display:grid;gap:15px;}.dnt-pd-contact-list li{display:flex;align-items:center;gap:12px;font-size:1.05rem;color:#334155;}.dnt-pd-contact-icon{width:36px;height:36px;background:#ffffff;border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--dnt-color-primary,#2563eb);box-shadow:0 2px 8px rgba(0,0,0,0.05);flex-shrink:0;}.dnt-pd-body-area{padding:40px;}.dnt-pd-section-title{font-size:1.35rem;color:var(--dnt-color-primary-dark,#1e293b);margin:0 0 20px 0;display:flex;align-items:center;gap:10px;border-bottom:2px solid #f1f5f9;padding-bottom:10px;}.dnt-pd-section-icon{fill:var(--dnt-color-primary,#2563eb);}.dnt-pd-bio{font-size:1.05rem;line-height:1.8;color:#475569;margin-bottom:35px;text-align:justify;}.dnt-pd-two-col{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:40px;}.dnt-pd-item-list{list-style:none;padding:0;margin:0;}.dnt-pd-item-list li{position:relative;padding-left:24px;margin-bottom:18px;}.dnt-pd-item-list li::before{content:"";position:absolute;left:0;top:7px;width:9px;height:9px;background:var(--dnt-color-primary,#2563eb);border-radius:50%%;}.dnt-pd-item-title{font-weight:700;font-size:1.08rem;color:#1e293b;margin:0 0 4px 0;}.dnt-pd-item-sub{font-size:0.95rem;color:#64748b;display:block;}.dnt-pd-footer{background:#fafafa;border-top:1px solid #f1f5f9;padding:20px 40px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;}.dnt-pd-back-link{color:#64748b;text-decoration:none;display:inline-flex;align-items:center;gap:8px;font-weight:500;}.dnt-pd-print-btn{background:transparent;border:1px solid #cbd5e1;padding:8px 16px;border-radius:6px;color:#475569;cursor:pointer;display:inline-flex;align-items:center;gap:8px;transition:0.2s;}@media (max-width:768px){.dnt-pd-header-grid{grid-template-columns:1fr;}.dnt-pd-image-area{border-right:none;border-bottom:1px solid #e2e8f0;}.dnt-pd-core-info,.dnt-pd-body-area,.dnt-pd-footer{padding:25px 20px;}}';
if ( '' !== $profile_data['banner_bg'] ) {
	$profile_inline_css .= sprintf(
		'.dnt-profile-details-banner{background-image:url("%1$s");background-size:cover;background-position:center;}',
		esc_url( $profile_data['banner_bg'] )
	);
}
wp_add_inline_style( 'devnahian-main-style', $profile_inline_css );

$profile_inline_js = "document.addEventListener('DOMContentLoaded',function(){var printBtn=document.getElementById('dntPrintProfileDetailsBtn');if(printBtn){printBtn.addEventListener('click',function(){window.print();});}});";
wp_add_inline_script( 'devnahian-main', $profile_inline_js );

get_header();
?>
	<?php if ( '' !== $active_page_title || '' !== $active_breadcrumb_label || '' !== $profile_data['banner_bg'] ) : ?>
		<section class="dnt-page-banner dnt-profile-details-banner">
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
			<main class="dnt-pd-wrapper">

				<?php
				$has_social = ( '' !== $profile_data['facebook_url'] || '' !== $profile_data['linkedin_url'] || '' !== $profile_data['contact_email_link'] );
				$has_header = ( '' !== $profile_data['profile_photo'] || $has_social || '' !== $active_dept_badge || '' !== $active_person_name || '' !== $active_designation || '' !== $profile_data['email_text'] || '' !== $active_phone_text || '' !== $active_location_text );
				$has_body   = ( '' !== $active_bio_heading || '' !== $active_bio_text || '' !== $active_left_heading || ! empty( $profile_data['left_items'] ) || '' !== $active_right_heading || ! empty( $profile_data['right_items'] ) );
				$has_footer = ( ( '' !== $profile_data['back_url'] && '' !== $active_back_label ) || '' !== $active_print_label );
				?>

				<?php if ( $has_header || $has_body || $has_footer ) : ?>
					<div class="dnt-pd-card">

						<?php if ( $has_header ) : ?>
							<div class="dnt-pd-header-grid">
								<?php if ( '' !== $profile_data['profile_photo'] || $has_social ) : ?>
									<div class="dnt-pd-image-area">
										<?php if ( '' !== $profile_data['profile_photo'] ) : ?>
											<img src="<?php echo esc_url( $profile_data['profile_photo'] ); ?>" alt="<?php echo esc_attr( $active_photo_alt ); ?>" class="dnt-pd-img">
										<?php endif; ?>

										<?php if ( $has_social ) : ?>
											<div class="dnt-pd-social">
												<?php if ( '' !== $profile_data['facebook_url'] ) : ?>
													<a href="<?php echo esc_url( $profile_data['facebook_url'] ); ?>" target="_blank" rel="noopener noreferrer" title="<?php esc_attr_e( 'Facebook', 'devnahian-school-website' ); ?>">
														<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg>
													</a>
												<?php endif; ?>

												<?php if ( '' !== $profile_data['linkedin_url'] ) : ?>
													<a href="<?php echo esc_url( $profile_data['linkedin_url'] ); ?>" target="_blank" rel="noopener noreferrer" title="<?php esc_attr_e( 'LinkedIn', 'devnahian-school-website' ); ?>">
														<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.32 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.79M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
													</a>
												<?php endif; ?>

												<?php if ( '' !== $profile_data['contact_email_link'] ) : ?>
													<a href="mailto:<?php echo esc_attr( $profile_data['contact_email_link'] ); ?>" title="<?php esc_attr_e( 'Email', 'devnahian-school-website' ); ?>">
														<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
													</a>
												<?php endif; ?>
											</div>
										<?php endif; ?>
									</div>
								<?php endif; ?>

								<div class="dnt-pd-core-info">
									<?php if ( '' !== $active_dept_badge ) : ?>
										<span class="dnt-pd-badge"><?php echo esc_html( $active_dept_badge ); ?></span>
									<?php endif; ?>

									<?php if ( '' !== $active_person_name ) : ?>
										<h1 class="dnt-pd-name"><?php echo esc_html( $active_person_name ); ?></h1>
									<?php endif; ?>

									<?php if ( '' !== $active_designation ) : ?>
										<p class="dnt-pd-designation"><?php echo esc_html( $active_designation ); ?></p>
									<?php endif; ?>

									<?php if ( '' !== $profile_data['email_text'] || '' !== $active_phone_text || '' !== $active_location_text ) : ?>
										<ul class="dnt-pd-contact-list">
											<?php if ( '' !== $profile_data['email_text'] ) : ?>
												<li>
													<div class="dnt-pd-contact-icon">
														<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
													</div>
													<span><?php echo esc_html( $profile_data['email_text'] ); ?></span>
												</li>
											<?php endif; ?>

											<?php if ( '' !== $active_phone_text ) : ?>
												<li>
													<div class="dnt-pd-contact-icon">
														<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
													</div>
													<span><?php echo esc_html( $active_phone_text ); ?></span>
												</li>
											<?php endif; ?>

											<?php if ( '' !== $active_location_text ) : ?>
												<li>
													<div class="dnt-pd-contact-icon">
														<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
													</div>
													<span><?php echo esc_html( $active_location_text ); ?></span>
												</li>
											<?php endif; ?>
										</ul>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( $has_body ) : ?>
							<div class="dnt-pd-body-area">
								<?php if ( '' !== $active_bio_heading ) : ?>
									<h2 class="dnt-pd-section-title">
										<svg viewBox="0 0 24 24" width="22" height="22" class="dnt-pd-section-icon" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
										<?php echo esc_html( $active_bio_heading ); ?>
									</h2>
								<?php endif; ?>

								<?php if ( '' !== $active_bio_text ) : ?>
									<div class="dnt-pd-bio">
										<p><?php echo wp_kses_post( nl2br( esc_html( $active_bio_text ) ) ); ?></p>
									</div>
								<?php endif; ?>

								<?php if ( '' !== $active_left_heading || ! empty( $profile_data['left_items'] ) || '' !== $active_right_heading || ! empty( $profile_data['right_items'] ) ) : ?>
									<div class="dnt-pd-two-col">
										<?php if ( '' !== $active_left_heading || ! empty( $profile_data['left_items'] ) ) : ?>
											<div>
												<?php if ( '' !== $active_left_heading ) : ?>
													<h2 class="dnt-pd-section-title">
														<svg viewBox="0 0 24 24" width="22" height="22" class="dnt-pd-section-icon" aria-hidden="true"><path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72l5 2.73 5-2.73v3.72z"/></svg>
														<?php echo esc_html( $active_left_heading ); ?>
													</h2>
												<?php endif; ?>

												<?php if ( ! empty( $profile_data['left_items'] ) ) : ?>
													<ul class="dnt-pd-item-list">
														<?php
														foreach ( $profile_data['left_items'] as $row ) :
															$r_title = devnahian_get_profile_bilingual_val( $row['title_bn'], $row['title_en'] );
															$r_sub   = devnahian_get_profile_bilingual_val( $row['sub_bn'], $row['sub_en'] );
															?>
															<li>
																<?php if ( '' !== $r_title ) : ?>
																	<p class="dnt-pd-item-title"><?php echo esc_html( $r_title ); ?></p>
																<?php endif; ?>
																<?php if ( '' !== $r_sub ) : ?>
																	<span class="dnt-pd-item-sub"><?php echo esc_html( $r_sub ); ?></span>
																<?php endif; ?>
															</li>
														<?php endforeach; ?>
													</ul>
												<?php endif; ?>
											</div>
										<?php endif; ?>

										<?php if ( '' !== $active_right_heading || ! empty( $profile_data['right_items'] ) ) : ?>
											<div>
												<?php if ( '' !== $active_right_heading ) : ?>
													<h2 class="dnt-pd-section-title">
														<svg viewBox="0 0 24 24" width="22" height="22" class="dnt-pd-section-icon" aria-hidden="true"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-9 14l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
														<?php echo esc_html( $active_right_heading ); ?>
													</h2>
												<?php endif; ?>

												<?php if ( ! empty( $profile_data['right_items'] ) ) : ?>
													<ul class="dnt-pd-item-list">
														<?php
														foreach ( $profile_data['right_items'] as $row ) :
															$r_title = devnahian_get_profile_bilingual_val( $row['title_bn'], $row['title_en'] );
															$r_sub   = devnahian_get_profile_bilingual_val( $row['sub_bn'], $row['sub_en'] );
															?>
															<li>
																<?php if ( '' !== $r_title ) : ?>
																	<p class="dnt-pd-item-title"><?php echo esc_html( $r_title ); ?></p>
																<?php endif; ?>
																<?php if ( '' !== $r_sub ) : ?>
																	<span class="dnt-pd-item-sub"><?php echo esc_html( $r_sub ); ?></span>
																<?php endif; ?>
															</li>
														<?php endforeach; ?>
													</ul>
												<?php endif; ?>
											</div>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<?php if ( $has_footer ) : ?>
							<div class="dnt-pd-footer">
								<?php if ( '' !== $profile_data['back_url'] && '' !== $active_back_label ) : ?>
									<a href="<?php echo esc_url( $profile_data['back_url'] ); ?>" class="dnt-pd-back-link">
										<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
										<?php echo esc_html( $active_back_label ); ?>
									</a>
								<?php endif; ?>

								<?php if ( '' !== $active_print_label ) : ?>
									<button type="button" id="dntPrintProfileDetailsBtn" class="dnt-pd-print-btn">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
										<?php echo esc_html( $active_print_label ); ?>
									</button>
								<?php endif; ?>
							</div>
						<?php endif; ?>

					</div>
				<?php endif; ?>

			</main>
		</div>
	</section>

<?php get_footer(); ?>