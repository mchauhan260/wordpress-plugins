<?php

/**
 * Plugin Name: Wavy Product Badge
 * Description: Adds a custom badge field to WooCommerce products and displays it on shop & product pages.
 * Version: 1.0
 * Author: Wavy Informatics
 */

 if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
// Include files
 require_once plugin_dir_path(__FILE__) . 'includes/admin-fields.php';
 require_once plugin_dir_path(__FILE__) . 'includes/front-display.php';
