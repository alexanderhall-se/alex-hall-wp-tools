<?php
defined( 'ABSPATH' ) or die( 'blocking direct access to plugin PHP file' );

// Skapa länk bland "Actions" i plugin-listan
function ahwpt_plugin_settings_link( $links ){
  $_link = '<a href="options-general.php?page=ahwpt_adminlink">Inställningar</a><!--'.print_r($links).'-->';
  // Lägg till först i ordningen
  array_unshift($links, $_link);
  return $links;
}
add_filter( 'plugin_action_links_alex-hall-wp-tools/alex-hall-wp-tools.php', 'ahwpt_plugin_settings_link' );

// Skapa länk i Inställningar-menyn
function ahwpt_adminlink() {
global $ahwpt_settings;
	add_options_page( AHWPT_ADMIN_PAGE_TITLE, AHWPT_ADMIN_SETTINGS_MENU_TITLE, 'manage_options', 'ahwpt_adminlink', 'ahwpt_options_page' );
}
add_action( 'admin_menu', 'ahwpt_adminlink' );

// displays the page content
function ahwpt_options_page() {
global $ahwpt_settings;
    //must check that the user has the required capability
    if (!current_user_can('manage_options')) wp_die( __('You do not have sufficient permissions to access this page.') );

?>
<div class="wrap">
<h2><?php echo AHWPT_ADMIN_PAGE_TITLE; ?></h2>

<p><a href="plugin-editor.php?file=alex-hall-wp-tools%2Fsettings.php&plugin=alex-hall-wp-tools%2Falex-hall-wp-tools.php">Redigera dessa inställningar</a><br>
Pga prestandaskäl så ändras dessa settings i PHP-filen settings.php och lagras ej i databasen.</p>

<?php

// Lista alla settings
foreach($ahwpt_settings as $key => $data){

  // Bestäm om denna option spelar någon roll.
  // TRUE om pluginet finns och inställningen därmed har någon effekt.
  // FALSE om pluginet inte är aktivt eller om inställningen saknar 'prerequisite'.
  $relevant = $data['prerequisite'] ?? true;

  $style = '';
  $comment =  ' <samp>'.$key.'</samp> - ' . htmlentities($data['desc']);

  // Styla om ifall inställningen ej är applicerbar
  if (!$relevant){
    $style = ' style="opacity: 0.7;"';
    $comment .= ' - <i>'.$data['if_not_applicable'].'</i>';
  }

  if (is_bool($data['value'])){ // Om värdet är en boolean, visa checkbox

    // Bestäm om checkboxen skall vara ikryssad
    $checked = $data['value'] ? "checked" : "";

    echo '<p'.$style.'><label><input type="checkbox" name="'.$key.'" value="true" '.$checked.' disabled>'.$comment.'</label></p>';

  } else { // Om värdet är en array, vixa textbox

    echo '<p'.$style.'>'.$comment.'<br><input type="text" name="" value="'.esc_attr(implode(", ", $data['value'])).'" style="width:100%" disabled></p>';

  }

}

echo "<hr><h2>\$ahwpt_settings:</h2><pre>";
echo htmlspecialchars(print_r($ahwpt_settings, true));
echo "</pre>";

?>

</div>

<?php

}

?>
