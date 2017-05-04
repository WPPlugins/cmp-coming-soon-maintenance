<?php 
defined( 'ABSPATH' ) or die( 'No script kiddies please!' );

// check onces and wordpress rights, else DIE
if ( $_SERVER['REQUEST_METHOD'] == 'POST' ) {
	if( !wp_verify_nonce($_POST['save_options_field'], 'save_options') || !current_user_can('publish_pages') ) {
		die('Sorry, but this request is invalid');
	}
}

// get options
$niteoCS_active_color	= get_option('niteoCS_active_color[construct]', '#f37004');
$niteoCS_font_color		= get_option('niteoCS_font_color[construct]', '#686868');
$niteoCS_background_color = get_option('niteoCS_background_color[construct]', '#ffffff');



if ( isset($_POST['niteoCS_active_color_construct']) ) {
	update_option('niteoCS_active_color[construct]', sanitize_hex_color( $_POST['niteoCS_active_color_construct']));
	$niteoCS_active_color = get_option('niteoCS_active_color[construct]');
}

if ( isset($_POST['niteoCS_font_color_construct']) ) {
	update_option('niteoCS_font_color[construct]', sanitize_hex_color($_POST['niteoCS_font_color_construct']));
	$niteoCS_font_color = get_option('niteoCS_font_color[construct]');
}

if ( isset($_POST['niteoCS_background_color_construct']) ) {
	update_option('niteoCS_background_color[construct]', sanitize_hex_color($_POST['niteoCS_background_color_construct']));
	$niteoCS_background_color = get_option('niteoCS_background_color[construct]');
}


?>

<div class="table-wrapper content">
	<h3><?php _e('Customize Colors', 'cmp');?></h3>
	<table class="content">
	<tr>
		<th><h4><?php _e('Active Color', 'cmp');?></h4></th>
		<td>
			<fieldset>
				<input type="text" name="niteoCS_active_color_construct" id="niteoCS_active_color" value="<?php echo esc_attr( $niteoCS_active_color); ?>" data-default-color="#f37004" class="regular-text code"><br>
				<span><?php _e('Headings and active elements color (buttons, hover links, etc).', 'cmp');?></span>
			</fieldset>
		</td>
	</tr>
	<tr>
		<th><h4><?php _e('Font Color', 'cmp');?></h4></th>
		<td>
			<fieldset>
				<input type="text" name="niteoCS_font_color_construct" id="niteoCS_font_color" value="<?php echo esc_attr( $niteoCS_font_color); ?>" data-default-color="#686868" class="regular-text code"><br>
			</fieldset>
		</td>
	</tr>
	<tr>
		<th><h4><?php _e('Background Color', 'cmp');?></h4></th>
		<td>
			<fieldset>
				<input type="text" name="niteoCS_background_color_construct" id="niteoCS_background_color" value="<?php echo esc_attr( $niteoCS_background_color); ?>" data-default-color="#ffffff" class="regular-text code"><br>
			</fieldset>
		</td>
	</tr>
	</table>
</div>

<script>
jQuery(document).ready(function($){

// ini color picker
jQuery('#niteoCS_font_color').wpColorPicker();
jQuery('#niteoCS_active_color').wpColorPicker();
jQuery('#niteoCS_background_color').wpColorPicker();
});
</script>
