<?php
/**
 * Template Name: Exam Rules
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

get_header(); ?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-exam-rules-banner" data-bg="<?php echo esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' ); ?>">
		<div class="dnt-container">
			<h1 class="dnt-page-title">পরীক্ষা পদ্ধতি</h1>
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
				<span class="dnt-breadcrumb-current">পরীক্ষা পদ্ধতি</span>
			</div>
		</div>
	</section>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: পরীক্ষা পদ্ধতি কন্টেন্ট -->
			<main class="dnt-page-content">
				<h2 class="dnt-section-heading"><i class="fa-solid fa-square-poll-vertical"></i> মূল্যায়ন কাঠামো</h2>
				<p class="dnt-intro-text">
					গ্রীন জেমস ইন্টারন্যাশনাল স্কুল এন্ড কলেজ-এ জাতীয় শিক্ষাক্রম ও পাঠ্যপুস্তক বোর্ড (NCTB) এবং শিক্ষা মন্ত্রণালয়ের সর্বশেষ নির্দেশিকা মোতাবেক শিক্ষার্থীদের মেধা মূল্যায়ন করা হয়। আমাদের প্রতিষ্ঠানে বছরে প্রধানত দুটি সামষ্টিক পরীক্ষা এবং নিয়মিত ধারাবাহিক মূল্যায়ন (Class Test / Assignment) ব্যবস্থা চালু রয়েছে।
				</p>

				<!-- পরীক্ষার ধাপসমূহ -->
				<div class="dnt-exam-step-grid">
					<div class="dnt-exam-card">
						<h4>ধারাবাহিক মূল্যায়ন</h4>
						<p>ক্লাস টেস্ট, কুইজ ও অ্যাসাইনমেন্টের মাধ্যমে নিয়মিত মূল্যায়ন।</p>
					</div>
					<div class="dnt-exam-card">
						<h4>অর্ধ-বার্ষিক পরীক্ষা</h4>
						<p>সিলেবাসের প্রথম অংশের উপর ভিত্তি করে বছরের মাঝামাঝি অনুষ্ঠিত পরীক্ষা।</p>
					</div>
					<div class="dnt-exam-card">
						<h4>বার্ষিক পরীক্ষা</h4>
						<p>সম্পূর্ণ সিলেবাসের আলোকে শিক্ষাবর্ষের শেষে চূড়ান্ত ফলাফল নির্ধারণী পরীক্ষা।</p>
					</div>
				</div>

				<h2 class="dnt-section-heading"><i class="fa-solid fa-table-list"></i> সরকারি লেটার গ্রেডিং সিস্টেম</h2>
				<p class="dnt-intro-text">
					মাধ্যমিক ও উচ্চ মাধ্যমিক স্তরের পরীক্ষার ফলাফল প্রকাশের জন্য নিচের সরকারি গ্রেড বিন্যাস অনুসরণ করা হয়:
				</p>

				<!-- গ্রেডিং টেবিল -->
				<div class="dnt-table-wrapper">
					<table class="dnt-table">
						<thead>
							<tr>
								<th>নম্বরের ব্যাপ্তি (Marks Range)</th>
								<th>লেটার গ্রেড (Letter Grade)</th>
								<th>গ্রেড পয়েন্ট (Grade Point)</th>
								<th>মন্তব্য (Remarks)</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>৮০ - ১০০</td>
								<td>A+</td>
								<td>৫.০০</td>
								<td>অসাধারণ (Outstanding)</td>
							</tr>
							<tr>
								<td>৭০ - ৭৯</td>
								<td>A</td>
								<td>৪.০০</td>
								<td>চমৎকার (Excellent)</td>
							</tr>
							<tr>
								<td>৬০ - ৬৯</td>
								<td>A-</td>
								<td>৩.৫০</td>
								<td>খুব ভালো (Very Good)</td>
							</tr>
							<tr>
								<td>৫০ - ৫৯</td>
								<td>B</td>
								<td>৩.০০</td>
								<td>ভালো (Good)</td>
							</tr>
							<tr>
								<td>৪০ - ৪৯</td>
								<td>C</td>
								<td>২.০০</td>
								<td>চলনসই (Satisfactory)</td>
							</tr>
							<tr>
								<td>৩৩ - ৩৯</td>
								<td>D</td>
								<td>১.০০</td>
								<td>উত্তীর্ণ (Pass)</td>
							</tr>
							<tr>
								<td>০০ - ৩২</td>
								<td>F</td>
								<td>০.০০</td>
								<td>অকৃতকার্য (Fail)</td>
							</tr>
						</tbody>
					</table>
				</div>

				<h2 class="dnt-section-heading"><i class="fa-solid fa-clipboard-list"></i> পরীক্ষা সংক্রান্ত সাধারণ নিয়মাবলী</h2>
				<ul class="dnt-rule-list">
					<li><i class="fa-solid fa-circle-chevron-right"></i> পরীক্ষার হলে প্রতিটি শিক্ষার্থীকে অবশ্যই নির্দিষ্ট ইউনিফর্ম ও মূল প্রবেশপত্র (Admit Card) সাথে আনতে হবে।</li>
					<li><i class="fa-solid fa-circle-chevron-right"></i> পরীক্ষা শুরুর অন্তত ১৫ মিনিট পূর্বে পরীক্ষার্থীদের নিজ নিজ আসনে বসতে হবে।</li>
					<li><i class="fa-solid fa-circle-chevron-right"></i> সৃজনশীল, বহুদ্বিনির্বাচনী (MCQ) এবং ব্যবহারিক (Practical) খাতার প্রতিটিতে আলাদাভাবে পাস নম্বর (৩৩%) পেতে হবে।</li>
					<li><i class="fa-solid fa-circle-chevron-right"></i> পরীক্ষার হলে কোনো ধরণের ডিজিটাল বা ইলেকট্রনিক ডিভাইস (স্মার্টওয়াচ, মোবাইল ফোন) বহন করা সম্পূর্ণ নিষিদ্ধ।</li>
					<li><i class="fa-solid fa-circle-chevron-right"></i> কোনো পরীক্ষা অনিবার্য কারণে স্থগিত হলে তা পরবর্তী নোটিশের মাধ্যমে পুনরায় জানানো হবে।</li>
				</ul>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

	<style id="dnt-exam-rules-style">
		.dnt-exam-rules-banner {
			background-size: cover;
			background-position: center;
		}
		.dnt-breadcrumb-sep {
			opacity: 0.7;
		}
		.dnt-breadcrumb-current {
			color: #d1d5db;
		}
		.dnt-exam-card {
			cursor: pointer;
			transition: transform 0.2s ease, box-shadow 0.2s ease;
		}
		.dnt-exam-card.is-active {
			transform: translateY(-2px);
			box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
		}
		.dnt-table tbody tr {
			cursor: pointer;
			transition: background-color 0.2s ease;
		}
		.dnt-table tbody tr.is-selected {
			background-color: #eff6ff;
		}
	</style>

	<script id="dnt-exam-rules-script">
		document.addEventListener('DOMContentLoaded', function () {
			var banner = document.querySelector('.dnt-exam-rules-banner[data-bg]');
			if (banner) {
				var bgUrl = banner.getAttribute('data-bg');
				if (bgUrl) {
					banner.style.backgroundImage = 'url("' + bgUrl + '")';
				}
			}

			var cards = document.querySelectorAll('.dnt-exam-card');
			cards.forEach(function (card) {
				card.addEventListener('click', function () {
					cards.forEach(function (item) {
						item.classList.remove('is-active');
					});
					card.classList.add('is-active');
				});
			});

			var rows = document.querySelectorAll('.dnt-table tbody tr');
			rows.forEach(function (row) {
				row.addEventListener('click', function () {
					rows.forEach(function (item) {
						item.classList.remove('is-selected');
					});
					row.classList.add('is-selected');
				});
			});
		});
	</script>

<?php get_footer(); ?>