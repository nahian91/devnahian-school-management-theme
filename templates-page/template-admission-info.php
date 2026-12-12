<?php
/**
 * Template Name: Admission Info
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

get_header(); ?>

	<!-- পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' ); ?>'); background-size: cover; background-position: center;">
		<div class="dnt-container">
			<h1 class="dnt-page-title">ভর্তি তথ্য</h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> প্রথম পাতা
				</a>
				<span>
					<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" style="opacity:0.7;">
						<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
					</svg>
				</span>
				<span class="dnt-breadcrumb-current">ভর্তি তথ্য</span>
			</div>
		</div>
	</section>

	<!-- মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: ভর্তি সংক্রান্ত মূল কন্টেন্ট -->
			<main class="dnt-page-content">

				<!-- মূল শিরোনাম -->
				<h2 class="dnt-section-heading">
					<svg class="dnt-icon dnt-icon-lg dnt-text-primary" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="M12 18v-6"/><path d="m9 15 3 3 3-3"/></svg>
					ভর্তি বিজ্ঞপ্তি – ২০২৭
				</h2>

				<!-- প্রতিষ্ঠান পরিচিতি -->
				<div class="dnt-intro-box">
					<p class="dnt-intro-text">
						<strong>গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজ (Green Gems International School & College - GGISC)</strong><br>
						বঙ্গবীর রোড, দক্ষিণ সুরমা, সিলেট।<br>
						<strong>ওয়েবসাইট:</strong> <a href="https://www.ggisc.org" target="_blank" rel="noopener">www.ggisc.org</a> | <strong>মোবাইল:</strong> ০১৭৫৫৫৯২২৯৫<br>
						<em>Quality Education for Better Future.</em>
					</p>
				</div>

				<!-- জরুরি নোটিশ / ঘোষণা অ্যালার্ট -->
				<div class="dnt-notice-alert dnt-notice-primary">
					<svg class="dnt-icon dnt-icon-md dnt-notice-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
					<div>
						<strong class="dnt-notice-title">২০২৭ শিক্ষাবর্ষে ভর্তি চলছে!</strong>
						সম্মানিত অভিভাবকবৃন্দ, আসসালামু আলাইকুম ওয়া রাহমাতুল্লাহ।<br>
						আপনার সন্তানের সুন্দর ভবিষ্যৎ, মানসম্মত শিক্ষা, নৈতিক মূল্যবোধ ও সৃজনশীল বিকাশ নিশ্চিত করতে গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজে ২০২৭ শিক্ষাবর্ষে প্লে গ্রুপ থেকে নবম শ্রেণি পর্যন্ত সীমিত আসনে ভর্তি কার্যক্রম শুরু হচ্ছে <strong>১ নভেম্বর ২০২৬</strong> থেকে। আমরা বিশ্বাস করি, প্রতিটি শিশুই পরিবারের কাছে অমূল্য আমানত। তাই শিক্ষার্থীদের নিরাপদ পরিবেশ, যত্নশীল পরিচর্যা, নিয়মিত পাঠদান, শৃঙ্খলা ও ব্যক্তিগত বিকাশে আমরা সর্বোচ্চ গুরুত্ব দিয়ে থাকি।
					</div>
				</div>

				<!-- ১. ভর্তির শ্রেণিসমূহ -->
				<h3 class="dnt-gb-category-title">১. ভর্তির শ্রেণিসমূহ</h3>
				<div class="dnt-gb-grid">
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg class="dnt-icon dnt-icon-xl" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2v6h6"/><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="m12 18-2-8-2 8"/><path d="M10 16h4"/></svg>
						</div>
						<div class="dnt-gb-name">প্লে গ্রুপ</div>
						<div class="dnt-gb-role">নতুন ভর্তি</div>
						<div class="dnt-gb-desc">সীমিত আসনে ভর্তি চলছে।</div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg class="dnt-icon dnt-icon-xl" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M18.7 8l-5.1 5.1-2.6-2.6L7 14"/></svg>
						</div>
						<div class="dnt-gb-name">কেজি</div>
						<div class="dnt-gb-role">নতুন ভর্তি</div>
						<div class="dnt-gb-desc">শ্রেণিভিত্তিক আসনসংখ্যা ও যোগ্যতা সাপেক্ষে।</div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg class="dnt-icon dnt-icon-xl" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
						</div>
						<div class="dnt-gb-name">প্রথম থেকে নবম শ্রেণি</div>
						<div class="dnt-gb-role">নিয়মিত ভর্তি</div>
						<div class="dnt-gb-desc">শ্রেণিভিত্তিক আসনসংখ্যা ও যোগ্যতা সাপেক্ষে।</div>
					</div>
				</div>

				<!-- ২. ভর্তির জন্য প্রয়োজনীয় কাগজপত্র -->
				<h3 class="dnt-gb-category-title dnt-section-spaced">২. ভর্তির জন্য প্রয়োজনীয় কাগজপত্র</h3>
				<p class="dnt-lead-note">ভর্তির আবেদনপত্র জমা দেওয়ার সময় নিম্নলিখিত কাগজপত্র সঙ্গে আনতে হবে:</p>
				<ul class="dnt-doc-list">
					<li>
						<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
						<span>শিক্ষার্থীর জন্মনিবন্ধন সনদের ফটোকপি।</span>
					</li>
					<li>
						<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
						<span>শিক্ষার্থীর সাম্প্রতিক পাসপোর্ট সাইজের ২ কপি রঙিন ছবি।</span>
					</li>
					<li>
						<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
						<span>বাবা ও মায়ের জাতীয় পরিচয়পত্রের ফটোকপি (১ কপি করে)।</span>
					</li>
					<li>
						<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
						<span>পূর্ববর্তী বিদ্যালয়ের সর্বশেষ পরীক্ষার ফলাফল বা রিপোর্ট কার্ড (প্রযোজ্য ক্ষেত্রে)।</span>
					</li>
					<li>
						<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
						<span>পূর্ববর্তী বিদ্যালয়ের ছাড়পত্র বা ট্রান্সফার সার্টিফিকেট / TC (প্রযোজ্য ক্ষেত্রে)।</span>
					</li>
					<li>
						<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
						<span>পূর্ববর্তী শ্রেণির প্রাসঙ্গিক একাডেমিক কাগজপত্র (প্রযোজ্য ক্ষেত্রে)।</span>
					</li>
					<li>
						<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
						<span>অভিভাবকের সচল মোবাইল নম্বর ও বর্তমান ঠিকানা।</span>
					</li>
					<li>
						<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
						<span>পূরণকৃত ভর্তি আবেদনপত্র।</span>
					</li>
				</ul>

				<!-- বিশেষ দ্রষ্টব্য -->
				<div class="dnt-notice-alert dnt-notice-warning">
					<svg class="dnt-icon dnt-icon-md dnt-notice-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
					<div>
						<strong>বিশেষ দ্রষ্টব্য:</strong> প্লে ও কেজি শ্রেণিতে নতুন ভর্তির ক্ষেত্রে পূর্ববর্তী বিদ্যালয়ের ছাড়পত্র বা রিপোর্ট কার্ড প্রযোজ্য নয়। তবে অন্য বিদ্যালয় থেকে আগত শিক্ষার্থীদের ক্ষেত্রে প্রয়োজনীয় কাগজপত্র যাচাই করা হবে।
					</div>
				</div>

				<!-- ৩. ছবি ও কাগজপত্র সম্পর্কে নির্দেশনা -->
				<h3 class="dnt-gb-category-title dnt-section-spaced">৩. ছবি ও কাগজপত্র সম্পর্কে নির্দেশনা</h3>
				<ul class="dnt-doc-list">
					<li>
						<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
						<span>ছবি অবশ্যই সাম্প্রতিক, পরিষ্কার ও রঙিন হতে হবে।</span>
					</li>
					<li>
						<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
						<span>জন্মনিবন্ধন ও অন্যান্য সনদের ফটোকপি সম্পূর্ণ স্পষ্ট হতে হবে।</span>
					</li>
					<li>
						<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
						<span>মূল কাগজপত্র যাচাইয়ের প্রয়োজনে সঙ্গে রাখতে হবে।</span>
					</li>
				</ul>

			</main>

			<?php get_sidebar(); ?>
		</div>
	</section>

	<style id="dnt-admission-info-style">
		.dnt-breadcrumb-current {
			color: #d1d5db;
		}
		.dnt-intro-box {
			margin-bottom: 25px;
		}
		.dnt-intro-text {
			margin-bottom: 10px;
			line-height: 1.7;
		}
		.dnt-notice-alert {
			display: flex;
			align-items: flex-start;
			gap: 12px;
			border-radius: 4px;
		}
		.dnt-notice-primary {
			margin-bottom: 30px;
			padding: 20px;
			background: #f8f9fa;
			border-left: 4px solid #0d6efd;
		}
		.dnt-notice-primary .dnt-notice-icon {
			flex-shrink: 0;
			margin-top: 2px;
			color: #0d6efd;
		}
		.dnt-notice-title {
			display: block;
			margin-bottom: 5px;
			font-size: 1.1em;
		}
		.dnt-notice-warning {
			margin-top: 20px;
			padding: 15px;
			background: #fff3cd;
			border-left: 4px solid #ffc107;
			color: #856404;
		}
		.dnt-notice-warning .dnt-notice-icon {
			flex-shrink: 0;
			margin-top: 2px;
			color: #856404;
		}
		.dnt-section-spaced {
			margin-top: 40px;
		}
		.dnt-lead-note {
			margin-bottom: 15px;
		}
		.dnt-doc-list li {
			display: flex;
			align-items: flex-start;
			gap: 8px;
			margin-bottom: 10px;
		}
		.dnt-doc-list .dnt-icon-sm {
			flex-shrink: 0;
			margin-top: 4px;
		}
	</style>

	<script id="dnt-admission-info-script">
		document.addEventListener('DOMContentLoaded', function () {
			var cards = document.querySelectorAll('.dnt-gb-card');
			cards.forEach(function (card) {
				card.addEventListener('click', function () {
					cards.forEach(function (item) {
						item.classList.remove('is-selected');
					});
					card.classList.add('is-selected');
				});
			});
		});
	</script>

<?php get_footer(); ?>