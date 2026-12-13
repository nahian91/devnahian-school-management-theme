<?php
/**
 * Template Name: Management Committee.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$mc_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$mc_inline_css = sprintf(
	'.dnt-mc-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}
	.dnt-gb-role--primary{background:#e6f3ef;color:var(--dnt-color-primary-dark);}
	.dnt-gb-role--teacher{background:#fff9c4;color:var(--dnt-color-gray-900);}
	.dnt-gb-role--guardian{background:#e5e7eb;color:var(--dnt-color-gray-800);}',
	$mc_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $mc_inline_css );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-mc-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'ম্যানেজিং কমিটি', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'ম্যানেজিং কমিটি', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- 5. MAIN CONTENT -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- Left Side: Management Committee Content -->
			<main class="dnt-page-content">

				<h2 class="dnt-section-heading"><i class="fa-solid fa-users-rectangle" aria-hidden="true"></i> <?php esc_html_e( 'পরিচালনা পর্ষদ (গভর্নিং বডি)', 'devnahian-school-website' ); ?></h2>

				<p class="dnt-intro-text">
					<?php esc_html_e( 'গ্রীন জেমস ইন্টারন্যাশনাল স্কুল এন্ড কলেজ-এর শিক্ষা ও প্রশাসনিক কার্যক্রম সুষ্ঠুভাবে পরিচালনার জন্য ঢাকা শিক্ষা বোর্ডের বিধিমালা অনুযায়ী একটি অত্যন্ত দক্ষ ও নিবেদিতপ্রাণ পরিচালনা পর্ষদ বা গভর্নিং বডি গঠিত হয়েছে। এই পর্ষদ বিদ্যালয়ের ভৌত অবকাঠামো উন্নয়ন, শিক্ষার গুণগত মান নিশ্চিতকরণ এবং শিক্ষার্থীদের সার্বিক কল্যাণে নিরলসভাবে কাজ করে যাচ্ছে।', 'devnahian-school-website' ); ?>
				</p>

				<!-- Chairman -->
				<div class="dnt-gb-chairman">
					<div class="dnt-gb-card">
						<div class="dnt-gb-img"><i class="fa-solid fa-user-tie" aria-hidden="true"></i></div>
						<div class="dnt-gb-name"><?php esc_html_e( 'জনাব আব্দুর রহমান', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role"><?php esc_html_e( 'সভাপতি', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'বিশিষ্ট শিক্ষানুরাগী ও সমাজসেবক', 'devnahian-school-website' ); ?></div>
					</div>
				</div>

				<h3 class="dnt-gb-category-title"><?php esc_html_e( 'সদস্য সচিব ও দাতা সদস্য', 'devnahian-school-website' ); ?></h3>
				<div class="dnt-gb-grid">
					<!-- Member Secretary -->
					<div class="dnt-gb-card">
						<div class="dnt-gb-img"><i class="fa-solid fa-user" aria-hidden="true"></i></div>
						<div class="dnt-gb-name"><?php esc_html_e( 'মোহাম্মদ আব্দুল করিম', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role dnt-gb-role--primary"><?php esc_html_e( 'সদস্য সচিব', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'অধ্যক্ষ, গ্রীন জেমস ইন্টারন্যাশনাল স্কুল এন্ড কলেজ', 'devnahian-school-website' ); ?></div>
					</div>
					<!-- Donor Member -->
					<div class="dnt-gb-card">
						<div class="dnt-gb-img"><i class="fa-solid fa-user" aria-hidden="true"></i></div>
						<div class="dnt-gb-name"><?php esc_html_e( 'ডা. শামসুল হক', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role dnt-gb-role--primary"><?php esc_html_e( 'দাতা সদস্য', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'সাবেক সিভিল সার্জন ও আজীবন দাতা', 'devnahian-school-website' ); ?></div>
					</div>
					<!-- Founder Member -->
					<div class="dnt-gb-card">
						<div class="dnt-gb-img"><i class="fa-solid fa-user" aria-hidden="true"></i></div>
						<div class="dnt-gb-name"><?php esc_html_e( 'জনাব শফিকুল ইসলাম', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role dnt-gb-role--primary"><?php esc_html_e( 'প্রতিষ্ঠাতা সদস্য', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'বিশিষ্ট ব্যবসায়ী ও সমাজকর্মী', 'devnahian-school-website' ); ?></div>
					</div>
				</div>

				<h3 class="dnt-gb-category-title"><?php esc_html_e( 'শিক্ষক প্রতিনিধি', 'devnahian-school-website' ); ?></h3>
				<div class="dnt-gb-grid">
					<div class="dnt-gb-card">
						<div class="dnt-gb-img"><i class="fa-solid fa-user-graduate" aria-hidden="true"></i></div>
						<div class="dnt-gb-name"><?php esc_html_e( 'জনাব রফিকুল ইসলাম', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role dnt-gb-role--teacher"><?php esc_html_e( 'শিক্ষক প্রতিনিধি (স্কুল)', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'সিনিয়র শিক্ষক (গণিত)', 'devnahian-school-website' ); ?></div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img"><i class="fa-solid fa-user-graduate" aria-hidden="true"></i></div>
						<div class="dnt-gb-name"><?php esc_html_e( 'মিসেস ফাতেমা বেগম', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role dnt-gb-role--teacher"><?php esc_html_e( 'শিক্ষক প্রতিনিধি (কলেজ)', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'প্রভাষক (ইতিহাস)', 'devnahian-school-website' ); ?></div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img"><i class="fa-solid fa-user-graduate" aria-hidden="true"></i></div>
						<div class="dnt-gb-name"><?php esc_html_e( 'জনাব আরিফ হোসেন', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role dnt-gb-role--teacher"><?php esc_html_e( 'শিক্ষক প্রতিনিধি (সংরক্ষিত)', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'সিনিয়র শিক্ষক (বিজ্ঞান)', 'devnahian-school-website' ); ?></div>
					</div>
				</div>

				<h3 class="dnt-gb-category-title"><?php esc_html_e( 'অভিভাবক সদস্য', 'devnahian-school-website' ); ?></h3>
				<div class="dnt-gb-grid">
					<div class="dnt-gb-card">
						<div class="dnt-gb-img"><i class="fa-solid fa-user-group" aria-hidden="true"></i></div>
						<div class="dnt-gb-name"><?php esc_html_e( 'জনাব আব্দুল জলিল', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role dnt-gb-role--guardian"><?php esc_html_e( 'অভিভাবক সদস্য', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'মাধ্যমিক শাখা', 'devnahian-school-website' ); ?></div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img"><i class="fa-solid fa-user-group" aria-hidden="true"></i></div>
						<div class="dnt-gb-name"><?php esc_html_e( 'জনাব কামরুল হাসান', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role dnt-gb-role--guardian"><?php esc_html_e( 'অভিভাবক সদস্য', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'উচ্চ মাধ্যমিক শাখা', 'devnahian-school-website' ); ?></div>
					</div>
					<div class="dnt-gb-card">
						<div class="dnt-gb-img"><i class="fa-solid fa-user-group" aria-hidden="true"></i></div>
						<div class="dnt-gb-name"><?php esc_html_e( 'মিসেস রুবিনা আক্তার', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-role dnt-gb-role--guardian"><?php esc_html_e( 'অভিভাবক সদস্য (মহিলা)', 'devnahian-school-website' ); ?></div>
						<div class="dnt-gb-desc"><?php esc_html_e( 'সংরক্ষিত মহিলা আসন', 'devnahian-school-website' ); ?></div>
					</div>
				</div>

			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>