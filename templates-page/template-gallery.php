<?php
/**
 * Template Name: Gallery.
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $wpdb;
$table_albums = esc_sql( $wpdb->prefix . 'sms_gallery_albums' );
$table_photos = esc_sql( $wpdb->prefix . 'sms_gallery_photos' );

$albums = $wpdb->get_results( "SELECT * FROM `{$table_albums}` WHERE status = 'Published' ORDER BY id DESC" );

$gallery_banner_url = esc_url( get_template_directory_uri() . '/assets/img/breadcrumb.jpg' );
$gallery_inline_css = sprintf(
	'.dnt-gallery-banner{background-image:url("%1$s");background-size:cover;background-position:center;}
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:#d1d5db;}
	.dnt-gallery-main{width:100%%;}
	.dnt-icon-heading{vertical-align:middle;margin-right:8px;}
	.dnt-open-album{cursor:pointer;}
	.dnt-gallery-empty{text-align:center;color:#64748b;padding:40px 0;}
	.dnt-popup-modal{display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;z-index:9999999;align-items:center;justify-content:center;}
	.dnt-popup-modal.is-visible{display:flex;}
	.dnt-popup-backdrop{position:absolute;top:0;left:0;width:100%%;height:100%%;background:rgba(0,0,0,0.88);backdrop-filter:blur(5px);}
	.dnt-popup-dialog{position:relative;z-index:10;width:90%%;max-width:850px;background:#0f172a;border-radius:12px;padding:24px;box-shadow:0 25px 50px -12px rgba(0,0,0,0.7);color:#ffffff;text-align:center;}
	.dnt-popup-close{position:absolute;top:12px;right:18px;background:transparent;border:none;color:#ffffff;font-size:36px;cursor:pointer;line-height:1;transition:color 0.2s ease;}
	.dnt-popup-close:hover{color:#10b981;}
	.dnt-popup-title{font-size:1.25rem;margin-bottom:20px;color:#f8fafc;padding-right:40px;font-weight:600;}
	.dnt-popup-slider{position:relative;display:flex;align-items:center;justify-content:center;min-height:300px;max-height:65vh;}
	.dnt-slide-viewport{width:100%%;display:flex;align-items:center;justify-content:center;}
	.dnt-slide-viewport img{max-width:100%%;max-height:60vh;object-fit:contain;border-radius:8px;box-shadow:0 10px 15px -3px rgba(0,0,0,0.3);}
	.dnt-slide-nav{position:absolute;top:50%%;transform:translateY(-50%%);background:rgba(15,23,42,0.75);color:#ffffff;border:1px solid rgba(255,255,255,0.2);font-size:22px;width:44px;height:44px;cursor:pointer;border-radius:50%%;display:flex;align-items:center;justify-content:center;transition:background-color 0.2s ease,border-color 0.2s ease;z-index:15;}
	.dnt-slide-nav:hover{background:#006a4e;border-color:#006a4e;}
	.dnt-prev-btn{left:8px;}
	.dnt-next-btn{right:8px;}
	.dnt-slide-counter{margin-top:15px;font-size:0.95rem;color:#94a3b8;font-weight:500;}',
	$gallery_banner_url
);
wp_add_inline_style( 'devnahian-main-style', $gallery_inline_css );

$empty_album_alert_js = esc_js( __( 'এই অ্যালবামে কোনো ছবি পাওয়া যায়নি।', 'devnahian-school-website' ) );
$gallery_inline_js    = "document.addEventListener('DOMContentLoaded',function(){var filterBtns=document.querySelectorAll('.dnt-filter-btn');var galleryItems=document.querySelectorAll('.dnt-gallery-item');filterBtns.forEach(function(btn){btn.addEventListener('click',function(){filterBtns.forEach(function(b){b.classList.remove('active');});this.classList.add('active');var filter=this.getAttribute('data-filter');galleryItems.forEach(function(item){if(filter==='all'||item.getAttribute('data-category')===filter){item.style.display='block';}else{item.style.display='none';}});});});var modal=document.getElementById('dntAlbumModal');var backdrop=document.querySelector('.dnt-popup-backdrop');var closeBtn=document.getElementById('dntPopupClose');var titleEl=document.getElementById('dntPopupTitle');var imgEl=document.getElementById('dntPopupImg');var counterEl=document.getElementById('dntSlideCounter');var prevBtn=document.getElementById('dntSlidePrev');var nextBtn=document.getElementById('dntSlideNext');var albumPhotos=[];var currentIdx=0;function renderSlide(){if(albumPhotos.length>0){imgEl.src=albumPhotos[currentIdx];counterEl.textContent=(currentIdx+1)+' / '+albumPhotos.length;}}document.querySelectorAll('.dnt-open-album').forEach(function(elem){elem.addEventListener('click',function(e){e.preventDefault();e.stopPropagation();var albumTitle=this.getAttribute('data-title');var photosAttr=this.getAttribute('data-photos');try{albumPhotos=JSON.parse(photosAttr);}catch(err){albumPhotos=[];}if(!albumPhotos||albumPhotos.length===0){alert('" . $empty_album_alert_js . "');return;}currentIdx=0;titleEl.textContent=albumTitle;renderSlide();modal.classList.add('is-visible');modal.setAttribute('aria-hidden','false');document.body.style.overflow='hidden';});});function hideModal(){modal.classList.remove('is-visible');modal.setAttribute('aria-hidden','true');imgEl.src='';document.body.style.overflow='';}if(closeBtn){closeBtn.addEventListener('click',hideModal);}if(backdrop){backdrop.addEventListener('click',hideModal);}if(prevBtn){prevBtn.addEventListener('click',function(e){e.stopPropagation();if(albumPhotos.length>0){currentIdx=(currentIdx-1+albumPhotos.length)%albumPhotos.length;renderSlide();}});}if(nextBtn){nextBtn.addEventListener('click',function(e){e.stopPropagation();if(albumPhotos.length>0){currentIdx=(currentIdx+1)%albumPhotos.length;renderSlide();}});}document.addEventListener('keydown',function(e){if(!modal||!modal.classList.contains('is-visible')){return;}if(e.key==='Escape'){hideModal();}if(e.key==='ArrowLeft'&&prevBtn){prevBtn.click();}if(e.key==='ArrowRight'&&nextBtn){nextBtn.click();}});});";
wp_add_inline_script( 'devnahian-main', $gallery_inline_js );
?>

	<!-- Page Banner -->
	<section class="dnt-page-banner dnt-gallery-banner">
		<div class="dnt-container">
			<h1 class="dnt-page-title"><?php esc_html_e( 'গ্যালারি', 'devnahian-school-website' ); ?></h1>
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
				<span class="dnt-breadcrumb-current"><?php esc_html_e( 'গ্যালারি', 'devnahian-school-website' ); ?></span>
			</div>
		</div>
	</section>

	<!-- Main Content Section -->
	<section class="dnt-page-section">
		<div class="dnt-container">
			<main class="dnt-page-content dnt-gallery-main">
				<h2 class="dnt-section-heading">
					<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" class="dnt-icon-heading" aria-hidden="true">
						<path d="M4 4h3l2-2h6l2 2h3c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2zm8 3c-2.76 0-5 2.24-5 5s2.24 5 5 5 5-2.24 5-5-2.24-5-5-5zm0 8c-1.65 0-3-1.35-3-3s1.35-3 3-3 3 1.35 3 3-1.35 3-3 3z"/>
					</svg>
					<?php esc_html_e( 'স্থিরচিত্র অ্যালবাম', 'devnahian-school-website' ); ?>
				</h2>

				<?php
				if ( ! empty( $albums ) ) :
					$categories = array_unique( array_filter( wp_list_pluck( $albums, 'category' ) ) );
					?>
					<!-- Category Filters -->
					<div class="dnt-gallery-filter">
						<button type="button" class="dnt-filter-btn active" data-filter="all"><?php esc_html_e( 'সব অ্যালবাম', 'devnahian-school-website' ); ?></button>
						<?php foreach ( $categories as $cat ) : ?>
							<button type="button" class="dnt-filter-btn" data-filter="<?php echo esc_attr( sanitize_title( $cat ) ); ?>">
								<?php echo esc_html( $cat ); ?>
							</button>
						<?php endforeach; ?>
					</div>

					<!-- Album Grid -->
					<div class="dnt-gallery-grid">
						<?php
						foreach ( $albums as $album ) :
							$album_id   = absint( $album->id );
							$photos     = $wpdb->get_results( $wpdb->prepare( "SELECT image_url FROM `{$table_photos}` WHERE album_id = %d ORDER BY id ASC", $album_id ) );
							$photo_urls = wp_list_pluck( $photos, 'image_url' );

							$cover_image = ! empty( $album->cover_image ) ? $album->cover_image : ( ! empty( $photo_urls[0] ) ? $photo_urls[0] : get_template_directory_uri() . '/assets/img/placeholder.jpg' );
							$cat_slug    = ! empty( $album->category ) ? sanitize_title( $album->category ) : 'general';
							$json_photos = wp_json_encode( array_values( $photo_urls ) );
							$cat_label   = ! empty( $album->category ) ? $album->category : __( 'অ্যালবাম', 'devnahian-school-website' );
							?>
							<div class="dnt-gallery-item" data-category="<?php echo esc_attr( $cat_slug ); ?>">
								<div class="dnt-gallery-thumb dnt-open-album"
									 data-title="<?php echo esc_attr( $album->title ); ?>"
									 data-photos="<?php echo esc_attr( $json_photos ); ?>">

									<img src="<?php echo esc_url( $cover_image ); ?>" alt="<?php echo esc_attr( $album->title ); ?>">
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
									<div class="dnt-gallery-tag">
										<?php
										printf(
											/* translators: 1: Category name, 2: Number of photos */
											esc_html__( '%1$s (%2$sটি ছবি)', 'devnahian-school-website' ),
											esc_html( $cat_label ),
											esc_html( count( $photo_urls ) )
										);
										?>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<p class="dnt-gallery-empty"><?php esc_html_e( 'কোনো গ্যালারি অ্যালবাম পাওয়া যায়নি।', 'devnahian-school-website' ); ?></p>
				<?php endif; ?>

			</main>
		</div>
	</section>

	<!-- Popup Lightbox Modal Structure -->
	<div id="dntAlbumModal" class="dnt-popup-modal" aria-hidden="true">
		<div class="dnt-popup-backdrop"></div>
		<div class="dnt-popup-dialog">
			<button type="button" class="dnt-popup-close" id="dntPopupClose" aria-label="<?php esc_attr_e( 'বন্ধ করুন', 'devnahian-school-website' ); ?>">&times;</button>
			<h3 id="dntPopupTitle" class="dnt-popup-title"></h3>

			<div class="dnt-popup-slider">
				<button type="button" class="dnt-slide-nav dnt-prev-btn" id="dntSlidePrev" aria-label="<?php esc_attr_e( 'পূর্ববর্তী ছবি', 'devnahian-school-website' ); ?>">&#10094;</button>
				<div class="dnt-slide-viewport">
					<img id="dntPopupImg" src="" alt="<?php esc_attr_e( 'Album Photo', 'devnahian-school-website' ); ?>">
				</div>
				<button type="button" class="dnt-slide-nav dnt-next-btn" id="dntSlideNext" aria-label="<?php esc_attr_e( 'পরবর্তী ছবি', 'devnahian-school-website' ); ?>">&#10095;</button>
			</div>

			<div class="dnt-slide-counter" id="dntSlideCounter"><?php esc_html_e( '1 / 1', 'devnahian-school-website' ); ?></div>
		</div>
	</div>

<?php get_footer(); ?>