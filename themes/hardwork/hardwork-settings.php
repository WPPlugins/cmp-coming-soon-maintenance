<?php 
defined( 'ABSPATH' ) or die( 'No script kiddies please!' );

// check onces and wordpress rights, else DIE
if ( $_SERVER['REQUEST_METHOD'] == 'POST' ) {
	if( !wp_verify_nonce($_POST['save_options_field'], 'save_options') || !current_user_can('publish_pages') ) {
		die('Sorry, but this request is invalid');
	}
}

// get options
$niteoCS_font_color		= get_option('niteoCS_font_color[hardwork]', '#ffffff');
$niteoCS_overlay_color = get_option('niteoCS_overlay_color[hardwork]', '#0a0a0a');
$niteoCS_overlay_opacity = get_option('niteoCS_overlay_opacity[hardwork]', '0.5');


if (isset($_POST['niteoCS_font_color_hardwork'])) {
	update_option('niteoCS_font_color[hardwork]', sanitize_hex_color($_POST['niteoCS_font_color_hardwork']));
	$niteoCS_font_color = get_option('niteoCS_font_color[hardwork]');
}


if (isset($_POST['niteoCS_overlay_color_hardwork'])) {
	update_option('niteoCS_overlay_color[hardwork]', sanitize_hex_color($_POST['niteoCS_overlay_color_hardwork']));
	$niteoCS_overlay_color = get_option('niteoCS_overlay_color[hardwork]');
}

if (isset($_POST['niteoCS_overlay_opacity_hardwork'])) {
	update_option('niteoCS_overlay_opacity[hardwork]', sanitize_text_field($_POST['niteoCS_overlay_opacity_hardwork']));
	$niteoCS_overlay_opacity = get_option('niteoCS_overlay_opacity[hardwork]');
}

if ( $_SERVER['REQUEST_METHOD'] == 'POST' ) {

	if (isset($_POST['niteoCS_overlay_checkbox_hardwork'])) {
		update_option('niteoCS_overlay_checkbox[hardwork]', $this->sanitize_checkbox($_POST['niteoCS_overlay_checkbox_hardwork']));
	} else {
		update_option('niteoCS_overlay_checkbox[hardwork]', false);
	}

}

?>

<style>
	#social-section tr:first-of-type,
	#subscribe-section,
	#copyright-section {display: none!important;}
</style>

<div class="table-wrapper content">
	<h3><?php _e('Customize Colors', 'cmp');?></h3>
	<table class="content">

	<tr>
		<th><h4><?php _e('Font Color', 'cmp');?></h4></th>
		<td>
			<fieldset>
				<input type="text" name="niteoCS_font_color_hardwork" id="niteoCS_font_color" value="<?php echo esc_attr( $niteoCS_font_color); ?>" data-default-color="#ffffff" class="regular-text code"><br>
			</fieldset>
		</td>
	</tr>
	<tr>
		<th><h4><?php _e('Overlay Color', 'cmp');?></h4></th>
		<td>
			<fieldset class="padding-bottom">
				<input type="checkbox" name="niteoCS_overlay_checkbox_hardwork" id="niteoCS_overlay_checkbox" value="1" <?php checked( '1', get_option( 'niteoCS_overlay_checkbox[hardwork]', '1' ) ); ?> class="regular-text code"><label for="niteoCS_overlay_checkbox"><?php _e('Enable Overlay Color', 'cmp');?></label><br>
			</fieldset>

			<fieldset id="overlay-color">
				<input type="text" name="niteoCS_overlay_color_hardwork" id="niteoCS_overlay_color" value="<?php echo esc_attr( $niteoCS_overlay_color); ?>" data-default-color="#0a0a0a" class="regular-text code"><br>

				<label for="niteoCS_overlay_opacity"><?php _e('Overlay Opacity', 'cmp');?></label><br>
				<input type="range" id="niteoCS_overlay_opacity" name="niteoCS_overlay_opacity_hardwork" min="0" max="1" step="0.1"value="<?php echo esc_attr( $niteoCS_overlay_opacity); ?>" />
				<p class="opacity-value">Current value: <span id="current-opacity"><?php echo esc_attr( $niteoCS_overlay_opacity); ?></span></p>
			</fieldset>	
		</td>
	</tr>
	</table>
</div>


<script>
jQuery(document).ready(function($){
	// ini color picker
	jQuery('#niteoCS_font_color').wpColorPicker();
	jQuery('#niteoCS_overlay_color').wpColorPicker();

	// hide overlay color checkbox
	if ( jQuery('#niteoCS_overlay_checkbox').prop('checked') !== true) {
	    jQuery('#overlay-color').css('display','none')
	}
	// hiding subscribe from on change
    jQuery('#niteoCS_overlay_checkbox').change(function() {

        if( jQuery(this)[0].checked ) {
            jQuery('#overlay-color').css('display','block')
        } else {
        	jQuery('#overlay-color').css('display','none')
        }
    });

	var currentValue = jQuery('#current-opacity');

	jQuery('#niteoCS_overlay_opacity').change(function(){
	    currentValue.html(this.value);
	});

});
</script>
