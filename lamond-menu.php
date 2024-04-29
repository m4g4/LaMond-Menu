<?php
/*
 * Plugin Name: Martin LaMond Menu
 * Description: Toto je druhy najlepsi plugin na svete! Az po WooCommerce Custom Shop :-)
 * Version:  1.0.0
 * Author: Matulo Gabor
 * Developer: Matulo Gabor
 * License: MIT
 */
 
 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LAMOND_MENU_DIR', plugin_dir_path( __FILE__ ) );

require_once LAMOND_MENU_DIR . 'lamond-menu-admin.php';

if ( ! class_exists( 'LaMondMenu' ) ) {

	class LaMondMenu {
	
		public function __construct() {
			add_action( 'wp_footer', array( $this, 'enqueue_styles' ) );
			add_action( 'wp_footer', array( $this, 'enqueue_scripts' ) );
			add_action( 'wp_body_open', array( $this, 'add_header' ) );
			
            add_filter( 'woocommerce_add_to_cart_fragments', array( $this, 'add_to_cart_fragments'), 50 );

            register_nav_menus(array(
	            'lamond_menu' => esc_html__( 'LaMond menu', 'lamond-menu' ),
            ));
		}
	
		public function enqueue_styles() {
			wp_enqueue_style( 'lamond-menu', plugins_url( 'assets/css/lamond-menu.css', __FILE__ ), array(), '1.0.0');
		}

		public function enqueue_scripts() {
			wp_enqueue_script( 'lamond-menu', plugins_url( 'assets/js/lamond-menu.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );
		}

		public function navigation() {
			wp_nav_menu(
				array(
					'theme_location'  => 'lamond_menu',
					'container'       => 'div',
					'menu_class'      => 'menu',
					'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
					'depth'           => 0,
				)
			);
		}

		private function get_logo($id, $class) {
			if (!empty($id)) {
				$url = wp_get_attachment_url($id);
				return '
				<div class="title-logo '.$class.'">
 			   		<img src="'.$url.'" />
 		    	</div>
				';
			}
		}

		public function add_header() {
			$logo_tr_id = get_option('lamond_menu_logo_transparent_id');
			$logo_sticky_id = get_option('lamond_menu_logo_sticky_id');

			if ( is_front_page()) {
				$header_classes = 'header-transparent';
			} else {
				$header_classes = 'header-sticky';
			}

			?>
			<header class="lamond-menu <?php echo esc_attr( $header_classes ); ?>">
				<div class="headlink">
   					<a href="<?php echo home_url(); ?>">
						<?php echo $this->get_logo($logo_tr_id, 'transparent'); ?>
						<?php echo $this->get_logo($logo_sticky_id, 'sticky'); ?>
					</a>
				</div>
        		<nav class="navbar navbar-default navbar-fixed-top">
 			   		<?php $this->navigation(); ?>
 		    	</nav>
			
 		    	<div class="nav_more"><i class="icon bars"></i></div>
				<nav class="mobile-navbar">
	 		  		<?php $this->navigation(); ?>
	 	   		</nav>
			</header>
			<?php
		}

        public function add_to_cart_fragments( $fragments ) {
            global $woocommerce;
            $count = $woocommerce->cart->cart_contents_count;
    
            $fragments['.lm-cart-counter'] = $this->mini_cart_counter( $count );
    
            return $fragments;
        }

        private function mini_cart_counter( $count = '' ) {
            if ( empty( $count ) ) {
                $count = '';
            }
    
            $count_text = ' <span class="lm-cart-counter">' . esc_html( $count ) . '</span> ';
    
            return $count_text;
        }
	}
}

// Load main plugin class
$laMondMenu = new LaMondMenu();
