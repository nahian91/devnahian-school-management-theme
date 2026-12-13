<?php
/* Template Name: Student Dashboard */

// 1. Prevent Direct Access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 2. Safe Output Buffering & Session Engine Guard
if ( ! headers_sent() ) {
    ob_start();
}
if ( ! session_id() && ! headers_sent() ) {
    session_start();
}

// 3. Authentication & Strict Role Check
$is_session_logged_in = ! empty( $_SESSION['dnt_student_id'] ) && isset( $_SESSION['dnt_user_role'] ) && 'student' === $_SESSION['dnt_user_role'];
$is_wp_logged_in      = is_user_logged_in() && in_array( 'student', (array) wp_get_current_user()->roles, true );

if ( ! $is_session_logged_in && ! $is_wp_logged_in ) {
    wp_safe_redirect( site_url( '/custom-login/?login=empty' ) );
    exit;
}

global $wpdb;

// Database Table Definitions
$table_students   = $wpdb->prefix . 'sms_students';
$table_attendance = $wpdb->prefix . 'sms_attendance';
$table_fees       = $wpdb->prefix . 'sms_fees';
$table_notices    = $wpdb->prefix . 'sms_notices';
$table_routine    = $wpdb->prefix . 'sms_routine';
$table_subjects   = $wpdb->prefix . 'sms_subjects';
$table_units      = $wpdb->prefix . 'sms_academic_units';
$table_results    = $wpdb->prefix . 'sms_results';
$table_exams      = $wpdb->prefix . 'sms_exams';

$session_std_id = isset( $_SESSION['dnt_student_id'] ) ? absint( $_SESSION['dnt_student_id'] ) : 0;

// Fetch Student Master Record
$student = null;
if ( $session_std_id > 0 ) {
    $student = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table_students} WHERE id = %d AND status = 'Active'", $session_std_id ) );
}

if ( ! $student && is_user_logged_in() ) {
    $current_wp_user = wp_get_current_user();
    $student         = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table_students} WHERE student_email = %s AND status = 'Active'", $current_wp_user->user_email ) );
}

$db_student_id = $student ? $student->id : 0;
$student_name  = $student ? ( $student->name_bn ?: $student->full_name ) : 'শিক্ষার্থী পোর্টাল';
$class_name    = $student ? $student->class_name : '';
$section_name  = $student ? $student->section_name : '';

// 4. Data Layer Executions

// A. Dynamic Day-Wise Attendance Data Engine
$attendance_logs       = array();
$total_days            = 0;
$present_days          = 0;
$absent_days           = 0;
$late_days             = 0;
$attendance_percentage = 0;

if ( $db_student_id > 0 ) {
    $attendance_logs = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table_attendance} WHERE student_id = %d ORDER BY attendance_date DESC LIMIT 30", $db_student_id ) );
    $total_days      = count( $attendance_logs );
    
    if ( $total_days > 0 ) {
        foreach ( $attendance_logs as $log ) {
            $status_lower = strtolower( trim( $log->status ) );
            if ( 'present' === $status_lower ) {
                $present_days++;
            } elseif ( 'absent' === $status_lower ) {
                $absent_days++;
            } elseif ( 'late' === $status_lower ) {
                $late_days++;
                $present_days++;
            }
        }
        $attendance_percentage = round( ( $present_days / $total_days ) * 100 );
    }
}

// B. Routine Matrix Resolution
$routine_data = array();
if ( ! empty( $class_name ) ) {
    $routine_sql = "
        SELECT r.*, s.subject_name, s.subject_code 
        FROM {$table_routine} r
        INNER JOIN {$table_subjects} s ON r.subject_id = s.id
        INNER JOIN {$table_units} u ON r.class_id = u.id
        WHERE u.class_name = %s
        ORDER BY FIELD(r.day_name, 'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'), r.start_time ASC
    ";
    $routine_data = $wpdb->get_results( $wpdb->prepare( $routine_sql, $class_name ) );
}

// C. Examination Result Engine
$student_results = array();
if ( $db_student_id > 0 ) {
    $results_sql = "
        SELECT res.*, ex.exam_name 
        FROM {$table_results} res
        INNER JOIN {$table_exams} ex ON res.exam_id = ex.id
        WHERE res.student_id = %d
        ORDER BY res.id DESC
    ";
    $student_results = $wpdb->get_results( $wpdb->prepare( $results_sql, $db_student_id ) );
}

// D. Dynamic Fee & Ledger Engine
$fees_list        = array();
$total_due_amount = 0.00;

if ( $db_student_id > 0 ) {
    $fees_list        = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$table_fees} WHERE student_id = %d ORDER BY id DESC", $db_student_id ) );
    $total_due_amount = $wpdb->get_var( $wpdb->prepare( "SELECT SUM(due_amount) FROM {$table_fees} WHERE student_id = %d AND payment_status != 'Paid'", $db_student_id ) );
    $total_due_amount = $total_due_amount ? floatval( $total_due_amount ) : 0.00;
}

// E. Dynamic Notice Engine
$student_notices = $wpdb->get_results( "SELECT * FROM {$table_notices} WHERE status = 'Published' AND (target_audience = 'All' OR target_audience = 'Students') ORDER BY id DESC LIMIT 10" );

// Helper array for English to Bengali Day Names
$bn_days = array(
    'Saturday'  => 'শনিবার',
    'Sunday'    => 'রবিবার',
    'Monday'    => 'সোমবার',
    'Tuesday'   => 'মঙ্গলবার',
    'Wednesday' => 'বুধবার',
    'Thursday'  => 'বৃহস্পতিবার',
    'Friday'    => 'শুক্রবার',
);

get_header();
?>

<!-- PAGE BANNER & BREADCRUMB -->
<section class="dnt-page-banner" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' ); ?>');">
    <div class="dnt-container">
        <h1 class="dnt-page-title"><?php esc_html_e( 'শিক্ষার্থী ড্যাশবোর্ড', 'ggisc' ); ?></h1>
        <div class="dnt-breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg> <?php esc_html_e( 'প্রথম পাতা', 'ggisc' ); ?>
            </a> 
            <span>
                <svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" style="opacity:0.7;">
                    <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
                </svg>
            </span> 
            <span style="color:var(--dnt-color-gray-300);"><?php esc_html_e( 'শিক্ষার্থী পোর্টাল', 'ggisc' ); ?></span>
        </div>
    </div>
</section>

<!-- ULTRA-PROFESSIONAL WC STYLE STUDENT DASHBOARD CSS -->
<style>
    :root {
        --dnt-wc-brand: #006a4e;
        --dnt-wc-brand-light: #f0fdf4;
        --dnt-wc-danger: #ef4444;
        --dnt-wc-danger-light: #fef2f2;
        --dnt-wc-body-bg: #fafafa;
        --dnt-wc-card-bg: #ffffff;
        --dnt-wc-text-main: #1e293b;
        --dnt-wc-text-sub: #64748b;
        --dnt-wc-border-clr: #e2e8f0;
        --dnt-wc-radius: 8px;
    }

    .dnt-wc-dashboard-wrapper {
        background-color: var(--dnt-wc-body-bg);
        padding: 60px 0;
        font-family: inherit;
    }

    .dnt-wc-account-layout {
        display: flex;
        gap: 40px;
        align-items: flex-start;
    }

    .dnt-wc-account-nav {
        width: 25%;
        flex-shrink: 0;
        background: var(--dnt-wc-card-bg);
        border: 1px solid var(--dnt-wc-border-clr);
        border-radius: var(--dnt-wc-radius);
        padding: 10px 0;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }

    .dnt-wc-account-nav ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .dnt-wc-account-nav ul li a {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 24px;
        color: var(--dnt-wc-text-main);
        font-weight: 600;
        text-decoration: none;
        font-size: 1rem;
        border-left: 4px solid transparent;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }

    .dnt-wc-account-nav ul li:not(:last-child) {
        border-bottom: 1px solid #f1f5f9;
    }

    .dnt-wc-account-nav ul li a:hover,
    .dnt-wc-account-nav ul li.is-active a {
        color: var(--dnt-wc-brand);
        background-color: var(--dnt-wc-brand-light);
        border-left-color: var(--dnt-wc-brand);
    }

    .dnt-wc-account-nav ul li.dnt-logout-item a {
        color: var(--dnt-wc-danger);
    }
    .dnt-wc-account-nav ul li.dnt-logout-item a:hover {
        background-color: var(--dnt-wc-danger-light);
        border-left-color: var(--dnt-wc-danger);
    }

    .dnt-wc-nav-svg {
        width: 20px;
        height: 20px;
        fill: none;
        stroke: currentColor;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
        flex-shrink: 0;
    }

    .dnt-wc-account-content {
        width: 75%;
        background: var(--dnt-wc-card-bg);
        border: 1px solid var(--dnt-wc-border-clr);
        border-radius: var(--dnt-wc-radius);
        padding: 40px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        min-height: 450px;
    }

    .dnt-wc-pane {
        display: none;
    }
    
    .dnt-wc-pane.is-active {
        display: block;
        animation: wcSlideUp 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes wcSlideUp {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .dnt-wc-profile-overview {
        background: radial-gradient(circle at top right, var(--dnt-wc-brand-light) 0%, transparent 70%);
        border: 1px solid var(--dnt-wc-border-clr);
        border-radius: var(--dnt-wc-radius);
        padding: 24px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .dnt-wc-user-meta h2 {
        font-size: 1.5rem;
        color: var(--dnt-wc-text-main);
        margin: 0 0 6px 0;
        font-weight: 700;
    }
    .dnt-wc-user-meta p {
        margin: 0;
        color: var(--dnt-wc-text-sub);
        font-size: 0.95rem;
    }

    .dnt-wc-notice-banner {
        background-color: #fff;
        border: 1px solid var(--dnt-wc-border-clr);
        border-left: 4px solid var(--dnt-wc-brand);
        padding: 16px 20px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 35px;
    }

    .dnt-wc-metric-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }

    .dnt-wc-metric-card {
        border: 1px solid var(--dnt-wc-border-clr);
        border-radius: var(--dnt-wc-radius);
        padding: 24px;
        transition: all 0.2s ease;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .dnt-wc-metric-card:hover {
        border-color: var(--dnt-wc-brand);
        box-shadow: 0 4px 12px rgba(0, 106, 78, 0.04);
    }

    .dnt-wc-card-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .dnt-wc-card-head h3 {
        margin: 0;
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--dnt-wc-text-main);
    }

    .dnt-wc-metric-card p {
        margin: 0 0 16px 0;
        font-size: 0.95rem;
        color: var(--dnt-wc-text-sub);
        line-height: 1.6;
    }

    .dnt-wc-card-link-btn {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--dnt-wc-brand);
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .dnt-wc-table-wrapper {
        overflow-x: auto;
        margin-top: 15px;
    }
    .dnt-wc-data-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 0.95rem;
    }
    .dnt-wc-data-table th {
        background: #f8fafc;
        color: var(--dnt-wc-text-main);
        font-weight: 700;
        padding: 14px 16px;
        border-bottom: 2px solid var(--dnt-wc-border-clr);
    }
    .dnt-wc-data-table td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--dnt-wc-border-clr);
        color: var(--dnt-wc-text-main);
    }

    .dnt-badge-status {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
    }
    .dnt-badge-present { background: #dcfce7; color: #16a34a; }
    .dnt-badge-absent { background: #fee2e2; color: #dc2626; }
    .dnt-badge-late { background: #fef3c7; color: #d97706; }

    @media (max-width: 992px) {
        .dnt-wc-account-layout { flex-direction: column; gap: 30px; }
        .dnt-wc-account-nav, .dnt-wc-account-content { width: 100%; }
        .dnt-wc-account-content { padding: 30px; }
    }
    @media (max-width: 576px) {
        .dnt-wc-metric-grid { grid-template-columns: 1fr; }
        .dnt-wc-profile-overview { flex-direction: column; align-items: flex-start; gap: 15px; }
    }
</style>

<div class="dnt-wc-dashboard-wrapper">
    <div class="dnt-container">
        <div class="dnt-wc-account-layout">
            
            <!-- LEFT NAVIGATION SIDEBAR -->
            <nav class="dnt-wc-account-nav">
                <ul class="dnt-wc-tabs-trigger">
                    <li class="dnt-wc-nav-item is-active" data-target="wc-dash-student">
                        <a>
                            <svg class="dnt-wc-nav-svg" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                            <?php esc_html_e( 'ড্যাশবোর্ড', 'ggisc' ); ?>
                        </a>
                    </li>
                    <li class="dnt-wc-nav-item" data-target="wc-routine">
                        <a>
                            <svg class="dnt-wc-nav-svg" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            <?php esc_html_e( 'ক্লাস রুটিন', 'ggisc' ); ?>
                        </a>
                    </li>
                    <li class="dnt-wc-nav-item" data-target="wc-attendance">
                        <a>
                            <svg class="dnt-wc-nav-svg" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            <?php esc_html_e( 'দিনভিত্তিক উপস্থিতি', 'ggisc' ); ?>
                        </a>
                    </li>
                    <li class="dnt-wc-nav-item" data-target="wc-results">
                        <a>
                            <svg class="dnt-wc-nav-svg" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                            <?php esc_html_e( 'পরীক্ষার ফলাফল', 'ggisc' ); ?>
                        </a>
                    </li>
                    <li class="dnt-wc-nav-item" data-target="wc-payments">
                        <a>
                            <svg class="dnt-wc-nav-svg" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2" ry="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                            <?php esc_html_e( 'ফি ও পেমেন্ট', 'ggisc' ); ?>
                        </a>
                    </li>
                    <li class="dnt-wc-nav-item" data-target="wc-notices-student">
                        <a>
                            <svg class="dnt-wc-nav-svg" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                            <?php esc_html_e( 'নোটিশ বোর্ড', 'ggisc' ); ?>
                        </a>
                    </li>
                    <li class="dnt-logout-item">
                        <?php 
                            $logout_url = wp_nonce_url( add_query_arg( 'action', 'dnt_logout', site_url('/') ), 'dnt_logout_action' ); 
                        ?>
                        <a href="<?php echo esc_url( $logout_url ); ?>">
                            <svg class="dnt-wc-nav-svg" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                            <?php esc_html_e( 'লগআউট', 'ggisc' ); ?>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- RIGHT CONTENT CARD -->
            <main class="dnt-wc-account-content">
                
                <!-- PANE 1: STUDENT DASHBOARD OVERVIEW -->
                <div id="wc-dash-student" class="dnt-wc-pane is-active">
                    <div class="dnt-wc-profile-overview">
                        <div class="dnt-wc-user-meta">
                            <h2><?php echo esc_html( sprintf( __( 'স্বাগতম, %s', 'ggisc' ), $student_name ) ); ?></h2>
                            <p><?php esc_html_e( 'পোর্টাল স্ট্যাটাস:', 'ggisc' ); ?> <span style="font-weight: 700; color: var(--dnt-wc-brand);"><?php esc_html_e( 'সক্রিয় শিক্ষার্থী অ্যাকাউন্ট', 'ggisc' ); ?></span></p>
                        </div>
                        <div>
                            <span style="font-size:0.9rem; background:#fff; border:1px solid var(--dnt-wc-border-clr); padding:8px 14px; border-radius:20px; font-weight:600;">
                                <?php esc_html_e( 'শ্রেণী:', 'ggisc' ); ?> <strong><?php echo esc_html( $class_name ?: 'N/A' ); ?></strong> | <?php esc_html_e( 'রোল:', 'ggisc' ); ?> <strong><?php echo esc_html( $student->roll_no ?? 'N/A' ); ?></strong>
                            </span>
                        </div>
                    </div>

                    <p style="color: var(--dnt-wc-text-sub); margin-bottom: 25px;">
                        <?php esc_html_e( 'শিক্ষার্থী পোর্টাল ড্যাশবোর্ড থেকে তোমার প্রতিদিনের ক্লাস রুটিন, উপস্থিতি রিপোর্ট, পরীক্ষার রেজাল্ট, বকেয়া ফি এবং ক্লাসের অফিশিয়াল নোটিশগুলো সরাসরি পর্যবেক্ষণ করতে পারো।', 'ggisc' ); ?>
                    </p>

                    <!-- WooCommerce Custom Notice Box Component -->
                    <div class="dnt-wc-notice-banner">
                        <span style="display: flex; align-items: center; gap: 12px; font-size: 0.95rem; color: var(--dnt-wc-text-main); font-weight: 600;">
                            <svg style="color: var(--dnt-wc-brand); width:20px; height:20px; fill:none; stroke:currentColor; stroke-width:2;" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                            <?php 
                                if ( $total_due_amount > 0 ) {
                                    echo esc_html( sprintf( __( 'জরুরি আপডেট: তোমার মোট ৳ %s টাকা একাডেমিক ফি বকেয়া রয়েছে।', 'ggisc' ), number_format( $total_due_amount, 2 ) ) );
                                } else {
                                    esc_html_e( 'তোমার সকল একাডেমিক ও টিউশন ফি পরিশোধিত অবস্থায় রয়েছে। ধন্যবাদ।', 'ggisc' );
                                }
                            ?>
                        </span>
                        <a class="dnt-wc-notice-shortcut" style="color: var(--dnt-wc-brand); font-weight: 700; text-decoration: none; font-size: 0.9rem; cursor: pointer; white-space: nowrap;"><?php esc_html_e( 'বিস্তারিত →', 'ggisc' ); ?></a>
                    </div>

                    <!-- Metric Card Navigation Links -->
                    <div class="dnt-wc-metric-grid">
                        <div class="dnt-wc-metric-card dnt-wc-quick-link" data-destination="wc-routine">
                            <div>
                                <div class="dnt-wc-card-head">
                                    <svg style="color: var(--dnt-wc-brand); width:22px; height:22px; fill:none; stroke:currentColor; stroke-width:2;" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                    <h3><?php esc_html_e( 'ক্লাস রুটিন', 'ggisc' ); ?></h3>
                                </div>
                                <p><?php esc_html_e( 'তোমার শ্রেণীর বিষয়ভিত্তিক সাপ্তাহিক ক্লাস রুটিন ও সময়সূচী দেখুন।', 'ggisc' ); ?></p>
                            </div>
                            <span class="dnt-wc-card-link-btn"><?php esc_html_e( 'রুটিন দেখুন →', 'ggisc' ); ?></span>
                        </div>

                        <div class="dnt-wc-metric-card dnt-wc-quick-link" data-destination="wc-results">
                            <div>
                                <div class="dnt-wc-card-head">
                                    <svg style="color: var(--dnt-wc-brand); width:22px; height:22px; fill:none; stroke:currentColor; stroke-width:2;" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                                    <h3><?php esc_html_e( 'পরীক্ষার ফলাফল', 'ggisc' ); ?></h3>
                                </div>
                                <p><?php esc_html_e( 'বিষয়ভিত্তিক প্রাপ্ত নম্বর, গ্রেড ও একাডেমিক জিপিএ (GPA) মার্কশিট দেখুন।', 'ggisc' ); ?></p>
                            </div>
                            <span class="dnt-wc-card-link-btn"><?php esc_html_e( 'মার্কশিট দেখুন →', 'ggisc' ); ?></span>
                        </div>
                    </div>
                </div>

                <!-- PANE 2: CLASS ROUTINE SECTION -->
                <div id="wc-routine" class="dnt-wc-pane">
    <style>
        .dnt-routine-grid-container {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .dnt-routine-day-row {
            display: flex;
            align-items: stretch;
            background: #ffffff;
            border: 1px solid var(--dnt-wc-border-clr, #e2e8f0);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .dnt-routine-day-row:hover {
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
        }

        /* Fixed Left Column for Day Name */
        .dnt-routine-day-header {
            min-width: 110px;
            max-width: 110px;
            background: #f8fafc;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 16px 12px;
            text-align: center;
        }

        .dnt-routine-day-title {
            font-size: 1.1rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 2px;
        }

        .dnt-routine-day-badge {
            font-size: 0.72rem;
            font-weight: 700;
            color: #0284c7;
            background: #e0f2fe;
            padding: 2px 8px;
            border-radius: 12px;
            text-transform: uppercase;
        }

        /* Right Scrollable Container for Time Slots */
        .dnt-routine-slots-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            overflow-x: auto;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        .dnt-routine-slots-wrapper::-webkit-scrollbar {
            height: 5px;
        }

        .dnt-routine-slots-wrapper::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        /* Single Class Time Slot Card */
        .dnt-routine-slot-card {
            min-width: 180px;
            max-width: 210px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-left: 4px solid #0284c7;
            border-radius: 8px;
            padding: 12px 14px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .dnt-routine-slot-card:hover {
            background: #ffffff;
            border-color: #0284c7;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.08);
        }

        .dnt-slot-time {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #0369a1;
            background: #e0f2fe;
            padding: 4px 8px;
            border-radius: 6px;
            width: fit-content;
        }

        .dnt-slot-subject {
            font-size: 0.92rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.3;
        }

        .dnt-slot-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.78rem;
            color: #64748b;
            margin-top: 2px;
            padding-top: 6px;
            border-top: 1px dashed #e2e8f0;
        }

        .dnt-slot-room {
            color: #15803d;
            font-weight: 700;
            background: #f0fdf4;
            padding: 2px 6px;
            border-radius: 4px;
            border: 1px solid #bbf7d0;
        }

        /* Empty State Styling */
        .dnt-empty-routine {
            background: #ffffff;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 40px 20px;
            text-align: center;
        }

        .dnt-empty-icon {
            width: 56px;
            height: 56px;
            background: #f1f5f9;
            color: #94a3b8;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px auto;
        }

        @media (max-width: 640px) {
            .dnt-routine-day-row {
                flex-direction: column;
            }
            .dnt-routine-day-header {
                min-width: 100%;
                max-width: 100%;
                border-right: none;
                border-bottom: 1px solid #e2e8f0;
                padding: 10px 16px;
                flex-direction: row;
                justify-content: space-between;
            }
            .dnt-routine-day-title {
                margin-bottom: 0;
            }
        }
    </style>

    <h3 style="margin: 0 0 8px 0; font-size: 1.3rem; color: var(--dnt-wc-text-main, #0f172a); font-weight: 700;">
        <?php esc_html_e( 'শ্রেণীর ক্লাস রুটিন', 'ggisc' ); ?>
    </h3>
    <p style="color: var(--dnt-wc-text-sub, #64748b); margin-bottom: 25px; font-size: 0.95rem;">
        <?php esc_html_e( 'তোমার শ্রেণীর বিষয়ভিত্তিক সপ্তাহের সকল ক্লাসের সময়সূচী:', 'ggisc' ); ?>
    </p>

    <div class="dnt-wc-table-wrapper">
        <?php if ( ! empty( $routine_data ) ) : 
            // 1. Group routine records by day_name and sort chronological order
            $days_order = array( 'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' );
            $grouped_routine = array();

            foreach ( $routine_data as $item ) {
                $day_key = ucfirst( strtolower( trim( $item->day_name ) ) );
                if ( ! isset( $grouped_routine[ $day_key ] ) ) {
                    $grouped_routine[ $day_key ] = array();
                }
                $grouped_routine[ $day_key ][] = $item;
            }

            // 2. Sort slots within each day by start_time
            foreach ( $grouped_routine as $day => $slots ) {
                usort( $grouped_routine[$day], function( $a, $b ) {
                    return strtotime( $a->start_time ) - strtotime( $b->start_time );
                });
            }
        ?>
            <div class="dnt-routine-grid-container">
                <?php foreach ( $days_order as $day_name ) : 
                    if ( empty( $grouped_routine[ $day_name ] ) ) {
                        continue; // Skip days without class schedules
                    }

                    $slots   = $grouped_routine[ $day_name ];
                    $day_bn  = isset( $bn_days[ $day_name ] ) ? $bn_days[ $day_name ] : $day_name;
                    $day_short = substr( $day_name, 0, 3 );
                ?>
                    <div class="dnt-routine-day-row">
                        <!-- Day Identifier Label -->
                        <div class="dnt-routine-day-header">
                            <span class="dnt-routine-day-title"><?php echo esc_html( $day_bn ); ?></span>
                            <span class="dnt-routine-day-badge"><?php echo esc_html( $day_short ); ?></span>
                        </div>

                        <!-- Horizontal Continuous Time Slots -->
                        <div class="dnt-routine-slots-wrapper">
                            <?php foreach ( $slots as $slot ) : 
                                $start_time = date( 'h:i A', strtotime( $slot->start_time ) );
                                $end_time   = date( 'h:i A', strtotime( $slot->end_time ) );
                            ?>
                                <div class="dnt-routine-slot-card">
                                    <div class="dnt-slot-time">
                                        <span class="dashicons dashicons-clock" style="font-size:12px; width:12px; height:12px;"></span>
                                        <span><?php echo esc_html( $start_time . ' - ' . $end_time ); ?></span>
                                    </div>
                                    
                                    <div class="dnt-slot-subject">
                                        <?php echo esc_html( $slot->subject_name ); ?>
                                    </div>

                                    <div class="dnt-slot-meta">
                                        <span>
                                            <?php if ( ! empty( $slot->subject_code ) ) : ?>
                                                <?php esc_html_e( 'কোড:', 'ggisc' ); ?> <?php echo esc_html( $slot->subject_code ); ?>
                                            <?php else : ?>
                                                ---
                                            <?php endif; ?>
                                        </span>

                                        <?php if ( ! empty( $slot->room_no ) ) : ?>
                                            <span class="dnt-slot-room">
                                                <?php esc_html_e( 'কক্ষ:', 'ggisc' ); ?> <?php echo esc_html( $slot->room_no ); ?>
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
                <div class="dnt-empty-icon">
                    <span class="dashicons dashicons-calendar-alt" style="font-size: 28px; width: 28px; height: 28px;"></span>
                </div>
                <h4 style="margin: 0 0 6px 0; font-size: 1.1rem; color: #334155; font-weight: 700;"><?php esc_html_e( 'কোন রুটিন পাওয়া যায়নি', 'ggisc' ); ?></h4>
                <p style="color: #64748b; margin: 0; font-size: 0.9rem;"><?php esc_html_e( 'তোমার শ্রেণীর ক্লাস রুটিন এখনো আপলোড করা হয়নি।', 'ggisc' ); ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

                <!-- PANE 3: DAY-WISE ATTENDANCE SECTION -->
<div id="wc-attendance" class="dnt-wc-pane">
    <style>
        /* Filter Bar Styles */
        .dnt-att-filter-card {
            background: #ffffff;
            border: 1px solid var(--dnt-wc-border-clr, #e2e8f0);
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .dnt-att-filter-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
            font-weight: 700;
            color: #1e293b;
        }

        .dnt-att-filter-form {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .dnt-att-select {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px 32px 8px 12px;
            font-size: 0.88rem;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
            transition: all 0.2s ease;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2064748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 14px;
            min-width: 130px;
        }

        .dnt-att-select:hover, .dnt-att-select:focus {
            background-color: #ffffff;
            border-color: #0284c7;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.1);
        }

        .dnt-att-btn-submit {
            background: #0284c7;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 9px 18px;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.2s ease, transform 0.1s ease;
        }

        .dnt-att-btn-submit:hover {
            background: #0369a1;
            transform: translateY(-1px);
        }

        /* Stat Summary Cards */
        .dnt-att-stats-grid {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .dnt-stat-card {
            flex: 1;
            min-width: 200px;
            padding: 16px 20px;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.2s ease;
        }

        .dnt-stat-card:hover {
            transform: translateY(-2px);
        }

        .dnt-stat-card-present {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        .dnt-stat-card-absent {
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .dnt-stat-card-late {
            background: #fef3c7;
            border: 1px solid #fde68a;
        }

        .dnt-stat-val {
            display: block;
            font-size: 1.6rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 4px;
        }

        .dnt-stat-lbl {
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* Modern Table Card */
        .dnt-att-table-card {
            background: #ffffff;
            border: 1px solid var(--dnt-wc-border-clr, #e2e8f0);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
        }

        .dnt-att-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            text-align: left;
            font-size: 0.92rem;
        }

        .dnt-att-table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 18px;
            border-bottom: 2px solid #e2e8f0;
        }

        .dnt-att-table td {
            padding: 14px 18px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            vertical-align: middle;
        }

        .dnt-att-table tbody tr:last-child td {
            border-bottom: none;
        }

        .dnt-att-table tbody tr:hover td {
            background: #f8fafc;
        }

        /* Status Badges */
        .dnt-badge-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .dnt-badge-present {
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .dnt-badge-late {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .dnt-badge-absent {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        /* Empty State */
        .dnt-empty-state {
            background: #ffffff;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 40px 20px;
            text-align: center;
        }

        @media (max-width: 640px) {
            .dnt-att-filter-card {
                flex-direction: column;
                align-items: stretch;
            }
            .dnt-att-filter-form {
                flex-direction: column;
                align-items: stretch;
            }
            .dnt-att-select, .dnt-att-btn-submit {
                width: 100%;
            }
        }
    </style>

    <h3 style="margin: 0 0 8px 0; font-size: 1.3rem; color: var(--dnt-wc-text-main, #0f172a); font-weight: 700;">
        <?php esc_html_e( 'দিনভিত্তিক উপস্থিতি রিপোর্ট', 'ggisc' ); ?>
    </h3>
    <p style="color: var(--dnt-wc-text-sub, #64748b); margin-bottom: 20px; font-size: 0.95rem;">
        <?php esc_html_e( 'মাস ও বছর অনুযায়ী দৈনিক উপস্থিতি ট্র্যাকিং শীট:', 'ggisc' ); ?>
    </p>

    <?php 
    // ------------------------------------------------------------------
    // Month & Year Filter Logic Processing
    // ------------------------------------------------------------------
    $selected_month = isset( $_GET['att_month'] ) ? sanitize_text_field( wp_unslash( $_GET['att_month'] ) ) : date( 'm' );
    $selected_year  = isset( $_GET['att_year'] )  ? sanitize_text_field( wp_unslash( $_GET['att_year'] ) )  : date( 'Y' );

    $bengali_months = array(
        '01' => 'জানুয়ারি',
        '02' => 'ফেব্রুয়ারি',
        '03' => 'মার্চ',
        '04' => 'এপ্রিল',
        '05' => 'মে',
        '06' => 'জুন',
        '07' => 'জুলাই',
        '08' => 'আগস্ট',
        '09' => 'সেপ্টেম্বর',
        '10' => 'অক্টোবর',
        '11' => 'নভেম্বর',
        '12' => 'ডিসেম্বর',
    );

    // Optional Filter applied array if provided in parent query context
    if ( ! empty( $attendance_logs ) ) {
        $filtered_logs = array_filter( $attendance_logs, function( $log ) use ( $selected_month, $selected_year ) {
            $log_time  = strtotime( $log->attendance_date );
            $log_month = date( 'm', $log_time );
            $log_year  = date( 'Y', $log_time );
            return ( $log_month === $selected_month && $log_year === $selected_year );
        });
    } else {
        $filtered_logs = array();
    }
    ?>

    <!-- Dropdown Filter Bar -->
    <div class="dnt-att-filter-card">
        <div class="dnt-att-filter-title">
            <span class="dashicons dashicons-filter" style="color: #0284c7;"></span>
            <span><?php esc_html_e( 'ফিল্টার করুন:', 'ggisc' ); ?></span>
        </div>

        <form method="GET" action="" class="dnt-att-filter-form">
            <!-- Retain active tab or pane parameters if present in URL -->
            <?php if ( isset( $_GET['page'] ) ) : ?>
                <input type="hidden" name="page" value="<?php echo esc_attr( sanitize_text_field( wp_unslash( $_GET['page'] ) ) ); ?>">
            <?php endif; ?>
            <?php if ( isset( $_GET['tab'] ) ) : ?>
                <input type="hidden" name="tab" value="<?php echo esc_attr( sanitize_text_field( wp_unslash( $_GET['tab'] ) ) ); ?>">
            <?php endif; ?>

            <!-- Month Dropdown -->
            <select name="att_month" class="dnt-att-select">
                <?php foreach ( $bengali_months as $m_num => $m_name ) : ?>
                    <option value="<?php echo esc_attr( $m_num ); ?>" <?php selected( $selected_month, $m_num ); ?>>
                        <?php echo esc_html( $m_name ); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Year Dropdown -->
            <select name="att_year" class="dnt-att-select">
                <?php 
                $current_yr = (int) date( 'Y' );
                for ( $y = $current_yr; $y >= $current_yr - 5; $y-- ) : 
                ?>
                    <option value="<?php echo esc_attr( $y ); ?>" <?php selected( $selected_year, (string) $y ); ?>>
                        <?php echo esc_html( $y ); ?>
                    </option>
                <?php endfor; ?>
            </select>

            <button type="submit" class="dnt-att-btn-submit">
                <span class="dashicons dashicons-search" style="font-size:16px; width:16px; height:16px;"></span>
                <?php esc_html_e( 'দেখুন', 'ggisc' ); ?>
            </button>
        </form>
    </div>

    <!-- Attendance Stats Summary Cards -->
    <div class="dnt-att-stats-grid">
        <div class="dnt-stat-card dnt-stat-card-present">
            <span class="dnt-stat-val" style="color: #16a34a;"><?php echo esc_html( $attendance_percentage . '%' ); ?></span>
            <span class="dnt-stat-lbl" style="color: #15803d;"><?php esc_html_e( 'মোট উপস্থিতি হার', 'ggisc' ); ?></span>
        </div>

        <div class="dnt-stat-card dnt-stat-card-absent">
            <span class="dnt-stat-val" style="color: #dc2626;"><?php echo esc_html( sprintf( __( '%02d দিন', 'ggisc' ), $absent_days ) ); ?></span>
            <span class="dnt-stat-lbl" style="color: #b91c1c;"><?php esc_html_e( 'মোট অনুপস্থিতি', 'ggisc' ); ?></span>
        </div>

        <div class="dnt-stat-card dnt-stat-card-late">
            <span class="dnt-stat-val" style="color: #d97706;"><?php echo esc_html( sprintf( __( '%02d দিন', 'ggisc' ), $late_days ) ); ?></span>
            <span class="dnt-stat-lbl" style="color: #92400e;"><?php esc_html_e( 'মোট বিলম্ব (Late)', 'ggisc' ); ?></span>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="dnt-wc-table-wrapper">
        <?php if ( ! empty( $filtered_logs ) ) : ?>
            <div class="dnt-att-table-card">
                <table class="dnt-att-table">
                    <thead>
                        <tr>
                            <th style="width:25%;"><?php esc_html_e( 'তারিখ (Date)', 'ggisc' ); ?></th>
                            <th style="width:18%;"><?php esc_html_e( 'বার (Day)', 'ggisc' ); ?></th>
                            <th style="width:20%;"><?php esc_html_e( 'প্রবেশের সময়', 'ggisc' ); ?></th>
                            <th style="width:17%;"><?php esc_html_e( 'স্ট্যাটাস', 'ggisc' ); ?></th>
                            <th style="width:20%;"><?php esc_html_e( 'মন্তব্য / কারণ', 'ggisc' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $filtered_logs as $log ) : 
                            $timestamp  = strtotime( $log->attendance_date );
                            $day_en     = date( 'l', $timestamp );
                            $day_bn     = isset( $bn_days[$day_en] ) ? $bn_days[$day_en] : $day_en;
                            $status_val = strtolower( trim( $log->status ) );
                        ?>
                            <tr>
                                <td><strong><?php echo esc_html( date( 'd F, Y', $timestamp ) ); ?></strong></td>
                                <td><?php echo esc_html( $day_bn ); ?></td>
                                <td>
                                    <?php 
                                        echo ! empty( $log->in_time ) ? esc_html( date( 'h:i A', strtotime( $log->in_time ) ) ) : 'N/A'; 
                                    ?>
                                </td>
                                <td>
                                    <?php if ( 'present' === $status_val ) : ?>
                                        <span class="dnt-badge-status dnt-badge-present"><?php esc_html_e( 'উপস্থিত', 'ggisc' ); ?></span>
                                    <?php elseif ( 'late' === $status_val ) : ?>
                                        <span class="dnt-badge-status dnt-badge-late"><?php esc_html_e( 'বিলম্বিত', 'ggisc' ); ?></span>
                                    <?php else : ?>
                                        <span class="dnt-badge-status dnt-badge-absent"><?php esc_html_e( 'অনুপস্থিত', 'ggisc' ); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo esc_html( $log->remarks ?: '—' ); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else : ?>
            <div class="dnt-empty-state">
                <div style="width: 50px; height: 50px; background: #f1f5f9; color: #94a3b8; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px auto;">
                    <span class="dashicons dashicons-calendar" style="font-size: 24px; width: 24px; height: 24px;"></span>
                </div>
                <p style="color: #64748b; margin: 0; font-size: 0.95rem; font-weight: 500;">
                    <?php esc_html_e( 'নির্বাচিত মাসের জন্য কোনো দিনভিত্তিক উপস্থিতি রেকর্ড পাওয়া যায়নি।', 'ggisc' ); ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

                <!-- PANE 4: EXAMINATION RESULTS SECTION -->
<div id="wc-results" class="dnt-wc-pane">
    <style>
        /* Scoped Exam Results Styles */
        .dnt-res-filter-card {
            background: #ffffff;
            border: 1px solid var(--dnt-wc-border-clr, #e2e8f0);
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .dnt-res-filter-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a;
        }

        .dnt-res-filter-form {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .dnt-res-select {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px 32px 8px 12px;
            font-size: 0.88rem;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
            transition: all 0.2s ease;
            outline: none;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2064748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 14px;
            min-width: 160px;
        }

        .dnt-res-select:hover, .dnt-res-select:focus {
            background-color: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .dnt-res-btn-submit {
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 9px 18px;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background 0.2s ease, transform 0.1s ease;
        }

        .dnt-res-btn-submit:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        /* Results Main Card & Table */
        .dnt-res-table-card {
            background: #ffffff;
            border: 1px solid var(--dnt-wc-border-clr, #e2e8f0);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
            margin-bottom: 24px;
        }

        .dnt-res-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            text-align: left;
            font-size: 0.92rem;
        }

        .dnt-res-table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 18px;
            border-bottom: 2px solid #e2e8f0;
        }

        .dnt-res-table td {
            padding: 14px 18px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            vertical-align: middle;
        }

        .dnt-res-table tbody tr:last-child td {
            border-bottom: none;
        }

        .dnt-res-table tbody tr:hover td {
            background: #f8fafc;
        }

        /* Grade Badges */
        .dnt-grade-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.82rem;
            font-weight: 800;
            letter-spacing: 0.3px;
        }

        .dnt-grade-aplus, .dnt-grade-a, .dnt-grade-aminus {
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        .dnt-grade-b, .dnt-grade-c, .dnt-grade-d {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .dnt-grade-f {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        /* Action View Details Button */
        .dnt-res-btn-view {
            background: #f1f5f9;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 6px 14px;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .dnt-res-btn-view:hover {
            background: #2563eb;
            color: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.2);
        }

        /* Modal Popup Styles */
        .dnt-res-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 99999;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            transition: opacity 0.25s ease;
        }

        .dnt-res-modal.dnt-modal-open {
            display: flex;
            opacity: 1;
        }

        .dnt-res-modal-content {
            background: #ffffff;
            border-radius: 16px;
            max-width: 750px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            animation: dntModalSlide 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes dntModalSlide {
            from { transform: translateY(20px) scale(0.97); }
            to { transform: translateY(0) scale(1); }
        }

        .dnt-res-modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
        }

        .dnt-res-modal-title {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
        }

        .dnt-res-modal-close {
            background: #e2e8f0;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #475569;
            font-size: 18px;
            transition: all 0.2s ease;
        }

        .dnt-res-modal-close:hover {
            background: #ef4444;
            color: #ffffff;
        }

        .dnt-res-modal-body {
            padding: 24px;
        }

        /* Detail Breakdown Table */
        .dnt-detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 0.88rem;
        }

        .dnt-detail-table th {
            background: #f1f5f9;
            color: #334155;
            text-align: left;
            padding: 10px 12px;
            font-weight: 700;
            border: 1px solid #e2e8f0;
        }

        .dnt-detail-table td {
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            color: #475569;
        }

        .dnt-detail-table tr:nth-child(even) {
            background: #f8fafc;
        }

        .dnt-empty-state {
            background: #ffffff;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 40px 20px;
            text-align: center;
        }

        @media (max-width: 640px) {
            .dnt-res-filter-card {
                flex-direction: column;
                align-items: stretch;
            }
            .dnt-res-filter-form {
                flex-direction: column;
                align-items: stretch;
            }
            .dnt-res-select, .dnt-res-btn-submit {
                width: 100%;
            }
        }
    </style>

    <h3 style="margin: 0 0 8px 0; font-size: 1.3rem; color: var(--dnt-wc-text-main, #0f172a); font-weight: 700;">
        <?php esc_html_e( 'পরীক্ষার ফলাফল ও মার্কশিট', 'ggisc' ); ?>
    </h3>
    <p style="color: var(--dnt-wc-text-sub, #64748b); margin-bottom: 25px; font-size: 0.95rem;">
        <?php esc_html_e( 'একাডেমিক পরীক্ষার বিষয়ভিত্তিক নম্বর ও বিস্তারিত লেটার গ্রেড বিবরণী:', 'ggisc' ); ?>
    </p>

    <?php 
    // ------------------------------------------------------------------
    // Exam Filter & Grouping Processing Logic
    // ------------------------------------------------------------------
    $selected_exam = isset( $_GET['res_exam'] ) ? sanitize_text_field( wp_unslash( $_GET['res_exam'] ) ) : 'all';
    
    // Group raw flat results by Exam Name / ID
    $grouped_exams = array();
    $available_exams = array();

    if ( ! empty( $student_results ) ) {
        foreach ( $student_results as $res ) {
            $exam_title = ! empty( $res->exam_name ) ? $res->exam_name : __( 'সাধারণ পরীক্ষা', 'ggisc' );
            $exam_key   = sanitize_title( $exam_title );

            if ( ! isset( $available_exams[$exam_key] ) ) {
                $available_exams[$exam_key] = $exam_title;
            }

            if ( ! isset( $grouped_exams[$exam_key] ) ) {
                $grouped_exams[$exam_key] = array(
                    'title'       => $exam_title,
                    'subjects'    => array(),
                    'total_obtained' => 0,
                    'total_marks' => 0,
                    'gpa_sum'     => 0,
                    'has_failed'  => false,
                );
            }

            $grouped_exams[$exam_key]['subjects'][] = $res;
            $grouped_exams[$exam_key]['total_obtained'] += (float) $res->obtained_marks;
            $grouped_exams[$exam_key]['total_marks']    += (float) $res->total_marks;
            
            if ( isset( $res->gpa ) ) {
                $grouped_exams[$exam_key]['gpa_sum'] += (float) $res->gpa;
            }

            if ( isset( $res->grade ) && 'F' === strtoupper( trim( $res->grade ) ) ) {
                $grouped_exams[$exam_key]['has_failed'] = true;
            }
        }
    }

    // Helper Function for Grade Badges
    if ( ! function_exists( 'dnt_get_grade_class' ) ) {
        function dnt_get_grade_class( $grade ) {
            $grade = strtoupper( trim( $grade ) );
            switch ( $grade ) {
                case 'A+': return 'dnt-grade-aplus';
                case 'A':  return 'dnt-grade-a';
                case 'A-': return 'dnt-grade-aminus';
                case 'B':  return 'dnt-grade-b';
                case 'C':  return 'dnt-grade-c';
                case 'D':  return 'dnt-grade-d';
                case 'F':  return 'dnt-grade-f';
                default:   return 'dnt-grade-b';
            }
        }
    }
    ?>

    <!-- Filter Bar -->
    <div class="dnt-res-filter-card">
        <div class="dnt-res-filter-title">
            <span class="dashicons dashicons-filter" style="color: #2563eb;"></span>
            <span><?php esc_html_e( 'পরীক্ষা নির্বাচন করুন:', 'ggisc' ); ?></span>
        </div>

        <form method="GET" action="" class="dnt-res-filter-form">
            <?php if ( isset( $_GET['page'] ) ) : ?>
                <input type="hidden" name="page" value="<?php echo esc_attr( sanitize_text_field( wp_unslash( $_GET['page'] ) ) ); ?>">
            <?php endif; ?>
            <?php if ( isset( $_GET['tab'] ) ) : ?>
                <input type="hidden" name="tab" value="<?php echo esc_attr( sanitize_text_field( wp_unslash( $_GET['tab'] ) ) ); ?>">
            <?php endif; ?>

            <select name="res_exam" class="dnt-res-select">
                <option value="all"><?php esc_html_e( 'সকল পরীক্ষা (All Exams)', 'ggisc' ); ?></option>
                <?php foreach ( $available_exams as $e_key => $e_name ) : ?>
                    <option value="<?php echo esc_attr( $e_key ); ?>" <?php selected( $selected_exam, $e_key ); ?>>
                        <?php echo esc_html( $e_name ); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="dnt-res-btn-submit">
                <span class="dashicons dashicons-search" style="font-size:16px; width:16px; height:16px;"></span>
                <?php esc_html_e( 'ফলাফল দেখুন', 'ggisc' ); ?>
            </button>
        </form>
    </div>

    <!-- Main Results Table -->
    <div class="dnt-wc-table-wrapper">
        <?php if ( ! empty( $grouped_exams ) ) : ?>
            <div class="dnt-res-table-card">
                <table class="dnt-res-table">
                    <thead>
                        <tr>
                            <th style="width: 30%;"><?php esc_html_e( 'পরীক্ষার নাম', 'ggisc' ); ?></th>
                            <th style="width: 15%;"><?php esc_html_e( 'মোট বিষয়', 'ggisc' ); ?></th>
                            <th style="width: 20%;"><?php esc_html_e( 'মোট প্রাপ্ত নম্বর', 'ggisc' ); ?></th>
                            <th style="width: 15%;"><?php esc_html_e( 'গড় জিপিএ (GPA)', 'ggisc' ); ?></th>
                            <th style="width: 20%; text-align: center;"><?php esc_html_e( 'বিস্তারিত রিপোর্ট', 'ggisc' ); ?></th>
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
                                <td>
                                    <strong style="color: #0f172a; font-size: 0.98rem;"><?php echo esc_html( $exam_data['title'] ); ?></strong>
                                </td>
                                <td><?php echo esc_html( sprintf( __( '%d টি বিষয়', 'ggisc' ), $subject_count ) ); ?></td>
                                <td>
                                    <strong><?php echo esc_html( $exam_data['total_obtained'] . ' / ' . $exam_data['total_marks'] ); ?></strong>
                                </td>
                                <td>
                                    <span class="dnt-grade-badge <?php echo esc_attr( $exam_data['has_failed'] ? 'dnt-grade-f' : 'dnt-grade-aplus' ); ?>">
                                        <?php echo esc_html( $avg_gpa ); ?>
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <button type="button" class="dnt-res-btn-view" onclick="dntOpenResultModal('dnt-modal-<?php echo esc_attr( $exam_key ); ?>')">
                                        <span class="dashicons dashicons-visibility" style="font-size:16px; width:16px; height:16px;"></span>
                                        <?php esc_html_e( 'মার্কশিট দেখুন', 'ggisc' ); ?>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Subject-Wise Details Modals for each Exam -->
            <?php foreach ( $grouped_exams as $exam_key => $exam_data ) : ?>
                <div id="dnt-modal-<?php echo esc_attr( $exam_key ); ?>" class="dnt-res-modal" onclick="dntCloseModalOnBackdrop(event, 'dnt-modal-<?php echo esc_attr( $exam_key ); ?>')">
                    <div class="dnt-res-modal-content">
                        <div class="dnt-res-modal-header">
                            <div>
                                <h4 class="dnt-res-modal-title"><?php echo esc_html( $exam_data['title'] ); ?></h4>
                                <small style="color: #64748b;"><?php esc_html_e( 'বিষয়ভিত্তিক বিস্তারিত নম্বরপত্র ও মার্কশিট', 'ggisc' ); ?></small>
                            </div>
                            <button type="button" class="dnt-res-modal-close" onclick="dntCloseResultModal('dnt-modal-<?php echo esc_attr( $exam_key ); ?>')">&times;</button>
                        </div>

                        <div class="dnt-res-modal-body">
                            <table class="dnt-detail-table">
                                <thead>
                                    <tr>
                                        <th><?php esc_html_e( 'বিষয়', 'ggisc' ); ?></th>
                                        <th style="text-align: center;"><?php esc_html_e( 'তত্ত্বীয় (CQ)', 'ggisc' ); ?></th>
                                        <th style="text-align: center;"><?php esc_html_e( 'নৈর্ব্যক্তিক (MCQ)', 'ggisc' ); ?></th>
                                        <th style="text-align: center;"><?php esc_html_e( 'ব্যবহারিক (PR)', 'ggisc' ); ?></th>
                                        <th style="text-align: center;"><?php esc_html_e( 'মোট নম্বর', 'ggisc' ); ?></th>
                                        <th style="text-align: center;"><?php esc_html_e( 'গ্রেড', 'ggisc' ); ?></th>
                                        <th style="text-align: center;"><?php esc_html_e( 'জিপিএ', 'ggisc' ); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ( $exam_data['subjects'] as $sub ) : 
                                        $cq_mark   = isset( $sub->cq_marks ) ? $sub->cq_marks : '—';
                                        $mcq_mark  = isset( $sub->mcq_marks ) ? $sub->mcq_marks : '—';
                                        $pr_mark   = isset( $sub->practical_marks ) ? $sub->practical_marks : '—';
                                        $grade_cls = dnt_get_grade_class( $sub->grade );
                                    ?>
                                        <tr>
                                            <td><strong><?php echo esc_html( $sub->subject_name ); ?></strong></td>
                                            <td style="text-align: center;"><?php echo esc_html( $cq_mark ); ?></td>
                                            <td style="text-align: center;"><?php echo esc_html( $mcq_mark ); ?></td>
                                            <td style="text-align: center;"><?php echo esc_html( $pr_mark ); ?></td>
                                            <td style="text-align: center;">
                                                <strong><?php echo esc_html( $sub->obtained_marks . ' / ' . $sub->total_marks ); ?></strong>
                                            </td>
                                            <td style="text-align: center;">
                                                <span class="dnt-grade-badge <?php echo esc_attr( $grade_cls ); ?>">
                                                    <?php echo esc_html( $sub->grade ); ?>
                                                </span>
                                            </td>
                                            <td style="text-align: center;">
                                                <strong><?php echo esc_html( $sub->gpa ); ?></strong>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <div style="margin-top: 20px; text-align: right;">
                                <button type="button" class="dnt-res-btn-submit" style="background: #475569;" onclick="dntCloseResultModal('dnt-modal-<?php echo esc_attr( $exam_key ); ?>')">
                                    <?php esc_html_e( 'বন্ধ করুন', 'ggisc' ); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        <?php else : ?>
            <div class="dnt-empty-state">
                <div style="width: 50px; height: 50px; background: #f1f5f9; color: #94a3b8; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px auto;">
                    <span class="dashicons dashicons-welcome-learn-more" style="font-size: 24px; width: 24px; height: 24px;"></span>
                </div>
                <p style="color: #64748b; margin: 0; font-size: 0.95rem; font-weight: 500;">
                    <?php esc_html_e( 'তোমার কোনো পরীক্ষার ফলাফল এখনো প্রকাশিত হয়নি।', 'ggisc' ); ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Pure Vanilla JS for Modal Handling -->
<script type="text/javascript">
function dntOpenResultModal(modalId) {
    var modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('dnt-modal-open');
        document.body.style.overflow = 'hidden';
    }
}

function dntCloseResultModal(modalId) {
    var modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('dnt-modal-open');
        document.body.style.overflow = '';
    }
}

function dntCloseModalOnBackdrop(event, modalId) {
    if (event.target.id === modalId) {
        dntCloseResultModal(modalId);
    }
}
</script>

                <!-- PANE 5: PAYMENTS -->
                <div id="wc-payments" class="dnt-wc-pane">
                    <h3 style="margin: 0 0 8px 0; font-size: 1.3rem; color: var(--dnt-wc-text-main); font-weight: 700;"><?php esc_html_e( 'ফি বিবরণী ও অনলাইন পেমেন্ট', 'ggisc' ); ?></h3>
                    <p style="color: var(--dnt-wc-text-sub); margin-bottom: 25px; font-size: 0.95rem;"><?php esc_html_e( 'একাডেমিক সেশনের বকেয়া ও পরিশোধিত ফি-এর বিবরণী:', 'ggisc' ); ?></p>
                    
                    <div class="dnt-wc-table-wrapper">
                        <?php if ( ! empty( $fees_list ) ) : ?>
                            <table class="dnt-wc-data-table">
                                <thead>
                                    <tr>
                                        <th><?php esc_html_e( 'ইনভয়েস আইডি', 'ggisc' ); ?></th>
                                        <th><?php esc_html_e( 'ফি টাইপ', 'ggisc' ); ?></th>
                                        <th><?php esc_html_e( 'মাস/বছর', 'ggisc' ); ?></th>
                                        <th><?php esc_html_e( 'পরিমাণ', 'ggisc' ); ?></th>
                                        <th><?php esc_html_e( 'স্ট্যাটাস', 'ggisc' ); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ( $fees_list as $fee ) : ?>
                                        <tr>
                                            <td><strong>#<?php echo esc_html( $fee->invoice_id ); ?></strong></td>
                                            <td><?php echo esc_html( $fee->fee_type ); ?></td>
                                            <td><?php echo esc_html( $fee->fee_month . ' ' . $fee->fee_year ); ?></td>
                                            <td>৳ <?php echo esc_html( number_format( $fee->net_payable, 2 ) ); ?></td>
                                            <td>
                                                <?php if ( 'Paid' === $fee->payment_status ) : ?>
                                                    <span style="color:#16a34a; font-weight:700;"><?php esc_html_e( 'পরিশোধিত', 'ggisc' ); ?></span>
                                                <?php else : ?>
                                                    <span style="color:#d97706; font-weight:700;"><?php esc_html_e( 'বকেয়া', 'ggisc' ); ?></span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else : ?>
                            <div style="background: #f8fafc; border: 1px dashed var(--dnt-wc-border-clr); padding: 30px; border-radius: 8px; text-align: center;">
                                <p style="color: var(--dnt-wc-text-sub); margin:0;"><?php esc_html_e( 'কোনো পেমেন্ট লেজার ডাটা পাওয়া যায়নি।', 'ggisc' ); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- PANE 6: NOTICES -->
                <div id="wc-notices-student" class="dnt-wc-pane">
                    <h3 style="margin: 0 0 20px 0; font-size: 1.3rem; color: var(--dnt-wc-text-main); font-weight: 700;"><?php esc_html_e( 'শিক্ষার্থী নোটিশ বোর্ড', 'ggisc' ); ?></h3>
                    
                    <?php if ( ! empty( $student_notices ) ) : ?>
                        <?php foreach ( $student_notices as $notice ) : ?>
                            <div style="border: 1px solid var(--dnt-wc-border-clr); padding: 20px; border-radius: var(--dnt-wc-radius); background: #fff; margin-bottom:20px;">
                                <span style="color: var(--dnt-wc-brand); font-size: 0.85rem; font-weight: 700; background: var(--dnt-wc-brand-light); padding: 4px 8px; border-radius: 4px;"><?php echo esc_html( $notice->notice_type ); ?></span>
                                <h4 style="margin: 12px 0 6px 0; font-size: 1.15rem; color: var(--dnt-wc-text-main); font-weight: 700;"><?php echo esc_html( $notice->title ); ?></h4>
                                <small style="color: var(--dnt-wc-text-sub); display: block; margin-bottom: 12px;"><?php echo esc_html( sprintf( __( 'প্রকাশের তারিখ: %s', 'ggisc' ), date( 'd F, Y', strtotime( $notice->created_at ) ) ) ); ?></small>
                                <p style="margin: 0 0 10px 0; color: #475569; font-size: 0.95rem; line-height: 1.6;"><?php echo esc_html( $notice->description ); ?></p>
                                <?php if ( ! empty( $notice->attachment_url ) ) : ?>
                                    <a href="<?php echo esc_url( $notice->attachment_url ); ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 5px; color: var(--dnt-wc-brand); text-decoration: none; font-size: 13px; font-weight: 700;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                                        <?php esc_html_e( 'সংযুক্ত ফাইল ডাউনলোড করুন', 'ggisc' ); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div style="background: #f8fafc; border: 1px dashed var(--dnt-wc-border-clr); padding: 30px; border-radius: 8px; text-align: center;">
                            <p style="color: var(--dnt-wc-text-sub); margin:0;"><?php esc_html_e( 'বর্তমানে কোনো নোটিশ নেই।', 'ggisc' ); ?></p>
                        </div>
                    <?php endif; ?>
                </div>

            </main>
        </div>
    </div>
</div>

<!-- CORE TAB ENGINE JAVASCRIPT FOR STUDENT -->
<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function() {
    const navItems       = document.querySelectorAll('.dnt-wc-nav-item');
    const contentPanes   = document.querySelectorAll('.dnt-wc-pane');
    const quickLinks     = document.querySelectorAll('.dnt-wc-quick-link');
    const noticeShortcut = document.querySelector('.dnt-wc-notice-shortcut');

    function executeTabSwitch(targetId) {
        navItems.forEach(item => item.classList.remove('is-active'));
        contentPanes.forEach(pane => pane.classList.remove('is-active'));

        const intendedNav  = document.querySelector(`.dnt-wc-nav-item[data-target="${targetId}"]`);
        const intendedPane = document.getElementById(targetId);

        if (intendedNav && intendedPane) {
            intendedNav.classList.add('is-active');
            intendedPane.classList.add('is-active');
            window.scrollTo({ top: intendedPane.offsetTop - 100, behavior: 'smooth' });
        }
    }

    navItems.forEach(nav => {
        nav.addEventListener('click', function() {
            const target = this.getAttribute('data-target');
            executeTabSwitch(target);
        });
    });

    quickLinks.forEach(card => {
        card.addEventListener('click', function() {
            const destination = this.getAttribute('data-destination');
            executeTabSwitch(destination);
        });
    });

    if (noticeShortcut) {
        noticeShortcut.addEventListener('click', function() {
            executeTabSwitch('wc-notices-student');
        });
    }
});
</script>

<?php get_footer(); ?>