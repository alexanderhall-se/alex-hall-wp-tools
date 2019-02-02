<?php
defined( 'ABSPATH' ) or die( 'blocking direct access to plugin PHP file' );

$ah_settings['remove_wp-embed'] = true;       // Ta bort wp-embed-min.js request
$ah_settings['remove_emojis'] = true;         // Ta bort emoji requests
$ah_settings['remove_meta_generator'] = true; // Ta bort <meta name="generator" tagg (behövs endast om temat innehåller detta)

?>
