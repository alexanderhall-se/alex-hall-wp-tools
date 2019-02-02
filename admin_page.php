<?php
defined( 'ABSPATH' ) or die( 'blocking direct access to plugin PHP file' );

// Skapa länk i Inställningar-menyn
function ahwpt_adminlink() {
global $ahwpt_settings;
	add_options_page( $ahwpt_settings['admin_page_title']['value'], 'AH Tools', 'manage_options', 'ahwpt_adminlink', 'ahwpt_options_page' );
}
add_action( 'admin_menu', 'ahwpt_adminlink' );

// displays the page content
function ahwpt_options_page() {
global $ahwpt_settings;
    //must check that the user has the required capability
    if (!current_user_can('manage_options')) wp_die( __('You do not have sufficient permissions to access this page.') );

?>
<div class="wrap">
<h2><?php echo $ahwpt_settings['admin_page_title']['value'] ; ?></h2>

<p><a href="plugin-editor.php?file=alex-hall-wp-tools%2Fsettings.php&plugin=alex-hall-wp-tools%2Falex-hall-wp-tools.php">Redigera dessa inställningar</a></p>

<?php

foreach($ahwpt_settings as $key => $data){

  // Visa ej systeminställningar som saknar beskrivning
  if (!isset($data['desc'])) continue;

  // Bestäm om checkboxen skall vara ikryssad
  $checked = $data['value'] ? "checked" : "";

  // Bestäm om denna option spelar någon roll.
  // TRUE om pluginet finns och inställningen därmed har någon effekt.
  // FALSE om pluginet inte är aktivt eller om inställningen saknar 'prereqisite_plugin'.
  $relevant = isset($data['prereqisite_plugin']) ? is_plugin_active($data['prereqisite_plugin']) : true;

  if ($relevant){

    echo '<p><label><input type="checkbox" name="'.$key.'" value="true" '.$checked.' disabled> '.$data['desc'].'</label></p>';

  } else {

    echo '<p style="opacity: 0.7;"><label><input type="checkbox" name="'.$key.'" value="true" '.$checked.' disabled> '.$data['desc'].'</label> - <i>'.$data['if_not_applicable'].'</i></p>';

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
