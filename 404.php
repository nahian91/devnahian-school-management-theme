<?php
/**
 * The template for displaying 404 pages (not found)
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
	'দুঃখিত! কাঙ্ক্ষিত পেইজটি খুঁজে পাওয়া যায়নি।',
	'Oops! The page you are looking for was not found.'
);
$error_message    = $pick_404_text(
	'আপনি যে লিংক বা ঠিকানায় প্রবেশ করেছেন তা হয়তো সরানো হয়েছে, নাম পরিবর্তন করা হয়েছে অথবা বর্তমানে বিদ্যমান নেই। অনুগ্রহ করে মূল পাতায় ফিরে যান।',
	'The link or address you followed may have been moved, renamed, or no longer exists. Please return to the home page.'
);
$home_btn_label   = $pick_404_text(
	'প্রথম পাতায় ফিরে যান',
	'Back to Home'
);

$inline_404_css = '
	.dnt-404-box{max-width:640px;margin:30px auto;padding:40px 28px;text-align:center;background:#ffffff;border:1px solid #e2e8f0;border-radius:12px;}
	.dnt-404-code{font-size:64px;font-weight:700;line-height:1;color:#006a4e;margin:0 0 12px 0;}
	.dnt-404-title{font-size:24px;font-weight:700;color:#0f172a;margin:0 0 12px 0;line-height:1.35;}
	.dnt-404-desc{font-size:15px;color:#475569;margin:0 0 24px 0;line-height:1.65;}
	.dnt-404-btn{display:inline-flex;align-items:center;gap:8px;padding:10px 22px;background:#006a4e;color:#ffffff;text-decoration:none;border-radius:8px;font-weight:600;font-size:14px;}
	.dnt-404-btn:hover,.dnt-404-btn:focus{background:#00543e;color:#ffffff;}
';
wp_add_inline_style( 'devnahian-main-style', $inline_404_css );

get_header();
?>

	<section class="dnt-page-section">
		<div class="dnt-container">
			<main id="primary" class="dnt-page-content">
				<div class="dnt-404-box">
					<p class="dnt-404-code"><?php echo esc_html( $error_code_label ); ?></p>
					<h1 class="dnt-404-title"><?php echo esc_html( $error_heading ); ?></h1>
					<p class="dnt-404-desc"><?php echo esc_html( $error_message ); ?></p>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="dnt-404-btn">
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