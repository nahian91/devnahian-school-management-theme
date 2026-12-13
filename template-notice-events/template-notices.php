<?php
/**
 * Template Name: Template Notices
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
$per_page   = 10;
$offset     = ( $paged - 1 ) * $per_page;
$table_name = esc_sql( $wpdb->prefix . 'devnahian_notices' );

$table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) ) === $table_name );

$total_notices = 0;
$notices       = array();

if ( $table_exists ) {
	$total_notices = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT COUNT(id) FROM `{$table_name}` WHERE status = %s AND ( LOWER(item_type) = %s OR item_type = %s )", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'Published',
			'notice',
			''
		)
	);

	$notices = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT id, title, notice_type, priority, attachment_url, publish_date, event_date, created_at
			 FROM `{$table_name}`
			 WHERE status = %s AND ( LOWER(item_type) = %s OR item_type = %s )
			 ORDER BY COALESCE(NULLIF(publish_date, '1970-01-01'), NULLIF(event_date, '1970-01-01'), created_at) DESC, id DESC
			 LIMIT %d OFFSET %d", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'Published',
			'notice',
			'',
			$per_page,
			$offset
		)
	);
}

$total_pages       = ( $total_notices > 0 ) ? (int) ceil( $total_notices / $per_page ) : 0;
$total_count_label = $is_en ? (string) $total_notices : devnahian_convert_to_bangla_nums( $total_notices );

// Dynamic Page Breadcrumb Banner from School Settings -> Pages.
if ( function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $page_id );
}
?>

	<!-- MAIN CONTENT -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<!-- Left Side: All Notices List -->
			<main class="dnt-page-content">
				<div class="dnt-nl-header">
					<h2 class="dnt-section-heading">
						<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
							<path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
						</svg>
						<span><?php echo esc_html( $t( 'সর্বশেষ নোটিশসমূহ', 'Latest Notices' ) ); ?></span>
					</h2>

					<?php if ( $total_notices > 0 ) : ?>
						<span class="dnt-nl-count">
							<?php
							echo esc_html(
								sprintf(
									$t( 'মোট নোটিশ: %s টি', 'Total Notices: %s' ),
									$total_count_label
								)
							);
							?>
						</span>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $notices ) ) : ?>
					<div class="dnt-nl-list">
						<?php
						foreach ( $notices as $notice ) :
							$date_raw = '';
							if ( ! empty( $notice->publish_date ) && '1970-01-01' !== $notice->publish_date ) {
								$date_raw = $notice->publish_date;
							} elseif ( ! empty( $notice->event_date ) && '1970-01-01' !== $notice->event_date ) {
								$date_raw = $notice->event_date;
							} else {
								$date_raw = $notice->created_at;
							}

							$time_stamp = strtotime( (string) $date_raw );
							$day_raw    = $time_stamp ? gmdate( 'd', $time_stamp ) : '';
							$my_raw     = $time_stamp ? gmdate( 'M, Y', $time_stamp ) : '';

							$display_day = $is_en ? $day_raw : devnahian_convert_to_bangla_nums( $day_raw );
							$display_my  = $is_en ? $my_raw : devnahian_convert_to_bangla_nums( $my_raw );

							$notice_url     = home_url( '/single-notice/?id=' . absint( $notice->id ) );
							$is_urgent      = ( isset( $notice->priority ) && in_array( strtolower( (string) $notice->priority ), array( 'urgent', 'high' ), true ) );
							$notice_type    = ! empty( $notice->notice_type ) ? (string) $notice->notice_type : '';
							$attachment_url = ! empty( $notice->attachment_url ) ? (string) $notice->attachment_url : '';
							?>
							<article class="dnt-nl-item">
								<?php if ( '' !== $display_day ) : ?>
									<div class="dnt-nl-date-box">
										<span class="dnt-nl-date-day"><?php echo esc_html( $display_day ); ?></span>
										<span class="dnt-nl-date-my"><?php echo esc_html( $display_my ); ?></span>
									</div>
								<?php endif; ?>

								<div class="dnt-nl-body">
									<a href="<?php echo esc_url( $notice_url ); ?>" class="dnt-nl-title">
										<?php echo esc_html( $notice->title ); ?>
									</a>

									<?php if ( '' !== $notice_type || $is_urgent ) : ?>
										<div class="dnt-nl-meta">
											<?php if ( '' !== $notice_type ) : ?>
												<span class="dnt-nl-tag"><?php echo esc_html( $notice_type ); ?></span>
											<?php endif; ?>
											<?php if ( $is_urgent ) : ?>
												<span class="dnt-nl-urgent">
													<span aria-hidden="true">●</span>
													<span><?php echo esc_html( $t( 'জরুরি', 'Urgent' ) ); ?></span>
												</span>
											<?php endif; ?>
										</div>
									<?php endif; ?>
								</div>

								<div class="dnt-nl-actions">
									<?php if ( '' !== $attachment_url ) : ?>
										<a href="<?php echo esc_url( $attachment_url ); ?>" target="_blank" rel="noopener noreferrer" download class="dnt-nl-dl" title="<?php echo esc_attr( $t( 'ডাউনলোড করুন', 'Download Attachment' ) ); ?>" aria-label="<?php echo esc_attr( $t( 'ডাউনলোড করুন', 'Download Attachment' ) ); ?>">
											<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
												<path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/>
											</svg>
										</a>
									<?php endif; ?>
									<a href="<?php echo esc_url( $notice_url ); ?>" class="dnt-nl-btn">
										<span><?php echo esc_html( $t( 'বিস্তারিত', 'Details' ) ); ?></span>
										<svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor" aria-hidden="true">
											<path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/>
										</svg>
									</a>
								</div>
							</article>
						<?php endforeach; ?>
					</div>

					<!-- PAGINATION -->
					<?php if ( $total_pages > 1 ) : ?>
						<nav class="dnt-nl-pagination" aria-label="<?php echo esc_attr( $t( 'নোটিশ পেজিনেশন', 'Notices Pagination' ) ); ?>">
							<?php
							if ( $paged > 1 ) {
								$prev_link = add_query_arg( 'paged', $paged - 1, $base_permalink );
								echo '<a href="' . esc_url( $prev_link ) . '" class="dnt-nl-page-link">' . esc_html( $t( '« পূর্ববর্তী', '« Previous' ) ) . '</a>';
							}

							for ( $i = 1; $i <= $total_pages; $i++ ) {
								$is_current   = ( $i === $paged );
								$active_class = $is_current ? ' is-current' : '';
								$aria_attr    = $is_current ? ' aria-current="page"' : '';
								$page_link    = ( $i > 1 ) ? add_query_arg( 'paged', $i, $base_permalink ) : remove_query_arg( 'paged', $base_permalink );
								$page_label   = $is_en ? (string) $i : devnahian_convert_to_bangla_nums( $i );
								echo '<a href="' . esc_url( $page_link ) . '" class="dnt-nl-page-link' . esc_attr( $active_class ) . '"' . $aria_attr . '>' . esc_html( $page_label ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							}

							if ( $paged < $total_pages ) {
								$next_link = add_query_arg( 'paged', $paged + 1, $base_permalink );
								echo '<a href="' . esc_url( $next_link ) . '" class="dnt-nl-page-link">' . esc_html( $t( 'পরবর্তী »', 'Next »' ) ) . '</a>';
							}
							?>
						</nav>
					<?php endif; ?>

				<?php else : ?>
					<div class="dnt-nl-empty">
						<p><?php echo esc_html( $t( 'বর্তমানে কোনো নোটিশ প্রকাশিত হয়নি।', 'No notices have been published at the moment.' ) ); ?></p>
					</div>
				<?php endif; ?>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>