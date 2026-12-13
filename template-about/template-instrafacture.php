<?php
/**
 * Template Name: Template Infrastructure
 *
 * @package Devnahian_School_Website
 * @subpackage DNT_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$infra_metabox_file = get_template_directory() . '/inc/page-infrastructure-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_infrastructure_meta' ) && file_exists( $infra_metabox_file ) ) {
	require_once $infra_metabox_file;
}

$infra_page_id = get_queried_object_id();
if ( ! $infra_page_id ) {
	global $post;
	$infra_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$pick_infra = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_infra_bilingual_val' ) ) {
		return devnahian_get_infra_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$render_infra_svg = static function ( $icon_key ) {
	$key  = strtolower( trim( (string) $icon_key ) );
	$svgs = array(
		'science'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 2v6l-7 11a1.98 1.98 0 0 0 1.7 3h16.6A1.98 1.98 0 0 0 22 19L15 8V2"/><path d="M8.5 2h7"/><path d="M3 16h18"/></svg>',
		'ict'        => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="3" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/></svg>',
		'library'    => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
		'playground' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20"/><path d="M2 12h20"/></svg>',
		'auditorium' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" x2="12" y1="19" y2="22"/></svg>',
		'mosque'     => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M12 22V2"/></svg>',
		'building'   => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><path d="M9 22v-4h6v4"/></svg>',
		'transport'  => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 6v6"/><path d="M15 6v6"/><path d="M2 12h19.6"/><path d="M18 18h3s.5-1.7.8-2.8c.1-.4.2-.8.2-1.2 0-.4-.1-.8-.2-1.2l-1.4-5C20.1 6.8 19.1 6 18 6H4a2 2 0 0 0-2 2v10h3"/><circle cx="7" cy="18" r="2"/><path d="M9 18h5"/><circle cx="16" cy="18" r="2"/></svg>',
	);

	return isset( $svgs[ $key ] ) ? $svgs[ $key ] : $svgs['building'];
};

$school_settings    = function_exists( 'devnahian_get_theme_school_settings' ) ? devnahian_get_theme_school_settings() : array();
$site_fallback_name = (string) get_bloginfo( 'name' );
$school_name        = ! empty( $school_settings['school_name'] ) ? (string) $school_settings['school_name'] : $site_fallback_name;

$meta      = function_exists( 'devnahian_get_template_infrastructure_meta' )
	? devnahian_get_template_infrastructure_meta( $infra_page_id )
	: array();
$theme_uri = get_template_directory_uri();

$resolved_heading = $pick_infra( $meta['main_heading_bn'] ?? '', $meta['main_heading_en'] ?? '' );
$main_heading     = '' !== $resolved_heading ? $resolved_heading : $pick_infra( 'ভৌত অবকাঠামো ও সুবিধাসমূহ', 'Physical Infrastructure & Facilities' );

$resolved_intro = $pick_infra( $meta['intro_text_bn'] ?? '', $meta['intro_text_en'] ?? '' );
$intro_text     = '' !== $resolved_intro
	? $resolved_intro
	: sprintf(
		$pick_infra(
			'%s একটি সুন্দর, মনোরম এবং সম্পূর্ণ কোলাহলমুক্ত একাডেমিক পরিবেশে অবস্থিত। শিক্ষার্থীদের আন্তর্জাতিক ও আধুনিক মানসম্মত শিক্ষা প্রদানের লক্ষ্যে আমাদের রয়েছে সুবিশাল ক্যাম্পাস এবং যুগোপযোগী ভৌত অবকাঠামো ও আধুনিক সুযোগ-সুবিধা।',
			'%s is situated in a serene, distraction-free academic environment. To provide modern, world-class education, we feature a spacious campus with contemporary physical infrastructure and facilities.'
		),
		$school_name
	);

$highlight_img = ! empty( $meta['highlight_img'] )
	? (string) $meta['highlight_img']
	: $theme_uri . '/assets/img/infra-academic.jpg';

$resolved_hl_title = $pick_infra( $meta['highlight_title_bn'] ?? '', $meta['highlight_title_en'] ?? '' );
$highlight_title   = '' !== $resolved_hl_title ? $resolved_hl_title : $pick_infra( 'আধুনিক একাডেমিক ভবন', 'Modern Academic Building' );

$resolved_hl_desc = $pick_infra( $meta['highlight_desc_bn'] ?? '', $meta['highlight_desc_en'] ?? '' );
$highlight_desc   = '' !== $resolved_hl_desc
	? $resolved_hl_desc
	: $pick_infra(
		'আমাদের মূল একাডেমিক কার্যক্রম পরিচালনার জন্য রয়েছে আধুনিক স্থাপত্যশৈলীতে নির্মিত বহুতল বিশিষ্ট ৩টি সুপরিসর স্মার্ট ভবন।',
		'For conducting core academic activities, we have 3 spacious multi-storied smart buildings designed with modern architecture.'
	);

$raw_list_text   = $pick_infra( $meta['highlight_list_bn'] ?? '', $meta['highlight_list_en'] ?? '' );
$highlight_items = array();
if ( '' !== trim( $raw_list_text ) ) {
	$highlight_items = array_filter( array_map( 'trim', explode( "\n", $raw_list_text ) ) );
} else {
	$highlight_items = array(
		$pick_infra( '৮০টির অধিক সুসজ্জিত ও আন্তর্জাতিক মানের শ্রেণিকক্ষ।', 'More than 80 well-equipped, international-standard classrooms.' ),
		$pick_infra( 'প্রতিটি শ্রেণিকক্ষে পর্যাপ্ত আলো-বাতাস ও সেন্ট্রাল এয়ার ভেন্টিলেশন।', 'Ample natural light, airflow, and central air ventilation in every classroom.' ),
		$pick_infra( 'ডিজিটাল প্রজেক্টর, স্মার্টবোর্ড ও মাল্টিমিডিয়া সুবিধা।', 'Digital projectors, smartboards, and multimedia learning facilities.' ),
		$pick_infra( 'সাউন্ড প্রুফ লার্নিং এনভায়রনমেন্ট এবং নিরবচ্ছিন্ন বিদ্যুৎ ব্যাকআপ (জেনারেটর)।', 'Sound-insulated learning environment with uninterrupted generator backup.' ),
	);
}

$facilities_list = ! empty( $meta['facilities'] ) && is_array( $meta['facilities'] )
	? $meta['facilities']
	: array(
		array(
			'image'    => $theme_uri . '/assets/img/infra-science.jpg',
			'icon'     => 'science',
			'title_bn' => 'সর্বাধুনিক বিজ্ঞানাগার',
			'title_en' => 'Modern Science Laboratories',
			'desc_bn'  => 'পদার্থবিজ্ঞান, রসায়ন এবং জীববিজ্ঞানের আলাদা ব্যবহারিক ক্লাসের জন্য রয়েছে বিশ্বমানের গবেষণাগার ও অত্যাধুনিক প্র্যাক্টিক্যাল যন্ত্রপাতি।',
			'desc_en'  => 'Dedicated Physics, Chemistry, and Biology labs equipped with modern practical apparatus.',
		),
		array(
			'image'    => $theme_uri . '/assets/img/infra-ict.jpg',
			'icon'     => 'ict',
			'title_bn' => 'অত্যাধুনিক আইসিটি ল্যাব',
			'title_en' => 'State-of-the-Art ICT Lab',
			'desc_bn'  => 'তথ্যপ্রযুক্তির সঠিক ও প্রায়োগিক শিক্ষায় শিক্ষার্থীদের দক্ষ করে তুলতে রয়েছে হাই-স্পিড ইন্টারনেট এবং সর্বাধুনিক আইটি ইকুইপমেন্ট সম্বলিত শীতাতপ নিয়ন্ত্রিত ল্যাব।',
			'desc_en'  => 'Air-conditioned computer lab with high-speed internet and modern computing equipment.',
		),
		array(
			'image'    => $theme_uri . '/assets/img/infra-library.jpg',
			'icon'     => 'library',
			'title_bn' => 'সমৃদ্ধ কেন্দ্রীয় লাইব্রেরি',
			'title_en' => 'Enriched Central Library',
			'desc_bn'  => 'ইসলামী জ্ঞানচর্চা এবং একাডেমিক রেফারেন্সের জন্য প্রায় ১৫,০০০ এর অধিক দেশি-বিদেশি বই, শিক্ষামূলক জার্নাল ও ই-বুক সমৃদ্ধ বিশাল অটোমেটেড লাইব্রেরি।',
			'desc_en'  => 'Automated library housing over 15,000 local and international books, journals, and e-books.',
		),
		array(
			'image'    => $theme_uri . '/assets/img/infra-playground.jpg',
			'icon'     => 'playground',
			'title_bn' => 'সুপরিসর সবুজ খেলার মাঠ',
			'title_en' => 'Spacious Green Playground',
			'desc_bn'  => 'ক্যাম্পাসের অভ্যন্তরে রয়েছে সুরক্ষিত ও সুপরিসর খেলার মাঠ, যেখানে শিক্ষার্থীদের মানসিক ও শারীরিক বিকাশের জন্য ইনডোর ও আউটডোর স্পোর্টস মেইনটেইন করা হয়।',
			'desc_en'  => 'Secure on-campus playground supporting indoor and outdoor sports for physical and mental growth.',
		),
		array(
			'image'    => $theme_uri . '/assets/img/infra-auditorium.jpg',
			'icon'     => 'auditorium',
			'title_bn' => 'আধুনিক কনফারেন্স হল',
			'title_en' => 'Modern Conference Hall',
			'desc_bn'  => 'প্রাতিষ্ঠানিক সেমিনার, শিক্ষক-অভিভাবক সিম্পোজিয়াম এবং বিভিন্ন জ্ঞানভিত্তিক সাংস্কৃতিক অনুষ্ঠান আয়োজনের জন্য রয়েছে ১০০০ আসন বিশিষ্ট সেন্ট্রাল অডিটোরিয়াম।',
			'desc_en'  => '1,000-seat central auditorium for seminars, parent-teacher symposiums, and cultural events.',
		),
		array(
			'image'    => $theme_uri . '/assets/img/infra-mosque.jpg',
			'icon'     => 'mosque',
			'title_bn' => 'নিজস্ব মসজিদ ও নিরাপত্তা',
			'title_en' => 'Campus Mosque & Security',
			'desc_bn'  => 'নিয়মিত সালাত আদায়ের জন্য ক্যাম্পাসের ভেতরেই রয়েছে সুদৃশ্য নিজস্ব মসজিদ। এছাড়া শিক্ষার্থীদের নিটোল নিরাপত্তা নিশ্চিত করতে পুরো এরিয়া সার্বক্ষণিক সিসিটিভি ক্যামেরা ও সিকিউরিটি টিম দ্বারা নিয়ন্ত্রিত।',
			'desc_en'  => 'Dedicated on-campus mosque along with 24/7 CCTV surveillance and trained security personnel.',
		),
	);

$default_banner_title = $pick_infra( 'ভৌত অবকাঠামো', 'Physical Infrastructure' );
$home_label           = $pick_infra( 'প্রথম পাতা', 'Home' );
$default_banner_bg    = $theme_uri . '/assets/img/breadcrumb.jpg';

$bc_settings   = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $infra_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $infra_page_id, $default_banner_title, $default_banner_title );
} else {
	?>
	<!-- পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-infra-banner" data-bg="<?php echo esc_url( $default_banner_bg ); ?>">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php echo esc_html( $default_banner_title ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> <?php echo esc_html( $home_label ); ?>
				</a>
				<span aria-hidden="true">
					<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" class="dnt-breadcrumb-sep" aria-hidden="true">
						<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
					</svg>
				</span>
				<span class="dnt-breadcrumb-current"><?php echo esc_html( $default_banner_title ); ?></span>
			</div>
		</div>
	</section>
	<?php
}
?>

	<!-- MAIN CONTENT -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- Left Side: Infrastructure Content -->
			<main class="dnt-page-content">

				<?php if ( '' !== $main_heading ) : ?>
					<h2 class="dnt-section-heading">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dnt-heading-icon" aria-hidden="true"><rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/></svg>
						<?php echo esc_html( $main_heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( '' !== $intro_text ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $intro_text ) ) ); ?>
					</p>
				<?php endif; ?>

				<!-- Full Width Highlight Card -->
				<?php if ( '' !== $highlight_title || '' !== $highlight_desc || ! empty( $highlight_items ) ) : ?>
					<div class="dnt-infra-full-card">
						<?php if ( '' !== $highlight_img ) : ?>
							<img src="<?php echo esc_url( $highlight_img ); ?>" alt="<?php echo esc_attr( $highlight_title ); ?>" loading="eager" decoding="async">
						<?php endif; ?>
						<div class="dnt-infra-full-text">
							<?php if ( '' !== $highlight_title ) : ?>
								<h3><?php echo esc_html( $highlight_title ); ?></h3>
							<?php endif; ?>
							<?php if ( '' !== $highlight_desc ) : ?>
								<p><?php echo wp_kses_post( nl2br( esc_html( $highlight_desc ) ) ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $highlight_items ) ) : ?>
								<ul>
									<?php foreach ( $highlight_items as $bullet ) : ?>
										<li><?php echo esc_html( $bullet ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>

				<!-- Grid Cards -->
				<?php if ( ! empty( $facilities_list ) ) : ?>
					<div class="dnt-infra-grid">
						<?php
						foreach ( $facilities_list as $fac ) :
							$f_title = $pick_infra( $fac['title_bn'] ?? '', $fac['title_en'] ?? '' );
							$f_desc  = $pick_infra( $fac['desc_bn'] ?? '', $fac['desc_en'] ?? '' );
							$f_img   = ! empty( $fac['image'] ) ? (string) $fac['image'] : '';
							$f_icon  = ! empty( $fac['icon'] ) ? (string) $fac['icon'] : 'building';

							if ( '' === $f_title && '' === $f_desc && '' === $f_img ) {
								continue;
							}
							?>
							<div class="dnt-infra-card">
								<div class="dnt-infra-img-wrapper">
									<?php if ( '' !== $f_img ) : ?>
										<img src="<?php echo esc_url( $f_img ); ?>" alt="<?php echo esc_attr( $f_title ); ?>" loading="lazy" decoding="async">
									<?php endif; ?>
									<div class="dnt-infra-icon">
										<?php echo $render_infra_svg( $f_icon ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</div>
								</div>
								<div class="dnt-infra-details">
									<?php if ( '' !== $f_title ) : ?>
										<h3><?php echo esc_html( $f_title ); ?></h3>
									<?php endif; ?>
									<?php if ( '' !== $f_desc ) : ?>
										<p><?php echo wp_kses_post( nl2br( esc_html( $f_desc ) ) ); ?></p>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>