<?php
defined( 'ABSPATH' ) or die( 'No script kiddies please!' );

// check onces and wordpress rights, else DIE
if ( $_SERVER['REQUEST_METHOD'] == 'POST' ) {
	if( !wp_verify_nonce($_POST['save_options_field'], 'save_options') || !current_user_can('publish_pages') ) {
		die('Sorry, but this request is invalid');
	}
}

if (isset($_POST['niteoCS_logo_id']) && ( is_numeric($_POST['niteoCS_logo_id']) || empty($_POST['niteoCS_logo_id']))) {
	update_option('niteoCS_logo_id', sanitize_text_field($_POST['niteoCS_logo_id']));
}

if (isset($_POST['niteoCS_banner']) && is_numeric($_POST['niteoCS_banner'])) {
	update_option('niteoCS_banner', sanitize_text_field($_POST['niteoCS_banner']));
}

if (isset($_POST['niteoCS_banner_color'])) {
	update_option('niteoCS_banner_color', sanitize_text_field($_POST['niteoCS_banner_color']));
}
if (isset($_POST['niteoCS_banner_pattern'])) {
	update_option('niteoCS_banner_pattern', sanitize_text_field($_POST['niteoCS_banner_pattern']));
}

if (isset($_POST['niteoCS_banner_pattern_custom'])) {
	update_option('niteoCS_banner_pattern_custom', esc_url_raw($_POST['niteoCS_banner_pattern_custom']));
}


if (isset($_POST['niteoCS_banner_id'])) {
		$allnums = true;
		
		$ids = explode( ',', $_POST['niteoCS_banner_id'] );
		foreach ( $ids as $id ) {

			if ( !is_numeric($id) ) {
				$allnums = false;
			}
		}

	if ( $allnums === true || $_POST['niteoCS_banner_id'] == '' ) {
		update_option('niteoCS_banner_id', sanitize_text_field($_POST['niteoCS_banner_id']));
	}

}

if (isset($_POST['unsplash_feed']) && is_numeric($_POST['unsplash_feed'])) {
	update_option('niteoCS_unsplash_feed', sanitize_text_field($_POST['unsplash_feed']));
}

if (isset($_POST['niteoCS_unsplash_0'])) {
	$url = $_POST['niteoCS_unsplash_0'];
	// if we have url sanitize url
	if (strpos($url, 'http://') !== false || strpos($url, 'https://') !== false) {
		update_option('niteoCS_unsplash_0', esc_url_raw($_POST['niteoCS_unsplash_0']));
	} else {
		// sanitize string
		update_option('niteoCS_unsplash_0', sanitize_text_field($_POST['niteoCS_unsplash_0']));
	}
}

if (isset($_POST['niteoCS_unsplash_2'])) {
	$url = $_POST['niteoCS_unsplash_2'];
	// if we have url sanitize url
	if (strpos($url, 'http://') !== false || strpos($url, 'https://') !== false) {
		update_option('niteoCS_unsplash_2', esc_url_raw($_POST['niteoCS_unsplash_2']));
	} else {
		// sanitize string
		update_option('niteoCS_unsplash_2', sanitize_text_field($_POST['niteoCS_unsplash_2']));
	}
}

if (isset($_POST['niteoCS_unsplash_3'])) {
	update_option('niteoCS_unsplash_3', sanitize_text_field($_POST['niteoCS_unsplash_3']));
}

if (isset($_POST['unsplash_category'])) {
	update_option('niteoCS_unsplash_category', sanitize_text_field($_POST['unsplash_category']));
}
if (isset($_POST['niteoCS_cat_keyword'])) {
	update_option('niteoCS_cat_keyword', sanitize_text_field($_POST['niteoCS_cat_keyword']));
}

if ( $_SERVER['REQUEST_METHOD'] == 'POST' ) {

	if (isset($_POST['niteoCS_unsplash_feat'])) {
		update_option('niteoCS_unsplash_feat', $this->sanitize_checkbox($_POST['niteoCS_unsplash_feat']));
	} else {
		update_option('niteoCS_unsplash_feat', false);
	}

}


if (isset($_POST['niteoCS_title'])) {
	update_option('niteoCS_title', sanitize_text_field($_POST['niteoCS_title']));
}

if (isset($_POST['niteoCS_descr'])) {
	update_option('niteoCS_descr', sanitize_text_field($_POST['niteoCS_descr']));
}

if (isset($_POST['niteoCS_analytics'])) {
	update_option('niteoCS_analytics', sanitize_text_field($_POST['niteoCS_analytics']));
}

if (isset($_POST['niteoCS_custom_css'])) {
	update_option('niteoCS_custom_css', $_POST['niteoCS_custom_css']);
}

if ( isset($_POST['select_theme']) && in_array($_POST['select_theme'], $this->theme_array)) {
	update_option('niteoCS_theme', sanitize_text_field($_POST['select_theme']));
}

if (isset($_POST['niteoCS_subscribe_type']) && is_numeric($_POST['niteoCS_subscribe_type'])) {
	update_option('niteoCS_subscribe_type', sanitize_text_field($_POST['niteoCS_subscribe_type']));
}

if (isset($_POST['niteoCS_subscribe_label']))  {
	update_option('niteoCS_subscribe_label', sanitize_text_field($_POST['niteoCS_subscribe_label']));
}

if (isset($_POST['niteoCS_font_headings'])) {
	update_option('niteoCS_font_headings', sanitize_text_field($_POST['niteoCS_font_headings']));
}

if (isset($_POST['niteoCS_font_content'])) {
	update_option('niteoCS_font_content', sanitize_text_field($_POST['niteoCS_font_content']));
}
if (isset($_POST['niteoCS_font_headings_custom'])) {
	update_option('niteoCS_font_headings_custom', ucwords( sanitize_text_field($_POST['niteoCS_font_headings_custom']) ) );
}

if (isset($_POST['niteoCS_font_content_custom'])) {
	update_option('niteoCS_font_content_custom', ucwords( sanitize_text_field($_POST['niteoCS_font_content_custom']) ) );
}

if (isset($_POST['niteoCS_soc_title'])) {
	update_option('niteoCS_soc_title', sanitize_text_field($_POST['niteoCS_soc_title']));
}

if (isset($_POST['niteoCS_socialmedia'])) {
	update_option('niteoCS_socialmedia', sanitize_text_field($_POST['niteoCS_socialmedia']));
}


if ( isset($_POST['niteoCS_subscribe_code']) ) {
	$shortcode = str_replace('"', '\'', $_POST['niteoCS_subscribe_code']);
	update_option('niteoCS_subscribe_code', sanitize_text_field($shortcode));
} 

if (isset($_POST['niteoCS_body_title'])) {
	update_option('niteoCS_body_title', sanitize_text_field($_POST['niteoCS_body_title']));
}

if (isset($_POST['niteoCS_body'])) {
	update_option('niteoCS_body', $this->niteo_sanitize_html( $_POST['niteoCS_body']));
}


if (isset($_POST['niteoCS_copyright'])) {
	update_option('niteoCS_copyright', $this->niteo_sanitize_html( $_POST['niteoCS_copyright']));
}

// get saved options
$ajax_nonce 				= wp_create_nonce( 'cmp-coming-soon-ajax-secret' );
$title 						= stripslashes(get_option('niteoCS_title', get_bloginfo('name').' is coming soon!'));
$descr 						= stripslashes(get_option('niteoCS_descr', 'Just another Coming Soon Page'));
$niteoCS_analytics 			= stripslashes(get_option('niteoCS_analytics', ''));
$niteoCS_custom_css 		= stripslashes(get_option('niteoCS_custom_css', ''));
$niteoCS_unsplash_id 		= get_option('niteoCS_unsplash_id', '');
$logo_id 					= get_option('niteoCS_logo_id');
$niteoCS_banner 			= get_option('niteoCS_banner', '0');
$banner_id 					= get_option('niteoCS_banner_id');
$unsplash_feed				= get_option('niteoCS_unsplash_feed', '3');
$niteoCS_unsplash_0			= get_option('niteoCS_unsplash_0');
$niteoCS_unsplash_2			= get_option('niteoCS_unsplash_2');
$niteoCS_unsplash_3			= get_option('niteoCS_unsplash_3');
$unsplash_category			= get_option('niteoCS_unsplash_category', 'buildings');
$niteoCS_banner_color		= get_option('niteoCS_banner_color', '#bdc3c7');
$niteoCS_banner_pattern     = get_option('niteoCS_banner_pattern', 'sakura');
$niteoCS_banner_pattern_custom = get_option('niteoCS_banner_pattern_custom');
$niteoCS_cat_keyword    	= get_option('niteoCS_cat_keyword');
$niteoCS_soc_title			= get_option('niteoCS_soc_title', 'GET SOCIAL WITH US');
$niteoCS_subscribe_type 	= get_option('niteoCS_subscribe_type', '0');
$niteoCS_subscribe_code 	= get_option('niteoCS_subscribe_code');
$niteoCS_subscribe_label	= get_option('niteoCS_subscribe_label');
$subscriber_list 			= get_option('niteoCS_subscribers_list');
$niteoCS_csv_export_time 	= get_option('niteoCS_csv_export_time');
$niteoCS_font_content 		= get_option('niteoCS_font_content', 'Average Sans');
$niteoCS_font_headings 		= get_option('niteoCS_font_headings', 'Fjalla One');
$niteoCS_font_content_custom = get_option('niteoCS_font_content_custom');
$niteoCS_font_headings_custom = get_option('niteoCS_font_headings_custom');
$niteoCS_body_title 		= get_option('niteoCS_body_title', 'SOMETHING IS HAPPENING!');
$body 						= get_option('niteoCS_body');
$niteoCS_copyright			= get_option('niteoCS_copyright', 'Copyright 2017 NiteoThemes. All rights reserved.');
$premium_themes				= $this->cmp_plugin_premium();
$niteoCS_socialmedia 		= stripslashes(get_option('niteoCS_socialmedia'));


// get logo url from id
if ( $logo_id != '' ) {
	$logo_url = wp_get_attachment_image_src($logo_id, 'medium');
	if ( isset($logo_url[0]) ){
		$logo_url = $logo_url[0];
	}
}

// get logo url from id
if ( $niteoCS_banner_pattern == 'custom' && $niteoCS_banner_pattern_custom != '' ) {
		$pattern_url = $niteoCS_banner_pattern_custom;

} else {
	$pattern_url = WP_PLUGIN_URL . '/cmp-coming-soon-maintenance/img/patterns/'.esc_attr($niteoCS_banner_pattern).'.png';
}


// count new subscribers
$new_subs = array();

if ( $subscriber_list ) {
	foreach ($subscriber_list as $subscriber) {

	    if ( $subscriber['timestamp'] > $niteoCS_csv_export_time )
	        array_push($new_subs, $subscriber['email']);
	}
	$new_subs = count($new_subs);
} else {
	$new_subs = '0';
}

// define patterns array
$patterns = array('sakura', 'playstation');

// define fonts array
$fonts = array('Fjalla One', 'Average Sans', 'Playfair Display', 'Work Sans', 'Rubik', 'Libre Franklin', 'Space Mono', 'Fira Sans', 'Eczar', 'Alegreya Sans', 'Chivo', 'Lora', 'Source Sans Pro', 'Source Serif Pro', 'Roboto Slab', 'Raleway');

// migrade social media to new option after update 1.4.0
if ( !get_option('niteoCS_socialmedia') ) {
	$social_media 			= array('facebook', 'google-plus', 'twitter', 'instagram', 'skype', '500px', 'deviantart', 'behance', 'dribbble', 'pinterest', 'linkedin', 'tumblr', 'youtube', 'vimeo', 'flickr', 'vk','envelope-o');
	$i = 0;
	$new_socials  = array();
	foreach ( $social_media as $social ) {
		
		$social_field = get_option('niteoCS_'.$social);

		$new_socials[$i]['name']  	= $social;
		$new_socials[$i]['url']  	= $social_field;
		$new_socials[$i]['active']  = '1';
		$new_socials[$i]['hidden']  = $social_field ? '0' : '1';
		$new_socials[$i]['order']  	= $i;
		$i++;

	}
	$niteoCS_socialmedia = json_encode($new_socials);
} 


// Handle ZIP UPLOAD
if( isset($_POST['submit_theme']) ) {
	$this->cmp_theme_upload($_FILES['fileToUpload']);
}

// Hande THeme update
if( isset($_GET['action']) && $_GET['action'] == 'update-cmp-theme' && isset($_GET['theme'])) {
	$slug = sanitize_text_field($_GET['theme']);
	$type = sanitize_text_field($_GET['type']);
	$theme_url = $this->remoteServer.'?action=download&slug='.$slug;
	$update  = array(
		'name' 		=> $slug,
		'tmp_name' 	=> '',
		'type' 		=> 'application/x-zip-compressed',
		'url' 		=> $theme_url,
		'type'		=> $type,
	);

	$this->cmp_theme_update_install($update);
}

add_thickbox();

?>
<noscript>
	<div class='updated'>
		<p class="error"><?php _e('JavaScript appears to be disabled in your browser. For this plugin to work correctly, please enable JavaScript or switch to a more modern browser.', 'cmp');?></p>
	</div>
	<style>
		.themes{display: :none;}
	</style>
</noscript>

<div class="wrap">

	<div id="icon-options-general" class="icon32">
		<br />
	</div>
	<form method="post"	action="options-general.php?page=cmp-settings&status=settings-saved" id="csoptions">

		<h2 class="nav-tab-wrapper">
			<a class="nav-tab nav-tab-active settings" href="<?php echo admin_url(); ?>options-general.php?page=cmp-settings" data-tab="general"><i class="fa fa-cog" aria-hidden="true"></i><?php _e('Settings', 'cmp');?></a>
			<a class="nav-tab content" href="<?php echo admin_url(); ?>options-general.php?page=cmp-settings" data-tab="content"><i class="fa fa-wrench" aria-hidden="true"></i><?php _e('Content', 'cmp');?></a>
			<a class="nav-tab seo" href="<?php echo admin_url(); ?>options-general.php?page=cmp-settings" data-tab="seo"><i class="fa fa-users" aria-hidden="true"></i><?php _e('SEO', 'cmp');?></a>
			<a class="nav-tab custom_css" href="<?php echo admin_url(); ?>options-general.php?page=cmp-settings" data-tab="custom_css"><i class="fa fa-code" aria-hidden="true"></i><?php _e('Custom CSS', 'cmp');?></a>
			<a class="nav-tab theme-preview" href="<?php echo get_home_url(); ?>?cmp_preview=true" data-tab="theme-preview" target="_blank" ><i class="fa fa-external-link" aria-hidden="true"></i><?php _e('Preview', 'cmp');?></a>
			<a class="nav-tab install" href="<?php echo admin_url(); ?>options-general.php?page=cmp-settings" data-tab="install"><i class="fa fa-plus" aria-hidden="true"></i><?php _e('Install New Theme', 'cmp');?></a>
		</h2>

		<div class="table-wrapper general">
			<h3><?php _e('General Settings', 'cmp');?></h3>
			<table class="general">
				<tr>
					<th><h4><?php _e('Status', 'cmp');?></h4></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text">
								<span><?php _e('Status', 'cmp');?></span>
							</legend>
							<label title="disabled">
							 	<input type="radio" name="activate" value="0"<?php if ($this->cmp_status() == 0) { echo ' checked="checked"'; } ?>>&nbsp;<?php _e('Disabled', 'cmp');?>
								<p class="info"><?php _e('Disable plugin and display standard WordPress page to all users and indexing engines.','cmp')?></p>
							</label><br /> 
							<label title="maintanance">
							  <input type="radio" name="activate" value="1"<?php if ($this->cmp_status() == 1) { echo ' checked="checked"'; } ?>>&nbsp;<?php _e('Maintanance Mode', 'cmp');?>
								<p class="info"><?php _e('Returns 503 HTTP Service unavailable code to indexing robots. Set this option if your site is down due to maintanance and you want to display Maintanance page.','cmp')?></p>
							 </label><br /> 
							<label title="cmp">
							 	<input type="radio" name="activate" value="2"<?php if ($this->cmp_status() == 2) { echo ' checked="checked"'; } ?>>&nbsp;<?php _e('Coming Soon & Landing Page', 'cmp');?>
								<p class="info"><?php _e('Returns standard 200 HTTP OK response code to indexing robots. Set this option if you want to use our plugin as "Coming Soon" page.','cmp')?></p>
							</label>
						</fieldset>
					</td>
				</tr>
			</table>
		</div>
		<div class="table-wrapper general">
			<h3><?php _e('Select Theme', 'cmp');?></h3>
			<table class="general">
			<tr>
				<th><h4><?php _e('Free Themes', 'cmp');?></h4></th>
				<td class="theme-selector">
					<fieldset>
						<legend class="screen-reader-text">
							<span><?php _e('Free Themes', 'cmp');?> </span>
						</legend>
						<?php 
						$i = 0;
						foreach ( $this->themes_standard as $theme ) {  ?>
								<div class="thumbnail-holder">
									<label title="<?php echo esc_attr($theme);?>">
										<img src="<?php echo esc_url( plugins_url().'/'.$this->installedFolder.'\/themes/'. $theme . '/img/'. $theme . '_thumbnail.jpg' );?>" alt="<?php echo esc_attr($theme);?>">
										<input type="radio" name="select_theme" value="<?php echo esc_attr($theme);?>" id="displayOption-<?php echo esc_attr($theme);?>"<?php if ( $this->cmp_selectedTheme() == $theme ) { echo ' checked="checked"'; } ?>>&nbsp;<?php echo ucwords(esc_html(str_replace('_', ' ', $theme)));?>
									</label>
								</div>
							  	<?php
							$i++;
						} ?>
					</fieldset>
				</td>
			</tr>

			<?php 
			if ( !empty($premium_themes) ) { ?>
			<tr>
				<th><h4><?php _e('Premium Themes', 'cmp');?></h4></th>
				<td class="theme-selector">
					<fieldset>
						<legend class="screen-reader-text">
							<span><?php _e('Premium Themes', 'cmp');?> </span>
						</legend>
						<?php 

						foreach ( $premium_themes as $premium_theme ) { 
							echo '<div class="thumbnail-holder">';
							// if not in available themes array, display buy button
							if ( !in_array( $premium_theme['name'], $this->theme_array) ) { ?>
								
									<a href="http://cmp.niteo.cz/?cmp_preview=true&theme=<?php echo esc_attr($premium_theme['name']);?>" target="_blank"><img src="<?php echo esc_url( plugins_url().'/'.$this->installedFolder.'\/themes/'. $premium_theme['name']. '_thumbnail.jpg' );?>" alt="<?php echo esc_attr(ucwords($premium_theme['name']));?> Premium Theme"></a>
									<a class="button" href="<?php echo esc_url($premium_theme['url']);?>" target="_blank">Buy for <?php echo esc_html($premium_theme['price']);?> USD</a>
								</div>
							  	<?php
							} else { ?>
								<label title="<?php echo esc_attr($premium_theme['name']);?>">
									<img src="<?php echo esc_url( plugins_url().'/cmp-premium-themes/'. $premium_theme['name'] . '/img/'. $premium_theme['name'] . '_thumbnail.jpg' );?>" alt="<?php echo esc_attr(ucwords($premium_theme['name']));?> Premium Theme">
									<input type="radio" name="select_theme" value="<?php echo esc_attr($premium_theme['name']);?>" id="displayOption-<?php echo esc_attr($premium_theme['name']);?>"<?php if ( $this->cmp_selectedTheme() == $premium_theme['name'] ) { echo ' checked="checked"'; } ?>>&nbsp;<?php echo ucwords(esc_html(str_replace('_', ' ', $premium_theme['name'])));?>
								</label>

								</div>
								<?php
							}
						} ?>
					</fieldset>
				</td>
			</tr>
			<?php 
			} ?> 
			</table>
		</div>

		<div class="table-wrapper content">
			<h3><?php _e('Logo', 'cmp');?></h3>
			<table class="content">
				<tr>
					<th><h4><?php _e('Upload or select Logo', 'cmp');?></h4></th>
					<td>
						<fieldset>
					        <input type="hidden" class="widefat" id="niteoCS-logo-id" name="niteoCS_logo_id" type="text" value="<?php echo esc_attr( $logo_id ); ?>" />
					        <input id="add-logo" type="button" class="button" value="Select Logo" />
					        
					        <div class="logo-wrapper">
					        	<?php 
					        	if ( isset($logo_url) && $logo_url !== '' ) {
					        		echo '<img src="'.esc_url($logo_url).'" alt="">';
					        	} ?>
					        </div>
					        <input id="delete-logo" type="button" class="button" value="Remove Logo" />

						</fieldset>
					</td>
				</tr>
			</table>
		</div>

		<div class="table-wrapper content">
			<h3><?php _e('Theme Background', 'cmp');?></h3>
			<table class="content">
				<tr>
					<th>
						<fieldset>
							<legend class="screen-reader-text">
								<span><?php _e('Banner Settings', 'cmp');?></span>
							</legend>

							<p>
								<label title="Custom Media">
								 	<input type="radio" name="niteoCS_banner" value="0"<?php if ( $niteoCS_banner == 0) { echo ' checked="checked"'; } ?>>&nbsp;<?php _e('Custom Media', 'cmp');?>
								</label>
							</p>

							<p>
								<label title="Unsplash Media">
								 	<input type="radio" name="niteoCS_banner" value="1"<?php if ( $niteoCS_banner == 1) { echo ' checked="checked"'; } ?>>&nbsp;<?php _e('Unsplash library', 'cmp');?>
								</label>
							</p>

							<p>
								<label title="Default Banner">
								 	<input type="radio" name="niteoCS_banner" value="2"<?php if ( $niteoCS_banner == 2) { echo ' checked="checked"'; } ?>>&nbsp;<?php _e('Default Media', 'cmp');?>
								</label>
							</p>
							<p>
								<label title="Graphic Pattern">
								 	<input type="radio" name="niteoCS_banner" value="3"<?php if ( $niteoCS_banner == 3) { echo ' checked="checked"'; } ?>>&nbsp;<?php _e('Graphic Pattern', 'cmp');?>
								</label>
							</p>
							<p>
								<label title="Solid Color">
								 	<input type="radio" name="niteoCS_banner" value="4"<?php if ( $niteoCS_banner == 4) { echo ' checked="checked"'; } ?>>&nbsp;<?php _e('Solid Color', 'cmp');?>
								</label>
							</p>

						</fieldset>
					</th>

					<td class="theme_background">

						<fieldset id="custom_banner">
					        <input type="hidden" class="widefat" id="niteoCS-banner-id" name="niteoCS_banner_id" type="text" value="<?php echo esc_attr( $banner_id ); ?>" />
					        <input id="add-banner" type="button" class="button" value="Media Library" />
					        <p class="info"><?php _e('Pro Tip! You can select multiple Media from your library by holding CTRL+click (Command+click if you sit on MacOS) while selecting photos.','cmp')?></p>
					        <div class="banner-wrapper">
					        	<?php 
					        	if ( isset( $banner_id ) && $banner_id != '' ) {
					        		$ids = explode( ',', $banner_id );
					        		foreach ( $ids as $id ) {
					        			$img = wp_get_attachment_image_src($id, 'large');
					        			if (isset($img[0])) {
					        				echo '<img src="'.$img[0].'" alt="">';
					        			}
					        		}
					        	}
					        	?>
					        </div>
					        <input id="delete-banner" type="button" class="button" value="Remove Media" />
						</fieldset>

						<fieldset id="unsplash_banner">
							<label for="unsplash_feed"><?php _e('Choose Unsplash Feed', 'cmp');?></label></br>
							<select name="unsplash_feed">
							  <option value="0" <?php if ( $unsplash_feed == '0' ) { echo ' selected="selected"'; } ?>><?php _e('Specific Photo', 'cmp');?></option>
							  <option value="1" <?php if ( $unsplash_feed == '1' ) { echo ' selected="selected"'; } ?>><?php _e('Random from Category', 'cmp');?></option>
							  <option value="2" <?php if ( $unsplash_feed == '2' ) { echo ' selected="selected"'; } ?>><?php _e('Random from Collection', 'cmp');?></option>
							  <option value="3" <?php if ( $unsplash_feed == '3' ) { echo ' selected="selected"'; } ?>><?php _e('Random Photo', 'cmp');?></option>
							</select>
							
							<p class="unsplash-feed" id="unsplash-feed-0">
								<label for="niteoCS_unsplash_0"><?php _e('Enter Unsplash Photo URL or Photo ID', 'cmp');?></label>
								<input type="text" class="widefat" id="niteoCS-unsplash-0" name="niteoCS_unsplash_0" type="text" value="<?php echo esc_attr($niteoCS_unsplash_0); ?>" />
							</p>

							<p class="unsplash-feed" id="unsplash-feed-1">
								<label for="unsplash_category"><?php _e('Select Category', 'cmp');?></label></br>
								<select name="unsplash_category">
								  <option value="buildings" <?php if ( $unsplash_category == 'buildings') { echo ' selected="selected"'; } ?>><?php _e('Buildings', 'cmp');?></option>
								  <option value="food" <?php if ( $unsplash_category == 'food') { echo ' selected="selected"'; } ?>><?php _e('Food', 'cmp');?></option>
								  <option value="nature" <?php if ( $unsplash_category == 'nature') { echo ' selected="selected"'; } ?>><?php _e('Nature', 'cmp');?></option>
								  <option value="people" <?php if ( $unsplash_category == 'people') { echo ' selected="selected"'; } ?>><?php _e('People', 'cmp');?></option>
								  <option value="technology" <?php if ( $unsplash_category == 'technology') { echo ' selected="selected"'; } ?>><?php _e('Technology', 'cmp');?></option>
								  <option value="objects" <?php if ( $unsplash_category == 'objects') { echo ' selected="selected"'; } ?>><?php _e('Objects', 'cmp');?></option>
								</select></br>

								<label for="niteoCS_cat_keyword"><?php _e('You can limit Category to Specific Keyword', 'cmp');?></label>
								<input type="text" class="widefat" id="niteoCS-category-keyword" name="niteoCS_cat_keyword" type="text" value="<?php echo esc_attr($niteoCS_cat_keyword); ?>" />
							</p>

							<p class="unsplash-feed" id="unsplash-feed-2">
								<label for="niteoCS_unsplash_2"><?php _e('Enter Unsplash Collection URL or Collection ID. Doesn`t work for Curated Collections.', 'cmp');?></label>
								<input type="text" class="widefat" id="niteoCS-unsplash-2" name="niteoCS_unsplash_2" type="text" value="<?php echo esc_attr($niteoCS_unsplash_2); ?>" />
							</p>

							<p class="unsplash-feed" id="unsplash-feed-3">
								<label for="niteoCS_unsplash_3"><?php _e('Specify search terms', 'cmp');?></label>
								<input type="text" class="widefat" id="niteoCS-unsplash-3" name="niteoCS_unsplash_3" type="text" value="<?php echo esc_attr($niteoCS_unsplash_3); ?>" />

								</br>
								<input type="checkbox" name="niteoCS_unsplash_feat" id="niteoCS_unsplash_feat" value="1" <?php checked( '1', get_option( 'niteoCS_unsplash_feat', '0' ) ); ?> class="regular-text code"><label for="niteoCS_unsplash_feat"><?php _e('Limit search only to Featured/Curated Photos', 'cmp');?></label>
							</p>

							<button id="test-unsplash" class="button">Test Unsplash</button>
							<div id="unsplash-media"></div>
						</fieldset>

						<fieldset id="default_banner">
							<div class="banner-wrapper default">
					        	<img src="<?php echo esc_url($this->cmp_themeDirPath().$this->cmp_selectedTheme().'/img/'.$this->cmp_selectedTheme().'_banner_large.jpg');?>" alt="Default Media">
					        </div>
						</fieldset>

						<fieldset id="graphic_pattern">
							<div class="banner-wrapper default">
								<label for="niteoCS_banner_pattern"><?php _e('Select Pattern', 'cmp');?></label></br>
								<select name="niteoCS_banner_pattern" data-url="<?php echo esc_url(WP_PLUGIN_URL . '/cmp-coming-soon-maintenance/img/patterns/');?>">
									<?php 
									foreach ($patterns as $pattern) { ?>
										<option value="<?php echo esc_attr($pattern);?>" <?php if ( $niteoCS_banner_pattern == $pattern ) { echo ' selected="selected"'; } ?>><?php echo esc_html(ucfirst(str_replace('_', ' ', $pattern)));?></option>
										<?php 
									} ?>
									<option value="custom" <?php if ( $niteoCS_banner_pattern == 'custom' ) { echo ' selected="selected"'; } ?>><?php _e('Custom Pattern...', 'cmp');?></option>
								</select><br>

						        <input type="hidden" class="widefat" id="niteoCS_banner_pattern_custom" name="niteoCS_banner_pattern_custom" type="text" value="<?php echo esc_attr( $niteoCS_banner_pattern_custom ); ?>" />
								
						        <input id="add-pattern" type="button" class="button" value="Media Library" style="display:<?php echo ($niteoCS_banner_pattern == 'custom') ? 'block' : 'none'?>;"/>
					        
								<div class="pattern-preview" style="background-image: url('<?php echo esc_url($pattern_url);?>');"></div>
					        </div>
						</fieldset>

						<fieldset id="solid_color">
							<div class="banner-wrapper default">
								<label for="niteoCS_banner_color"><?php _e('Select Color', 'cmp');?></label><br>
								<input type="text" name="niteoCS_banner_color" id="niteoCS_banner_color" value="<?php echo esc_attr( $niteoCS_banner_color); ?>" data-default-color="#bdc3c7" class="regular-text code"><br>
								<div class="color-preview" style="background-color:<?php echo esc_attr( $niteoCS_banner_color); ?>"></div>		
					        </div>
						</fieldset>
					</td>
				</tr>
			</table>
		</div>

		<?php 
		// include theme slider settings, if exists
		if (file_exists($this->cmp_themePath().$this->cmp_selectedTheme().'/'.$this->cmp_selectedTheme().'-slider_settings.php')) {
			include ( $this->cmp_themePath().$this->cmp_selectedTheme().'/'.$this->cmp_selectedTheme().'-slider_settings.php' );
		}
		?>

		<div class="table-wrapper content">
			<h3><?php _e('Customize Fonts', 'cmp');?></h3>
			<table class="content">

			<tr>
				<th><h4><?php _e('Headings Font', 'cmp');?></h4></th>
				<td>
					<fieldset>
						<label for="niteoCS_font_headings"><?php _e('Select from predefined Google Fonts or insert Custom font', 'cmp');?></label></br>
						<select name="niteoCS_font_headings">
							<?php 
							foreach ($fonts as $font) { ?>
								<option value="<?php echo esc_attr($font);?>" <?php if ( $niteoCS_font_headings == $font ) { echo ' selected="selected"'; } ?>><?php echo esc_html($font);?></option>
								<?php 
							} ?>
							<option value="custom" <?php if ( $niteoCS_font_headings == 'custom' ) { echo ' selected="selected"'; } ?>><?php _e('Custom font...', 'cmp');?></option>
						</select><br>
					</fieldset>

					<fieldset id="custom_headings_font" <?php if ( $niteoCS_font_headings == 'custom' ) { echo 'style="display:block"'; } ?>>
						<label for="niteoCS_font_headings_custom"><?php _e('Enter name of ', 'cmp');?><a href="https://fonts.google.com/" target="_blank">Google font</a></label>
						<input type="text" name="niteoCS_font_headings_custom" id="niteoCS_font_headings_custom" value="<?php echo esc_attr( $niteoCS_font_headings_custom); ?>" class="regular-text code">
					</fieldset>

				</td>
			</tr>

			<tr>
				<th><h4><?php _e('Content Font', 'cmp');?></h4></th>
				<td>
					<fieldset>
						<label for="niteoCS_font_content"><?php _e('Select from predefined Google Fonts or insert Custom font', 'cmp');?></label></br>
						<select name="niteoCS_font_content">
							<?php 
							foreach ($fonts as $font) { ?>
								<option value="<?php echo esc_attr($font);?>" <?php if ( $niteoCS_font_content == $font ) { echo ' selected="selected"'; } ?>><?php echo esc_html($font);?></option>
								<?php 
							} ?>
							<option value="custom" <?php if ( $niteoCS_font_content == 'custom' ) { echo ' selected="selected"'; } ?>><?php _e('Custom font...', 'cmp');?></option>
						</select><br>
					</fieldset>

					<fieldset id="custom_content_font" <?php if ( $niteoCS_font_content == 'custom' ) { echo 'style="display:block"'; } ?>>
						<label for="niteoCS_font_content_custom"><?php _e('Enter name of ', 'cmp');?><a href="https://fonts.google.com/" target="_blank">Google font</a></label>
						<input type="text" name="niteoCS_font_content_custom" id="niteoCS_font_content_custom" value="<?php echo esc_attr( $niteoCS_font_content_custom); ?>" class="regular-text code">
					</fieldset>

					<span>Fonts preview</span>
					<div id="font-example-wrapper">
						<h3 id="heading-example">Hello, I am your Headings font!</h3>
						<p id="content-example">And this is a long paragraph. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
					</div>

				</td>
				
			</tr>
			</table>
		</div>

		<div class="table-wrapper content">
			<h3><?php _e('Content', 'cmp');?></h3>
			<table class="content">
				<tr class="body-title">
					<th><h4><?php _e('Body Title', 'cmp');?></h4></th>
					<td>
						<fieldset>
							<input type="text" name="niteoCS_body_title" id="niteoCS_body_title" value="<?php echo stripslashes(esc_attr( $niteoCS_body_title)); ?>" class="regular-text code">
						</fieldset>
					</td>
				</tr>

				<tr>
					<th><h4><?php _e('Body Message', 'cmp');?></h4></th>
					<td>
						<?php wp_editor( stripslashes( $this->niteo_sanitize_html( $body ) ), 'niteoCS_body', $settings = array('textarea_name'=>'niteoCS_body', 'editor_height'=>'300') ); ?>
					</td>
				</tr>

			</table>
		</div>

		<?php 
		// include theme related settings
		if (file_exists($this->cmp_themePath().$this->cmp_selectedTheme().'/'.$this->cmp_selectedTheme().'-settings.php')) {
			require ( $this->cmp_themePath().$this->cmp_selectedTheme().'/'.$this->cmp_selectedTheme().'-settings.php' );
		}
		?>

		<div class="table-wrapper content" id="subscribe-section">
			<h3><?php _e('Subscribe Form', 'cmp');?></h3>
			<table class="content">
			<tr>
				<th>
					<fieldset>
						<legend class="screen-reader-text">
							<span><?php _e('Subscribe Form Options', 'cmp');?></span>
						</legend>

						<p>
							<label title="Disabled">
							 	<input type="radio" name="niteoCS_subscribe_type" value="0"<?php if ( $niteoCS_subscribe_type == 0) { echo ' checked="checked"'; } ?>>&nbsp;<?php _e('Disabled', 'cmp');?>
							</label>
						</p>

						<p>
							<label title="3rd Party Plugin">
							 	<input type="radio" name="niteoCS_subscribe_type" value="1"<?php if ( $niteoCS_subscribe_type == 1) { echo ' checked="checked"'; } ?>>&nbsp;<?php _e('3rd Party Plugin', 'cmp');?>
							</label>
						</p>

						<p>
							<label title="Niteo Subscribe">
							 	<input type="radio" name="niteoCS_subscribe_type" value="2"<?php if ( $niteoCS_subscribe_type == 2) { echo ' checked="checked"'; } ?>>&nbsp;<?php _e('Niteo Subscribe', 'cmp');?>
							</label>
						</p>

					</fieldset>
				</th>

				<td id="subscribe-disabled">
					<p><?php _e('Subscribe Form is disabled.', 'cmp');?></p>
				</td>

				<td id="subscribe-3rdparty">
					<fieldset>
						<label class="subscribe" for="niteoCS_subscribe_code">3rd Party Plugin Shortcode
							<input type="text" name="niteoCS_subscribe_code" id="niteoCS_subscribe_code" value="<?php echo stripslashes( esc_attr($niteoCS_subscribe_code ));?>" class="regular-text code">
						</label>

						<p><?php _e('You can find Shortode in your Contact Form Plugin settings. Should be something similar to code below: ', 'cmp');?><br><code>[contact-form-7 id="8" title='Contact form 1']</code></p>

						<p><?php _e('Your Subscribe Form should have only one input (type=email) and submit (input=submit). If you have more than one input field, our design will not work and you need to use custom CSS to style your Subscribe form.', 'cmp');?></p>
						<p><?php _e('Example of Subscribe Form code for ', 'cmp');?><a href="https://wordpress.org/plugins/mailchimp-for-wp/">MailChimp</a> plugin:</p>
						<code>
							&lt;p&gt
							&lt;input type="email" name="EMAIL" placeholder="Your email address" required />
							&lt;input type="submit" value="Sign up" />
							&lt;/p&gt
						</code>
					</fieldset>
				</td>

				<td id="subscribe-niteo">
					<fieldset>
						<p><?php _e('Default subscribe form will be displayed to visitors. Only export of email addresses to .csv file is supported. Mailing List will be deleted after deletion of CMP plugin.', 'cmp');?></p>
						
						<label class="subscribe" for="niteoCS_subscribe_label">Subscribe form Label
							<input type="text" name="niteoCS_subscribe_label" id="niteoCS_subscribe_label" value="<?php echo esc_attr($niteoCS_subscribe_label );?>" class="regular-text code">
						</label>

						<p><?php _e('Total Subscribers: ', 'cmp'); echo $subscriber_list ? count( $subscriber_list ) : '0';?></p>
						<p><?php _e('Since last export: ', 'cmp'); echo $new_subs;?></p>
						<p><?php _e('Last Export Date: ', 'cmp'); echo $niteoCS_csv_export_time ? date('Y-m-d\ H:i:s\ ', $niteoCS_csv_export_time) : __('Never exported', 'cmp');?></p>
						<a href="#generate-mailinglist" id="csv-generate" class="button"><?php _e('Generate CSV', 'cmp');?></a>

					</fieldset>
				</td>

			</tr>
			</table>
		</div>

		<div class="table-wrapper content" id="social-section">
			<h3><?php _e('Social Media', 'cmp');?></h3>
			<table class="content">

			<tr>
				<th><h4><?php _e('Social Section Title', 'cmp');?></h4></th>
				<td>
					<fieldset>
						<input type="text" name="niteoCS_soc_title" id="niteoCS_soc_title" value="<?php echo esc_attr( $niteoCS_soc_title); ?>" class="regular-text code">
					</fieldset>
				</td>
			</tr>

			<tr>
				<th><h4><?php _e('Social Media Icons', 'cmp');?></h4></th>
				<td>
					<ul class="social-media">
						<?php 
						$socialmedia = json_decode($niteoCS_socialmedia, true);

						//sort array by hidden, then order key
						function sort_social($a, $b){
						    if ( $a['hidden'] == $b['hidden'] ) {
						        if( $a['order'] == $b['order'] ) {
						            return 0;
						        }
						        return $a['order'] < $b['order'] ? -1 : 1;
						    } else {
						         return $a['hidden'] > $b['hidden'] ? 1 : -1;
						    }
						 }
						uasort($socialmedia  , 'sort_social');

						// render icons
						foreach ( $socialmedia as $social ) {
							$social_active = '';
							
							if ($social['hidden'] == '0') {
								$social_active = 'active';
							} 
							 ?>
							<li>
								<i class="fa fa-<?php echo esc_attr($social['name']) . ' '. $social_active;?>" title="<?php echo ($social['name'] == 'envelope-o') ? 'Email address' : esc_html( ucfirst( esc_attr($social['name'] ) )). ' '. __('profile', 'cmp');?>" data-name="<?php echo esc_attr($social['name']);?>" aria-hidden="true"></i>
							</li>
							<?php
						} ?>
					</ul>
					
					<ul class="social-inputs">
						<span class="label"><?php _e('Position', 'cmp');?></span><span class="label"><?php _e('Active', 'cmp');?></span><span class="label"><?php _e('Website URL', 'cmp');?></span>
						<?php
						foreach ( $socialmedia as $social ) {

							($social['hidden'] == '0') ? $active = 'active ' : $active = '';
							
							($social['active'] == '0') ? $disabled = 'disabled ' : $disabled = '';
							 ?>
							<li class="<?php echo esc_attr($active).esc_attr($social['name']);?>">
								<p>	<i class="fa fa-sort" aria-hidden="true"></i>
									<label for="niteoCS_<?php echo esc_attr($social['name']);?>" class="<?php echo esc_attr($social['name']);?>"><?php echo ($social['name'] == 'envelope-o') ? 'Email address' : esc_html( ucfirst( esc_attr($social['name'] ) )). ' '. __('profile', 'cmp');?></label>

									<input type="text" <?php echo $disabled;?>name="niteoCS_<?php echo esc_attr($social['name']);?>" id="niteoCS_<?php echo esc_attr($social['name']);?>" value="<?php echo esc_attr( $social['url'] ); ?>" class="regular-text code <?php echo esc_attr($social['name']);?>" data-name="<?php echo esc_attr($social['name']);?>">

									<input type="checkbox" name="niteoCS_<?php echo esc_attr($social['name']);?>_checkbox" id="niteoCS_<?php echo esc_attr($social['name']);?>_checkbox" class="<?php echo esc_attr($social['name']);?>" data-name="<?php echo esc_attr($social['name']);?>" <?php checked( '1', $social['active']  ); ?>>
								</p>
							</li>
							<?php
						} ?>

					</ul>

					<input type="hidden" name="niteoCS_socialmedia" id="niteoCS_socialmedia" value="<?php echo esc_attr( $niteoCS_socialmedia ); ?>" class="regular-text code active">
				</td>
			</tr>

			<?php 
			// include theme slider settings, if exists
			if (file_exists($this->cmp_themePath().$this->cmp_selectedTheme().'/'.$this->cmp_selectedTheme().'-social_settings.php')) {
				include ( $this->cmp_themePath().$this->cmp_selectedTheme().'/'.$this->cmp_selectedTheme().'-social_settings.php' );
			}
			?>

			</table>
		</div>

		<div class="table-wrapper content" id="copyright-section">
			<h3><?php _e('Footer Content', 'cmp');?></h3>
			<table class="content">

			<tr>
				<th><h4><?php _e('Copyright', 'cmp');?></h4></th>
				<td>
					<fieldset>
						<input type="text" name="niteoCS_copyright" id="niteoCS_copyright" value="<?php echo esc_attr( $this->niteo_sanitize_html($niteoCS_copyright)); ?>" class="regular-text code">
					</fieldset>
				</td>
			</tr>
			</table>
		</div>


		<div class="table-wrapper seo">
			<h3><?php _e('SEO Settings', 'cmp');?></h3>
			<table class="seo">

			<tr class="body-title">
				<th><h4><?php _e('Header Title', 'cmp');?></h4></th>
				<td>
					<fieldset>
						<input type="text" name="niteoCS_title" id="niteoCS_title" value="<?php echo esc_attr( $title); ?>" class="regular-text code">
					</fieldset>
				</td>
			</tr>

			<tr>
				<th><h4><?php _e('Description', 'cmp');?></h4></th>
				<td>
					<fieldset>
						<textarea name="niteoCS_descr" id="niteoCS_descr" class="code"><?php echo esc_attr( $descr); ?></textarea>
					</fieldset>
				</td>
			</tr>
			<tr>
				<th><h4><?php _e('Google Analytics Tracking ID', 'cmp');?></h4></th>
				<td>
					<fieldset>
						<input type="text" name="niteoCS_analytics" id="niteoCS_analytics" value="<?php echo esc_attr( $niteoCS_analytics); ?>" class="regular-text code">
					</fieldset>
				</td>
			</tr>
			</table>
		</div>

		<div class="table-wrapper custom_css">
			<h3><?php _e('Enter Custom CSS', 'cmp');?></h3>
			<table class="custom_css">
			<tr>
				<td>
					<fieldset>
						<textarea name="niteoCS_custom_css" rows="20" id="niteoCS_custom_css" class="code"><?php echo esc_attr($niteoCS_custom_css); ?></textarea>
					</fieldset>
				</td>
			</tr>
			</table>
		</div>

		<p class="submit">
			<?php wp_nonce_field('save_options','save_options_field'); ?>
			<input type="submit" name="Submit" class="button-primary" value="<?php _e('Save Changes', 'cmp'); ?>" id="submitChanges" />
		</p>

	</form>

	<div class="upload-plugin comingsoon install">
		<form action="options-general.php?page=cmp-settings" class="wp-upload-form" method="post" enctype="multipart/form-data">
			<table class="install">
				<tr>
					<td>
						<h3><?php _e('Install New CMP Coming Soon & Maintenance Theme', 'cmp');?></h3>
					</td>
				</tr>
				<tr>
					<td>
						<?php _e('Select Theme ZIP file to upload','cmp');?>:
						<input type="file" name="fileToUpload" id="fileToUpload">
						<?php wp_nonce_field('save_options','save_options_field'); ?>
						<input id="install-theme" type="submit" value="Install Theme" name="submit_theme">
					</td>
				</tr>
			</table>

		</form>
	</div>

</div>



<script>
// test Unsplash
jQuery(document).ready(function($){

	jQuery('#test-unsplash').click(function(e){
		e.preventDefault();

		var media_wrapper 	= jQuery('#unsplash-media');
		var unsplash_feed 	= jQuery('#unsplash_banner select[name="unsplash_feed"] option:selected').val();
		var unsp_url	  	= '';
		var cat 		  	= '';
		var custom_str 		= '';

		switch( unsplash_feed ) {
		    case '0':
		    	unsp_url  	= jQuery('#niteoCS-unsplash-0').val();
		        break;

		    case '1':
		        unsp_url	= jQuery('#niteoCS-unsplash-1').val();
		        cat 		= jQuery('#unsplash_banner select[name="unsplash_category"] option:selected').val();
		        custom_str 	= jQuery('#niteoCS-category-keyword').val();
		        break;

		    case '2':
		        unsp_url	= jQuery('#niteoCS-unsplash-2').val();
		        break;

		    case '3':
		        unsp_url	= jQuery('#niteoCS-unsplash-3').val();
		        if ( jQuery('#niteoCS_unsplash_feat' ).is( ':checked' ) ) {
		        	cat = '1';
		        } else {
		        	cat = '0';
		        }
		        break;

		    default:
		        // code block
		}

		var params = {feed: unsplash_feed, url: unsp_url, cat: cat, custom_str: custom_str, security: '<?php echo $ajax_nonce; ?>'};

		jQuery(this).prop('disabled', true);
		jQuery(this).html('<i class="fa fa-cog fa-spin fa-1x fa-fw"></i><span> loading..</span>');
		media_wrapper.html('');


		var data = {
			action: 'niteo_unsplash',
			security: '<?php echo $ajax_nonce; ?>',
			params: params
		};

		$.post(ajaxurl, data, function(response) {
				jQuery('#unsplash_img').remove();
				img_url = response.replace('WIDTHxHEIGHT', '400x225');
			  	jQuery('<img />', {src: img_url, id: 'unsplash_img'}).
			  		
			  		one('load', function() { //Set something to run when it finishes loading
	      				jQuery(this).appendTo(media_wrapper);
	      				jQuery(this).fadeIn();
						jQuery('#test-unsplash').prop('disabled', false);
						jQuery('#test-unsplash').text('Test Unsplash');
				});
		});

	});


	// ----------------------- AJAX Update Theme -----------------------
	jQuery('.update-theme').click(function(e) {
		e.preventDefault();
		var $this 		= $(this);
		var $parent 	= $this.parents('.notice');
		var slug 		= $this.data('slug');
		var type 		= $this.data('type');
		var themeName 	= $parent.find('.theme-name').text();
		var remoteUrl 	= jQuery(this).data('remote_url');

		update  = {
			'name': slug,
			'tmp_name': '',
			'type': type,
			'url': remoteUrl+'?action=download&slug='+slug,
			'security': '<?php echo $ajax_nonce; ?>'
		}

		var data = {
			action: 'cmp_theme_update_install',
			security: '<?php echo $ajax_nonce; ?>',
			file: update
		};

		$.post(ajaxurl, data, function(response) {
			$parent.find('.message').html('<i class="fa fa-cog fa-spin fa-1x fa-fw"></i><span class="sr-only">Updating heme...</span><span> working hard on updating Theme...</span>');
			
			if (response == 'success') {
				setTimeout(function(){

					$parent.removeClass('notice-warning').addClass('notice-success');
					$parent.find('.message').html('<span> '+themeName+' Theme was updated sucessfully! </span><i class="fa fa-smile-o" aria-hidden="true"></i>');
				}, 1500);

			} else {
				response = response.slice(0,-1);
				var error = $('p', $(response)).text();
				$parent.removeClass('notice-warning').addClass('notice-error');
				$parent.find('.message').html('<i class="fa fa-frown-o" aria-hidden="true"></i><span> '+error+'</span>');
			}
		});

	});

});
</script>