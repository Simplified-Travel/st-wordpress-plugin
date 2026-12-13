<?php
/**
 * Plugin Name: Simplified Travel Planner
 * Description: Adds the Simplified Travel plan builder to a page with a shortcode. Bundles the widget; nothing is loaded from a CDN.
 * Version: 0.5.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Simplified Travel
 * License: GPL-2.0-or-later
 * Text Domain: simplified-travel-planner
 *
 * @package SimplifiedTravel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ST_VERSION', '0.5.0' );
define( 'ST_PLUGIN_FILE', __FILE__ );
define( 'ST_OPTION', 'st_settings' );

require_once __DIR__ . '/includes/environments.php';
require_once __DIR__ . '/includes/attributes.php';
require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/design.php';
require_once __DIR__ . '/includes/shortcode.php';
