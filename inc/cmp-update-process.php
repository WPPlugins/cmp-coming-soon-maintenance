<?php 

defined( 'ABSPATH' ) or die( 'No script kiddies please!' );

// set option for plugin update process
if ( !get_option( 'niteoCS_version' ) ) {
	update_option( 'niteoCS_version', CMP_VERSION );
}

if ( version_compare( get_option('niteoCS_version'), CMP_VERSION ) < 0 ) {

	// add translation string
	if ( get_option('niteoCS_translation') ) {
		$translation = json_decode( get_option('niteoCS_translation') );

		if ( !isset( $translation[12] ) ) {
			$new_translation = array('id' => 12, 'string' => 'Subscribe', 'translation' => 'Subscribe' );
			array_push( $translation, $new_translation );
			update_option('niteoCS_translation', wp_json_encode( $translation ));
		}
	}

	// migrate google analytics options
	if ( get_option('niteoCS_analytics') && get_option('niteoCS_analytics') != '' ) {
		update_option('niteoCS_analytics_status', 'google');
	}

	// add social icons to social settings 
	if ( get_option('niteoCS_socialmedia') ) {
		$niteoCS_socialmedia = stripslashes( get_option('niteoCS_socialmedia') );
		$socialmedia = json_decode( $niteoCS_socialmedia, true );
		$update = false;

		// add soundcloud and phone social media in 2.2 update
		if ( !$this->niteo_in_array_r( 'soundcloud', $socialmedia, true ) ) {
			$soundcloud  = array(
				'name' 		=> 'soundcloud',
				'url' 		=> '',
				'active' 	=> '1',
				'hidden' 	=> '1',
				'order' 	=> '17',
			);
			array_push( $socialmedia, $soundcloud );
			$update = true;
		}

		// add whatsapp and phone social media in 2.3 update
		if ( !$this->niteo_in_array_r( 'whatsapp', $socialmedia, true ) ) {
			$whatsapp  = array(
				'name' 		=> 'whatsapp',
				'url' 		=> '',
				'active' 	=> '1',
				'hidden' 	=> '1',
				'order' 	=> '18',
			);
			array_push( $socialmedia, $whatsapp );

			$phone  = array(
				'name' 		=> 'phone',
				'url' 		=> '',
				'active' 	=> '1',
				'hidden' 	=> '1',
				'order' 	=> '19',
			);
			array_push( $socialmedia, $phone );
			$update = true;
		}

		// add telegram social media in 2.6.6 update
		if ( !$this->niteo_in_array_r( 'telegram', $socialmedia, true ) ) {
			$telegram  = array(
				'name' 		=> 'telegram',
				'url' 		=> '',
				'active' 	=> '1',
				'hidden' 	=> '1',
				'order' 	=> '20',
			);
			array_push( $socialmedia, $telegram );
			$update = true;
		}

		// add telegram social media in 2.8.7 update
		if ( !$this->niteo_in_array_r( 'xing', $socialmedia, true ) ) {
			$telegram  = array(
				'name' 		=> 'xing',
				'url' 		=> '',
				'active' 	=> '1',
				'hidden' 	=> '1',
				'order' 	=> '21',
			);
			array_push( $socialmedia, $telegram );
			$update = true;
		}

		if ( $update == true ) {
			update_option('niteoCS_socialmedia', json_encode( $socialmedia) );
		}
	}

	// migrate overlay color and opacity settings after update 2.8

	$current_theme 	= get_option('niteoCS_theme');

	if ( $current_theme ) {
		$overlay_color 		= get_option('niteoCS_overlay_color['.$current_theme.']');
		$overlay_opacity 	= get_option('niteoCS_overlay_opacity['.$current_theme.']');

		if ( $overlay_color ) {
			update_option( 'niteoCS_overlay['.$current_theme.']', 'solid-color' );
			update_option( 'niteoCS_overlay['.$current_theme.'][color]', $overlay_color );
		}

		if ( $overlay_opacity ) {
			update_option( 'niteoCS_overlay['.$current_theme.'][opacity]', $overlay_opacity );
		}
		
		delete_option('niteoCS_overlay_color['.$current_theme.']');
		delete_option('niteoCS_overlay_opacity['.$current_theme.']');

	}


	// check for < 1.8 version where subscriber ID was not set
	if ( get_option('niteoCS_subscribers_list') ) {
		$subscribe_list = get_option('niteoCS_subscribers_list');

		if ( is_array( $subscribe_list ) && count( $subscribe_list ) > 0 && !array_key_exists ('id', $subscribe_list[0]) ) {
			$i = 1;
			foreach( $subscribe_list as &$sub ){
			    $sub['id'] = $i;
			    $sub = array('id' => $sub['id']) + $sub;
			    // check if ip address is set
			    if (!array_key_exists('ip_address', $sub)) {
			    	$sub['ip_address'] = 'nodata';
			    }
			    $i++;
			}
			update_option('niteoCS_subscribers_list', $subscribe_list);
		}
	}

	// delete transients for theme updates, to ensure the updates for latest cmp versions runs again
	foreach ( $this->cmp_premium_themes_installed() as $theme_slug ) {
		delete_transient( $theme_slug.'_updatecheck' );
	}

	// migrate overlay color and opacity settings after update 2.8

	$current_theme 	= get_option('niteoCS_theme');

	if ( $current_theme ) {
		$overlay_color 		= get_option('niteoCS_overlay_color['.$current_theme.']');
		$overlay_opacity 	= get_option('niteoCS_overlay_opacity['.$current_theme.']');

		if ( $overlay_color ) {
			update_option( 'niteoCS_overlay['.$current_theme.']', 'color' );
			update_option( 'niteoCS_overlay['.$current_theme.'][color]', $overlay_color );
		}

		if ( $overlay_opacity ) {
			update_option( 'niteoCS_overlay['.$current_theme.'][opacity]', $overlay_opacity );
		}
		
		delete_option('niteoCS_overlay_color['.$current_theme.']');
		delete_option('niteoCS_overlay_opacity['.$current_theme.']');

	}

	// bump version for next udpate check
	update_option( 'niteoCS_version', CMP_VERSION );
}