<?php
/**
 * Template Name: Home.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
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
	: ( 0 === strpos( strtolower( (string) determine_locale() ), 'en' ) );

$pick_hm = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_home_bilingual_val' ) ) {
		return devnahian_get_home_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$school_settings    = function_exists( 'devnahian_get_theme_school_settings' ) ? devnahian_get_theme_school_settings() : array();
$site_fallback_name = (string) get_bloginfo( 'name' );
$school_name_bn     = ! empty( $school_settings['school_name_bn'] )
	? (string) $school_settings['school_name_bn']
	: ( ! empty( $school_settings['school_name'] ) ? (string) $school_settings['school_name'] : $site_fallback_name );
$school_name_en     = ! empty( $school_settings['school_name_en'] )
	? (string) $school_settings['school_name_en']
	: ( ! empty( $school_settings['school_name'] ) ? (string) $school_settings['school_name'] : $site_fallback_name );
$school_name        = $is_en ? $school_name_en : $school_name_bn;

$hm_meta = function_exists( 'devnahian_get_template_home_meta' )
	? devnahian_get_template_home_meta( $home_page_id )
	: array();

get_header();

global $wpdb;

$table_students = esc_sql( $wpdb->prefix . 'sms_students' );
$table_staff    = esc_sql( $wpdb->prefix . 'sms_staff' );
$table_notices  = esc_sql( $wpdb->prefix . 'sms_notices' );
$table_units    = esc_sql( $wpdb->prefix . 'sms_academic_units' );

$students_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_students ) ) === $table_students );
$staff_exists    = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_staff ) ) === $table_staff );
$notices_exists  = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_notices ) ) === $table_notices );
$units_exists    = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_units ) ) === $table_units );

$total_students = $students_exists
	? (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM `{$table_students}` WHERE status = %s", 'Active' ) )
	: 0;

$total_teachers = $staff_exists
	? (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT COUNT(*) FROM `{$table_staff}` WHERE status = %s AND staff_type LIKE %s",
			'Active',
			'%Teacher%'
		)
	)
	: 0;

$total_rooms = $units_exists
	? (int) $wpdb->get_var( "SELECT COUNT(*) FROM `{$table_units}`" )
	: 0;

$pass_rate_display = '0%';
$candidate_result_tables = array(
	esc_sql( $wpdb->prefix . 'sms_results' ),
	esc_sql( $wpdb->prefix . 'sms_exam_results' ),
);
foreach ( $candidate_result_tables as $res_table ) {
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $res_table ) ) === $res_table ) {
		$total_examined = (int) $wpdb->get_var( "SELECT COUNT(*) FROM `{$res_table}`" );
		if ( $total_examined > 0 ) {
			$passed_count = (int) $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(*) FROM `{$res_table}` WHERE LOWER(COALESCE(grade, status, '')) NOT IN (%s, %s, %s)",
					'f',
					'fail',
					'failed'
				)
			);
			$pct               = round( ( $passed_count / $total_examined ) * 100 );
			$pass_rate_display = (string) max( 0, min( 100, (int) $pct ) ) . '%';
		}
		break;
	}
}

if ( ! function_exists( 'dnt_convert_to_bangla_nums' ) ) {
	/**
	 * Convert English digits and month names to Bangla when active language is Bangla.
	 *
	 * @param string|int $str Input string or number.
	 * @return string
	 */
	function dnt_convert_to_bangla_nums( $str ) {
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

$hero_bg_url = ! empty( $hm_meta['hero_bg_url'] ) ? esc_url( $hm_meta['hero_bg_url'] ) : '';
$hero_bg_css = '' !== $hero_bg_url
	? sprintf( 'background-image:linear-gradient(rgba(15,23,42,0.82),rgba(15,23,42,0.82)),url("%s");', $hero_bg_url )
	: 'background:linear-gradient(135deg,#0f172a 0%%,#004d38 100%%);';

$home_inline_css = sprintf(
	':root{--dnt-primary:#006a4e;--dnt-primary-dark:#004d38;--dnt-accent:#f59e0b;--dnt-accent-dark:#d97706;}
	.dnt-container{max-width:1200px;margin:0 auto;padding:0 16px;box-sizing:border-box;}
	.dnt-icon{width:20px;height:20px;display:inline-block;vertical-align:middle;}
	.dnt-icon-sm{width:16px;height:16px;display:inline-block;vertical-align:middle;}
	.dnt-icon-md{width:24px;height:24px;display:inline-block;vertical-align:middle;}
	.dnt-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 20px;border-radius:6px;font-weight:600;text-decoration:none;transition:all 0.25s ease;cursor:pointer;border:1px solid transparent;font-size:0.95rem;}
	.dnt-btn-lg{padding:12px 24px;font-size:1rem;}
	.dnt-btn-sm{padding:8px 16px;font-size:0.875rem;}
	.dnt-btn-primary{background:var(--dnt-primary);color:#ffffff;border-color:var(--dnt-primary);}
	.dnt-btn-primary:hover{background:var(--dnt-primary-dark);border-color:var(--dnt-primary-dark);color:#ffffff;}
	.dnt-btn-accent{background:var(--dnt-accent);color:#111827;border-color:var(--dnt-accent);}
	.dnt-btn-accent:hover{background:var(--dnt-accent-dark);border-color:var(--dnt-accent-dark);color:#ffffff;}
	.dnt-btn-outline-primary{background:#ffffff;color:var(--dnt-primary);border-color:var(--dnt-primary);}
	.dnt-btn-outline-primary:hover{background:var(--dnt-primary);color:#ffffff;}
	.dnt-btn-outline{background:transparent;color:var(--dnt-primary);border-color:var(--dnt-primary);}
	.dnt-btn-outline:hover{background:var(--dnt-primary);color:#ffffff;}
	.dnt-news-ticker-section{display:flex;align-items:center;background:#ffffff;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,0.04);font-family:"Hind Siliguri",system-ui,sans-serif;cursor:pointer;max-width:1200px;margin:20px auto 0;}
	.dnt-ticker-title{background:#006a4e;color:#ffffff;padding:11px 18px;font-weight:700;font-size:0.95rem;display:flex;align-items:center;gap:8px;white-space:nowrap;flex-shrink:0;z-index:2;}
	.dnt-ticker-icon{width:16px;height:16px;fill:currentColor;}
	.dnt-ticker-content{flex:1;overflow:hidden;background:#f8fafc;padding:9px 0;display:flex;align-items:center;}
	.dnt-ticker-track{display:inline-flex;align-items:center;white-space:nowrap;animation:dntTickerScroll 28s linear infinite;}
	.dnt-news-ticker-section.is-paused .dnt-ticker-track{animation-play-state:paused;}
	@keyframes dntTickerScroll{0%%{transform:translateX(0);}100%%{transform:translateX(-50%%);}}
	.dnt-ticker-item{display:inline-flex;align-items:center;margin-right:35px;font-size:0.95rem;}
	.dnt-ticker-link{text-decoration:none;color:#1e293b;font-weight:600;transition:color 0.2s;}
	.dnt-ticker-link:hover{color:#006a4e;}
	.dnt-ticker-date{color:#006a4e;margin-right:5px;}
	.dnt-ticker-sep{margin-left:20px;color:#94a3b8;}
	.dnt-ticker-empty{font-size:0.95rem;color:#64748b;font-weight:600;padding-left:16px;}
	.dnt-hero-section{position:relative;%1$sbackground-size:cover;background-position:center;background-attachment:fixed;padding:105px 0;color:#ffffff;margin-top:20px;}
	.dnt-hero-content-wrapper{position:relative;z-index:1;}
	.dnt-hero-text-box{max-width:740px;}
	.dnt-hero-badge{display:inline-block;background:rgba(0,106,78,0.92);color:#ffffff;padding:6px 14px;border-radius:999px;font-size:0.875rem;font-weight:600;margin-bottom:16px;}
	.dnt-hero-title{font-size:2.45rem;line-height:1.25;margin:0 0 16px;color:#ffffff;font-weight:700;}
	.dnt-hero-desc{font-size:1.05rem;line-height:1.75;color:#e2e8f0;margin:0 0 28px;}
	.dnt-hero-buttons{display:flex;gap:14px;flex-wrap:wrap;}
	.dnt-hero-btn-icon{width:20px;height:20px;fill:currentColor;vertical-align:middle;}
	.dnt-main-wrapper{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:32px;margin-top:48px;align-items:start;}
	.dnt-about-box{background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;padding:32px;box-shadow:0 2px 10px rgba(0,0,0,0.04);}
	.dnt-about-header{display:flex;align-items:center;gap:14px;margin-bottom:20px;}
	.dnt-about-icon{width:48px;height:48px;border-radius:10px;background:#ecfdf5;color:#006a4e;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
	.dnt-about-icon svg{fill:currentColor;}
	.dnt-about-title{margin:0;font-size:1.6rem;color:#0f172a;font-weight:700;}
	.dnt-about-text{color:#475569;line-height:1.75;margin:0 0 16px;font-size:0.98rem;}
	.dnt-about-features{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px;margin-top:24px;}
	.dnt-about-feature-item{display:flex;align-items:flex-start;gap:14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:18px;}
	.dnt-about-feature-item h4{margin:0 0 6px;font-size:1.05rem;color:#0f172a;font-weight:700;}
	.dnt-about-feature-item p{margin:0;font-size:0.9rem;color:#64748b;line-height:1.55;}
	.dnt-feature-svg{color:var(--dnt-primary);width:32px;height:32px;flex-shrink:0;}
	.dnt-about-more-wrap{margin-top:26px;}
	.dnt-widget{background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,0.04);display:flex;flex-direction:column;}
	.dnt-widget-header{background:#006a4e;color:#ffffff;padding:14px 18px;font-weight:700;font-size:1.05rem;display:flex;align-items:center;gap:10px;}
	.dnt-widget-header svg{fill:currentColor;}
	.dnt-widget-header-accent{background:#004d38;}
	.dnt-widget-body--pad{padding:14px;}
	.dnt-notice-scroller{display:flex;flex-direction:column;gap:12px;}
	.dnt-notice-item{display:flex;align-items:flex-start;gap:12px;padding:12px;border:1px solid #f1f5f9;border-radius:8px;background:#f8fafc;}
	.dnt-notice-date{min-width:52px;background:#006a4e;color:#ffffff;border-radius:6px;padding:6px 4px;text-align:center;flex-shrink:0;}
	.dnt-notice-date .dnt-day{display:block;font-size:1.1rem;font-weight:700;line-height:1.1;}
	.dnt-notice-date .dnt-month{display:block;font-size:0.75rem;text-transform:uppercase;opacity:0.9;}
	.dnt-notice-content h4{margin:0 0 6px;font-size:0.95rem;line-height:1.4;}
	.dnt-notice-content h4 a{color:#0f172a;text-decoration:none;font-weight:600;}
	.dnt-notice-content h4 a:hover{color:#006a4e;}
	.dnt-notice-meta{display:flex;align-items:center;gap:6px;font-size:0.8rem;color:#64748b;}
	.dnt-notice-meta svg{fill:currentColor;}
	.dnt-widget-footer{border-top:1px solid #e2e8f0;padding:12px 18px;background:#f8fafc;text-align:center;}
	.dnt-widget-footer a{display:inline-flex;align-items:center;gap:6px;color:#006a4e;font-weight:600;text-decoration:none;font-size:0.92rem;}
	.dnt-widget-footer a svg{fill:currentColor;}
	.dnt-empty-text{text-align:center;color:#64748b;margin:16px 0;}
	.dnt-speeches-wrap{margin-top:48px;}
	.dnt-speech-box{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px;align-items:stretch;}
	.dnt-person-widget{height:100%%;}
	.dnt-person-body{text-align:center;padding:24px 20px;flex:1;display:flex;flex-direction:column;justify-content:space-between;}
	.dnt-person-img-wrapper{width:112px;height:112px;margin:0 auto 14px;border-radius:50%%;overflow:hidden;border:3px solid #006a4e;box-shadow:0 4px 10px rgba(0,0,0,0.08);}
	.dnt-person-img-wrapper img{width:100%%;height:100%%;object-fit:cover;display:block;}
	.dnt-person-name{font-size:1.12rem;margin:0 0 4px;color:#0f172a;font-weight:700;}
	.dnt-person-designation{color:#006a4e;font-size:0.9rem;font-weight:600;margin:0 0 12px;}
	.dnt-person-quote{font-size:0.9rem;color:#475569;text-align:justify;line-height:1.65;margin:0;}
	.dnt-person-btn{margin-top:18px;align-self:center;}
	.dnt-stats-section-wrap{margin-top:48px;}
	.dnt-stats-wrapper{position:relative;background:linear-gradient(135deg,#006a4e 0%%,#004d38 100%%);border-radius:12px;padding:42px 24px;color:#ffffff;overflow:hidden;box-shadow:0 8px 24px rgba(0,106,78,0.18);}
	.dnt-stats-grid{position:relative;z-index:1;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:24px;text-align:center;}
	.dnt-stat-box{background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);border-radius:10px;padding:24px 16px;}
	.dnt-stat-icon{width:38px;height:38px;fill:#ffffff;margin:0 auto 10px;display:block;}
	.dnt-stat-number{font-size:2rem;font-weight:700;line-height:1.2;margin-bottom:6px;color:#ffffff;}
	.dnt-stat-label{font-size:0.95rem;color:#e2e8f0;font-weight:500;}
	.dnt-facilities-section{padding:64px 0;background-color:#ffffff;margin-top:48px;border-top:1px solid #e2e8f0;border-bottom:1px solid #e2e8f0;}
	.dnt-section-title-wrapper{text-align:center;max-width:720px;margin:0 auto 44px;}
	.dnt-section-heading-lg{font-size:2rem;color:#004d38;margin:0 0 12px;font-weight:700;}
	.dnt-section-subtitle{color:#64748b;font-size:1.02rem;line-height:1.65;margin:0;}
	.dnt-facility-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:24px;}
	.dnt-facility-card{background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;text-align:center;padding:28px 20px;transition:all 0.25s ease;border-bottom:4px solid #006a4e;display:flex;flex-direction:column;justify-content:space-between;}
	.dnt-facility-card:hover{transform:translateY(-4px);box-shadow:0 10px 20px rgba(0,0,0,0.06);}
	.dnt-facility-icon{width:68px;height:68px;background:#ffffff;border-radius:50%%;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;box-shadow:0 4px 10px rgba(0,0,0,0.08);}
	.dnt-facility-svg{width:34px;height:34px;color:#006a4e;}
	.dnt-facility-title{font-size:1.2rem;color:#0f172a;margin:0 0 10px;font-weight:700;}
	.dnt-facility-desc{color:#475569;font-size:0.92rem;line-height:1.6;margin:0 0 18px;}
	.dnt-facility-link{padding:8px 16px;font-size:0.86rem;border:1px solid #006a4e;color:#006a4e;border-radius:6px;text-decoration:none;align-self:center;}
	.dnt-events-section{padding:64px 0 24px;}
	.dnt-events-title-wrap{text-align:center;margin-bottom:36px;}
	.dnt-events-heading{color:#004d38;font-size:2rem;margin:0;font-weight:700;}
	.dnt-event-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:24px;}
	.dnt-event-item{background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,0.04);transition:transform 0.25s ease;}
	.dnt-event-item:hover{transform:translateY(-3px);}
	.dnt-event-link{text-decoration:none;color:inherit;display:block;}
	.dnt-event-thumb{height:165px;background-color:#f1f5f9;background-size:cover;background-position:center;}
	.dnt-event-content{padding:16px;background:#ffffff;}
	.dnt-event-title{font-size:1.05rem;margin:0 0 8px;color:#0f172a;font-weight:700;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden;}
	.dnt-event-date{color:#64748b;font-size:0.85rem;margin:0;display:flex;align-items:center;gap:6px;}
	.dnt-event-date-icon{width:14px;height:14px;flex-shrink:0;}
	.dnt-events-empty{grid-column:1 / -1;text-align:center;padding:40px;background:#ffffff;border:1px solid #e2e8f0;border-radius:10px;color:#64748b;}
	@media (max-width:992px){
		.dnt-main-wrapper{grid-template-columns:1fr;gap:28px;margin-top:36px;}
		.dnt-speech-box{grid-template-columns:repeat(2,minmax(0,1fr));}
		.dnt-stats-grid,.dnt-facility-grid,.dnt-event-grid{grid-template-columns:repeat(2,minmax(0,1fr));}
	}
	@media (max-width:576px){
		.dnt-hero-section{padding:75px 0;background-attachment:scroll;}
		.dnt-hero-title{font-size:1.85rem;}
		.dnt-about-box{padding:20px;}
		.dnt-about-features,.dnt-speech-box,.dnt-stats-grid,.dnt-facility-grid,.dnt-event-grid{grid-template-columns:1fr;}
	}',
	$hero_bg_css
);
wp_add_inline_style( 'devnahian-main-style', $home_inline_css );

$home_inline_js = "document.addEventListener('DOMContentLoaded',function(){var ticker=document.querySelector('.dnt-news-ticker-section');if(ticker){ticker.addEventListener('mouseenter',function(){ticker.classList.add('is-paused');});ticker.addEventListener('mouseleave',function(){ticker.classList.remove('is-paused');});}document.querySelectorAll('[data-bg]').forEach(function(el){var bg=el.getAttribute('data-bg');if(bg){el.style.backgroundImage='url(\"'+bg+'\")';}});});";
wp_add_inline_script( 'devnahian-main', $home_inline_js );

$hero_badge      = $pick_hm( $hm_meta['hero_badge_bn'] ?? '', $hm_meta['hero_badge_en'] ?? '' );
$hero_title      = $pick_hm( $hm_meta['hero_title_bn'] ?? '', $hm_meta['hero_title_en'] ?? '' );
$hero_desc       = $pick_hm( $hm_meta['hero_desc_bn'] ?? '', $hm_meta['hero_desc_en'] ?? '' );
$about_title     = $pick_hm( $hm_meta['about_title_bn'] ?? '', $hm_meta['about_title_en'] ?? '' );
$about_p1        = $pick_hm( $hm_meta['about_p1_bn'] ?? '', $hm_meta['about_p1_en'] ?? '' );
$about_p2        = $pick_hm( $hm_meta['about_p2_bn'] ?? '', $hm_meta['about_p2_en'] ?? '' );
$features_list   = ! empty( $hm_meta['features'] ) && is_array( $hm_meta['features'] ) ? $hm_meta['features'] : array();
$speeches_list   = ! empty( $hm_meta['speeches'] ) && is_array( $hm_meta['speeches'] ) ? $hm_meta['speeches'] : array();
$fac_heading     = $pick_hm( $hm_meta['fac_heading_bn'] ?? '', $hm_meta['fac_heading_en'] ?? '' );
$fac_subtitle    = $pick_hm( $hm_meta['fac_subtitle_bn'] ?? '', $hm_meta['fac_subtitle_en'] ?? '' );
$facilities_list = ! empty( $hm_meta['facilities'] ) && is_array( $hm_meta['facilities'] ) ? $hm_meta['facilities'] : array();

$rooms_display = dnt_convert_to_bangla_nums( (string) $total_rooms );
$pass_display  = dnt_convert_to_bangla_nums( $pass_rate_display );
?>

<!-- News Ticker Section -->
<div class="dnt-news-ticker-section">
	<div class="dnt-ticker-title">
		<svg class="dnt-ticker-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2zm-2 1H8v-6c0-2.48 1.51-4.5 4-4.5s4 2.02 4 4.5v6z"/></svg>
		<?php echo esc_html( $pick_hm( 'সর্বশেষ খবর', 'Latest News' ) ); ?>
	</div>

	<div class="dnt-ticker-content">
		<div class="dnt-ticker-track">
			<?php
			$ticker_notices = $notices_exists
				? $wpdb->get_results(
					$wpdb->prepare(
						"SELECT * FROM `{$table_notices}` WHERE status = %s ORDER BY id DESC LIMIT 5",
						'Published'
					)
				)
				: array();

			if ( ! empty( $ticker_notices ) ) :
				for ( $repeat = 0; $repeat < 2; $repeat++ ) :
					foreach ( $ticker_notices as $notice ) :
						$date_raw = ( ! empty( $notice->event_date ) && '1970-01-01' !== $notice->event_date )
							? $notice->event_date
							: $notice->created_at;

						$time_stamp     = strtotime( (string) $date_raw );
						$formatted_date = $time_stamp ? date_i18n( 'j F, Y', $time_stamp ) : '';
						$display_date   = dnt_convert_to_bangla_nums( $formatted_date );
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
					<?php echo esc_html( $pick_hm( 'কোনো সাম্প্রতিক খবর পাওয়া যায়নি।', 'No recent news found.' ) ); ?>
				</span>
			<?php endif; ?>
		</div>
	</div>
</div>

<!-- Hero Section with Background Image -->
<section class="dnt-hero-section">
	<div class="dnt-container dnt-hero-content-wrapper">
		<div class="dnt-hero-text-box">
			<?php if ( '' !== $hero_badge ) : ?>
				<div class="dnt-hero-badge"><?php echo esc_html( $hero_badge ); ?></div>
			<?php endif; ?>

			<?php if ( '' !== $hero_title ) : ?>
				<h1 class="dnt-hero-title"><?php echo wp_kses_post( nl2br( esc_html( $hero_title ) ) ); ?></h1>
			<?php elseif ( '' !== $school_name ) : ?>
				<h1 class="dnt-hero-title"><?php echo esc_html( $school_name ); ?></h1>
			<?php endif; ?>

			<?php if ( '' !== $hero_desc ) : ?>
				<p class="dnt-hero-desc"><?php echo wp_kses_post( nl2br( esc_html( $hero_desc ) ) ); ?></p>
			<?php endif; ?>

			<div class="dnt-hero-buttons">
				<a href="<?php echo esc_url( home_url( '/admission' ) ); ?>" class="dnt-btn dnt-btn-primary dnt-btn-lg">
					<?php echo esc_html( $pick_hm( 'ভর্তি তথ্য জানুন', 'Admission Info' ) ); ?>
					<svg class="dnt-hero-btn-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
				</a>
				<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="dnt-btn dnt-btn-accent dnt-btn-lg">
					<?php echo esc_html( $pick_hm( 'যোগাযোগ করুন', 'Contact Us' ) ); ?>
				</a>
			</div>
		</div>
	</div>
</section>

<div class="dnt-container dnt-main-wrapper">
	<main class="dnt-content-area">

		<!-- About Institution Section -->
		<div class="dnt-about-box">
			<?php if ( '' !== $about_title ) : ?>
				<div class="dnt-about-header">
					<div class="dnt-about-icon">
						<svg class="dnt-icon-md" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z"/></svg>
					</div>
					<h2 class="dnt-about-title"><?php echo esc_html( $about_title ); ?></h2>
				</div>
			<?php endif; ?>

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
							<svg class="dnt-icon dnt-icon-md dnt-feature-svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"></path></svg>
							<div>
								<?php if ( '' !== $f_title ) : ?><h4><?php echo esc_html( $f_title ); ?></h4><?php endif; ?>
								<?php if ( '' !== $f_desc ) : ?><p><?php echo esc_html( $f_desc ); ?></p><?php endif; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<div class="dnt-about-more-wrap">
				<a href="<?php echo esc_url( home_url( '/about-us' ) ); ?>" class="dnt-btn dnt-btn-outline-primary"><?php echo esc_html( $pick_hm( 'বিস্তারিত পড়ুন ➔', 'Read More ➔' ) ); ?></a>
			</div>
		</div>
	</main>

	<!-- RIGHT SIDEBAR -->
	<aside class="dnt-sidebar-area">
		<!-- Notice Board Widget -->
		<div class="dnt-widget">
			<div class="dnt-widget-header">
				<svg class="dnt-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
				<?php echo esc_html( $pick_hm( 'নোটিশ বোর্ড', 'Notice Board' ) ); ?>
			</div>

			<div class="dnt-widget-body dnt-widget-body--pad">
				<div class="dnt-notice-scroller">
					<?php
					$notices = $notices_exists
						? $wpdb->get_results(
							$wpdb->prepare(
								"SELECT *,
								 COALESCE(NULLIF(event_date, '1970-01-01'), created_at) AS effective_date
								 FROM `{$table_notices}`
								 WHERE status = %s AND (notice_type = %s OR notice_type = %s OR notice_type IS NULL)
								 ORDER BY effective_date DESC, id DESC
								 LIMIT 5",
								'Published',
								'Notice',
								'General'
							)
						)
						: array();

					if ( ! empty( $notices ) ) :
						foreach ( $notices as $notice ) :
							$date_raw = ( ! empty( $notice->event_date ) && '1970-01-01' !== $notice->event_date )
								? $notice->event_date
								: $notice->created_at;

							$time_stamp = strtotime( (string) $date_raw );
							$day_str    = $time_stamp ? date_i18n( 'd', $time_stamp ) : '';
							$month_str  = $time_stamp ? date_i18n( 'M', $time_stamp ) : '';

							$day_out   = dnt_convert_to_bangla_nums( $day_str );
							$month_out = dnt_convert_to_bangla_nums( $month_str );

							$view_url = home_url( '/single-notice/?id=' . absint( $notice->id ) );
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
										<svg class="dnt-icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
										<?php
										$diff_text = $time_stamp ? human_time_diff( $time_stamp, current_time( 'timestamp' ) ) : '';
										printf(
											/* translators: 1: Relative time ago */
											esc_html( $pick_hm( 'প্রকাশিত: %1$s আগে', 'Published: %1$s ago' ) ),
											esc_html( $diff_text )
										);
										?>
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
				<a href="<?php echo esc_url( home_url( '/notice' ) ); ?>">
					<?php echo esc_html( $pick_hm( 'সকল নোটিশ দেখুন', 'View All Notices' ) ); ?>
					<svg class="dnt-icon-sm" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
				</a>
			</div>
		</div>
	</aside>
</div>

<!-- Speeches Section - 3 Column Layout -->
<?php if ( ! empty( $speeches_list ) ) : ?>
	<div class="dnt-container dnt-speeches-wrap">
		<div class="dnt-speech-box">
			<?php foreach ( $speeches_list as $sp ) : ?>
				<?php
				if ( ! is_array( $sp ) ) {
					continue;
				}
				$s_heading = $pick_hm( $sp['heading_bn'] ?? '', $sp['heading_en'] ?? '' );
				$s_name    = $pick_hm( $sp['name_bn'] ?? '', $sp['name_en'] ?? '' );
				$s_role    = $pick_hm( $sp['role_bn'] ?? '', $sp['role_en'] ?? '' );
				$s_quote   = $pick_hm( $sp['quote_bn'] ?? '', $sp['quote_en'] ?? '' );
				$s_photo   = ! empty( $sp['photo_url'] ) ? esc_url( $sp['photo_url'] ) : '';
				$s_link    = ! empty( $sp['link_url'] ) ? esc_url( $sp['link_url'] ) : '';
				if ( '' === $s_heading && '' === $s_name && '' === $s_quote ) {
					continue;
				}
				?>
				<div class="dnt-widget dnt-person-widget">
					<?php if ( '' !== $s_heading ) : ?>
						<div class="dnt-widget-header dnt-widget-header-accent">
							<svg class="dnt-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
							<?php echo esc_html( $s_heading ); ?>
						</div>
					<?php endif; ?>

					<div class="dnt-widget-body dnt-person-body">
						<div>
							<?php if ( '' !== $s_photo ) : ?>
								<div class="dnt-person-img-wrapper">
									<img src="<?php echo $s_photo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" alt="<?php echo esc_attr( $s_name ? $s_name : $s_role ); ?>">
								</div>
							<?php endif; ?>

							<?php if ( '' !== $s_name ) : ?>
								<h3 class="dnt-person-name"><?php echo esc_html( $s_name ); ?></h3>
							<?php endif; ?>

							<?php if ( '' !== $s_role ) : ?>
								<p class="dnt-person-designation"><?php echo esc_html( $s_role ); ?></p>
							<?php endif; ?>

							<?php if ( '' !== $s_quote ) : ?>
								<p class="dnt-person-quote"><?php echo wp_kses_post( nl2br( esc_html( $s_quote ) ) ); ?></p>
							<?php endif; ?>
						</div>

						<?php if ( '' !== $s_link ) : ?>
							<a href="<?php echo $s_link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" class="dnt-btn dnt-btn-outline-primary dnt-btn-sm dnt-person-btn">
								<?php echo esc_html( $pick_hm( 'সম্পূর্ণ বাণী ➔', 'Full Message ➔' ) ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
<?php endif; ?>

<!-- Live Stats Counter Section - 4 Column Layout -->
<div class="dnt-container dnt-stats-section-wrap">
	<div class="dnt-stats-wrapper">
		<div class="dnt-stats-grid">
			<div class="dnt-stat-box">
				<svg class="dnt-stat-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
				<div class="dnt-stat-number"><?php echo esc_html( dnt_convert_to_bangla_nums( (string) $total_students ) ); ?></div>
				<div class="dnt-stat-label"><?php echo esc_html( $pick_hm( 'সর্বমোট শিক্ষার্থী', 'Total Students' ) ); ?></div>
			</div>
			<div class="dnt-stat-box">
				<svg class="dnt-stat-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
				<div class="dnt-stat-number"><?php echo esc_html( dnt_convert_to_bangla_nums( (string) $total_teachers ) ); ?></div>
				<div class="dnt-stat-label"><?php echo esc_html( $pick_hm( 'অভিজ্ঞ শিক্ষক', 'Experienced Teachers' ) ); ?></div>
			</div>
			<div class="dnt-stat-box">
				<svg class="dnt-stat-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z"/></svg>
				<div class="dnt-stat-number"><?php echo esc_html( $rooms_display ); ?></div>
				<div class="dnt-stat-label"><?php echo esc_html( $pick_hm( 'শ্রেণিকক্ষ ও ল্যাব', 'Classrooms & Labs' ) ); ?></div>
			</div>
			<div class="dnt-stat-box">
				<svg class="dnt-stat-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
				<div class="dnt-stat-number"><?php echo esc_html( $pass_display ); ?></div>
				<div class="dnt-stat-label"><?php echo esc_html( $pick_hm( 'পাসের হার (বোর্ড)', 'Board Pass Rate' ) ); ?></div>
			</div>
		</div>
	</div>
</div>

<!-- Facilities Section - 4 Column Layout -->
<?php if ( '' !== $fac_heading || '' !== $fac_subtitle || ! empty( $facilities_list ) ) : ?>
	<section class="dnt-facilities-section">
		<div class="dnt-container">
			<?php if ( '' !== $fac_heading || '' !== $fac_subtitle ) : ?>
				<div class="dnt-section-title-wrapper">
					<?php if ( '' !== $fac_heading ) : ?>
						<h2 class="dnt-section-heading-lg"><?php echo esc_html( $fac_heading ); ?></h2>
					<?php endif; ?>
					<?php if ( '' !== $fac_subtitle ) : ?>
						<p class="dnt-section-subtitle"><?php echo wp_kses_post( nl2br( esc_html( $fac_subtitle ) ) ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $facilities_list ) ) : ?>
				<div class="dnt-facility-grid">
					<?php foreach ( $facilities_list as $fac ) : ?>
						<?php
						$fac_title = $pick_hm( $fac['title_bn'] ?? '', $fac['title_en'] ?? '' );
						$fac_desc  = $pick_hm( $fac['desc_bn'] ?? '', $fac['desc_en'] ?? '' );
						$fac_url   = ! empty( $fac['url'] ) ? esc_url( $fac['url'] ) : '';
						if ( '' === $fac_title && '' === $fac_desc ) {
							continue;
						}
						?>
						<div class="dnt-facility-card">
							<div>
								<div class="dnt-facility-icon">
									<svg class="dnt-facility-svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2l-7 7v11c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V9l-7-7zM7 19v-1h10v1H7zm14.53-6.46l-6.02-8.59c-.43-.61-1.12-.95-1.85-.95h-3.32c-.73 0-1.42.34-1.85.95l-6.02 8.59c-.48.69-.5 1.6-.05 2.31.45.71 1.23 1.15 2.07 1.15h15.02c.84 0 1.62-.44 2.07-1.15.45-.71.43-1.62-.05-2.31zM12 5.5l5.25 7.5H6.75L12 5.5z"/></svg>
								</div>
								<?php if ( '' !== $fac_title ) : ?><h3 class="dnt-facility-title"><?php echo esc_html( $fac_title ); ?></h3><?php endif; ?>
								<?php if ( '' !== $fac_desc ) : ?><p class="dnt-facility-desc"><?php echo esc_html( $fac_desc ); ?></p><?php endif; ?>
							</div>
							<?php if ( '' !== $fac_url ) : ?>
								<a href="<?php echo $fac_url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>" class="dnt-btn dnt-btn-outline dnt-facility-link">
									<?php echo esc_html( $pick_hm( 'বিস্তারিত দেখুন', 'View Details' ) ); ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>

<!-- Upcoming Events Section - 4 Column Layout -->
<section class="dnt-events-section">
	<div class="dnt-container">
		<div class="dnt-events-title-wrap">
			<h2 class="dnt-events-heading"><?php echo esc_html( $pick_hm( 'আসন্ন ইভেন্টসমূহ', 'Upcoming Events' ) ); ?></h2>
		</div>

		<div class="dnt-event-grid">
			<?php
			$events = $notices_exists
				? $wpdb->get_results(
					$wpdb->prepare(
						"SELECT * FROM `{$table_notices}`
						 WHERE status = %s AND notice_type = %s
						 ORDER BY id DESC
						 LIMIT 4",
						'Published',
						'Event'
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
						: $event->created_at;

					$event_ts     = strtotime( (string) $event_date_raw );
					$formatted_dt = $event_ts ? date_i18n( 'j F, Y', $event_ts ) : '';
					$display_dt   = dnt_convert_to_bangla_nums( $formatted_dt );

					$event_url = home_url( '/single-event/?id=' . absint( $event->id ) );
					?>
					<div class="dnt-event-item">
						<a href="<?php echo esc_url( $event_url ); ?>" class="dnt-event-link">
							<?php if ( ! empty( $img_url ) ) : ?>
								<div class="dnt-event-thumb" data-bg="<?php echo esc_url( $img_url ); ?>"></div>
							<?php endif; ?>
							<div class="dnt-event-content">
								<h4 class="dnt-event-title">
									<?php echo esc_html( $event->title ); ?>
								</h4>
								<?php if ( '' !== $display_dt ) : ?>
									<p class="dnt-event-date">
										<svg class="dnt-svg-icon dnt-icon-xs dnt-event-date-icon" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"/></svg>
										<?php echo esc_html( $display_dt ); ?>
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
					<p><?php echo esc_html( $pick_hm( 'কোনো সাম্প্রতিক একাডেমি ইভেন্ট পাওয়া যায়নি।', 'No recent academy events found.' ) ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>