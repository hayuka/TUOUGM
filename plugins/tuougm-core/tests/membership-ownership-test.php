<?php
// Isolated ownership fixture. Run once per scenario in a separate CLI process.
if ( 'cli' !== PHP_SAPI || defined( 'ABSPATH' ) ) { exit; }
$scenario = $argv[1] ?? 'valid';
if ( ! in_array( $scenario, array( 'valid', 'late', 'hook', 'collision', 'missing' ), true ) ) { exit( 2 ); }
define( 'ABSPATH', __DIR__ . '/' );
define( 'TUOUGM_CORE_CONTRACT_MAJOR', 1 );
define( 'TUOUGM_CORE_CONTRACT_MINOR', 0 );
if ( 'missing' !== $scenario ) {
    require dirname( __DIR__ ) . '/includes/membership.php';
    define( 'TUOUGM_CORE_MEMBERSHIP_LOADED', true );
}
function did_action( $hook ) { return 'late' === $GLOBALS['scenario'] && 'init' === $hook ? 1 : 0; }
function has_action( $hook, $callback ) {
    return 'hook' === $GLOBALS['scenario'] && 'personal_options_update' === $hook ? 10 : false;
}
function add_action( ...$args ) { throw new RuntimeException( 'Membership must not bind hooks' ); }
if ( 'collision' === $scenario ) {
    function tuougm_get_level() { return 0; }
}
require dirname( __DIR__ ) . '/includes/ownership.php';
$handshake = \TUOUGM\Core\Foundation::handshake();
$claim = $handshake->claim( array( 'membership' ), 1, 0, 'fixture' );
if ( 'valid' === $scenario ) {
    if ( ! $claim['ok'] || ! function_exists( 'tuougm_save_user_levels' )
        || $claim !== $handshake->claim( array( 'membership' ), 1, 0, 'fixture' ) ) {
        throw new RuntimeException( 'Independent membership claim failed' );
    }
} elseif ( $claim['ok'] || function_exists( 'tuougm_save_user_levels' ) ) {
    throw new RuntimeException( 'Rejected membership claim installed interfaces' );
}
echo "Membership ownership fixture passed.\n";
