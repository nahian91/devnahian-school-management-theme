<?php
/**
 * Template Name: Template Gallery.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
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

$to_bn_digits = static function ( $val ) {
	return str_replace(
		array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' ),
		array( '০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯' ),
		(string) $val
	);
};

$format_num = static function ( $num ) use ( $is_en, $to_bn_digits ) {
	$str = (string) (int) $num;
	return $is_en ? $str : $to_bn_digits( $str );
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

// Safe check if custom gallery tables exist.
$albums_table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_albums ) ) === $table_albums );
$photos_table_exists = ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_photos ) ) === $table_photos );

$active_cat = isset( $_GET['album_cat'] ) ? sanitize_text_field( wp_unslash( $_GET['album_cat'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
if ( '' === $active_cat ) {
	$active_cat = 'all';
}

// Use dedicated query param 'album_page' so WordPress canonical redirect never strips it on static Pages.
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
			"SELECT DISTINCT category FROM `{$table_albums}` WHERE LOWER(status) = %s AND category IS NOT NULL AND category != '' ORDER BY category ASC",
			'published'
		)
	);

	if ( 'all' !== $active_cat ) {
		$total_albums = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(id) FROM `{$table_albums}` WHERE LOWER(status) = %s AND category = %s",
				'published',
				$active_cat
			)
		);
	} else {
		$total_albums = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(id) FROM `{$table_albums}` WHERE LOWER(status) = %s",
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
				"SELECT * FROM `{$table_albums}` WHERE LOWER(status) = %s AND category = %s ORDER BY id DESC LIMIT %d OFFSET %d",
				'published',
				$active_cat,
				$per_page,
				$offset
			)
		);
	} else {
		$albums = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT * FROM `{$table_albums}` WHERE LOWER(status) = %s ORDER BY id DESC LIMIT %d OFFSET %d",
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
						'caption' => isset( $pr->caption ) ? (string) $pr->caption : '',
					);
				}
			}
		}
	}
}

$gallery_inline_css = '
	.dnt-gallery-main{width:100%;}
	.dnt-icon-heading{vertical-align:middle;margin-right:8px;}
	.dnt-open-album{cursor:pointer;}
	.dnt-gallery-no-img{width:100%;height:100%;min-height:200px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;color:#94a3b8;}
	.dnt-gallery-empty{text-align:center;color:#64748b;padding:40px 0;}
	.dnt-filter-btn{text-decoration:none;display:inline-flex;align-items:center;justify-content:center;}
	.dnt-gallery-pagination{display:flex;align-items:center;justify-content:center;gap:8px;flex-wrap:wrap;margin-top:32px;padding-top:16px;}
	.dnt-page-link,.dnt-page-current{display:inline-flex;align-items:center;justify-content:center;min-width:38px;height:38px;padding:0 13px;border-radius:8px;font-size:14px;font-weight:600;text-decoration:none;white-space:nowrap;border:1px solid #cbd5e1;background:#ffffff;color:#1e293b;transition:all 0.2s ease;}
	.dnt-page-link:hover,.dnt-page-link:focus{background:#f0fdf4;border-color:#006a4e;color:#006a4e;}
	.dnt-page-current{background:#006a4e;border-color:#006a4e;color:#ffffff;}
	.dnt-page-dots{padding:0 6px;color:#64748b;font-weight:600;}
	#dntAlbumModal.dnt-popup-modal{display:none !important;visibility:hidden;pointer-events:none;position:fixed;inset:0;width:100vw;height:100vh;z-index:9999999;align-items:center;justify-content:center;}
	#dntAlbumModal.dnt-popup-modal.is-visible{display:flex !important;visibility:visible;pointer-events:auto;}
	#dntAlbumModal .dnt-popup-backdrop{position:absolute;inset:0;width:100%;height:100%;background:rgba(0,0,0,0.88);backdrop-filter:blur(5px);}
	#dntAlbumModal .dnt-popup-dialog{position:relative;z-index:10;width:90%;max-width:850px;background:#0f172a;border-radius:12px;padding:24px;box-shadow:0 25px 50px -12px rgba(0,0,0,0.7);color:#ffffff;text-align:center;}
	#dntAlbumModal .dnt-popup-close{position:absolute;top:12px;right:18px;background:transparent;border:none;color:#ffffff;font-size:36px;cursor:pointer;line-height:1;transition:color 0.2s ease;}
	#dntAlbumModal .dnt-popup-close:hover{color:#10b981;}
	#dntAlbumModal .dnt-popup-title{font-size:1.25rem;margin:0 0 20px 0;color:#f8fafc;padding-right:40px;font-weight:600;}
	#dntAlbumModal .dnt-popup-slider{position:relative;display:flex;align-items:center;justify-content:center;min-height:300px;max-height:65vh;}
	#dntAlbumModal .dnt-slide-viewport{width:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;}
	#dntAlbumModal .dnt-slide-viewport img{max-width:100%;max-height:58vh;object-fit:contain;border-radius:8px;box-shadow:0 10px 15px -3px rgba(0,0,0,0.3);}
	#dntAlbumModal .dnt-slide-caption{margin-top:10px;font-size:0.9rem;color:#cbd5e1;}
	#dntAlbumModal .dnt-slide-nav{position:absolute;top:50%;transform:translateY(-50%);background:rgba(15,23,42,0.75);color:#ffffff;border:1px solid rgba(255,255,255,0.2);font-size:22px;width:44px;height:44px;cursor:pointer;border-radius:50%;display:flex;align-items:center;justify-content:center;transition:background-color 0.2s ease,border-color 0.2s ease;z-index:15;}
	#dntAlbumModal .dnt-slide-nav:hover{background:#006a4e;border-color:#006a4e;}
	#dntAlbumModal .dnt-prev-btn{left:8px;}
	#dntAlbumModal .dnt-next-btn{right:8px;}
	#dntAlbumModal .dnt-slide-counter{margin-top:12px;font-size:0.95rem;color:#94a3b8;font-weight:500;}
';
wp_add_inline_style( 'devnahian-main-style', $gallery_inline_css );

$empty_album_alert_js = esc_js( $t( 'এই অ্যালবামে কোনো ছবি পাওয়া যায়নি।', 'No photos found in this album.' ) );
$is_en_js             = $is_en ? 'true' : 'false';
$gallery_inline_js    = "document.addEventListener('DOMContentLoaded',function(){var isEn=" . $is_en_js . ";function toBnDigits(str){return String(str).replace(/[0-9]/g,function(d){return '০১২৩৪৫৬৭৮৯'[d];});}function fmtNum(n){return isEn?String(n):toBnDigits(n);}var modal=document.getElementById('dntAlbumModal');var backdrop=modal?modal.querySelector('.dnt-popup-backdrop'):null;var closeBtn=document.getElementById('dntPopupClose');var titleEl=document.getElementById('dntPopupTitle');var imgEl=document.getElementById('dntPopupImg');var captionEl=document.getElementById('dntSlideCaption');var counterEl=document.getElementById('dntSlideCounter');var prevBtn=document.getElementById('dntSlidePrev');var nextBtn=document.getElementById('dntSlideNext');var albumPhotos=[];var currentIdx=0;function renderSlide(){if(albumPhotos.length>0){var item=albumPhotos[currentIdx];var url=(typeof item==='string')?item:(item.url||'');var cap=(typeof item==='object'&&item.caption)?item.caption:'';imgEl.src=url;if(captionEl){captionEl.textContent=cap;captionEl.style.display=cap?'block':'none';}if(counterEl){counterEl.textContent=fmtNum(currentIdx+1)+' / '+fmtNum(albumPhotos.length);}}}document.querySelectorAll('.dnt-open-album').forEach(function(elem){elem.addEventListener('click',function(e){e.preventDefault();e.stopPropagation();var albumTitle=this.getAttribute('data-title')||'';var photosAttr=this.getAttribute('data-photos')||'[]';try{albumPhotos=JSON.parse(photosAttr);}catch(err){albumPhotos=[];}if(!Array.isArray(albumPhotos)||albumPhotos.length===0){alert('" . $empty_album_alert_js . "');return;}currentIdx=0;titleEl.textContent=albumTitle;renderSlide();if(modal){modal.classList.add('is-visible');modal.setAttribute('aria-hidden','false');document.body.style.overflow='hidden';}});});function hideModal(){if(!modal){return;}modal.classList.remove('is-visible');modal.setAttribute('aria-hidden','true');imgEl.src='';if(captionEl){captionEl.textContent='';captionEl.style.display='none';}document.body.style.overflow='';}if(closeBtn){closeBtn.addEventListener('click',hideModal);}if(backdrop){backdrop.addEventListener('click',hideModal);}if(prevBtn){prevBtn.addEventListener('click',function(e){e.stopPropagation();if(albumPhotos.length>0){currentIdx=(currentIdx-1+albumPhotos.length)%albumPhotos.length;renderSlide();}});}if(nextBtn){nextBtn.addEventListener('click',function(e){e.stopPropagation();if(albumPhotos.length>0){currentIdx=(currentIdx+1)%albumPhotos.length;renderSlide();}});}document.addEventListener('keydown',function(e){if(!modal||!modal.classList.contains('is-visible')){return;}if(e.key==='Escape'){hideModal();}if(e.key==='ArrowLeft'&&prevBtn){prevBtn.click();}if(e.key==='ArrowRight'&&nextBtn){nextBtn.click();}});});";
wp_add_inline_script( 'devnahian-main', $gallery_inline_js );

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
					<!-- Category Filters (Server-side so Pagination works per category) -->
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
										<img src="<?php echo esc_url( $cover_image ); ?>" alt="<?php echo esc_attr( $album->title ); ?>">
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
	<div id="dntAlbumModal" class="dnt-popup-modal" aria-hidden="true">
		<div class="dnt-popup-backdrop"></div>
		<div class="dnt-popup-dialog">
			<button type="button" class="dnt-popup-close" id="dntPopupClose" aria-label="<?php echo esc_attr( $t( 'বন্ধ করুন', 'Close' ) ); ?>">&times;</button>
			<h3 id="dntPopupTitle" class="dnt-popup-title"></h3>

			<div class="dnt-popup-slider">
				<button type="button" class="dnt-slide-nav dnt-prev-btn" id="dntSlidePrev" aria-label="<?php echo esc_attr( $t( 'পূর্ববর্তী ছবি', 'Previous Photo' ) ); ?>">&#10094;</button>
				<div class="dnt-slide-viewport">
					<img id="dntPopupImg" src="" alt="<?php echo esc_attr( $t( 'অ্যালবাম ছবি', 'Album Photo' ) ); ?>">
					<p id="dntSlideCaption" class="dnt-slide-caption" style="display:none;"></p>
				</div>
				<button type="button" class="dnt-slide-nav dnt-next-btn" id="dntSlideNext" aria-label="<?php echo esc_attr( $t( 'পরবর্তী ছবি', 'Next Photo' ) ); ?>">&#10095;</button>
			</div>

			<div class="dnt-slide-counter" id="dntSlideCounter">1 / 1</div>
		</div>
	</div>

<?php get_footer(); ?>