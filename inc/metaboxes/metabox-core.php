<?php
/**
 * Shared Metabox Core Helpers, Security Guards, Bilingual Resolver & Admin Assets.
 * File: inc/metabox-core.php
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'devnahian_mb_get_lang_mode' ) ) {
	/**
	 * Resolve active site language mode ('both', 'bn_only', or 'en_only').
	 *
	 * @return string
	 */
	function devnahian_mb_get_lang_mode() {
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

if ( ! function_exists( 'devnahian_mb_pick_bilingual' ) ) {
	/**
	 * Pick value based on current active language (Bangla primary, English secondary).
	 *
	 * @param string $bn_val Bangla value.
	 * @param string $en_val English value.
	 * @return string
	 */
	function devnahian_mb_pick_bilingual( $bn_val, $en_val ) {
		$bn_val = (string) $bn_val;
		$en_val = (string) $en_val;

		if ( function_exists( 'devnahian_t' ) ) {
			return devnahian_t( $bn_val, $en_val );
		}

		$is_en = function_exists( 'devnahian_is_en' )
			? devnahian_is_en()
			: ( 0 === strpos( strtolower( (string) ( function_exists( 'determine_locale' ) ? determine_locale() : get_locale() ) ), 'en' ) );

		if ( $is_en && '' !== $en_val ) {
			return $en_val;
		}
		return '' !== $bn_val ? $bn_val : $en_val;
	}
}

if ( ! function_exists( 'devnahian_mb_get_current_page_id' ) ) {
	/**
	 * Resolve page ID from GET, POST, or global $post on admin screens.
	 *
	 * @return int
	 */
	function devnahian_mb_get_current_page_id() {
		if ( isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return absint( wp_unslash( $_GET['post'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		}
		if ( isset( $_POST['post_ID'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			return absint( wp_unslash( $_POST['post_ID'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		}
		global $post;
		return ( $post instanceof WP_Post ) ? absint( $post->ID ) : 0;
	}
}

if ( ! function_exists( 'devnahian_mb_is_template_assigned' ) ) {
	/**
	 * Check if any given template slug/filename matches the page's assigned template.
	 *
	 * @param int           $post_id            Page ID.
	 * @param array<string> $allowed_basenames  Allowed template filenames.
	 * @param string        $substring_needle   Optional lowercase substring fallback.
	 * @return bool
	 */
	function devnahian_mb_is_template_assigned( $post_id, $allowed_basenames, $substring_needle = '' ) {
		$allowed_lower = array_map( 'strtolower', (array) $allowed_basenames );

		if ( isset( $_POST['page_template'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$posted = strtolower( basename( sanitize_text_field( wp_unslash( $_POST['page_template'] ) ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
			if ( '' !== $posted && 'default' !== $posted ) {
				if ( in_array( $posted, $allowed_lower, true ) ) {
					return true;
				}
				if ( '' !== $substring_needle && false !== strpos( $posted, $substring_needle ) ) {
					return true;
				}
			}
		}

		$post_id = absint( $post_id );
		if ( ! $post_id ) {
			return false;
		}

		$slug = get_page_template_slug( $post_id );
		if ( is_string( $slug ) && '' !== $slug && 'default' !== $slug ) {
			$file = strtolower( basename( $slug ) );
			if ( in_array( $file, $allowed_lower, true ) ) {
				return true;
			}
			if ( '' !== $substring_needle && false !== strpos( $file, $substring_needle ) ) {
				return true;
			}
		}

		$meta_tpl = get_post_meta( $post_id, '_wp_page_template', true );
		if ( is_string( $meta_tpl ) && '' !== $meta_tpl && 'default' !== $meta_tpl ) {
			$file = strtolower( basename( $meta_tpl ) );
			if ( in_array( $file, $allowed_lower, true ) ) {
				return true;
			}
			if ( '' !== $substring_needle && false !== strpos( $file, $substring_needle ) ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'devnahian_mb_can_save_page' ) ) {
	/**
	 * Common security & permission verification for page metabox saves.
	 *
	 * @param int    $post_id      Post ID.
	 * @param string $nonce_field  POST nonce field name.
	 * @param string $nonce_action Nonce action name.
	 * @return bool
	 */
	function devnahian_mb_can_save_page( $post_id, $nonce_field, $nonce_action ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return false;
		}
		if ( wp_is_post_revision( $post_id ) ) {
			return false;
		}
		if ( ! isset( $_POST[ $nonce_field ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			return false;
		}
		$nonce = sanitize_text_field( wp_unslash( $_POST[ $nonce_field ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( ! wp_verify_nonce( $nonce, $nonce_action ) ) {
			return false;
		}
		return current_user_can( 'edit_page', $post_id );
	}
}

if ( ! function_exists( 'devnahian_mb_render_icon_options' ) ) {
	/**
	 * Render `<option>` tags for an icon choices map.
	 *
	 * @param array<string, string> $choices  Key => Label array.
	 * @param string                $selected Selected value.
	 * @return string
	 */
	function devnahian_mb_render_icon_options( $choices, $selected = '' ) {
		$html = '';
		foreach ( $choices as $val => $label ) {
			$html .= sprintf(
				'<option value="%s"%s>%s</option>',
				esc_attr( (string) $val ),
				selected( (string) $selected, (string) $val, false ),
				esc_html( (string) $label )
			);
		}
		return $html;
	}
}

if ( ! function_exists( 'devnahian_mb_enqueue_shared_assets' ) ) {
	/**
	 * Enqueue shared CSS, JS, and optional Font Awesome / Media on Page edit screens.
	 *
	 * @param bool $needs_media Whether wp_enqueue_media() is needed.
	 * @param bool $needs_fa    Whether Font Awesome 6 Free is needed.
	 */
	function devnahian_mb_enqueue_shared_assets( $needs_media = false, $needs_fa = false ) {
		$version = defined( 'DEVNAHIAN_THEME_VERSION' ) ? DEVNAHIAN_THEME_VERSION : '1.0.0';
		$uri     = get_template_directory_uri();

		if ( $needs_media && function_exists( 'wp_enqueue_media' ) ) {
			wp_enqueue_media();
		}

		if ( $needs_fa ) {
			wp_enqueue_style(
				'devnahian-fontawesome-admin',
				'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css',
				array(),
				'6.5.2'
			);
		}

		wp_enqueue_style(
			'devnahian-admin-metaboxes',
			$uri . '/assets/css/admin-metaboxes.css',
			array(),
			$version
		);

		wp_enqueue_script(
			'devnahian-admin-metaboxes',
			$uri . '/assets/js/admin-metaboxes.js',
			array( 'jquery' ),
			$version,
			true
		);

		wp_localize_script(
			'devnahian-admin-metaboxes',
			'dntMetaboxL10n',
			array(
				'selectImage' => __( 'ছবি নির্বাচন করুন', 'devnahian-school-website' ),
				'useImage'    => __( 'ছবি ব্যবহার করুন', 'devnahian-school-website' ),
				'noImage'     => __( 'কোনো ছবি নেই', 'devnahian-school-website' ),
			)
		);
	}
}