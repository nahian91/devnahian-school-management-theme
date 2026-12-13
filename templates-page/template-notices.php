<?php
/**
 * Template Name: Template Notices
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

$total_count_label = $is_en ? (string) $total_notices : dnt_convert_to_bangla_nums( $total_notices );

$notices_inline_css = '
	.dnt-notices-section{padding:56px 0;}
	.dnt-notices-top-bar{
		display:flex;
		align-items:center;
		justify-content:space-between;
		gap:12px;
		flex-wrap:wrap;
		margin-bottom:22px;
		padding-bottom:14px;
		border-bottom:2px solid #e2e8f0;
	}
	.dnt-notices-top-bar .dnt-section-heading{
		margin:0;
		border:none;
		padding:0;
		display:flex;
		align-items:center;
		gap:10px;
	}
	.dnt-icon-heading{color:var(--dnt-color-primary, #006a4e);flex-shrink:0;}
	.dnt-notices-count-pill{
		display:inline-flex;
		align-items:center;
		gap:6px;
		padding:6px 14px;
		border-radius:999px;
		font-size:0.85rem;
		font-weight:700;
		background:#ecfdf5;
		color:#065f46;
		border:1px solid #a7f3d0;
	}
	.dnt-notice-card-box{
		background:#ffffff;
		border-radius:12px;
		border:1px solid #e2e8f0;
		box-shadow:0 8px 24px rgba(15,23,42,0.05);
		overflow:hidden;
	}
	.dnt-notice-table-responsive{overflow-x:auto;}
	.dnt-notice-table{
		width:100%;
		border-collapse:collapse;
		background:#ffffff;
	}
	.dnt-notice-table thead tr{
		background:linear-gradient(135deg, var(--dnt-color-primary, #006a4e) 0%, #047857 100%);
		color:#ffffff;
		text-align:left;
		font-size:0.94rem;
		letter-spacing:0.01em;
	}
	.dnt-notice-table th{
		padding:14px 18px;
		font-weight:700;
	}
	.dnt-notice-col-date{width:22%;}
	.dnt-notice-col-action{width:22%;text-align:right;}
	.dnt-notice-table tbody tr{
		border-bottom:1px solid #f1f5f9;
		transition:background-color 0.2s ease, transform 0.15s ease;
	}
	.dnt-notice-table tbody tr:last-child{border-bottom:none;}
	.dnt-notice-table tbody tr:hover{background:#f8fafc;}
	.dnt-notice-date-cell{
		padding:15px 18px;
		vertical-align:middle;
		white-space:nowrap;
	}
	.dnt-notice-date-badge{
		display:inline-flex;
		align-items:center;
		gap:6px;
		padding:5px 11px;
		border-radius:7px;
		background:#f0fdf4;
		color:#006a4e;
		border:1px solid #bbf7d0;
		font-weight:600;
		font-size:0.84rem;
	}
	.dnt-notice-title-cell{
		padding:15px 18px;
		vertical-align:middle;
	}
	.dnt-notice-title-link{
		display:block;
		text-decoration:none;
		color:#0f172a;
		font-weight:600;
		font-size:0.97rem;
		line-height:1.5;
		transition:color 0.2s ease;
	}
	.dnt-notice-title-link:hover{color:#006a4e;}
	.dnt-notice-meta-row{
		display:flex;
		align-items:center;
		gap:8px;
		flex-wrap:wrap;
		margin-top:6px;
	}
	.dnt-notice-type-tag{
		display:inline-block;
		padding:2px 9px;
		border-radius:999px;
		font-size:0.74rem;
		font-weight:600;
		background:#f1f5f9;
		color:#475569;
		border:1px solid #e2e8f0;
	}
	.dnt-notice-priority-badge{
		display:inline-flex;
		align-items:center;
		gap:4px;
		padding:2px 9px;
		border-radius:999px;
		font-size:0.74rem;
		font-weight:700;
		background:#fef2f2;
		color:#dc2626;
		border:1px solid #fecaca;
	}
	.dnt-notice-action-cell{
		padding:15px 18px;
		text-align:right;
		vertical-align:middle;
		white-space:nowrap;
	}
	.dnt-notice-actions{
		display:inline-flex;
		align-items:center;
		justify-content:flex-end;
		gap:8px;
	}
	.dnt-notice-btn{
		display:inline-flex;
		align-items:center;
		justify-content:center;
		gap:6px;
		padding:7px 14px;
		background:var(--dnt-color-primary, #006a4e);
		color:#ffffff !important;
		border-radius:7px;
		text-decoration:none;
		font-size:0.84rem;
		font-weight:600;
		border:1px solid var(--dnt-color-primary, #006a4e);
		box-shadow:0 2px 6px rgba(0,106,78,0.18);
		transition:all 0.2s ease;
	}
	.dnt-notice-btn:hover{
		background:#004d38;
		border-color:#004d38;
		transform:translateY(-1px);
		box-shadow:0 4px 10px rgba(0,106,78,0.26);
	}
	.dnt-notice-btn svg{transition:transform 0.2s ease;}
	.dnt-notice-btn:hover svg{transform:translateX(2px);}
	.dnt-notice-dl-btn{
		display:inline-flex;
		align-items:center;
		justify-content:center;
		width:34px;
		height:34px;
		border-radius:7px;
		background:#f8fafc;
		color:#006a4e;
		border:1px solid #cbd5e1;
		text-decoration:none;
		transition:all 0.2s ease;
	}
	.dnt-notice-dl-btn:hover{
		background:#ecfdf5;
		border-color:#006a4e;
		color:#004d38;
	}
	.dnt-pagination{
		display:flex;
		gap:7px;
		justify-content:center;
		align-items:center;
		flex-wrap:wrap;
		margin-top:26px;
	}
	.dnt-page-link{
		display:inline-flex;
		align-items:center;
		justify-content:center;
		min-width:38px;
		height:38px;
		padding:0 13px;
		text-decoration:none;
		border-radius:8px;
		font-size:0.88rem;
		font-weight:600;
		background:#ffffff;
		color:#334155;
		border:1px solid #cbd5e1;
		transition:all 0.2s ease;
	}
	.dnt-page-link:hover{
		background:#f0fdf4;
		border-color:#006a4e;
		color:#006a4e;
	}
	.dnt-page-link.is-current{
		background:var(--dnt-color-primary, #006a4e);
		border-color:var(--dnt-color-primary, #006a4e);
		color:#ffffff;
		box-shadow:0 3px 8px rgba(0,106,78,0.22);
	}
	.dnt-notices-empty{
		padding:42px 24px;
		text-align:center;
		background:#ffffff;
		border-radius:12px;
		border:1px solid #e2e8f0;
		color:#64748b;
		font-size:0.96rem;
	}
	@media screen and (max-width:768px){
		.dnt-notice-table thead{display:none;}
		.dnt-notice-table, .dnt-notice-table tbody, .dnt-notice-table tr, .dnt-notice-table td{display:block;width:100%;}
		.dnt-notice-table tbody tr{padding:14px 16px;border-bottom:1px solid #e2e8f0;}
		.dnt-notice-date-cell, .dnt-notice-title-cell, .dnt-notice-action-cell{padding:4px 0;text-align:left;}
		.dnt-notice-action-cell{margin-top:8px;}
		.dnt-notice-actions{justify-content:flex-start;}
	}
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
				<div class="dnt-notices-top-bar">
					<h2 class="dnt-section-heading">
						<svg class="dnt-icon-heading" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
							<path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
						</svg>
						<span><?php echo esc_html( $t( 'সর্বশেষ নোটিশসমূহ', 'Latest Notices' ) ); ?></span>
					</h2>

					<?php if ( $total_notices > 0 ) : ?>
						<span class="dnt-notices-count-pill">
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

				<div class="dnt-notices-archive-wrapper">
					<?php if ( ! empty( $notices ) ) : ?>
						<div class="dnt-notice-card-box">
							<div class="dnt-notice-table-responsive">
								<table class="dnt-notice-table">
									<thead>
										<tr>
											<th class="dnt-notice-col-date"><?php echo esc_html( $t( 'প্রকাশের তারিখ', 'Published Date' ) ); ?></th>
											<th><?php echo esc_html( $t( 'নোটিশের শিরোনাম', 'Notice Title' ) ); ?></th>
											<th class="dnt-notice-col-action"><?php echo esc_html( $t( 'অ্যাকশন', 'Action' ) ); ?></th>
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
											$notice_type    = ! empty( $notice->notice_type ) ? (string) $notice->notice_type : '';
											$attachment_url = ! empty( $notice->attachment_url ) ? (string) $notice->attachment_url : '';
											?>
											<tr>
												<td class="dnt-notice-date-cell">
													<span class="dnt-notice-date-badge">
														<svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor" aria-hidden="true">
															<path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20a2 2 0 0 0 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2z"/>
														</svg>
														<span><?php echo esc_html( $display_date ); ?></span>
													</span>
												</td>
												<td class="dnt-notice-title-cell">
													<a href="<?php echo esc_url( $notice_url ); ?>" class="dnt-notice-title-link">
														<?php echo esc_html( $notice->title ); ?>
													</a>
													<?php if ( '' !== $notice_type || $is_urgent ) : ?>
														<div class="dnt-notice-meta-row">
															<?php if ( '' !== $notice_type ) : ?>
																<span class="dnt-notice-type-tag"><?php echo esc_html( $notice_type ); ?></span>
															<?php endif; ?>
															<?php if ( $is_urgent ) : ?>
																<span class="dnt-notice-priority-badge">
																	<span>●</span>
																	<span><?php echo esc_html( $t( 'জরুরি', 'Urgent' ) ); ?></span>
																</span>
															<?php endif; ?>
														</div>
													<?php endif; ?>
												</td>
												<td class="dnt-notice-action-cell">
													<div class="dnt-notice-actions">
														<?php if ( '' !== $attachment_url ) : ?>
															<a href="<?php echo esc_url( $attachment_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnt-notice-dl-btn" title="<?php echo esc_attr( $t( 'সংযুক্ত ফাইল ডাউনলোড করুন', 'Download Attachment' ) ); ?>">
																<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
																	<path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/>
																</svg>
															</a>
														<?php endif; ?>
														<a href="<?php echo esc_url( $notice_url ); ?>" class="dnt-notice-btn">
															<span><?php echo esc_html( $t( 'বিস্তারিত', 'View Details' ) ); ?></span>
															<svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor" aria-hidden="true">
																<path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/>
															</svg>
														</a>
													</div>
												</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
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