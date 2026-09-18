<?php

if (!defined('ABSPATH')) {
    exit;
}

require_once LAMOND_MENU_DIR . 'lamond-menu-admin-page.php';

if (!class_exists('LaMondMenuAdmin')) {

    class LaMondMenuAdmin
    {

        public function __construct()
        {
            add_action('admin_menu', array($this, 'plugin_admin_page'));
            add_action('admin_footer', array($this, 'enqueue_admin_scripts'));
            add_action('admin_footer', array($this, 'enqueue_admin_styles'));
            add_action('admin_post_lamond_menu_form_submit', array($this, 'after_form_submit'));
            add_action('admin_post_nopriv_lamond_menu_form_submit', array($this, 'after_form_submit'));
        }

        public function enqueue_admin_styles()
        {
            wp_enqueue_style('lamond-menu-admin', plugins_url('assets/css/lamond-menu-admin-'.LAMOND_MENU_PLUGIN_VERSION.'.min.css', __FILE__), array(), LAMOND_MENU_PLUGIN_VERSION);
        }

        public function enqueue_admin_scripts()
        {
            wp_enqueue_script('lamond-menu-admin', plugins_url('assets/js/lamond-menu-admin-'.LAMOND_MENU_PLUGIN_VERSION.'.min.js', __FILE__), array('jquery'), LAMOND_MENU_PLUGIN_VERSION, true);

            wp_localize_script(
                'lamond-menu-admin',
                'lamond_menu_admin',
                array(
                    'logo_transparent' => $this->logo_params(get_option('lamond_menu_logo_transparent_id')),
                    'logo_sticky' => $this->logo_params(get_option('lamond_menu_logo_sticky_id')),
                )
            );
        }

        public function plugin_admin_page()
        {
            add_menu_page(
                'LaMond Plugin Settings',
                'Lamond Menu',
                'manage_options',
                'lamond-menu-plugin',
                array($this, 'lamond_menu_plugin_settings_page')
            );
        }

        public function lamond_menu_plugin_settings_page()
        {
            wp_enqueue_media();

            lamond_menu_admin_page();
        }

        public function after_form_submit()
        {
            if (isset($_POST['save_lamond_menu_plugin_settings']) && !wp_verify_nonce($_POST['_wpnonce'], 'lamond_menu_plugin_settings')) {
                wp_die('Unauthorized access', 'Error', ['response' => 403]);
            }

            if ($_POST['lamond_menu_image_logo']) {
                if (isset($_POST['lamond-menu-logo_transparent_attachment_id'])):
                    update_option('lamond_menu_logo_transparent_id', absint($_POST['lamond-menu-logo_transparent_attachment_id']));
                endif;
                if (isset($_POST['lamond-menu-logo_sticky_attachment_id'])):
                    update_option('lamond_menu_logo_sticky_id', absint($_POST['lamond-menu-logo_sticky_attachment_id']));
                endif;
            } else {
                delete_option('lamond_menu_logo_transparent_id');
                delete_option('lamond_menu_logo_sticky_id');
            }

            update_option('lamond_menu_custom_css', $_POST['custom_css']);
            update_option('lamond_menu_custom_css_min', $this->minifyCss($this->addOverrideClass($_POST['custom_css'])));
            update_option('lamond_menu_display_cart', $_POST['lamond_menu_display_cart']);

            update_option('lamond_menu_image_logo', $_POST['lamond_menu_image_logo']);
            update_option('lamond_menu_logo_header', $_POST['lamond_menu_logo_header']);
            update_option('lamond_menu_logo_description', $_POST['lamond_menu_logo_description']);
            update_option('lamond_menu_image_logo_description', $_POST['lamond_menu_image_logo_description']);
            update_option('lamond_menu_display_user_login', $_POST['lamond_menu_display_user_login']);
            update_option('lamond_menu_user_login_page', $_POST['lamond_menu_user_login_page']);

            wp_redirect(admin_url('admin.php?page=lamond-menu-plugin'));
        }

        private function minifyCSS($css) {
            // Remove comments
            $css = preg_replace('!/\*.*?\*/!s', '', $css);
            $css = preg_replace('/\n\s*\n/', "\n", $css);
        
            // Remove spaces around symbols
            $css = preg_replace('/\s*([{}|:;,])\s*/', '$1', $css);
        
            // Remove unnecessary spaces
            $css = preg_replace('/\s\s+(.*)/', '$1', $css);
        
            // Remove the last semicolon in a block
            $css = preg_replace('/;}/', '}', $css);
        
            // Remove whitespace at the beginning and end of the file
            $css = trim($css);
        
            return $css;
        }

        private function addOverrideClass($css) {
            // Regular expression to match .lamond-menu and .lamond-mobile-menu selectors
            // Ensure that they are followed by a non-word character, space, or end of line
            $pattern = '/(\.lamond-menu(\s|[,{]))|(\.lamond-mobile-menu(\s|[,{]))/';
        
            // Callback function to add the .override class specifier
            $callback = function ($matches) {
                // Add .override to each matched selector and include the trailing space or punctuation
                if (!empty($matches[1])) {
                    return '.lamond-menu.override' . substr($matches[2], -1);
                } elseif (!empty($matches[3])) {
                    return '.lamond-mobile-menu.override' . substr($matches[4], -1);
                }
                return $matches[0];
            };
        
            // Apply the regular expression and callback to the CSS
            $css = preg_replace_callback($pattern, $callback, $css);
        
            return $css;
        }

        private function logo_params($post_id)
        {
            if (!empty($post_id)) {
                $url = wp_get_attachment_url($post_id);

                return array(
                    'id' => $post_id,
                    'url' => $url,
                );
            }

            return array();
        }
    }
}

// Load main plugin class
$laMondMenuAdmin = new LaMondMenuAdmin();
