<?php
/**
 * Theme Appearance -> School Settings Page
 * File: inc/school-settings.php
 *
 * @package Devnahian_School_Website
 * @Text Domain: devnahian-school-website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'devnahian_get_theme_school_settings' ) ) {
	/**
	 * Retrieve saved school website settings merged with defaults.
	 *
	 * @return array
	 */
	function devnahian_get_theme_school_settings() {
		$theme_uri = function_exists( 'get_template_directory_uri' ) ? get_template_directory_uri() : '';

		$defaults = array(
			'school_name'     => 'Green Gems International School & College',
			'school_tagline'  => 'Quality Education For Better Future',
			'about_text'      => 'সিলেট অঞ্চলের শিক্ষা বিস্তারে অগ্রণী ভূমিকা পালন করে আসছে আমাদের এই প্রতিষ্ঠান। আমাদের উদ্দেশ্য কেবল ভালো ফলাফল নিশ্চিত করা নয়, বরং প্রতিটি শিক্ষার্থীকে নৈতিক মূল্যবোধসম্পন্ন ও প্রকৃত দেশপ্রেমিক নাগরিক হিসেবে গড়ে তোলা।',
			'phone'           => '+8801755 592295',
			'hotline'         => '০১৭৫৫-৫৯২২৯৫ (হটলাইন)',
			'email'           => 'ggisc.syl@gmail.com',
			'secondary_email' => 'principal@ggisc.edu.bd',
			'address'         => "বঙ্গবীর রোড, দক্ষিণ সুরমা,\nসিলেট, বাংলাদেশ।",
			'logo_url'        => $theme_uri ? $theme_uri . '/assets/img/logo.png' : '',
			'breadcrumb_bg'   => $theme_uri ? $theme_uri . '/assets/img/breadcrumb.jpg' : '',
			'facebook_url'    => '#',
			'youtube_url'     => '#',
			'twitter_url'     => '#',
			'copyright_text'  => 'Green Gems International School & College. সর্বস্বত্ব সংরক্ষিত।',
		);

		$saved = get_option( 'devnahian_theme_school_settings', array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}

		return wp_parse_args( $saved, $defaults );
	}
}

if ( ! function_exists( 'devnahian_register_appearance_school_settings_menu' ) ) {
	/**
	 * Register "School Settings" submenu under Appearance.
	 */
	function devnahian_register_appearance_school_settings_menu() {
		add_theme_page(
			__( 'School Settings', 'devnahian-school-website' ),
			__( 'School Settings', 'devnahian-school-website' ),
			'manage_options',
			'devnahian-school-settings',
			'devnahian_render_appearance_school_settings_page'
		);
	}
	add_action( 'admin_menu', 'devnahian_register_appearance_school_settings_menu' );
}

if ( ! function_exists( 'devnahian_enqueue_school_settings_media' ) ) {
	/**
	 * Enqueue WordPress Media Uploader on the Appearance -> School Settings screen.
	 *
	 * @param string $hook_suffix Current admin page hook suffix.
	 */
	function devnahian_enqueue_school_settings_media( $hook_suffix ) {
		if ( 'appearance_page_devnahian-school-settings' !== $hook_suffix ) {
			return;
		}

		if ( function_exists( 'wp_enqueue_media' ) ) {
			wp_enqueue_media();
		}
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_school_settings_media' );
}

if ( ! function_exists( 'devnahian_render_appearance_school_settings_page' ) ) {
	/**
	 * Render the Appearance -> School Settings admin page.
	 */
	function devnahian_render_appearance_school_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'devnahian-school-website' ) );
		}

		$updated = false;
		$error   = '';

		$req_method = isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '';
		if ( 'POST' === $req_method && isset( $_POST['devnahian_save_theme_school_settings'] ) ) {
			$nonce = isset( $_POST['devnahian_theme_school_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['devnahian_theme_school_nonce'] ) ) : '';
			if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'devnahian_theme_school_settings_action' ) ) {
				wp_die( esc_html__( 'Security check failed.', 'devnahian-school-website' ) );
			}

			$school_name = isset( $_POST['school_name'] ) ? sanitize_text_field( wp_unslash( $_POST['school_name'] ) ) : '';
			if ( '' === $school_name ) {
				$error = __( 'প্রতিষ্ঠানের নাম খালি রাখা যাবে না।', 'devnahian-school-website' );
			} else {
				$new_settings = array(
					'school_name'     => $school_name,
					'school_tagline'  => isset( $_POST['school_tagline'] ) ? sanitize_text_field( wp_unslash( $_POST['school_tagline'] ) ) : '',
					'about_text'      => isset( $_POST['about_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['about_text'] ) ) : '',
					'phone'           => isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '',
					'hotline'         => isset( $_POST['hotline'] ) ? sanitize_text_field( wp_unslash( $_POST['hotline'] ) ) : '',
					'email'           => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
					'secondary_email' => isset( $_POST['secondary_email'] ) ? sanitize_email( wp_unslash( $_POST['secondary_email'] ) ) : '',
					'address'         => isset( $_POST['address'] ) ? sanitize_textarea_field( wp_unslash( $_POST['address'] ) ) : '',
					'logo_url'        => isset( $_POST['logo_url'] ) ? esc_url_raw( wp_unslash( $_POST['logo_url'] ) ) : '',
					'breadcrumb_bg'   => isset( $_POST['breadcrumb_bg'] ) ? esc_url_raw( wp_unslash( $_POST['breadcrumb_bg'] ) ) : '',
					'facebook_url'    => isset( $_POST['facebook_url'] ) ? esc_url_raw( wp_unslash( $_POST['facebook_url'] ) ) : '',
					'youtube_url'     => isset( $_POST['youtube_url'] ) ? esc_url_raw( wp_unslash( $_POST['youtube_url'] ) ) : '',
					'twitter_url'     => isset( $_POST['twitter_url'] ) ? esc_url_raw( wp_unslash( $_POST['twitter_url'] ) ) : '',
					'copyright_text'  => isset( $_POST['copyright_text'] ) ? sanitize_text_field( wp_unslash( $_POST['copyright_text'] ) ) : '',
				);

				update_option( 'devnahian_theme_school_settings', $new_settings );
				$updated = true;
			}
		}

		$settings = devnahian_get_theme_school_settings();
		?>
		<div class="wrap dnt-ss-wrap">
			<h1><?php esc_html_e( 'School Settings', 'devnahian-school-website' ); ?></h1>

			<?php if ( '' !== $error ) : ?>
				<div class="notice notice-error is-dismissible">
					<p><?php echo esc_html( $error ); ?></p>
				</div>
			<?php elseif ( $updated ) : ?>
				<div class="notice notice-success is-dismissible">
					<p><?php esc_html_e( 'স্কুল সেটিংস সফলভাবে সংরক্ষণ করা হয়েছে।', 'devnahian-school-website' ); ?></p>
				</div>
			<?php endif; ?>

			<div class="dnt-ss-shell">
				<h2 class="nav-tab-wrapper dnt-nav-tabs">
					<a href="#general" class="nav-tab nav-tab-active" data-tab="general"><?php esc_html_e( 'মৌলিক তথ্য', 'devnahian-school-website' ); ?></a>
					<a href="#contact" class="nav-tab" data-tab="contact"><?php esc_html_e( 'যোগাযোগ ও ঠিকানা', 'devnahian-school-website' ); ?></a>
					<a href="#media" class="nav-tab" data-tab="media"><?php esc_html_e( 'লোগো ও ব্যানার', 'devnahian-school-website' ); ?></a>
					<a href="#social" class="nav-tab" data-tab="social"><?php esc_html_e( 'সোশ্যাল ও ফুটার', 'devnahian-school-website' ); ?></a>
				</h2>

				<form method="post" action="">
					<?php wp_nonce_field( 'devnahian_theme_school_settings_action', 'devnahian_theme_school_nonce' ); ?>

					<div class="dnt-tab-section" data-section="general">
						<table class="form-table" role="presentation">
							<tbody>
								<tr>
									<th scope="row"><label for="dnt_school_name"><?php esc_html_e( 'প্রতিষ্ঠানের নাম', 'devnahian-school-website' ); ?></label></th>
									<td><input type="text" id="dnt_school_name" name="school_name" class="regular-text" value="<?php echo esc_attr( $settings['school_name'] ); ?>" required></td>
								</tr>
								<tr>
									<th scope="row"><label for="dnt_school_tagline"><?php esc_html_e( 'ট্যাগলাইন / স্লোগান', 'devnahian-school-website' ); ?></label></th>
									<td><input type="text" id="dnt_school_tagline" name="school_tagline" class="regular-text" value="<?php echo esc_attr( $settings['school_tagline'] ); ?>"></td>
								</tr>
								<tr>
									<th scope="row"><label for="dnt_about_text"><?php esc_html_e( 'আমাদের সম্পর্কে (ফুটার)', 'devnahian-school-website' ); ?></label></th>
									<td><textarea id="dnt_about_text" name="about_text" rows="4" class="large-text"><?php echo esc_textarea( $settings['about_text'] ); ?></textarea></td>
								</tr>
							</tbody>
						</table>
					</div>

					<div class="dnt-tab-section" data-section="contact" style="display:none;">
						<table class="form-table" role="presentation">
							<tbody>
								<tr>
									<th scope="row"><label for="dnt_phone"><?php esc_html_e( 'ফোন নম্বর (টপবার)', 'devnahian-school-website' ); ?></label></th>
									<td><input type="text" id="dnt_phone" name="phone" class="regular-text" value="<?php echo esc_attr( $settings['phone'] ); ?>"></td>
								</tr>
								<tr>
									<th scope="row"><label for="dnt_hotline"><?php esc_html_e( 'হটলাইন (ফুটার)', 'devnahian-school-website' ); ?></label></th>
									<td><input type="text" id="dnt_hotline" name="hotline" class="regular-text" value="<?php echo esc_attr( $settings['hotline'] ); ?>"></td>
								</tr>
								<tr>
									<th scope="row"><label for="dnt_email"><?php esc_html_e( 'প্রাথমিক ইমেইল', 'devnahian-school-website' ); ?></label></th>
									<td><input type="email" id="dnt_email" name="email" class="regular-text" value="<?php echo esc_attr( $settings['email'] ); ?>"></td>
								</tr>
								<tr>
									<th scope="row"><label for="dnt_secondary_email"><?php esc_html_e( 'অতিরিক্ত ইমেইল', 'devnahian-school-website' ); ?></label></th>
									<td><input type="email" id="dnt_secondary_email" name="secondary_email" class="regular-text" value="<?php echo esc_attr( $settings['secondary_email'] ); ?>"></td>
								</tr>
								<tr>
									<th scope="row"><label for="dnt_address"><?php esc_html_e( 'ঠিকানা', 'devnahian-school-website' ); ?></label></th>
									<td><textarea id="dnt_address" name="address" rows="3" class="regular-text"><?php echo esc_textarea( $settings['address'] ); ?></textarea></td>
								</tr>
							</tbody>
						</table>
					</div>

					<div class="dnt-tab-section" data-section="media" style="display:none;">
						<table class="form-table" role="presentation">
							<tbody>
								<tr>
									<th scope="row"><label for="dnt_logo_url"><?php esc_html_e( 'স্কুল লোগো URL', 'devnahian-school-website' ); ?></label></th>
									<td>
										<input type="url" id="dnt_logo_url" name="logo_url" class="regular-text dnt-media-input" value="<?php echo esc_url( $settings['logo_url'] ); ?>">
										<button type="button" class="button dnt-media-btn" data-target="#dnt_logo_url"><?php esc_html_e( 'ছবি নির্বাচন করুন', 'devnahian-school-website' ); ?></button>
										<div class="dnt-media-preview">
											<?php if ( ! empty( $settings['logo_url'] ) ) : ?>
												<img src="<?php echo esc_url( $settings['logo_url'] ); ?>" alt="">
											<?php endif; ?>
										</div>
									</td>
								</tr>
								<tr>
									<th scope="row"><label for="dnt_breadcrumb_bg"><?php esc_html_e( 'ব্রেডক্রাম্ব ব্যানার ছবি URL', 'devnahian-school-website' ); ?></label></th>
									<td>
										<input type="url" id="dnt_breadcrumb_bg" name="breadcrumb_bg" class="regular-text dnt-media-input" value="<?php echo esc_url( $settings['breadcrumb_bg'] ); ?>">
										<button type="button" class="button dnt-media-btn" data-target="#dnt_breadcrumb_bg"><?php esc_html_e( 'ছবি নির্বাচন করুন', 'devnahian-school-website' ); ?></button>
										<div class="dnt-media-preview">
											<?php if ( ! empty( $settings['breadcrumb_bg'] ) ) : ?>
												<img src="<?php echo esc_url( $settings['breadcrumb_bg'] ); ?>" alt="">
											<?php endif; ?>
										</div>
									</td>
								</tr>
							</tbody>
						</table>
					</div>

					<div class="dnt-tab-section" data-section="social" style="display:none;">
						<table class="form-table" role="presentation">
							<tbody>
								<tr>
									<th scope="row"><label for="dnt_facebook_url"><?php esc_html_e( 'Facebook লিংক', 'devnahian-school-website' ); ?></label></th>
									<td><input type="text" id="dnt_facebook_url" name="facebook_url" class="regular-text" value="<?php echo esc_attr( $settings['facebook_url'] ); ?>"></td>
								</tr>
								<tr>
									<th scope="row"><label for="dnt_youtube_url"><?php esc_html_e( 'YouTube লিংক', 'devnahian-school-website' ); ?></label></th>
									<td><input type="text" id="dnt_youtube_url" name="youtube_url" class="regular-text" value="<?php echo esc_attr( $settings['youtube_url'] ); ?>"></td>
								</tr>
								<tr>
									<th scope="row"><label for="dnt_twitter_url"><?php esc_html_e( 'Twitter / X লিংক', 'devnahian-school-website' ); ?></label></th>
									<td><input type="text" id="dnt_twitter_url" name="twitter_url" class="regular-text" value="<?php echo esc_attr( $settings['twitter_url'] ); ?>"></td>
								</tr>
								<tr>
									<th scope="row"><label for="dnt_copyright_text"><?php esc_html_e( 'কপিরাইট টেক্সট', 'devnahian-school-website' ); ?></label></th>
									<td><input type="text" id="dnt_copyright_text" name="copyright_text" class="large-text" value="<?php echo esc_attr( $settings['copyright_text'] ); ?>"></td>
								</tr>
							</tbody>
						</table>
					</div>

					<?php submit_button( __( 'সেটিংস সংরক্ষণ করুন', 'devnahian-school-website' ), 'primary', 'devnahian_save_theme_school_settings' ); ?>
				</form>
			</div>
		</div>

		<style>
			body.appearance_page_devnahian-school-settings #wpadminbar {
				display: block !important;
				visibility: visible !important;
				opacity: 1 !important;
				position: fixed !important;
				top: 0 !important;
				left: 0 !important;
				right: 0 !important;
				z-index: 99999 !important;
			}
			body.appearance_page_devnahian-school-settings {
				padding-top: 32px !important;
			}
			body.appearance_page_devnahian-school-settings #adminmenumain,
			body.appearance_page_devnahian-school-settings #adminmenuback,
			body.appearance_page_devnahian-school-settings #adminmenuwrap,
			body.appearance_page_devnahian-school-settings #adminmenu {
				display: block !important;
				visibility: visible !important;
				opacity: 1 !important;
				z-index: 9990 !important;
			}
			body.appearance_page_devnahian-school-settings #adminmenu > li {
				display: block !important;
				visibility: visible !important;
			}
			body.appearance_page_devnahian-school-settings #wpcontent {
				margin-left: 160px !important;
				padding-left: 20px !important;
				box-sizing: border-box !important;
			}
			body.appearance_page_devnahian-school-settings.folded #wpcontent {
				margin-left: 36px !important;
			}
			body.appearance_page_devnahian-school-settings .dnt-ss-wrap {
				position: relative !important;
				left: auto !important;
				right: auto !important;
				margin: 12px 18px 0 0 !important;
				max-width: 100% !important;
				box-sizing: border-box !important;
			}
			.dnt-ss-shell {
				max-width: 100%;
				overflow-x: hidden;
			}
			.dnt-tab-section {
				background: #fff;
				border: 1px solid #c3c4c7;
				border-top: 0;
				padding: 14px 20px;
				box-sizing: border-box;
			}
			.dnt-tab-section .form-table th {
				width: 210px;
				padding: 14px 10px 14px 0;
			}
			.dnt-tab-section .form-table td {
				padding: 10px 0;
			}
			.dnt-media-preview {
				margin-top: 10px;
			}
			.dnt-media-preview img {
				max-height: 90px;
				width: auto;
				border: 1px solid #dcdcde;
				padding: 3px;
				background: #fff;
			}
			@media screen and (max-width: 782px) {
				body.appearance_page_devnahian-school-settings {
					padding-top: 46px !important;
				}
				body.appearance_page_devnahian-school-settings #wpcontent,
				body.appearance_page_devnahian-school-settings.folded #wpcontent {
					margin-left: 0 !important;
					padding-left: 10px !important;
					padding-right: 10px !important;
				}
				.dnt-tab-section .form-table th {
					width: 100%;
					display: block;
					padding-bottom: 4px;
				}
				.dnt-tab-section .form-table td {
					width: 100%;
					display: block;
				}
			}
		</style>

		<script>
			jQuery(document).ready(function($) {
				$('.dnt-nav-tabs .nav-tab').on('click', function(e) {
					e.preventDefault();
					var tab = $(this).data('tab');
					$('.dnt-nav-tabs .nav-tab').removeClass('nav-tab-active');
					$(this).addClass('nav-tab-active');
					$('.dnt-tab-section').hide();
					$('.dnt-tab-section[data-section="' + tab + '"]').show();
				});

				$('.dnt-media-btn').on('click', function(e) {
					e.preventDefault();
					if (typeof wp === 'undefined' || !wp.media) {
						return;
					}
					var btn = $(this);
					var input = $(btn.data('target'));
					var preview = btn.siblings('.dnt-media-preview');
					var frame = wp.media({
						title: '<?php echo esc_js( __( 'ছবি নির্বাচন করুন', 'devnahian-school-website' ) ); ?>',
						button: { text: '<?php echo esc_js( __( 'ব্যবহার করুন', 'devnahian-school-website' ) ); ?>' },
						multiple: false
					});
					frame.on('select', function() {
						var att = frame.state().get('selection').first().toJSON();
						if (att && att.url) {
							input.val(att.url).trigger('change');
						}
					});
					frame.open();
				});

				$('.dnt-media-input').on('input change', function() {
					var url = $.trim($(this).val());
					var preview = $(this).siblings('.dnt-media-preview');
					preview.html(url ? '<img src="' + url + '" alt="">' : '');
				});
			});
		</script>
		<?php
	}
}