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


if ( ! class_exists( 'MartinLaMondMenu' ) ) {

	class MartinLaMondMenu {
	
		public function __construct() {
			add_action( 'wp_footer', array( $this, 'enqueue_styles' ) );
			add_action( 'wp_footer', array( $this, 'enqueue_scripts' ) );

            add_filter( 'woocommerce_add_to_cart_fragments', array( $this, 'add_to_cart_fragments'), 50 );

            // This theme uses wp_nav_menu() in one location.
            register_nav_menus( array(
	            'lamond_menu' => esc_html__( 'LaMond menu', 'groovy-menu' ),
            ) );
		}
	
		public function enqueue_styles() {
			wp_enqueue_style( 'martin-lamond-menu', plugins_url( 'css/lamond-menu.css', __FILE__ ), array(), '1.0.0');
		}

		public function enqueue_scripts() {
			wp_enqueue_script( 'martin-lamond-menu', plugins_url( 'js/lamond-menu.js', __FILE__ ), array( 'jquery' ), '1.0.0', true );
		}

        public function add_to_cart_fragments( $fragments ) {
            global $woocommerce;
            $count = $woocommerce->cart->cart_contents_count;
    
            $fragments['.cart-counter'] = $this->mini_cart_counter( $count );
    
            return $fragments;
        }

        private function mini_cart_counter( $count = '' ) {
            if ( empty( $count ) ) {
                $count = '';
            }
    
            $count_text = ' <span class="cart-counter">' . esc_html( $count ) . '</span> ';
    
            return $count_text;
        }

        /*
        <nav class="navbar navbar-default navbar-fixed-top">
 			   <?php annare_nav_left(); ?>
 		    </nav>
			<a href="<?php echo home_url(); ?>">
				<div class="title-logo transparent">
 			   		<img src="<?php bloginfo('template_directory'); ?>/images/annare_logo_new_gray.png" />
 		    	</div>
				<div class="title-logo sticky">
 			   		<img src="<?php bloginfo('template_directory'); ?>/images/annare_logo_new_peach.png" />
 		    	</div>
			</a>
 		    <div id="nav_more"><i class="icon bars"></i></div>
 		    <nav class="navbar navbar-default navbar-fixed-top">
 			   <?php annare_nav_right(); ?>
 		    </nav>
			<nav class="mobile-navbar">
	 		  <?php annare_nav(); ?>
	 	   </nav>
        */
	}
}

// Load main plugin class
$martinLaMondMenu = new MartinLaMondMenu();
