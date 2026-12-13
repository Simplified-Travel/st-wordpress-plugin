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
		'environment'       => array( __( 'Environment', 'simplified-travel-planner' ), 'environment', __( 'Production is the live Simplified Travel service. Choose Development only to test; visitors will see a test notice while it is on.', 'simplified-travel-planner' ) ),
		'planner'           => array( __( 'Planner', 'simplified-travel-planner' ), 'text', __( 'The planner\'s context. A shortcode can override it with planner="...".', 'simplified-travel-planner' ) ),
		'google_key'        => array( __( 'Google key', 'simplified-travel-planner' ), 'text', __( 'Optional. Your own Google key for maps and photos, billed to your Google account. Restrict it to your website in Google\'s console.', 'simplified-travel-planner' ) ),
		'google_maps_key'   => array( __( 'Google maps key', 'simplified-travel-planner' ), 'text', __( 'Optional. A Google API key, used instead of the Google key for maps only. A Map ID goes in the Google Map ID field.', 'simplified-travel-planner' ) ),
		'google_map_id'     => array( __( 'Google Map ID', 'simplified-travel-planner' ), 'text', __( 'Optional. A Map ID from Google Cloud (Map Management), not a key. Used by a skin that draws interactive day maps; the widget\'s own static maps ignore it.', 'simplified-travel-planner' ) ),
		'google_photos_key' => array( __( 'Google photos key', 'simplified-travel-planner' ), 'text', __( 'Optional. Use instead of the Google key for photos only.', 'simplified-travel-planner' ) ),
		'flow'              => array( __( 'Flow', 'simplified-travel-planner' ), 'select', __( 'Survey is one form; conversation asks a few questions, then chats. Default follows the planner.', 'simplified-travel-planner' ) ),
		'max_days'          => array( __( 'Longest trip (days)', 'simplified-travel-planner' ), 'number', __( 'Optional. The longest trip the form accepts.', 'simplified-travel-planner' ) ),
	);
}

/**
 * Fields kept in the settings but not shown on the screen. Flow is hidden for now: clients should not change it.
 * Remove it from this list to show it again; a shortcode can still set flow="...".
 */
function st_hidden_fields() {
	return array( 'flow' );
}

/** Clean what was submitted. Only known fields are kept. */
function st_sanitize_settings( $input ) {
	$input = is_array( $input ) ? $input : array();
	$clean = array();
	foreach ( st_fields() as $key => $field ) {
		$value = isset( $input[ $key ] ) ? trim( wp_unslash( (string) $input[ $key ] ) ) : '';
		switch ( $field[1] ) {
			case 'environment':
				$value = array_key_exists( $value, st_environments() ) ? $value : 'production';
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
			__( 'Simplified Travel', 'simplified-travel-planner' ),
			__( 'Simplified Travel', 'simplified-travel-planner' ),
			'manage_options',
			'simplified-travel-planner',
			'st_render_settings_page'
		);
	}
);

function st_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings = get_option( ST_OPTION, array() );
	$tab = isset( $_GET['tab'] ) && 'design' === $_GET['tab'] ? 'design' : 'settings'; // phpcs:ignore WordPress.Security.NonceVerification
	$url = admin_url( 'options-general.php?page=simplified-travel-planner' );
	echo '<div class="wrap"><h1>' . esc_html__( 'Simplified Travel', 'simplified-travel-planner' ) . '</h1>';
	echo '<nav class="nav-tab-wrapper" aria-label="' . esc_attr__( 'Simplified Travel', 'simplified-travel-planner' ) . '">';
	echo '<a class="nav-tab' . ( 'settings' === $tab ? ' nav-tab-active' : '' ) . '" href="' . esc_url( $url ) . '"' . ( 'settings' === $tab ? ' aria-current="page"' : '' ) . '>' . esc_html__( 'Settings', 'simplified-travel-planner' ) . '</a>';
	echo '<a class="nav-tab' . ( 'design' === $tab ? ' nav-tab-active' : '' ) . '" href="' . esc_url( $url . '&tab=design' ) . '"' . ( 'design' === $tab ? ' aria-current="page"' : '' ) . '>' . esc_html__( 'Design', 'simplified-travel-planner' ) . '</a>';
	echo '</nav>';
	if ( 'design' === $tab ) {
		st_render_design_tab();
		echo '</div>';
		return;
	}
	echo '<p>' . esc_html__( 'Add the plan builder to a page with the shortcode', 'simplified-travel-planner' ) . ' <code>[simplified_travel]</code>.</p>';
	$api = st_environment( (array) $settings, defined( 'ST_API_URL' ) ? ST_API_URL : '' )['api_url'];
	if ( 'development' === st_environment_name( (array) $settings ) ) {
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'The plugin is pointed at the Simplified Travel development environment. Switch to Production before the site goes live.', 'simplified-travel-planner' ) . '</p></div>';
	}
	echo '<p>' . esc_html__( 'Talking to:', 'simplified-travel-planner' ) . ' <code>' . esc_html( $api ) . '</code></p>';
	echo '<form method="post" action="options.php">';
	settings_fields( 'st_settings_group' );
	echo '<table class="form-table" role="presentation">';
	foreach ( st_fields() as $key => $field ) {
		if ( in_array( $key, st_hidden_fields(), true ) ) {
			continue;
		}
		$id    = 'st_' . $key;
		$name  = ST_OPTION . '[' . $key . ']';
		$value = isset( $settings[ $key ] ) ? (string) $settings[ $key ] : '';
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field[0] ) . '</label></th><td>';
		if ( 'environment' === $field[1] ) {
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
			foreach ( array(
				'production'  => __( 'Production (live)', 'simplified-travel-planner' ),
				'development' => __( 'Development (testing)', 'simplified-travel-planner' ),
			) as $option => $label ) {
				echo '<option value="' . esc_attr( $option ) . '"' . selected( st_environment_name( $settings ), $option, false ) . '>' . esc_html( $label ) . '</option>';
			}
			echo '</select>';
		} elseif ( 'select' === $field[1] ) {
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
			foreach ( array( '' => __( 'Planner default', 'simplified-travel-planner' ), 'survey' => __( 'Survey', 'simplified-travel-planner' ), 'conversation' => __( 'Conversation', 'simplified-travel-planner' ) ) as $option => $label ) {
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
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=simplified-travel-planner' ) ) . '">' . esc_html__( 'Settings', 'simplified-travel-planner' ) . '</a>' );
		return $links;
	}
);
