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

if ( ! is_active_sidebar( 'dnt-main-sidebar' ) ) {
	return;
}
?>

<aside class="dnt-sidebar">
	<?php dynamic_sidebar( 'dnt-main-sidebar' ); ?>
</aside>