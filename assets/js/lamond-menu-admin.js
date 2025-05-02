jQuery(document).ready(function ($) {

    var logo_transparent = {
        preview_sel: '#lamond-menu-logo-transparent-preview',
        attach_sel: '#lamond-menu-logo_transparent_attachment_id',
        path_sel: '#lamond-menu-logo-transparent-path'
    };

    var logo_sticky = {
        preview_sel: '#lamond-menu-logo-sticky-preview',
        attach_sel: '#lamond-menu-logo_sticky_attachment_id',
        path_sel: '#lamond-menu-logo-sticky-path'
    };

    var file_frame;
    var on_click_cb;

    var set_logo = function (logo, attachment) {
        if (attachment.url) {
            $(logo.preview_sel).show();
            $(logo.preview_sel).attr('src', attachment.url).css('width', 'auto');
            $(logo.path_sel).html(attachment.url);
            $(logo.attach_sel).val(attachment.id);
        } else {
            $(logo.preview_sel).hide();
        }

        logo.post_id = attachment.id;
        logo.url = attachment.url;
    }

    set_logo(logo_transparent, lamond_menu_admin.logo_transparent);
    set_logo(logo_sticky, lamond_menu_admin.logo_sticky);

    var on_click = function (event, current_post_id, callback) {

        event.preventDefault();
        on_click_cb = callback;

        if (file_frame) {
            file_frame.uploader.uploader.param('post_id', current_post_id);
        } else {
            // Set the wp.media post id so the uploader grabs the ID we want when initialised
            wp.media.model.settings.post.id = current_post_id;

            file_frame = wp.media.frames.file_frame = wp.media({
                title: 'Select a logo to upload',
                button: {
                    text: 'Use this logo',
                },
                multiple: false
            });

            file_frame.on('select', function () {
                attachment = file_frame.state().get('selection').first().toJSON();
                on_click_cb(attachment);
            });
        }

        // Finally, open the modal
        file_frame.open();
    }

    jQuery('#upload_logo_transparent_button').on('click', function (event) {
        on_click(event, logo_transparent.post_id, function (attachment) {
            set_logo(logo_transparent, attachment);
        });
    });
    jQuery('#upload_logo_sticky_button').on('click', function (event) {
        on_click(event, logo_sticky.post_id, function (attachment) {
            set_logo(logo_sticky, attachment);
        });
    });

    function logoToggle() {
        var value = $('#image_logo_toggle').is(':checked');

        $('#upload_logo_transparent_button').prop('disabled', !value);
        $('#upload_logo_sticky_button').prop('disabled', !value);
        $('#logo_header').prop('disabled', value);
        $('#logo_description').prop('disabled', value);
    }

    logoToggle();

    $('#image_logo_toggle').on('change', function () {
        logoToggle();
    });

    $('#lamond_menu_display_user_login').on('click', function (event) {
        $('#lamond_menu_user_login_page').prop('disabled', !$(this).is(':checked'));
    });
    $('#lamond_menu_user_login_page').prop('disabled', !$('#lamond_menu_display_user_login').is(':checked'));
});