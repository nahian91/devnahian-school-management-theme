<?php
/**
 * Template Name: Template Admission Info.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$admission_metabox_file = get_template_directory() . '/inc/page-admission-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_admission_meta' ) && file_exists( $admission_metabox_file ) ) {
	require_once $admission_metabox_file;
}

$admission_page_id = get_queried_object_id();
if ( ! $admission_page_id ) {
	global $post;
	$admission_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_adm = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_admission_bilingual_val' ) ) {
		return devnahian_get_admission_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$meta = function_exists( 'devnahian_get_template_admission_meta' )
	? devnahian_get_template_admission_meta( $admission_page_id )
	: array();

$main_heading = '' !== $pick_adm( $meta['main_heading_bn'] ?? '', $meta['main_heading_en'] ?? '' )
	? $pick_adm( $meta['main_heading_bn'] ?? '', $meta['main_heading_en'] ?? '' )
	: $pick_adm( 'ভর্তি বিজ্ঞপ্তি – ২০২৭', 'Admission Notice – 2027' );

$intro_text = '' !== $pick_adm( $meta['intro_text_bn'] ?? '', $meta['intro_text_en'] ?? '' )
	? $pick_adm( $meta['intro_text_bn'] ?? '', $meta['intro_text_en'] ?? '' )
	: $pick_adm(
		'গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজ (Green Gems International School & College - GGISC)' . "\n" .
		'বঙ্গবীর রোড, দক্ষিণ সুরমা, সিলেট।' . "\n" .
		'ওয়েবসাইট: www.ggisc.org | মোবাইল: ০১৭৫৫৫৯২২৯৫' . "\n" .
		'Quality Education for Better Future.',
		'Green Gems International School & College (GGISC)' . "\n" .
		'Bangabir Road, South Surma, Sylhet.' . "\n" .
		'Website: www.ggisc.org | Mobile: 01755592295' . "\n" .
		'Quality Education for Better Future.'
	);

$notice_title = '' !== $pick_adm( $meta['notice_title_bn'] ?? '', $meta['notice_title_en'] ?? '' )
	? $pick_adm( $meta['notice_title_bn'] ?? '', $meta['notice_title_en'] ?? '' )
	: $pick_adm( '২০২৭ শিক্ষাবর্ষে ভর্তি চলছে!', 'Admissions Open for 2027 Session!' );

$notice_body = '' !== $pick_adm( $meta['notice_body_bn'] ?? '', $meta['notice_body_en'] ?? '' )
	? $pick_adm( $meta['notice_body_bn'] ?? '', $meta['notice_body_en'] ?? '' )
	: $pick_adm(
		'সম্মানিত অভিভাবকবৃন্দ, আসসালামু আলাইকুম ওয়া রাহমাতুল্লাহ।' . "\n" .
		'আপনার সন্তানের সুন্দর ভবিষ্যৎ, মানসম্মত শিক্ষা, নৈতিক মূল্যবোধ ও সৃজনশীল বিকাশ নিশ্চিত করতে গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজে ২০২৭ শিক্ষাবর্ষে প্লে গ্রুপ থেকে নবম শ্রেণি পর্যন্ত সীমিত আসনে ভর্তি কার্যক্রম শুরু হচ্ছে ১ নভেম্বর ২০২৬ থেকে। আমরা বিশ্বাস করি, প্রতিটি শিশুই পরিবারের কাছে অমূল্য আমানত। তাই শিক্ষার্থীদের নিরাপদ পরিবেশ, যত্নশীল পরিচর্যা, নিয়মিত পাঠদান, শৃঙ্খলা ও ব্যক্তিগত বিকাশে আমরা সর্বোচ্চ গুরুত্ব দিয়ে থাকি।',
		'Respected Guardians, Assalamu Alaikum Wa Rahmatullah.' . "\n" .
		'To ensure your child’s bright future, quality education, moral values, and creative growth, admissions for the 2027 academic session from Play Group to Class IX are open with limited seats starting from November 1, 2026. We treat every child as a precious trust and prioritize a safe, caring environment, regular classes, discipline, and personal development.'
	);

$classes_heading = '' !== $pick_adm( $meta['classes_heading_bn'] ?? '', $meta['classes_heading_en'] ?? '' )
	? $pick_adm( $meta['classes_heading_bn'] ?? '', $meta['classes_heading_en'] ?? '' )
	: $pick_adm( '১. ভর্তির শ্রেণিসমূহ', '1. Admission Classes' );

$classes_list = ! empty( $meta['classes'] ) && is_array( $meta['classes'] )
	? $meta['classes']
	: array(
		array(
			'icon'    => 'fa-solid fa-file-lines',
			'name_bn' => 'প্লে গ্রুপ',
			'name_en' => 'Play Group',
			'role_bn' => 'নতুন ভর্তি',
			'role_en' => 'New Admission',
			'desc_bn' => 'সীমিত আসনে ভর্তি চলছে।',
			'desc_en' => 'Admissions open with limited seats.',
		),
		array(
			'icon'    => 'fa-solid fa-chart-line',
			'name_bn' => 'কেজি',
			'name_en' => 'KG',
			'role_bn' => 'নতুন ভর্তি',
			'role_en' => 'New Admission',
			'desc_bn' => 'শ্রেণিভিত্তিক আসনসংখ্যা ও যোগ্যতা সাপেক্ষে।',
			'desc_en' => 'Subject to seat availability and eligibility.',
		),
		array(
			'icon'    => 'fa-solid fa-book-open',
			'name_bn' => 'প্রথম থেকে নবম শ্রেণি',
			'name_en' => 'Class I to IX',
			'role_bn' => 'নিয়মিত ভর্তি',
			'role_en' => 'Regular Admission',
			'desc_bn' => 'শ্রেণিভিত্তিক আসনসংখ্যা ও যোগ্যতা সাপেক্ষে।',
			'desc_en' => 'Subject to seat availability and eligibility.',
		),
	);

$docs_heading = '' !== $pick_adm( $meta['docs_heading_bn'] ?? '', $meta['docs_heading_en'] ?? '' )
	? $pick_adm( $meta['docs_heading_bn'] ?? '', $meta['docs_heading_en'] ?? '' )
	: $pick_adm( '২. ভর্তির জন্য প্রয়োজনীয় কাগজপত্র', '2. Required Documents for Admission' );

$docs_lead = '' !== $pick_adm( $meta['docs_lead_bn'] ?? '', $meta['docs_lead_en'] ?? '' )
	? $pick_adm( $meta['docs_lead_bn'] ?? '', $meta['docs_lead_en'] ?? '' )
	: $pick_adm(
		'ভর্তির আবেদনপত্র জমা দেওয়ার সময় নিম্নলিখিত কাগজপত্র সঙ্গে আনতে হবে:',
		'Please bring the following documents when submitting the admission application form:'
	);

$documents_list = ! empty( $meta['documents'] ) && is_array( $meta['documents'] )
	? $meta['documents']
	: array(
		array( 'bn' => 'শিক্ষার্থীর জন্মনিবন্ধন সনদের ফটোকপি।', 'en' => 'Photocopy of the student’s birth registration certificate.' ),
		array( 'bn' => 'শিক্ষার্থীর সাম্প্রতিক পাসপোর্ট সাইজের ২ কপি রঙিন ছবি।', 'en' => '2 recent passport-size color photographs of the student.' ),
		array( 'bn' => 'বাবা ও মায়ের জাতীয় পরিচয়পত্রের ফটোকপি (১ কপি করে)।', 'en' => 'Photocopies of both parents’ NID cards (1 copy each).' ),
		array( 'bn' => 'পূর্ববর্তী বিদ্যালয়ের সর্বশেষ পরীক্ষার ফলাফল বা রিপোর্ট কার্ড (প্রযোজ্য ক্ষেত্রে)।', 'en' => 'Latest exam result or report card from the previous school (if applicable).' ),
		array( 'bn' => 'পূর্ববর্তী বিদ্যালয়ের ছাড়পত্র বা ট্রান্সফার সার্টিফিকেট / TC (প্রযোজ্য ক্ষেত্রে)।', 'en' => 'Transfer Certificate / TC from the previous school (if applicable).' ),
		array( 'bn' => 'পূর্ববর্তী শ্রেণির প্রাসঙ্গিক একাডেমিক কাগজপত্র (প্রযোজ্য ক্ষেত্রে)।', 'en' => 'Relevant academic records from the previous class (if applicable).' ),
		array( 'bn' => 'অভিভাবকের সচল মোবাইল নম্বর ও বর্তমান ঠিকানা।', 'en' => 'Active mobile number and current address of the guardian.' ),
		array( 'bn' => 'পূরণকৃত ভর্তি আবেদনপত্র।', 'en' => 'Completed admission application form.' ),
	);

$warning_text = '' !== $pick_adm( $meta['warning_text_bn'] ?? '', $meta['warning_text_en'] ?? '' )
	? $pick_adm( $meta['warning_text_bn'] ?? '', $meta['warning_text_en'] ?? '' )
	: $pick_adm(
		'বিশেষ দ্রষ্টব্য: প্লে ও কেজি শ্রেণিতে নতুন ভর্তির ক্ষেত্রে পূর্ববর্তী বিদ্যালয়ের ছাড়পত্র বা রিপোর্ট কার্ড প্রযোজ্য নয়। তবে অন্য বিদ্যালয় থেকে আগত শিক্ষার্থীদের ক্ষেত্রে প্রয়োজনীয় কাগজপত্র যাচাই করা হবে।',
		'Special Note: Previous school transfer certificates or report cards are not required for new admissions into Play and KG. However, required documents will be verified for students transferring from other schools.'
	);

$guides_heading = '' !== $pick_adm( $meta['guides_heading_bn'] ?? '', $meta['guides_heading_en'] ?? '' )
	? $pick_adm( $meta['guides_heading_bn'] ?? '', $meta['guides_heading_en'] ?? '' )
	: $pick_adm( '৩. ছবি ও কাগজপত্র সম্পর্কে নির্দেশনা', '3. Photo & Document Guidelines' );

$guidelines_list = ! empty( $meta['guidelines'] ) && is_array( $meta['guidelines'] )
	? $meta['guidelines']
	: array(
		array( 'bn' => 'ছবি অবশ্যই সাম্প্রতিক, পরিষ্কার ও রঙিন হতে হবে।', 'en' => 'Photographs must be recent, clear, and in color.' ),
		array( 'bn' => 'জন্মনিবন্ধন ও অন্যান্য সনদের ফটোকপি সম্পূর্ণ স্পষ্ট হতে হবে।', 'en' => 'Photocopies of birth certificates and other documents must be clearly legible.' ),
		array( 'bn' => 'মূল কাগজপত্র যাচাইয়ের প্রয়োজনে সঙ্গে রাখতে হবে।', 'en' => 'Original documents should be carried for verification when required.' ),
	);

$default_banner_title = $pick_adm( 'ভর্তি তথ্য', 'Admission Info' );
$default_banner_crumb = $pick_adm( 'ভর্তি তথ্য', 'Admission Info' );
$home_label           = $pick_adm( 'প্রথম পাতা', 'Home' );

$bc_settings = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $admission_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

$admission_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$admission_inline_css = sprintf(
	'.dnt-admission-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-current{color:#d1d5db;}
	.dnt-intro-box{margin-bottom:25px;}
	.dnt-intro-text{margin-bottom:10px;line-height:1.7;}
	.dnt-notice-alert{display:flex;align-items:flex-start;gap:12px;border-radius:4px;}
	.dnt-notice-primary{margin-bottom:30px;padding:20px;background:#f8f9fa;border-left:4px solid #0d6efd;}
	.dnt-notice-primary .dnt-notice-icon{flex-shrink:0;margin-top:2px;color:#0d6efd;}
	.dnt-notice-title{display:block;margin-bottom:5px;font-size:1.1em;}
	.dnt-notice-warning{margin-top:20px;padding:15px;background:#fff3cd;border-left:4px solid #ffc107;color:#856404;}
	.dnt-notice-warning .dnt-notice-icon{flex-shrink:0;margin-top:2px;color:#856404;}
	.dnt-section-spaced{margin-top:40px;}
	.dnt-lead-note{margin-bottom:15px;}
	.dnt-doc-list li{display:flex;align-items:flex-start;gap:8px;margin-bottom:10px;}
	.dnt-doc-list .dnt-icon-sm{flex-shrink:0;margin-top:4px;}
	.dnt-gb-img i{font-size:32px;}',
	$admission_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $admission_inline_css );

$admission_inline_js = "document.addEventListener('DOMContentLoaded',function(){var cards=document.querySelectorAll('.dnt-gb-card');cards.forEach(function(card){card.addEventListener('click',function(){cards.forEach(function(item){item.classList.remove('is-selected');});card.classList.add('is-selected');});});});";
wp_add_inline_script( 'devnahian-main', $admission_inline_js );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $admission_page_id, $default_banner_title, $default_banner_crumb );
} else {
	?>
	<!-- পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-admission-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php echo esc_html( $default_banner_title ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> <?php echo esc_html( $home_label ); ?>
				</a>
				<span>
					<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" style="opacity:0.7;" aria-hidden="true">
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

	<!-- মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- বাম পাশ: ভর্তি সংক্রান্ত মূল কন্টেন্ট -->
			<main class="dnt-page-content">

				<!-- মূল শিরোনাম -->
				<?php if ( '' !== $main_heading ) : ?>
					<h2 class="dnt-section-heading">
						<svg class="dnt-icon dnt-icon-lg dnt-text-primary" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="M12 18v-6"/><path d="m9 15 3 3 3-3"/></svg>
						<?php echo esc_html( $main_heading ); ?>
					</h2>
				<?php endif; ?>

				<!-- প্রতিষ্ঠান পরিচিতি -->
				<?php if ( '' !== $intro_text ) : ?>
					<div class="dnt-intro-box">
						<p class="dnt-intro-text">
							<?php echo wp_kses_post( nl2br( esc_html( $intro_text ) ) ); ?>
						</p>
					</div>
				<?php endif; ?>

				<!-- জরুরি নোটিশ / ঘোষণা অ্যালার্ট -->
				<?php if ( '' !== $notice_title || '' !== $notice_body ) : ?>
					<div class="dnt-notice-alert dnt-notice-primary">
						<svg class="dnt-icon dnt-icon-md dnt-notice-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
						<div>
							<?php if ( '' !== $notice_title ) : ?>
								<strong class="dnt-notice-title"><?php echo esc_html( $notice_title ); ?></strong>
							<?php endif; ?>
							<?php if ( '' !== $notice_body ) : ?>
								<?php echo wp_kses_post( nl2br( esc_html( $notice_body ) ) ); ?>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>

				<!-- ১. ভর্তির শ্রেণিসমূহ -->
				<?php if ( '' !== $classes_heading || ! empty( $classes_list ) ) : ?>
					<?php if ( '' !== $classes_heading ) : ?>
						<h3 class="dnt-gb-category-title"><?php echo esc_html( $classes_heading ); ?></h3>
					<?php endif; ?>

					<?php if ( ! empty( $classes_list ) ) : ?>
						<div class="dnt-gb-grid">
							<?php foreach ( $classes_list as $cls ) : ?>
								<?php
								$c_name = $pick_adm( $cls['name_bn'] ?? '', $cls['name_en'] ?? '' );
								$c_role = $pick_adm( $cls['role_bn'] ?? '', $cls['role_en'] ?? '' );
								$c_desc = $pick_adm( $cls['desc_bn'] ?? '', $cls['desc_en'] ?? '' );
								$c_icon = ! empty( $cls['icon'] ) ? (string) $cls['icon'] : 'fa-solid fa-graduation-cap';
								if ( '' === $c_name && '' === $c_role && '' === $c_desc ) {
									continue;
								}
								?>
								<div class="dnt-gb-card">
									<div class="dnt-gb-img">
										<i class="<?php echo esc_attr( $c_icon ); ?>" aria-hidden="true"></i>
									</div>
									<?php if ( '' !== $c_name ) : ?>
										<div class="dnt-gb-name"><?php echo esc_html( $c_name ); ?></div>
									<?php endif; ?>
									<?php if ( '' !== $c_role ) : ?>
										<div class="dnt-gb-role"><?php echo esc_html( $c_role ); ?></div>
									<?php endif; ?>
									<?php if ( '' !== $c_desc ) : ?>
										<div class="dnt-gb-desc"><?php echo esc_html( $c_desc ); ?></div>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				<?php endif; ?>

				<!-- ২. ভর্তির জন্য প্রয়োজনীয় কাগজপত্র -->
				<?php if ( '' !== $docs_heading || '' !== $docs_lead || ! empty( $documents_list ) ) : ?>
					<?php if ( '' !== $docs_heading ) : ?>
						<h3 class="dnt-gb-category-title dnt-section-spaced"><?php echo esc_html( $docs_heading ); ?></h3>
					<?php endif; ?>
					<?php if ( '' !== $docs_lead ) : ?>
						<p class="dnt-lead-note"><?php echo esc_html( $docs_lead ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $documents_list ) ) : ?>
						<ul class="dnt-doc-list">
							<?php foreach ( $documents_list as $doc ) : ?>
								<?php $d_text = $pick_adm( $doc['bn'] ?? '', $doc['en'] ?? '' ); ?>
								<?php if ( '' !== $d_text ) : ?>
									<li>
										<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
										<span><?php echo esc_html( $d_text ); ?></span>
									</li>
								<?php endif; ?>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				<?php endif; ?>

				<!-- বিশেষ দ্রষ্টব্য -->
				<?php if ( '' !== $warning_text ) : ?>
					<div class="dnt-notice-alert dnt-notice-warning">
						<svg class="dnt-icon dnt-icon-md dnt-notice-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
						<div>
							<?php echo wp_kses_post( nl2br( esc_html( $warning_text ) ) ); ?>
						</div>
					</div>
				<?php endif; ?>

				<!-- ৩. ছবি ও কাগজপত্র সম্পর্কে নির্দেশনা -->
				<?php if ( '' !== $guides_heading || ! empty( $guidelines_list ) ) : ?>
					<?php if ( '' !== $guides_heading ) : ?>
						<h3 class="dnt-gb-category-title dnt-section-spaced"><?php echo esc_html( $guides_heading ); ?></h3>
					<?php endif; ?>
					<?php if ( ! empty( $guidelines_list ) ) : ?>
						<ul class="dnt-doc-list">
							<?php foreach ( $guidelines_list as $guide ) : ?>
								<?php $g_text = $pick_adm( $guide['bn'] ?? '', $guide['en'] ?? '' ); ?>
								<?php if ( '' !== $g_text ) : ?>
									<li>
										<svg class="dnt-icon dnt-icon-sm dnt-text-primary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
										<span><?php echo esc_html( $g_text ); ?></span>
									</li>
								<?php endif; ?>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				<?php endif; ?>

			</main>

			<?php get_sidebar(); ?>
		</div>
	</section>

<?php get_footer(); ?>