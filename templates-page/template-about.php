<?php
/**
 * Template Name: About.
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$about_banner_css = sprintf(
	'.dnt-about-banner{background-image:url("%s");background-size:cover;background-position:center;}',
	esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' )
);
wp_add_inline_style( 'devnahian-main-style', $about_banner_css );
?>

	<!-- PAGE BREADCRUMB BANNER -->
	<section class="dnt-page-banner dnt-about-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'প্রতিষ্ঠানের ইতিহাস', 'devnahian-school-website' ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> <?php esc_html_e( 'প্রথম পাতা', 'devnahian-school-website' ); ?>
				</a>
				<span class="dnt-breadcrumb-sep">
					<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" aria-hidden="true">
						<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
					</svg>
				</span>
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'প্রতিষ্ঠানের ইতিহাস', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- MAIN CONTENT -->
	<section class="dnt-page-section dnt-about-section">
		<div class="dnt-container dnt-page-grid">

			<!-- Left Side: History Details -->
			<main class="dnt-history-content">

				<!-- Section 1: Introduction -->
				<h2 class="dnt-section-heading">
					<svg class="dnt-heading-icon" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11h18"/><path d="M4 11v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="m9 11 1-7 4 1-1 6"/><path d="m18 11-2-2m-4 0 2 2"/></svg>
					<?php esc_html_e( 'গোড়াপত্তন ও ঐতিহাসিক প্রেক্ষাপট', 'devnahian-school-website' ); ?>
				</h2>

				<p>
					<?php echo wp_kses_post( __( 'সিলেট বিভাগের সিলেট জেলার দক্ষিণ সুরমা উপজেলার প্রাণকেন্দ্রে অবস্থিত <strong>গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজ</strong> একটি আধুনিক, নৈতিক ও যুগোপযোগী শিক্ষা প্রতিষ্ঠান। ২০১৭ সালে একদল স্বপ্নবান ও সমাজসচেতন উদ্যোক্তার হাত ধরে প্রতিষ্ঠানটির যাত্রা শুরু হয়।', 'devnahian-school-website' ) ); ?>
				</p>

				<!-- Highlighted Quote Box -->
				<div class="dnt-quote-box">
					<?php esc_html_e( '“Quality Education for Better Future”—এই মহান প্রত্যয় ও মূলমন্ত্রকে ধারণ করে প্রতিষ্ঠানটি আগামী দিনের নেতৃত্ব সৃষ্টির পথে দৃঢ় প্রত্যয়ে এগিয়ে চলেছে।', 'devnahian-school-website' ); ?>
				</div>

				<p>
					<?php esc_html_e( 'প্রতিষ্ঠানটির সূচনালগ্নে সমাজের বিভিন্ন ক্ষেত্রে প্রতিষ্ঠিত কিছু চিকিৎসক, উচ্চপদস্থ কর্মকর্তা, শিক্ষাবিদ, চাকরিজীবী ও শিক্ষানুরাগী ব্যক্তিবর্গ একত্রিত হয়ে উপলব্ধি করেন যে, একটি জাতির প্রকৃত উন্নয়নের জন্য প্রয়োজন আধুনিক, বিজ্ঞানমনস্ক ও নৈতিকতাভিত্তিক শিক্ষা। বিশেষ করে দক্ষিণ সুরমা ও এর আশপাশের অঞ্চলের শিশু-কিশোরদের জন্য একটি মানসম্মত শিক্ষাপ্রতিষ্ঠান গড়ে তোলার প্রয়োজনীয়তা তাঁরা গভীরভাবে অনুভব করেন।', 'devnahian-school-website' ); ?>
				</p>

				<!-- Founders Info Grid -->
				<div class="dnt-founders-grid">
					<div class="dnt-founder-card">
						<div class="dnt-founder-icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
						</div>
						<div class="dnt-founder-info">
							<h4><?php esc_html_e( 'সম্মিলিত প্রয়াস', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'চারজন প্রধান উদ্যোক্তা', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
					<div class="dnt-founder-card">
						<div class="dnt-founder-icon">
							<svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
						</div>
						<div class="dnt-founder-info">
							<h4><?php esc_html_e( 'মূল লক্ষ্য', 'devnahian-school-website' ); ?></h4>
							<p><?php esc_html_e( 'আধুনিক ও নৈতিক শিক্ষা', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
				</div>

				<!-- Timeline Section -->
				<div class="dnt-timeline-container">
					<h2>
						<svg class="dnt-heading-icon" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
						<?php esc_html_e( 'সাফল্যের কালপঞ্জি', 'devnahian-school-website' ); ?>
					</h2>

					<div class="dnt-timeline">
						<div class="dnt-timeline-item">
							<div class="dnt-timeline-year"><?php esc_html_e( '২০১৭', 'devnahian-school-website' ); ?></div>
							<h4 class="dnt-timeline-title"><?php esc_html_e( 'প্রতিষ্ঠানের শুভসূচনা', 'devnahian-school-website' ); ?></h4>
							<p class="dnt-timeline-desc"><?php esc_html_e( 'দক্ষিণ সুরমা ও উত্তরাঞ্চলের বিভিন্ন গণ্যমান্য ব্যক্তি, শিক্ষক, ব্যবসায়ী ও সমাজসেবীদের সম্মিলিত প্রচেষ্টায় প্রতিষ্ঠানটি গড়ে ওঠে। লক্ষ্য ছিল এমন একটি শিক্ষা প্রতিষ্ঠান প্রতিষ্ঠা করা, যেখানে শিক্ষার্থীরা শুধু পাঠ্যপুস্তকভিত্তিক জ্ঞান অর্জন করবে না; বরং নৈতিক মূল্যবোধ ও সৃজনশীল চিন্তাশক্তি লাভের সুযোগ পাবে।', 'devnahian-school-website' ); ?></p>
						</div>

						<div class="dnt-timeline-item">
							<div class="dnt-timeline-year"><?php esc_html_e( 'বর্তমান', 'devnahian-school-website' ); ?></div>
							<h4 class="dnt-timeline-title"><?php esc_html_e( 'আস্থা ও সাফল্যের অগ্রযাত্রা', 'devnahian-school-website' ); ?></h4>
							<p class="dnt-timeline-desc"><?php esc_html_e( 'অল্প সময়ের মধ্যেই শিক্ষার গুণগত মান, শৃঙ্খলা এবং সাফল্যের মাধ্যমে অভিভাবক ও শিক্ষার্থীদের আস্থা অর্জন করতে সক্ষম হয়েছে। প্রতিষ্ঠানটি ইতোমধ্যে বেসরকারি শিক্ষা প্রতিষ্ঠানগুলোর মধ্যে উল্লেখযোগ্য সাফল্যের স্বাক্ষর রেখেছে।', 'devnahian-school-website' ); ?></p>
						</div>
					</div>
				</div>

				<p class="dnt-about-closing">
					<?php esc_html_e( 'প্রতিষ্ঠালগ্ন থেকেই বিদ্যালয়টি শিক্ষার্থীদের জন্য একটি নিরাপদ, শৃঙ্খলাবদ্ধ ও আধুনিক শিক্ষার পরিবেশ নিশ্চিত করার লক্ষ্যে কাজ করে যাচ্ছে। পাঠদান পদ্ধতিতে আধুনিক প্রযুক্তির ব্যবহার, সহশিক্ষা কার্যক্রম, নৈতিক শিক্ষা এবং শিক্ষার্থীদের ব্যক্তিত্ব বিকাশের ওপর বিশেষ গুরুত্ব আরোপ করা হয়। ভবিষ্যতেও আন্তর্জাতিক মানের শিক্ষা বিস্তারের মাধ্যমে একটি আলোকিত, দক্ষ ও দায়িত্বশীল প্রজন্ম গড়ে তোলাই আমাদের অঙ্গীকার।', 'devnahian-school-website' ); ?>
				</p>
			</main>

			<!-- Right Sidebar -->
			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>