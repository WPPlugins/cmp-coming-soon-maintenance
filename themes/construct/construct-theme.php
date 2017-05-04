<?php 
    if ( $_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['form_honeypot'] === '' && isset( $_POST['EMAIL'] ) && is_email( $_POST['EMAIL'] ) ) {
        $subscribe_response = $this->niteo_subscribe( $_POST['EMAIL'] );
   }
?>

<!DOCTYPE html>

<html <?php language_attributes(); ?>>
    <head>
    	<meta charset="<?php bloginfo( 'charset' ); ?>">
    	<meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- SEO -->
        <meta name="description" content="<?php echo esc_html( stripslashes(get_option('niteoCS_descr', 'Just another Coming Soon Page')) ); ?>">
        <title><?php echo esc_html( stripslashes(get_option('niteoCS_title', get_bloginfo('name').' Coming soon!')) ); ?></title>

       <?php
        // get saved style options 
        $ver = '1.5';
        $active_color   = get_option('niteoCS_active_color[construct]', '#f37004');
        $font_color     = get_option('niteoCS_font_color[construct]', '#686868');
        $background_color = get_option('niteoCS_background_color[construct]', '#ffffff');
        $heading_font   = get_option('niteoCS_font_headings', 'Fjalla One');
        $content_font   = get_option('niteoCS_font_content', 'Average Sans');
        // get saved content options 
        $logo_id        = get_option('niteoCS_logo_id');
        $niteoCS_banner = get_option('niteoCS_banner', '2');
        $unplash_feed   = get_option('niteoCS_unsplash_feed', '0');
        $body_title     = get_option('niteoCS_body_title', 'SOMETHING IS HAPPENING!');
        $subscribe      = get_option('niteoCS_subscribe_type', '0');
        $niteoCS_subscribe_label= get_option('niteoCS_subscribe_label');
        $copyright      = get_option('niteoCS_copyright', 'Copyright 2017 NiteoThemes. All rights reserved.');
        $social_title   = get_option('niteoCS_soc_title', 'GET SOCIAL WITH US');

        // override options if theme preview isset
        if ( isset( $theme_preview ) && $theme_preview == 'construct') {
            $heading_font  = 'Fjalla One';
            $content_font  ='Average Sans';
            $logo_id        = '4';
            $niteoCS_banner = '2';
            $body_title = 'SOMETHING IS HAPPENING!';

        }

        if ( $heading_font == 'custom' ) {
            $heading_font = get_option('niteoCS_font_headings_custom');
        }

        if ( $content_font == 'custom' ) {
            $content_font = get_option('niteoCS_font_content_custom');
        }

        // migrade social media to new option after update 1.4.0
        if ( !get_option('niteoCS_socialmedia') ) {
            $social_media           = array('facebook', 'google-plus', 'twitter', 'instagram', 'skype', '500px', 'deviantart', 'behance', 'dribbble', 'pinterest', 'linkedin', 'tumblr', 'youtube', 'vimeo', 'flickr', 'vk','envelope-o');
            $i = 0;
            $new_socials  = array();
            foreach ( $social_media as $social ) {
                
                $social_field = get_option('niteoCS_'.$social);

                $new_socials[$i]['name']    = $social;
                $new_socials[$i]['url']     = $social_field;
                $new_socials[$i]['active']  = '1';
                $new_socials[$i]['hidden']  = $social_field ? '0' : '1';
                $new_socials[$i]['order']   = $i;
                $i++;

            }
            $socialmedia = $new_socials;
        } else {
            $socialmedia = stripslashes(get_option('niteoCS_socialmedia'));
            $socialmedia = json_decode($socialmedia, true);
        }
    
        foreach ($socialmedia as $social) {

            if ( $social['hidden'] == '0' && $social['active'] == '1') {
                $enable_social = true;
                break;
            } else {
                $enable_social = false; 
            } 
        }


        if ( get_option( 'blog_public' ) == 0 ) {
            echo "<meta name='robots' content='noindex,nofollow' />";
        } ?>
        
        <?php
        if (  $enable_social === true ) { ?>
            <link rel="stylesheet" href="//maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
            <?php
        } ?>
        <link rel="stylesheet" href="<?php echo plugin_dir_url( dirname( __FILE__ ) ) . 'construct/style.css?ver='.$ver;?>" type="text/css" media="all"></link>

        <link href="https://fonts.googleapis.com/css?family=<?php echo esc_attr(str_replace(' ', '+', $heading_font));?>|<?php echo esc_attr(str_replace(' ', '+', $content_font));?>:400,400i,700" rel="stylesheet">
        <?php wp_site_icon();?>
        <style>
            body,input {font-family:'<?php echo esc_attr($content_font);?>', 'sans-serif';color:<?php echo esc_attr( $font_color ); ?>;}
            body{background-color:<?php echo esc_attr( $background_color ); ?>}
            a{color:<?php echo esc_attr( $font_color ); ?>;}
            h1,h2,h3,h4,h5,h6 {font-family:'<?php echo esc_attr($heading_font);?>', 'sans-serif';}
            h1,h2,h3,h4,h5,h6,a:hover{color:<?php echo esc_attr( $active_color ); ?>;}
            input[type="email"]:focus {border:1px solid <?php echo esc_attr( $active_color ); ?>;}
            input[type="submit"]{background-color: <?php echo esc_attr( $active_color ); ?>;}
            .social-list a:hover{background:<?php echo esc_attr( $active_color ); ?>;}
        </style>

        <?php 
        // custom CSS
        if ( get_option('niteoCS_custom_css', '') !== '' ) { ?>
            <!-- custom CSS -->
            <style>
            <?php 

            echo stripslashes(wp_filter_nohtml_kses(get_option('niteoCS_custom_css'))); ?> 
            </style> 
            <?php
        } 

        // GOOGLE ANALYTICS
        if ( get_option('niteoCS_analytics', '') !== '' ) { ?>
            <!-- Google analytics code -->
            <script>
              (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
              (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
              m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
              })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

              ga('create', '<?php echo esc_attr(get_option('niteoCS_analytics'));?>', 'auto');
              ga('send', 'pageview');

            </script>
            <?php 
        } ?>

    </head>

    <?php 

    // check for mobile/desktop and determine image size
    if (preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"])) {
        $size = 'large';
    } else {
        $size = 'full';
    }
    // get logo
    if ( $logo_id != '' ) {
        $logo_url = wp_get_attachment_image_src( $logo_id, $size);
    }

    switch ($niteoCS_banner) {
        // custom media
        case '0':
            $banner_id = get_option('niteoCS_banner_id');
            $background_class = 'image';
            if ( $banner_id != '' ) {
                $banner_ids = explode(',', $banner_id);
                $banner_url = wp_get_attachment_image_src( $banner_ids[mt_rand(0, count( $banner_ids ) - 1)], $size);
                if ( isset($banner_url[0]) ) {
                    $banner_url = $banner_url[0];
                }

            } else {
                // set construct img
                $banner_url = plugin_dir_url( dirname( __FILE__ ) ) . 'construct/img/construct_banner_'.$size.'.jpg';
            }
            break;

        case '1':
            // unsplash
            $background_class = 'image';
            switch ( $unplash_feed ) {
                // SINGLE IMAGE
                case '0':
                    $params = array('feed' => '0', 'url' => get_option('niteoCS_unsplash_0', '') );
                    $banner_url = $this->niteo_unsplash(  $params );
                    break;
                // category random
                case '1':
                    $params = array('feed' => '1', 'cat' => get_option('niteoCS_unsplash_category'), 'custom_str' => get_option('niteoCS_cat_keyword', '') );
                    $banner_url = $this->niteo_unsplash(  $params );
                    break;
                // collection
                case '2':
                    $params = array('feed' => '2', 'url' => get_option('niteoCS_unsplash_2', '') );
                    $banner_url = $this->niteo_unsplash(  $params );
                    break;
                // random photo
                case '3':
                    $params = array('feed' => '3', 'url' => get_option('niteoCS_unsplash_3', ''), 'cat' => get_option('niteoCS_unsplash_feat', '0') );
                    $banner_url = $this->niteo_unsplash(  $params );
                    break;

                default:
                    break;
            }

            break;

        case '2':
            // default image
            $background_class = 'image';
            $banner_url = plugin_dir_url( dirname( __FILE__ ) ) . 'construct/img/construct_banner_'.$size.'.jpg';
            break;

        case '3':
            // Pattern
            $background_class = 'pattern';
            $niteoCS_banner_pattern = get_option('niteoCS_banner_pattern', 'sakura');

            if ($niteoCS_banner_pattern != 'custom') {
                $banner_url = str_replace('themes', '', plugin_dir_url( dirname( __FILE__ ) )) . 'img/patterns/'.esc_attr($niteoCS_banner_pattern).'.png';
            } else {
                $banner_url = get_option('niteoCS_banner_pattern_custom');
            }
            
            break;
        case '4':
            // Pattern
            $background_class = 'color';
            $banner_url = '';
            $niteoCS_banner_color = get_option('niteoCS_banner_color', '#bdc3c7');
            echo '<style>.banner.color{background-color:'.esc_attr($niteoCS_banner_color).';}</style>';
            break;

        default:
            break;
    }
    ?>

    <body>
        <section class="section section-logo">
            <?php if ( isset($logo_url[0]) ) { ?>
            <img src="<?php echo esc_url( $logo_url[0] ); ?>" alt="logo">
            <?php } ?>   
        </section>

        <section class="section section-banner" id="banner-wrapper">
            <?php 
            // if banner is unsplash
            if ( $niteoCS_banner == 1 ) { ?>
                <script>
                    var screenWidth = Math.round(screen.width*window.devicePixelRatio);
                    var screenHeight = screenWidth / 1.77777;
                    screenHeight = screenHeight.toFixed(0);

                    var banner      = '<div class="banner" style="background-image:url(\'<?php echo esc_url( $banner_url ); ?>\')"></div>'; 
                    banner = banner.replace('WIDTHxHEIGHT', screenWidth + 'x' + screenHeight);
                    document.getElementById('banner-wrapper').innerHTML = banner;
                </script>
                <?php

            } else { ?>
                <div class="banner <?php echo esc_attr($background_class);?>" style="background-image:url('<?php echo esc_url( $banner_url ); ?>')"></div>
                <?php 
            }
            ?>
        </section>


        <section class="section section-body">
            <?php if ( $body_title != '' ) { ?>
            <h2><?php echo esc_html( $body_title );?></h2>
            <?php    } ?>

            <?php echo apply_filters('the_content', stripslashes(get_option('niteoCS_body')));?>        
            
            <?php
            // if subscribers is 3rd party plugin, render form by shortcode
            if ( $subscribe == '1' ) {
                $replace  = array('<p>', '</p>' );
                echo str_replace($replace, '', do_shortcode( stripslashes( get_option('niteoCS_subscribe_code') ))) ; 

            // if subsctbiers is niteo, render our html form
            } else if ( $subscribe == '2' ) { ?>
                <form id="subscribe-form" method="post">
                    <?php wp_nonce_field('save_options','save_options_field'); ?>
                    <?php 
                    if ( $niteoCS_subscribe_label != '' ) { ?>
                    <label for="EMAIL"><?php echo esc_html($niteoCS_subscribe_label);?></label>
                    <?php 
                    } ?>
                    <input type="email" name="EMAIL" placeholder="Your email address" required> 
                    
                    <input type="submit" value="Sign up">

                    <div style="display: none;">
                        <input type="text" name="form_honeypot" value="" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="subsribe-response"><?php echo isset( $subscribe_response ) ? $subscribe_response : '';?></div>
                </form>
                <?php 
            }
            ?>

         </section>

        <?php 
        if ( $enable_social === true ) { 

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
            uasort($socialmedia  , 'sort_social'); ?>

            <section class="section section-social">
                <?php if ( $social_title != '') { ?>
                <h2><?php echo esc_html( $social_title );?></h2>
                <?php } ?>
        
                <ul class="social-list">
                <?php
                foreach ( $socialmedia as $social ) {
                    if ($social['active'] == '1' && $social['hidden'] == '0') {
                        if ( $social['name'] == 'envelope-o' ) {
                            echo '<li><a href="mailto:'.antispambot(esc_html($social['url'])).'" target="_blank"><i class="fa fa-'.$social['name'].'" aria-hidden="true"></i></a></li>';

                        } else {
                            echo '<li><a href="'.esc_url($social['url']).'" target="top"><i class="fa fa-'.$social['name'].'" aria-hidden="true"></i></a></li>';
                        }
                    }

                } //end foreach ?>
                </ul>
            </section>
        <?php
        }

        if ( $copyright != '' ) { ?>
        <footer class="section section-footer">
            <p><?php echo esc_html( $copyright );?></p>
        </footer>
        <?php 
        } ?>

        <script type='text/javascript' src='<?php echo plugin_dir_url( dirname( __FILE__ ) ) . 'construct/paraxify.min.js';?>'></script>
    </body>

</html>
