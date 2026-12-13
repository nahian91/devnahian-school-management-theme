<?php
/**
 * Template Name: Single Event.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wpdb;
$table_notices = esc_sql( $wpdb->prefix . 'devnahian_notices' );

$t = static function ( $bn, $en ) {
	return function_exists( 'devnahian_t' ) ? devnahian_t( $bn, $en ) : $bn;
};

$is_en = function_exists( 'devnahian_get_current_lang' )
	? ( 'en' === devnahian_get_current_lang() )
	: ( 0 === strpos( strtolower( (string) determine_locale() ), 'en' ) );

$page_id = get_queried_object_id();
if ( ! $page_id ) {
	global $post;
	$page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

// 1. Get and sanitize Event ID from URL parameter.
$event_id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

// 2. Fetch the Event Record from Database.
$event        = null;
$table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_notices ) ) === $table_notices );

if ( $table_exists && $event_id > 0 ) {
	$event = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT * FROM `{$table_notices}`
			 WHERE id = %d
			   AND status = %s
			   AND ( LOWER(item_type) = %s OR LOWER(notice_type) = %s )
			 LIMIT 1",
			$event_id,
			'Published',
			'event',
			'event'
		)
	);
}

// Bengali Helper Function (Fixed Order for Month Names).
if ( ! function_exists( 'dnt_convert_to_bangla_nums' ) ) {
	/**
	 * Convert English digits and month names to Bangla.
	 *
	 * @param string|int $str Input string or number.
	 * @return string
	 */
	function dnt_convert_to_bangla_nums( $str ) {
		$eng = array(
			'0', '1', '2', '3', '4', '5', '6', '7', '8', '9',
			'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December',
			'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec',
		);
		$ban = array(
			'০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯',
			'জানুয়ারি', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর',
			'জানু', 'ফেব্রু', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টে', 'অক্টো', 'নভে', 'ডিসে',
		);
		return str_replace( $eng, $ban, (string) $str );
	}
}

$bc_settings = function_exists( 'devnahian_get_page_breadcrumb_settings' )
	? devnahian_get_page_breadcrumb_settings( $page_id )
	: array();
$has_custom_bc = ! empty( $bc_settings['bg_url'] ) || ! empty( $bc_settings['title'] ) || ! empty( $bc_settings['label'] );

$single_event_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$single_event_inline_css = sprintf(
	'.dnt-single-event-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}
	.dnt-page-section{padding:56px 0;background:#f8fafc;}
	.dnt-page-grid{display:grid;grid-template-columns:1fr 350px;gap:36px;}
	.dnt-event-details-wrapper{background:#ffffff;border-radius:12px;box-shadow:0 6px 22px rgba(15,23,42,0.05);border:1px solid #e2e8f0;overflow:hidden;}
	.dnt-event-banner-img{width:100%%;height:380px;object-fit:cover;display:block;}
	.dnt-event-body{padding:34px;}
	.dnt-event-cat-pill{display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:999px;font-size:0.78rem;font-weight:700;background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;margin-bottom:12px;}
	.dnt-event-title{font-size:1.8rem;color:#0f172a;margin:0 0 22px;font-weight:800;line-height:1.35;}
	.dnt-event-meta-bar{display:flex;flex-wrap:wrap;gap:16px;background:#f8fafc;padding:20px;border-radius:10px;margin-bottom:28px;border:1px solid #e2e8f0;border-left:4px solid var(--dnt-color-primary, #006a4e);}
	.dnt-event-meta-item{display:flex;align-items:center;gap:12px;flex:1;min-width:190px;}
	.dnt-event-meta-icon{width:44px;height:44px;background:#ffffff;color:var(--dnt-color-primary, #006a4e);border-radius:10px;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
	.dnt-event-meta-svg{width:22px;height:22px;}
	.dnt-event-meta-text h4{font-size:0.78rem;color:#64748b;margin:0 0 3px;text-transform:uppercase;letter-spacing:0.03em;}
	.dnt-event-meta-text p{font-size:0.98rem;color:#0f172a;font-weight:700;margin:0;line-height:1.3;}
	.dnt-event-summary{background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:15px 18px;margin-bottom:22px;color:#065f46;font-size:0.98rem;line-height:1.7;font-weight:500;}
	.dnt-event-desc{font-size:1.02rem;color:#334155;line-height:1.85;margin-bottom:28px;text-align:justify;}
	.dnt-event-desc p{margin-bottom:16px;}
	.dnt-event-attachment-box{margin-top:24px;padding:18px 20px;background:#f1f5f9;border:1px solid #cbd5e1;border-radius:10px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;}
	.dnt-event-download-btn{display:inline-flex;align-items:center;gap:6px;background:var(--dnt-color-primary, #006a4e);color:#ffffff !important;padding:9px 18px;border-radius:7px;text-decoration:none;font-size:0.88rem;font-weight:600;transition:all 0.2s ease;}
	.dnt-event-download-btn:hover{background:#004d38;transform:translateY(-1px);}
	.dnt-event-footer-nav{margin-top:28px;padding-top:20px;border-top:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;}
	.dnt-event-back-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:7px;background:#f8fafc;color:#0f172a;border:1px solid #cbd5e1;text-decoration:none;font-size:0.88rem;font-weight:600;transition:all 0.2s ease;}
	.dnt-event-back-btn:hover{background:#ecfdf5;border-color:#006a4e;color:#006a4e;}
	.dnt-event-not-found{padding:60px 28px;text-align:center;}
	.dnt-event-not-found h2{color:#0f172a;margin-bottom:10px;}
	.dnt-event-not-found p{color:#64748b;margin-bottom:20px;}
	@media (max-width:992px){.dnt-page-grid{grid-template-columns:1fr;}.dnt-event-body{padding:24px;}}',
	$single_event_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $single_event_inline_css );

get_header();

$banner_title = $event ? (string) $event->title : $t( 'ইভেন্ট পাওয়া যায়নি', 'Event Not Found' );
$banner_crumb = $t( 'ইভেন্ট বিস্তারিত', 'Event Details' );

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $page_id, $banner_title, $banner_crumb );
} else {
	?>
	<!-- PAGE BREADCRUMB BANNER -->
	<section class="dnt-page-banner dnt-single-event-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php echo esc_html( $banner_title ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( $t( 'প্রথম পাতা', 'Home' ) ); ?></a>
				<span>/</span>
				<span class="dnt-breadcrumb-current"><?php echo esc_html( $banner_crumb ); ?></span>
			</div>
		</div>
	</section>
	<?php
}

$events_archive_url = apply_filters( 'devnahian_events_archive_url', home_url( '/events/' ) );
?>

<!-- MAIN CONTENT -->
<section class="dnt-page-section">
	<div class="dnt-container dnt-page-grid">

		<!-- Left Side: Event Details -->
		<main class="dnt-event-details-wrapper">

			<?php
			if ( $event ) :
				$event_date_raw = ( ! empty( $event->event_date ) && '1970-01-01' !== $event->event_date )
					? $event->event_date
					: ( ( ! empty( $event->publish_date ) && '1970-01-01' !== $event->publish_date ) ? $event->publish_date : $event->created_at );

				$event_ts       = strtotime( (string) $event_date_raw );
				$formatted_date = $event_ts ? gmdate( 'j F, Y', $event_ts ) : '';
				$display_date   = $is_en ? $formatted_date : dnt_convert_to_bangla_nums( $formatted_date );

				$banner_img = '';
				if ( ! empty( $event->featured_image ) ) {
					$banner_img = $event->featured_image;
				} elseif ( ! empty( $event->attachment_url ) && preg_match( '/\.(jpg|jpeg|png|webp|gif)$/i', (string) $event->attachment_url ) ) {
					$banner_img = $event->attachment_url;
				}

				$event_cat    = ! empty( $event->notice_type ) ? (string) $event->notice_type : '';
				$description  = ! empty( $event->description ) ? trim( (string) $event->description ) : '';
				$full_content = ! empty( $event->content ) ? trim( (string) $event->content ) : '';
				?>
				<!-- Event Banner Image (Rendered only if available) -->
				<?php if ( '' !== $banner_img ) : ?>
					<img src="<?php echo esc_url( $banner_img ); ?>" alt="<?php echo esc_attr( $event->title ); ?>" class="dnt-event-banner-img">
				<?php endif; ?>

				<div class="dnt-event-body">

					<?php if ( '' !== $event_cat ) : ?>
						<span class="dnt-event-cat-pill"><?php echo esc_html( $event_cat ); ?></span>
					<?php endif; ?>

					<h1 class="dnt-event-title"><?php echo esc_html( $event->title ); ?></h1>

					<!-- Meta Info Bar -->
					<div class="dnt-event-meta-bar">
						<div class="dnt-event-meta-item">
							<div class="dnt-event-meta-icon">
								<svg class="dnt-svg-icon dnt-icon-md dnt-event-meta-svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg>
							</div>
							<div class="dnt-event-meta-text">
								<h4><?php echo esc_html( $t( 'ইভেন্টের তারিখ', 'Event Date' ) ); ?></h4>
								<p><?php echo esc_html( $display_date ); ?></p>
							</div>
						</div>
						<div class="dnt-event-meta-item">
							<div class="dnt-event-meta-icon">
								<svg class="dnt-svg-icon dnt-icon-md dnt-event-meta-svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
							</div>
							<div class="dnt-event-meta-text">
								<h4><?php echo esc_html( $t( 'অংশগ্রহণকারী', 'Audience' ) ); ?></h4>
								<p><?php echo esc_html( ! empty( $event->target_audience ) ? $event->target_audience : $t( 'সকলের জন্য', 'For All' ) ); ?></p>
							</div>
						</div>
						<div class="dnt-event-meta-item">
							<div class="dnt-event-meta-icon">
								<svg class="dnt-svg-icon dnt-icon-md dnt-event-meta-svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
							</div>
							<div class="dnt-event-meta-text">
								<h4><?php echo esc_html( $t( 'স্থান', 'Venue' ) ); ?></h4>
								<p><?php echo esc_html( $t( 'বিদ্যালয় প্রাঙ্গণ', 'School Campus' ) ); ?></p>
							</div>
						</div>
					</div>

					<?php if ( '' !== $description && '' !== $full_content && wp_strip_all_tags( $description ) !== wp_strip_all_tags( $full_content ) ) : ?>
						<div class="dnt-event-summary">
							<?php echo esc_html( wp_strip_all_tags( $description ) ); ?>
						</div>
					<?php endif; ?>

					<!-- Full Description / Content -->
					<div class="dnt-event-desc">
						<?php
						$body_markup = '' !== $full_content ? $full_content : $description;
						echo wp_kses_post( wpautop( $body_markup ) );
						?>
					</div>

					<!-- Download Attachment Button (If Available) -->
					<?php if ( ! empty( $event->attachment_url ) ) : ?>
						<div class="dnt-event-attachment-box">
							<span><strong><?php echo esc_html( $t( 'সংযুক্ত নথি / অফিসিয়াল সার্কুলার:', 'Attached Document / Circular:' ) ); ?></strong></span>
							<a href="<?php echo esc_url( $event->attachment_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnt-event-download-btn">
								<span><?php echo esc_html( $t( 'ডাউনলোড করুন', 'Download' ) ); ?></span>
								<span>→</span>
							</a>
						</div>
					<?php endif; ?>

					<div class="dnt-event-footer-nav">
						<a href="<?php echo esc_url( $events_archive_url ); ?>" class="dnt-event-back-btn">
							<span>←</span>
							<span><?php echo esc_html( $t( 'সকল ইভেন্ট দেখুন', 'Back to All Events' ) ); ?></span>
						</a>
					</div>

				</div>

			<?php else : ?>
				<div class="dnt-event-not-found">
					<h2><?php echo esc_html( $t( 'দুঃখিত! কোনো ইভেন্ট পাওয়া যায়নি।', 'Sorry! Event not found.' ) ); ?></h2>
					<p><?php echo esc_html( $t( 'আপনার কাঙ্ক্ষিত ইভেন্টটি হয়তো মুছে ফেলা হয়েছে অথবা সচল নেই।', 'The requested event may have been removed or is no longer active.' ) ); ?></p>
					<a href="<?php echo esc_url( $events_archive_url ); ?>" class="dnt-event-back-btn">
						<span>←</span>
						<span><?php echo esc_html( $t( 'সকল ইভেন্ট দেখুন', 'Back to All Events' ) ); ?></span>
					</a>
				</div>
			<?php endif; ?>

		</main>

		<?php get_sidebar(); ?>

	</div>
</section>

<?php get_footer(); ?>