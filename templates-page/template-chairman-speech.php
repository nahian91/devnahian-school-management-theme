<?php
/**
 * Template Name: Chairman Speech.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$chairman_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$chairman_inline_css = sprintf(
	'.dnt-chairman-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:#d1d5db;}
	.dnt-heading-icon{margin-right:8px;vertical-align:text-bottom;}
	.dnt-quote-icon-open{opacity:0.3;font-size:1.5rem;vertical-align:top;margin-right:5px;}
	.dnt-quote-icon-close{opacity:0.3;font-size:1.5rem;vertical-align:bottom;margin-left:5px;}
	.dnt-chairman-img{transition:transform 0.25s ease,box-shadow 0.25s ease;}
	.dnt-chairman-img.is-loaded{opacity:1;}
	.dnt-signature-box{margin-top:24px;padding-top:16px;border-top:1px solid #e5e7eb;}',
	$chairman_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $chairman_inline_css );

$chairman_inline_js = "document.addEventListener('DOMContentLoaded',function(){var chairmanImg=document.querySelector('.dnt-chairman-img');if(chairmanImg){chairmanImg.classList.add('is-loaded');}});";
wp_add_inline_script( 'devnahian-main', $chairman_inline_js );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-chairman-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'চেয়ারম্যানের বাণী', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'চেয়ারম্যানের বাণী', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: চেয়ারম্যানের বাণী -->
			<main class="dnt-page-content">

				<h2 class="dnt-section-heading">
					<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dnt-heading-icon" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
					<?php esc_html_e( 'চেয়ারম্যানের বাণী', 'devnahian-school-website' ); ?>
				</h2>

				<div class="dnt-chairman-box dnt-clearfix">
					<!-- Chairman Image -->
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/chairman.jpg' ); ?>" alt="<?php esc_attr_e( 'Chairman Photo', 'devnahian-school-website' ); ?>" class="dnt-chairman-img">

					<p class="dnt-message-text">
						<?php echo wp_kses_post( __( 'প্রিয় শিক্ষার্থী, সম্মানিত অভিভাবক, শিক্ষকবৃন্দ এবং শুভানুধ্যায়ীগণ, <br><br>আসসালামু আলাইকুম ওয়া রাহমাতুল্লাহ। <br><br>অত্যন্ত আনন্দ ও গর্বের সঙ্গে গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজের পক্ষ থেকে আপনাদের সবাইকে জানাই আন্তরিক শুভেচ্ছা ও স্বাগতম।', 'devnahian-school-website' ) ); ?>
					</p>

					<p class="dnt-message-text">
						<?php esc_html_e( 'একবিংশ শতাব্দীর এই দ্রুত পরিবর্তনশীল বিশ্বে শিক্ষা কেবল জ্ঞান অর্জনের মাধ্যম নয়; বরং একটি আলোকিত, মানবিক ও দায়িত্বশীল সমাজ গঠনের অন্যতম প্রধান ভিত্তি। এই উপলব্ধি থেকেই ২০১৭ সালে একদল শিক্ষানুরাগী, চিকিৎসক, উচ্চপদস্থ কর্মকর্তা ও সমাজসেবীর সম্মিলিত উদ্যোগে গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজ প্রতিষ্ঠিত হয়। আমাদের লক্ষ্য ছিল এমন একটি শিক্ষা প্রতিষ্ঠান গড়ে তোলা, যেখানে আধুনিক শিক্ষা, নৈতিক মূল্যবোধ এবং প্রযুক্তিনির্ভর জ্ঞানের সমন্বয়ে ভবিষ্যতের নেতৃত্ব তৈরি হবে।', 'devnahian-school-website' ); ?>
					</p>

					<!-- Highlighted Quote Box -->
					<div class="dnt-message-quote">
						<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="currentColor" class="dnt-quote-icon-open" aria-hidden="true"><path d="M10 11h-4a3 3 0 0 1 3-3v-2a5 5 0 0 0-5 5v7h6v-7zm10 0h-4a3 3 0 0 1 3-3v-2a5 5 0 0 0-5 5v7h6v-7z"/></svg>
						<?php esc_html_e( '“Quality Education for Better Future”—এই মূলমন্ত্রকে ধারণ করে আমরা বিশ্বাস করি যে, প্রতিটি শিশুর ভেতরেই সুপ্ত প্রতিভা ও সম্ভাবনা নিহিত রয়েছে। একজন শিক্ষার্থীর প্রকৃত বিকাশ তখনই সম্ভব, যখন তার বুদ্ধিবৃত্তিক, নৈতিক, সামাজিক ও সৃজনশীল বিকাশ সমানভাবে নিশ্চিত করা যায়। সেই লক্ষ্যকে সামনে রেখে আমাদের প্রতিষ্ঠান শিক্ষার্থীদের জন্য একটি নিরাপদ, আধুনিক ও অনুপ্রেরণামূলক শিক্ষার পরিবেশ গড়ে তুলতে নিরলসভাবে কাজ করে যাচ্ছে।', 'devnahian-school-website' ); ?>
						<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="currentColor" class="dnt-quote-icon-close" aria-hidden="true"><path d="M14 13h4a3 3 0 0 1-3 3v2a5 5 0 0 0 5-5v-7h-6v7zm-10 0h4a3 3 0 0 1-3 3v2a5 5 0 0 0 5-5v-7H4v7z"/></svg>
					</div>

					<p class="dnt-message-text">
						<?php esc_html_e( 'আমাদের কাছে শিক্ষা মানে শুধু পরীক্ষায় ভালো ফলাফল অর্জন নয়; বরং এমন একজন মানুষ গড়ে তোলা, যিনি সততা, শৃঙ্খলা, দেশপ্রেম, মানবিকতা এবং সামাজিক দায়বদ্ধতায় সমৃদ্ধ হবেন। পাঠ্যক্রমের পাশাপাশি খেলাধুলা, সাংস্কৃতিক কর্মকাণ্ড, বিজ্ঞানচর্চা, নেতৃত্ব বিকাশ এবং নৈতিক শিক্ষার ওপর আমরা বিশেষ গুরুত্ব দিয়ে থাকি।', 'devnahian-school-website' ); ?>
					</p>

					<p class="dnt-message-text">
						<?php esc_html_e( 'আমি দৃঢ়ভাবে বিশ্বাস করি যে, একটি বিদ্যালয়ের সাফল্য শিক্ষক, অভিভাবক এবং পরিচালনা পর্ষদের সম্মিলিত প্রচেষ্টার ওপর নির্ভর করে। আপনাদের আন্তরিক সহযোগিতা, আস্থা এবং ভালোবাসাই আমাদের এগিয়ে যাওয়ার প্রেরণা। ইতোমধ্যে আমাদের শিক্ষার্থীরা বিভিন্ন ক্ষেত্রে সাফল্যের স্বাক্ষর রেখেছে, যা আমাদের ভবিষ্যতের পথচলাকে আরও দৃঢ় করেছে।', 'devnahian-school-website' ); ?>
					</p>

					<p class="dnt-message-text">
						<?php esc_html_e( 'গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজকে একটি আন্তর্জাতিক মানসম্পন্ন শিক্ষা প্রতিষ্ঠানে রূপান্তরিত করার লক্ষ্যে আমরা প্রতিশ্রুতিবদ্ধ। আমরা এমন একটি প্রজন্ম গড়ে তুলতে চাই, যারা জ্ঞান, নৈতিকতা ও নেতৃত্বের সমন্বয়ে দেশ ও জাতির উন্নয়নে গুরুত্বপূর্ণ ভূমিকা পালন করবে।', 'devnahian-school-website' ); ?>
					</p>

					<p class="dnt-message-text">
						<?php echo wp_kses_post( __( 'পরিশেষে, আমি আমাদের সকল শিক্ষার্থী, অভিভাবক, শিক্ষক, কর্মকর্তা-কর্মচারী এবং শুভানুধ্যায়ীদের প্রতি আন্তরিক কৃতজ্ঞতা প্রকাশ করছি। আপনাদের সহযোগিতা ও দোয়া নিয়ে আমরা একটি উজ্জ্বল ভবিষ্যতের পথে এগিয়ে যেতে চাই। <br><br>আল্লাহ আমাদের সকলের সহায় হোন।', 'devnahian-school-website' ) ); ?>
					</p>

					<!-- Signature Block -->
					<div class="dnt-signature-box">
						<div class="dnt-signature-name"><?php esc_html_e( 'ডা. মো. আল মাহির ফেরদৌস', 'devnahian-school-website' ); ?></div>
						<div class="dnt-signature-desig"><?php esc_html_e( 'চেয়ারম্যান', 'devnahian-school-website' ); ?></div>
						<div class="dnt-signature-inst"><?php esc_html_e( 'গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজ', 'devnahian-school-website' ); ?></div>
					</div>
				</div>
			</main>

			<!-- Right Sidebar -->
			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>