<?php
/**
 * Template Name: Template Events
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

$paged      = ( get_query_var( 'paged' ) ) ? absint( get_query_var( 'paged' ) ) : ( isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$paged      = max( 1, $paged );
$per_page   = 9;
$offset     = ( $paged - 1 ) * $per_page;
$table_name = esc_sql( $wpdb->prefix . 'devnahian_notices' );

$total_events = (int) $wpdb->get_var(
	$wpdb->prepare(
		"SELECT COUNT(id) FROM `{$table_name}` WHERE status = %s AND ( LOWER(item_type) = %s OR LOWER(notice_type) = %s )",
		'Published',
		'event',
		'event'
	)
);

$total_pages = ( $total_events > 0 ) ? (int) ceil( $total_events / $per_page ) : 0;

$events = $wpdb->get_results(
	$wpdb->prepare(
		"SELECT * FROM `{$table_name}`
		 WHERE status = %s AND ( LOWER(item_type) = %s OR LOWER(notice_type) = %s )
		 ORDER BY COALESCE(NULLIF(event_date, '1970-01-01'), publish_date, created_at) DESC, id DESC
		 LIMIT %d OFFSET %d",
		'Published',
		'event',
		'event',
		$per_page,
		$offset
	)
);

$events_inline_css = '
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
	@media screen and (max-width:600px){.dnt-event-grid{grid-template-columns:1fr;}}
';
wp_add_inline_style( 'devnahian-main-style', $events_inline_css );

$events_inline_js = "document.addEventListener('DOMContentLoaded',function(){var bgElements=document.querySelectorAll('[data-bg]');bgElements.forEach(function(el){var bgUrl=el.getAttribute('data-bg');if(bgUrl){el.style.backgroundImage='url(\"'+bgUrl+'\")';}});});";
wp_add_inline_script( 'devnahian-main', $events_inline_js );

// Dynamic Page Breadcrumb Banner strictly from School Settings -> Pages.
if ( function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $page_id );
}
?>

	<!-- MAIN CONTENT -->
	<section class="dnt-page-section dnt-events-section">
		<div class="dnt-container dnt-page-grid">

			<!-- Left Side: All Events Grid -->
			<main class="dnt-page-content">
				<h2 class="dnt-section-heading">
					<svg class="dnt-icon-heading" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
						<path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"/>
					</svg>
					<?php echo esc_html( $t( 'প্রতিষ্ঠানের সাম্প্রতিক ইভেন্টসমূহ', 'Recent Institution Events' ) ); ?>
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

								$date_raw = '';
								if ( ! empty( $event->event_date ) && '1970-01-01' !== $event->event_date ) {
									$date_raw = $event->event_date;
								} elseif ( ! empty( $event->publish_date ) && '1970-01-01' !== $event->publish_date ) {
									$date_raw = $event->publish_date;
								} else {
									$date_raw = $event->created_at;
								}

								$time_stamp     = strtotime( (string) $date_raw );
								$formatted_date = $time_stamp ? gmdate( 'j F, Y', $time_stamp ) : '';
								$display_date   = $is_en ? $formatted_date : dnt_convert_to_bangla_nums( $formatted_date );

								$raw_excerpt = ! empty( $event->description ) ? $event->description : ( ! empty( $event->content ) ? $event->content : '' );
								$event_url   = home_url( '/single-event/?id=' . absint( $event->id ) );
								?>
								<div class="dnt-event-card">

									<?php if ( '' !== $img_url ) : ?>
										<div class="dnt-event-thumb" data-bg="<?php echo esc_url( $img_url ); ?>">
											<?php if ( '' !== $display_date ) : ?>
												<div class="dnt-event-date-badge">
													<?php echo esc_html( $display_date ); ?>
												</div>
											<?php endif; ?>
										</div>
									<?php endif; ?>

									<div class="dnt-event-body">
										<?php if ( '' === $img_url && '' !== $display_date ) : ?>
											<div class="dnt-event-date-badge dnt-event-date-badge--inline">
												<?php echo esc_html( $display_date ); ?>
											</div>
										<?php endif; ?>

										<h3 class="dnt-event-title">
											<a href="<?php echo esc_url( $event_url ); ?>" class="dnt-event-title-link">
												<?php echo esc_html( $event->title ); ?>
											</a>
										</h3>

										<?php if ( '' !== $raw_excerpt ) : ?>
											<p class="dnt-event-excerpt">
												<?php echo esc_html( wp_strip_all_tags( $raw_excerpt ) ); ?>
											</p>
										<?php endif; ?>

										<a href="<?php echo esc_url( $event_url ); ?>" class="dnt-event-readmore">
											<?php echo esc_html( $t( 'বিস্তারিত বিবরণ', 'Read Details' ) ); ?> ➔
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
									echo '<a href="' . esc_url( $prev_link ) . '" class="dnt-page-link">' . esc_html( $t( '« পূর্ববর্তী', '« Previous' ) ) . '</a>';
								}

								for ( $i = 1; $i <= $total_pages; $i++ ) {
									$active_class = ( $i === $paged ) ? ' is-current' : '';
									$page_link    = add_query_arg( 'paged', $i, get_permalink() );
									$page_label   = $is_en ? (string) $i : dnt_convert_to_bangla_nums( $i );
									echo '<a href="' . esc_url( $page_link ) . '" class="dnt-page-link' . esc_attr( $active_class ) . '">' . esc_html( $page_label ) . '</a>';
								}

								if ( $paged < $total_pages ) {
									$next_link = add_query_arg( 'paged', $paged + 1, get_permalink() );
									echo '<a href="' . esc_url( $next_link ) . '" class="dnt-page-link">' . esc_html( $t( 'পরবর্তী »', 'Next »' ) ) . '</a>';
								}
								?>
							</div>
						<?php endif; ?>

					<?php else : ?>
						<div class="dnt-events-empty">
							<p><?php echo esc_html( $t( 'বর্তমানে কোনো ইভেন্ট পাওয়া যায়নি।', 'No events found at the moment.' ) ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>