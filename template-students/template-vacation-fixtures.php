<?php
/**
 * Template Name: Template Vacation
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$t = static function ( $bn, $en ) {
	return function_exists( 'devnahian_t' ) ? devnahian_t( $bn, $en ) : $bn;
};

$page_id = get_queried_object_id();
if ( ! $page_id ) {
	global $post;
	$page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$school_settings = function_exists( 'devnahian_get_theme_school_settings' )
	? devnahian_get_theme_school_settings()
	: array();
$school_name = ! empty( $school_settings['school_name'] )
	? (string) $school_settings['school_name']
	: $t( 'আমাদের প্রতিষ্ঠান', 'Our Institution' );

$bc_settings = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

$page_title_default = $t( 'ছুটির তালিকা ২০২৭', 'Vacation List 2027' );
$home_label         = $t( 'প্রথম পাতা', 'Home' );

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $page_id, $page_title_default, $page_title_default );
} else {
	?>
	<!-- পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-vacation-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php echo esc_html( $page_title_default ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php echo esc_html( $page_title_default ); ?></span>
			</div>
		</div>
	</section>
	<?php
}

$vacations_2027 = array(
	array(
		'name'      => $t( 'শহীদ দিবস ও আন্তর্জাতিক মাতৃভাষা দিবস', 'Shaheed Day & International Mother Language Day' ),
		'start'     => $t( '২১ ফেব্রুয়ারি, ২০২৭', '21 February, 2027' ),
		'end'       => $t( '২১ ফেব্রুয়ারি, ২০২৭', '21 February, 2027' ),
		'days'      => $t( '০১', '01' ),
		'highlight' => false,
	),
	array(
		'name'      => $t( 'পবিত্র ঈদুল ফিতর ও জুমাতুল বিদা (সম্ভাব্য)', 'Eid-ul-Fitr & Jumatul Wida (Tentative)' ),
		'start'     => $t( '০৭ মার্চ, ২০২৭', '07 March, 2027' ),
		'end'       => $t( '১৩ মার্চ, ২০২৭', '13 March, 2027' ),
		'days'      => $t( '০৭', '07' ),
		'highlight' => false,
	),
	array(
		'name'      => $t( 'মহান স্বাধীনতা ও জাতীয় দিবস', 'Independence & National Day' ),
		'start'     => $t( '২৬ মার্চ, ২০২৭', '26 March, 2027' ),
		'end'       => $t( '২৬ মার্চ, ২০২৭', '26 March, 2027' ),
		'days'      => $t( '০১', '01' ),
		'highlight' => false,
	),
	array(
		'name'      => $t( 'বাংলা নববর্ষ (পহেলা বৈশাখ ১৪৩৪)', 'Bengali New Year (Pohela Boishakh 1434)' ),
		'start'     => $t( '১৪ এপ্রিল, ২০২৭', '14 April, 2027' ),
		'end'       => $t( '১৪ এপ্রিল, ২০২৭', '14 April, 2027' ),
		'days'      => $t( '০১', '01' ),
		'highlight' => false,
	),
	array(
		'name'      => $t( 'মে দিবস ও বুদ্ধ পূর্ণিমা', 'May Day & Buddha Purnima' ),
		'start'     => $t( '০১ মে, ২০২৭', '01 May, 2027' ),
		'end'       => $t( '০১ মে, ২০২৭', '01 May, 2027' ),
		'days'      => $t( '০১', '01' ),
		'highlight' => false,
	),
	array(
		'name'      => $t( 'পবিত্র ঈদুল আযহা ও গ্রীষ্মকালীন অবকাশ (সম্ভাব্য)', 'Eid-ul-Azha & Summer Vacation (Tentative)' ),
		'start'     => $t( '১৫ মে, ২০২৭', '15 May, 2027' ),
		'end'       => $t( '২৭ মে, ২০২৭', '27 May, 2027' ),
		'days'      => $t( '১৩', '13' ),
		'highlight' => true,
	),
	array(
		'name'      => $t( 'পবিত্র আশুরা (মহররম) (সম্ভাব্য)', 'Holy Ashura (Muharram) (Tentative)' ),
		'start'     => $t( '১৬ জুন, ২০২৭', '16 June, 2027' ),
		'end'       => $t( '১৬ জুন, ২০২৭', '16 June, 2027' ),
		'days'      => $t( '০১', '01' ),
		'highlight' => false,
	),
	array(
		'name'      => $t( 'পবিত্র ঈদে মিলাদুন্নবী (সা.) (সম্ভাব্য)', 'Eid-e-Milad-un-Nabi (PBUH) (Tentative)' ),
		'start'     => $t( '১৫ আগস্ট, ২০২৭', '15 August, 2027' ),
		'end'       => $t( '১৫ আগস্ট, ২০২৭', '15 August, 2027' ),
		'days'      => $t( '০১', '01' ),
		'highlight' => false,
	),
	array(
		'name'      => $t( 'শুভ জন্মাষ্টমী', 'Shubho Janmashtami' ),
		'start'     => $t( '২৫ আগস্ট, ২০২৭', '25 August, 2027' ),
		'end'       => $t( '২৫ আগস্ট, ২০২৭', '25 August, 2027' ),
		'days'      => $t( '০১', '01' ),
		'highlight' => false,
	),
	array(
		'name'      => $t( 'শারদীয় দুর্গাপূজা ও লক্ষ্মীপূজা', 'Sharadiya Durga Puja & Laxmi Puja' ),
		'start'     => $t( '০৭ অক্টোবর, ২০২৭', '07 October, 2027' ),
		'end'       => $t( '১১ অক্টোবর, ২০২৭', '11 October, 2027' ),
		'days'      => $t( '০৫', '05' ),
		'highlight' => false,
	),
	array(
		'name'      => $t( 'মহান বিজয় দিবস', 'Great Victory Day' ),
		'start'     => $t( '১৬ ডিসেম্বর, ২০২৭', '16 December, 2027' ),
		'end'       => $t( '১৬ ডিসেম্বর, ২০২৭', '16 December, 2027' ),
		'days'      => $t( '০১', '01' ),
		'highlight' => false,
	),
	array(
		'name'      => $t( 'শীতকালীন অবকাশ ও যিশু খ্রিস্টের জন্মদিন (বড়দিন)', 'Winter Vacation & Christmas Day' ),
		'start'     => $t( '১৯ ডিসেম্বর, ২০২৭', '19 December, 2027' ),
		'end'       => $t( '৩০ ডিসেম্বর, ২০২৭', '30 December, 2027' ),
		'days'      => $t( '১২', '12' ),
		'highlight' => true,
	),
);
?>

	<!-- মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">
				<h2 class="dnt-section-heading">
					<svg class="dnt-icon dnt-icon-lg dnt-text-primary" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/></svg>
					<?php echo esc_html( $t( 'শিক্ষাবর্ষের বিস্তারিত ছুটির তালিকা (২০২৭)', 'Academic Calendar Vacation List (2027)' ) ); ?>
				</h2>

				<p class="dnt-intro-text">
					<?php
					echo esc_html(
						sprintf(
							$t(
								'শিক্ষা মন্ত্রণালয়ের প্রজ্ঞাপন অনুযায়ী %s-এর ২০২৭ শিক্ষাবর্ষের সরকারি ও অন্যান্য ছুটির তালিকা নিচে বিস্তারিতভাবে দেওয়া হলো। ক্লাস ও পরীক্ষার সময়সূচির সাথে সামঞ্জস্য রেখে এই তালিকা সমন্বয় করা হয়েছে।',
								'According to the Ministry of Education circular, the official and academic holiday schedule of %s for the 2027 session is detailed below.'
							),
							$school_name
						)
					);
					?>
				</p>

				<!-- ছুটির ক্যাটাগরি কার্ড -->
				<div class="dnt-gb-grid">
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg class="dnt-icon dnt-icon-xl" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
						</div>
						<div class="dnt-gb-name"><?php echo esc_html( $t( 'ধর্মীয় ছুটি', 'Religious Holidays' ) ); ?></div>
						<div class="dnt-gb-desc"><?php echo esc_html( $t( 'ঈদুল ফিতর, ঈদুল আযহা, দুর্গাপূজা, বুদ্ধ পূর্ণিমা ও বড়দিন ইত্যাদি।', 'Eid-ul-Fitr, Eid-ul-Azha, Durga Puja, Buddha Purnima & Christmas.' ) ); ?></div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg class="dnt-icon dnt-icon-xl" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" x2="4" y1="22" y2="15"/></svg>
						</div>
						<div class="dnt-gb-name"><?php echo esc_html( $t( 'জাতীয় ও ঐতিহাসিক দিবস', 'National & Historic Days' ) ); ?></div>
						<div class="dnt-gb-desc"><?php echo esc_html( $t( 'শহীদ দিবস, স্বাধীনতা দিবস, বাংলা নববর্ষ ও মহান বিজয় দিবস।', 'Shaheed Day, Independence Day, Bengali New Year & Victory Day.' ) ); ?></div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg class="dnt-icon dnt-icon-xl" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
						</div>
						<div class="dnt-gb-name"><?php echo esc_html( $t( 'ঋতুভিত্তিক অবকাশ', 'Seasonal Vacations' ) ); ?></div>
						<div class="dnt-gb-desc"><?php echo esc_html( $t( 'গ্রীষ্মকালীন অবকাশ ও বার্ষিক শীতকালীন অবকাশ।', 'Summer vacation and annual winter break.' ) ); ?></div>
					</div>
				</div>

				<h3 class="dnt-gb-category-title"><?php echo esc_html( $t( '২০২৭ শিক্ষাবর্ষের ছুটির বিবরণী', '2027 Academic Holiday Schedule' ) ); ?></h3>
				<div class="dnt-routine-table-wrapper">
					<table class="dnt-routine-table">
						<thead>
							<tr>
								<th><?php echo esc_html( $t( 'ছুটির নাম', 'Holiday / Occasion' ) ); ?></th>
								<th><?php echo esc_html( $t( 'শুরুর তারিখ', 'Start Date' ) ); ?></th>
								<th><?php echo esc_html( $t( 'শেষের তারিখ', 'End Date' ) ); ?></th>
								<th><?php echo esc_html( $t( 'দিন', 'Days' ) ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $vacations_2027 as $item ) : ?>
								<tr class="<?php echo ! empty( $item['highlight'] ) ? 'dnt-row-highlight' : ''; ?>">
									<td><?php echo esc_html( $item['name'] ); ?></td>
									<td><?php echo esc_html( $item['start'] ); ?></td>
									<td><?php echo esc_html( $item['end'] ); ?></td>
									<td><?php echo esc_html( $item['days'] ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>

				<!-- সতর্কতা ও নির্দেশিকা -->
				<div class="dnt-notice-alert dnt-vacation-alert">
					<svg class="dnt-icon dnt-icon-md dnt-vacation-alert-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
					<div>
						<strong><?php echo esc_html( $t( 'জরুরি নির্দেশিকা:', 'Important Instructions:' ) ); ?></strong>
						<ul class="dnt-vacation-alert-list">
							<li><?php echo esc_html( $t( 'চাঁদ দেখার উপর ভিত্তি করে সকল ধর্মীয় ছুটির তারিখ পরিবর্তন হতে পারে।', 'Dates of all religious holidays are subject to moon sighting.' ) ); ?></li>
							<li><?php echo esc_html( $t( 'সরকারি নির্দেশে বিশেষ কোনো ছুটির ঘোষণা হলে তা দ্রুত ওয়েবসাইটের নোটিশ বোর্ডে জানিয়ে দেওয়া হবে।', 'Any special holiday declared by the government will be announced promptly on the notice board.' ) ); ?></li>
							<li><?php echo esc_html( $t( 'পরীক্ষা চলাকালীন কোনো প্রকার ছুটির পরিবর্তন কার্যকর হবে না।', 'No holiday changes will take effect during ongoing examinations.' ) ); ?></li>
						</ul>
					</div>
				</div>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>