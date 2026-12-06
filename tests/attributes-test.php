<?php
// Run: php tests/attributes-test.php
define( 'ST_TESTING', true );
require __DIR__ . '/../includes/environments.php';
require __DIR__ . '/../includes/attributes.php';

$failures = 0;
function check( $name, $actual, $expected ) {
	global $failures;
	if ( $actual !== $expected ) {
		++$failures;
		echo "FAIL $name\n  expected " . json_encode( $expected ) . "\n  got      " . json_encode( $actual ) . "\n";
	} else {
		echo "ok   $name\n";
	}
}

$settings = array( 'planner' => 'leif', 'google_key' => 'KEY', 'google_map_id' => 'MAPID', 'flow' => '' );
$prod      = st_environments()['production'];

check( 'builder by default', st_build_attributes( $settings, array() ), array(
	'data-mode' => 'kiosk', 'data-api-url' => 'https://api.simplified.travel', 'data-supabase-url' => $prod['supabase_url'],
	'data-supabase-key' => $prod['supabase_key'], 'data-realtime-url' => $prod['realtime_url'], 'data-planner' => 'leif', 'data-google-key' => 'KEY', 'data-google-map-id' => 'MAPID',
) );
check( 'production is the default and an unknown name', array( st_environment_name( array() ), st_environment_name( array( 'environment' => 'nope' ) ) ), array( 'production', 'production' ) );
check( 'development api address', st_build_attributes( array( 'environment' => 'development' ), array() )['data-api-url'], 'https://api.development.simplified.travel' );
check( 'supabase and realtime are the same in both', array( st_environments()['development']['supabase_url'], st_environments()['development']['realtime_url'] ), array( $prod['supabase_url'], $prod['realtime_url'] ) );
check( 'api override wins, trailing slash dropped', st_build_attributes( $settings, array(), 'http://localhost/' )['data-api-url'], 'http://localhost' );
check( 'a saved api_url setting is ignored', st_build_attributes( $settings + array( 'api_url' => 'https://evil.example' ), array() )['data-api-url'], 'https://api.simplified.travel' );
check( 'a shortcode cannot change the api address', st_build_attributes( $settings, array( 'api_url' => 'https://evil.example' ) )['data-api-url'], 'https://api.simplified.travel' );
check( 'a saved plan needs no sign-in values', array_key_exists( 'data-supabase-key', st_build_attributes( $settings, array( 'plan_id' => 'abc' ) ) ), false );
check( 'shortcode overrides planner and flow', st_build_attributes( $settings, array( 'planner' => 'other', 'flow' => 'conversation' ) )['data-planner'], 'other' );
check( 'a plan id shows that plan, not the builder', isset( st_build_attributes( $settings, array( 'plan_id' => 'abc' ) )['data-mode'] ), false );
check( 'plan id passed on', st_build_attributes( $settings, array( 'plan_id' => 'abc' ) )['data-plan-id'], 'abc' );
check( 'keys cannot be set from a shortcode', st_build_attributes( $settings, array( 'google_key' => 'EVIL' ) )['data-google-key'], 'KEY' );
check( 'the map id cannot be set from a shortcode', st_build_attributes( $settings, array( 'google_map_id' => 'EVIL' ) )['data-google-map-id'], 'MAPID' );
check( 'empty values left out', array_key_exists( 'data-flow', st_build_attributes( $settings, array() ) ), false );

exit( $failures ? 1 : 0 );
