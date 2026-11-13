<?php
/**
 * The Simplified Travel environments the plugin can point at. These are the same for every client, so they are
 * built in and not settings. All of it is public by design (the Supabase key is the publishable key and the realtime
 * app key is public), and it is printed into the page.
 *
 * @package SimplifiedTravel
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'ST_TESTING' ) ) {
	exit;
}

/**
 * api_url is the platform's origin (the widget adds /api/v1 and /broadcasting/auth itself).
 *
 * @return array<string,array<string,string>>
 */
function st_environments() {
	$shared = array(
		'supabase_url' => 'https://bugzuqvuqlwyyqrvrjif.supabase.co',
		'supabase_key' => 'sb_publishable_CmN8NirMUpePYR2wXmZO1A_TQtxwhKw',
		'realtime_url' => 'wss://realtime.simplified.travel:6001/app/eaPPxag89nwvCJ6oa4yepwxF?protocol=7&client=st-sdk',
	);
	return array(
		'production'  => array_merge( array( 'api_url' => 'https://api.simplified.travel' ), $shared ),
		'development' => array_merge( array( 'api_url' => 'https://api.development.simplified.travel' ), $shared ),
	);
}

/** The chosen environment's name; anything unknown is production. */
function st_environment_name( array $settings ) {
	$name = isset( $settings['environment'] ) ? (string) $settings['environment'] : '';
	return array_key_exists( $name, st_environments() ) ? $name : 'production';
}

/**
 * The environment's values. `$api_override` is for our own testing (the ST_API_URL constant in wp-config.php), not
 * a setting, so a client cannot aim the plugin at an arbitrary address from the settings page.
 */
function st_environment( array $settings, $api_override = '' ) {
	$environment = st_environments()[ st_environment_name( $settings ) ];
	if ( is_string( $api_override ) && '' !== trim( $api_override ) ) {
		$environment['api_url'] = rtrim( trim( $api_override ), '/' );
	}
	return $environment;
}
