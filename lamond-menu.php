<?php
/*
 * Plugin Name: Martin LaMond Menu
 * Description: Toto je druhy najlepsi plugin na svete! Az po WooCommerce Custom Shop :-)
 * Version:  3.6.0
 * Author: Matulo Gabor
 * Developer: Matulo Gabor
 * License: MIT
 */


if (!defined('ABSPATH')) {
	exit;
}

define('LAMOND_MENU_DIR', plugin_dir_path(__FILE__));
define('LAMOND_MENU_PLUGIN_VERSION', '3.6.0');

require_once LAMOND_MENU_DIR . 'lamond-menu-admin.php';
require_once LAMOND_MENU_DIR . 'lamond-menu-mini-cart.php';

if (!class_exists('LaMondMenu')) {

	class LaMondMenu
	{

		public function __construct()
		{
			add_action('init', array($this, 'load_textdomain'));
			add_action('init', array($this, 'register_menus'));

			add_action('wp_footer', array($this, 'enqueue_styles'));
			add_action('wp_footer', array($this, 'enqueue_scripts'));
			add_action('wp_body_open', array($this, 'add_header'));

			add_filter('woocommerce_add_to_cart_fragments', array($this, 'add_to_cart_fragments'), 50);

			add_action('init', array($this, 'register_menus'));
			register_nav_menus(
				array(
					'lamond_menu' => esc_html__('LaMond menu', 'lamond-menu'),
				)
			);
		}

		public function register_menus() {
    		register_nav_menus(
        		array(
            		'lamond_menu' => esc_html__('LaMond menu', 'lamond-menu'),
        		)
    		);
		}

		public function load_textdomain() {
			load_plugin_textdomain(
		        'lamond-menu',
		        false,
		        dirname(plugin_basename(__FILE__)) . '/languages/'
		    );
		}


		public function enqueue_styles()
		{
			wp_enqueue_style('lamond-menu', plugins_url('assets/css/lamond-menu-'.LAMOND_MENU_PLUGIN_VERSION.'.min.css', __FILE__), array(), LAMOND_MENU_PLUGIN_VERSION);
			wp_enqueue_style('lamond-menu-icons', plugins_url('assets/css/lamond-menu-icon-'.LAMOND_MENU_PLUGIN_VERSION.'.min.css', __FILE__), array(), LAMOND_MENU_PLUGIN_VERSION);

			if (empty(get_option('lamond_menu_custom_css_min'))) {
				wp_enqueue_style('lamond-menu-default-styles', plugins_url('assets/css/lamond-default-custom-styles-'.LAMOND_MENU_PLUGIN_VERSION.'.css', __FILE__), array(), LAMOND_MENU_PLUGIN_VERSION);
			}
		}

		public function enqueue_scripts()
		{
			wp_enqueue_script('lamond-menu', plugins_url('assets/js/lamond-menu-'.LAMOND_MENU_PLUGIN_VERSION.'.min.js', __FILE__), array('jquery'), LAMOND_MENU_PLUGIN_VERSION, true);
		}

		public function navigation($menu_class)
		{
			wp_nav_menu(
				array(
					'theme_location' => 'lamond_menu',
					'container' => 'nav',
					'container_class' => $menu_class,
					'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
					'depth' => 0,
				)
			);
		}

		private function get_logo($id, $class)
		{
			if (!empty($id)) {
				$url = wp_get_attachment_url($id);
				return '
				<div class="title-logo ' . $class . '"><img src="' . $url . '" /></div>
				';
			}
		}

		public function add_header()
		{
			$logo_tr_id = get_option('lamond_menu_logo_transparent_id');
			$logo_sticky_id = get_option('lamond_menu_logo_sticky_id');
			$image_logo = get_option('lamond_menu_image_logo');

			if (is_front_page()) {
				$header_classes = 'header-transparent';
			} else {
				$header_classes = 'header-sticky';
			}

			?>
			<div class="lamond-menu-margin"></div>
			<header class="lamond-menu override <?php echo esc_attr($header_classes); ?>">
				<div class="header-container">
					<div class="header-wrapper">
						<div class="headlink">
							<a href="<?php echo home_url(); ?>" class="lamond-menu-home-link">

								<?php 
									if ($image_logo) {
										echo $this->get_logo($logo_tr_id, 'transparent');
										echo $this->get_logo($logo_sticky_id, 'sticky');
									} else {
										?>
										<div class="lamond-menu-title">
                            				<div class="lamond-menu-header"><?php echo get_option('lamond_menu_logo_header'); ?></div>
                            				<div class="lamond-menu-description"><?php echo get_option('lamond_menu_logo_description'); ?></div>
            	    					</div>
										<?php
									}
								 ?>
							</a>
						</div>
						<div class="right-side">
							<div class="screen">
								<?php $this->navigation("navbar"); ?>
							</div>
							<?php
								$has_icons = get_option('lamond_menu_display_user_login') || get_option('lamond_menu_display_cart');
								if ($has_icons) {
									echo "<div class=\"lamond-menu-icons\">";
									if (get_option('lamond_menu_display_user_login')) {
										echo lamond_menu_get_user_login_icon("screen-menu"); 
									}
									if (get_option('lamond_menu_display_cart')) {
										echo lamond_menu_get_woocommerce_minicart("screen-menu"); 
									}
									echo "</div>";
								}
							?>
							<div class="nav_more"><i class="icon bars"></i></div>
						</div>
					</div>
				</div>
			</header>
			<div class="lamond-mobile-menu override">
				<div class="close_panel"><div class="close_icon"><div class="bar b1"></div><div class="bar b2"></div></div></div>
				<?php $this->navigation("mobile-navbar"); ?>
				<div class="lamond-menu-icons">
				<?php 
					if (get_option('lamond_menu_display_cart')) {
						echo lamond_menu_get_woocommerce_minicart("mobile-menu"); 
					}

					if (get_option('lamond_menu_display_user_login')) {
						echo lamond_menu_get_user_login_icon("mobile-menu"); 
					}
				?>
				</div>
			</div>
			<style>
				<?php
					$custom_css = get_option('lamond_menu_custom_css_min');
					if(!empty($custom_css)) {
						echo stripslashes($custom_css);
					}
				?>
			</style>
			<?php
		}

		public function add_to_cart_fragments($fragments)
		{
			global $woocommerce;
			$count = $woocommerce->cart->cart_contents_count;

			$fragments['.lm-cart-counter'] = lamond_menu_woocommerce_mini_cart_counter($count);

			return $fragments;
		}
	}
}

// Load main plugin class
$laMondMenu = new LaMondMenu();

function lamond_menu_woocommerce_mini_cart_counter($count = '')
{
	$empty_class = '';
	if (empty($count)) {
		$count = '';
		$empty_class = 'empty';
	}

	$count_text = ' <span class="lm-cart-counter '.$empty_class.'">' . esc_html($count) . '</span> ';

	return $count_text;
}