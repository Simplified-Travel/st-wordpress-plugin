<?php
// Run: php tests/wordpress-stubs-test.php
// Exercises the shortcode and settings cleaning with small stand-ins for the WordPress functions they call.
// This is not WordPress: it proves our logic, not the integration (the settings page, enqueueing).
define( 'ABSPATH', __DIR__ );
$GLOBALS['hooks']    = array();
$GLOBALS['enqueued'] = array();
$GLOBALS['option']   = array();
function add_action( $n, $cb ) { $GLOBALS['hooks'][ $n ][] = $cb; }
function add_filter( $n, $cb ) { $GLOBALS['hooks'][ $n ][] = $cb; }
function add_shortcode( $n, $cb ) { $GLOBALS['hooks']['shortcode'][ $n ] = $cb; }
function register_setting() {}
function add_options_page( $t, $m, $c, $slug ) { $GLOBALS['menu_slug'] = $slug; }
function admin_url( $p ) { return 'http://example.test/wp-admin/' . $p; }
function plugin_basename( $f ) { return basename( $f ); }
function __( $s ) { return $s; }
function esc_html__( $s ) { return $s; }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_url( $s ) { return $s; }
function esc_url_raw( $u, $p = array() ) { $s = parse_url( $u, PHP_URL_SCHEME ); return in_array( $s, $p, true ) ? $u : ''; }
function sanitize_text_field( $s ) { return trim( strip_tags( $s ) ); }
function wp_unslash( $s ) { return $s; }
function get_option( $n, $d = false ) { return $GLOBALS['option'][ $n ] ?? $d; }
function shortcode_atts( $pairs, $atts ) { return array_merge( $pairs, array_intersect_key( $atts, $pairs ) ); }
function esc_attr__( $s ) { return $s; }
function esc_textarea( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function wp_json_encode( $v ) { return json_encode( $v ); }
function plugins_url( $p, $f ) { return 'http://example.test/wp-content/plugins/simplified-travel-planner/' . $p; }
function current_user_can() { return true; }
function settings_fields() {}
function submit_button() {}
function selected( $a, $b, $echo = true ) { return (string) $a === (string) $b ? ' selected' : ''; }
function wp_enqueue_script( $h ) { $GLOBALS['enqueued'][] = $h; }

define( 'ST_PLUGIN_FILE', __DIR__ . '/../simplified-travel-planner.php' );
define( 'ST_OPTION', 'st_settings' );
define( 'ST_VERSION', '0.1.0' );
require __DIR__ . '/../includes/environments.php';
require __DIR__ . '/../includes/attributes.php';
require __DIR__ . '/../includes/settings.php';
require __DIR__ . '/../includes/design.php';
require __DIR__ . '/../includes/shortcode.php';

$fail = 0;
function expect( $name, $ok ) { global $fail; echo ( $ok ? 'ok   ' : 'FAIL ' ) . $name . "\n"; $fail += $ok ? 0 : 1; }

$GLOBALS['option']['st_settings'] = array( 'google_key' => 'a"b<c' );
$html = st_shortcode( array( 'planner' => 'x"><script>' ) );
expect( 'builder element', 0 === strpos( $html, '<div data-st-plan data-mode="kiosk"' ) );
expect( 'attribute values are escaped', false === strpos( $html, '<script>' ) && false !== strpos( $html, '&quot;' ) );
expect( 'script enqueued on use', array( 'simplified-travel-planner' ) === $GLOBALS['enqueued'] );

$clean = st_sanitize_settings( array(
	'api_url' => 'https://evil.example', 'environment' => 'staging', 'realtime_url' => 'wss://rt.example.com',
	'max_days' => '999', 'flow' => 'evil', 'planner' => ' <b>leif</b> ', 'unknown' => 'x',
) );
expect( 'api and realtime addresses are no longer settings', ! isset( $clean['api_url'] ) && ! isset( $clean['realtime_url'] ) );
expect( 'unknown environment becomes production', 'production' === $clean['environment'] );
expect( 'development kept', 'development' === st_sanitize_settings( array( 'environment' => 'development' ) )['environment'] );
expect( 'max days capped', '60' === $clean['max_days'] );
expect( 'flow limited to known values', '' === $clean['flow'] );
expect( 'text cleaned', 'leif' === $clean['planner'] );
expect( 'unknown fields dropped', ! isset( $clean['unknown'] ) );
$GLOBALS['option']['st_settings'] = array( 'environment' => 'development' );
$dev = st_shortcode( array() );
expect( 'test notice shown on development', false !== strpos( $dev, 'st-test-environment' ) && false !== strpos( $dev, 'api.development.simplified.travel' ) );
expect( 'no notice on production', false === strpos( $html, 'st-test-environment' ) );
$tag = $GLOBALS['hooks']['script_loader_tag'][0]( '<script src="x"></script>', 'simplified-travel-planner' );
expect( 'optimiser opt-out on our script only', false !== strpos( $tag, 'data-no-optimize' ) && '<script src="y">' === $GLOBALS['hooks']['script_loader_tag'][0]( '<script src="y">', 'other' ) );
// The Settings link on the Plugins list must open the page the plugin registered (a mismatch gives "not allowed to access this page").
foreach ( $GLOBALS['hooks']['admin_menu'] as $cb ) { $cb(); }
$links = $GLOBALS['hooks']['plugin_action_links_simplified-travel-planner.php'][0]( array() );
expect( 'settings link points at the registered settings page', isset( $GLOBALS['menu_slug'] ) && false !== strpos( $links[0], 'page=' . $GLOBALS['menu_slug'] . '"' ) );
// The Design tab points the assistant at a guide that exists, and the settings page offers the tab.
expect( 'the design guide ships with the plugin', is_file( st_design_guide_path() ) );
expect( 'starter text names the guide', false !== strpos( st_design_prompt(), st_design_guide_path() ) );
ob_start(); st_render_design_tab(); $tab = ob_get_clean();
expect( 'design tab has the starter text, copy button and download', false !== strpos( $tab, 'st-design-prompt' ) && false !== strpos( $tab, 'st-copy-prompt' ) && false !== strpos( $tab, 'PLANNER-DESIGN-GUIDE.md' ) );
$_GET['tab'] = 'design'; ob_start(); st_render_settings_page(); $page = ob_get_clean();
expect( 'settings page shows the design tab on request, without the form', false !== strpos( $page, 'nav-tab-active' ) && false !== strpos( $page, 'st-design-prompt' ) && false === strpos( $page, 'options.php' ) );
unset( $_GET['tab'] ); ob_start(); st_render_settings_page(); $page = ob_get_clean();
expect( 'settings tab keeps the form and hides Flow', false !== strpos( $page, 'options.php' ) && false === strpos( $page, 'st_flow' ) );
exit( $fail ? 1 : 0 );
