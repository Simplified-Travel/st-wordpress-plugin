<?php
/**
 * Turns the saved settings and a shortcode's attributes into the widget's data-* attributes.
 * No WordPress calls in here, so tests/attributes-test.php runs with plain PHP.
 *
 * @package SimplifiedTravel
 */

if ( ! defined( 'ABSPATH' ) && ! defined( 'ST_TESTING' ) ) {
	exit;
}

/** Setting key => the widget's attribute. Settings the shortcode can also set are in st_shortcode_keys(). */
function st_attribute_map() {
	return array(
		'api_url'           => 'data-api-url',
		'planner'           => 'data-planner',
		'plan_id'           => 'data-plan-id',
		'flow'              => 'data-flow',
		'locale'            => 'data-locale',
		'max_days'          => 'data-max-days',
		'supabase_url'      => 'data-supabase-url',
		'supabase_key'      => 'data-supabase-key',
		'realtime_url'      => 'data-realtime-url',
		'google_key'        => 'data-google-key',
		'google_maps_key'   => 'data-google-maps-key',
		'google_photos_key' => 'data-google-photos-key',
	);
}

/** What a shortcode may override. Keys and URLs are site-wide settings only. */
function st_shortcode_keys() {
	return array( 'mode', 'planner', 'plan_id', 'flow', 'locale', 'max_days' );
}

/**
 * @param array $settings Saved settings.
 * @param array $atts     Shortcode attributes (only st_shortcode_keys() are read).
 * @return array<string,string> attribute name => value, empty values left out.
 */
function st_build_attributes( array $settings, array $atts ) {
	$values = $settings;
	foreach ( st_shortcode_keys() as $key ) {
		if ( isset( $atts[ $key ] ) && '' !== trim( (string) $atts[ $key ] ) ) {
			$values[ $key ] = trim( (string) $atts[ $key ] );
		}
	}

	// A plan id means "show this plan"; otherwise it is the plan builder.
	$mode = isset( $values['mode'] ) && '' !== $values['mode'] ? $values['mode'] : 'kiosk';
	if ( ! empty( $values['plan_id'] ) ) {
		$mode = 'plan';
	}

	$out = array();
	if ( 'kiosk' === $mode ) {
		$out['data-mode'] = 'kiosk';
	}
	foreach ( st_attribute_map() as $key => $attribute ) {
		if ( isset( $values[ $key ] ) && '' !== trim( (string) $values[ $key ] ) ) {
			$out[ $attribute ] = trim( (string) $values[ $key ] );
		}
	}
	return $out;
}
