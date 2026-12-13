<?php
/**
 * Template Name: Home
 *
 * @package Devnahian_School_Website
 * @subpackage DNT_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$home_metabox_file = get_template_directory() . '/inc/page-home-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_home_meta' ) && file_exists( $home_metabox_file ) ) {
	require_once $home_metabox_file;
}

$home_page_id = get_queried_object_id();
if ( ! $home_page_id ) {
	global $post;
	$home_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$is_en = function_exists( 'devnahian_get_current_lang' )
	? ( 'en' === devnahian_get_current_lang() )
	: ( 0 === strpos( strtolower( (string) get_locale() ), 'en' ) );

$pick_hm = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_home_bilingual_val' ) ) {
		return devnahian_get_home_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$render_home_svg = static function ( $icon_key ) {
	$key  = strtolower( trim( (string) $icon_key ) );
	$svgs = array(
		'science'    => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 2v6l-7 11a1.98 1.98 0 0 0 1.7 3h16.6A1.98 1.98 0 0 0 22 19L15 8V2"/><path d="M8.5 2h7"/><path d="M3 16h18"/></svg>',
		'ict'        => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="3" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/></svg>',
		'library'    => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
		'playground' => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20"/><path d="M2 12h20"/></svg>',
		'auditorium' => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" x2="12" y1="19" y2="22"/></svg>',
		'mosque'     => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M12 22V2"/></svg>',
		'transport'  => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 6v6"/><path d="M15 6v6"/><path d="M2 12h19.6"/><path d="M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3"/><circle cx="7" cy="18" r="2"/><path d="M9 18h5"/><circle cx="16" cy="18" r="2"/></svg>',
		'admission'  => '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>',
		'result'     => '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>',
		'routine'    => '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
		'calendar'   => '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
		'teacher'    => '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
		'gallery'    => '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>',
		'building'   => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><path d="M9 22v-4h6v4"/></svg>',
	);

	return isset( $svgs[ $key ] ) ? $svgs[ $key ] : $svgs['building'];
};

if ( ! function_exists( 'devnahian_convert_to_bangla_nums' ) ) {
	/**
	 * Convert English digits and month names to Bangla when active language is Bangla.
	 *
	 * @param string $str Input string.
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

if ( ! function_exists( 'dnt_convert_to_bangla_nums' ) ) {
	/**
	 * Backward-compatible alias for devnahian_convert_to_bangla_nums.
	 *
	 * @param string $str Input string.
	 * @return string
	 */
	function dnt_convert_to_bangla_nums( $str ) {
		return devnahian_convert_to_bangla_nums( $str );
	}
}

$school_settings    = function_exists( 'devnahian_get_theme_school_settings' ) ? devnahian_get_theme_school_settings() : array();
$site_fallback_name = (string) get_bloginfo( 'name' );
$school_name_bn     = ! empty( $school_settings['school_name_bn'] )
	? (string) $school_settings['school_name_bn']
	: ( ! empty( $school_settings['school_name'] ) ? (string) $school_settings['school_name'] : $site_fallback_name );
$school_name_en     = ! empty( $school_settings['school_name_en'] )
	? (string) $school_settings['school_name_en']
	: ( ! empty( $school_settings['school_name'] ) ? (string) $school_settings['school_name'] : $site_fallback_name );
$school_name        = $is_en ? $school_name_en : $school_name_bn;

$eiin_number  = ! empty( $school_settings['eiin_number'] ) ? (string) $school_settings['eiin_number'] : '';
$established  = ! empty( $school_settings['established'] ) ? (string) $school_settings['established'] : '';
$ticker_on    = ! isset( $school_settings['enable_ticker'] ) || '1' === (string) $school_settings['enable_ticker'];
$ticker_speed = ! empty( $school_settings['ticker_speed'] ) ? max( 5, min( 120, absint( $school_settings['ticker_speed'] ) ) ) : 28;
$ticker_label = ! empty( $school_settings['ticker_label'] ) ? (string) $school_settings['ticker_label'] : $pick_hm( 'সর্বশেষ নোটিশ', 'Latest Notices' );

$hm_meta = function_exists( 'devnahian_get_template_home_meta' )
	? devnahian_get_template_home_meta( $home_page_id )
	: array();

get_header();

global $wpdb;

$table_students = esc_sql( $wpdb->prefix . 'devnahian_students' );
$table_staff    = esc_sql( $wpdb->prefix . 'devnahian_staff' );
$table_notices  = esc_sql( $wpdb->prefix . 'devnahian_notices' );
$table_units    = esc_sql( $wpdb->prefix . 'devnahian_academic_units' );
$table_results  = esc_sql( $wpdb->prefix . 'devnahian_results' );

$students_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_students ) ) === $table_students );
$staff_exists    = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_staff ) ) === $table_staff );
$notices_exists  = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_notices ) ) === $table_notices );
$units_exists    = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_units ) ) === $table_units );
$results_exists  = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_results ) ) === $table_results );

$total_students = $students_exists
	? (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM `{$table_students}` WHERE LOWER(TRIM(status)) = %s", 'active' ) ) // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	: 0;

$total_teachers = $staff_exists
	? (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT COUNT(*) FROM `{$table_staff}` WHERE LOWER(TRIM(status)) = %s AND LOWER(staff_type) LIKE %s", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'active',
			'%teacher%'
		)
	)
	: 0;

$total_rooms = $units_exists
	? (int) $wpdb->get_var( "SELECT COUNT(*) FROM `{$table_units}`" ) // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	: 0;

$pass_rate_display = '98%';
if ( $results_exists ) {
	$total_examined = (int) $wpdb->get_var( "SELECT COUNT(*) FROM `{$table_results}`" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	if ( $total_examined > 0 ) {
		$passed_count = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM `{$table_results}` WHERE LOWER(TRIM(grade)) NOT IN (%s, %s, %s)", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'f',
				'fail',
				'failed'
			)
		);
		$pct               = round( ( $passed_count / $total_examined ) * 100 );
		$pass_rate_display = (string) max( 0, min( 100, (int) $pct ) ) . '%';
	}
}

// Fetch latest notices once (reused for both Ticker and Notice Board to avoid duplicate DB queries).
$latest_notices = $notices_exists
	? $wpdb->get_results(
		$wpdb->prepare(
			"SELECT id, title, notice_type, priority, publish_date, event_date, created_at
			 FROM `{$table_notices}`
			 WHERE status = %s AND ( LOWER(item_type) = %s OR item_type = %s )
			 ORDER BY COALESCE(NULLIF(publish_date, '1970-01-01'), NULLIF(event_date, '1970-01-01'), created_at) DESC, id DESC
			 LIMIT 6", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'Published',
			'notice',
			''
		)
	)
	: array();

$default_hero_img = get_template_directory_uri() . '/assets/img/breadcrumb.jpg';
$hero_bg_url      = ! empty( $hm_meta['hero_bg_url'] ) ? $hm_meta['hero_bg_url'] : $default_hero_img;

$hero_badge     = '' !== $pick_hm( $hm_meta['hero_badge_bn'] ?? '', $hm_meta['hero_badge_en'] ?? '' ) ? $pick_hm( $hm_meta['hero_badge_bn'] ?? '', $hm_meta['hero_badge_en'] ?? '' ) : $pick_hm( 'আদর্শ ও মানসম্মত শিক্ষার নির্ভরযোগ্য প্রতিষ্ঠান', 'A Trusted Institution for Quality Education' );
$hero_title     = '' !== $pick_hm( $hm_meta['hero_title_bn'] ?? '', $hm_meta['hero_title_en'] ?? '' ) ? $pick_hm( $hm_meta['hero_title_bn'] ?? '', $hm_meta['hero_title_en'] ?? '' ) : $school_name;
$hero_desc      = '' !== $pick_hm( $hm_meta['hero_desc_bn'] ?? '', $hm_meta['hero_desc_en'] ?? '' ) ? $pick_hm( $hm_meta['hero_desc_bn'] ?? '', $hm_meta['hero_desc_en'] ?? '' ) : $pick_hm( 'জ্ঞান, নৈতিকতা, শৃঙ্খলা এবং আধুনিক তথ্যপ্রযুক্তির সমন্বয়ে শিক্ষার্থীদের আলোকিত মানুষ ও যোগ্য নাগরিক হিসেবে গড়ে তোলাই আমাদের মূল লক্ষ্য।', 'Nurturing enlightened minds and responsible citizens through academic excellence, moral values, discipline, and modern technology.' );
$hero_btn1_text = '' !== $pick_hm( $hm_meta['hero_btn1_text_bn'] ?? '', $hm_meta['hero_btn1_text_en'] ?? '' ) ? $pick_hm( $hm_meta['hero_btn1_text_bn'] ?? '', $hm_meta['hero_btn1_text_en'] ?? '' ) : $pick_hm( 'ভর্তি তথ্য জানুন', 'Admission Info' );
$hero_btn1_url  = ! empty( $hm_meta['hero_btn1_url'] ) ? $hm_meta['hero_btn1_url'] : home_url( '/admission/' );
$hero_btn2_text = '' !== $pick_hm( $hm_meta['hero_btn2_text_bn'] ?? '', $hm_meta['hero_btn2_text_en'] ?? '' ) ? $pick_hm( $hm_meta['hero_btn2_text_bn'] ?? '', $hm_meta['hero_btn2_text_en'] ?? '' ) : $pick_hm( 'যোগাযোগ করুন', 'Contact Us' );
$hero_btn2_url  = ! empty( $hm_meta['hero_btn2_url'] ) ? $hm_meta['hero_btn2_url'] : home_url( '/contact/' );

$about_title    = '' !== $pick_hm( $hm_meta['about_title_bn'] ?? '', $hm_meta['about_title_en'] ?? '' ) ? $pick_hm( $hm_meta['about_title_bn'] ?? '', $hm_meta['about_title_en'] ?? '' ) : $pick_hm( 'প্রতিষ্ঠান পরিচিতি', 'About Our Institution' );
$about_p1       = '' !== $pick_hm( $hm_meta['about_p1_bn'] ?? '', $hm_meta['about_p1_en'] ?? '' ) ? $pick_hm( $hm_meta['about_p1_bn'] ?? '', $hm_meta['about_p1_en'] ?? '' ) : sprintf( $pick_hm( '%s একটি ঐতিহ্যবাহী ও আধুনিক শিক্ষাপ্রতিষ্ঠান। প্রতিষ্ঠালগ্ন থেকেই প্রতিষ্ঠানটি অত্যন্ত সুনাম ও সাফল্যের সাথে শিক্ষার্থীদের সুপ্ত প্রতিভা বিকাশ এবং যুগোপযোগী পাঠদান করে আসছে।', '%s is a renowned and modern educational institution dedicated to nurturing student potential and delivering quality education.' ), $school_name );
$about_p2       = '' !== $pick_hm( $hm_meta['about_p2_bn'] ?? '', $hm_meta['about_p2_en'] ?? '' ) ? $pick_hm( $hm_meta['about_p2_bn'] ?? '', $hm_meta['about_p2_en'] ?? '' ) : $pick_hm( 'অভিজ্ঞ ও প্রশিক্ষণপ্রাপ্ত শিক্ষকমণ্ডলী, ডিজিটাল শ্রেণিকক্ষ, সমৃদ্ধ লাইব্রেরি এবং সহ-শিক্ষা কার্যক্রমের মাধ্যমে আমরা শিক্ষার্থীদের সৃজনশীল ও নৈতিক উৎকর্ষ সাধনে প্রতিশ্রুতিবদ্ধ।', 'With experienced teachers, digital classrooms, an enriched library, and co-curricular activities, we are committed to holistic excellence.' );
$about_more_url = ! empty( $hm_meta['about_more_url'] ) ? $hm_meta['about_more_url'] : home_url( '/about-us/' );

$features_list = ! empty( $hm_meta['features'] ) && is_array( $hm_meta['features'] ) ? $hm_meta['features'] : array(
	array(
		'title_bn' => 'অভিজ্ঞ শিক্ষকমণ্ডলী',
		'title_en' => 'Experienced Faculty',
		'desc_bn'  => 'দক্ষ, নিবেদিতপ্রাণ ও প্রশিক্ষণপ্রাপ্ত শিক্ষকদের নিবিড় তত্ত্বাবধান।',
		'desc_en'  => 'Close mentorship from skilled, dedicated, and trained educators.',
	),
	array(
		'title_bn' => 'ডিজিটাল ও স্মার্ট ক্যাম্পাস',
		'title_en' => 'Digital & Smart Campus',
		'desc_bn'  => 'মাল্টিমিডিয়া শ্রেণিকক্ষ, আইসিটি ল্যাব ও অনলাইন একাডেমিক ব্যবস্থাপনা।',
		'desc_en'  => 'Multimedia classrooms, ICT labs, and digital academic management.',
	),
	array(
		'title_bn' => 'নৈতিক ও মানবিক শিক্ষা',
		'title_en' => 'Moral & Ethical Values',
		'desc_bn'  => 'পড়াশোনার পাশাপাশি শৃঙ্খলা, দেশপ্রেম ও মানবিক মূল্যবোধের চর্চা।',
		'desc_en'  => 'Cultivating discipline, patriotism, and strong human values.',
	),
	array(
		'title_bn' => 'সহ-শিক্ষা কার্যক্রম',
		'title_en' => 'Co-Curricular Activities',
		'desc_bn'  => 'বিতর্ক, বিজ্ঞান মেলা, ক্রীড়া, স্কাউটিং ও সাংস্কৃতিক চর্চার সুযোগ।',
		'desc_en'  => 'Opportunities in debate, science fairs, sports, scouting, and culture.',
	),
);

$speeches_list  = ! empty( $hm_meta['speeches'] ) && is_array( $hm_meta['speeches'] ) ? $hm_meta['speeches'] : array();
$corner_heading = '' !== $pick_hm( $hm_meta['corner_heading_bn'] ?? '', $hm_meta['corner_heading_en'] ?? '' ) ? $pick_hm( $hm_meta['corner_heading_bn'] ?? '', $hm_meta['corner_heading_en'] ?? '' ) : $pick_hm( 'একাডেমিক ও প্রশাসনিক তথ্য কর্নার', 'Academic & Administrative Corner' );
$corner_sub     = '' !== $pick_hm( $hm_meta['corner_sub_bn'] ?? '', $hm_meta['corner_sub_en'] ?? '' ) ? $pick_hm( $hm_meta['corner_sub_bn'] ?? '', $hm_meta['corner_sub_en'] ?? '' ) : $pick_hm( 'শিক্ষার্থী, অভিভাবক ও শিক্ষকদের প্রয়োজনীয় সকল তথ্য ও সেবা এক ক্লিকেই', 'Essential academic and administrative services for students, guardians, and teachers' );

$corners_list = ! empty( $hm_meta['corners'] ) && is_array( $hm_meta['corners'] ) ? $hm_meta['corners'] : array(
	array(
		'icon'     => 'admission',
		'title_bn' => 'ভর্তি তথ্য ও আবেদন',
		'title_en' => 'Admission Information',
		'desc_bn'  => 'নতুন শিক্ষাবর্ষে ভর্তির যোগ্যতা, নিয়মাবলি ও অনলাইন আবেদন।',
		'desc_en'  => 'Eligibility, guidelines, and online application for new session.',
		'url'      => home_url( '/admission/' ),
	),
	array(
		'icon'     => 'result',
		'title_bn' => 'পরীক্ষার ফলাফল',
		'title_en' => 'Examination Results',
		'desc_bn'  => 'অর্ধবার্ষিক, বার্ষিক ও পাবলিক পরীক্ষার ফলাফল দেখুন।',
		'desc_en'  => 'Check half-yearly, annual, and public exam results.',
		'url'      => home_url( '/results/' ),
	),
	array(
		'icon'     => 'routine',
		'title_bn' => 'ক্লাস ও পরীক্ষার রুটিন',
		'title_en' => 'Class & Exam Routine',
		'desc_bn'  => 'সকল শ্রেণির হালনাগাদ ক্লাস ও পরীক্ষার সময়সূচি।',
		'desc_en'  => 'Updated class and examination schedules for all classes.',
		'url'      => home_url( '/routine/' ),
	),
	array(
		'icon'     => 'calendar',
		'title_bn' => 'একাডেমিক ক্যালেন্ডার ও ছুটি',
		'title_en' => 'Academic Calendar & Holidays',
		'desc_bn'  => 'বার্ষিক শিক্ষা পঞ্জিকা ও সরকারি ছুটির তালিকা।',
		'desc_en'  => 'Annual academic calendar and official holiday list.',
		'url'      => home_url( '/vacation/' ),
	),
	array(
		'icon'     => 'teacher',
		'title_bn' => 'শিক্ষক ও কর্মচারীবৃন্দ',
		'title_en' => 'Faculty & Staff Directory',
		'desc_bn'  => 'আমাদের অভিজ্ঞ শিক্ষকমণ্ডলী ও প্রশাসনিক কর্মকর্তাদের পরিচিতি।',
		'desc_en'  => 'Profiles of our experienced teachers and administrative staff.',
		'url'      => home_url( '/teachers/' ),
	),
	array(
		'icon'     => 'gallery',
		'title_bn' => 'ফটো ও ভিডিও গ্যালারি',
		'title_en' => 'Photo & Event Gallery',
		'desc_bn'  => 'ক্যাম্পাসের বিভিন্ন অনুষ্ঠান, ক্রীড়া ও সাংস্কৃতিক মুহূর্ত।',
		'desc_en'  => 'Memorable moments from campus events, sports, and culture.',
		'url'      => home_url( '/gallery/' ),
	),
);

$fac_heading     = '' !== $pick_hm( $hm_meta['fac_heading_bn'] ?? '', $hm_meta['fac_heading_en'] ?? '' ) ? $pick_hm( $hm_meta['fac_heading_bn'] ?? '', $hm_meta['fac_heading_en'] ?? '' ) : $pick_hm( 'ক্যাম্পাস ও আধুনিক সুবিধাসমূহ', 'Campus & Modern Facilities' );
$fac_subtitle    = '' !== $pick_hm( $hm_meta['fac_subtitle_bn'] ?? '', $hm_meta['fac_subtitle_en'] ?? '' ) ? $pick_hm( $hm_meta['fac_subtitle_bn'] ?? '', $hm_meta['fac_subtitle_en'] ?? '' ) : $pick_hm( 'শিক্ষার্থীদের সুষ্ঠু মেধা বিকাশে আমাদের রয়েছে আন্তর্জাতিক মানের অবকাঠামো ও আধুনিক ল্যাব সুবিধা।', 'Modern infrastructure and laboratory facilities designed for holistic student development.' );
$facilities_list = ! empty( $hm_meta['facilities'] ) && is_array( $hm_meta['facilities'] ) ? $hm_meta['facilities'] : array(
	array(
		'icon'     => 'science',
		'title_bn' => 'আধুনিক বিজ্ঞানাগার',
		'title_en' => 'Modern Science Labs',
		'desc_bn'  => 'পদার্থ, রসায়ন ও জীববিজ্ঞান ব্যবহারিক ক্লাসের জন্য সমৃদ্ধ ল্যাবরেটরি।',
		'desc_en'  => 'Well-equipped Physics, Chemistry, and Biology laboratories.',
		'url'      => home_url( '/infrastructure/' ),
	),
	array(
		'icon'     => 'ict',
		'title_bn' => 'শেখ রাসেল ডিজিটাল / আইসিটি ল্যাব',
		'title_en' => 'Modern ICT & Computer Lab',
		'desc_bn'  => 'উচ্চগতির ইন্টারনেট ও আধুনিক কম্পিউটার সমৃদ্ধ শীতাতপ নিয়ন্ত্রিত ল্যাব।',
		'desc_en'  => 'Air-conditioned computer lab with high-speed internet.',
		'url'      => home_url( '/infrastructure/' ),
	),
	array(
		'icon'     => 'library',
		'title_bn' => 'সমৃদ্ধ কেন্দ্রীয় লাইব্রেরি',
		'title_en' => 'Enriched Central Library',
		'desc_bn'  => 'সহস্রাধিক পাঠ্যসহায়ক বই, বিশ্বসাহিত্য ও জার্নাল সমৃদ্ধ পাঠাগার।',
		'desc_en'  => 'Thousands of reference books, literature, and academic journals.',
		'url'      => home_url( '/infrastructure/' ),
	),
	array(
		'icon'     => 'playground',
		'title_bn' => 'খেলার মাঠ ও স্কাউটিং',
		'title_en' => 'Playground & Scouting',
		'desc_bn'  => 'শারীরিক ও মানসিক বিকাশে সুপরিসর খেলার মাঠ ও নিয়মিত ক্রীড়া চর্চা।',
		'desc_en'  => 'Spacious playground and regular sports & scouting activities.',
		'url'      => home_url( '/extra-curriculum/' ),
	),
);

$cta_badge    = '' !== $pick_hm( $hm_meta['cta_badge_bn'] ?? '', $hm_meta['cta_badge_en'] ?? '' ) ? $pick_hm( $hm_meta['cta_badge_bn'] ?? '', $hm_meta['cta_badge_en'] ?? '' ) : $pick_hm( 'ভর্তি চলছে ২০২৭ শিক্ষাবর্ষ', 'Admission Open 2027 Session' );
$cta_title    = '' !== $pick_hm( $hm_meta['cta_title_bn'] ?? '', $hm_meta['cta_title_en'] ?? '' ) ? $pick_hm( $hm_meta['cta_title_bn'] ?? '', $hm_meta['cta_title_en'] ?? '' ) : $pick_hm( 'আপনার সন্তানের উজ্জ্বল ভবিষ্যৎ গড়তে আজই আবেদন করুন', 'Apply Today to Shape Your Child’s Bright Future' );
$cta_desc     = '' !== $pick_hm( $hm_meta['cta_desc_bn'] ?? '', $hm_meta['cta_desc_en'] ?? '' ) ? $pick_hm( $hm_meta['cta_desc_bn'] ?? '', $hm_meta['cta_desc_en'] ?? '' ) : $pick_hm( 'সীমিত আসনে প্লে গ্রুপ থেকে একাদশ শ্রেণি পর্যন্ত ভর্তি কার্যক্রম চলছে। বিস্তারিত তথ্যের জন্য অফিস চলাকালীন সময়ে যোগাযোগ করুন।', 'Limited seats available from Play Group to Class XI. Contact our admission office for details.' );
$cta_btn_text = '' !== $pick_hm( $hm_meta['cta_btn_text_bn'] ?? '', $hm_meta['cta_btn_text_en'] ?? '' ) ? $pick_hm( $hm_meta['cta_btn_text_bn'] ?? '', $hm_meta['cta_btn_text_en'] ?? '' ) : $pick_hm( 'অনলাইন ভর্তি তথ্য', 'Admission Details' );
$cta_btn_url  = ! empty( $hm_meta['cta_btn_url'] ) ? $hm_meta['cta_btn_url'] : home_url( '/admission/' );

$rooms_display = devnahian_convert_to_bangla_nums( (string) max( 1, $total_rooms ) );
$pass_display  = devnahian_convert_to_bangla_nums( $pass_rate_display );
?>

<?php if ( $ticker_on ) : ?>
<!-- News Ticker Section -->
<div class="dnt-news-ticker-section" data-ticker-speed="<?php echo esc_attr( (string) $ticker_speed ); ?>">
	<div class="dnt-ticker-title">
		<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2zm-2 1H8v-6c0-2.48 1.51-4.5 4-4.5s4 2.02 4 4.5v6z"/></svg>
		<span><?php echo esc_html( $ticker_label ); ?></span>
	</div>

	<div class="dnt-ticker-content">
		<div class="dnt-ticker-track">
			<?php
			if ( ! empty( $latest_notices ) ) :
				for ( $repeat = 0; $repeat < 2; $repeat++ ) :
					foreach ( $latest_notices as $notice ) :
						$date_raw = ( ! empty( $notice->publish_date ) && '1970-01-01' !== $notice->publish_date )
							? $notice->publish_date
							: ( ( ! empty( $notice->event_date ) && '1970-01-01' !== $notice->event_date ) ? $notice->event_date : $notice->created_at );

						$time_stamp     = strtotime( (string) $date_raw );
						$formatted_date = $time_stamp ? gmdate( 'j F, Y', $time_stamp ) : '';
						$display_date   = devnahian_convert_to_bangla_nums( $formatted_date );
						$notice_url     = home_url( '/single-notice/?id=' . absint( $notice->id ) );
						?>
						<span class="dnt-ticker-item">
							<a href="<?php echo esc_url( $notice_url ); ?>" class="dnt-ticker-link">
								<?php if ( '' !== $display_date ) : ?>
									<strong class="dnt-ticker-date">[<?php echo esc_html( $display_date ); ?>]</strong>
								<?php endif; ?>
								<?php echo esc_html( $notice->title ); ?>
							</a>
							<span class="dnt-ticker-sep" aria-hidden="true">✦</span>
						</span>
						<?php
					endforeach;
				endfor;
			else :
				?>
				<span class="dnt-ticker-empty">
					<?php echo esc_html( $pick_hm( 'কোনো সাম্প্রতিক নোটিশ পাওয়া যায়নি।', 'No recent notices found.' ) ); ?>
				</span>
			<?php endif; ?>
		</div>
	</div>
</div>
<?php endif; ?>

<!-- Centered Large Hero Banner Section -->
<section class="dnt-hero-section">
	<?php if ( '' !== $hero_bg_url ) : ?>
		<div class="dnt-hero-bg-media" data-bg="<?php echo esc_url( $hero_bg_url ); ?>" aria-hidden="true"></div>
	<?php endif; ?>
	<div class="dnt-hero-overlay" aria-hidden="true"></div>

	<div class="dnt-container dnt-hero-center-box">
		<?php if ( '' !== $hero_badge ) : ?>
			<div class="dnt-hero-badge">
				<span class="dnt-hero-dot" aria-hidden="true"></span>
				<span><?php echo esc_html( $hero_badge ); ?></span>
			</div>
		<?php endif; ?>

		<h1 class="dnt-hero-title">
			<?php echo wp_kses_post( nl2br( esc_html( $hero_title ) ) ); ?>
		</h1>

		<?php if ( '' !== $hero_desc ) : ?>
			<p class="dnt-hero-desc"><?php echo wp_kses_post( nl2br( esc_html( $hero_desc ) ) ); ?></p>
		<?php endif; ?>

		<div class="dnt-hero-buttons">
			<a href="<?php echo esc_url( $hero_btn1_url ); ?>" class="dnt-btn dnt-btn-accent dnt-btn-lg">
				<span><?php echo esc_html( $hero_btn1_text ); ?></span>
				<span aria-hidden="true">→</span>
			</a>
			<a href="<?php echo esc_url( $hero_btn2_url ); ?>" class="dnt-btn dnt-btn-lg dnt-hero-btn-secondary">
				<span><?php echo esc_html( $hero_btn2_text ); ?></span>
			</a>
		</div>

		<?php if ( '' !== $eiin_number || '' !== $established ) : ?>
			<div class="dnt-hero-meta-strip">
				<?php if ( '' !== $eiin_number ) : ?>
					<span><?php echo esc_html( $pick_hm( 'EIIN নম্বর:', 'EIIN:' ) ); ?> <strong><?php echo esc_html( $eiin_number ); ?></strong></span>
				<?php endif; ?>
				<?php if ( '' !== $eiin_number && '' !== $established ) : ?>
					<span class="dnt-hero-meta-sep" aria-hidden="true">•</span>
				<?php endif; ?>
				<?php if ( '' !== $established ) : ?>
					<span><?php echo esc_html( $pick_hm( 'স্থাপিত:', 'Established:' ) ); ?> <strong><?php echo esc_html( $established ); ?></strong></span>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<!-- About & Live Notice Board -->
<div class="dnt-container dnt-main-wrapper">
	<main class="dnt-content-area">
		<div class="dnt-about-box">
			<div class="dnt-about-header">
				<div class="dnt-about-icon">
					<svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z"/></svg>
				</div>
				<h2 class="dnt-about-title"><?php echo esc_html( $about_title ); ?></h2>
			</div>

			<?php if ( '' !== $about_p1 ) : ?>
				<p class="dnt-about-text"><?php echo wp_kses_post( nl2br( esc_html( $about_p1 ) ) ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== $about_p2 ) : ?>
				<p class="dnt-about-text"><?php echo wp_kses_post( nl2br( esc_html( $about_p2 ) ) ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $features_list ) ) : ?>
				<div class="dnt-about-features">
					<?php foreach ( $features_list as $f_item ) : ?>
						<?php
						$f_title = $pick_hm( $f_item['title_bn'] ?? '', $f_item['title_en'] ?? '' );
						$f_desc  = $pick_hm( $f_item['desc_bn'] ?? '', $f_item['desc_en'] ?? '' );
						if ( '' === $f_title && '' === $f_desc ) {
							continue;
						}
						?>
						<div class="dnt-about-feature-item">
							<svg class="dnt-feature-check-icon" width="28" height="28" viewBox="0 0 24 24" fill="#006a4e" aria-hidden="true"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
							<div>
								<?php if ( '' !== $f_title ) : ?><h4><?php echo esc_html( $f_title ); ?></h4><?php endif; ?>
								<?php if ( '' !== $f_desc ) : ?><p><?php echo esc_html( $f_desc ); ?></p><?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="dnt-about-more-wrap">
				<a href="<?php echo esc_url( $about_more_url ); ?>" class="dnt-btn dnt-btn-primary">
					<span><?php echo esc_html( $pick_hm( 'আরও জানুন', 'Read More' ) ); ?></span>
					<span aria-hidden="true">→</span>
				</a>
			</div>
		</div>
	</main>

	<!-- RIGHT SIDEBAR: Notice Board -->
	<aside class="dnt-sidebar-area">
		<div class="dnt-widget">
			<div class="dnt-widget-header">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
				<span><?php echo esc_html( $pick_hm( 'নোটিশ বোর্ড', 'Notice Board' ) ); ?></span>
			</div>

			<div class="dnt-widget-body dnt-widget-body--pad">
				<div class="dnt-notice-scroller">
					<?php
					$sidebar_notices = ! empty( $latest_notices ) ? array_slice( $latest_notices, 0, 5 ) : array();

					if ( ! empty( $sidebar_notices ) ) :
						foreach ( $sidebar_notices as $notice ) :
							$date_raw = ( ! empty( $notice->publish_date ) && '1970-01-01' !== $notice->publish_date )
								? $notice->publish_date
								: ( ( ! empty( $notice->event_date ) && '1970-01-01' !== $notice->event_date ) ? $notice->event_date : $notice->created_at );

							$time_stamp = strtotime( (string) $date_raw );
							$day_str    = $time_stamp ? gmdate( 'd', $time_stamp ) : '';
							$month_str  = $time_stamp ? gmdate( 'M', $time_stamp ) : '';

							$day_out   = devnahian_convert_to_bangla_nums( $day_str );
							$month_out = devnahian_convert_to_bangla_nums( $month_str );
							$view_url  = home_url( '/single-notice/?id=' . absint( $notice->id ) );
							$is_urgent = in_array( strtolower( (string) ( $notice->priority ?? '' ) ), array( 'urgent', 'high' ), true );
							?>
							<div class="dnt-notice-item">
								<div class="dnt-notice-date">
									<span class="dnt-day"><?php echo esc_html( $day_out ); ?></span>
									<span class="dnt-month"><?php echo esc_html( $month_out ); ?></span>
								</div>
								<div class="dnt-notice-content">
									<h4>
										<a href="<?php echo esc_url( $view_url ); ?>">
											<?php echo esc_html( $notice->title ); ?>
										</a>
									</h4>
									<div class="dnt-notice-meta">
										<?php if ( $is_urgent ) : ?>
											<span class="dnt-notice-urgent-dot"><?php echo esc_html( $pick_hm( 'জরুরি', 'Urgent' ) ); ?></span>
										<?php endif; ?>
										<span><?php echo esc_html( ! empty( $notice->notice_type ) ? $notice->notice_type : $pick_hm( 'সাধারণ নোটিশ', 'General' ) ); ?></span>
									</div>
								</div>
							</div>
							<?php
						endforeach;
					else :
						?>
						<p class="dnt-empty-text"><?php echo esc_html( $pick_hm( 'কোনো নোটিশ পাওয়া যায়নি।', 'No notices found.' ) ); ?></p>
					<?php endif; ?>
				</div>
			</div>

			<div class="dnt-widget-footer">
				<a href="<?php echo esc_url( home_url( '/notices/' ) ); ?>">
					<span><?php echo esc_html( $pick_hm( 'সকল নোটিশ দেখুন', 'View All Notices' ) ); ?></span>
					<span aria-hidden="true">→</span>
				</a>
			</div>
		</div>
	</aside>
</div>

<!-- Speeches Section -->
<?php if ( ! empty( $speeches_list ) ) : ?>
<section class="dnt-container dnt-speeches-wrap">
	<div class="dnt-speech-box">
		<?php foreach ( $speeches_list as $sp ) : ?>
			<?php
			$s_heading = $pick_hm( $sp['heading_bn'] ?? '', $sp['heading_en'] ?? '' );
			$s_name    = $pick_hm( $sp['name_bn'] ?? '', $sp['name_en'] ?? '' );
			$s_role    = $pick_hm( $sp['role_bn'] ?? '', $sp['role_en'] ?? '' );
			$s_quote   = $pick_hm( $sp['quote_bn'] ?? '', $sp['quote_en'] ?? '' );
			$s_photo   = ! empty( $sp['photo_url'] ) ? (string) $sp['photo_url'] : '';
			$s_link    = ! empty( $sp['link_url'] ) ? (string) $sp['link_url'] : '';
			if ( '' === $s_heading && '' === $s_name && '' === $s_quote ) {
				continue;
			}
			?>
			<div class="dnt-widget dnt-person-widget">
				<?php if ( '' !== $s_heading ) : ?>
					<div class="dnt-widget-header">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
						<span><?php echo esc_html( $s_heading ); ?></span>
					</div>
				<?php endif; ?>

				<div class="dnt-widget-body dnt-person-body">
					<div>
						<div class="dnt-person-img-wrapper">
							<?php if ( '' !== $s_photo ) : ?>
								<img src="<?php echo esc_url( $s_photo ); ?>" alt="<?php echo esc_attr( $s_name ); ?>" loading="lazy" decoding="async">
							<?php else : ?>
								<svg width="54" height="54" viewBox="0 0 24 24" fill="#94a3b8" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
							<?php endif; ?>
						</div>
						<?php if ( '' !== $s_name ) : ?><h3 class="dnt-person-name"><?php echo esc_html( $s_name ); ?></h3><?php endif; ?>
						<?php if ( '' !== $s_role ) : ?><p class="dnt-person-designation"><?php echo esc_html( $s_role ); ?></p><?php endif; ?>
						<?php if ( '' !== $s_quote ) : ?><p class="dnt-person-quote"><?php echo wp_kses_post( nl2br( esc_html( $s_quote ) ) ); ?></p><?php endif; ?>
					</div>

					<?php if ( '' !== $s_link ) : ?>
						<a href="<?php echo esc_url( $s_link ); ?>" class="dnt-btn dnt-btn-outline-primary dnt-btn-sm dnt-person-btn">
							<?php echo esc_html( $pick_hm( 'সম্পূর্ণ বাণী →', 'Full Message →' ) ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<!-- Academic & Administrative Corner -->
<?php if ( ! empty( $corners_list ) ) : ?>
<section class="dnt-container dnt-corner-section">
	<div class="dnt-sec-head-center">
		<h2><?php echo esc_html( $corner_heading ); ?></h2>
		<p><?php echo esc_html( $corner_sub ); ?></p>
	</div>

	<div class="dnt-corner-grid">
		<?php foreach ( $corners_list as $cr ) : ?>
			<?php
			$c_title = $pick_hm( $cr['title_bn'] ?? '', $cr['title_en'] ?? '' );
			$c_desc  = $pick_hm( $cr['desc_bn'] ?? '', $cr['desc_en'] ?? '' );
			$c_url   = ! empty( $cr['url'] ) ? $cr['url'] : '#';
			$c_icon  = ! empty( $cr['icon'] ) ? $cr['icon'] : 'admission';
			if ( '' === $c_title ) {
				continue;
			}
			?>
			<a href="<?php echo esc_url( $c_url ); ?>" class="dnt-corner-card">
				<div class="dnt-corner-icon">
					<?php echo $render_home_svg( $c_icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
				<div class="dnt-corner-info">
					<h3><?php echo esc_html( $c_title ); ?></h3>
					<?php if ( '' !== $c_desc ) : ?><p><?php echo esc_html( $c_desc ); ?></p><?php endif; ?>
				</div>
			</a>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>

<!-- Live Stats Counter Section -->
<section class="dnt-container dnt-stats-section-wrap">
	<div class="dnt-stats-wrapper">
		<div class="dnt-stats-grid">
			<div class="dnt-stat-box">
				<svg class="dnt-stat-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
				<div class="dnt-stat-number"><?php echo esc_html( devnahian_convert_to_bangla_nums( (string) $total_students ) ); ?></div>
				<div class="dnt-stat-label"><?php echo esc_html( $pick_hm( 'সর্বমোট শিক্ষার্থী', 'Total Students' ) ); ?></div>
			</div>
			<div class="dnt-stat-box">
				<svg class="dnt-stat-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
				<div class="dnt-stat-number"><?php echo esc_html( devnahian_convert_to_bangla_nums( (string) $total_teachers ) ); ?></div>
				<div class="dnt-stat-label"><?php echo esc_html( $pick_hm( 'অভিজ্ঞ শিক্ষক', 'Experienced Teachers' ) ); ?></div>
			</div>
			<div class="dnt-stat-box">
				<svg class="dnt-stat-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z"/></svg>
				<div class="dnt-stat-number"><?php echo esc_html( $rooms_display ); ?></div>
				<div class="dnt-stat-label"><?php echo esc_html( $pick_hm( 'শ্রেণি ও একাডেমিক ইউনিট', 'Academic Units & Classes' ) ); ?></div>
			</div>
			<div class="dnt-stat-box">
				<svg class="dnt-stat-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
				<div class="dnt-stat-number"><?php echo esc_html( $pass_display ); ?></div>
				<div class="dnt-stat-label"><?php echo esc_html( $pick_hm( 'পাসের হার (বোর্ড)', 'Board Pass Rate' ) ); ?></div>
			</div>
		</div>
	</div>
</section>

<!-- Facilities Section -->
<?php if ( ! empty( $facilities_list ) ) : ?>
<section class="dnt-facilities-section">
	<div class="dnt-container">
		<div class="dnt-sec-head-center">
			<h2><?php echo esc_html( $fac_heading ); ?></h2>
			<p><?php echo wp_kses_post( nl2br( esc_html( $fac_subtitle ) ) ); ?></p>
		</div>

		<div class="dnt-facility-grid">
			<?php foreach ( $facilities_list as $fac ) : ?>
				<?php
				$fac_title = $pick_hm( $fac['title_bn'] ?? '', $fac['title_en'] ?? '' );
				$fac_desc  = $pick_hm( $fac['desc_bn'] ?? '', $fac['desc_en'] ?? '' );
				$fac_url   = ! empty( $fac['url'] ) ? (string) $fac['url'] : '';
				$fac_icon  = ! empty( $fac['icon'] ) ? $fac['icon'] : 'building';
				if ( '' === $fac_title && '' === $fac_desc ) {
					continue;
				}
				?>
				<div class="dnt-facility-card">
					<div>
						<div class="dnt-facility-icon">
							<?php echo $render_home_svg( $fac_icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<?php if ( '' !== $fac_title ) : ?><h3 class="dnt-facility-title"><?php echo esc_html( $fac_title ); ?></h3><?php endif; ?>
						<?php if ( '' !== $fac_desc ) : ?><p class="dnt-facility-desc"><?php echo esc_html( $fac_desc ); ?></p><?php endif; ?>
					</div>
					<?php if ( '' !== $fac_url ) : ?>
						<a href="<?php echo esc_url( $fac_url ); ?>" class="dnt-btn dnt-btn-outline-primary dnt-btn-sm dnt-facility-btn">
							<?php echo esc_html( $pick_hm( 'বিস্তারিত দেখুন', 'View Details' ) ); ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- Upcoming Events Section -->
<section class="dnt-events-section">
	<div class="dnt-container">
		<div class="dnt-sec-head-center">
			<h2><?php echo esc_html( $pick_hm( 'সাম্প্রতিক ও আসন্ন ইভেন্টসমূহ', 'Recent & Upcoming Events' ) ); ?></h2>
			<p><?php echo esc_html( $pick_hm( 'প্রতিষ্ঠানের ক্রীড়া, সাংস্কৃতিক, বিজ্ঞান মেলা ও সহ-শিক্ষা কার্যক্রমের ঝলক', 'Highlights of sports, cultural programs, science fairs, and co-curricular events' ) ); ?></p>
		</div>

		<div class="dnt-event-grid">
			<?php
			$events = $notices_exists
				? $wpdb->get_results(
					$wpdb->prepare(
						"SELECT id, title, notice_type, featured_image, attachment_url, event_date, publish_date, created_at
						 FROM `{$table_notices}`
						 WHERE status = %s AND ( LOWER(item_type) = %s OR LOWER(notice_type) = %s )
						 ORDER BY COALESCE(NULLIF(event_date, '1970-01-01'), NULLIF(publish_date, '1970-01-01'), created_at) DESC, id DESC
						 LIMIT 4", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
						'Published',
						'event',
						'event'
					)
				)
				: array();

			if ( ! empty( $events ) ) :
				foreach ( $events as $event ) :
					$img_url = '';
					if ( ! empty( $event->featured_image ) ) {
						$img_url = $event->featured_image;
					} elseif ( ! empty( $event->attachment_url ) ) {
						$img_url = $event->attachment_url;
					}

					$event_date_raw = ( ! empty( $event->event_date ) && '1970-01-01' !== $event->event_date )
						? $event->event_date
						: ( ( ! empty( $event->publish_date ) && '1970-01-01' !== $event->publish_date ) ? $event->publish_date : $event->created_at );

					$event_ts     = strtotime( (string) $event_date_raw );
					$formatted_dt = $event_ts ? gmdate( 'j F, Y', $event_ts ) : '';
					$display_dt   = devnahian_convert_to_bangla_nums( $formatted_dt );
					$event_url    = home_url( '/single-event/?id=' . absint( $event->id ) );
					?>
					<div class="dnt-event-item">
						<a href="<?php echo esc_url( $event_url ); ?>" class="dnt-event-link">
							<?php if ( '' !== $img_url ) : ?>
								<div class="dnt-event-thumb" data-bg="<?php echo esc_url( $img_url ); ?>"></div>
							<?php endif; ?>
							<div class="dnt-event-content">
								<div>
									<?php if ( ! empty( $event->notice_type ) ) : ?>
										<span class="dnt-event-cat"><?php echo esc_html( $event->notice_type ); ?></span>
									<?php endif; ?>
									<h4 class="dnt-event-title"><?php echo esc_html( $event->title ); ?></h4>
								</div>
								<?php if ( '' !== $display_dt ) : ?>
									<p class="dnt-event-date">
										<svg width="14" height="14" viewBox="0 0 24 24" fill="#006a4e" aria-hidden="true"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"/></svg>
										<span><?php echo esc_html( $display_dt ); ?></span>
									</p>
								<?php endif; ?>
							</div>
						</a>
					</div>
					<?php
				endforeach;
			else :
				?>
				<div class="dnt-events-empty">
					<p><?php echo esc_html( $pick_hm( 'কোনো সাম্প্রতিক ইভেন্ট পাওয়া যায়নি।', 'No recent events found.' ) ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- Bottom Admission CTA Banner -->
<section class="dnt-container dnt-cta-banner-wrap">
	<div class="dnt-cta-banner">
		<div>
			<?php if ( '' !== $cta_badge ) : ?>
				<span class="dnt-cta-badge"><?php echo esc_html( $cta_badge ); ?></span>
			<?php endif; ?>
			<h2><?php echo esc_html( $cta_title ); ?></h2>
			<?php if ( '' !== $cta_desc ) : ?>
				<p><?php echo esc_html( $cta_desc ); ?></p>
			<?php endif; ?>
		</div>
		<div>
			<a href="<?php echo esc_url( $cta_btn_url ); ?>" class="dnt-btn dnt-btn-accent dnt-btn-lg">
				<span><?php echo esc_html( $cta_btn_text ); ?></span>
				<span aria-hidden="true">→</span>
			</a>
		</div>
	</div>
</section>

<?php get_footer(); ?>