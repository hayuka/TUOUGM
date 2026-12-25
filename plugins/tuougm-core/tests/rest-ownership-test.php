<?php
// Exercise the real preflight in separate CLI processes without WordPress.
if ( 'cli' !== PHP_SAPI || defined( 'ABSPATH' ) ) { exit; }
$scenario = $argv[1] ?? '';
if ( ! in_array( $scenario, array( 'valid', 'acf', 'missing', 'collision', 'hook', 'renderer', 'header-hook', 'acf-field', 'late', 'initialized' ), true ) ) { exit( 2 ); }
define( 'ABSPATH', __DIR__ . '/' );
define( 'TUOUGM_CORE_CONTRACT_MAJOR', 1 );
define( 'TUOUGM_CORE_CONTRACT_MINOR', 0 );
foreach ( array( 'content', 'music', 'membership', 'rest' ) as $domain ) {
    if ( 'missing' === $scenario && 'rest' === $domain ) { continue; }
    require dirname( __DIR__ ) . '/includes/' . $domain . '.php';
    define( 'TUOUGM_CORE_' . strtoupper( $domain ) . '_LOADED', true );
}
if ( 'acf' !== $scenario ) { function get_field( ...$args ) { return false; } }
if ( ! in_array( $scenario, array( 'acf', 'acf-field' ), true ) ) { function get_field_object( ...$args ) { return false; } }
if ( 'collision' === $scenario ) { function tuougm_music_track_detail() {} }
function did_action( $hook ) { return 'late' === $GLOBALS['scenario'] && 'init' === $hook
    || 'initialized' === $GLOBALS['scenario'] && 'rest_api_init' === $hook ? 1 : 0; }
function has_action( $hook, $callback ) { return 'hook' === $GLOBALS['scenario'] && 'rest_api_init' === $hook ? 10 : false; }
function has_filter( $hook, $callback = null ) {
    return ( 'renderer' === $GLOBALS['scenario'] && 'tuougm_core_track_detail_renderer' === $hook )
        || ( 'header-hook' === $GLOBALS['scenario'] && 'rest_pre_serve_request' === $hook ) ? 10 : false;
}
function post_type_exists( $name ) { return false; }
function taxonomy_exists( $name ) { return false; }
function add_action( $hook, $callback, $priority = 10 ) { $GLOBALS['installed'][] = array( $hook, $callback, $priority ); }
require dirname( __DIR__ ) . '/includes/ownership.php';
$handshake = \TUOUGM\Core\Foundation::handshake();
$domains = array( 'content', 'membership', 'music', 'rest' );
$claim = $handshake->claim( $domains, 1, 0, 'fixture' );
if ( 'valid' === $scenario ) {
    $before = $GLOBALS['installed'];
    if ( ! $claim['ok'] || ! function_exists( 'tuougm_core_render_track_detail' )
        || count( array_filter( $before, static fn( $h ) => 'rest_api_init' === $h[0] ) ) !== 1
        || $claim !== $handshake->claim( $domains, 1, 0, 'fixture' ) || $before !== $GLOBALS['installed'] ) {
        throw new RuntimeException( 'Invalid accepted ownership' );
    }
} elseif ( $claim['ok'] || function_exists( 'tuougm_core_render_track_detail' )
    || function_exists( 'tuougm_get_album_data' ) || ! empty( $GLOBALS['installed'] ) ) {
    throw new RuntimeException( 'Rejected claim installed partial ownership' );
}
echo "REST ownership fixture passed.\n";
