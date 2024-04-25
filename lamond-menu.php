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
			add_action( 'ava_main_header', array( $this, 'add_header' ) );
			
            add_filter( 'woocommerce_add_to_cart_fragments', array( $this, 'add_to_cart_fragments'), 50 );

            register_nav_menus(array(
	            'lamond_menu' => esc_html__( 'LaMond menu', 'groovy-menu' ),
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
					'theme_location'  => 'header-menu',
					'container'       => 'div',
					'menu_class'      => 'menu',
					'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
					'depth'           => 0,
				)
			);
		}

		public function add_header() {
			?>
   			<a href="<?php echo home_url(); ?>">
				<div class="title-logo transparent">
 			   		<img src="<?php bloginfo('template_directory'); ?>/images/annare_logo_new_gray.png" />
 		    	</div>
				<div class="title-logo sticky">
 			   		<img src="<?php bloginfo('template_directory'); ?>/images/annare_logo_new_peach.png" />
 		    	</div>
			</a>
        		<nav class="navbar navbar-default navbar-fixed-top">
 			   	<?php $this->navigation(); ?>
 		    	</nav>
			
 		    	<div id="nav_more"><i class="icon bars"></i></div>
			<nav class="mobile-navbar">
	 		  	<?php $this->navigation(); ?>
	 	   	</nav>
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
