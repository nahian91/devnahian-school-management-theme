<?php
/**
 * Template Name: Template Gallery
 *
 * @package Devnahian_School_Website
 * @subpackage DNT_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $wpdb;

$t = static function ( $bn, $en ) {
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	return '' !== $bn ? $bn : $en;
};

$is_en = function_exists( 'devnahian_get_current_lang' )
	? ( 'en' === devnahian_get_current_lang() )
	: ( 0 === strpos( strtolower( (string) determine_locale() ), 'en' ) );

$format_num = static function ( $num ) use ( $is_en ) {
	$str = (string) (int) $num;
	if ( $is_en ) {
		return $str;
	}
	if ( function_exists( 'devnahian_convert_to_bangla_nums' ) ) {
		return devnahian_convert_to_bangla_nums( $str );
	}
	return str_replace(
		array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' ),
		array( '০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯' ),
		$str
	);
};

$page_id = get_queried_object_id();
if ( ! $page_id ) {
	global $post;
	$page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$base_page_url = $page_id ? get_permalink( $page_id ) : home_url( '/' );
if ( isset( $_GET['lang'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$req_lang = sanitize_key( wp_unslash( $_GET['lang'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( in_array( $req_lang, array( 'bn', 'en' ), true ) ) {
		$base_page_url = add_query_arg( 'lang', $req_lang, $base_page_url );
	}
}

$table_albums = esc_sql( $wpdb->prefix . 'devnahian_gallery_albums' );
$table_photos = esc_sql( $wpdb->prefix . 'devnahian_gallery_photos' );

$albums_table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_albums ) ) === $table_albums );
$photos_table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_photos ) ) === $table_photos );

$active_cat = isset( $_GET['album_cat'] ) ? sanitize_text_field( wp_unslash( $_GET['album_cat'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( '' === $active_cat ) {
	$active_cat = 'all';
}

$per_page   = 6;
$album_page = isset( $_GET['album_page'] ) ? absint( wp_unslash( $_GET['album_page'] ) ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( $album_page < 1 ) {
	$album_page = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
}

$total_albums   = 0;
$total_pages    = 1;
$albums         = array();
$all_categories = array();

if ( $albums_table_exists ) {
	$all_categories = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT DISTINCT category FROM `{$table_albums}` WHERE LOWER(status) = %s AND category IS NOT NULL AND category != '' ORDER BY category ASC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			'published'
		)
	);

	if ( 'all' !== $active_cat ) {
		$total_albums = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(id) FROM `{$table_albums}` WHERE LOWER(status) = %s AND category = %s", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'published',
				$active_cat
			)
		);
	} else {
		$total_albums = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(id) FROM `{$table_albums}` WHERE LOWER(status) = %s", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'published'
			)
		);
	}

	$total_pages = max( 1, (int) ceil( $total_albums / $per_page ) );
	if ( $album_page > $total_pages ) {
		$album_page = $total_pages;
	}
	$offset = ( $album_page - 1 ) * $per_page;

	if ( 'all' !== $active_cat ) {
		$albums = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT id, title, category, cover_image FROM `{$table_albums}` WHERE LOWER(status) = %s AND category = %s ORDER BY id DESC LIMIT %d OFFSET %d", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'published',
				$active_cat,
				$per_page,
				$offset
			)
		);
	} else {
		$albums = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT id, title, category, cover_image FROM `{$table_albums}` WHERE LOWER(status) = %s ORDER BY id DESC LIMIT %d OFFSET %d", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				'published',
				$per_page,
				$offset
			)
		);
	}
}

// Batch-load photos for current page's albums.
$photos_by_album = array();
if ( $photos_table_exists && ! empty( $albums ) ) {
	$album_ids = array_values( array_filter( array_map( 'absint', wp_list_pluck( $albums, 'id' ) ) ) );
	if ( ! empty( $album_ids ) ) {
		$placeholders = implode( ',', array_fill( 0, count( $album_ids ), '%d' ) );
		$photo_rows   = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT album_id, image_url, caption FROM `{$table_photos}` WHERE album_id IN ({$placeholders}) ORDER BY id ASC", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$album_ids
			)
		);
		if ( ! empty( $photo_rows ) ) {
			foreach ( $photo_rows as $pr ) {
				$aid = absint( $pr->album_id );
				if ( ! isset( $photos_by_album[ $aid ] ) ) {
					$photos_by_album[ $aid ] = array();
				}
				if ( ! empty( $pr->image_url ) ) {
					$photos_by_album[ $aid ][] = array(
						'url'     => esc_url_raw( $pr->image_url ),
						'caption' => isset( $pr->caption ) ? sanitize_text_field( (string) $pr->caption ) : '',
					);
				}
			}
		}
	}
}

$empty_album_alert = $t( 'এই অ্যালবামে কোনো ছবি পাওয়া যায়নি।', 'No photos found in this album.' );
$blank_img_src     = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';

// Dynamic Page Breadcrumb Banner from School Settings -> Pages.
if ( function_exists( 'devnahian_render_page_breadcrumb_banner' ) ) {
	devnahian_render_page_breadcrumb_banner( $page_id );
}
?>

	<!-- Main Content Section -->
	<section class="dnt-page-section">
		<div class="dnt-container">
			<main class="dnt-page-content dnt-gallery-main">
				<h2 class="dnt-section-heading">
					<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" class="dnt-icon-heading" aria-hidden="true">
						<path d="M4 4h3l2-2h6l2 2h3c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2zm8 3c-2.76 0-5 2.24-5 5s2.24 5 5 5 5-2.24 5-5-2.24-5-5-5zm0 8c-1.65 0-3-1.35-3-3s1.35-3 3-3 3 1.35 3 3-1.35 3-3 3z"/>
					</svg>
					<?php echo esc_html( $t( 'স্থিরচিত্র অ্যালবাম', 'Photo Albums' ) ); ?>
				</h2>

				<?php if ( ! empty( $all_categories ) ) : ?>
					<!-- Category Filters -->
					<div class="dnt-gallery-filter">
						<?php $all_url = remove_query_arg( array( 'album_cat', 'album_page' ), $base_page_url ); ?>
						<a href="<?php echo esc_url( $all_url ); ?>"
						   class="dnt-filter-btn <?php echo ( 'all' === $active_cat ) ? 'active' : ''; ?>">
							<?php echo esc_html( $t( 'সব অ্যালবাম', 'All Albums' ) ); ?>
						</a>
						<?php foreach ( $all_categories as $cat ) : ?>
							<?php
							$cat_url   = add_query_arg(
								array(
									'album_cat' => rawurlencode( (string) $cat ),
								),
								remove_query_arg( 'album_page', $base_page_url )
							);
							$is_active = ( (string) $cat === (string) $active_cat );
							?>
							<a href="<?php echo esc_url( $cat_url ); ?>"
							   class="dnt-filter-btn <?php echo $is_active ? 'active' : ''; ?>">
								<?php echo esc_html( $cat ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $albums ) ) : ?>
					<!-- Album Grid -->
					<div class="dnt-gallery-grid">
						<?php
						foreach ( $albums as $album ) :
							$album_id    = absint( $album->id );
							$slide_items = isset( $photos_by_album[ $album_id ] ) ? $photos_by_album[ $album_id ] : array();

							$cover_image = ! empty( $album->cover_image )
								? $album->cover_image
								: ( ! empty( $slide_items[0]['url'] ) ? $slide_items[0]['url'] : '' );

							$cat_slug    = ! empty( $album->category ) ? sanitize_title( $album->category ) : 'general';
							$json_photos = wp_json_encode( $slide_items );
							$cat_label   = ! empty( $album->category ) ? $album->category : $t( 'অ্যালবাম', 'Album' );
							$photo_count = count( $slide_items );
							$count_str   = $format_num( $photo_count );
							$count_text  = $is_en
								? sprintf( '%s (%s %s)', $cat_label, $count_str, ( 1 === $photo_count ? 'Photo' : 'Photos' ) )
								: sprintf( '%s (%sটি ছবি)', $cat_label, $count_str );
							?>
							<div class="dnt-gallery-item" data-category="<?php echo esc_attr( $cat_slug ); ?>">
								<div class="dnt-gallery-thumb dnt-open-album"
									 data-title="<?php echo esc_attr( $album->title ); ?>"
									 data-photos="<?php echo esc_attr( $json_photos ); ?>">

									<?php if ( '' !== $cover_image ) : ?>
										<img src="<?php echo esc_url( $cover_image ); ?>" alt="<?php echo esc_attr( $album->title ); ?>" loading="lazy" decoding="async">
									<?php else : ?>
										<div class="dnt-gallery-no-img">
											<svg viewBox="0 0 24 24" width="42" height="42" fill="currentColor" aria-hidden="true">
												<path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
											</svg>
										</div>
									<?php endif; ?>

									<div class="dnt-gallery-overlay">
										<span class="dnt-icon-wrapper">
											<svg viewBox="0 0 24 24" fill="#fff" width="28" height="28" aria-hidden="true">
												<path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
											</svg>
										</span>
									</div>
								</div>
								<div class="dnt-gallery-info dnt-open-album"
									 data-title="<?php echo esc_attr( $album->title ); ?>"
									 data-photos="<?php echo esc_attr( $json_photos ); ?>">
									<div class="dnt-gallery-title"><?php echo esc_html( $album->title ); ?></div>
									<div class="dnt-gallery-tag"><?php echo esc_html( $count_text ); ?></div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>

					<?php if ( $total_pages > 1 ) : ?>
						<?php
						$build_page_url = static function ( $target_page ) use ( $base_page_url, $active_cat ) {
							$args = array();
							if ( 'all' !== $active_cat ) {
								$args['album_cat'] = rawurlencode( $active_cat );
							}
							if ( $target_page > 1 ) {
								$args['album_page'] = $target_page;
							}
							$clean = remove_query_arg( array( 'album_cat', 'album_page', 'paged' ), $base_page_url );
							return ! empty( $args ) ? add_query_arg( $args, $clean ) : $clean;
						};

						$prev_label = $t( 'পূর্ববর্তী', 'Prev' );
						$next_label = $t( 'পরবর্তী', 'Next' );
						?>
						<nav class="dnt-gallery-pagination" aria-label="<?php echo esc_attr( $t( 'অ্যালবাম পেজিনেশন', 'Album Pagination' ) ); ?>">
							<?php if ( $album_page > 1 ) : ?>
								<a href="<?php echo esc_url( $build_page_url( $album_page - 1 ) ); ?>" class="dnt-page-link">&laquo; <?php echo esc_html( $prev_label ); ?></a>
							<?php endif; ?>

							<?php
							for ( $i = 1; $i <= $total_pages; $i++ ) :
								if ( 1 === $i || $total_pages === $i || abs( $i - $album_page ) <= 2 ) :
									if ( $i === $album_page ) :
										?>
										<span class="dnt-page-current" aria-current="page"><?php echo esc_html( $format_num( $i ) ); ?></span>
									<?php else : ?>
										<a href="<?php echo esc_url( $build_page_url( $i ) ); ?>" class="dnt-page-link"><?php echo esc_html( $format_num( $i ) ); ?></a>
										<?php
									endif;
								elseif ( 2 === $i && $album_page > 4 ) :
									?>
									<span class="dnt-page-dots">&hellip;</span>
								<?php elseif ( $total_pages - 1 === $i && $album_page < $total_pages - 3 ) : ?>
									<span class="dnt-page-dots">&hellip;</span>
									<?php
								endif;
							endfor;
							?>

							<?php if ( $album_page < $total_pages ) : ?>
								<a href="<?php echo esc_url( $build_page_url( $album_page + 1 ) ); ?>" class="dnt-page-link"><?php echo esc_html( $next_label ); ?> &raquo;</a>
							<?php endif; ?>
						</nav>
					<?php endif; ?>
				<?php else : ?>
					<p class="dnt-gallery-empty"><?php echo esc_html( $t( 'কোনো গ্যালারি অ্যালবাম পাওয়া যায়নি।', 'No gallery albums found.' ) ); ?></p>
				<?php endif; ?>

			</main>
		</div>
	</section>

	<!-- Popup Lightbox Modal Structure -->
	<div id="dntAlbumModal"
		 class="dnt-popup-modal"
		 role="dialog"
		 aria-modal="true"
		 aria-labelledby="dntPopupTitle"
		 aria-hidden="true"
		 data-is-en="<?php echo $is_en ? 'true' : 'false'; ?>"
		 data-empty-alert="<?php echo esc_attr( $empty_album_alert ); ?>">
		<div class="dnt-popup-backdrop"></div>
		<div class="dnt-popup-dialog">
			<button type="button" class="dnt-popup-close" id="dntPopupClose" aria-label="<?php echo esc_attr( $t( 'বন্ধ করুন', 'Close' ) ); ?>">&times;</button>
			<h3 id="dntPopupTitle" class="dnt-popup-title"></h3>

			<div class="dnt-popup-slider">
				<button type="button" class="dnt-slide-nav dnt-prev-btn" id="dntSlidePrev" aria-label="<?php echo esc_attr( $t( 'পূর্ববর্তী ছবি', 'Previous Photo' ) ); ?>">&#10094;</button>
				<div class="dnt-slide-viewport">
					<img id="dntPopupImg" src="<?php echo esc_attr( $blank_img_src ); ?>" alt="<?php echo esc_attr( $t( 'অ্যালবাম ছবি', 'Album Photo' ) ); ?>">
					<p id="dntSlideCaption" class="dnt-slide-caption"></p>
				</div>
				<button type="button" class="dnt-slide-nav dnt-next-btn" id="dntSlideNext" aria-label="<?php echo esc_attr( $t( 'পরবর্তী ছবি', 'Next Photo' ) ); ?>">&#10095;</button>
			</div>

			<div class="dnt-slide-counter" id="dntSlideCounter">1 / 1</div>
		</div>
	</div>

<?php get_footer(); ?>