<?php
function lamond_menu_get_woocommerce_minicart($class = '')
{
    global $woocommerce;

    $qty = 0;
    if ($woocommerce && isset($woocommerce->cart)) {
        $qty = $woocommerce->cart->get_cart_contents_count();
    }

    $output_html = '';
    $output_html .= '<div class="lamond-menu-minicart '.$class.'">';
    $output_html .= '<a href="' . get_permalink(wc_get_page_id('cart')) . '"
										   class="lamond-menu-minicart-link">
											<div class="lamond-menu-minicart-icon-wrapper">
												<i class="lamond-menu-cart-icon shopping bag2 icon"></i>
                                                <i class="lamond-menu-cart-spinner loading spinner icon"></i>
												<span class="lamond-menu-minicart-text">'
        . esc_html__('Shopping Cart', 'lamond-menu') .
        '</span>'
        . lamond_menu_woocommerce_mini_cart_counter($qty) .
        '</div>
										</a>';

    $output_html .= '<div class="lamond-menu-dropdown-menu">
                        <div class="lamond-menu-dropdown-menu-panel">
											<div class="widget_shopping_cart_content">';

    if ($woocommerce && isset($woocommerce->cart)) {
        ob_start();

        $template_mini_cart_path = str_replace(
            array(
                '\\',
                '/'
            ), DIRECTORY_SEPARATOR, get_stylesheet_directory() . '/woocommerce/cart/mini-cart.php');

        if (file_exists($template_mini_cart_path) && is_file($template_mini_cart_path)) {
            include $template_mini_cart_path;
        } elseif (defined('WC_PLUGIN_FILE')) {
            $original_mini_cart_path = str_replace(
                array(
                    '\\',
                    '/'
                ), DIRECTORY_SEPARATOR, dirname(WC_PLUGIN_FILE) . '/templates/cart/mini-cart.php');

            if (file_exists($original_mini_cart_path) && is_file($original_mini_cart_path)) {
                $args['list_class'] = '';
                include $original_mini_cart_path;
            }
        }

        $output_html .= ob_get_clean();
    }


    $output_html .= '
											</div>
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