<?php
/**
 * Template Name: Template Extra Curricullam.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$extra_metabox_file = get_template_directory() . '/inc/page-extra-curricullam-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_extra_meta' ) && file_exists( $extra_metabox_file ) ) {
	require_once $extra_metabox_file;
}

$extra_page_id = get_queried_object_id();
if ( ! $extra_page_id ) {
	global $post;
	$extra_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_ec = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_extra_bilingual_val' ) ) {
		return devnahian_get_extra_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$meta = function_exists( 'devnahian_get_template_extra_meta' )
	? devnahian_get_template_extra_meta( $extra_page_id )
	: array();

$main_heading = '' !== $pick_ec( $meta['main_heading_bn'] ?? '', $meta['main_heading_en'] ?? '' )
	? $pick_ec( $meta['main_heading_bn'] ?? '', $meta['main_heading_en'] ?? '' )
	: $pick_ec( 'সামগ্রিক বিকাশে সহ-শিক্ষা কার্যক্রম', 'Co-Curricular Activities for Holistic Growth' );

$intro_text = '' !== $pick_ec( $meta['intro_text_bn'] ?? '', $meta['intro_text_en'] ?? '' )
	? $pick_ec( $meta['intro_text_bn'] ?? '', $meta['intro_text_en'] ?? '' )
	: $pick_ec(
		'Green Gems International School & College-এ আমরা বিশ্বাস করি, প্রকৃত শিক্ষা শুধু শ্রেণিকক্ষের চার দেয়ালের মাঝে সীমাবদ্ধ নয়। শিক্ষার্থীদের আত্মবিশ্বাস, নেতৃত্ব এবং সৃজনশীলতা বৃদ্ধির লক্ষ্যে আমরা বিভিন্ন ধরণের সহ-শিক্ষা কার্যক্রম পরিচালনা করি। নিচে আমাদের ক্লাবসমূহের বিস্তারিত কার্যক্রম তুলে ধরা হলো।',
		'At Green Gems International School & College, we believe true education goes beyond classroom walls. We run diverse co-curricular activities to build confidence, leadership, and creativity among students. Below are the details of our active clubs, annual events, and achievements.'
	);

$clubs_heading = '' !== $pick_ec( $meta['clubs_heading_bn'] ?? '', $meta['clubs_heading_en'] ?? '' )
	? $pick_ec( $meta['clubs_heading_bn'] ?? '', $meta['clubs_heading_en'] ?? '' )
	: $pick_ec( 'সক্রিয় ক্লাবসমূহ', 'Active Clubs' );

$clubs_list = ! empty( $meta['clubs'] ) && is_array( $meta['clubs'] )
	? $meta['clubs']
	: array(
		array(
			'icon'    => 'fa-solid fa-flask-vial',
			'name_bn' => 'সায়েন্স ক্লাব',
			'name_en' => 'Science Club',
			'desc_bn' => 'বিজ্ঞান মেলা, প্রজেক্ট প্রদর্শনী ও উদ্ভাবনী গবেষণায় হাতে-কলমে শিক্ষা।',
			'desc_en' => 'Hands-on learning through science fairs, project showcases, and innovative research.',
		),
		array(
			'icon'    => 'fa-solid fa-pen-nib',
			'name_bn' => 'ডিবেটিং ক্লাব',
			'name_en' => 'Debating Club',
			'desc_bn' => 'যুক্তিবিদ্যা, পাবলিক স্পিকিং ও সমালোচনামূলক চিন্তাশক্তি বিকাশে প্রশিক্ষণ।',
			'desc_en' => 'Training in logic, public speaking, and critical thinking skills.',
		),
		array(
			'icon'    => 'fa-solid fa-camera',
			'name_bn' => 'ফটো ও মিডিয়া ক্লাব',
			'name_en' => 'Photo & Media Club',
			'desc_bn' => 'ফটোগ্রাফি ওয়ার্কশপ, সিনেমাটিক ভিডিও এডিটিং ও ডিজিটাল মিডিয়া ক্যাম্পেইন।',
			'desc_en' => 'Photography workshops, video editing, and creative digital media activities.',
		),
	);

$events_heading = '' !== $pick_ec( $meta['events_heading_bn'] ?? '', $meta['events_heading_en'] ?? '' )
	? $pick_ec( $meta['events_heading_bn'] ?? '', $meta['events_heading_en'] ?? '' )
	: $pick_ec( 'বার্ষিক ইভেন্ট ক্যালেন্ডার (২০২৬)', 'Annual Event Calendar (2026)' );

$col_event = $pick_ec( 'ইভেন্টের নাম', 'Event Name' );
$col_time  = $pick_ec( 'সময়কাল', 'Schedule' );
$col_part  = $pick_ec( 'অংশগ্রহণকারী', 'Participants' );

$events_list = ! empty( $meta['events'] ) && is_array( $meta['events'] )
	? $meta['events']
	: array(
		array(
			'name_bn'   => 'বার্ষিক ক্রীড়া প্রতিযোগিতা',
			'name_en'   => 'Annual Sports Competition',
			'time_bn'   => 'জানুয়ারি, ২০২৬',
			'time_en'   => 'January, 2026',
			'part_bn'   => 'সকল শিক্ষার্থী',
			'part_en'   => 'All Students',
			'highlight' => '0',
		),
		array(
			'name_bn'   => 'বিজ্ঞান মেলা ও কুইজ',
			'name_en'   => 'Science Fair & Quiz',
			'time_bn'   => 'মে, ২০২৬',
			'time_en'   => 'May, 2026',
			'part_bn'   => '৬ষ্ঠ-দ্বাদশ শ্রেণি',
			'part_en'   => 'Class VI - XII',
			'highlight' => '0',
		),
		array(
			'name_bn'   => 'আন্তঃস্কুল বিতর্ক উৎসব',
			'name_en'   => 'Inter-School Debate Festival',
			'time_bn'   => 'আগস্ট, ২০২৬',
			'time_en'   => 'August, 2026',
			'part_bn'   => 'নির্বাচিত বিতার্কিক',
			'part_en'   => 'Selected Debaters',
			'highlight' => '1',
		),
		array(
			'name_bn'   => 'সাংস্কৃতিক সন্ধ্যা',
			'name_en'   => 'Cultural Evening',
			'time_bn'   => 'নভেম্বর, ২০২৬',
			'time_en'   => 'November, 2026',
			'part_bn'   => 'সকল শিক্ষার্থী',
			'part_en'   => 'All Students',
			'highlight' => '0',
		),
	);

$ach_heading = '' !== $pick_ec( $meta['ach_heading_bn'] ?? '', $meta['ach_heading_en'] ?? '' )
	? $pick_ec( $meta['ach_heading_bn'] ?? '', $meta['ach_heading_en'] ?? '' )
	: $pick_ec( 'সাফল্যের সংক্ষিপ্ত ঝলক', 'Highlights of Achievements' );

$ach_intro = '' !== $pick_ec( $meta['ach_intro_bn'] ?? '', $meta['ach_intro_en'] ?? '' )
	? $pick_ec( $meta['ach_intro_bn'] ?? '', $meta['ach_intro_en'] ?? '' )
	: $pick_ec(
		'আমাদের শিক্ষার্থীরা গত কয়েক বছরে বিভিন্ন জাতীয় ও আঞ্চলিক প্রতিযোগিতায় উজ্জ্বল সাফল্য অর্জন করেছে:',
		'Over the past years, our students have achieved notable recognition in regional and national competitions:'
	);

$achievements_list = ! empty( $meta['achievements'] ) && is_array( $meta['achievements'] )
	? $meta['achievements']
	: array(
		array(
			'icon'     => 'fa-solid fa-award',
			'title_bn' => 'জাতীয় বিজ্ঞান অলিম্পিয়াড',
			'title_en' => 'National Science Olympiad',
			'desc_bn'  => 'জেলা পর্যায়ে শ্রেষ্ঠ স্কুল হিসেবে রানার্স-আপ হওয়ার গৌরব অর্জন করেছে আমাদের সায়েন্স ক্লাব টিম।',
			'desc_en'  => 'Our Science Club team achieved runners-up recognition at the district level.',
		),
		array(
			'icon'     => 'fa-solid fa-trophy',
			'title_bn' => 'স্কাউট মেডেল',
			'title_en' => 'Scout Award & Recognition',
			'desc_bn'  => 'আমাদের ৪ জন স্কাউট সদস্য প্রেসিডেন্ট স্কাউট অ্যাওয়ার্ড প্রাপ্তি নিশ্চিত করেছে চলতি বছর।',
			'desc_en'  => 'Our scout members earned prestigious recognition for outstanding scouting activities.',
		),
	);

$default_banner_title = $pick_ec( 'কো-কারিকুলার এক্টিভিটিস', 'Extra Curricullam' );
$default_banner_crumb = $pick_ec( 'কো-কারিকুলার এক্টিভিটিস', 'Extra Curricullam' );
$home_label           = $pick_ec( 'প্রথম পাতা', 'Home' );

$bc_settings = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $extra_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

$extra_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$extra_inline_css = sprintf(
	'.dnt-extra-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:#d1d5db;}
	.dnt-gb-card{cursor:pointer;transition:transform 0.2s ease,box-shadow 0.2s ease;}
	.dnt-gb-card.is-selected{transform:translateY(-2px);box-shadow:0 6px 18px rgba(0,0,0,0.08);}
	.dnt-routine-table tbody tr{cursor:pointer;transition:background-color 0.2s ease;}
	.dnt-routine-table tbody tr.is-selected{background-color:#eff6ff;}
	.dnt-routine-table tbody tr.dnt-row-highlight.is-selected{background-color:#dbeafe;}
	.dnt-gb-img i{font-size:32px;}
	.dnt-timeline-icon i{font-size:15px;}',
	$extra_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $extra_inline_css );

$extra_inline_js = "document.addEventListener('DOMContentLoaded',function(){var cards=document.querySelectorAll('.dnt-gb-card');cards.forEach(function(card){card.addEventListener('click',function(){cards.forEach(function(item){item.classList.remove('is-selected');});card.classList.add('is-selected');});});var rows=document.querySelectorAll('.dnt-routine-table tbody tr');rows.forEach(function(row){row.addEventListener('click',function(){rows.forEach(function(item){item.classList.remove('is-selected');});row.classList.add('is-selected');});});});";
wp_add_inline_script( 'devnahian-main', $extra_inline_js );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $extra_page_id, $default_banner_title, $default_banner_crumb );
} else {
	?>
	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-extra-banner">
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

			<main class="dnt-page-content">
				<?php if ( '' !== $main_heading ) : ?>
					<h2 class="dnt-section-heading">
						<svg class="dnt-icon dnt-icon-lg dnt-text-primary" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
						<?php echo esc_html( $main_heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( '' !== $intro_text ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $intro_text ) ) ); ?>
					</p>
				<?php endif; ?>

				<!-- ক্লাবসমূহের কার্ড -->
				<?php if ( '' !== $clubs_heading || ! empty( $clubs_list ) ) : ?>
					<?php if ( '' !== $clubs_heading ) : ?>
						<h3 class="dnt-gb-category-title"><?php echo esc_html( $clubs_heading ); ?></h3>
					<?php endif; ?>

					<?php if ( ! empty( $clubs_list ) ) : ?>
						<div class="dnt-gb-grid">
							<?php foreach ( $clubs_list as $club ) : ?>
								<?php
								$c_name = $pick_ec( $club['name_bn'] ?? '', $club['name_en'] ?? '' );
								$c_desc = $pick_ec( $club['desc_bn'] ?? '', $club['desc_en'] ?? '' );
								$c_icon = ! empty( $club['icon'] ) ? (string) $club['icon'] : 'fa-solid fa-flask-vial';
								if ( '' === $c_name && '' === $c_desc ) {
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
									<?php if ( '' !== $c_desc ) : ?>
										<div class="dnt-gb-desc"><?php echo wp_kses_post( nl2br( esc_html( $c_desc ) ) ); ?></div>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				<?php endif; ?>

				<!-- বার্ষিক ইভেন্ট টেবিল -->
				<?php if ( '' !== $events_heading || ! empty( $events_list ) ) : ?>
					<?php if ( '' !== $events_heading ) : ?>
						<h3 class="dnt-gb-category-title"><?php echo esc_html( $events_heading ); ?></h3>
					<?php endif; ?>

					<?php if ( ! empty( $events_list ) ) : ?>
						<div class="dnt-routine-table-wrapper">
							<table class="dnt-routine-table">
								<thead>
									<tr>
										<th><?php echo esc_html( $col_event ); ?></th>
										<th><?php echo esc_html( $col_time ); ?></th>
										<th><?php echo esc_html( $col_part ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $events_list as $ev ) : ?>
										<?php
										$e_name = $pick_ec( $ev['name_bn'] ?? '', $ev['name_en'] ?? '' );
										$e_time = $pick_ec( $ev['time_bn'] ?? '', $ev['time_en'] ?? '' );
										$e_part = $pick_ec( $ev['part_bn'] ?? '', $ev['part_en'] ?? '' );
										$is_hi  = ! empty( $ev['highlight'] ) && '1' === (string) $ev['highlight'];
										if ( '' === $e_name && '' === $e_time && '' === $e_part ) {
											continue;
										}
										?>
										<tr<?php echo $is_hi ? ' class="dnt-row-highlight"' : ''; ?>>
											<td><?php echo esc_html( $e_name ); ?></td>
											<td><?php echo esc_html( $e_time ); ?></td>
											<td><?php echo esc_html( $e_part ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					<?php endif; ?>
				<?php endif; ?>

				<!-- সাফল্যের গ্যালারি -->
				<?php if ( '' !== $ach_heading || '' !== $ach_intro || ! empty( $achievements_list ) ) : ?>
					<?php if ( '' !== $ach_heading ) : ?>
						<h3 class="dnt-gb-category-title"><?php echo esc_html( $ach_heading ); ?></h3>
					<?php endif; ?>
					<?php if ( '' !== $ach_intro ) : ?>
						<p><?php echo wp_kses_post( nl2br( esc_html( $ach_intro ) ) ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $achievements_list ) ) : ?>
						<div class="dnt-activity-timeline">
							<?php foreach ( $achievements_list as $ach ) : ?>
								<?php
								$a_title = $pick_ec( $ach['title_bn'] ?? '', $ach['title_en'] ?? '' );
								$a_desc  = $pick_ec( $ach['desc_bn'] ?? '', $ach['desc_en'] ?? '' );
								$a_icon  = ! empty( $ach['icon'] ) ? (string) $ach['icon'] : 'fa-solid fa-award';
								if ( '' === $a_title && '' === $a_desc ) {
									continue;
								}
								?>
								<div class="dnt-timeline-item">
									<div class="dnt-timeline-icon">
										<i class="<?php echo esc_attr( $a_icon ); ?>" aria-hidden="true"></i>
									</div>
									<div class="dnt-timeline-content">
										<?php if ( '' !== $a_title ) : ?>
											<h4><?php echo esc_html( $a_title ); ?></h4>
										<?php endif; ?>
										<?php if ( '' !== $a_desc ) : ?>
											<p><?php echo wp_kses_post( nl2br( esc_html( $a_desc ) ) ); ?></p>
										<?php endif; ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				<?php endif; ?>
			</main>

			<?php get_sidebar(); ?>
		</div>
	</section>

<?php get_footer(); ?>