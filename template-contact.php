<?php
/**
 * Template Name: Template Contact
 *
 * @package Devnahian_School_Website
 * @subpackage DNT Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$contact_page_id = get_queried_object_id();
if ( ! $contact_page_id ) {
	global $post;
	$contact_page_id = isset( $post->ID ) ? absint( $post->ID ) : 0;
}

$school_settings = function_exists( 'devnahian_get_theme_school_settings' ) ? devnahian_get_theme_school_settings() : array();
$bc_settings     = function_exists( 'devnahian_get_page_breadcrumb_settings' ) ? devnahian_get_page_breadcrumb_settings( $contact_page_id ) : array();

$t = static function ( $bn, $en ) {
	return function_exists( 'devnahian_t' ) ? devnahian_t( $bn, $en ) : $bn;
};

$banner_bg        = ! empty( $bc_settings['bg_url'] ) ? $bc_settings['bg_url'] : '';
$page_title       = ! empty( $bc_settings['title'] ) ? $bc_settings['title'] : get_the_title( $contact_page_id );
$breadcrumb_label = ! empty( $bc_settings['label'] ) ? $bc_settings['label'] : get_the_title( $contact_page_id );

$address_text  = isset( $school_settings['address'] ) ? (string) $school_settings['address'] : '';
$phone_display = isset( $school_settings['phone'] ) ? (string) $school_settings['phone'] : '';
$phone_raw     = preg_replace( '/[^0-9+]/', '', $phone_display );
$email_address = isset( $school_settings['email'] ) ? (string) $school_settings['email'] : '';
$office_hours  = isset( $school_settings['office_hours'] ) ? (string) $school_settings['office_hours'] : '';
$map_embed_url = isset( $school_settings['map_embed_url'] ) ? (string) $school_settings['map_embed_url'] : '';

$feedback_notice = $t(
	'আপনার অনুসন্ধানটি ফর্মের ফিল্ডে প্রস্তুত আছে। লাইভ সাবমিশন চালু করতে ফর্মের action হ্যান্ডলার যুক্ত করুন।',
	'Your inquiry is ready in the form fields. Please connect a form action handler for live submission.'
);

$contact_inline_css = '
	.dnt-breadcrumb-sep{opacity:0.7;}
	.dnt-breadcrumb-current{color:#d1d5db;}
	.dnt-icon-heading{vertical-align:middle;margin-right:8px;}
	.dnt-contact-link{color:inherit;text-decoration:none;}
	.dnt-section-spaced{margin-top:40px;}
	.dnt-form-span-2{grid-column:span 2;}
	.dnt-btn-icon{vertical-align:middle;margin-right:4px;}
	.dnt-contact-feedback{margin-top:14px;font-size:14px;line-height:1.5;}
	.dnt-contact-feedback.is-notice{padding:10px 14px;border-radius:4px;background:#eff6ff;color:#1e3a8a;border-left:4px solid #0d6efd;}
	.dnt-map-container{border-radius:8px;overflow:hidden;box-shadow:0 4px 10px rgba(0,0,0,0.05);border:1px solid #e5e7eb;}
	.dnt-map-iframe{display:block;width:100%;height:400px;border:0;}
	@media screen and (max-width:768px){.dnt-form-span-2{grid-column:span 1;}.dnt-map-iframe{height:300px;}}
';
wp_add_inline_style( 'devnahian-main-style', $contact_inline_css );

$contact_feedback_js = esc_js( $feedback_notice );
$contact_inline_js   = "document.addEventListener('DOMContentLoaded',function(){var form=document.querySelector('.dnt-contact-form');var feedback=document.querySelector('.dnt-contact-feedback');if(form&&feedback){form.addEventListener('submit',function(e){if(form.getAttribute('action')==='#'){e.preventDefault();if('" . $contact_feedback_js . "'!==''){feedback.className='dnt-contact-feedback is-notice';feedback.textContent='" . $contact_feedback_js . "';}}});form.addEventListener('reset',function(){feedback.className='dnt-contact-feedback';feedback.textContent='';});}});";
wp_add_inline_script( 'devnahian-main', $contact_inline_js );

$banner_style = '';
if ( '' !== $banner_bg ) {
	$banner_style = sprintf(
		' style="background-image: url(\'%s\'); background-size: cover; background-position: center;"',
		esc_url( $banner_bg )
	);
}

get_header();
?>

	<!-- পেজ ব্যানার ও ব্রেডক্রাম্ব -->
	<section class="dnt-page-banner dnt-contact-banner"<?php echo $banner_style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<div class="dnt-container">
			<?php if ( '' !== $page_title ) : ?>
				<h1 class="dnt-page-title"><?php echo esc_html( $page_title ); ?></h1>
			<?php endif; ?>

			<?php if ( '' !== $breadcrumb_label ) : ?>
				<div class="dnt-breadcrumb">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $t( 'প্রথম পাতা', 'Home' ) ); ?>">
						<svg class="dnt-icon-inline" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
							<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
						</svg>
					</a>
					<span>
						<svg viewBox="0 0 24 24" width="12" height="12" fill="currentColor" class="dnt-breadcrumb-sep" aria-hidden="true">
							<path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
						</svg>
					</span>
					<span class="dnt-breadcrumb-current"><?php echo esc_html( $breadcrumb_label ); ?></span>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<!-- মেইন কন্টেন্ট সেকশন -->
	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">
				<?php if ( '' !== $address_text || '' !== $phone_display || '' !== $email_address || '' !== $office_hours ) : ?>
					<h2 class="dnt-section-heading">
						<svg class="dnt-icon-heading" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
							<path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
						</svg>
						<?php echo esc_html( $t( 'যোগাযোগের বিবরণ', 'Contact Details' ) ); ?>
					</h2>

					<div class="dnt-contact-info-grid">
						<?php if ( '' !== $address_text ) : ?>
							<div class="dnt-contact-card">
								<div class="dnt-contact-card-icon">
									<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
										<path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
									</svg>
								</div>
								<div class="dnt-contact-card-details">
									<h4><?php echo esc_html( $t( 'প্রতিষ্ঠানের ঠিকানা', 'Institution Address' ) ); ?></h4>
									<p><?php echo wp_kses_post( nl2br( esc_html( $address_text ) ) ); ?></p>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $phone_display ) : ?>
							<div class="dnt-contact-card">
								<div class="dnt-contact-card-icon">
									<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
										<path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
									</svg>
								</div>
								<div class="dnt-contact-card-details">
									<h4><?php echo esc_html( $t( 'ফোন ও মোবাইল', 'Phone & Mobile' ) ); ?></h4>
									<p>
										<?php echo esc_html( $t( 'হটলাইন:', 'Hotline:' ) ); ?>
										<?php if ( '' !== $phone_raw ) : ?>
											<a href="tel:<?php echo esc_attr( $phone_raw ); ?>" class="dnt-contact-link"><?php echo esc_html( $phone_display ); ?></a>
										<?php else : ?>
											<span><?php echo esc_html( $phone_display ); ?></span>
										<?php endif; ?>
									</p>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $email_address ) : ?>
							<div class="dnt-contact-card">
								<div class="dnt-contact-card-icon">
									<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
										<path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
									</svg>
								</div>
								<div class="dnt-contact-card-details">
									<h4><?php echo esc_html( $t( 'ইমেইল ঠিকানা', 'Email Address' ) ); ?></h4>
									<p>
										<a href="mailto:<?php echo esc_attr( sanitize_email( $email_address ) ); ?>" class="dnt-contact-link"><?php echo esc_html( $email_address ); ?></a>
									</p>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $office_hours ) : ?>
							<div class="dnt-contact-card">
								<div class="dnt-contact-card-icon">
									<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
										<path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"/><path d="M12.5 7H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
									</svg>
								</div>
								<div class="dnt-contact-card-details">
									<h4><?php echo esc_html( $t( 'অফিস সময়সূচি', 'Office Hours' ) ); ?></h4>
									<p><?php echo wp_kses_post( nl2br( esc_html( $office_hours ) ) ); ?></p>
								</div>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<!-- যোগাযোগ ফর্ম -->
				<h2 class="dnt-section-heading <?php echo ( '' !== $address_text || '' !== $phone_display || '' !== $email_address || '' !== $office_hours ) ? 'dnt-section-spaced' : ''; ?>">
					<svg class="dnt-icon-heading" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
						<path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
					</svg>
					<?php echo esc_html( $t( 'অনলাইন অনুসন্ধান ও জিজ্ঞাসা', 'Online Inquiry & Feedback' ) ); ?>
				</h2>
				<div class="dnt-contact-form-wrapper">
					<form action="#" method="post" class="dnt-contact-form">
						<div class="dnt-form-grid">
							<div class="dnt-form-group">
								<label for="contact-name"><?php echo esc_html( $t( 'আপনার পূর্ণ নাম', 'Your Full Name' ) ); ?> <span>*</span></label>
								<input type="text" id="contact-name" name="contact-name" class="dnt-form-control" placeholder="<?php echo esc_attr( $t( 'উদাঃ আব্দুল্লাহ নাহিয়ান', 'e.g. Abdullah Nahian' ) ); ?>" required>
							</div>
							<div class="dnt-form-group">
								<label for="contact-phone"><?php echo esc_html( $t( 'সক্রিয় মোবাইল নম্বর', 'Active Mobile Number' ) ); ?> <span>*</span></label>
								<input type="tel" id="contact-phone" name="contact-phone" class="dnt-form-control" placeholder="<?php echo esc_attr( $t( 'উদাঃ ০১৭৫৫-৫৯২২৯৫', 'e.g. 01755-592295' ) ); ?>" required>
							</div>
							<div class="dnt-form-group dnt-form-span-2">
								<label for="contact-email"><?php echo esc_html( $t( 'ইমেইল ঠিকানা (যদি থাকে)', 'Email Address (Optional)' ) ); ?></label>
								<input type="email" id="contact-email" name="contact-email" class="dnt-form-control" placeholder="<?php echo esc_attr( $t( 'উদাঃ nahian@example.com', 'e.g. nahian@example.com' ) ); ?>">
							</div>
							<div class="dnt-form-group dnt-form-span-2">
								<label for="contact-subject"><?php echo esc_html( $t( 'বার্তার মূল বিষয়', 'Message Subject' ) ); ?> <span>*</span></label>
								<input type="text" id="contact-subject" name="contact-subject" class="dnt-form-control" placeholder="<?php echo esc_attr( $t( 'উদাঃ একাদশ শ্রেণীতে ভর্তি সংক্রান্ত তথ্য', 'e.g. Class XI Admission Inquiry' ) ); ?>" required>
							</div>
							<div class="dnt-form-group dnt-form-span-2">
								<label for="contact-message"><?php echo esc_html( $t( 'আপনার বিস্তারিত তথ্য বা মতামত লিখুন', 'Write Your Detailed Message' ) ); ?> <span>*</span></label>
								<textarea id="contact-message" name="contact-message" class="dnt-form-control" placeholder="<?php echo esc_attr( $t( 'এখানে আপনার মতামত, জিজ্ঞাসা বা অভিযোগ বিস্তারিতভাবে লিখুন...', 'Write your message, query, or feedback in detail...' ) ); ?>" required></textarea>
							</div>
						</div>
						<div class="dnt-form-actions">
							<button type="reset" class="dnt-btn dnt-btn-secondary">
								<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" class="dnt-btn-icon" aria-hidden="true">
									<path d="M17.65 6.35C16.2 4.9 14.21 4 12 4c-4.42 0-7.99 3.58-7.99 8s3.57 8 7.99 8c3.73 0 6.84-2.55 7.73-6h-2.08c-.82 2.33-3.04 4-5.65 4-3.31 0-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z"/>
								</svg> <?php echo esc_html( $t( 'রিসেট করুন', 'Reset' ) ); ?>
							</button>
							<button type="submit" class="dnt-btn dnt-btn-primary">
								<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" class="dnt-btn-icon" aria-hidden="true">
									<path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
								</svg> <?php echo esc_html( $t( 'সাবমিট করুন', 'Submit' ) ); ?>
							</button>
						</div>
						<div class="dnt-contact-feedback" role="status" aria-live="polite"></div>
					</form>
				</div>

				<?php if ( '' !== $map_embed_url ) : ?>
					<h2 class="dnt-section-heading dnt-section-spaced">
						<svg class="dnt-icon-heading" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
							<path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
						</svg>
						<?php echo esc_html( $t( 'ডিজিটাল ম্যাপে আমাদের অবস্থান', 'Our Location on Digital Map' ) ); ?>
					</h2>
					<div class="dnt-map-container">
						<iframe src="<?php echo esc_url( $map_embed_url ); ?>" class="dnt-map-iframe" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?php echo esc_attr( $t( 'প্রতিষ্ঠানের অবস্থান ম্যাপ', 'Institution Location Map' ) ); ?>"></iframe>
					</div>
				<?php endif; ?>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>