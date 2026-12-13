<?php
/**
 * Template Name: Templat Notices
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

$table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) ) === $table_name );

$total_notices = 0;
$notices       = array();

if ( $table_exists ) {
	$total_notices = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT COUNT(id) FROM `{$table_name}` WHERE status = %s AND ( LOWER(item_type) = %s OR item_type = %s )",
			'Published',
			'notice',
			''
		)
	);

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
}

$total_pages       = ( $total_notices > 0 ) ? (int) ceil( $total_notices / $per_page ) : 0;
$total_count_label = $is_en ? (string) $total_notices : dnt_convert_to_bangla_nums( $total_notices );

$notices_inline_css = '
	.dnt-nl-header{
		display:flex !important;
		align-items:center !important;
		justify-content:space-between !important;
		gap:12px !important;
		flex-wrap:wrap !important;
		margin-bottom:22px !important;
		padding-bottom:14px !important;
		border-bottom:2px solid #e2e8f0 !important;
	}
	.dnt-nl-header .dnt-section-heading{
		margin:0 !important;
		padding:0 !important;
		border:none !important;
		display:inline-flex !important;
		align-items:center !important;
		gap:9px !important;
	}
	.dnt-nl-count{
		display:inline-flex !important;
		align-items:center !important;
		gap:6px !important;
		padding:6px 14px !important;
		border-radius:999px !important;
		font-size:13px !important;
		font-weight:700 !important;
		background:#ecfdf5 !important;
		color:#065f46 !important;
		border:1px solid #a7f3d0 !important;
	}
	.dnt-nl-list{
		display:flex !important;
		flex-direction:column !important;
		gap:14px !important;
	}
	.dnt-nl-item{
		display:flex !important;
		align-items:center !important;
		justify-content:space-between !important;
		gap:18px !important;
		background:#ffffff !important;
		border:1px solid #e2e8f0 !important;
		border-left:4px solid var(--dnt-color-primary, #006a4e) !important;
		border-radius:10px !important;
		padding:16px 20px !important;
		box-shadow:0 2px 10px rgba(15,23,42,0.04) !important;
		transition:transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease !important;
	}
	.dnt-nl-item:hover{
		transform:translateY(-2px) !important;
		box-shadow:0 8px 22px rgba(15,23,42,0.08) !important;
		border-color:#86efac !important;
	}
	.dnt-nl-date-box{
		width:76px !important;
		min-width:76px !important;
		background:#f0fdf4 !important;
		border:1px solid #bbf7d0 !important;
		border-radius:9px !important;
		padding:8px 6px !important;
		text-align:center !important;
		flex-shrink:0 !important;
	}
	.dnt-nl-date-day{
		display:block !important;
		font-size:20px !important;
		font-weight:800 !important;
		line-height:1.15 !important;
		color:#006a4e !important;
	}
	.dnt-nl-date-my{
		display:block !important;
		font-size:11.5px !important;
		font-weight:600 !important;
		color:#065f46 !important;
		margin-top:3px !important;
		line-height:1.2 !important;
	}
	.dnt-nl-body{
		flex:1 !important;
		min-width:0 !important;
	}
	.dnt-nl-title{
		display:block !important;
		font-size:16px !important;
		font-weight:700 !important;
		color:#0f172a !important;
		text-decoration:none !important;
		line-height:1.45 !important;
		margin-bottom:7px !important;
		transition:color 0.2s ease !important;
	}
	.dnt-nl-title:hover{
		color:#006a4e !important;
	}
	.dnt-nl-meta{
		display:flex !important;
		align-items:center !important;
		gap:8px !important;
		flex-wrap:wrap !important;
	}
	.dnt-nl-tag{
		display:inline-flex !important;
		align-items:center !important;
		padding:2px 10px !important;
		border-radius:999px !important;
		font-size:12px !important;
		font-weight:600 !important;
		background:#f1f5f9 !important;
		color:#475569 !important;
		border:1px solid #e2e8f0 !important;
	}
	.dnt-nl-urgent{
		display:inline-flex !important;
		align-items:center !important;
		gap:5px !important;
		padding:2px 10px !important;
		border-radius:999px !important;
		font-size:12px !important;
		font-weight:700 !important;
		background:#fef2f2 !important;
		color:#dc2626 !important;
		border:1px solid #fecaca !important;
	}
	.dnt-nl-actions{
		display:inline-flex !important;
		align-items:center !important;
		gap:8px !important;
		flex-shrink:0 !important;
	}
	.dnt-nl-btn{
		display:inline-flex !important;
		align-items:center !important;
		justify-content:center !important;
		gap:6px !important;
		padding:9px 16px !important;
		background:var(--dnt-color-primary, #006a4e) !important;
		color:#ffffff !important;
		border:1px solid var(--dnt-color-primary, #006a4e) !important;
		border-radius:7px !important;
		font-size:13.5px !important;
		font-weight:600 !important;
		line-height:1.2 !important;
		text-decoration:none !important;
		white-space:nowrap !important;
		box-shadow:0 2px 6px rgba(0,106,78,0.18) !important;
		transition:all 0.2s ease !important;
	}
	.dnt-nl-btn:hover{
		background:#004d38 !important;
		border-color:#004d38 !important;
		color:#ffffff !important;
		transform:translateY(-1px) !important;
	}
	.dnt-nl-dl{
		display:inline-flex !important;
		align-items:center !important;
		justify-content:center !important;
		width:36px !important;
		height:36px !important;
		border-radius:7px !important;
		background:#f8fafc !important;
		color:#006a4e !important;
		border:1px solid #cbd5e1 !important;
		text-decoration:none !important;
		transition:all 0.2s ease !important;
	}
	.dnt-nl-dl:hover{
		background:#ecfdf5 !important;
		border-color:#006a4e !important;
	}
	.dnt-nl-pagination{
		display:flex !important;
		gap:7px !important;
		justify-content:center !important;
		align-items:center !important;
		flex-wrap:wrap !important;
		margin-top:28px !important;
	}
	.dnt-nl-page-link{
		display:inline-flex !important;
		align-items:center !important;
		justify-content:center !important;
		min-width:38px !important;
		height:38px !important;
		padding:0 13px !important;
		text-decoration:none !important;
		border-radius:8px !important;
		font-size:14px !important;
		font-weight:600 !important;
		background:#ffffff !important;
		color:#334155 !important;
		border:1px solid #cbd5e1 !important;
		transition:all 0.2s ease !important;
	}
	.dnt-nl-page-link:hover{
		background:#f0fdf4 !important;
		border-color:#006a4e !important;
		color:#006a4e !important;
	}
	.dnt-nl-page-link.is-current{
		background:var(--dnt-color-primary, #006a4e) !important;
		border-color:var(--dnt-color-primary, #006a4e) !important;
		color:#ffffff !important;
	}
	.dnt-nl-empty{
		padding:42px 24px !important;
		text-align:center !important;
		background:#ffffff !important;
		border-radius:12px !important;
		border:1px solid #e2e8f0 !important;
		color:#64748b !important;
	}
	@media screen and (max-width:640px){
		.dnt-nl-item{
			flex-direction:column !important;
			align-items:flex-start !important;
			gap:12px !important;
		}
		.dnt-nl-date-box{
			width:auto !important;
			display:inline-flex !important;
			align-items:center !important;
			gap:6px !important;
			padding:4px 12px !important;
		}
		.dnt-nl-date-day{font-size:14px !important;}
		.dnt-nl-date-my{margin-top:0 !important;font-size:13px !important;}
		.dnt-nl-actions{width:100% !important;}
		.dnt-nl-btn{flex:1 !important;}
	}
';
wp_add_inline_style( 'devnahian-main-style', $notices_inline_css );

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

							$display_day = $is_en ? $day_raw : dnt_convert_to_bangla_nums( $day_raw );
							$display_my  = $is_en ? $my_raw : dnt_convert_to_bangla_nums( $my_raw );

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
													<span>●</span>
													<span><?php echo esc_html( $t( 'জরুরি', 'Urgent' ) ); ?></span>
												</span>
											<?php endif; ?>
										</div>
									<?php endif; ?>
								</div>

								<div class="dnt-nl-actions">
									<?php if ( '' !== $attachment_url ) : ?>
										<a href="<?php echo esc_url( $attachment_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnt-nl-dl" title="<?php echo esc_attr( $t( 'ডাউনলোড করুন', 'Download Attachment' ) ); ?>">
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
						<div class="dnt-nl-pagination">
							<?php
							if ( $paged > 1 ) {
								$prev_link = add_query_arg( 'paged', $paged - 1, get_permalink() );
								echo '<a href="' . esc_url( $prev_link ) . '" class="dnt-nl-page-link">' . esc_html( $t( '« পূর্ববর্তী', '« Previous' ) ) . '</a>';
							}

							for ( $i = 1; $i <= $total_pages; $i++ ) {
								$active_class = ( $i === $paged ) ? ' is-current' : '';
								$page_link    = add_query_arg( 'paged', $i, get_permalink() );
								$page_label   = $is_en ? (string) $i : dnt_convert_to_bangla_nums( $i );
								echo '<a href="' . esc_url( $page_link ) . '" class="dnt-nl-page-link' . esc_attr( $active_class ) . '">' . esc_html( $page_label ) . '</a>';
							}

							if ( $paged < $total_pages ) {
								$next_link = add_query_arg( 'paged', $paged + 1, get_permalink() );
								echo '<a href="' . esc_url( $next_link ) . '" class="dnt-nl-page-link">' . esc_html( $t( 'পরবর্তী »', 'Next »' ) ) . '</a>';
							}
							?>
						</div>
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