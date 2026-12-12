<?php
/**
 * Template Name: Governing Body.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$gb_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$gb_inline_css = sprintf(
	'.dnt-gb-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:#d1d5db;}
	.dnt-gb-container{width:100%%;}
	.dnt-gb-main{width:100%%;}
	.dnt-icon-heading{margin-right:8px;vertical-align:text-bottom;}
	.dnt-gb-card{cursor:pointer;transition:transform 0.2s ease,box-shadow 0.2s ease;}
	.dnt-gb-card.is-selected{transform:translateY(-2px);box-shadow:0 6px 18px rgba(0,0,0,0.08);}',
	$gb_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $gb_inline_css );

$gb_inline_js = "document.addEventListener('DOMContentLoaded',function(){var cards=document.querySelectorAll('.dnt-gb-card');cards.forEach(function(card){card.addEventListener('click',function(){cards.forEach(function(item){item.classList.remove('is-selected');});card.classList.add('is-selected');});});});";
wp_add_inline_script( 'devnahian-main', $gb_inline_js );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-gb-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'পরিচালনা পর্ষদ', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'পরিচালনা পর্ষদ', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-gb-container">

			<!-- গভর্নিং বডি মেম্বার লিস্ট -->
			<main class="dnt-page-content dnt-gb-main">
				<h2 class="dnt-section-heading">
					<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dnt-icon-heading" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
					<?php esc_html_e( 'পরিচালনা পর্ষদ (গভর্নিং বডি)', 'devnahian-school-website' ); ?>
				</h2>

				<p class="dnt-intro-text">
					<?php esc_html_e( 'Green Gems International School & College-এর শিক্ষা ও প্রশাসনিক কার্যক্রম সুষ্ঠুভাবে পরিচালনার জন্য মাধ্যমিক ও উচ্চ মাধ্যমিক শিক্ষা বোর্ড, সিলেট-এর বিধিমালা অনুযায়ী একটি অত্যন্ত দক্ষ ও নিবেদিতপ্রাণ পরিচালনা পর্ষদ বা গভর্নিং বডি গঠিত হয়েছে। এই পর্ষদ প্রতিষ্ঠানের ভৌত অবকাঠামো উন্নয়ন, শিক্ষার গুণগত মান নিশ্চিতকরণ এবং শিক্ষার্থীদের সার্বিক কল্যাণে নিরলসভাবে কাজ করে যাচ্ছে।', 'devnahian-school-website' ); ?>
				</p>

				<!-- সভাপতি (চেয়ারম্যান) -->
				<div class="dnt-gb-chairman">
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
						</div>
						<div class="dnt-gb-name"><?php esc_html_e( 'জনাব আব্দুর রহমান', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role"><?php esc_html_e( 'সভাপতি', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'বিশিষ্ট শিক্ষানুরাগী ও সমাজসেবক', 'devnahian-school-website' ); ?></div>
					</div>
				</div>

				<!-- সদস্য সচিব ও দাতা সদস্য -->
				<h3 class="dnt-gb-category-title"><?php esc_html_e( 'সদস্য সচিব ও দাতা সদস্য', 'devnahian-school-website' ); ?></h3>
				<div class="dnt-gb-grid">
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
						</div>
						<div class="dnt-gb-name"><?php esc_html_e( 'মোহাম্মদ আব্দুল করিম', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role"><?php esc_html_e( 'সদস্য সচিব', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'অধ্যক্ষ, Green Gems International School & College', 'devnahian-school-website' ); ?></div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
						</div>
						<div class="dnt-gb-name"><?php esc_html_e( 'ডা. শামসুল হক', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role"><?php esc_html_e( 'দাতা সদস্য', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'সাবেক সিভিল সার্জন ও আজীবন ভূমিদাতা', 'devnahian-school-website' ); ?></div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
						</div>
						<div class="dnt-gb-name"><?php esc_html_e( 'জনাব মোখলেসুর রহমান', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role"><?php esc_html_e( 'প্রতিষ্ঠাতা সদস্য', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'বিশিষ্ট ব্যবসায়ী ও সমাজকর্মী', 'devnahian-school-website' ); ?></div>
					</div>
				</div>

				<!-- শিক্ষক প্রতিনিধি -->
				<h3 class="dnt-gb-category-title"><?php esc_html_e( 'শিক্ষক প্রতিনিধি', 'devnahian-school-website' ); ?></h3>
				<div class="dnt-gb-grid">
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
						</div>
						<div class="dnt-gb-name"><?php esc_html_e( 'জনাব মাহফুজুর রহমান', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role"><?php esc_html_e( 'শিক্ষক প্রতিনিধি (স্কুল)', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'সিনিয়র শিক্ষক (ইংরেজি)', 'devnahian-school-website' ); ?></div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
						</div>
						<div class="dnt-gb-name"><?php esc_html_e( 'মিসেস ফাতেমা বেগম', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role"><?php esc_html_e( 'শিক্ষক প্রতিনিধি (কলেজ)', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'প্রভাষক (তথ্য ও যোগাযোগ প্রযুক্তি)', 'devnahian-school-website' ); ?></div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
						</div>
						<div class="dnt-gb-name"><?php esc_html_e( 'জনাব আরিফ হোসেন', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role"><?php esc_html_e( 'শিক্ষক প্রতিনিধি (সংরক্ষিত)', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'সিনিয়র শিক্ষক (পদার্থবিজ্ঞান)', 'devnahian-school-website' ); ?></div>
					</div>
				</div>

				<!-- অভিভাবক সদস্য -->
				<h3 class="dnt-gb-category-title"><?php esc_html_e( 'অভিভাবক সদস্য', 'devnahian-school-website' ); ?></h3>
				<div class="dnt-gb-grid">
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
						</div>
						<div class="dnt-gb-name"><?php esc_html_e( 'জনাব কামরুল হাসান', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role"><?php esc_html_e( 'অভিভাবক সদস্য', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'মাধ্যমিক শাখা', 'devnahian-school-website' ); ?></div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
						</div>
						<div class="dnt-gb-name"><?php esc_html_e( 'জনাব জয়নাল আবেদীন', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role"><?php esc_html_e( 'অভিভাবক সদস্য', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'উচ্চ মাধ্যমিক শাখা', 'devnahian-school-website' ); ?></div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img">
							<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
						</div>
						<div class="dnt-gb-name"><?php esc_html_e( 'মিসেস রুবিনা আক্তার', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role"><?php esc_html_e( 'অভিভাবক সদস্য (মহিলা)', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'সংরক্ষিত মহিলা আসন', 'devnahian-school-website' ); ?></div>
					</div>
				</div>
			</main>

		</div>
	</section>

<?php get_footer(); ?>