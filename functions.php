<?php
/**
 * Devnahian School Website functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'DEVNAHIAN_THEME_VERSION' ) ) {
	define( 'DEVNAHIAN_THEME_VERSION', '1.0.0' );
}

if ( ! function_exists( 'devnahian_get_language_mode' ) ) {
	/**
	 * Get configured site language mode without risking filter recursion:
	 * - 'both'    : Bangla & English with switcher (default)
	 * - 'bn_only' : Bangla only
	 * - 'en_only' : English only
	 *
	 * @return string
	 */
	function devnahian_get_language_mode() {
		static $in_filter = false;

		$mode = get_option( 'devnahian_language_mode', 'both' );
		$mode = sanitize_key( (string) $mode );
		if ( ! in_array( $mode, array( 'both', 'bn_only', 'en_only' ), true ) ) {
			$mode = 'both';
		}

		if ( $in_filter ) {
			return $mode;
		}

		$in_filter = true;
		$filtered  = apply_filters( 'devnahian_language_mode', $mode );
		$in_filter = false;

		$filtered = sanitize_key( (string) $filtered );
		return in_array( $filtered, array( 'both', 'bn_only', 'en_only' ), true ) ? $filtered : $mode;
	}
}

if ( ! function_exists( 'devnahian_is_language_switcher_enabled' ) ) {
	/**
	 * Check whether frontend language switcher should be displayed.
	 *
	 * @return bool
	 */
	function devnahian_is_language_switcher_enabled() {
		return 'both' === devnahian_get_language_mode();
	}
}

/**
 * Handle Language Switcher Request (?lang=bn or ?lang=en) & Persist via Cookie.
 */
add_action(
	'init',
	function () {
		if ( 'both' !== devnahian_get_language_mode() ) {
			return;
		}

		if ( isset( $_GET['lang'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$req_lang = sanitize_key( wp_unslash( $_GET['lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( in_array( $req_lang, array( 'bn', 'en' ), true ) ) {
				if ( ! headers_sent() ) {
					setcookie(
						'dnt_active_lang',
						$req_lang,
						array(
							'expires'  => time() + ( 30 * DAY_IN_SECONDS ),
							'path'     => COOKIEPATH ? COOKIEPATH : '/',
							'domain'   => COOKIE_DOMAIN,
							'secure'   => is_ssl(),
							'httponly' => true,
							'samesite' => 'Lax',
						)
					);
				}
				$_COOKIE['dnt_active_lang'] = $req_lang;
			}
		}
	},
	1
);

if ( ! function_exists( 'devnahian_get_current_lang' ) ) {
	/**
	 * Get active language code ('bn' as primary fallback, 'en' as secondary).
	 *
	 * @return string
	 */
	function devnahian_get_current_lang() {
		static $in_filter = false;

		$mode = devnahian_get_language_mode();

		if ( 'bn_only' === $mode ) {
			$lang = 'bn';
		} elseif ( 'en_only' === $mode ) {
			$lang = 'en';
		} else {
			$lang = 'bn';

			if ( isset( $_GET['lang'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$req_lang = sanitize_key( wp_unslash( $_GET['lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				if ( in_array( $req_lang, array( 'bn', 'en' ), true ) ) {
					$lang = $req_lang;
				}
			} elseif ( isset( $_COOKIE['dnt_active_lang'] ) ) {
				$cookie_lang = sanitize_key( wp_unslash( $_COOKIE['dnt_active_lang'] ) );
				if ( in_array( $cookie_lang, array( 'bn', 'en' ), true ) ) {
					$lang = $cookie_lang;
				}
			} else {
				$locale = (string) get_locale();
				$lang   = ( 0 === strpos( strtolower( $locale ), 'en' ) ) ? 'en' : 'bn';
			}
		}

		if ( $in_filter ) {
			return $lang;
		}

		$in_filter = true;
		/**
		 * Filter the active bilingual language ('bn' or 'en').
		 *
		 * @param string $lang Language code.
		 */
		$filtered  = apply_filters( 'devnahian_current_lang', $lang );
		$in_filter = false;

		$filtered = sanitize_key( (string) $filtered );
		return in_array( $filtered, array( 'bn', 'en' ), true ) ? $filtered : $lang;
	}
}

if ( ! function_exists( 'devnahian_is_en' ) ) {
	/**
	 * Check whether English is the active language.
	 *
	 * @return bool
	 */
	function devnahian_is_en() {
		return 'en' === devnahian_get_current_lang();
	}
}

/**
 * Filter WordPress locale on frontend based on active language mode/cookie/query.
 */
add_filter(
	'locale',
	function ( $locale ) {
		static $running = false;
		if ( is_admin() || $running ) {
			return $locale;
		}

		$running = true;
		$lang    = devnahian_get_current_lang();
		$running = false;

		return ( 'en' === $lang ) ? 'en_US' : 'bn_BD';
	},
	20
);

if ( ! function_exists( 'devnahian_t' ) ) {
	/**
	 * Helper for bilingual strings with Bangla ('bn') as primary and English ('en') as secondary.
	 *
	 * @param string $bn Primary Bangla text.
	 * @param string $en Secondary English text.
	 * @return string
	 */
	function devnahian_t( $bn, $en = '' ) {
		$mode = devnahian_get_language_mode();
		$lang = devnahian_get_current_lang();

		if ( 'en_only' === $mode ) {
			return '' !== $en ? $en : $bn;
		}

		if ( 'bn_only' === $mode ) {
			return '' !== $bn ? $bn : $en;
		}

		if ( 'en' === $lang && '' !== $en ) {
			return $en;
		}

		return '' !== $bn ? $bn : $en;
	}
}

if ( ! function_exists( 'devnahian_theme_setup' ) ) {
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function devnahian_theme_setup() {
		load_theme_textdomain( 'devnahian-school-website', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );

		register_nav_menus(
			array(
				'menu-1'   => esc_html__( 'Primary', 'devnahian-school-website' ),
				'footer-1' => esc_html__( 'Footer 1', 'devnahian-school-website' ),
				'footer-2' => esc_html__( 'Footer 2', 'devnahian-school-website' ),
				'footer-3' => esc_html__( 'Footer 3', 'devnahian-school-website' ),
			)
		);

		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);
	}
	add_action( 'after_setup_theme', 'devnahian_theme_setup' );
}

if ( ! function_exists( 'devnahian_content_width' ) ) {
	/**
	 * Set the content width in pixels.
	 */
	function devnahian_content_width() {
		$GLOBALS['content_width'] = apply_filters( 'devnahian_content_width', 1200 );
	}
	add_action( 'after_setup_theme', 'devnahian_content_width', 0 );
}

/**
 * Add preconnect resource hints for Google Fonts to improve loading speed.
 */
add_filter(
	'wp_resource_hints',
	function ( $urls, $relation_type ) {
		if ( 'preconnect' === $relation_type ) {
			$urls[] = 'https://fonts.googleapis.com';
			$urls[] = array(
				'href' => 'https://fonts.gstatic.com',
				'crossorigin',
			);
		}
		return $urls;
	},
	10,
	2
);

if ( ! function_exists( 'devnahian_theme_scripts' ) ) {
	/**
	 * Enqueue frontend scripts and styles.
	 */
	function devnahian_theme_scripts() {
		wp_enqueue_style(
			'devnahian-main-style',
			get_template_directory_uri() . '/assets/css/style.css',
			array(),
			DEVNAHIAN_THEME_VERSION,
			'all'
		);

		wp_enqueue_style(
			'devnahian-google-fonts',
			'https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
			array(),
			null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		);

		wp_enqueue_script(
			'devnahian-main',
			get_template_directory_uri() . '/assets/js/main.js',
			array(),
			DEVNAHIAN_THEME_VERSION,
			true
		);

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
	add_action( 'wp_enqueue_scripts', 'devnahian_theme_scripts' );
}

/**
 * Enqueue Admin Scripts for Page Template Metabox Toggling (Separated from inline HTML).
 */
add_action(
	'admin_enqueue_scripts',
	function ( $hook_suffix ) {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( ! $screen || 'page' !== $screen->post_type ) {
			return;
		}

		wp_enqueue_script(
			'devnahian-admin-page-metaboxes',
			get_template_directory_uri() . '/assets/js/admin-page-metaboxes.js',
			array( 'jquery' ),
			DEVNAHIAN_THEME_VERSION,
			true
		);
	}
);

/**
 * Theme Includes.
 */
$devnahian_includes = array(
	'/inc/metaboxes/metabox-core.php',
	'/inc/school-settings.php',
	'/inc/page-sidebar.php',
	'/inc/metaboxes/home-metabox.php',
	'/inc/metaboxes/resource-metabox.php',
	'/inc/metaboxes/staff-metabox.php',
	'/inc/metaboxes/about-metabox.php',
	'/inc/metaboxes/admission-metabox.php',
	'/inc/metaboxes/exam-rules-metabox.php',
	'/inc/metaboxes/extra-curricullam-metabox.php',
	'/inc/metaboxes/infrastructure-metabox.php',
	'/inc/metaboxes/uniform-metabox.php',
	'/inc/metaboxes/rules-metabox.php',
	'/inc/metaboxes/contact-metabox.php',
	'/inc/metaboxes/speech-metabox.php',
	'/inc/metaboxes/mission-vision-metabox.php',
	'/inc/metaboxes/governing-body-metabox.php',
	'/inc/metaboxes/guidelines-metabox.php',
);

foreach ( $devnahian_includes as $devnahian_inc_rel ) {
	$devnahian_inc_path = get_template_directory() . $devnahian_inc_rel;
	if ( file_exists( $devnahian_inc_path ) ) {
		require_once $devnahian_inc_path;
	}
}

/**
 * Bilingual Navigation Menu Items Support (Bangla Primary, English Secondary).
 */
add_action(
	'wp_nav_menu_item_custom_fields',
	function ( $item_id ) {
		if ( 'bn_only' === devnahian_get_language_mode() ) {
			return;
		}
		$title_en = get_post_meta( $item_id, '_dnt_menu_item_title_en', true );
		?>
		<p class="field-dnt-title-en description description-wide">
			<label for="edit-menu-item-dnt-title-en-<?php echo esc_attr( $item_id ); ?>">
				<?php esc_html_e( 'Navigation Label (English - Secondary)', 'devnahian-school-website' ); ?><br />
				<input type="text"
					id="edit-menu-item-dnt-title-en-<?php echo esc_attr( $item_id ); ?>"
					class="widefat code edit-menu-item-dnt-title-en"
					name="menu-item-dnt-title-en[<?php echo esc_attr( $item_id ); ?>]"
					value="<?php echo esc_attr( $title_en ); ?>" />
			</label>
		</p>
		<?php
	},
	10,
	1
);

add_action(
	'wp_update_nav_menu_item',
	function ( $menu_id, $menu_item_db_id ) {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			return;
		}
		check_admin_referer( 'update-nav_menu', 'update-nav-menu-nonce' );

		if ( isset( $_POST['menu-item-dnt-title-en'][ $menu_item_db_id ] ) ) {
			$val = sanitize_text_field( wp_unslash( $_POST['menu-item-dnt-title-en'][ $menu_item_db_id ] ) );
			update_post_meta( $menu_item_db_id, '_dnt_menu_item_title_en', $val );
		} else {
			delete_post_meta( $menu_item_db_id, '_dnt_menu_item_title_en' );
		}
	},
	10,
	2
);

add_filter(
	'nav_menu_item_title',
	function ( $title, $menu_item ) {
		if ( is_admin() || ! isset( $menu_item->ID ) ) {
			return $title;
		}

		if ( devnahian_is_en() ) {
			$title_en = get_post_meta( $menu_item->ID, '_dnt_menu_item_title_en', true );
			if ( is_string( $title_en ) && '' !== trim( $title_en ) ) {
				return $title_en;
			}
		}

		return $title;
	},
	10,
	2
);

if ( ! class_exists( 'DNT_Navbar_Walker' ) ) {
	/**
	 * Custom Walker to match the DNT Navbar structure with Bilingual Support.
	 */
	class DNT_Navbar_Walker extends Walker_Nav_Menu {
		/**
		 * Starts the element output.
		 *
		 * @param string   $output Used to append additional content (passed by reference).
		 * @param WP_Post  $item   Menu item data object.
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   An object of wp_nav_menu() arguments.
		 * @param int      $id     Current item ID.
		 */
		public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
			$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

			$li_classes = ( 0 === $depth ) ? array( 'dnt-nav-item' ) : array();

			if ( in_array( 'menu-item-has-children', (array) $item->classes, true ) && 0 === $depth ) {
				$li_classes[] = 'dnt-has-dropdown';
			}

			$class_names = implode( ' ', apply_filters( 'nav_menu_css_class', array_filter( $li_classes ), $item, $args, $depth ) );
			$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

			$output .= $indent . '<li' . $class_names . '>';

			$atts           = array();
			$atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
			$atts['target'] = ! empty( $item->target ) ? $item->target : '';
			$atts['rel']    = ! empty( $item->xfn ) ? $item->xfn : '';
			$atts['href']   = ! empty( $item->url ) ? $item->url : '';
			$atts['class']  = ( 0 === $depth ) ? 'dnt-nav-link' : 'dnt-dropdown-item';

			$atts       = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );
			$attributes = '';
			foreach ( $atts as $attr => $value ) {
				if ( ! empty( $value ) ) {
					$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
					$attributes .= ' ' . $attr . '="' . $value . '"';
				}
			}

			$before      = is_object( $args ) && isset( $args->before ) ? $args->before : '';
			$after       = is_object( $args ) && isset( $args->after ) ? $args->after : '';
			$link_before = is_object( $args ) && isset( $args->link_before ) ? $args->link_before : '';
			$link_after  = is_object( $args ) && isset( $args->link_after ) ? $args->link_after : '';

			$menu_title    = apply_filters( 'nav_menu_item_title', $item->title, $item, $args, $depth );
			$trimmed_title = trim( (string) $menu_title );
			$raw_title     = trim( (string) $item->title );
			$is_home_item  = ( trailingslashit( $item->url ) === trailingslashit( home_url( '/' ) ) )
				|| in_array( $trimmed_title, array( 'প্রথম পাতা', 'Home' ), true )
				|| in_array( $raw_title, array( 'প্রথম পাতা', 'Home' ), true );
			$is_home_item  = apply_filters( 'devnahian_is_home_menu_item', $is_home_item, $item, $depth, $args );

			$item_output  = $before;
			$item_output .= '<a' . $attributes . '>';

			if ( $is_home_item ) {
				$item_output .= '<svg class="dnt-icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg> ';
			}

			$item_output .= $link_before . esc_html( wp_strip_all_tags( apply_filters( 'the_title', $menu_title, $item->ID ) ) ) . $link_after;

			if ( in_array( 'menu-item-has-children', (array) $item->classes, true ) && 0 === $depth ) {
				$item_output .= ' <svg class="dnt-nav-link-icon" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M7 10l5 5 5-5z"/></svg>';
			}

			$item_output .= '</a>';
			$item_output .= $after;

			$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
		}

		/**
		 * Starts the list before the elements are added.
		 *
		 * @param string   $output Used to append additional content (passed by reference).
		 * @param int      $depth  Depth of menu item.
		 * @param stdClass $args   An object of wp_nav_menu() arguments.
		 */
		public function start_lvl( &$output, $depth = 0, $args = null ) {
			$indent  = str_repeat( "\t", $depth );
			$output .= "\n$indent<ul class=\"dnt-dropdown-menu\">\n";
		}
	}
}

if ( ! function_exists( 'devnahian_ensure_session_started' ) ) {
	/**
	 * Helper to ensure PHP session is started safely when needed.
	 */
	function devnahian_ensure_session_started() {
		if ( PHP_SESSION_ACTIVE !== session_status() && ! headers_sent() ) {
			session_start(
				array(
					'cookie_httponly' => true,
					'cookie_secure'   => is_ssl(),
					'cookie_samesite' => 'Lax',
				)
			);
		}
	}
}

add_action( 'admin_post_dnt_login_handler', 'devnahian_process_custom_login' );
add_action( 'admin_post_nopriv_dnt_login_handler', 'devnahian_process_custom_login' );

if ( ! function_exists( 'devnahian_process_custom_login' ) ) {
	/**
	 * Synchronized Custom Login Form Processor (admin-post.php).
	 */
	function devnahian_process_custom_login() {
		if ( ! headers_sent() ) {
			ob_start();
		}

		devnahian_ensure_session_started();

		global $wpdb;
		$login_page_url = apply_filters( 'devnahian_custom_login_url', site_url( '/custom-login/' ) );

		$nonce = isset( $_POST['dnt_login_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['dnt_login_nonce'] ) ) : '';
		if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'dnt_login_nonce_action' ) ) {
			wp_safe_redirect( add_query_arg( 'login', 'nonce', $login_page_url ) );
			exit;
		}

		$client_ip     = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		$rate_key      = 'dnt_login_attempts_' . md5( $client_ip );
		$attempt_count = (int) get_transient( $rate_key );

		if ( $attempt_count >= 10 ) {
			wp_safe_redirect( add_query_arg( 'login', 'locked', $login_page_url ) );
			exit;
		}

		$user_captcha = isset( $_POST['captcha'] ) ? absint( wp_unslash( $_POST['captcha'] ) ) : 999999;
		$ans_captcha  = isset( $_SESSION['dnt_login_captcha_ans'] ) ? absint( $_SESSION['dnt_login_captcha_ans'] ) : 888888;

		if ( $user_captcha !== $ans_captcha ) {
			set_transient( $rate_key, $attempt_count + 1, 10 * MINUTE_IN_SECONDS );
			wp_safe_redirect( add_query_arg( 'login', 'captcha', $login_page_url ) );
			exit;
		}

		$user_role = isset( $_POST['user_role'] ) ? sanitize_key( wp_unslash( $_POST['user_role'] ) ) : 'student';
		$identity  = isset( $_POST['log'] ) ? sanitize_text_field( trim( wp_unslash( $_POST['log'] ) ) ) : '';
		$dob       = isset( $_POST['pwd'] ) ? sanitize_text_field( trim( wp_unslash( $_POST['pwd'] ) ) ) : '';

		if ( empty( $identity ) || empty( $dob ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $dob ) ) {
			wp_safe_redirect( add_query_arg( 'login', 'empty', $login_page_url ) );
			exit;
		}

		$table_students = $wpdb->prefix . 'devnahian_students';
		$table_exists   = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_students ) ) === $table_students );
		$has_wp_user_id = false;
		if ( $table_exists ) {
			$col_res        = $wpdb->get_var( $wpdb->prepare( "SHOW COLUMNS FROM `{$table_students}` LIKE %s", 'wp_user_id' ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$has_wp_user_id = ( 'wp_user_id' === $col_res );
		}

		$select_cols = $has_wp_user_id ? 'id, wp_user_id' : 'id';
		$student     = null;

		if ( $table_exists && 'student' === $user_role ) {
			$student = $wpdb->get_row(
				$wpdb->prepare(
					"SELECT {$select_cols} FROM `{$table_students}` WHERE (student_id = %s OR roll_no = %s) AND dob = %s AND LOWER(TRIM(status)) = %s LIMIT 1", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					$identity,
					$identity,
					$dob,
					'active'
				)
			);

			if ( $student ) {
				delete_transient( $rate_key );
				if ( PHP_SESSION_ACTIVE === session_status() ) {
					session_regenerate_id( true );
				}

				$_SESSION['dnt_student_id'] = (int) $student->id;
				$_SESSION['dnt_user_role']  = 'student';

				if ( $has_wp_user_id && ! empty( $student->wp_user_id ) ) {
					$wp_user = get_user_by( 'id', absint( $student->wp_user_id ) );
					if ( $wp_user ) {
						wp_clear_auth_cookie();
						wp_set_current_user( $wp_user->ID );
						wp_set_auth_cookie( $wp_user->ID, true );
					}
				}

				unset( $_SESSION['dnt_login_captcha_ans'] );

				if ( ob_get_length() ) {
					ob_end_clean();
				}

				$student_dashboard_url = apply_filters( 'devnahian_student_dashboard_url', site_url( '/student-dashboard/' ) );
				wp_safe_redirect( $student_dashboard_url );
				exit;
			}
		} elseif ( $table_exists && 'guardian' === $user_role ) {
			$student = $wpdb->get_row(
				$wpdb->prepare(
					"SELECT {$select_cols} FROM `{$table_students}` WHERE guardian_phone = %s AND dob = %s AND LOWER(TRIM(status)) = %s LIMIT 1", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					$identity,
					$dob,
					'active'
				)
			);

			if ( $student ) {
				delete_transient( $rate_key );
				if ( PHP_SESSION_ACTIVE === session_status() ) {
					session_regenerate_id( true );
				}

				$_SESSION['dnt_student_id'] = (int) $student->id;
				$_SESSION['dnt_user_role']  = 'guardian';

				unset( $_SESSION['dnt_login_captcha_ans'] );

				if ( ob_get_length() ) {
					ob_end_clean();
				}

				$guardian_dashboard_url = apply_filters( 'devnahian_guardian_dashboard_url', site_url( '/guardian-dashboard/' ) );
				wp_safe_redirect( $guardian_dashboard_url );
				exit;
			}
		}

		set_transient( $rate_key, $attempt_count + 1, 10 * MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( 'login', 'failed', $login_page_url ) );
		exit;
	}
}

add_action( 'init', 'devnahian_custom_student_logout' );

if ( ! function_exists( 'devnahian_custom_student_logout' ) ) {
	/**
	 * Custom Student & Guardian Logout Action Handler.
	 */
	function devnahian_custom_student_logout() {
		if ( isset( $_GET['action'] ) && 'dnt_logout' === sanitize_key( wp_unslash( $_GET['action'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$nonce = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'dnt_logout_action' ) ) {
				return;
			}

			devnahian_ensure_session_started();

			$_SESSION = array();
			if ( PHP_SESSION_ACTIVE === session_status() ) {
				if ( ini_get( 'session.use_cookies' ) && ! headers_sent() ) {
					$params = session_get_cookie_params();
					setcookie(
						session_name(),
						'',
						array(
							'expires'  => time() - 42000,
							'path'     => $params['path'] ? $params['path'] : '/',
							'domain'   => $params['domain'] ? $params['domain'] : COOKIE_DOMAIN,
							'secure'   => (bool) $params['secure'],
							'httponly' => (bool) $params['httponly'],
							'samesite' => $params['samesite'] ? $params['samesite'] : 'Lax',
						)
					);
				}
				session_destroy();
			}

			if ( is_user_logged_in() ) {
				wp_logout();
			}

			$login_page_url = apply_filters( 'devnahian_custom_login_url', site_url( '/custom-login/' ) );
			wp_safe_redirect( add_query_arg( 'logout', 'success', $login_page_url ) );
			exit;
		}
	}
}

/**
 * Performance Optimization: Disable Gutenberg & Remove Unnecessary WP Head Bloat.
 */
add_filter( 'use_block_editor_for_post', '__return_false', 100 );
add_filter( 'use_block_editor_for_post_type', '__return_false', 100 );
add_filter( 'gutenberg_use_widgets_block_editor', '__return_false', 100 );
add_filter( 'use_widgets_block_editor', '__return_false', 100 );

if ( ! function_exists( 'devnahian_disable_gutenberg_frontend_assets' ) ) {
	/**
	 * Dequeue default Gutenberg block styles on the frontend for better performance.
	 */
	function devnahian_disable_gutenberg_frontend_assets() {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'wc-blocks-style' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
	add_action( 'wp_enqueue_scripts', 'devnahian_disable_gutenberg_frontend_assets', 100 );
}

add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'wp_generator' );
	}
);

/**
 * Remove default WordPress editor and default Custom Fields metabox from Pages.
 */
add_action(
	'admin_init',
	function () {
		remove_post_type_support( 'page', 'editor' );
		remove_meta_box( 'postcustom', 'page', 'normal' );
	}
);