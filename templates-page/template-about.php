<?php
/**
 * Template Name: Template About
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$about_metabox_file = get_template_directory() . '/inc/page-about-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_about_meta' ) && file_exists( $about_metabox_file ) ) {
	require_once $about_metabox_file;
}

$about_page_id = get_queried_object_id();
if ( ! $about_page_id ) {
	global $post;
	$about_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_about = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_about_bilingual_val' ) ) {
		return devnahian_get_about_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$meta = function_exists( 'devnahian_get_template_about_meta' )
	? devnahian_get_template_about_meta( $about_page_id )
	: array();

$intro_heading = '' !== $pick_about( $meta['intro_heading_bn'] ?? '', $meta['intro_heading_en'] ?? '' )
	? $pick_about( $meta['intro_heading_bn'] ?? '', $meta['intro_heading_en'] ?? '' )
	: $pick_about( 'গোড়াপত্তন ও ঐতিহাসিক প্রেক্ষাপট', 'Foundation & Historical Background' );

$intro_p1 = '' !== $pick_about( $meta['intro_p1_bn'] ?? '', $meta['intro_p1_en'] ?? '' )
	? $pick_about( $meta['intro_p1_bn'] ?? '', $meta['intro_p1_en'] ?? '' )
	: $pick_about(
		'সিলেট বিভাগের সিলেট জেলার দক্ষিণ সুরমা উপজেলার প্রাণকেন্দ্রে অবস্থিত গ্রীন জেমস ইন্টারন্যাশনাল স্কুল অ্যান্ড কলেজ একটি আধুনিক, নৈতিক ও যুগোপযোগী শিক্ষা প্রতিষ্ঠান। ২০১৭ সালে একদল স্বপ্নবান ও সমাজসচেতন উদ্যোক্তার হাত ধরে প্রতিষ্ঠানটির যাত্রা শুরু হয়।',
		'Located in the heart of South Surma Upazila in Sylhet district, Green Gems International School & College is a modern, ethical, and forward-looking educational institution that began its journey in 2017 through the vision of dedicated and socially conscious founders.'
	);

$quote_text = '' !== $pick_about( $meta['quote_text_bn'] ?? '', $meta['quote_text_en'] ?? '' )
	? $pick_about( $meta['quote_text_bn'] ?? '', $meta['quote_text_en'] ?? '' )
	: $pick_about(
		'“Quality Education for Better Future”—এই মহান প্রত্যয় ও মূলমন্ত্রকে ধারণ করে প্রতিষ্ঠানটি আগামী দিনের নেতৃত্ব সৃষ্টির পথে দৃঢ় প্রত্যয়ে এগিয়ে চলেছে।',
		'“Quality Education for Better Future”—carrying this guiding principle, the institution continues moving forward with firm commitment to shape future leaders.'
	);

$intro_p2 = '' !== $pick_about( $meta['intro_p2_bn'] ?? '', $meta['intro_p2_en'] ?? '' )
	? $pick_about( $meta['intro_p2_bn'] ?? '', $meta['intro_p2_en'] ?? '' )
	: $pick_about(
		'প্রতিষ্ঠানটির সূচনালগ্নে সমাজের বিভিন্ন ক্ষেত্রে প্রতিষ্ঠিত কিছু চিকিৎসক, উচ্চপদস্থ কর্মকর্তা, শিক্ষাবিদ, চাকরিজীবী ও শিক্ষানুরাগী ব্যক্তিবর্গ একত্রিত হয়ে উপলব্ধি করেন যে, একটি জাতির প্রকৃত উন্নয়নের জন্য প্রয়োজন আধুনিক, বিজ্ঞানমনস্ক ও নৈতিকতাভিত্তিক শিক্ষা। বিশেষ করে দক্ষিণ সুরমা ও এর আশপাশের অঞ্চলের শিশু-কিশোরদের জন্য একটি মানসম্মত শিক্ষাপ্রতিষ্ঠান গড়ে তোলার প্রয়োজনীয়তা তাঁরা গভীরভাবে অনুভব করেন।',
		'From the beginning, physicians, senior officials, educators, professionals, and education enthusiasts came together with the conviction that true national progress requires modern, science-minded, and value-based education, especially for children and youth in South Surma and its surrounding areas.'
	);

$founders_list = ! empty( $meta['founders'] ) && is_array( $meta['founders'] )
	? $meta['founders']
	: array(
		array(
			'icon'     => 'fa-solid fa-users',
			'title_bn' => 'সম্মিলিত প্রয়াস',
			'title_en' => 'Collective Effort',
			'desc_bn'  => 'চারজন প্রধান উদ্যোক্তা',
			'desc_en'  => 'Four Core Founders',
		),
		array(
			'icon'     => 'fa-solid fa-layer-group',
			'title_bn' => 'মূল লক্ষ্য',
			'title_en' => 'Core Mission',
			'desc_bn'  => 'আধুনিক ও নৈতিক শিক্ষা',
			'desc_en'  => 'Modern & Moral Education',
		),
	);

$timeline_heading = '' !== $pick_about( $meta['timeline_heading_bn'] ?? '', $meta['timeline_heading_en'] ?? '' )
	? $pick_about( $meta['timeline_heading_bn'] ?? '', $meta['timeline_heading_en'] ?? '' )
	: $pick_about( 'সাফল্যের কালপঞ্জি', 'Journey & Milestones' );

$timeline_list = ! empty( $meta['timeline'] ) && is_array( $meta['timeline'] )
	? $meta['timeline']
	: array(
		array(
			'year_bn'  => '২০১৭',
			'year_en'  => '2017',
			'title_bn' => 'প্রতিষ্ঠানের শুভসূচনা',
			'title_en' => 'Inauguration of the Institution',
			'desc_bn'  => 'দক্ষিণ সুরমা ও উত্তরাঞ্চলের বিভিন্ন গণ্যমান্য ব্যক্তি, শিক্ষক, ব্যবসায়ী ও সমাজসেবীদের সম্মিলিত প্রচেষ্টায় প্রতিষ্ঠানটি গড়ে ওঠে। লক্ষ্য ছিল এমন একটি শিক্ষা প্রতিষ্ঠান প্রতিষ্ঠা করা, যেখানে শিক্ষার্থীরা শুধু পাঠ্যপুস্তকভিত্তিক জ্ঞান অর্জন করবে না; বরং নৈতিক মূল্যবোধ ও সৃজনশীল চিন্তাশক্তি লাভের সুযোগ পাবে।',
			'desc_en'  => 'Established through the combined efforts of local dignitaries, teachers, entrepreneurs, and community leaders so students gain both academic excellence and strong moral and creative values.',
		),
		array(
			'year_bn'  => 'বর্তমান',
			'year_en'  => 'Present',
			'title_bn' => 'আস্থা ও সাফল্যের অগ্রযাত্রা',
			'title_en' => 'Growing Trust & Academic Success',
			'desc_bn'  => 'অল্প সময়ের মধ্যেই শিক্ষার গুণগত মান, শৃঙ্খলা এবং সাফল্যের মাধ্যমে অভিভাবক ও শিক্ষার্থীদের আস্থা অর্জন করতে সক্ষম হয়েছে। প্রতিষ্ঠানটি ইতোমধ্যে বেসরকারি শিক্ষা প্রতিষ্ঠানগুলোর মধ্যে উল্লেখযোগ্য সাফল্যের স্বাক্ষর রেখেছে।',
			'desc_en'  => 'Within a short time, the institution has earned the trust of parents and students through quality teaching, discipline, and notable academic results.',
		),
	);

$closing_text = '' !== $pick_about( $meta['closing_text_bn'] ?? '', $meta['closing_text_en'] ?? '' )
	? $pick_about( $meta['closing_text_bn'] ?? '', $meta['closing_text_en'] ?? '' )
	: $pick_about(
		'প্রতিষ্ঠালগ্ন থেকেই বিদ্যালয়টি শিক্ষার্থীদের জন্য একটি নিরাপদ, শৃঙ্খলাবদ্ধ ও আধুনিক শিক্ষার পরিবেশ নিশ্চিত করার লক্ষ্যে কাজ করে যাচ্ছে। পাঠদান পদ্ধতিতে আধুনিক প্রযুক্তির ব্যবহার, সহশিক্ষা কার্যক্রম, নৈতিক শিক্ষা এবং শিক্ষার্থীদের ব্যক্তিত্ব বিকাশের ওপর বিশেষ গুরুত্ব আরোপ করা হয়। ভবিষ্যতেও আন্তর্জাতিক মানের শিক্ষা বিস্তারের মাধ্যমে একটি আলোকিত, দক্ষ ও দায়িত্বশীল প্রজন্ম গড়ে তোলাই আমাদের অঙ্গীকার।',
		'Since its inception, the institution has remained dedicated to providing a safe, disciplined, and modern learning environment with technology-enabled teaching, co-curricular activities, moral values, and holistic student development.'
	);

$default_banner_title = $pick_about( 'প্রতিষ্ঠানের ইতিহাস', 'About & History' );
$default_banner_crumb = $pick_about( 'প্রতিষ্ঠানের ইতিহাস', 'About & History' );
$home_label           = $pick_about( 'প্রথম পাতা', 'Home' );

$bc_settings = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $about_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

if ( ! $has_custom_bc ) {
	$about_banner_css = sprintf(
		'.dnt-about-banner{background-image:url("%s");background-size:cover;background-position:center;}',
		esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' )
	);
	wp_add_inline_style( 'devnahian-main-style', $about_banner_css );
}

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $about_page_id, $default_banner_title, $default_banner_crumb );
} else {
	?>
	<!-- PAGE BREADCRUMB BANNER -->
	<section class="dnt-page-banner dnt-about-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php echo esc_html( $default_banner_title ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> <?php echo esc_html( $home_label ); ?>
				</a>
				<span class="dnt-breadcrumb-sep">
					<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" aria-hidden="true">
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

	<!-- MAIN CONTENT -->
	<section class="dnt-page-section dnt-about-section">
		<div class="dnt-container dnt-page-grid">

			<!-- Left Side: History Details -->
			<main class="dnt-history-content">

				<!-- Section 1: Introduction -->
				<?php if ( '' !== $intro_heading ) : ?>
					<h2 class="dnt-section-heading">
						<svg class="dnt-heading-icon" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11h18"/><path d="M4 11v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="m9 11 1-7 4 1-1 6"/><path d="m18 11-2-2m-4 0 2 2"/></svg>
						<?php echo esc_html( $intro_heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( '' !== $intro_p1 ) : ?>
					<p>
						<?php echo wp_kses_post( nl2br( esc_html( $intro_p1 ) ) ); ?>
					</p>
				<?php endif; ?>

				<!-- Highlighted Quote Box -->
				<?php if ( '' !== $quote_text ) : ?>
					<div class="dnt-quote-box">
						<?php echo wp_kses_post( nl2br( esc_html( $quote_text ) ) ); ?>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $intro_p2 ) : ?>
					<p>
						<?php echo wp_kses_post( nl2br( esc_html( $intro_p2 ) ) ); ?>
					</p>
				<?php endif; ?>

				<!-- Founders Info Grid -->
				<?php if ( ! empty( $founders_list ) ) : ?>
					<div class="dnt-founders-grid">
						<?php foreach ( $founders_list as $founder ) : ?>
							<?php
							$f_title = $pick_about( $founder['title_bn'] ?? '', $founder['title_en'] ?? '' );
							$f_desc  = $pick_about( $founder['desc_bn'] ?? '', $founder['desc_en'] ?? '' );
							$f_icon  = ! empty( $founder['icon'] ) ? (string) $founder['icon'] : 'fa-solid fa-users';
							if ( '' === $f_title && '' === $f_desc ) {
								continue;
							}
							?>
							<div class="dnt-founder-card">
								<div class="dnt-founder-icon">
									<i class="<?php echo esc_attr( $f_icon ); ?>" aria-hidden="true"></i>
								</div>
								<div class="dnt-founder-info">
									<?php if ( '' !== $f_title ) : ?>
										<h4><?php echo esc_html( $f_title ); ?></h4>
									<?php endif; ?>
									<?php if ( '' !== $f_desc ) : ?>
										<p><?php echo esc_html( $f_desc ); ?></p>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<!-- Timeline Section -->
				<?php if ( '' !== $timeline_heading || ! empty( $timeline_list ) ) : ?>
					<div class="dnt-timeline-container">
						<?php if ( '' !== $timeline_heading ) : ?>
							<h2>
								<svg class="dnt-heading-icon" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
								<?php echo esc_html( $timeline_heading ); ?>
							</h2>
						<?php endif; ?>

						<?php if ( ! empty( $timeline_list ) ) : ?>
							<div class="dnt-timeline">
								<?php foreach ( $timeline_list as $row ) : ?>
									<?php
									$t_year  = $pick_about( $row['year_bn'] ?? '', $row['year_en'] ?? '' );
									$t_title = $pick_about( $row['title_bn'] ?? '', $row['title_en'] ?? '' );
									$t_desc  = $pick_about( $row['desc_bn'] ?? '', $row['desc_en'] ?? '' );
									if ( '' === $t_year && '' === $t_title && '' === $t_desc ) {
										continue;
									}
									?>
									<div class="dnt-timeline-item">
										<?php if ( '' !== $t_year ) : ?>
											<div class="dnt-timeline-year"><?php echo esc_html( $t_year ); ?></div>
										<?php endif; ?>
										<?php if ( '' !== $t_title ) : ?>
											<h4 class="dnt-timeline-title"><?php echo esc_html( $t_title ); ?></h4>
										<?php endif; ?>
										<?php if ( '' !== $t_desc ) : ?>
											<p class="dnt-timeline-desc"><?php echo wp_kses_post( nl2br( esc_html( $t_desc ) ) ); ?></p>
										<?php endif; ?>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $closing_text ) : ?>
					<p class="dnt-about-closing">
						<?php echo wp_kses_post( nl2br( esc_html( $closing_text ) ) ); ?>
					</p>
				<?php endif; ?>
			</main>

			<!-- Right Sidebar -->
			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>