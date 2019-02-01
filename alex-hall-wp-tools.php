<?php
/*
Plugin Name:  Alex Hall Wordpress tools
Description:  Ta bort onödigt Wordpress-skit
Version:      20190201
Author:       Alexander Hall
Author URI:   https://alexanderhall.se/
*/

defined( 'ABSPATH' ) or die( 'blocking direct access to plugin PHP file' );

$ah_settings['remove_wp-embed'] = true;       // Ta bort wp-embed-min.js request
$ah_settings['remove_emojis'] = true;         // Ta bort emoji requests
$ah_settings['remove_meta_generator'] = true; // Ta bort <meta name="generator" tagg (behövs endast om temat innehåller detta)
// Ta bort Yoast HTML-kommentar om Yoast används (is_plugin_active(wordpress-seo))
// TA bort license, config-sample och readme vid request (inte varje gång pluginet laddas!)
// Länk till options-php o liknande hidden features

/*****************************************************
 * Ta bort wp-embed-min.js request
 *****************************************************/
if ($ah_settings['remove_wp-embed']){
  add_action( 'wp_footer', function() {  wp_deregister_script( 'wp-embed' ); } );
}

/*****************************************************
 * Ta bort emoji requests
 * kod tagen från https://wordpress.org/plugins/disable-emojis/
 *****************************************************/
if ($ah_settings['remove_emojis']){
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
if ($ah_settings['remove_meta_generator']){
  remove_action('wp_head', 'wp_generator');
}


?>
