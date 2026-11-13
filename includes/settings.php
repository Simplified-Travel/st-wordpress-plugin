<?php
/**
 * Settings page: Settings > Simplified Travel.
 *
 * @package SimplifiedTravel
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Field => array( label, type, help ). */
function st_fields() {
	return array(
		'api_url'           => array( __( 'API URL', 'simplified-travel' ), 'url', __( 'The platform\'s address, for example https://api.example.com.', 'simplified-travel' ) ),
		'planner'           => array( __( 'Planner', 'simplified-travel' ), 'text', __( 'The planner\'s context. A shortcode can override it with planner="...".', 'simplified-travel' ) ),
		'supabase_url'      => array( __( 'Supabase URL', 'simplified-travel' ), 'url', __( 'Signs each visitor in anonymously so they can build a plan.', 'simplified-travel' ) ),
		'supabase_key'      => array( __( 'Supabase public key', 'simplified-travel' ), 'text', __( 'The project\'s public (anon) key. It is meant to be in the page; never paste a secret key.', 'simplified-travel' ) ),
		'realtime_url'      => array( __( 'Realtime URL', 'simplified-travel' ), 'url', __( 'Optional. Lets a plan appear as it is generated; without it the page waits for the finished plan.', 'simplified-travel' ) ),
		'google_key'        => array( __( 'Google key', 'simplified-travel' ), 'text', __( 'Optional. Your own Google key for maps and photos, billed to your Google account. Restrict it to your website in Google\'s console.', 'simplified-travel' ) ),
		'google_maps_key'   => array( __( 'Google maps key', 'simplified-travel' ), 'text', __( 'Optional. Use instead of the Google key for maps only.', 'simplified-travel' ) ),
		'google_photos_key' => array( __( 'Google photos key', 'simplified-travel' ), 'text', __( 'Optional. Use instead of the Google key for photos only.', 'simplified-travel' ) ),
		'flow'              => array( __( 'Flow', 'simplified-travel' ), 'select', __( 'Survey is one form; conversation asks a few questions, then chats. Default follows the planner.', 'simplified-travel' ) ),
		'max_days'          => array( __( 'Longest trip (days)', 'simplified-travel' ), 'number', __( 'Optional. The longest trip the form accepts.', 'simplified-travel' ) ),
	);
}

/** Clean what was submitted. Only known fields are kept. */
function st_sanitize_settings( $input ) {
	$input = is_array( $input ) ? $input : array();
	$clean = array();
	foreach ( st_fields() as $key => $field ) {
		$value = isset( $input[ $key ] ) ? trim( wp_unslash( (string) $input[ $key ] ) ) : '';
		switch ( $field[1] ) {
			case 'url':
				// The realtime address is wss://, which esc_url_raw allows only when asked.
				$value = '' === $value ? '' : esc_url_raw( $value, array( 'http', 'https', 'ws', 'wss' ) );
				break;
			case 'number':
				$value = '' === $value ? '' : (string) max( 1, min( 60, (int) $value ) );
				break;
			case 'select':
				$value = in_array( $value, array( 'survey', 'conversation' ), true ) ? $value : '';
				break;
			default:
				$value = sanitize_text_field( $value );
		}
		$clean[ $key ] = $value;
	}
	return $clean;
}

add_action(
	'admin_init',
	function () {
		register_setting(
			'st_settings_group',
			ST_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => 'st_sanitize_settings',
				'default'           => array(),
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		add_options_page(
			__( 'Simplified Travel', 'simplified-travel' ),
			__( 'Simplified Travel', 'simplified-travel' ),
			'manage_options',
			'simplified-travel',
			'st_render_settings_page'
		);
	}
);

function st_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings = get_option( ST_OPTION, array() );
	echo '<div class="wrap"><h1>' . esc_html__( 'Simplified Travel', 'simplified-travel' ) . '</h1>';
	echo '<p>' . esc_html__( 'Add the plan builder to a page with the shortcode', 'simplified-travel' ) . ' <code>[simplified_travel]</code>.</p>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'st_settings_group' );
	echo '<table class="form-table" role="presentation">';
	foreach ( st_fields() as $key => $field ) {
		$id    = 'st_' . $key;
		$name  = ST_OPTION . '[' . $key . ']';
		$value = isset( $settings[ $key ] ) ? (string) $settings[ $key ] : '';
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field[0] ) . '</label></th><td>';
		if ( 'select' === $field[1] ) {
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
			foreach ( array( '' => __( 'Planner default', 'simplified-travel' ), 'survey' => __( 'Survey', 'simplified-travel' ), 'conversation' => __( 'Conversation', 'simplified-travel' ) ) as $option => $label ) {
				echo '<option value="' . esc_attr( $option ) . '"' . selected( $value, $option, false ) . '>' . esc_html( $label ) . '</option>';
			}
			echo '</select>';
		} else {
			$type = 'number' === $field[1] ? 'number' : 'text';
			echo '<input class="regular-text" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" type="' . esc_attr( $type ) . '" value="' . esc_attr( $value ) . '" autocomplete="off" />';
		}
		echo '<p class="description">' . esc_html( $field[2] ) . '</p></td></tr>';
	}
	echo '</table>';
	submit_button();
	echo '</form></div>';
}

add_filter(
	'plugin_action_links_' . plugin_basename( ST_PLUGIN_FILE ),
	function ( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=simplified-travel' ) ) . '">' . esc_html__( 'Settings', 'simplified-travel' ) . '</a>' );
		return $links;
	}
);
