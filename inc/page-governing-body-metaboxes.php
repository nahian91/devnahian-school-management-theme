<?php
/**
 * Bilingual Governing Body Template Metaboxes (Conflict-Free & Permanent Fix)
 * File: inc/page-governing-body-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_gb_mb_get_lang_mode' ) ) {
	function devnahian_gb_mb_get_lang_mode() {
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

if ( ! function_exists( 'devnahian_is_gb_template_assigned' ) ) {
	function devnahian_is_gb_template_assigned( $post_id ) {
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
				'template-governing-body.php',
				'governing-body.php',
			),
			true
		);
	}
}

if ( ! function_exists( 'devnahian_get_gb_bilingual_val' ) ) {
	function devnahian_get_gb_bilingual_val( $bn_val, $en_val ) {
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

if ( ! function_exists( 'devnahian_sanitize_gb_members_list' ) ) {
	function devnahian_sanitize_gb_members_list( $raw ) {
		$clean = array();
		if ( ! is_array( $raw ) ) {
			return $clean;
		}
		foreach ( $raw as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$name_bn = isset( $item['name_bn'] ) ? sanitize_text_field( (string) $item['name_bn'] ) : '';
			$name_en = isset( $item['name_en'] ) ? sanitize_text_field( (string) $item['name_en'] ) : '';
			$role_bn = isset( $item['role_bn'] ) ? sanitize_text_field( (string) $item['role_bn'] ) : '';
			$role_en = isset( $item['role_en'] ) ? sanitize_text_field( (string) $item['role_en'] ) : '';
			$desc_bn = isset( $item['desc_bn'] ) ? sanitize_text_field( (string) $item['desc_bn'] ) : '';
			$desc_en = isset( $item['desc_en'] ) ? sanitize_text_field( (string) $item['desc_en'] ) : '';
			$photo   = isset( $item['photo_url'] ) ? esc_url_raw( (string) $item['photo_url'] ) : '';

			if ( '' !== $name_bn || '' !== $name_en || '' !== $role_bn || '' !== $role_en || '' !== $desc_bn || '' !== $desc_en || '' !== $photo ) {
				$clean[] = array(
					'name_bn'   => $name_bn,
					'name_en'   => $name_en,
					'role_bn'   => $role_bn,
					'role_en'   => $role_en,
					'desc_bn'   => $desc_bn,
					'desc_en'   => $desc_en,
					'photo_url' => $photo,
				);
			}
		}
		return $clean;
	}
}

if ( ! function_exists( 'devnahian_get_template_gb_meta' ) ) {
	function devnahian_get_template_gb_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'heading_bn'        => '',
			'heading_en'        => '',
			'intro_bn'          => '',
			'intro_en'          => '',
			'chairman_members'  => array(),
			'donor_title_bn'    => '',
			'donor_title_en'    => '',
			'donor_members'     => array(),
			'teacher_title_bn'  => '',
			'teacher_title_en'  => '',
			'teacher_members'   => array(),
			'guardian_title_bn' => '',
			'guardian_title_en' => '',
			'guardian_members'  => array(),
		);

		if ( ! $post_id ) {
			return $empty;
		}

		return array(
			'heading_bn'        => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_gb_heading_bn', true ) ),
			'heading_en'        => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_gb_heading_en', true ) ),
			'intro_bn'          => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_gb_intro_bn', true ) ),
			'intro_en'          => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_gb_intro_en', true ) ),
			'chairman_members'  => devnahian_sanitize_gb_members_list( get_post_meta( $post_id, '_dnt_gb_chairman_members', true ) ),
			'donor_title_bn'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_gb_donor_title_bn', true ) ),
			'donor_title_en'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_gb_donor_title_en', true ) ),
			'donor_members'     => devnahian_sanitize_gb_members_list( get_post_meta( $post_id, '_dnt_gb_donor_members', true ) ),
			'teacher_title_bn'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_gb_teacher_title_bn', true ) ),
			'teacher_title_en'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_gb_teacher_title_en', true ) ),
			'teacher_members'   => devnahian_sanitize_gb_members_list( get_post_meta( $post_id, '_dnt_gb_teacher_members', true ) ),
			'guardian_title_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_gb_guardian_title_bn', true ) ),
			'guardian_title_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_gb_guardian_title_en', true ) ),
			'guardian_members'  => devnahian_sanitize_gb_members_list( get_post_meta( $post_id, '_dnt_gb_guardian_members', true ) ),
		);
	}
}

if ( ! function_exists( 'devnahian_add_template_gb_metabox' ) ) {
	function devnahian_add_template_gb_metabox() {
		add_meta_box(
			'devnahian_template_gb_metabox',
			__( 'পরিচালনা পর্ষদ সেটিংস — Governing Body (বাংলা / English)', 'devnahian-school-website' ),
			'devnahian_render_template_gb_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes', 'devnahian_add_template_gb_metabox' );
}

// Clear any hidden or closed user preferences for this metabox
add_action(
	'admin_init',
	function () {
		$user_id = get_current_user_id();
		if ( ! $user_id ) {
			return;
		}
		$hidden = get_user_meta( $user_id, 'hidden_meta_boxes_page', true );
		if ( is_array( $hidden ) && in_array( 'devnahian_template_gb_metabox', $hidden, true ) ) {
			$hidden = array_values( array_diff( $hidden, array( 'devnahian_template_gb_metabox' ) ) );
			update_user_meta( $user_id, 'hidden_meta_boxes_page', $hidden );
		}
		$closed = get_user_meta( $user_id, 'closedpostboxes_page', true );
		if ( is_array( $closed ) && in_array( 'devnahian_template_gb_metabox', $closed, true ) ) {
			$closed = array_values( array_diff( $closed, array( 'devnahian_template_gb_metabox' ) ) );
			update_user_meta( $user_id, 'closedpostboxes_page', $closed );
		}
	}
);

if ( ! function_exists( 'devnahian_enqueue_gb_admin_assets' ) ) {
	function devnahian_enqueue_gb_admin_assets( $hook_suffix ) {
		if ( in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) && function_exists( 'wp_enqueue_media' ) ) {
			wp_enqueue_media();
		}
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_gb_admin_assets' );
}

if ( ! function_exists( 'devnahian_render_gb_member_repeater_card' ) ) {
	function devnahian_render_gb_member_repeater_card( $field_prefix, $index, $member, $show_bn, $show_en, $is_single ) {
		$name_bn   = $member['name_bn'] ?? '';
		$name_en   = $member['name_en'] ?? '';
		$role_bn   = $member['role_bn'] ?? '';
		$role_en   = $member['role_en'] ?? '';
		$desc_bn   = $member['desc_bn'] ?? '';
		$desc_en   = $member['desc_en'] ?? '';
		$photo     = $member['photo_url'] ?? '';
		$name_attr = $field_prefix . '[' . $index . ']';
		?>
		<div class="dnt-govbody-card-item">
			<div class="dnt-govbody-card-top">
				<span class="dnt-govbody-badge"><?php echo esc_html( sprintf( __( 'সদস্য #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
				<button type="button" class="button dnt-govbody-btn-del dnt-govbody-remove"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
			</div>

			<div class="dnt-govbody-photo-row">
				<div class="dnt-govbody-photo-thumb">
					<?php if ( '' !== $photo ) : ?>
						<img src="<?php echo esc_url( $photo ); ?>" alt="">
					<?php else : ?>
						<span><?php esc_html_e( 'ছবি নেই', 'devnahian-school-website' ); ?></span>
					<?php endif; ?>
				</div>
				<div style="flex:1;min-width:220px;">
					<div class="dnt-govbody-field" style="margin-bottom:6px;">
						<label><?php esc_html_e( 'সদস্যের ছবি (ঐচ্ছিক)', 'devnahian-school-website' ); ?></label>
						<input type="url" class="dnt-govbody-photo-input" name="<?php echo esc_attr( $name_attr ); ?>[photo_url]" value="<?php echo esc_url( $photo ); ?>">
					</div>
					<div style="display:flex;gap:8px;flex-wrap:wrap;">
						<button type="button" class="button dnt-govbody-upload-photo"><?php esc_html_e( 'ছবি নির্বাচন / আপলোড', 'devnahian-school-website' ); ?></button>
						<button type="button" class="button dnt-govbody-btn-del dnt-govbody-clear-photo" style="<?php echo '' === $photo ? 'display:none;' : ''; ?>"><?php esc_html_e( 'ছবি সরান', 'devnahian-school-website' ); ?></button>
					</div>
				</div>
			</div>

			<div class="dnt-govbody-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
				<?php if ( $show_bn ) : ?>
					<div class="dnt-govbody-lang-col">
						<?php if ( $show_en ) : ?><span class="dnt-govbody-pill dnt-govbody-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
						<div class="dnt-govbody-field"><label><?php esc_html_e( 'নাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="<?php echo esc_attr( $name_attr ); ?>[name_bn]" value="<?php echo esc_attr( $name_bn ); ?>"></div>
						<div class="dnt-govbody-field"><label><?php esc_html_e( 'পদবি (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="<?php echo esc_attr( $name_attr ); ?>[role_bn]" value="<?php echo esc_attr( $role_bn ); ?>"></div>
						<div class="dnt-govbody-field"><label><?php esc_html_e( 'বিবরণ / শাখা (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="<?php echo esc_attr( $name_attr ); ?>[desc_bn]" value="<?php echo esc_attr( $desc_bn ); ?>"></div>
					</div>
				<?php else : ?>
					<input type="hidden" name="<?php echo esc_attr( $name_attr ); ?>[name_bn]" value="<?php echo esc_attr( $name_bn ); ?>">
					<input type="hidden" name="<?php echo esc_attr( $name_attr ); ?>[role_bn]" value="<?php echo esc_attr( $role_bn ); ?>">
					<input type="hidden" name="<?php echo esc_attr( $name_attr ); ?>[desc_bn]" value="<?php echo esc_attr( $desc_bn ); ?>">
				<?php endif; ?>

				<?php if ( $show_en ) : ?>
					<div class="dnt-govbody-lang-col">
						<?php if ( $show_bn ) : ?><span class="dnt-govbody-pill dnt-govbody-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
						<div class="dnt-govbody-field"><label><?php esc_html_e( 'Name (English)', 'devnahian-school-website' ); ?></label><input type="text" name="<?php echo esc_attr( $name_attr ); ?>[name_en]" value="<?php echo esc_attr( $name_en ); ?>"></div>
						<div class="dnt-govbody-field"><label><?php esc_html_e( 'Designation / Role (English)', 'devnahian-school-website' ); ?></label><input type="text" name="<?php echo esc_attr( $name_attr ); ?>[role_en]" value="<?php echo esc_attr( $role_en ); ?>"></div>
						<div class="dnt-govbody-field"><label><?php esc_html_e( 'Description / Wing (English)', 'devnahian-school-website' ); ?></label><input type="text" name="<?php echo esc_attr( $name_attr ); ?>[desc_en]" value="<?php echo esc_attr( $desc_en ); ?>"></div>
					</div>
				<?php else : ?>
					<input type="hidden" name="<?php echo esc_attr( $name_attr ); ?>[name_en]" value="<?php echo esc_attr( $name_en ); ?>">
					<input type="hidden" name="<?php echo esc_attr( $name_attr ); ?>[role_en]" value="<?php echo esc_attr( $role_en ); ?>">
					<input type="hidden" name="<?php echo esc_attr( $name_attr ); ?>[desc_en]" value="<?php echo esc_attr( $desc_en ); ?>">
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'devnahian_render_template_gb_metabox' ) ) {
	function devnahian_render_template_gb_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_gb_meta_action', 'devnahian_template_gb_nonce' );
		$lang_mode = devnahian_gb_mb_get_lang_mode();
		$show_bn   = ( 'en_only' !== $lang_mode );
		$show_en   = ( 'bn_only' !== $lang_mode );
		$is_single = ! ( $show_bn && $show_en );
		$data      = devnahian_get_template_gb_meta( $post->ID );
		?>
		<style>
			.dnt-govbody-wrap { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding: 6px 0; }
			.dnt-govbody-note { background: #ecfdf5; border: 1px solid #a7f3d0; border-left: 4px solid #006a4e; color: #065f46; padding: 10px 14px; border-radius: 6px; font-size: 12.5px; margin-bottom: 16px; }
			.dnt-govbody-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 18px; }
			.dnt-govbody-box-title { margin: 0 0 14px 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; font-size: 14px; font-weight: 700; color: #0f172a; }
			.dnt-govbody-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
			.dnt-govbody-grid-2.is-single { grid-template-columns: 1fr; }
			.dnt-govbody-lang-col { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; }
			.dnt-govbody-pill { display: inline-block; font-size: 11px; font-weight: 700; padding: 2px 9px; border-radius: 999px; margin-bottom: 10px; }
			.dnt-govbody-pill-bn { background: #dcfce7; color: #166534; }
			.dnt-govbody-pill-en { background: #dbeafe; color: #1e40af; }
			.dnt-govbody-field { margin-bottom: 10px; }
			.dnt-govbody-field:last-child { margin-bottom: 0; }
			.dnt-govbody-field label { display: block; font-weight: 600; font-size: 12px; color: #334155; margin-bottom: 4px; }
			.dnt-govbody-field input[type="text"], .dnt-govbody-field input[type="url"], .dnt-govbody-field textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 10px; font-size: 13px; background: #fff; box-sizing: border-box; }
			.dnt-govbody-card-item { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 14px; margin-bottom: 12px; }
			.dnt-govbody-card-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
			.dnt-govbody-badge { background: #006a4e; color: #fff; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 6px; }
			.dnt-govbody-photo-row { display: flex; align-items: center; gap: 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px; margin-bottom: 12px; flex-wrap: wrap; }
			.dnt-govbody-photo-thumb { width: 64px; height: 64px; border-radius: 50%; border: 1px solid #cbd5e1; background: #fff; overflow: hidden; display: flex; align-items: center; justify-content: center; font-size: 11px; color: #64748b; flex-shrink: 0; }
			.dnt-govbody-photo-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
			.dnt-govbody-btn-add { background: #006a4e !important; border-color: #005a42 !important; color: #fff !important; font-weight: 600 !important; border-radius: 6px !important; padding: 4px 14px !important; }
			.dnt-govbody-btn-del { color: #dc2626 !important; border-color: #fecaca !important; background: #fef2f2 !important; border-radius: 6px !important; }
			@media screen and (max-width: 782px) { .dnt-govbody-grid-2 { grid-template-columns: 1fr; } }
		</style>

		<div class="dnt-govbody-wrap">
			<div class="dnt-govbody-note">
				<?php esc_html_e( 'নোট: নিচের প্রতিটি ক্যাটাগরির রিপিটার থেকে সভাপতি, সদস্য সচিব/দাতা সদস্য, শিক্ষক প্রতিনিধি ও অভিভাবক সদস্য যুক্ত করা যাবে। কোনো ডেমো ডাটা নেই।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. INTRO -->
			<div class="dnt-govbody-box">
				<h4 class="dnt-govbody-box-title"><?php esc_html_e( '১. পরিচিতি ও শিরোনাম (Heading & Intro)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-govbody-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-govbody-lang-col">
							<?php if ( $show_en ) : ?><span class="dnt-govbody-pill dnt-govbody-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-govbody-field"><label><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_gb_heading_bn" value="<?php echo esc_attr( $data['heading_bn'] ); ?>"></div>
							<div class="dnt-govbody-field"><label><?php esc_html_e( 'পরিচিতি অনুচ্ছেদ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_gb_intro_bn" rows="3"><?php echo esc_textarea( $data['intro_bn'] ); ?></textarea></div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_gb_heading_bn" value="<?php echo esc_attr( $data['heading_bn'] ); ?>">
						<input type="hidden" name="dnt_gb_intro_bn" value="<?php echo esc_attr( $data['intro_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-govbody-lang-col">
							<?php if ( $show_bn ) : ?><span class="dnt-govbody-pill dnt-govbody-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-govbody-field"><label><?php esc_html_e( 'Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_gb_heading_en" value="<?php echo esc_attr( $data['heading_en'] ); ?>"></div>
							<div class="dnt-govbody-field"><label><?php esc_html_e( 'Intro Paragraph (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_gb_intro_en" rows="3"><?php echo esc_textarea( $data['intro_en'] ); ?></textarea></div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_gb_heading_en" value="<?php echo esc_attr( $data['heading_en'] ); ?>">
						<input type="hidden" name="dnt_gb_intro_en" value="<?php echo esc_attr( $data['intro_en'] ); ?>">
					<?php endif; ?>
				</div>
			</div>

			<!-- 2. CHAIRMAN REPEATER -->
			<div class="dnt-govbody-box">
				<h4 class="dnt-govbody-box-title"><?php esc_html_e( '২. সভাপতি / চেয়ারম্যান (Chairman Repeater)', 'devnahian-school-website' ); ?></h4>
				<div id="dnt-govbody-chairman-list" class="dnt-govbody-repeater-list" data-prefix="dnt_gb_chairman_members">
					<?php foreach ( $data['chairman_members'] as $idx => $m ) : ?>
						<?php devnahian_render_gb_member_repeater_card( 'dnt_gb_chairman_members', $idx, $m, $show_bn, $show_en, $is_single ); ?>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-govbody-btn-add dnt-govbody-add-member" data-target="#dnt-govbody-chairman-list"><?php esc_html_e( '+ সভাপতি যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 3. MEMBER SECRETARY & DONOR REPEATER -->
			<div class="dnt-govbody-box">
				<h4 class="dnt-govbody-box-title"><?php esc_html_e( '৩. সদস্য সচিব ও দাতা সদস্য (Member Secretary & Donor Members)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-govbody-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom:14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-govbody-field"><label><?php esc_html_e( 'ক্যাটাগরি শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_gb_donor_title_bn" value="<?php echo esc_attr( $data['donor_title_bn'] ); ?>"></div>
					<?php else : ?>
						<input type="hidden" name="dnt_gb_donor_title_bn" value="<?php echo esc_attr( $data['donor_title_bn'] ); ?>">
					<?php endif; ?>
					<?php if ( $show_en ) : ?>
						<div class="dnt-govbody-field"><label><?php esc_html_e( 'Category Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_gb_donor_title_en" value="<?php echo esc_attr( $data['donor_title_en'] ); ?>"></div>
					<?php else : ?>
						<input type="hidden" name="dnt_gb_donor_title_en" value="<?php echo esc_attr( $data['donor_title_en'] ); ?>">
					<?php endif; ?>
				</div>
				<div id="dnt-govbody-donor-list" class="dnt-govbody-repeater-list" data-prefix="dnt_gb_donor_members">
					<?php foreach ( $data['donor_members'] as $idx => $m ) : ?>
						<?php devnahian_render_gb_member_repeater_card( 'dnt_gb_donor_members', $idx, $m, $show_bn, $show_en, $is_single ); ?>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-govbody-btn-add dnt-govbody-add-member" data-target="#dnt-govbody-donor-list"><?php esc_html_e( '+ সদস্য যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 4. TEACHER REPRESENTATIVES REPEATER -->
			<div class="dnt-govbody-box">
				<h4 class="dnt-govbody-box-title"><?php esc_html_e( '৪. শিক্ষক প্রতিনিধি (Teacher Representatives)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-govbody-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom:14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-govbody-field"><label><?php esc_html_e( 'ক্যাটাগরি শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_gb_teacher_title_bn" value="<?php echo esc_attr( $data['teacher_title_bn'] ); ?>"></div>
					<?php else : ?>
						<input type="hidden" name="dnt_gb_teacher_title_bn" value="<?php echo esc_attr( $data['teacher_title_bn'] ); ?>">
					<?php endif; ?>
					<?php if ( $show_en ) : ?>
						<div class="dnt-govbody-field"><label><?php esc_html_e( 'Category Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_gb_teacher_title_en" value="<?php echo esc_attr( $data['teacher_title_en'] ); ?>"></div>
					<?php else : ?>
						<input type="hidden" name="dnt_gb_teacher_title_en" value="<?php echo esc_attr( $data['teacher_title_en'] ); ?>">
					<?php endif; ?>
				</div>
				<div id="dnt-govbody-teacher-list" class="dnt-govbody-repeater-list" data-prefix="dnt_gb_teacher_members">
					<?php foreach ( $data['teacher_members'] as $idx => $m ) : ?>
						<?php devnahian_render_gb_member_repeater_card( 'dnt_gb_teacher_members', $idx, $m, $show_bn, $show_en, $is_single ); ?>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-govbody-btn-add dnt-govbody-add-member" data-target="#dnt-govbody-teacher-list"><?php esc_html_e( '+ শিক্ষক প্রতিনিধি যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>

			<!-- 5. GUARDIAN REPRESENTATIVES REPEATER -->
			<div class="dnt-govbody-box" style="margin-bottom:0;">
				<h4 class="dnt-govbody-box-title"><?php esc_html_e( '৫. অভিভাবক সদস্য (Guardian Representatives)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-govbody-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>" style="margin-bottom:14px;">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-govbody-field"><label><?php esc_html_e( 'ক্যাটাগরি শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_gb_guardian_title_bn" value="<?php echo esc_attr( $data['guardian_title_bn'] ); ?>"></div>
					<?php else : ?>
						<input type="hidden" name="dnt_gb_guardian_title_bn" value="<?php echo esc_attr( $data['guardian_title_bn'] ); ?>">
					<?php endif; ?>
					<?php if ( $show_en ) : ?>
						<div class="dnt-govbody-field"><label><?php esc_html_e( 'Category Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_gb_guardian_title_en" value="<?php echo esc_attr( $data['guardian_title_en'] ); ?>"></div>
					<?php else : ?>
						<input type="hidden" name="dnt_gb_guardian_title_en" value="<?php echo esc_attr( $data['guardian_title_en'] ); ?>">
					<?php endif; ?>
				</div>
				<div id="dnt-govbody-guardian-list" class="dnt-govbody-repeater-list" data-prefix="dnt_gb_guardian_members">
					<?php foreach ( $data['guardian_members'] as $idx => $m ) : ?>
						<?php devnahian_render_gb_member_repeater_card( 'dnt_gb_guardian_members', $idx, $m, $show_bn, $show_en, $is_single ); ?>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-govbody-btn-add dnt-govbody-add-member" data-target="#dnt-govbody-guardian-list"><?php esc_html_e( '+ অভিভাবক সদস্য যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>
		</div>

		<script>
		jQuery(function($) {
			var langMode = <?php echo wp_json_encode( $lang_mode ); ?>;
			var showBn = (langMode !== 'en_only');
			var showEn = (langMode !== 'bn_only');
			var isSingle = !(showBn && showEn);
			var counters = {};

			$('.dnt-govbody-repeater-list').each(function() {
				var id = $(this).attr('id');
				counters[id] = $(this).find('.dnt-govbody-card-item').length;
			});

			$(document).on('click', '.dnt-govbody-upload-photo', function(e) {
				e.preventDefault();
				if (typeof wp === 'undefined' || !wp.media) return;
				var row = $(this).closest('.dnt-govbody-photo-row');
				var input = row.find('.dnt-govbody-photo-input');
				var thumb = row.find('.dnt-govbody-photo-thumb');
				var clearBtn = row.find('.dnt-govbody-clear-photo');
				var frame = wp.media({
					title: '<?php echo esc_js( __( 'সদস্যের ছবি নির্বাচন করুন', 'devnahian-school-website' ) ); ?>',
					button: { text: '<?php echo esc_js( __( 'ছবি ব্যবহার করুন', 'devnahian-school-website' ) ); ?>' },
					library: { type: 'image' },
					multiple: false
				});
				frame.on('select', function() {
					var att = frame.state().get('selection').first().toJSON();
					if (att && att.url) {
						input.val(att.url);
						thumb.html('<img src="' + att.url + '" alt="">');
						clearBtn.show();
					}
				});
				frame.open();
			});

			$(document).on('click', '.dnt-govbody-clear-photo', function(e) {
				e.preventDefault();
				var row = $(this).closest('.dnt-govbody-photo-row');
				row.find('.dnt-govbody-photo-input').val('');
				row.find('.dnt-govbody-photo-thumb').html('<span><?php echo esc_js( __( 'ছবি নেই', 'devnahian-school-website' ) ); ?></span>');
				$(this).hide();
			});

			$(document).on('click', '.dnt-govbody-add-member', function(e) {
				e.preventDefault();
				var listSelector = $(this).data('target');
				var listEl = $(listSelector);
				if (!listEl.length) return;
				var prefix = listEl.data('prefix');
				var listId = listEl.attr('id');
				var idx = counters[listId] || 0;
				counters[listId] = idx + 1;
				var num = listEl.find('.dnt-govbody-card-item').length + 1;
				var base = prefix + '[' + idx + ']';

				var cols = '<div class="dnt-govbody-grid-2' + (isSingle ? ' is-single' : '') + '">';
				if (showBn) {
					cols += '<div class="dnt-govbody-lang-col"><span class="dnt-govbody-pill dnt-govbody-pill-bn">বাংলা (Primary)</span><div class="dnt-govbody-field"><label>নাম (বাংলা)</label><input type="text" name="' + base + '[name_bn]"></div><div class="dnt-govbody-field"><label>পদবি (বাংলা)</label><input type="text" name="' + base + '[role_bn]"></div><div class="dnt-govbody-field"><label>বিবরণ / শাখা (বাংলা)</label><input type="text" name="' + base + '[desc_bn]"></div></div>';
				} else {
					cols += '<input type="hidden" name="' + base + '[name_bn]" value=""><input type="hidden" name="' + base + '[role_bn]" value=""><input type="hidden" name="' + base + '[desc_bn]" value="">';
				}
				if (showEn) {
					cols += '<div class="dnt-govbody-lang-col"><span class="dnt-govbody-pill dnt-govbody-pill-en">English (Secondary)</span><div class="dnt-govbody-field"><label>Name (English)</label><input type="text" name="' + base + '[name_en]"></div><div class="dnt-govbody-field"><label>Designation / Role (English)</label><input type="text" name="' + base + '[role_en]"></div><div class="dnt-govbody-field"><label>Description / Wing (English)</label><input type="text" name="' + base + '[desc_en]"></div></div>';
				} else {
					cols += '<input type="hidden" name="' + base + '[name_en]" value=""><input type="hidden" name="' + base + '[role_en]" value=""><input type="hidden" name="' + base + '[desc_en]" value="">';
				}
				cols += '</div>';

				var html = '<div class="dnt-govbody-card-item">' +
					'<div class="dnt-govbody-card-top"><span class="dnt-govbody-badge">সদস্য #' + num + '</span><button type="button" class="button dnt-govbody-btn-del dnt-govbody-remove">মুছুন</button></div>' +
					'<div class="dnt-govbody-photo-row"><div class="dnt-govbody-photo-thumb"><span>ছবি নেই</span></div><div style="flex:1;min-width:220px;"><div class="dnt-govbody-field" style="margin-bottom:6px;"><label>সদস্যের ছবি (ঐচ্ছিক)</label><input type="url" class="dnt-govbody-photo-input" name="' + base + '[photo_url]" value=""></div><div style="display:flex;gap:8px;flex-wrap:wrap;"><button type="button" class="button dnt-govbody-upload-photo">ছবি নির্বাচন / আপলোড</button><button type="button" class="button dnt-govbody-btn-del dnt-govbody-clear-photo" style="display:none;">ছবি সরান</button></div></div></div>' +
					cols +
				'</div>';

				listEl.append(html);
			});

			$(document).on('click', '.dnt-govbody-remove', function() {
				$(this).closest('.dnt-govbody-card-item').remove();
			});
		});
		</script>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_gb_metabox' ) ) {
	function devnahian_save_template_gb_metabox( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
		if ( wp_is_post_revision( $post_id ) ) return;
		if ( ! isset( $_POST['devnahian_template_gb_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_gb_nonce'] ) ), 'devnahian_save_template_gb_meta_action' ) ) return;
		if ( ! current_user_can( 'edit_page', $post_id ) ) return;

		$posted_tpl = isset( $_POST['page_template'] ) ? sanitize_text_field( wp_unslash( $_POST['page_template'] ) ) : '';
		$is_gb_tpl  = devnahian_is_gb_template_assigned( $post_id )
			|| in_array( basename( (string) $posted_tpl ), array( 'template-governing-body.php', 'governing-body.php' ), true );
		if ( ! $is_gb_tpl ) {
			return;
		}

		$text_fields = array(
			'_dnt_gb_heading_bn'        => 'dnt_gb_heading_bn',
			'_dnt_gb_heading_en'        => 'dnt_gb_heading_en',
			'_dnt_gb_donor_title_bn'    => 'dnt_gb_donor_title_bn',
			'_dnt_gb_donor_title_en'    => 'dnt_gb_donor_title_en',
			'_dnt_gb_teacher_title_bn'  => 'dnt_gb_teacher_title_bn',
			'_dnt_gb_teacher_title_en'  => 'dnt_gb_teacher_title_en',
			'_dnt_gb_guardian_title_bn' => 'dnt_gb_guardian_title_bn',
			'_dnt_gb_guardian_title_en' => 'dnt_gb_guardian_title_en',
		);
		foreach ( $text_fields as $meta_key => $post_key ) {
			update_post_meta( $post_id, $meta_key, isset( $_POST[ $post_key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) : '' );
		}

		update_post_meta( $post_id, '_dnt_gb_intro_bn', isset( $_POST['dnt_gb_intro_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_gb_intro_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_gb_intro_en', isset( $_POST['dnt_gb_intro_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_gb_intro_en'] ) ) : '' );

		$list_map = array(
			'_dnt_gb_chairman_members' => 'dnt_gb_chairman_members',
			'_dnt_gb_donor_members'    => 'dnt_gb_donor_members',
			'_dnt_gb_teacher_members'  => 'dnt_gb_teacher_members',
			'_dnt_gb_guardian_members' => 'dnt_gb_guardian_members',
		);
		foreach ( $list_map as $meta_key => $post_key ) {
			$raw = isset( $_POST[ $post_key ] ) && is_array( $_POST[ $post_key ] ) ? wp_unslash( $_POST[ $post_key ] ) : array();
			update_post_meta( $post_id, $meta_key, devnahian_sanitize_gb_members_list( $raw ) );
		}
	}
	add_action( 'save_post_page', 'devnahian_save_template_gb_metabox' );
}