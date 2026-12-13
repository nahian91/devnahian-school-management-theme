<?php
/**
 * Template Name: Template Rules
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rules_metabox_file = get_template_directory() . '/inc/page-rules-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_rules_meta' ) && file_exists( $rules_metabox_file ) ) {
	require_once $rules_metabox_file;
}

$rules_page_id = get_queried_object_id();
if ( ! $rules_page_id ) {
	global $post;
	$rules_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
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

$pick_rl = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_rules_bilingual_val' ) ) {
		return devnahian_get_rules_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$meta = function_exists( 'devnahian_get_template_rules_meta' )
	? devnahian_get_template_rules_meta( $rules_page_id )
	: array();

$intro_heading = '' !== $pick_rl( $meta['intro_heading_bn'] ?? '', $meta['intro_heading_en'] ?? '' )
	? $pick_rl( $meta['intro_heading_bn'] ?? '', $meta['intro_heading_en'] ?? '' )
	: $pick_rl( 'সাধারণ আচরণবিধি ও শৃঙ্খলা', 'Code of Conduct & Discipline' );

$default_intro_bn = sprintf(
	/* translators: %s: School Name in Bangla */
	'%s-এর সকল শিক্ষার্থীকে প্রতিষ্ঠানের গৌরব ও ঐতিহ্য বজায় রাখার জন্য নির্দিষ্ট শৃঙ্খলা ও নিয়মাবলী কঠোরভাবে মেনে চলতে হবে। নৈতিকতা, সদ্ব্যবহার এবং নিষ্ঠা আমাদের মূল চালিকাশক্তি। বিদ্যালয়ে শৃঙ্খলাভঙ্গকারী যেকোনো কর্মকাণ্ডের জন্য প্রাতিষ্ঠানিক ব্যবস্থা গ্রহণ করা হতে পারে।',
	$active_school_name
);

$default_intro_en = sprintf(
	/* translators: %s: School Name in English */
	'All students of %s must strictly follow the prescribed discipline and rules to uphold the prestige and tradition of the institution. Morality, good conduct, and dedication are our core values, and institutional measures may be taken against any breach of discipline.',
	$active_school_name
);

$intro_text = '' !== $pick_rl( $meta['intro_text_bn'] ?? '', $meta['intro_text_en'] ?? '' )
	? $pick_rl( $meta['intro_text_bn'] ?? '', $meta['intro_text_en'] ?? '' )
	: $pick_rl( $default_intro_bn, $default_intro_en );

$rule_blocks = ! empty( $meta['rule_blocks'] ) && is_array( $meta['rule_blocks'] )
	? $meta['rule_blocks']
	: array(
		array(
			'icon'     => 'fa-solid fa-clock',
			'title_bn' => '১. সময়ানুবর্তিতা ও উপস্থিতি',
			'title_en' => '1. Punctuality & Attendance',
			'points'   => array(
				array(
					'bn' => 'প্রতিটি শিক্ষার্থীকে দৈনিক সমাবেশ (Assembly) শুরু হওয়ার অন্তত ১৫ মিনিট পূর্বে বিদ্যালয় প্রাঙ্গণে উপস্থিত হতে হবে।',
					'en' => 'Every student must arrive on the school campus at least 15 minutes before the daily assembly begins.',
				),
				array(
					'bn' => 'শ্রেণীকক্ষে দৈনিক ন্যূনতম ৭৫% উপস্থিতি বাধ্যতামূলক। কোনো কারণে উপস্থিত হতে না পারলে অভিভাবকের স্বাক্ষরযুক্ত ছুটির আবেদনপত্র জমা দিতে হবে।',
					'en' => 'A minimum of 75% daily classroom attendance is mandatory. A leave application signed by a guardian must be submitted if unable to attend.',
				),
				array(
					'bn' => 'টানা ৩ দিনের বেশি অনুপস্থিত থাকলে যথাযথ চিকিৎসকের সনদ বা অভিভাবকের সশরীরে যৌক্তিক কারণ ব্যাখ্যা করা প্রয়োজন।',
					'en' => 'If absent for more than 3 consecutive days, a valid medical certificate or an in-person explanation from the guardian is required.',
				),
			),
		),
		array(
			'icon'     => 'fa-solid fa-shirt',
			'title_bn' => '২. পোশাক বিধি ও পরিষ্কার-পরিচ্ছন্নতা',
			'title_en' => '2. Dress Code & Cleanliness',
			'points'   => array(
				array(
					'bn' => 'সকল শিক্ষার্থীকে নির্ধারিত ও মার্জিত স্কুল ইউনিফর্ম পরিধান করে আসতে হবে। অপরিষ্কার বা অসম্পূর্ণ ইউনিফর্ম গ্রহণযোগ্য নয়।',
					'en' => 'All students must wear the prescribed, neat school uniform. Unclean or incomplete uniforms are not acceptable.',
				),
				array(
					'bn' => 'প্রতিষ্ঠানের আইডি কার্ড (Identity Card) সর্বদা গলায় বা ইউনিফর্মের বুক পকেটে দৃশ্যমান রাখতে হবে।',
					'en' => 'The student Identity Card must always be worn visibly around the neck or on the chest pocket of the uniform.',
				),
				array(
					'bn' => 'চুল সবসময় পরিপাটি এবং ছেলেদের ক্ষেত্রে ছোট রাখতে হবে। কোনো ধরনের অলংকার বা জমকালো মেকআপ ক্লাসে ব্যবহার করা যাবে না।',
					'en' => 'Hair must always be kept neat and trimmed short for boys. Jewelry or heavy makeup is not permitted in class.',
				),
			),
		),
		array(
			'icon'     => 'fa-solid fa-chalkboard-user',
			'title_bn' => '৩. শ্রেণী কক্ষ ও পরীক্ষা সংক্রান্ত নিয়ম',
			'title_en' => '3. Classroom & Examination Rules',
			'points'   => array(
				array(
					'bn' => 'শ্রেণীকক্ষে শিক্ষকের উপস্থিতিতে বা অনুপস্থিতিতে শান্ত ও সুশৃঙ্খল পরিবেশ বজায় রাখা আবশ্যক।',
					'en' => 'A calm and disciplined environment must be maintained in the classroom whether a teacher is present or not.',
				),
				array(
					'bn' => 'পরীক্ষা চলাকালীন যেকোনো ধরণের অসদুপায় অবলম্বন বা নকল করা কঠোরভাবে নিষিদ্ধ। এমন কাজের জন্য তাৎক্ষণিক বহিষ্কারের নিয়ম রয়েছে।',
					'en' => 'Any form of unfair means or cheating during examinations is strictly prohibited and may result in immediate expulsion.',
				),
				array(
					'bn' => 'বিদ্যালয়ের ডেস্ক, বেঞ্চ, বোর্ড বা দেয়ালের কোনো ক্ষতিসাধন করা যাবে না। এমন ক্ষতি হলে ক্ষতিপূরণ আদায় করা হবে।',
					'en' => 'No damage may be caused to school desks, benches, boards, or walls; compensation will be charged for any damage.',
				),
			),
		),
	);

$warning_title = '' !== $pick_rl( $meta['warning_title_bn'] ?? '', $meta['warning_title_en'] ?? '' )
	? $pick_rl( $meta['warning_title_bn'] ?? '', $meta['warning_title_en'] ?? '' )
	: $pick_rl( 'বিশেষ মোবাইল ও ইলেকট্রনিক ডিভাইস নিষেধাজ্ঞা', 'Special Mobile & Electronic Device Prohibition' );

$warning_text = '' !== $pick_rl( $meta['warning_text_bn'] ?? '', $meta['warning_text_en'] ?? '' )
	? $pick_rl( $meta['warning_text_bn'] ?? '', $meta['warning_text_en'] ?? '' )
	: $pick_rl(
		'বিদ্যালয় চলাকালীন শিক্ষার্থীদের স্মার্টফোন বা কোনো ধরনের ক্যামেরা এবং ইলেকট্রনিক বিনোদন সামগ্রী বহন করা সম্পূর্ণ নিষিদ্ধ। বিশেষ প্রয়োজনে সাধারণ বাটন ফোন আনা গেলেও তা শ্রেণী চলাকালীন সম্পূর্ণ বন্ধ রাখতে হবে। নিষেধাজ্ঞা অমান্য করলে উক্ত ডিভাইস বাজেয়াপ্ত করা হবে এবং অভিভাবকের উপস্থিতিতে জরিমানা সাপেক্ষে ফেরত দেওয়া হবে।',
		'Carrying smartphones, cameras, or electronic entertainment devices during school hours is strictly prohibited. If a basic feature phone is brought for special necessity, it must remain switched off during classes; violating this rule may lead to confiscation of the device.'
	);

$default_banner_title = $pick_rl( 'নিয়ম ও বিধিমালা', 'Rules & Regulations' );
$default_banner_crumb = $pick_rl( 'নিয়ম ও বিধিমালা', 'Rules & Regulations' );
$home_label           = $pick_rl( 'প্রথম পাতা', 'Home' );

$bc_settings = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $rules_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

$rules_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$rules_inline_css = sprintf(
	'.dnt-rules-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}',
	$rules_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $rules_inline_css );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $rules_page_id, $default_banner_title, $default_banner_crumb );
} else {
	?>
	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-rules-banner">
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

	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">
				<?php if ( '' !== $intro_heading ) : ?>
					<h2 class="dnt-section-heading"><i class="fa-solid fa-gavel" aria-hidden="true"></i> <?php echo esc_html( $intro_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== $intro_text ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $intro_text ) ) ); ?>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $rule_blocks ) ) : ?>
					<?php foreach ( $rule_blocks as $blk ) : ?>
						<?php
						$b_title  = $pick_rl( $blk['title_bn'] ?? '', $blk['title_en'] ?? '' );
						$b_icon   = ! empty( $blk['icon'] ) ? (string) $blk['icon'] : 'fa-solid fa-clock';
						$b_points = ! empty( $blk['points'] ) && is_array( $blk['points'] ) ? $blk['points'] : array();
						if ( '' === $b_title && empty( $b_points ) ) {
							continue;
						}
						?>
						<div class="dnt-rule-block">
							<?php if ( '' !== $b_title ) : ?>
								<div class="dnt-rule-block-header">
									<i class="<?php echo esc_attr( $b_icon ); ?>" aria-hidden="true"></i>
									<span><?php echo esc_html( $b_title ); ?></span>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $b_points ) ) : ?>
								<ul>
									<?php foreach ( $b_points as $pt ) : ?>
										<?php $pt_text = $pick_rl( $pt['bn'] ?? '', $pt['en'] ?? '' ); ?>
										<?php if ( '' !== $pt_text ) : ?>
											<li><?php echo wp_kses_post( nl2br( esc_html( $pt_text ) ) ); ?></li>
										<?php endif; ?>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>

				<?php if ( '' !== $warning_title || '' !== $warning_text ) : ?>
					<div class="dnt-warning-block">
						<?php if ( '' !== $warning_title ) : ?>
							<h4><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <?php echo esc_html( $warning_title ); ?></h4>
						<?php endif; ?>
						<?php if ( '' !== $warning_text ) : ?>
							<p>
								<?php echo wp_kses_post( nl2br( esc_html( $warning_text ) ) ); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>