<?php
/*
Plugin Name:  Alex Hall Wordpress tools
Description:  Ta bort onödigt Wordpress-skit!
Version:      20190201
Author:       Alexander Hall
Author URI:   https://alexanderhall.se/
*/
// TO DO:
// TA bort license, config-sample och readme vid request (inte varje gång pluginet laddas!)
// Länk till options-php o liknande hidden features kanske

defined( 'ABSPATH' ) or die( 'blocking direct access to plugin PHP file' );

// Behövs för att kunna veta om plugin är aktiverade
include_once( ABSPATH . 'wp-admin/includes/plugin.php' );

/*****************************************************
 * CONSTANTS
 *****************************************************/
define('AHWPT_ADMIN_PAGE_TITLE', 'Alex Hall Wordpress tools'); // Titel på inställningssidan
define('AHWPT_ADMIN_SETTINGS_MENU_TITLE', 'Alex Hall WP tools'); // Titel i submenyn

/*****************************************************
 * Settings och default-värden (dessa vales skrivs över i settings.php!)
 *****************************************************/
 $ahwpt_settings = array(
   'remove_wp-embed' => array(
     'value' => false,
     'desc' => 'Ta bort wp-embed-min.js request'
   ),
   'remove_emojis' => array(
     'value' => false,
     'desc' => 'Ta bort emoji requests'
   ),
   'remove_jquery_migrate' => array(
     'value' => false,
     'desc' => 'Ta bort jquery-migrate.min.js'
   ),
   'remove_meta_generator' => array(
     'value' => false,
     'desc' => 'Ta bort <meta name="generator">-tagg (behövs endast om temat innehåller detta)'
   ),
   'fix_cf7_requests' => array(
     'value' => false,
     'desc' => 'Ta bort Contact Form 7 requests där de inte används',
     'prerequisite' => is_plugin_active('contact-form-7/wp-contact-form-7.php'),
     'if_not_applicable' => 'Detta påverkar endast om du har Contact Form 7 aktiverat'
   ),
   'cf7_allowed_pages' => array(
     'value' => array(''),
     'desc' => 'Slugs eller ID på sidor där Contact Form 7 får köra sin CSS och JS',
     'prerequisite' => is_plugin_active('contact-form-7/wp-contact-form-7.php'),
     'if_not_applicable' => 'Detta påverkar endast om du har Yoast SEO installerat'
   )
 );

// Get settings
include_once("settings.php");

// Backend includes
if (is_admin()){
  include_once("admin_page.php");
}

// Do the things below...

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
 * Ta bort jquery-migrate.min.js
 *****************************************************/
if ($ahwpt_settings['remove_jquery_migrate']['value']){
  function ahwpt_remove_jquery_migrate( &$scripts) {
      if(!is_admin()) {
          $scripts->remove( 'jquery');
          $scripts->add( 'jquery', false, array( 'jquery-core' ), '1.12.4' );
      }
  }
  add_filter( 'wp_default_scripts', 'ahwpt_remove_jquery_migrate' );
}

/*****************************************************
 * Ta bort <meta name="generator" tagg
 *****************************************************/
if ($ahwpt_settings['remove_meta_generator']['value']){
  remove_action('wp_head', 'wp_generator');
}

/*****************************************************
 * Ta bort Contact Form 7 requests
 *****************************************************/
if ($ahwpt_settings['fix_cf7_requests']['value'] && $ahwpt_settings['fix_cf7_requests']['prerequisite']){



 // Ta bort Contact Form 7 requests som default
 add_filter( 'wpcf7_load_js', '__return_false' );
 add_filter( 'wpcf7_load_css', '__return_false' );

 // Lägg till Contact Form 7 requests där de behövs
 function ahwpt_fix_cf7_requests() {
   global $ahwpt_settings;

   // Kolla om den aktuella sidan skall ha ett kontaktformulär
   foreach ($ahwpt_settings['cf7_allowed_pages']['value'] as $allowed_page){
     if (is_page($allowed_page) && function_exists('wpcf7_enqueue_scripts') ) {
       wpcf7_enqueue_scripts();
       wpcf7_enqueue_styles();
     }
   }
 }
 add_action( 'wp_enqueue_scripts', 'ahwpt_fix_cf7_requests' );
}

?>
