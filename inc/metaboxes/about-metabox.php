<?php
/**
 * Bilingual Template About Metaboxes (Intro, Quote, Founders Repeater & Timeline Repeater).
 * File: inc/page-about-metaboxes.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_is_about_template_assigned' ) ) {
	function devnahian_is_about_template_assigned( $post_id ) {
		return devnahian_mb_is_template_assigned( $post_id, array( 'template-about.php', 'about.php' ), 'about' );
	}
}

if ( ! function_exists( 'devnahian_get_about_bilingual_val' ) ) {
	function devnahian_get_about_bilingual_val( $bn_val, $en_val ) {
		return devnahian_mb_pick_bilingual( $bn_val, $en_val );
	}
}

if ( ! function_exists( 'devnahian_get_about_fa_icons' ) ) {
	function devnahian_get_about_fa_icons() {
		return array(
			''                           => __( '-- আইকন নির্বাচন করুন (Select Icon) --', 'devnahian-school-website' ),
			'fa-solid fa-users'          => __( 'Collective Effort / সম্মিলিত প্রয়াস (Users)', 'devnahian-school-website' ),
			'fa-solid fa-layer-group'    => __( 'Core Goal / মূল লক্ষ্য (Layer Group)', 'devnahian-school-website' ),
			'fa-solid fa-award'          => __( 'Excellence & Achievement / সাফল্য ও শ্রেষ্ঠত্ব (Award)', 'devnahian-school-website' ),
			'fa-solid fa-graduation-cap' => __( 'Quality Education / মানসম্মত শিক্ষা (Graduation Cap)', 'devnahian-school-website' ),
			'fa-solid fa-lightbulb'      => __( 'Vision & Innovation / স্বপ্ন ও উদ্ভাবন (Lightbulb)', 'devnahian-school-website' ),
			'fa-solid fa-book-open'      => __( 'Moral & Academic Values / নৈতিক ও পাঠ্যজ্ঞান (Book Open)', 'devnahian-school-website' ),
			'fa-solid fa-handshake'      => __( 'Community Trust / আস্থা ও অঙ্গীকার (Handshake)', 'devnahian-school-website' ),
			'fa-solid fa-star'           => __( 'Milestone / মাইলফলক (Star)', 'devnahian-school-website' ),
		);
	}
}

if ( ! function_exists( 'devnahian_get_template_about_meta' ) ) {
	function devnahian_get_template_about_meta( $post_id ) {
		$post_id = absint( $post_id );
		$empty   = array(
			'intro_heading_bn'    => '',
			'intro_heading_en'    => '',
			'intro_p1_bn'         => '',
			'intro_p1_en'         => '',
			'quote_text_bn'       => '',
			'quote_text_en'       => '',
			'intro_p2_bn'         => '',
			'intro_p2_en'         => '',
			'founders'            => array(),
			'timeline_heading_bn' => '',
			'timeline_heading_en' => '',
			'timeline'            => array(),
			'closing_text_bn'     => '',
			'closing_text_en'     => '',
		);
		if ( ! $post_id ) {
			return $empty;
		}

		$allowed_icons = array_keys( devnahian_get_about_fa_icons() );
		$founders      = array();
		$raw_founders  = get_post_meta( $post_id, '_dnt_about_founders', true );
		if ( is_array( $raw_founders ) ) {
			foreach ( $raw_founders as $item ) {
				if ( ! is_array( $item ) ) {
					continue;
				}
				$icon     = isset( $item['icon'] ) ? sanitize_text_field( (string) $item['icon'] ) : '';
				$icon     = in_array( $icon, $allowed_icons, true ) ? $icon : '';
				$title_bn = sanitize_text_field( (string) ( $item['title_bn'] ?? '' ) );
				$title_en = sanitize_text_field( (string) ( $item['title_en'] ?? '' ) );
				$desc_bn  = sanitize_text_field( (string) ( $item['desc_bn'] ?? '' ) );
				$desc_en  = sanitize_text_field( (string) ( $item['desc_en'] ?? '' ) );
				if ( '' !== $icon || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$founders[] = compact( 'icon', 'title_bn', 'title_en', 'desc_bn', 'desc_en' );
				}
			}
		}

		$timeline     = array();
		$raw_timeline = get_post_meta( $post_id, '_dnt_about_timeline', true );
		if ( is_array( $raw_timeline ) ) {
			foreach ( $raw_timeline as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$year_bn  = sanitize_text_field( (string) ( $row['year_bn'] ?? '' ) );
				$year_en  = sanitize_text_field( (string) ( $row['year_en'] ?? '' ) );
				$title_bn = sanitize_text_field( (string) ( $row['title_bn'] ?? '' ) );
				$title_en = sanitize_text_field( (string) ( $row['title_en'] ?? '' ) );
				$desc_bn  = sanitize_textarea_field( (string) ( $row['desc_bn'] ?? '' ) );
				$desc_en  = sanitize_textarea_field( (string) ( $row['desc_en'] ?? '' ) );
				if ( '' !== $year_bn || '' !== $year_en || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$timeline[] = compact( 'year_bn', 'year_en', 'title_bn', 'title_en', 'desc_bn', 'desc_en' );
				}
			}
		}

		return array(
			'intro_heading_bn'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_about_intro_heading_bn', true ) ),
			'intro_heading_en'    => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_about_intro_heading_en', true ) ),
			'intro_p1_bn'         => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_about_intro_p1_bn', true ) ),
			'intro_p1_en'         => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_about_intro_p1_en', true ) ),
			'quote_text_bn'       => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_about_quote_text_bn', true ) ),
			'quote_text_en'       => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_about_quote_text_en', true ) ),
			'intro_p2_bn'         => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_about_intro_p2_bn', true ) ),
			'intro_p2_en'         => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_about_intro_p2_en', true ) ),
			'founders'            => $founders,
			'timeline_heading_bn' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_about_timeline_heading_bn', true ) ),
			'timeline_heading_en' => sanitize_text_field( (string) get_post_meta( $post_id, '_dnt_about_timeline_heading_en', true ) ),
			'timeline'            => $timeline,
			'closing_text_bn'     => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_about_closing_text_bn', true ) ),
			'closing_text_en'     => sanitize_textarea_field( (string) get_post_meta( $post_id, '_dnt_about_closing_text_en', true ) ),
		);
	}
}

add_action(
	'add_meta_boxes_page',
	static function () {
		if ( ! devnahian_is_about_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			return;
		}
		add_meta_box(
			'devnahian_template_about_metabox',
			__( 'প্রতিষ্ঠানের ইতিহাস সেটিংস — Template About (বাংলা / English)', 'devnahian-school-website' ),
			'devnahian_render_template_about_metabox',
			'page',
			'normal',
			'high'
		);
	}
);

add_action(
	'admin_enqueue_scripts',
	static function ( $hook_suffix ) {
		if ( in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) && devnahian_is_about_template_assigned( devnahian_mb_get_current_page_id() ) ) {
			devnahian_mb_enqueue_shared_assets( false, true );
		}
	}
);

function devnahian_render_template_about_metabox( $post ) {
	wp_nonce_field( 'devnahian_save_template_about_meta_action', 'devnahian_template_about_nonce' );
	$lang_mode = devnahian_mb_get_lang_mode();
	$show_bn   = ( 'en_only' !== $lang_mode );
	$show_en   = ( 'bn_only' !== $lang_mode );
	$grid_cls  = ( $show_bn && $show_en ) ? 'dnt-mb-grid-2' : 'dnt-mb-grid-2 is-single';
	$data      = devnahian_get_template_about_meta( $post->ID );
	$icons     = devnahian_get_about_fa_icons();
	?>
	<div class="dnt-mb-wrap">
		<div class="dnt-mb-note">
			<?php esc_html_e( 'নোট: ব্যানার শিরোনাম ও ব্রেডক্রাম্ব Appearance → School Settings → পেইজেস থেকে সেট করা থাকলে স্বয়ংক্রিয়ভাবে লোড হবে; খালি থাকলে ডিফল্ট পেইজ হেডার ব্যবহৃত হবে।', 'devnahian-school-website' ); ?>
		</div>

		<div class="dnt-mb-box">
			<h4 class="dnt-mb-box-title"><?php esc_html_e( '১. পরিচিতি, কোটেশন ও ঐতিহাসিক প্রেক্ষাপট (বাংলা / English)', 'devnahian-school-website' ); ?></h4>
			<div class="<?php echo esc_attr( $grid_cls ); ?>">
				<?php if ( $show_bn ) : ?>
					<div class="dnt-mb-lang-col">
						<?php if ( $show_en ) : ?><span class="dnt-mb-pill dnt-mb-pill-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_about_intro_heading_bn" value="<?php echo esc_attr( $data['intro_heading_bn'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'প্রথম অনুচ্ছেদ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_about_intro_p1_bn" rows="3"><?php echo esc_textarea( $data['intro_p1_bn'] ); ?></textarea></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'কোটেশন / মূলমন্ত্র (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_about_quote_text_bn" rows="2"><?php echo esc_textarea( $data['quote_text_bn'] ); ?></textarea></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'দ্বিতীয় অনুচ্ছেদ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_about_intro_p2_bn" rows="3"><?php echo esc_textarea( $data['intro_p2_bn'] ); ?></textarea></div>
					</div>
				<?php endif; ?>
				<?php if ( $show_en ) : ?>
					<div class="dnt-mb-lang-col">
						<?php if ( $show_bn ) : ?><span class="dnt-mb-pill dnt-mb-pill-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span><?php endif; ?>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_about_intro_heading_en" value="<?php echo esc_attr( $data['intro_heading_en'] ); ?>"></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'First Paragraph (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_about_intro_p1_en" rows="3"><?php echo esc_textarea( $data['intro_p1_en'] ); ?></textarea></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Quote / Motto (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_about_quote_text_en" rows="2"><?php echo esc_textarea( $data['quote_text_en'] ); ?></textarea></div>
						<div class="dnt-mb-field"><label><?php esc_html_e( 'Second Paragraph (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_about_intro_p2_en" rows="3"><?php echo esc_textarea( $data['intro_p2_en'] ); ?></textarea></div>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="dnt-mb-box">
			<h4 class="dnt-mb-box-title"><?php esc_html_e( '২. উদ্যোক্তা ও মূল বৈশিষ্ট্য কার্ড (Founders / Highlights Repeater)', 'devnahian-school-website' ); ?></h4>
			<div id="dnt-about-founders-list">
				<?php foreach ( $data['founders'] as $index => $founder ) : ?>
					<div class="dnt-mb-card">
						<div class="dnt-mb-card-top">
							<span class="dnt-mb-badge"><?php echo esc_html( sprintf( __( 'কার্ড #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
							<div class="dnt-mb-icon-picker">
								<span class="dnt-mb-icon-preview"><i class="<?php echo esc_attr( '' !== $founder['icon'] ? $founder['icon'] : 'fa-solid fa-users' ); ?>"></i></span>
								<div class="dnt-mb-field dnt-mb-flex-1">
									<select name="dnt_about_founders[<?php echo esc_attr( $index ); ?>][icon]" class="dnt-mb-icon-select" data-default-icon="fa-solid fa-users">
										<?php echo devnahian_mb_render_icon_options( $icons, $founder['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</select>
								</div>
							</div>
							<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
						</div>
						<div class="<?php echo esc_attr( $grid_cls ); ?>">
							<?php if ( $show_bn ) : ?>
								<div class="dnt-mb-lang-col">
									<div class="dnt-mb-field"><label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_about_founders[<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $founder['title_bn'] ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'সংক্ষিপ্ত বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_about_founders[<?php echo esc_attr( $index ); ?>][desc_bn]" value="<?php echo esc_attr( $founder['desc_bn'] ); ?>"></div>
								</div>
							<?php endif; ?>
							<?php if ( $show_en ) : ?>
								<div class="dnt-mb-lang-col">
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_about_founders[<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $founder['title_en'] ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Short Description (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_about_founders[<?php echo esc_attr( $index ); ?>][desc_en]" value="<?php echo esc_attr( $founder['desc_en'] ); ?>"></div>
								</div>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-about-founders-list" data-tpl="#dnt-about-founder-tpl"><?php esc_html_e( '+ নতুন কার্ড যুক্ত করুন', 'devnahian-school-website' ); ?></button>
		</div>

		<div class="dnt-mb-box">
			<h4 class="dnt-mb-box-title"><?php esc_html_e( '৩. সাফল্যের কালপঞ্জি (Timeline Repeater)', 'devnahian-school-website' ); ?></h4>
			<div class="<?php echo esc_attr( $grid_cls ); ?> dnt-mb-mb-md">
				<?php if ( $show_bn ) : ?>
					<div class="dnt-mb-field"><label><?php esc_html_e( 'কালপঞ্জি সেকশন শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_about_timeline_heading_bn" value="<?php echo esc_attr( $data['timeline_heading_bn'] ); ?>"></div>
				<?php endif; ?>
				<?php if ( $show_en ) : ?>
					<div class="dnt-mb-field"><label><?php esc_html_e( 'Timeline Section Heading (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_about_timeline_heading_en" value="<?php echo esc_attr( $data['timeline_heading_en'] ); ?>"></div>
				<?php endif; ?>
			</div>
			<div id="dnt-about-timeline-list">
				<?php foreach ( $data['timeline'] as $index => $row ) : ?>
					<div class="dnt-mb-card">
						<div class="dnt-mb-card-top">
							<span class="dnt-mb-badge"><?php echo esc_html( sprintf( __( 'ধাপ #%d', 'devnahian-school-website' ), $index + 1 ) ); ?></span>
							<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn"><?php esc_html_e( 'মুছুন', 'devnahian-school-website' ); ?></button>
						</div>
						<div class="<?php echo esc_attr( $grid_cls ); ?>">
							<?php if ( $show_bn ) : ?>
								<div class="dnt-mb-lang-col">
									<div class="dnt-mb-field"><label><?php esc_html_e( 'বছর / সময়কাল (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][year_bn]" value="<?php echo esc_attr( $row['year_bn'] ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $row['title_bn'] ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][desc_bn]" rows="3"><?php echo esc_textarea( $row['desc_bn'] ); ?></textarea></div>
								</div>
							<?php endif; ?>
							<?php if ( $show_en ) : ?>
								<div class="dnt-mb-lang-col">
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Year / Period (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][year_en]" value="<?php echo esc_attr( $row['year_en'] ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label><input type="text" name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $row['title_en'] ); ?>"></div>
									<div class="dnt-mb-field"><label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_about_timeline[<?php echo esc_attr( $index ); ?>][desc_en]" rows="3"><?php echo esc_textarea( $row['desc_en'] ); ?></textarea></div>
								</div>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button dnt-mb-btn-add dnt-mb-add-btn" data-list="#dnt-about-timeline-list" data-tpl="#dnt-about-timeline-tpl"><?php esc_html_e( '+ নতুন কালপঞ্জি ধাপ যুক্ত করুন', 'devnahian-school-website' ); ?></button>
		</div>

		<div class="dnt-mb-box">
			<h4 class="dnt-mb-box-title"><?php esc_html_e( '৪. সমাপনী বক্তব্য (Closing Statement)', 'devnahian-school-website' ); ?></h4>
			<div class="<?php echo esc_attr( $grid_cls ); ?>">
				<?php if ( $show_bn ) : ?>
					<div class="dnt-mb-field"><label><?php esc_html_e( 'সমাপনী অনুচ্ছেদ (বাংলা)', 'devnahian-school-website' ); ?></label><textarea name="dnt_about_closing_text_bn" rows="3"><?php echo esc_textarea( $data['closing_text_bn'] ); ?></textarea></div>
				<?php endif; ?>
				<?php if ( $show_en ) : ?>
					<div class="dnt-mb-field"><label><?php esc_html_e( 'Closing Paragraph (English)', 'devnahian-school-website' ); ?></label><textarea name="dnt_about_closing_text_en" rows="3"><?php echo esc_textarea( $data['closing_text_en'] ); ?></textarea></div>
				<?php endif; ?>
			</div>
		</div>

		<script type="text/template" id="dnt-about-founder-tpl">
			<div class="dnt-mb-card">
				<div class="dnt-mb-card-top">
					<span class="dnt-mb-badge">কার্ড #__NUM__</span>
					<div class="dnt-mb-icon-picker">
						<span class="dnt-mb-icon-preview"><i class="fa-solid fa-users"></i></span>
						<div class="dnt-mb-field dnt-mb-flex-1"><select name="dnt_about_founders[__INDEX__][icon]" class="dnt-mb-icon-select" data-default-icon="fa-solid fa-users"><?php echo devnahian_mb_render_icon_options( $icons ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></select></div>
					</div>
					<button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছুন</button>
				</div>
				<div class="<?php echo esc_attr( $grid_cls ); ?>">
					<?php if ( $show_bn ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>শিরোনাম (বাংলা)</label><input type="text" name="dnt_about_founders[__INDEX__][title_bn]"></div><div class="dnt-mb-field"><label>সংক্ষিপ্ত বিবরণ (বাংলা)</label><input type="text" name="dnt_about_founders[__INDEX__][desc_bn]"></div></div><?php endif; ?>
					<?php if ( $show_en ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>Title (English)</label><input type="text" name="dnt_about_founders[__INDEX__][title_en]"></div><div class="dnt-mb-field"><label>Short Description (English)</label><input type="text" name="dnt_about_founders[__INDEX__][desc_en]"></div></div><?php endif; ?>
				</div>
			</div>
		</script>

		<script type="text/template" id="dnt-about-timeline-tpl">
			<div class="dnt-mb-card">
				<div class="dnt-mb-card-top"><span class="dnt-mb-badge">ধাপ #__NUM__</span><button type="button" class="button dnt-mb-btn-del dnt-mb-remove-btn">মুছুন</button></div>
				<div class="<?php echo esc_attr( $grid_cls ); ?>">
					<?php if ( $show_bn ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>বছর / সময়কাল (বাংলা)</label><input type="text" name="dnt_about_timeline[__INDEX__][year_bn]"></div><div class="dnt-mb-field"><label>শিরোনাম (বাংলা)</label><input type="text" name="dnt_about_timeline[__INDEX__][title_bn]"></div><div class="dnt-mb-field"><label>বিবরণ (বাংলা)</label><textarea name="dnt_about_timeline[__INDEX__][desc_bn]" rows="3"></textarea></div></div><?php endif; ?>
					<?php if ( $show_en ) : ?><div class="dnt-mb-lang-col"><div class="dnt-mb-field"><label>Year / Period (English)</label><input type="text" name="dnt_about_timeline[__INDEX__][year_en]"></div><div class="dnt-mb-field"><label>Title (English)</label><input type="text" name="dnt_about_timeline[__INDEX__][title_en]"></div><div class="dnt-mb-field"><label>Description (English)</label><textarea name="dnt_about_timeline[__INDEX__][desc_en]" rows="3"></textarea></div></div><?php endif; ?>
				</div>
			</div>
		</script>
	</div>
	<?php
}

add_action(
	'save_post_page',
	static function ( $post_id ) {
		if ( ! devnahian_mb_can_save_page( $post_id, 'devnahian_template_about_nonce', 'devnahian_save_template_about_meta_action' ) ) {
			return;
		}
		if ( ! devnahian_is_about_template_assigned( $post_id ) ) {
			return;
		}

		$single_map = array(
			'_dnt_about_intro_heading_bn'    => array( 'dnt_about_intro_heading_bn', 'text' ),
			'_dnt_about_intro_heading_en'    => array( 'dnt_about_intro_heading_en', 'text' ),
			'_dnt_about_intro_p1_bn'         => array( 'dnt_about_intro_p1_bn', 'textarea' ),
			'_dnt_about_intro_p1_en'         => array( 'dnt_about_intro_p1_en', 'textarea' ),
			'_dnt_about_quote_text_bn'       => array( 'dnt_about_quote_text_bn', 'textarea' ),
			'_dnt_about_quote_text_en'       => array( 'dnt_about_quote_text_en', 'textarea' ),
			'_dnt_about_intro_p2_bn'         => array( 'dnt_about_intro_p2_bn', 'textarea' ),
			'_dnt_about_intro_p2_en'         => array( 'dnt_about_intro_p2_en', 'textarea' ),
			'_dnt_about_timeline_heading_bn' => array( 'dnt_about_timeline_heading_bn', 'text' ),
			'_dnt_about_timeline_heading_en' => array( 'dnt_about_timeline_heading_en', 'text' ),
			'_dnt_about_closing_text_bn'     => array( 'dnt_about_closing_text_bn', 'textarea' ),
			'_dnt_about_closing_text_en'     => array( 'dnt_about_closing_text_en', 'textarea' ),
		);
		foreach ( $single_map as $meta_key => $cfg ) {
			$raw = isset( $_POST[ $cfg[0] ] ) ? wp_unslash( $_POST[ $cfg[0] ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$val = ( 'textarea' === $cfg[1] ) ? sanitize_textarea_field( (string) $raw ) : sanitize_text_field( (string) $raw );
			update_post_meta( $post_id, $meta_key, $val );
		}

		$allowed_icons = array_keys( devnahian_get_about_fa_icons() );
		$clean_founders = array();
		if ( isset( $_POST['dnt_about_founders'] ) && is_array( $_POST['dnt_about_founders'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			foreach ( wp_unslash( $_POST['dnt_about_founders'] ) as $item ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $item ) ) {
					continue;
				}
				$icon     = sanitize_text_field( (string) ( $item['icon'] ?? '' ) );
				$icon     = in_array( $icon, $allowed_icons, true ) ? $icon : '';
				$title_bn = sanitize_text_field( (string) ( $item['title_bn'] ?? '' ) );
				$title_en = sanitize_text_field( (string) ( $item['title_en'] ?? '' ) );
				$desc_bn  = sanitize_text_field( (string) ( $item['desc_bn'] ?? '' ) );
				$desc_en  = sanitize_text_field( (string) ( $item['desc_en'] ?? '' ) );
				if ( '' !== $icon || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_founders[] = compact( 'icon', 'title_bn', 'title_en', 'desc_bn', 'desc_en' );
				}
			}
		}
		update_post_meta( $post_id, '_dnt_about_founders', $clean_founders );

		$clean_timeline = array();
		if ( isset( $_POST['dnt_about_timeline'] ) && is_array( $_POST['dnt_about_timeline'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			foreach ( wp_unslash( $_POST['dnt_about_timeline'] ) as $row ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				if ( ! is_array( $row ) ) {
					continue;
				}
				$year_bn  = sanitize_text_field( (string) ( $row['year_bn'] ?? '' ) );
				$year_en  = sanitize_text_field( (string) ( $row['year_en'] ?? '' ) );
				$title_bn = sanitize_text_field( (string) ( $row['title_bn'] ?? '' ) );
				$title_en = sanitize_text_field( (string) ( $row['title_en'] ?? '' ) );
				$desc_bn  = sanitize_textarea_field( (string) ( $row['desc_bn'] ?? '' ) );
				$desc_en  = sanitize_textarea_field( (string) ( $row['desc_en'] ?? '' ) );
				if ( '' !== $year_bn || '' !== $year_en || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_timeline[] = compact( 'year_bn', 'year_en', 'title_bn', 'title_en', 'desc_bn', 'desc_en' );
				}
			}
		}
		update_post_meta( $post_id, '_dnt_about_timeline', $clean_timeline );
	}
);