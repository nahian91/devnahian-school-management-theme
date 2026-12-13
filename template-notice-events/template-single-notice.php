<?php
/**
 * Template Name: Single Notice.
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

// 1. Get and sanitize Notice ID from URL parameter (?id=123).
$notice_id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

// 2. Fetch Notice Record from Database.
$notice       = null;
$table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_notices ) ) === $table_notices );

if ( $table_exists && $notice_id > 0 ) {
	$notice = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT * FROM `{$table_notices}`
			 WHERE id = %d
			   AND status = %s
			   AND ( LOWER(item_type) = %s OR item_type = %s )
			 LIMIT 1",
			$notice_id,
			'Published',
			'notice',
			''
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

$single_notice_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$single_notice_inline_css = sprintf(
	'.dnt-single-notice-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}
	.dnt-page-section{padding:56px 0;background:#f8fafc;}
	.dnt-page-grid{display:grid;grid-template-columns:1fr 350px;gap:36px;}
	.dnt-notice-details-wrapper{background:#ffffff;border-radius:12px;box-shadow:0 6px 22px rgba(15,23,42,0.05);border:1px solid #e2e8f0;overflow:hidden;}
	.dnt-notice-banner-img{width:100%%;height:360px;object-fit:cover;display:block;}
	.dnt-notice-body{padding:34px;}
	.dnt-notice-action-bar{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:18px;}
	.dnt-notice-badges{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
	.dnt-notice-badge{display:inline-flex;align-items:center;gap:5px;padding:4px 12px;border-radius:999px;font-size:0.8rem;font-weight:700;}
	.badge-urgent{background:#fef2f2;color:#dc2626;border:1px solid #fecaca;}
	.badge-normal{background:#ecfdf5;color:#006a4e;border:1px solid #a7f3d0;}
	.dnt-notice-cat-tag{display:inline-block;padding:4px 11px;border-radius:999px;font-size:0.78rem;font-weight:600;background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;}
	.dnt-notice-print-btn{background:#f8fafc;border:1px solid #cbd5e1;padding:7px 14px;border-radius:7px;cursor:pointer;font-size:0.84rem;font-weight:600;color:#334155;display:inline-flex;align-items:center;gap:6px;transition:all 0.2s ease;}
	.dnt-notice-print-btn:hover{background:#ecfdf5;border-color:#006a4e;color:#006a4e;}
	.dnt-notice-print-icon{width:16px;height:16px;fill:currentColor;}
	.dnt-notice-title{font-size:1.8rem;color:#0f172a;margin:0 0 22px;font-weight:800;line-height:1.35;}
	.dnt-notice-meta-bar{display:flex;flex-wrap:wrap;gap:16px;background:#f8fafc;padding:20px;border-radius:10px;margin-bottom:28px;border:1px solid #e2e8f0;border-left:4px solid var(--dnt-color-primary, #006a4e);}
	.dnt-notice-meta-item{display:flex;align-items:center;gap:12px;flex:1;min-width:185px;}
	.dnt-notice-meta-icon{width:44px;height:44px;background:#ffffff;color:var(--dnt-color-primary, #006a4e);border-radius:10px;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
	.dnt-notice-meta-svg{width:22px;height:22px;}
	.dnt-notice-meta-text h4{font-size:0.78rem;color:#64748b;margin:0 0 3px;text-transform:uppercase;letter-spacing:0.03em;}
	.dnt-notice-meta-text p{font-size:0.98rem;color:#0f172a;font-weight:700;margin:0;line-height:1.3;}
	.dnt-notice-summary{background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:15px 18px;margin-bottom:22px;color:#065f46;font-size:0.98rem;line-height:1.7;font-weight:500;}
	.dnt-notice-desc{font-size:1.02rem;color:#334155;line-height:1.85;margin-bottom:28px;text-align:justify;}
	.dnt-notice-desc p{margin-bottom:16px;}
	.dnt-notice-attachment-box{margin-top:24px;padding:18px 20px;background:#f1f5f9;border-radius:10px;border:1px solid #cbd5e1;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;}
	.dnt-notice-attachment-label{display:block;color:#0f172a;font-size:0.95rem;margin-bottom:2px;}
	.dnt-notice-attachment-sub{color:#64748b;font-size:0.84rem;}
	.dnt-notice-download-btn{background:var(--dnt-color-primary, #006a4e);color:#ffffff !important;padding:9px 18px;border-radius:7px;text-decoration:none;font-size:0.88rem;font-weight:600;display:inline-flex;align-items:center;gap:8px;transition:all 0.2s ease;}
	.dnt-notice-download-btn:hover{background:#004d38;transform:translateY(-1px);}
	.dnt-notice-download-icon{width:16px;height:16px;fill:currentColor;}
	.dnt-notice-footer-nav{margin-top:28px;padding-top:20px;border-top:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;}
	.dnt-notice-back-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:7px;background:#f8fafc;color:#0f172a;border:1px solid #cbd5e1;text-decoration:none;font-size:0.88rem;font-weight:600;transition:all 0.2s ease;}
	.dnt-notice-back-btn:hover{background:#ecfdf5;border-color:#006a4e;color:#006a4e;}
	.dnt-notice-not-found{padding:60px 28px;text-align:center;}
	.dnt-notice-not-found h2{color:#0f172a;margin-bottom:10px;}
	.dnt-notice-not-found p{color:#64748b;margin-bottom:20px;}
	@media print{.no-print,header,footer,.dnt-page-banner,.dnt-sidebar-area,.dnt-notice-footer-nav{display:none !important;}.dnt-page-grid{grid-template-columns:1fr !important;}.dnt-notice-details-wrapper{border:none !important;box-shadow:none !important;}}
	@media (max-width:992px){.dnt-page-grid{grid-template-columns:1fr;}.dnt-notice-body{padding:24px;}}',
	$single_notice_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $single_notice_inline_css );

$single_notice_inline_js = "document.addEventListener('DOMContentLoaded',function(){var printBtn=document.getElementById('dntPrintNoticeBtn');if(printBtn){printBtn.addEventListener('click',function(){window.print();});}});";
wp_add_inline_script( 'devnahian-main', $single_notice_inline_js );

get_header();

$banner_title = $notice ? (string) $notice->title : $t( 'নোটিশ পাওয়া যায়নি', 'Notice Not Found' );
$banner_crumb = $t( 'নোটিশ বিস্তারিত', 'Notice Details' );

if ( $has_custom_bc && function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $page_id, $banner_title, $banner_crumb );
} else {
	?>
	<!-- PAGE BREADCRUMB BANNER -->
	<section class="dnt-page-banner dnt-single-notice-banner">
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
				$display_date   = $is_en ? $formatted_date : dnt_convert_to_bangla_nums( $formatted_date );

				$priority       = strtolower( isset( $notice->priority ) ? (string) $notice->priority : 'normal' );
				$badge_class    = ( 'urgent' === $priority || 'high' === $priority ) ? 'badge-urgent' : 'badge-normal';
				$priority_label = ( 'urgent' === $priority || 'high' === $priority )
					? $t( 'জরুরি নোটিশ', 'Urgent Notice' )
					: $t( 'সাধারণ নোটিশ', 'General Notice' );

				$notice_type    = ! empty( $notice->notice_type ) ? (string) $notice->notice_type : '';
				$featured_img   = ! empty( $notice->featured_image ) ? (string) $notice->featured_image : '';
				$memo_id_raw    = sprintf( '%04d', absint( $notice->id ) );
				$display_memo   = $is_en ? $memo_id_raw : dnt_convert_to_bangla_nums( $memo_id_raw );
				$description    = ! empty( $notice->description ) ? trim( (string) $notice->description ) : '';
				$full_content   = ! empty( $notice->content ) ? trim( (string) $notice->content ) : '';
				?>

				<!-- Notice Banner Image (Rendered only if available) -->
				<?php if ( '' !== $featured_img ) : ?>
					<img src="<?php echo esc_url( $featured_img ); ?>" alt="<?php echo esc_attr( $notice->title ); ?>" class="dnt-notice-banner-img">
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

						<button type="button" id="dntPrintNoticeBtn" class="dnt-notice-print-btn">
							<svg viewBox="0 0 24 24" class="dnt-notice-print-icon" aria-hidden="true"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
							<span><?php echo esc_html( $t( 'প্রিন্ট করুন', 'Print Notice' ) ); ?></span>
						</button>
					</div>

					<!-- Title -->
					<h1 class="dnt-notice-title"><?php echo esc_html( $notice->title ); ?></h1>

					<!-- Meta Info Bar -->
					<div class="dnt-notice-meta-bar">
						<div class="dnt-notice-meta-item">
							<div class="dnt-notice-meta-icon">
								<svg class="dnt-svg-icon dnt-icon-md dnt-notice-meta-svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg>
							</div>
							<div class="dnt-notice-meta-text">
								<h4><?php echo esc_html( $t( 'প্রকাশের তারিখ', 'Published Date' ) ); ?></h4>
								<p><?php echo esc_html( $display_date ); ?></p>
							</div>
						</div>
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
							<a href="<?php echo esc_url( $notice->attachment_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnt-notice-download-btn">
								<svg viewBox="0 0 24 24" class="dnt-notice-download-icon" aria-hidden="true"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
								<span><?php echo esc_html( $t( 'ডাউনলোড করুন', 'Download File' ) ); ?></span>
							</a>
						</div>
					<?php endif; ?>

					<div class="no-print dnt-notice-footer-nav">
						<a href="<?php echo esc_url( $notices_archive_url ); ?>" class="dnt-notice-back-btn">
							<span>←</span>
							<span><?php echo esc_html( $t( 'সকল নোটিশ দেখুন', 'Back to All Notices' ) ); ?></span>
						</a>
					</div>

				</div>

			<?php else : ?>
				<div class="dnt-notice-not-found">
					<h2><?php echo esc_html( $t( 'দুঃখিত! কোনো নোটিশ পাওয়া যায়নি।', 'Sorry! Notice not found.' ) ); ?></h2>
					<p><?php echo esc_html( $t( 'আপনার কাঙ্ক্ষিত নোটিশটি হয়তো মুছে ফেলা হয়েছে অথবা সচল নেই।', 'The requested notice may have been removed or is no longer active.' ) ); ?></p>
					<a href="<?php echo esc_url( $notices_archive_url ); ?>" class="dnt-notice-back-btn">
						<span>←</span>
						<span><?php echo esc_html( $t( 'সকল নোটিশ দেখুন', 'Back to All Notices' ) ); ?></span>
					</a>
				</div>
			<?php endif; ?>

		</main>

		<?php get_sidebar(); ?>

	</div>
</section>

<?php get_footer(); ?>