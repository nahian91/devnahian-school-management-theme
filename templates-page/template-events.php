<?php
/**
 * Template Name: Events Archive.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $wpdb;

if ( ! function_exists( 'dnt_convert_to_bangla_nums' ) ) {
	/**
	 * Convert English digits and month names to Bangla.
	 *
	 * @param string|int $str Input value.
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

$paged       = ( get_query_var( 'paged' ) ) ? absint( get_query_var( 'paged' ) ) : 1;
$paged       = max( 1, $paged );
$per_page    = 9;
$offset      = ( $paged - 1 ) * $per_page;
$table_name  = esc_sql( $wpdb->prefix . 'sms_notices' );

$total_events = (int) $wpdb->get_var(
	$wpdb->prepare(
		"SELECT COUNT(id) FROM `{$table_name}` WHERE status = %s AND notice_type = %s",
		'Published',
		'Event'
	)
);

$total_pages = ( $total_events > 0 ) ? (int) ceil( $total_events / $per_page ) : 0;

$events = $wpdb->get_results(
	$wpdb->prepare(
		"SELECT * FROM `{$table_name}`
		 WHERE status = %s AND notice_type = %s
		 ORDER BY COALESCE(NULLIF(event_date, '1970-01-01'), created_at) DESC, id DESC
		 LIMIT %d OFFSET %d",
		'Published',
		'Event',
		$per_page,
		$offset
	)
);

$events_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$events_inline_css = sprintf(
	'.dnt-events-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:#d1d5db;}
	.dnt-events-section{padding:60px 0;}
	.dnt-icon-heading{vertical-align:middle;margin-right:8px;}
	.dnt-events-archive-wrapper{margin-top:25px;}
	.dnt-event-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:25px;}
	.dnt-event-card{background:#ffffff;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.04);transition:transform 0.3s ease,box-shadow 0.3s ease;}
	.dnt-event-card:hover{transform:translateY(-5px);box-shadow:0 8px 15px rgba(0,0,0,0.1);}
	.dnt-event-thumb{position:relative;height:180px;background-size:cover;background-position:center;}
	.dnt-event-date-badge{position:absolute;top:12px;right:12px;background:#006a4e;color:#ffffff;padding:4px 10px;border-radius:4px;font-size:0.8rem;font-weight:600;}
	.dnt-event-date-badge--inline{position:static;display:inline-block;margin-bottom:12px;}
	.dnt-event-body{padding:18px;}
	.dnt-event-title{font-size:1.1rem;margin-bottom:10px;line-height:1.4;}
	.dnt-event-title-link{text-decoration:none;color:#1e293b;font-weight:700;transition:color 0.2s ease;}
	.dnt-event-title-link:hover{color:#006a4e;}
	.dnt-event-excerpt{color:#64748b;font-size:0.88rem;line-height:1.5;margin-bottom:15px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
	.dnt-event-readmore{font-size:0.85rem;color:#006a4e;font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:4px;}
	.dnt-pagination{display:flex;gap:6px;justify-content:center;align-items:center;flex-wrap:wrap;margin-top:40px;}
	.dnt-page-link{padding:8px 12px;text-decoration:none;border-radius:4px;font-weight:600;background:#e5e7eb;color:#333333;transition:background-color 0.2s ease,color 0.2s ease;}
	.dnt-page-link.is-current{padding:8px 14px;background:#006a4e;color:#ffffff;}
	.dnt-events-empty{padding:40px;text-align:center;background:#ffffff;border-radius:8px;border:1px solid #e5e7eb;color:#64748b;}
	@media screen and (max-width:992px){.dnt-event-grid{grid-template-columns:repeat(2,1fr);}}
	@media screen and (max-width:600px){.dnt-event-grid{grid-template-columns:1fr;}}',
	$events_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $events_inline_css );

$events_inline_js = "document.addEventListener('DOMContentLoaded',function(){var bgElements=document.querySelectorAll('[data-bg]');bgElements.forEach(function(el){var bgUrl=el.getAttribute('data-bg');if(bgUrl){el.style.backgroundImage='url(\"'+bgUrl+'\")';}});});";
wp_add_inline_script( 'devnahian-main', $events_inline_js );
?>

	<!-- PAGE BREADCRUMB BANNER -->
	<section class="dnt-page-banner dnt-events-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'ইভেন্ট ও কার্যক্রমসমূহ', 'devnahian-school-website' ); ?></h1>
			<div class="dnt-breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
						<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
					</svg> <?php esc_html_e( 'প্রথম পাতা', 'devnahian-school-website' ); ?>
				</a>
				<span>
					<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" class="dnt-breadcrumb-sep" aria-hidden="true">
						<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
					</svg>
				</span>
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'সকল ইভেন্ট', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- MAIN CONTENT -->
	<section class="dnt-page-section dnt-events-section">
		<div class="dnt-container dnt-page-grid">

			<!-- Left Side: All Events Grid -->
			<main class="dnt-page-content">
				<h2 class="dnt-section-heading">
					<svg class="dnt-icon-heading" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
						<path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"/>
					</svg>
					<?php esc_html_e( 'প্রতিষ্ঠানের সাম্প্রতিক ইভেন্টসমূহ', 'devnahian-school-website' ); ?>
				</h2>

				<div class="dnt-events-archive-wrapper">
					<?php if ( ! empty( $events ) ) : ?>

						<div class="dnt-event-grid">
							<?php
							foreach ( $events as $event ) :
								$img_url = '';
								if ( ! empty( $event->featured_image ) ) {
									$img_url = $event->featured_image;
								} elseif ( ! empty( $event->attachment_url ) ) {
									$img_url = $event->attachment_url;
								}

								$date_raw = ( ! empty( $event->event_date ) && '1970-01-01' !== $event->event_date )
									? $event->event_date
									: $event->created_at;

								$time_stamp     = strtotime( $date_raw );
								$formatted_date = $time_stamp ? date_i18n( 'j F, Y', $time_stamp ) : '';
								$bangla_date    = dnt_convert_to_bangla_nums( $formatted_date );
								$event_url      = home_url( '/single-event/?id=' . absint( $event->id ) );
								?>
								<div class="dnt-event-card">

									<?php if ( ! empty( $img_url ) ) : ?>
										<div class="dnt-event-thumb" data-bg="<?php echo esc_url( $img_url ); ?>">
											<div class="dnt-event-date-badge">
												<?php echo esc_html( $bangla_date ); ?>
											</div>
										</div>
									<?php endif; ?>

									<div class="dnt-event-body">
										<?php if ( empty( $img_url ) ) : ?>
											<div class="dnt-event-date-badge dnt-event-date-badge--inline">
												<?php echo esc_html( $bangla_date ); ?>
											</div>
										<?php endif; ?>

										<h3 class="dnt-event-title">
											<a href="<?php echo esc_url( $event_url ); ?>" class="dnt-event-title-link">
												<?php echo esc_html( $event->title ); ?>
											</a>
										</h3>

										<?php if ( ! empty( $event->description ) ) : ?>
											<p class="dnt-event-excerpt">
												<?php echo esc_html( wp_strip_all_tags( $event->description ) ); ?>
											</p>
										<?php endif; ?>

										<a href="<?php echo esc_url( $event_url ); ?>" class="dnt-event-readmore">
											<?php esc_html_e( 'বিস্তারিত বিবরণ', 'devnahian-school-website' ); ?> ➔
										</a>
									</div>
								</div>
							<?php endforeach; ?>
						</div>

						<!-- PAGINATION -->
						<?php if ( $total_pages > 1 ) : ?>
							<div class="dnt-pagination">
								<?php
								if ( $paged > 1 ) {
									$prev_link = add_query_arg( 'paged', $paged - 1, get_permalink() );
									echo '<a href="' . esc_url( $prev_link ) . '" class="dnt-page-link">' . esc_html__( '« পূর্ববর্তী', 'devnahian-school-website' ) . '</a>';
								}

								for ( $i = 1; $i <= $total_pages; $i++ ) {
									$active_class = ( $i === $paged ) ? ' is-current' : '';
									$page_link    = add_query_arg( 'paged', $i, get_permalink() );
									echo '<a href="' . esc_url( $page_link ) . '" class="dnt-page-link' . esc_attr( $active_class ) . '">' . esc_html( dnt_convert_to_bangla_nums( $i ) ) . '</a>';
								}

								if ( $paged < $total_pages ) {
									$next_link = add_query_arg( 'paged', $paged + 1, get_permalink() );
									echo '<a href="' . esc_url( $next_link ) . '" class="dnt-page-link">' . esc_html__( 'পরবর্তী »', 'devnahian-school-website' ) . '</a>';
								}
								?>
							</div>
						<?php endif; ?>

					<?php else : ?>
						<div class="dnt-events-empty">
							<p><?php esc_html_e( 'বর্তমানে কোনো ইভেন্ট পাওয়া যায়নি।', 'devnahian-school-website' ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>