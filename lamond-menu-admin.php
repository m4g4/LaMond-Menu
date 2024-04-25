<?php
 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'LaMondMenuAdmin' ) ) {

	class LaMondMenuAdmin {
	
		public function __construct() {
			add_action('admin_menu', array($this, 'plugin_admin_page'));
            add_action('admin_footer', array($this, 'logo_scripts'));
            add_action('admin_footer', array($this, 'enqueue_admin_styles'));
		}

        public function enqueue_admin_styles() {
            wp_enqueue_style('lamond-menu-admin', plugins_url( 'assets/css/lamond-menu-admin.css', __FILE__ ), array(), '1.0.0');
        }
	
		public function plugin_admin_page() {
            add_menu_page(
                'LaMond Plugin Settings',
                'Lamond Menu',
                'manage_options',
                'lamond-menu-plugin',
                array($this, 'lamond_menu_plugin_settings_page')
            );
        }

        public function lamond_menu_plugin_settings_page() {

            // Save attachment ID
            if ( isset( $_POST['submit_image_selector'] ) && isset( $_POST['logo_transparent_attachment_id'] ) ) :
                update_option( 'media_selector_attachment_id', absint( $_POST['logo_transparent_attachment_id'] ) );
            endif;
            if ( isset( $_POST['submit_image_selector'] ) && isset( $_POST['logo_sticky_attachment_id'] ) ) :
                update_option( 'media_selector_attachment_id', absint( $_POST['logo_sticky_attachment_id'] ) );
            endif;

            wp_enqueue_media();

            ?>
            <div class="lamond-menu-homescreen">
                <div class="lamond-menu-homescreen-column">
                    <h1>LaMond menu settings</h1>
                    <div class='logo-preview-wrapper'>
		                <img id='logo-transparent-preview' src='' width='100' height='100' style='max-height: 100px; width: 100px;'>
	                </div>
	                <input id="upload_logo_transparent_button" type="button" class="button" value="<?php _e( 'Upload logo transparent' ); ?>" />
	                <input type='hidden' name='logo_transparent_attachment_id' id='logo_transparent_attachment_id' value=''>

                    <div class='logo-preview-wrapper'>
		                <img id='logo-sticky-preview' src='' width='100' height='100' style='max-height: 100px; width: 100px;'>
	                </div>
	                <input id="upload_logo_sticky_button" type="button" class="button" value="<?php _e( 'Upload logo sticky' ); ?>" />
	                <input type='hidden' name='logo_sticky_attachment_id' id='logo_sticky_attachment_id' value=''>
                </div>
            </div>
            <?php
        }

        public function logo_scripts() {

            $my_saved_attachment_post_id = get_option( 'media_selector_attachment_id', 0 );
        
            ?><script type='text/javascript'>
        
                jQuery( document ).ready( function( $ ) {
        
                    // Uploading files
                    var file_frame;
                    var wp_media_post_id = wp.media.model.settings.post.id; // Store the old id
                    var set_to_post_id = <?php echo $my_saved_attachment_post_id; ?>; // Set this

                    var onClickFunction = function( event, image_preview, image_attachment ){
        
                        event.preventDefault();

                        // If the media frame already exists, reopen it.
                        if ( file_frame ) {
                            // Set the post ID to what we want
                            file_frame.uploader.uploader.param( 'post_id', set_to_post_id );
                            // Open frame
                            file_frame.open();
                            return;
                        } else {
                            // Set the wp.media post id so the uploader grabs the ID we want when initialised
                            wp.media.model.settings.post.id = set_to_post_id;
                        }

                        // Create the media frame.
                        file_frame = wp.media.frames.file_frame = wp.media({
                            title: 'Select a image to upload',
                            button: {
                                text: 'Use this image',
                            },
                            multiple: false	// Set to true to allow multiple files to be selected
                        });

                        // When an image is selected, run a callback.
                        file_frame.on( 'select', function() {
                            // We set multiple to false so only get one image from the uploader
                            attachment = file_frame.state().get('selection').first().toJSON();

                            // Do something with attachment.id and/or attachment.url here
                            image_preview.attr( 'src', attachment.url ).css( 'width', 'auto' );
                            image_attachment.val( attachment.id );

                            // Restore the main post ID
                            wp.media.model.settings.post.id = wp_media_post_id;
                        });

                        // Finally, open the modal
                        file_frame.open();
                    }
        
                    jQuery('#upload_logo_transparent_button').on('click', function(event) {
                        onClickFunction(event, $('#logo-transparent-preview'), $('#logo_transparent_attachment_id'));
                    });
                    jQuery('#upload_logo_sticky_button').on('click', function(event) {
                        onClickFunction(event, $('#logo-sticky-preview'), $('#logo_sticky_attachment_id'));
                    });
        
                    // Restore the main ID when the add media button is pressed
                    jQuery( 'a.add_media' ).on( 'click', function() {
                        wp.media.model.settings.post.id = wp_media_post_id;
                    });
                });
        
            </script><?php
        
        }
	}
}

// Load main plugin class
$laMondMenuAdmin = new LaMondMenuAdmin();
