<?php
/**
 * Custom Bilingual Meta Boxes for Infrastructure Template
 * File: inc/page-infrastructure-metaboxes.php
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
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
	function devnahian_get_infra_bilingual_val( $bn,$en = '' ) {
		$bn = (string)$bn;
		$en = (string)$en;

		if ( function_exists( 'devnahian_t' ) ) {
			return devnahian_t( $bn,$en );
		}

		$is_en = function_exists( 'devnahian_get_current_lang' )
			? ( 'en' === devnahian_get_current_lang() )
			: ( 0 === strpos( strtolower( (string) determine_locale() ), 'en' ) );

		if ( $is_en && '' !==$en ) {
			return $en;
		}
		return '' !== $bn ? $bn :$en;
	}
}

if ( ! function_exists( 'devnahian_get_template_infrastructure_meta' ) ) {
	/**
	 * Retrieve saved infrastructure meta values for a page ID.
	 *
	 * @param int $post_id Page ID.
	 * @return array<string, mixed>
	 */
	function devnahian_get_template_infrastructure_meta( $post_id ) {$post_id = absint( $post_id );$saved   = $post_id ? get_post_meta( $post_id, '_devnahian_infrastructure_data', true ) : array();
		if ( ! is_array( $saved ) ) {$saved = array();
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

		return wp_parse_args( $saved,$defaults );
	}
}

if ( ! function_exists( 'devnahian_register_infrastructure_metabox' ) ) {
	/**
	 * Register Infrastructure metabox on Page edit screen when Infrastructure template is active.
	 *
	 * @param string  $post_type Current post type.
	 * @param WP_Post $post      Current post object.
	 */
	function devnahian_register_infrastructure_metabox( $post_type,$post ) {
		if ( 'page' !== $post_type \vert{}\vert{} !$post instanceof WP_Post ) {
			return;
		}

		$template = (string) get_page_template_slug( $post->ID );$allowed  = array( 'template-infrastructure.php', 'Templae Infrastructure.', 'Template Infrastructure' );

		if ( ! in_array( $template, $allowed, true ) && false === strpos( strtolower($template ), 'infrastructure' ) ) {
			return;
		}

		add_meta_box(
			'devnahian_infrastructure_metabox',
			__( 'ভৌত অবকাঠামো পেইজ সেটিংস (Infrastructure Content — BN & EN)', 'devnahian-school-website' ),
			'devnahian_render_infrastructure_metabox',
			'page',
			'normal',
			'high'
		);
	}
	add_action( 'add_meta_boxes', 'devnahian_register_infrastructure_metabox', 10, 2 );
}

if ( ! function_exists( 'devnahian_enqueue_infrastructure_metabox_assets' ) ) {
	/**
	 * Enqueue media uploader and inline repeater JS/CSS for Infrastructure metabox.
	 *
	 * @param string $hook Current admin hook.
	 */
	function devnahian_enqueue_infrastructure_metabox_assets( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}
		global $post;
		if ( ! $post instanceof WP_Post \vert{}\vert{} 'page' !==$post->post_type ) {
			return;
		}

		$template = (string) get_page_template_slug($post->ID );
		if ( false === strpos( strtolower( $template ), 'infrastructure' ) ) {
			return;
		}

		if ( function_exists( 'wp_enqueue_media' ) ) {
			wp_enqueue_media();
		}

		$css = '
			.dnt-infra-mb-wrap{padding:6px 2px;}
			.dnt-infra-mb-box{background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:16px;margin-bottom:16px;}
			.dnt-infra-mb-title{margin:0 0 14px;padding-bottom:8px;border-bottom:1px solid #e2e8f0;font-size:14px;font-weight:700;color:#006a4e;}
			.dnt-infra-mb-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
			.dnt-infra-mb-field{margin-bottom:12px;}
			.dnt-infra-mb-field:last-child{margin-bottom:0;}
			.dnt-infra-mb-field label{display:block;font-weight:600;font-size:12.5px;color:#334155;margin-bottom:5px;}
			.dnt-infra-mb-field input[type="text"],
			.dnt-infra-mb-field input[type="url"],
			.dnt-infra-mb-field select,
			.dnt-infra-mb-field textarea{width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:7px 10px;background:#ffffff;}
			.dnt-infra-mb-img-row{display:flex;align-items:center;gap:12px;flex-wrap:wrap;}
			.dnt-infra-mb-prev{width:130px;height:78px;border:1px dashed #cbd5e1;border-radius:6px;background:#ffffff;display:flex;align-items:center;justify-content:center;overflow:hidden;font-size:11px;color:#64748b;}
			.dnt-infra-mb-prev img{width:100%;height:100%;object-fit:cover;display:block;}
			.dnt-infra-rep-item{background:#ffffff;border:1px solid #cbd5e1;border-left:4px solid #006a4e;border-radius:8px;padding:14px;margin-bottom:12px;}
			.dnt-infra-rep-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;padding-bottom:8px;border-bottom:1px solid #f1f5f9;}
			.dnt-infra-rep-head strong{color:#0f172a;font-size:13px;}
			@media(max-width:782px){.dnt-infra-mb-grid{grid-template-columns:1fr;}}
		';
		wp_add_inline_style( 'wp-admin', $css );

		$js = "
			jQuery(document).ready(function($) {
				$(document).on('click', '.dnt-infra-upload-btn', function(e) {
					e.preventDefault();
					if (typeof wp === 'undefined' || !wp.media) return;
					var btn = $(this);
					var wrap = btn.closest('.dnt-infra-mb-img-row');
					var input = wrap.find('.dnt-infra-img-input');
					var prev = wrap.find('.dnt-infra-mb-prev');
					var rem = wrap.find('.dnt-infra-remove-btn');
					var frame = wp.media({ title: 'ছবি নির্বাচন করুন', button: { text: 'ব্যবহার করুন' }, library: { type: 'image' }, multiple: false });
					frame.on('select', function() {
						var att = frame.state().get('selection').first().toJSON();
						if (att && att.url) {
							input.val(att.url);
							prev.html('<img src=\"' + att.url + '\" alt=\"\">');
							rem.show();
						}
					});
					frame.open();
				});

				$(document).on('click', '.dnt-infra-remove-btn', function(e) {
					e.preventDefault();
					var wrap = $(this).closest('.dnt-infra-mb-img-row');
					wrap.find('.dnt-infra-img-input').val('');
					wrap.find('.dnt-infra-mb-prev').html('<span>কোনো ছবি নেই</span>');
					$(this).hide();
				});

				$('#dnt-add-infra-facility').on('click', function(e) {
					e.preventDefault();
					var list = $('#dnt-infra-facilities-list');
					var idx = list.find('.dnt-infra-rep-item').length;
					var tpl = $('#dnt-infra-facility-template').html().replace(/__INDEX__/g, idx);
					list.append(tpl);
				});

				$(document).on('click', '.dnt-remove-infra-facility', function(e) {
					e.preventDefault();
					$(this).closest('.dnt-infra-rep-item').remove();
				});
			});
		";
		wp_add_inline_script( 'jquery', $js );
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_infrastructure_metabox_assets' );
}

if ( ! function_exists( 'devnahian_render_infrastructure_metabox' ) ) {
	/**
	 * Render Infrastructure Metabox fields.
	 *
	 * @param WP_Post $post Current post object.
	 */
	function devnahian_render_infrastructure_metabox( $post ) {
		wp_nonce_field( 'devnahian_save_infrastructure_meta_action', 'devnahian_infrastructure_meta_nonce' );
		$meta       = devnahian_get_template_infrastructure_meta( $post->ID );
		$facilities = is_array( $meta['facilities'] ) ? $meta['facilities'] : array();

		$icon_options = array(
			'science'    => 'Science Lab (বিজ্ঞানাগার)',
			'ict'        => 'ICT / Computer Lab (আইসিটি ল্যাব)',
			'library'    => 'Central Library (লাইব্রেরি)',
			'playground' => 'Playground / Sports (খেলার মাঠ)',
			'auditorium' => 'Auditorium / Conference Hall (মিলনায়তন)',
			'mosque'     => 'Mosque & Security (মসজিদ ও নিরাপত্তা)',
			'building'   => 'Academic Building (একাডেমিক ভবন)',
			'transport'  => 'Transport / Bus (পরিবহন সুবিধা)',
		);
		?>
		<div class="dnt-infra-mb-wrap">

			<!-- ১. মূল শিরোনাম ও পরিচিতি -->
			<div class="dnt-infra-mb-box">
				<h4 class="dnt-infra-mb-title"><?php esc_html_e( '১. সেকশন শিরোনাম ও পরিচিতি (Section Heading & Intro)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-infra-mb-grid">
					<div>
						<div class="dnt-infra-mb-field">
							<label><?php esc_html_e( 'মূল শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_infra[main_heading_bn]" value="<?php echo esc_attr( $meta['main_heading_bn'] ); ?>" placeholder="ভৌত অবকাঠামো ও সুবিধাসমূহ">
						</div>
						<div class="dnt-infra-mb-field">
							<label><?php esc_html_e( 'পরিচিতি বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_infra[intro_text_bn]" rows="3"><?php echo esc_textarea( $meta['intro_text_bn'] ); ?></textarea>
						</div>
					</div>
					<div>
						<div class="dnt-infra-mb-field">
							<label><?php esc_html_e( 'Main Heading (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_infra[main_heading_en]" value="<?php echo esc_attr( $meta['main_heading_en'] ); ?>" placeholder="Physical Infrastructure & Facilities">
						</div>
						<div class="dnt-infra-mb-field">
							<label><?php esc_html_e( 'Intro Description (English)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_infra[intro_text_en]" rows="3"><?php echo esc_textarea( $meta['intro_text_en'] ); ?></textarea>
						</div>
					</div>
				</div>
			</div>

			<!-- ২. হাইলাইট একাডেমিক ভবন কার্ড -->
			<div class="dnt-infra-mb-box">
				<h4 class="dnt-infra-mb-title"><?php esc_html_e( '২. হাইলাইট একাডেমিক ভবন কার্ড (Full-Width Highlight Card)', 'devnahian-school-website' ); ?></h4>
				<div class="dnt-infra-mb-field">
					<label><?php esc_html_e( 'হাইলাইট কার্ডের ছবি (Highlight Image)', 'devnahian-school-website' ); ?></label>
					<div class="dnt-infra-mb-img-row">
						<div class="dnt-infra-mb-prev">
							<?php if ( ! empty( $meta['highlight_img'] ) ) : ?>
								<img src="<?php echo esc_url( $meta['highlight_img'] ); ?>" alt="">
							<?php else : ?>
								<span><?php esc_html_e( 'কোনো ছবি নেই', 'devnahian-school-website' ); ?></span>
							<?php endif; ?>
						</div>
						<div style="flex:1;min-width:220px;">
							<input type="url" class="dnt-infra-img-input" name="dnt_infra[highlight_img]" value="<?php echo esc_url( $meta['highlight_img'] ); ?>" readonly>
							<div style="margin-top:6px;display:flex;gap:8px;">
								<button type="button" class="button button-primary dnt-infra-upload-btn"><?php esc_html_e( 'ছবি নির্বাচন করুন', 'devnahian-school-website' ); ?></button>
								<button type="button" class="button dnt-infra-remove-btn" style="<?php echo empty( $meta['highlight_img'] ) ? 'display:none;' : ''; ?>"><?php esc_html_e( 'সরান', 'devnahian-school-website' ); ?></button>
							</div>
						</div>
					</div>
				</div>

				<div class="dnt-infra-mb-grid" style="margin-top:12px;">
					<div>
						<div class="dnt-infra-mb-field">
							<label><?php esc_html_e( 'কার্ড শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_infra[highlight_title_bn]" value="<?php echo esc_attr( $meta['highlight_title_bn'] ); ?>" placeholder="আধুনিক একাডেমিক ভবন">
						</div>
						<div class="dnt-infra-mb-field">
							<label><?php esc_html_e( 'সংক্ষিপ্ত বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_infra[highlight_desc_bn]" rows="2"><?php echo esc_textarea( $meta['highlight_desc_bn'] ); ?></textarea>
						</div>
						<div class="dnt-infra-mb-field">
							<label><?php esc_html_e( 'বৈশিষ্ট্যসমূহ — প্রতি লাইনে একটি করে লিখুন (বাংলা)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_infra[highlight_list_bn]" rows="4"><?php echo esc_textarea( $meta['highlight_list_bn'] ); ?></textarea>
						</div>
					</div>
					<div>
						<div class="dnt-infra-mb-field">
							<label><?php esc_html_e( 'Card Title (English)', 'devnahian-school-website' ); ?></label>
							<input type="text" name="dnt_infra[highlight_title_en]" value="<?php echo esc_attr( $meta['highlight_title_en'] ); ?>" placeholder="Modern Academic Building">
						</div>
						<div class="dnt-infra-mb-field">
							<label><?php esc_html_e( 'Short Description (English)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_infra[highlight_desc_en]" rows="2"><?php echo esc_textarea( $meta['highlight_desc_en'] ); ?></textarea>
						</div>
						<div class="dnt-infra-mb-field">
							<label><?php esc_html_e( 'Features List — One per line (English)', 'devnahian-school-website' ); ?></label>
							<textarea name="dnt_infra[highlight_list_en]" rows="4"><?php echo esc_textarea( $meta['highlight_list_en'] ); ?></textarea>
						</div>
					</div>
				</div>
			</div>

			<!-- ৩. সুবিধাসমূহের কার্ড গ্রিড (Repeater) -->
			<div class="dnt-infra-mb-box">
				<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
					<h4 class="dnt-infra-mb-title" style="margin:0;border:none;padding:0;"><?php esc_html_e( '৩. অবকাঠামো ও সুবিধাসমূহের কার্ড তালিকা (Facilities Grid Cards)', 'devnahian-school-website' ); ?></h4>
					<button type="button" id="dnt-add-infra-facility" class="button button-primary"><?php esc_html_e( '+ নতুন সুবিধা যোগ করুন', 'devnahian-school-website' ); ?></button>
				</div>

				<div id="dnt-infra-facilities-list">
					<?php
					if ( ! empty( $facilities ) ) :
						foreach ( $facilities as $index => $fac ) :
							$f_img      = $fac['image'] ?? '';
							$f_icon     = $fac['icon'] ?? 'science';
							$f_title_bn = $fac['title_bn'] ?? '';
							$f_title_en = $fac['title_en'] ?? '';
							$f_desc_bn  = $fac['desc_bn'] ?? '';
							$f_desc_en  = $fac['desc_en'] ?? '';
							?>
							<div class="dnt-infra-rep-item">
								<div class="dnt-infra-rep-head">
									<strong><?php echo esc_html( sprintf( __( 'সুবিধা কার্ড #%d', 'devnahian-school-website' ), (int) $index + 1 ) ); ?></strong>
									<button type="button" class="button button-link-delete dnt-remove-infra-facility"><?php esc_html_e( 'মুছে ফেলুন', 'devnahian-school-website' ); ?></button>
								</div>

								<div class="dnt-infra-mb-grid" style="margin-bottom:10px;">
									<div class="dnt-infra-mb-field">
										<label><?php esc_html_e( 'কার্ডের ছবি', 'devnahian-school-website' ); ?></label>
										<div class="dnt-infra-mb-img-row">
											<div class="dnt-infra-mb-prev">
												<?php if ( ! empty( $f_img ) ) : ?>
													<img src="<?php echo esc_url( $f_img ); ?>" alt="">
												<?php else : ?>
													<span><?php esc_html_e( 'কোনো ছবি নেই', 'devnahian-school-website' ); ?></span>
												<?php endif; ?>
											</div>
											<div style="flex:1;min-width:160px;">
												<input type="url" class="dnt-infra-img-input" name="dnt_infra[facilities][<?php echo esc_attr( $index ); ?>][image]" value="<?php echo esc_url( $f_img ); ?>" readonly>
												<div style="margin-top:6px;display:flex;gap:6px;">
													<button type="button" class="button dnt-infra-upload-btn"><?php esc_html_e( 'নির্বাচন', 'devnahian-school-website' ); ?></button>
													<button type="button" class="button dnt-infra-remove-btn" style="<?php echo empty( $f_img ) ? 'display:none;' : ''; ?>"><?php esc_html_e( 'সরান', 'devnahian-school-website' ); ?></button>
												</div>
											</div>
										</div>
									</div>

									<div class="dnt-infra-mb-field">
										<label><?php esc_html_e( 'আইকন নির্বাচন করুন (SVG Icon)', 'devnahian-school-website' ); ?></label>
										<select name="dnt_infra[facilities][<?php echo esc_attr( $index ); ?>][icon]">
											<?php foreach ( $icon_options as $k => $label ) : ?>
												<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $f_icon, $k ); ?>><?php echo esc_html( $label ); ?></option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>

								<div class="dnt-infra-mb-grid">
									<div>
										<div class="dnt-infra-mb-field">
											<label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_infra[facilities][<?php echo esc_attr( $index ); ?>][title_bn]" value="<?php echo esc_attr( $f_title_bn ); ?>">
										</div>
										<div class="dnt-infra-mb-field">
											<label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
											<textarea name="dnt_infra[facilities][<?php echo esc_attr( $index ); ?>][desc_bn]" rows="2"><?php echo esc_textarea( $f_desc_bn ); ?></textarea>
										</div>
									</div>
									<div>
										<div class="dnt-infra-mb-field">
											<label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" name="dnt_infra[facilities][<?php echo esc_attr( $index ); ?>][title_en]" value="<?php echo esc_attr( $f_title_en ); ?>">
										</div>
										<div class="dnt-infra-mb-field">
											<label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label>
											<textarea name="dnt_infra[facilities][<?php echo esc_attr( $index ); ?>][desc_en]" rows="2"><?php echo esc_textarea( $f_desc_en ); ?></textarea>
										</div>
									</div>
								</div>
							</div>
							<?php
						endforeach;
					endif;
					?>
				</div>
			</div>

			<!-- Hidden Repeater Blueprint -->
			<script type="text/template" id="dnt-infra-facility-template">
				<div class="dnt-infra-rep-item">
					<div class="dnt-infra-rep-head">
						<strong><?php esc_html_e( 'নতুন সুবিধা কার্ড', 'devnahian-school-website' ); ?></strong>
						<button type="button" class="button button-link-delete dnt-remove-infra-facility"><?php esc_html_e( 'মুছে ফেলুন', 'devnahian-school-website' ); ?></button>
					</div>
					<div class="dnt-infra-mb-grid" style="margin-bottom:10px;">
						<div class="dnt-infra-mb-field">
							<label><?php esc_html_e( 'কার্ডের ছবি', 'devnahian-school-website' ); ?></label>
							<div class="dnt-infra-mb-img-row">
								<div class="dnt-infra-mb-prev"><span><?php esc_html_e( 'কোনো ছবি নেই', 'devnahian-school-website' ); ?></span></div>
								<div style="flex:1;min-width:160px;">
									<input type="url" class="dnt-infra-img-input" name="dnt_infra[facilities][__INDEX__][image]" value="" readonly>
									<div style="margin-top:6px;display:flex;gap:6px;">
										<button type="button" class="button dnt-infra-upload-btn"><?php esc_html_e( 'নির্বাচন', 'devnahian-school-website' ); ?></button>
										<button type="button" class="button dnt-infra-remove-btn" style="display:none;"><?php esc_html_e( 'সরান', 'devnahian-school-website' ); ?></button>
									</div>
								</div>
							</div>
						</div>
						<div class="dnt-infra-mb-field">
							<label><?php esc_html_e( 'আইকন নির্বাচন করুন (SVG Icon)', 'devnahian-school-website' ); ?></label>
							<select name="dnt_infra[facilities][__INDEX__][icon]">
								<?php foreach ( $icon_options as $k => $label ) : ?>
									<option value="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<div class="dnt-infra-mb-grid">
						<div>
							<div class="dnt-infra-mb-field">
								<label><?php esc_html_e( 'শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_infra[facilities][__INDEX__][title_bn]" value="">
							</div>
							<div class="dnt-infra-mb-field">
								<label><?php esc_html_e( 'বিবরণ (বাংলা)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_infra[facilities][__INDEX__][desc_bn]" rows="2"></textarea>
							</div>
						</div>
						<div>
							<div class="dnt-infra-mb-field">
								<label><?php esc_html_e( 'Title (English)', 'devnahian-school-website' ); ?></label>
								<input type="text" name="dnt_infra[facilities][__INDEX__][title_en]" value="">
							</div>
							<div class="dnt-infra-mb-field">
								<label><?php esc_html_e( 'Description (English)', 'devnahian-school-website' ); ?></label>
								<textarea name="dnt_infra[facilities][__INDEX__][desc_en]" rows="2"></textarea>
							</div>
						</div>
					</div>
				</div>
			</script>

		</div>
		<?php
	}
}

if ( ! function_exists( 'devnahian_save_infrastructure_metabox' ) ) {
	/**
	 * Save Infrastructure Metabox data securely on save_post_page.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_save_infrastructure_metabox( $post_id ) {
		if ( ! isset( $_POST['devnahian_infrastructure_meta_nonce'] ) ) {
			return;
		}
		if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['devnahian_infrastructure_meta_nonce'] ) ), 'devnahian_save_infrastructure_meta_action' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}

		$raw = isset( $_POST['dnt_infra'] ) && is_array( $_POST['dnt_infra'] ) ? wp_unslash( $_POST['dnt_infra'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		$clean_facilities = array();
		if ( ! empty( $raw['facilities'] ) && is_array( $raw['facilities'] ) ) {
			foreach ( $raw['facilities'] as $fac ) {
				if ( ! is_array( $fac ) ) {
					continue;
				}
				$img      = isset( $fac['image'] ) ? esc_url_raw( (string) $fac['image'] ) : '';
				$icon     = isset( $fac['icon'] ) ? sanitize_key( (string) $fac['icon'] ) : 'science';
				$title_bn = isset( $fac['title_bn'] ) ? sanitize_text_field( (string) $fac['title_bn'] ) : '';
				$title_en = isset( $fac['title_en'] ) ? sanitize_text_field( (string) $fac['title_en'] ) : '';
				$desc_bn  = isset( $fac['desc_bn'] ) ? sanitize_textarea_field( (string) $fac['desc_bn'] ) : '';
				$desc_en  = isset( $fac['desc_en'] ) ? sanitize_textarea_field( (string) $fac['desc_en'] ) : '';

				if ( '' !== $img || '' !== $title_bn || '' !== $title_en || '' !== $desc_bn || '' !== $desc_en ) {
					$clean_facilities[] = array(
						'image'    => $img,
						'icon'     => $icon,
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'desc_bn'  => $desc_bn,
						'desc_en'  => $desc_en,
					);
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
			'facilities'         => $clean_facilities,
		);

		update_post_meta( $post_id, '_devnahian_infrastructure_data', $clean_data );
	}
	add_action( 'save_post_page', 'devnahian_save_infrastructure_metabox' );
}