<?php
/*
Plugin Name:  Alex Hall Wordpress tools
Description:  Ta bort onödigt Wordpress-skit!
Version:      20190201
Author:       Alexander Hall
Author URI:   https://alexanderhall.se/
*/

defined( 'ABSPATH' ) or die( 'blocking direct access to plugin PHP file' );

include_once("settings.php");
include_once("admin_page.php");

// Behövs för att kunna veta om plugin är aktiverade
include_once( ABSPATH . 'wp-admin/includes/plugin.php' );

// Ta bort Yoast HTML-kommentar om Yoast används (is_plugin_active(wordpress-seo))
// TA bort license, config-sample och readme vid request (inte varje gång pluginet laddas!)
// Länk till options-php o liknande hidden features

/*****************************************************
 * Ta bort wp-embed-min.js request
 *****************************************************/
if ($ahwpt_settings['remove_wp-embed']['value']){
  add_action( 'wp_footer', function() {  wp_deregister_script( 'wp-embed' ); } );
}

/*****************************************************
 * Ta bort emoji requests
 * kod tagen från https://wordpress.org/plugins/disable-emojis/
 *****************************************************/
if ($ahwpt_settings['remove_emojis']['value']){
  function disable_emojis() {
  	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
  	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
  	remove_action( 'wp_print_styles', 'print_emoji_styles' );
  	remove_action( 'admin_print_styles', 'print_emoji_styles' );
  	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
  	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
  	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
  	add_filter( 'tiny_mce_plugins', 'disable_emojis_tinymce' );
  	add_filter( 'wp_resource_hints', 'disable_emojis_remove_dns_prefetch', 10, 2 );
  }
  add_action( 'init', 'disable_emojis' );

  /**
   * Filter function used to remove the tinymce emoji plugin.
   *
   * @param    array  $plugins
   * @return   array             Difference betwen the two arrays
   */
  function disable_emojis_tinymce( $plugins ) {
  	if ( is_array( $plugins ) ) {
  		return array_diff( $plugins, array( 'wpemoji' ) );
  	}

  	return array();
  }

  /**
   * Remove emoji CDN hostname from DNS prefetching hints.
   *
   * @param  array  $urls          URLs to print for resource hints.
   * @param  string $relation_type The relation type the URLs are printed for.
   * @return array                 Difference betwen the two arrays.
   */
  function disable_emojis_remove_dns_prefetch( $urls, $relation_type ) {

  	if ( 'dns-prefetch' == $relation_type ) {

  		// Strip out any URLs referencing the WordPress.org emoji location
  		$emoji_svg_url_bit = 'https://s.w.org/images/core/emoji/';
  		foreach ( $urls as $key => $url ) {
  			if ( strpos( $url, $emoji_svg_url_bit ) !== false ) {
  				unset( $urls[$key] );
  			}
  		}

  	}

  	return $urls;
  }
}

/*****************************************************
 * Ta bort <meta name="generator" tagg
 *****************************************************/
if ($ahwpt_settings['remove_meta_generator']['value']){
  remove_action('wp_head', 'wp_generator');
}

/*****************************************************
 * Ta bort YOAST HTML-kommentarer
 *****************************************************/
if ($ahwpt_settings['remove_yoast_html_comments']['value'] && is_plugin_active($ahwpt_settings['remove_yoast_html_comments']['prereqisite_plugin'])){
  //remove_action('wp_head', 'wp_generator');
}

?>
