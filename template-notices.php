<?php
/**
 * Template Name: Notices Archive.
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
$per_page   = 10;
$offset     = ( $paged - 1 ) * $per_page;
$table_name = esc_sql( $wpdb->prefix . 'devnahian_notices' );

$total_notices = (int) $wpdb->get_var(
	$wpdb->prepare(
		"SELECT COUNT(id) FROM `{$table_name}` WHERE status = %s AND ( LOWER(item_type) = %s OR item_type = %s )",
		'Published',
		'notice',
		''
	)
);

$total_pages = ( $total_notices > 0 ) ? (int) ceil( $total_notices / $per_page ) : 0;

$notices = $wpdb->get_results(
	$wpdb->prepare(
		"SELECT * FROM `{$table_name}`
		 WHERE status = %s AND ( LOWER(item_type) = %s OR item_type = %s )
		 ORDER BY COALESCE(NULLIF(publish_date, '1970-01-01'), NULLIF(event_date, '1970-01-01'), created_at) DESC, id DESC
		 LIMIT %d OFFSET %d",
		'Published',
		'notice',
		'',
		$per_page,
		$offset
	)
);

$notices_inline_css = '
	.dnt-notices-section{padding:60px 0;}
	.dnt-icon-heading{vertical-align:middle;margin-right:8px;}
	.dnt-notices-archive-wrapper{margin-top:25px;}
	.dnt-notice-table-responsive{overflow-x:auto;}
	.dnt-notice-table{width:100%;border-collapse:collapse;background:#ffffff;box-shadow:0 2px 8px rgba(0,0,0,0.04);border-radius:8px;overflow:hidden;border:1px solid #e5e7eb;}
	.dnt-notice-table thead tr{background:#006a4e;color:#ffffff;text-align:left;font-size:0.95rem;}
	.dnt-notice-table th{padding:12px 15px;}
	.dnt-notice-col-date{width:20%;}
	.dnt-notice-col-action{width:18%;text-align:center;}
	.dnt-notice-table tbody tr{border-bottom:1px solid #e5e7eb;transition:background-color 0.2s ease;}
	.dnt-notice-table tbody tr:hover{background:#f9fafb;}
	.dnt-notice-date-cell{padding:12px 15px;font-weight:600;color:#006a4e;font-size:0.9rem;}
	.dnt-notice-title-cell{padding:12px 15px;}
	.dnt-notice-title-link{text-decoration:none;color:#1e293b;font-weight:600;font-size:0.95rem;transition:color 0.2s ease;}
	.dnt-notice-title-link:hover{color:#006a4e;}
	.dnt-notice-priority-badge{display:inline-block;margin-left:8px;padding:2px 8px;border-radius:999px;font-size:0.75rem;font-weight:700;background:#fee2e2;color:#b91c1c;vertical-align:middle;}
	.dnt-notice-action-cell{padding:12px 15px;text-align:center;}
	.dnt-notice-btn{padding:6px 12px;background:#006a4e;color:#ffffff;border-radius:4px;text-decoration:none;font-size:0.85rem;display:inline-block;}
	.dnt-pagination{display:flex;gap:6px;justify-content:center;align-items:center;flex-wrap:wrap;margin-top:30px;}
	.dnt-page-link{padding:8px 12px;text-decoration:none;border-radius:4px;font-weight:600;background:#e5e7eb;color:#333333;}
	.dnt-page-link.is-current{padding:8px 14px;background:#006a4e;color:#ffffff;}
	.dnt-notices-empty{padding:30px;text-align:center;background:#ffffff;border-radius:8px;border:1px solid #e5e7eb;color:#64748b;}
';
wp_add_inline_style( 'devnahian-main-style', $notices_inline_css );

// Dynamic Page Breadcrumb Banner from School Settings -> Pages.
if ( function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $page_id );
}
?>

	<!-- MAIN CONTENT -->
	<section class="dnt-page-section dnt-notices-section">
		<div class="dnt-container dnt-page-grid">

			<!-- Left Side: All Notices List -->
			<main class="dnt-page-content">
				<h2 class="dnt-section-heading">
					<svg class="dnt-icon-heading" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
						<path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
					</svg>
					<?php echo esc_html( $t( 'সর্বশেষ নোটিশসমূহ', 'Latest Notices' ) ); ?>
				</h2>

				<div class="dnt-notices-archive-wrapper">
					<?php if ( ! empty( $notices ) ) : ?>
						<div class="dnt-notice-table-responsive">
							<table class="dnt-notice-table">
								<thead>
									<tr>
										<th class="dnt-notice-col-date"><?php echo esc_html( $t( 'তারিখ', 'Date' ) ); ?></th>
										<th><?php echo esc_html( $t( 'নোটিশের শিরোনাম', 'Notice Title' ) ); ?></th>
										<th class="dnt-notice-col-action"><?php echo esc_html( $t( 'ডাউনলোড / দেখুন', 'Download / View' ) ); ?></th>
									</tr>
								</thead>
								<tbody>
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

										$time_stamp     = strtotime( (string) $date_raw );
										$formatted_date = $time_stamp ? gmdate( 'd F, Y', $time_stamp ) : '';
										$display_date   = $is_en ? $formatted_date : dnt_convert_to_bangla_nums( $formatted_date );
										$notice_url     = home_url( '/single-notice/?id=' . absint( $notice->id ) );
										$is_urgent      = ( isset( $notice->priority ) && in_array( strtolower( (string) $notice->priority ), array( 'urgent', 'high' ), true ) );
										?>
										<tr>
											<td class="dnt-notice-date-cell">
												<?php echo esc_html( $display_date ); ?>
											</td>
											<td class="dnt-notice-title-cell">
												<a href="<?php echo esc_url( $notice_url ); ?>" class="dnt-notice-title-link">
													<?php echo esc_html( $notice->title ); ?>
												</a>
												<?php if ( $is_urgent ) : ?>
													<span class="dnt-notice-priority-badge"><?php echo esc_html( $t( 'জরুরি', 'Urgent' ) ); ?></span>
												<?php endif; ?>
											</td>
											<td class="dnt-notice-action-cell">
												<a href="<?php echo esc_url( $notice_url ); ?>" class="dnt-btn dnt-btn-sm dnt-notice-btn">
													<?php echo esc_html( $t( 'বিস্তারিত ➔', 'Details ➔' ) ); ?>
												</a>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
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
						<div class="dnt-notices-empty">
							<p><?php echo esc_html( $t( 'বর্তমানে কোনো নোটিশ প্রকাশিত হয়নি।', 'No notices have been published at the moment.' ) ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>