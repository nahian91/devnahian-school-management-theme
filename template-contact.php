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
$contact_data    = function_exists( 'devnahian_get_template_contact_meta' ) ? devnahian_get_template_contact_meta( $contact_page_id ) : array();

$get_cnt_val = static function ( $bn_key, $en_key ) use ( $contact_data ) {
	$bn = isset( $contact_data[ $bn_key ] ) ? (string) $contact_data[ $bn_key ] : '';
	$en = isset( $contact_data[ $en_key ] ) ? (string) $contact_data[ $en_key ] : '';
	if ( function_exists( 'devnahian_get_contact_bilingual_val' ) ) {
		return devnahian_get_contact_bilingual_val( $bn, $en );
	}
	return $bn;
};

$banner_bg        = isset( $contact_data['banner_bg'] ) ? (string) $contact_data['banner_bg'] : '';
$map_embed_url    = isset( $contact_data['map_embed_url'] ) ? (string) $contact_data['map_embed_url'] : '';
$phone_raw        = isset( $contact_data['phone_raw'] ) ? (string) $contact_data['phone_raw'] : '';
$email_address    = isset( $contact_data['email_address'] ) ? (string) $contact_data['email_address'] : '';
$page_title       = $get_cnt_val( 'page_title_bn', 'page_title_en' );
$breadcrumb_label = $get_cnt_val( 'breadcrumb_label_bn', 'breadcrumb_label_en' );
$info_heading     = $get_cnt_val( 'info_heading_bn', 'info_heading_en' );
$address_title    = $get_cnt_val( 'address_title_bn', 'address_title_en' );
$address_text     = $get_cnt_val( 'address_text_bn', 'address_text_en' );
$phone_title      = $get_cnt_val( 'phone_title_bn', 'phone_title_en' );
$phone_label      = $get_cnt_val( 'phone_label_bn', 'phone_label_en' );
$phone_display    = $get_cnt_val( 'phone_display_bn', 'phone_display_en' );
$email_title      = $get_cnt_val( 'email_title_bn', 'email_title_en' );
$hours_title      = $get_cnt_val( 'hours_title_bn', 'hours_title_en' );
$hours_text       = $get_cnt_val( 'hours_text_bn', 'hours_text_en' );
$form_heading     = $get_cnt_val( 'form_heading_bn', 'form_heading_en' );
$label_name       = $get_cnt_val( 'label_name_bn', 'label_name_en' );
$ph_name          = $get_cnt_val( 'ph_name_bn', 'ph_name_en' );
$label_phone      = $get_cnt_val( 'label_phone_bn', 'label_phone_en' );
$ph_phone         = $get_cnt_val( 'ph_phone_bn', 'ph_phone_en' );
$label_email      = $get_cnt_val( 'label_email_bn', 'label_email_en' );
$ph_email         = $get_cnt_val( 'ph_email_bn', 'ph_email_en' );
$label_subject    = $get_cnt_val( 'label_subject_bn', 'label_subject_en' );
$ph_subject       = $get_cnt_val( 'ph_subject_bn', 'ph_subject_en' );
$label_message    = $get_cnt_val( 'label_message_bn', 'label_message_en' );
$ph_message       = $get_cnt_val( 'ph_message_bn', 'ph_message_en' );
$btn_reset        = $get_cnt_val( 'btn_reset_bn', 'btn_reset_en' );
$btn_submit       = $get_cnt_val( 'btn_submit_bn', 'btn_submit_en' );
$feedback_notice  = $get_cnt_val( 'feedback_notice_bn', 'feedback_notice_en' );
$map_heading      = $get_cnt_val( 'map_heading_bn', 'map_heading_en' );
$map_title        = $get_cnt_val( 'map_title_bn', 'map_title_en' );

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
if ( '' !== $banner_bg ) {
	$contact_inline_css .= sprintf(
		'.dnt-contact-banner{background-image:url("%1$s");background-size:cover;background-position:center;}',
		esc_url( $banner_bg )
	);
}
wp_add_inline_style( 'devnahian-main-style', $contact_inline_css );

$contact_feedback_js = esc_js( $feedback_notice );
$contact_inline_js   = "document.addEventListener('DOMContentLoaded',function(){var form=document.querySelector('.dnt-contact-form');var feedback=document.querySelector('.dnt-contact-feedback');if(form&&feedback){form.addEventListener('submit',function(e){if(form.getAttribute('action')==='#'){e.preventDefault();if('" . $contact_feedback_js . "'!==''){feedback.className='dnt-contact-feedback is-notice';feedback.textContent='" . $contact_feedback_js . "';}}});form.addEventListener('reset',function(){feedback.className='dnt-contact-feedback';feedback.textContent='';});}});";
wp_add_inline_script( 'devnahian-main', $contact_inline_js );

get_header();
?>

	<?php if ( '' !== $page_title || '' !== $breadcrumb_label || '' !== $banner_bg ) : ?>
		<section class="dnt-page-banner dnt-contact-banner">
			<div class="dnt-container">
				<?php if ( '' !== $page_title ) : ?>
					<h1 class="dnt-page-title"><?php echo esc_html( $page_title ); ?></h1>
				<?php endif; ?>

				<?php if ( '' !== $breadcrumb_label ) : ?>
					<div class="dnt-breadcrumb">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'প্রথম পাতা', 'devnahian-school-website' ); ?>">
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
	<?php endif; ?>

	<section class="dnt-page-section">
		<div class="dnt-container dnt-page-grid">

			<main class="dnt-page-content">
				<?php if ( '' !== $info_heading ) : ?>
					<h2 class="dnt-section-heading">
						<svg class="dnt-icon-heading" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
							<path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
						</svg>
						<?php echo esc_html( $info_heading ); ?>
					</h2>
				<?php endif; ?>

				<?php
				$has_address = ( '' !== $address_title || '' !== $address_text );
				$has_phone   = ( '' !== $phone_title || '' !== $phone_label || '' !== $phone_display );
				$has_email   = ( '' !== $email_title || '' !== $email_address );
				$has_hours   = ( '' !== $hours_title || '' !== $hours_text );
				?>

				<?php if ( $has_address || $has_phone || $has_email || $has_hours ) : ?>
					<div class="dnt-contact-info-grid">
						<?php if ( $has_address ) : ?>
							<div class="dnt-contact-card">
								<div class="dnt-contact-card-icon">
									<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
										<path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
									</svg>
								</div>
								<div class="dnt-contact-card-details">
									<?php if ( '' !== $address_title ) : ?>
										<h4><?php echo esc_html( $address_title ); ?></h4>
									<?php endif; ?>
									<?php if ( '' !== $address_text ) : ?>
										<p><?php echo wp_kses_post( nl2br( esc_html( $address_text ) ) ); ?></p>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( $has_phone ) : ?>
							<div class="dnt-contact-card">
								<div class="dnt-contact-card-icon">
									<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
										<path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
									</svg>
								</div>
								<div class="dnt-contact-card-details">
									<?php if ( '' !== $phone_title ) : ?>
										<h4><?php echo esc_html( $phone_title ); ?></h4>
									<?php endif; ?>
									<?php if ( '' !== $phone_label || '' !== $phone_display ) : ?>
										<p>
											<?php if ( '' !== $phone_label ) : ?>
												<?php echo esc_html( $phone_label ); ?>
											<?php endif; ?>
											<?php if ( '' !== $phone_display ) : ?>
												<?php if ( '' !== $phone_raw ) : ?>
													<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone_raw ) ); ?>" class="dnt-contact-link"><?php echo esc_html( $phone_display ); ?></a>
												<?php else : ?>
													<span><?php echo esc_html( $phone_display ); ?></span>
												<?php endif; ?>
											<?php endif; ?>
										</p>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( $has_email ) : ?>
							<div class="dnt-contact-card">
								<div class="dnt-contact-card-icon">
									<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
										<path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
									</svg>
								</div>
								<div class="dnt-contact-card-details">
									<?php if ( '' !== $email_title ) : ?>
										<h4><?php echo esc_html( $email_title ); ?></h4>
									<?php endif; ?>
									<?php if ( '' !== $email_address ) : ?>
										<p>
											<a href="mailto:<?php echo esc_attr( $email_address ); ?>" class="dnt-contact-link"><?php echo esc_html( $email_address ); ?></a>
										</p>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( $has_hours ) : ?>
							<div class="dnt-contact-card">
								<div class="dnt-contact-card-icon">
									<svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
										<path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"/><path d="M12.5 7H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
									</svg>
								</div>
								<div class="dnt-contact-card-details">
									<?php if ( '' !== $hours_title ) : ?>
										<h4><?php echo esc_html( $hours_title ); ?></h4>
									<?php endif; ?>
									<?php if ( '' !== $hours_text ) : ?>
										<p><?php echo wp_kses_post( nl2br( esc_html( $hours_text ) ) ); ?></p>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php
				$has_form = (
					'' !== $form_heading ||
					'' !== $label_name ||
					'' !== $label_phone ||
					'' !== $label_email ||
					'' !== $label_subject ||
					'' !== $label_message ||
					'' !== $btn_reset ||
					'' !== $btn_submit
				);
				?>

				<?php if ( $has_form ) : ?>
					<?php if ( '' !== $form_heading ) : ?>
						<h2 class="dnt-section-heading dnt-section-spaced">
							<svg class="dnt-icon-heading" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
								<path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
							</svg>
							<?php echo esc_html( $form_heading ); ?>
						</h2>
					<?php endif; ?>

					<div class="dnt-contact-form-wrapper">
						<form action="#" method="post" class="dnt-contact-form">
							<div class="dnt-form-grid">
								<?php if ( '' !== $label_name || '' !== $ph_name ) : ?>
									<div class="dnt-form-group">
										<?php if ( '' !== $label_name ) : ?>
											<label for="contact-name"><?php echo esc_html( $label_name ); ?> <span>*</span></label>
										<?php endif; ?>
										<input type="text" id="contact-name" name="contact-name" class="dnt-form-control" placeholder="<?php echo esc_attr( $ph_name ); ?>" required>
									</div>
								<?php endif; ?>

								<?php if ( '' !== $label_phone || '' !== $ph_phone ) : ?>
									<div class="dnt-form-group">
										<?php if ( '' !== $label_phone ) : ?>
											<label for="contact-phone"><?php echo esc_html( $label_phone ); ?> <span>*</span></label>
										<?php endif; ?>
										<input type="tel" id="contact-phone" name="contact-phone" class="dnt-form-control" placeholder="<?php echo esc_attr( $ph_phone ); ?>" required>
									</div>
								<?php endif; ?>

								<?php if ( '' !== $label_email || '' !== $ph_email ) : ?>
									<div class="dnt-form-group dnt-form-span-2">
										<?php if ( '' !== $label_email ) : ?>
											<label for="contact-email"><?php echo esc_html( $label_email ); ?></label>
										<?php endif; ?>
										<input type="email" id="contact-email" name="contact-email" class="dnt-form-control" placeholder="<?php echo esc_attr( $ph_email ); ?>">
									</div>
								<?php endif; ?>

								<?php if ( '' !== $label_subject || '' !== $ph_subject ) : ?>
									<div class="dnt-form-group dnt-form-span-2">
										<?php if ( '' !== $label_subject ) : ?>
											<label for="contact-subject"><?php echo esc_html( $label_subject ); ?> <span>*</span></label>
										<?php endif; ?>
										<input type="text" id="contact-subject" name="contact-subject" class="dnt-form-control" placeholder="<?php echo esc_attr( $ph_subject ); ?>" required>
									</div>
								<?php endif; ?>

								<?php if ( '' !== $label_message || '' !== $ph_message ) : ?>
									<div class="dnt-form-group dnt-form-span-2">
										<?php if ( '' !== $label_message ) : ?>
											<label for="contact-message"><?php echo esc_html( $label_message ); ?> <span>*</span></label>
										<?php endif; ?>
										<textarea id="contact-message" name="contact-message" class="dnt-form-control" placeholder="<?php echo esc_attr( $ph_message ); ?>" required></textarea>
									</div>
								<?php endif; ?>
							</div>

							<?php if ( '' !== $btn_reset || '' !== $btn_submit ) : ?>
								<div class="dnt-form-actions">
									<?php if ( '' !== $btn_reset ) : ?>
										<button type="reset" class="dnt-btn dnt-btn-secondary">
											<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" class="dnt-btn-icon" aria-hidden="true">
												<path d="M17.65 6.35C16.2 4.9 14.21 4 12 4c-4.42 0-7.99 3.58-7.99 8s3.57 8 7.99 8c3.73 0 6.84-2.55 7.73-6h-2.08c-.82 2.33-3.04 4-5.65 4-3.31 0-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z"/>
											</svg> <?php echo esc_html( $btn_reset ); ?>
										</button>
									<?php endif; ?>

									<?php if ( '' !== $btn_submit ) : ?>
										<button type="submit" class="dnt-btn dnt-btn-primary">
											<svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor" class="dnt-btn-icon" aria-hidden="true">
												<path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
											</svg> <?php echo esc_html( $btn_submit ); ?>
										</button>
									<?php endif; ?>
								</div>
							<?php endif; ?>

							<div class="dnt-contact-feedback" role="status" aria-live="polite"></div>
						</form>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $map_embed_url ) : ?>
					<?php if ( '' !== $map_heading ) : ?>
						<h2 class="dnt-section-heading dnt-section-spaced">
							<svg class="dnt-icon-heading" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true">
								<path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
							</svg>
							<?php echo esc_html( $map_heading ); ?>
						</h2>
					<?php endif; ?>

					<div class="dnt-map-container">
						<iframe src="<?php echo esc_url( $map_embed_url ); ?>" class="dnt-map-iframe" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?php echo esc_attr( $map_title ); ?>"></iframe>
					</div>
				<?php endif; ?>
			</main>

			<?php get_sidebar(); ?>

		</div>
	</section>

<?php get_footer(); ?>