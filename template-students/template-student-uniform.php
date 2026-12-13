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

$uniform_metabox_file = get_template_directory() . '/inc/page-uniform-metaboxes.php';
if ( ! function_exists( 'devnahian_get_template_uniform_meta' ) && file_exists( $uniform_metabox_file ) ) {
	require_once $uniform_metabox_file;
}

$uniform_page_id = get_queried_object_id();
if ( ! $uniform_page_id ) {
	global $post;
	$uniform_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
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

$pick_un = static function ( $bn, $en = '' ) {
	if ( function_exists( 'devnahian_get_uniform_bilingual_val' ) ) {
		return devnahian_get_uniform_bilingual_val( $bn, $en );
	}
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$meta = function_exists( 'devnahian_get_template_uniform_meta' )
	? devnahian_get_template_uniform_meta( $uniform_page_id )
	: array();

$intro_heading = '' !== $pick_un( $meta['intro_heading_bn'] ?? '', $meta['intro_heading_en'] ?? '' )
	? $pick_un( $meta['intro_heading_bn'] ?? '', $meta['intro_heading_en'] ?? '' )
	: $pick_un( 'ইউনিফর্ম সংক্রান্ত ভূমিকা', 'Uniform Guidelines & Overview' );

$default_intro_bn = sprintf(
	/* translators: %s: School Name in Bangla */
	'%s-এর সকল স্তরের শিক্ষার্থীদের জন্য নির্দিষ্ট পোশাক বা ইউনিফর্ম পরিধান করে প্রতিষ্ঠানে আসা বাধ্যতামূলক। ইউনিফর্ম শিক্ষার্থীদের মাঝে সমতা, শৃঙ্খলা এবং প্রাতিষ্ঠানিক একাত্মতা বজায় রাখতে সাহায্য করে। নিচে ছাত্র ও ছাত্রীদের জন্য নির্ধারিত পোশাকের বিবরণ দেওয়া হলো।',
	$active_school_name
);

$default_intro_en = sprintf(
	/* translators: %s: School Name in English */
	'Wearing the prescribed uniform to %s is mandatory for students across all levels. The uniform promotes equality, discipline, and institutional identity among students. Below are the dress guidelines for boys and girls.',
	$active_school_name
);

$intro_text = '' !== $pick_un( $meta['intro_text_bn'] ?? '', $meta['intro_text_en'] ?? '' )
	? $pick_un( $meta['intro_text_bn'] ?? '', $meta['intro_text_en'] ?? '' )
	: $pick_un( $default_intro_bn, $default_intro_en );

$boys_title = '' !== $pick_un( $meta['boys_title_bn'] ?? '', $meta['boys_title_en'] ?? '' )
	? $pick_un( $meta['boys_title_bn'] ?? '', $meta['boys_title_en'] ?? '' )
	: $pick_un( 'ছাত্রদের পোশাক (Boys)', 'Boys Uniform' );

$boys_items = ! empty( $meta['boys_items'] ) && is_array( $meta['boys_items'] )
	? $meta['boys_items']
	: array(
		array(
			'icon'     => 'fa-solid fa-circle',
			'label_bn' => 'শার্ট',
			'label_en' => 'Shirt',
			'desc_bn'  => 'নেভি ব্লু মনোগ্রাম সম্বলিত ধবধবে সাদা রঙের হাফ/ফুল হাতা শার্ট।',
			'desc_en'  => 'Crisp white half/full-sleeve shirt featuring the institutional emblem.',
		),
		array(
			'icon'     => 'fa-solid fa-circle',
			'label_bn' => 'প্যান্ট',
			'label_en' => 'Trousers',
			'desc_bn'  => 'গাঢ় বটল গ্রিন (বোতল সবুজ) রঙের ফুল প্যান্ট (বেল্ট ব্যবহারের লুপসহ)।',
			'desc_en'  => 'Dark bottle green full trousers with belt loops.',
		),
		array(
			'icon'     => 'fa-solid fa-circle',
			'label_bn' => 'বেল্ট',
			'label_en' => 'Belt',
			'desc_bn'  => 'কালো রঙের সাধারণ ফরমাল লেদার বা রেক্সিন বেল্ট।',
			'desc_en'  => 'Plain black formal leather or rexine belt.',
		),
		array(
			'icon'     => 'fa-solid fa-circle',
			'label_bn' => 'জুতো ও মোজা',
			'label_en' => 'Shoes & Socks',
			'desc_bn'  => 'কালো রঙের স্কুল শু (কেডস বা ফরমাল) এবং সাদা রঙের মোজা।',
			'desc_en'  => 'Black school shoes (keds or formal) with white socks.',
		),
	);

$girls_title = '' !== $pick_un( $meta['girls_title_bn'] ?? '', $meta['girls_title_en'] ?? '' )
	? $pick_un( $meta['girls_title_bn'] ?? '', $meta['girls_title_en'] ?? '' )
	: $pick_un( 'ছাত্রীদের পোশাক (Girls)', 'Girls Uniform' );

$girls_items = ! empty( $meta['girls_items'] ) && is_array( $meta['girls_items'] )
	? $meta['girls_items']
	: array(
		array(
			'icon'     => 'fa-solid fa-circle',
			'label_bn' => 'জামা/কামিজ',
			'label_en' => 'Frock / Kameez',
			'desc_bn'  => 'বটল গ্রিন (বোতল সবুজ) রঙের ফ্রক বা কামিজ (সাদা কলার ও কাফ সহ)।',
			'desc_en'  => 'Bottle green frock or kameez with white collar and cuffs.',
		),
		array(
			'icon'     => 'fa-solid fa-circle',
			'label_bn' => 'সেলোয়ার ও ওড়না',
			'label_en' => 'Salwar & Dupatta',
			'desc_bn'  => 'ধবধবে সাদা রঙের সেলোয়ার এবং নিয়ম অনুযায়ী সাদা সুতি ওড়না/ক্রস বেল্ট।',
			'desc_en'  => 'Plain white salwar with a white cotton dupatta/cross belt as prescribed.',
		),
		array(
			'icon'     => 'fa-solid fa-circle',
			'label_bn' => 'স্কার্ফ/হিজাব',
			'label_en' => 'Scarf / Hijab',
			'desc_bn'  => 'হিজাব পরিধানকারী ছাত্রীদের জন্য সম্পূর্ণ সাদা রঙের সাধারণ হিজাব প্রযোজ্য।',
			'desc_en'  => 'Plain solid white hijab is applicable for students wearing a hijab.',
		),
		array(
			'icon'     => 'fa-solid fa-circle',
			'label_bn' => 'জুতো ও মোজা',
			'label_en' => 'Shoes & Socks',
			'desc_bn'  => 'কালো রঙের সাধারণ পাম্প শু বা কেডস এবং সাদা রঙের সুতি মোজা।',
			'desc_en'  => 'Plain black pump shoes or keds with white cotton socks.',
		),
	);

$winter_heading = '' !== $pick_un( $meta['winter_heading_bn'] ?? '', $meta['winter_heading_en'] ?? '' )
	? $pick_un( $meta['winter_heading_bn'] ?? '', $meta['winter_heading_en'] ?? '' )
	: $pick_un( 'শীতকালীন পোশাক ও অন্যান্য নির্দেশনা', 'Winter Attire & Additional Guidelines' );

$winter_intro = '' !== $pick_un( $meta['winter_intro_bn'] ?? '', $meta['winter_intro_en'] ?? '' )
	? $pick_un( $meta['winter_intro_bn'] ?? '', $meta['winter_intro_en'] ?? '' )
	: $pick_un(
		'শীতকালে নিয়মিত স্কুল ইউনিফর্মের সাথে অতিরিক্ত পোশাক হিসেবে নির্দিষ্ট রঙের সোয়েটার বা জ্যাকেট ব্যবহার করতে হবে:',
		'During winter, students must wear prescribed knitwear alongside their regular school uniform:'
	);

$winter_items = ! empty( $meta['winter_items'] ) && is_array( $meta['winter_items'] )
	? $meta['winter_items']
	: array(
		array(
			'icon'     => 'fa-solid fa-check',
			'label_bn' => 'শীতকালীন সোয়েটার',
			'label_en' => 'Winter Sweater',
			'desc_bn'  => 'ছাত্র ও ছাত্রী উভয়ের জন্যই গাঢ় লাল (Maroon/Red) রঙের \'V\' গলার সোয়েটার বা কার্ডিগান পরিধান করা আবশ্যক। কোনো ধরণের জমকালো বা ভিন্ন রঙের জ্যাকেট ক্লাসরুমে গ্রহণযোগ্য নয়।',
			'desc_en'  => 'A maroon/red V-neck sweater or cardigan is required for both boys and girls. Fancy or brightly colored jackets are not allowed in class.',
		),
		array(
			'icon'     => 'fa-solid fa-check',
			'label_bn' => 'ডিজিটাল আইডি কার্ড',
			'label_en' => 'Digital ID Card',
			'desc_bn'  => 'প্রতিটি শিক্ষার্থীকে প্রতিষ্ঠান থেকে সরবরাহকৃত ডিজিটাল আইডি কার্ড সর্বদা গলায় ঝুলিয়ে রাখতে হবে। আইডি কার্ড ছাড়া ক্লাসে প্রবেশ করতে দেওয়া হবে না।',
			'desc_en'  => 'Every student must wear the institution-issued digital ID card around the neck at all times during school hours.',
		),
		array(
			'icon'     => 'fa-solid fa-check',
			'label_bn' => 'ব্যাজ ও মনোগ্রাম',
			'label_en' => 'Badge & Emblem',
			'desc_bn'  => 'শার্ট বা কামিজের বাম পকেটে বিদ্যালয়ের অফিশিয়াল লোগো সম্বলিত কাপড় বা মেটাল ব্যাজ লাগানো থাকা বাধ্যতামূলক।',
			'desc_en'  => 'The official school badge or emblem must be worn on the left pocket of the shirt or kameez.',
		),
	);

$guardian_title = '' !== $pick_un( $meta['guardian_title_bn'] ?? '', $meta['guardian_title_en'] ?? '' )
	? $pick_un( $meta['guardian_title_bn'] ?? '', $meta['guardian_title_en'] ?? '' )
	: $pick_un( 'অভিভাবকদের প্রতি অনুরোধ', 'Request to Guardians' );

$guardian_text = '' !== $pick_un( $meta['guardian_text_bn'] ?? '', $meta['guardian_text_en'] ?? '' )
	? $pick_un( $meta['guardian_text_bn'] ?? '', $meta['guardian_text_en'] ?? '' )
	: $pick_un(
		'আপনার সন্তান প্রতিদিন পরিষ্কার-পরিচ্ছন্ন ও ইস্ত্রি করা পরিপাটি ইউনিফর্ম পরে বিদ্যালয়ে আসছে কিনা তা নিয়মিত তদারকি করুন। নোংরা বা ছেঁড়া পোশাক পরিধান করে আসা শৃঙ্খলার পরিপন্থী হিসেবে গণ্য হবে।',
		'Please regularly ensure your child attends school in a clean, neat, and well-ironed uniform. Wearing dirty or torn attire is considered against school discipline.'
	);

$default_banner_title = $pick_un( 'শিক্ষার্থীদের ইউনিফর্ম', 'Student Uniform' );
$default_banner_crumb = $pick_un( 'শিক্ষার্থীদের ইউনিফর্ম', 'Student Uniform' );
$home_label           = $pick_un( 'প্রথম পাতা', 'Home' );

$bc_settings = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $uniform_page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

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

get_header();

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $uniform_page_id, $default_banner_title, $default_banner_crumb );
} else {
	?>
	<!-- ৪. পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-uniform-banner">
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

			<!-- বাম পাশ: পোশাক বিধি কন্টেন্ট -->
			<main class="dnt-page-content">
				<?php if ( '' !== $intro_heading ) : ?>
					<h2 class="dnt-section-heading"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> <?php echo esc_html( $intro_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== $intro_text ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $intro_text ) ) ); ?>
					</p>
				<?php endif; ?>

				<!-- ছাত্র ও ছাত্রীদের ইউনিফর্ম গ্রিড -->
				<?php if ( ! empty( $boys_items ) || ! empty( $girls_items ) ) : ?>
					<div class="dnt-uniform-grid">

						<!-- ছাত্রদের ইউনিফর্ম -->
						<?php if ( ! empty( $boys_items ) ) : ?>
							<div class="dnt-uniform-box dnt-boys">
								<div class="dnt-box-title">
									<i class="fa-solid fa-user-tie" aria-hidden="true"></i>
									<span><?php echo esc_html( $boys_title ); ?></span>
								</div>
								<ul class="dnt-uniform-list">
									<?php foreach ( $boys_items as $b_item ) : ?>
										<?php
										$b_label = $pick_un( $b_item['label_bn'] ?? '', $b_item['label_en'] ?? '' );
										$b_desc  = $pick_un( $b_item['desc_bn'] ?? '', $b_item['desc_en'] ?? '' );
										$b_icon  = ! empty( $b_item['icon'] ) ? (string) $b_item['icon'] : 'fa-solid fa-circle';
										if ( '' === $b_label && '' === $b_desc ) {
											continue;
										}
										?>
										<li>
											<i class="<?php echo esc_attr( $b_icon ); ?>" aria-hidden="true"></i>
											<?php if ( '' !== $b_label ) : ?>
												<strong><?php echo esc_html( $b_label ); ?>:</strong>
											<?php endif; ?>
											<?php if ( '' !== $b_desc ) : ?>
												<?php echo esc_html( $b_desc ); ?>
											<?php endif; ?>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>

						<!-- ছাত্রীদের ইউনিফর্ম -->
						<?php if ( ! empty( $girls_items ) ) : ?>
							<div class="dnt-uniform-box dnt-girls">
								<div class="dnt-box-title">
									<i class="fa-solid fa-user-nurse" aria-hidden="true"></i>
									<span><?php echo esc_html( $girls_title ); ?></span>
								</div>
								<ul class="dnt-uniform-list">
									<?php foreach ( $girls_items as $g_item ) : ?>
										<?php
										$g_label = $pick_un( $g_item['label_bn'] ?? '', $g_item['label_en'] ?? '' );
										$g_desc  = $pick_un( $g_item['desc_bn'] ?? '', $g_item['desc_en'] ?? '' );
										$g_icon  = ! empty( $g_item['icon'] ) ? (string) $g_item['icon'] : 'fa-solid fa-circle';
										if ( '' === $g_label && '' === $g_desc ) {
											continue;
										}
										?>
										<li>
											<i class="<?php echo esc_attr( $g_icon ); ?>" aria-hidden="true"></i>
											<?php if ( '' !== $g_label ) : ?>
												<strong><?php echo esc_html( $g_label ); ?>:</strong>
											<?php endif; ?>
											<?php if ( '' !== $g_desc ) : ?>
												<?php echo esc_html( $g_desc ); ?>
											<?php endif; ?>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>

					</div>
				<?php endif; ?>

				<?php if ( '' !== $winter_heading ) : ?>
					<h2 class="dnt-section-heading"><i class="fa-solid fa-snowflake" aria-hidden="true"></i> <?php echo esc_html( $winter_heading ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== $winter_intro ) : ?>
					<p class="dnt-intro-text">
						<?php echo wp_kses_post( nl2br( esc_html( $winter_intro ) ) ); ?>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $winter_items ) ) : ?>
					<ul class="dnt-uniform-list dnt-uniform-winter-list">
						<?php foreach ( $winter_items as $w_item ) : ?>
							<?php
							$w_label = $pick_un( $w_item['label_bn'] ?? '', $w_item['label_en'] ?? '' );
							$w_desc  = $pick_un( $w_item['desc_bn'] ?? '', $w_item['desc_en'] ?? '' );
							$w_icon  = ! empty( $w_item['icon'] ) ? (string) $w_item['icon'] : 'fa-solid fa-check';
							if ( '' === $w_label && '' === $w_desc ) {
								continue;
							}
							?>
							<li>
								<i class="<?php echo esc_attr( $w_icon ); ?> dnt-uniform-check" aria-hidden="true"></i>
								<?php if ( '' !== $w_label ) : ?>
									<strong><?php echo esc_html( $w_label ); ?>:</strong>
								<?php endif; ?>
								<?php if ( '' !== $w_desc ) : ?>
									<?php echo esc_html( $w_desc ); ?>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<!-- বিশেষ নির্দেশিকা বক্স -->
				<?php if ( '' !== $guardian_title || '' !== $guardian_text ) : ?>
					<div class="dnt-notice-block">
						<?php if ( '' !== $guardian_title ) : ?>
							<h4><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> <?php echo esc_html( $guardian_title ); ?></h4>
						<?php endif; ?>
						<?php if ( '' !== $guardian_text ) : ?>
							<p>
								<?php echo wp_kses_post( nl2br( esc_html( $guardian_text ) ) ); ?>
							</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>