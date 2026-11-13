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
			'simplified-travel',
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
		if ( 'simplified-travel' !== $handle ) {
			return $tag;
		}
		return str_replace( '<script ', '<script data-cfasync="false" data-no-optimize="1" data-no-defer="1" data-no-minify="1" nowprocket ', $tag );
	},
	10,
	2
);

function st_shortcode( $atts ) {
	$atts       = shortcode_atts( array_fill_keys( st_shortcode_keys(), '' ), is_array( $atts ) ? $atts : array(), 'simplified_travel' );
	$attributes = st_build_attributes( (array) get_option( ST_OPTION, array() ), $atts );

	wp_enqueue_script( 'simplified-travel' );

	$html = '<div data-st-plan';
	foreach ( $attributes as $name => $value ) {
		$html .= ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
	}
	return $html . '></div>';
}
add_shortcode( 'simplified_travel', 'st_shortcode' );
