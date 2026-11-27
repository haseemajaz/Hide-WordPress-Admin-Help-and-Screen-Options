<?php
/**
 * Plugin Name: Hide WordPress Admin Help and Screen Options
 * Description: Hides the Help tab and the Screen Options tab in the WordPress admin dashboard.
 * Version: 1.0.0
 * Author: Haseem Ajaz
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* Hide the Help tab in the WordPress admin dashboard. */
function hide_help() {
    if ( is_admin() ) {
        echo '<style type="text/css">
                #contextual-help-link-wrap { display: none !important; }
              </style>';
    }
}
add_action( 'admin_head', 'hide_help' );

/* Hide the Screen Options tab for users who cannot manage options. */
function wpb_remove_screen_options() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return false;
    }
    return true;
}
add_filter( 'screen_options_show_screen', 'wpb_remove_screen_options' );
