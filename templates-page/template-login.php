<?php
/**
 * Template Name: Login Page.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 1. Redirect logged-in users directly to their designated dashboard.
if ( is_user_logged_in() ) {
	$current_user = wp_get_current_user();
	$user_roles   = (array) $current_user->roles;

	if ( in_array( 'student', $user_roles, true ) ) {
		wp_safe_redirect( home_url( '/student-dashboard/' ) );
		exit;
	} elseif ( in_array( 'guardian', $user_roles, true ) || in_array( 'parent', $user_roles, true ) ) {
		wp_safe_redirect( home_url( '/guardian-dashboard/' ) );
		exit;
	}
}

// 2. Safe Session Initialization for Math Captcha.
if ( ! session_id() && ! headers_sent() ) {
	session_start();
}

$n1 = wp_rand( 1, 9 );
$n2 = wp_rand( 1, 9 );
$_SESSION['dnt_login_captcha_ans'] = $n1 + $n2;

$login_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$login_inline_css = sprintf(
	'.dnt-login-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}
	.dnt-login-section{padding:60px 0;background:#fdfdfd;}
	.dnt-login-main{width:100%%;}',
	$login_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $login_inline_css );

$role_student_label_js = esc_js( __( 'স্টুডেন্ট আইডি / রোল নম্বর', 'devnahian-school-website' ) );
$role_student_ph_js    = esc_js( __( 'আপনার আইডি লিখুন', 'devnahian-school-website' ) );
$role_guardian_label_js = esc_js( __( 'গার্ডিয়ান মোবাইল নম্বর', 'devnahian-school-website' ) );
$role_guardian_ph_js   = esc_js( __( '01XXXXXXXXX', 'devnahian-school-website' ) );
$dob_alert_js          = esc_js( __( 'অনুগ্রহ করে জন্ম তারিখের দিন, মাস এবং বছর সঠিকভাবে নির্বাচন করুন।', 'devnahian-school-website' ) );

$login_inline_js = "document.addEventListener('DOMContentLoaded',function(){var tabBtns=document.querySelectorAll('.tab-btn');var selectedRole=document.getElementById('selected_role');var idLabel=document.getElementById('id-label');var idInput=document.getElementById('id-input');tabBtns.forEach(function(btn){btn.addEventListener('click',function(){tabBtns.forEach(function(b){b.classList.remove('active');});this.classList.add('active');var role=this.getAttribute('data-role');if(selectedRole){selectedRole.value=role;}if(role==='student'){if(idLabel){idLabel.textContent='" . $role_student_label_js . "';}if(idInput){idInput.placeholder='" . $role_student_ph_js . "';}}else{if(idLabel){idLabel.textContent='" . $role_guardian_label_js . "';}if(idInput){idInput.placeholder='" . $role_guardian_ph_js . "';}}});});var loginForm=document.getElementById('dnt-portal-login-form');var dobDay=document.getElementById('dob_day');var dobMonth=document.getElementById('dob_month');var dobYear=document.getElementById('dob_year');var hiddenPwd=document.getElementById('formatted_birth_date');function syncBirthDate(){if(dobDay&&dobMonth&&dobYear&&hiddenPwd){if(dobDay.value&&dobMonth.value&&dobYear.value){hiddenPwd.value=dobYear.value+'-'+dobMonth.value+'-'+dobDay.value;}else{hiddenPwd.value='';}}}if(dobDay){dobDay.addEventListener('change',syncBirthDate);}if(dobMonth){dobMonth.addEventListener('change',syncBirthDate);}if(dobYear){dobYear.addEventListener('change',syncBirthDate);}if(loginForm){loginForm.addEventListener('submit',function(e){syncBirthDate();if(!hiddenPwd||!hiddenPwd.value){e.preventDefault();alert('" . $dob_alert_js . "');}});}});";
wp_add_inline_script( 'devnahian-main', $login_inline_js );

get_header();
?>

	<!-- PAGE BREADCRUMB BANNER -->
	<section class="dnt-page-banner dnt-login-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'অনলাইন পোর্টাল লগইন', 'devnahian-school-website' ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon dnt-icon-sm" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> <?php esc_html_e( 'প্রথম পাতা', 'devnahian-school-website' ); ?>
				</a>
				<span>
					<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" class="dnt-breadcrumb-sep" aria-hidden="true">
						<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
					</svg>
				</span>
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'লগইন', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- MAIN LOGIN SECTION -->
	<section class="dnt-page-section dnt-login-section">
		<div class="dnt-container">

			<main class="dnt-page-content dnt-login-main">
				<div class="dnt-login-wrapper">

					<h2 class="dnt-login-title">
						<?php esc_html_e( 'অ্যাকাউন্ট অ্যাক্সেস', 'devnahian-school-website' ); ?>
					</h2>

					<!-- Dynamic Flash Notifications -->
					<?php
					if ( isset( $_GET['login'] ) ) :
						$error_code = sanitize_text_field( wp_unslash( $_GET['login'] ) );
						$error_msg  = '';

						switch ( $error_code ) {
							case 'failed':
								$error_msg = __( 'আইডি, ফোন নম্বর বা জন্ম তারিখ মিলেনি। সঠিক তথ্য দিন।', 'devnahian-school-website' );
								break;
							case 'captcha':
								$error_msg = __( 'নিরাপত্তা যাচাই (Captcha) উত্তরটি সঠিক হয়নি। আবার চেষ্টা করুন।', 'devnahian-school-website' );
								break;
							case 'empty':
								$error_msg = __( 'সমস্ত প্রয়োজনীয় তথ্য পূরণ করুন।', 'devnahian-school-website' );
								break;
							case 'nonce':
								$error_msg = __( 'নিরাপত্তা সেশন মেয়াদোত্তীর্ণ হয়েছে। অনুগ্রহ করে পেজ রিফ্রেশ করুন।', 'devnahian-school-website' );
								break;
						}

						if ( ! empty( $error_msg ) ) :
							?>
							<div class="dnt-alert dnt-alert-danger">
								<?php echo esc_html( $error_msg ); ?>
							</div>
							<?php
						endif;
					endif;
					?>

					<!-- Role Switcher Tabs -->
					<div class="dnt-tabs">
						<button type="button" class="tab-btn active" data-role="student">
							<?php esc_html_e( 'শিক্ষার্থী', 'devnahian-school-website' ); ?>
						</button>
						<button type="button" class="tab-btn" data-role="guardian">
							<?php esc_html_e( 'অভিভাবক', 'devnahian-school-website' ); ?>
						</button>
					</div>

					<!-- Login Form Processor Endpoint -->
					<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="POST" id="dnt-portal-login-form">
						<?php wp_nonce_field( 'dnt_login_nonce_action', 'dnt_login_nonce' ); ?>
						<input type="hidden" name="action" value="dnt_login_handler">
						<input type="hidden" name="user_role" id="selected_role" value="student">

						<div class="dnt-form-group">
							<label id="id-label" class="dnt-form-label">
								<?php esc_html_e( 'স্টুডেন্ট আইডি', 'devnahian-school-website' ); ?>
							</label>
							<input type="text" name="log" id="id-input" class="dnt-form-control" placeholder="<?php esc_attr_e( 'আপনার আইডি লিখুন', 'devnahian-school-website' ); ?>" required>
						</div>

						<!-- User-Friendly Date Selector -->
						<div class="dnt-form-group">
							<label class="dnt-form-label">
								<?php esc_html_e( 'জন্ম তারিখ', 'devnahian-school-website' ); ?>
							</label>

							<!-- Hidden ISO YYYY-MM-DD input sent to server -->
							<input type="hidden" name="pwd" id="formatted_birth_date" required>

							<div class="dnt-dob-wrapper">
								<!-- Day Dropdown -->
								<select id="dob_day" class="dnt-select-control" required>
									<option value=""><?php esc_html_e( 'দিন', 'devnahian-school-website' ); ?></option>
									<?php
									$bn_days = array( '০১', '০২', '০৩', '০৪', '০৫', '০৬', '০৭', '০৮', '০৯', '১০', '১১', '১২', '১৩', '১৪', '১৫', '১৬', '১৭', '১৮', '১৯', '২০', '২১', '২২', '২৩', '২৪', '২৫', '২৬', '২৭', '২৮', '২৯', '৩০', '৩১' );
									for ( $d = 1; $d <= 31; $d++ ) :
										$val      = sprintf( '%02d', $d );
										$label_bn = isset( $bn_days[ $d - 1 ] ) ? $bn_days[ $d - 1 ] : $d;
										?>
										<option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $d . ' (' . $label_bn . ')' ); ?></option>
									<?php endfor; ?>
								</select>

								<!-- Month Dropdown -->
								<select id="dob_month" class="dnt-select-control" required>
									<option value=""><?php esc_html_e( 'মাস', 'devnahian-school-website' ); ?></option>
									<?php
									$months = array(
										'01' => __( 'জানুয়ারী (Jan)', 'devnahian-school-website' ),
										'02' => __( 'ফেব্রুয়ারী (Feb)', 'devnahian-school-website' ),
										'03' => __( 'মার্চ (Mar)', 'devnahian-school-website' ),
										'04' => __( 'এপ্রিল (Apr)', 'devnahian-school-website' ),
										'05' => __( 'মে (May)', 'devnahian-school-website' ),
										'06' => __( 'জুন (Jun)', 'devnahian-school-website' ),
										'07' => __( 'জুলাই (Jul)', 'devnahian-school-website' ),
										'08' => __( 'আগস্ট (Aug)', 'devnahian-school-website' ),
										'09' => __( 'সেপ্টেম্বর (Sep)', 'devnahian-school-website' ),
										'10' => __( 'অক্টোবর (Oct)', 'devnahian-school-website' ),
										'11' => __( 'নভেম্বর (Nov)', 'devnahian-school-website' ),
										'12' => __( 'ডিসেম্বর (Dec)', 'devnahian-school-website' ),
									);
									foreach ( $months as $m_num => $m_name ) :
										?>
										<option value="<?php echo esc_attr( $m_num ); ?>"><?php echo esc_html( $m_name ); ?></option>
									<?php endforeach; ?>
								</select>

								<!-- Year Dropdown -->
								<select id="dob_year" class="dnt-select-control" required>
									<option value=""><?php esc_html_e( 'বছর', 'devnahian-school-website' ); ?></option>
									<?php
									$current_yr = (int) gmdate( 'Y' );
									for ( $y = $current_yr; $y >= 1990; $y-- ) :
										?>
										<option value="<?php echo esc_attr( $y ); ?>"><?php echo esc_html( $y ); ?></option>
									<?php endfor; ?>
								</select>
							</div>
						</div>

						<!-- Captcha Challenge Box -->
						<div class="dnt-captcha-box">
							<label class="dnt-captcha-label">
								<?php
								printf(
									/* translators: 1: First random integer, 2: Second random integer */
									esc_html__( 'নিরাপত্তা যাচাই (%1$d + %2$d = ?)', 'devnahian-school-website' ),
									absint( $n1 ),
									absint( $n2 )
								);
								?>
							</label>
							<input type="number" name="captcha" class="dnt-form-control" required placeholder="<?php esc_attr_e( 'যোগফল লিখুন', 'devnahian-school-website' ); ?>">
						</div>

						<button type="submit" class="dnt-submit-btn">
							<?php esc_html_e( 'প্রবেশ করুন', 'devnahian-school-website' ); ?>
						</button>
					</form>
				</div>
			</main>

		</div>
	</section>

<?php get_footer(); ?>