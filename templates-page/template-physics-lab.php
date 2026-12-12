<?php
/**
 * Template Name: Physics Lab.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$physics_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$physics_inline_css = sprintf(
	'.dnt-physics-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}',
	$physics_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $physics_inline_css );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-physics-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'ফিজিক্স ল্যাব', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'ফিজিক্স ল্যাব', 'devnahian-school-website' ); ?></span>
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
					<?php esc_html_e( 'শিক্ষার্থীদের তাত্ত্বিক জ্ঞানের পাশাপাশি ব্যবহারিক শিক্ষায় দক্ষ করে তুলতে আমাদের প্রতিষ্ঠানে রয়েছে একটি আধুনিক ও সুসজ্জিত পদার্থবিজ্ঞান ল্যাবরেটরি। এখানে মাধ্যমিক ও উচ্চ মাধ্যমিক স্তরের পাঠ্যসূচি অনুযায়ী সকল প্রকার বৈজ্ঞানিক পরীক্ষা-নিরীক্ষা সম্পন্ন করার পর্যাপ্ত সুযোগ রয়েছে। ল্যাবটি সম্পূর্ণ নিরাপদ ও খোলামেলা পরিবেশে তৈরি করা হয়েছে যাতে শিক্ষার্থীরা স্বাচ্ছন্দ্যে তাদের গ্রুপ প্রজেক্ট ও এক্সপেরিমেন্টগুলো সম্পন্ন করতে পারে।', 'devnahian-school-website' ); ?>
				</p>

				<h2 class="dnt-section-heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M274.9 34.3c-28.1-28.1-73.7-28.1-101.8 0L34.3 173.1c-28.1 28.1-28.1 73.7 0 101.8l138.8 138.8c28.1 28.1 73.7 28.1 101.8 0l138.8-138.8c28.1-28.1 28.1-73.7 0-101.8L274.9 34.3zM200 224a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zM96 200a24 24 0 1 1 0 48 24 24 0 1 1 0-48zM224 376a24 24 0 1 1 0-48 24 24 0 1 1 0 48zM352 224a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zM524.3 320c-15.6 0-31.2-6-43.1-17.9l-49.4-49.4 67.9-67.9 49.4 49.4c23.8 23.8 62.4 23.8 86.2 0s23.8-62.4 0-86.2L496.5 9.2C490.5 3.2 482.4 0 473.9 0s-16.6 3.2-22.6 9.2L329.8 130.6c-11.9 11.9-17.9 27.5-17.9 43.1V338.3c0 15.6 6 31.2 17.9 43.1l111.9 111.9c11.9 11.9 27.5 17.9 43.1 17.9H640V338.3c0-15.6-6-31.2-17.9-43.1L567.4 338c-11.9 11.9-27.5 17.9-43.1 17.9z"/></svg> <?php esc_html_e( 'প্রধান যন্ত্রপাতি ও উপকরণ', 'devnahian-school-website' ); ?></h2>
				<div class="dnt-instrument-grid">
					<div class="dnt-instrument-card">
						<div class="dnt-ins-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zm50.7-186.9L162.4 380.6c-19.4 7.5-38.5-11.6-31-31l55.5-144.3c3.3-8.5 9.9-15.1 18.4-18.4l144.3-55.5c19.4-7.5 38.5 11.6 31 31L325.1 306.7c-3.2 8.5-9.9 15.1-18.4 18.4zM288 256a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/></svg></div>
						<div class="dnt-ins-info">
							<h4><?php esc_html_e( 'স্লাইড ক্যালিপার্স ও স্ক্রু-গজ', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'যেকোনো বস্তুর দৈর্ঘ্য, ব্যাস ও ক্ষেত্রফল সূক্ষ্মভাবে পরিমাপের জন্য ব্যবহৃত হয়।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
					<div class="dnt-instrument-card">
						<div class="dnt-ins-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M297.2 4.8C293.4-1.2 285.9-1.8 281.3 3L11.3 227C5 232.3 3 241.4 7 248.8S18 256 25.6 256h150v196c0 6.6 5.4 12 12 12s12-5.4 12-12V236.4c0-6.6-5.4-12-12-12H44.6L290.7 20.3c5.4-4.5 8.7-10.6 6.5-15.5z"/></svg></div>
						<div class="dnt-ins-info">
							<h4><?php esc_html_e( 'অ্যামিটার ও ভোল্টমিটার', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'চলতড়িৎ অধ্যায়ের বিভিন্ন বৈদ্যুতিক বর্তনী ও রোধের পরিমাপের জন্য আধুনিক মিটারসমূহ।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
					<div class="dnt-instrument-card">
						<div class="dnt-ins-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M32 32C14.3 32 0 46.3 0 64v384c0 17.7 14.3 32 32 32h384c17.7 0 32-14.3 32-32V64c0-17.7-14.3-32-32-32H32zm192 64v128H64V96h160zm160 0v128H288V96h96zm-224 192v160H64V288h160zm64 0h160v160H288V288z"/></svg></div>
						<div class="dnt-ins-info">
							<h4><?php esc_html_e( 'প্রিজম ও অবতল-উত্তল লেন্স', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'আলোর প্রতিফলন, প্রতিসরণ ও আলোর বিভিন্ন সূত্র প্রমাণ করার জন্য আলোকীয় সেট।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
					<div class="dnt-instrument-card">
						<div class="dnt-ins-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M344 0H168c-13.3 0-24 10.7-24 24s10.7 24 24 24h16V100.8l-87.5 42.2C71.3 155.1 56 182.2 56 211.8V448c0 35.3 28.7 64 64 64H392c35.3 0 64-28.7 64-64V211.8c0-29.7-15.3-56.7-40.5-68.8L328 100.8V48h16c13.3 0 24-10.7 24-24s-10.7-24-24-24zM160 224a32 32 0 1 1 64 0 32 32 0 1 1 -64 0zm160 32a32 32 0 1 1 0-64 32 32 0 1 1 0 64zm-96 64a32 32 0 1 1 64 0 32 32 0 1 1 -64 0zm96 64a32 32 0 1 1 0-64 32 32 0 1 1 0 64zM160 384a32 32 0 1 1 64 0 32 32 0 1 1 -64 0z"/></svg></div>
						<div class="dnt-ins-info">
							<h4><?php esc_html_e( 'স্প্রিং নিক্তি ও ভর সেট', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'বল ও গতিবিদ্যার বিভিন্ন ব্যবহারিক পরীক্ষা এবং অভিকর্ষজ ত্বরণের মান নির্ণয়ের একক।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
				</div>

				<h2 class="dnt-section-heading"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 32c14.2 0 27.3 7.5 34.5 19.8l216 368c7.3 12.4 7.3 27.7 .2 40.1S486.3 480 472 480H40c-14.3 0-27.6-7.7-34.7-20.1s-7-27.8 .2-40.1l216-368C228.7 39.5 241.8 32 256 32zm0 128c-13.3 0-24 10.7-24 24V296c0 13.3 10.7 24 24 24s24-10.7 24-24V184c0-13.3-10.7-24-24-24zm32 224a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/></svg> <?php esc_html_e( 'ল্যাবরেটরির নিয়মাবলী ও নিরাপত্তা', 'devnahian-school-website' ); ?></h2>
				<ul class="dnt-rules-list">
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'ল্যাবে প্রবেশের পূর্বে অবশ্যই নির্দিষ্ট ল্যাব কোট (Lab Coat) পরিধান করতে হবে।', 'devnahian-school-website' ); ?></li>
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'ল্যাব শিক্ষকের অনুমতি ব্যতীত কোনো যন্ত্রপাতি বা বৈদ্যুতিক সংযোগ স্পর্শ করা সম্পূর্ণ নিষেধ।', 'devnahian-school-website' ); ?></li>
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'ব্যবহারিক ক্লাস চলাকালীন ল্যাবের ভেতরে উচ্চস্বরে কথা বলা বা ঘোরাঘুরি করা যাবে না।', 'devnahian-school-website' ); ?></li>
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'যেকোনো পরীক্ষা সম্পন্ন করার পর টেবিল এবং ব্যবহৃত যন্ত্রপাতি পরিষ্কার করে পূর্বের স্থানে গুছিয়ে রাখতে হবে।', 'devnahian-school-website' ); ?></li>
					<li><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor" width="1em" height="1em" aria-hidden="true"><path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg> <?php esc_html_e( 'কোনো যন্ত্রপাতিতে ত্রুটি দেখা দিলে সাথে সাথে দায়িত্বরত ল্যাব অ্যাসিস্ট্যান্ট বা শিক্ষককে অবহিত করতে হবে।', 'devnahian-school-website' ); ?></li>
				</ul>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>