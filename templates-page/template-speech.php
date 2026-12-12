<?php
/**
 * Template Name: Template Speech.
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_is_speech_template_assigned' ) ) {
	/**
	 * Check if Template Speech is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_speech_template_assigned( $post_id ) {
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
			'template-speech.php' === $file ||
			'principle-speech.php' === $file ||
			'principal-speech.php' === $file ||
			'managing-director-speech.php' === $file
		);
	}
}

if ( ! function_exists( 'devnahian_get_speech_bilingual_val' ) ) {
	/**
	 * Pick value based on current locale (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_speech_bilingual_val( $bn_val, $en_val ) {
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

if ( ! function_exists( 'devnahian_get_template_speech_meta' ) ) {
	/**
	 * Retrieve saved bilingual Template Speech meta values without default/demo data.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_speech_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'banner_bg'           => '',
			'page_title_bn'       => '',
			'page_title_en'       => '',
			'breadcrumb_label_bn' => '',
			'breadcrumb_label_en' => '',
			'heading_bn'          => '',
			'heading_en'          => '',
			'speaker_image'       => '',
			'speaker_alt_bn'      => '',
			'speaker_alt_en'      => '',
			'paragraphs'          => array(),
			'quote_bn'            => '',
			'quote_en'            => '',
			'signature_name_bn'   => '',
			'signature_name_en'   => '',
			'signature_desig_bn'  => '',
			'signature_desig_en'  => '',
			'signature_inst_bn'   => '',
			'signature_inst_en'   => '',
		);

		if ( ! $post_id ) {
			return $empty;
		}

		$banner_bg           = get_post_meta( $post_id, '_dnt_speech_banner_bg', true );
		$page_title_bn       = get_post_meta( $post_id, '_dnt_speech_page_title_bn', true );
		$page_title_en       = get_post_meta( $post_id, '_dnt_speech_page_title_en', true );
		$breadcrumb_label_bn = get_post_meta( $post_id, '_dnt_speech_breadcrumb_label_bn', true );
		$breadcrumb_label_en = get_post_meta( $post_id, '_dnt_speech_breadcrumb_label_en', true );
		$heading_bn          = get_post_meta( $post_id, '_dnt_speech_heading_bn', true );
		$heading_en          = get_post_meta( $post_id, '_dnt_speech_heading_en', true );
		$speaker_image       = get_post_meta( $post_id, '_dnt_speech_speaker_image', true );
		$speaker_alt_bn      = get_post_meta( $post_id, '_dnt_speech_speaker_alt_bn', true );
		$speaker_alt_en      = get_post_meta( $post_id, '_dnt_speech_speaker_alt_en', true );
		$paragraphs_saved    = get_post_meta( $post_id, '_dnt_speech_paragraphs', true );
		$quote_bn            = get_post_meta( $post_id, '_dnt_speech_quote_bn', true );
		$quote_en            = get_post_meta( $post_id, '_dnt_speech_quote_en', true );
		$signature_name_bn   = get_post_meta( $post_id, '_dnt_speech_signature_name_bn', true );
		$signature_name_en   = get_post_meta( $post_id, '_dnt_speech_signature_name_en', true );
		$signature_desig_bn  = get_post_meta( $post_id, '_dnt_speech_signature_desig_bn', true );
		$signature_desig_en  = get_post_meta( $post_id, '_dnt_speech_signature_desig_en', true );
		$signature_inst_bn   = get_post_meta( $post_id, '_dnt_speech_signature_inst_bn', true );
		$signature_inst_en   = get_post_meta( $post_id, '_dnt_speech_signature_inst_en', true );

		$paragraphs = array();
		if ( is_array( $paragraphs_saved ) ) {
			foreach ( $paragraphs_saved as $para ) {
				if ( is_array( $para ) ) {
					$p_bn = isset( $para['bn'] ) ? sanitize_textarea_field( (string) $para['bn'] ) : '';
					$p_en = isset( $para['en'] ) ? sanitize_textarea_field( (string) $para['en'] ) : '';
					if ( '' !== $p_bn || '' !== $p_en ) {
						$paragraphs[] = array(
							'bn' => $p_bn,
							'en' => $p_en,
						);
					}
				} else {
					$text = sanitize_textarea_field( (string) $para );
					if ( '' !== $text ) {
						$paragraphs[] = array(
							'bn' => $text,
							'en' => '',
						);
					}
				}
			}
		}

		return array(
			'banner_bg'           => is_string( $banner_bg ) ? esc_url_raw( $banner_bg ) : '',
			'page_title_bn'       => is_string( $page_title_bn ) ? sanitize_text_field( $page_title_bn ) : '',
			'page_title_en'       => is_string( $page_title_en ) ? sanitize_text_field( $page_title_en ) : '',
			'breadcrumb_label_bn' => is_string( $breadcrumb_label_bn ) ? sanitize_text_field( $breadcrumb_label_bn ) : '',
			'breadcrumb_label_en' => is_string( $breadcrumb_label_en ) ? sanitize_text_field( $breadcrumb_label_en ) : '',
			'heading_bn'          => is_string( $heading_bn ) ? sanitize_text_field( $heading_bn ) : '',
			'heading_en'          => is_string( $heading_en ) ? sanitize_text_field( $heading_en ) : '',
			'speaker_image'       => is_string( $speaker_image ) ? esc_url_raw( $speaker_image ) : '',
			'speaker_alt_bn'      => is_string( $speaker_alt_bn ) ? sanitize_text_field( $speaker_alt_bn ) : '',
			'speaker_alt_en'      => is_string( $speaker_alt_en ) ? sanitize_text_field( $speaker_alt_en ) : '',
			'paragraphs'          => $paragraphs,
			'quote_bn'            => is_string( $quote_bn ) ? sanitize_textarea_field( $quote_bn ) : '',
			'quote_en'            => is_string( $quote_en ) ? sanitize_textarea_field( $quote_en ) : '',
			'signature_name_bn'   => is_string( $signature_name_bn ) ? sanitize_text_field( $signature_name_bn ) : '',
			'signature_name_en'   => is_string( $signature_name_en ) ? sanitize_text_field( $signature_name_en ) : '',
			'signature_desig_bn'  => is_string( $signature_desig_bn ) ? sanitize_text_field( $signature_desig_bn ) : '',
			'signature_desig_en'  => is_string( $signature_desig_en ) ? sanitize_text_field( $signature_desig_en ) : '',
			'signature_inst_bn'   => is_string( $signature_inst_bn ) ? sanitize_text_field( $signature_inst_bn ) : '',
			'signature_inst_en'   => is_string( $signature_inst_en ) ? sanitize_text_field( $signature_inst_en ) : '',
		);
	}
}

if ( ! function_exists( 'devnahian_add_template_speech_metabox' ) ) {
	/**
	 * Register meta box only when Template Speech is assigned to the page.
	 */
	function devnahian_add_template_speech_metabox() {
		$post_id = 0;
		if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_id = absint( wp_unslash( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		} elseif ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$post_id = absint( wp_unslash( $_POST['post_ID'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		if ( ! devnahian_is_speech_template_assigned( $post_id ) ) {
			return;
		}

		add_meta_box(
			'devnahian_template_speech_metabox',
			__( 'Template Speech Settings (BN / EN)', 'devnahian-school-website' ),
			'devnahian_render_template_speech_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes_page', 'devnahian_add_template_speech_metabox' );
}

if ( ! function_exists( 'devnahian_enqueue_template_speech_admin_assets' ) ) {
	/**
	 * Enqueue admin inline styles and scripts for Template Speech metabox.
	 *
	 * @param string $hook Current admin screen hook.
	 */
	function devnahian_enqueue_template_speech_admin_assets( $hook ) {
		if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
			return;
		}

		$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! devnahian_is_speech_template_assigned( $post_id ) ) {
			return;
		}

		$admin_css = '.dnt-sp-mb-row{margin-bottom:12px;}.dnt-sp-mb-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;}.dnt-sp-para-item{background:#f9fafb;border:1px solid #dcdcde;padding:12px;margin-bottom:10px;border-radius:4px;}.dnt-sp-para-item textarea{margin-bottom:8px;}@media (max-width:782px){.dnt-sp-mb-grid{grid-template-columns:1fr;}}';
		wp_add_inline_style( 'wp-admin', $admin_css );

		$p_bn_ph      = esc_js( __( 'অনুচ্ছেদ (বাংলা)', 'devnahian-school-website' ) );
		$p_en_ph      = esc_js( __( 'Paragraph (English)', 'devnahian-school-website' ) );
		$remove_label = esc_js( __( 'মুছুন', 'devnahian-school-website' ) );

		$admin_js = "jQuery(document).ready(function($){$('#dnt-sp-add-para').on('click',function(){var idx=$('#dnt-sp-paragraphs-list .dnt-sp-para-item').length;var html='<div class=\"dnt-sp-para-item\"><div class=\"dnt-sp-mb-grid\"><textarea name=\"dnt_speech_paragraphs['+idx+'][bn]\" rows=\"3\" class=\"widefat\" placeholder=\"" . $p_bn_ph . "\"></textarea><textarea name=\"dnt_speech_paragraphs['+idx+'][en]\" rows=\"3\" class=\"widefat\" placeholder=\"" . $p_en_ph . "\"></textarea></div><button type=\"button\" class=\"button dnt-sp-remove-para\">" . $remove_label . "</button></div>';$('#dnt-sp-paragraphs-list').append(html);});$(document).on('click','.dnt-sp-remove-para',function(){$(this).parent().remove();});});";
		wp_add_inline_script( 'jquery', $admin_js );
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_template_speech_admin_assets' );
}

if ( ! function_exists( 'devnahian_render_template_speech_metabox' ) ) {
	/**
	 * Render bilingual Template Speech meta box fields.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_speech_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_speech_meta_action', 'devnahian_template_speech_nonce' );
		$data = devnahian_get_template_speech_meta( $post->ID );
		?>
		<div class="dnt-sp-mb">
			<div class="dnt-sp-mb-grid dnt-sp-mb-row">
				<div>
					<label for="dnt_sp_page_title_bn"><strong><?php esc_html_e( 'ব্যানার শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sp_page_title_bn" name="dnt_speech_page_title_bn" class="widefat" value="<?php echo esc_attr( $data['page_title_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_sp_page_title_en"><strong><?php esc_html_e( 'Banner Title (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sp_page_title_en" name="dnt_speech_page_title_en" class="widefat" value="<?php echo esc_attr( $data['page_title_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-sp-mb-grid dnt-sp-mb-row">
				<div>
					<label for="dnt_sp_breadcrumb_label_bn"><strong><?php esc_html_e( 'ব্রেডক্রাম্ব লেবেল (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sp_breadcrumb_label_bn" name="dnt_speech_breadcrumb_label_bn" class="widefat" value="<?php echo esc_attr( $data['breadcrumb_label_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_sp_breadcrumb_label_en"><strong><?php esc_html_e( 'Breadcrumb Label (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sp_breadcrumb_label_en" name="dnt_speech_breadcrumb_label_en" class="widefat" value="<?php echo esc_attr( $data['breadcrumb_label_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-sp-mb-grid dnt-sp-mb-row">
				<div>
					<label for="dnt_sp_banner_bg"><strong><?php esc_html_e( 'ব্যানার ব্যাকগ্রাউন্ড ছবি URL', 'devnahian-school-website' ); ?></strong></label>
					<input type="url" id="dnt_sp_banner_bg" name="dnt_speech_banner_bg" class="widefat" value="<?php echo esc_url( $data['banner_bg'] ); ?>">
				</div>
				<div>
					<label for="dnt_sp_speaker_image"><strong><?php esc_html_e( 'বক্তার ছবি URL', 'devnahian-school-website' ); ?></strong></label>
					<input type="url" id="dnt_sp_speaker_image" name="dnt_speech_speaker_image" class="widefat" value="<?php echo esc_url( $data['speaker_image'] ); ?>">
				</div>
			</div>

			<hr>

			<div class="dnt-sp-mb-grid dnt-sp-mb-row">
				<div>
					<label for="dnt_sp_heading_bn"><strong><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sp_heading_bn" name="dnt_speech_heading_bn" class="widefat" value="<?php echo esc_attr( $data['heading_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_sp_heading_en"><strong><?php esc_html_e( 'Section Heading (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sp_heading_en" name="dnt_speech_heading_en" class="widefat" value="<?php echo esc_attr( $data['heading_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-sp-mb-grid dnt-sp-mb-row">
				<div>
					<label for="dnt_sp_speaker_alt_bn"><strong><?php esc_html_e( 'ছবির Alt টেক্সট (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sp_speaker_alt_bn" name="dnt_speech_speaker_alt_bn" class="widefat" value="<?php echo esc_attr( $data['speaker_alt_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_sp_speaker_alt_en"><strong><?php esc_html_e( 'Image Alt Text (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sp_speaker_alt_en" name="dnt_speech_speaker_alt_en" class="widefat" value="<?php echo esc_attr( $data['speaker_alt_en'] ); ?>">
				</div>
			</div>

			<hr>

			<p class="dnt-sp-mb-row"><strong><?php esc_html_e( 'বক্তব্যের অনুচ্ছেদসমূহ', 'devnahian-school-website' ); ?></strong></p>
			<div id="dnt-sp-paragraphs-list">
				<?php foreach ( $data['paragraphs'] as $index => $para ) : ?>
					<div class="dnt-sp-para-item">
						<div class="dnt-sp-mb-grid">
							<textarea name="dnt_speech_paragraphs[<?php echo esc_attr( $index ); ?>][bn]" rows="3" class="widefat" placeholder="<?php esc_attr_e( 'অনুচ্ছেদ (বাংলা)', 'devnahian-school-website' ); ?>"><?php echo esc_textarea( $para['bn'] ); ?></textarea>
							<textarea name="dnt_speech_paragraphs[<?php echo esc_attr( $index ); ?>][en]" rows="3" class="widefat" placeholder="<?php esc_attr_e( 'Paragraph (English)', 'devnahian-school-website' ); ?>"><?php echo esc_textarea( $para['en'] ); ?></textarea>
						</div>
						<button type="button" class="button dnt-sp-remove-para"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button button-secondary" id="dnt-sp-add-para"><?php esc_html_e( '+ অনুচ্ছেদ যুক্ত করুন', 'devnahian-school-website' ); ?></button>

			<hr>

			<div class="dnt-sp-mb-grid dnt-sp-mb-row">
				<div>
					<label for="dnt_sp_quote_bn"><strong><?php esc_html_e( 'বিশেষ উদ্ধৃতি / কোট (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<textarea id="dnt_sp_quote_bn" name="dnt_speech_quote_bn" rows="3" class="widefat"><?php echo esc_textarea( $data['quote_bn'] ); ?></textarea>
				</div>
				<div>
					<label for="dnt_sp_quote_en"><strong><?php esc_html_e( 'Highlighted Quote (English)', 'devnahian-school-website' ); ?></strong></label>
					<textarea id="dnt_sp_quote_en" name="dnt_speech_quote_en" rows="3" class="widefat"><?php echo esc_textarea( $data['quote_en'] ); ?></textarea>
				</div>
			</div>

			<hr>

			<div class="dnt-sp-mb-grid dnt-sp-mb-row">
				<div>
					<label for="dnt_sp_sig_name_bn"><strong><?php esc_html_e( 'স্বাক্ষর: নাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sp_sig_name_bn" name="dnt_speech_signature_name_bn" class="widefat" value="<?php echo esc_attr( $data['signature_name_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_sp_sig_name_en"><strong><?php esc_html_e( 'Signature: Name (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sp_sig_name_en" name="dnt_speech_signature_name_en" class="widefat" value="<?php echo esc_attr( $data['signature_name_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-sp-mb-grid dnt-sp-mb-row">
				<div>
					<label for="dnt_sp_sig_desig_bn"><strong><?php esc_html_e( 'স্বাক্ষর: পদবি (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sp_sig_desig_bn" name="dnt_speech_signature_desig_bn" class="widefat" value="<?php echo esc_attr( $data['signature_desig_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_sp_sig_desig_en"><strong><?php esc_html_e( 'Signature: Designation (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sp_sig_desig_en" name="dnt_speech_signature_desig_en" class="widefat" value="<?php echo esc_attr( $data['signature_desig_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-sp-mb-grid dnt-sp-mb-row">
				<div>
					<label for="dnt_sp_sig_inst_bn"><strong><?php esc_html_e( 'স্বাক্ষর: প্রতিষ্ঠান (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sp_sig_inst_bn" name="dnt_speech_signature_inst_bn" class="widefat" value="<?php echo esc_attr( $data['signature_inst_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_sp_sig_inst_en"><strong><?php esc_html_e( 'Signature: Institution (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_sp_sig_inst_en" name="dnt_speech_signature_inst_en" class="widefat" value="<?php echo esc_attr( $data['signature_inst_en'] ); ?>">
				</div>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_speech_metabox' ) ) {
	/**
	 * Save bilingual Template Speech meta box fields.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_save_template_speech_metabox( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST['devnahian_template_speech_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_speech_nonce'] ) ), 'devnahian_save_template_speech_meta_action' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		if ( ! devnahian_is_speech_template_assigned( $post_id ) ) {
			return;
		}

		$banner_bg           = isset( $_POST['dnt_speech_banner_bg'] ) ? esc_url_raw( wp_unslash( $_POST['dnt_speech_banner_bg'] ) ) : '';
		$page_title_bn       = isset( $_POST['dnt_speech_page_title_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_page_title_bn'] ) ) : '';
		$page_title_en       = isset( $_POST['dnt_speech_page_title_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_page_title_en'] ) ) : '';
		$breadcrumb_label_bn = isset( $_POST['dnt_speech_breadcrumb_label_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_breadcrumb_label_bn'] ) ) : '';
		$breadcrumb_label_en = isset( $_POST['dnt_speech_breadcrumb_label_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_breadcrumb_label_en'] ) ) : '';
		$heading_bn          = isset( $_POST['dnt_speech_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_heading_bn'] ) ) : '';
		$heading_en          = isset( $_POST['dnt_speech_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_heading_en'] ) ) : '';
		$speaker_image       = isset( $_POST['dnt_speech_speaker_image'] ) ? esc_url_raw( wp_unslash( $_POST['dnt_speech_speaker_image'] ) ) : '';
		$speaker_alt_bn      = isset( $_POST['dnt_speech_speaker_alt_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_speaker_alt_bn'] ) ) : '';
		$speaker_alt_en      = isset( $_POST['dnt_speech_speaker_alt_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_speaker_alt_en'] ) ) : '';
		$quote_bn            = isset( $_POST['dnt_speech_quote_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_speech_quote_bn'] ) ) : '';
		$quote_en            = isset( $_POST['dnt_speech_quote_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_speech_quote_en'] ) ) : '';
		$signature_name_bn   = isset( $_POST['dnt_speech_signature_name_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_signature_name_bn'] ) ) : '';
		$signature_name_en   = isset( $_POST['dnt_speech_signature_name_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_signature_name_en'] ) ) : '';
		$signature_desig_bn  = isset( $_POST['dnt_speech_signature_desig_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_signature_desig_bn'] ) ) : '';
		$signature_desig_en  = isset( $_POST['dnt_speech_signature_desig_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_signature_desig_en'] ) ) : '';
		$signature_inst_bn   = isset( $_POST['dnt_speech_signature_inst_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_signature_inst_bn'] ) ) : '';
		$signature_inst_en   = isset( $_POST['dnt_speech_signature_inst_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_signature_inst_en'] ) ) : '';

		update_post_meta( $post_id, '_dnt_speech_banner_bg', $banner_bg );
		update_post_meta( $post_id, '_dnt_speech_page_title_bn', $page_title_bn );
		update_post_meta( $post_id, '_dnt_speech_page_title_en', $page_title_en );
		update_post_meta( $post_id, '_dnt_speech_breadcrumb_label_bn', $breadcrumb_label_bn );
		update_post_meta( $post_id, '_dnt_speech_breadcrumb_label_en', $breadcrumb_label_en );
		update_post_meta( $post_id, '_dnt_speech_heading_bn', $heading_bn );
		update_post_meta( $post_id, '_dnt_speech_heading_en', $heading_en );
		update_post_meta( $post_id, '_dnt_speech_speaker_image', $speaker_image );
		update_post_meta( $post_id, '_dnt_speech_speaker_alt_bn', $speaker_alt_bn );
		update_post_meta( $post_id, '_dnt_speech_speaker_alt_en', $speaker_alt_en );
		update_post_meta( $post_id, '_dnt_speech_quote_bn', $quote_bn );
		update_post_meta( $post_id, '_dnt_speech_quote_en', $quote_en );
		update_post_meta( $post_id, '_dnt_speech_signature_name_bn', $signature_name_bn );
		update_post_meta( $post_id, '_dnt_speech_signature_name_en', $signature_name_en );
		update_post_meta( $post_id, '_dnt_speech_signature_desig_bn', $signature_desig_bn );
		update_post_meta( $post_id, '_dnt_speech_signature_desig_en', $signature_desig_en );
		update_post_meta( $post_id, '_dnt_speech_signature_inst_bn', $signature_inst_bn );
		update_post_meta( $post_id, '_dnt_speech_signature_inst_en', $signature_inst_en );

		$clean_paragraphs = array();
		if ( isset( $_POST['dnt_speech_paragraphs'] ) && is_array( $_POST['dnt_speech_paragraphs'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_speech_paragraphs'] ) as $para ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $para ) ) {
					continue;
				}
				$p_bn = isset( $para['bn'] ) ? sanitize_textarea_field( (string) $para['bn'] ) : '';
				$p_en = isset( $para['en'] ) ? sanitize_textarea_field( (string) $para['en'] ) : '';
				if ( '' !== $p_bn || '' !== $p_en ) {
					$clean_paragraphs[] = array(
						'bn' => $p_bn,
						'en' => $p_en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_speech_paragraphs', $clean_paragraphs );
	}
	add_action( 'save_post_page', 'devnahian_save_template_speech_metabox' );
}

$speech_id   = get_queried_object_id();
$speech_data = devnahian_get_template_speech_meta( $speech_id );

$active_page_title       = devnahian_get_speech_bilingual_val( $speech_data['page_title_bn'], $speech_data['page_title_en'] );
$active_breadcrumb_label = devnahian_get_speech_bilingual_val( $speech_data['breadcrumb_label_bn'], $speech_data['breadcrumb_label_en'] );
$active_heading          = devnahian_get_speech_bilingual_val( $speech_data['heading_bn'], $speech_data['heading_en'] );
$active_speaker_alt      = devnahian_get_speech_bilingual_val( $speech_data['speaker_alt_bn'], $speech_data['speaker_alt_en'] );
$active_quote            = devnahian_get_speech_bilingual_val( $speech_data['quote_bn'], $speech_data['quote_en'] );
$active_sig_name         = devnahian_get_speech_bilingual_val( $speech_data['signature_name_bn'], $speech_data['signature_name_en'] );
$active_sig_desig        = devnahian_get_speech_bilingual_val( $speech_data['signature_desig_bn'], $speech_data['signature_desig_en'] );
$active_sig_inst         = devnahian_get_speech_bilingual_val( $speech_data['signature_inst_bn'], $speech_data['signature_inst_en'] );

$speech_inline_css = '.dnt-breadcrumb-sep svg{opacity:0.7;}.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}.dnt-heading-icon{margin-right:8px;vertical-align:text-bottom;}.dnt-quote-icon-start{opacity:0.3;font-size:1.5rem;vertical-align:top;margin-right:5px;}.dnt-quote-icon-end{opacity:0.3;font-size:1.5rem;vertical-align:bottom;margin-left:5px;}';
if ( '' !== $speech_data['banner_bg'] ) {
	$speech_inline_css .= sprintf(
		'.dnt-speech-banner{background-image:url("%1$s");background-size:cover;background-position:center;}',
		esc_url( $speech_data['banner_bg'] )
	);
}
wp_add_inline_style( 'devnahian-main-style', $speech_inline_css );

get_header();
?>
	<?php if ( '' !== $active_page_title || '' !== $active_breadcrumb_label || '' !== $speech_data['banner_bg'] ) : ?>
		<section class="dnt-page-banner dnt-speech-banner">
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
				<?php if ( '' !== $active_heading ) : ?>
					<h2 class="dnt-section-heading">
						<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dnt-heading-icon" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
						<?php echo esc_html( $active_heading ); ?>
					</h2>
				<?php endif; ?>

				<?php
				$has_body_content = (
					'' !== $speech_data['speaker_image'] ||
					! empty( $speech_data['paragraphs'] ) ||
					'' !== $active_quote ||
					'' !== $active_sig_name ||
					'' !== $active_sig_desig ||
					'' !== $active_sig_inst
				);
				?>

				<?php if ( $has_body_content ) : ?>
					<div class="dnt-principal-box dnt-clearfix">
						<?php if ( '' !== $speech_data['speaker_image'] ) : ?>
							<img src="<?php echo esc_url( $speech_data['speaker_image'] ); ?>" alt="<?php echo esc_attr( $active_speaker_alt ); ?>" class="dnt-principal-img">
						<?php endif; ?>

						<?php if ( ! empty( $speech_data['paragraphs'] ) ) : ?>
							<?php
							foreach ( $speech_data['paragraphs'] as $para ) :
								$p_text = devnahian_get_speech_bilingual_val( $para['bn'], $para['en'] );
								if ( '' === $p_text ) {
									continue;
								}
								?>
								<p class="dnt-message-text">
									<?php echo wp_kses_post( nl2br( esc_html( $p_text ) ) ); ?>
								</p>
							<?php endforeach; ?>
						<?php endif; ?>

						<?php if ( '' !== $active_quote ) : ?>
							<div class="dnt-message-quote">
								<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="currentColor" class="dnt-quote-icon-start" aria-hidden="true"><path d="M10 11h-4a3 3 0 0 1 3-3v-2a5 5 0 0 0-5 5v7h6v-7zm10 0h-4a3 3 0 0 1 3-3v-2a5 5 0 0 0-5 5v7h6v-7z"/></svg>
								<?php echo wp_kses_post( nl2br( esc_html( $active_quote ) ) ); ?>
								<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="currentColor" class="dnt-quote-icon-end" aria-hidden="true"><path d="M14 13h4a3 3 0 0 1-3 3v2a5 5 0 0 0 5-5v-7h-6v7zm-10 0h4a3 3 0 0 1-3 3v2a5 5 0 0 0-5-5v-7H4v7z"/></svg>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $active_sig_name || '' !== $active_sig_desig || '' !== $active_sig_inst ) : ?>
							<div class="dnt-signature-box">
								<?php if ( '' !== $active_sig_name ) : ?>
									<div class="dnt-signature-name"><?php echo esc_html( $active_sig_name ); ?></div>
								<?php endif; ?>
								<?php if ( '' !== $active_sig_desig ) : ?>
									<div class="dnt-signature-desig"><?php echo esc_html( $active_sig_desig ); ?></div>
								<?php endif; ?>
								<?php if ( '' !== $active_sig_inst ) : ?>
									<div class="dnt-signature-inst"><?php echo esc_html( $active_sig_inst ); ?></div>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>