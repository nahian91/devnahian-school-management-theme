<?php
/**
 * Template Name: Managing Director Speech.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$md_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$md_inline_css = sprintf(
	'.dnt-md-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}
	.dnt-heading-icon{margin-right:8px;vertical-align:text-bottom;}
	.dnt-quote-icon-start{opacity:0.3;font-size:1.5rem;vertical-align:top;margin-right:5px;}
	.dnt-quote-icon-end{opacity:0.3;font-size:1.5rem;vertical-align:bottom;margin-left:5px;}
	.dnt-signature-box--styled{border-top:1px dashed #e5e7eb;padding-top:15px;}',
	$md_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $md_inline_css );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-md-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'ম্যানেজিং ডিরেক্টরের বাণী', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'ম্যানেজিং ডিরেক্টরের বাণী', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- 5. MAIN CONTENT -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- Left Side: Managing Director's Message -->
			<main class="dnt-page-content">

				<h2 class="dnt-section-heading">
					<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dnt-heading-icon" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
					<?php esc_html_e( 'ম্যানেজিং ডিরেক্টরের বাণী', 'devnahian-school-website' ); ?>
				</h2>

				<div class="dnt-chairman-box dnt-clearfix">
					<!-- Managing Director Image -->
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/md.jpg' ); ?>" alt="<?php esc_attr_e( 'Managing Director Photo', 'devnahian-school-website' ); ?>" class="dnt-chairman-img">

					<p class="dnt-message-text">
						<?php echo wp_kses_post( __( 'প্রিয় শিক্ষার্থী, সম্মানিত অভিভাবক, শিক্ষকবৃন্দ এবং শুভানুধ্যায়ীগণ, <br><br>আসসালামু আলাইকুম ওয়া রাহমাতুল্লাহ। <br><br>গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজের পক্ষ থেকে আপনাদের সবাইকে জানাই আন্তরিক শুভেচ্ছা ও স্বাগতম।', 'devnahian-school-website' ) ); ?>
					</p>

					<p class="dnt-message-text">
						<?php esc_html_e( 'একটি জাতির উন্নয়ন ও সমৃদ্ধির মূল ভিত্তি হলো শিক্ষা। আমরা বিশ্বাস করি, শিক্ষা কেবল একজন শিক্ষার্থীর জ্ঞানার্জনের মাধ্যম নয়; বরং এটি তার ব্যক্তিত্ব, মূল্যবোধ, নেতৃত্বগুণ এবং মানবিক চেতনা বিকাশের অন্যতম প্রধান উপায়। সেই বিশ্বাস থেকেই গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজ প্রতিষ্ঠালগ্ন থেকে শিক্ষার্থীদের জন্য একটি আধুনিক, নিরাপদ ও মানসম্মত শিক্ষার পরিবেশ নিশ্চিত করতে নিরলসভাবে কাজ করে যাচ্ছে।', 'devnahian-school-website' ); ?>
					</p>

					<p class="dnt-message-text">
						<?php esc_html_e( 'আমাদের মূল লক্ষ্য হলো শিক্ষার্থীদের এমনভাবে গড়ে তোলা, যাতে তারা শুধু একাডেমিক সাফল্য অর্জন করেই থেমে না থাকে; বরং নৈতিকতা, সৃজনশীলতা, প্রযুক্তিগত দক্ষতা এবং সামাজিক দায়বদ্ধতার মাধ্যমে একজন আদর্শ মানুষ হিসেবে নিজেদের প্রতিষ্ঠিত করতে পারে।', 'devnahian-school-website' ); ?>
					</p>

					<!-- Highlighted Quote Box -->
					<div class="dnt-message-quote">
						<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="currentColor" class="dnt-quote-icon-start" aria-hidden="true"><path d="M10 11h-4a3 3 0 0 1 3-3v-2a5 5 0 0 0-5 5v7h6v-7zm10 0h-4a3 3 0 0 1 3-3v-2a5 5 0 0 0-5 5v7h6v-7z"/></svg>
						<?php esc_html_e( '“Quality Education for Better Future”—এই মূলমন্ত্রকে সামনে রেখে আমরা শিক্ষার প্রতিটি ক্ষেত্রে আধুনিক ও যুগোপযোগী পদ্ধতির সমন্বয় ঘটানোর চেষ্টা করছি। পাঠ্যক্রমের পাশাপাশি খেলাধুলা, সাংস্কৃতিক কর্মকাণ্ড, বিজ্ঞানচর্চা, তথ্যপ্রযুক্তি শিক্ষা এবং নৈতিক মূল্যবোধ গঠনের ওপর বিশেষ গুরুত্ব প্রদান করা হচ্ছে।', 'devnahian-school-website' ); ?>
						<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="currentColor" class="dnt-quote-icon-end" aria-hidden="true"><path d="M14 13h4a3 3 0 0 1-3 3v2a5 5 0 0 0 5-5v-7h-6v7zm-10 0h4a3 3 0 0 1-3 3v2a5 5 0 0 0 5-5v-7H4v7z"/></svg>
					</div>

					<p class="dnt-message-text">
						<?php esc_html_e( 'আমি দৃঢ়ভাবে বিশ্বাস করি, একটি শিক্ষা প্রতিষ্ঠানের সফলতা নির্ভর করে শিক্ষক, অভিভাবক এবং পরিচালনা পর্ষদের পারস্পরিক সহযোগিতা ও আন্তরিকতার ওপর। আমাদের সম্মানিত শিক্ষকবৃন্দের নিষ্ঠা, অভিভাবকদের আস্থা এবং শিক্ষার্থীদের অধ্যবসায়ই গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজকে সাফল্যের পথে এগিয়ে নিয়ে যাচ্ছে।', 'devnahian-school-website' ); ?>
					</p>

					<p class="dnt-message-text">
						<?php esc_html_e( 'আমাদের অঙ্গীকার হলো এমন একটি প্রজন্ম গড়ে তোলা, যারা জ্ঞান, মানবিকতা ও নেতৃত্বের গুণাবলিতে সমৃদ্ধ হয়ে দেশ ও জাতির কল্যাণে গুরুত্বপূর্ণ ভূমিকা পালন করবে।', 'devnahian-school-website' ); ?>
					</p>

					<p class="dnt-message-text">
						<?php echo wp_kses_post( __( 'পরিশেষে, বিদ্যালয়ের সঙ্গে সম্পৃক্ত সকল শিক্ষার্থী, অভিভাবক, শিক্ষক, কর্মকর্তা-কর্মচারী এবং শুভানুধ্যায়ীদের প্রতি আন্তরিক কৃতজ্ঞতা প্রকাশ করছি। আপনাদের সহযোগিতা ও ভালোবাসা নিয়েই আমরা এগিয়ে যেতে চাই একটি আলোকিত ও সমৃদ্ধ ভবিষ্যতের পথে। <br><br>আল্লাহ আমাদের সকলের সহায় হোন।', 'devnahian-school-website' ) ); ?>
					</p>

					<!-- Signature Block -->
					<div class="dnt-signature-box dnt-signature-box--styled">
						<div class="dnt-signature-name"><?php esc_html_e( 'মো. আব্দুল ওয়াহিদ', 'devnahian-school-website' ); ?></div>
						<div class="dnt-signature-desig"><?php esc_html_e( 'ম্যানেজিং ডিরেক্টর', 'devnahian-school-website' ); ?></div>
						<div class="dnt-signature-inst"><?php esc_html_e( 'গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজ, সিলেট।', 'devnahian-school-website' ); ?></div>
					</div>
				</div>

			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>