<?php
/**
 * Custom Bilingual Meta Boxes for Infrastructure Template.
 * File: inc/page-infrastructure-metaboxes.php
 *
 * @package Devnahian_School_Website
 * @subpackage DNT_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_get_infra_bilingual_val' ) ) {
	/**
	 * Resolve bilingual text based on active site language.
	 *
	 * @param string $bn Bangla text.
	 * @param string $en English text.
	 * @return string
	 */
	function devnahian_get_infra_bilingual_val( $bn, $en = '' ) {
		return devnahian_mb_pick_bilingual( $bn, $en );
	}
}

if ( ! function_exists( 'devnahian_is_infrastructure_template_assigned' ) ) {
	/**
	 * Check whether the given page uses an Infrastructure template.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_infrastructure_template_assigned( $post_id ) {
		return devnahian_mb_is_template_assigned(
			$post_id,
			array( 'template-infrastructure.php', 'infrastructure.php' ),
			'infrastructure'
		);
	}
}

if ( ! function_exists( 'devnahian_infra_icon_options' ) ) {
	/**
	 * Icon choices for Infrastructure facility cards.
	 *
	 * @return array<string, string>
	 */
	function devnahian_infra_icon_options() {
		return array(
			'science'    => 'Science Lab (বিজ্ঞানাগার)',
			'ict'        => 'ICT / Computer Lab (আইসিটি ল্যাব)',
			'library'    => 'Central Library (লাইব্রেরি)',
			'playground' => 'Playground / Sports (খেলার মাঠ)',
			'auditorium' => 'Auditorium / Conference Hall (মিলনায়তন)',
			'mosque'     => 'Mosque & Security (মসজিদ ও নিরাপত্তা)',
			'building'   => 'Academic Building (একাডেমিক ভবন)',
			'transport'  => 'Transport / Bus (পরিবহন সুবিধা)',
		);
	}
}

if ( ! function_exists( 'devnahian_get_template_infrastructure_meta' ) ) {
	/**
	 * Retrieve saved infrastructure meta values for a page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_infrastructure_meta( $post_id ) {
		$post_id = absint( $post_id );
		$saved   = $post_id ? get_post_meta( $post_id, '_devnahian_infrastructure_data', true ) : array();
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}

		$defaults = array(
			'main_heading_bn'    => '',
			'main_heading_en'    => '',
			'intro_text_bn'      => '',
			'intro_text_en'      => '',
			'highlight_img'      => '',
			'highlight_title_bn' => '',
			'highlight_title_en' => '',
			'highlight_desc_bn'  => '',
			'highlight_desc_en'  => '',
			'highlight_list_bn'  => '',
			'highlight_list_en'  => '',
			'facilities'         => array(),
		);

		return wp_parse_args( $saved, $defaults );
	}
}

add_action(
	'add_meta_boxes',
	static function ( $post_type, $post ) {
		if ( 'page' === $post_type && $post instanceof WP_Post && devnahian_is_infrastructure_template_assigned( $post->ID ) ) {
			add_meta_box(
				'devnahian_infrastructure_metabox',
				__( 'ভৌত অবকাঠামো পেইজ সেটিংস (Infrastructure Content — BN & EN)', 'devnahian-school-website' ),
				'devnahian_render_infrastructure_metabox',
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
		if ( in_array( $hook, array( 'post.php', 'post-new.php' ), true ) && devnahian_is_infrastructure_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			devnahian_mb_enqueue_shared_assets( true, false );
		}
	}
);

if ( ! function_exists( 'devnahian_infra_render_image_field' ) ) {
	/**
	 * Render reusable image picker control for Infrastructure metabox.
	 *
	 * @param string $label      Field label.
	 * @param string $input_name Input name attribute.
	 * @param string $value      Current image URL.
	 * @param string $btn_label  Upload button label.
	 */
	function devnahian_infra_render_image_field( $label, $input_name, $value, $btn_label ) {
		?>
		<div class="dnt-mb-field">
			<label><?php echo esc_html( $label ); ?></label>
			<div class="dnt-mb-img-row">
				<div class="dnt-mb-prev">
					<?php if ( '' !== $value ) : ?>
						<img src="<?php echo esc_url( $value ); ?>" alt="">
					<?php else : ?>
						<span><?php esc_html_e( 'কোনো ছবি নেই', 'devnahian-school-website' ); ?></span>
					<?php endif; ?>
				</div>
				<div class="dnt-mb-flex-1">
					<input type="url" class="dnt-mb-img-input" name="<?php echo esc_attr( $input_name ); ?>" value="<?php echo esc_url( $value ); ?>" readonly>
					<div class="dnt-mb-flex-row dnt-mb-mt-sm">
						<button type="button" class="button dnt-mb-btn-add dnt-mb-upload-btn"><?php echo esc_html( $btn_label ); ?></button>
						<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn <?php echo '' === $value ? 'dnt-mb-hidden' : ''; ?>" data-remove-target=".dnt-mb-img-row"><?php esc_html_e( 'সরান', 'devnahian-school-website' ); ?></button>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'devnahian_render_infrastructure_metabox' ) ) {
	/**
	 * Render Infrastructure Metabox fields.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_infrastructure_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_infrastructure_meta_action', 'devnahian_infrastructure_meta_nonce' );
		$meta         = devnahian_get_template_infrastructure_meta( $post->ID );
		$facilities   = is_array( $meta['facilities'] ) ? $meta['facilities'] : array();
		$icon_options = devnahian_infra_icon_options();
		?>
		<div class="dnt-mb-wrap">
			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '১. সেকশন শিরোনাম ও পরিচিতি (Section Heading & Intro)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-mb-grid-2">
					<div class="dnt-mb-lang-col">
						<span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'মূল শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_infra[main_heading_bn]" value="<?php echo esc_attr( $meta['main_heading_bn'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'পরিচিতি বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_infra[intro_text_bn]" rows="3"><?php echo esc_textarea( $meta['intro_text_bn'] ); ?></textarea></div>
					</div>
					<div class="dnt-mb-lang-col">
						<span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Main Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_infra[main_heading_en]" value="<?php echo esc_attr( $meta['main_heading_en'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_infra[intro_text_en]" rows="3"><?php echo esc_textarea( $meta['intro_text_en'] ); ?></textarea></div>
					</div>
				</div>
			</div>

			<div class="dnt-mb-box">
				<h4 class="dnt-mb-box-title"><?php esc_html_e( '২. হাইলাইট একাডেমিক ভবন কার্ড (Full-Width Highlight Card)', 'devnahian-school-website' ); ?></h4>
				<?php devnahian_infra_render_image_field( __( 'হাইলাইট কার্ডের ছবি (Highlight Image)', 'devnahian-school-website' ), 'dnt_infra[highlight_img]', (string) $meta['highlight_img'], __( 'ছবি নির্বাচন করুন', 'devnahian-school-website' ) ); ?>

				<div class="dnt-mb-grid-2 dnt-mb-mt-md">
					<div class="dnt-mb-lang-col">
						<span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'কার্ড শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_infra[highlight_title_bn]" value="<?php echo esc_attr( $meta['highlight_title_bn'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'সংক্ষিপ্ত বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_infra[highlight_desc_bn]" rows="2"><?php echo esc_textarea( $meta['highlight_desc_bn'] ); ?></textarea></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'বৈশিষ্ট্যসমূহ — প্রতি লাইনে একটি করে লিখুন (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_infra[highlight_list_bn]" rows="4"><?php echo esc_textarea( $meta['highlight_list_bn'] ); ?></textarea></div>
					</div>
					<div class="dnt-mb-lang-col">
						<span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Card Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_infra[highlight_title_en]" value="<?php echo esc_attr( $meta['highlight_title_en'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Short Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_infra[highlight_desc_en]" rows="2"><?php echo esc_textarea( $meta['highlight_desc_en'] ); ?></textarea></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Features List — One per line (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_infra[highlight_list_en]" rows="4"><?php echo esc_textarea( $meta['highlight_list_en'] ); ?></textarea></div>
					</div>
				</div>
			</div>

			<div class="dnt-mb-box">
				<div class="dnt-mb-box-header">
					<h4 class="dnt-mb-box-title"><?php esc_html_e( '৩. অবকাঠামো ও সুবিধাসমূহের কার্ড তালিকা (Facilities Grid Cards)', 'devnahian-school-website' ); ?></h4>
					<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-infra-facilities-list" data-tpl="#dnt-infra-facility-template"><?php esc_html_e( '+ নতুন সুবিধা যোগ করুন', 'devnahian-school-website' ); ?></button>
				</div>

				<div id="dnt-infra-facilities-list">
					<?php foreach ( $facilities as $index => $fac ) : ?>
						<div class="dnt-mb-card">
							<div class="dnt-mb-card-top">
								<span class="dnt-mb-badge"><?php echo esc_html( sprintf( __( 'সুবিধা কার্ড #%d', 'devnahian-school-website' ), (int) $index + 1 ) ); ?></span>
								<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছে ফেলুন', 'devnahian-school-website' ); ?></button>
							</div>
							<div class="dnt-mb-grid-2 dnt-mb-mb-md">
								<?php devnahian_infra_render_image_field( __( 'কার্ডের ছবি', 'devnahian-school-website' ), 'dnt_infra[facilities][' . $index . '][image]', (string) ( $fac['image'] ?? '' ), __( 'নির্বাচন', 'devnahian-school-website' ) ); ?>
								<div class="dnt-mb-field">
									<label><?php esc_html_e( 'আইকন নির্বাচন করুন (SVG Icon)', 'devnahian-school-website' ); ?></label>
									<select name="dnt_infra[facilities][<?php echo esc_attr( $index ); ?>][icon]"><?php echo devnahian_mb_render_icon_options( $icon_options, $fac['icon'] ?? 'science' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select>
								</div>
							</div>
							<div class="dnt-mb-grid-2">
								<div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_infra[facilities][<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $fac['title_bn'] ?? '' ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_infra[facilities][<?php echo esc_attr( $index ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $fac['desc_bn'] ?? '' ); ?></textarea></div>
								</div>
								<div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_infra[facilities][<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $fac['title_en'] ?? '' ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_infra[facilities][<?php echo esc_attr( $index ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $fac['desc_en'] ?? '' ); ?></textarea></div>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<script type="text/template" id="dnt-infra-facility-template">
				<div class="dnt-mb-card">
					<div class="dnt-mb-card-top"><span class="dnt-mb-badge">সুবিধা কার্ড #__NUM__</span><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছে ফেলুন</button></div>
					<div class="dnt-mb-grid-2 dnt-mb-mb-md">
						<?php devnahian_infra_render_image_field( __( 'কার্ডের ছবি', 'devnahian-school-website' ), 'dnt_infra[facilities][__INDEX__][image]', '', __( 'নির্বাচন', 'devnahian-school-website' ) ); ?>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'আইকন নির্বাচন করুন (SVG Icon)', 'devnahian-school-website' ); ?></label><select name="dnt_infra[facilities][__INDEX__][icon]"><?php echo devnahian_mb_render_icon_options( $icon_options, 'science' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select></div>
					</div>
					<div class="dnt-mb-grid-2">
						<div><div class="dnt-mb-field"><label>শিরোনাম (বাংলা)</label><input type="text" name="dnt_infra[facilities][__INDEX__][title_bn]"></div><div class="dnt-mb-field"><label>বিবরণ (বাংলা)</label><textarea name="dnt_infra[facilities][__INDEX__][desc_bn]" rows="2"></textarea></div></div>
						<div><div class="dnt-mb-field"><label>Title (English)</label><input type="text" name="dnt_infra[facilities][__INDEX__][title_en]"></div><div class="dnt-mb-field"><label>Description (English)</label><textarea name="dnt_infra[facilities][__INDEX__][desc_en]" rows="2"></textarea></div></div>
					</div>
				</div>
			</script>
		</div>
		<?php
	}
}

add_action(
	'save_post_page',
	static function ( $post_id ) {
		if ( ! devnahian_mb_can_save_page( $post_id, 'devnahian_infrastructure_meta_nonce', 'devnahian_save_infrastructure_meta_action' ) ) {
			return;
		}
		if ( ! devnahian_is_infrastructure_template_assigned( $post_id ) ) {
			return;
		}

		$raw            = isset( $_POST['dnt_infra'] ) && is_array( $_POST['dnt_infra'] ) ? wp_unslash( $_POST['dnt_infra'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$allowed_icons  = array_keys( devnahian_infra_icon_options() );
		$clean_facility = array();

		if ( ! empty( $raw['facilities'] ) && is_array( $raw['facilities'] ) ) {
			foreach ( $raw['facilities'] as $fac ) {
				if ( ! is_array( $fac ) ) {
					continue;
				}
				$img      = esc_url_raw( (string) ( $fac['image'] ?? '' ) );
				$icon_raw = sanitize_key( (string) ( $fac['icon'] ?? 'science' ) );
				$icon     = in_array( $icon_raw, $allowed_icons, true ) ? $icon_raw : 'science';
				$title_bn = sanitize_text_field( (string) ( $fac['title_bn'] ?? '' ) );
				$title_en = sanitize_text_field( (string) ( $fac['title_en'] ?? '' ) );
				$desc_bn  = sanitize_textarea_field( (string) ( $fac['desc_bn'] ?? '' ) );
				$desc_en  = sanitize_textarea_field( (string) ( $fac['desc_en'] ?? '' ) );

				if ( '' !== $img || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_facility[] = compact( 'img', 'icon', 'title_bn', 'title_en', 'desc_bn', 'desc_en' );
					// Ensure key is named 'image' for template compatibility.
					$clean_facility[ count( $clean_facility ) - 1 ]['image'] = $img;
					unset( $clean_facility[ count( $clean_facility ) - 1 ]['img'] );
				}
			}
		}

		$clean_data = array(
			'main_heading_bn'    => sanitize_text_field( (string) ( $raw['main_heading_bn'] ?? '' ) ),
			'main_heading_en'    => sanitize_text_field( (string) ( $raw['main_heading_en'] ?? '' ) ),
			'intro_text_bn'      => sanitize_textarea_field( (string) ( $raw['intro_text_bn'] ?? '' ) ),
			'intro_text_en'      => sanitize_textarea_field( (string) ( $raw['intro_text_en'] ?? '' ) ),
			'highlight_img'      => esc_url_raw( (string) ( $raw['highlight_img'] ?? '' ) ),
			'highlight_title_bn' => sanitize_text_field( (string) ( $raw['highlight_title_bn'] ?? '' ) ),
			'highlight_title_en' => sanitize_text_field( (string) ( $raw['highlight_title_en'] ?? '' ) ),
			'highlight_desc_bn'  => sanitize_textarea_field( (string) ( $raw['highlight_desc_bn'] ?? '' ) ),
			'highlight_desc_en'  => sanitize_textarea_field( (string) ( $raw['highlight_desc_en'] ?? '' ) ),
			'highlight_list_bn'  => sanitize_textarea_field( (string) ( $raw['highlight_list_bn'] ?? '' ) ),
			'highlight_list_en'  => sanitize_textarea_field( (string) ( $raw['highlight_list_en'] ?? '' ) ),
			'facilities'         => $clean_facility,
		);

		update_post_meta( $post_id, '_devnahian_infrastructure_data', $clean_data );
	}
);