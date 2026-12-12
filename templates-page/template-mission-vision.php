<?php
/**
 * Template Name: Mission & Vission.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$mv_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$mv_inline_css = sprintf(
	'.dnt-mv-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}
	.dnt-heading-icon{margin-right:8px;vertical-align:text-bottom;}
	.dnt-mission-box{margin-bottom:40px;}
	.dnt-mv-header{display:flex;align-items:center;gap:15px;margin-bottom:15px;}
	.dnt-mv-header--vision{margin-bottom:25px;}
	.dnt-mv-badge{width:50px;height:50px;border-radius:50%%;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
	.dnt-mv-badge--mission{background-color:var(--dnt-color-primary-light);color:var(--dnt-color-primary);}
	.dnt-mv-badge--vision{background-color:#fde9eb;color:var(--dnt-color-secondary);}
	.dnt-mv-title{color:var(--dnt-color-primary-dark);margin:0;font-size:1.6rem;}
	.dnt-mv-highlight{margin-top:0;background-color:#f8fafc;border-color:#e2e8f0;border-left-color:var(--dnt-color-primary);}
	.dnt-mv-motto{font-size:1.1rem;color:var(--dnt-color-gray-800);font-weight:700;font-style:italic;margin-bottom:15px;}
	.dnt-mv-para{text-align:justify;margin-bottom:10px;}
	.dnt-mv-para--last{margin-bottom:0;}
	.dnt-vision-box{margin-bottom:30px;}
	.dnt-vision-grid{display:grid;gap:15px;}
	.dnt-vision-card{margin-bottom:0;padding:15px 20px;}
	.dnt-vision-icon{margin-top:2px;}
	.dnt-vision-desc{margin:0;font-size:0.95rem;color:var(--dnt-color-gray-600);}',
	$mv_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $mv_inline_css );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-mv-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'লক্ষ্য ও উদ্দেশ্য', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'লক্ষ্য ও উদ্দেশ্য', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- 5. MAIN CONTENT -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">
				<h2 class="dnt-section-heading">
					<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dnt-heading-icon" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m16.24 7.76-2.12 2.12"/><path d="m10.16 13.84-2.12 2.12"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m20 12 2 0"/><path d="M2 12h2"/></svg>
					<?php esc_html_e( 'আমাদের মিশন ও ভিশন', 'devnahian-school-website' ); ?>
				</h2>

				<!-- Mission Section -->
				<div class="dnt-mission-box">
					<div class="dnt-mv-header">
						<div class="dnt-mv-badge dnt-mv-badge--mission">
							<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 7.07 16.97 2.51-7.39 7.39-2.51L3 3z"/><path d="m13 13 6 6"/></svg>
						</div>
						<h3 class="dnt-mv-title"><?php esc_html_e( 'আমাদের মিশন (Mission)', 'devnahian-school-website' ); ?></h3>
					</div>

					<div class="dnt-highlight-box dnt-mv-highlight">
						<p class="dnt-mv-motto">
							<?php esc_html_e( '“Quality Education for Better Future”', 'devnahian-school-website' ); ?>
						</p>
						<p class="dnt-mv-para">
							<?php esc_html_e( 'এই মূলমন্ত্রকে ধারণ করে গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজ এমন একটি আধুনিক, নৈতিক ও আন্তর্জাতিক মানসম্পন্ন শিক্ষা প্রতিষ্ঠান হিসেবে গড়ে উঠতে চায়, যেখানে প্রতিটি শিক্ষার্থী জ্ঞান, নৈতিকতা, সৃজনশীলতা ও নেতৃত্বের গুণাবলিতে সমৃদ্ধ হয়ে দেশ ও সমাজের একজন আদর্শ নাগরিক হিসেবে নিজেকে প্রতিষ্ঠিত করতে পারে।', 'devnahian-school-website' ); ?>
						</p>
						<p class="dnt-mv-para dnt-mv-para--last">
							<?php esc_html_e( 'আমরা বিশ্বাস করি, শিক্ষার প্রকৃত উদ্দেশ্য কেবল ভালো ফলাফল অর্জন নয়; বরং একজন শিক্ষার্থীকে মানবিক মূল্যবোধ, দেশপ্রেম, সামাজিক দায়বদ্ধতা এবং আধুনিক জ্ঞানে সমৃদ্ধ করে ভবিষ্যতের চ্যালেঞ্জ মোকাবিলার উপযুক্ত করে গড়ে তোলা।', 'devnahian-school-website' ); ?>
						</p>
					</div>
				</div>

				<!-- Vision Section -->
				<div class="dnt-vision-box">
					<div class="dnt-mv-header dnt-mv-header--vision">
						<div class="dnt-mv-badge dnt-mv-badge--vision">
							<svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
						</div>
						<h3 class="dnt-mv-title"><?php esc_html_e( 'আমাদের ভিশন (Vision)', 'devnahian-school-website' ); ?></h3>
					</div>

					<div class="dnt-vision-grid">

						<div class="dnt-rule-block dnt-vision-card">
							<div class="dnt-rule-block-header">
								<i class="dashicons dashicons-saved dnt-vision-icon" aria-hidden="true"></i> <?php esc_html_e( 'মানসম্মত শিক্ষা নিশ্চিত করা', 'devnahian-school-website' ); ?>
							</div>
							<p class="dnt-vision-desc"><?php esc_html_e( 'শিক্ষার্থীদের জন্য যুগোপযোগী, বিজ্ঞানভিত্তিক এবং আন্তর্জাতিক মানসম্পন্ন শিক্ষা নিশ্চিত করা, যাতে তারা ভবিষ্যতের প্রতিযোগিতামূলক বিশ্বে সফলভাবে নিজেদের প্রতিষ্ঠিত করতে পারে।', 'devnahian-school-website' ); ?></p>
						</div>

						<div class="dnt-rule-block dnt-vision-card">
							<div class="dnt-rule-block-header">
								<i class="dashicons dashicons-saved dnt-vision-icon" aria-hidden="true"></i> <?php esc_html_e( 'নৈতিক মূল্যবোধ গড়ে তোলা', 'devnahian-school-website' ); ?>
							</div>
							<p class="dnt-vision-desc"><?php esc_html_e( 'সততা, শৃঙ্খলা, দায়িত্ববোধ, সহনশীলতা ও মানবিক মূল্যবোধসম্পন্ন একটি প্রজন্ম গড়ে তোলা।', 'devnahian-school-website' ); ?></p>
						</div>

						<div class="dnt-rule-block dnt-vision-card">
							<div class="dnt-rule-block-header">
								<i class="dashicons dashicons-saved dnt-vision-icon" aria-hidden="true"></i> <?php esc_html_e( 'আধুনিক প্রযুক্তিনির্ভর শিক্ষা প্রদান', 'devnahian-school-website' ); ?>
							</div>
							<p class="dnt-vision-desc"><?php esc_html_e( 'শিক্ষা কার্যক্রমে তথ্যপ্রযুক্তির ব্যবহার বৃদ্ধি করে শিক্ষার্থীদের ডিজিটাল বিশ্বের জন্য প্রস্তুত করা।', 'devnahian-school-website' ); ?></p>
						</div>

						<div class="dnt-rule-block dnt-vision-card">
							<div class="dnt-rule-block-header">
								<i class="dashicons dashicons-saved dnt-vision-icon" aria-hidden="true"></i> <?php esc_html_e( 'সৃজনশীলতা ও উদ্ভাবনকে উৎসাহিত করা', 'devnahian-school-website' ); ?>
							</div>
							<p class="dnt-vision-desc"><?php esc_html_e( 'শিক্ষার্থীদের মধ্যে সৃজনশীল চিন্তাভাবনা, গবেষণামনস্কতা ও উদ্ভাবনী ক্ষমতা বিকাশে সহায়তা করা।', 'devnahian-school-website' ); ?></p>
						</div>

						<div class="dnt-rule-block dnt-vision-card">
							<div class="dnt-rule-block-header">
								<i class="dashicons dashicons-saved dnt-vision-icon" aria-hidden="true"></i> <?php esc_html_e( 'নেতৃত্বের গুণাবলি বিকাশ করা', 'devnahian-school-website' ); ?>
							</div>
							<p class="dnt-vision-desc"><?php esc_html_e( 'শিক্ষার্থীদের আত্মবিশ্বাস, নেতৃত্ব, যোগাযোগ দক্ষতা ও দলগত কাজের মানসিকতা গড়ে তোলা।', 'devnahian-school-website' ); ?></p>
						</div>

						<div class="dnt-rule-block dnt-vision-card">
							<div class="dnt-rule-block-header">
								<i class="dashicons dashicons-saved dnt-vision-icon" aria-hidden="true"></i> <?php esc_html_e( 'সহশিক্ষা কার্যক্রমে অংশগ্রহণ নিশ্চিত করা', 'devnahian-school-website' ); ?>
							</div>
							<p class="dnt-vision-desc"><?php esc_html_e( 'খেলাধুলা, সাংস্কৃতিক কর্মকাণ্ড, বিতর্ক, বিজ্ঞানচর্চা ও অন্যান্য সহশিক্ষা কার্যক্রমের মাধ্যমে শিক্ষার্থীদের সর্বাঙ্গীণ বিকাশ নিশ্চিত করা।', 'devnahian-school-website' ); ?></p>
						</div>

						<div class="dnt-rule-block dnt-vision-card">
							<div class="dnt-rule-block-header">
								<i class="dashicons dashicons-saved dnt-vision-icon" aria-hidden="true"></i> <?php esc_html_e( 'শিক্ষক, অভিভাবক ও বিদ্যালয়ের সমন্বয়', 'devnahian-school-website' ); ?>
							</div>
							<p class="dnt-vision-desc"><?php esc_html_e( 'শিক্ষক, অভিভাবক ও বিদ্যালয় কর্তৃপক্ষের মধ্যে পারস্পরিক সহযোগিতা ও সুসম্পর্ক বজায় রেখে শিক্ষার্থীদের জন্য একটি নিরাপদ ও ইতিবাচক শিক্ষার পরিবেশ তৈরি করা।', 'devnahian-school-website' ); ?></p>
						</div>

						<div class="dnt-rule-block dnt-vision-card">
							<div class="dnt-rule-block-header">
								<i class="dashicons dashicons-saved dnt-vision-icon" aria-hidden="true"></i> <?php esc_html_e( 'সামাজিক ও জাতীয় মূল্যবোধসম্পন্ন নাগরিক', 'devnahian-school-website' ); ?>
							</div>
							<p class="dnt-vision-desc"><?php esc_html_e( 'শিক্ষার্থীদের মধ্যে দেশপ্রেম, সামাজিক দায়বদ্ধতা ও মানবকল্যাণের চেতনা জাগ্রত করা।', 'devnahian-school-website' ); ?></p>
						</div>

						<div class="dnt-rule-block dnt-vision-card">
							<div class="dnt-rule-block-header">
								<i class="dashicons dashicons-saved dnt-vision-icon" aria-hidden="true"></i> <?php esc_html_e( 'প্রতিটি শিক্ষার্থীর সুপ্ত প্রতিভা বিকাশ', 'devnahian-school-website' ); ?>
							</div>
							<p class="dnt-vision-desc"><?php esc_html_e( 'প্রত্যেক শিক্ষার্থীর স্বতন্ত্র মেধা, আগ্রহ ও সম্ভাবনাকে চিহ্নিত করে তার পূর্ণ বিকাশের সুযোগ সৃষ্টি করা।', 'devnahian-school-website' ); ?></p>
						</div>

						<div class="dnt-rule-block dnt-vision-card">
							<div class="dnt-rule-block-header">
								<i class="dashicons dashicons-saved dnt-vision-icon" aria-hidden="true"></i> <?php esc_html_e( 'একটি আলোকিত ভবিষ্যৎ নির্মাণ করা', 'devnahian-school-website' ); ?>
							</div>
							<p class="dnt-vision-desc"><?php esc_html_e( 'নৈতিকতা, উদ্ভাবন, নেতৃত্ব এবং মানসম্মত শিক্ষার সমন্বয়ে একটি দক্ষ, মানবিক ও দায়িত্বশীল প্রজন্ম গড়ে তোলা।', 'devnahian-school-website' ); ?></p>
						</div>

					</div>
				</div>
			</main>

			<?php get_sidebar(); ?>
		</div>
	</section>

<?php get_footer(); ?>