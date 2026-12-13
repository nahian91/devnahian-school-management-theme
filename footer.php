<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$school_settings = function_exists( 'devnahian_get_theme_school_settings' ) ? devnahian_get_theme_school_settings() : array();

$about_text      = isset( $school_settings['about_text'] ) ? (string) $school_settings['about_text'] : '';
$facebook_url    = isset( $school_settings['facebook_url'] ) ? (string) $school_settings['facebook_url'] : '';
$youtube_url     = isset( $school_settings['youtube_url'] ) ? (string) $school_settings['youtube_url'] : '';
$twitter_url     = isset( $school_settings['twitter_url'] ) ? (string) $school_settings['twitter_url'] : '';
$linkedin_url    = isset( $school_settings['linkedin_url'] ) ? (string) $school_settings['linkedin_url'] : '';
$address_text    = isset( $school_settings['address'] ) ? (string) $school_settings['address'] : '';
$hotline_text    = isset( $school_settings['hotline'] ) ? (string) $school_settings['hotline'] : '';
$phone_raw       = preg_replace( '/[^0-9+]/', '', $hotline_text );
$primary_email   = isset( $school_settings['email'] ) ? (string) $school_settings['email'] : '';
$secondary_email = isset( $school_settings['secondary_email'] ) ? (string) $school_settings['secondary_email'] : '';
$copyright_text  = isset( $school_settings['copyright_text'] ) ? (string) $school_settings['copyright_text'] : '';
$dev_credit_text = isset( $school_settings['developer_credit'] ) ? (string) $school_settings['developer_credit'] : '';

$heading_about   = function_exists( 'devnahian_t' ) ? devnahian_t( 'আমাদের সম্পর্কে', 'About Us' ) : '';
$heading_links   = function_exists( 'devnahian_t' ) ? devnahian_t( 'প্রয়োজনীয় লিংক', 'Quick Links' ) : '';
$heading_acad    = function_exists( 'devnahian_t' ) ? devnahian_t( 'একাডেমিক তথ্য', 'Academic Info' ) : '';
$heading_contact = function_exists( 'devnahian_t' ) ? devnahian_t( 'যোগাযোগ', 'Contact Us' ) : '';
?>

	<footer class="dnt-footer">

		<div class="dnt-footer-top">
			<div class="dnt-container dnt-footer-grid">

				<!-- Column 1: Brand Info -->
				<div class="dnt-footer-brand">
					<?php if ( '' !== $heading_about ) : ?>
						<div class="dnt-footer-logo-wrapper">
							<h2 class="dnt-footer-brand-title"><?php echo esc_html( $heading_about ); ?></h2>
						</div>
					<?php endif; ?>

					<?php if ( '' !== $about_text ) : ?>
						<p class="dnt-footer-desc">
							<?php echo wp_kses_post( nl2br( esc_html( $about_text ) ) ); ?>
						</p>
					<?php endif; ?>

					<?php if ( '' !== $facebook_url || '' !== $youtube_url || '' !== $twitter_url || '' !== $linkedin_url ) : ?>
						<div class="dnt-footer-social">
							<?php if ( '' !== $facebook_url ) : ?>
								<a href="<?php echo esc_url( $facebook_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnt-fs-icon" aria-label="<?php esc_attr_e( 'Facebook', 'devnahian-school-website' ); ?>">
									<svg class="dnt-icon-sm" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.04c-5.5 0-10 4.49-10 10.02 0 5 3.66 9.15 8.44 9.9v-7H7.9v-2.9h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.23.19 2.23.19v2.47h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.9h-2.33v7a10 10 0 0 0 8.44-9.9c0-5.53-4.5-10.02-10-10.02z"/></svg>
								</a>
							<?php endif; ?>

							<?php if ( '' !== $youtube_url ) : ?>
								<a href="<?php echo esc_url( $youtube_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnt-fs-icon" aria-label="<?php esc_attr_e( 'YouTube', 'devnahian-school-website' ); ?>">
									<svg class="dnt-icon-sm" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.58 7.19c-.23-.86-.91-1.54-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.81.42c-.86.23-1.54.91-1.77 1.77C2 8.75 2 12 2 12s0 3.25.42 4.81c.23.86.91 1.54 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.81-.42c.86-.23 1.54-.91 1.77-1.77C22 15.25 22 12 22 12s0-3.25-.42-4.81zM10 15V9l5.2 3-5.2 3z"/></svg>
								</a>
							<?php endif; ?>

							<?php if ( '' !== $twitter_url ) : ?>
								<a href="<?php echo esc_url( $twitter_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnt-fs-icon" aria-label="<?php esc_attr_e( 'Twitter', 'devnahian-school-website' ); ?>">
									<svg class="dnt-icon-sm" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.24 2.5H21.5L14.38 10.63L22.76 21.5H16.2L11.06 14.81L5.19 21.5H1.93L9.56 12.82L1.54 2.5H8.26L12.92 8.64L18.24 2.5ZM17.1 19.58H18.9L7.3 4.31H5.37L17.1 19.58Z"/></svg>
								</a>
							<?php endif; ?>

							<?php if ( '' !== $linkedin_url ) : ?>
								<a href="<?php echo esc_url( $linkedin_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnt-fs-icon" aria-label="<?php esc_attr_e( 'LinkedIn', 'devnahian-school-website' ); ?>">
									<svg class="dnt-icon-sm" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 3A2 2 0 0 1 21 5V19A2 2 0 0 1 19 21H5A2 2 0 0 1 3 19V5A2 2 0 0 1 5 3H19M18.5 18.5V13.2A3.26 3.26 0 0 0 15.24 9.94C14.39 9.94 13.4 10.46 12.92 11.24V10.13H10.13V18.5H12.92V13.57C12.92 12.8 13.54 12.17 14.31 12.17A1.4 1.4 0 0 1 15.71 13.57V18.5H18.5M6.88 8.56A1.68 1.68 0 0 0 8.56 6.88C8.56 5.95 7.81 5.19 6.88 5.19A1.69 1.69 0 0 0 5.19 6.88C5.19 7.81 5.95 8.56 6.88 8.56M8.27 18.5V10.13H5.5V18.5H8.27Z"/></svg>
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>

				<!-- Column 2: Quick Links (Dynamic Menu: footer-1) -->
				<div class="dnt-footer-widget">
					<?php if ( '' !== $heading_links ) : ?>
						<h4><?php echo esc_html( $heading_links ); ?></h4>
					<?php endif; ?>
					<?php
					if ( has_nav_menu( 'footer-1' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer-1',
								'container'      => false,
								'menu_class'     => 'dnt-footer-links',
								'fallback_cb'    => '__return_false',
							)
						);
					}
					?>
				</div>

				<!-- Column 3: Academic Information (Dynamic Menu: footer-2) -->
				<div class="dnt-footer-widget">
					<?php if ( '' !== $heading_acad ) : ?>
						<h4><?php echo esc_html( $heading_acad ); ?></h4>
					<?php endif; ?>
					<?php
					if ( has_nav_menu( 'footer-2' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer-2',
								'container'      => false,
								'menu_class'     => 'dnt-footer-links',
								'fallback_cb'    => '__return_false',
							)
						);
					}
					?>
				</div>

				<!-- Column 4: Contact Infographics -->
				<div class="dnt-footer-widget">
					<?php if ( '' !== $heading_contact ) : ?>
						<h4><?php echo esc_html( $heading_contact ); ?></h4>
					<?php endif; ?>
					<ul class="dnt-contact-list">
						<?php if ( '' !== $address_text ) : ?>
							<li>
								<svg class="dnt-icon-sm dnt-contact-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
									<path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
								</svg>
								<span><?php echo wp_kses_post( nl2br( esc_html( $address_text ) ) ); ?></span>
							</li>
						<?php endif; ?>

						<?php if ( '' !== $hotline_text ) : ?>
							<li>
								<svg class="dnt-icon-sm dnt-contact-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
									<path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
								</svg>
								<span>
									<?php if ( '' !== $phone_raw ) : ?>
										<a href="tel:<?php echo esc_attr( $phone_raw ); ?>"><?php echo esc_html( $hotline_text ); ?></a>
									<?php else : ?>
										<?php echo esc_html( $hotline_text ); ?>
									<?php endif; ?>
								</span>
							</li>
						<?php endif; ?>

						<?php if ( '' !== $primary_email || '' !== $secondary_email ) : ?>
							<li>
								<svg class="dnt-icon-sm dnt-contact-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
									<path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
								</svg>
								<span>
									<?php if ( '' !== $primary_email ) : ?>
										<a href="mailto:<?php echo esc_attr( sanitize_email( $primary_email ) ); ?>"><?php echo esc_html( $primary_email ); ?></a>
									<?php endif; ?>
									<?php if ( '' !== $primary_email && '' !== $secondary_email ) : ?>
										<br>
									<?php endif; ?>
									<?php if ( '' !== $secondary_email ) : ?>
										<a href="mailto:<?php echo esc_attr( sanitize_email( $secondary_email ) ); ?>"><?php echo esc_html( $secondary_email ); ?></a>
									<?php endif; ?>
								</span>
							</li>
						<?php endif; ?>
					</ul>
				</div>

			</div>
		</div>

		<!-- Footer Bottom Bar -->
		<div class="dnt-footer-bottom">
			<div class="dnt-container">

				<!-- Sub-bar: Navigation Links & Developer Credit -->
				<div class="dnt-footer-bottom-row">
					<div class="dnt-footer-bottom-links">
						<?php
						if ( has_nav_menu( 'footer-3' ) ) {
							wp_nav_menu(
								array(
									'theme_location' => 'footer-3',
									'container'      => false,
									'depth'          => 1,
									'fallback_cb'    => '__return_false',
								)
							);
						}
						?>
					</div>

					<?php if ( '' !== $dev_credit_text ) : ?>
						<div class="dnt-developer-credit">
							<span><?php echo esc_html( $dev_credit_text ); ?></span>
						</div>
					<?php endif; ?>
				</div>

				<!-- Copyright Alone at the very bottom & centered -->
				<?php if ( '' !== $copyright_text ) : ?>
					<div class="dnt-copyright-wrapper">
						<p class="dnt-copyright">
							&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php echo esc_html( $copyright_text ); ?>
						</p>
					</div>
				<?php endif; ?>

			</div>
		</div>
	</footer>

<?php wp_footer(); ?>

</body>
</html>