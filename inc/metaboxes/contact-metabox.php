<?php
/**
 * Dedicated Bilingual Meta Box for Contact Page Template.
 * File: inc/page-contact-metabox.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_contact_mb_field_map' ) ) {
	/**
	 * Field key => sanitization type map for Contact template meta.
	 *
	 * @return array<string, string>
	 */
	function devnahian_contact_mb_field_map() {
		return array(
			'banner_bg'           => 'url',
			'map_embed_url'       => 'url',
			'phone_raw'           => 'text',
			'email_address'       => 'email',
			'page_title_bn'       => 'text',
			'page_title_en'       => 'text',
			'breadcrumb_label_bn' => 'text',
			'breadcrumb_label_en' => 'text',
			'info_heading_bn'     => 'text',
			'info_heading_en'     => 'text',
			'address_title_bn'    => 'text',
			'address_title_en'    => 'text',
			'address_text_bn'     => 'textarea',
			'address_text_en'     => 'textarea',
			'phone_title_bn'      => 'text',
			'phone_title_en'      => 'text',
			'phone_label_bn'      => 'text',
			'phone_label_en'      => 'text',
			'phone_display_bn'    => 'text',
			'phone_display_en'    => 'text',
			'email_title_bn'      => 'text',
			'email_title_en'      => 'text',
			'hours_title_bn'      => 'text',
			'hours_title_en'      => 'text',
			'hours_text_bn'       => 'textarea',
			'hours_text_en'       => 'textarea',
			'form_heading_bn'     => 'text',
			'form_heading_en'     => 'text',
			'label_name_bn'       => 'text',
			'label_name_en'       => 'text',
			'ph_name_bn'          => 'text',
			'ph_name_en'          => 'text',
			'label_phone_bn'      => 'text',
			'label_phone_en'      => 'text',
			'ph_phone_bn'         => 'text',
			'ph_phone_en'         => 'text',
			'label_email_bn'      => 'text',
			'label_email_en'      => 'text',
			'ph_email_bn'         => 'text',
			'ph_email_en'         => 'text',
			'label_subject_bn'    => 'text',
			'label_subject_en'    => 'text',
			'ph_subject_bn'       => 'text',
			'ph_subject_en'       => 'text',
			'label_message_bn'    => 'text',
			'label_message_en'    => 'text',
			'ph_message_bn'       => 'text',
			'ph_message_en'       => 'text',
			'btn_reset_bn'        => 'text',
			'btn_reset_en'        => 'text',
			'btn_submit_bn'       => 'text',
			'btn_submit_en'       => 'text',
			'feedback_notice_bn'  => 'text',
			'feedback_notice_en'  => 'text',
			'map_heading_bn'      => 'text',
			'map_heading_en'      => 'text',
			'map_title_bn'        => 'text',
			'map_title_en'        => 'text',
		);
	}
}

if ( ! function_exists( 'devnahian_contact_mb_sanitize_value' ) ) {
	/**
	 * Sanitize a contact meta value by field type.
	 *
	 * @param mixed  $raw  Raw value.
	 * @param string $type Sanitization type ('url', 'email', 'textarea', 'text').
	 * @return string
	 */
	function devnahian_contact_mb_sanitize_value( $raw, $type ) {
		$str = (string) $raw;
		if ( 'url' === $type ) {
			return esc_url_raw( $str );
		}
		if ( 'email' === $type ) {
			return sanitize_email( $str );
		}
		if ( 'textarea' === $type ) {
			return sanitize_textarea_field( $str );
		}
		return sanitize_text_field( $str );
	}
}

if ( ! function_exists( 'devnahian_is_contact_template' ) ) {
	/**
	 * Check if the current page uses Contact template.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_contact_template( $post_id ) {
		return devnahian_mb_is_template_assigned( $post_id, array( 'template-contact.php', 'contact.php' ), 'contact' );
	}
}

if ( ! function_exists( 'devnahian_get_contact_bilingual_val' ) ) {
	/**
	 * Pick value based on active locale (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_contact_bilingual_val( $bn_val, $en_val ) {
		return devnahian_mb_pick_bilingual( $bn_val, $en_val );
	}
}

if ( ! function_exists( 'devnahian_get_template_contact_meta' ) ) {
	/**
	 * Retrieve saved bilingual Contact template meta values without default/demo data.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, string>
	 */
	function devnahian_get_template_contact_meta( $post_id ) {
		$post_id = absint( $post_id );
		$keys    = devnahian_contact_mb_field_map();
		$data    = array();

		foreach ( $keys as $key => $type ) {
			if ( ! $post_id ) {
				$data[ $key ] = '';
				continue;
			}
			$raw          = get_post_meta( $post_id, '_dnt_contact_' . $key, true );
			$data[ $key ] = devnahian_contact_mb_sanitize_value( $raw, $type );
		}

		return $data;
	}
}

if ( ! function_exists( 'devnahian_contact_mb_render_input' ) ) {
	/**
	 * Render a single Contact metabox input or textarea field.
	 *
	 * @param string $key   Field key without prefix.
	 * @param string $label Field label.
	 * @param string $type  Input type ('text', 'email', 'url', 'textarea').
	 * @param string $value Current value.
	 * @param int    $rows  Textarea rows.
	 */
	function devnahian_contact_mb_render_input( $key, $label, $type, $value, $rows = 2 ) {
		$id   = 'dnt_contact_' . $key;
		$name = 'dnt_contact_' . $key;
		echo '<div class="dnt-mb-field">';
		echo '<label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>';
		if ( 'textarea' === $type ) {
			echo '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="' . absint( $rows ) . '">' . esc_textarea( $value ) . '</textarea>';
		} else {
			$attr_val = ( 'url' === $type ) ? esc_url( $value ) : esc_attr( $value );
			echo '<input type="' . esc_attr( $type ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . $attr_val . '">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '</div>';
	}
}

add_action(
	'add_meta_boxes',
	static function ( $post_type, $post ) {
		if ( 'page' === $post_type && isset( $post->ID ) && devnahian_is_contact_template( $post->ID ) ) {
			add_meta_box(
				'template-contact-metabox',
				__( 'Contact Page Settings', 'devnahian-school-website' ),
				'devnahian_render_template_contact_metabox',
				'page',
				'normal',
				'high'
			);
		}
	},
	10,
	2
);

add_action(
	'admin_enqueue_scripts',
	static function ( $hook ) {
		if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) && devnahian_is_contact_template( devnahian_mb_get_current_page_id() ) ) {
			devnahian_mb_enqueue_shared_assets( true, false );
		}
	}
);

if ( ! function_exists( 'devnahian_render_template_contact_metabox' ) ) {
	/**
	 * Render dedicated bilingual Contact template metabox.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_contact_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_contact_meta_action', 'devnahian_template_contact_nonce' );
		$lang_mode = devnahian_mb_get_lang_mode();
		$show_bn   = ( 'en_only' !== $lang_mode );
		$show_en   = ( 'bn_only' !== $lang_mode );
		$grid_cls  = ( $show_bn && $show_en ) ? 'dnt-mb-grid-2' : 'dnt-mb-grid-2 is-single';
		$data      = devnahian_get_template_contact_meta( $post->ID );
		?>
		<div class="dnt-mb-wrap">
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( 'সাধারণ সেটিংস (Common Settings)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-mb-field dnt-mb-mb-md">
					<label><?php esc_html_e( 'ব্যানার ব্যাকগ্রাউন্ড ছবি (Banner Background Image)', 'devnahian-school-website' ); ?></label>
					<div class="dnt-mb-img-row">
						<div class="dnt-mb-prev">
							<?php if ( '' !== $data['banner_bg'] ) : ?>
								<img src="<?php echo esc_url( $data['banner_bg'] ); ?>" alt="<?php esc_attr_e( 'Banner Preview', 'devnahian-school-website' ); ?>">
							<?php else : ?>
								<span><?php esc_html_e( 'কোনো ছবি নেই', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
						</div>
						<div class="dnt-mb-flex-1">
							<input type="url" class="dnt-mb-img-input" name="dnt_contact_banner_bg" value="<?php echo esc_url( $data['banner_bg'] ); ?>" readonly>
							<div class="dnt-mb-flex-row dnt-mb-mt-sm">
								<button type="button" class="button dnt-mb-btn-add dnt-mb-upload-btn"><?php esc_html_e( 'ছবি নির্বাচন / আপলোড করুন', 'devnahian-school-website' ); ?></button>
								<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn <?php echo '' === $data['banner_bg'] ? 'dnt-mb-hidden' : ''; ?>" data-remove-target=".dnt-mb-img-row"><?php esc_html_e( 'ছবি সরান', 'devnahian-school-website' ); ?></button>
							</div>
						</div>
					</div>
				</div>

				<div class="dnt-mb-grid-2 dnt-mb-mb-md">
					<?php devnahian_contact_mb_render_input( 'phone_raw', __( 'ডায়াল ফোন নম্বর (Tel Link, e.g. +8801755592295)', 'devnahian-school-website' ), 'text', $data['phone_raw'] ); ?>
					<?php devnahian_contact_mb_render_input( 'email_address', __( 'ইমেইল ঠিকানা (Email Address)', 'devnahian-school-website' ), 'email', $data['email_address'] ); ?>
				</div>

				<?php devnahian_contact_mb_render_input( 'map_embed_url', __( 'Google Map Embed URL (iframe src)', 'devnahian-school-website' ), 'url', $data['map_embed_url'] ); ?>
			</div>

			<?php if ( $show_bn && $show_en ) : ?>
				<div class="dnt-mb-sub-tabs">
					<button type="button" class="dnt-mb-sub-tab is-active" data-tab="bn"><?php esc_html_e( 'বাংলা কন্টেন্ট (Primary)', 'devnahian-school-website' ); ?></button>
					<button type="button" class="dnt-mb-sub-tab" data-tab="en"><?php esc_html_e( 'English Content (Secondary)', 'devnahian-school-website' ); ?></button>
				</div>
			<?php endif; ?>

			<?php if ( $show_bn ) : ?>
				<div class="dnt-mb-sub-panel" data-panel="bn">
					<div class="dnt-mb-box">
						<h4 class="dnt-mb-box-title"><?php esc_html_e( '১. ব্যানার ও ব্রেডক্রাম্ব (বাংলা)', 'devnahian-school-website' ); ?></h4>
						<div class="<?php echo esc_attr( $grid_cls ); ?>">
							<?php devnahian_contact_mb_render_input( 'page_title_bn', __( 'ব্যানার শিরোনাম (বাংলা)', 'devnahian-school-website' ), 'text', $data['page_title_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'breadcrumb_label_bn', __( 'ব্রেডক্রাম্ব লেবেল (বাংলা)', 'devnahian-school-website' ), 'text', $data['breadcrumb_label_bn'] ); ?>
						</div>
					</div>

					<div class="dnt-mb-box">
						<h4 class="dnt-mb-box-title"><?php esc_html_e( '২. যোগাযোগের তথ্য কার্ডসমূহ (বাংলা)', 'devnahian-school-website' ); ?></h4>
						<?php devnahian_contact_mb_render_input( 'info_heading_bn', __( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ), 'text', $data['info_heading_bn'] ); ?>
						<div class="<?php echo esc_attr( $grid_cls ); ?>">
							<?php devnahian_contact_mb_render_input( 'address_title_bn', __( 'ঠিকানা কার্ড শিরোনাম (বাংলা)', 'devnahian-school-website' ), 'text', $data['address_title_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'email_title_bn', __( 'ইমেইল কার্ড শিরোনাম (বাংলা)', 'devnahian-school-website' ), 'text', $data['email_title_bn'] ); ?>
						</div>
						<?php devnahian_contact_mb_render_input( 'address_text_bn', __( 'প্রতিষ্ঠানের ঠিকানা (বাংলা)', 'devnahian-school-website' ), 'textarea', $data['address_text_bn'], 2 ); ?>
						<div class="<?php echo esc_attr( $grid_cls ); ?>">
							<?php devnahian_contact_mb_render_input( 'phone_title_bn', __( 'ফোন কার্ড শিরোনাম (বাংলা)', 'devnahian-school-website' ), 'text', $data['phone_title_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'phone_label_bn', __( 'ফোন প্রিফিক্স লেবেল (বাংলা)', 'devnahian-school-website' ), 'text', $data['phone_label_bn'] ); ?>
						</div>
						<div class="<?php echo esc_attr( $grid_cls ); ?>">
							<?php devnahian_contact_mb_render_input( 'phone_display_bn', __( 'প্রদর্শিত ফোন নম্বর (বাংলা)', 'devnahian-school-website' ), 'text', $data['phone_display_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'hours_title_bn', __( 'অফিস সময়সূচি কার্ড শিরোনাম (বাংলা)', 'devnahian-school-website' ), 'text', $data['hours_title_bn'] ); ?>
						</div>
						<?php devnahian_contact_mb_render_input( 'hours_text_bn', __( 'অফিস সময়সূচি বিবরণ (বাংলা)', 'devnahian-school-website' ), 'textarea', $data['hours_text_bn'], 2 ); ?>
					</div>

					<div class="dnt-mb-box">
						<h4 class="dnt-mb-box-title"><?php esc_html_e( '৩. যোগাযোগ ফর্ম ও ম্যাপ (বাংলা)', 'devnahian-school-website' ); ?></h4>
						<?php devnahian_contact_mb_render_input( 'form_heading_bn', __( 'ফর্ম সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ), 'text', $data['form_heading_bn'] ); ?>
						<div class="<?php echo esc_attr( $grid_cls ); ?>">
							<?php devnahian_contact_mb_render_input( 'label_name_bn', __( 'নাম ফিল্ড লেবেল (বাংলা)', 'devnahian-school-website' ), 'text', $data['label_name_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'ph_name_bn', __( 'নাম প্লেসহোল্ডার (বাংলা)', 'devnahian-school-website' ), 'text', $data['ph_name_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'label_phone_bn', __( 'মোবাইল ফিল্ড লেবেল (বাংলা)', 'devnahian-school-website' ), 'text', $data['label_phone_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'ph_phone_bn', __( 'মোবাইল প্লেসহোল্ডার (বাংলা)', 'devnahian-school-website' ), 'text', $data['ph_phone_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'label_email_bn', __( 'ইমেইল ফিল্ড লেবেল (বাংলা)', 'devnahian-school-website' ), 'text', $data['label_email_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'ph_email_bn', __( 'ইমেইল প্লেসহোল্ডার (বাংলা)', 'devnahian-school-website' ), 'text', $data['ph_email_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'label_subject_bn', __( 'বিষয় ফিল্ড লেবেল (বাংলা)', 'devnahian-school-website' ), 'text', $data['label_subject_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'ph_subject_bn', __( 'বিষয় প্লেসহোল্ডার (বাংলা)', 'devnahian-school-website' ), 'text', $data['ph_subject_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'label_message_bn', __( 'বার্তা ফিল্ড লেবেল (বাংলা)', 'devnahian-school-website' ), 'text', $data['label_message_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'ph_message_bn', __( 'বার্তা প্লেসহোল্ডার (বাংলা)', 'devnahian-school-website' ), 'text', $data['ph_message_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'btn_reset_bn', __( 'রিসেট বাটন টেক্সট (বাংলা)', 'devnahian-school-website' ), 'text', $data['btn_reset_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'btn_submit_bn', __( 'সাবমিট বাটন টেক্সট (বাংলা)', 'devnahian-school-website' ), 'text', $data['btn_submit_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'map_heading_bn', __( 'ম্যাপ সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ), 'text', $data['map_heading_bn'] ); ?>
							<?php devnahian_contact_mb_render_input( 'map_title_bn', __( 'ম্যাপ Iframe Title (বাংলা)', 'devnahian-school-website' ), 'text', $data['map_title_bn'] ); ?>
						</div>
						<?php devnahian_contact_mb_render_input( 'feedback_notice_bn', __( 'ফর্ম ফিডব্যাক বার্তা (বাংলা)', 'devnahian-school-website' ), 'text', $data['feedback_notice_bn'] ); ?>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( $show_en ) : ?>
				<div class="dnt-mb-sub-panel <?php echo $show_bn ? 'dnt-mb-hidden' : ''; ?>" data-panel="en">
					<div class="dnt-mb-box">
						<h4 class="dnt-mb-box-title"><?php esc_html_e( '1. Banner & Breadcrumb (English)', 'devnahian-school-website' ); ?></h4>
						<div class="<?php echo esc_attr( $grid_cls ); ?>">
							<?php devnahian_contact_mb_render_input( 'page_title_en', __( 'Banner Title (English)', 'devnahian-school-website' ), 'text', $data['page_title_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'breadcrumb_label_en', __( 'Breadcrumb Label (English)', 'devnahian-school-website' ), 'text', $data['breadcrumb_label_en'] ); ?>
						</div>
					</div>

					<div class="dnt-mb-box">
						<h4 class="dnt-mb-box-title"><?php esc_html_e( '2. Contact Info Cards (English)', 'devnahian-school-website' ); ?></h4>
						<?php devnahian_contact_mb_render_input( 'info_heading_en', __( 'Section Heading (English)', 'devnahian-school-website' ), 'text', $data['info_heading_en'] ); ?>
						<div class="<?php echo esc_attr( $grid_cls ); ?>">
							<?php devnahian_contact_mb_render_input( 'address_title_en', __( 'Address Card Title (English)', 'devnahian-school-website' ), 'text', $data['address_title_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'email_title_en', __( 'Email Card Title (English)', 'devnahian-school-website' ), 'text', $data['email_title_en'] ); ?>
						</div>
						<?php devnahian_contact_mb_render_input( 'address_text_en', __( 'Institution Address (English)', 'devnahian-school-website' ), 'textarea', $data['address_text_en'], 2 ); ?>
						<div class="<?php echo esc_attr( $grid_cls ); ?>">
							<?php devnahian_contact_mb_render_input( 'phone_title_en', __( 'Phone Card Title (English)', 'devnahian-school-website' ), 'text', $data['phone_title_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'phone_label_en', __( 'Phone Prefix Label (English)', 'devnahian-school-website' ), 'text', $data['phone_label_en'] ); ?>
						</div>
						<div class="<?php echo esc_attr( $grid_cls ); ?>">
							<?php devnahian_contact_mb_render_input( 'phone_display_en', __( 'Displayed Phone Number (English)', 'devnahian-school-website' ), 'text', $data['phone_display_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'hours_title_en', __( 'Office Hours Card Title (English)', 'devnahian-school-website' ), 'text', $data['hours_title_en'] ); ?>
						</div>
						<?php devnahian_contact_mb_render_input( 'hours_text_en', __( 'Office Hours Details (English)', 'devnahian-school-website' ), 'textarea', $data['hours_text_en'], 2 ); ?>
					</div>

					<div class="dnt-mb-box">
						<h4 class="dnt-mb-box-title"><?php esc_html_e( '3. Contact Form & Map (English)', 'devnahian-school-website' ); ?></h4>
						<?php devnahian_contact_mb_render_input( 'form_heading_en', __( 'Form Section Heading (English)', 'devnahian-school-website' ), 'text', $data['form_heading_en'] ); ?>
						<div class="<?php echo esc_attr( $grid_cls ); ?>">
							<?php devnahian_contact_mb_render_input( 'label_name_en', __( 'Name Field Label (English)', 'devnahian-school-website' ), 'text', $data['label_name_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'ph_name_en', __( 'Name Placeholder (English)', 'devnahian-school-website' ), 'text', $data['ph_name_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'label_phone_en', __( 'Phone Field Label (English)', 'devnahian-school-website' ), 'text', $data['label_phone_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'ph_phone_en', __( 'Phone Placeholder (English)', 'devnahian-school-website' ), 'text', $data['ph_phone_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'label_email_en', __( 'Email Field Label (English)', 'devnahian-school-website' ), 'text', $data['label_email_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'ph_email_en', __( 'Email Placeholder (English)', 'devnahian-school-website' ), 'text', $data['ph_email_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'label_subject_en', __( 'Subject Field Label (English)', 'devnahian-school-website' ), 'text', $data['label_subject_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'ph_subject_en', __( 'Subject Placeholder (English)', 'devnahian-school-website' ), 'text', $data['ph_subject_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'label_message_en', __( 'Message Field Label (English)', 'devnahian-school-website' ), 'text', $data['label_message_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'ph_message_en', __( 'Message Placeholder (English)', 'devnahian-school-website' ), 'text', $data['ph_message_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'btn_reset_en', __( 'Reset Button Label (English)', 'devnahian-school-website' ), 'text', $data['btn_reset_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'btn_submit_en', __( 'Submit Button Label (English)', 'devnahian-school-website' ), 'text', $data['btn_submit_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'map_heading_en', __( 'Map Section Heading (English)', 'devnahian-school-website' ), 'text', $data['map_heading_en'] ); ?>
							<?php devnahian_contact_mb_render_input( 'map_title_en', __( 'Map Iframe Title (English)', 'devnahian-school-website' ), 'text', $data['map_title_en'] ); ?>
						</div>
						<?php devnahian_contact_mb_render_input( 'feedback_notice_en', __( 'Form Feedback Message (English)', 'devnahian-school-website' ), 'text', $data['feedback_notice_en'] ); ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}

add_action(
	'save_post_page',
	static function ( $post_id ) {
		if ( ! devnahian_mb_can_save_page( $post_id, 'devnahian_template_contact_nonce', 'devnahian_save_template_contact_meta_action' ) ) {
			return;
		}
		if ( ! devnahian_is_contact_template( $post_id ) ) {
			return;
		}

		foreach ( devnahian_contact_mb_field_map() as $key => $type ) {
			$post_key = 'dnt_contact_' . $key;
			$raw      = isset( $_POST[ $post_key ] ) ? wp_unslash( $_POST[ $post_key ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			update_post_meta( $post_id, '_dnt_contact_' . $key, devnahian_contact_mb_sanitize_value( $raw, $type ) );
		}
	}
);