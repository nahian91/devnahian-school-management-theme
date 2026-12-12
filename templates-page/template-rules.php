<?php
/**
 * Template Name: Rules.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$rules_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$rules_inline_css = sprintf(
	'.dnt-rules-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}',
	$rules_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $rules_inline_css );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-rules-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'নিয়ম ও বিধিমালা', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'নিয়ম ও বিধিমালা', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">
				<h2 class="dnt-section-heading"><i class="fa-solid fa-gavel" aria-hidden="true"></i> <?php esc_html_e( 'সাধারণ আচরণবিধি ও শৃঙ্খলা', 'devnahian-school-website' ); ?></h2>
				<p class="dnt-intro-text">
					<?php esc_html_e( 'গ্রীন জেমস ইন্টারন্যাশনাল স্কুল এন্ড কলেজ-এর সকল শিক্ষার্থীকে প্রতিষ্ঠানের গৌরব ও ঐতিহ্য বজায় রাখার জন্য নির্দিষ্ট শৃঙ্খলা ও নিয়মাবলী কঠোরভাবে মেনে চলতে হবে। নৈতিকতা, সদ্ব্যবহার এবং নিষ্ঠা আমাদের মূল চালিকাশক্তি। বিদ্যালয়ে শৃঙ্খলাভঙ্গকারী যেকোনো কর্মকাণ্ডের জন্য প্রাতিষ্ঠানিক ব্যবস্থা গ্রহণ করা হতে পারে।', 'devnahian-school-website' ); ?>
				</p>

				<div class="dnt-rule-block">
					<div class="dnt-rule-block-header">
						<i class="fa-solid fa-clock" aria-hidden="true"></i>
						<span><?php esc_html_e( '১. সময়ানুবর্তিতা ও উপস্থিতি', 'devnahian-school-website' ); ?></span>
					</div>
					<ul>
						<li><?php esc_html_e( 'প্রতিটি শিক্ষার্থীকে দৈনিক সমাবেশ (Assembly) শুরু হওয়ার অন্তত ১৫ মিনিট পূর্বে বিদ্যালয় প্রাঙ্গণে উপস্থিত হতে হবে।', 'devnahian-school-website' ); ?></li>
						<li><?php esc_html_e( 'শ্রেণীকক্ষে দৈনিক ন্যূনতম ৭৫% উপস্থিতি বাধ্যতামূলক। কোনো কারণে উপস্থিত হতে না পারলে অভিভাবকের স্বাক্ষরযুক্ত ছুটির আবেদনপত্র জমা দিতে হবে।', 'devnahian-school-website' ); ?></li>
						<li><?php esc_html_e( 'টানা ৩ দিনের বেশি অনুপস্থিত থাকলে যথাযথ চিকিৎসকের সনদ বা অভিভাবকের সশরীরে যৌক্তিক কারণ ব্যাখ্যা করা প্রয়োজন।', 'devnahian-school-website' ); ?></li>
					</ul>
				</div>

				<div class="dnt-rule-block">
					<div class="dnt-rule-block-header">
						<i class="fa-solid fa-shirt" aria-hidden="true"></i>
						<span><?php esc_html_e( '২. পোশাক বিধি ও পরিষ্কার-পরিচ্ছন্নতা', 'devnahian-school-website' ); ?></span>
					</div>
					<ul>
						<li><?php esc_html_e( 'সকল শিক্ষার্থীকে নির্ধারিত ও মার্জিত স্কুল ইউনিফর্ম পরিধান করে আসতে হবে। অপরিষ্কার বা অসম্পূর্ণ ইউনিফর্ম গ্রহণযোগ্য নয়।', 'devnahian-school-website' ); ?></li>
						<li><?php esc_html_e( 'প্রতিষ্ঠানের আইডি কার্ড (Identity Card) সর্বদা গলায় বা ইউনিফর্মের বুক পকেটে দৃশ্যমান রাখতে হবে।', 'devnahian-school-website' ); ?></li>
						<li><?php esc_html_e( 'চুল সবসময় পরিপাটি এবং ছেলেদের ক্ষেত্রে ছোট রাখতে হবে। কোনো ধরনের অলংকার বা জমকালো মেকআপ ক্লাসে ব্যবহার করা যাবে না।', 'devnahian-school-website' ); ?></li>
					</ul>
				</div>

				<div class="dnt-rule-block">
					<div class="dnt-rule-block-header">
						<i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i>
						<span><?php esc_html_e( '৩. শ্রেণী কক্ষ ও পরীক্ষা সংক্রান্ত নিয়ম', 'devnahian-school-website' ); ?></span>
					</div>
					<ul>
						<li><?php esc_html_e( 'শ্রেণীকক্ষে শিক্ষকের উপস্থিতিতে বা অনুপস্থিতিতে শান্ত ও সুশৃঙ্খল পরিবেশ বজায় রাখা আবশ্যক।', 'devnahian-school-website' ); ?></li>
						<li><?php esc_html_e( 'পরীক্ষা চলাকালীন যেকোনো ধরণের অসদুপায় অবলম্বন বা নকল করা কঠোরভাবে নিষিদ্ধ। এমন কাজের জন্য তাৎক্ষণিক বহিষ্কারের নিয়ম রয়েছে।', 'devnahian-school-website' ); ?></li>
						<li><?php esc_html_e( 'বিদ্যালয়ের ডেস্ক, বেঞ্চ, বোর্ড বা দেয়ালের কোনো ক্ষতিসাধন করা যাবে না। এমন ক্ষতি হলে ক্ষতিপূরণ আদায় করা হবে।', 'devnahian-school-website' ); ?></li>
					</ul>
				</div>

				<div class="dnt-warning-block">
					<h4><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <?php esc_html_e( 'বিশেষ মোবাইল ও ইলেকট্রনিক ডিভাইস নিষেধাজ্ঞা', 'devnahian-school-website' ); ?></h4>
					<p>
						<?php esc_html_e( 'বিদ্যালয় চলাকালীন শিক্ষার্থীদের স্মার্টফোন বা কোনো ধরনের ক্যামেরা এবং ইলেকট্রনিক বিনোদন সামগ্রী বহন করা সম্পূর্ণ নিষিদ্ধ। বিশেষ প্রয়োজনে সাধারণ বাটন ফোন আনা গেলেও তা শ্রেণী চলাকালীন সম্পূর্ণ বন্ধ রাখতে হবে। নিষেধাজ্ঞা অমান্য করলে উক্ত ডিভাইস বাজেয়াপ্ত করা হবে এবং অভিভাবকের উপস্থিতিতে জরিমানা সাপেক্ষে ফেরত দেওয়া হবে।', 'devnahian-school-website' ); ?>
					</p>
				</div>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>