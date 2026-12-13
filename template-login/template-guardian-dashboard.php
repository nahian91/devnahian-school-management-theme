<?php
/**
 * Template Name: Guardian Dashboard
 *
 * @package Devnahian_School_Website
 * @subpackage DNT_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! headers_sent() ) {
	ob_start();
}

if ( function_exists( 'devnahian_ensure_session_started' ) ) {
	devnahian_ensure_session_started();
} elseif ( PHP_SESSION_ACTIVE !== session_status() && ! headers_sent() ) {
	session_start();
}

$is_session_logged_in = ! empty( $_SESSION['dnt_student_id'] ) && isset( $_SESSION['dnt_user_role'] ) && 'guardian' === $_SESSION['dnt_user_role'];
$is_wp_logged_in      = is_user_logged_in() && ( in_array( 'guardian', (array) wp_get_current_user()->roles, true ) || in_array( 'parent', (array) wp_get_current_user()->roles, true ) );

$login_redirect_url = apply_filters( 'devnahian_custom_login_url', home_url( '/custom-login/' ) );

if ( ! $is_session_logged_in && ! $is_wp_logged_in ) {
	wp_safe_redirect( add_query_arg( 'login', 'empty', $login_redirect_url ) );
	exit;
}

$gd_page_id = get_queried_object_id();
if ( ! $gd_page_id ) {
	global $post;
	$gd_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_gd = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	$is_en = function_exists( 'devnahian_get_current_lang' )
		? ( 'en' === devnahian_get_current_lang() )
		: ( 0 === strpos( strtolower( (string) get_locale() ), 'en' ) );
	return ( $is_en && '' !== $en ) ? $en : ( '' !== $bn ? $bn : $en );
};

if ( ! function_exists( 'devnahian_convert_to_bangla_nums' ) ) {
	/**
	 * Convert English digits and month names to Bangla when active language is Bangla.
	 *
	 * @param string|int $str Input string or number.
	 * @return string
	 */
	function devnahian_convert_to_bangla_nums( $str ) {
		$current_is_en = function_exists( 'devnahian_get_current_lang' )
			? ( 'en' === devnahian_get_current_lang() )
			: false;
		if ( $current_is_en ) {
			return (string) $str;
		}
		$eng = array(
			'0', '1', '2', '3', '4', '5', '6', '7', '8', '9',
			'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December',
			'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec',
		);
		$ban = array(
			'০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯',
			'জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর',
			'জানু', 'ফেব্রু', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টে', 'অক্টো', 'নভে', 'ডিসে',
		);
		return str_replace( $eng, $ban, (string) $str );
	}
}

global $wpdb;

$table_students   = esc_sql( $wpdb->prefix . 'devnahian_students' );
$table_attendance = esc_sql( $wpdb->prefix . 'devnahian_attendance' );
$table_fees       = esc_sql( $wpdb->prefix . 'devnahian_fees' );
$table_notices    = esc_sql( $wpdb->prefix . 'devnahian_notices' );
$table_results    = esc_sql( $wpdb->prefix . 'devnahian_results' );
$table_exams      = esc_sql( $wpdb->prefix . 'devnahian_exams' );

$students_exists   = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_students ) ) === $table_students );
$attendance_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_attendance ) ) === $table_attendance );
$fees_exists       = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_fees ) ) === $table_fees );
$notices_exists    = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_notices ) ) === $table_notices );
$results_exists    = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_results ) ) === $table_results );
$exams_exists      = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_exams ) ) === $table_exams );

$session_std_id = $is_session_logged_in ? absint( $_SESSION['dnt_student_id'] ) : 0;

$student = null;
if ( $students_exists && $session_std_id > 0 ) {
	$student = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT id, student_id, guardian_name, name_bn, full_name FROM `{$table_students}` WHERE id = %d AND LOWER(TRIM(status)) = %s LIMIT 1", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$session_std_id,
			'active'
		)
	);
}

if ( $students_exists && ! $student && $is_wp_logged_in ) {
	$current_wp_user = wp_get_current_user();
	$student         = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT id, student_id, guardian_name, name_bn, full_name FROM `{$table_students}` WHERE ( guardian_phone = %s OR student_email = %s ) AND LOWER(TRIM(status)) = %s LIMIT 1", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$current_wp_user->user_login,
			$current_wp_user->user_email,
			'active'
		)
	);
}

$db_student_id = $student ? absint( $student->id ) : 0;
$guardian_name = ( $student && ! empty( $student->guardian_name ) )
	? (string) $student->guardian_name
	: $pick_gd( 'সম্মানিত অভিভাবক', 'Honourable Guardian' );
$student_name  = ( $student && ( ! empty( $student->name_bn ) || ! empty( $student->full_name ) ) )
	? ( ! empty( $student->name_bn ) ? (string) $student->name_bn : (string) $student->full_name )
	: 'N/A';

$attendance_logs       = array();
$total_days            = 0;
$present_days          = 0;
$absent_days           = 0;
$late_days             = 0;
$attendance_percentage = 0;

if ( $attendance_exists && $db_student_id > 0 ) {
	$attendance_logs = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT attendance_date, in_time, status, remarks FROM `{$table_attendance}` WHERE student_id = %d ORDER BY attendance_date DESC LIMIT 30", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$db_student_id
		)
	);
	$total_days      = count( $attendance_logs );

	if ( $total_days > 0 ) {
		foreach ( $attendance_logs as $log ) {
			$status_lower = strtolower( trim( (string) $log->status ) );
			if ( 'present' === $status_lower ) {
				$present_days++;
			} elseif ( 'absent' === $status_lower ) {
				$absent_days++;
			} elseif ( 'late' === $status_lower ) {
				$late_days++;
				$present_days++;
			}
		}
		$attendance_percentage = (int) round( ( $present_days / $total_days ) * 100 );
	}
}

$student_results = array();
if ( $results_exists && $db_student_id > 0 ) {
	if ( $exams_exists ) {
		$student_results = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT res.subject_name, res.obtained_marks, res.total_marks, res.grade, res.gpa, ex.exam_name
				 FROM `{$table_results}` res
				 LEFT JOIN `{$table_exams}` ex ON res.exam_id = ex.id
				 WHERE res.student_id = %d
				 ORDER BY res.id DESC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$db_student_id
			)
		);
	} else {
		$student_results = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT subject_name, obtained_marks, total_marks, grade, gpa FROM `{$table_results}` WHERE student_id = %d ORDER BY id DESC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$db_student_id
			)
		);
	}
}

$fees_list        = array();
$total_due_amount = 0.00;

if ( $fees_exists && $db_student_id > 0 ) {
	$fees_list        = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT invoice_id, fee_type, fee_month, fee_year, net_payable, payment_status FROM `{$table_fees}` WHERE student_id = %d ORDER BY id DESC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$db_student_id
		)
	);
	$due_sum          = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT SUM(due_amount) FROM `{$table_fees}` WHERE student_id = %d AND LOWER(TRIM(payment_status)) != %s", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$db_student_id,
			'paid'
		)
	);
	$total_due_amount = $due_sum ? floatval( $due_sum ) : 0.00;
}

$guardian_notices = array();
if ( $notices_exists ) {
	$guardian_notices = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT title, notice_type, publish_date, created_at, description, content FROM `{$table_notices}`
			 WHERE status = %s AND ( LOWER(item_type) = %s OR item_type = %s )
			 AND ( target_audience = %s OR target_audience = %s OR target_audience IS NULL OR target_audience = %s )
			 ORDER BY id DESC LIMIT 10", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'Published',
			'notice',
			'',
			'All',
			'Guardians',
			''
		)
	);
}

$bn_days = array(
	'Saturday'  => $pick_gd( 'শনিবার', 'Saturday' ),
	'Sunday'    => $pick_gd( 'রবিবার', 'Sunday' ),
	'Monday'    => $pick_gd( 'সোমবার', 'Monday' ),
	'Tuesday'   => $pick_gd( 'মঙ্গলবার', 'Tuesday' ),
	'Wednesday' => $pick_gd( 'বুধবার', 'Wednesday' ),
	'Thursday'  => $pick_gd( 'বৃহস্পতিবার', 'Thursday' ),
	'Friday'    => $pick_gd( 'শুক্রবার', 'Friday' ),
);

$default_banner_bg    = get_template_directory_uri() . '/assets/img/breadcrumb.jpg';
$default_banner_title = $pick_gd( 'অভিভাবক ড্যাশবোর্ড', 'Guardian Dashboard' );
$home_label           = $pick_gd( 'প্রথম পাতা', 'Home' );
$bc_label_default     = $pick_gd( 'অভিভাবক পোর্টাল', 'Guardian Portal' );

$bc_settings   = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $gd_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $gd_page_id, $default_banner_title, $bc_label_default );
} else {
	?>
	<!-- PAGE BANNER & BREADCRUMB -->
	<section class="dnt-page-banner dnt-guardian-banner" data-bg="<?php echo esc_url( $default_banner_bg ); ?>">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php echo esc_html( $default_banner_title ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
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

<div class="dnt-wc-dashboard-wrapper">
	<div class="dnt-container">
		<div class="dnt-wc-account-layout">

			<!-- LEFT NAVIGATION SIDEBAR -->
			<nav class="dnt-wc-account-nav" aria-label="<?php echo esc_attr( $pick_gd( 'অভিভাবক ড্যাশবোর্ড মেনু', 'Guardian Dashboard Menu' ) ); ?>">
				<ul class="dnt-wc-tabs-trigger" role="tablist">
					<li class="dnt-wc-nav-item is-active" data-target="wc-dash-guardian">
						<a href="#wc-dash-guardian" role="tab" aria-selected="true">
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
							<?php echo esc_html( $pick_gd( 'ড্যাশবোর্ড', 'Dashboard' ) ); ?>
						</a>
					</li>
					<li class="dnt-wc-nav-item" data-target="wc-attendance">
						<a href="#wc-attendance" role="tab" aria-selected="false">
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
							<?php echo esc_html( $pick_gd( 'দিনভিত্তিক উপস্থিতি', 'Daily Attendance' ) ); ?>
						</a>
					</li>
					<li class="dnt-wc-nav-item" data-target="wc-results">
						<a href="#wc-results" role="tab" aria-selected="false">
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
							<?php echo esc_html( $pick_gd( 'পরীক্ষার ফলাফল', 'Exam Results' ) ); ?>
						</a>
					</li>
					<li class="dnt-wc-nav-item" data-target="wc-payments">
						<a href="#wc-payments" role="tab" aria-selected="false">
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2" ry="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
							<?php echo esc_html( $pick_gd( 'ফি ও পেমেন্ট', 'Fees & Payments' ) ); ?>
						</a>
					</li>
					<li class="dnt-wc-nav-item" data-target="wc-notices-guardian">
						<a href="#wc-notices-guardian" role="tab" aria-selected="false">
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
							<?php echo esc_html( $pick_gd( 'নোটিশ বোর্ড', 'Notice Board' ) ); ?>
						</a>
					</li>
					<li class="dnt-logout-item">
						<?php
						$logout_url = wp_nonce_url( add_query_arg( 'action', 'dnt_logout', home_url( '/' ) ), 'dnt_logout_action' );
						?>
						<a href="<?php echo esc_url( $logout_url ); ?>">
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
							<?php echo esc_html( $pick_gd( 'লগআউট', 'Logout' ) ); ?>
						</a>
					</li>
				</ul>
			</nav>

			<!-- RIGHT CONTENT CARD -->
			<main class="dnt-wc-account-content">

				<!-- PANE 1: GUARDIAN DASHBOARD OVERVIEW -->
				<div id="wc-dash-guardian" class="dnt-wc-pane is-active" role="tabpanel">
					<div class="dnt-wc-profile-overview">
						<div class="dnt-wc-user-meta">
							<h2><?php echo esc_html( $guardian_name ); ?></h2>
							<p>
								<?php echo esc_html( $pick_gd( 'পোর্টাল স্ট্যাটাস:', 'Portal Status:' ) ); ?>
								<span class="dnt-fee-paid"><?php echo esc_html( $pick_gd( 'সক্রিয় অভিভাবক অ্যাকাউন্ট', 'Active Guardian Account' ) ); ?></span>
							</p>
						</div>
						<div>
							<span class="dnt-wc-child-pill">
								<?php
								$std_id_display = ( $student && ! empty( $student->student_id ) ) ? devnahian_convert_to_bangla_nums( (string) $student->student_id ) : 'N/A';
								printf(
									/* translators: 1: Student name, 2: Student ID */
									esc_html( $pick_gd( 'সন্তান: %1$s (আইডি: %2$s)', 'Child: %1$s (ID: %2$s)' ) ),
									esc_html( $student_name ),
									esc_html( $std_id_display )
								);
								?>
							</span>
						</div>
					</div>

					<p class="dnt-wc-intro-copy">
						<?php echo esc_html( $pick_gd( 'অভিভাবক পোর্টাল ড্যাশবোর্ড থেকে আপনি আপনার সন্তানের দিনভিত্তিক ক্লাসে উপস্থিতির বিবরণ, পরীক্ষার রেজাল্ট, বকেয়া ফি এবং নতুন অফিশিয়াল নোটিশগুলো স্বাচ্ছন্দ্যে ট্র্যাকিং করতে পারেন।', 'From the guardian dashboard, you can easily track your child’s daily attendance, exam results, due fees, and official notices.' ) ); ?>
					</p>

					<!-- Custom Notice Box Component -->
					<div class="dnt-wc-notice-banner">
						<span class="dnt-wc-notice-text">
							<svg class="dnt-wc-notice-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
							<?php
							if ( $total_due_amount > 0 ) {
								$due_formatted = devnahian_convert_to_bangla_nums( number_format( $total_due_amount, 2 ) );
								printf(
									/* translators: 1: Formatted due amount */
									esc_html( $pick_gd( 'জরুরি আপডেট: আপনার মোট ৳ %1$s টাকা ফি পরিশোধ বকেয়া রয়েছে।', 'Urgent Update: You have a total due fee of ৳ %1$s.' ) ),
									esc_html( $due_formatted )
								);
							} else {
								echo esc_html( $pick_gd( 'আপনার সন্তানের সকল একাডেমিক ফি পরিশোধিত অবস্থায় রয়েছে। ধন্যবাদ।', 'All academic fees for your child are paid. Thank you.' ) );
							}
							?>
						</span>
						<a href="#wc-notices-guardian" class="dnt-wc-notice-shortcut" data-wc-target="wc-notices-guardian"><?php echo esc_html( $pick_gd( 'বিস্তারিত →', 'Details →' ) ); ?></a>
					</div>

					<!-- Metric Card Navigation Links -->
					<div class="dnt-wc-metric-grid">
						<div class="dnt-wc-metric-card dnt-wc-quick-link" data-destination="wc-attendance">
							<div>
								<div class="dnt-wc-card-head">
									<svg class="dnt-wc-card-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
									<h3><?php echo esc_html( $pick_gd( 'দিনভিত্তিক উপস্থিতি', 'Daily Attendance' ) ); ?></h3>
								</div>
								<p><?php echo esc_html( $pick_gd( 'আপনার সন্তানের দৈনন্দিন ক্লাসে উপস্থিতির বিস্তারিত বার ও তারিখভিত্তিক রিপোর্ট দেখুন।', 'View detailed daily attendance rate and date-wise report of your child.' ) ); ?></p>
							</div>
							<span class="dnt-wc-card-link-btn"><?php echo esc_html( $pick_gd( 'হাজিরা রেকর্ড →', 'Attendance Log →' ) ); ?></span>
						</div>

						<div class="dnt-wc-metric-card dnt-wc-quick-link" data-destination="wc-results">
							<div>
								<div class="dnt-wc-card-head">
									<svg class="dnt-wc-card-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
									<h3><?php echo esc_html( $pick_gd( 'পরীক্ষার ফলাফল', 'Exam Results' ) ); ?></h3>
								</div>
								<p><?php echo esc_html( $pick_gd( 'বিষয়ভিত্তিক প্রাপ্ত নম্বর, গ্রেড ও একাডেমিক জিপিএ (GPA) মার্কশিট দেখুন।', 'View subject-wise marks, letter grades, and GPA report card.' ) ); ?></p>
							</div>
							<span class="dnt-wc-card-link-btn"><?php echo esc_html( $pick_gd( 'মার্কশিট দেখুন →', 'View Marksheet →' ) ); ?></span>
						</div>
					</div>
				</div>

				<!-- PANE 2: DAY-WISE ATTENDANCE SECTION -->
				<div id="wc-attendance" class="dnt-wc-pane" role="tabpanel">
					<h3 class="dnt-wc-pane-title"><?php echo esc_html( $pick_gd( 'সন্তানের দিনভিত্তিক উপস্থিতি রিপোর্ট', 'Child Daily Attendance Report' ) ); ?></h3>
					<p class="dnt-wc-pane-sub"><?php echo esc_html( $pick_gd( 'সাম্প্রতিক ৩০ কার্যদিবসের দৈনিক উপস্থিতি ট্র্যাকিং শীট:', 'Daily attendance tracking log for the recent 30 working days:' ) ); ?></p>

					<div class="dnt-wc-stats-row">
						<div class="dnt-wc-stat-box dnt-wc-stat-box--present">
							<span class="dnt-wc-stat-val"><?php echo esc_html( devnahian_convert_to_bangla_nums( (string) $attendance_percentage ) . '%' ); ?></span>
							<small class="dnt-wc-stat-lbl"><?php echo esc_html( $pick_gd( 'মোট উপস্থিতি হার', 'Attendance Rate' ) ); ?></small>
						</div>
						<div class="dnt-wc-stat-box dnt-wc-stat-box--absent">
							<span class="dnt-wc-stat-val">
								<?php
								printf(
									/* translators: 1: Absent days count */
									esc_html( $pick_gd( '%1$s দিন', '%1$s Days' ) ),
									esc_html( devnahian_convert_to_bangla_nums( sprintf( '%02d', absint( $absent_days ) ) ) )
								);
								?>
							</span>
							<small class="dnt-wc-stat-lbl"><?php echo esc_html( $pick_gd( 'মোট অনুপস্থিতি', 'Total Absent' ) ); ?></small>
						</div>
						<div class="dnt-wc-stat-box dnt-wc-stat-box--late">
							<span class="dnt-wc-stat-val">
								<?php
								printf(
									/* translators: 1: Late days count */
									esc_html( $pick_gd( '%1$s দিন', '%1$s Days' ) ),
									esc_html( devnahian_convert_to_bangla_nums( sprintf( '%02d', absint( $late_days ) ) ) )
								);
								?>
							</span>
							<small class="dnt-wc-stat-lbl"><?php echo esc_html( $pick_gd( 'মোট বিলম্ব (Late)', 'Total Late' ) ); ?></small>
						</div>
					</div>

					<div class="dnt-wc-table-wrapper">
						<?php if ( ! empty( $attendance_logs ) ) : ?>
							<table class="dnt-wc-data-table">
								<thead>
									<tr>
										<th><?php echo esc_html( $pick_gd( 'তারিখ', 'Date' ) ); ?></th>
										<th><?php echo esc_html( $pick_gd( 'বার', 'Day' ) ); ?></th>
										<th><?php echo esc_html( $pick_gd( 'প্রবেশের সময়', 'In Time' ) ); ?></th>
										<th><?php echo esc_html( $pick_gd( 'স্ট্যাটাস', 'Status' ) ); ?></th>
										<th><?php echo esc_html( $pick_gd( 'মন্তব্য / কারণ', 'Remarks' ) ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php
									foreach ( $attendance_logs as $log ) :
										$timestamp  = strtotime( (string) $log->attendance_date );
										$day_en     = $timestamp ? gmdate( 'l', $timestamp ) : '';
										$day_label  = isset( $bn_days[ $day_en ] ) ? $bn_days[ $day_en ] : $day_en;
										$status_val = strtolower( trim( (string) $log->status ) );
										$date_str   = $timestamp ? devnahian_convert_to_bangla_nums( gmdate( 'd F, Y', $timestamp ) ) : '';
										$time_str   = ! empty( $log->in_time ) ? devnahian_convert_to_bangla_nums( gmdate( 'h:i A', strtotime( (string) $log->in_time ) ) ) : 'N/A';
										?>
										<tr>
											<td><strong><?php echo esc_html( $date_str ); ?></strong></td>
											<td><?php echo esc_html( $day_label ); ?></td>
											<td><?php echo esc_html( $time_str ); ?></td>
											<td>
												<?php if ( 'present' === $status_val ) : ?>
													<span class="dnt-badge-status dnt-badge-present"><?php echo esc_html( $pick_gd( 'উপস্থিত', 'Present' ) ); ?></span>
												<?php elseif ( 'late' === $status_val ) : ?>
													<span class="dnt-badge-status dnt-badge-late"><?php echo esc_html( $pick_gd( 'বিলম্বিত', 'Late' ) ); ?></span>
												<?php else : ?>
													<span class="dnt-badge-status dnt-badge-absent"><?php echo esc_html( $pick_gd( 'অনুপস্থিত', 'Absent' ) ); ?></span>
												<?php endif; ?>
											</td>
											<td><?php echo esc_html( ! empty( $log->remarks ) ? $log->remarks : '—' ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						<?php else : ?>
							<div class="dnt-wc-empty-box">
								<p><?php echo esc_html( $pick_gd( 'কোনো দিনভিত্তিক উপস্থিতি রেকর্ড পাওয়া যায়নি।', 'No daily attendance records found.' ) ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<!-- PANE 3: EXAMINATION RESULTS SECTION -->
				<div id="wc-results" class="dnt-wc-pane" role="tabpanel">
					<h3 class="dnt-wc-pane-title"><?php echo esc_html( $pick_gd( 'সন্তানের পরীক্ষার ফলাফল ও মার্কশিট', 'Child Exam Results & Marksheet' ) ); ?></h3>
					<p class="dnt-wc-pane-sub"><?php echo esc_html( $pick_gd( 'একাডেমিক পরীক্ষার বিষয়ভিত্তিক নম্বর ও লেটার গ্রেড বিবরণী:', 'Subject-wise marks and letter grade details for academic exams:' ) ); ?></p>

					<div class="dnt-wc-table-wrapper">
						<?php if ( ! empty( $student_results ) ) : ?>
							<table class="dnt-wc-data-table">
								<thead>
									<tr>
										<th><?php echo esc_html( $pick_gd( 'পরীক্ষার নাম', 'Exam Name' ) ); ?></th>
										<th><?php echo esc_html( $pick_gd( 'বিষয়', 'Subject' ) ); ?></th>
										<th><?php echo esc_html( $pick_gd( 'প্রাপ্ত নম্বর', 'Marks' ) ); ?></th>
										<th><?php echo esc_html( $pick_gd( 'গ্রেড', 'Grade' ) ); ?></th>
										<th><?php echo esc_html( $pick_gd( 'জিপিএ (GPA)', 'GPA' ) ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $student_results as $res ) : ?>
										<tr>
											<td><strong><?php echo esc_html( ! empty( $res->exam_name ) ? $res->exam_name : '—' ); ?></strong></td>
											<td><?php echo esc_html( $res->subject_name ); ?></td>
											<td><?php echo esc_html( devnahian_convert_to_bangla_nums( $res->obtained_marks . ' / ' . $res->total_marks ) ); ?></td>
											<td><span class="dnt-badge-status dnt-badge-late"><?php echo esc_html( $res->grade ); ?></span></td>
											<td><strong><?php echo esc_html( devnahian_convert_to_bangla_nums( (string) $res->gpa ) ); ?></strong></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						<?php else : ?>
							<div class="dnt-wc-empty-box">
								<p><?php echo esc_html( $pick_gd( 'আপনার সন্তানের কোনো পরীক্ষার ফলাফল প্রকাশিত হয়নি।', 'No examination results have been published for your child yet.' ) ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<!-- PANE 4: PAYMENTS -->
				<div id="wc-payments" class="dnt-wc-pane" role="tabpanel">
					<h3 class="dnt-wc-pane-title"><?php echo esc_html( $pick_gd( 'ফি বিবরণী ও অনলাইন পেমেন্ট', 'Fee Statement & Payments' ) ); ?></h3>
					<p class="dnt-wc-pane-sub"><?php echo esc_html( $pick_gd( 'একাডেমিক সেশনের বকেয়া ও পরিশোধিত ফি-এর বিবরণী:', 'Details of paid and due academic fees for the session:' ) ); ?></p>

					<div class="dnt-wc-table-wrapper">
						<?php if ( ! empty( $fees_list ) ) : ?>
							<table class="dnt-wc-data-table">
								<thead>
									<tr>
										<th><?php echo esc_html( $pick_gd( 'ইনভয়েস আইডি', 'Invoice ID' ) ); ?></th>
										<th><?php echo esc_html( $pick_gd( 'ফি টাইপ', 'Fee Type' ) ); ?></th>
										<th><?php echo esc_html( $pick_gd( 'মাস/বছর', 'Month/Year' ) ); ?></th>
										<th><?php echo esc_html( $pick_gd( 'পরিমাণ', 'Amount' ) ); ?></th>
										<th><?php echo esc_html( $pick_gd( 'স্ট্যাটাস', 'Status' ) ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $fees_list as $fee ) : ?>
										<tr>
											<td><strong>#<?php echo esc_html( devnahian_convert_to_bangla_nums( (string) $fee->invoice_id ) ); ?></strong></td>
											<td><?php echo esc_html( $fee->fee_type ); ?></td>
											<td><?php echo esc_html( devnahian_convert_to_bangla_nums( $fee->fee_month . ' ' . $fee->fee_year ) ); ?></td>
											<td>৳ <?php echo esc_html( devnahian_convert_to_bangla_nums( number_format( floatval( $fee->net_payable ), 2 ) ) ); ?></td>
											<td>
												<?php if ( 'paid' === strtolower( trim( (string) $fee->payment_status ) ) ) : ?>
													<span class="dnt-fee-paid"><?php echo esc_html( $pick_gd( 'পরিশোধিত', 'Paid' ) ); ?></span>
												<?php else : ?>
													<span class="dnt-fee-due"><?php echo esc_html( $pick_gd( 'বকেয়া', 'Due' ) ); ?></span>
												<?php endif; ?>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						<?php else : ?>
							<div class="dnt-wc-empty-box">
								<p><?php echo esc_html( $pick_gd( 'কোনো পেমেন্ট লেজার ডাটা পাওয়া যায়নি।', 'No payment ledger records found.' ) ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<!-- PANE 5: NOTICES -->
				<div id="wc-notices-guardian" class="dnt-wc-pane" role="tabpanel">
					<h3 class="dnt-wc-pane-title"><?php echo esc_html( $pick_gd( 'অভিভাবক নোটিশ বোর্ড', 'Guardian Notice Board' ) ); ?></h3>

					<?php if ( ! empty( $guardian_notices ) ) : ?>
						<?php
						foreach ( $guardian_notices as $notice ) :
							$date_raw  = ( ! empty( $notice->publish_date ) && '1970-01-01' !== $notice->publish_date )
								? $notice->publish_date
								: $notice->created_at;
							$notice_ts = ! empty( $date_raw ) ? strtotime( (string) $date_raw ) : false;
							$date_text = $notice_ts ? devnahian_convert_to_bangla_nums( gmdate( 'd F, Y', $notice_ts ) ) : '';
							$body_text = ! empty( $notice->description ) ? $notice->description : ( $notice->content ?? '' );
							?>
							<div class="dnt-wc-notice-card">
								<span class="dnt-wc-notice-badge"><?php echo esc_html( ! empty( $notice->notice_type ) ? $notice->notice_type : $pick_gd( 'নোটিশ', 'Notice' ) ); ?></span>
								<h4 class="dnt-wc-notice-title"><?php echo esc_html( $notice->title ); ?></h4>
								<?php if ( '' !== $date_text ) : ?>
									<small class="dnt-wc-notice-date">
										<?php
										printf(
											/* translators: 1: Notice publication date */
											esc_html( $pick_gd( 'প্রকাশের তারিখ: %1$s', 'Published Date: %1$s' ) ),
											esc_html( $date_text )
										);
										?>
									</small>
								<?php endif; ?>
								<p class="dnt-wc-notice-desc"><?php echo esc_html( $body_text ); ?></p>
							</div>
						<?php endforeach; ?>
					<?php else : ?>
						<div class="dnt-wc-empty-box">
							<p><?php echo esc_html( $pick_gd( 'বর্তমানে কোনো নোটিশ নেই।', 'No notices available at the moment.' ) ); ?></p>
						</div>
					<?php endif; ?>
				</div>

			</main>
		</div>
	</div>
</div>

<?php get_footer(); ?>