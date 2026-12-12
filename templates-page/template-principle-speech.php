<?php
/**
 * Template Name: Principle Speech.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$principal_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$principal_inline_css = sprintf(
	'.dnt-principal-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}
	.dnt-heading-icon{margin-right:8px;vertical-align:text-bottom;}
	.dnt-quote-icon-start{opacity:0.3;font-size:1.5rem;vertical-align:top;margin-right:5px;}
	.dnt-quote-icon-end{opacity:0.3;font-size:1.5rem;vertical-align:bottom;margin-left:5px;}',
	$principal_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $principal_inline_css );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-principal-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'অধ্যক্ষের বাণী', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'অধ্যক্ষের বাণী', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- 5. MAIN CONTENT -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- Left Side: Principal's Message -->
			<main class="dnt-page-content">

				<h2 class="dnt-section-heading">
					<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dnt-heading-icon" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
					<?php esc_html_e( 'অধ্যক্ষের বাণী', 'devnahian-school-website' ); ?>
				</h2>

				<div class="dnt-principal-box dnt-clearfix">
					<!-- Principal Image -->
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/principle.jpg' ); ?>" alt="<?php esc_attr_e( 'Principal Photo', 'devnahian-school-website' ); ?>" class="dnt-principal-img">

					<p class="dnt-message-text">
						<?php echo wp_kses_post( __( 'প্রিয় শিক্ষার্থী, সম্মানিত অভিভাবকবৃন্দ, শিক্ষকবৃন্দ এবং শুভানুধ্যায়ীগণ, <br><br>আসসালামু আলাইকুম ওয়া রাহমাতুল্লাহ। <br><br>গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজের পক্ষ থেকে আপনাদের সবাইকে জানাই আন্তরিক শুভেচ্ছা ও অভিনন্দন।', 'devnahian-school-website' ) ); ?>
					</p>

					<p class="dnt-message-text">
						<?php esc_html_e( 'শিক্ষা মানুষের জীবনের সবচেয়ে শক্তিশালী হাতিয়ার। একটি শিশুর সুপ্ত প্রতিভা, নৈতিক মূল্যবোধ, সৃজনশীলতা এবং নেতৃত্বের গুণাবলি বিকাশের প্রধান ক্ষেত্র হলো বিদ্যালয়। তাই আমরা বিশ্বাস করি, শিক্ষা কেবল পাঠ্যপুস্তকের জ্ঞান অর্জনের মধ্যে সীমাবদ্ধ নয়; বরং এটি একজন শিক্ষার্থীকে একজন আদর্শ মানুষ এবং দায়িত্বশীল নাগরিক হিসেবে গড়ে তোলার একটি ধারাবাহিক প্রক্রিয়া।', 'devnahian-school-website' ); ?>
					</p>

					<!-- Highlighted Quote Box -->
					<div class="dnt-message-quote">
						<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="currentColor" class="dnt-quote-icon-start" aria-hidden="true"><path d="M10 11h-4a3 3 0 0 1 3-3v-2a5 5 0 0 0-5 5v7h6v-7zm10 0h-4a3 3 0 0 1 3-3v-2a5 5 0 0 0-5 5v7h6v-7z"/></svg>
						<?php esc_html_e( 'গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজ প্রতিষ্ঠালগ্ন থেকেই “Quality Education for Better Future” এই মূলমন্ত্রকে ধারণ করে শিক্ষার্থীদের জন্য একটি আধুনিক, নিরাপদ এবং মানসম্মত শিক্ষার পরিবেশ নিশ্চিত করতে নিরলসভাবে কাজ করে যাচ্ছে। আমাদের লক্ষ্য হলো শিক্ষার্থীদের এমনভাবে গড়ে তোলা, যাতে তারা একাডেমিক উৎকর্ষের পাশাপাশি নৈতিকতা, মানবিকতা, প্রযুক্তিগত দক্ষতা এবং সামাজিক দায়বদ্ধতার চর্চা করতে পারে।', 'devnahian-school-website' ); ?>
						<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="currentColor" class="dnt-quote-icon-end" aria-hidden="true"><path d="M14 13h4a3 3 0 0 1-3 3v2a5 5 0 0 0 5-5v-7h-6v7zm-10 0h4a3 3 0 0 1-3 3v2a5 5 0 0 0-5-5v-7H4v7z"/></svg>
					</div>

					<p class="dnt-message-text">
						<?php esc_html_e( 'একবিংশ শতাব্দীর চ্যালেঞ্জ মোকাবিলার জন্য শিক্ষার্থীদের শুধু পাঠ্যবইনির্ভর জ্ঞানই যথেষ্ট নয়। তাদের মধ্যে সমালোচনামূলক চিন্তাভাবনা, নেতৃত্বের দক্ষতা, সৃজনশীলতা এবং প্রযুক্তির সঠিক ব্যবহার নিশ্চিত করাও অত্যন্ত গুরুত্বপূর্ণ। সে লক্ষ্যকে সামনে রেখে আমাদের শিক্ষকবৃন্দ আন্তরিকতা, নিষ্ঠা এবং পেশাদারিত্বের সঙ্গে কাজ করে যাচ্ছেন।', 'devnahian-school-website' ); ?>
					</p>

					<p class="dnt-message-text">
						<?php esc_html_e( 'আমি দৃঢ়ভাবে বিশ্বাস করি যে, একটি শিক্ষা প্রতিষ্ঠানের প্রকৃত সাফল্য নির্ভর করে শিক্ষক, অভিভাবক এবং বিদ্যালয় কর্তৃপক্ষের সম্মিলিত প্রচেষ্টার ওপর। শিক্ষার্থীদের সুন্দর ভবিষ্যৎ গড়ে তুলতে আমরা অভিভাবকদের সক্রিয় সহযোগিতা ও অংশগ্রহণকে অত্যন্ত গুরুত্ব দিয়ে থাকি।', 'devnahian-school-website' ); ?>
					</p>

					<p class="dnt-message-text">
						<?php esc_html_e( 'আমাদের শিক্ষার্থীরা ইতোমধ্যে বিভিন্ন একাডেমিক ও সহশিক্ষা কার্যক্রমে সাফল্যের স্বাক্ষর রেখেছে, যা আমাদের গর্বিত করে এবং ভবিষ্যতের জন্য আরও অনুপ্রাণিত করে। আমরা চাই, আমাদের শিক্ষার্থীরা জ্ঞান, নৈতিকতা এবং মানবিক মূল্যবোধে সমৃদ্ধ হয়ে দেশ ও জাতির কল্যাণে গুরুত্বপূর্ণ ভূমিকা পালন করুক।', 'devnahian-school-website' ); ?>
					</p>

					<p class="dnt-message-text">
						<?php echo wp_kses_post( __( 'পরিশেষে, গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজের সঙ্গে সম্পৃক্ত সকল শিক্ষার্থী, অভিভাবক, শিক্ষক, কর্মকর্তা-কর্মচারী এবং শুভানুধ্যায়ীদের প্রতি আন্তরিক কৃতজ্ঞতা জানাই। আপনাদের সহযোগিতা ও আস্থা নিয়েই আমরা একটি আলোকিত আগামী গড়ার পথে এগিয়ে যেতে চাই। <br><br>আল্লাহ আমাদের সকলের সহায় হোন।', 'devnahian-school-website' ) ); ?>
					</p>

					<!-- Signature Block -->
					<div class="dnt-signature-box">
						<div class="dnt-signature-name"><?php esc_html_e( 'মো. সিদ্দিকুর রহমান', 'devnahian-school-website' ); ?></div>
						<div class="dnt-signature-desig"><?php esc_html_e( 'অধ্যক্ষ', 'devnahian-school-website' ); ?></div>
						<div class="dnt-signature-inst"><?php esc_html_e( 'গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজ', 'devnahian-school-website' ); ?></div>
					</div>
				</div>
			</main>

			<!-- Right Sidebar -->
			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>