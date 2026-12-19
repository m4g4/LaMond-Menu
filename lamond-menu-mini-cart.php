<?php
function lamond_menu_get_woocommerce_minicart($class = '')
{
    $cart_url = '';
    if (function_exists('wc_get_cart_url')) {
        $cart_url = wc_get_cart_url();
    } elseif (function_exists('wc_get_page_id')) {
        $cart_page_id = wc_get_page_id('cart');
        if ($cart_page_id > 0) {
            $cart_url = get_permalink($cart_page_id);
        }
    }

    if (empty($cart_url)) {
        error_log('LaMond Menu: cart page URL could not be resolved.');
        $cart_url = home_url('/404');
    }

    $output_html = '';
    $output_html .= '<div class="lamond-menu-minicart ' . $class . '">';
    $output_html .= '<a href="' . esc_url($cart_url) . '"
										   class="lamond-menu-minicart-link">
											<div class="lamond-menu-minicart-icon-wrapper">
												<i class="lamond-menu-cart-icon shopping bag2 icon"></i>
                                                <i class="lamond-menu-cart-spinner loading spinner icon"></i>
												<span class="lamond-menu-minicart-text">'
        . esc_html__('Shopping Cart', 'lamond-menu') .
        '</span>'
        . lamond_menu_woocommerce_mini_cart_counter('') .
        '</div>
										</a>';

    $output_html .= '<div class="lamond-menu-dropdown-menu">
                        <div class="lamond-menu-dropdown-menu-panel">
											<div class="widget_shopping_cart_content"></div>
										</div>
                                        </div>
									</div>
									';

    return $output_html;
}

function lamond_menu_get_user_login_icon($class = '') {
    $login_page_id = get_option('lamond_menu_user_login_page');
    if (empty($login_page_id)) {
        return '';
    }

    return 
    '<div class="lamond-menu-user-login '.$class.'" title="'.esc_html__('My Account', 'lamond-menu').'">
        <a href="' . get_permalink($login_page_id) . '" class="lamond-menu-user-login-link">
		    <div class="lamond-menu-user-login-icon-wrapper">
			    <i class="shopping user-logon icon"></i>
			    <span class="lamond-menu-user-login-text">'. esc_html__('My Account', 'lamond-menu') . '</span>
            </div>
        </a>
     </div>';
}
?>
