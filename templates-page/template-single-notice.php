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
$table_notices = esc_sql( $wpdb->prefix . 'sms_notices' );

// 1. Get and sanitize Notice ID from URL parameter (?id=123).
$notice_id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;

// 2. Fetch Notice Record from Database.
$notice = null;
if ( $notice_id > 0 ) {
	$notice = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT * FROM `{$table_notices}` WHERE id = %d AND status = %s",
			$notice_id,
			'Published'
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

$single_notice_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$single_notice_inline_css = sprintf(
	'.dnt-single-notice-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-current{color:var(--dnt-color-gray-300);}
	.dnt-page-section{padding:60px 0;background:#f0f2f5;}
	.dnt-page-grid{display:grid;grid-template-columns:1fr 350px;gap:40px;}
	.dnt-notice-details-wrapper{background:#fff;border-radius:8px;box-shadow:0 1px 3px rgba(0,0,0,0.05);border:1px solid #e2e8f0;overflow:hidden;}
	.dnt-notice-banner-img{width:100%%;height:350px;object-fit:cover;display:block;}
	.dnt-notice-body{padding:40px;}
	.dnt-notice-action-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;}
	.dnt-notice-print-btn{background:#f1f5f9;border:1px solid #cbd5e1;padding:6px 14px;border-radius:6px;cursor:pointer;font-size:0.85rem;font-weight:600;color:#475569;display:inline-flex;align-items:center;gap:6px;}
	.dnt-notice-print-icon{width:16px;height:16px;fill:currentColor;}
	.dnt-notice-meta-bar{display:flex;flex-wrap:wrap;gap:20px;background:#f8fafc;padding:25px;border-radius:8px;margin-bottom:35px;border-left:5px solid #006a4e;}
	.dnt-notice-meta-item{display:flex;align-items:center;gap:15px;flex:1;min-width:180px;}
	.dnt-notice-meta-icon{width:48px;height:48px;background:#fff;color:#006a4e;border-radius:50%%;display:flex;align-items:center;justify-content:center;box-shadow:0 1px 3px rgba(0,0,0,0.05);flex-shrink:0;}
	.dnt-notice-meta-svg{width:24px;height:24px;}
	.dnt-notice-meta-text h4{font-size:0.85rem;color:#64748b;margin-bottom:2px;text-transform:uppercase;margin-top:0;}
	.dnt-notice-meta-text p{font-size:1.05rem;color:#0f172a;font-weight:700;margin-bottom:0;line-height:1.2;}
	.dnt-notice-title{font-size:2rem;color:#1e293b;margin-bottom:20px;font-weight:800;line-height:1.3;}
	.dnt-notice-desc{font-size:1.05rem;color:#334155;line-height:1.8;margin-bottom:30px;text-align:justify;}
	.dnt-notice-badge{display:inline-block;padding:4px 12px;border-radius:4px;font-size:0.85rem;font-weight:700;margin-bottom:15px;}
	.badge-urgent{background:#fef2f2;color:#dc2626;border:1px solid #fecaca;}
	.badge-normal{background:#f0fdf4;color:#006a4e;border:1px solid #bbf7d0;}
	.dnt-notice-attachment-box{margin-top:35px;padding:20px;background:#f1f5f9;border-radius:8px;border:1px solid #e2e8f0;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:15px;}
	.dnt-notice-attachment-label{display:block;color:#1e293b;}
	.dnt-notice-attachment-sub{color:#64748b;}
	.dnt-notice-download-btn{background:#006a4e;color:#fff;padding:10px 20px;border-radius:6px;text-decoration:none;font-weight:700;display:inline-flex;align-items:center;gap:8px;}
	.dnt-notice-download-icon{width:16px;height:16px;fill:currentColor;}
	.dnt-notice-not-found{padding:60px;text-align:center;}
	.dnt-notice-home-link{color:#006a4e;font-weight:700;}
	@media print{.no-print,header,footer,.dnt-page-banner,.dnt-sidebar-area{display:none !important;}.dnt-page-grid{grid-template-columns:1fr !important;}.dnt-notice-details-wrapper{border:none !important;box-shadow:none !important;}}
	@media (max-width:992px){.dnt-page-grid{grid-template-columns:1fr;}}',
	$single_notice_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $single_notice_inline_css );

$single_notice_inline_js = "document.addEventListener('DOMContentLoaded',function(){var printBtn=document.getElementById('dntPrintNoticeBtn');if(printBtn){printBtn.addEventListener('click',function(){window.print();});}});";
wp_add_inline_script( 'devnahian-main', $single_notice_inline_js );

get_header();
?>

<!-- PAGE BREADCRUMB BANNER -->
<section class="dnt-page-banner dnt-single-notice-banner">
	<div class="dnt-container">
		<h1 class="dnt-page-title">
			<?php
			if ( $notice ) {
				echo esc_html( $notice->title );
			} else {
				esc_html_e( 'নোটিশ পাওয়া যায়নি', 'devnahian-school-website' );
			}
			?>
		</h1>
		<div class="dnt-breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'প্রথম পাতা', 'devnahian-school-website' ); ?></a>
			<span>/</span>
			<span class="dnt-breadcrumb-current"><?php esc_html_e( 'নোটিশ বিস্তারিত', 'devnahian-school-website' ); ?></span>
		</div>
	</div>
</section>

<!-- MAIN CONTENT -->
<section class="dnt-page-section">
	<div class="dnt-container dnt-page-grid">

		<!-- Left Side: Notice Details -->
		<main class="dnt-notice-details-wrapper">

			<?php
			if ( $notice ) :
				$date_raw = ( ! empty( $notice->event_date ) && '1970-01-01' !== $notice->event_date )
					? $notice->event_date
					: $notice->created_at;

				$time_stamp     = strtotime( $date_raw );
				$formatted_date = $time_stamp ? date_i18n( 'j F, Y', $time_stamp ) : '';
				$bangla_date    = dnt_convert_to_bangla_nums( $formatted_date );

				$priority       = strtolower( isset( $notice->priority ) ? (string) $notice->priority : 'normal' );
				$badge_class    = ( 'urgent' === $priority || 'high' === $priority ) ? 'badge-urgent' : 'badge-normal';
				$priority_label = ( 'urgent' === $priority || 'high' === $priority )
					? __( 'জরুরি নোটিশ', 'devnahian-school-website' )
					: __( 'সাধারণ নোটিশ', 'devnahian-school-website' );

				$featured_img   = ! empty( $notice->featured_image ) ? $notice->featured_image : '';
				$memo_id_raw    = sprintf( '%04d', absint( $notice->id ) );
				$bangla_memo_id = dnt_convert_to_bangla_nums( $memo_id_raw );
				?>

				<!-- Notice Banner Image (Rendered only if available) -->
				<?php if ( ! empty( $featured_img ) ) : ?>
					<img src="<?php echo esc_url( $featured_img ); ?>" alt="<?php echo esc_attr( $notice->title ); ?>" class="dnt-notice-banner-img">
				<?php endif; ?>

				<!-- Notice Content Body -->
				<div class="dnt-notice-body">

					<!-- Action Bar -->
					<div class="no-print dnt-notice-action-bar">
						<span class="dnt-notice-badge <?php echo esc_attr( $badge_class ); ?>">
							<?php echo esc_html( $priority_label ); ?>
						</span>

						<button type="button" id="dntPrintNoticeBtn" class="dnt-notice-print-btn">
							<svg viewBox="0 0 24 24" class="dnt-notice-print-icon" aria-hidden="true"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
							<?php esc_html_e( 'প্রিন্ট করুন', 'devnahian-school-website' ); ?>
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
								<h4><?php esc_html_e( 'প্রকাশের তারিখ', 'devnahian-school-website' ); ?></h4>
								<p><?php echo esc_html( $bangla_date ); ?></p>
							</div>
						</div>
						<div class="dnt-notice-meta-item">
							<div class="dnt-notice-meta-icon">
								<svg class="dnt-svg-icon dnt-icon-md dnt-notice-meta-svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
							</div>
							<div class="dnt-notice-meta-text">
								<h4><?php esc_html_e( 'প্রাপক / টার্গেট', 'devnahian-school-website' ); ?></h4>
								<p><?php echo esc_html( ! empty( $notice->target_audience ) ? $notice->target_audience : __( 'সকলের জন্য', 'devnahian-school-website' ) ); ?></p>
							</div>
						</div>
						<div class="dnt-notice-meta-item">
							<div class="dnt-notice-meta-icon">
								<svg class="dnt-svg-icon dnt-icon-md dnt-notice-meta-svg" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
							</div>
							<div class="dnt-notice-meta-text">
								<h4><?php esc_html_e( 'স্মারক নম্বর / আইডি', 'devnahian-school-website' ); ?></h4>
								<p>#NOT-<?php echo esc_html( $bangla_memo_id ); ?></p>
							</div>
						</div>
					</div>

					<!-- Description Content -->
					<div class="dnt-notice-desc">
						<?php echo wp_kses_post( wpautop( $notice->description ) ); ?>
					</div>

					<!-- Download Attachment Button (PDF / Document) -->
					<?php if ( ! empty( $notice->attachment_url ) ) : ?>
						<div class="dnt-notice-attachment-box">
							<div>
								<strong class="dnt-notice-attachment-label"><?php esc_html_e( 'সংযুক্ত অফিশিয়াল ফাইল/সার্কুলার:', 'devnahian-school-website' ); ?></strong>
								<small class="dnt-notice-attachment-sub"><?php esc_html_e( 'বিস্তারিত দেখতে অথবা প্রিন্ট করতে ফাইলটি ডাউনলোড করুন।', 'devnahian-school-website' ); ?></small>
							</div>
							<a href="<?php echo esc_url( $notice->attachment_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnt-notice-download-btn">
								<svg viewBox="0 0 24 24" class="dnt-notice-download-icon" aria-hidden="true"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
								<?php esc_html_e( 'ডাউনলোড করুন (PDF)', 'devnahian-school-website' ); ?>
							</a>
						</div>
					<?php endif; ?>

				</div>

			<?php else : ?>
				<div class="dnt-notice-not-found">
					<h2><?php esc_html_e( 'দুঃখিত! কোনো নোটিশ পাওয়া যায়নি।', 'devnahian-school-website' ); ?></h2>
					<p><?php esc_html_e( 'আপনার কাঙ্ক্ষিত নোটিশটি হয়তো মুছে ফেলা হয়েছে অথবা সচল নেই।', 'devnahian-school-website' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="dnt-notice-home-link"><?php esc_html_e( '← প্রথম পাতায় ফিরে যান', 'devnahian-school-website' ); ?></a>
				</div>
			<?php endif; ?>

		</main>

		<?php get_sidebar(); ?>

	</div>
</section>

<?php get_footer(); ?>