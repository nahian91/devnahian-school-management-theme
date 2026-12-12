<?php
/**
 * Template Name: Exam Routine
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

get_header(); ?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-exam-routine-banner" data-bg="<?php echo esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' ); ?>">
		<div class="dnt-container">
			<h1 class="dnt-page-title">যোগাযোগ করুন</h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> প্রথম পাতা
				</a>
				<span>
					<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" class="dnt-breadcrumb-sep">
						<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
					</svg>
				</span>
				<span class="dnt-breadcrumb-current">যোগাযোগ</span>
			</div>
		</div>
	</section>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: দৈনন্দিন কার্যাবলী কন্টেন্ট -->
			<main class="dnt-page-content">
				<h2 class="dnt-section-heading"><i class="fa-solid fa-regular fa-clock"></i> দৈনিক ক্লাসের সময়সূচী</h2>
				<p class="dnt-intro-text">
					গ্রীন জেমস ইন্টারন্যাশনাল স্কুল এন্ড কলেজ-এর একাডেমিক কার্যক্রম যথাযথ ও সুশৃঙ্খলভাবে পরিচালনার জন্য নির্দিষ্ট সময়সূচী অনুসরণ করা হয়। রবিবার থেকে বৃহস্পতিবার পর্যন্ত নিয়মিত ক্লাস এবং প্রয়োজনীয় বিরতিসমূহ নিম্নের ছক অনুযায়ী পরিচালিত হয়ে থাকে।
				</p>

				<!-- রুটিন টেবিল -->
				<div class="dnt-routine-table-wrapper">
					<table class="dnt-routine-table">
						<thead>
							<tr>
								<th>কার্যক্রম / পিরিয়ড</th>
								<th>শুরুর সময়</th>
								<th>শেষের সময়</th>
								<th>স্থিতিকাল</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>দৈনিক সমাবেশ (Assembly)</td>
								<td>১০:০০ মি.</td>
								<td>১০:১৫ মি.</td>
								<td>১৫ মিনিট</td>
							</tr>
							<tr>
								<td>১ম পিরিয়ড</td>
								<td>১০:১৫ মি.</td>
								<td>১১:০০ মি.</td>
								<td>৪৫ মিনিট</td>
							</tr>
							<tr>
								<td>২য় পিরিয়ড</td>
								<td>১১:০০ মি.</td>
								<td>১১:৪০ মি.</td>
								<td>৪০ মিনিট</td>
							</tr>
							<tr>
								<td>৩য় পিরিয়ড</td>
								<td>১১:৪০ মি.</td>
								<td>১২:২০ মি.</td>
								<td>৪০ মিনিট</td>
							</tr>
							<tr>
								<td>৪র্থ পিরিয়ড</td>
								<td>১২:২০ মি.</td>
								<td>০১:০০ মি.</td>
								<td>৪০ মিনিট</td>
							</tr>
							<tr class="dnt-row-highlight">
								<td>টিফিন ও যোহরের নামাযের বিরতি</td>
								<td>০১:০০ মি.</td>
								<td>০১:৪০ মি.</td>
								<td>৪০ মিনিট</td>
							</tr>
							<tr>
								<td>৫ম পিরিয়ড</td>
								<td>০১:৪০ মি.</td>
								<td>০২:২০ মি.</td>
								<td>৪০ মিনিট</td>
							</tr>
							<tr>
								<td>৬ষ্ঠ পিরিয়ড</td>
								<td>০২:২০ মি.</td>
								<td>০৩:০০ মি.</td>
								<td>৪০ মিনিট</td>
							</tr>
							<tr>
								<td>৭ম পিরিয়ড</td>
								<td>০৩:০০ মি.</td>
								<td>০৩:৪০ মি.</td>
								<td>৪০ মিনিট</td>
							</tr>
						</tbody>
					</table>
				</div>

				<h2 class="dnt-section-heading"><i class="fa-solid fa-timeline"></i> দৈনিক ধাপসমূহের বিবরণ</h2>
				<p class="dnt-intro-text">
					প্রতিদিনের সাধারণ শিক্ষাক্রম এবং সহ-পাঠ্যক্রমের ধারাবাহিক ধাপসমূহ নিচে সংক্ষেপে তুলে ধরা হলো:
				</p>

				<!-- টাইমলাইন -->
				<div class="dnt-activity-timeline">
					<!-- সমাবেশ -->
					<div class="dnt-timeline-item">
						<div class="dnt-timeline-icon"><i class="fa-solid fa-users"></i></div>
						<div class="dnt-timeline-content">
							<h4>১. প্রাত্যহিক সমাবেশ ও শপথ গ্রহণ</h4>
							<p>সকাল ১০:০০ মিনিটে সকল শিক্ষার্থী ও শিক্ষকদের উপস্থিতিতে জাতীয় পতাকা উত্তোলন, জাতীয় সঙ্গীত পরিবেশন, কুরআন তিলাওয়াত/ধর্মগ্রন্থ পাঠ এবং শপথ বাক্য পাঠের মাধ্যমে দিন শুরু হয়।</p>
						</div>
					</div>
					<!-- টিফিন ও নামায -->
					<div class="dnt-timeline-item">
						<div class="dnt-timeline-icon"><i class="fa-solid fa-utensils"></i></div>
						<div class="dnt-timeline-content">
							<h4>২. মধ্যাহ্ন বিরতি ও প্রার্থনা</h4>
							<p>দুপুর ১:০০ টায় ৪র্থ পিরিয়ডের পর মধ্যাহ্নকালীন টিফিন ও যোহরের নামাযের জন্য ৪০ মিনিটের বিরতি দেওয়া হয়। শিক্ষার্থীদের শৃঙ্খলাবদ্ধভাবে বিদ্যালয়ের ক্যাফেটেরিয়া বা নির্দিষ্ট স্থানে টিফিনের ব্যবস্থা করতে হবে।</p>
						</div>
					</div>
					<!-- সহ-শিক্ষা কার্যক্রম -->
					<div class="dnt-timeline-item">
						<div class="dnt-timeline-icon"><i class="fa-solid fa-volleyball"></i></div>
						<div class="dnt-timeline-content">
							<h4>৩. সহ-শিক্ষা ও সৃজনশীল কার্যক্রম (বৃহস্পতিবারে বিশেষ)</h4>
							<p>প্রতি সপ্তাহের বৃহস্পতিবার শেষ দুই পিরিয়ডে খেলাধুলা, বিতর্ক প্রতিযোগিতা, স্কাউট/গার্ল গাইড কার্যক্রম এবং সাংস্কৃতিক ক্লাসের বিশেষ আয়োজন করা হয়ে থাকে।</p>
						</div>
					</div>
				</div>

				<!-- বিশেষ নির্দেশিকা বক্স -->
				<div class="dnt-highlight-box">
					<h4><i class="fa-solid fa-cloud-sun"></i> রমজান মাসের বিশেষ সময়সূচী</h4>
					<p>
						পবিত্র রমজান মাসে বা সরকারের বিশেষ নির্দেশনায় ক্লাসের সাধারণ সময় পরিবর্তিত হতে পারে। যেকোনো ধরনের পরিবর্তনের ক্ষেত্রে পূর্বেই নোটিশ বোর্ডের মাধ্যমে নতুন সময়সূচী প্রকাশ করা হবে।
					</p>
				</div>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

	<style id="dnt-exam-routine-style">
		.dnt-exam-routine-banner {
			background-size: cover;
			background-position: center;
		}
		.dnt-breadcrumb-sep {
			opacity: 0.7;
		}
		.dnt-breadcrumb-current {
			color: #d1d5db;
		}
		.dnt-routine-table tbody tr {
			cursor: pointer;
			transition: background-color 0.2s ease;
		}
		.dnt-routine-table tbody tr.is-selected {
			background-color: #eff6ff;
		}
		.dnt-routine-table tbody tr.dnt-row-highlight.is-selected {
			background-color: #dbeafe;
		}
		.dnt-timeline-item {
			cursor: pointer;
			transition: transform 0.2s ease;
		}
		.dnt-timeline-item.is-active {
			transform: translateX(4px);
		}
	</style>

	<script id="dnt-exam-routine-script">
		document.addEventListener('DOMContentLoaded', function () {
			var banner = document.querySelector('.dnt-exam-routine-banner[data-bg]');
			if (banner) {
				var bgUrl = banner.getAttribute('data-bg');
				if (bgUrl) {
					banner.style.backgroundImage = 'url("' + bgUrl + '")';
				}
			}

			var rows = document.querySelectorAll('.dnt-routine-table tbody tr');
			rows.forEach(function (row) {
				row.addEventListener('click', function () {
					rows.forEach(function (item) {
						item.classList.remove('is-selected');
					});
					row.classList.add('is-selected');
				});
			});

			var timelineItems = document.querySelectorAll('.dnt-timeline-item');
			timelineItems.forEach(function (item) {
				item.addEventListener('click', function () {
					timelineItems.forEach(function (el) {
						el.classList.remove('is-active');
					});
					item.classList.add('is-active');
				});
			});
		});
	</script>

<?php get_footer(); ?>