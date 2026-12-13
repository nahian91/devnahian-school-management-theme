<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Devnahian_School_Website
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pick_404_text = static function ( $bn, $en ) {
	if ( function_exists( 'devnahian_t' ) ) {
		return devnahian_t( $bn, $en );
	}
	if ( function_exists( 'devnahian_get_current_lang' ) ) {
		return ( 'en' === devnahian_get_current_lang() && '' !== $en ) ? $en : $bn;
	}
	$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
	if ( 0 === strpos( strtolower( (string) $locale ), 'en' ) && '' !== $en ) {
		return $en;
	}
	return $bn;
};

$error_code_label = $pick_404_text( '৪০৪', '404' );
$error_heading    = $pick_404_text(
	'দুঃখিত! কাঙ্ক্ষিত পেইজটি খুঁজে পাওয়া যায়নি।',
	'Oops! The page you are looking for was not found.'
);
$error_message    = $pick_404_text(
	'আপনি যে লিংক বা ঠিকানায় প্রবেশ করেছেন তা হয়তো সরানো হয়েছে, নাম পরিবর্তন করা হয়েছে অথবা বর্তমানে বিদ্যমান নেই। অনুগ্রহ করে মূল পাতায় ফিরে যান।',
	'The link or address you followed may have been moved, renamed, or no longer exists. Please return to the home page.'
);
$home_btn_label   = $pick_404_text(
	'প্রথম পাতায় ফিরে যান',
	'Back to Home'
);

get_header();
?>

	<section class="dnt-page-section">
		<div class="dnt-container">
			<main id="primary" class="dnt-page-content">
				<div class="dnt-404-box">
					<p class="dnt-404-code"><?php echo esc_html( $error_code_label ); ?></p>
					<h1 class="dnt-404-title"><?php echo esc_html( $error_heading ); ?></h1>
					<p class="dnt-404-desc"><?php echo esc_html( $error_message ); ?></p>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="dnt-btn dnt-btn-primary">
						<svg class="dnt-icon-sm" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true">
							<path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
						</svg>
						<span><?php echo esc_html( $home_btn_label ); ?></span>
					</a>
				</div>
			</main>
		</div>
	</section>

<?php
get_footer();