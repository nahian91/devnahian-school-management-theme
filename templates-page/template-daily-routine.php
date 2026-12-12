<?php
/**
 * Template Name: Daily Routine
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

get_header(); ?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-routine-banner" data-bg="<?php echo esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' ); ?>">
		<div class="dnt-container">
			<h1 class="dnt-page-title">দৈনিক কার্যক্রম</h1>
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
				<span class="dnt-breadcrumb-current">দৈনিক কার্যক্রম</span>
			</div>
		</div>
	</section>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: দৈনন্দিন কার্যাবলী কন্টেন্ট -->
			<main class="dnt-page-content">
				<h2 class="dnt-section-heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em"><path d="M464 256A208 208 0 1 1 48 256a208 208 0 1 1 416 0zM0 256a256 256 0 1 0 512 0A256 256 0 1 0 0 256zM232 120V256c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2V120c0-13.3-10.7-24-24-24s-24 10.7-24 24z"/></svg> দৈনিক ক্লাসের সময়সূচী</h2>
				<p class="dnt-intro-text">
					Green Gems International School & College-এর একাডেমিক কার্যক্রম যথাযথ ও সুশৃঙ্খলভাবে পরিচালনার জন্য নির্দিষ্ট সময়সূচী অনুসরণ করা হয়। রবিবার থেকে বৃহস্পতিবার পর্যন্ত নিয়মিত ক্লাস এবং প্রয়োজনীয় বিরতিসমূহ নিম্নের ছক অনুযায়ী পরিচালিত হয়ে থাকে।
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

				<h2 class="dnt-section-heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em"><path d="M48 32c0-17.7 14.3-32 32-32s32 14.3 32 32V64h48c26.5 0 48 21.5 48 48s-21.5 48-48 48H112v48h176c26.5 0 48 21.5 48 48s-21.5 48-48 48H112v48h272c26.5 0 48 21.5 48 48s-21.5 48-48 48H112v64c0 17.7-14.3 32-32 32s-32-14.3-32-32V32z"/></svg> দৈনিক ধাপসমূহের বিবরণ</h2>
				<p class="dnt-intro-text">
					প্রতিদিনের সাধারণ শিক্ষাক্রম এবং সহ-পাঠ্যক্রমের ধারাবাহিক ধাপসমূহ নিচে সংক্ষেপে তুলে ধরা হলো:
				</p>

				<!-- টাইমলাইন -->
				<div class="dnt-activity-timeline">
					<!-- সমাবেশ -->
					<div class="dnt-timeline-item">
						<div class="dnt-timeline-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" fill="currentColor" width="1em" height="1em"><path d="M96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3zM609.3 512H471.4c5.4-9.4 8.6-20.3 8.6-32v-8c0-60.7-27.1-115.2-69.8-151.8c2.4-.1 4.7-.2 7.1-.2h61.4C567.8 320 640 392.2 640 481.3c0 17-13.8 30.7-30.7 30.7zM432 256c-31 0-59-12.6-79.3-32.9C372.4 196.5 384 163.6 384 128c0-26.8-6.6-52.1-18.3-74.3C384.3 40.1 407.2 32 432 32c61.9 0 112 50.1 112 112s-50.1 112-112 112z"/></svg></div>
						<div class="dnt-timeline-content">
							<h4>১. প্রাত্যহিক সমাবেশ ও শপথ গ্রহণ</h4>
							<p>সকাল ১০:০০ মিনিটে সকল শিক্ষার্থী ও শিক্ষকদের উপস্থিতিতে জাতীয় পতাকা উত্তোলন, জাতীয় সঙ্গীত পরিবেশন, কুরআন তিলাওয়াত/ধর্মগ্রন্থ পাঠ এবং শপথ বাক্য পাঠের মাধ্যমে দিন শুরু হয়।</p>
						</div>
					</div>
					<!-- টিফিন ও নামায -->
					<div class="dnt-timeline-item">
						<div class="dnt-timeline-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" fill="currentColor" width="1em" height="1em"><path d="M416 0C400 0 288 32 288 176V288c0 35.3 28.7 64 64 64h32V480c0 17.7 14.3 32 32 32s32-14.3 32-32V352 24 16c0-8.8-7.2-16-16-16zM64 16C64 7.8 57.9 1 49.7 .1S34.2 4.6 32.4 12.5L2.1 148.8C.7 155.1 0 161.5 0 167.9c0 45.9 35.1 83.6 80 87.7V480c0 17.7 14.3 32 32 32s32-14.3 32-32V255.6c44.9-4.1 80-41.8 80-87.7c0-6.4-.7-12.8-2.1-19.1L191.6 12.5c-1.8-8-9.3-13.3-17.4-12.4S160 7.8 160 16V150.2c0 5.4-4.4 9.8-9.8 9.8c-5.1 0-9.3-3.9-9.8-9L127.9 14.6C127.2 6.3 120.3 0 112 0s-15.2 6.3-15.9 14.6L83.7 151c-.5 5.1-4.7 9-9.8 9c-5.4 0-9.8-4.4-9.8-9.8V16z"/></svg></div>
						<div class="dnt-timeline-content">
							<h4>২. মধ্যাহ্ন বিরতি ও প্রার্থনা</h4>
							<p>দুপুর ১:০০ টায় ৪র্থ পিরিয়ডের পর মধ্যাহ্নকালীন টিফিন ও যোহরের নামাযের জন্য ৪০ মিনিটের বিরতি দেওয়া হয়। শিক্ষার্থীদের শৃঙ্খলাবদ্ধভাবে বিদ্যালয়ের ক্যাফেটেরিয়া বা নির্দিষ্ট স্থানে টিফিনের ব্যবস্থা করতে হবে।</p>
						</div>
					</div>
					<!-- সহ-শিক্ষা কার্যক্রম -->
					<div class="dnt-timeline-item">
						<div class="dnt-timeline-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336h24V272H216c-13.3 0-24-10.7-24-24s10.7-24 24-24h48c13.3 0 24 10.7 24 24v88h8c13.3 0 24 10.7 24 24s-10.7 24-24 24H216c-13.3 0-24-10.7-24-24s10.7-24 24-24zm40-208a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"/></svg></div>
						<div class="dnt-timeline-content">
							<h4>৩. সহ-শিক্ষা ও সৃজনশীল কার্যক্রম (বৃহস্পতিবারে বিশেষ)</h4>
							<p>প্রতি সপ্তাহের বৃহস্পতিবার শেষ দুই পিরিয়ডে খেলাধুলা, বিতর্ক প্রতিযোগিতা, স্কাউট/গার্ল গাইড কার্যক্রম এবং সাংস্কৃতিক ক্লাসের বিশেষ আয়োজন করা হয়ে থাকে।</p>
						</div>
					</div>
				</div>

				<!-- বিশেষ নির্দেশিকা বক্স -->
				<div class="dnt-highlight-box">
					<h4><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" fill="currentColor" width="1em" height="1em"><path d="M384 106.7c0-29.5-23.9-53.3-53.3-53.3H320V10.7C320 4.8 315.2 0 309.3 0H288c-5.9 0-10.7 4.8-10.7 10.7V53.3H266.7c-29.5 0-53.3 23.9-53.3 53.3v10.7H170.7C164.8 117.3 160 122.1 160 128v21.3c0 5.9 4.8 10.7 10.7 10.7h42.7v21.3c0 29.5 23.9 53.3 53.3 53.3h10.7v42.7c0 5.9 4.8 10.7 10.7 10.7h21.3c5.9 0 10.7-4.8 10.7-10.7V234.7h10.7c29.5 0 53.3-23.9 53.3-53.3V170.7h42.7c5.9 0 10.7-4.8 10.7-10.7V138.7c0-5.9-4.8-10.7-10.7-10.7H384V106.7zM496 288c-5.9 0-10.7 4.8-10.7 10.7v42.7H442.7c-5.9 0-10.7 4.8-10.7 10.7v21.3c0 5.9 4.8 10.7 10.7 10.7h42.7v42.7c0 5.9 4.8 10.7 10.7 10.7h21.3c5.9 0 10.7-4.8 10.7-10.7v-42.7h42.7c5.9 0 10.7-4.8 10.7-10.7v-21.3c0-5.9-4.8-10.7-10.7-10.7h-42.7V298.7c0-5.9-4.8-10.7-10.7-10.7H496zM157 202.8l20.4-35.3c3-5.2 1.2-11.8-3.9-14.8L136 131c-5.2-3-11.8-1.2-14.8 3.9l-20.4 35.3c-3 5.2-1.2 11.8 3.9 14.8L142.1 206.8c5.2 3 11.8 1.2 14.8-3.9zM203 52l35.3-20.4c5.2-3 7-9.6 3.9-14.8l-21.7-37.5c-3-5.2-9.6-7-14.8-3.9L170.4 -4.2c-5.2 3-7 9.6-3.9 14.8L188.2 48.1C191.2 53.3 197.8 55.1 203 52z"/></svg> রমজান মাসের বিশেষ সময়সূচী</h4>
					<p>
						পবিত্র রমজান মাসে বা সরকারের বিশেষ নির্দেশনায় ক্লাসের সাধারণ সময় পরিবর্তিত হতে পারে। যেকোনো ধরনের পরিবর্তনের ক্ষেত্রে পূর্বেই নোটিশ বোর্ডের মাধ্যমে নতুন সময়সূচী প্রকাশ করা হবে।
					</p>
				</div>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

	<style id="dnt-daily-routine-style">
		.dnt-routine-banner {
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

	<script id="dnt-daily-routine-script">
		document.addEventListener('DOMContentLoaded', function () {
			var banner = document.querySelector('.dnt-routine-banner[data-bg]');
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