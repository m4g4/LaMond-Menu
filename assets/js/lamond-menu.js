jQuery(document).ready(function($) {

    $('form.wcs_variations_form').on('click', '.wcs_swatch', function() {
        var product_id = $(this).data('product_id');

        if ($(this).hasClass('selected')) {
            $(this).removeClass('selected');
        } else {
            $(this).addClass('selected').siblings().removeClass('selected');
        }
        update_variation_price(product_id);
    });

    function update_variation_price(product_id) {
        var selected_attributes = {};
        $('.pid_'+product_id+' .wcs_swatch.selected').each(function() {
            var attribute_name = $(this).data('attribute_name').toLowerCase();
            var value = $(this).data('value');
            selected_attributes['attribute_'+attribute_name] = value;
        });

        var variations = JSON.parse($('#wcs_product_variations_'+product_id).val());
		
        $('.pid_'+product_id+' .wcs_variation-price').html('Zvoľte požadovaný variant');

        for (var i = 0; i < variations.length; i++) {
            var variation = variations[i];
            if (_.isEqual(variation.attributes, selected_attributes)) {
                var price_html = variation.price_html;
				// Sometimes for some unknown reason there is nothing in price_html.
				// The following is a hack or workaround and should be fixed for other countries. 
				if (!price_html) {
					price_html = '<span class=\"price\"><span class=\"woocommerce-Price-amount amount\"><bdi>'+ variation.display_price +'&nbsp;<span class=\"woocommerce-Price-currencySymbol\">&euro;</span></bdi></span></span>'
				}
                $('.pid_'+product_id+' .wcs_variation-price').html(price_html);
                return;
            }
        }
    }

    $('form.wcs_variations_form').on('submit', function(e) {
        e.preventDefault(); // Prevent form submission

        var product_id = $(this).data('product_id');
        var variation_id = get_selected_variation_id(product_id);

        if (!variation_id) {
            $('.pid_'+product_id+' .wcs_message-wrapper').html('<div class="wcs_message wcs_message-error">Pred pridaním vyberte požadovaný variant.</div>').fadeIn().delay(3000).fadeOut();
            return;
        }

        $('.pid_'+product_id+' .wcs_message-wrapper').html('<div class="wcs_message wcs_message-info">Pridávam do košíka...</div>').fadeIn();

        // AJAX request to add the product to cart
        $.ajax({
            type: 'POST',
            url: wc_add_to_cart_params.ajax_url,
            data: {
                action: 'add_to_cart',
                product_id: variation_id,
                security: wc_add_to_cart_params.security
            },
            success: function(response) {
                $('.pid_'+product_id+' .wcs_message-wrapper').html('<div class="wcs_message wcs_message-success">Produkt bol pridaný do košíka.</div>').fadeIn().delay(3000).fadeOut();
                $(document.body).trigger('wc_fragment_refresh');
                unselect_variants(product_id);
            },
            error: function(xhr, status, error) {
                $('.pid_'+product_id+' .wcs_message-wrapper').html('<div class="wcs_message wcs_message-error">Produkt sa nepodarilo pridať do košíka.</div>').fadeIn().delay(3000).fadeOut();
            }
        });
    });

    function unselect_variants(product_id) {
        $('.pid_'+product_id+' .wcs_swatch.selected').each(function() {
            $(this).removeClass('selected');
        });
        update_variation_price(product_id);
    }

    function get_selected_variation_id(product_id) {
        var selected_attributes = {};
        $('.wcs_swatch.selected').each(function() {
            var attribute_name = $(this).data('attribute_name').toLowerCase();
            var value = $(this).data('value');
            selected_attributes['attribute_'+attribute_name] = value;
        });

        var variations = JSON.parse($('#wcs_product_variations_'+product_id).val());

        for (var i = 0; i < variations.length; i++) {
            var variation = variations[i];
            if (_.isEqual(variation.attributes, selected_attributes)) {
                return variation.variation_id;
            }
        }

        // If no matching variation found, return null or handle as necessary
        return null;
    }
});