<?php
/**
 * Template Name: Template Exam Rules
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$exam_rules_metabox_file = get_template_directory() . '/inc/page-exam-rules-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_exam_rules_meta' ) && file_exists( $exam_rules_metabox_file ) ) {
	require_once $exam_rules_metabox_file;
}

$exam_page_id = get_queried_object_id();
if ( ! $exam_page_id ) {
	global $post;
	$exam_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$is_en = function_exists( 'devnahian_get_current_lang' )
	? ( 'en' === devnahian_get_current_lang() )
	: ( 0 === strpos( strtolower( (string) determine_locale() ), 'en' ) );

$school_settings = function_exists( 'devnahian_get_theme_school_settings' )
	? devnahian_get_theme_school_settings()
	: array();

$site_fallback_name = (string) get_bloginfo( 'name' );
$school_name_bn     = ! empty( $school_settings['school_name_bn'] )
	? (string) $school_settings['school_name_bn']
	: ( ! empty( $school_settings['school_name_en'] ) ? (string) $school_settings['school_name_en'] : $site_fallback_name );
$school_name_en     = ! empty( $school_settings['school_name_en'] )
	? (string) $school_settings['school_name_en']
	: ( ! empty( $school_settings['school_name_bn'] ) ? (string) $school_settings['school_name_bn'] : $site_fallback_name );
$active_school_name = $is_en ? $school_name_en : $school_name_bn;

$pick_er = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_exam_rules_bilingual_val' ) ) {
		return devnahian_get_exam_rules_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$meta = function_exists( 'devnahian_get_template_exam_rules_meta' )
	? devnahian_get_template_exam_rules_meta( $exam_page_id )
	: array();

$eval_heading = '' !== $pick_er( $meta['eval_heading_bn'] ?? '', $meta['eval_heading_en'] ?? '' )
	? $pick_er( $meta['eval_heading_bn'] ?? '', $meta['eval_heading_en'] ?? '' )
	: $pick_er( 'মূল্যায়ন কাঠামো', 'Evaluation System' );

$default_eval_bn = sprintf(
	/* translators: %s: School Name in Bangla */
	'%s-এ জাতীয় শিক্ষাক্রম ও পাঠ্যপুস্তক বোর্ড (NCTB) এবং শিক্ষা মন্ত্রণালয়ের সর্বশেষ নির্দেশিকা মোতাবেক শিক্ষার্থীদের মেধা মূল্যায়ন করা হয়। আমাদের প্রতিষ্ঠানে বছরে প্রধানত দুটি সামষ্টিক পরীক্ষা এবং নিয়মিত ধারাবাহিক মূল্যায়ন (Class Test / Assignment) ব্যবস্থা চালু রয়েছে।',
	$active_school_name
);

$default_eval_en = sprintf(
	/* translators: %s: School Name in English */
	'At %s, student performance is evaluated in accordance with the National Curriculum and Textbook Board (NCTB) and the latest guidelines of the Ministry of Education. We conduct two main summative exams each year along with regular continuous assessment (Class Test / Assignment).',
	$active_school_name
);

$eval_intro = '' !== $pick_er( $meta['eval_intro_bn'] ?? '', $meta['eval_intro_en'] ?? '' )
	? $pick_er( $meta['eval_intro_bn'] ?? '', $meta['eval_intro_en'] ?? '' )
	: $pick_er( $default_eval_bn, $default_eval_en );

$steps_list = ! empty( $meta['steps'] ) && is_array( $meta['steps'] )
	? $meta['steps']
	: array(
		array(
			'title_bn' => 'ধারাবাহিক মূল্যায়ন',
			'title_en' => 'Continuous Assessment',
			'desc_bn'  => 'ক্লাস টেস্ট, কুইজ ও অ্যাসাইনমেন্টের মাধ্যমে নিয়মিত মূল্যায়ন।',
			'desc_en'  => 'Regular evaluation through class tests, quizzes, and assignments.',
		),
		array(
			'title_bn' => 'অর্ধ-বার্ষিক পরীক্ষা',
			'title_en' => 'Half-Yearly Examination',
			'desc_bn'  => 'সিলেবাসের প্রথম অংশের উপর ভিত্তি করে বছরের মাঝামাঝি অনুষ্ঠিত পরীক্ষা।',
			'desc_en'  => 'Mid-year examination based on the first part of the syllabus.',
		),
		array(
			'title_bn' => 'বার্ষিক পরীক্ষা',
			'title_en' => 'Annual Examination',
			'desc_bn'  => 'সম্পূর্ণ সিলেবাসের আলোকে শিক্ষাবর্ষের শেষে চূড়ান্ত ফলাফল নির্ধারণী পরীক্ষা।',
			'desc_en'  => 'Final year-end examination covering the full syllabus to determine annual standing.',
		),
	);

$grading_heading = '' !== $pick_er( $meta['grading_heading_bn'] ?? '', $meta['grading_heading_en'] ?? '' )
	? $pick_er( $meta['grading_heading_bn'] ?? '', $meta['grading_heading_en'] ?? '' )
	: $pick_er( 'সরকারি লেটার গ্রেডিং সিস্টেম', 'Government Letter Grading System' );

$grading_intro = '' !== $pick_er( $meta['grading_intro_bn'] ?? '', $meta['grading_intro_en'] ?? '' )
	? $pick_er( $meta['grading_intro_bn'] ?? '', $meta['grading_intro_en'] ?? '' )
	: $pick_er(
		'মাধ্যমিক ও উচ্চ মাধ্যমিক স্তরের পরীক্ষার ফলাফল প্রকাশের জন্য নিচের সরকারি গ্রেড বিন্যাস অনুসরণ করা হয়:',
		'The following government grading scale is followed for publishing examination results:'
	);

$col_marks   = $pick_er( 'নম্বরের ব্যাপ্তি (Marks Range)', 'Marks Range' );
$col_grade   = $pick_er( 'লেটার গ্রেড (Letter Grade)', 'Letter Grade' );
$col_gp      = $pick_er( 'গ্রেড পয়েন্ট (Grade Point)', 'Grade Point' );
$col_remarks = $pick_er( 'মন্তব্য (Remarks)', 'Remarks' );

$grading_rows = array(
	array(
		'marks_bn'  => '৮০ - ১০০',
		'marks_en'  => '80 - 100',
		'grade_bn'  => 'A+',
		'grade_en'  => 'A+',
		'gp_bn'     => '৫.০০',
		'gp_en'     => '5.00',
		'remark_bn' => 'অসাধারণ (Outstanding)',
		'remark_en' => 'Outstanding',
	),
	array(
		'marks_bn'  => '৭০ - ৭৯',
		'marks_en'  => '70 - 79',
		'grade_bn'  => 'A',
		'grade_en'  => 'A',
		'gp_bn'     => '৪.০০',
		'gp_en'     => '4.00',
		'remark_bn' => 'চমৎকার (Excellent)',
		'remark_en' => 'Excellent',
	),
	array(
		'marks_bn'  => '৬০ - ৬৯',
		'marks_en'  => '60 - 69',
		'grade_bn'  => 'A-',
		'grade_en'  => 'A-',
		'gp_bn'     => '৩.৫০',
		'gp_en'     => '3.50',
		'remark_bn' => 'খুব ভালো (Very Good)',
		'remark_en' => 'Very Good',
	),
	array(
		'marks_bn'  => '৫০ - ৫৯',
		'marks_en'  => '50 - 59',
		'grade_bn'  => 'B',
		'grade_en'  => 'B',
		'gp_bn'     => '৩.০০',
		'gp_en'     => '3.00',
		'remark_bn' => 'ভালো (Good)',
		'remark_en' => 'Good',
	),
	array(
		'marks_bn'  => '৪০ - ৪৯',
		'marks_en'  => '40 - 49',
		'grade_bn'  => 'C',
		'grade_en'  => 'C',
		'gp_bn'     => '২.০০',
		'gp_en'     => '2.00',
		'remark_bn' => 'চলনসই (Satisfactory)',
		'remark_en' => 'Satisfactory',
	),
	array(
		'marks_bn'  => '৩৩ - ৩৯',
		'marks_en'  => '33 - 39',
		'grade_bn'  => 'D',
		'grade_en'  => 'D',
		'gp_bn'     => '১.০০',
		'gp_en'     => '1.00',
		'remark_bn' => 'উত্তীর্ণ (Pass)',
		'remark_en' => 'Pass',
	),
	array(
		'marks_bn'  => '০০ - ৩২',
		'marks_en'  => '00 - 32',
		'grade_bn'  => 'F',
		'grade_en'  => 'F',
		'gp_bn'     => '০.০০',
		'gp_en'     => '0.00',
		'remark_bn' => 'অকৃতকার্য (Fail)',
		'remark_en' => 'Fail',
	),
);

$rules_heading = '' !== $pick_er( $meta['rules_heading_bn'] ?? '', $meta['rules_heading_en'] ?? '' )
	? $pick_er( $meta['rules_heading_bn'] ?? '', $meta['rules_heading_en'] ?? '' )
	: $pick_er( 'পরীক্ষা সংক্রান্ত সাধারণ নিয়মাবলী', 'General Examination Rules' );

$rules_list = ! empty( $meta['rules'] ) && is_array( $meta['rules'] )
	? $meta['rules']
	: array(
		array(
			'bn' => 'পরীক্ষার হলে প্রতিটি শিক্ষার্থীকে অবশ্যই নির্দিষ্ট ইউনিফর্ম ও মূল প্রবেশপত্র (Admit Card) সাথে আনতে হবে।',
			'en' => 'Every student must bring the prescribed uniform and original Admit Card to the examination hall.',
		),
		array(
			'bn' => 'পরীক্ষা শুরুর অন্তত ১৫ মিনিট পূর্বে পরীক্ষার্থীদের নিজ নিজ আসনে বসতে হবে।',
			'en' => 'Examinees must take their seats at least 15 minutes before the examination begins.',
		),
		array(
			'bn' => 'সৃজনশীল, বহুদ্বিনির্বাচনী (MCQ) এবং ব্যবহারিক (Practical) খাতার প্রতিটিতে আলাদাভাবে পাস নম্বর (৩৩%) পেতে হবে।',
			'en' => 'Students must pass (33%) separately in Creative/Written, MCQ, and Practical components as applicable.',
		),
		array(
			'bn' => 'পরীক্ষার হলে কোনো ধরণের ডিজিটাল বা ইলেকট্রনিক ডিভাইস (স্মার্টওয়াচ, মোবাইল ফোন) বহন করা সম্পূর্ণ নিষিদ্ধ।',
			'en' => 'Carrying any digital or electronic device (such as smartwatches or mobile phones) into the exam hall is strictly prohibited.',
		),
		array(
			'bn' => 'কোনো পরীক্ষা অনিবার্য কারণে স্থগিত হলে তা পরবর্তী নোটিশের মাধ্যমে পুনরায় জানানো হবে।',
			'en' => 'If any examination is postponed due to unavoidable circumstances, the rescheduled date will be announced by notice.',
		),
	);

$default_banner_title = $pick_er( 'পরীক্ষা পদ্ধতি', 'Exam Rules' );
$default_banner_crumb = $pick_er( 'পরীক্ষা পদ্ধতি', 'Exam Rules' );
$home_label           = $pick_er( 'প্রথম পাতা', 'Home' );

$bc_settings = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $exam_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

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

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $exam_page_id, $default_banner_title, $default_banner_crumb );
} else {
	?>
	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-exam-rules-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php echo esc_html( $default_banner_title ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> <?php echo esc_html( $home_label ); ?>
				</a>
				<span>
					<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" class="dnt-breadcrumb-sep" aria-hidden="true">
						<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
					</svg>
				</span>
				<span class="dnt-breadcrumb-current"><?php echo esc_html( $default_banner_crumb ); ?></span>
			</div>
		</div>
	</section>
	<?php
}
?>

	<!-- ৫. মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: পরীক্ষা পদ্ধতি কন্টেন্ট -->
			<main class="dnt-page-content">
				<?php if ( '' !== $eval_heading ) : ?>
					<h2 class="dnt-section-heading"><i class="fa-solid fa-square-poll-vertical" aria-hidden="true"></i> <?php echo esc_html( $eval_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== $eval_intro ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $eval_intro ) ) ); ?>
					</p>
				<?php endif; ?>

				<!-- পরীক্ষার ধাপসমূহ -->
				<?php if ( ! empty( $steps_list ) ) : ?>
					<div class="dnt-exam-step-grid">
						<?php foreach ( $steps_list as $step ) : ?>
							<?php
							$s_title = $pick_er( $step['title_bn'] ?? '', $step['title_en'] ?? '' );
							$s_desc  = $pick_er( $step['desc_bn'] ?? '', $step['desc_en'] ?? '' );
							if ( '' === $s_title && '' === $s_desc ) {
								continue;
							}
							?>
							<div class="dnt-exam-card">
								<?php if ( '' !== $s_title ) : ?>
									<h4><?php echo esc_html( $s_title ); ?></h4>
								<?php endif; ?>
								<?php if ( '' !== $s_desc ) : ?>
									<p><?php echo wp_kses_post( nl2br( esc_html( $s_desc ) ) ); ?></p>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $grading_heading ) : ?>
					<h2 class="dnt-section-heading"><i class="fa-solid fa-table-list" aria-hidden="true"></i> <?php echo esc_html( $grading_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== $grading_intro ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $grading_intro ) ) ); ?>
					</p>
				<?php endif; ?>

				<!-- গ্রেডিং টেবিল -->
				<div class="dnt-table-wrapper">
					<table class="dnt-table">
						<thead>
							<tr>
								<th><?php echo esc_html( $col_marks ); ?></th>
								<th><?php echo esc_html( $col_grade ); ?></th>
								<th><?php echo esc_html( $col_gp ); ?></th>
								<th><?php echo esc_html( $col_remarks ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $grading_rows as $g_row ) : ?>
								<tr>
									<td><?php echo esc_html( $pick_er( $g_row['marks_bn'], $g_row['marks_en'] ) ); ?></td>
									<td><?php echo esc_html( $pick_er( $g_row['grade_bn'], $g_row['grade_en'] ) ); ?></td>
									<td><?php echo esc_html( $pick_er( $g_row['gp_bn'], $g_row['gp_en'] ) ); ?></td>
									<td><?php echo esc_html( $pick_er( $g_row['remark_bn'], $g_row['remark_en'] ) ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>

				<?php if ( '' !== $rules_heading ) : ?>
					<h2 class="dnt-section-heading"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i> <?php echo esc_html( $rules_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( ! empty( $rules_list ) ) : ?>
					<ul class="dnt-rule-list">
						<?php foreach ( $rules_list as $rule ) : ?>
							<?php $r_text = $pick_er( $rule['bn'] ?? '', $rule['en'] ?? '' ); ?>
							<?php if ( '' !== $r_text ) : ?>
								<li><i class="fa-solid fa-circle-chevron-right" aria-hidden="true"></i> <?php echo esc_html( $r_text ); ?></li>
							<?php endif; ?>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>