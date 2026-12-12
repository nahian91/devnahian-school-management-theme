<?php
/**
 * Template Name: Exam Rules.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$exam_rules_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$exam_rules_inline_css = sprintf(
	'.dnt-exam-rules-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:#d1d5db;}
	.dnt-exam-card{cursor:pointer;transition:transform 0.2s ease,box-shadow 0.2s ease;}
	.dnt-exam-card.is-active{transform:translateY(-2px);box-shadow:0 6px 18px rgba(0,0,0,0.08);}
	.dnt-table tbody tr{cursor:pointer;transition:background-color 0.2s ease;}
	.dnt-table tbody tr.is-selected{background-color:#eff6ff;}',
	$exam_rules_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $exam_rules_inline_css );

$exam_rules_inline_js = "document.addEventListener('DOMContentLoaded',function(){var cards=document.querySelectorAll('.dnt-exam-card');cards.forEach(function(card){card.addEventListener('click',function(){cards.forEach(function(item){item.classList.remove('is-active');});card.classList.add('is-active');});});var rows=document.querySelectorAll('.dnt-table tbody tr');rows.forEach(function(row){row.addEventListener('click',function(){rows.forEach(function(item){item.classList.remove('is-selected');});row.classList.add('is-selected');});});});";
wp_add_inline_script( 'devnahian-main', $exam_rules_inline_js );
?>

	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-exam-rules-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'পরীক্ষা পদ্ধতি', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'পরীক্ষা পদ্ধতি', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: পরীক্ষা পদ্ধতি কন্টেন্ট -->
			<main class="dnt-page-content">
				<h2 class="dnt-section-heading"><i class="fa-solid fa-square-poll-vertical" aria-hidden="true"></i> <?php esc_html_e( 'মূল্যায়ন কাঠামো', 'devnahian-school-website' ); ?></h2>
				<p class="dnt-intro-text">
					<?php esc_html_e( 'গ্রীন জেমস ইন্টারন্যাশনাল স্কুল এন্ড কলেজ-এ জাতীয় শিক্ষাক্রম ও পাঠ্যপুস্তক বোর্ড (NCTB) এবং শিক্ষা মন্ত্রণালয়ের সর্বশেষ নির্দেশিকা মোতাবেক শিক্ষার্থীদের মেধা মূল্যায়ন করা হয়। আমাদের প্রতিষ্ঠানে বছরে প্রধানত দুটি সামষ্টিক পরীক্ষা এবং নিয়মিত ধারাবাহিক মূল্যায়ন (Class Test / Assignment) ব্যবস্থা চালু রয়েছে।', 'devnahian-school-website' ); ?>
				</p>

				<!-- পরীক্ষার ধাপসমূহ -->
				<div class="dnt-exam-step-grid">
					<div class="dnt-exam-card">
						<h4><?php esc_html_e( 'ধারাবাহিক মূল্যায়ন', 'devnahian-school-website' ); ?></h4>
						<p><?php esc_html_e( 'ক্লাস টেস্ট, কুইজ ও অ্যাসাইনমেন্টের মাধ্যমে নিয়মিত মূল্যায়ন।', 'devnahian-school-website' ); ?></p>
					</div>
					<div class="dnt-exam-card">
						<h4><?php esc_html_e( 'অর্ধ-বার্ষিক পরীক্ষা', 'devnahian-school-website' ); ?></h4>
						<p><?php esc_html_e( 'সিলেবাসের প্রথম অংশের উপর ভিত্তি করে বছরের মাঝামাঝি অনুষ্ঠিত পরীক্ষা।', 'devnahian-school-website' ); ?></p>
					</div>
					<div class="dnt-exam-card">
						<h4><?php esc_html_e( 'বার্ষিক পরীক্ষা', 'devnahian-school-website' ); ?></h4>
						<p><?php esc_html_e( 'সম্পূর্ণ সিলেবাসের আলোকে শিক্ষাবর্ষের শেষে চূড়ান্ত ফলাফল নির্ধারণী পরীক্ষা।', 'devnahian-school-website' ); ?></p>
					</div>
				</div>

				<h2 class="dnt-section-heading"><i class="fa-solid fa-table-list" aria-hidden="true"></i> <?php esc_html_e( 'সরকারি লেটার গ্রেডিং সিস্টেম', 'devnahian-school-website' ); ?></h2>
				<p class="dnt-intro-text">
					<?php esc_html_e( 'মাধ্যমিক ও উচ্চ মাধ্যমিক স্তরের পরীক্ষার ফলাফল প্রকাশের জন্য নিচের সরকারি গ্রেড বিন্যাস অনুসরণ করা হয়:', 'devnahian-school-website' ); ?>
				</p>

				<!-- গ্রেডিং টেবিল -->
				<div class="dnt-table-wrapper">
					<table class="dnt-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'নম্বরের ব্যাপ্তি (Marks Range)', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'লেটার গ্রেড (Letter Grade)', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'গ্রেড পয়েন্ট (Grade Point)', 'devnahian-school-website' ); ?></th>
								<th><?php esc_html_e( 'মন্তব্য (Remarks)', 'devnahian-school-website' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td><?php esc_html_e( '৮০ - ১০০', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( 'A+', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '৫.০০', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( 'অসাধারণ (Outstanding)', 'devnahian-school-website' ); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e( '৭০ - ৭৯', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( 'A', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '৪.০০', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( 'চমৎকার (Excellent)', 'devnahian-school-website' ); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e( '৬০ - ৬৯', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( 'A-', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '৩.৫০', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( 'খুব ভালো (Very Good)', 'devnahian-school-website' ); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e( '৫০ - ৫৯', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( 'B', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '৩.০০', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( 'ভালো (Good)', 'devnahian-school-website' ); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e( '৪০ - ৪৯', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( 'C', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '২.০০', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( 'চলনসই (Satisfactory)', 'devnahian-school-website' ); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e( '৩৩ - ৩৯', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( 'D', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '১.০০', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( 'উত্তীর্ণ (Pass)', 'devnahian-school-website' ); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e( '০০ - ৩২', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( 'F', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( '০.০০', 'devnahian-school-website' ); ?></td>
								<td><?php esc_html_e( 'অকৃতকার্য (Fail)', 'devnahian-school-website' ); ?></td>
							</tr>
						</tbody>
					</table>
				</div>

				<h2 class="dnt-section-heading"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i> <?php esc_html_e( 'পরীক্ষা সংক্রান্ত সাধারণ নিয়মাবলী', 'devnahian-school-website' ); ?></h2>
				<ul class="dnt-rule-list">
					<li><i class="fa-solid fa-circle-chevron-right" aria-hidden="true"></i> <?php esc_html_e( 'পরীক্ষার হলে প্রতিটি শিক্ষার্থীকে অবশ্যই নির্দিষ্ট ইউনিফর্ম ও মূল প্রবেশপত্র (Admit Card) সাথে আনতে হবে।', 'devnahian-school-website' ); ?></li>
					<li><i class="fa-solid fa-circle-chevron-right" aria-hidden="true"></i> <?php esc_html_e( 'পরীক্ষা শুরুর অন্তত ১৫ মিনিট পূর্বে পরীক্ষার্থীদের নিজ নিজ আসনে বসতে হবে।', 'devnahian-school-website' ); ?></li>
					<li><i class="fa-solid fa-circle-chevron-right" aria-hidden="true"></i> <?php esc_html_e( 'সৃজনশীল, বহুদ্বিনির্বাচনী (MCQ) এবং ব্যবহারিক (Practical) খাতার প্রতিটিতে আলাদাভাবে পাস নম্বর (৩৩%) পেতে হবে।', 'devnahian-school-website' ); ?></li>
					<li><i class="fa-solid fa-circle-chevron-right" aria-hidden="true"></i> <?php esc_html_e( 'পরীক্ষার হলে কোনো ধরণের ডিজিটাল বা ইলেকট্রনিক ডিভাইস (স্মার্টওয়াচ, মোবাইল ফোন) বহন করা সম্পূর্ণ নিষিদ্ধ।', 'devnahian-school-website' ); ?></li>
					<li><i class="fa-solid fa-circle-chevron-right" aria-hidden="true"></i> <?php esc_html_e( 'কোনো পরীক্ষা অনিবার্য কারণে স্থগিত হলে তা পরবর্তী নোটিশের মাধ্যমে পুনরায় জানানো হবে।', 'devnahian-school-website' ); ?></li>
				</ul>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>