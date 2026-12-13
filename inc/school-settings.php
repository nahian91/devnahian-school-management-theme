<?php
/**
 * Theme Appearance -> School Settings Page (Full-Width Left-Sidebar Tabs, Bilingual BN / EN & Extended Features)
 * File: inc/school-settings.php
 *
 * @package Devnahian_School_Website
 * @Text Domain: devnahian-school-website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'devnahian_resolve_school_language_mode' ) ) {
	/**
	 * Resolve configured site language mode ('both', 'bn_only', or 'en_only').
	 *
	 * @param array<string, mixed> $saved Optional saved settings array.
	 * @return string
	 */
	function devnahian_resolve_school_language_mode( $saved = array() ) {
		if ( function_exists( 'devnahian_get_language_mode' ) ) {
			$mode = sanitize_key( (string) devnahian_get_language_mode() );
			if ( in_array( $mode, array( 'both', 'bn_only', 'en_only' ), true ) ) {
				return $mode;
			}
		}

		if ( is_array( $saved ) && ! empty( $saved['language_mode'] ) ) {
			$mode = sanitize_key( (string) $saved['language_mode'] );
			if ( in_array( $mode, array( 'both', 'bn_only', 'en_only' ), true ) ) {
				return $mode;
			}
		}

		$opt = sanitize_key( (string) get_option( 'devnahian_language_mode', 'both' ) );
		return in_array( $opt, array( 'both', 'bn_only', 'en_only' ), true ) ? $opt : 'both';
	}
}

if ( ! function_exists( 'devnahian_resolve_school_default_language' ) ) {
	/**
	 * Resolve configured default language ('bn' or 'en').
	 *
	 * @param array<string, mixed> $saved Optional saved settings array.
	 * @return string
	 */
	function devnahian_resolve_school_default_language( $saved = array() ) {
		$mode = devnahian_resolve_school_language_mode( $saved );
		if ( 'bn_only' === $mode ) {
			return 'bn';
		}
		if ( 'en_only' === $mode ) {
			return 'en';
		}

		if ( is_array( $saved ) && ! empty( $saved['default_language'] ) ) {
			$def = sanitize_key( (string) $saved['default_language'] );
			if ( in_array( $def, array( 'bn', 'en' ), true ) ) {
				return $def;
			}
		}

		$opt = sanitize_key( (string) get_option( 'devnahian_default_language', 'bn' ) );
		return in_array( $opt, array( 'bn', 'en' ), true ) ? $opt : 'bn';
	}
}

if ( ! function_exists( 'devnahian_get_theme_school_settings' ) ) {
	/**
	 * Retrieve saved school website settings resolved for active language (no default/demo data).
	 *
	 * @return array<string, mixed>
	 */
	function devnahian_get_theme_school_settings() {
		$empty_defaults = array(
			'language_mode'       => 'both',
			'default_language'    => 'bn',
			'school_name_bn'      => '',
			'school_name_en'      => '',
			'school_tagline_bn'   => '',
			'school_tagline_en'   => '',
			'eiin_number_bn'      => '',
			'eiin_number_en'      => '',
			'established_bn'      => '',
			'established_en'      => '',
			'about_text_bn'       => '',
			'about_text_en'       => '',
			'phone_bn'            => '',
			'phone_en'            => '',
			'hotline_bn'          => '',
			'hotline_en'          => '',
			'email'               => '',
			'secondary_email'     => '',
			'address_bn'          => '',
			'address_en'          => '',
			'office_hours_bn'     => '',
			'office_hours_en'     => '',
			'map_embed_url'       => '',
			'logo_url'            => '',
			'favicon_url'         => '',
			'primary_color'       => '#006a4e',
			'accent_color'        => '#f59e0b',
			'enable_ticker'       => '1',
			'ticker_label_bn'     => '',
			'ticker_label_en'     => '',
			'ticker_speed'        => '28',
			'enable_header_cta'   => '1',
			'header_cta_text_bn'  => '',
			'header_cta_text_en'  => '',
			'header_cta_url'      => '',
			'facebook_url'        => '',
			'youtube_url'         => '',
			'twitter_url'         => '',
			'linkedin_url'        => '',
			'whatsapp_number'     => '',
			'copyright_text_bn'   => '',
			'copyright_text_en'   => '',
			'developer_credit_bn' => '',
			'developer_credit_en' => '',
			'custom_css'          => '',
			'custom_footer_js'    => '',
			'page_breadcrumbs'    => array(),
		);

		$saved = get_option( 'devnahian_theme_school_settings', array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}

		// Backward compatibility with legacy single-language keys.
		$legacy_map = array(
			'school_name'    => 'school_name_en',
			'school_tagline' => 'school_tagline_en',
			'about_text'     => 'about_text_bn',
			'phone'          => 'phone_bn',
			'hotline'        => 'hotline_bn',
			'address'        => 'address_bn',
			'copyright_text' => 'copyright_text_bn',
		);
		foreach ( $legacy_map as $old_key => $new_key ) {
			if ( empty( $saved[ $new_key ] ) && ! empty( $saved[ $old_key ] ) ) {
				$saved[ $new_key ] = $saved[ $old_key ];
			}
		}

		$saved['language_mode']    = devnahian_resolve_school_language_mode( $saved );
		$saved['default_language'] = devnahian_resolve_school_default_language( $saved );
		$merged                    = wp_parse_args( $saved, $empty_defaults );

		$is_en = false;
		if ( function_exists( 'devnahian_get_current_lang' ) ) {
			$is_en = ( 'en' === devnahian_get_current_lang() );
		} else {
			$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
			$is_en  = ( 0 === strpos( strtolower( (string) $locale ), 'en' ) );
		}

		$pick = static function ( $bn_key, $en_key ) use ( $merged, $is_en ) {
			$bn = isset( $merged[ $bn_key ] ) ? (string) $merged[ $bn_key ] : '';
			$en = isset( $merged[ $en_key ] ) ? (string) $merged[ $en_key ] : '';
			if ( $is_en && '' !== $en ) {
				return $en;
			}
			return '' !== $bn ? $bn : $en;
		};

		$merged['school_name']      = $pick( 'school_name_bn', 'school_name_en' );
		$merged['school_tagline']   = $pick( 'school_tagline_bn', 'school_tagline_en' );
		$merged['eiin_number']      = $pick( 'eiin_number_bn', 'eiin_number_en' );
		$merged['established']      = $pick( 'established_bn', 'established_en' );
		$merged['about_text']       = $pick( 'about_text_bn', 'about_text_en' );
		$merged['phone']            = $pick( 'phone_bn', 'phone_en' );
		$merged['hotline']          = $pick( 'hotline_bn', 'hotline_en' );
		$merged['address']          = $pick( 'address_bn', 'address_en' );
		$merged['office_hours']     = $pick( 'office_hours_bn', 'office_hours_en' );
		$merged['ticker_label']     = $pick( 'ticker_label_bn', 'ticker_label_en' );
		$merged['header_cta_text']  = $pick( 'header_cta_text_bn', 'header_cta_text_en' );
		$merged['copyright_text']   = $pick( 'copyright_text_bn', 'copyright_text_en' );
		$merged['developer_credit'] = $pick( 'developer_credit_bn', 'developer_credit_en' );

		return $merged;
	}
}

if ( ! function_exists( 'devnahian_apply_school_default_language_filter' ) ) {
	/**
	 * Apply configured default language when no explicit ?lang= or cookie is set.
	 *
	 * @param string $lang Current language code.
	 * @return string
	 */
	function devnahian_apply_school_default_language_filter( $lang ) {
		if ( is_admin() ) {
			return $lang;
		}
		if ( isset( $_GET['lang'] ) || isset( $_COOKIE['dnt_active_lang'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return $lang;
		}

		$saved = get_option( 'devnahian_theme_school_settings', array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		$mode = sanitize_key( (string) ( $saved['language_mode'] ?? get_option( 'devnahian_language_mode', 'both' ) ) );
		if ( 'bn_only' === $mode ) {
			return 'bn';
		}
		if ( 'en_only' === $mode ) {
			return 'en';
		}

		$def = sanitize_key( (string) ( $saved['default_language'] ?? get_option( 'devnahian_default_language', 'bn' ) ) );
		return in_array( $def, array( 'bn', 'en' ), true ) ? $def : $lang;
	}
	add_filter( 'devnahian_current_lang', 'devnahian_apply_school_default_language_filter', 15 );
}

if ( ! function_exists( 'devnahian_output_school_frontend_customizations' ) ) {
	/**
	 * Output configured brand colors, favicon, and custom CSS/JS on frontend.
	 */
	function devnahian_output_school_frontend_customizations() {
		$s         = devnahian_get_theme_school_settings();
		$primary   = ! empty( $s['primary_color'] ) ? sanitize_hex_color( (string) $s['primary_color'] ) : '#006a4e';
		$accent    = ! empty( $s['accent_color'] ) ? sanitize_hex_color( (string) $s['accent_color'] ) : '#f59e0b';
		$favicon   = ! empty( $s['favicon_url'] ) ? esc_url( (string) $s['favicon_url'] ) : '';
		$custom_cs = isset( $s['custom_css'] ) ? trim( (string) $s['custom_css'] ) : '';

		if ( '' !== $favicon ) {
			echo '<link rel="icon" href="' . $favicon . '">' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}

		if ( $primary || $accent || '' !== $custom_cs ) {
			echo "<style id=\"devnahian-school-custom-css\">\n";
			echo ':root{';
			if ( $primary ) {
				echo '--dnt-color-primary:' . esc_attr( $primary ) . ';--dnt-primary:' . esc_attr( $primary ) . ';';
			}
			if ( $accent ) {
				echo '--dnt-color-accent:' . esc_attr( $accent ) . ';--dnt-accent:' . esc_attr( $accent ) . ';';
			}
			echo "}\n";
			if ( '' !== $custom_cs ) {
				echo wp_strip_all_tags( $custom_cs ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			echo "</style>\n";
		}
	}
	add_action( 'wp_head', 'devnahian_output_school_frontend_customizations', 99 );

	add_action(
		'wp_footer',
		function () {
			$s         = devnahian_get_theme_school_settings();
			$custom_js = isset( $s['custom_footer_js'] ) ? trim( (string) $s['custom_footer_js'] ) : '';
			if ( '' !== $custom_js ) {
				echo '<script id="devnahian-school-custom-js">' . "\n" . $custom_js . "\n</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		},
		99
	);
}

if ( ! function_exists( 'devnahian_get_page_breadcrumb_settings' ) ) {
	/**
	 * Retrieve resolved bilingual breadcrumb settings for a specific page ID.
	 *
	 * @param int $post_id Page ID (defaults to current queried page).
	 * @return array<string, string>
	 */
	function devnahian_get_page_breadcrumb_settings( $post_id = 0 ) {
		$post_id = absint( $post_id );
		if ( ! $post_id ) {
			$post_id = get_queried_object_id();
		}
		if ( ! $post_id ) {
			global $post;
			if ( isset( $post->ID ) ) {
				$post_id = absint( $post->ID );
			}
		}

		$settings = devnahian_get_theme_school_settings();
		$all_bc   = isset( $settings['page_breadcrumbs'] ) && is_array( $settings['page_breadcrumbs'] ) ? $settings['page_breadcrumbs'] : array();
		$item     = isset( $all_bc[ $post_id ] ) && is_array( $all_bc[ $post_id ] ) ? $all_bc[ $post_id ] : array();

		$bg_url   = isset( $item['bg_url'] ) ? esc_url_raw( (string) $item['bg_url'] ) : '';
		$title_bn = isset( $item['title_bn'] ) ? sanitize_text_field( (string) $item['title_bn'] ) : '';
		$title_en = isset( $item['title_en'] ) ? sanitize_text_field( (string) $item['title_en'] ) : '';
		$label_bn = isset( $item['label_bn'] ) ? sanitize_text_field( (string) $item['label_bn'] ) : '';
		$label_en = isset( $item['label_en'] ) ? sanitize_text_field( (string) $item['label_en'] ) : '';

		$is_en = false;
		if ( function_exists( 'devnahian_get_current_lang' ) ) {
			$is_en = ( 'en' === devnahian_get_current_lang() );
		} else {
			$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
			$is_en  = ( 0 === strpos( strtolower( (string) $locale ), 'en' ) );
		}

		$title = ( $is_en && '' !== $title_en ) ? $title_en : ( '' !== $title_bn ? $title_bn : $title_en );
		$label = ( $is_en && '' !== $label_en ) ? $label_en : ( '' !== $label_bn ? $label_bn : $label_en );

		return array(
			'bg_url'   => $bg_url,
			'title'    => $title,
			'label'    => $label,
			'title_bn' => $title_bn,
			'title_en' => $title_en,
			'label_bn' => $label_bn,
			'label_en' => $label_en,
		);
	}
}

if ( ! function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	/**
	 * Render the dynamic page breadcrumb banner for any page template.
	 *
	 * @param int    $post_id        Page ID (optional).
	 * @param string $fallback_title Fallback title if none saved.
	 * @param string $fallback_label Fallback breadcrumb label if none saved.
	 */
	function devnahian_render_page_breadcrumb_banner( $post_id = 0, $fallback_title = '', $fallback_label = '' ) {
		$bc    = devnahian_get_page_breadcrumb_settings( $post_id );
		$bg    = ! empty( $bc['bg_url'] ) ? $bc['bg_url'] : '';
		$title = ! empty( $bc['title'] ) ? $bc['title'] : $fallback_title;
		$label = ! empty( $bc['label'] ) ? $bc['label'] : $fallback_label;

		if ( '' === $bg && '' === $title && '' === $label ) {
			return;
		}

		$banner_style = '';
		if ( '' !== $bg ) {
			$banner_style = sprintf(
				' style="background-image: url(\'%s\'); background-size: cover; background-position: center;"',
				esc_url( $bg )
			);
		}
		$home_aria = function_exists( 'devnahian_t' ) ? devnahian_t( 'প্রথম পাতা', 'Home' ) : 'প্রথম পাতা';
		?>
		<section class="dnt-page-banner"<?php echo $banner_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<div class="dnt-container">
				<?php if ( '' !== $title ) : ?>
					<h1 class="dnt-page-title"><?php echo esc_html( $title ); ?></h1>
				<?php endif; ?>

				<?php if ( '' !== $label ) : ?>
					<div class="dnt-breadcrumb">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $home_aria ); ?>">
							<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
								<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
							</svg>
						</a>
						<span>
							<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" style="opacity: 0.7;" aria-hidden="true">
								<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
							</svg>
						</span>
						<span style="color: #d1d5db;"><?php echo esc_html( $label ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}

if ( ! function_exists( 'devnahian_handle_school_settings_form_submit' ) ) {
	/**
	 * Process Appearance -> School Settings POST submission cleanly on admin_init with PRG redirect.
	 */
	function devnahian_handle_school_settings_form_submit() {
		if ( ! is_admin() ) {
			return;
		}

		$req_method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : '';
		if ( 'POST' !== $req_method ) {
			return;
		}

		if ( ! isset( $_POST['devnahian_theme_school_nonce'] ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'devnahian-school-website' ) );
		}

		$nonce = sanitize_text_field( wp_unslash( $_POST['devnahian_theme_school_nonce'] ) );
		if ( ! wp_verify_nonce( $nonce, 'devnahian_theme_school_settings_action' ) ) {
			wp_safe_redirect(
				add_query_arg(
					array(
						'page'          => 'devnahian-school-settings',
						'dnt_ss_status' => 'nonce_error',
					),
					admin_url( 'themes.php' )
				)
			);
			exit;
		}

		$prev_settings = get_option( 'devnahian_theme_school_settings', array() );
		if ( ! is_array( $prev_settings ) ) {
			$prev_settings = array();
		}

		$raw_mode  = isset( $_POST['language_mode'] ) ? sanitize_key( wp_unslash( $_POST['language_mode'] ) ) : devnahian_resolve_school_language_mode( $prev_settings );
		$lang_mode = in_array( $raw_mode, array( 'both', 'bn_only', 'en_only' ), true ) ? $raw_mode : 'both';

		$raw_def  = isset( $_POST['default_language'] ) ? sanitize_key( wp_unslash( $_POST['default_language'] ) ) : devnahian_resolve_school_default_language( $prev_settings );
		$def_lang = in_array( $raw_def, array( 'bn', 'en' ), true ) ? $raw_def : 'bn';
		if ( 'bn_only' === $lang_mode ) {
			$def_lang = 'bn';
		} elseif ( 'en_only' === $lang_mode ) {
			$def_lang = 'en';
		}

		// Start from previously saved page breadcrumbs so untouched/collapsed pages remain intact.
		$clean_page_breadcrumbs = isset( $prev_settings['page_breadcrumbs'] ) && is_array( $prev_settings['page_breadcrumbs'] )
			? $prev_settings['page_breadcrumbs']
			: array();

		if ( isset( $_POST['page_breadcrumbs'] ) && is_array( $_POST['page_breadcrumbs'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			foreach ( wp_unslash( $_POST['page_breadcrumbs'] ) as $pid_raw => $bc_row ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				$pid = absint( $pid_raw );
				if ( ! $pid || ! is_array( $bc_row ) ) {
					continue;
				}
				$bg_url   = isset( $bc_row['bg_url'] ) ? esc_url_raw( (string) $bc_row['bg_url'] ) : '';
				$title_bn = isset( $bc_row['title_bn'] ) ? sanitize_text_field( (string) $bc_row['title_bn'] ) : '';
				$title_en = isset( $bc_row['title_en'] ) ? sanitize_text_field( (string) $bc_row['title_en'] ) : '';
				$label_bn = isset( $bc_row['label_bn'] ) ? sanitize_text_field( (string) $bc_row['label_bn'] ) : '';
				$label_en = isset( $bc_row['label_en'] ) ? sanitize_text_field( (string) $bc_row['label_en'] ) : '';

				if ( '' !== $bg_url || '' !== $title_bn || '' !== $title_en || '' !== $label_bn || '' !== $label_en ) {
					$clean_page_breadcrumbs[ $pid ] = array(
						'bg_url'   => $bg_url,
						'title_bn' => $title_bn,
						'title_en' => $title_en,
						'label_bn' => $label_bn,
						'label_en' => $label_en,
					);
				} else {
					unset( $clean_page_breadcrumbs[ $pid ] );
				}
			}
		}

		$get_text = static function ( $key ) use ( $prev_settings ) {
			if ( isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
				return sanitize_text_field( wp_unslash( $_POST[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			}
			return isset( $prev_settings[ $key ] ) ? sanitize_text_field( (string) $prev_settings[ $key ] ) : '';
		};

		$get_textarea = static function ( $key ) use ( $prev_settings ) {
			if ( isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
				return sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			}
			return isset( $prev_settings[ $key ] ) ? sanitize_textarea_field( (string) $prev_settings[ $key ] ) : '';
		};

		$get_url = static function ( $key ) use ( $prev_settings ) {
			if ( isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
				return esc_url_raw( wp_unslash( $_POST[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			}
			return isset( $prev_settings[ $key ] ) ? esc_url_raw( (string) $prev_settings[ $key ] ) : '';
		};

		$get_email = static function ( $key ) use ( $prev_settings ) {
			if ( isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
				return sanitize_email( wp_unslash( $_POST[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			}
			return isset( $prev_settings[ $key ] ) ? sanitize_email( (string) $prev_settings[ $key ] ) : '';
		};

		$primary_color = isset( $_POST['primary_color'] ) ? sanitize_hex_color( wp_unslash( $_POST['primary_color'] ) ) : ( $prev_settings['primary_color'] ?? '#006a4e' );
		$accent_color  = isset( $_POST['accent_color'] ) ? sanitize_hex_color( wp_unslash( $_POST['accent_color'] ) ) : ( $prev_settings['accent_color'] ?? '#f59e0b' );
		$ticker_speed  = isset( $_POST['ticker_speed'] ) ? max( 5, min( 120, absint( $_POST['ticker_speed'] ) ) ) : absint( $prev_settings['ticker_speed'] ?? 28 );

		$active_tab = isset( $_POST['dnt_active_tab'] ) ? sanitize_key( wp_unslash( $_POST['dnt_active_tab'] ) ) : 'general';

		$new_settings = array(
			'language_mode'       => $lang_mode,
			'default_language'    => $def_lang,
			'school_name_bn'      => $get_text( 'school_name_bn' ),
			'school_name_en'      => $get_text( 'school_name_en' ),
			'school_tagline_bn'   => $get_text( 'school_tagline_bn' ),
			'school_tagline_en'   => $get_text( 'school_tagline_en' ),
			'eiin_number_bn'      => $get_text( 'eiin_number_bn' ),
			'eiin_number_en'      => $get_text( 'eiin_number_en' ),
			'established_bn'      => $get_text( 'established_bn' ),
			'established_en'      => $get_text( 'established_en' ),
			'about_text_bn'       => $get_textarea( 'about_text_bn' ),
			'about_text_en'       => $get_textarea( 'about_text_en' ),
			'phone_bn'            => $get_text( 'phone_bn' ),
			'phone_en'            => $get_text( 'phone_en' ),
			'hotline_bn'          => $get_text( 'hotline_bn' ),
			'hotline_en'          => $get_text( 'hotline_en' ),
			'email'               => $get_email( 'email' ),
			'secondary_email'     => $get_email( 'secondary_email' ),
			'address_bn'          => $get_textarea( 'address_bn' ),
			'address_en'          => $get_textarea( 'address_en' ),
			'office_hours_bn'     => $get_textarea( 'office_hours_bn' ),
			'office_hours_en'     => $get_textarea( 'office_hours_en' ),
			'map_embed_url'       => $get_url( 'map_embed_url' ),
			'logo_url'            => $get_url( 'logo_url' ),
			'favicon_url'         => $get_url( 'favicon_url' ),
			'primary_color'       => $primary_color ? $primary_color : '#006a4e',
			'accent_color'        => $accent_color ? $accent_color : '#f59e0b',
			'enable_ticker'       => ! empty( $_POST['enable_ticker'] ) ? '1' : '0',
			'ticker_label_bn'     => $get_text( 'ticker_label_bn' ),
			'ticker_label_en'     => $get_text( 'ticker_label_en' ),
			'ticker_speed'        => (string) $ticker_speed,
			'enable_header_cta'   => ! empty( $_POST['enable_header_cta'] ) ? '1' : '0',
			'header_cta_text_bn'  => $get_text( 'header_cta_text_bn' ),
			'header_cta_text_en'  => $get_text( 'header_cta_text_en' ),
			'header_cta_url'      => $get_url( 'header_cta_url' ),
			'facebook_url'        => $get_url( 'facebook_url' ),
			'youtube_url'         => $get_url( 'youtube_url' ),
			'twitter_url'         => $get_url( 'twitter_url' ),
			'linkedin_url'        => $get_url( 'linkedin_url' ),
			'whatsapp_number'     => $get_text( 'whatsapp_number' ),
			'copyright_text_bn'   => $get_text( 'copyright_text_bn' ),
			'copyright_text_en'   => $get_text( 'copyright_text_en' ),
			'developer_credit_bn' => $get_text( 'developer_credit_bn' ),
			'developer_credit_en' => $get_text( 'developer_credit_en' ),
			'custom_css'          => isset( $_POST['custom_css'] ) ? wp_strip_all_tags( wp_unslash( $_POST['custom_css'] ) ) : ( $prev_settings['custom_css'] ?? '' ),
			'custom_footer_js'    => isset( $_POST['custom_footer_js'] ) ? wp_unslash( $_POST['custom_footer_js'] ) : ( $prev_settings['custom_footer_js'] ?? '' ), // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			'page_breadcrumbs'    => $clean_page_breadcrumbs,
		);

		update_option( 'devnahian_theme_school_settings', $new_settings );
		update_option( 'devnahian_language_mode', $lang_mode );
		update_option( 'devnahian_default_language', $def_lang );

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'          => 'devnahian-school-settings',
					'dnt_ss_status' => 'saved',
					'tab'           => $active_tab,
				),
				admin_url( 'themes.php' )
			)
		);
		exit;
	}
	add_action( 'admin_init', 'devnahian_handle_school_settings_form_submit', 5 );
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

if ( ! function_exists( 'devnahian_enqueue_school_settings_assets' ) ) {
	/**
	 * Enqueue WordPress Media Uploader, styles, and scripts on Appearance -> School Settings screen.
	 *
	 * @param string $hook_suffix Current admin page hook suffix.
	 */
	function devnahian_enqueue_school_settings_assets( $hook_suffix ) {
		if ( 'appearance_page_devnahian-school-settings' !== $hook_suffix ) {
			return;
		}

		if ( function_exists( 'wp_enqueue_media' ) ) {
			wp_enqueue_media();
		}

		$admin_css = '
			html, body.appearance_page_devnahian-school-settings {
				max-width: 100%;
				overflow-x: hidden;
			}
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
				padding-top: 0 !important;
				background: #f1f5f9 !important;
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
				padding: 0 18px 0 18px !important;
				width: calc(100% - 160px) !important;
				max-width: calc(100% - 160px) !important;
				box-sizing: border-box !important;
			}
			body.appearance_page_devnahian-school-settings.folded #wpcontent {
				margin-left: 36px !important;
				width: calc(100% - 36px) !important;
				max-width: calc(100% - 36px) !important;
			}
			body.appearance_page_devnahian-school-settings #wpbody,
			body.appearance_page_devnahian-school-settings #wpbody-content {
				width: 100% !important;
				max-width: 100% !important;
				padding-right: 0 !important;
				box-sizing: border-box !important;
				float: none !important;
			}
			.dnt-ss-wrap,
			.dnt-ss-wrap * {
				box-sizing: border-box;
			}
			.dnt-ss-wrap {
				position: relative !important;
				margin: 16px 0 28px 0 !important;
				padding: 0 !important;
				width: 100% !important;
				max-width: 100% !important;
				font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, sans-serif;
			}
			.dnt-ss-alert {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 12px;
				padding: 12px 16px;
				border-radius: 10px;
				margin-bottom: 14px;
				font-size: 13.5px;
				font-weight: 600;
				line-height: 1.4;
				box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
				animation: dntAlertSlideDown 0.22s ease-out;
			}
			@keyframes dntAlertSlideDown {
				from { opacity: 0; transform: translateY(-8px); }
				to { opacity: 1; transform: translateY(0); }
			}
			.dnt-ss-alert-success {
				background: #ecfdf5;
				border: 1px solid #a7f3d0;
				border-left: 4px solid #059669;
				color: #065f46;
			}
			.dnt-ss-alert-error {
				background: #fef2f2;
				border: 1px solid #fecaca;
				border-left: 4px solid #dc2626;
				color: #991b1b;
			}
			.dnt-ss-alert-content {
				display: flex;
				align-items: center;
				gap: 10px;
			}
			.dnt-ss-alert-icon {
				width: 26px;
				height: 26px;
				border-radius: 50%;
				display: inline-flex;
				align-items: center;
				justify-content: center;
				flex-shrink: 0;
			}
			.dnt-ss-alert-success .dnt-ss-alert-icon { background: #059669; color: #ffffff; }
			.dnt-ss-alert-error .dnt-ss-alert-icon { background: #dc2626; color: #ffffff; }
			.dnt-ss-alert-icon .dashicons { font-size: 16px; width: 16px; height: 16px; line-height: 1; margin: 0; }
			.dnt-ss-alert-close {
				background: transparent;
				border: none;
				padding: 4px;
				border-radius: 6px;
				cursor: pointer;
				display: inline-flex;
				align-items: center;
				justify-content: center;
				color: inherit;
				opacity: 0.7;
			}
			.dnt-ss-alert-close:hover { opacity: 1; background: rgba(0, 0, 0, 0.06); }
			.dnt-ss-hero {
				background: linear-gradient(135deg, #006a4e 0%, #047857 100%);
				color: #ffffff;
				border-radius: 12px;
				padding: 18px 22px;
				margin-bottom: 18px;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 14px;
				flex-wrap: wrap;
				width: 100%;
				box-shadow: 0 6px 18px rgba(0, 106, 78, 0.16);
			}
			.dnt-ss-hero-left { display: flex; align-items: center; gap: 14px; min-width: 0; flex: 1; }
			.dnt-ss-hero-icon {
				width: 44px;
				height: 44px;
				border-radius: 10px;
				background: rgba(255, 255, 255, 0.16);
				display: inline-flex;
				align-items: center;
				justify-content: center;
				flex-shrink: 0;
			}
			.dnt-ss-hero-icon .dashicons { font-size: 22px; width: 22px; height: 22px; color: #ffffff; margin: 0; line-height: 1; }
			.dnt-ss-hero h1 {
				margin: 0 0 4px 0 !important;
				padding: 0 !important;
				color: #ffffff !important;
				font-size: 19px !important;
				font-weight: 700 !important;
				line-height: 1.25 !important;
			}
			.dnt-ss-hero p { margin: 0; color: rgba(255, 255, 255, 0.88); font-size: 12.5px; }
			.dnt-ss-badge {
				background: rgba(255, 255, 255, 0.18);
				border: 1px solid rgba(255, 255, 255, 0.28);
				color: #ffffff;
				padding: 6px 13px;
				border-radius: 999px;
				font-size: 12px;
				font-weight: 600;
				display: inline-flex;
				align-items: center;
				gap: 6px;
				flex-shrink: 0;
			}
			.dnt-ss-badge .dashicons { font-size: 15px; width: 15px; height: 15px; line-height: 1; margin: 0; }
			.dnt-ss-workspace {
				display: grid;
				grid-template-columns: 235px minmax(0, 1fr);
				gap: 18px;
				align-items: start;
				width: 100%;
			}
			.dnt-ss-sidebar-nav {
				background: #ffffff;
				border: 1px solid #e2e8f0;
				border-radius: 12px;
				padding: 10px;
				display: flex;
				flex-direction: column;
				gap: 5px;
				position: sticky;
				top: 46px;
				width: 100%;
				box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
			}
			.dnt-ss-nav-label {
				font-size: 11px;
				font-weight: 700;
				text-transform: uppercase;
				letter-spacing: 0.04em;
				color: #64748b;
				padding: 5px 10px 4px;
			}
			.dnt-ss-tab-btn {
				width: 100%;
				background: transparent;
				border: 1px solid transparent;
				border-radius: 8px;
				padding: 10px 12px;
				font-size: 13px;
				font-weight: 600;
				color: #334155;
				text-align: left;
				display: flex;
				align-items: center;
				gap: 9px;
				line-height: 1.25;
				cursor: pointer;
				transition: all 0.18s ease;
			}
			.dnt-ss-tab-btn .dashicons {
				font-size: 16px;
				width: 16px;
				height: 16px;
				line-height: 1;
				margin: 0;
				color: #64748b;
				flex-shrink: 0;
			}
			.dnt-ss-tab-btn:hover { background: #f8fafc; color: #0f172a; }
			.dnt-ss-tab-btn:hover .dashicons { color: #006a4e; }
			.dnt-ss-tab-btn.is-active {
				background: #006a4e;
				border-color: #005a42;
				color: #ffffff;
				box-shadow: 0 3px 8px rgba(0, 106, 78, 0.2);
			}
			.dnt-ss-tab-btn.is-active .dashicons { color: #ffffff; }
			.dnt-ss-main-area {
				min-width: 0;
				width: 100%;
			}
			.dnt-ss-card {
				background: #ffffff;
				border: 1px solid #e2e8f0;
				border-radius: 12px;
				padding: 20px 22px;
				margin-bottom: 16px;
				width: 100%;
				box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
			}
			.dnt-ss-card-title {
				margin: 0 0 16px 0;
				padding-bottom: 10px;
				border-bottom: 1px solid #f1f5f9;
				font-size: 15px;
				font-weight: 700;
				color: #0f172a;
				display: flex;
				align-items: center;
				gap: 8px;
			}
			.dnt-ss-card-title .dashicons { color: #006a4e; font-size: 18px; width: 18px; height: 18px; line-height: 1; margin: 0; }
			.dnt-ss-switch-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
			.dnt-ss-switch-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
			.dnt-ss-switch-card {
				background: #f8fafc;
				border: 1px solid #cbd5e1;
				border-radius: 8px;
				padding: 11px 13px;
				display: flex;
				align-items: flex-start;
				justify-content: space-between;
				gap: 10px;
				min-width: 0;
				cursor: pointer;
				transition: all 0.18s ease;
			}
			.dnt-ss-switch-card:hover { border-color: #006a4e; background: #f0fdf4; }
			.dnt-ss-switch-card.is-active { border-color: #006a4e; background: #ecfdf5; box-shadow: 0 0 0 1px #006a4e; }
			.dnt-ss-switch-info { flex: 1; min-width: 0; }
			.dnt-ss-switch-title { font-weight: 700; font-size: 12.5px; color: #0f172a; margin-bottom: 3px; display: block; }
			.dnt-ss-switch-desc { margin: 0; font-size: 11.5px; color: #475569; line-height: 1.4; }
			.dnt-toggle-switch { position: relative; display: inline-block; width: 42px; height: 22px; flex-shrink: 0; margin-top: 2px; }
			.dnt-toggle-switch input { opacity: 0; width: 0; height: 0; position: absolute; }
			.dnt-toggle-slider { position: absolute; inset: 0; background-color: #cbd5e1; border-radius: 999px; transition: background-color 0.2s ease; }
			.dnt-toggle-slider:before {
				content: "";
				position: absolute;
				height: 16px;
				width: 16px;
				left: 3px;
				bottom: 3px;
				background-color: #ffffff;
				border-radius: 50%;
				box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
				transition: transform 0.2s ease;
			}
			.dnt-toggle-switch input:checked + .dnt-toggle-slider { background-color: #006a4e; }
			.dnt-toggle-switch input:checked + .dnt-toggle-slider:before { transform: translateX(20px); }
			.dnt-ss-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
			.dnt-ss-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
			.dnt-ss-grid-2.is-single-col { grid-template-columns: 1fr; }
			.dnt-ss-lang-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; min-width: 0; }
			.dnt-ss-lang-pill { display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 999px; margin-bottom: 10px; line-height: 1.3; }
			.dnt-ss-lang-bn { background: #dcfce7; color: #166534; }
			.dnt-ss-lang-en { background: #dbeafe; color: #1e40af; }
			.dnt-ss-field { margin-bottom: 12px; min-width: 0; }
			.dnt-ss-field:last-child { margin-bottom: 0; }
			.dnt-ss-field label { display: block; font-weight: 600; font-size: 12.5px; color: #334155; margin-bottom: 5px; }
			.dnt-ss-field input[type="text"],
			.dnt-ss-field input[type="email"],
			.dnt-ss-field input[type="url"],
			.dnt-ss-field input[type="number"],
			.dnt-ss-field textarea {
				width: 100%;
				max-width: 100%;
				border: 1px solid #cbd5e1;
				border-radius: 6px;
				padding: 8px 11px;
				font-size: 13px;
				color: #1e293b;
				background: #ffffff;
				transition: border-color 0.2s, box-shadow 0.2s;
			}
			.dnt-ss-field input[type="color"] {
				width: 56px;
				height: 36px;
				padding: 2px;
				border: 1px solid #cbd5e1;
				border-radius: 6px;
				background: #ffffff;
				cursor: pointer;
				flex-shrink: 0;
			}
			.dnt-ss-color-row { display: flex; align-items: center; gap: 10px; }
			.dnt-ss-field input:focus,
			.dnt-ss-field textarea:focus { border-color: #006a4e; box-shadow: 0 0 0 1px #006a4e; outline: none; }
			.dnt-ss-media-box { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; }
			.dnt-ss-media-preview {
				width: 180px;
				height: 96px;
				border: 2px dashed #cbd5e1;
				border-radius: 8px;
				background: #ffffff;
				display: flex;
				align-items: center;
				justify-content: center;
				overflow: hidden;
				color: #64748b;
				font-size: 12px;
				text-align: center;
				padding: 6px;
				flex-shrink: 0;
			}
			.dnt-ss-media-preview img { max-width: 100%; max-height: 100%; object-fit: contain; display: block; }
			.dnt-ss-media-preview.is-cover img { width: 100%; height: 100%; object-fit: cover; border-radius: 4px; }
			.dnt-ss-media-controls { flex: 1; min-width: 200px; }
			.dnt-ss-btn-group { display: flex; align-items: center; gap: 8px; margin-top: 8px; flex-wrap: wrap; }
			.dnt-ss-wrap .button.dnt-ss-btn-primary,
			.dnt-ss-wrap .button.dnt-ss-btn-danger,
			.dnt-ss-wrap .button.dnt-ss-submit-btn {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				gap: 6px;
				min-height: 36px;
				padding: 6px 14px;
				font-size: 13px;
				font-weight: 600;
				line-height: 1.2;
				border-radius: 6px;
				box-shadow: none;
				cursor: pointer;
				transition: all 0.2s ease;
			}
			.dnt-ss-wrap .button.dnt-ss-btn-primary .dashicons,
			.dnt-ss-wrap .button.dnt-ss-btn-danger .dashicons,
			.dnt-ss-wrap .button.dnt-ss-submit-btn .dashicons { font-size: 16px; width: 16px; height: 16px; line-height: 1; margin: 0; }
			.dnt-ss-wrap .button.dnt-ss-btn-primary,
			.dnt-ss-wrap .button.dnt-ss-submit-btn { background: #006a4e; border-color: #005a42; color: #ffffff; }
			.dnt-ss-wrap .button.dnt-ss-btn-primary:hover,
			.dnt-ss-wrap .button.dnt-ss-btn-primary:focus,
			.dnt-ss-wrap .button.dnt-ss-submit-btn:hover,
			.dnt-ss-wrap .button.dnt-ss-submit-btn:focus { background: #00543e; border-color: #004734; color: #ffffff; }
			.dnt-ss-wrap .button.dnt-ss-submit-btn { min-height: 40px; padding: 8px 22px; font-size: 13.5px; }
			.dnt-ss-wrap .button.dnt-ss-btn-danger { color: #dc2626; border-color: #fecaca; background: #fef2f2; }
			.dnt-ss-wrap .button.dnt-ss-btn-danger:hover,
			.dnt-ss-wrap .button.dnt-ss-btn-danger:focus { background: #fee2e2; border-color: #fca5a5; color: #b91c1c; }
			.dnt-ss-page-accordion { border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; overflow: hidden; background: #ffffff; }
			.dnt-ss-page-accordion:last-child { margin-bottom: 0; }
			.dnt-ss-page-head {
				width: 100%;
				background: #f8fafc;
				border: none;
				border-bottom: 1px solid transparent;
				padding: 12px 16px;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 10px;
				cursor: pointer;
				text-align: left;
				transition: background 0.2s ease;
			}
			.dnt-ss-page-head:hover { background: #f1f5f9; }
			.dnt-ss-page-head.is-open { background: #ecfdf5; border-bottom-color: #d1fae5; }
			.dnt-ss-page-head-title { display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 13.5px; color: #0f172a; min-width: 0; flex-wrap: wrap; }
			.dnt-ss-page-head-title .dashicons { color: #006a4e; font-size: 17px; width: 17px; height: 17px; line-height: 1; margin: 0; }
			.dnt-ss-page-slug { font-size: 11px; font-weight: 600; color: #64748b; background: #e2e8f0; padding: 2px 8px; border-radius: 4px; }
			.dnt-ss-page-status { display: inline-flex; align-items: center; gap: 8px; font-size: 12px; color: #475569; flex-shrink: 0; }
			.dnt-ss-page-status .dashicons { font-size: 18px; width: 18px; height: 18px; line-height: 1; margin: 0; transition: transform 0.2s ease; }
			.dnt-ss-page-head.is-open .dnt-ss-page-status .dashicons { transform: rotate(180deg); }
			.dnt-ss-page-body { display: none; padding: 16px; background: #ffffff; }
			.dnt-ss-footer-bar {
				background: #ffffff;
				border: 1px solid #e2e8f0;
				border-radius: 12px;
				padding: 14px 20px;
				display: flex;
				align-items: center;
				justify-content: space-between;
				flex-wrap: wrap;
				gap: 12px;
				width: 100%;
				position: relative;
				z-index: 5;
				box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
			}
			.dnt-ss-footer-hint { color: #64748b; font-size: 12.5px; }
			@media screen and (max-width: 1200px) {
				.dnt-ss-switch-grid, .dnt-ss-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
			}
			@media screen and (max-width: 960px) {
				body.appearance_page_devnahian-school-settings #wpcontent {
					margin-left: 36px !important;
					width: calc(100% - 36px) !important;
					max-width: calc(100% - 36px) !important;
				}
				.dnt-ss-workspace { grid-template-columns: 1fr; }
				.dnt-ss-sidebar-nav { position: static; flex-direction: row; flex-wrap: wrap; }
				.dnt-ss-nav-label { display: none; }
				.dnt-ss-tab-btn { width: auto; }
				.dnt-ss-switch-grid, .dnt-ss-switch-grid-2, .dnt-ss-grid-2, .dnt-ss-grid-3 { grid-template-columns: 1fr; }
			}
			@media screen and (max-width: 782px) {
				body.appearance_page_devnahian-school-settings { padding-top: 0 !important; }
				body.appearance_page_devnahian-school-settings #wpcontent,
				body.appearance_page_devnahian-school-settings.folded #wpcontent {
					margin-left: 0 !important;
					width: 100% !important;
					max-width: 100% !important;
					padding-left: 12px !important;
					padding-right: 12px !important;
				}
			}
		';
		wp_add_inline_style( 'wp-admin', $admin_css );

		$media_title = esc_js( __( 'ছবি নির্বাচন করুন', 'devnahian-school-website' ) );
		$media_btn   = esc_js( __( 'ছবি ব্যবহার করুন', 'devnahian-school-website' ) );
		$no_img_text = esc_js( __( 'কোনো ছবি নির্বাচিত নেই', 'devnahian-school-website' ) );
		$saving_text = esc_js( __( 'সংরক্ষণ হচ্ছে...', 'devnahian-school-website' ) );

		$admin_js = "
			jQuery(document).ready(function($) {
				function applyLanguageModeVisibility() {
					var mode = $('input[name=\"language_mode\"]:checked').val() || 'both';

					if (mode === 'bn_only') {
						$('input[name=\"default_language\"][value=\"bn\"]').prop('checked', true);
						$('input[name=\"default_language\"][value=\"en\"]').prop('disabled', true);
					} else if (mode === 'en_only') {
						$('input[name=\"default_language\"][value=\"en\"]').prop('checked', true);
						$('input[name=\"default_language\"][value=\"bn\"]').prop('disabled', true);
					} else {
						$('input[name=\"default_language\"]').prop('disabled', false);
					}

					$('.dnt-mode-switch-card').removeClass('is-active');
					$('input[name=\"language_mode\"]:checked').closest('.dnt-mode-switch-card').addClass('is-active');

					$('.dnt-default-switch-card').removeClass('is-active');
					$('input[name=\"default_language\"]:checked').closest('.dnt-default-switch-card').addClass('is-active');

					$('.dnt-lang-box-bn').toggle(mode !== 'en_only');
					$('.dnt-lang-box-en').toggle(mode !== 'bn_only');

					$('.dnt-ss-grid-2').each(function() {
						var grid = $(this);
						var visibleCols = grid.children('.dnt-lang-box:visible').length;
						grid.toggleClass('is-single-col', visibleCols === 1);
					});
				}

				applyLanguageModeVisibility();

				$(document).on('change', 'input[name=\"language_mode\"], input[name=\"default_language\"]', function() {
					applyLanguageModeVisibility();
				});

				$(document).on('click', '.dnt-ss-alert-close', function(e) {
					e.preventDefault();
					$(this).closest('.dnt-ss-alert').fadeOut(180, function() {
						$(this).remove();
					});
				});

				$('.dnt-ss-tab-btn').on('click', function(e) {
					e.preventDefault();
					var tab = $(this).data('tab');
					$('#dnt_active_tab').val(tab);
					$('.dnt-ss-tab-btn').removeClass('is-active');
					$(this).addClass('is-active');
					$('.dnt-tab-section').hide();
					$('.dnt-tab-section[data-section=\"' + tab + '\"]').fadeIn(150, function() {
						applyLanguageModeVisibility();
					});
				});

				$(document).on('click', '.dnt-ss-page-head', function(e) {
					e.preventDefault();
					var head = $(this);
					var body = head.next('.dnt-ss-page-body');
					head.toggleClass('is-open');
					body.slideToggle(180, function() {
						applyLanguageModeVisibility();
					});
				});

				function prepareAndSubmitSchoolSettings() {
					var form = document.getElementById('dnt-school-settings-form');
					if (!form) {
						return;
					}
					$('.dnt-ss-page-accordion').each(function() {
						var acc = $(this);
						var hasVal = false;
						acc.find('input').each(function() {
							if ($.trim($(this).val()) !== '') {
								hasVal = true;
							}
						});
						if (!hasVal && acc.attr('data-configured') !== '1') {
							acc.find('input').prop('disabled', true);
						}
					});
					$('#dnt_save_settings_btn').prop('disabled', true).find('.dnt-save-btn-label').text('" . $saving_text . "');
					HTMLFormElement.prototype.submit.call(form);
				}

				$('#dnt_save_settings_btn').on('click', function(e) {
					e.preventDefault();
					prepareAndSubmitSchoolSettings();
				});

				$(document).on('input change', '.dnt-color-picker', function() {
					$($(this).data('hex')).val($(this).val());
				});
				$(document).on('input change', '.dnt-color-hex', function() {
					var val = $(this).val();
					if (/^#[0-9A-Fa-f]{6}$/.test(val)) {
						$($(this).data('picker')).val(val);
					}
				});

				$(document).on('click', '.dnt-media-btn', function(e) {
					e.preventDefault();
					if (typeof wp === 'undefined' || !wp.media) {
						return;
					}
					var btn = $(this);
					var input = $(btn.data('target'));
					var preview = $(btn.data('preview'));
					var removeBtn = $(btn.data('remove'));
					var frame = wp.media({
						title: '" . $media_title . "',
						button: { text: '" . $media_btn . "' },
						library: { type: 'image' },
						multiple: false
					});
					frame.on('select', function() {
						var att = frame.state().get('selection').first().toJSON();
						if (att && att.url) {
							input.val(att.url);
							preview.html('<img src=\"' + att.url + '\" alt=\"\">');
							removeBtn.css('display', 'inline-flex');
						}
					});
					frame.open();
				});

				$(document).on('click', '.dnt-media-remove-btn', function(e) {
					e.preventDefault();
					var btn = $(this);
					var input = $(btn.data('target'));
					var preview = $(btn.data('preview'));
					input.val('');
					preview.html('<span>" . $no_img_text . "</span>');
					btn.hide();
				});
			});
		";
		wp_add_inline_script( 'jquery', $admin_js );
	}
	add_action( 'admin_enqueue_scripts', 'devnahian_enqueue_school_settings_assets' );
}

if ( ! function_exists( 'devnahian_render_appearance_school_settings_page' ) ) {
	/**
	 * Render the Appearance -> School Settings admin page.
	 */
	function devnahian_render_appearance_school_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'devnahian-school-website' ) );
		}

		$status_param = isset( $_GET['dnt_ss_status'] ) ? sanitize_key( wp_unslash( $_GET['dnt_ss_status'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$updated      = ( 'saved' === $status_param );
		$error        = ( 'nonce_error' === $status_param )
			? __( 'নিরাপত্তা যাচাই ব্যর্থ হয়েছে। অনুগ্রহ করে পেজটি রিলোড করে আবার সংরক্ষণ করুন।', 'devnahian-school-website' )
			: '';

		$allowed_tabs = array( 'general', 'contact', 'media', 'header', 'pages', 'social', 'custom_code' );
		$current_tab  = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'general'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! in_array( $current_tab, $allowed_tabs, true ) ) {
			$current_tab = 'general';
		}

		$settings         = devnahian_get_theme_school_settings();
		$active_lang_mode = isset( $settings['language_mode'] ) ? (string) $settings['language_mode'] : 'both';
		$active_def_lang  = isset( $settings['default_language'] ) ? (string) $settings['default_language'] : 'bn';
		$page_breadcrumbs = isset( $settings['page_breadcrumbs'] ) && is_array( $settings['page_breadcrumbs'] ) ? $settings['page_breadcrumbs'] : array();
		$all_pages        = get_pages(
			array(
				'sort_column' => 'menu_order,post_title',
				'sort_order'  => 'ASC',
				'post_status' => array( 'publish', 'draft', 'private' ),
			)
		);
		?>
		<div class="wrap dnt-ss-wrap">

			<?php if ( '' !== $error ) : ?>
				<div class="dnt-ss-alert dnt-ss-alert-error" role="alert">
					<div class="dnt-ss-alert-content">
						<span class="dnt-ss-alert-icon"><span class="dashicons dashicons-warning"></span></span>
						<span><?php echo esc_html( $error ); ?></span>
					</div>
					<button type="button" class="dnt-ss-alert-close" aria-label="<?php esc_attr_e( 'Close notice', 'devnahian-school-website' ); ?>">
						<span class="dashicons dashicons-no-alt"></span>
					</button>
				</div>
			<?php elseif ( $updated ) : ?>
				<div class="dnt-ss-alert dnt-ss-alert-success" role="status">
					<div class="dnt-ss-alert-content">
						<span class="dnt-ss-alert-icon"><span class="dashicons dashicons-yes"></span></span>
						<span><?php esc_html_e( 'স্কুল সেটিংস সফলভাবে সংরক্ষণ করা হয়েছে।', 'devnahian-school-website' ); ?></span>
					</div>
					<button type="button" class="dnt-ss-alert-close" aria-label="<?php esc_attr_e( 'Close notice', 'devnahian-school-website' ); ?>">
						<span class="dashicons dashicons-no-alt"></span>
					</button>
				</div>
			<?php endif; ?>

			<!-- HERO HEADER -->
			<div class="dnt-ss-hero">
				<div class="dnt-ss-hero-left">
					<div class="dnt-ss-hero-icon">
						<span class="dashicons dashicons-welcome-learn-more"></span>
					</div>
					<div>
						<h1><?php esc_html_e( 'প্রতিষ্ঠান সেটিংস (School Settings)', 'devnahian-school-website' ); ?></h1>
						<p><?php esc_html_e( 'ওয়েবসাইটের ভাষা মোড, ডিফল্ট ভাষা, ব্র্যান্ডিং, হেডার, যোগাযোগ, পেইজ ব্রেডক্রাম্ব এবং ফুটার এখান থেকে পরিচালনা করুন।', 'devnahian-school-website' ); ?></p>
					</div>
				</div>
				<span class="dnt-ss-badge">
					<span class="dashicons dashicons-translation"></span>
					<span>
						<?php
						if ( 'bn_only' === $active_lang_mode ) {
							esc_html_e( 'Mode: শুধু বাংলা (Bangla Only)', 'devnahian-school-website' );
						} elseif ( 'en_only' === $active_lang_mode ) {
							esc_html_e( 'Mode: শুধু ইংরেজি (English Only)', 'devnahian-school-website' );
						} else {
							printf(
								/* translators: %s: default language label */
								esc_html__( 'Mode: বাংলা & English (Default: %s)', 'devnahian-school-website' ),
								'en' === $active_def_lang ? 'EN' : 'BN'
							);
						}
						?>
					</span>
				</span>
			</div>

			<form id="dnt-school-settings-form" method="post" action="<?php echo esc_url( admin_url( 'themes.php?page=devnahian-school-settings' ) ); ?>" novalidate>
				<?php wp_nonce_field( 'devnahian_theme_school_settings_action', 'devnahian_theme_school_nonce' ); ?>
				<input type="hidden" name="devnahian_save_theme_school_settings" value="1">
				<input type="hidden" id="dnt_active_tab" name="dnt_active_tab" value="<?php echo esc_attr( $current_tab ); ?>">

				<div class="dnt-ss-workspace">

					<!-- LEFT VERTICAL NAVIGATION COLUMN -->
					<aside class="dnt-ss-sidebar-nav" aria-label="<?php esc_attr_e( 'School Settings Sections', 'devnahian-school-website' ); ?>">
						<div class="dnt-ss-nav-label"><?php esc_html_e( 'সেটিংস মেনু', 'devnahian-school-website' ); ?></div>

						<button type="button" class="dnt-ss-tab-btn <?php echo 'general' === $current_tab ? 'is-active' : ''; ?>" data-tab="general">
							<span class="dashicons dashicons-admin-home"></span>
							<span><?php esc_html_e( 'মৌলিক তথ্য ও ভাষা', 'devnahian-school-website' ); ?></span>
						</button>
						<button type="button" class="dnt-ss-tab-btn <?php echo 'contact' === $current_tab ? 'is-active' : ''; ?>" data-tab="contact">
							<span class="dashicons dashicons-phone"></span>
							<span><?php esc_html_e( 'যোগাযোগ ও ঠিকানা', 'devnahian-school-website' ); ?></span>
						</button>
						<button type="button" class="dnt-ss-tab-btn <?php echo 'media' === $current_tab ? 'is-active' : ''; ?>" data-tab="media">
							<span class="dashicons dashicons-art"></span>
							<span><?php esc_html_e( 'লোগো ও ব্র্যান্ডিং', 'devnahian-school-website' ); ?></span>
						</button>
						<button type="button" class="dnt-ss-tab-btn <?php echo 'header' === $current_tab ? 'is-active' : ''; ?>" data-tab="header">
							<span class="dashicons dashicons-megaphone"></span>
							<span><?php esc_html_e( 'হেডার ও নোটিশ টিকার', 'devnahian-school-website' ); ?></span>
						</button>
						<button type="button" class="dnt-ss-tab-btn <?php echo 'pages' === $current_tab ? 'is-active' : ''; ?>" data-tab="pages">
							<span class="dashicons dashicons-admin-page"></span>
							<span><?php esc_html_e( 'পেইজেস (Pages)', 'devnahian-school-website' ); ?></span>
						</button>
						<button type="button" class="dnt-ss-tab-btn <?php echo 'social' === $current_tab ? 'is-active' : ''; ?>" data-tab="social">
							<span class="dashicons dashicons-share"></span>
							<span><?php esc_html_e( 'সোশ্যাল ও ফুটার', 'devnahian-school-website' ); ?></span>
						</button>
						<button type="button" class="dnt-ss-tab-btn <?php echo 'custom_code' === $current_tab ? 'is-active' : ''; ?>" data-tab="custom_code">
							<span class="dashicons dashicons-editor-code"></span>
							<span><?php esc_html_e( 'কাস্টম CSS / JS', 'devnahian-school-website' ); ?></span>
						</button>
					</aside>

					<!-- RIGHT FULL-WIDTH CONTENT AREA -->
					<div class="dnt-ss-main-area">

						<!-- TAB 1: GENERAL INFO, SITE LANGUAGE MODE & DEFAULT LANGUAGE -->
						<div class="dnt-tab-section" data-section="general" style="<?php echo 'general' !== $current_tab ? 'display:none;' : ''; ?>">
							<div class="dnt-ss-card">
								<h3 class="dnt-ss-card-title">
									<span class="dashicons dashicons-translation"></span>
									<span><?php esc_html_e( 'সাইটের ভাষা মোড (Site Language Mode)', 'devnahian-school-website' ); ?></span>
								</h3>
								<div class="dnt-ss-switch-grid">
									<label class="dnt-ss-switch-card dnt-mode-switch-card <?php echo 'both' === $active_lang_mode ? 'is-active' : ''; ?>">
										<div class="dnt-ss-switch-info">
											<span class="dnt-ss-switch-title"><?php esc_html_e( 'উভয় ভাষা (বাংলা + English)', 'devnahian-school-website' ); ?></span>
											<p class="dnt-ss-switch-desc"><?php esc_html_e( 'ল্যাঙ্গুয়েজ সুইচার চালু থাকবে এবং উভয় ভাষার ফিল্ড দেখাবে।', 'devnahian-school-website' ); ?></p>
										</div>
										<span class="dnt-toggle-switch">
											<input type="radio" name="language_mode" value="both" <?php checked( $active_lang_mode, 'both' ); ?>>
											<span class="dnt-toggle-slider"></span>
										</span>
									</label>

									<label class="dnt-ss-switch-card dnt-mode-switch-card <?php echo 'bn_only' === $active_lang_mode ? 'is-active' : ''; ?>">
										<div class="dnt-ss-switch-info">
											<span class="dnt-ss-switch-title"><?php esc_html_e( 'শুধু বাংলা (Bangla Only)', 'devnahian-school-website' ); ?></span>
											<p class="dnt-ss-switch-desc"><?php esc_html_e( 'শুধু বাংলা চলবে; সুইচার ও English ফিল্ড লুকানো থাকবে।', 'devnahian-school-website' ); ?></p>
										</div>
										<span class="dnt-toggle-switch">
											<input type="radio" name="language_mode" value="bn_only" <?php checked( $active_lang_mode, 'bn_only' ); ?>>
											<span class="dnt-toggle-slider"></span>
										</span>
									</label>

									<label class="dnt-ss-switch-card dnt-mode-switch-card <?php echo 'en_only' === $active_lang_mode ? 'is-active' : ''; ?>">
										<div class="dnt-ss-switch-info">
											<span class="dnt-ss-switch-title"><?php esc_html_e( 'শুধু ইংরেজি (English Only)', 'devnahian-school-website' ); ?></span>
											<p class="dnt-ss-switch-desc"><?php esc_html_e( 'শুধু English চলবে; সুইচার ও বাংলা ফিল্ড লুকানো থাকবে।', 'devnahian-school-website' ); ?></p>
										</div>
										<span class="dnt-toggle-switch">
											<input type="radio" name="language_mode" value="en_only" <?php checked( $active_lang_mode, 'en_only' ); ?>>
											<span class="dnt-toggle-slider"></span>
										</span>
									</label>
								</div>

								<h3 class="dnt-ss-card-title" style="margin-top:22px;">
									<span class="dashicons dashicons-admin-site-alt3"></span>
									<span><?php esc_html_e( 'ডিফল্ট ভাষা নির্বাচন (Default Language)', 'devnahian-school-website' ); ?></span>
								</h3>
								<div class="dnt-ss-switch-grid-2">
									<label class="dnt-ss-switch-card dnt-default-switch-card <?php echo 'bn' === $active_def_lang ? 'is-active' : ''; ?>">
										<div class="dnt-ss-switch-info">
											<span class="dnt-ss-switch-title"><?php esc_html_e( 'বাংলা (Default BN)', 'devnahian-school-website' ); ?></span>
											<p class="dnt-ss-switch-desc"><?php esc_html_e( 'ভিজিটর প্রথমবার সাইটে এলে ডিফল্টভাবে বাংলা ভাষায় ওয়েবসাইট লোড হবে।', 'devnahian-school-website' ); ?></p>
										</div>
										<span class="dnt-toggle-switch">
											<input type="radio" name="default_language" value="bn" <?php checked( $active_def_lang, 'bn' ); ?>>
											<span class="dnt-toggle-slider"></span>
										</span>
									</label>

									<label class="dnt-ss-switch-card dnt-default-switch-card <?php echo 'en' === $active_def_lang ? 'is-active' : ''; ?>">
										<div class="dnt-ss-switch-info">
											<span class="dnt-ss-switch-title"><?php esc_html_e( 'English (Default EN)', 'devnahian-school-website' ); ?></span>
											<p class="dnt-ss-switch-desc"><?php esc_html_e( 'ভিজিটর প্রথমবার সাইটে এলে ডিফল্টভাবে English ভাষায় ওয়েবসাইট লোড হবে।', 'devnahian-school-website' ); ?></p>
										</div>
										<span class="dnt-toggle-switch">
											<input type="radio" name="default_language" value="en" <?php checked( $active_def_lang, 'en' ); ?>>
											<span class="dnt-toggle-slider"></span>
										</span>
									</label>
								</div>
							</div>

							<div class="dnt-ss-card">
								<h3 class="dnt-ss-card-title">
									<span class="dashicons dashicons-building"></span>
									<span><?php esc_html_e( 'প্রতিষ্ঠানের পরিচিতি, EIIN, স্থাপিত ও স্লোগান', 'devnahian-school-website' ); ?></span>
								</h3>
								<div class="dnt-ss-grid-2">
									<div class="dnt-ss-lang-box dnt-lang-box-bn" style="<?php echo 'en_only' === $active_lang_mode ? 'display:none;' : ''; ?>">
										<span class="dnt-ss-lang-pill dnt-ss-lang-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
										<div class="dnt-ss-field">
											<label for="dnt_school_name_bn"><?php esc_html_e( 'প্রতিষ্ঠানের নাম (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" id="dnt_school_name_bn" name="school_name_bn" value="<?php echo esc_attr( $settings['school_name_bn'] ); ?>">
										</div>
										<div class="dnt-ss-field">
											<label for="dnt_school_tagline_bn"><?php esc_html_e( 'ট্যাগলাইন / স্লোগান (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" id="dnt_school_tagline_bn" name="school_tagline_bn" value="<?php echo esc_attr( $settings['school_tagline_bn'] ); ?>">
										</div>
										<div class="dnt-ss-grid-2">
											<div class="dnt-ss-field">
												<label for="dnt_eiin_number_bn"><?php esc_html_e( 'EIIN নম্বর (বাংলা)', 'devnahian-school-website' ); ?></label>
												<input type="text" id="dnt_eiin_number_bn" name="eiin_number_bn" value="<?php echo esc_attr( $settings['eiin_number_bn'] ); ?>">
											</div>
											<div class="dnt-ss-field">
												<label for="dnt_established_bn"><?php esc_html_e( 'স্থাপিত (বাংলা)', 'devnahian-school-website' ); ?></label>
												<input type="text" id="dnt_established_bn" name="established_bn" value="<?php echo esc_attr( $settings['established_bn'] ); ?>">
											</div>
										</div>
										<div class="dnt-ss-field">
											<label for="dnt_about_text_bn"><?php esc_html_e( 'আমাদের সম্পর্কে — ফুটার (বাংলা)', 'devnahian-school-website' ); ?></label>
											<textarea id="dnt_about_text_bn" name="about_text_bn" rows="4"><?php echo esc_textarea( $settings['about_text_bn'] ); ?></textarea>
										</div>
									</div>

									<div class="dnt-ss-lang-box dnt-lang-box-en" style="<?php echo 'bn_only' === $active_lang_mode ? 'display:none;' : ''; ?>">
										<span class="dnt-ss-lang-pill dnt-ss-lang-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
										<div class="dnt-ss-field">
											<label for="dnt_school_name_en"><?php esc_html_e( 'Institution Name (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" id="dnt_school_name_en" name="school_name_en" value="<?php echo esc_attr( $settings['school_name_en'] ); ?>">
										</div>
										<div class="dnt-ss-field">
											<label for="dnt_school_tagline_en"><?php esc_html_e( 'Tagline / Slogan (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" id="dnt_school_tagline_en" name="school_tagline_en" value="<?php echo esc_attr( $settings['school_tagline_en'] ); ?>">
										</div>
										<div class="dnt-ss-grid-2">
											<div class="dnt-ss-field">
												<label for="dnt_eiin_number_en"><?php esc_html_e( 'EIIN Number (English)', 'devnahian-school-website' ); ?></label>
												<input type="text" id="dnt_eiin_number_en" name="eiin_number_en" value="<?php echo esc_attr( $settings['eiin_number_en'] ); ?>">
											</div>
											<div class="dnt-ss-field">
												<label for="dnt_established_en"><?php esc_html_e( 'Established Year (English)', 'devnahian-school-website' ); ?></label>
												<input type="text" id="dnt_established_en" name="established_en" value="<?php echo esc_attr( $settings['established_en'] ); ?>">
											</div>
										</div>
										<div class="dnt-ss-field">
											<label for="dnt_about_text_en"><?php esc_html_e( 'About Us — Footer (English)', 'devnahian-school-website' ); ?></label>
											<textarea id="dnt_about_text_en" name="about_text_en" rows="4"><?php echo esc_textarea( $settings['about_text_en'] ); ?></textarea>
										</div>
									</div>
								</div>
							</div>
						</div>

						<!-- TAB 2: CONTACT & ADDRESS -->
						<div class="dnt-tab-section" data-section="contact" style="<?php echo 'contact' !== $current_tab ? 'display:none;' : ''; ?>">
							<div class="dnt-ss-card">
								<h3 class="dnt-ss-card-title">
									<span class="dashicons dashicons-email-alt"></span>
									<span><?php esc_html_e( 'ইমেইল ও গুগল ম্যাপ (Common)', 'devnahian-school-website' ); ?></span>
								</h3>
								<div class="dnt-ss-grid-2">
									<div class="dnt-ss-field">
										<label for="dnt_email"><?php esc_html_e( 'প্রাথমিক ইমেইল (Primary Email)', 'devnahian-school-website' ); ?></label>
										<input type="email" id="dnt_email" name="email" value="<?php echo esc_attr( $settings['email'] ); ?>">
									</div>
									<div class="dnt-ss-field">
										<label for="dnt_secondary_email"><?php esc_html_e( 'অতিরিক্ত ইমেইল (Secondary Email)', 'devnahian-school-website' ); ?></label>
										<input type="email" id="dnt_secondary_email" name="secondary_email" value="<?php echo esc_attr( $settings['secondary_email'] ); ?>">
									</div>
								</div>
								<div class="dnt-ss-field" style="margin-top: 14px;">
									<label for="dnt_map_embed_url"><?php esc_html_e( 'Google Map Embed URL (Contact পেজের ম্যাপের জন্য)', 'devnahian-school-website' ); ?></label>
									<input type="url" id="dnt_map_embed_url" name="map_embed_url" value="<?php echo esc_url( $settings['map_embed_url'] ); ?>">
								</div>
							</div>

							<div class="dnt-ss-card">
								<h3 class="dnt-ss-card-title">
									<span class="dashicons dashicons-location"></span>
									<span><?php esc_html_e( 'ফোন, হটলাইন, ঠিকানা ও অফিস সময়সূচি (বাংলা ও English)', 'devnahian-school-website' ); ?></span>
								</h3>
								<div class="dnt-ss-grid-2">
									<div class="dnt-ss-lang-box dnt-lang-box-bn" style="<?php echo 'en_only' === $active_lang_mode ? 'display:none;' : ''; ?>">
										<span class="dnt-ss-lang-pill dnt-ss-lang-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
										<div class="dnt-ss-field">
											<label for="dnt_phone_bn"><?php esc_html_e( 'ফোন নম্বর — টপবার ও কন্টাক্ট (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" id="dnt_phone_bn" name="phone_bn" value="<?php echo esc_attr( $settings['phone_bn'] ); ?>">
										</div>
										<div class="dnt-ss-field">
											<label for="dnt_hotline_bn"><?php esc_html_e( 'হটলাইন — ফুটার (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" id="dnt_hotline_bn" name="hotline_bn" value="<?php echo esc_attr( $settings['hotline_bn'] ); ?>">
										</div>
										<div class="dnt-ss-field">
											<label for="dnt_address_bn"><?php esc_html_e( 'প্রতিষ্ঠানের ঠিকানা (বাংলা)', 'devnahian-school-website' ); ?></label>
											<textarea id="dnt_address_bn" name="address_bn" rows="3"><?php echo esc_textarea( $settings['address_bn'] ); ?></textarea>
										</div>
										<div class="dnt-ss-field">
											<label for="dnt_office_hours_bn"><?php esc_html_e( 'অফিস সময়সূচি (বাংলা)', 'devnahian-school-website' ); ?></label>
											<textarea id="dnt_office_hours_bn" name="office_hours_bn" rows="2"><?php echo esc_textarea( $settings['office_hours_bn'] ); ?></textarea>
										</div>
									</div>

									<div class="dnt-ss-lang-box dnt-lang-box-en" style="<?php echo 'bn_only' === $active_lang_mode ? 'display:none;' : ''; ?>">
										<span class="dnt-ss-lang-pill dnt-ss-lang-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
										<div class="dnt-ss-field">
											<label for="dnt_phone_en"><?php esc_html_e( 'Phone Number — Topbar & Contact (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" id="dnt_phone_en" name="phone_en" value="<?php echo esc_attr( $settings['phone_en'] ); ?>">
										</div>
										<div class="dnt-ss-field">
											<label for="dnt_hotline_en"><?php esc_html_e( 'Hotline — Footer (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" id="dnt_hotline_en" name="hotline_en" value="<?php echo esc_attr( $settings['hotline_en'] ); ?>">
										</div>
										<div class="dnt-ss-field">
											<label for="dnt_address_en"><?php esc_html_e( 'Institution Address (English)', 'devnahian-school-website' ); ?></label>
											<textarea id="dnt_address_en" name="address_en" rows="3"><?php echo esc_textarea( $settings['address_en'] ); ?></textarea>
										</div>
										<div class="dnt-ss-field">
											<label for="dnt_office_hours_en"><?php esc_html_e( 'Office Hours (English)', 'devnahian-school-website' ); ?></label>
											<textarea id="dnt_office_hours_en" name="office_hours_en" rows="2"><?php echo esc_textarea( $settings['office_hours_en'] ); ?></textarea>
										</div>
									</div>
								</div>
							</div>
						</div>

						<!-- TAB 3: LOGO & BRANDING -->
						<div class="dnt-tab-section" data-section="media" style="<?php echo 'media' !== $current_tab ? 'display:none;' : ''; ?>">
							<div class="dnt-ss-card">
								<h3 class="dnt-ss-card-title">
									<span class="dashicons dashicons-images-alt2"></span>
									<span><?php esc_html_e( 'প্রতিষ্ঠানের লোগো ও ফ্যাভিকন (Logo & Favicon)', 'devnahian-school-website' ); ?></span>
								</h3>

								<div class="dnt-ss-grid-2">
									<div class="dnt-ss-field">
										<label for="dnt_logo_url"><?php esc_html_e( 'স্কুল লোগো (School Logo)', 'devnahian-school-website' ); ?></label>
										<div class="dnt-ss-media-box">
											<div class="dnt-ss-media-preview" id="dnt_logo_preview">
												<?php if ( ! empty( $settings['logo_url'] ) ) : ?>
													<img src="<?php echo esc_url( $settings['logo_url'] ); ?>" alt="<?php esc_attr_e( 'Logo Preview', 'devnahian-school-website' ); ?>">
												<?php else : ?>
													<span><?php esc_html_e( 'কোনো ছবি নির্বাচিত নেই', 'devnahian-school-website' ); ?></span>
												<?php endif; ?>
											</div>
											<div class="dnt-ss-media-controls">
												<input type="url" id="dnt_logo_url" name="logo_url" value="<?php echo esc_url( $settings['logo_url'] ); ?>" readonly>
												<div class="dnt-ss-btn-group">
													<button type="button" class="button dnt-ss-btn-primary dnt-media-btn" data-target="#dnt_logo_url" data-preview="#dnt_logo_preview" data-remove="#dnt_logo_remove">
														<span class="dashicons dashicons-upload"></span>
														<span><?php esc_html_e( 'লোগো নির্বাচন', 'devnahian-school-website' ); ?></span>
													</button>
													<button type="button" class="button dnt-ss-btn-danger dnt-media-remove-btn" id="dnt_logo_remove" data-target="#dnt_logo_url" data-preview="#dnt_logo_preview" style="<?php echo empty( $settings['logo_url'] ) ? 'display:none;' : ''; ?>">
														<span class="dashicons dashicons-trash"></span>
														<span><?php esc_html_e( 'সরান', 'devnahian-school-website' ); ?></span>
													</button>
												</div>
											</div>
										</div>
									</div>

									<div class="dnt-ss-field">
										<label for="dnt_favicon_url"><?php esc_html_e( 'ব্রাউজার ফ্যাভিকন (Favicon / Site Icon)', 'devnahian-school-website' ); ?></label>
										<div class="dnt-ss-media-box">
											<div class="dnt-ss-media-preview" id="dnt_favicon_preview">
												<?php if ( ! empty( $settings['favicon_url'] ) ) : ?>
													<img src="<?php echo esc_url( $settings['favicon_url'] ); ?>" alt="<?php esc_attr_e( 'Favicon Preview', 'devnahian-school-website' ); ?>">
												<?php else : ?>
													<span><?php esc_html_e( 'কোনো ছবি নির্বাচিত নেই', 'devnahian-school-website' ); ?></span>
												<?php endif; ?>
											</div>
											<div class="dnt-ss-media-controls">
												<input type="url" id="dnt_favicon_url" name="favicon_url" value="<?php echo esc_url( $settings['favicon_url'] ); ?>" readonly>
												<div class="dnt-ss-btn-group">
													<button type="button" class="button dnt-ss-btn-primary dnt-media-btn" data-target="#dnt_favicon_url" data-preview="#dnt_favicon_preview" data-remove="#dnt_favicon_remove">
														<span class="dashicons dashicons-upload"></span>
														<span><?php esc_html_e( 'ফ্যাভিকন নির্বাচন', 'devnahian-school-website' ); ?></span>
													</button>
													<button type="button" class="button dnt-ss-btn-danger dnt-media-remove-btn" id="dnt_favicon_remove" data-target="#dnt_favicon_url" data-preview="#dnt_favicon_preview" style="<?php echo empty( $settings['favicon_url'] ) ? 'display:none;' : ''; ?>">
														<span class="dashicons dashicons-trash"></span>
														<span><?php esc_html_e( 'সরান', 'devnahian-school-website' ); ?></span>
													</button>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="dnt-ss-card">
								<h3 class="dnt-ss-card-title">
									<span class="dashicons dashicons-art"></span>
									<span><?php esc_html_e( 'থিম ব্র্যান্ড কালার (Brand Color Palette)', 'devnahian-school-website' ); ?></span>
								</h3>
								<div class="dnt-ss-grid-2">
									<div class="dnt-ss-field">
										<label for="dnt_primary_color_picker"><?php esc_html_e( 'প্রাইমারি কালার (Primary Theme Color)', 'devnahian-school-website' ); ?></label>
										<div class="dnt-ss-color-row">
											<input type="color" id="dnt_primary_color_picker" class="dnt-color-picker" data-hex="#dnt_primary_color" value="<?php echo esc_attr( $settings['primary_color'] ); ?>">
											<input type="text" id="dnt_primary_color" class="dnt-color-hex" data-picker="#dnt_primary_color_picker" name="primary_color" value="<?php echo esc_attr( $settings['primary_color'] ); ?>">
										</div>
									</div>
									<div class="dnt-ss-field">
										<label for="dnt_accent_color_picker"><?php esc_html_e( 'অ্যাকসেন্ট কালার (Accent / Secondary Color)', 'devnahian-school-website' ); ?></label>
										<div class="dnt-ss-color-row">
											<input type="color" id="dnt_accent_color_picker" class="dnt-color-picker" data-hex="#dnt_accent_color" value="<?php echo esc_attr( $settings['accent_color'] ); ?>">
											<input type="text" id="dnt_accent_color" class="dnt-color-hex" data-picker="#dnt_accent_color_picker" name="accent_color" value="<?php echo esc_attr( $settings['accent_color'] ); ?>">
										</div>
									</div>
								</div>
							</div>
						</div>

						<!-- TAB 4: HEADER & NOTICE TICKER -->
						<div class="dnt-tab-section" data-section="header" style="<?php echo 'header' !== $current_tab ? 'display:none;' : ''; ?>">
							<div class="dnt-ss-card">
								<h3 class="dnt-ss-card-title">
									<span class="dashicons dashicons-megaphone"></span>
									<span><?php esc_html_e( 'সর্বশেষ খবর টিকার সেটিংস (News Ticker Settings)', 'devnahian-school-website' ); ?></span>
								</h3>
								<div class="dnt-ss-switch-grid-2" style="margin-bottom:16px;">
									<label class="dnt-ss-switch-card <?php echo '1' === (string) $settings['enable_ticker'] ? 'is-active' : ''; ?>">
										<div class="dnt-ss-switch-info">
											<span class="dnt-ss-switch-title"><?php esc_html_e( 'নিউজ টিকার প্রদর্শন করুন', 'devnahian-school-website' ); ?></span>
											<p class="dnt-ss-switch-desc"><?php esc_html_e( 'হোম পেজে চলমান সর্বশেষ নোটিশ টিকার চালু বা বন্ধ করুন।', 'devnahian-school-website' ); ?></p>
										</div>
										<span class="dnt-toggle-switch">
											<input type="checkbox" name="enable_ticker" value="1" <?php checked( (string) $settings['enable_ticker'], '1' ); ?>>
											<span class="dnt-toggle-slider"></span>
										</span>
									</label>

									<div class="dnt-ss-field" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:12px 14px;">
										<label for="dnt_ticker_speed"><?php esc_html_e( 'টিকার স্ক্রল গতি (সেকেন্ড — যত কম তত দ্রুত)', 'devnahian-school-website' ); ?></label>
										<input type="number" id="dnt_ticker_speed" name="ticker_speed" min="5" max="120" value="<?php echo esc_attr( $settings['ticker_speed'] ); ?>">
									</div>
								</div>

								<div class="dnt-ss-grid-2">
									<div class="dnt-ss-lang-box dnt-lang-box-bn" style="<?php echo 'en_only' === $active_lang_mode ? 'display:none;' : ''; ?>">
										<span class="dnt-ss-lang-pill dnt-ss-lang-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
										<div class="dnt-ss-field">
											<label for="dnt_ticker_label_bn"><?php esc_html_e( 'টিকার ব্যাজ শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" id="dnt_ticker_label_bn" name="ticker_label_bn" value="<?php echo esc_attr( $settings['ticker_label_bn'] ); ?>">
										</div>
									</div>
									<div class="dnt-ss-lang-box dnt-lang-box-en" style="<?php echo 'bn_only' === $active_lang_mode ? 'display:none;' : ''; ?>">
										<span class="dnt-ss-lang-pill dnt-ss-lang-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
										<div class="dnt-ss-field">
											<label for="dnt_ticker_label_en"><?php esc_html_e( 'Ticker Badge Title (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" id="dnt_ticker_label_en" name="ticker_label_en" value="<?php echo esc_attr( $settings['ticker_label_en'] ); ?>">
										</div>
									</div>
								</div>
							</div>

							<div class="dnt-ss-card">
								<h3 class="dnt-ss-card-title">
									<span class="dashicons dashicons-external"></span>
									<span><?php esc_html_e( 'হেডার অ্যাকশন বাটন (Header CTA Button)', 'devnahian-school-website' ); ?></span>
								</h3>
								<div class="dnt-ss-switch-grid-2" style="margin-bottom:16px;">
									<label class="dnt-ss-switch-card <?php echo '1' === (string) $settings['enable_header_cta'] ? 'is-active' : ''; ?>">
										<div class="dnt-ss-switch-info">
											<span class="dnt-ss-switch-title"><?php esc_html_e( 'হেডার CTA বাটন চালু রাখুন', 'devnahian-school-website' ); ?></span>
											<p class="dnt-ss-switch-desc"><?php esc_html_e( 'হেডার/নেভবারে বিশেষ বাটন (যেমন: অনলাইন ভর্তি / লগইন) দেখান।', 'devnahian-school-website' ); ?></p>
										</div>
										<span class="dnt-toggle-switch">
											<input type="checkbox" name="enable_header_cta" value="1" <?php checked( (string) $settings['enable_header_cta'], '1' ); ?>>
											<span class="dnt-toggle-slider"></span>
										</span>
									</label>

									<div class="dnt-ss-field" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:12px 14px;">
										<label for="dnt_header_cta_url"><?php esc_html_e( 'বাটন লিংক (CTA Button URL)', 'devnahian-school-website' ); ?></label>
										<input type="url" id="dnt_header_cta_url" name="header_cta_url" value="<?php echo esc_url( $settings['header_cta_url'] ); ?>">
									</div>
								</div>

								<div class="dnt-ss-grid-2">
									<div class="dnt-ss-lang-box dnt-lang-box-bn" style="<?php echo 'en_only' === $active_lang_mode ? 'display:none;' : ''; ?>">
										<span class="dnt-ss-lang-pill dnt-ss-lang-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
										<div class="dnt-ss-field">
											<label for="dnt_header_cta_text_bn"><?php esc_html_e( 'বাটনের লেখা (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" id="dnt_header_cta_text_bn" name="header_cta_text_bn" value="<?php echo esc_attr( $settings['header_cta_text_bn'] ); ?>">
										</div>
									</div>
									<div class="dnt-ss-lang-box dnt-lang-box-en" style="<?php echo 'bn_only' === $active_lang_mode ? 'display:none;' : ''; ?>">
										<span class="dnt-ss-lang-pill dnt-ss-lang-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
										<div class="dnt-ss-field">
											<label for="dnt_header_cta_text_en"><?php esc_html_e( 'Button Label (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" id="dnt_header_cta_text_en" name="header_cta_text_en" value="<?php echo esc_attr( $settings['header_cta_text_en'] ); ?>">
										</div>
									</div>
								</div>
							</div>
						</div>

						<!-- TAB 5: DYNAMIC PAGES BREADCRUMB SETTINGS -->
						<div class="dnt-tab-section" data-section="pages" style="<?php echo 'pages' !== $current_tab ? 'display:none;' : ''; ?>">
							<div class="dnt-ss-card">
								<h3 class="dnt-ss-card-title">
									<span class="dashicons dashicons-admin-page"></span>
									<span><?php esc_html_e( 'সকল পেইজের ব্রেডক্রাম্ব সেটিংস (বাংলা ও English)', 'devnahian-school-website' ); ?></span>
								</h3>

								<?php if ( ! empty( $all_pages ) ) : ?>
									<?php
									foreach ( $all_pages as $page_obj ) :
										$pid     = (int) $page_obj->ID;
										$bc_item = isset( $page_breadcrumbs[ $pid ] ) && is_array( $page_breadcrumbs[ $pid ] ) ? $page_breadcrumbs[ $pid ] : array();
										$bg_val  = isset( $bc_item['bg_url'] ) ? $bc_item['bg_url'] : '';
										$t_bn    = isset( $bc_item['title_bn'] ) ? $bc_item['title_bn'] : '';
										$t_en    = isset( $bc_item['title_en'] ) ? $bc_item['title_en'] : '';
										$l_bn    = isset( $bc_item['label_bn'] ) ? $bc_item['label_bn'] : '';
										$l_en    = isset( $bc_item['label_en'] ) ? $bc_item['label_en'] : '';
										$has_cfg = ( '' !== $bg_val || '' !== $t_bn || '' !== $t_en || '' !== $l_bn || '' !== $l_en );
										?>
										<div class="dnt-ss-page-accordion" data-configured="<?php echo $has_cfg ? '1' : '0'; ?>">
											<button type="button" class="dnt-ss-page-head">
												<span class="dnt-ss-page-head-title">
													<span class="dashicons dashicons-media-default"></span>
													<span><?php echo esc_html( $page_obj->post_title ); ?></span>
													<span class="dnt-ss-page-slug">/<?php echo esc_html( $page_obj->post_name ); ?></span>
												</span>
												<span class="dnt-ss-page-status">
													<?php if ( $has_cfg ) : ?>
														<span style="color:#006a4e;font-weight:600;"><?php esc_html_e( 'কনফিগার করা আছে', 'devnahian-school-website' ); ?></span>
													<?php endif; ?>
													<span class="dashicons dashicons-arrow-down-alt2"></span>
												</span>
											</button>

											<div class="dnt-ss-page-body">
												<div class="dnt-ss-field">
													<label><?php esc_html_e( 'ব্রেডক্রাম্ব ব্যাকগ্রাউন্ড ছবি (Breadcrumb Background Image)', 'devnahian-school-website' ); ?></label>
													<div class="dnt-ss-media-box">
														<div class="dnt-ss-media-preview is-cover" id="dnt_pg_prev_<?php echo esc_attr( $pid ); ?>">
															<?php if ( '' !== $bg_val ) : ?>
																<img src="<?php echo esc_url( $bg_val ); ?>" alt="">
															<?php else : ?>
																<span><?php esc_html_e( 'কোনো ছবি নির্বাচিত নেই', 'devnahian-school-website' ); ?></span>
															<?php endif; ?>
														</div>
														<div class="dnt-ss-media-controls">
															<input type="url" id="dnt_pg_bg_<?php echo esc_attr( $pid ); ?>" name="page_breadcrumbs[<?php echo esc_attr( $pid ); ?>][bg_url]" value="<?php echo esc_url( $bg_val ); ?>" readonly>
															<div class="dnt-ss-btn-group">
																<button type="button" class="button dnt-ss-btn-primary dnt-media-btn" data-target="#dnt_pg_bg_<?php echo esc_attr( $pid ); ?>" data-preview="#dnt_pg_prev_<?php echo esc_attr( $pid ); ?>" data-remove="#dnt_pg_rem_<?php echo esc_attr( $pid ); ?>">
																	<span class="dashicons dashicons-upload"></span>
																	<span><?php esc_html_e( 'ছবি নির্বাচন / আপলোড করুন', 'devnahian-school-website' ); ?></span>
																</button>
																<button type="button" class="button dnt-ss-btn-danger dnt-media-remove-btn" id="dnt_pg_rem_<?php echo esc_attr( $pid ); ?>" data-target="#dnt_pg_bg_<?php echo esc_attr( $pid ); ?>" data-preview="#dnt_pg_prev_<?php echo esc_attr( $pid ); ?>" style="<?php echo '' === $bg_val ? 'display:none;' : ''; ?>">
																	<span class="dashicons dashicons-trash"></span>
																	<span><?php esc_html_e( 'ছবি সরান', 'devnahian-school-website' ); ?></span>
																</button>
															</div>
														</div>
													</div>
												</div>

												<div class="dnt-ss-grid-2" style="margin-top: 16px;">
													<div class="dnt-ss-lang-box dnt-lang-box-bn" style="<?php echo 'en_only' === $active_lang_mode ? 'display:none;' : ''; ?>">
														<span class="dnt-ss-lang-pill dnt-ss-lang-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
														<div class="dnt-ss-field">
															<label for="dnt_pg_tbn_<?php echo esc_attr( $pid ); ?>"><?php esc_html_e( 'ব্রেডক্রাম্ব ব্যানার শিরোনাম (বাংলা)', 'devnahian-school-website' ); ?></label>
															<input type="text" id="dnt_pg_tbn_<?php echo esc_attr( $pid ); ?>" name="page_breadcrumbs[<?php echo esc_attr( $pid ); ?>][title_bn]" value="<?php echo esc_attr( $t_bn ); ?>">
														</div>
														<div class="dnt-ss-field">
															<label for="dnt_pg_lbn_<?php echo esc_attr( $pid ); ?>"><?php esc_html_e( 'ব্রেডক্রাম্ব পাথ লেবেল (বাংলা)', 'devnahian-school-website' ); ?></label>
															<input type="text" id="dnt_pg_lbn_<?php echo esc_attr( $pid ); ?>" name="page_breadcrumbs[<?php echo esc_attr( $pid ); ?>][label_bn]" value="<?php echo esc_attr( $l_bn ); ?>">
														</div>
													</div>

													<div class="dnt-ss-lang-box dnt-lang-box-en" style="<?php echo 'bn_only' === $active_lang_mode ? 'display:none;' : ''; ?>">
														<span class="dnt-ss-lang-pill dnt-ss-lang-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
														<div class="dnt-ss-field">
															<label for="dnt_pg_ten_<?php echo esc_attr( $pid ); ?>"><?php esc_html_e( 'Breadcrumb Banner Title (English)', 'devnahian-school-website' ); ?></label>
															<input type="text" id="dnt_pg_ten_<?php echo esc_attr( $pid ); ?>" name="page_breadcrumbs[<?php echo esc_attr( $pid ); ?>][title_en]" value="<?php echo esc_attr( $t_en ); ?>">
														</div>
														<div class="dnt-ss-field">
															<label for="dnt_pg_len_<?php echo esc_attr( $pid ); ?>"><?php esc_html_e( 'Breadcrumb Path Label (English)', 'devnahian-school-website' ); ?></label>
															<input type="text" id="dnt_pg_len_<?php echo esc_attr( $pid ); ?>" name="page_breadcrumbs[<?php echo esc_attr( $pid ); ?>][label_en]" value="<?php echo esc_attr( $l_en ); ?>">
														</div>
													</div>
												</div>
											</div>
										</div>
									<?php endforeach; ?>
								<?php endif; ?>
							</div>
						</div>

						<!-- TAB 6: SOCIAL & FOOTER -->
						<div class="dnt-tab-section" data-section="social" style="<?php echo 'social' !== $current_tab ? 'display:none;' : ''; ?>">
							<div class="dnt-ss-card">
								<h3 class="dnt-ss-card-title">
									<span class="dashicons dashicons-networking"></span>
									<span><?php esc_html_e( 'সোশ্যাল মিডিয়া ও হোয়াটসঅ্যাপ লিংকসমূহ', 'devnahian-school-website' ); ?></span>
								</h3>
								<div class="dnt-ss-grid-3">
									<div class="dnt-ss-field">
										<label for="dnt_facebook_url"><?php esc_html_e( 'Facebook URL', 'devnahian-school-website' ); ?></label>
										<input type="url" id="dnt_facebook_url" name="facebook_url" value="<?php echo esc_url( $settings['facebook_url'] ); ?>">
									</div>
									<div class="dnt-ss-field">
										<label for="dnt_youtube_url"><?php esc_html_e( 'YouTube URL', 'devnahian-school-website' ); ?></label>
										<input type="url" id="dnt_youtube_url" name="youtube_url" value="<?php echo esc_url( $settings['youtube_url'] ); ?>">
									</div>
									<div class="dnt-ss-field">
										<label for="dnt_twitter_url"><?php esc_html_e( 'Twitter / X URL', 'devnahian-school-website' ); ?></label>
										<input type="url" id="dnt_twitter_url" name="twitter_url" value="<?php echo esc_url( $settings['twitter_url'] ); ?>">
									</div>
									<div class="dnt-ss-field">
										<label for="dnt_linkedin_url"><?php esc_html_e( 'LinkedIn URL', 'devnahian-school-website' ); ?></label>
										<input type="url" id="dnt_linkedin_url" name="linkedin_url" value="<?php echo esc_url( $settings['linkedin_url'] ); ?>">
									</div>
									<div class="dnt-ss-field">
										<label for="dnt_whatsapp_number"><?php esc_html_e( 'WhatsApp Number (যেমন: 88017XXXXXXXX)', 'devnahian-school-website' ); ?></label>
										<input type="text" id="dnt_whatsapp_number" name="whatsapp_number" value="<?php echo esc_attr( $settings['whatsapp_number'] ); ?>">
									</div>
								</div>
							</div>

							<div class="dnt-ss-card">
								<h3 class="dnt-ss-card-title">
									<span class="dashicons dashicons-editor-aligncenter"></span>
									<span><?php esc_html_e( 'ফুটার কপিরাইট ও ডেভেলপার ক্রেডিট (বাংলা ও English)', 'devnahian-school-website' ); ?></span>
								</h3>
								<div class="dnt-ss-grid-2">
									<div class="dnt-ss-lang-box dnt-lang-box-bn" style="<?php echo 'en_only' === $active_lang_mode ? 'display:none;' : ''; ?>">
										<span class="dnt-ss-lang-pill dnt-ss-lang-bn"><?php esc_html_e( 'বাংলা (Primary)', 'devnahian-school-website' ); ?></span>
										<div class="dnt-ss-field">
											<label for="dnt_copyright_text_bn"><?php esc_html_e( 'কপিরাইট টেক্সট (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" id="dnt_copyright_text_bn" name="copyright_text_bn" value="<?php echo esc_attr( $settings['copyright_text_bn'] ); ?>">
										</div>
										<div class="dnt-ss-field">
											<label for="dnt_developer_credit_bn"><?php esc_html_e( 'ডেভেলপার ক্রেডিট টেক্সট (বাংলা)', 'devnahian-school-website' ); ?></label>
											<input type="text" id="dnt_developer_credit_bn" name="developer_credit_bn" value="<?php echo esc_attr( $settings['developer_credit_bn'] ); ?>">
										</div>
									</div>
									<div class="dnt-ss-lang-box dnt-lang-box-en" style="<?php echo 'bn_only' === $active_lang_mode ? 'display:none;' : ''; ?>">
										<span class="dnt-ss-lang-pill dnt-ss-lang-en"><?php esc_html_e( 'English (Secondary)', 'devnahian-school-website' ); ?></span>
										<div class="dnt-ss-field">
											<label for="dnt_copyright_text_en"><?php esc_html_e( 'Copyright Text (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" id="dnt_copyright_text_en" name="copyright_text_en" value="<?php echo esc_attr( $settings['copyright_text_en'] ); ?>">
										</div>
										<div class="dnt-ss-field">
											<label for="dnt_developer_credit_en"><?php esc_html_e( 'Developer Credit Text (English)', 'devnahian-school-website' ); ?></label>
											<input type="text" id="dnt_developer_credit_en" name="developer_credit_en" value="<?php echo esc_attr( $settings['developer_credit_en'] ); ?>">
										</div>
									</div>
								</div>
							</div>
						</div>

						<!-- TAB 7: CUSTOM CSS & FOOTER JS -->
						<div class="dnt-tab-section" data-section="custom_code" style="<?php echo 'custom_code' !== $current_tab ? 'display:none;' : ''; ?>">
							<div class="dnt-ss-card">
								<h3 class="dnt-ss-card-title">
									<span class="dashicons dashicons-editor-code"></span>
									<span><?php esc_html_e( 'কাস্টম CSS ও JavaScript (Custom CSS & Footer Scripts)', 'devnahian-school-website' ); ?></span>
								</h3>
								<div class="dnt-ss-grid-2">
									<div class="dnt-ss-field">
										<label for="dnt_custom_css"><?php esc_html_e( 'Custom CSS (সকল পেজের হেডারে লোড হবে)', 'devnahian-school-website' ); ?></label>
										<textarea id="dnt_custom_css" name="custom_css" rows="8" style="font-family:monospace;"><?php echo esc_textarea( $settings['custom_css'] ); ?></textarea>
									</div>
									<div class="dnt-ss-field">
										<label for="dnt_custom_footer_js"><?php esc_html_e( 'Custom Footer JavaScript (সকল পেজের ফুটারে লোড হবে)', 'devnahian-school-website' ); ?></label>
										<textarea id="dnt_custom_footer_js" name="custom_footer_js" rows="8" style="font-family:monospace;"><?php echo esc_textarea( $settings['custom_footer_js'] ); ?></textarea>
									</div>
								</div>
							</div>
						</div>

						<!-- SAVE BAR -->
						<div class="dnt-ss-footer-bar">
							<span class="dnt-ss-footer-hint"><?php esc_html_e( 'পরিবর্তনগুলো সংরক্ষণ করতে ডানপাশের বাটনে ক্লিক করুন।', 'devnahian-school-website' ); ?></span>
							<button type="button" id="dnt_save_settings_btn" class="button dnt-ss-submit-btn">
								<span class="dashicons dashicons-saved"></span>
								<span class="dnt-save-btn-label"><?php esc_html_e( 'সেটিংস সংরক্ষণ করুন', 'devnahian-school-website' ); ?></span>
							</button>
						</div>

					</div>
				</div>

			</form>
		</div>
		<?php
	}
}