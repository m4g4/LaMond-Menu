<?php
/*
 * Plugin Name: LaMond Menu
 * Description: Custom site header/menu with cache-friendly WooCommerce mini-cart fragments.
 * Version: 4.0.2
 * Author: m4g4
 * Developer: m4g4
 * License: MIT
 * Text Domain: lamond-menu
 */

if (!defined('ABSPATH')) {
	exit;
}

define('LAMOND_MENU_DIR', plugin_dir_path(__FILE__));
define('LAMOND_MENU_PLUGIN_VERSION', '4.0.2');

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

			// TODO These hooks are deprecated and should be removed
			add_action('woocommerce_widget_shopping_cart_before_buttons', array($this, 'free_shipping_progress_bar'));
			add_action('woocommerce_cart_totals_after_order_total', array($this, 'cart_free_shipping_progress_bar'));
			// TODO END OF these hooks are deprecated and should be removed

			add_filter('woocommerce_add_to_cart_fragments', array($this, 'add_to_cart_fragments'), 50);

			register_nav_menus(
				array(
					'lamond_menu' => esc_html__('LaMond menu', 'lamond-menu'),
				)
			);

			add_action('add_meta_boxes', array($this, 'add_transparent_header_meta_box'));
			add_action('save_post', array($this, 'save_transparent_header_meta_box'));
		}

		public function register_menus() {
    		register_nav_menus(
        		array(
            		'lamond_menu' => esc_html__('LaMond menu', 'lamond-menu'),
        		)
    		);
		}

		public function add_transparent_header_meta_box()
		{
			add_meta_box(
				'lamond_menu_transparent_header',
				__('Transparent Header', 'lamond-menu'),
				array($this, 'render_transparent_header_meta_box'),
				'page',
				'side',
				'default'
			);
		}

		public function render_transparent_header_meta_box($post)
		{
			$value = get_post_meta($post->ID, '_lamond_transparent_header', true);
			?>
			<input type="checkbox" id="lamond_transparent_header" name="lamond_transparent_header" value="1" <?php checked($value, 1); ?>>
			<label for="lamond_transparent_header"><?php _e('Enable transparent header on this page', 'lamond-menu'); ?></label>
			<?php
		}

		public function save_transparent_header_meta_box($post_id)
		{
			if (array_key_exists('lamond_transparent_header', $_POST)) {
				update_post_meta($post_id, '_lamond_transparent_header', 1);
			} else {
				delete_post_meta($post_id, '_lamond_transparent_header');
			}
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
			if (get_option('lamond_menu_display_cart') && function_exists('WC')) {
				wp_enqueue_script('wc-cart-fragments');
			}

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
				$margin_class = 'header-transparent';
			} elseif (is_singular('page') && get_post_meta(get_the_ID(), '_lamond_transparent_header', true)) {
				$header_classes = 'header-transparent';
				$margin_class = 'header-transparent';
			} else {
				$header_classes = 'header-sticky';
				$margin_class = '';
			}

			?>
			<div class="lamond-menu-margin <?php echo esc_attr($margin_class); ?>"></div>
			<header class="lamond-menu override <?php echo esc_attr($header_classes); ?>">
				<div class="header-container">
					<div class="header-wrapper">
						<div class="headlink">
							<a href="<?php echo home_url(); ?>" class="lamond-menu-home-link">

								<?php 
									if ($image_logo) {
										$image_logo_description = get_option('lamond_menu_image_logo_description');

										echo '<div class="lamond-menu-image-logo-wrapper">';
										echo '<div class="lamond-menu-image-logo">';
										echo $this->get_logo($logo_tr_id, 'transparent');
										echo $this->get_logo($logo_sticky_id, 'sticky');
										echo '</div>';

										if (!empty($image_logo_description)) {
											echo '<div class="lamond-menu-description lamond-menu-image-description">' . esc_html($image_logo_description) . '</div>';
										}

										echo '</div>';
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
			$count = '';
			if ( function_exists( 'WC' ) ) {
				$woocommerce = WC();
				if ( $woocommerce && isset( $woocommerce->cart ) && $woocommerce->cart ) {
					$count = $woocommerce->cart->get_cart_contents_count();
				}
			}

			$fragments['.lm-cart-counter'] = lamond_menu_woocommerce_mini_cart_counter($count);

			if ( function_exists( 'woocommerce_mini_cart' ) ) {
				ob_start();
				woocommerce_mini_cart();
				$mini_cart = ob_get_clean();
				$fragments['div.widget_shopping_cart_content'] = '<div class="widget_shopping_cart_content">' . $mini_cart . '</div>';
			}

			return $fragments;
		}

		public function cart_free_shipping_progress_bar() {
			$data = $this->get_free_shipping_data();
			if ( empty( $data ) ) {
				return;
			}

			?>
			<tr class="lamond-cart-free-shipping-row">
				<td colspan="2">
					<?php $this->print_free_shipping_progress_bar($data); ?>
				</td>
			</tr>
			<?php
		}

		public function free_shipping_progress_bar() {
			$data = $this->get_free_shipping_data();
			if ( empty( $data ) ) {
				return;
			}

			$this->print_free_shipping_progress_bar($data);
		}

		public function print_free_shipping_progress_bar($data) {
			$doneCss = $data['progress'] == 100 ? 'free-shipping' : '';
			?>

			<div class="lamond-menu-fs-bar <?php echo $doneCss; ?>">
				<div class="lamond-menu-fs-text-container">
					<span><i class="shipping2 icon"></i></span>
					<div class="lamond-menu-fs-text">
						<?php echo wp_kses_post( $data['message'] ); ?>
						<span class="lamond-menu-tooltip" data-tooltip="<?php echo sprintf(__( 'Applies to %s', 'lamond-menu' ), $data['country_name']); ?>">
							<i class="help circle icon"></i>
						</span>
					</div> 
				</div>
				<div class="lamond-menu-fs-progress-container">
					<div class="lamond-menu-fs-progress">
						<span style="width: <?php echo esc_attr( $data['progress'] ); ?>%;"></span>
					</div>
					<div class="lamond-menu-fs-min-text"><?php echo wc_price( $data['free_shipping_min'], array('decimals' => 0) ) ?></div>
				</div>
			</div>

			<?php
		}

		private function get_free_shipping_data() {
			$cart = WC()->cart;

			if ( !$cart ) {
				return;
			}

			$country_code = WC()->customer->get_shipping_country() ?: WC()->countries->get_base_country();

			$countries = WC()->countries->get_countries();
			$country_name = isset( $countries[ $country_code ] )
				? $countries[ $country_code ]
				: $country_code;

			$method = $this->get_free_shipping_method($country_code);
			if ( !$method) { return; }

			$free_shipping_min = $method->min_amount;

			// No free shipping configured
			if ( $free_shipping_min <= 0 ) { return; }

			$cart_total = $this->get_cart_amount_for_free_shipping($cart, $method);

			// Clamp cart total
			$cart_total = max( 0, $cart_total );

			if ( $cart_total >= $free_shipping_min ) {
				$progress = 100;
				$message  = __( 'You’ve unlocked <strong>free shipping!</strong>', 'lamond-menu' );
			} else {
				$remaining = $free_shipping_min - $cart_total;

				$progress = round(
					( $cart_total / $free_shipping_min ) * 100
				);

				// Safety clamp
				$progress = min( 100, max( 0, $progress ) );

				$message = sprintf(
					__( 'Add <strong>%s</strong> more to get <strong>free shipping.</strong>', 'lamond-menu' ),
					wc_price( $remaining )
				);
			}

			return array(
				'message' => $message,
				'country_name' => $country_name,
				'progress' => $progress,
				'free_shipping_min' => $free_shipping_min
			);
		}

		private function get_free_shipping_method($country) {
			
			$destination = array( 'country' => $country);

			$zone = wc_get_shipping_zone( array( 'destination' => $destination ) );

			if ( !$zone ) { return false; }

			foreach ( $zone->get_shipping_methods( true ) as $method ) {
				if ( 'free_shipping' === $method->id && 'yes' === $method->enabled ) {
					return $method;
				}
			}

			return false;
		}

		private function get_cart_amount_for_free_shipping($cart, WC_Shipping_Free_Shipping $method ) {		
			$subtotal = (float) $cart->get_subtotal();
			$discount = (float) $cart->get_discount_total();
				
			if ( 'yes' === $method->ignore_discounts ) {
				return $subtotal;
			}
		
			return max( 0, $subtotal - $discount );
		}
	}
}

// Load main plugin class
$laMondMenu = new LaMondMenu();

function lamond_menu_woocommerce_mini_cart_counter($count = ''){
	$classes = array('lm-cart-counter');
	$count = intval($count);

	if ($count < 1) {
		$classes[] = 'empty';
		$count = '';
	} else {
		$classes[] = 'has-' . $count . '-items';
	}

	$count_text = ' <span class="' . esc_attr(implode(' ', $classes)) . '">' . esc_html($count) . '</span> ';

	return $count_text;
}
