<?php
/**
 * Removes the saved settings when the plugin is deleted.
 *
 * @package SimplifiedTravel
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'st_settings' );
