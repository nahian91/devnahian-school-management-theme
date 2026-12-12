<?php 
/* Template Name: Login Page */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// 1. Redirect logged-in users directly to their designated dashboard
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

// 2. Safe Session Initialization for Math Captcha
if ( ! session_id() && ! headers_sent() ) {
    session_start();
}

$n1 = wp_rand( 1, 9 );
$n2 = wp_rand( 1, 9 );
$_SESSION['dnt_login_captcha_ans'] = $n1 + $n2;

get_header(); 
?>

    <!-- PAGE BREADCRUMB BANNER -->
    <section class="dnt-page-banner" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' ); ?>'); background-size: cover; background-position: center;">
        <div class="dnt-container">
            <h1 class="dnt-page-title"><?php esc_html_e( 'অনলাইন পোর্টাল লগইন', 'ggisc' ); ?></h1>
            <div class="dnt-breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <svg class="dnt-icon dnt-icon-sm" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                    </svg> <?php esc_html_e( 'প্রথম পাতা', 'ggisc' ); ?>
                </a> 
                <span>
                    <svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" style="opacity:0.7;">
                        <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
                    </svg>
                </span> 
                <span style="color:var(--dnt-color-gray-300);"><?php esc_html_e( 'লগইন', 'ggisc' ); ?></span>
            </div>
        </div>
    </section>

    <!-- MAIN LOGIN SECTION -->
    <section class="dnt-page-section" style="padding: 60px 0; background: #fdfdfd;">
        <div class="dnt-container">
            
            <main class="dnt-page-content" style="width: 100%;">
                <div class="dnt-login-wrapper">
                    
                    <h2 class="dnt-login-title">
                        <?php esc_html_e( 'অ্যাকাউন্ট অ্যাক্সেস', 'ggisc' ); ?>
                    </h2>

                    <!-- Dynamic Flash Notifications -->
                    <?php if ( isset( $_GET['login'] ) ) : 
                        $error_code = sanitize_text_field( $_GET['login'] );
                        $error_msg  = '';

                        switch ( $error_code ) {
                            case 'failed':
                                $error_msg = __( 'আইডি, ফোন নম্বর বা জন্ম তারিখ মিলেনি। সঠিক তথ্য দিন।', 'ggisc' );
                                break;
                            case 'captcha':
                                $error_msg = __( 'নিরাপত্তা যাচাই (Captcha) উত্তরটি সঠিক হয়নি। আবার চেষ্টা করুন।', 'ggisc' );
                                break;
                            case 'empty':
                                $error_msg = __( 'সমস্ত প্রয়োজনীয় তথ্য পূরণ করুন।', 'ggisc' );
                                break;
                            case 'nonce':
                                $error_msg = __( 'নিরাপত্তা সেশন মেয়াদোত্তীর্ণ হয়েছে। অনুগ্রহ করে পেজ রিফ্রেশ করুন।', 'ggisc' );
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
                            <?php esc_html_e( 'শিক্ষার্থী', 'ggisc' ); ?>
                        </button>
                        <button type="button" class="tab-btn" data-role="guardian">
                            <?php esc_html_e( 'অভিভাবক', 'ggisc' ); ?>
                        </button>
                    </div>

                    <!-- Login Form Processor Endpoint -->
                    <form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="POST" id="dnt-portal-login-form">
                        <?php wp_nonce_field( 'dnt_login_nonce_action', 'dnt_login_nonce' ); ?>
                        <input type="hidden" name="action" value="dnt_login_handler">
                        <input type="hidden" name="user_role" id="selected_role" value="student">
                        
                        <div class="dnt-form-group">
                            <label id="id-label" class="dnt-form-label">
                                <?php esc_html_e( 'স্টুডেন্ট আইডি', 'ggisc' ); ?>
                            </label>
                            <input type="text" name="log" id="id-input" class="dnt-form-control" placeholder="<?php esc_attr_e( 'আপনার আইডি লিখুন', 'ggisc' ); ?>" required>
                        </div>
                        
                        <!-- User-Friendly Date Selector -->
                        <div class="dnt-form-group">
                            <label class="dnt-form-label">
                                <?php esc_html_e( 'জন্ম তারিখ', 'ggisc' ); ?>
                            </label>
                            
                            <!-- Hidden ISO YYYY-MM-DD input sent to server -->
                            <input type="hidden" name="pwd" id="formatted_birth_date" required>

                            <div class="dnt-dob-wrapper">
                                <!-- Day Dropdown -->
                                <select id="dob_day" class="dnt-select-control" required>
                                    <option value=""><?php esc_html_e( 'দিন', 'ggisc' ); ?></option>
                                    <?php 
                                    $bn_days = array('০১','০২','০৩','০৪','০৫','০৬','০৭','০৮','০৯','১০','১১','১২','১৩','১৪','১৫','১৬','১৭','১৮','১৯','২০','২১','২২','২৩','২৪','২৫','২৬','২৭','২৮','২৯','৩০','৩১');
                                    for ( $d = 1; $d <= 31; $d++ ) : 
                                        $val = sprintf( '%02d', $d );
                                        $label_bn = isset($bn_days[$d-1]) ? $bn_days[$d-1] : $d;
                                    ?>
                                        <option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $d . ' (' . $label_bn . ')' ); ?></option>
                                    <?php endfor; ?>
                                </select>

                                <!-- Month Dropdown -->
                                <select id="dob_month" class="dnt-select-control" required>
                                    <option value=""><?php esc_html_e( 'মাস', 'ggisc' ); ?></option>
                                    <?php 
                                    $months = array(
                                        '01' => 'জানুয়ারী (Jan)',
                                        '02' => 'ফেব্রুয়ারী (Feb)',
                                        '03' => 'মার্চ (Mar)',
                                        '04' => 'এপ্রিল (Apr)',
                                        '05' => 'মে (May)',
                                        '06' => 'জুন (Jun)',
                                        '07' => 'জুলাই (Jul)',
                                        '08' => 'আগস্ট (Aug)',
                                        '09' => 'সেপ্টেম্বর (Sep)',
                                        '10' => 'অক্টোবর (Oct)',
                                        '11' => 'নভেম্বর (Nov)',
                                        '12' => 'ডিসেম্বর (Dec)'
                                    );
                                    foreach ( $months as $m_num => $m_name ) : ?>
                                        <option value="<?php echo esc_attr( $m_num ); ?>"><?php echo esc_html( $m_name ); ?></option>
                                    <?php endforeach; ?>
                                </select>

                                <!-- Year Dropdown -->
                                <select id="dob_year" class="dnt-select-control" required>
                                    <option value=""><?php esc_html_e( 'বছর', 'ggisc' ); ?></option>
                                    <?php 
                                    $current_yr = (int) date('Y');
                                    for ( $y = $current_yr; $y >= 1990; $y-- ) : ?>
                                        <option value="<?php echo esc_attr( $y ); ?>"><?php echo esc_html( $y ); ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Captcha Challenge Box -->
                        <div class="dnt-captcha-box">
                            <label class="dnt-captcha-label">
                                <?php echo esc_html( sprintf( __( 'নিরাপত্তা যাচাই (%d + %d = ?)', 'ggisc' ), $n1, $n2 ) ); ?>
                            </label>
                            <input type="number" name="captcha" class="dnt-form-control" required placeholder="<?php esc_attr_e( 'যোগফল লিখুন', 'ggisc' ); ?>">
                        </div>

                        <button type="submit" class="dnt-submit-btn">
                            <?php esc_html_e( 'প্রবেশ করুন', 'ggisc' ); ?>
                        </button>
                    </form>
                </div>
            </main>

        </div>
    </section>

    <!-- ROLE SWITCHER & DATE FORMATTER INTERFACE SCRIPT -->
    <script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        const tabBtns      = document.querySelectorAll('.tab-btn');
        const selectedRole = document.getElementById('selected_role');
        const idLabel      = document.getElementById('id-label');
        const idInput      = document.getElementById('id-input');

        // Role Switcher Logic
        tabBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                tabBtns.forEach(b => { 
                    b.classList.remove('active');
                });

                this.classList.add('active');

                const role = this.getAttribute('data-role');
                selectedRole.value = role;

                if (role === 'student') {
                    idLabel.textContent = '<?php echo esc_js( __( 'স্টুডেন্ট আইডি / রোল নম্বর', 'ggisc' ) ); ?>';
                    idInput.placeholder = '<?php echo esc_js( __( 'আপনার আইডি লিখুন', 'ggisc' ) ); ?>';
                } else {
                    idLabel.textContent = '<?php echo esc_js( __( 'গার্ডিয়ান মোবাইল নম্বর', 'ggisc' ) ); ?>';
                    idInput.placeholder = '<?php echo esc_js( __( '01XXXXXXXXX', 'ggisc' ) ); ?>';
                }
            });
        });

        // Date Dropdowns to Formatted ISO String Handler
        const loginForm = document.getElementById('dnt-portal-login-form');
        const dobDay    = document.getElementById('dob_day');
        const dobMonth  = document.getElementById('dob_month');
        const dobYear   = document.getElementById('dob_year');
        const hiddenPwd = document.getElementById('formatted_birth_date');

        function syncBirthDate() {
            if (dobDay.value && dobMonth.value && dobYear.value) {
                hiddenPwd.value = `${dobYear.value}-${dobMonth.value}-${dobDay.value}`;
            } else {
                hiddenPwd.value = '';
            }
        }

        dobDay.addEventListener('change', syncBirthDate);
        dobMonth.addEventListener('change', syncBirthDate);
        dobYear.addEventListener('change', syncBirthDate);

        loginForm.addEventListener('submit', function(e) {
            syncBirthDate();
            if (!hiddenPwd.value) {
                e.preventDefault();
                alert('<?php echo esc_js( __( 'অনুগ্রহ করে জন্ম তারিখের দিন, মাস এবং বছর সঠিকভাবে নির্বাচন করুন।', 'ggisc' ) ); ?>');
            }
        });
    });
    </script>

<?php get_footer(); ?>