<?php
/*
 Plugin Name: 		CMP - Coming Soon & Maintenance Plugin
 Plugin URI: 		https://wordpress.org/plugins/cmp-coming-soon-maintenance/
 Description:       Display customizable landing page for Coming Soon, Maintenance & Under Construction page.
 Version:           1.5.1
 Author:            NiteoThemes
 Author URI:        http://www.niteo.cz
 Text Domain:       cmp
 Domain Path:		/languages
 License:           GPL-2.0+
 License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
*/


class niteo_cmp {
	var $installedFolder = '';
	var $version = '';
	var $remoteServer = '';
	var $theme_array = array();
	var $premium_installed = array();

	function __construct() {
		$this->version = '1.5.1';

		$this->installedFolder = basename(dirname(__FILE__));
		
		// get all installed themes [folder names under /themes] and put them to array
		$this->themes_standard = array_map('basename', glob( plugin_dir_path( __FILE__ ) . 'themes/*', GLOB_ONLYDIR));
		// check for installed premium themes
		if ( file_exists(plugin_dir_path( __DIR__ ) . 'cmp-premium-themes/') ) {
	   		$this->premium_installed = array_map('basename', glob( plugin_dir_path( __DIR__ ) . 'cmp-premium-themes/*', GLOB_ONLYDIR));
	   		$this->theme_array = array_merge($this->themes_standard, $this->premium_installed);
		} else {
			$this->theme_array = $this->themes_standard;
		}
		$this->remoteServer = 'http://niteo.cz/niteo-updates/';
	}

	function cmp() {
		$this->__construct();
	}

	function cmp_adminInit() {
		wp_register_script('cmp_mainjs',  plugins_url().'/'.$this->installedFolder.'/comingsoon.min.js','webfont',$this->version);
		wp_register_style( 'font_awesome', '//maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css' );
		wp_register_style( 'cmp_style',  plugins_url().'/'.$this->installedFolder.'/cs_style.css','',$this->version);
     	wp_register_script( 'webfont', 'https://ajax.googleapis.com/ajax/libs/webfont/1.5.18/webfont.js', array(), false, true);
	}

	function cmp_add_admin_style() {
		wp_register_style( 'cmp_admin_style',  plugins_url().'/'.$this->installedFolder.'/cs_admin.css','',$this->version);
		wp_enqueue_style( 'cmp_admin_style' );
	}

	function cmp_enqueueScripts() {
		// enqueue required admin scripts and styles
		wp_enqueue_style('cmp_style');
		wp_enqueue_style( 'wp-color-picker');
		wp_enqueue_style('font_awesome');
		wp_enqueue_script( 'webfont' );
		wp_enqueue_script('cmp_mainjs');
		wp_enqueue_media();
		wp_enqueue_script( 'wp-color-picker');

		// check for them updates, not sure where else this to put
		$this->cmp_check_update();

	}


	//register scripts and load styles
	function cmp_adminMenu() {

		/* Register our plugin page */
		$page = add_options_page('CMP Settings', 'CMP Settings', 'activate_plugins', 'cmp-settings', array($this, 'cmp_admin_options'));

		/* Using registered $page handle to hook script load */
		add_action('admin_print_scripts-'.$page, array($this, 'cmp_enqueueScripts'));
		// add admin menu notice

		// check onces and wordpress rights, else DIE
		if ( $_SERVER['REQUEST_METHOD'] == 'POST' ) {

			if ( isset($_POST['activate']) ) {
				
				//verify nonce and user rights
				if ( !wp_verify_nonce($_POST['save_options_field'], 'save_options') || !current_user_can('publish_pages') ) {
					die('Sorry, but this request is invalid');
				} 

				if ($_POST['activate'] == 0) {
					update_option('niteoCS_activation', 0);
				}

				if ($_POST['activate'] == 1) {
					update_option('niteoCS_activation', 1);
				}
				if ($_POST['activate'] == 2) {
					update_option('niteoCS_activation', 2);
				}

			}
		}

		if ( $this->cmp_status() == '1' || $this->cmp_status() == '2' ) {
			add_action('admin_bar_menu',array( $this, 'cmp_admin_bar' ), 1000 );
		}
	}

	function cmp_admin_options() {

		// include default options page
		require ('cmp-options.php');
	}



	function cmp_displayPage() {

		if ( isset($_GET['cmp_preview']) && $_GET['cmp_preview'] == 'true' )  {

		    // for themes preview demos
		    if ( isset($_GET['theme']) && !empty($_GET['theme']) ) {
		    	$theme_preview = $_GET['theme'];
		    	// if premium
				if ( $this->niteo_in_array_r( $theme_preview, $this->cmp_plugin_premium() ) ) {
					if ( file_exists(plugin_dir_path( __DIR__ ) . 'cmp-premium-themes/'.$theme_preview.'/'.$theme_preview.'-theme.php') ) {
						require (plugin_dir_path( __DIR__ ) . 'cmp-premium-themes/'.$theme_preview.'/'.$theme_preview.'-theme.php');
						die();
					}

				} else {
					if ( file_exists(dirname(__FILE__) . '/themes/'.$theme_preview.'/'.$theme_preview.'-theme.php') ) {
						require (dirname(__FILE__) . '/themes/'.$theme_preview.'/'.$theme_preview.'-theme.php');
						die();
					}

				}
				
		    }

		    // render html theme page
		    if ( file_exists($this->cmp_themePath().$this->cmp_selectedTheme().'/'.$this->cmp_selectedTheme().'-theme.php') ) {
				require ($this->cmp_themePath().$this->cmp_selectedTheme().'/'.$this->cmp_selectedTheme().'-theme.php');
				die();
			}
		}

		if ( $this->cmp_status() == 1 || $this->cmp_status() == 2 ) {

			if ( !is_user_logged_in() ) {

				// check for themes with countdown timer
				if ( in_array($this->cmp_selectedTheme(), $this->cmp_plugin_countdown_themes()) ){
					// if counter is enabled
					if ( get_option('niteoCS_counter', '1') == '1' ) {
						// if date is set
						if ( get_option('niteoCS_counter_date' ) && get_option('niteoCS_counter_date' ) != '' ) {
							// if timer < timestamp do set action
							if ( get_option('niteoCS_counter_date' ) < time() ) {
								// if action set to disable cmp
								if (get_option('niteoCS_countdown_action') == 'disable-cmp') {
									update_option('niteoCS_activation', '0');
								}

								// if action set to redirect
								if (get_option('niteoCS_countdown_action') == 'redirect') {
									$redirect_url = esc_url(get_option('niteoCS_countdown_redirect'));
									header('Location: '.$redirect_url);
									die();
								}
							}
						}
					}
				}

		        // if maintanance mode set headers
		        if ( $this->cmp_status() == '1' ){
		            header('HTTP/1.1 503 Service Temporarily Unavailable');
		            header('Status: 503 Service Temporarily Unavailable');
		            header('Retry-After: 86400'); // retry in a day
		        }

			    // render html theme page
			    if ( file_exists($this->cmp_themePath().$this->cmp_selectedTheme().'/'.$this->cmp_selectedTheme().'-theme.php') ) {
					require_once ($this->cmp_themePath().$this->cmp_selectedTheme().'/'.$this->cmp_selectedTheme().'-theme.php');
					die();
				}

			}
		}
	}

	function cmp_admin_override(){

		if( $this->cmp_status() == 0 ){
			return;
		}

		if( is_user_logged_in() ){
			
			if( !current_user_can('administrator') ){
				wp_logout();
				wp_redirect( get_bloginfo('url') );
			}
		}
	}

	// check plugin status
	function cmp_status() {

		if ( !get_option('niteoCS_activation') || get_option('niteoCS_activation') == 0 ) {
			return '0';
		} else {
			return get_option('niteoCS_activation');
		}
	}

	// check selected theme
	function cmp_selectedTheme() {
		if ( !get_option('niteoCS_theme') ) { //if it's not set yet
			update_option('niteoCS_theme', 'construct'); //set it
		}

		return get_option('niteoCS_theme');
	}

	// return installed theme path
	function cmp_themePath() {
		if ( $this->niteo_in_array_r($this->cmp_selectedTheme(), $this->cmp_plugin_premium() ) ) {
			return plugin_dir_path( __DIR__ ) . 'cmp-premium-themes/';
		} else {

			return dirname(__FILE__) . '/themes/';
		}

	}

	// return installed theme dir
	function cmp_themeDirPath() {
		if ( $this->niteo_in_array_r($this->cmp_selectedTheme(), $this->cmp_plugin_premium() ) ) {
			return WP_PLUGIN_URL . '/cmp-premium-themes/';
		} else {
			
			return WP_PLUGIN_URL . '/cmp-coming-soon-maintenance/themes/';
		}

	}

	// display admin notice
    function cmp_admin_bar(){
        global $wp_admin_bar;

        $status = $this->cmp_status();

        $msg= '';
        if ( $status == '1' ){
        	$msg = __('Maintenance Mode Active','cmp');
        } elseif( $status == '2' ){
        	$msg = __('Coming Soon Mode Active','cmp');
        } 
    	//Add the main siteadmin menu item
        $wp_admin_bar->add_menu( array(
            'id'     => 'cs-admin-notice',
            'href' => admin_url().'options-general.php?page=cmp-settings',
            'parent' => 'top-secondary',
            'title'  => $msg,
            'meta'   => array( 'class' => 'coming-soon-notice' ),
        ) );
    }

	function cmp_activate() {
		if ( get_option('niteoCS_archive') ) {
			//get all the options back from the archive
			$options = get_option('niteoCS_archive');
			// update options
			foreach ($options as $option) {
				update_option($option['name'], $option['value']);

			}

			// delete archive
			delete_option('niteoCS_archive');
		}

	}
	// archive plugin stuff when plugin is deactivated
	function cmp_deactivate() {
		//get all the options. store them in an array
		$options = array();

		global $wpdb;
		$saved_options = $wpdb->get_results( "SELECT * FROM $wpdb->options WHERE option_name LIKE 'niteoCS_%'", OBJECT );
		$i = 0;
		foreach ($saved_options as $option) {
			$options[$i] = array('name' => $option->option_name, 'value' => get_option( $option->option_name) );
			$i++;
		}


		//store the options all in one record, in case we ever reactivate the plugin
		update_option('niteoCS_archive', $options);

		//delete the separate ones
		foreach ($options as $option) {
			delete_option($option['name']);

		}

	}
	// clean plugin stuff when plugin is deleted
	function cmp_plugin_delete() {
		delete_option('niteoCS_archive');
	}

	// returns list of premium themes => manually defined
	function cmp_plugin_premium() {
		$premium_themes = array();
		array_push( $premium_themes, array('name' => 'frame', 'url' => 'https://creativemarket.com/NiteoThemes/1373921-CMP-Frame-Coming-Soon-WP-Theme', 'price' => '10') );
		array_push( $premium_themes, array('name' => 'hardwork_premium', 'url' => 'https://creativemarket.com/NiteoThemes/1385251-CMP-Hardwork-Premium-Maintenance', 'price' => '10') );
		array_push( $premium_themes, array('name' => 'fifty', 'url' => 'https://creativemarket.com/NiteoThemes/1395745-CMP-Fifty-Maintenance-Landing-Page', 'price' => '10') );
		return $premium_themes;
	}


	// theme updates function
	function cmp_check_update() {

		// check for current theme version
		$remote_version = '';
		$current_version = '';
		$type = '';
		$headers  = array('Version');

		foreach ( $this->theme_array as $theme_slug) {
			// check if update check transient is set
			if ( false === ( $updatecheck_transient = get_transient( $theme_slug.'_updatecheck' ) ) ) {

				// if premium theme style.css exists get its version
				if ( in_array($theme_slug, $this->premium_installed) && file_exists(plugin_dir_path( __DIR__ ) . 'cmp-premium-themes/'.$theme_slug.'/style.css')) {
					$version = get_file_data( plugin_dir_path( __DIR__ ) . 'cmp-premium-themes/'.$theme_slug.'/style.css', $headers, '');
					$type = 'premium';
				}

				// if standard theme style.css exists get its version
				if ( in_array($theme_slug, $this->themes_standard) && file_exists(plugin_dir_path( __FILE__ ) . 'themes/'.$theme_slug.'/style.css')) {
					$version = get_file_data( plugin_dir_path( __FILE__ ) . 'themes/'.$theme_slug.'/style.css', $headers, '');
					$type = 'standard';
				}

				// if we have local version of theme and not in updating theme
				if ( isset($version[0]) ) {
					$current_version = $version[0];

					// get remote version from  remote server
					$request = wp_remote_post($this->remoteServer.'?action=get_metadata&slug='.$theme_slug, array('body' => array('action' => 'version')));

					// if no error, retrivee body
				    if ( !is_wp_error($request) ) {
				    	// decode to json
				        $remote_version = json_decode($request['body'], true);

				        // get remove version key
				        if ( isset($remote_version['version']) ) {
				        	$remote_version = $remote_version['version'];

				        	// if remote version is bigger than current, display info about new version
				        	if ((float)$remote_version > (float)$current_version) {

				        		// if admin screen is not in updating theme
				        		if (!isset($_GET['theme']) || (isset($_GET['theme']) && $_GET['theme'] != $theme_slug)) {
				        			$transient = '<div class="notice notice-warning is-dismissible"><p class="message">'.__('There is a new version of ', 'cmp').'<span class="theme-name">'.esc_attr(ucwords(str_replace('_', ' ', $theme_slug))).'</span> '.__('Theme available.', 'cmp').' <a href="'.esc_url($this->remoteServer).'readme/'.esc_attr($theme_slug).'-readme.html" class="view-release">'.__('View release update notes','cmp').'</a> or <a href="'.admin_url().'options-general.php?page=cmp-settings&action=update-cmp-theme&theme='.esc_attr($theme_slug).'&type='.esc_attr($type).'" class="update-theme" data-type="'.esc_attr($type).'" data-slug="'.esc_attr($theme_slug).'" data-remote_url="'.esc_url($this->remoteServer).'">'.__('Update now.','cmp').'</a></p><div class="release-note"></div></div>';
				        			// set transient with 24 hour expire
				        			set_transient( $theme_slug.'_updatecheck', $transient, 60*60*24 );
				        			echo $transient;
				        		}
				        	} else {
				        		// set transient no update available with 12 hours expire
				        		set_transient( $theme_slug.'_updatecheck', '', 60*60*12 );
				        	}

				        } else {
				        	echo '<div class="notice notice-error is-dismissible"><p>'.__('There has been error from remote server: ','cmp').wp_remote_retrieve_response_code($request).' '.__('while checking for','cmp').' '.esc_attr(ucwords(str_replace('_', ' ', $theme_slug))).' '.__('Theme update. Please try again later or contact us at info@niteo.cz if this error message keeps appearing.','cmp').'</p></div>';
				        }

				    } else {
				    	echo '<div class="notice notice-error is-dismissible"><p>'.__('There has been error: Internal server error:','cmp').' '.$request->get_error_message().' '.__('while checking for Theme update. Please try again later or contact us at info@niteo.cz if this error message keeps appearing.','cmp').'</p></div>';

				   	}
				}

			} else {
				echo $updatecheck_transient;
			}
		}

		return;

	}

	function cmp_theme_upload($zip) {
		// allow zip file to upload
		add_filter('upload_mimes', array($this, 'niteo_allow_zip_mime'));

	    // load PHP WP FILE 
		if ( ! function_exists( 'wp_handle_upload' ) ) {
		    require realpath('../../../wp-admin/includes/file.php');
		}

		$uploadedfile	= $zip;
		$filename		= $uploadedfile['name'];
		/* You can use wp_check_filetype() function to check the
		 file type and go on wit the upload or stop it.*/
		$filetype = wp_check_filetype( $filename );

		if ( $filetype['ext'] == 'zip' ) {

			// Upload file
			$movefile = wp_handle_upload( $uploadedfile, array('test_form' => FALSE) );

			if ( $movefile && !isset( $movefile['error'] ) ) {

				WP_Filesystem();
		        $source_path		= $movefile['file'];
		        $theme_name			= str_replace('.zip', '', $filename);
				$destination_path	= plugin_dir_path( __DIR__ ) . 'cmp-premium-themes/';

				// create new theme DIR
				if ( wp_mkdir_p( $destination_path ) ) {
					// Unzip FILE into that DIR
					$unzipfile = unzip_file( $source_path, $destination_path);
					   
					   if ( $unzipfile ) {
					   		// delete FILE
					   		wp_delete_file( $source_path );
					   		$this->premium_installed = array_map('basename', glob( $destination_path . '*', GLOB_ONLYDIR));
					   		$this->theme_array = array_merge( $this->theme_array, $this->premium_installed );
							echo '<div class="notice notice-success is-dismissible"><p class="message">'.ucwords(str_replace('_', ' ', $theme_name)).' '.__(' theme was successfully installed!', 'cmp').'</p></div>';
							return;

					   } else {
					   		echo '<div class="notice notice-error is-dismissible"><p>'.__('There was an error unzipping the file!', 'cmp').'</p></div>';   
					   		return;
					   }

				} else {
					echo '<div class="notice notice-error is-dismissible"><p>'.__('Error creating Theme subdirectory!', 'cmp').'</p></div>';   
					return;
				}

			} else {
			    /**
			     * Error generated by _wp_handle_upload()
			     * @see _wp_handle_upload() in wp-admin/includes/file.php
			     */
			    echo '<div class="notice notice-error is-dismissible"><p>'.$movefile['error'].'</p></div>'; 
			    return;
			}
		} else {
			echo '<div class="notice notice-error is-dismissible"><p>'.__('Unable to upload new Theme file .', 'cmp'). strtoupper($filetype['ext']) .__(' file extension is not supported. Please upload ZIP file containing CMP Theme.', 'cmp').'</p></div>';  
			return;
		}

		add_filter('upload_mimes', array($this, 'niteo_remove_zip_mime'));
		return;
	}

	function cmp_theme_update_install( $file ) {
		$ajax = false;
		// check for ajax 
		if ( isset( $_POST['file'] ) ) {
			// verify nonce
			check_ajax_referer( 'cmp-coming-soon-ajax-secret', 'security' );
			// verify user rights
			if( !current_user_can('publish_pages') ) {
				die('Sorry, but this request is invalid');
			}

			// sanitize array
			$_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

			if ( !empty( $_POST['file'] ) ) {
				$file = $_POST['file'];
				$ajax   = true;
			}
	    }

	    // load PHP WP FILE 
		if ( ! empty( $file ) ) {
			// Download file to temp location.
			$file ['tmp_name'] = download_url( $file['url'] );

			// If error storing temporarily, return the error.
			if ( !is_wp_error( $file['tmp_name'] ) ) {
				WP_Filesystem();

		        $source_path		= $file['tmp_name'];
		        $theme_name			= $file['name'];

		        if ( $file['type'] == 'premium' ) {
		        	$destination_path	= plugin_dir_path( __DIR__ ) . 'cmp-premium-themes/';
		        }

				if ( $file['type'] == 'standard' ) {
		        	$destination_path	= plugin_dir_path( __FILE__ ) . 'themes/';
		        }	

				// create new theme DIR
				if ( wp_mkdir_p( $destination_path ) ) {
					// Unzip FILE into that DIR
					$unzipfile = unzip_file( $source_path, $destination_path);
					   
					   if ( $unzipfile ) {
					   		
					   		// delete FILE
					   		wp_delete_file( $source_path );

					   		// reload premium installed themes
					   		$this->premium_installed = array_map('basename', glob( $destination_path . '*', GLOB_ONLYDIR));
					   		// add it to all installed themes array
					   		$this->theme_array = array_merge( $this->theme_array, $this->premium_installed );
					   		// reply response
					   		echo $ajax ? 'success' :  '<div class="notice notice-success is-dismissible"><p>'.ucwords(str_replace('_', ' ', $theme_name)).' '.__('theme was successfully updated to new version!', 'cmp').'</p></div>';
			        		// set transient no update available with 24 hours expire
			        		set_transient( $theme_name.'_updatecheck', '', 60*60*24 );
							// die
							if ($ajax === true) {
								wp_die();
							} else {
								return;
							}
					   
					   } else {
					   		echo '<div class="notice notice-error is-dismissible"><p>'.__('There was an error unzipping the file!', 'cmp').'</p></div>';   
							if ($ajax === true) {
								wp_die();
							} else {
								return;
							}
					   }

				} else {
					echo '<div class="notice notice-error is-dismissible"><p>'.__('Error creating Theme subdirectory!', 'cmp').'</p></div>';   
					if ($ajax === true) {
						wp_die();
					} else {
						return;
					}
				}

			} else {
				echo '<div class="notice notice-error is-dismissible"><p>'.__('Error during updating Theme files:', 'cmp').' '.$file['tmp_name']->get_error_message().'</p></div>'; 
				if ($ajax === true) {
					wp_die();
				} else {
					return;
				}
			}
		} else {

			echo '<div class="notice notice-error is-dismissible"><p>'.__('General Error during updating Theme files.', 'cmp').'</p></div>';  
			if ($ajax === true) {
				wp_die();
			} else {
				return;
			}
		}

	}

	// returns list of with countdown
	function cmp_plugin_countdown_themes() {
		$counter_themes = array('frame');
		return $counter_themes;
	}

	function cmp_textDomain() {
	  load_plugin_textdomain( 'cmp', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
	}

	// unsplash api

	function niteo_unsplash( $params ) {
		$ajax = false;

		// check for ajax 
		if ( isset( $_POST['params'] ) ) {
			// verify nonce
			check_ajax_referer( 'cmp-coming-soon-ajax-secret', 'security' );
			// verify user rights
			if( !current_user_can('publish_pages') ) {
				die('Sorry, but this request is invalid');
			}

			// sanitize array
			$_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

			if ( !empty( $_POST['params'] ) ) {
				$params = $_POST['params'];
				$ajax   = true;
			}
	    }

	    array_key_exists ('feed', $params) 			? $feed 		= $params['feed'] 		: $feed = '';
	    array_key_exists ('url', $params)			? $url 			= $params['url'] 		: $url = '';
	    array_key_exists ('cat', $params)			? $cat 			= $params['cat'] 		: $cat = '';
	    array_key_exists ('custom_str', $params)	? $custom_str 	= $params['custom_str'] : $custom_str = '';

	    $sig = 'sig='.time();

		switch ( $feed ) {
			case '0':
				// check if $query contains unsplash.com url
				if ( strpos( $url, 'unsplash.com' ) !== false ) {
					$parts = parse_url( $url, PHP_URL_PATH );

					// check for photo parameter in URL
					parse_str($parts['query'], $query);
				    $id = $query['photo'];
				    // if no ID found, get last part of URL containing ID
				    if ( is_null( $id ) ) {

						$pathFragments = explode('/', $parts);
						$id = end($pathFragments);
				    }
				// $query is ID
				} else {
				
					$id = $url;
				}

				$unsplash_img = 'https://source.unsplash.com/'.$id.'/WIDTHxHEIGHT/?';
				break;

			case '1':
				if ($custom_str != '') {
					$custom_str = $custom_str . '&';
				}
				$unsplash_img = 'https://source.unsplash.com/category/'.$cat.'/WIDTHxHEIGHT/?'.$custom_str.$sig;
				break;

			case '2':
				if ( is_numeric( $url ) ) {
					$collection = $url;
				} else {
					$collection = filter_var($url, FILTER_SANITIZE_NUMBER_INT);
					$collection = str_replace('-', '', $collection );
				}

				$unsplash_img = 'https://source.unsplash.com/collection/'.$collection.'/WIDTHxHEIGHT/?'.$sig;
				break;

			case '3':
				if ( $cat == '0' || $cat == '') {
					$featured = 'random';
				} else {
					$featured = 'featured';
				}

				$url = str_replace(' ', ',', $url);

				$unsplash_img = 'https://source.unsplash.com/'.$featured.'/WIDTHxHEIGHT/?'.$url.'&'.$sig;
				break;

			default:
				$unsplash_img = 'https://source.unsplash.com/featured/WIDTHxHEIGHT/?'.$sig;
				break;
		}

		if ( $ajax === true ) {
			echo $unsplash_img;
			wp_die();

		} else {
			return $unsplash_img;
		}
	}
	
	// check value in multidimensional array
	function niteo_in_array_r($needle, $haystack, $strict = false) {
	    foreach ( $haystack as $item ) {
	        if ( ( $strict ? $item === $needle : $item == $needle ) || ( is_array( $item ) && $this->niteo_in_array_r( $needle, $item, $strict ) ) ) {
	            return true;
	        }
	    }

	    return false;
	}

	// save subscribe function
	function niteo_subscribe( $email ) {
		$response = '';

	    // validate email address
		if ( is_email( $email ) ) {
			$time = time();
			$subscribe_list = get_option('niteoCS_subscribers_list');

			// if no subscribe list created, create first item
			if ( !$subscribe_list ) {
				$subscribe_list = array();
				$new_email = array('timestamp' => $time, 'email' => $email);
				array_push( $subscribe_list, $new_email );
				update_option( 'niteoCS_subscribers_list', $subscribe_list );
				$response = __('Thank you, your sign-up request was successful!', 'cmp');

			} else {
				// check if email don`t already exists
				if ( !$this->niteo_in_array_r( $email, $subscribe_list ) ) {
					$new_email = array('timestamp' => $time, 'email' => $email);
					array_push( $subscribe_list, $new_email );
					update_option('niteoCS_subscribers_list', $subscribe_list);
					$response = __('Thank you, your sign-up request was successful!', 'cmp');
				// if it exists return failed response
				} else {
					$response = __('This email address has already been on our subscriber list.', 'cmp');
				}
			}

		} else {
			$response = __('Please insert valid email.', 'cmp');
		}

		return $response;
	
	}

	function niteo_export_csv() {
		// load subscribers array
		$subscribers = get_option('niteoCS_subscribers_list');
		$csv = '';

		foreach ($subscribers as $subscriber) { 
			$csv .= $subscriber['email'].';';
		}

		// set last download
		update_option('niteoCS_csv_export_time', time() );

		// echo comma separated string;
		echo $csv;
		wp_die();
	}

	function niteo_allow_zip_mime( $existing_mimes = array() ) {
		// add your own extension here - as many as you like
		$existing_mimes['zip'] = 'application/zip'; 
		 
		// return amended array
		return $existing_mimes;
	}

	function niteo_remove_zip_mime( $existing_mimes = array() ) {
		// remove zip mime
		unset ($existing_mimes['zip']); 
	 
		// return amended array
		return $existing_mimes;
	}

	// convert hex to rgba

	function hex2rgba ( $hex, $opacity ) {
		list( $red, $green, $blue ) = sscanf( $hex, '#%02x%02x%02x' );

		$rgba = 'rgba(' . $red . ',' . $green . ',' . $blue . ',' . $opacity.')'; 

		return $rgba;
	}

	// convert hex to hsl css
	function hex2hsl( $hex, $opacity ) {

      if ( $hex[0] != '#' ) {
        $rgba = explode( ',', $hex);
        $rgba[3] = str_replace(')', '', $rgba[3]);
        $rgba[3] = $rgba[3] - ( $opacity / 100 );
        $rgba = $rgba[0] . ',' . $rgba[1] . ',' . $rgba[2] . ',' . $rgba[3] . ')';
        return $rgba;
      }

      list( $red, $green, $blue ) = sscanf( $hex, '#%02x%02x%02x' );

      $r = $red / 255.0;
      $g = $green / 255.0;
      $b = $blue / 255.0;
      $H = 0;
      $S = 0;
      $V = 0;

      $min = min( $r, $g, $b );
      $max = max( $r, $g, $b );
      $delta = ( $max - $min );

      $L = ( $max + $min ) / 2.0;

      if( $delta == 0 ) {
          $H = 0;
          $S = 0;
      } else {
          $S = $L > 0.5 ? $delta / ( 2 - $max - $min ) : $delta / ( $max + $min );

          $dR = ( ( ( $max - $r ) / 6) + ( $delta / 2  ) ) / $delta;
          $dG = ( ( ( $max - $g ) / 6) + ( $delta / 2  ) ) / $delta;
          $dB = ( ( ( $max - $b ) / 6) + ( $delta / 2  ) ) / $delta;

          if ( $r == $max )
              $H = $dB - $dG;
          else if( $g == $max )
              $H = ( 1/3 ) + $dR - $dB;
          else
              $H = ( 2/3 ) + $dG - $dR;

          if ( $H < 0 )
              $H += 1;
          if ( $H > 1 )
              $H -= 1;
      }
      $HSL = array( 'hue' => round( ($H*360), 0 ), 'saturation'=> round( ($S*100), 0 ), 'luminosity' => round( ( $L*100 ), 0) );
      $HSL = 'hsl( '. $HSL['hue'] .', '.( $HSL['saturation']) .'%, '. ( $HSL['luminosity'] - $opacity ) . '%)';
      return $HSL;
      
	}

	function isMobile() {
	  return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
	}

	function sanitize_checkbox( $input ) {
		return ( ( isset( $input ) && true == $input ) ? true : false );
	}

	function niteo_sanitize_html( $html ) {
		global $allowedposttags;
		return wp_kses( $html, $allowedposttags );
	}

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

    function cmp_admin_notice () {

		if ( isset($_GET['page']) && $_GET['page'] == 'cmp-settings' ) {
			if (isset($_GET['status']) && $_GET['status'] == 'settings-saved') {
				$status 	= 'success';
				$message 	= __('Settings Saved', 'cmp'); 

				echo '<div class="notice notice-'.$status.' is-dismissible"><p>'.$message.'.</p></div>';
			}

			
		}

		return;
    }

}


$cmpPlugin = new niteo_cmp();


add_action( 'admin_notices', array($cmpPlugin, 'cmp_admin_notice'));

add_action('template_redirect', array($cmpPlugin, 'cmp_displayPage'));

add_action('wp_login', array($cmpPlugin, 'cmp_admin_override'));

add_action( 'wp_ajax_niteo_unsplash', array($cmpPlugin, 'niteo_unsplash') );
add_action( 'wp_ajax_niteo_export_csv', array($cmpPlugin, 'niteo_export_csv') );
add_action( 'wp_ajax_cmp_theme_update_install', array($cmpPlugin, 'cmp_theme_update_install') );

add_action('plugins_loaded', array($cmpPlugin, 'cmp_textDomain') );

add_action('admin_menu', array($cmpPlugin, 'cmp_adminMenu'), 10);
add_action('admin_init', array($cmpPlugin, 'cmp_adminInit'));
add_action('admin_init', array($cmpPlugin, 'cmp_admin_override'));
add_action( 'admin_enqueue_scripts', array($cmpPlugin,'cmp_add_admin_style') ); 

register_activation_hook(__FILE__, array($cmpPlugin, 'cmp_activate'));
register_deactivation_hook(__FILE__, array($cmpPlugin, 'cmp_deactivate'));
register_uninstall_hook(__FILE__, 'cmp_plugin_delete');






