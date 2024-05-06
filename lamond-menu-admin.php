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
            wp_enqueue_style('lamond-menu-admin', plugins_url('assets/css/lamond-menu-admin.min.css', __FILE__), array(), '1.0.0');
        }

        public function enqueue_admin_scripts()
        {
            wp_enqueue_script('lamond-menu-admin', plugins_url('assets/js/lamond-menu-admin.min.js', __FILE__), array('jquery'), '1.0.0', true);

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

            // Save attachment ID
            if (isset($_POST['logo_transparent_attachment_id'])):
                update_option('lamond_menu_logo_transparent_id', absint($_POST['logo_transparent_attachment_id']));
            endif;
            if (isset($_POST['logo_sticky_attachment_id'])):
                update_option('lamond_menu_logo_sticky_id', absint($_POST['logo_sticky_attachment_id']));
            endif;

            wp_redirect(admin_url('admin.php?page=lamond-menu-plugin'));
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
