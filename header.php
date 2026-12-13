<?php
/**
 * The header for our theme.
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( function_exists( 'devnahian_ensure_session_started' ) ) {
	devnahian_ensure_session_started();
} elseif ( PHP_SESSION_ACTIVE !== session_status() && ! headers_sent() ) {
	session_start();
}

global $wpdb;
$table_students = $wpdb->prefix . 'devnahian_students';

$login_page_url         = apply_filters( 'devnahian_custom_login_url', site_url( '/custom-login/' ) );
$student_dashboard_url  = apply_filters( 'devnahian_student_dashboard_url', site_url( '/student-dashboard/' ) );
$guardian_dashboard_url = apply_filters( 'devnahian_guardian_dashboard_url', site_url( '/guardian-dashboard/' ) );

$is_logged_in  = false;
$full_name     = '';
$dashboard_url = $login_page_url;

$table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_students ) ) === $table_students );

// 1. WP Logged-in User context (Primary Layer).
if ( is_user_logged_in() ) {
	$current_user = wp_get_current_user();
	$user_roles   = (array) $current_user->roles;

	if ( in_array( 'guardian', $user_roles, true ) || in_array( 'parent', $user_roles, true ) ) {
		$dashboard_url = $guardian_dashboard_url;
	} elseif ( in_array( 'student', $user_roles, true ) ) {
		$dashboard_url = $student_dashboard_url;
	}

	if ( ! empty( $current_user->first_name ) ) {
		$full_name = trim( (string) $current_user->first_name . ' ' . (string) $current_user->last_name );
	} else {
		$full_name = (string) $current_user->display_name;
	}

	$is_logged_in = ( '' !== trim( $full_name ) );
}

// 2. Fallback: Custom PHP Session via wp_devnahian_students table.
if ( ! $is_logged_in && $table_exists && ! empty( $_SESSION['dnt_student_id'] ) ) {
	$student_db_id = absint( $_SESSION['dnt_student_id'] );
	$session_role  = isset( $_SESSION['dnt_user_role'] ) ? sanitize_key( wp_unslash( $_SESSION['dnt_user_role'] ) ) : '';

	$student_db = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT full_name FROM `{$table_students}` WHERE id = %d AND LOWER(TRIM(status)) = %s LIMIT 1", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$student_db_id,
			'active'
		)
	);

	if ( $student_db && ! empty( $student_db->full_name ) ) {
		$full_name     = (string) $student_db->full_name;
		$dashboard_url = ( 'guardian' === $session_role ) ? $guardian_dashboard_url : $student_dashboard_url;
		$is_logged_in  = true;
	}
}

$logout_url = wp_nonce_url(
	add_query_arg( 'action', 'dnt_logout', home_url( '/' ) ),
	'dnt_logout_action'
);

// Dynamic School Settings (Bilingual resolved, no default/backup data).
$school_settings = function_exists( 'devnahian_get_theme_school_settings' ) ? devnahian_get_theme_school_settings() : array();
$header_email    = ! empty( $school_settings['email'] ) ? trim( (string) $school_settings['email'] ) : '';
$header_phone    = ! empty( $school_settings['phone'] ) ? trim( (string) $school_settings['phone'] ) : '';
$header_logo     = ! empty( $school_settings['logo_url'] ) ? trim( (string) $school_settings['logo_url'] ) : '';
$school_name     = ! empty( $school_settings['school_name'] ) ? trim( (string) $school_settings['school_name'] ) : '';
$school_tagline  = ! empty( $school_settings['school_tagline'] ) ? trim( (string) $school_settings['school_tagline'] ) : '';

$lang_mode = function_exists( 'devnahian_get_language_mode' )
	? devnahian_get_language_mode()
	: ( ! empty( $school_settings['language_mode'] ) ? sanitize_key( (string) $school_settings['language_mode'] ) : 'both' );

$show_lang_switcher = function_exists( 'devnahian_is_language_switcher_enabled' )
	? devnahian_is_language_switcher_enabled()
	: ( 'both' === $lang_mode );

$default_lang = ! empty( $school_settings['default_language'] ) ? sanitize_key( (string) $school_settings['default_language'] ) : 'bn';
if ( ! in_array( $default_lang, array( 'bn', 'en' ), true ) ) {
	$default_lang = 'bn';
}

$active_lang   = function_exists( 'devnahian_get_current_lang' ) ? devnahian_get_current_lang() : $default_lang;
$base_switch   = remove_query_arg( array( 'lang', 'action', '_wpnonce', 'logout' ) );
$bn_switch_url = add_query_arg( 'lang', 'bn', $base_switch );
$en_switch_url = add_query_arg( 'lang', 'en', $base_switch );

$profile_title_prefix = function_exists( 'devnahian_t' ) ? devnahian_t( 'প্রোফাইল: %s', 'Profile: %s' ) : '';
$logout_label         = function_exists( 'devnahian_t' ) ? devnahian_t( 'লগআউট', 'Logout' ) : '';
$login_label          = function_exists( 'devnahian_t' ) ? devnahian_t( 'অ্যাকাউন্ট লগইন', 'Account Login' ) : '';
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

	<!-- ==========================================
		 TOPBAR SECTION
		 ========================================== -->
	<div class="dnt-topbar">
		<div class="dnt-container dnt-topbar-wrapper">
			<div class="dnt-topbar-left">
				<?php if ( '' !== $header_email ) : ?>
					<div class="dnt-topbar-item">
						<svg class="dnt-icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
						<span><?php echo esc_html( $header_email ); ?></span>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $header_phone ) : ?>
					<div class="dnt-topbar-item">
						<svg class="dnt-icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
						<span><?php echo esc_html( $header_phone ); ?></span>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $show_lang_switcher ) : ?>
				<div class="dnt-topbar-right">
					<div class="dnt-lang-switcher" role="group" aria-label="<?php esc_attr_e( 'Language Switcher', 'devnahian-school-website' ); ?>" data-default-lang="<?php echo esc_attr( $default_lang ); ?>" data-active-lang="<?php echo esc_attr( $active_lang ); ?>">
						<a href="<?php echo esc_url( $bn_switch_url ); ?>"
						   class="dnt-lang-btn <?php echo ( 'bn' === $active_lang ) ? 'is-active' : ''; ?>"
						   data-lang="bn"
						   aria-pressed="<?php echo ( 'bn' === $active_lang ) ? 'true' : 'false'; ?>">
							<?php esc_html_e( 'বাংলা', 'devnahian-school-website' ); ?>
						</a>
						<a href="<?php echo esc_url( $en_switch_url ); ?>"
						   class="dnt-lang-btn <?php echo ( 'en' === $active_lang ) ? 'is-active' : ''; ?>"
						   data-lang="en"
						   aria-pressed="<?php echo ( 'en' === $active_lang ) ? 'true' : 'false'; ?>">
							<?php esc_html_e( 'English', 'devnahian-school-website' ); ?>
						</a>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<!-- ==========================================
		 BRANDBAR SECTION (Logo & Title)
		 ========================================== -->
	<div class="dnt-brandbar">
		<div class="dnt-container dnt-brand-wrapper">

			<div class="dnt-brand-left">
				<?php if ( '' !== $header_logo ) : ?>
					<div class="dnt-logo-container">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $school_name ); ?>">
							<img src="<?php echo esc_url( $header_logo ); ?>" alt="<?php echo esc_attr( $school_name ); ?>" loading="eager" decoding="async">
						</a>
					</div>
				<?php endif; ?>

				<div class="dnt-brand-text">
					<?php if ( '' !== $school_name ) : ?>
						<h1 class="dnt-brand-title"><?php echo esc_html( $school_name ); ?></h1>
					<?php endif; ?>
					<?php if ( '' !== $school_tagline ) : ?>
						<h2 class="dnt-brand-subtitle"><?php echo esc_html( $school_tagline ); ?></h2>
					<?php endif; ?>
				</div>
			</div>

			<div class="dnt-brand-right">
				<div class="dnt-brand-auth-buttons">
					<?php
					if ( $is_logged_in && '' !== trim( (string) $full_name ) ) :
						$trimmed_name = trim( (string) $full_name );
						$first_letter = function_exists( 'mb_substr' ) ? mb_substr( $trimmed_name, 0, 1, 'UTF-8' ) : substr( $trimmed_name, 0, 1 );
						$avatar_char  = function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $first_letter, 'UTF-8' ) : strtoupper( $first_letter );
						$profile_attr = ( '' !== $profile_title_prefix ) ? sprintf( $profile_title_prefix, $full_name ) : $full_name;
						?>
						<div class="dnt-logged-in-badge">
							<a href="<?php echo esc_url( $dashboard_url ); ?>" class="dnt-profile-link" title="<?php echo esc_attr( $profile_attr ); ?>">
								<span class="dnt-avatar-name">
									<?php echo esc_html( $avatar_char ); ?>
								</span>
								<span class="dnt-display-name">
									<?php echo esc_html( $full_name ); ?>
								</span>
							</a>

							<span class="dnt-auth-divider" aria-hidden="true">|</span>

							<a href="<?php echo esc_url( $logout_url ); ?>" class="dnt-logout-link">
								<svg class="dnt-logout-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
								<?php echo esc_html( $logout_label ); ?>
							</a>
						</div>
					<?php else : ?>
						<a href="<?php echo esc_url( $login_page_url ); ?>" class="dnt-btn-portal-link">
							<svg class="dnt-portal-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
							<?php echo esc_html( $login_label ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>

		</div>
	</div>

	<!-- ==========================================
		 NAVIGATION BAR SECTION
		 ========================================== -->
	<nav class="dnt-navbar" aria-label="<?php esc_attr_e( 'Primary Navigation', 'devnahian-school-website' ); ?>">
		<div class="dnt-container dnt-nav-wrapper">

			<button type="button" class="dnt-mobile-toggle" aria-label="<?php esc_attr_e( 'Toggle Menu', 'devnahian-school-website' ); ?>" aria-expanded="false">
				<svg class="dnt-icon-md" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>
			</button>

			<?php
			if ( has_nav_menu( 'menu-1' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'menu-1',
						'container'      => false,
						'menu_class'     => 'dnt-nav-menu',
						'fallback_cb'    => '__return_false',
						'walker'         => new DNT_Navbar_Walker(),
					)
				);
			}
			?>

		</div>
	</nav>