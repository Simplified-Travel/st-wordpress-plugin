<?php
// Run: php tests/attributes-test.php
define( 'ST_TESTING', true );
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

$settings = array( 'api_url' => 'https://api.example.com', 'planner' => 'leif', 'google_key' => 'KEY', 'flow' => '' );

check( 'builder by default', st_build_attributes( $settings, array() ), array(
	'data-mode' => 'kiosk', 'data-api-url' => 'https://api.example.com', 'data-planner' => 'leif', 'data-google-key' => 'KEY',
) );
check( 'shortcode overrides planner and flow', st_build_attributes( $settings, array( 'planner' => 'other', 'flow' => 'conversation' ) )['data-planner'], 'other' );
check( 'a plan id shows that plan, not the builder', isset( st_build_attributes( $settings, array( 'plan_id' => 'abc' ) )['data-mode'] ), false );
check( 'plan id passed on', st_build_attributes( $settings, array( 'plan_id' => 'abc' ) )['data-plan-id'], 'abc' );
check( 'keys cannot be set from a shortcode', st_build_attributes( $settings, array( 'google_key' => 'EVIL' ) )['data-google-key'], 'KEY' );
check( 'empty values left out', array_key_exists( 'data-flow', st_build_attributes( $settings, array() ) ), false );

exit( $failures ? 1 : 0 );
