<?php
/**
 * Template Name: Playground.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$playground_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$playground_inline_css = sprintf(
	'.dnt-playground-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}',
	$playground_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $playground_inline_css );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-playground-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'খেলার মাঠ', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'খেলার মাঠ', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: খেলার মাঠ কন্টেন্ট -->
			<main class="dnt-page-content">

				<h2 class="dnt-section-heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336h24V272H216c-13.3 0-24-10.7-24-24s10.7-24 24-24h48c13.3 0 24 10.7 24 24v88h8c13.3 0 24 10.7 24 24s-10.7 24-24 24H216c-13.3 0-24-10.7-24-24s10.7-24 24-24zm40-208a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"/></svg> <?php esc_html_e( 'মাঠ পরিচিতি', 'devnahian-school-website' ); ?></h2>
				<p class="dnt-intro-text">
					<?php esc_html_e( 'শিক্ষার্থীদের শারীরিক ও মানসিক বিকাশের জন্য আমাদের প্রতিষ্ঠানে রয়েছে সবুজে ঘেরা একটি বিশাল খেলার মাঠ। লেখাপড়ার পাশাপাশি খেলাধুলা শিক্ষার্থীদের সুস্থ ও কর্মক্ষম রাখতে সাহায্য করে। প্রতিদিনের টিফিন পিরিয়ড ও ছুটির পরে শিক্ষার্থীরা এখানে বিভিন্ন খেলায় অংশগ্রহণ করে। এছাড়া প্রাত্যহিক সমাবেশ (Assembly), বার্ষিক ক্রীড়া প্রতিযোগিতা, স্কাউটিং এবং অন্যান্য শারীরিক কসরত এই মাঠেই অত্যন্ত মনোরম পরিবেশে অনুষ্ঠিত হয়।', 'devnahian-school-website' ); ?>
				</p>

				<h2 class="dnt-section-heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M312 24V34.5c6.4 1.2 12.6 2.7 18.2 4.2c12.8 3.4 20.4 16.6 17 29.4s-16.6 20.4-29.4 17c-10.9-2.9-21.1-4.9-30.2-5c-7.3-.1-14.7 1.7-19.4 4.4c-2.1 1.3-3.1 2.4-3.5 3c-.3 .5-.7 1.2-.7 2.8c0 .3 0 .5 0 .6c.2 .2 .9 1.2 3.3 2.6c5.8 3.5 14.4 6.2 27.4 10.1l.9 .3c11.1 3.3 25.9 7.8 37.9 15.3c13.7 8.6 26.1 22.9 26.4 44.9c.3 22.5-11.4 38.9-26.7 48.5c-6.7 4.1-13.9 7-21.3 8.8V232c0 13.3-10.7 24-24 24s-24-10.7-24-24V220.6c-9.5-2.3-18.2-5.3-25.6-7.8c-12.1-4.1-18.6-17.3-14.5-29.4s17.3-18.6 29.4-14.5c7.1 2.4 15.2 5.1 23.3 6.9c7.6 1.7 15.4 1.4 19.9-.4c1.9-.8 2.9-1.6 3.3-2.1c.3-.4 .6-.9 .6-2c0-.2 0-.4-.1-.5c-.2-.4-.9-1.4-3.6-2.9c-5.7-3.4-14.1-6-27-9.8l-.9-.3c-11.1-3.3-25.9-7.8-37.9-15.3C238.1 126.7 225.8 112.5 225.4 90.5c-.3-22.5 11.4-38.9 26.7-48.5c6.3-3.9 13.2-6.7 20.1-8.5V24c0-13.3 10.7-24 24-24s24 10.7 24 24zM568.2 336.3c13.1 17.8 9.3 42.8-8.5 55.9L433.1 485.5c-23.4 17.2-51.6 26.5-80.7 26.5H192 32c-17.7 0-32-14.3-32-32V416c0-17.7 14.3-32 32-32H68.8l44.9-36c22.7-18.2 50.9-28 80-28H272h16 64c17.7 0 32 14.3 32 32s-14.3 32-32 32H288 272c-8.8 0-16 7.2-16 16s7.2 16 16 16H392.6l119.7-88.2c17.8-13.1 42.8-9.3 55.9 8.5zM193.6 384l0 0-.9 0c.3 0 .6 0 .9 0z"/></svg> <?php esc_html_e( 'মাঠের প্রধান সুবিধাসমূহ', 'devnahian-school-website' ); ?></h2>
				<div class="dnt-instrument-grid">
					<div class="dnt-instrument-card">
						<div class="dnt-ins-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M495.9 166.6c3.2 8.7 .5 18.4-6.4 24.6l-43.3 39.4c1.1 8.3 1.7 16.8 1.7 25.4s-.6 17.1-1.7 25.4l43.3 39.4c6.9 6.2 9.6 15.9 6.4 24.6c-4.4 11.9-9.7 23.3-15.8 34.3l-4.7 8.1c-6.6 11-14 21.4-22.1 31.2c-5.9 7.2-15.7 9.6-24.5 6.8l-55.7-17.7c-13.4 10.3-28.2 18.9-44 25.4l-12.5 57.1c-2 9.1-9 16.3-18.2 17.8c-13.8 2.3-28 3.5-42.5 3.5s-28.7-1.2-42.5-3.5c-9.2-1.5-16.2-8.7-18.2-17.8l-12.5-57.1c-15.8-6.5-30.6-15.1-44-25.4L83.1 425.9c-8.8 2.8-18.6 .3-24.5-6.8c-8.1-9.8-15.5-20.2-22.1-31.2l-4.7-8.1c-6.1-11-11.4-22.4-15.8-34.3c-3.2-8.7-.5-18.4 6.4-24.6l43.3-39.4C64.6 273.1 64 264.6 64 256s.6-17.1 1.7-25.4L22.4 191.2c-6.9-6.2-9.6-15.9-6.4-24.6c4.4-11.9 9.7-23.3 15.8-34.3l4.7-8.1c6.6-11 14-21.4 22.1-31.2c5.9-7.2 15.7-9.6 24.5-6.8l55.7 17.7c13.4-10.3 28.2-18.9 44-25.4l12.5-57.1c2-9.1 9-16.3 18.2-17.8C227.3 1.2 241.5 0 256 0s28.7 1.2 42.5 3.5c9.2 1.5 16.2 8.7 18.2 17.8l12.5 57.1c15.8 6.5 30.6 15.1 44 25.4l55.7-17.7c8.8-2.8 18.6-.3 24.5 6.8c8.1 9.8 15.5 20.2 22.1 31.2l4.7 8.1c6.1 11 11.4 22.4 15.8 34.3zM256 336a80 80 0 1 0 0-160 80 80 0 1 0 0 160z"/></svg></div>
						<div class="dnt-ins-info">
							<h4><?php esc_html_e( 'ফুটবল ও ক্রিকেট মাঠ', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'পর্যাপ্ত জায়গা নিয়ে তৈরি ফুটবল ও ক্রিকেট খেলার উপযুক্ত মাঠ, যেখানে নিয়মিত টুর্নামেন্ট আয়োজিত হয়।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
					<div class="dnt-instrument-card">
						<div class="dnt-ins-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M439.8 200.5c-7.7-30.9-22.3-54.2-53.4-54.2h-40.1v47.4c0 36.8-31.2 67.8-66.8 67.8H172.7c-29.2 0-53.4 25-53.4 54.3v101.8c0 29 25.2 46 53.4 54.3 33.8 9.9 66.3 11.7 106.8 0 26.9-7.8 53.4-23.5 53.4-54.3v-40.7H226.2v-13.6h160.2c31.1 0 53.4-21.5 53.4-54.2v-40.6H226.2v-13.6h213.6zm-116.6-43.2c-.3-21.6-18.7-39-40.6-39h-36.8V64.8c0-11-8.9-19.9-19.9-19.9h-19.9c-11 0-19.9 8.9-19.9 19.9v53.4h-36.8c-21.9 0-40.3 17.4-40.6 39v43.2h214.5v-43.2zM226.2 0C101.3 0 0 101.3 0 226.2s101.3 226.2 226.2 226.2S452.4 351.1 452.4 226.2 351.1 0 226.2 0zm0 411.7c-102.4 0-185.5-83.1-185.5-185.5S123.8 40.7 226.2 40.7s185.5 83.1 185.5 185.5-83.1 185.5-185.5 185.5z"/></svg></div>
						<div class="dnt-ins-info">
							<h4><?php esc_html_e( 'ভলিবল ও ব্যাডমিন্টন কোর্ট', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'শীতকালে ব্যাডমিন্টন এবং সারা বছর ভলিবল খেলার জন্য নির্দিষ্ট কোর্ট ও নেট রয়েছে।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
					<div class="dnt-instrument-card">
						<div class="dnt-ins-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M400 0H176c-26.5 0-48.1 21.8-48.1 48.4V96H64c-35.3 0-64 28.7-64 64v16c0 35.3 28.7 64 64 64h63.5c15.2 40.4 49.3 72.8 92.5 85.5V384h-48c-26.5 0-48 21.5-48 48v48h288v-48c0-26.5-21.5-48-48-48h-48V325.5c43.2-12.7 77.3-45.1 92.5-85.5H512c35.3 0 64-28.7 64-64v-16c0-35.3-28.7-64-64-64h-63.9V48.4C448.1 21.8 426.5 0 400 0zM64 192v-16h63.9v84.6C103.5 248.5 85 222.7 64 192zm384 68.6V176h64v16c-21 30.7-39.5 56.5-64 68.6z"/></svg></div>
						<div class="dnt-ins-info">
							<h4><?php esc_html_e( 'বার্ষিক ক্রীড়া প্রতিযোগিতা', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'দৌড়, লং জাম্প, হাই জাম্প, গোলক নিক্ষেপ সহ যাবতীয় অ্যাথলেটিক ইভেন্ট আয়োজনের সুযোগ।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
					<div class="dnt-instrument-card">
						<div class="dnt-ins-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M224 256a128 128 0 1 0 0-256 128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H418.3c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304H178.3z"/></svg></div>
						<div class="dnt-ins-info">
							<h4><?php esc_html_e( 'শারীরিক শিক্ষা ও প্রশিক্ষণ', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'বিশেষায়িত ক্রীড়া শিক্ষকের তত্ত্বাবধানে শিক্ষার্থীদের নিয়মিত পিটি (PT) এবং প্যারেড অনুশীলনের ব্যবস্থা।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
				</div>

				<h2 class="dnt-section-heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 32c14.2 0 27.3 7.5 34.5 19.8l216 368c7.3 12.4 7.3 27.7 .2 40.1S486.3 480 472 480H40c-14.3 0-27.6-7.7-34.7-20.1s-7-27.8 .2-40.1l216-368C228.7 39.5 241.8 32 256 32zm0 128c-13.3 0-24 10.7-24 24V296c0 13.3 10.7 24 24 24s24-10.7 24-24V184c0-13.3-10.7-24-24-24zm32 224a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/></svg> <?php esc_html_e( 'খেলার মাঠের নিয়মাবলী', 'devnahian-school-website' ); ?></h2>
				<ul class="dnt-rules-list">
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'খেলার সময় অবশ্যই খেলোয়াড়সুলভ মনোভাব ও শৃঙ্খলা বজায় রাখতে হবে।', 'devnahian-school-website' ); ?></li>
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'মাঠের পরিবেশ পরিষ্কার রাখতে হবে, কোনোভাবেই কাগজের টুকরো, প্লাস্টিক বা আবর্জনা মাঠে ফেলা যাবে না।', 'devnahian-school-website' ); ?></li>
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'বিদ্যালয়ের খেলার সামগ্রী (ফুটবল, ক্রিকেট ব্যাট, ভলিবল ইত্যাদি) ব্যবহারের পর ক্রীড়া শিক্ষকের কাছে জমা দিতে হবে।', 'devnahian-school-website' ); ?></li>
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'ক্লাস চলাকালীন সময়ে বিনা অনুমতিতে মাঠে খেলাধুলা বা ঘোরাঘুরি করা সম্পূর্ণ নিষেধ।', 'devnahian-school-website' ); ?></li>
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'যেকোনো ধরনের ইনজুরি বা দুর্ঘটনা ঘটলে সাথে সাথে দায়িত্বরত শিক্ষককে অবহিত করতে হবে।', 'devnahian-school-website' ); ?></li>
				</ul>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>