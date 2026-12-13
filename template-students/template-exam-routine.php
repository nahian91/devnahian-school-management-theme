<?php
/**
 * Template Name: Exam Routine.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$exam_routine_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$exam_routine_inline_css = sprintf(
	'.dnt-exam-routine-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:#d1d5db;}
	.dnt-routine-table tbody tr{cursor:pointer;transition:background-color 0.2s ease;}
	.dnt-routine-table tbody tr.is-selected{background-color:#eff6ff;}
	.dnt-routine-table tbody tr.dnt-row-highlight.is-selected{background-color:#dbeafe;}
	.dnt-timeline-item{cursor:pointer;transition:transform 0.2s ease;}
	.dnt-timeline-item.is-active{transform:translateX(4px);}',
	$exam_routine_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $exam_routine_inline_css );

$exam_routine_inline_js = "document.addEventListener('DOMContentLoaded',function(){var rows=document.querySelectorAll('.dnt-routine-table tbody tr');rows.forEach(function(row){row.addEventListener('click',function(){rows.forEach(function(item){item.classList.remove('is-selected');});row.classList.add('is-selected');});});var timelineItems=document.querySelectorAll('.dnt-timeline-item');timelineItems.forEach(function(item){item.addEventListener('click',function(){timelineItems.forEach(function(el){el.classList.remove('is-active');});item.classList.add('is-active');});});});";
wp_add_inline_script( 'devnahian-main', $exam_routine_inline_js );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-exam-routine-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'পরীক্ষার সময়সূচী', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'পরীক্ষার সময়সূচী', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: দৈনন্দিন কার্যাবলী কন্টেন্ট -->
			<main class="dnt-page-content">
				<h2 class="dnt-section-heading"><i class="fa-solid fa-regular fa-clock" aria-hidden="true"></i> <?php esc_html_e( 'দৈনিক ক্লাসের সময়সূচী', 'devnahian-school-website' ); ?></h2>
				<p class="dnt-intro-text">
					<?php esc_html_e( 'গ্রীন জেমস ইন্টারন্যাশনাল স্কুল এন্ড কলেজ-এর একাডেমিক কার্যক্রম যথাযথ ও সুশৃঙ্খলভাবে পরিচালনার জন্য নির্দিষ্ট সময়সূচী অনুসরণ করা হয়। রবিবার থেকে বৃহস্পতিবার পর্যন্ত নিয়মিত ক্লাস এবং প্রয়োজনীয় বিরতিসমূহ নিম্নের ছক অনুযায়ী পরিচালিত হয়ে থাকে।', 'devnahian-school-website' ); ?>
				</p>

				<!-- রুটিন টেবিল -->
				<div class="dnt-routine-table-wrapper">
					<table class="dnt-routine-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'কার্যক্রম / পিরিয়ড', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'শুরুর সময়', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'শেষের সময়', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'স্থিতিকাল', 'devnahian-school-website' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td><?php esc_html_e( 'দৈনিক সমাবেশ (Assembly)', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '১০:০০ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '১০:১৫ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '১৫ মিনিট', 'devnahian-school-website' ); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e( '১ম পিরিয়ড', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '১০:১৫ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '১১:০০ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '৪৫ মিনিট', 'devnahian-school-website' ); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e( '২য় পিরিয়ড', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '১১:০০ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '১১:৪০ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '৪০ মিনিট', 'devnahian-school-website' ); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e( '৩য় পিরিয়ড', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '১১:৪০ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '১২:২০ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '৪০ মিনিট', 'devnahian-school-website' ); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e( '৪র্থ পিরিয়ড', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '১২:২০ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '০১:০০ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '৪০ মিনিট', 'devnahian-school-website' ); ?></td>
							</tr>
							<tr class="dnt-row-highlight">
								<td><?php esc_html_e( 'টিফিন ও যোহরের নামাযের বিরতি', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '০১:০০ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '০১:৪০ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '৪০ মিনিট', 'devnahian-school-website' ); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e( '৫ম পিরিয়ড', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '০১:৪০ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '০২:২০ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '৪০ মিনিট', 'devnahian-school-website' ); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e( '৬ষ্ঠ পিরিয়ড', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '০২:২০ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '০৩:০০ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '৪০ মিনিট', 'devnahian-school-website' ); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e( '৭ম পিরিয়ড', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '০৩:০০ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '০৩:৪০ মি.', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '৪০ মিনিট', 'devnahian-school-website' ); ?></td>
							</tr>
						</tbody>
					</table>
				</div>

				<h2 class="dnt-section-heading"><i class="fa-solid fa-timeline" aria-hidden="true"></i> <?php esc_html_e( 'দৈনিক ধাপসমূহের বিবরণ', 'devnahian-school-website' ); ?></h2>
				<p class="dnt-intro-text">
					<?php esc_html_e( 'প্রতিদিনের সাধারণ শিক্ষাক্রম এবং সহ-পাঠ্যক্রমের ধারাবাহিক ধাপসমূহ নিচে সংক্ষেপে তুলে ধরা হলো:', 'devnahian-school-website' ); ?>
				</p>

				<!-- টাইমলাইন -->
				<div class="dnt-activity-timeline">
					<!-- সমাবেশ -->
					<div class="dnt-timeline-item">
						<div class="dnt-timeline-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></div>
						<div class="dnt-timeline-content">
							<h4><?php esc_html_e( '১. প্রাত্যহিক সমাবেশ ও শপথ গ্রহণ', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'সকাল ১০:০০ মিনিটে সকল শিক্ষার্থী ও শিক্ষকদের উপস্থিতিতে জাতীয় পতাকা উত্তোলন, জাতীয় সঙ্গীত পরিবেশন, কুরআন তিলাওয়াত/ধর্মগ্রন্থ পাঠ এবং শপথ বাক্য পাঠের মাধ্যমে দিন শুরু হয়।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
					<!-- টিফিন ও নামায -->
					<div class="dnt-timeline-item">
						<div class="dnt-timeline-icon"><i class="fa-solid fa-utensils" aria-hidden="true"></i></div>
						<div class="dnt-timeline-content">
							<h4><?php esc_html_e( '২. মধ্যাহ্ন বিরতি ও প্রার্থনা', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'দুপুর ১:০০ টায় ৪র্থ পিরিয়ডের পর মধ্যাহ্নকালীন টিফিন ও যোহরের নামাযের জন্য ৪০ মিনিটের বিরতি দেওয়া হয়। শিক্ষার্থীদের শৃঙ্খলাবদ্ধভাবে বিদ্যালয়ের ক্যাফেটেরিয়া বা নির্দিষ্ট স্থানে টিফিনের ব্যবস্থা করতে হবে।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
					<!-- সহ-শিক্ষা কার্যক্রম -->
					<div class="dnt-timeline-item">
						<div class="dnt-timeline-icon"><i class="fa-solid fa-volleyball" aria-hidden="true"></i></div>
						<div class="dnt-timeline-content">
							<h4><?php esc_html_e( '৩. সহ-শিক্ষা ও সৃজনশীল কার্যক্রম (বৃহস্পতিবারে বিশেষ)', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'প্রতি সপ্তাহের বৃহস্পতিবার শেষ দুই পিরিয়ডে খেলাধুলা, বিতর্ক প্রতিযোগিতা, স্কাউট/গার্ল গাইড কার্যক্রম এবং সাংস্কৃতিক ক্লাসের বিশেষ আয়োজন করা হয়ে থাকে।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
				</div>

				<!-- বিশেষ নির্দেশিকা বক্স -->
				<div class="dnt-highlight-box">
					<h4><i class="fa-solid fa-cloud-sun" aria-hidden="true"></i> <?php esc_html_e( 'রমজান মাসের বিশেষ সময়সূচী', 'devnahian-school-website' ); ?></h4>
					<p>
						<?php esc_html_e( 'পবিত্র রমজান মাসে বা সরকারের বিশেষ নির্দেশনায় ক্লাসের সাধারণ সময় পরিবর্তিত হতে পারে। যেকোনো ধরনের পরিবর্তনের ক্ষেত্রে পূর্বেই নোটিশ বোর্ডের মাধ্যমে নতুন সময়সূচী প্রকাশ করা হবে।', 'devnahian-school-website' ); ?>
					</p>
				</div>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>