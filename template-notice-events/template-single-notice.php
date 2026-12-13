<?php
/**
 * Template Name: Single Notice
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

// 1. Get and sanitize Notice ID from URL parameter (?id=123).
$notice_id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

// 2. Fetch Notice Record from Database.
$notice       = null;
$table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_notices ) ) === $table_notices );

if ( $table_exists && $notice_id > 0 ) {
	$notice = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT id, title, priority, notice_type, target_audience, featured_image, attachment_url, publish_date, event_date, created_at, description, content
			 FROM `{$table_notices}`
			 WHERE id = %d
			   AND status = %s
			   AND ( LOWER(item_type) = %s OR item_type = %s )
			 LIMIT 1", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			$notice_id,
			'Published',
			'notice',
			''
		)
	);
}

if ( ! $notice && ! headers_sent() ) {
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

$banner_title      = $notice ? (string) $notice->title : $t( 'নোটিশ পাওয়া যায়নি', 'Notice Not Found' );
$banner_crumb      = $t( 'নোটিশ বিস্তারিত', 'Notice Details' );
$default_banner_bg = get_template_directory_uri() . '/assets/img/breadcrumb.jpg';

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $page_id, $banner_title, $banner_crumb );
} else {
	?>
	<!-- PAGE BREADCRUMB BANNER -->
	<section class="dnt-page-banner dnt-single-notice-banner" data-bg="<?php echo esc_url( $default_banner_bg ); ?>">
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

$notices_archive_url = apply_filters( 'devnahian_notices_archive_url', home_url( '/notices/' ) );
?>

<!-- MAIN CONTENT -->
<section class="dnt-page-section">
	<div class="dnt-container dnt-page-grid">

		<!-- Left Side: Notice Details -->
		<main class="dnt-notice-details-wrapper">

			<?php
			if ( $notice ) :
				$date_raw = ( ! empty( $notice->publish_date ) && '1970-01-01' !== $notice->publish_date )
					? $notice->publish_date
					: ( ( ! empty( $notice->event_date ) && '1970-01-01' !== $notice->event_date ) ? $notice->event_date : $notice->created_at );

				$time_stamp     = strtotime( (string) $date_raw );
				$formatted_date = $time_stamp ? gmdate( 'j F, Y', $time_stamp ) : '';
				$display_date   = $is_en ? $formatted_date : devnahian_convert_to_bangla_nums( $formatted_date );

				$priority       = strtolower( isset( $notice->priority ) ? (string) $notice->priority : 'normal' );
				$badge_class    = ( 'urgent' === $priority || 'high' === $priority ) ? 'badge-urgent' : 'badge-normal';
				$priority_label = ( 'urgent' === $priority || 'high' === $priority )
					? $t( 'জরুরি নোটিশ', 'Urgent Notice' )
					: $t( 'সাধারণ নোটিশ', 'General Notice' );

				$notice_type  = ! empty( $notice->notice_type ) ? (string) $notice->notice_type : '';
				$featured_img = ! empty( $notice->featured_image ) ? (string) $notice->featured_image : '';
				$memo_id_raw  = sprintf( '%04d', absint( $notice->id ) );
				$display_memo = $is_en ? $memo_id_raw : devnahian_convert_to_bangla_nums( $memo_id_raw );
				$description  = ! empty( $notice->description ) ? trim( (string) $notice->description ) : '';
				$full_content = ! empty( $notice->content ) ? trim( (string) $notice->content ) : '';
				?>

				<!-- Notice Banner Image -->
				<?php if ( '' !== $featured_img ) : ?>
					<img src="<?php echo esc_url( $featured_img ); ?>" alt="<?php echo esc_attr( $notice->title ); ?>" class="dnt-notice-banner-img" loading="eager" decoding="async">
				<?php endif; ?>

				<!-- Notice Content Body -->
				<div class="dnt-notice-body">

					<!-- Action Bar -->
					<div class="no-print dnt-notice-action-bar">
						<div class="dnt-notice-badges">
							<span class="dnt-notice-badge <?php echo esc_attr( $badge_class ); ?>">
								<?php echo esc_html( $priority_label ); ?>
							</span>
							<?php if ( '' !== $notice_type ) : ?>
								<span class="dnt-notice-cat-tag"><?php echo esc_html( $notice_type ); ?></span>
							<?php endif; ?>
						</div>

						<button type="button" id="dntPrintNoticeBtn" class="dnt-notice-print-btn" data-dnt-print>
							<svg viewBox="0 0 24 24" class="dnt-notice-print-icon" aria-hidden="true"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
							<span><?php echo esc_html( $t( 'প্রিন্ট করুন', 'Print Notice' ) ); ?></span>
						</button>
					</div>

					<!-- Title -->
					<h1 class="dnt-notice-title"><?php echo esc_html( $notice->title ); ?></h1>

					<!-- Meta Info Bar -->
					<div class="dnt-notice-meta-bar">
						<?php if ( '' !== $display_date ) : ?>
							<div class="dnt-notice-meta-item">
								<div class="dnt-notice-meta-icon">
									<svg class="dnt-svg-icon dnt-icon-md dnt-notice-meta-svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg>
								</div>
								<div class="dnt-notice-meta-text">
									<h4><?php echo esc_html( $t( 'প্রকাশের তারিখ', 'Published Date' ) ); ?></h4>
									<p><?php echo esc_html( $display_date ); ?></p>
								</div>
							</div>
						<?php endif; ?>

						<div class="dnt-notice-meta-item">
							<div class="dnt-notice-meta-icon">
								<svg class="dnt-svg-icon dnt-icon-md dnt-notice-meta-svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
							</div>
							<div class="dnt-notice-meta-text">
								<h4><?php echo esc_html( $t( 'প্রাপক / টার্গেট', 'Audience' ) ); ?></h4>
								<p><?php echo esc_html( ! empty( $notice->target_audience ) ? $notice->target_audience : $t( 'সকলের জন্য', 'For All' ) ); ?></p>
							</div>
						</div>

						<div class="dnt-notice-meta-item">
							<div class="dnt-notice-meta-icon">
								<svg class="dnt-svg-icon dnt-icon-md dnt-notice-meta-svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
							</div>
							<div class="dnt-notice-meta-text">
								<h4><?php echo esc_html( $t( 'স্মারক নম্বর / আইডি', 'Notice ID' ) ); ?></h4>
								<p>#NOT-<?php echo esc_html( $display_memo ); ?></p>
							</div>
						</div>
					</div>

					<?php if ( '' !== $description && '' !== $full_content && wp_strip_all_tags( $description ) !== wp_strip_all_tags( $full_content ) ) : ?>
						<div class="dnt-notice-summary">
							<?php echo esc_html( wp_strip_all_tags( $description ) ); ?>
						</div>
					<?php endif; ?>

					<!-- Description Content -->
					<div class="dnt-notice-desc">
						<?php
						$body_markup = '' !== $full_content ? $full_content : $description;
						echo wp_kses_post( wpautop( $body_markup ) );
						?>
					</div>

					<!-- Download Attachment Button (PDF / Document) -->
					<?php if ( ! empty( $notice->attachment_url ) ) : ?>
						<div class="no-print dnt-notice-attachment-box">
							<div>
								<strong class="dnt-notice-attachment-label"><?php echo esc_html( $t( 'সংযুক্ত অফিশিয়াল ফাইল / সার্কুলার:', 'Attached Official Document / Circular:' ) ); ?></strong>
								<small class="dnt-notice-attachment-sub"><?php echo esc_html( $t( 'বিস্তারিত দেখতে অথবা প্রিন্ট করতে ফাইলটি ডাউনলোড করুন।', 'Download the file to view or print full details.' ) ); ?></small>
							</div>
							<a href="<?php echo esc_url( $notice->attachment_url ); ?>" target="_blank" rel="noopener noreferrer" download class="dnt-notice-download-btn">
								<svg viewBox="0 0 24 24" class="dnt-notice-download-icon" aria-hidden="true"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
								<span><?php echo esc_html( $t( 'ডাউনলোড করুন', 'Download File' ) ); ?></span>
							</a>
						</div>
					<?php endif; ?>

					<div class="no-print dnt-notice-footer-nav">
						<a href="<?php echo esc_url( $notices_archive_url ); ?>" class="dnt-notice-back-btn">
							<span aria-hidden="true">←</span>
							<span><?php echo esc_html( $t( 'সকল নোটিশ দেখুন', 'Back to All Notices' ) ); ?></span>
						</a>
					</div>

				</div>

			<?php else : ?>
				<div class="dnt-notice-not-found">
					<h2><?php echo esc_html( $t( 'দুঃখিত! কোনো নোটিশ পাওয়া যায়নি।', 'Sorry! Notice not found.' ) ); ?></h2>
					<p><?php echo esc_html( $t( 'আপনার কাঙ্ক্ষিত নোটিশটি হয়তো মুছে ফেলা হয়েছে অথবা সচল নেই।', 'The requested notice may have been removed or is no longer active.' ) ); ?></p>
					<a href="<?php echo esc_url( $notices_archive_url ); ?>" class="dnt-notice-back-btn">
						<span aria-hidden="true">←</span>
						<span><?php echo esc_html( $t( 'সকল নোটিশ দেখুন', 'Back to All Notices' ) ); ?></span>
					</a>
				</div>
			<?php endif; ?>

		</main>

		<?php get_sidebar(); ?>

	</div>
</section>

<?php get_footer(); ?>