<?php
/**
 * Template Name: Exam Schedule.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$schedule_page_id = get_queried_object_id();
if ( ! $schedule_page_id ) {
	global $post;
	$schedule_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_es = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	$is_en = function_exists( 'devnahian_get_current_lang' )
		? ( 'en' === devnahian_get_current_lang() )
		: ( 0 === strpos( strtolower( (string) get_locale() ), 'en' ) );
	return ( $is_en && '' !== $en ) ? $en : ( '' !== $bn ? $bn : $en );
};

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

global $wpdb;
$table_exams  = esc_sql( $wpdb->prefix . 'devnahian_exams' );
$exams        = array();
$table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_exams ) ) === $table_exams );

if ( $table_exists ) {
	$exams = $wpdb->get_results( "SELECT * FROM `{$table_exams}` ORDER BY start_date ASC, id ASC" );
}

$schedule_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$schedule_inline_css = sprintf(
	'.dnt-exam-schedule-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:#d1d5db;}
	.dnt-heading-icon{margin-right:8px;vertical-align:text-bottom;}
	.dnt-routine-table tbody tr{cursor:pointer;transition:background-color 0.2s ease;}
	.dnt-routine-table tbody tr.is-selected{background-color:#eff6ff;}
	.dnt-empty-schedule{text-align:center;color:#64748b;padding:20px;}',
	$schedule_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $schedule_inline_css );

$schedule_inline_js = "document.addEventListener('DOMContentLoaded',function(){var rows=document.querySelectorAll('.dnt-routine-table tbody tr');rows.forEach(function(row){row.addEventListener('click',function(){if(row.querySelector('.dnt-empty-schedule')){return;}rows.forEach(function(item){item.classList.remove('is-selected');});row.classList.add('is-selected');});});});";
wp_add_inline_script( 'devnahian-main', $schedule_inline_js );

$default_banner_title = $pick_es( 'পরীক্ষার সময়সূচী', 'Exam Schedule' );
$home_label           = $pick_es( 'প্রথম পাতা', 'Home' );

$bc_settings   = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $schedule_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $schedule_page_id, $default_banner_title, $default_banner_title );
} else {
	?>
	<!-- পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-exam-schedule-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php echo esc_html( $default_banner_title ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> <?php echo esc_html( $home_label ); ?>
				</a>
				<span>
					<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" class="dnt-breadcrumb-sep" aria-hidden="true">
						<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
					</svg>
				</span>
				<span class="dnt-breadcrumb-current"><?php echo esc_html( $default_banner_title ); ?></span>
			</div>
		</div>
	</section>
	<?php
}
?>

	<!-- মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">
				<h2 class="dnt-section-heading">
					<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dnt-heading-icon" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><path d="m9 16 2 2 4-4"/></svg>
					<?php echo esc_html( $pick_es( 'পরীক্ষার সময়সূচী তালিকা', 'Examination Schedule List' ) ); ?>
				</h2>

				<!-- পরীক্ষার সময়সূচী টেবিল -->
				<div class="dnt-routine-table-wrapper">
					<table class="dnt-routine-table">
						<thead>
							<tr>
								<th><?php echo esc_html( $pick_es( 'পরীক্ষার নাম', 'Exam Name' ) ); ?></th>
								<th><?php echo esc_html( $pick_es( 'শুরুর তারিখ', 'Start Date' ) ); ?></th>
								<th><?php echo esc_html( $pick_es( 'শেষের তারিখ', 'End Date' ) ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php
							if ( ! empty( $exams ) ) :
								foreach ( $exams as $exam ) :
									$exam_title = ! empty( $exam->exam_name ) ? (string) $exam->exam_name : ( ! empty( $exam->title ) ? (string) $exam->title : '' );
									$start_raw  = ! empty( $exam->start_date ) ? (string) $exam->start_date : '';
									$end_raw    = ! empty( $exam->end_date ) ? (string) $exam->end_date : '';

									$start_ts = ( '' !== $start_raw && '1970-01-01' !== $start_raw ) ? strtotime( $start_raw ) : false;
									$end_ts   = ( '' !== $end_raw && '1970-01-01' !== $end_raw ) ? strtotime( $end_raw ) : false;

									$start_text = $start_ts ? dnt_convert_to_bangla_nums( gmdate( 'd F, Y', $start_ts ) ) : $start_raw;
									$end_text   = $end_ts ? dnt_convert_to_bangla_nums( gmdate( 'd F, Y', $end_ts ) ) : $end_raw;
									?>
									<tr>
										<td><strong><?php echo esc_html( $exam_title ); ?></strong></td>
										<td><?php echo esc_html( $start_text ); ?></td>
										<td><?php echo esc_html( $end_text ); ?></td>
									</tr>
									<?php
								endforeach;
							else :
								?>
								<tr>
									<td colspan="3" class="dnt-empty-schedule">
										<?php echo esc_html( $pick_es( 'কোনো পরীক্ষার সময়সূচী পাওয়া যায়নি।', 'No exam schedules found.' ) ); ?>
									</td>
								</tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</main>

			<?php get_sidebar(); ?>
		</div>
	</section>

<?php get_footer(); ?>