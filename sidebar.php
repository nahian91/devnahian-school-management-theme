<?php
/**
 * The sidebar containing the main widget area.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<aside class="dnt-sidebar">
	<!-- ১. মেনু উইজেট (একাডেমিক/সম্পর্কে) -->
	<div class="dnt-widget">
		<div class="dnt-widget-header">
			<svg class="dnt-svg-icon dnt-icon-sm" style="margin-right: 8px; fill: white;" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>
			<?php esc_html_e( 'প্রধান মেনুসমূহ', 'devnahian-school-website' ); ?>
		</div>
		<ul class="dnt-widget-menu">
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><svg class="dnt-svg-icon dnt-icon-xs" style="margin-right: 8px; fill: currentColor;" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg> <?php esc_html_e( 'প্রচ্ছদ পাতা', 'devnahian-school-website' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><svg class="dnt-svg-icon dnt-icon-xs" style="margin-right: 8px; fill: currentColor;" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93z"/></svg> <?php esc_html_e( 'আমাদের পরিচিতি', 'devnahian-school-website' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/admission-rules/' ) ); ?>"><svg class="dnt-svg-icon dnt-icon-xs" style="margin-right: 8px; fill: currentColor;" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg> <?php esc_html_e( 'ভর্তি নির্দেশিকা', 'devnahian-school-website' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/notices/' ) ); ?>"><svg class="dnt-svg-icon dnt-icon-xs" style="margin-right: 8px; fill: currentColor;" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/></svg> <?php esc_html_e( 'একাডেমিক নোটিশবোর্ড', 'devnahian-school-website' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/results/' ) ); ?>"><svg class="dnt-svg-icon dnt-icon-xs" style="margin-right: 8px; fill: currentColor;" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 14h2v2H7zm0-4h2v2H7zm0-4h2v2H7zm12 8h-8v-2h8v2zm0-4h-8v-2h8v2zm0-4h-8V6h8v2z"/></svg> <?php esc_html_e( 'পরীক্ষার ফলাফল', 'devnahian-school-website' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/gallery/' ) ); ?>"><svg class="dnt-svg-icon dnt-icon-xs" style="margin-right: 8px; fill: currentColor;" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/></svg> <?php esc_html_e( 'ফটো গ্যালারি', 'devnahian-school-website' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><svg class="dnt-svg-icon dnt-icon-xs" style="margin-right: 8px; fill: currentColor;" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg> <?php esc_html_e( 'যোগাযোগ করুন', 'devnahian-school-website' ); ?></a></li>
		</ul>
	</div>

	<!-- ২. একাডেমিক তথ্য -->
	<div class="dnt-widget">
		<div class="dnt-widget-header" style="background: var(--dnt-color-primary-dark);">
			<svg class="dnt-svg-icon dnt-icon-sm" style="margin-right: 8px; fill: white;" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l-7 7v11c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V9l-7-7zM7 19v-1h10v1H7zm14.53-6.46l-6.02-8.59c-.43-.61-1.12-.95-1.85-.95h-3.32c-.73 0-1.42.34-1.85.95l-6.02 8.59c-.48.69-.5 1.6-.05 2.31.45.71 1.23 1.15 2.07 1.15h15.02c.84 0 1.62-.44 2.07-1.15.45-.71.43-1.62-.05-2.31zM12 5.5l5.25 7.5H6.75L12 5.5z"/></svg>
			<?php esc_html_e( 'একাডেমিক তথ্য', 'devnahian-school-website' ); ?>
		</div>
		<ul class="dnt-widget-menu">
			<li><a href="<?php echo esc_url( home_url( '/admission/' ) ); ?>"><svg class="dnt-svg-icon dnt-icon-xs" style="margin-right: 8px; fill: currentColor;" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg> <?php esc_html_e( 'অনলাইন ভর্তি সংক্রান্ত তথ্য', 'devnahian-school-website' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/exam-routine/' ) ); ?>"><svg class="dnt-svg-icon dnt-icon-xs" style="margin-right: 8px; fill: currentColor;" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg> <?php esc_html_e( 'পরীক্ষার সময়সূচী (রুটিন)', 'devnahian-school-website' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/class-routine/' ) ); ?>"><svg class="dnt-svg-icon dnt-icon-xs" style="margin-right: 8px; fill: currentColor;" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg> <?php esc_html_e( 'দৈনিক ক্লাস রুটিন', 'devnahian-school-website' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/holiday-calendar/' ) ); ?>"><svg class="dnt-svg-icon dnt-icon-xs" style="margin-right: 8px; fill: currentColor;" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg> <?php esc_html_e( 'বাৎসরিক ছুটির ক্যালেন্ডার', 'devnahian-school-website' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/results-archive/' ) ); ?>"><svg class="dnt-svg-icon dnt-icon-xs" style="margin-right: 8px; fill: currentColor;" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg> <?php esc_html_e( 'ফলাফল আর্কাইভ সিস্টেম', 'devnahian-school-website' ); ?></a></li>
		</ul>
	</div>

	<!-- ৪. যোগাযোগ -->
	<div class="dnt-widget">
		<div class="dnt-widget-header" style="background: var(--dnt-color-secondary, #d32f2f);">
			<svg class="dnt-svg-icon dnt-icon-sm" style="margin-right: 8px; fill: white;" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 16.42V19c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h2.58c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2c2.83 2.83 5.14 5.16 6.59 6.59l2.2-2.2c.28-.28.67-.36 1.02-.25.12.04.24.08.36.11.45.16.89.26 1.34.31.35.04.66.3.74.65l.65 2.82c.08.35-.11.72-.45.86z"/></svg>
			<?php esc_html_e( 'জরুরী যোগাযোগ', 'devnahian-school-website' ); ?>
		</div>
		<div class="dnt-info-box" style="padding: 15px;">
			<p style="margin-bottom: 12px; display: flex; align-items: center;">
				<svg class="dnt-svg-icon dnt-icon-sm" style="margin-right: 10px; fill: var(--dnt-color-primary, #006a4e); flex-shrink: 0;" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
				<?php esc_html_e( 'বঙ্গবীর রোড, দক্ষিণ সুরমা, সিলেট।', 'devnahian-school-website' ); ?>
			</p>
			<p style="margin-bottom: 12px; display: flex; align-items: center;">
				<svg class="dnt-svg-icon dnt-icon-sm" style="margin-right: 10px; fill: var(--dnt-color-primary, #006a4e); flex-shrink: 0;" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.01 15.38c-1.23 0-2.42-.2-3.53-.56-.35-.12-.74-.03-1.01.24l-1.57 1.97c-2.83-1.35-5.48-3.9-6.89-6.83l1.95-1.66c.27-.28.35-.67.24-1.02-.37-1.11-.56-2.3-.56-3.53 0-.54-.45-.99-1-.99H4c-.55 0-1 .45-1 1 0 9.39 7.61 17 17 17 .55 0 1-.45 1-1v-3.49c0-.55-.45-.99-1-.99z"/></svg>
				<a href="tel:+8801755592295" style="color: inherit; text-decoration: none;">+880 1755-592295</a>
			</p>
			<p style="margin-bottom: 0; display: flex; align-items: center;">
				<svg class="dnt-svg-icon dnt-icon-sm" style="margin-right: 10px; fill: var(--dnt-color-primary, #006a4e); flex-shrink: 0;" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
				<a href="mailto:ggisc.syl@gmail.com" style="color: inherit; text-decoration: none;">ggisc.syl@gmail.com</a>
			</p>
		</div>
	</div>

	<!-- ৫. গুরুত্বপূর্ণ লিংক -->
	<div class="dnt-widget">
		<div class="dnt-widget-header" style="background: #34495e;">
			<svg class="dnt-svg-icon dnt-icon-sm" style="margin-right: 8px; fill: white;" viewBox="0 0 24 24" aria-hidden="true"><path d="M3.9 12c0-1.71 1.39-3.1 3.1-3.1h4V7H7c-2.76 0-5 2.24-5 5s2.24 5 5 5h4v-1.9H7c-1.71 0-3.1-1.39-3.1-3.1zM8 13h8v-2H8v2zm9-6h-4v1.9h4c1.71 0 3.1 1.39 3.1 3.1s-1.39 3.1-3.1 3.1h-4V17h4c2.76 0 5-2.24 5-5s-2.24-5-5-5z"/></svg>
			<?php esc_html_e( 'গুরুত্বপূর্ণ লিংকসমূহ', 'devnahian-school-website' ); ?>
		</div>
		<ul class="dnt-widget-menu">
			<li><a href="https://moedu.gov.bd/" target="_blank" rel="noopener noreferrer"><svg class="dnt-svg-icon dnt-icon-xs" style="margin-right: 8px; fill: currentColor;" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg> <?php esc_html_e( 'শিক্ষা মন্ত্রণালয় (MoEdu)', 'devnahian-school-website' ); ?></a></li>
			<li><a href="https://www.dshe.gov.bd/" target="_blank" rel="noopener noreferrer"><svg class="dnt-svg-icon dnt-icon-xs" style="margin-right: 8px; fill: currentColor;" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg> <?php esc_html_e( 'মাধ্যমিক ও উচ্চ শিক্ষা অধিদপ্তর', 'devnahian-school-website' ); ?></a></li>
			<li><a href="http://www.educationboard.gov.bd/" target="_blank" rel="noopener noreferrer"><svg class="dnt-svg-icon dnt-icon-xs" style="margin-right: 8px; fill: currentColor;" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg> <?php esc_html_e( 'বাংলাদেশ শিক্ষা বোর্ডসমূহ', 'devnahian-school-website' ); ?></a></li>
		</ul>
	</div>
</aside>