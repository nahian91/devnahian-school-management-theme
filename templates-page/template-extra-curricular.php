<?php
/**
 * Template Name: Extra Curricullam.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$extra_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$extra_inline_css = sprintf(
	'.dnt-extra-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:#d1d5db;}
	.dnt-gb-card{cursor:pointer;transition:transform 0.2s ease,box-shadow 0.2s ease;}
	.dnt-gb-card.is-selected{transform:translateY(-2px);box-shadow:0 6px 18px rgba(0,0,0,0.08);}
	.dnt-routine-table tbody tr{cursor:pointer;transition:background-color 0.2s ease;}
	.dnt-routine-table tbody tr.is-selected{background-color:#eff6ff;}
	.dnt-routine-table tbody tr.dnt-row-highlight.is-selected{background-color:#dbeafe;}',
	$extra_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $extra_inline_css );

$extra_inline_js = "document.addEventListener('DOMContentLoaded',function(){var cards=document.querySelectorAll('.dnt-gb-card');cards.forEach(function(card){card.addEventListener('click',function(){cards.forEach(function(item){item.classList.remove('is-selected');});card.classList.add('is-selected');});});var rows=document.querySelectorAll('.dnt-routine-table tbody tr');rows.forEach(function(row){row.addEventListener('click',function(){rows.forEach(function(item){item.classList.remove('is-selected');});row.classList.add('is-selected');});});});";
wp_add_inline_script( 'devnahian-main', $extra_inline_js );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-extra-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'কো-কারিকুলার এক্টিভিটিস', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'কো-কারিকুলার এক্টিভিটিস', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">
				<h2 class="dnt-section-heading">
					<svg class="dnt-icon dnt-icon-lg dnt-text-primary" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
					<?php esc_html_e( 'সামগ্রিক বিকাশে সহ-শিক্ষা কার্যক্রম', 'devnahian-school-website' ); ?>
				</h2>
				<p class="dnt-intro-text">
					<?php esc_html_e( 'Green Gems International School & College-এ আমরা বিশ্বাস করি, প্রকৃত শিক্ষা শুধু শ্রেণিকক্ষের চার দেয়ালের মাঝে সীমাবদ্ধ নয়। শিক্ষার্থীদের আত্মবিশ্বাস, নেতৃত্ব এবং সৃজনশীলতা বৃদ্ধির লক্ষ্যে আমরা বিভিন্ন ধরণের সহ-শিক্ষা কার্যক্রম পরিচালনা করি। নিচে আমাদের ক্লাবসমূহের বিস্তারিত কার্যক্রম তুলে ধরা হলো।', 'devnahian-school-website' ); ?>
				</p>

				<!-- ক্লাবসমূহের কার্ড -->
				<h3 class="dnt-gb-category-title"><?php esc_html_e( 'সক্রিয় ক্লাবসমূহ', 'devnahian-school-website' ); ?></h3>
				<div class="dnt-gb-grid">
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg class="dnt-icon dnt-icon-xl" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 2v6l-7 11a1.98 1.98 0 0 0 1.7 3h16.6A1.98 1.98 0 0 0 22 19L15 8V2"/><path d="M8.5 2h7"/><path d="M3 16h18"/></svg>
						</div>
						<div class="dnt-gb-name"><?php esc_html_e( 'সায়েন্স ক্লাব', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'বিজ্ঞান মেলা, প্রজেক্ট প্রদর্শনী ও উদ্ভাবনী গবেষণায় হাতে-কলমে শিক্ষা।', 'devnahian-school-website' ); ?></div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg class="dnt-icon dnt-icon-xl" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.586 7.586"/><circle cx="11" cy="11" r="2"/></svg>
						</div>
						<div class="dnt-gb-name"><?php esc_html_e( 'ডিবেটিং ক্লাব', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'যুক্তিবিদ্যা, পাবলিক স্পিকিং ও সমালোচনামূলক চিন্তাশক্তি বিকাশে প্রশিক্ষণ।', 'devnahian-school-website' ); ?></div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg class="dnt-icon dnt-icon-xl" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
						</div>
						<div class="dnt-gb-name"><?php esc_html_e( 'ফটো ও মিডিয়া ক্লাব', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'ফটোগ্রাফি ওয়ার্কশপ, সিনেমাটিক ভিডিও এডিটিং ও ডিজিটাল মিডিয়া ক্যাম্পেইন।', 'devnahian-school-website' ); ?></div>
					</div>
				</div>

				<!-- বার্ষিক ইভেন্ট টেবিল -->
				<h3 class="dnt-gb-category-title"><?php esc_html_e( 'বার্ষিক ইভেন্ট ক্যালেন্ডার (২০২৬)', 'devnahian-school-website' ); ?></h3>
				<div class="dnt-routine-table-wrapper">
					<table class="dnt-routine-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'ইভেন্টের নাম', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'সময়কাল', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'অংশগ্রহণকারী', 'devnahian-school-website' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<tr><td><?php esc_html_e( 'বার্ষিক ক্রীড়া প্রতিযোগিতা', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( 'জানুয়ারি, ২০২৬', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( 'সকল শিক্ষার্থী', 'devnahian-school-website' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'বিজ্ঞান মেলা ও কুইজ', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( 'মে, ২০২৬', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( '৬ষ্ঠ-দ্বাদশ শ্রেণি', 'devnahian-school-website' ); ?></td></tr>
							<tr class="dnt-row-highlight"><td><?php esc_html_e( 'আন্তঃস্কুল বিতর্ক উৎসব', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( 'আগস্ট, ২০২৬', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( 'নির্বাচিত বিতার্কিক', 'devnahian-school-website' ); ?></td></tr>
							<tr><td><?php esc_html_e( 'সাংস্কৃতিক সন্ধ্যা', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( 'নভেম্বর, ২০২৬', 'devnahian-school-website' ); ?></td><td><?php esc_html_e( 'সকল শিক্ষার্থী', 'devnahian-school-website' ); ?></td></tr>
						</tbody>
					</table>
				</div>

				<!-- সাফল্যের গ্যালারি -->
				<h3 class="dnt-gb-category-title"><?php esc_html_e( 'সাফল্যের সংক্ষিপ্ত ঝলক', 'devnahian-school-website' ); ?></h3>
				<p><?php esc_html_e( 'আমাদের শিক্ষার্থীরা গত কয়েক বছরে বিভিন্ন জাতীয় ও আঞ্চলিক প্রতিযোগিতায় উজ্জ্বল সাফল্য অর্জন করেছে:', 'devnahian-school-website' ); ?></p>
				<div class="dnt-activity-timeline">
					<div class="dnt-timeline-item">
						<div class="dnt-timeline-icon">
							<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
						</div>
						<div class="dnt-timeline-content">
							<h4><?php esc_html_e( 'জাতীয় বিজ্ঞান অলিম্পিয়াড', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'জেলা পর্যায়ে শ্রেষ্ঠ স্কুল হিসেবে রানার্স-আপ হওয়ার গৌরব অর্জন করেছে আমাদের সায়েন্স ক্লাব টিম।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
					<div class="dnt-timeline-item">
						<div class="dnt-timeline-icon">
							<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
						</div>
						<div class="dnt-timeline-content">
							<h4><?php esc_html_e( 'স্কাউট মেডেল', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'আমাদের ৪ জন স্কাউট সদস্য প্রেসিডেন্ট স্কাউট অ্যাওয়ার্ড প্রাপ্তি নিশ্চিত করেছে চলতি বছর।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
				</div>
			</main>

			<?php get_sidebar(); ?>
		</div>
	</section>

<?php get_footer(); ?>