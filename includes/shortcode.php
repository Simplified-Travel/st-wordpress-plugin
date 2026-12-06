<?php
/**
 * The [simplified_travel] shortcode and the widget script.
 *
 * @package SimplifiedTravel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'wp_enqueue_scripts',
	function () {
		// Registered here, printed only on a page that uses the shortcode (see st_shortcode()).
		// A classic script: the widget is not a module, which optimisers break. The version is the widget's
		// own file time, so a new widget file is never served from an old cache.
		$file = plugin_dir_path( ST_PLUGIN_FILE ) . 'assets/plan-widget.js';
		wp_register_script(
			'simplified-travel-planner',
			plugins_url( 'assets/plan-widget.js', ST_PLUGIN_FILE ),
			array(),
			ST_VERSION . '.' . ( file_exists( $file ) ? filemtime( $file ) : 0 ),
			true
		);
	}
);

// Ask the common optimisers to leave the widget script alone.
add_filter(
	'script_loader_tag',
	function ( $tag, $handle ) {
		if ( 'simplified-travel-planner' !== $handle ) {
			return $tag;
		}
		return str_replace( '<script ', '<script data-cfasync="false" data-no-optimize="1" data-no-defer="1" data-no-minify="1" nowprocket ', $tag );
	},
	10,
	2
);

function st_shortcode( $atts ) {
	$atts       = shortcode_atts( array_fill_keys( st_shortcode_keys(), '' ), is_array( $atts ) ? $atts : array(), 'simplified_travel' );
	$settings   = (array) get_option( ST_OPTION, array() );
	$attributes = st_build_attributes( $settings, $atts, defined( 'ST_API_URL' ) ? ST_API_URL : '' );

	wp_enqueue_script( 'simplified-travel-planner' );

	// While pointed at the test environment, say so on the page, so it is not left on by accident.
	$html = '';
	if ( 'development' === st_environment_name( $settings ) ) {
		$html .= '<p class="st-test-environment" role="status" style="margin:0 0 8px;font-size:14px;color:#8a4b00">' . esc_html__( 'Simplified Travel test environment', 'simplified-travel-planner' ) . '</p>';
	}
	$html .= '<div data-st-plan';
	foreach ( $attributes as $name => $value ) {
		$html .= ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
	}
	return $html . '></div>';
}
add_shortcode( 'simplified_travel', 'st_shortcode' );
