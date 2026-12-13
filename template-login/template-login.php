<?php
/**
 * Template Name: Login Page
 *
 * @package Devnahian_School_Website
 * @subpackage DNT_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$login_page_id = get_queried_object_id();
if ( ! $login_page_id ) {
	global $post;
	$login_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_lg = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	$is_en = function_exists( 'devnahian_get_current_lang' )
		? ( 'en' === devnahian_get_current_lang() )
		: ( 0 === strpos( strtolower( (string) get_locale() ), 'en' ) );
	return ( $is_en && '' !== $en ) ? $en : ( '' !== $bn ? $bn : $en );
};

$student_dashboard_url  = apply_filters( 'devnahian_student_dashboard_url', site_url( '/student-dashboard/' ) );
$guardian_dashboard_url = apply_filters( 'devnahian_guardian_dashboard_url', site_url( '/guardian-dashboard/' ) );

// 1. Safe Session Initialization for Math Captcha & Session Check.
if ( function_exists( 'devnahian_ensure_session_started' ) ) {
	devnahian_ensure_session_started();
} elseif ( PHP_SESSION_ACTIVE !== session_status() && ! headers_sent() ) {
	session_start();
}

// 2. Redirect already logged-in WP users or active portal session users to their dashboard.
if ( is_user_logged_in() ) {
	$current_user = wp_get_current_user();
	$user_roles   = (array) $current_user->roles;

	if ( in_array( 'student', $user_roles, true ) ) {
		wp_safe_redirect( $student_dashboard_url );
		exit;
	} elseif ( in_array( 'guardian', $user_roles, true ) || in_array( 'parent', $user_roles, true ) ) {
		wp_safe_redirect( $guardian_dashboard_url );
		exit;
	}
} elseif ( ! empty( $_SESSION['dnt_student_id'] ) ) {
	$session_role = isset( $_SESSION['dnt_user_role'] ) ? sanitize_key( wp_unslash( $_SESSION['dnt_user_role'] ) ) : 'student';
	wp_safe_redirect( ( 'guardian' === $session_role ) ? $guardian_dashboard_url : $student_dashboard_url );
	exit;
}

$n1 = wp_rand( 1, 9 );
$n2 = wp_rand( 1, 9 );
if ( PHP_SESSION_ACTIVE === session_status() ) {
	$_SESSION['dnt_login_captcha_ans'] = $n1 + $n2;
}

$role_student_label  = $pick_lg( 'স্টুডেন্ট আইডি / রোল নম্বর', 'Student ID / Roll Number' );
$role_student_ph     = $pick_lg( 'আপনার আইডি লিখুন', 'Enter your Student ID or Roll' );
$role_guardian_label = $pick_lg( 'গার্ডিয়ান মোবাইল নম্বর', 'Guardian Mobile Number' );
$role_guardian_ph    = '01XXXXXXXXX';
$dob_alert_msg       = $pick_lg( 'অনুগ্রহ করে জন্ম তারিখের দিন, মাস এবং বছর সঠিকভাবে নির্বাচন করুন।', 'Please select day, month, and year of birth properly.' );

$default_banner_bg    = get_template_directory_uri() . '/assets/img/breadcrumb.jpg';
$default_banner_title = $pick_lg( 'অনলাইন পোর্টাল লগইন', 'Online Portal Login' );
$home_label           = $pick_lg( 'প্রথম পাতা', 'Home' );
$bc_label_default     = $pick_lg( 'লগইন', 'Login' );

$bc_settings   = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $login_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $login_page_id, $default_banner_title, $bc_label_default );
} else {
	?>
	<!-- PAGE BREADCRUMB BANNER -->
	<section class="dnt-page-banner dnt-login-banner" data-bg="<?php echo esc_url( $default_banner_bg ); ?>">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php echo esc_html( $default_banner_title ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon dnt-icon-sm" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> <?php echo esc_html( $home_label ); ?>
				</a>
				<span aria-hidden="true">
					<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" class="dnt-breadcrumb-sep" aria-hidden="true">
						<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
					</svg>
				</span>
				<span class="dnt-breadcrumb-current"><?php echo esc_html( $bc_label_default ); ?></span>
			</div>
		</div>
	</section>
	<?php
}
?>

	<!-- MAIN LOGIN SECTION -->
	<section class="dnt-page-section dnt-login-section">
		<div class="dnt-container">

			<main class="dnt-page-content dnt-login-main">
				<div class="dnt-login-wrapper">

					<h2 class="dnt-login-title">
						<?php echo esc_html( $pick_lg( 'অ্যাকাউন্ট অ্যাক্সেস', 'Account Access' ) ); ?>
					</h2>

					<!-- Logout Confirmation Notice -->
					<?php if ( isset( $_GET['logout'] ) && 'success' === sanitize_key( wp_unslash( $_GET['logout'] ) ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
						<div class="dnt-alert dnt-alert-success" role="status">
							<?php echo esc_html( $pick_lg( 'আপনি সফলভাবে পোর্টাল থেকে লগআউট হয়েছেন।', 'You have been logged out of the portal successfully.' ) ); ?>
						</div>
					<?php endif; ?>

					<!-- Dynamic Flash Notifications -->
					<?php
					if ( isset( $_GET['login'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						$error_code = sanitize_key( wp_unslash( $_GET['login'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
						$error_msg  = '';

						switch ( $error_code ) {
							case 'failed':
								$error_msg = $pick_lg(
									'আইডি, ফোন নম্বর বা জন্ম তারিখ মিলেনি। সঠিক তথ্য দিন।',
									'ID, phone number, or date of birth did not match. Please enter valid credentials.'
								);
								break;
							case 'captcha':
								$error_msg = $pick_lg(
									'নিরাপত্তা যাচাই (Captcha) উত্তরটি সঠিক হয়নি। আবার চেষ্টা করুন।',
									'Security verification (Captcha) answer was incorrect. Please try again.'
								);
								break;
							case 'empty':
								$error_msg = $pick_lg(
									'সমস্ত প্রয়োজনীয় তথ্য পূরণ করুন।',
									'Please fill in all required fields.'
								);
								break;
							case 'nonce':
								$error_msg = $pick_lg(
									'নিরাপত্তা সেশন মেয়াদোত্তীর্ণ হয়েছে। অনুগ্রহ করে পেজ রিফ্রেশ করুন।',
									'Security session expired. Please refresh the page and try again.'
								);
								break;
							case 'locked':
								$error_msg = $pick_lg(
									'অতিরিক্ত ভুল চেষ্টার কারণে সাময়িকভাবে লগইন বন্ধ রাখা হয়েছে। ১০ মিনিট পর আবার চেষ্টা করুন।',
									'Too many failed login attempts. Please try again after 10 minutes.'
								);
								break;
						}

						if ( ! empty( $error_msg ) ) :
							?>
							<div class="dnt-alert dnt-alert-danger" role="alert">
								<?php echo esc_html( $error_msg ); ?>
							</div>
							<?php
						endif;
					endif;
					?>

					<!-- Role Switcher Tabs -->
					<div class="dnt-tabs" role="tablist">
						<button type="button" role="tab" aria-selected="true" class="dnt-role-tab-btn tab-btn is-active active" data-role="student">
							<?php echo esc_html( $pick_lg( 'শিক্ষার্থী', 'Student' ) ); ?>
						</button>
						<button type="button" role="tab" aria-selected="false" class="dnt-role-tab-btn tab-btn" data-role="guardian">
							<?php echo esc_html( $pick_lg( 'অভিভাবক', 'Guardian' ) ); ?>
						</button>
					</div>

					<!-- Login Form Processor Endpoint -->
					<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="POST" id="dnt-portal-login-form" data-dob-alert="<?php echo esc_attr( $dob_alert_msg ); ?>">
						<?php wp_nonce_field( 'dnt_login_nonce_action', 'dnt_login_nonce' ); ?>
						<input type="hidden" name="action" value="dnt_login_handler">
						<input type="hidden" name="user_role" id="selected_role" value="student">

						<div class="dnt-form-group">
							<label id="id-label"
								   class="dnt-form-label"
								   for="id-input"
								   data-student-label="<?php echo esc_attr( $role_student_label ); ?>"
								   data-guardian-label="<?php echo esc_attr( $role_guardian_label ); ?>">
								<?php echo esc_html( $role_student_label ); ?>
							</label>
							<input type="text"
								   name="log"
								   id="id-input"
								   class="dnt-form-control"
								   placeholder="<?php echo esc_attr( $role_student_ph ); ?>"
								   data-student-placeholder="<?php echo esc_attr( $role_student_ph ); ?>"
								   data-guardian-placeholder="<?php echo esc_attr( $role_guardian_ph ); ?>"
								   autocomplete="username"
								   required>
						</div>

						<!-- User-Friendly Date Selector -->
						<div class="dnt-form-group">
							<label class="dnt-form-label" for="dob_day">
								<?php echo esc_html( $pick_lg( 'জন্ম তারিখ', 'Date of Birth' ) ); ?>
							</label>

							<!-- Hidden ISO YYYY-MM-DD input sent to server -->
							<input type="hidden" name="pwd" id="formatted_birth_date" required>

							<div class="dnt-dob-wrapper">
								<!-- Day Dropdown -->
								<select id="dob_day" class="dnt-select-control" required aria-label="<?php echo esc_attr( $pick_lg( 'জন্মের দিন', 'Birth Day' ) ); ?>">
									<option value=""><?php echo esc_html( $pick_lg( 'দিন', 'Day' ) ); ?></option>
									<?php
									$bn_days = array( '০১', '০২', '০৩', '০৪', '০৫', '০৬', '০৭', '০৮', '০৯', '১০', '১১', '১২', '১৩', '১৪', '১৫', '১৬', '১৭', '১৮', '১৯', '২০', '২১', '২২', '২৩', '২৪', '২৫', '২৬', '২৭', '২৮', '২৯', '৩০', '৩১' );
									for ( $d = 1; $d <= 31; $d++ ) :
										$val      = sprintf( '%02d', $d );
										$label_bn = isset( $bn_days[ $d - 1 ] ) ? $bn_days[ $d - 1 ] : (string) $d;
										$label    = $pick_lg( $d . ' (' . $label_bn . ')', sprintf( '%02d', $d ) );
										?>
										<option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $label ); ?></option>
									<?php endfor; ?>
								</select>

								<!-- Month Dropdown -->
								<select id="dob_month" class="dnt-select-control" required aria-label="<?php echo esc_attr( $pick_lg( 'জন্মের মাস', 'Birth Month' ) ); ?>">
									<option value=""><?php echo esc_html( $pick_lg( 'মাস', 'Month' ) ); ?></option>
									<?php
									$months = array(
										'01' => $pick_lg( 'জানুয়ারি (Jan)', 'January' ),
										'02' => $pick_lg( 'ফেব্রুয়ারি (Feb)', 'February' ),
										'03' => $pick_lg( 'মার্চ (Mar)', 'March' ),
										'04' => $pick_lg( 'এপ্রিল (Apr)', 'April' ),
										'05' => $pick_lg( 'মে (May)', 'May' ),
										'06' => $pick_lg( 'জুন (Jun)', 'June' ),
										'07' => $pick_lg( 'জুলাই (Jul)', 'July' ),
										'08' => $pick_lg( 'আগস্ট (Aug)', 'August' ),
										'09' => $pick_lg( 'সেপ্টেম্বর (Sep)', 'September' ),
										'10' => $pick_lg( 'অক্টোবর (Oct)', 'October' ),
										'11' => $pick_lg( 'নভেম্বর (Nov)', 'November' ),
										'12' => $pick_lg( 'ডিসেম্বর (Dec)', 'December' ),
									);
									foreach ( $months as $m_num => $m_name ) :
										?>
										<option value="<?php echo esc_attr( $m_num ); ?>"><?php echo esc_html( $m_name ); ?></option>
									<?php endforeach; ?>
								</select>

								<!-- Year Dropdown -->
								<select id="dob_year" class="dnt-select-control" required aria-label="<?php echo esc_attr( $pick_lg( 'জন্মের বছর', 'Birth Year' ) ); ?>">
									<option value=""><?php echo esc_html( $pick_lg( 'বছর', 'Year' ) ); ?></option>
									<?php
									$current_yr = (int) gmdate( 'Y' );
									for ( $y = $current_yr; $y >= 1990; $y-- ) :
										?>
										<option value="<?php echo esc_attr( (string) $y ); ?>"><?php echo esc_html( (string) $y ); ?></option>
									<?php endfor; ?>
								</select>
							</div>
						</div>

						<!-- Captcha Challenge Box -->
						<div class="dnt-captcha-box">
							<label class="dnt-captcha-label" for="dnt_login_captcha">
								<?php
								printf(
									/* translators: 1: First random integer, 2: Second random integer */
									esc_html( $pick_lg( 'নিরাপত্তা যাচাই (%1$d + %2$d = ?)', 'Security Check (%1$d + %2$d = ?)' ) ),
									absint( $n1 ),
									absint( $n2 )
								);
								?>
							</label>
							<input type="number" id="dnt_login_captcha" name="captcha" class="dnt-form-control" autocomplete="off" required placeholder="<?php echo esc_attr( $pick_lg( 'যোগফল লিখুন', 'Enter sum' ) ); ?>">
						</div>

						<button type="submit" class="dnt-submit-btn">
							<?php echo esc_html( $pick_lg( 'প্রবেশ করুন', 'Sign In' ) ); ?>
						</button>
					</form>
				</div>
			</main>

		</div>
	</section>

<?php get_footer(); ?>