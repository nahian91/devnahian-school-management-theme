<?php
/**
 * Template Name: Vacation Fixture.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$vacation_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$vacation_inline_css = sprintf(
	'.dnt-vacation-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}
	.dnt-vacation-alert{display:flex;align-items:flex-start;gap:12px;margin-top:25px;}
	.dnt-vacation-alert-icon{flex-shrink:0;margin-top:3px;}
	.dnt-vacation-alert-list{margin-top:10px;padding-left:20px;list-style-type:disc;}',
	$vacation_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $vacation_inline_css );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-vacation-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'ছুটির তালিকা', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'ছুটির তালিকা', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">
				<h2 class="dnt-section-heading">
					<svg class="dnt-icon dnt-icon-lg dnt-text-primary" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01"/><path d="M12 14h.01"/><path d="M16 14h.01"/><path d="M8 18h.01"/><path d="M12 18h.01"/><path d="M16 18h.01"/></svg>
					<?php esc_html_e( 'শিক্ষাবর্ষের বিস্তারিত ছুটির তালিকা (২০২৬)', 'devnahian-school-website' ); ?>
				</h2>

				<p class="dnt-intro-text">
					<?php esc_html_e( 'শিক্ষা মন্ত্রণালয়ের প্রজ্ঞাপন অনুযায়ী Green Gems International School & College-এর ২০২৬ শিক্ষাবর্ষের সরকারি ও অন্যান্য ছুটির তালিকা নিচে বিস্তারিতভাবে দেওয়া হলো। মনে রাখবেন, ক্লাস ও পরীক্ষার সাথে সামঞ্জস্য রেখে এই তালিকা সমন্বয় করা হয়েছে।', 'devnahian-school-website' ); ?>
				</p>

				<!-- ছুটির ক্যাটাগরি কার্ড -->
				<div class="dnt-gb-grid">
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg class="dnt-icon dnt-icon-xl" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
						</div>
						<div class="dnt-gb-name"><?php esc_html_e( 'ধর্মীয় ছুটি', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'ঈদুল ফিতর, ঈদুল আযহা, দুর্গাপূজা, বুদ্ধ পূর্ণিমা ও বড়দিন ইত্যাদি।', 'devnahian-school-website' ); ?></div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg class="dnt-icon dnt-icon-xl" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" x2="4" y1="22" y2="15"/></svg>
						</div>
						<div class="dnt-gb-name"><?php esc_html_e( 'জাতীয় দিবস', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'শহীদ দিবস, স্বাধীনতা দিবস, বিজয় দিবস ও জাতীয় শোক দিবস।', 'devnahian-school-website' ); ?></div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg class="dnt-icon dnt-icon-xl" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
						</div>
						<div class="dnt-gb-name"><?php esc_html_e( 'ঋতুভিত্তিক ছুটি', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'গ্রীষ্মকালীন অবকাশ, শীতকালীন অবকাশ ও বর্ষাকালীন বিরতি।', 'devnahian-school-website' ); ?></div>
					</div>
				</div>

				<h3 class="dnt-gb-category-title"><?php esc_html_e( 'মাসিক ছুটির বিবরণী', 'devnahian-school-website' ); ?></h3>
				<div class="dnt-routine-table-wrapper">
					<table class="dnt-routine-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'ছুটির নাম', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'শুরুর তারিখ', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'শেষের তারিখ', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'দিন', 'devnahian-school-website' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<tr><td><?php esc_html_e( 'শহীদ দিবস', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '২১ ফেব্রুয়ারি', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '২১ ফেব্রুয়ারি', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '০১', 'devnahian-school-website' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'স্বাধীনতা দিবস', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '২৬ মার্চ', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '২৬ মার্চ', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '০১', 'devnahian-school-website' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'ঈদুল ফিতর', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '২০ মার্চ', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '২৫ মার্চ', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '০৬', 'devnahian-school-website' ); ?></td></tr>
							<tr class="dnt-row-highlight"><td><?php esc_html_e( 'গ্রীষ্মকালীন অবকাশ', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '০১ জুন', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '১০ জুন', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '১০', 'devnahian-school-website' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'ঈদুল আযহা', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '২৬ জুন', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '৩০ জুন', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '০৫', 'devnahian-school-website' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'জাতীয় শোক দিবস', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '১৫ আগস্ট', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '১৫ আগস্ট', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '০১', 'devnahian-school-website' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'শারদীয় দুর্গাপূজা', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '২০ অক্টোবর', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '২৩ অক্টোবর', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '০৪', 'devnahian-school-website' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'বিজয় দিবস', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '১৬ ডিসেম্বর', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '১৬ ডিসেম্বর', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '০১', 'devnahian-school-website' ); ?></td></tr>
							<tr class="dnt-row-highlight"><td><?php esc_html_e( 'শীতকালীন অবকাশ', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '২০ ডিসেম্বর', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '৩০ ডিসেম্বর', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '১১', 'devnahian-school-website' ); ?></td></tr>
						</tbody>
					</table>
				</div>

				<!-- সতর্কতা ও নির্দেশিকা -->
				<div class="dnt-notice-alert dnt-vacation-alert">
					<svg class="dnt-icon dnt-icon-md dnt-vacation-alert-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
					<div>
						<strong><?php esc_html_e( 'জরুরি নির্দেশিকা:', 'devnahian-school-website' ); ?></strong>
						<ul class="dnt-vacation-alert-list">
							<li><?php esc_html_e( 'চাঁদ দেখার উপর ভিত্তি করে সকল ধর্মীয় ছুটির তারিখ পরিবর্তন হতে পারে।', 'devnahian-school-website' ); ?></li>
							<li><?php esc_html_e( 'সরকারি নির্দেশে বিশেষ কোনো ছুটির ঘোষণা হলে তা দ্রুত ওয়েবসাইটের নোটিশ বোর্ডে জানিয়ে দেওয়া হবে।', 'devnahian-school-website' ); ?></li>
							<li><?php esc_html_e( 'পরীক্ষা চলাকালীন কোনো প্রকার ছুটির পরিবর্তন কার্যকর হবে না।', 'devnahian-school-website' ); ?></li>
						</ul>
					</div>
				</div>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>