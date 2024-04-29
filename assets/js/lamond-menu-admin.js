jQuery( document ).ready( function( $ ) {

    var logo_transparent = {
        preview_sel: '#logo-transparent-preview',
        attach_sel: '#logo_transparent_attachment_id'
    };

    var logo_sticky = {
        preview_sel: '#logo-sticky-preview',
        attach_sel: '#logo_sticky_attachment_id'
    };

    // Uploading files
    var file_frame;
    var wp_media_post_id = wp.media.model.settings.post.id; // Store the old id

    var set_logo = function ( logo, attachment ) {
        if (attachment.url) {
            $(logo.preview_sel).show();
            $(logo.preview_sel).attr( 'src', attachment.url ).css( 'width', 'auto' );
            $(logo.attach_sel).val( attachment.id );
        } else {
            $(logo.preview_sel).hide();
        }
        
        logo.post_id = attachment.id;
        logo.url = attachment.url;
    }

    set_logo(logo_transparent, lamond_menu_admin.logo_transparent);
    set_logo(logo_sticky, lamond_menu_admin.logo_sticky);

    var on_click = function( event, current_post_id, callback ){

        event.preventDefault();

        // If the media frame already exists, reopen it.
        if ( file_frame ) {
            // Set the post ID to what we want
            file_frame.uploader.uploader.param( 'post_id', current_post_id );
            // Open frame
            file_frame.open();
            return;
        } else {
            // Set the wp.media post id so the uploader grabs the ID we want when initialised
            wp.media.model.settings.post.id = current_post_id;
        }

        // Create the media frame.
        file_frame = wp.media.frames.file_frame = wp.media({
            title: 'Select a logo to upload',
            button: {
                text: 'Use this logo',
            },
            multiple: false	// Set to true to allow multiple files to be selected
        });

        // When an image is selected, run a callback.
        file_frame.on( 'select', function() {
            // We set multiple to false so only get one image from the uploader
            attachment = file_frame.state().get('selection').first().toJSON();

            callback(attachment);

            // Restore the main post ID
            wp.media.model.settings.post.id = wp_media_post_id;
        });

        // Finally, open the modal
        file_frame.open();
    }

    jQuery('#upload_logo_transparent_button').on('click', function(event) {
        on_click(event, logo_transparent.post_id, function (attachment) {
            set_logo(logo_transparent, attachment);
        });
    });
    jQuery('#upload_logo_sticky_button').on('click', function(event) {
        on_click(event, logo_sticky.post_id, function (attachment) {
            set_logo(logo_sticky, attachment);
        });
    });

    // Restore the main ID when the add media button is pressed
    jQuery( 'a.add_media' ).on( 'click', function() {
        wp.media.model.settings.post.id = wp_media_post_id;
    });
});