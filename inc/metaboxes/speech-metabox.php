<?php
/**
 * Bilingual Template Speech Metaboxes (Category, Photo, Name, Designation, Quote & Paragraphs).
 * File: inc/page-speech-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_is_speech_template_assigned' ) ) {
	function devnahian_is_speech_template_assigned( $post_id ) {
		return devnahian_mb_is_template_assigned( $post_id, array( 'template-speech.php', 'speech.php' ), 'speech' );
	}
}

if ( ! function_exists( 'devnahian_get_speech_bilingual_val' ) ) {
	function devnahian_get_speech_bilingual_val( $bn_val, $en_val ) {
		return devnahian_mb_pick_bilingual( $bn_val, $en_val );
	}
}

if ( ! function_exists( 'devnahian_get_speech_categories' ) ) {
	function devnahian_get_speech_categories() {
		return array(
			''                         => array( 'bn' => '— ক্যাটাগরি নির্বাচন করুন —', 'en' => '— Select Speech Category —' ),
			'chairman'                 => array( 'bn' => 'চেয়ারম্যানের বাণী', 'en' => 'Chairman’s Message' ),
			'principal'                => array( 'bn' => 'অধ্যক্ষের বাণী', 'en' => 'Principal’s Message' ),
			'managing_director'        => array( 'bn' => 'ম্যানেজিং ডিরেক্টরের বাণী', 'en' => 'Managing Director’s Message' ),
			'governing_body_president' => array( 'bn' => 'পরিচালনা পরিষদের সভাপতির বাণী', 'en' => 'Governing Body President’s Message' ),
			'vice_principal'           => array( 'bn' => 'উপাধ্যক্ষের বাণী', 'en' => 'Vice Principal’s Message' ),
			'other'                    => array( 'bn' => 'অন্যান্য বাণী', 'en' => 'Other Message' ),
		);
	}
}

if ( ! function_exists( 'devnahian_get_template_speech_meta' ) ) {
	function devnahian_get_template_speech_meta( $post_id ) {
		$post_id = absint( $post_id );
		$empty   = array(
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
		$paragraphs   = array();
		$raw_paras    = get_post_meta( $post_id, '_dnt_speech_paragraphs', true );
		if ( is_array( $raw_paras ) ) {
			foreach ( $raw_paras as $p ) {
				if ( ! is_array( $p ) ) {
					continue;
				}
				$p_bn = sanitize_textarea_field( (string) ( $p['bn'] ?? '' ) );
				$p_en = sanitize_textarea_field( (string) ( $p['en'] ?? '' ) );
				if ( '' !== $p_bn || '' !== $p_en ) {
					$paragraphs[] = array( 'bn' => $p_bn, 'en' => $p_en );
				}
			}
		}

		return array(
			'category'        => in_array( $raw_cat, $allowed_cats, true ) ? $raw_cat : '',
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

add_action(
	'add_meta_boxes_page',
	static function () {
		if ( devnahian_is_speech_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			add_meta_box(
				'devnahian_template_speech_metabox',
				__( 'বাণী সেটিংস — Template Speech (বাংলা / English)', 'devnahian-school-website' ),
				'devnahian_render_template_speech_metabox',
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
		if ( in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) && devnahian_is_speech_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			devnahian_mb_enqueue_shared_assets( true, false );
		}
	}
);

function devnahian_render_template_speech_metabox( $post ) {
	wp_nonce_field( 'devnahian_save_template_speech_meta_action', 'devnahian_template_speech_nonce' );
	$lang_mode  = devnahian_mb_get_lang_mode();
	$show_bn    = ( 'en_only' !== $lang_mode );
	$show_en    = ( 'bn_only' !== $lang_mode );
	$grid_cls   = ( $show_bn && $show_en ) ? 'dnt-mb-grid-2' : 'dnt-mb-grid-2 is-single';
	$data       = devnahian_get_template_speech_meta( $post->ID );
	$categories = devnahian_get_speech_categories();
	?>
	<div class="dnt-mb-wrap">
		<div class="dnt-mb-box">
			<h4 class="dnt-mb-box-title"><?php esc_html_e( '১. ক্যাটাগরি, ছবি ও বক্তার পরিচিতি (Category, Photo & Speaker)', 'devnahian-school-website' ); ?></h4>
			<div class="dnt-mb-field dnt-mb-mb-md">
				<label for="dnt_speech_category"><?php esc_html_e( 'বাণীর ক্যাটাগরি নির্বাচন করুন', 'devnahian-school-website' ); ?></label>
				<select id="dnt_speech_category" name="dnt_speech_category">
					<?php foreach ( $categories as $cat_key => $cat_labels ) : ?>
						<option value="<?php echo esc_attr( $cat_key ); ?>" <?php selected( $data['category'], $cat_key ); ?>><?php echo esc_html( $cat_labels['bn'] . ' / ' . $cat_labels['en'] ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="dnt-mb-img-row dnt-mb-mb-md">
				<div class="dnt-mb-prev is-round">
					<?php if ( '' !== $data['photo_url'] ) : ?><img src="<?php echo esc_url( $data['photo_url'] ); ?>" alt=""><?php else : ?><span><?php esc_html_e( 'ছবি নেই', 'devnahian-school-website' ); ?></span><?php endif; ?>
				</div>
				<div class="dnt-mb-flex-1">
					<div class="dnt-mb-field"><label><?php esc_html_e( 'বক্তার ছবি (Speaker Photo)', 'devnahian-school-website' ); ?></label><input type="url" class="dnt-mb-img-input" name="dnt_speech_photo_url" value="<?php echo esc_url( $data['photo_url'] ); ?>"></div>
					<div class="dnt-mb-flex-row dnt-mb-mt-sm">
						<button type="button" class="button dnt-mb-btn-add dnt-mb-upload-btn"><?php esc_html_e( 'ছবি নির্বাচন / আপলোড', 'devnahian-school-website' ); ?></button>
						<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn <?php echo '' === $data['photo_url'] ? 'dnt-mb-hidden' : ''; ?>" data-remove-target=".dnt-mb-img-row"><?php esc_html_e( 'ছবি সরান', 'devnahian-school-website' ); ?></button>
					</div>
				</div>
			</div>

			<div class="<?php echo esc_attr( $grid_cls ); ?>">
				<?php if ( $show_bn ) : ?>
					<div class="dnt-mb-lang-col">
						<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'পেজ / সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_speech_heading_bn" value="<?php echo esc_attr( $data['heading_bn'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'বক্তার নাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_speech_speaker_name_bn" value="<?php echo esc_attr( $data['speaker_name_bn'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'পদবি / ডেজিগনেশন (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_speech_designation_bn" value="<?php echo esc_attr( $data['designation_bn'] ); ?>"></div>
					</div>
				<?php endif; ?>
				<?php if ( $show_en ) : ?>
					<div class="dnt-mb-lang-col">
						<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Page / Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_speech_heading_en" value="<?php echo esc_attr( $data['heading_en'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Speaker Name (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_speech_speaker_name_en" value="<?php echo esc_attr( $data['speaker_name_en'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Designation (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_speech_designation_en" value="<?php echo esc_attr( $data['designation_en'] ); ?>"></div>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="dnt-mb-box">
			<h4 class="dnt-mb-box-title"><?php esc_html_e( '২. বিশেষ উদ্ধৃতি / মূল বক্তব্য (Highlighted Quote)', 'devnahian-school-website' ); ?></h4>
			<div class="<?php echo esc_attr( $grid_cls ); ?>">
				<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'বিশেষ উদ্ধৃতি (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_speech_quote_bn" rows="3"><?php echo esc_textarea( $data['quote_bn'] ); ?></textarea></div><?php endif; ?>
				<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Highlighted Quote (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_speech_quote_en" rows="3"><?php echo esc_textarea( $data['quote_en'] ); ?></textarea></div><?php endif; ?>
			</div>
		</div>

		<div class="dnt-mb-box">
			<h4 class="dnt-mb-box-title"><?php esc_html_e( '৩. বাণীর অনুচ্ছেদসমূহ (Speech Paragraphs Repeater)', 'devnahian-school-website' ); ?></h4>
			<div id="dnt-sp-paragraphs-list">
				<?php foreach ( $data['paragraphs'] as $idx => $p ) : ?>
					<div class="dnt-mb-card">
						<div class="<?php echo esc_attr( $grid_cls ); ?>">
							<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'অনুচ্ছেদ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_speech_paragraphs[<?php echo esc_attr( $idx ); ?>][bn]" rows="3"><?php echo esc_textarea( $p['bn'] ); ?></textarea></div><?php endif; ?>
							<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label><?php esc_html_e( 'Paragraph (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_speech_paragraphs[<?php echo esc_attr( $idx ); ?>][en]" rows="3"><?php echo esc_textarea( $p['en'] ); ?></textarea></div><?php endif; ?>
						</div>
						<div class="dnt-mb-right"><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button></div>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-sp-paragraphs-list" data-tpl="#dnt-sp-para-tpl"><?php esc_html_e( '+ নতুন অনুচ্ছেদ যুক্ত করুন', 'devnahian-school-website' ); ?></button>
		</div>

		<script type="text/template" id="dnt-sp-para-tpl">
			<div class="dnt-mb-card">
				<div class="<?php echo esc_attr( $grid_cls ); ?>">
					<?php if ( $show_bn ) : ?><div class="dnt-mb-field"><label>অনুচ্ছেদ (বাংলা)</label><textarea name="dnt_speech_paragraphs[__INDEX__][bn]" rows="3"></textarea></div><?php endif; ?>
					<?php if ( $show_en ) : ?><div class="dnt-mb-field"><label>Paragraph (English)</label><textarea name="dnt_speech_paragraphs[__INDEX__][en]" rows="3"></textarea></div><?php endif; ?>
				</div>
				<div class="dnt-mb-right"><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছুন</button></div>
			</div>
		</script>
	</div>
	<?php
}

add_action(
	'save_post_page',
	static function ( $post_id ) {
		if ( ! devnahian_mb_can_save_page( $post_id, 'devnahian_template_speech_nonce', 'devnahian_save_template_speech_meta_action' ) ) {
			return;
		}
		if ( ! devnahian_is_speech_template_assigned( $post_id ) ) {
			return;
		}

		$allowed_cats = array_keys( devnahian_get_speech_categories() );
		$raw_cat      = isset( $_POST['dnt_speech_category'] ) ? sanitize_key( wp_unslash( $_POST['dnt_speech_category'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		update_post_meta( $post_id, '_dnt_speech_category', in_array( $raw_cat, $allowed_cats, true ) ? $raw_cat : '' );

		$map = array(
			'_dnt_speech_heading_bn'      => array( 'dnt_speech_heading_bn', 'text' ),
			'_dnt_speech_heading_en'      => array( 'dnt_speech_heading_en', 'text' ),
			'_dnt_speech_speaker_name_bn' => array( 'dnt_speech_speaker_name_bn', 'text' ),
			'_dnt_speech_speaker_name_en' => array( 'dnt_speech_speaker_name_en', 'text' ),
			'_dnt_speech_designation_bn'  => array( 'dnt_speech_designation_bn', 'text' ),
			'_dnt_speech_designation_en'  => array( 'dnt_speech_designation_en', 'text' ),
			'_dnt_speech_photo_url'       => array( 'dnt_speech_photo_url', 'url' ),
			'_dnt_speech_quote_bn'        => array( 'dnt_speech_quote_bn', 'textarea' ),
			'_dnt_speech_quote_en'        => array( 'dnt_speech_quote_en', 'textarea' ),
		);
		foreach ( $map as $meta_key => $cfg ) {
			$raw = isset( $_POST[ $cfg[0] ] ) ? wp_unslash( $_POST[ $cfg[0] ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
			if ( 'url' === $cfg[1] ) {
				$val = esc_url_raw( (string) $raw );
			} elseif ( 'textarea' === $cfg[1] ) {
				$val = sanitize_textarea_field( (string) $raw );
			} else {
				$val = sanitize_text_field( (string) $raw );
			}
			update_post_meta( $post_id, $meta_key, $val );
		}

		$clean_paras = array();
		if ( isset( $_POST['dnt_speech_paragraphs'] ) && is_array( $_POST['dnt_speech_paragraphs'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			foreach ( wp_unslash( $_POST['dnt_speech_paragraphs'] ) as $p ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $p ) ) {
					continue;
				}
				$p_bn = sanitize_textarea_field( (string) ( $p['bn'] ?? '' ) );
				$p_en = sanitize_textarea_field( (string) ( $p['en'] ?? '' ) );
				if ( '' !== $p_bn || '' !== $p_en ) {
					$clean_paras[] = array( 'bn' => $p_bn, 'en' => $p_en );
				}
			}
		}
		update_post_meta( $post_id, '_dnt_speech_paragraphs', $clean_paras );
	}
);