<?php
/**
 * Template Name: Chemistry Lab.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$lab_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$lab_inline_css = sprintf(
	'.dnt-lab-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:#d1d5db;}
	.dnt-instrument-card{cursor:pointer;transition:transform 0.2s ease,box-shadow 0.2s ease;}
	.dnt-instrument-card.is-active{transform:translateY(-2px);box-shadow:0 6px 18px rgba(0,0,0,0.08);}
	.dnt-rules-list li{display:flex;align-items:flex-start;gap:8px;margin-bottom:10px;}
	.dnt-rules-list svg{flex-shrink:0;margin-top:4px;}',
	$lab_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $lab_inline_css );

$lab_inline_js = "document.addEventListener('DOMContentLoaded',function(){var cards=document.querySelectorAll('.dnt-instrument-card');cards.forEach(function(card){card.addEventListener('click',function(){cards.forEach(function(item){item.classList.remove('is-active');});card.classList.add('is-active');});});});";
wp_add_inline_script( 'devnahian-main', $lab_inline_js );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-lab-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'কেমিস্ট্রি ল্যাব', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'কেমিস্ট্রি ল্যাব', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: ল্যাবরেটরি কন্টেন্ট -->
			<main class="dnt-page-content">

				<h2 class="dnt-section-heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336h24V272H216c-13.3 0-24-10.7-24-24s10.7-24 24-24h48c13.3 0 24 10.7 24 24v88h8c13.3 0 24 10.7 24 24s-10.7 24-24 24H216c-13.3 0-24-10.7-24-24s10.7-24 24-24zm40-208a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"/></svg> <?php esc_html_e( 'ল্যাব পরিচিতি', 'devnahian-school-website' ); ?></h2>
				<p class="dnt-intro-text">
					<?php esc_html_e( 'শিক্ষার্থীদের রাসায়নিক বিক্রিয়া এবং পদার্থের গঠন সম্পর্কে বাস্তব জ্ঞান প্রদানের জন্য আমাদের রয়েছে একটি অত্যাধুনিক রসায়ন ল্যাবরেটরি। এখানে মাধ্যমিক ও উচ্চ মাধ্যমিক স্তরের পাঠ্যবইয়ের সকল পরীক্ষণ নিরাপদে সম্পন্ন করার জন্য উন্নতমানের যন্ত্রপাতি ও প্রয়োজনীয় বিকারক (Reagents) রয়েছে। ল্যাবে ক্ষতিকর গ্যাস নিষ্কাশনের জন্য ফিউম হুড (Fume Hood) এবং পর্যাপ্ত বায়ু চলাচলের ব্যবস্থা নিশ্চিত করা হয়েছে।', 'devnahian-school-website' ); ?>
				</p>

				<h2 class="dnt-section-heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M272 96a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zm-48 112c-44.2 0-80-35.8-80-80s35.8-80 80-80s80 35.8 80 80s-35.8 80-80 80zm0 48c48.6 0 88-39.4 88-88h32c0 66.3-53.7 120-120 120s-120-53.7-120-120h32c0 48.6 39.4 88 88 88zM64 416H448V256h32v160c0 17.7-14.3 32-32 32H64c-17.7 0-32-14.3-32-32V256h32v160z"/></svg> <?php esc_html_e( 'প্রধান যন্ত্রপাতি ও রাসায়নিক উপকরণ', 'devnahian-school-website' ); ?></h2>
				<div class="dnt-instrument-grid">
					<div class="dnt-instrument-card">
						<div class="dnt-ins-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 0c17.7 0 32 14.3 32 32V64H96V32c0-17.7 14.3-32 32-32H256zM96 96H288V281.3c0 8.5 3.4 16.6 9.4 22.6l45.3 45.3c35.6 35.6 35.6 93.4 0 128.9S249.2 513.7 213.7 478.1L168.4 432.8c-6-6-9.4-14.1-9.4-22.6V96zm128 300.7c26.5 0 48-21.5 48-48s-21.5-48-48-48s-48 21.5-48 48s21.5 48 48 48z"/></svg></div>
						<div class="dnt-ins-info">
							<h4><?php esc_html_e( 'বিকার, ফ্লাস্ক ও টেস্ট টিউব', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'বিভিন্ন রাসায়নিক দ্রবণ তৈরি, মিশ্রণ, সংরক্ষণ ও গরম করার জন্য ব্যবহৃত উন্নতমানের কাঁচের পাত্র।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
					<div class="dnt-instrument-card">
						<div class="dnt-ins-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M159.3 5.4c7.8-7.3 19.9-7.2 27.7 .1c27.6 25.9 53.5 53.8 77.7 84c11-14.4 23.5-30.1 37-42.9c7.9-7.4 20.1-7.4 28 .1c34.6 33 63.9 76.6 84.5 118c20.3 40.8 33.8 82.5 33.8 111.9C448 404.2 348.2 512 224 512C98.4 512 0 404.1 0 276.5c0-38.4 17.8-85.3 45.4-131.7C73.3 97.7 112.7 48.6 159.3 5.4zM225.7 416c25.3 0 47.7-7 68.8-21c42.1-29.4 53.4-88.2 28.1-134.4c-4.5-9-16-9.6-22.5-2l-25.2 29.3c-6.6 7.6-18.5 7.4-24.7-.5c-16.5-21-46-58.5-62.8-79.8c-6.3-8-18.3-8.1-24.7-.1c-33.8 42.5-50.8 69.3-50.8 99.4C112 375.4 162.6 416 225.7 416z"/></svg></div>
						<div class="dnt-ins-info">
							<h4><?php esc_html_e( 'বুনসেন বার্নার ও স্পিরিট ল্যাম্প', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'রাসায়নিক পরীক্ষণে নির্দিষ্ট তাপমাত্রায় তাপ প্রদানের জন্য নিরাপদ গ্যাস বার্নার এবং ল্যাম্প।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
					<div class="dnt-instrument-card">
						<div class="dnt-ins-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M472 136l-88 88-10-10L278.4 118.4l10-10 88-88c22.6-22.6 59.4-22.6 82.1 0l13.5 13.5c22.6 22.6 22.6 59.4 0 82.1zM344 24l-118.4 118.4-10-10L118.4 229.6l10-10 118.4 118.4c22.6 22.6 59.4 22.6 82.1 0l88-88L344 24zM169.5 342.5l-45.3-45.3c-6.2-6.2-16.4-6.2-22.6 0l-33.9 33.9c-21.9 21.9-21.9 57.3 0 79.2l13.5 13.5c21.9 21.9 57.3 21.9 79.2 0l33.9-33.9c6.2-6.2 6.2-16.4 0-22.6l-45.3-45.3zm-68.5 44.5L146.5 432c-6.2 6.2-16.4 6.2-22.6 0l-22.6-22.6c-6.2-6.2-6.2-16.4 0-22.6l45.3-45.3c6.2-6.2 16.4-6.2 22.6 0l22.6 22.6c6.2 6.2 6.2 16.4 0 22.6z"/></svg></div>
						<div class="dnt-ins-info">
							<h4><?php esc_html_e( 'ব্যুরেট ও পিপেট', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'অ্যাসিড-ক্ষারক টাইট্রেশন (Titration) এবং তরলের অত্যন্ত সূক্ষ্ম আয়তন পরিমাপের জন্য ব্যবহৃত।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
					<div class="dnt-instrument-card">
						<div class="dnt-ins-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M16 112c-8.8 0-16 7.2-16 16v48c0 8.8 7.2 16 16 16H496c8.8 0 16-7.2 16-16V128c0-8.8-7.2-16-16-16H16zM256 0c-17.7 0-32 14.3-32 32v64H288V32c0-17.7-14.3-32-32-32zM96 224c-17.7 0-32 14.3-32 32v64c0 17.7 14.3 32 32 32H206.4L188 471.2C184 493.5 201.2 512 224 512H288c22.8 0 40-18.5 36-40.8L305.6 352H416c17.7 0 32-14.3 32-32V256c0-17.7-14.3-32-32-32H96z"/></svg></div>
						<div class="dnt-ins-info">
							<h4><?php esc_html_e( 'ডিজিটাল ব্যালেন্স', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'রাসায়নিক পদার্থের ভর নিখুঁতভাবে পরিমাপ করার জন্য আধুনিক ও সংবেদনশীল বৈদ্যুতিক নিক্তি।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
				</div>

				<h2 class="dnt-section-heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 32c14.2 0 27.3 7.5 34.5 19.8l216 368c7.3 12.4 7.3 27.7 .2 40.1S486.3 480 472 480H40c-14.3 0-27.6-7.7-34.7-20.1s-7-27.8 .2-40.1l216-368C228.7 39.5 241.8 32 256 32zm0 128c-13.3 0-24 10.7-24 24V296c0 13.3 10.7 24 24 24s24-10.7 24-24V184c0-13.3-10.7-24-24-24zm32 224a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/></svg> <?php esc_html_e( 'ল্যাবরেটরির নিয়মাবলী ও সতর্কতা', 'devnahian-school-website' ); ?></h2>
				<ul class="dnt-rules-list">
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'ল্যাবে প্রবেশের পূর্বে অবশ্যই সেফটি গগলস, গ্লাভস এবং ল্যাব এপ্রোন (Lab Apron) পরিধান করতে হবে।', 'devnahian-school-website' ); ?></li>
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'শিক্ষকের নির্দেশনা ছাড়া কোনো রাসায়নিক পদার্থ স্পর্শ করা, স্বাদ নেওয়া বা সরাসরি গন্ধ নেওয়া সম্পূর্ণ নিষেধ।', 'devnahian-school-website' ); ?></li>
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'ক্ষতিকারক, দাহ্য বা এসিড জাতীয় পদার্থ ব্যবহারের সময় সর্বোচ্চ সতর্কতা অবলম্বন করতে হবে।', 'devnahian-school-website' ); ?></li>
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'পরীক্ষা শেষে ব্যবহৃত যন্ত্রপাতি ভালোভাবে ধুয়ে নির্দিষ্ট স্থানে রাখতে হবে এবং হাত পরিষ্কার করতে হবে।', 'devnahian-school-website' ); ?></li>
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'যেকোনো ধরনের দুর্ঘটনা বা রাসায়নিক পদার্থ ছিটকে পড়লে সাথে সাথে শিক্ষক বা ল্যাব অ্যাসিস্ট্যান্টকে জানাতে হবে।', 'devnahian-school-website' ); ?></li>
				</ul>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>