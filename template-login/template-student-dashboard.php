<?php
/**
 * Template Name: Student Dashboard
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

$is_session_logged_in = ! empty( $_SESSION['dnt_student_id'] ) && isset( $_SESSION['dnt_user_role'] ) && 'student' === $_SESSION['dnt_user_role'];
$is_wp_logged_in      = is_user_logged_in() && in_array( 'student', (array) wp_get_current_user()->roles, true );

$login_redirect_url = apply_filters( 'devnahian_custom_login_url', home_url( '/custom-login/' ) );

if ( ! $is_session_logged_in && ! $is_wp_logged_in ) {
	wp_safe_redirect( add_query_arg( 'login', 'empty', $login_redirect_url ) );
	exit;
}

$sd_page_id = get_queried_object_id();
if ( ! $sd_page_id ) {
	global $post;
	$sd_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_sd = static function ( $bn, $en = '' ) {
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

if ( ! function_exists( 'devnahian_get_grade_class' ) ) {
	/**
	 * Return badge CSS class based on letter grade.
	 *
	 * @param string $grade Letter grade.
	 * @return string
	 */
	function devnahian_get_grade_class( $grade ) {
		$grade = strtoupper( trim( (string) $grade ) );
		switch ( $grade ) {
			case 'A+':
			case 'A':
			case 'A-':
				return 'dnt-grade-aplus';
			case 'F':
				return 'dnt-grade-f';
			default:
				return 'dnt-grade-b';
		}
	}
}

global $wpdb;

$table_students   = esc_sql( $wpdb->prefix . 'devnahian_students' );
$table_attendance = esc_sql( $wpdb->prefix . 'devnahian_attendance' );
$table_fees       = esc_sql( $wpdb->prefix . 'devnahian_fees' );
$table_notices    = esc_sql( $wpdb->prefix . 'devnahian_notices' );
$table_routine    = esc_sql( $wpdb->prefix . 'devnahian_routine' );
$table_subjects   = esc_sql( $wpdb->prefix . 'devnahian_subjects' );
$table_units      = esc_sql( $wpdb->prefix . 'devnahian_academic_units' );
$table_results    = esc_sql( $wpdb->prefix . 'devnahian_results' );
$table_exams      = esc_sql( $wpdb->prefix . 'devnahian_exams' );

$students_exists   = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_students ) ) === $table_students );
$attendance_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_attendance ) ) === $table_attendance );
$fees_exists       = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_fees ) ) === $table_fees );
$notices_exists    = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_notices ) ) === $table_notices );
$routine_exists    = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_routine ) ) === $table_routine );
$subjects_exists   = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_subjects ) ) === $table_subjects );
$units_exists      = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_units ) ) === $table_units );
$results_exists    = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_results ) ) === $table_results );
$exams_exists      = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_exams ) ) === $table_exams );

$session_std_id = $is_session_logged_in ? absint( $_SESSION['dnt_student_id'] ) : 0;

$student = null;
if ( $students_exists && $session_std_id > 0 ) {
	$student = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT id, name_bn, full_name, class_name, section_name, roll_no FROM `{$table_students}` WHERE id = %d AND LOWER(TRIM(status)) = %s LIMIT 1", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$session_std_id,
			'active'
		)
	);
}

if ( $students_exists && ! $student && $is_wp_logged_in ) {
	$current_wp_user = wp_get_current_user();
	$student         = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT id, name_bn, full_name, class_name, section_name, roll_no FROM `{$table_students}` WHERE ( wp_user_id = %d OR student_email = %s ) AND LOWER(TRIM(status)) = %s LIMIT 1", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$current_wp_user->ID,
			$current_wp_user->user_email,
			'active'
		)
	);
}

$db_student_id = $student ? absint( $student->id ) : 0;
$student_name  = $student
	? ( ! empty( $student->name_bn ) ? (string) $student->name_bn : (string) $student->full_name )
	: $pick_sd( 'শিক্ষার্থী পোর্টাল', 'Student Portal' );
$class_name    = ( $student && ! empty( $student->class_name ) ) ? (string) $student->class_name : '';

// Active tab resolution (supports returning to filtered tab after form submission).
$allowed_tabs = array( 'wc-dash-student', 'wc-routine', 'wc-attendance', 'wc-results', 'wc-payments', 'wc-notices-student' );
$requested_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$active_tab    = in_array( $requested_tab, $allowed_tabs, true ) ? $requested_tab : 'wc-dash-student';

// A. Attendance Logs
$attendance_logs = array();
if ( $attendance_exists && $db_student_id > 0 ) {
	$attendance_logs = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT attendance_date, in_time, status, remarks FROM `{$table_attendance}` WHERE student_id = %d ORDER BY attendance_date DESC LIMIT 120", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$db_student_id
		)
	);
}

// B. Routine Matrix
$routine_data = array();
if ( $routine_exists && $subjects_exists && $units_exists && '' !== $class_name ) {
	$routine_sql  = "
		SELECT r.day_name, r.start_time, r.end_time, r.room_no, s.subject_name, s.subject_code
		FROM `{$table_routine}` r
		INNER JOIN `{$table_subjects}` s ON r.subject_id = s.id
		INNER JOIN `{$table_units}` u ON r.class_id = u.id
		WHERE u.class_name = %s
		ORDER BY FIELD(r.day_name, 'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'), r.start_time ASC
	";
	$routine_data = $wpdb->get_results( $wpdb->prepare( $routine_sql, $class_name ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
}

// C. Examination Results
$student_results = array();
if ( $results_exists && $db_student_id > 0 ) {
	if ( $exams_exists ) {
		$results_sql     = "
			SELECT res.subject_name, res.cq_marks, res.mcq_marks, res.practical_marks, res.obtained_marks, res.total_marks, res.grade, res.gpa, ex.exam_name
			FROM `{$table_results}` res
			LEFT JOIN `{$table_exams}` ex ON res.exam_id = ex.id
			WHERE res.student_id = %d
			ORDER BY res.id DESC
		";
		$student_results = $wpdb->get_results( $wpdb->prepare( $results_sql, $db_student_id ) ); // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	} else {
		$student_results = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT subject_name, cq_marks, mcq_marks, practical_marks, obtained_marks, total_marks, grade, gpa FROM `{$table_results}` WHERE student_id = %d ORDER BY id DESC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$db_student_id
			)
		);
	}
}

// D. Fee & Ledger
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

// E. Notices
$student_notices = array();
if ( $notices_exists ) {
	$student_notices = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT title, notice_type, publish_date, created_at, description, content, attachment_url FROM `{$table_notices}`
			 WHERE status = %s AND ( LOWER(item_type) = %s OR item_type = %s )
			 AND ( target_audience = %s OR target_audience = %s OR target_audience IS NULL OR target_audience = %s )
			 ORDER BY id DESC LIMIT 10", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'Published',
			'notice',
			'',
			'All',
			'Students',
			''
		)
	);
}

$bn_days = array(
	'Saturday'  => $pick_sd( 'শনিবার', 'Saturday' ),
	'Sunday'    => $pick_sd( 'রবিবার', 'Sunday' ),
	'Monday'    => $pick_sd( 'সোমবার', 'Monday' ),
	'Tuesday'   => $pick_sd( 'মঙ্গলবার', 'Tuesday' ),
	'Wednesday' => $pick_sd( 'বুধবার', 'Wednesday' ),
	'Thursday'  => $pick_sd( 'বৃহস্পতিবার', 'Thursday' ),
	'Friday'    => $pick_sd( 'শুক্রবার', 'Friday' ),
);

$default_banner_bg    = get_template_directory_uri() . '/assets/img/breadcrumb.jpg';
$default_banner_title = $pick_sd( 'শিক্ষার্থী ড্যাশবোর্ড', 'Student Dashboard' );
$home_label           = $pick_sd( 'প্রথম পাতা', 'Home' );
$bc_label_default     = $pick_sd( 'শিক্ষার্থী পোর্টাল', 'Student Portal' );

$bc_settings   = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $sd_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $sd_page_id, $default_banner_title, $bc_label_default );
} else {
	?>
	<!-- PAGE BANNER & BREADCRUMB -->
	<section class="dnt-page-banner dnt-student-banner" data-bg="<?php echo esc_url( $default_banner_bg ); ?>">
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
			<nav class="dnt-wc-account-nav" aria-label="<?php echo esc_attr( $pick_sd( 'শিক্ষার্থী ড্যাশবোর্ড মেনু', 'Student Dashboard Menu' ) ); ?>">
				<ul class="dnt-wc-tabs-trigger" role="tablist">
					<li class="dnt-wc-nav-item <?php echo ( 'wc-dash-student' === $active_tab ) ? 'is-active' : ''; ?>" data-target="wc-dash-student">
						<a href="#wc-dash-student" role="tab" aria-selected="<?php echo ( 'wc-dash-student' === $active_tab ) ? 'true' : 'false'; ?>">
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
							<?php echo esc_html( $pick_sd( 'ড্যাশবোর্ড', 'Dashboard' ) ); ?>
						</a>
					</li>
					<li class="dnt-wc-nav-item <?php echo ( 'wc-routine' === $active_tab ) ? 'is-active' : ''; ?>" data-target="wc-routine">
						<a href="#wc-routine" role="tab" aria-selected="<?php echo ( 'wc-routine' === $active_tab ) ? 'true' : 'false'; ?>">
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
							<?php echo esc_html( $pick_sd( 'ক্লাস রুটিন', 'Class Routine' ) ); ?>
						</a>
					</li>
					<li class="dnt-wc-nav-item <?php echo ( 'wc-attendance' === $active_tab ) ? 'is-active' : ''; ?>" data-target="wc-attendance">
						<a href="#wc-attendance" role="tab" aria-selected="<?php echo ( 'wc-attendance' === $active_tab ) ? 'true' : 'false'; ?>">
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
							<?php echo esc_html( $pick_sd( 'দিনভিত্তিক উপস্থিতি', 'Daily Attendance' ) ); ?>
						</a>
					</li>
					<li class="dnt-wc-nav-item <?php echo ( 'wc-results' === $active_tab ) ? 'is-active' : ''; ?>" data-target="wc-results">
						<a href="#wc-results" role="tab" aria-selected="<?php echo ( 'wc-results' === $active_tab ) ? 'true' : 'false'; ?>">
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
							<?php echo esc_html( $pick_sd( 'পরীক্ষার ফলাফল', 'Exam Results' ) ); ?>
						</a>
					</li>
					<li class="dnt-wc-nav-item <?php echo ( 'wc-payments' === $active_tab ) ? 'is-active' : ''; ?>" data-target="wc-payments">
						<a href="#wc-payments" role="tab" aria-selected="<?php echo ( 'wc-payments' === $active_tab ) ? 'true' : 'false'; ?>">
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2" ry="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
							<?php echo esc_html( $pick_sd( 'ফি ও পেমেন্ট', 'Fees & Payments' ) ); ?>
						</a>
					</li>
					<li class="dnt-wc-nav-item <?php echo ( 'wc-notices-student' === $active_tab ) ? 'is-active' : ''; ?>" data-target="wc-notices-student">
						<a href="#wc-notices-student" role="tab" aria-selected="<?php echo ( 'wc-notices-student' === $active_tab ) ? 'true' : 'false'; ?>">
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
							<?php echo esc_html( $pick_sd( 'নোটিশ বোর্ড', 'Notice Board' ) ); ?>
						</a>
					</li>
					<li class="dnt-logout-item">
						<?php
						$logout_url = wp_nonce_url( add_query_arg( 'action', 'dnt_logout', home_url( '/' ) ), 'dnt_logout_action' );
						?>
						<a href="<?php echo esc_url( $logout_url ); ?>">
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
							<?php echo esc_html( $pick_sd( 'লগআউট', 'Logout' ) ); ?>
						</a>
					</li>
				</ul>
			</nav>

			<!-- RIGHT CONTENT CARD -->
			<main class="dnt-wc-account-content">

				<!-- PANE 1: STUDENT DASHBOARD OVERVIEW -->
				<div id="wc-dash-student" class="dnt-wc-pane <?php echo ( 'wc-dash-student' === $active_tab ) ? 'is-active' : ''; ?>" role="tabpanel">
					<div class="dnt-wc-profile-overview">
						<div class="dnt-wc-user-meta">
							<h2>
								<?php
								printf(
									/* translators: 1: Student name */
									esc_html( $pick_sd( 'স্বাগতম, %1$s', 'Welcome, %1$s' ) ),
									esc_html( $student_name )
								);
								?>
							</h2>
							<p>
								<?php echo esc_html( $pick_sd( 'পোর্টাল স্ট্যাটাস:', 'Portal Status:' ) ); ?>
								<span class="dnt-wc-status-active"><?php echo esc_html( $pick_sd( 'সক্রিয় শিক্ষার্থী অ্যাকাউন্ট', 'Active Student Account' ) ); ?></span>
							</p>
						</div>
						<div>
							<span class="dnt-wc-meta-pill">
								<?php echo esc_html( $pick_sd( 'শ্রেণি:', 'Class:' ) ); ?>
								<strong><?php echo esc_html( '' !== $class_name ? $class_name : 'N/A' ); ?></strong>
								| <?php echo esc_html( $pick_sd( 'রোল:', 'Roll:' ) ); ?>
								<strong><?php echo esc_html( ( $student && ! empty( $student->roll_no ) ) ? devnahian_convert_to_bangla_nums( (string) $student->roll_no ) : 'N/A' ); ?></strong>
							</span>
						</div>
					</div>

					<p class="dnt-wc-intro-copy">
						<?php echo esc_html( $pick_sd( 'শিক্ষার্থী পোর্টাল ড্যাশবোর্ড থেকে তোমার প্রতিদিনের ক্লাস রুটিন, উপস্থিতি রিপোর্ট, পরীক্ষার রেজাল্ট, বকেয়া ফি এবং ক্লাসের অফিশিয়াল নোটিশগুলো সরাসরি পর্যবেক্ষণ করতে পারো।', 'From your student dashboard, you can view your class routine, attendance log, exam results, fee status, and official notices.' ) ); ?>
					</p>

					<!-- Notice Banner -->
					<div class="dnt-wc-notice-banner">
						<span class="dnt-wc-notice-text">
							<svg class="dnt-wc-notice-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
							<?php
							if ( $total_due_amount > 0 ) {
								$due_text = devnahian_convert_to_bangla_nums( number_format( $total_due_amount, 2 ) );
								printf(
									/* translators: 1: Formatted due amount */
									esc_html( $pick_sd( 'জরুরি আপডেট: তোমার মোট ৳ %1$s টাকা একাডেমিক ফি বকেয়া রয়েছে।', 'Urgent Update: You have a total academic due of ৳ %1$s.' ) ),
									esc_html( $due_text )
								);
							} else {
								echo esc_html( $pick_sd( 'তোমার সকল একাডেমিক ও টিউশন ফি পরিশোধিত অবস্থায় রয়েছে। ধন্যবাদ।', 'All your academic and tuition fees are paid. Thank you.' ) );
							}
							?>
						</span>
						<a href="#wc-notices-student" class="dnt-wc-notice-shortcut" data-wc-target="wc-notices-student"><?php echo esc_html( $pick_sd( 'বিস্তারিত →', 'Details →' ) ); ?></a>
					</div>

					<!-- Metric Card Navigation Links -->
					<div class="dnt-wc-metric-grid">
						<div class="dnt-wc-metric-card dnt-wc-quick-link" data-destination="wc-routine">
							<div>
								<div class="dnt-wc-card-head">
									<svg class="dnt-wc-card-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
									<h3><?php echo esc_html( $pick_sd( 'ক্লাস রুটিন', 'Class Routine' ) ); ?></h3>
								</div>
								<p><?php echo esc_html( $pick_sd( 'তোমার শ্রেণির বিষয়ভিত্তিক সাপ্তাহিক ক্লাস রুটিন ও সময়সূচি দেখুন।', 'View subject-wise weekly class schedule and timings for your class.' ) ); ?></p>
							</div>
							<span class="dnt-wc-card-link-btn"><?php echo esc_html( $pick_sd( 'রুটিন দেখুন →', 'View Routine →' ) ); ?></span>
						</div>

						<div class="dnt-wc-metric-card dnt-wc-quick-link" data-destination="wc-results">
							<div>
								<div class="dnt-wc-card-head">
									<svg class="dnt-wc-card-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
									<h3><?php echo esc_html( $pick_sd( 'পরীক্ষার ফলাফল', 'Exam Results' ) ); ?></h3>
								</div>
								<p><?php echo esc_html( $pick_sd( 'বিষয়ভিত্তিক প্রাপ্ত নম্বর, গ্রেড ও একাডেমিক জিপিএ (GPA) মার্কশিট দেখুন।', 'View subject-wise marks, letter grades, and GPA report card.' ) ); ?></p>
							</div>
							<span class="dnt-wc-card-link-btn"><?php echo esc_html( $pick_sd( 'মার্কশিট দেখুন →', 'View Marksheet →' ) ); ?></span>
						</div>
					</div>
				</div>

				<!-- PANE 2: CLASS ROUTINE SECTION -->
				<div id="wc-routine" class="dnt-wc-pane <?php echo ( 'wc-routine' === $active_tab ) ? 'is-active' : ''; ?>" role="tabpanel">
					<h3 class="dnt-wc-pane-title"><?php echo esc_html( $pick_sd( 'শ্রেণির ক্লাস রুটিন', 'Class Routine' ) ); ?></h3>
					<p class="dnt-wc-pane-sub"><?php echo esc_html( $pick_sd( 'তোমার শ্রেণির বিষয়ভিত্তিক সপ্তাহের সকল ক্লাসের সময়সূচি:', 'Weekly subject-wise class schedule for your class:' ) ); ?></p>

					<div class="dnt-wc-table-wrapper">
						<?php
						if ( ! empty( $routine_data ) ) :
							$days_order      = array( 'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' );
							$grouped_routine = array();

							foreach ( $routine_data as $item ) {
								$day_key = ucfirst( strtolower( trim( (string) $item->day_name ) ) );
								if ( ! isset( $grouped_routine[ $day_key ] ) ) {
									$grouped_routine[ $day_key ] = array();
								}
								$grouped_routine[ $day_key ][] = $item;
							}

							foreach ( $grouped_routine as $day => $slots ) {
								usort(
									$grouped_routine[ $day ],
									static function ( $a, $b ) {
										return strtotime( (string) $a->start_time ) - strtotime( (string) $b->start_time );
									}
								);
							}
							?>
							<div class="dnt-routine-grid-container">
								<?php
								foreach ( $days_order as $day_name ) :
									if ( empty( $grouped_routine[ $day_name ] ) ) {
										continue;
									}
									$slots     = $grouped_routine[ $day_name ];
									$day_label = isset( $bn_days[ $day_name ] ) ? $bn_days[ $day_name ] : $day_name;
									$day_short = substr( $day_name, 0, 3 );
									?>
									<div class="dnt-routine-day-row">
										<div class="dnt-routine-day-header">
											<span class="dnt-routine-day-title"><?php echo esc_html( $day_label ); ?></span>
											<span class="dnt-routine-day-badge"><?php echo esc_html( $day_short ); ?></span>
										</div>

										<div class="dnt-routine-slots-wrapper">
											<?php
											foreach ( $slots as $slot ) :
												$start_time = devnahian_convert_to_bangla_nums( gmdate( 'h:i A', strtotime( (string) $slot->start_time ) ) );
												$end_time   = devnahian_convert_to_bangla_nums( gmdate( 'h:i A', strtotime( (string) $slot->end_time ) ) );
												?>
												<div class="dnt-routine-slot-card">
													<div class="dnt-slot-time">
														<span><?php echo esc_html( $start_time . ' - ' . $end_time ); ?></span>
													</div>

													<div class="dnt-slot-subject">
														<?php echo esc_html( $slot->subject_name ); ?>
													</div>

													<div class="dnt-slot-meta">
														<span>
															<?php if ( ! empty( $slot->subject_code ) ) : ?>
																<?php echo esc_html( $pick_sd( 'কোড:', 'Code:' ) ); ?> <?php echo esc_html( devnahian_convert_to_bangla_nums( (string) $slot->subject_code ) ); ?>
															<?php else : ?>
																---
															<?php endif; ?>
														</span>

														<?php if ( ! empty( $slot->room_no ) ) : ?>
															<span class="dnt-slot-room">
																<?php echo esc_html( $pick_sd( 'কক্ষ:', 'Room:' ) ); ?> <?php echo esc_html( devnahian_convert_to_bangla_nums( (string) $slot->room_no ) ); ?>
															</span>
														<?php endif; ?>
													</div>
												</div>
											<?php endforeach; ?>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						<?php else : ?>
							<div class="dnt-empty-routine">
								<h4><?php echo esc_html( $pick_sd( 'কোনো রুটিন পাওয়া যায়নি', 'No Routine Found' ) ); ?></h4>
								<p><?php echo esc_html( $pick_sd( 'তোমার শ্রেণির ক্লাস রুটিন এখনো আপলোড করা হয়নি।', 'Class routine for your class has not been published yet.' ) ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<!-- PANE 3: DAY-WISE ATTENDANCE SECTION -->
				<div id="wc-attendance" class="dnt-wc-pane <?php echo ( 'wc-attendance' === $active_tab ) ? 'is-active' : ''; ?>" role="tabpanel">
					<h3 class="dnt-wc-pane-title"><?php echo esc_html( $pick_sd( 'দিনভিত্তিক উপস্থিতি রিপোর্ট', 'Daily Attendance Report' ) ); ?></h3>
					<p class="dnt-wc-pane-sub"><?php echo esc_html( $pick_sd( 'মাস ও বছর অনুযায়ী দৈনিক উপস্থিতি ট্র্যাকিং শীট:', 'Month and year-wise daily attendance tracking log:' ) ); ?></p>

					<?php
					$selected_month = isset( $_GET['att_month'] ) ? sanitize_text_field( wp_unslash( $_GET['att_month'] ) ) : gmdate( 'm' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$selected_year  = isset( $_GET['att_year'] ) ? sanitize_text_field( wp_unslash( $_GET['att_year'] ) ) : gmdate( 'Y' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended

					$months_list = array(
						'01' => $pick_sd( 'জানুয়ারি', 'January' ),
						'02' => $pick_sd( 'ফেব্রুয়ারি', 'February' ),
						'03' => $pick_sd( 'মার্চ', 'March' ),
						'04' => $pick_sd( 'এপ্রিল', 'April' ),
						'05' => $pick_sd( 'মে', 'May' ),
						'06' => $pick_sd( 'জুন', 'June' ),
						'07' => $pick_sd( 'জুলাই', 'July' ),
						'08' => $pick_sd( 'আগস্ট', 'August' ),
						'09' => $pick_sd( 'সেপ্টেম্বর', 'September' ),
						'10' => $pick_sd( 'অক্টোবর', 'October' ),
						'11' => $pick_sd( 'নভেম্বর', 'November' ),
						'12' => $pick_sd( 'ডিসেম্বর', 'December' ),
					);

					$filtered_logs = array();
					if ( ! empty( $attendance_logs ) ) {
						$filtered_logs = array_filter(
							$attendance_logs,
							static function ( $log ) use ( $selected_month, $selected_year ) {
								$log_time = strtotime( (string) $log->attendance_date );
								if ( ! $log_time ) {
									return false;
								}
								return ( gmdate( 'm', $log_time ) === $selected_month && gmdate( 'Y', $log_time ) === $selected_year );
							}
						);
					}

					// Calculate stats specifically for the filtered month/year.
					$filtered_total        = count( $filtered_logs );
					$present_days          = 0;
					$absent_days           = 0;
					$late_days             = 0;
					$attendance_percentage = 0;

					if ( $filtered_total > 0 ) {
						foreach ( $filtered_logs as $log ) {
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
						$attendance_percentage = (int) round( ( $present_days / $filtered_total ) * 100 );
					}
					?>

					<div class="dnt-att-filter-card">
						<div class="dnt-att-filter-title">
							<span><?php echo esc_html( $pick_sd( 'ফিল্টার করুন:', 'Filter by:' ) ); ?></span>
						</div>

						<form method="GET" action="" class="dnt-att-filter-form">
							<input type="hidden" name="tab" value="wc-attendance">
							<?php if ( isset( $_GET['page'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
								<input type="hidden" name="page" value="<?php echo esc_attr( sanitize_text_field( wp_unslash( $_GET['page'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>">
							<?php endif; ?>

							<select name="att_month" class="dnt-att-select" aria-label="<?php echo esc_attr( $pick_sd( 'মাস নির্বাচন করুন', 'Select Month' ) ); ?>">
								<?php foreach ( $months_list as $m_num => $m_name ) : ?>
									<option value="<?php echo esc_attr( $m_num ); ?>" <?php selected( $selected_month, $m_num ); ?>>
										<?php echo esc_html( $m_name ); ?>
									</option>
								<?php endforeach; ?>
							</select>

							<select name="att_year" class="dnt-att-select" aria-label="<?php echo esc_attr( $pick_sd( 'বছর নির্বাচন করুন', 'Select Year' ) ); ?>">
								<?php
								$current_yr = (int) gmdate( 'Y' );
								for ( $y = $current_yr; $y >= $current_yr - 5; $y-- ) :
									?>
									<option value="<?php echo esc_attr( (string) $y ); ?>" <?php selected( $selected_year, (string) $y ); ?>>
										<?php echo esc_html( devnahian_convert_to_bangla_nums( (string) $y ) ); ?>
									</option>
								<?php endfor; ?>
							</select>

							<button type="submit" class="dnt-att-btn-submit">
								<?php echo esc_html( $pick_sd( 'দেখুন', 'View' ) ); ?>
							</button>
						</form>
					</div>

					<div class="dnt-att-stats-grid">
						<div class="dnt-stat-card dnt-stat-card-present">
							<span class="dnt-stat-val dnt-stat-val--present"><?php echo esc_html( devnahian_convert_to_bangla_nums( (string) $attendance_percentage ) . '%' ); ?></span>
							<span class="dnt-stat-lbl dnt-stat-lbl--present"><?php echo esc_html( $pick_sd( 'মোট উপস্থিতি হার', 'Attendance Rate' ) ); ?></span>
						</div>

						<div class="dnt-stat-card dnt-stat-card-absent">
							<span class="dnt-stat-val dnt-stat-val--absent">
								<?php
								printf(
									/* translators: 1: Absent days count */
									esc_html( $pick_sd( '%1$s দিন', '%1$s Days' ) ),
									esc_html( devnahian_convert_to_bangla_nums( sprintf( '%02d', absint( $absent_days ) ) ) )
								);
								?>
							</span>
							<span class="dnt-stat-lbl dnt-stat-lbl--absent"><?php echo esc_html( $pick_sd( 'মোট অনুপস্থিতি', 'Total Absent' ) ); ?></span>
						</div>

						<div class="dnt-stat-card dnt-stat-card-late">
							<span class="dnt-stat-val dnt-stat-val--late">
								<?php
								printf(
									/* translators: 1: Late days count */
									esc_html( $pick_sd( '%1$s দিন', '%1$s Days' ) ),
									esc_html( devnahian_convert_to_bangla_nums( sprintf( '%02d', absint( $late_days ) ) ) )
								);
								?>
							</span>
							<span class="dnt-stat-lbl dnt-stat-lbl--late"><?php echo esc_html( $pick_sd( 'মোট বিলম্ব (Late)', 'Total Late' ) ); ?></span>
						</div>
					</div>

					<div class="dnt-wc-table-wrapper">
						<?php if ( ! empty( $filtered_logs ) ) : ?>
							<div class="dnt-att-table-card">
								<table class="dnt-att-table">
									<thead>
										<tr>
											<th><?php echo esc_html( $pick_sd( 'তারিখ', 'Date' ) ); ?></th>
											<th><?php echo esc_html( $pick_sd( 'বার', 'Day' ) ); ?></th>
											<th><?php echo esc_html( $pick_sd( 'প্রবেশের সময়', 'In Time' ) ); ?></th>
											<th><?php echo esc_html( $pick_sd( 'স্ট্যাটাস', 'Status' ) ); ?></th>
											<th><?php echo esc_html( $pick_sd( 'মন্তব্য / কারণ', 'Remarks' ) ); ?></th>
										</tr>
									</thead>
									<tbody>
										<?php
										foreach ( $filtered_logs as $log ) :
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
														<span class="dnt-badge-status dnt-badge-present"><?php echo esc_html( $pick_sd( 'উপস্থিত', 'Present' ) ); ?></span>
													<?php elseif ( 'late' === $status_val ) : ?>
														<span class="dnt-badge-status dnt-badge-late"><?php echo esc_html( $pick_sd( 'বিলম্বিত', 'Late' ) ); ?></span>
													<?php else : ?>
														<span class="dnt-badge-status dnt-badge-absent"><?php echo esc_html( $pick_sd( 'অনুপস্থিত', 'Absent' ) ); ?></span>
													<?php endif; ?>
												</td>
												<td><?php echo esc_html( ! empty( $log->remarks ) ? $log->remarks : '—' ); ?></td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						<?php else : ?>
							<div class="dnt-empty-state">
								<p><?php echo esc_html( $pick_sd( 'নির্বাচিত মাসের জন্য কোনো দিনভিত্তিক উপস্থিতি রেকর্ড পাওয়া যায়নি।', 'No attendance records found for the selected month.' ) ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<!-- PANE 4: EXAMINATION RESULTS SECTION -->
				<div id="wc-results" class="dnt-wc-pane <?php echo ( 'wc-results' === $active_tab ) ? 'is-active' : ''; ?>" role="tabpanel">
					<h3 class="dnt-wc-pane-title"><?php echo esc_html( $pick_sd( 'পরীক্ষার ফলাফল ও মার্কশিট', 'Exam Results & Marksheet' ) ); ?></h3>
					<p class="dnt-wc-pane-sub"><?php echo esc_html( $pick_sd( 'একাডেমিক পরীক্ষার বিষয়ভিত্তিক নম্বর ও বিস্তারিত লেটার গ্রেড বিবরণী:', 'Subject-wise marks and detailed letter grade sheet for academic exams:' ) ); ?></p>

					<?php
					$selected_exam   = isset( $_GET['res_exam'] ) ? sanitize_text_field( wp_unslash( $_GET['res_exam'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
					$grouped_exams   = array();
					$available_exams = array();

					if ( ! empty( $student_results ) ) {
						foreach ( $student_results as $res ) {
							$exam_title = ! empty( $res->exam_name ) ? (string) $res->exam_name : $pick_sd( 'সাধারণ পরীক্ষা', 'General Exam' );
							$exam_key   = sanitize_title( $exam_title );

							if ( ! isset( $available_exams[ $exam_key ] ) ) {
								$available_exams[ $exam_key ] = $exam_title;
							}

							if ( ! isset( $grouped_exams[ $exam_key ] ) ) {
								$grouped_exams[ $exam_key ] = array(
									'title'          => $exam_title,
									'subjects'       => array(),
									'total_obtained' => 0,
									'total_marks'    => 0,
									'gpa_sum'        => 0,
									'has_failed'     => false,
								);
							}

							$grouped_exams[ $exam_key ]['subjects'][]      = $res;
							$grouped_exams[ $exam_key ]['total_obtained'] += (float) $res->obtained_marks;
							$grouped_exams[ $exam_key ]['total_marks']    += (float) $res->total_marks;

							if ( isset( $res->gpa ) ) {
								$grouped_exams[ $exam_key ]['gpa_sum'] += (float) $res->gpa;
							}

							if ( isset( $res->grade ) && 'F' === strtoupper( trim( (string) $res->grade ) ) ) {
								$grouped_exams[ $exam_key ]['has_failed'] = true;
							}
						}
					}
					?>

					<div class="dnt-res-filter-card">
						<div class="dnt-res-filter-title">
							<span><?php echo esc_html( $pick_sd( 'পরীক্ষা নির্বাচন করুন:', 'Select Exam:' ) ); ?></span>
						</div>

						<form method="GET" action="" class="dnt-res-filter-form">
							<input type="hidden" name="tab" value="wc-results">
							<?php if ( isset( $_GET['page'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
								<input type="hidden" name="page" value="<?php echo esc_attr( sanitize_text_field( wp_unslash( $_GET['page'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>">
							<?php endif; ?>

							<select name="res_exam" class="dnt-res-select" aria-label="<?php echo esc_attr( $pick_sd( 'পরীক্ষা নির্বাচন করুন', 'Select Exam' ) ); ?>">
								<option value="all"><?php echo esc_html( $pick_sd( 'সকল পরীক্ষা', 'All Exams' ) ); ?></option>
								<?php foreach ( $available_exams as $e_key => $e_name ) : ?>
									<option value="<?php echo esc_attr( $e_key ); ?>" <?php selected( $selected_exam, $e_key ); ?>>
										<?php echo esc_html( $e_name ); ?>
									</option>
								<?php endforeach; ?>
							</select>

							<button type="submit" class="dnt-res-btn-submit">
								<?php echo esc_html( $pick_sd( 'ফলাফল দেখুন', 'Show Result' ) ); ?>
							</button>
						</form>
					</div>

					<div class="dnt-wc-table-wrapper">
						<?php if ( ! empty( $grouped_exams ) ) : ?>
							<div class="dnt-res-table-card">
								<table class="dnt-res-table">
									<thead>
										<tr>
											<th><?php echo esc_html( $pick_sd( 'পরীক্ষার নাম', 'Exam Name' ) ); ?></th>
											<th><?php echo esc_html( $pick_sd( 'মোট বিষয়', 'Subjects' ) ); ?></th>
											<th><?php echo esc_html( $pick_sd( 'মোট প্রাপ্ত নম্বর', 'Total Marks' ) ); ?></th>
											<th><?php echo esc_html( $pick_sd( 'গড় জিপিএ (GPA)', 'Average GPA' ) ); ?></th>
											<th><?php echo esc_html( $pick_sd( 'বিস্তারিত রিপোর্ট', 'Marksheet' ) ); ?></th>
										</tr>
									</thead>
									<tbody>
										<?php
										foreach ( $grouped_exams as $exam_key => $exam_data ) :
											if ( 'all' !== $selected_exam && $selected_exam !== $exam_key ) {
												continue;
											}

											$subject_count = count( $exam_data['subjects'] );
											$avg_gpa       = $subject_count > 0 ? number_format( $exam_data['gpa_sum'] / $subject_count, 2 ) : '0.00';

											if ( $exam_data['has_failed'] ) {
												$avg_gpa = '0.00 (F)';
											}
											?>
											<tr>
												<td><strong><?php echo esc_html( $exam_data['title'] ); ?></strong></td>
												<td>
													<?php
													printf(
														/* translators: 1: Subject count */
														esc_html( $pick_sd( '%1$s টি বিষয়', '%1$s Subjects' ) ),
														esc_html( devnahian_convert_to_bangla_nums( (string) $subject_count ) )
													);
													?>
												</td>
												<td><strong><?php echo esc_html( devnahian_convert_to_bangla_nums( $exam_data['total_obtained'] . ' / ' . $exam_data['total_marks'] ) ); ?></strong></td>
												<td>
													<span class="dnt-grade-badge <?php echo esc_attr( $exam_data['has_failed'] ? 'dnt-grade-f' : 'dnt-grade-aplus' ); ?>">
														<?php echo esc_html( devnahian_convert_to_bangla_nums( $avg_gpa ) ); ?>
													</span>
												</td>
												<td>
													<button type="button" class="dnt-res-btn-view" data-open-modal="dnt-modal-<?php echo esc_attr( $exam_key ); ?>">
														<?php echo esc_html( $pick_sd( 'মার্কশিট দেখুন', 'View Marksheet' ) ); ?>
													</button>
												</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>

							<?php foreach ( $grouped_exams as $exam_key => $exam_data ) : ?>
								<div id="dnt-modal-<?php echo esc_attr( $exam_key ); ?>" class="dnt-res-modal" role="dialog" aria-modal="true" aria-hidden="true">
									<div class="dnt-res-modal-content">
										<div class="dnt-res-modal-header">
											<div>
												<h4 class="dnt-res-modal-title"><?php echo esc_html( $exam_data['title'] ); ?></h4>
												<small class="dnt-res-modal-sub"><?php echo esc_html( $pick_sd( 'বিষয়ভিত্তিক বিস্তারিত নম্বরপত্র ও মার্কশিট', 'Subject-wise detailed marks and grade sheet' ) ); ?></small>
											</div>
											<button type="button" class="dnt-res-modal-close" data-close-modal aria-label="<?php echo esc_attr( $pick_sd( 'বন্ধ করুন', 'Close' ) ); ?>">&times;</button>
										</div>

										<div class="dnt-res-modal-body">
											<table class="dnt-detail-table">
												<thead>
													<tr>
														<th><?php echo esc_html( $pick_sd( 'বিষয়', 'Subject' ) ); ?></th>
														<th><?php echo esc_html( $pick_sd( 'তত্ত্বীয় (CQ)', 'CQ' ) ); ?></th>
														<th><?php echo esc_html( $pick_sd( 'নৈর্ব্যক্তিক (MCQ)', 'MCQ' ) ); ?></th>
														<th><?php echo esc_html( $pick_sd( 'ব্যবহারিক (PR)', 'Practical' ) ); ?></th>
														<th><?php echo esc_html( $pick_sd( 'মোট নম্বর', 'Total' ) ); ?></th>
														<th><?php echo esc_html( $pick_sd( 'গ্রেড', 'Grade' ) ); ?></th>
														<th><?php echo esc_html( $pick_sd( 'জিপিএ', 'GPA' ) ); ?></th>
													</tr>
												</thead>
												<tbody>
													<?php
													foreach ( $exam_data['subjects'] as $sub ) :
														$cq_mark   = isset( $sub->cq_marks ) ? devnahian_convert_to_bangla_nums( (string) $sub->cq_marks ) : '—';
														$mcq_mark  = isset( $sub->mcq_marks ) ? devnahian_convert_to_bangla_nums( (string) $sub->mcq_marks ) : '—';
														$pr_mark   = isset( $sub->practical_marks ) ? devnahian_convert_to_bangla_nums( (string) $sub->practical_marks ) : '—';
														$grade_cls = devnahian_get_grade_class( $sub->grade );
														?>
														<tr>
															<td><strong><?php echo esc_html( $sub->subject_name ); ?></strong></td>
															<td><?php echo esc_html( $cq_mark ); ?></td>
															<td><?php echo esc_html( $mcq_mark ); ?></td>
															<td><?php echo esc_html( $pr_mark ); ?></td>
															<td><strong><?php echo esc_html( devnahian_convert_to_bangla_nums( $sub->obtained_marks . ' / ' . $sub->total_marks ) ); ?></strong></td>
															<td><span class="dnt-grade-badge <?php echo esc_attr( $grade_cls ); ?>"><?php echo esc_html( $sub->grade ); ?></span></td>
															<td><strong><?php echo esc_html( devnahian_convert_to_bangla_nums( (string) $sub->gpa ) ); ?></strong></td>
														</tr>
													<?php endforeach; ?>
												</tbody>
											</table>

											<div class="dnt-res-modal-footer">
												<button type="button" class="dnt-res-btn-submit dnt-res-btn-close-secondary" data-close-modal>
													<?php echo esc_html( $pick_sd( 'বন্ধ করুন', 'Close' ) ); ?>
												</button>
											</div>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						<?php else : ?>
							<div class="dnt-empty-state">
								<p><?php echo esc_html( $pick_sd( 'তোমার কোনো পরীক্ষার ফলাফল এখনো প্রকাশিত হয়নি।', 'No examination results have been published yet.' ) ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<!-- PANE 5: PAYMENTS -->
				<div id="wc-payments" class="dnt-wc-pane <?php echo ( 'wc-payments' === $active_tab ) ? 'is-active' : ''; ?>" role="tabpanel">
					<h3 class="dnt-wc-pane-title"><?php echo esc_html( $pick_sd( 'ফি বিবরণী ও অনলাইন পেমেন্ট', 'Fee Statement & Payments' ) ); ?></h3>
					<p class="dnt-wc-pane-sub"><?php echo esc_html( $pick_sd( 'একাডেমিক সেশনের বকেয়া ও পরিশোধিত ফি-এর বিবরণী:', 'Details of paid and due academic fees for the session:' ) ); ?></p>

					<div class="dnt-wc-table-wrapper">
						<?php if ( ! empty( $fees_list ) ) : ?>
							<table class="dnt-wc-data-table">
								<thead>
									<tr>
										<th><?php echo esc_html( $pick_sd( 'ইনভয়েস আইডি', 'Invoice ID' ) ); ?></th>
										<th><?php echo esc_html( $pick_sd( 'ফি টাইপ', 'Fee Type' ) ); ?></th>
										<th><?php echo esc_html( $pick_sd( 'মাস/বছর', 'Month/Year' ) ); ?></th>
										<th><?php echo esc_html( $pick_sd( 'পরিমাণ', 'Amount' ) ); ?></th>
										<th><?php echo esc_html( $pick_sd( 'স্ট্যাটাস', 'Status' ) ); ?></th>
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
													<span class="dnt-fee-paid"><?php echo esc_html( $pick_sd( 'পরিশোধিত', 'Paid' ) ); ?></span>
												<?php else : ?>
													<span class="dnt-fee-due"><?php echo esc_html( $pick_sd( 'বকেয়া', 'Due' ) ); ?></span>
												<?php endif; ?>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						<?php else : ?>
							<div class="dnt-wc-empty-box">
								<p><?php echo esc_html( $pick_sd( 'কোনো পেমেন্ট লেজার ডাটা পাওয়া যায়নি।', 'No payment ledger records found.' ) ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<!-- PANE 6: NOTICES -->
				<div id="wc-notices-student" class="dnt-wc-pane <?php echo ( 'wc-notices-student' === $active_tab ) ? 'is-active' : ''; ?>" role="tabpanel">
					<h3 class="dnt-wc-pane-title"><?php echo esc_html( $pick_sd( 'শিক্ষার্থী নোটিশ বোর্ড', 'Student Notice Board' ) ); ?></h3>

					<?php if ( ! empty( $student_notices ) ) : ?>
						<?php
						foreach ( $student_notices as $notice ) :
							$date_raw  = ( ! empty( $notice->publish_date ) && '1970-01-01' !== $notice->publish_date )
								? $notice->publish_date
								: $notice->created_at;
							$notice_ts = ! empty( $date_raw ) ? strtotime( (string) $date_raw ) : false;
							$date_text = $notice_ts ? devnahian_convert_to_bangla_nums( gmdate( 'd F, Y', $notice_ts ) ) : '';
							$body_text = ! empty( $notice->description ) ? $notice->description : ( $notice->content ?? '' );
							?>
							<div class="dnt-wc-notice-card">
								<span class="dnt-wc-notice-badge"><?php echo esc_html( ! empty( $notice->notice_type ) ? $notice->notice_type : $pick_sd( 'নোটিশ', 'Notice' ) ); ?></span>
								<h4 class="dnt-wc-notice-title"><?php echo esc_html( $notice->title ); ?></h4>
								<?php if ( '' !== $date_text ) : ?>
									<small class="dnt-wc-notice-date">
										<?php
										printf(
											/* translators: 1: Notice publication date */
											esc_html( $pick_sd( 'প্রকাশের তারিখ: %1$s', 'Published Date: %1$s' ) ),
											esc_html( $date_text )
										);
										?>
									</small>
								<?php endif; ?>
								<p class="dnt-wc-notice-desc"><?php echo esc_html( $body_text ); ?></p>
								<?php if ( ! empty( $notice->attachment_url ) ) : ?>
									<a href="<?php echo esc_url( $notice->attachment_url ); ?>" target="_blank" rel="noopener noreferrer" download class="dnt-wc-notice-link">
										<?php echo esc_html( $pick_sd( 'সংযুক্ত ফাইল ডাউনলোড করুন', 'Download Attachment' ) ); ?>
									</a>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					<?php else : ?>
						<div class="dnt-wc-empty-box">
							<p><?php echo esc_html( $pick_sd( 'বর্তমানে কোনো নোটিশ নেই।', 'No notices available at the moment.' ) ); ?></p>
						</div>
					<?php endif; ?>
				</div>

			</main>
		</div>
	</div>
</div>

<?php get_footer(); ?>