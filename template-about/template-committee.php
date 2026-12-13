<?php
/**
 * Template Name: Template Committee.
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_is_committee_template_assigned' ) ) {
	/**
	 * Check if Template Committee is assigned to the given page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return bool
	 */
	function devnahian_is_committee_template_assigned( $post_id ) {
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
			'template-committee.php' === $file ||
			'management-committee.php' === $file ||
			'governing-body.php' === $file
		);
	}
}

if ( ! function_exists( 'devnahian_get_committee_bilingual_val' ) ) {
	/**
	 * Pick value based on current locale (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_committee_bilingual_val( $bn_val, $en_val ) {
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

if ( ! function_exists( 'devnahian_get_template_committee_meta' ) ) {
	/**
	 * Retrieve saved bilingual Template Committee meta values without default/demo data.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_committee_meta( $post_id ) {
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
			'members'             => array(),
		);

		if ( ! $post_id ) {
			return $empty;
		}

		$banner_bg           = get_post_meta( $post_id, '_dnt_committee_banner_bg', true );
		$page_title_bn       = get_post_meta( $post_id, '_dnt_committee_page_title_bn', true );
		$page_title_en       = get_post_meta( $post_id, '_dnt_committee_page_title_en', true );
		$breadcrumb_label_bn = get_post_meta( $post_id, '_dnt_committee_breadcrumb_label_bn', true );
		$breadcrumb_label_en = get_post_meta( $post_id, '_dnt_committee_breadcrumb_label_en', true );
		$heading_bn          = get_post_meta( $post_id, '_dnt_committee_heading_bn', true );
		$heading_en          = get_post_meta( $post_id, '_dnt_committee_heading_en', true );
		$intro_text_bn       = get_post_meta( $post_id, '_dnt_committee_intro_text_bn', true );
		$intro_text_en       = get_post_meta( $post_id, '_dnt_committee_intro_text_en', true );
		$members_saved       = get_post_meta( $post_id, '_dnt_committee_members', true );

		$members = array();
		if ( is_array( $members_saved ) ) {
			foreach ( $members_saved as $member ) {
				if ( ! is_array( $member ) ) {
					continue;
				}
				$photo   = isset( $member['photo'] ) ? esc_url_raw( (string) $member['photo'] ) : '';
				$name_bn = isset( $member['name_bn'] ) ? sanitize_text_field( (string) $member['name_bn'] ) : '';
				$name_en = isset( $member['name_en'] ) ? sanitize_text_field( (string) $member['name_en'] ) : '';
				$role_bn = isset( $member['role_bn'] ) ? sanitize_text_field( (string) $member['role_bn'] ) : '';
				$role_en = isset( $member['role_en'] ) ? sanitize_text_field( (string) $member['role_en'] ) : '';
				$desc_bn = isset( $member['desc_bn'] ) ? sanitize_textarea_field( (string) $member['desc_bn'] ) : '';
				$desc_en = isset( $member['desc_en'] ) ? sanitize_textarea_field( (string) $member['desc_en'] ) : '';

				if ( '' !== $photo || '' !== $name_bn || '' !== $name_en || '' !== $role_bn || '' !== $role_en || '' !== $desc_bn || '' !== $desc_en ) {
					$members[] = array(
						'photo'   => $photo,
						'name_bn' => $name_bn,
						'name_en' => $name_en,
						'role_bn' => $role_bn,
						'role_en' => $role_en,
						'desc_bn' => $desc_bn,
						'desc_en' => $desc_en,
					);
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
			'intro_text_bn'       => is_string( $intro_text_bn ) ? sanitize_textarea_field( $intro_text_bn ) : '',
			'intro_text_en'       => is_string( $intro_text_en ) ? sanitize_textarea_field( $intro_text_en ) : '',
			'members'             => $members,
		);
	}
}

if ( ! function_exists( 'devnahian_add_template_committee_metabox' ) ) {
	/**
	 * Register meta box only when Template Committee is assigned to the page.
	 */
	function devnahian_add_template_committee_metabox() {
		$post_id = 0;
		if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$post_id = absint( wp_unslash( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		} elseif ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$post_id = absint( wp_unslash( $_POST['post_ID'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}

		if ( ! devnahian_is_committee_template_assigned( $post_id ) ) {
			return;
		}

		add_meta_box(
			'devnahian_template_committee_metabox',
			__( 'Template Committee Settings (BN / EN)', 'devnahian-school-website' ),
			'devnahian_render_template_committee_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes_page', 'devnahian_add_template_committee_metabox' );
}

if ( ! function_exists( 'devnahian_enqueue_template_committee_admin_assets' ) ) {
	/**
	 * Enqueue admin inline styles and scripts for Template Committee metabox.
	 *
	 * @param string $hook Current admin screen hook.
	 */
	function devnahian_enqueue_template_committee_admin_assets( $hook ) {
		if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
			return;
		}

		$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! devnahian_is_committee_template_assigned( $post_id ) ) {
			return;
		}

		$admin_css = '.dnt-cm-mb-row{margin-bottom:12px;}.dnt-cm-mb-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;}.dnt-cm-member-item{background:#f9fafb;border:1px solid #dcdcde;padding:12px;margin-bottom:10px;border-radius:4px;}.dnt-cm-member-item input,.dnt-cm-member-item textarea{margin-bottom:8px;}@media (max-width:782px){.dnt-cm-mb-grid{grid-template-columns:1fr;}}';
		wp_add_inline_style( 'wp-admin', $admin_css );

		$photo_ph     = esc_js( __( 'ছবির URL', 'devnahian-school-website' ) );
		$name_bn_ph   = esc_js( __( 'নাম (বাংলা)', 'devnahian-school-website' ) );
		$name_en_ph   = esc_js( __( 'Name (English)', 'devnahian-school-website' ) );
		$role_bn_ph   = esc_js( __( 'পদবি (বাংলা)', 'devnahian-school-website' ) );
		$role_en_ph   = esc_js( __( 'Designation (English)', 'devnahian-school-website' ) );
		$desc_bn_ph   = esc_js( __( 'বিবরণ (বাংলা)', 'devnahian-school-website' ) );
		$desc_en_ph   = esc_js( __( 'Description (English)', 'devnahian-school-website' ) );
		$remove_label = esc_js( __( 'মুছুন', 'devnahian-school-website' ) );

		$admin_js = "jQuery(document).ready(function($){$('#dnt-cm-add-member').on('click',function(){var idx=$('#dnt-cm-members-list .dnt-cm-member-item').length;var html='<div class=\"dnt-cm-member-item\"><input type=\"url\" name=\"dnt_committee_members['+idx+'][photo]\" class=\"widefat\" placeholder=\"" . $photo_ph . "\" value=\"\"><div class=\"dnt-cm-mb-grid\"><input type=\"text\" name=\"dnt_committee_members['+idx+'][name_bn]\" class=\"widefat\" placeholder=\"" . $name_bn_ph . "\" value=\"\"><input type=\"text\" name=\"dnt_committee_members['+idx+'][name_en]\" class=\"widefat\" placeholder=\"" . $name_en_ph . "\" value=\"\"></div><div class=\"dnt-cm-mb-grid\"><input type=\"text\" name=\"dnt_committee_members['+idx+'][role_bn]\" class=\"widefat\" placeholder=\"" . $role_bn_ph . "\" value=\"\"><input type=\"text\" name=\"dnt_committee_members['+idx+'][role_en]\" class=\"widefat\" placeholder=\"" . $role_en_ph . "\" value=\"\"></div><div class=\"dnt-cm-mb-grid\"><textarea name=\"dnt_committee_members['+idx+'][desc_bn]\" rows=\"2\" class=\"widefat\" placeholder=\"" . $desc_bn_ph . "\"></textarea><textarea name=\"dnt_committee_members['+idx+'][desc_en]\" rows=\"2\" class=\"widefat\" placeholder=\"" . $desc_en_ph . "\"></textarea></div><button type=\"button\" class=\"button dnt-cm-remove-member\">" . $remove_label . "</button></div>';$('#dnt-cm-members-list').append(html);});$(document).on('click','.dnt-cm-remove-member',function(){$(this).parent().remove();});});";
		wp_add_inline_script( 'jquery', $admin_js );
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_template_committee_admin_assets' );
}

if ( ! function_exists( 'devnahian_render_template_committee_metabox' ) ) {
	/**
	 * Render bilingual Template Committee meta box fields.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_committee_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_committee_meta_action', 'devnahian_template_committee_nonce' );
		$data = devnahian_get_template_committee_meta( $post->ID );
		?>
		<div class="dnt-cm-mb">
			<div class="dnt-cm-mb-grid dnt-cm-mb-row">
				<div>
					<label for="dnt_cm_page_title_bn"><strong><?php esc_html_e( 'ব্যানার শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_cm_page_title_bn" name="dnt_committee_page_title_bn" class="widefat" value="<?php echo esc_attr( $data['page_title_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_cm_page_title_en"><strong><?php esc_html_e( 'Banner Title (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_cm_page_title_en" name="dnt_committee_page_title_en" class="widefat" value="<?php echo esc_attr( $data['page_title_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-cm-mb-grid dnt-cm-mb-row">
				<div>
					<label for="dnt_cm_breadcrumb_label_bn"><strong><?php esc_html_e( 'ব্রেডক্রাম্ব লেবেল (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_cm_breadcrumb_label_bn" name="dnt_committee_breadcrumb_label_bn" class="widefat" value="<?php echo esc_attr( $data['breadcrumb_label_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_cm_breadcrumb_label_en"><strong><?php esc_html_e( 'Breadcrumb Label (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_cm_breadcrumb_label_en" name="dnt_committee_breadcrumb_label_en" class="widefat" value="<?php echo esc_attr( $data['breadcrumb_label_en'] ); ?>">
				</div>
			</div>

			<p class="dnt-cm-mb-row">
				<label for="dnt_cm_banner_bg"><strong><?php esc_html_e( 'ব্যানার ব্যাকগ্রাউন্ড ছবি URL', 'devnahian-school-website' ); ?></strong></label>
				<input type="url" id="dnt_cm_banner_bg" name="dnt_committee_banner_bg" class="widefat" value="<?php echo esc_url( $data['banner_bg'] ); ?>">
			</p>

			<hr>

			<div class="dnt-cm-mb-grid dnt-cm-mb-row">
				<div>
					<label for="dnt_cm_heading_bn"><strong><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_cm_heading_bn" name="dnt_committee_heading_bn" class="widefat" value="<?php echo esc_attr( $data['heading_bn'] ); ?>">
				</div>
				<div>
					<label for="dnt_cm_heading_en"><strong><?php esc_html_e( 'Section Heading (English)', 'devnahian-school-website' ); ?></strong></label>
					<input type="text" id="dnt_cm_heading_en" name="dnt_committee_heading_en" class="widefat" value="<?php echo esc_attr( $data['heading_en'] ); ?>">
				</div>
			</div>

			<div class="dnt-cm-mb-grid dnt-cm-mb-row">
				<div>
					<label for="dnt_cm_intro_text_bn"><strong><?php esc_html_e( 'পরিচিতি বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></strong></label>
					<textarea id="dnt_cm_intro_text_bn" name="dnt_committee_intro_text_bn" rows="3" class="widefat"><?php echo esc_textarea( $data['intro_text_bn'] ); ?></textarea>
				</div>
				<div>
					<label for="dnt_cm_intro_text_en"><strong><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></strong></label>
					<textarea id="dnt_cm_intro_text_en" name="dnt_committee_intro_text_en" rows="3" class="widefat"><?php echo esc_textarea( $data['intro_text_en'] ); ?></textarea>
				</div>
			</div>

			<hr>

			<p class="dnt-cm-mb-row"><strong><?php esc_html_e( 'পর্ষদ / কমিটির সদস্যবৃন্দ', 'devnahian-school-website' ); ?></strong></p>
			<div id="dnt-cm-members-list">
				<?php foreach ( $data['members'] as $index => $member ) : ?>
					<div class="dnt-cm-member-item">
						<input type="url" name="dnt_committee_members[<?php echo esc_attr( $index ); ?>][photo]" class="widefat" placeholder="<?php esc_attr_e( 'ছবির URL', 'devnahian-school-website' ); ?>" value="<?php echo esc_url( $member['photo'] ); ?>">
						<div class="dnt-cm-mb-grid">
							<input type="text" name="dnt_committee_members[<?php echo esc_attr( $index ); ?>][name_bn]" class="widefat" placeholder="<?php esc_attr_e( 'নাম (বাংলা)', 'devnahian-school-website' ); ?>" value="<?php echo esc_attr( $member['name_bn'] ); ?>">
							<input type="text" name="dnt_committee_members[<?php echo esc_attr( $index ); ?>][name_en]" class="widefat" placeholder="<?php esc_attr_e( 'Name (English)', 'devnahian-school-website' ); ?>" value="<?php echo esc_attr( $member['name_en'] ); ?>">
						</div>
						<div class="dnt-cm-mb-grid">
							<input type="text" name="dnt_committee_members[<?php echo esc_attr( $index ); ?>][role_bn]" class="widefat" placeholder="<?php esc_attr_e( 'পদবি (বাংলা)', 'devnahian-school-website' ); ?>" value="<?php echo esc_attr( $member['role_bn'] ); ?>">
							<input type="text" name="dnt_committee_members[<?php echo esc_attr( $index ); ?>][role_en]" class="widefat" placeholder="<?php esc_attr_e( 'Designation (English)', 'devnahian-school-website' ); ?>" value="<?php echo esc_attr( $member['role_en'] ); ?>">
						</div>
						<div class="dnt-cm-mb-grid">
							<textarea name="dnt_committee_members[<?php echo esc_attr( $index ); ?>][desc_bn]" rows="2" class="widefat" placeholder="<?php esc_attr_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?>"><?php echo esc_textarea( $member['desc_bn'] ); ?></textarea>
							<textarea name="dnt_committee_members[<?php echo esc_attr( $index ); ?>][desc_en]" rows="2" class="widefat" placeholder="<?php esc_attr_e( 'Description (English)', 'devnahian-school-website' ); ?>"><?php echo esc_textarea( $member['desc_en'] ); ?></textarea>
						</div>
						<button type="button" class="button dnt-cm-remove-member"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button button-secondary" id="dnt-cm-add-member"><?php esc_html_e( '+ সদস্য যুক্ত করুন', 'devnahian-school-website' ); ?></button>
		</div>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_committee_metabox' ) ) {
	/**
	 * Save bilingual Template Committee meta box fields.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_save_template_committee_metabox( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST['devnahian_template_committee_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_committee_nonce'] ) ), 'devnahian_save_template_committee_meta_action' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		if ( ! devnahian_is_committee_template_assigned( $post_id ) ) {
			return;
		}

		$banner_bg           = isset( $_POST['dnt_committee_banner_bg'] ) ? esc_url_raw( wp_unslash( $_POST['dnt_committee_banner_bg'] ) ) : '';
		$page_title_bn       = isset( $_POST['dnt_committee_page_title_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_committee_page_title_bn'] ) ) : '';
		$page_title_en       = isset( $_POST['dnt_committee_page_title_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_committee_page_title_en'] ) ) : '';
		$breadcrumb_label_bn = isset( $_POST['dnt_committee_breadcrumb_label_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_committee_breadcrumb_label_bn'] ) ) : '';
		$breadcrumb_label_en = isset( $_POST['dnt_committee_breadcrumb_label_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_committee_breadcrumb_label_en'] ) ) : '';
		$heading_bn          = isset( $_POST['dnt_committee_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_committee_heading_bn'] ) ) : '';
		$heading_en          = isset( $_POST['dnt_committee_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_committee_heading_en'] ) ) : '';
		$intro_text_bn       = isset( $_POST['dnt_committee_intro_text_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_committee_intro_text_bn'] ) ) : '';
		$intro_text_en       = isset( $_POST['dnt_committee_intro_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_committee_intro_text_en'] ) ) : '';

		update_post_meta( $post_id, '_dnt_committee_banner_bg', $banner_bg );
		update_post_meta( $post_id, '_dnt_committee_page_title_bn', $page_title_bn );
		update_post_meta( $post_id, '_dnt_committee_page_title_en', $page_title_en );
		update_post_meta( $post_id, '_dnt_committee_breadcrumb_label_bn', $breadcrumb_label_bn );
		update_post_meta( $post_id, '_dnt_committee_breadcrumb_label_en', $breadcrumb_label_en );
		update_post_meta( $post_id, '_dnt_committee_heading_bn', $heading_bn );
		update_post_meta( $post_id, '_dnt_committee_heading_en', $heading_en );
		update_post_meta( $post_id, '_dnt_committee_intro_text_bn', $intro_text_bn );
		update_post_meta( $post_id, '_dnt_committee_intro_text_en', $intro_text_en );

		$clean_members = array();
		if ( isset( $_POST['dnt_committee_members'] ) && is_array( $_POST['dnt_committee_members'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_committee_members'] ) as $member ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $member ) ) {
					continue;
				}
				$photo   = isset( $member['photo'] ) ? esc_url_raw( (string) $member['photo'] ) : '';
				$name_bn = isset( $member['name_bn'] ) ? sanitize_text_field( (string) $member['name_bn'] ) : '';
				$name_en = isset( $member['name_en'] ) ? sanitize_text_field( (string) $member['name_en'] ) : '';
				$role_bn = isset( $member['role_bn'] ) ? sanitize_text_field( (string) $member['role_bn'] ) : '';
				$role_en = isset( $member['role_en'] ) ? sanitize_text_field( (string) $member['role_en'] ) : '';
				$desc_bn = isset( $member['desc_bn'] ) ? sanitize_textarea_field( (string) $member['desc_bn'] ) : '';
				$desc_en = isset( $member['desc_en'] ) ? sanitize_textarea_field( (string) $member['desc_en'] ) : '';

				if ( '' !== $photo || '' !== $name_bn || '' !== $name_en || '' !== $role_bn || '' !== $role_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_members[] = array(
						'photo'   => $photo,
						'name_bn' => $name_bn,
						'name_en' => $name_en,
						'role_bn' => $role_bn,
						'role_en' => $role_en,
						'desc_bn' => $desc_bn,
						'desc_en' => $desc_en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_committee_members', $clean_members );
	}
	add_action( 'save_post_page', 'devnahian_save_template_committee_metabox' );
}

$committee_id   = get_queried_object_id();
$committee_data = devnahian_get_template_committee_meta( $committee_id );

$active_page_title       = devnahian_get_committee_bilingual_val( $committee_data['page_title_bn'], $committee_data['page_title_en'] );
$active_breadcrumb_label = devnahian_get_committee_bilingual_val( $committee_data['breadcrumb_label_bn'], $committee_data['breadcrumb_label_en'] );
$active_heading          = devnahian_get_committee_bilingual_val( $committee_data['heading_bn'], $committee_data['heading_en'] );
$active_intro_text       = devnahian_get_committee_bilingual_val( $committee_data['intro_text_bn'], $committee_data['intro_text_en'] );

$committee_inline_css = '.dnt-breadcrumb-sep svg{opacity:0.7;}.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}.dnt-gb-member-card{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:24px;text-align:center;}.dnt-gb-member-photo{width:110px;height:110px;border-radius:50%%;object-fit:cover;margin:0 auto 14px auto;display:block;}.dnt-gb-member-name{margin:0 0 6px 0;font-size:1.15rem;color:var(--dnt-color-primary-dark);}.dnt-gb-member-role{font-size:0.9rem;font-weight:700;color:var(--dnt-color-primary);margin-bottom:10px;}.dnt-gb-member-desc{margin:0;font-size:0.95rem;color:var(--dnt-color-gray-600);}';
if ( '' !== $committee_data['banner_bg'] ) {
	$committee_inline_css .= sprintf(
		'.dnt-committee-banner{background-image:url("%1$s");background-size:cover;background-position:center;}',
		esc_url( $committee_data['banner_bg'] )
	);
}
wp_add_inline_style( 'devnahian-main-style', $committee_inline_css );

get_header();
?>
	<?php if ( '' !== $active_page_title || '' !== $active_breadcrumb_label || '' !== $committee_data['banner_bg'] ) : ?>
		<section class="dnt-page-banner dnt-committee-banner">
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
						<i class="fa-solid fa-users" aria-hidden="true"></i>
						<?php echo esc_html( $active_heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( '' !== $active_intro_text ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $active_intro_text ) ) ); ?>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $committee_data['members'] ) ) : ?>
					<div class="dnt-gb-grid">
						<?php
						foreach ( $committee_data['members'] as $member ) :
							$m_name = devnahian_get_committee_bilingual_val( $member['name_bn'], $member['name_en'] );
							$m_role = devnahian_get_committee_bilingual_val( $member['role_bn'], $member['role_en'] );
							$m_desc = devnahian_get_committee_bilingual_val( $member['desc_bn'], $member['desc_en'] );
							?>
							<div class="dnt-gb-member-card">
								<?php if ( '' !== $member['photo'] ) : ?>
									<img src="<?php echo esc_url( $member['photo'] ); ?>" alt="<?php echo esc_attr( $m_name ); ?>" class="dnt-gb-member-photo">
								<?php endif; ?>

								<?php if ( '' !== $m_name ) : ?>
									<h3 class="dnt-gb-member-name"><?php echo esc_html( $m_name ); ?></h3>
								<?php endif; ?>

								<?php if ( '' !== $m_role ) : ?>
									<div class="dnt-gb-member-role"><?php echo esc_html( $m_role ); ?></div>
								<?php endif; ?>

								<?php if ( '' !== $m_desc ) : ?>
									<p class="dnt-gb-member-desc"><?php echo wp_kses_post( nl2br( esc_html( $m_desc ) ) ); ?></p>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>