<?php
/**
 * Template Name: Student Uniform.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$uniform_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$uniform_inline_css = sprintf(
	'.dnt-uniform-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}
	.dnt-uniform-winter-list{padding-left:10px;margin-bottom:25px;list-style:none;}
	.dnt-uniform-winter-list li{margin-bottom:10px;}
	.dnt-uniform-winter-list li:last-child{margin-bottom:0;}
	.dnt-uniform-check{color:var(--dnt-color-primary);font-weight:700;}',
	$uniform_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $uniform_inline_css );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-uniform-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'শিক্ষার্থীদের ইউনিফর্ম', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'শিক্ষার্থীদের ইউনিফর্ম', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: পোশাক বিধি কন্টেন্ট -->
			<main class="dnt-page-content">
				<h2 class="dnt-section-heading"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> <?php esc_html_e( 'ইউনিফর্ম সংক্রান্ত ভূমিকা', 'devnahian-school-website' ); ?></h2>
				<p class="dnt-intro-text">
					<?php esc_html_e( 'গ্রীন জেমস ইন্টারন্যাশনাল স্কুল এন্ড কলেজ-এর সকল স্তরের শিক্ষার্থীদের জন্য নির্দিষ্ট পোশাক বা ইউনিফর্ম পরিধান করে প্রতিষ্ঠানে আসা বাধ্যতামূলক। ইউনিফর্ম শিক্ষার্থীদের মাঝে সমতা, শৃঙ্খলা এবং প্রাতিষ্ঠানিক একাত্মতা বজায় রাখতে সাহায্য করে। নিচে ছাত্র ও ছাত্রীদের জন্য নির্ধারিত পোশাকের বিবরণ দেওয়া হলো।', 'devnahian-school-website' ); ?>
				</p>

				<!-- ছাত্র ও ছাত্রীদের ইউনিফর্ম গ্রিড -->
				<div class="dnt-uniform-grid">

					<!-- ছাত্রদের ইউনিফর্ম -->
					<div class="dnt-uniform-box dnt-boys">
						<div class="dnt-box-title">
							<i class="fa-solid fa-user-tie" aria-hidden="true"></i>
							<span><?php esc_html_e( 'ছাত্রদের পোশাক (Boys)', 'devnahian-school-website' ); ?></span>
						</div>
						<ul class="dnt-uniform-list">
							<li><i class="fa-solid fa-circle" aria-hidden="true"></i> <?php echo wp_kses_post( __( '<strong>শার্ট:</strong> নেভি ব্লু মনোগ্রাম সম্বলিত ধবধবে সাদা রঙের হাফ/ফুল হাতা শার্ট।', 'devnahian-school-website' ) ); ?></li>
							<li><i class="fa-solid fa-circle" aria-hidden="true"></i> <?php echo wp_kses_post( __( '<strong>প্যান্ট:</strong> গাঢ় বটল গ্রিন (বোতল সবুজ) রঙের ফুল প্যান্ট (বেল্ট ব্যবহারের লুপসহ)।', 'devnahian-school-website' ) ); ?></li>
							<li><i class="fa-solid fa-circle" aria-hidden="true"></i> <?php echo wp_kses_post( __( '<strong>বেল্ট:</strong> কালো রঙের সাধারণ ফরমাল লেদার বা রেক্সিন বেল্ট।', 'devnahian-school-website' ) ); ?></li>
							<li><i class="fa-solid fa-circle" aria-hidden="true"></i> <?php echo wp_kses_post( __( '<strong>জুতো ও মোজা:</strong> কালো রঙের স্কুল শু (কেডস বা ফরমাল) এবং সাদা রঙের মোজা।', 'devnahian-school-website' ) ); ?></li>
						</ul>
					</div>

					<!-- ছাত্রীদের ইউনিফর্ম -->
					<div class="dnt-uniform-box dnt-girls">
						<div class="dnt-box-title">
							<i class="fa-solid fa-user-nurse" aria-hidden="true"></i>
							<span><?php esc_html_e( 'ছাত্রীদের পোশাক (Girls)', 'devnahian-school-website' ); ?></span>
						</div>
						<ul class="dnt-uniform-list">
							<li><i class="fa-solid fa-circle" aria-hidden="true"></i> <?php echo wp_kses_post( __( '<strong>জামা/কামিজ:</strong> বটল গ্রিন (বোতল সবুজ) রঙের ফ্রক বা কামিজ (সাদা কলার ও কাফ সহ)।', 'devnahian-school-website' ) ); ?></li>
							<li><i class="fa-solid fa-circle" aria-hidden="true"></i> <?php echo wp_kses_post( __( '<strong>সেলোয়ার ও ওড়না:</strong> ধবধবে সাদা রঙের সেলোয়ার এবং নিয়ম অনুযায়ী সাদা সুতি ওড়না/ক্রস বেল্ট।', 'devnahian-school-website' ) ); ?></li>
							<li><i class="fa-solid fa-circle" aria-hidden="true"></i> <?php echo wp_kses_post( __( '<strong>স্কার্ফ/হিজাব:</strong> হিজাব পরিধানকারী ছাত্রীদের জন্য সম্পূর্ণ সাদা রঙের সাধারণ হিজাব প্রযোজ্য।', 'devnahian-school-website' ) ); ?></li>
							<li><i class="fa-solid fa-circle" aria-hidden="true"></i> <?php echo wp_kses_post( __( '<strong>জুতো ও মোজা:</strong> কালো রঙের সাধারণ পাম্প শু বা কেডস এবং সাদা রঙের সুতি মোজা।', 'devnahian-school-website' ) ); ?></li>
						</ul>
					</div>

				</div>

				<h2 class="dnt-section-heading"><i class="fa-solid fa-snowflake" aria-hidden="true"></i> <?php esc_html_e( 'শীতকালীন পোশাক ও অন্যান্য নির্দেশনা', 'devnahian-school-website' ); ?></h2>
				<p class="dnt-intro-text">
					<?php esc_html_e( 'শীতকালে নিয়মিত স্কুল ইউনিফর্মের সাথে অতিরিক্ত পোশাক হিসেবে নির্দিষ্ট রঙের সোয়েটার বা জ্যাকেট ব্যবহার করতে হবে:', 'devnahian-school-website' ); ?>
				</p>

				<ul class="dnt-uniform-list dnt-uniform-winter-list">
					<li><i class="fa-solid fa-check dnt-uniform-check" aria-hidden="true"></i> <?php echo wp_kses_post( __( '<strong>শীতকালীন সোয়েটার:</strong> ছাত্র ও ছাত্রী উভয়ের জন্যই গাঢ় লাল (Maroon/Red) রঙের \'V\' গলার সোয়েটার বা কার্ডিগান পরিধান করা আবশ্যক। কোনো ধরণের জমকালো বা ভিন্ন রঙের জ্যাকেট ক্লাসরুমে গ্রহণযোগ্য নয়।', 'devnahian-school-website' ) ); ?></li>
					<li><i class="fa-solid fa-check dnt-uniform-check" aria-hidden="true"></i> <?php echo wp_kses_post( __( '<strong>ডিজিটাল আইডি কার্ড:</strong> প্রতিটি শিক্ষার্থীকে প্রতিষ্ঠান থেকে সরবরাহকৃত ডিজিটাল আইডি কার্ড সর্বদা গলায় ঝুলিয়ে রাখতে হবে। আইডি কার্ড ছাড়া ক্লাসে প্রবেশ করতে দেওয়া হবে না।', 'devnahian-school-website' ) ); ?></li>
					<li><i class="fa-solid fa-check dnt-uniform-check" aria-hidden="true"></i> <?php echo wp_kses_post( __( '<strong>ব্যাজ ও মনোগ্রাম:</strong> শার্ট বা কামিজের বাম পকেটে বিদ্যালয়ের অফিশিয়াল লোগো সম্বলিত কাপড় বা মেটাল ব্যাজ লাগানো থাকা বাধ্যতামূলক।', 'devnahian-school-website' ) ); ?></li>
				</ul>

				<!-- বিশেষ নির্দেশিকা বক্স -->
				<div class="dnt-notice-block">
					<h4><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <?php esc_html_e( 'অভিভাবকদের প্রতি অনুরোধ', 'devnahian-school-website' ); ?></h4>
					<p>
						<?php esc_html_e( 'আপনার সন্তান প্রতিদিন পরিষ্কার-পরিচ্ছন্ন ও ইস্ত্রি করা পরিপাটি ইউনিফর্ম পরে বিদ্যালয়ে আসছে কিনা তা নিয়মিত তদারকি করুন। নোংরা বা ছেঁড়া পোশাক পরিধান করে আসা শৃঙ্খলার পরিপন্থী হিসেবে গণ্য হবে।', 'devnahian-school-website' ); ?>
					</p>
				</div>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>