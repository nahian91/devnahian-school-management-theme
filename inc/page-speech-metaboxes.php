<?php
/**
 * Bilingual Template Speech Metaboxes (Category, Photo, Name, Designation, Quote & Paragraphs)
 * File: inc/page-speech-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_speech_mb_get_lang_mode' ) ) {
	/**
	 * Resolve active site language mode ('both', 'bn_only', or 'en_only').
	 *
	 * @return string
	 */
	function devnahian_speech_mb_get_lang_mode() {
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
		return in_array(
			$file,
			array(
				'template-speech.php',
				'speech.php',
			),
			true
		);
	}
}

if ( ! function_exists( 'devnahian_get_speech_bilingual_val' ) ) {
	/**
	 * Pick value based on current active language (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_get_speech_bilingual_val( $bn_val, $en_val ) {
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

if ( ! function_exists( 'devnahian_get_speech_categories' ) ) {
	/**
	 * Available speech categories/types.
	 *
	 * @return array<string, array{bn: string, en: string}>
	 */
	function devnahian_get_speech_categories() {
		return array(
			''                         => array(
				'bn' => '— ক্যাটাগরি নির্বাচন করুন —',
				'en' => '— Select Speech Category —',
			),
			'chairman'                 => array(
				'bn' => 'চেয়ারম্যানের বাণী',
				'en' => 'Chairman’s Message',
			),
			'principal'                => array(
				'bn' => 'অধ্যক্ষের বাণী',
				'en' => 'Principal’s Message',
			),
			'managing_director'        => array(
				'bn' => 'ম্যানেজিং ডিরেক্টরের বাণী',
				'en' => 'Managing Director’s Message',
			),
			'governing_body_president' => array(
				'bn' => 'পরিচালনা পরিষদের সভাপতির বাণী',
				'en' => 'Governing Body President’s Message',
			),
			'vice_principal'           => array(
				'bn' => 'উপাধ্যক্ষের বাণী',
				'en' => 'Vice Principal’s Message',
			),
			'other'                    => array(
				'bn' => 'অন্যান্য বাণী',
				'en' => 'Other Message',
			),
		);
	}
}

if ( ! function_exists( 'devnahian_get_template_speech_meta' ) ) {
	/**
	 * Retrieve saved bilingual Template Speech meta values.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_speech_meta( $post_id ) {
		$post_id = absint( $post_id );

		$empty = array(
			'category'        => '',
			'heading_bn'      => '',
			'heading_en'      => '',
			'speaker_name_bn' => '',
			'speaker_name_en' => '',
			'designation_bn'  => '',
			'designation_en'  => '',
			'photo_url'       => '',
			'quote_bn'        => '',
			'quote_en'        => '',
			'paragraphs'      => array(),
		);

		if ( ! $post_id ) {
			return $empty;
		}

		$allowed_cats = array_keys( devnahian_get_speech_categories() );
		$raw_cat      = sanitize_key( (string) get_post_meta( $post_id, '_dnt_speech_category', true ) );
		$category     = in_array( $raw_cat, $allowed_cats, true ) ? $raw_cat : '';

		$paragraphs_saved = get_post_meta( $post_id, '_dnt_speech_paragraphs', true );
		$paragraphs       = array();
		if ( is_array( $paragraphs_saved ) ) {
			foreach ( $paragraphs_saved as $p ) {
				if ( ! is_array( $p ) ) {
					continue;
				}
				$p_bn = isset( $p['bn'] ) ? sanitize_textarea_field( (string) $p['bn'] ) : '';
				$p_en = isset( $p['en'] ) ? sanitize_textarea_field( (string) $p['en'] ) : '';
				if ( '' !== $p_bn || '' !== $p_en ) {
					$paragraphs[] = array(
						'bn' => $p_bn,
						'en' => $p_en,
					);
				}
			}
		}

		return array(
			'category'        => $category,
			'heading_bn'      => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_speech_heading_bn', true ) ),
			'heading_en'      => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_speech_heading_en', true ) ),
			'speaker_name_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_speech_speaker_name_bn', true ) ),
			'speaker_name_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_speech_speaker_name_en', true ) ),
			'designation_bn'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_speech_designation_bn', true ) ),
			'designation_en'  => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_speech_designation_en', true ) ),
			'photo_url'       => esc_url_raw( (string) get_post_meta( $post_id, '_dnt_speech_photo_url', true ) ),
			'quote_bn'        => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_speech_quote_bn', true ) ),
			'quote_en'        => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_speech_quote_en', true ) ),
			'paragraphs'      => $paragraphs,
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
			__( 'বাণী সেটিংস — Template Speech (বাংলা / English)', 'devnahian-school-website' ),
			'devnahian_render_template_speech_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes_page', 'devnahian_add_template_speech_metabox' );
}

if ( ! function_exists( 'devnahian_enqueue_speech_admin_assets' ) ) {
	/**
	 * Enqueue WP Media on Template Speech edit screen.
	 *
	 * @param string $hook_suffix Current admin screen hook.
	 */
	function devnahian_enqueue_speech_admin_assets( $hook_suffix ) {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		$post_id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( devnahian_is_speech_template_assigned( $post_id ) && function_exists( 'wp_enqueue_media' ) ) {
			wp_enqueue_media();
		}
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_speech_admin_assets' );
}

if ( ! function_exists( 'devnahian_render_template_speech_metabox' ) ) {
	/**
	 * Render bilingual Template Speech meta box fields.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_template_speech_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_template_speech_meta_action', 'devnahian_template_speech_nonce' );
		$lang_mode  = devnahian_speech_mb_get_lang_mode();
		$show_bn    = ( 'en_only' !== $lang_mode );
		$show_en    = ( 'bn_only' !== $lang_mode );
		$is_single  = ! ( $show_bn && $show_en );
		$data       = devnahian_get_template_speech_meta( $post->ID );
		$categories = devnahian_get_speech_categories();
		?>
		<style>
			.dnt-sp-wrap { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding: 6px 0; }
			.dnt-sp-note { background: #ecfdf5; border: 1px solid #a7f3d0; border-left: 4px solid #006a4e; color: #065f46; padding: 10px 14px; border-radius: 6px; font-size: 12.5px; margin-bottom: 16px; }
			.dnt-sp-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 18px; }
			.dnt-sp-box-title { margin: 0 0 14px 0; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; font-size: 14px; font-weight: 700; color: #0f172a; }
			.dnt-sp-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
			.dnt-sp-grid-2.is-single { grid-template-columns: 1fr; }
			.dnt-sp-lang-col { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; }
			.dnt-sp-pill { display: inline-block; font-size: 11px; font-weight: 700; padding: 2px 9px; border-radius: 999px; margin-bottom: 10px; }
			.dnt-sp-pill-bn { background: #dcfce7; color: #166534; }
			.dnt-sp-pill-en { background: #dbeafe; color: #1e40af; }
			.dnt-sp-field { margin-bottom: 10px; }
			.dnt-sp-field:last-child { margin-bottom: 0; }
			.dnt-sp-field label { display: block; font-weight: 600; font-size: 12px; color: #334155; margin-bottom: 4px; }
			.dnt-sp-field input[type="text"], .dnt-sp-field input[type="url"], .dnt-sp-field select, .dnt-sp-field textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 7px 10px; font-size: 13px; background: #fff; box-sizing: border-box; }
			.dnt-sp-photo-row { display: flex; align-items: center; gap: 12px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px; margin-bottom: 14px; flex-wrap: wrap; }
			.dnt-sp-photo-thumb { width: 72px; height: 72px; border-radius: 50%; border: 1px solid #cbd5e1; background: #f1f5f9; overflow: hidden; display: flex; align-items: center; justify-content: center; font-size: 11px; color: #64748b; flex-shrink: 0; }
			.dnt-sp-photo-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
			.dnt-sp-card { background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 12px; margin-bottom: 10px; }
			.dnt-sp-btn-add { background: #006a4e !important; border-color: #005a42 !important; color: #fff !important; font-weight: 600 !important; border-radius: 6px !important; padding: 4px 14px !important; }
			.dnt-sp-btn-del { color: #dc2626 !important; border-color: #fecaca !important; background: #fef2f2 !important; border-radius: 6px !important; }
			@media screen and (max-width: 782px) { .dnt-sp-grid-2 { grid-template-columns: 1fr; } }
		</style>

		<div class="dnt-sp-wrap">
			<div class="dnt-sp-note">
				<?php esc_html_e( 'নোট: এই একটি টেম্পলেট থেকেই চেয়ারম্যান, অধ্যক্ষ, ম্যানেজিং ডিরেক্টর বা পরিচালনা পরিষদের সভাপতির বাণী পেজ তৈরি করা যাবে। ক্যাটাগরি নির্বাচন করলে শিরোনাম খালি থাকলেও ওই ক্যাটাগরির শিরোনাম স্বয়ংক্রিয়ভাবে ব্যবহৃত হবে।', 'devnahian-school-website' ); ?>
			</div>

			<!-- 1. CATEGORY, PHOTO & SPEAKER INFO -->
			<div class="dnt-sp-box">
				<h4 class="dnt-sp-box-title"><?php esc_html_e( '১. ক্যাটাগরি, ছবি ও বক্তার পরিচিতি (Category, Photo & Speaker)', 'devnahian-school-website' ); ?></h4>

				<div class="dnt-sp-field" style="margin-bottom:14px;">
					<label for="dnt_speech_category"><?php esc_html_e( 'বাণীর ক্যাটাগরি নির্বাচন করুন', 'devnahian-school-website' ); ?></label>
					<select id="dnt_speech_category" name="dnt_speech_category">
						<?php foreach ( $categories as $cat_key => $cat_labels ) : ?>
							<option value="<?php echo esc_attr( $cat_key ); ?>" <?php selected( $data['category'], $cat_key ); ?>>
								<?php echo esc_html( $cat_labels['bn'] . ' / ' . $cat_labels['en'] ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<div class="dnt-sp-photo-row">
					<div class="dnt-sp-photo-thumb">
						<?php if ( '' !== $data['photo_url'] ) : ?>
							<img src="<?php echo esc_url( $data['photo_url'] ); ?>" alt="">
						<?php else : ?>
							<span><?php esc_html_e( 'ছবি নেই', 'devnahian-school-website' ); ?></span>
						<?php endif; ?>
					</div>
					<div style="flex:1;min-width:220px;">
						<div class="dnt-sp-field" style="margin-bottom:6px;">
							<label><?php esc_html_e( 'বক্তার ছবি (Speaker Photo)', 'devnahian-school-website' ); ?></label>
							<input type="url" id="dnt-sp-photo-url" name="dnt_speech_photo_url" value="<?php echo esc_url( $data['photo_url'] ); ?>">
						</div>
						<div style="display:flex;gap:8px;flex-wrap:wrap;">
							<button type="button" class="button dnt-sp-upload-photo"><?php esc_html_e( 'ছবি নির্বাচন / আপলোড', 'devnahian-school-website' ); ?></button>
							<button type="button" class="button dnt-sp-btn-del dnt-sp-clear-photo" style="<?php echo '' === $data['photo_url'] ? 'display:none;' : ''; ?>"><?php esc_html_e( 'ছবি সরান', 'devnahian-school-website' ); ?></button>
						</div>
					</div>
				</div>

				<div class="dnt-sp-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-sp-lang-col">
							<?php if ( $show_en ) : ?><span class="dnt-sp-pill dnt-sp-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-sp-field">
								<label><?php esc_html_e( 'পেজ / সেকশন শিরোনাম (বাংলা — ঐচ্ছিক)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_speech_heading_bn" value="<?php echo esc_attr( $data['heading_bn'] ); ?>">
							</div>
							<div class="dnt-sp-field">
								<label><?php esc_html_e( 'বক্তার নাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_speech_speaker_name_bn" value="<?php echo esc_attr( $data['speaker_name_bn'] ); ?>">
							</div>
							<div class="dnt-sp-field">
								<label><?php esc_html_e( 'পদবি / ডেজিগনেশন (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_speech_designation_bn" value="<?php echo esc_attr( $data['designation_bn'] ); ?>">
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_speech_heading_bn" value="<?php echo esc_attr( $data['heading_bn'] ); ?>">
						<input type="hidden" name="dnt_speech_speaker_name_bn" value="<?php echo esc_attr( $data['speaker_name_bn'] ); ?>">
						<input type="hidden" name="dnt_speech_designation_bn" value="<?php echo esc_attr( $data['designation_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-sp-lang-col">
							<?php if ( $show_bn ) : ?><span class="dnt-sp-pill dnt-sp-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
							<div class="dnt-sp-field">
								<label><?php esc_html_e( 'Page / Section Heading (English - Optional)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_speech_heading_en" value="<?php echo esc_attr( $data['heading_en'] ); ?>">
							</div>
							<div class="dnt-sp-field">
								<label><?php esc_html_e( 'Speaker Name (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_speech_speaker_name_en" value="<?php echo esc_attr( $data['speaker_name_en'] ); ?>">
							</div>
							<div class="dnt-sp-field">
								<label><?php esc_html_e( 'Designation (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_speech_designation_en" value="<?php echo esc_attr( $data['designation_en'] ); ?>">
							</div>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_speech_heading_en" value="<?php echo esc_attr( $data['heading_en'] ); ?>">
						<input type="hidden" name="dnt_speech_speaker_name_en" value="<?php echo esc_attr( $data['speaker_name_en'] ); ?>">
						<input type="hidden" name="dnt_speech_designation_en" value="<?php echo esc_attr( $data['designation_en'] ); ?>">
					<?php endif; ?>
				</div>
			</div>

			<!-- 2. HIGHLIGHTED QUOTE -->
			<div class="dnt-sp-box">
				<h4 class="dnt-sp-box-title"><?php esc_html_e( '২. বিশেষ উদ্ধৃতি / মূল বক্তব্য (Highlighted Quote)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-sp-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
					<?php if ( $show_bn ) : ?>
						<div class="dnt-sp-field">
							<label><?php esc_html_e( 'বিশেষ উদ্ধৃতি (বাংলা)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_speech_quote_bn" rows="3"><?php echo esc_textarea( $data['quote_bn'] ); ?></textarea>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_speech_quote_bn" value="<?php echo esc_attr( $data['quote_bn'] ); ?>">
					<?php endif; ?>

					<?php if ( $show_en ) : ?>
						<div class="dnt-sp-field">
							<label><?php esc_html_e( 'Highlighted Quote (English)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_speech_quote_en" rows="3"><?php echo esc_textarea( $data['quote_en'] ); ?></textarea>
						</div>
					<?php else : ?>
						<input type="hidden" name="dnt_speech_quote_en" value="<?php echo esc_attr( $data['quote_en'] ); ?>">
					<?php endif; ?>
				</div>
			</div>

			<!-- 3. SPEECH PARAGRAPHS REPEATER -->
			<div class="dnt-sp-box" style="margin-bottom:0;">
				<h4 class="dnt-sp-box-title"><?php esc_html_e( '৩. বাণীর অনুচ্ছেদসমূহ (Speech Paragraphs Repeater)', 'devnahian-school-website' ); ?></h4>
				<div id="dnt-sp-paragraphs-list">
					<?php foreach ( $data['paragraphs'] as $idx => $p ) : ?>
						<div class="dnt-sp-card dnt-sp-para-item">
							<div class="dnt-sp-grid-2 <?php echo $is_single ? 'is-single' : ''; ?>">
								<?php if ( $show_bn ) : ?>
									<div class="dnt-sp-field">
										<label><?php esc_html_e( 'অনুচ্ছেদ (বাংলা)', 'devnahian-school-website' ); ?></label>
										<textarea name="dnt_speech_paragraphs[<?php echo esc_attr( $idx ); ?>][bn]" rows="3"><?php echo esc_textarea( $p['bn'] ); ?></textarea>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_speech_paragraphs[<?php echo esc_attr( $idx ); ?>][bn]" value="<?php echo esc_attr( $p['bn'] ); ?>">
								<?php endif; ?>

								<?php if ( $show_en ) : ?>
									<div class="dnt-sp-field">
										<label><?php esc_html_e( 'Paragraph (English)', 'devnahian-school-website' ); ?></label>
										<textarea name="dnt_speech_paragraphs[<?php echo esc_attr( $idx ); ?>][en]" rows="3"><?php echo esc_textarea( $p['en'] ); ?></textarea>
									</div>
								<?php else : ?>
									<input type="hidden" name="dnt_speech_paragraphs[<?php echo esc_attr( $idx ); ?>][en]" value="<?php echo esc_attr( $p['en'] ); ?>">
								<?php endif; ?>
							</div>
							<div style="margin-top:8px;text-align:right;">
								<button type="button" class="button dnt-sp-btn-del dnt-sp-remove-para"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				<button type="button" class="button dnt-sp-btn-add" id="dnt-sp-add-para"><?php esc_html_e( '+ নতুন অনুচ্ছেদ যুক্ত করুন', 'devnahian-school-website' ); ?></button>
			</div>
		</div>

		<script>
		jQuery(function($) {
			var langMode = <?php echo wp_json_encode( $lang_mode ); ?>;
			var showBn = (langMode !== 'en_only');
			var showEn = (langMode !== 'bn_only');
			var paraIdx = $('#dnt-sp-paragraphs-list .dnt-sp-para-item').length;

			$(document).on('click', '.dnt-sp-upload-photo', function(e) {
				e.preventDefault();
				if (typeof wp === 'undefined' || !wp.media) return;
				var row = $(this).closest('.dnt-sp-photo-row');
				var input = row.find('#dnt-sp-photo-url');
				var thumb = row.find('.dnt-sp-photo-thumb');
				var clearBtn = row.find('.dnt-sp-clear-photo');
				var frame = wp.media({
					title: '<?php echo esc_js( __( 'বক্তার ছবি নির্বাচন করুন', 'devnahian-school-website' ) ); ?>',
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

			$(document).on('click', '.dnt-sp-clear-photo', function(e) {
				e.preventDefault();
				var row = $(this).closest('.dnt-sp-photo-row');
				row.find('#dnt-sp-photo-url').val('');
				row.find('.dnt-sp-photo-thumb').html('<span><?php echo esc_js( __( 'ছবি নেই', 'devnahian-school-website' ) ); ?></span>');
				$(this).hide();
			});

			$('#dnt-sp-add-para').on('click', function() {
				var i = paraIdx++;
				var cols = '<div class="dnt-sp-grid-2' + (!(showBn && showEn) ? ' is-single' : '') + '">';
				if (showBn) {
					cols += '<div class="dnt-sp-field"><label>অনুচ্ছেদ (বাংলা)</label><textarea name="dnt_speech_paragraphs[' + i + '][bn]" rows="3"></textarea></div>';
				} else {
					cols += '<input type="hidden" name="dnt_speech_paragraphs[' + i + '][bn]" value="">';
				}
				if (showEn) {
					cols += '<div class="dnt-sp-field"><label>Paragraph (English)</label><textarea name="dnt_speech_paragraphs[' + i + '][en]" rows="3"></textarea></div>';
				} else {
					cols += '<input type="hidden" name="dnt_speech_paragraphs[' + i + '][en]" value="">';
				}
				cols += '</div>';
				$('#dnt-sp-paragraphs-list').append('<div class="dnt-sp-card dnt-sp-para-item">' + cols + '<div style="margin-top:8px;text-align:right;"><button type="button" class="button dnt-sp-btn-del dnt-sp-remove-para">মুছুন</button></div></div>');
			});

			$(document).on('click', '.dnt-sp-remove-para', function() {
				$(this).closest('.dnt-sp-para-item').remove();
			});
		});
		</script>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_template_speech_metabox' ) ) {
	/**
	 * Save bilingual Template Speech meta box fields only when Template Speech is assigned.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_save_template_speech_metabox( $post_id ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
		if ( wp_is_post_revision( $post_id ) ) return;
		if ( ! isset( $_POST['devnahian_template_speech_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_template_speech_nonce'] ) ), 'devnahian_save_template_speech_meta_action' ) ) return;
		if ( ! current_user_can( 'edit_page', $post_id ) ) return;
		if ( ! devnahian_is_speech_template_assigned( $post_id ) ) return;

		$allowed_cats = array_keys( devnahian_get_speech_categories() );
		$raw_cat      = isset( $_POST['dnt_speech_category'] ) ? sanitize_key( wp_unslash( $_POST['dnt_speech_category'] ) ) : '';
		$category     = in_array( $raw_cat, $allowed_cats, true ) ? $raw_cat : '';

		update_post_meta( $post_id, '_dnt_speech_category', $category );
		update_post_meta( $post_id, '_dnt_speech_heading_bn', isset( $_POST['dnt_speech_heading_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_heading_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_speech_heading_en', isset( $_POST['dnt_speech_heading_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_heading_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_speech_speaker_name_bn', isset( $_POST['dnt_speech_speaker_name_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_speaker_name_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_speech_speaker_name_en', isset( $_POST['dnt_speech_speaker_name_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_speaker_name_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_speech_designation_bn', isset( $_POST['dnt_speech_designation_bn'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_designation_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_speech_designation_en', isset( $_POST['dnt_speech_designation_en'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_speech_designation_en'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_speech_photo_url', isset( $_POST['dnt_speech_photo_url'] ) ? esc_url_raw( wp_unslash( $_POST['dnt_speech_photo_url'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_speech_quote_bn', isset( $_POST['dnt_speech_quote_bn'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_speech_quote_bn'] ) ) : '' );
		update_post_meta( $post_id, '_dnt_speech_quote_en', isset( $_POST['dnt_speech_quote_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dnt_speech_quote_en'] ) ) : '' );

		$clean_paras = array();
		if ( isset( $_POST['dnt_speech_paragraphs'] ) && is_array( $_POST['dnt_speech_paragraphs'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['dnt_speech_paragraphs'] ) as $p ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $p ) ) continue;
				$p_bn = isset( $p['bn'] ) ? sanitize_textarea_field( (string) $p['bn'] ) : '';
				$p_en = isset( $p['en'] ) ? sanitize_textarea_field( (string) $p['en'] ) : '';
				if ( '' !== $p_bn || '' !== $p_en ) {
					$clean_paras[] = array(
						'bn' => $p_bn,
						'en' => $p_en,
					);
				}
			}
		}
		update_post_meta( $post_id, '_dnt_speech_paragraphs', $clean_paras );
	}
	add_action( 'save_post_page', 'devnahian_save_template_speech_metabox' );
}