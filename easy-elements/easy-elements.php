<?php
/**
 * Plugin Name: Easy Elements
 * Plugin URI:  https://themewant.com/easy-elements
 * Description: Provides a set of custom Elementor widgets, shortcodes, and enhancements.
 * Version:     1.0.0
 * Author:      Themewant
 * Author URI:  https://themewant.com/
 * Text Domain: easy-elements
 * Domain Path: /languages
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


// Define constants
define( 'EASYELEMENTS_FILE', __FILE__ );
define( 'EASYELEMENTS_DIR_PATH', plugin_dir_path( __FILE__ ) );
define( 'EASYELEMENTS_DIR_URL', plugin_dir_url( __FILE__ ) );
define( 'EASYELEMENTS_ASSETS_URL', EASYELEMENTS_DIR_URL . 'assets/' );



$required_files = [
	'base.php',
	'inc/options.php',
];

foreach ( $required_files as $file ) {
	$filepath = EASYELEMENTS_DIR_PATH . $file;
	if ( file_exists( $filepath ) ) {
		require_once $filepath;
	} else {
	}
}


// Elementor missing notice
function easy_elements_elementor_missing_notice() {
	echo '<div class="notice notice-error"><p>';
	echo esc_html__( 'Easy Elements requires Elementor to be installed and activated.', 'easy-elements' );
	echo '</p></div>';
}


register_activation_hook( __FILE__, 'easy_elements_activate' );
function easy_elements_activate() {
	// Register post types first
	if (function_exists('easy_elements_register_archive_template_post_type')) {
		easy_elements_register_archive_template_post_type();
	}
	flush_rewrite_rules();
}

add_filter( 'body_class', function( $classes ) {
    if ( is_plugin_active( 'easy-elements/easy-elements.php' ) ) {
        $classes[] = 'eel-easy-elements';
    }
    return $classes;
});
