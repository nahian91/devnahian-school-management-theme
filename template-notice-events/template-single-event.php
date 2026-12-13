<?php
/**
 * Template Name: Single Event
 *
 * @package Devnahian_School_Website
 * @subpackage DNT_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wpdb;
$table_notices = esc_sql( $wpdb->prefix . 'devnahian_notices' );

$t = static function ( $bn, $en ) {
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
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
			"SELECT id, title, notice_type, target_audience, featured_image, attachment_url, event_date, publish_date, created_at, description, content
			 FROM `{$table_notices}`
			 WHERE id = %d
			   AND status = %s
			   AND ( LOWER(item_type) = %s OR LOWER(notice_type) = %s )
			 LIMIT 1", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$event_id,
			'Published',
			'event',
			'event'
		)
	);
}

if ( ! $event && ! headers_sent() ) {
	status_header( 404 );
}

if ( ! function_exists( 'devnahian_convert_to_bangla_nums' ) ) {
	/**
	 * Convert English digits and month names to Bangla when active language is Bangla.
	 *
	 * @param string|int $str Input string or number.
	 * @return string
	 */
	function devnahian_convert_to_bangla_nums( $str ) {
		$current_is_en = function_exists( 'devnahian_get_current_lang' )
			? ( 'en' === devnahian_get_current_lang() )
			: false;
		if ( $current_is_en ) {
			return (string) $str;
		}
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

get_header();

$banner_title      = $event ? (string) $event->title : $t( 'ইভেন্ট পাওয়া যায়নি', 'Event Not Found' );
$banner_crumb      = $t( 'ইভেন্ট বিস্তারিত', 'Event Details' );
$default_banner_bg = get_template_directory_uri() . '/assets/img/breadcrumb.jpg';

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $page_id, $banner_title, $banner_crumb );
} else {
	?>
	<!-- PAGE BREADCRUMB BANNER -->
	<section class="dnt-page-banner dnt-single-event-banner" data-bg="<?php echo esc_url( $default_banner_bg ); ?>">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php echo esc_html( $banner_title ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( $t( 'প্রথম পাতা', 'Home' ) ); ?></a>
				<span aria-hidden="true">/</span>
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
				$display_date   = $is_en ? $formatted_date : devnahian_convert_to_bangla_nums( $formatted_date );

				$banner_img = '';
				if ( ! empty( $event->featured_image ) ) {
					$banner_img = $event->featured_image;
				} elseif ( ! empty( $event->attachment_url ) && preg_match( '/\.(jpg|jpeg|png|webp|gif)$/i', (string) $event->attachment_url ) ) {
					$banner_img = $event->attachment_url;
				}

				$event_cat    = ! empty( $event->notice_type ) ? (string) $event->notice_type : '';
				$description  = ! empty( $event->description ) ? trim( (string) $event->description ) : '';
				$full_content = ! empty( $event->content ) ? trim( (string) $event->content ) : '';
				$venue_text   = ! empty( $event->venue ) ? (string) $event->venue : $t( 'বিদ্যালয় প্রাঙ্গণ', 'School Campus' );
				?>
				<!-- Event Banner Image -->
				<?php if ( '' !== $banner_img ) : ?>
					<img src="<?php echo esc_url( $banner_img ); ?>" alt="<?php echo esc_attr( $event->title ); ?>" class="dnt-event-banner-img" loading="eager" decoding="async">
				<?php endif; ?>

				<div class="dnt-event-body">

					<?php if ( '' !== $event_cat ) : ?>
						<span class="dnt-event-cat-pill"><?php echo esc_html( $event_cat ); ?></span>
					<?php endif; ?>

					<h1 class="dnt-event-title"><?php echo esc_html( $event->title ); ?></h1>

					<!-- Meta Info Bar -->
					<div class="dnt-event-meta-bar">
						<?php if ( '' !== $display_date ) : ?>
							<div class="dnt-event-meta-item">
								<div class="dnt-event-meta-icon">
									<svg class="dnt-svg-icon dnt-icon-md dnt-event-meta-svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg>
								</div>
								<div class="dnt-event-meta-text">
									<h4><?php echo esc_html( $t( 'ইভেন্টের তারিখ', 'Event Date' ) ); ?></h4>
									<p><?php echo esc_html( $display_date ); ?></p>
								</div>
							</div>
						<?php endif; ?>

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
								<p><?php echo esc_html( $venue_text ); ?></p>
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
							<a href="<?php echo esc_url( $event->attachment_url ); ?>" target="_blank" rel="noopener noreferrer" download class="dnt-event-download-btn">
								<span><?php echo esc_html( $t( 'ডাউনলোড করুন', 'Download' ) ); ?></span>
								<span aria-hidden="true">→</span>
							</a>
						</div>
					<?php endif; ?>

					<div class="dnt-event-footer-nav">
						<a href="<?php echo esc_url( $events_archive_url ); ?>" class="dnt-event-back-btn">
							<span aria-hidden="true">←</span>
							<span><?php echo esc_html( $t( 'সকল ইভেন্ট দেখুন', 'Back to All Events' ) ); ?></span>
						</a>
					</div>

				</div>

			<?php else : ?>
				<div class="dnt-event-not-found">
					<h2><?php echo esc_html( $t( 'দুঃখিত! কোনো ইভেন্ট পাওয়া যায়নি।', 'Sorry! Event not found.' ) ); ?></h2>
					<p><?php echo esc_html( $t( 'আপনার কাঙ্ক্ষিত ইভেন্টটি হয়তো মুছে ফেলা হয়েছে অথবা সচল নেই।', 'The requested event may have been removed or is no longer active.' ) ); ?></p>
					<a href="<?php echo esc_url( $events_archive_url ); ?>" class="dnt-event-back-btn">
						<span aria-hidden="true">←</span>
						<span><?php echo esc_html( $t( 'সকল ইভেন্ট দেখুন', 'Back to All Events' ) ); ?></span>
					</a>
				</div>
			<?php endif; ?>

		</main>

		<?php get_sidebar(); ?>

	</div>
</section>

<?php get_footer(); ?>