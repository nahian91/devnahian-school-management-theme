<?php
/**
 * Template Name: Guardian Dashboard.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! headers_sent() ) {
	ob_start();
}
if ( ! session_id() && ! headers_sent() ) {
	session_start();
}

$is_session_logged_in = ! empty( $_SESSION['dnt_student_id'] ) && isset( $_SESSION['dnt_user_role'] ) && 'guardian' === $_SESSION['dnt_user_role'];
$is_wp_logged_in      = is_user_logged_in() && ( in_array( 'guardian', (array) wp_get_current_user()->roles, true ) || in_array( 'parent', (array) wp_get_current_user()->roles, true ) );

if ( ! $is_session_logged_in && ! $is_wp_logged_in ) {
	wp_safe_redirect( home_url( '/custom-login/?login=empty' ) );
	exit;
}

global $wpdb;

$table_students   = esc_sql( $wpdb->prefix . 'sms_students' );
$table_attendance = esc_sql( $wpdb->prefix . 'sms_attendance' );
$table_fees       = esc_sql( $wpdb->prefix . 'sms_fees' );
$table_notices    = esc_sql( $wpdb->prefix . 'sms_notices' );
$table_results    = esc_sql( $wpdb->prefix . 'sms_results' );
$table_exams      = esc_sql( $wpdb->prefix . 'sms_exams' );

$session_std_id = isset( $_SESSION['dnt_student_id'] ) ? absint( $_SESSION['dnt_student_id'] ) : 0;

$student = null;
if ( $session_std_id > 0 ) {
	$student = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT * FROM `{$table_students}` WHERE id = %d AND status = 'Active'",
			$session_std_id
		)
	);
}

if ( ! $student && is_user_logged_in() ) {
	$current_wp_user = wp_get_current_user();
	$student         = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT * FROM `{$table_students}` WHERE ( guardian_phone = %s OR student_email = %s ) AND status = 'Active'",
			$current_wp_user->user_login,
			$current_wp_user->user_email
		)
	);
}

$db_student_id = $student ? absint( $student->id ) : 0;
$guardian_name = ( $student && ! empty( $student->guardian_name ) ) ? $student->guardian_name : __( 'সম্মানিত অভিভাবক', 'devnahian-school-website' );
$student_name  = ( $student && ( ! empty( $student->name_bn ) || ! empty( $student->full_name ) ) )
	? ( ! empty( $student->name_bn ) ? $student->name_bn : $student->full_name )
	: 'N/A';

$attendance_logs       = array();
$total_days            = 0;
$present_days          = 0;
$absent_days           = 0;
$late_days             = 0;
$attendance_percentage = 0;

if ( $db_student_id > 0 ) {
	$attendance_logs = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT * FROM `{$table_attendance}` WHERE student_id = %d ORDER BY attendance_date DESC LIMIT 30",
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
if ( $db_student_id > 0 ) {
	$student_results = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT res.*, ex.exam_name
			 FROM `{$table_results}` res
			 INNER JOIN `{$table_exams}` ex ON res.exam_id = ex.id
			 WHERE res.student_id = %d
			 ORDER BY res.id DESC",
			$db_student_id
		)
	);
}

$fees_list        = array();
$total_due_amount = 0.00;

if ( $db_student_id > 0 ) {
	$fees_list        = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT * FROM `{$table_fees}` WHERE student_id = %d ORDER BY id DESC",
			$db_student_id
		)
	);
	$due_sum          = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT SUM(due_amount) FROM `{$table_fees}` WHERE student_id = %d AND payment_status != 'Paid'",
			$db_student_id
		)
	);
	$total_due_amount = $due_sum ? floatval( $due_sum ) : 0.00;
}

$guardian_notices = $wpdb->get_results(
	"SELECT * FROM `{$table_notices}` WHERE status = 'Published' AND ( target_audience = 'All' OR target_audience = 'Guardians' ) ORDER BY id DESC LIMIT 10"
);

$bn_days = array(
	'Saturday'  => __( 'শনিবার', 'devnahian-school-website' ),
	'Sunday'    => __( 'রবিবার', 'devnahian-school-website' ),
	'Monday'    => __( 'সোমবার', 'devnahian-school-website' ),
	'Tuesday'   => __( 'মঙ্গলবার', 'devnahian-school-website' ),
	'Wednesday' => __( 'বুধবার', 'devnahian-school-website' ),
	'Thursday'  => __( 'বৃহস্পতিবার', 'devnahian-school-website' ),
	'Friday'    => __( 'শুক্রবার', 'devnahian-school-website' ),
);

$dashboard_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$dashboard_inline_css = sprintf(
	':root{--dnt-wc-brand:#006a4e;--dnt-wc-brand-light:#f0fdf4;--dnt-wc-danger:#ef4444;--dnt-wc-danger-light:#fef2f2;--dnt-wc-body-bg:#fafafa;--dnt-wc-card-bg:#ffffff;--dnt-wc-text-main:#1e293b;--dnt-wc-text-sub:#64748b;--dnt-wc-border-clr:#e2e8f0;--dnt-wc-radius:8px;}
	.dnt-guardian-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}
	.dnt-wc-dashboard-wrapper{background-color:var(--dnt-wc-body-bg);padding:60px 0;font-family:inherit;}
	.dnt-wc-account-layout{display:flex;gap:40px;align-items:flex-start;}
	.dnt-wc-account-nav{width:25%%;flex-shrink:0;background:var(--dnt-wc-card-bg);border:1px solid var(--dnt-wc-border-clr);border-radius:var(--dnt-wc-radius);padding:10px 0;box-shadow:0 1px 3px rgba(0,0,0,0.02);}
	.dnt-wc-account-nav ul{list-style:none;padding:0;margin:0;}
	.dnt-wc-account-nav ul li a{display:flex;align-items:center;gap:14px;padding:14px 24px;color:var(--dnt-wc-text-main);font-weight:600;text-decoration:none;font-size:1rem;border-left:4px solid transparent;transition:all 0.2s cubic-bezier(0.4,0,0.2,1);cursor:pointer;}
	.dnt-wc-account-nav ul li:not(:last-child){border-bottom:1px solid #f1f5f9;}
	.dnt-wc-account-nav ul li a:hover,.dnt-wc-account-nav ul li.is-active a{color:var(--dnt-wc-brand);background-color:var(--dnt-wc-brand-light);border-left-color:var(--dnt-wc-brand);}
	.dnt-wc-account-nav ul li.dnt-logout-item a{color:var(--dnt-wc-danger);}
	.dnt-wc-account-nav ul li.dnt-logout-item a:hover{background-color:var(--dnt-wc-danger-light);border-left-color:var(--dnt-wc-danger);}
	.dnt-wc-nav-svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;flex-shrink:0;}
	.dnt-wc-account-content{width:75%%;background:var(--dnt-wc-card-bg);border:1px solid var(--dnt-wc-border-clr);border-radius:var(--dnt-wc-radius);padding:40px;box-shadow:0 1px 3px rgba(0,0,0,0.02);min-height:450px;}
	.dnt-wc-pane{display:none;}
	.dnt-wc-pane.is-active{display:block;animation:wcSlideUp 0.35s cubic-bezier(0.4,0,0.2,1);}
	@keyframes wcSlideUp{from{opacity:0;transform:translateY(8px);}to{opacity:1;transform:translateY(0);}}
	.dnt-wc-profile-overview{background:radial-gradient(circle at top right,var(--dnt-wc-brand-light) 0%%,transparent 70%%);border:1px solid var(--dnt-wc-border-clr);border-radius:var(--dnt-wc-radius);padding:24px;margin-bottom:30px;display:flex;justify-content:space-between;align-items:center;}
	.dnt-wc-user-meta h2{font-size:1.5rem;color:var(--dnt-wc-text-main);margin:0 0 6px 0;font-weight:700;}
	.dnt-wc-user-meta p{margin:0;color:var(--dnt-wc-text-sub);font-size:0.95rem;}
	.dnt-wc-child-pill{font-size:0.9rem;background:#fff;border:1px solid var(--dnt-wc-border-clr);padding:8px 14px;border-radius:20px;font-weight:600;}
	.dnt-wc-intro-copy{color:var(--dnt-wc-text-sub);margin-bottom:25px;}
	.dnt-wc-notice-banner{background-color:#fff;border:1px solid var(--dnt-wc-border-clr);border-left:4px solid var(--dnt-wc-brand);padding:16px 20px;border-radius:6px;display:flex;align-items:center;justify-content:space-between;margin-bottom:35px;}
	.dnt-wc-notice-text{display:flex;align-items:center;gap:12px;font-size:0.95rem;color:var(--dnt-wc-text-main);font-weight:600;}
	.dnt-wc-notice-icon{color:var(--dnt-wc-brand);width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:2;flex-shrink:0;}
	.dnt-wc-notice-shortcut{color:var(--dnt-wc-brand);font-weight:700;text-decoration:none;font-size:0.9rem;cursor:pointer;white-space:nowrap;}
	.dnt-wc-metric-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:24px;}
	.dnt-wc-metric-card{border:1px solid var(--dnt-wc-border-clr);border-radius:var(--dnt-wc-radius);padding:24px;transition:all 0.2s ease;cursor:pointer;display:flex;flex-direction:column;justify-content:space-between;}
	.dnt-wc-metric-card:hover{border-color:var(--dnt-wc-brand);box-shadow:0 4px 12px rgba(0,106,78,0.04);}
	.dnt-wc-card-head{display:flex;align-items:center;gap:12px;margin-bottom:12px;}
	.dnt-wc-card-icon{color:var(--dnt-wc-brand);width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:2;flex-shrink:0;}
	.dnt-wc-card-head h3{margin:0;font-size:1.15rem;font-weight:700;color:var(--dnt-wc-text-main);}
	.dnt-wc-metric-card p{margin:0 0 16px 0;font-size:0.95rem;color:var(--dnt-wc-text-sub);line-height:1.6;}
	.dnt-wc-card-link-btn{font-size:0.9rem;font-weight:700;color:var(--dnt-wc-brand);display:inline-flex;align-items:center;gap:4px;}
	.dnt-wc-pane-title{margin:0 0 8px 0;font-size:1.3rem;color:var(--dnt-wc-text-main);font-weight:700;}
	.dnt-wc-pane-sub{color:var(--dnt-wc-text-sub);margin-bottom:25px;font-size:0.95rem;}
	.dnt-wc-stats-row{display:flex;gap:15px;margin-bottom:25px;flex-wrap:wrap;}
	.dnt-wc-stat-box{padding:15px 25px;border-radius:6px;text-align:center;flex:1;}
	.dnt-wc-stat-box--present{background:#f0fdf4;border:1px solid #bbf7d0;}
	.dnt-wc-stat-box--absent{background:#fef2f2;border:1px solid #fecaca;}
	.dnt-wc-stat-box--late{background:#fef3c7;border:1px solid #fde68a;}
	.dnt-wc-stat-val{display:block;font-size:1.5rem;font-weight:700;}
	.dnt-wc-stat-box--present .dnt-wc-stat-val{color:#16a34a;}
	.dnt-wc-stat-box--absent .dnt-wc-stat-val{color:#dc2626;}
	.dnt-wc-stat-box--late .dnt-wc-stat-val{color:#d97706;}
	.dnt-wc-stat-lbl{font-weight:600;}
	.dnt-wc-stat-box--present .dnt-wc-stat-lbl{color:#15803d;}
	.dnt-wc-stat-box--absent .dnt-wc-stat-lbl{color:#b91c1c;}
	.dnt-wc-stat-box--late .dnt-wc-stat-lbl{color:#92400e;}
	.dnt-wc-table-wrapper{overflow-x:auto;margin-top:15px;}
	.dnt-wc-data-table{width:100%%;border-collapse:collapse;text-align:left;font-size:0.95rem;}
	.dnt-wc-data-table th{background:#f8fafc;color:var(--dnt-wc-text-main);font-weight:700;padding:14px 16px;border-bottom:2px solid var(--dnt-wc-border-clr);}
	.dnt-wc-data-table td{padding:14px 16px;border-bottom:1px solid var(--dnt-wc-border-clr);color:var(--dnt-wc-text-main);}
	.dnt-badge-status{display:inline-block;padding:4px 10px;border-radius:20px;font-size:0.8rem;font-weight:700;}
	.dnt-badge-present{background:#dcfce7;color:#16a34a;}
	.dnt-badge-absent{background:#fee2e2;color:#dc2626;}
	.dnt-badge-late{background:#fef3c7;color:#d97706;}
	.dnt-fee-paid{color:#16a34a;font-weight:700;}
	.dnt-fee-due{color:#d97706;font-weight:700;}
	.dnt-wc-empty-box{background:#f8fafc;border:1px dashed var(--dnt-wc-border-clr);padding:30px;border-radius:8px;text-align:center;}
	.dnt-wc-empty-box p{color:var(--dnt-wc-text-sub);margin:0;}
	.dnt-wc-notice-card{border:1px solid var(--dnt-wc-border-clr);padding:20px;border-radius:var(--dnt-wc-radius);background:#fff;margin-bottom:20px;}
	.dnt-wc-notice-badge{color:var(--dnt-wc-brand);font-size:0.85rem;font-weight:700;background:var(--dnt-wc-brand-light);padding:4px 8px;border-radius:4px;}
	.dnt-wc-notice-title{margin:12px 0 6px 0;font-size:1.15rem;color:var(--dnt-wc-text-main);font-weight:700;}
	.dnt-wc-notice-date{color:var(--dnt-wc-text-sub);display:block;margin-bottom:12px;}
	.dnt-wc-notice-desc{margin:0;color:#475569;font-size:0.95rem;line-height:1.6;}
	@media (max-width:992px){.dnt-wc-account-layout{flex-direction:column;gap:30px;}.dnt-wc-account-nav,.dnt-wc-account-content{width:100%%;}.dnt-wc-account-content{padding:30px;}}
	@media (max-width:576px){.dnt-wc-metric-grid{grid-template-columns:1fr;}.dnt-wc-profile-overview{flex-direction:column;align-items:flex-start;gap:15px;}}',
	$dashboard_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $dashboard_inline_css );

$dashboard_inline_js = "document.addEventListener('DOMContentLoaded',function(){var navItems=document.querySelectorAll('.dnt-wc-nav-item');var contentPanes=document.querySelectorAll('.dnt-wc-pane');var quickLinks=document.querySelectorAll('.dnt-wc-quick-link');var noticeShortcut=document.querySelector('.dnt-wc-notice-shortcut');function executeTabSwitch(targetId){navItems.forEach(function(item){item.classList.remove('is-active');});contentPanes.forEach(function(pane){pane.classList.remove('is-active');});var intendedNav=document.querySelector('.dnt-wc-nav-item[data-target=\"'+targetId+'\"]');var intendedPane=document.getElementById(targetId);if(intendedNav&&intendedPane){intendedNav.classList.add('is-active');intendedPane.classList.add('is-active');window.scrollTo({top:intendedPane.offsetTop-100,behavior:'smooth'});}}navItems.forEach(function(nav){nav.addEventListener('click',function(){var target=this.getAttribute('data-target');if(target){executeTabSwitch(target);}});});quickLinks.forEach(function(card){card.addEventListener('click',function(){var destination=this.getAttribute('data-destination');if(destination){executeTabSwitch(destination);}});});if(noticeShortcut){noticeShortcut.addEventListener('click',function(){executeTabSwitch('wc-notices-guardian');});}});";
wp_add_inline_script( 'devnahian-main', $dashboard_inline_js );

get_header();
?>

<!-- PAGE BANNER & BREADCRUMB -->
<section class="dnt-page-banner dnt-guardian-banner">
	<div class="dnt-container">
		<h1 class="dnt-page-title"><?php esc_html_e( 'অভিভাবক ড্যাশবোর্ড', 'devnahian-school-website' ); ?></h1>
		<div class="dnt-breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
					<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
				</svg> <?php esc_html_e( 'প্রথম পাতা', 'devnahian-school-website' ); ?>
			</a>
			<span>
				<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" class="dnt-breadcrumb-sep" aria-hidden="true">
					<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
				</svg>
			</span>
			<span class="dnt-breadcrumb-current"><?php esc_html_e( 'অভিভাবক পোর্টাল', 'devnahian-school-website' ); ?></span>
		</div>
	</div>
</section>

<div class="dnt-wc-dashboard-wrapper">
	<div class="dnt-container">
		<div class="dnt-wc-account-layout">

			<!-- LEFT NAVIGATION SIDEBAR -->
			<nav class="dnt-wc-account-nav" aria-label="<?php esc_attr_e( 'অভিভাবক ড্যাশবোর্ড মেনু', 'devnahian-school-website' ); ?>">
				<ul class="dnt-wc-tabs-trigger">
					<li class="dnt-wc-nav-item is-active" data-target="wc-dash-guardian">
						<a>
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
							<?php esc_html_e( 'ড্যাশবোর্ড', 'devnahian-school-website' ); ?>
						</a>
					</li>
					<li class="dnt-wc-nav-item" data-target="wc-attendance">
						<a>
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
							<?php esc_html_e( 'দিনভিত্তিক উপস্থিতি', 'devnahian-school-website' ); ?>
						</a>
					</li>
					<li class="dnt-wc-nav-item" data-target="wc-results">
						<a>
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
							<?php esc_html_e( 'পরীক্ষার ফলাফল', 'devnahian-school-website' ); ?>
						</a>
					</li>
					<li class="dnt-wc-nav-item" data-target="wc-payments">
						<a>
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2" ry="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
							<?php esc_html_e( 'ফি ও পেমেন্ট', 'devnahian-school-website' ); ?>
						</a>
					</li>
					<li class="dnt-wc-nav-item" data-target="wc-notices-guardian">
						<a>
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
							<?php esc_html_e( 'নোটিশ বোর্ড', 'devnahian-school-website' ); ?>
						</a>
					</li>
					<li class="dnt-logout-item">
						<?php
						$logout_url = wp_nonce_url( add_query_arg( 'action', 'dnt_logout', home_url( '/' ) ), 'dnt_logout_action' );
						?>
						<a href="<?php echo esc_url( $logout_url ); ?>">
							<svg class="dnt-wc-nav-svg" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
							<?php esc_html_e( 'লগআউট', 'devnahian-school-website' ); ?>
						</a>
					</li>
				</ul>
			</nav>

			<!-- RIGHT CONTENT CARD -->
			<main class="dnt-wc-account-content">

				<!-- PANE 1: GUARDIAN DASHBOARD OVERVIEW -->
				<div id="wc-dash-guardian" class="dnt-wc-pane is-active">
					<div class="dnt-wc-profile-overview">
						<div class="dnt-wc-user-meta">
							<h2><?php echo esc_html( $guardian_name ); ?></h2>
							<p>
								<?php esc_html_e( 'পোর্টাল স্ট্যাটাস:', 'devnahian-school-website' ); ?>
								<span class="dnt-fee-paid"><?php esc_html_e( 'সক্রিয় অভিভাবক অ্যাকাউন্ট', 'devnahian-school-website' ); ?></span>
							</p>
						</div>
						<div>
							<span class="dnt-wc-child-pill">
								<?php
								printf(
									/* translators: 1: Student name, 2: Student ID */
									esc_html__( 'সন্তান: %1$s (আইডি: %2$s)', 'devnahian-school-website' ),
									esc_html( $student_name ),
									esc_html( ( $student && ! empty( $student->student_id ) ) ? $student->student_id : 'N/A' )
								);
								?>
							</span>
						</div>
					</div>

					<p class="dnt-wc-intro-copy">
						<?php esc_html_e( 'অভিভাবক পোর্টাল ড্যাশবোর্ড থেকে আপনি আপনার সন্তানের দিনভিত্তিক ক্লাসে উপস্থিতির বিবরণ, পরীক্ষার রেজাল্ট, বকেয়া ফি এবং নতুন অফিশিয়াল নোটিশগুলো স্বাচ্ছন্দ্যে ট্র্যাকিং করতে পারেন।', 'devnahian-school-website' ); ?>
					</p>

					<!-- WooCommerce Custom Notice Box Component -->
					<div class="dnt-wc-notice-banner">
						<span class="dnt-wc-notice-text">
							<svg class="dnt-wc-notice-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
							<?php
							if ( $total_due_amount > 0 ) {
								printf(
									/* translators: 1: Formatted due amount */
									esc_html__( 'জরুরি আপডেট: আপনার মোট ৳ %1$s টাকা ফি পরিশোধ বকেয়া রয়েছে।', 'devnahian-school-website' ),
									esc_html( number_format( $total_due_amount, 2 ) )
								);
							} else {
								esc_html_e( 'আপনার সন্তানের সকল একাডেমিক ফি পরিশোধিত অবস্থায় রয়েছে। ধন্যবাদ।', 'devnahian-school-website' );
							}
							?>
						</span>
						<a class="dnt-wc-notice-shortcut"><?php esc_html_e( 'বিস্তারিত →', 'devnahian-school-website' ); ?></a>
					</div>

					<!-- Metric Card Navigation Links -->
					<div class="dnt-wc-metric-grid">
						<div class="dnt-wc-metric-card dnt-wc-quick-link" data-destination="wc-attendance">
							<div>
								<div class="dnt-wc-card-head">
									<svg class="dnt-wc-card-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
									<h3><?php esc_html_e( 'দিনভিত্তিক উপস্থিতি', 'devnahian-school-website' ); ?></h3>
								</div>
								<p><?php esc_html_e( 'আপনার সন্তানের দৈনন্দিন ক্লাসে উপস্থিতির বিস্তারিত বার ও তারিখভিত্তিক রিপোর্ট দেখুন।', 'devnahian-school-website' ); ?></p>
							</div>
							<span class="dnt-wc-card-link-btn"><?php esc_html_e( 'হাজিরা রেকর্ড →', 'devnahian-school-website' ); ?></span>
						</div>

						<div class="dnt-wc-metric-card dnt-wc-quick-link" data-destination="wc-results">
							<div>
								<div class="dnt-wc-card-head">
									<svg class="dnt-wc-card-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
									<h3><?php esc_html_e( 'পরীক্ষার ফলাফল', 'devnahian-school-website' ); ?></h3>
								</div>
								<p><?php esc_html_e( 'বিষয়ভিত্তিক প্রাপ্ত নম্বর, গ্রেড ও একাডেমিক জিপিএ (GPA) মার্কশিট দেখুন।', 'devnahian-school-website' ); ?></p>
							</div>
							<span class="dnt-wc-card-link-btn"><?php esc_html_e( 'মার্কশিট দেখুন →', 'devnahian-school-website' ); ?></span>
						</div>
					</div>
				</div>

				<!-- PANE 2: DAY-WISE ATTENDANCE SECTION -->
				<div id="wc-attendance" class="dnt-wc-pane">
					<h3 class="dnt-wc-pane-title"><?php esc_html_e( 'সন্তানের দিনভিত্তিক উপস্থিতি রিপোর্ট', 'devnahian-school-website' ); ?></h3>
					<p class="dnt-wc-pane-sub"><?php esc_html_e( 'সাম্প্রতিক ৩০ কার্যদিবসের দৈনিক উপস্থিতি ট্র্যাকিং শীট:', 'devnahian-school-website' ); ?></p>

					<div class="dnt-wc-stats-row">
						<div class="dnt-wc-stat-box dnt-wc-stat-box--present">
							<span class="dnt-wc-stat-val"><?php echo esc_html( $attendance_percentage . '%' ); ?></span>
							<small class="dnt-wc-stat-lbl"><?php esc_html_e( 'মোট উপস্থিতি হার', 'devnahian-school-website' ); ?></small>
						</div>
						<div class="dnt-wc-stat-box dnt-wc-stat-box--absent">
							<span class="dnt-wc-stat-val">
								<?php
								printf(
									/* translators: 1: Absent days count */
									esc_html__( '%02d দিন', 'devnahian-school-website' ),
									absint( $absent_days )
								);
								?>
							</span>
							<small class="dnt-wc-stat-lbl"><?php esc_html_e( 'মোট অনুপস্থিতি', 'devnahian-school-website' ); ?></small>
						</div>
						<div class="dnt-wc-stat-box dnt-wc-stat-box--late">
							<span class="dnt-wc-stat-val">
								<?php
								printf(
									/* translators: 1: Late days count */
									esc_html__( '%02d দিন', 'devnahian-school-website' ),
									absint( $late_days )
								);
								?>
							</span>
							<small class="dnt-wc-stat-lbl"><?php esc_html_e( 'মোট বিলম্ব (Late)', 'devnahian-school-website' ); ?></small>
						</div>
					</div>

					<div class="dnt-wc-table-wrapper">
						<?php if ( ! empty( $attendance_logs ) ) : ?>
							<table class="dnt-wc-data-table">
								<thead>
									<tr>
										<th><?php esc_html_e( 'তারিখ (Date)', 'devnahian-school-website' ); ?></th>
										<th><?php esc_html_e( 'বার (Day)', 'devnahian-school-website' ); ?></th>
										<th><?php esc_html_e( 'প্রবেশের সময়', 'devnahian-school-website' ); ?></th>
										<th><?php esc_html_e( 'স্ট্যাটাস', 'devnahian-school-website' ); ?></th>
										<th><?php esc_html_e( 'মন্তব্য / কারণ', 'devnahian-school-website' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php
									foreach ( $attendance_logs as $log ) :
										$timestamp  = strtotime( $log->attendance_date );
										$day_en     = $timestamp ? gmdate( 'l', $timestamp ) : '';
										$day_bn     = isset( $bn_days[ $day_en ] ) ? $bn_days[ $day_en ] : $day_en;
										$status_val = strtolower( trim( (string) $log->status ) );
										?>
										<tr>
											<td><strong><?php echo esc_html( $timestamp ? date_i18n( 'd F, Y', $timestamp ) : '' ); ?></strong></td>
											<td><?php echo esc_html( $day_bn ); ?></td>
											<td>
												<?php
												echo ! empty( $log->in_time ) ? esc_html( date_i18n( 'h:i A', strtotime( $log->in_time ) ) ) : 'N/A';
												?>
											</td>
											<td>
												<?php if ( 'present' === $status_val ) : ?>
													<span class="dnt-badge-status dnt-badge-present"><?php esc_html_e( 'উপস্থিত', 'devnahian-school-website' ); ?></span>
												<?php elseif ( 'late' === $status_val ) : ?>
													<span class="dnt-badge-status dnt-badge-late"><?php esc_html_e( 'বিলম্বিত', 'devnahian-school-website' ); ?></span>
												<?php else : ?>
													<span class="dnt-badge-status dnt-badge-absent"><?php esc_html_e( 'অনুপস্থিত', 'devnahian-school-website' ); ?></span>
												<?php endif; ?>
											</td>
											<td><?php echo esc_html( ! empty( $log->remarks ) ? $log->remarks : '—' ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						<?php else : ?>
							<div class="dnt-wc-empty-box">
								<p><?php esc_html_e( 'কোনো দিনভিত্তিক উপস্থিতি রেকর্ড পাওয়া যায়নি।', 'devnahian-school-website' ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<!-- PANE 3: EXAMINATION RESULTS SECTION -->
				<div id="wc-results" class="dnt-wc-pane">
					<h3 class="dnt-wc-pane-title"><?php esc_html_e( 'সন্তানের পরীক্ষার ফলাফল ও মার্কশিট', 'devnahian-school-website' ); ?></h3>
					<p class="dnt-wc-pane-sub"><?php esc_html_e( 'একাডেমিক পরীক্ষার বিষয়ভিত্তিক নম্বর ও লেটার গ্রেড বিবরণী:', 'devnahian-school-website' ); ?></p>

					<div class="dnt-wc-table-wrapper">
						<?php if ( ! empty( $student_results ) ) : ?>
							<table class="dnt-wc-data-table">
								<thead>
									<tr>
										<th><?php esc_html_e( 'পরীক্ষার নাম', 'devnahian-school-website' ); ?></th>
										<th><?php esc_html_e( 'বিষয়', 'devnahian-school-website' ); ?></th>
										<th><?php esc_html_e( 'প্রাপ্ত নম্বর', 'devnahian-school-website' ); ?></th>
										<th><?php esc_html_e( 'গ্রেড', 'devnahian-school-website' ); ?></th>
										<th><?php esc_html_e( 'জিপিএ (GPA)', 'devnahian-school-website' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $student_results as $res ) : ?>
										<tr>
											<td><strong><?php echo esc_html( $res->exam_name ); ?></strong></td>
											<td><?php echo esc_html( $res->subject_name ); ?></td>
											<td><?php echo esc_html( $res->obtained_marks . ' / ' . $res->total_marks ); ?></td>
											<td><span class="dnt-badge-status dnt-badge-late"><?php echo esc_html( $res->grade ); ?></span></td>
											<td><strong><?php echo esc_html( $res->gpa ); ?></strong></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						<?php else : ?>
							<div class="dnt-wc-empty-box">
								<p><?php esc_html_e( 'আপনার সন্তানের কোনো পরীক্ষার ফলাফল প্রকাশিত হয়নি।', 'devnahian-school-website' ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<!-- PANE 4: PAYMENTS -->
				<div id="wc-payments" class="dnt-wc-pane">
					<h3 class="dnt-wc-pane-title"><?php esc_html_e( 'ফি বিবরণী ও অনলাইন পেমেন্ট', 'devnahian-school-website' ); ?></h3>
					<p class="dnt-wc-pane-sub"><?php esc_html_e( 'একাডেমিক সেশনের বকেয়া ও পরিশোধিত ফি-এর বিবরণী:', 'devnahian-school-website' ); ?></p>

					<div class="dnt-wc-table-wrapper">
						<?php if ( ! empty( $fees_list ) ) : ?>
							<table class="dnt-wc-data-table">
								<thead>
									<tr>
										<th><?php esc_html_e( 'ইনভয়েস আইডি', 'devnahian-school-website' ); ?></th>
										<th><?php esc_html_e( 'ফি টাইপ', 'devnahian-school-website' ); ?></th>
										<th><?php esc_html_e( 'মাস/বছর', 'devnahian-school-website' ); ?></th>
										<th><?php esc_html_e( 'পরিমাণ', 'devnahian-school-website' ); ?></th>
										<th><?php esc_html_e( 'স্ট্যাটাস', 'devnahian-school-website' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $fees_list as $fee ) : ?>
										<tr>
											<td><strong>#<?php echo esc_html( $fee->invoice_id ); ?></strong></td>
											<td><?php echo esc_html( $fee->fee_type ); ?></td>
											<td><?php echo esc_html( $fee->fee_month . ' ' . $fee->fee_year ); ?></td>
											<td>৳ <?php echo esc_html( number_format( floatval( $fee->net_payable ), 2 ) ); ?></td>
											<td>
												<?php if ( 'Paid' === $fee->payment_status ) : ?>
													<span class="dnt-fee-paid"><?php esc_html_e( 'পরিশোধিত', 'devnahian-school-website' ); ?></span>
												<?php else : ?>
													<span class="dnt-fee-due"><?php esc_html_e( 'বকেয়া', 'devnahian-school-website' ); ?></span>
												<?php endif; ?>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						<?php else : ?>
							<div class="dnt-wc-empty-box">
								<p><?php esc_html_e( 'কোনো পেমেন্ট লেজার ডাটা পাওয়া যায়নি।', 'devnahian-school-website' ); ?></p>
							</div>
						<?php endif; ?>
					</div>
				</div>

				<!-- PANE 5: NOTICES -->
				<div id="wc-notices-guardian" class="dnt-wc-pane">
					<h3 class="dnt-wc-pane-title"><?php esc_html_e( 'অভিভাবক নোটিশ বোর্ড', 'devnahian-school-website' ); ?></h3>

					<?php if ( ! empty( $guardian_notices ) ) : ?>
						<?php
						foreach ( $guardian_notices as $notice ) :
							$notice_ts = ! empty( $notice->created_at ) ? strtotime( $notice->created_at ) : false;
							?>
							<div class="dnt-wc-notice-card">
								<span class="dnt-wc-notice-badge"><?php echo esc_html( $notice->notice_type ); ?></span>
								<h4 class="dnt-wc-notice-title"><?php echo esc_html( $notice->title ); ?></h4>
								<small class="dnt-wc-notice-date">
									<?php
									printf(
										/* translators: 1: Notice publication date */
										esc_html__( 'প্রকাশের তারিখ: %1$s', 'devnahian-school-website' ),
										esc_html( $notice_ts ? date_i18n( 'd F, Y', $notice_ts ) : '' )
									);
									?>
								</small>
								<p class="dnt-wc-notice-desc"><?php echo esc_html( $notice->description ); ?></p>
							</div>
						<?php endforeach; ?>
					<?php else : ?>
						<div class="dnt-wc-empty-box">
							<p><?php esc_html_e( 'বর্তমানে কোনো নোটিশ নেই।', 'devnahian-school-website' ); ?></p>
						</div>
					<?php endif; ?>
				</div>

			</main>
		</div>
	</div>
</div>

<?php get_footer(); ?>