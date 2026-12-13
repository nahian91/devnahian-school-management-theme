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
$per_page   = 8;
$offset     = ( $paged - 1 ) * $per_page;
$table_name = esc_sql( $wpdb->prefix . 'devnahian_notices' );

$table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) ) === $table_name );

$total_events = 0;
$events       = array();

if ( $table_exists ) {
	$total_events = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT COUNT(id) FROM `{$table_name}` WHERE status = %s AND ( LOWER(item_type) = %s OR LOWER(notice_type) = %s )",
			'Published',
			'event',
			'event'
		)
	);

	$events = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT * FROM `{$table_name}`
			 WHERE status = %s AND ( LOWER(item_type) = %s OR LOWER(notice_type) = %s )
			 ORDER BY COALESCE(NULLIF(event_date, '1970-01-01'), NULLIF(publish_date, '1970-01-01'), created_at) DESC, id DESC
			 LIMIT %d OFFSET %d",
			'Published',
			'event',
			'event',
			$per_page,
			$offset
		)
	);
}

$total_pages       = ( $total_events > 0 ) ? (int) ceil( $total_events / $per_page ) : 0;
$total_count_label = $is_en ? (string) $total_events : dnt_convert_to_bangla_nums( $total_events );

$events_inline_css = '
	.dnt-events-section{padding:56px 0;}
	.dnt-events-top-bar{
		display:flex;
		align-items:center;
		justify-content:space-between;
		gap:12px;
		flex-wrap:wrap;
		margin-bottom:24px;
		padding-bottom:14px;
		border-bottom:2px solid #e2e8f0;
	}
	.dnt-events-top-bar .dnt-section-heading{
		margin:0;
		border:none;
		padding:0;
		display:flex;
		align-items:center;
		gap:10px;
	}
	.dnt-icon-heading{color:var(--dnt-color-primary, #006a4e);flex-shrink:0;}
	.dnt-events-count-pill{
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
	.dnt-event-grid{
		display:grid;
		grid-template-columns:repeat(2,minmax(0,1fr));
		gap:22px;
		align-items:stretch;
	}
	.dnt-event-card{
		background:#ffffff;
		border:1px solid #e2e8f0;
		border-top:3px solid var(--dnt-color-primary, #006a4e);
		border-radius:12px;
		overflow:hidden;
		box-shadow:0 4px 16px rgba(15,23,42,0.05);
		display:flex;
		flex-direction:column;
		height:100%;
		transition:transform 0.25s ease,box-shadow 0.25s ease,border-color 0.25s ease;
	}
	.dnt-event-card:hover{
		transform:translateY(-4px);
		box-shadow:0 12px 26px rgba(15,23,42,0.09);
		border-color:#a7f3d0;
	}
	.dnt-event-thumb{
		position:relative;
		height:190px;
		background-color:#f1f5f9;
		background-size:cover;
		background-position:center;
	}
	.dnt-event-date-badge{
		position:absolute;
		top:12px;
		right:12px;
		display:inline-flex;
		align-items:center;
		gap:5px;
		background:var(--dnt-color-primary, #006a4e);
		color:#ffffff;
		padding:5px 11px;
		border-radius:7px;
		font-size:0.8rem;
		font-weight:600;
		box-shadow:0 3px 8px rgba(0,0,0,0.18);
	}
	.dnt-event-meta-top{
		display:flex;
		align-items:center;
		justify-content:space-between;
		gap:8px;
		flex-wrap:wrap;
		margin-bottom:10px;
	}
	.dnt-event-date-pill{
		display:inline-flex;
		align-items:center;
		gap:6px;
		padding:4px 10px;
		border-radius:6px;
		background:#f0fdf4;
		color:#006a4e;
		border:1px solid #bbf7d0;
		font-size:0.8rem;
		font-weight:600;
	}
	.dnt-event-cat-tag{
		display:inline-block;
		padding:3px 10px;
		border-radius:999px;
		font-size:0.74rem;
		font-weight:600;
		background:#f1f5f9;
		color:#475569;
		border:1px solid #e2e8f0;
	}
	.dnt-event-body{
		padding:20px;
		display:flex;
		flex-direction:column;
		flex:1;
	}
	.dnt-event-title{
		font-size:1.08rem;
		margin:0 0 10px;
		line-height:1.45;
	}
	.dnt-event-title-link{
		text-decoration:none;
		color:#0f172a;
		font-weight:700;
		transition:color 0.2s ease;
	}
	.dnt-event-title-link:hover{color:#006a4e;}
	.dnt-event-excerpt{
		color:#475569;
		font-size:0.9rem;
		line-height:1.6;
		margin:0 0 18px;
		display:-webkit-box;
		-webkit-line-clamp:3;
		-webkit-box-orient:vertical;
		overflow:hidden;
	}
	.dnt-event-footer{
		margin-top:auto;
		padding-top:12px;
		border-top:1px solid #f1f5f9;
		display:flex;
		align-items:center;
		justify-content:space-between;
		gap:10px;
	}
	.dnt-event-readmore{
		display:inline-flex;
		align-items:center;
		justify-content:center;
		gap:6px;
		padding:7px 14px;
		border-radius:7px;
		font-size:0.84rem;
		font-weight:600;
		text-decoration:none;
		background:var(--dnt-color-primary, #006a4e);
		color:#ffffff !important;
		border:1px solid var(--dnt-color-primary, #006a4e);
		box-shadow:0 2px 6px rgba(0,106,78,0.18);
		transition:all 0.2s ease;
	}
	.dnt-event-readmore:hover{
		background:#004d38;
		border-color:#004d38;
		transform:translateY(-1px);
	}
	.dnt-event-readmore svg{transition:transform 0.2s ease;}
	.dnt-event-readmore:hover svg{transform:translateX(2px);}
	.dnt-pagination{
		display:flex;
		gap:7px;
		justify-content:center;
		align-items:center;
		flex-wrap:wrap;
		margin-top:32px;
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
	.dnt-events-empty{
		padding:42px 24px;
		text-align:center;
		background:#ffffff;
		border-radius:12px;
		border:1px solid #e2e8f0;
		color:#64748b;
		font-size:0.96rem;
	}
	@media screen and (max-width:680px){
		.dnt-event-grid{grid-template-columns:1fr;}
	}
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
								$display_date   = $is_en ? $formatted_date : dnt_convert_to_bangla_nums( $formatted_date );

								$raw_excerpt = ! empty( $event->description ) ? $event->description : ( ! empty( $event->content ) ? $event->content : '' );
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

										<?php if ( '' !== $raw_excerpt ) : ?>
											<p class="dnt-event-excerpt">
												<?php echo esc_html( wp_strip_all_tags( $raw_excerpt ) ); ?>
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