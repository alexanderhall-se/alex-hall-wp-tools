<?php
defined( 'ABSPATH' ) or die( 'blocking direct access to plugin PHP file' );

$ahwpt_settings = array(
  'remove_wp-embed' => array(
    'value' => true,
    'desc' => 'Ta bort wp-embed-min.js request'
  ),
  'remove_emojis' => array(
    'value' => true,
    'desc' => 'Ta bort emoji requests'
  ),
  'remove_meta_generator' => array(
    'value' => true,
    'desc' => 'Ta bort <meta name="generator" tagg (behövs endast om temat innehåller detta)'
  ),
  'remove_yoast_html_comments' => array(
    'value' => true,
    'desc' => 'Ta bort Yoast HTML-kommentarer',
    'prereqisite_plugin' => 'wordpress-seo/wp-seo.php',
    'if_not_applicable' => 'Detta påverkar endast om du har Yoast SEO installerat'
  ),
  'orelevant' => array(
    'value' => true,
    'desc' => 'Gör något konstigt',
    'prereqisite_plugin' => 'asdfasdf.php',
    'if_not_applicable' => 'Detta påverkar endast om du har ett omöjligt plugin'
  ),
  'admin_page_title' => array(
    'value' => 'Alex Hall Wordpress tools'
  )
);

?>
