jQuery(document).ready(function($){
	
	navtab = function(tab) {
		jQuery('.nav-tab-wrapper .nav-tab').removeClass('nav-tab-active');
		jQuery('.nav-tab-wrapper .' + tab).addClass('nav-tab-active');

		// if slider exists and background is custom media or unsplash display slider
		if (jQuery('.table-wrapper.content.slider' ).length && (jQuery('#csoptions input[name="niteoCS_banner"]:checked' ).val() == 0 || jQuery('#csoptions input[name="niteoCS_banner"]:checked' ).val() == 1)) {
			jQuery('.table-wrapper.' + tab).css('display', 'block');
			jQuery('.comingsoon.' + tab).css('display', 'block');

		} else  {
			jQuery('.table-wrapper.' + tab + ':not(.slider)').css('display', 'block');
			jQuery('.comingsoon.' + tab + ':not(.slider)').css('display', 'block');			
		}

		jQuery('.table-wrapper:not(.' + tab + ')').css('display', 'none');
		jQuery('.comingsoon:not(.' + tab + ')').css('display', 'none');

		if ( tab == 'install' ) {
			jQuery('.submit').css('display', 'none');
		} else {
			jQuery('.submit').css('display', 'block');
		}
	}

	var tab = document.location.hash.substring(1);
	if (tab != '') {
		navtab(tab);
	}

	window.onhashchange = function(){
	    tab = document.location.hash.substring(1);    
	    navtab(tab);
	}

	$('.nav-tab:not(.theme-preview)').click(function(e) {
		e.preventDefault();
		tab = $(this).data('tab');
		document.location.hash = tab;
	});

	// display selected unsplash feed
	var unsplasfeed = jQuery('#unsplash_banner select[name="unsplash_feed"] option:selected').val();
	jQuery('#unsplash-feed-' + unsplasfeed).css('display', 'block');

	jQuery('#unsplash_banner select[name="unsplash_feed"]').on('change', function() {
		unsplasfeed = jQuery('#unsplash_banner select[name="unsplash_feed"] option:selected').val();
		jQuery('.unsplash-feed').css('display', 'none');
	 	jQuery('#unsplash-feed-' + unsplasfeed).css('display', 'block');
	})


	// script for logo upload
	var logoContainer = jQuery('.logo-wrapper');

	if ( jQuery('#niteoCS-logo-id').val() != '' ) {
		// Add Gallery Button To Change Gallery
		jQuery('#add-logo').val( 'Change Logo' );
		// Display Delete Gallery
		jQuery('#delete-logo').css( 'display', 'block' );
	} 

	jQuery('#add-logo').click(function(e) {
	    e.preventDefault();
	 // If the media frame already exists, reopen it.
	    if ( media_uploader ) {
	      media_uploader.open();
	      return;
	    }
	   var media_uploader = wp.media({
	        title: 'Select Logo',
	        button: {
	            text: 'Insert Logo'
	        },
	        multiple: false,  // Set this to true to allow multiple files to be selected
	        type : 'image'
	    })
	    .on('select', function() {
			// Get media attachment details from the frame state
				var attachment = media_uploader.state().get('selection').first().toJSON();

	        jQuery('.logo-wrapper').empty();

			// Send the attachment URL to our custom image input field.
			logoContainer.append( '<img src="' + attachment.url + '" alt="" style="max-width:588px"/>' );
			// Add Gallery Button To Change Gallery
			jQuery('#add-logo').val( 'Change Logo' );
			// Display Delete Gallery
			jQuery('#delete-logo').css( 'display', 'block' );

			jQuery('#niteoCS-logo-id').val( attachment.id );

	    })
	    .open();
	});

	jQuery('#delete-logo').click(function(e) {
		jQuery('.logo-wrapper').empty();
		jQuery('#add-logo').val( 'Select Logo' );
		jQuery(this).css('display', 'none');
		jQuery('#niteoCS-logo-id').val('');

	});


	// script for banner upload

	if ( jQuery('#niteoCS-banner-id').val() != '' ) {
		// Display Delete Gallery
		jQuery('#delete-banner').css( 'display', 'block' );
	} 

	jQuery('#add-banner').click(function(e) {
		var bannerContainer = jQuery('.banner-wrapper:not(.default)');
	    e.preventDefault();
	 // If the media frame already exists, reopen it.
	    if ( media_uploader ) {
	      media_uploader.open();
	      return;
	    }
	   var media_uploader = wp.media({
	        title: 'Select Photos',
	        button: {
	            text: 'Insert Photos'
	        },
	        multiple: true,  // Set this to true to allow multiple files to be selected
	        type : 'image'
	    })
	    .on('select', function() {
			// Get media attachment details from the frame state
				var attachment = media_uploader.state().get('selection').toJSON();
				var imgID = '';
				var imgURL = '';

				if (attachment.length > 0) {
			        bannerContainer.empty();

			        jQuery(attachment).each(function(i) {
						// Send the attachment URL to our custom image input field.
						bannerContainer.append( '<img src="' + attachment[i]['sizes']['large'].url + '" alt="" style="max-width:588px;"/>' );
						// Display Delete Gallery
						jQuery('#delete-banner').css( 'display', 'block' );
						// add image ID and url to comma-separated variable
						var comma = i === 0 ? '' : ',';
						imgID += ( comma + attachment[i].id );
			        });
			        // add image ID and url to input val
					jQuery('#niteoCS-banner-id').val( imgID );
				}
	    })
	    .open();
	});

	jQuery('#delete-banner').click(function(e) {
		jQuery('.banner-wrapper:not(.default)').empty();
		jQuery(this).css('display', 'none');
		jQuery('#niteoCS-banner-id').val('');
	});


	// hiding banner on change
	jQuery('#csoptions input[name="niteoCS_banner"]').change(function() {

		switch(jQuery('#csoptions input[name="niteoCS_banner"]:checked' ).val() ) {
		    case '0':
		        jQuery('#custom_banner').css('display','block');
		        jQuery('.theme_background fieldset:not(#custom_banner)').css('display','none');
		        break;
		    case '1':
		        jQuery('#unsplash_banner').css('display','block');
		        jQuery('.theme_background fieldset:not(#unsplash_banner)').css('display','none');
		        break;
		    case '2':
		        jQuery('#default_banner').css('display','block');
		        jQuery('.theme_background fieldset:not(#default_banner)').css('display','none');
		        break;
		    case '3':
		        jQuery('#graphic_pattern').css('display','block');
		        jQuery('.theme_background fieldset:not(#graphic_pattern)').css('display','none');
		        break;
		    case '4':
		        jQuery('#solid_color').css('display','block');
		        jQuery('.theme_background fieldset:not(#solid_color)').css('display','none');
		        break;
		    default:
		        jQuery('#custom_banner').css('display','block');
		        jQuery('.theme_background fieldset:not(#custom_banner)').css('display','none');
		}
	});

	jQuery('#csoptions input[name="niteoCS_banner"]').trigger('change');

	// banner background colorpicker
	jQuery('#niteoCS_banner_color').wpColorPicker({
		change: function(event, ui){
			jQuery('.color-preview').css('background-color',  ui.color.toString());
	  } 
	});

	// banner pattern on change image preview
	jQuery('select[name="niteoCS_banner_pattern"]').on('change', function() {
		var pattern = jQuery('select[name="niteoCS_banner_pattern"] option:selected').val();

		if (pattern != 'custom') {
			var pattern_url = jQuery(this).data('url');
			jQuery('#add-pattern').css('display', 'none');
			jQuery('.pattern-preview').css('background-image', 'url(\''+pattern_url+pattern+'.png\')');

		} else {
			var pattern_url = jQuery('#niteoCS_banner_pattern_custom').val();
			jQuery('#add-pattern').css('display', 'block');
			jQuery('.pattern-preview').css('background-image', 'url(\''+pattern_url+'\')');

		}
	});

	// add custom pattern button
	jQuery('#add-pattern').click(function(e) {
	    e.preventDefault();
	 // If the media frame already exists, reopen it.
	    if ( media_uploader ) {
	      media_uploader.open();
	      return;
	    }
	   var media_uploader = wp.media({
	        title: 'Select Pattern',
	        button: {
	            text: 'Select Pattern'
	        },
	        multiple: false,  // Set this to true to allow multiple files to be selected
	        type : 'image'
	    })
	    .on('select', function() {
			// Get media attachment details from the frame state
			var attachment = media_uploader.state().get('selection').first().toJSON();

	        jQuery('.pattern-preview').css('background-image', '');

			// Send the attachment URL to our custom image input field.
			if (attachment['sizes']['large']=== undefined) {
				var pattern_url = attachment.url;
			} else {
				var pattern_url = attachment['sizes']['large'].url;
			}

			jQuery('.pattern-preview').css('background-image', 'url(\''+pattern_url+'\')');

			jQuery('#niteoCS_banner_pattern_custom').val( attachment.url );

	    })
	    .open();
	});

	// hiding subscribe from on load
	if ( jQuery('#niteoCS_subscribe').prop('checked') == true) {
	    jQuery('.subscribe').css('display','block')
	}

	// hiding subscribe from on change
    jQuery('#niteoCS_subscribe').change(function() {

        if( jQuery(this)[0].checked ) {
            jQuery('.subscribe').css('display','block')
        } else {
        	jQuery('.subscribe').css('display','none')
        }
    });

	// hiding banner on change
	jQuery('#csoptions input[name="niteoCS_subscribe_type"]').change(function() {
		if ( jQuery('#csoptions input[name="niteoCS_subscribe_type"]:checked' ).val() == 0 ) {
			jQuery('#subscribe-disabled').css('display','block');
			jQuery('#subscribe-3rdparty').css('display','none');
			jQuery('#subscribe-niteo').css('display','none');

		} else if ( jQuery('#csoptions input[name="niteoCS_subscribe_type"]:checked' ).val() == 1 ) {
			jQuery('#subscribe-disabled').css('display','none');
			jQuery('#subscribe-3rdparty').css('display','block');
			jQuery('#subscribe-niteo').css('display','none');
		} else {
			jQuery('#subscribe-disabled').css('display','none');
			jQuery('#subscribe-3rdparty').css('display','none');
			jQuery('#subscribe-niteo').css('display','block');
		}
	});
	jQuery('#csoptions input[name="niteoCS_subscribe_type"]').trigger('change');


	// export CSV 
	jQuery('#csv-generate').click(function(e){
		e.preventDefault();

		if ( jQuery('#csv-download').length ) {
			jQuery('#csv-download').remove();
		}

		jQuery.ajax({
			type:'POST',
			url: ajaxurl,  
			data: {action: 'niteo_export_csv'},
			success: function(data) {
				data = data.slice(0, -1);
				var newLink = $("<a />", {
					id : 'csv-download',
				    href : 'data:text/plain;charset=UTF-8,' + encodeURIComponent(data),
				    text : 'Download CSV',
				    download: "subscriber_list.csv"
				});

				jQuery('#subscribe-niteo').append(newLink);
				
			},
		});
	});

	function ucwords (str) {
	    return (str + '').replace(/^([a-z])|\s+([a-z])/g, function ($1) {
	        return $1.toUpperCase();
	    });
	}

	function strtolower (str) {
	    return (str+'').toLowerCase();
	}

	// Google FONTS
	var heading_family = '';
	var content_family = '';
	if ( jQuery('select[name="niteoCS_font_headings"] option:selected').val() == 'custom') {
		heading_family = ucwords(strtolower(jQuery('#niteoCS_font_headings_custom').val()));
	} else {
		heading_family = jQuery('select[name="niteoCS_font_headings"] option:selected').val();
	}

	if ( jQuery('select[name="niteoCS_font_content"] option:selected').val() == 'custom') {
		content_family = ucwords(strtolower(jQuery('#niteoCS_font_content_custom').val()));
	} else {
		content_family = jQuery('select[name="niteoCS_font_content"] option:selected').val();
	}

	WebFont.load({
      google: {
        families: [ ucwords(strtolower(heading_family)), ucwords(strtolower(content_family)) ]
      },
      active: function() {
      	$('#heading-example').css('font-family', heading_family );
      	$('#content-example').css('font-family', content_family );
      },
    });

	jQuery('select[name="niteoCS_font_headings"]').on('change', function() {
		niteoCS_font_headings = jQuery('select[name="niteoCS_font_headings"] option:selected').val();
		if ( niteoCS_font_headings == 'custom') {
			jQuery('#custom_headings_font').css('display', 'block');
			jQuery('#custom_headings_font').data('timeout', null).keyup(function(){
	            clearTimeout(jQuery(this).data('timeout'));
	            jQuery(this).data('timeout', setTimeout(function(){

					WebFont.load({
			          google: {
			            families: [ ucwords(strtolower(jQuery('#niteoCS_font_headings_custom').val())) ]
			          },
			          active: function() {
			          	$('#heading-example').css('font-family', jQuery('#niteoCS_font_headings_custom').val() );
			          },
			        });
	            }, 1000));
	        });

		} else {
			jQuery('#custom_headings_font').css('display', 'none');
			WebFont.load({
	          google: {
	            families: [niteoCS_font_headings]
	          },
	          active: function() {
	          	$('#heading-example').css('font-family', niteoCS_font_headings ? niteoCS_font_headings : '' );
	          },
	        });;
		}
	});

	jQuery('select[name="niteoCS_font_content"]').on('change', function() {
		niteoCS_font_content = jQuery('select[name="niteoCS_font_content"] option:selected').val();
		if ( niteoCS_font_content == 'custom') {
			jQuery('#custom_content_font').css('display', 'block');
			jQuery('#custom_content_font').data('timeout', null).keyup(function(){
	            clearTimeout(jQuery(this).data('timeout'));
	            jQuery(this).data('timeout', setTimeout(function(){

					WebFont.load({
			          google: {
			            families: [ ucwords(strtolower(jQuery('#niteoCS_font_content_custom').val())) ]
			          },
			          active: function() {
			          	$('#content-example').css('font-family', jQuery('#niteoCS_font_content_custom').val() );
			          },
			        });
	            }, 1000));
	        });

		} else {
			jQuery('#custom_content_font').css('display', 'none');
			WebFont.load({
	          google: {
	            families: [niteoCS_font_content]
	          },
	          active: function() {
	          	$('#content-example').css('font-family', niteoCS_font_content ? niteoCS_font_content : '' );
	          },
	        });
	        
		}
	});
	

	// ----------------------- sortable social list -----------------------
	// function to update social list
	var update_social = function(name, key, val){
		var socialmedia = $('#niteoCS_socialmedia').attr('value');
		socialmedia = $.parseJSON(socialmedia);

		$.each(socialmedia, function(i, ele){
		    if (ele['name'] == name) {
		    	ele[key] = val;
		    }
		});

		$('#niteoCS_socialmedia').attr('value', JSON.stringify(socialmedia));
	};

	// sortable UI
	var $sortableList = $('.social-inputs');

	var sortEventHandler = function(event, ui){
		
		var inputs = $sortableList.find('input[type="text"]');

		var order = ui.item.index();

		inputs.each(function(i, ele){
		    var name = $(ele).data('name');
		    update_social(name, 'order', i);
		});
	};

	$sortableList.sortable({
	    stop: sortEventHandler
	});

	$sortableList.on('sortchange', sortEventHandler);

	// social checkbox to enable/disable input
	(function($) {
	    $.fn.toggleDisabled = function() {
	        return this.each(function() {
	            var $this = $(this);
	            var active;
	            var name = $this.data('name');
	            if ($this.attr('disabled')) { 
	            	$this.prop('disabled', false);
	            	active = '1';
	            } else  {
	            	$this.prop('disabled', true);
	            	active = '0';
	            }
	            update_social(name, 'active', active);
	        });
	    };
	})(jQuery);

	jQuery('.social-inputs input[type="text"]').focusout(function(){
		var name = jQuery(this).data('name');
		var socialurl = jQuery(this).attr('value');
		update_social(name, 'url', socialurl);
	});

	jQuery('.social-inputs input[type="checkbox"]').click(function(e){
		var $this = $(this).siblings('input[type="text"]');
		$this.toggleDisabled();
	});

	// social icons active/inactive
	jQuery('.social-media i').click(function() {
		var name = jQuery(this).data('name');
		jQuery(this).toggleClass('active');
		jQuery('.social-inputs li.' + name).toggleClass('active');
		if (jQuery(this).hasClass('active')) {
			update_social(name, 'hidden', '0');
		} else {
			update_social(name, 'hidden', '1');
		}
		// hide/show input labels
		if (jQuery('.social-media i.active').length) {
			jQuery('.social-inputs .label').css('display', 'block');
		} else {
			jQuery('.social-inputs .label').css('display', 'none');
		}
	});
	// hide/show input labels
	if (jQuery('.social-media i.active').length) {
		jQuery('.social-inputs .label').css('display', 'block');
	}

	// ----------------------- Theme release notes -----------------------

	jQuery('.view-release').click(function(e) {
		e.preventDefault();
		$this = jQuery(this);
		var release_url = $this.attr('href');
		jQuery.get(release_url, function( release ) {
			$this.closest('.notice').find('.release-note .notes').remove();
		    $this.closest('.notice').find('.release-note').append('<div class="notes">'+release+'</div>');
		}).fail(function() {
			$this.closest('.notice').find('.release-note p').remove();
		    $this.closest('.notice').find('.release-note').append('<p>There was an error loading release notes. Please try again later.</p>');
		});
	});


});

