<?php
/**
 * Template Name: Template Events
 *
 * @package Devnahian_School_Website
 * @subpackage DNT_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $wpdb;

if ( ! function_exists( 'devnahian_convert_to_bangla_nums' ) ) {
	/**
	 * Convert English digits and month names to Bangla when active language is Bangla.
	 *
	 * @param string|int $str Input value.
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

$base_permalink = $page_id ? get_permalink( $page_id ) : home_url( '/' );
if ( isset( $_GET['lang'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$req_lang = sanitize_key( wp_unslash( $_GET['lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( in_array( $req_lang, array( 'bn', 'en' ), true ) ) {
		$base_permalink = add_query_arg( 'lang', $req_lang, $base_permalink );
	}
}

$paged      = ( get_query_var( 'paged' ) ) ? absint( get_query_var( 'paged' ) ) : ( isset( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$paged      = max( 1, $paged );
$per_page   = 8;
$offset     = ( $paged - 1 ) * $per_page;
$table_name = esc_sql( $wpdb->prefix . 'devnahian_notices' );

$table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) ) === $table_name );

$total_events = 0;
$events       = array();

if ( $table_exists ) {
	$total_events = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT COUNT(id) FROM `{$table_name}` WHERE status = %s AND ( LOWER(item_type) = %s OR LOWER(notice_type) = %s )", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'Published',
			'event',
			'event'
		)
	);

	$events = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT id, title, notice_type, featured_image, attachment_url, event_date, publish_date, created_at, description, content
			 FROM `{$table_name}`
			 WHERE status = %s AND ( LOWER(item_type) = %s OR LOWER(notice_type) = %s )
			 ORDER BY COALESCE(NULLIF(event_date, '1970-01-01'), NULLIF(publish_date, '1970-01-01'), created_at) DESC, id DESC
			 LIMIT %d OFFSET %d", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'Published',
			'event',
			'event',
			$per_page,
			$offset
		)
	);
}

$total_pages       = ( $total_events > 0 ) ? (int) ceil( $total_events / $per_page ) : 0;
$total_count_label = $is_en ? (string) $total_events : devnahian_convert_to_bangla_nums( $total_events );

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
				<div class="dnt-events-top-bar">
					<h2 class="dnt-section-heading">
						<svg class="dnt-icon-heading" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
							<path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"/>
						</svg>
						<span><?php echo esc_html( $t( 'প্রতিষ্ঠানের সাম্প্রতিক ইভেন্টসমূহ', 'Recent Institution Events' ) ); ?></span>
					</h2>

					<?php if ( $total_events > 0 ) : ?>
						<span class="dnt-events-count-pill">
							<?php
							echo esc_html(
								sprintf(
									$t( 'মোট ইভেন্ট: %s টি', 'Total Events: %s' ),
									$total_count_label
								)
							);
							?>
						</span>
					<?php endif; ?>
				</div>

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
								$display_date   = $is_en ? $formatted_date : devnahian_convert_to_bangla_nums( $formatted_date );

								$raw_excerpt = ! empty( $event->description ) ? $event->description : ( ! empty( $event->content ) ? $event->content : '' );
								$clean_intro = '' !== $raw_excerpt ? wp_trim_words( wp_strip_all_tags( (string) $raw_excerpt ), 30, '...' ) : '';
								$event_cat   = ! empty( $event->notice_type ) ? (string) $event->notice_type : '';
								$event_url   = home_url( '/single-event/?id=' . absint( $event->id ) );
								?>
								<article class="dnt-event-card">

									<?php if ( '' !== $img_url ) : ?>
										<div class="dnt-event-thumb" data-bg="<?php echo esc_url( $img_url ); ?>">
											<?php if ( '' !== $display_date ) : ?>
												<div class="dnt-event-date-badge">
													<svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor" aria-hidden="true">
														<path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20a2 2 0 0 0 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"/>
													</svg>
													<span><?php echo esc_html( $display_date ); ?></span>
												</div>
											<?php endif; ?>
										</div>
									<?php endif; ?>

									<div class="dnt-event-body">
										<?php if ( '' === $img_url || '' !== $event_cat ) : ?>
											<div class="dnt-event-meta-top">
												<?php if ( '' === $img_url && '' !== $display_date ) : ?>
													<span class="dnt-event-date-pill">
														<svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor" aria-hidden="true">
															<path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20a2 2 0 0 0 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"/>
														</svg>
														<span><?php echo esc_html( $display_date ); ?></span>
													</span>
												<?php endif; ?>

												<?php if ( '' !== $event_cat ) : ?>
													<span class="dnt-event-cat-tag"><?php echo esc_html( $event_cat ); ?></span>
												<?php endif; ?>
											</div>
										<?php endif; ?>

										<h3 class="dnt-event-title">
											<a href="<?php echo esc_url( $event_url ); ?>" class="dnt-event-title-link">
												<?php echo esc_html( $event->title ); ?>
											</a>
										</h3>

										<?php if ( '' !== $clean_intro ) : ?>
											<p class="dnt-event-excerpt">
												<?php echo esc_html( $clean_intro ); ?>
											</p>
										<?php endif; ?>

										<div class="dnt-event-footer">
											<a href="<?php echo esc_url( $event_url ); ?>" class="dnt-event-readmore">
												<span><?php echo esc_html( $t( 'বিস্তারিত বিবরণ', 'View Details' ) ); ?></span>
												<svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor" aria-hidden="true">
													<path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/>
												</svg>
											</a>
										</div>
									</div>
								</article>
							<?php endforeach; ?>
						</div>

						<!-- PAGINATION -->
						<?php if ( $total_pages > 1 ) : ?>
							<nav class="dnt-pagination" aria-label="<?php echo esc_attr( $t( 'ইভেন্ট পেজিনেশন', 'Events Pagination' ) ); ?>">
								<?php
								if ( $paged > 1 ) {
									$prev_link = add_query_arg( 'paged', $paged - 1, $base_permalink );
									echo '<a href="' . esc_url( $prev_link ) . '" class="dnt-page-link">' . esc_html( $t( '« পূর্ববর্তী', '« Previous' ) ) . '</a>';
								}

								for ( $i = 1; $i <= $total_pages; $i++ ) {
									$is_current   = ( $i === $paged );
									$active_class = $is_current ? ' is-current' : '';
									$aria_attr    = $is_current ? ' aria-current="page"' : '';
									$page_link    = ( $i > 1 ) ? add_query_arg( 'paged', $i, $base_permalink ) : remove_query_arg( 'paged', $base_permalink );
									$page_label   = $is_en ? (string) $i : devnahian_convert_to_bangla_nums( $i );
									echo '<a href="' . esc_url( $page_link ) . '" class="dnt-page-link' . esc_attr( $active_class ) . '"' . $aria_attr . '>' . esc_html( $page_label ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								}

								if ( $paged < $total_pages ) {
									$next_link = add_query_arg( 'paged', $paged + 1, $base_permalink );
									echo '<a href="' . esc_url( $next_link ) . '" class="dnt-page-link">' . esc_html( $t( 'পরবর্তী »', 'Next »' ) ) . '</a>';
								}
								?>
							</nav>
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