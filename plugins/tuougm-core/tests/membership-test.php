<?php
// Isolated policy fixtures. No WordPress or database writes are performed.
if ( 'cli' !== PHP_SAPI || defined( 'ABSPATH' ) ) { exit; }

function fixture_call( $name, ...$args ) {
    $state =& $GLOBALS['fixture_state'];
    if ( 'time' === $name ) { return 1000; }
    if ( 'is_user_logged_in' === $name ) { return $state['logged']; }
    if ( 'get_current_user_id' === $name ) { return 42; }
    if ( 'current_user_can' === $name ) { return 'manage_options' === $args[0] && $state['admin']; }
    if ( 'get_user_meta' === $name ) { return $state['meta'][ $args[1] ] ?? ''; }
    if ( 'update_user_meta' === $name ) {
        $state['events'][] = array( 'meta', $args[0], $args[1], $args[2] );
        $state['meta'][ $args[1] ] = $args[2];
        return true;
    }
    if ( 'setcookie' === $name ) {
        $state['events'][] = array_merge( array( 'cookie' ), $args );
        return true;
    }
    throw new RuntimeException( 'Unexpected fixture operation' );
}

foreach ( array( 'TUOUGM\\Core\\Membership', 'FixtureLegacy' ) as $ns ) {
    $code = 'namespace ' . $ns . ';';
    foreach ( array( 'time', 'is_user_logged_in', 'get_current_user_id', 'current_user_can', 'get_user_meta', 'update_user_meta', 'setcookie' ) as $name ) {
        $code .= 'function ' . $name . '(...$args) { return \\fixture_call(' . var_export( $name, true ) . ', ...$args); }';
    }
    eval( $code );
}
require dirname( __DIR__ ) . '/includes/membership.php';
$legacy = file_get_contents( dirname( __DIR__, 3 ) . '/themes/TUOUGM5pjax/inc/membership-legacy.php' );
if ( false === $legacy ) { throw new RuntimeException( 'Missing legacy fixture' ); }
eval( 'namespace FixtureLegacy;' . substr( $legacy, 5 ) );

function run_case( $namespace, $case ) {
    global $fixture_state;
    $fixture_state = array(
        'logged' => $case['logged'], 'admin' => $case['admin'] ?? false,
        'meta' => $case['meta'] ?? array(), 'events' => array(),
    );
    $_COOKIE = $case['cookie'] ?? array();
    $_POST = $case['post'] ?? array();
    $call = static function ( $name, ...$args ) use ( $namespace ) {
        return ( $namespace . '\\' . $name )( ...$args );
    };
    $results = array( $call( 'tuougm_get_level' ), $call( 'tuougm_get_membership_level' ), $call( 'tuougm_player_access_level' ) );
    if ( isset( $case['submit'] ) ) {
        $results[] = $call( 'tuougm_process_access_code', $case['submit'], array( 'fixture-a' => 1, 'fixture-b' => 4 ), $results[0] );
    }
    if ( ! empty( $case['save'] ) ) {
        $before = count( $fixture_state['events'] );
        $call( 'tuougm_save_user_levels', 42 );
        if ( empty( $case['admin'] ) && count( $fixture_state['events'] ) !== $before ) {
            throw new RuntimeException( 'Unauthorized save wrote metadata' );
        }
    }
    if ( ! empty( $case['register'] ) ) { $call( 'tuougm_initialize_registration_level', 42 ); }
    return array( $results, $fixture_state );
}
$cases = array(
    array( 'logged' => false ),
    array( 'logged' => false, 'cookie' => array( 'sin_level' => '3' ), 'submit' => 'fixture-a' ),
    array( 'logged' => false, 'cookie' => array( 'sin_level' => '-4' ), 'submit' => 'invalid' ),
    array( 'logged' => true ),
    array( 'logged' => true, 'cookie' => array( 'sin_level' => '0' ) ),
    array( 'logged' => true, 'cookie' => array( 'sin_level' => 'unexpected' ) ),
    array( 'logged' => true, 'meta' => array( 'sin_level' => '', 'membership_level' => '' ) ),
);
foreach ( array( 0, 1, 2, 3, 99, -4, 'unexpected' ) as $level ) {
    $cases[] = array( 'logged' => true, 'meta' => array( 'sin_level' => $level, 'membership_level' => $level ),
        'cookie' => array( 'sin_level' => '4' ), 'submit' => 'fixture-b' );
}
foreach ( array( false, true ) as $admin ) {
    foreach ( array( array(), array( 'sin_level' => '3', 'membership_level' => '2' ),
        array( 'sin_level' => 'unexpected', 'membership_level' => '-9' ) ) as $post ) {
        $cases[] = array( 'logged' => true, 'admin' => $admin, 'save' => true, 'post' => $post );
    }
}
$cases[] = array( 'logged' => true, 'meta' => array( 'sin_level' => 2 ), 'submit' => 'invalid' );
$cases[] = array( 'logged' => false, 'register' => true );
$cases[] = array( 'logged' => false, 'register' => true, 'cookie' => array( 'sin_level' => '0' ) );
foreach ( $cases as $case ) {
    $legacy_result = run_case( 'FixtureLegacy', $case );
    $core_result = run_case( 'TUOUGM\\Core\\Membership', $case );
    if ( $legacy_result !== $core_result ) { throw new RuntimeException( 'Membership parity failed' ); }
}
// Assert the legacy contract as well as implementation parity.
function expect_case( $condition, $label ) {
    if ( ! $condition ) { throw new RuntimeException( $label ); }
}
list( $values, $state ) = run_case( 'TUOUGM\\Core\\Membership', array( 'logged' => true ) );
expect_case( $values === array( 1, 0, 0 ) && $state['events'] === array( array( 'meta', 42, 'sin_level', 1 ) ), 'initialization default' );
list( $values, $state ) = run_case( 'TUOUGM\\Core\\Membership', array(
    'logged' => true, 'meta' => array( 'sin_level' => '2', 'membership_level' => '3' ), 'cookie' => array( 'sin_level' => '4' )
) );
expect_case( $values === array( 2, 3, 3 ) && empty( $state['events'] ), 'independent levels and precedence' );
list( $values, $state ) = run_case( 'TUOUGM\\Core\\Membership', array(
    'logged' => false, 'cookie' => array( 'sin_level' => '3' ), 'submit' => 'fixture-a'
) );
expect_case( $values[3] === array( 'unlocked' => 3, 'newLevel' => 1, 'success' => false, 'error' => false )
    && $state['events'] === array( array( 'cookie', 'sin_level', 3, 4600, '/' ) ), 'access code cannot lower level' );
list( $values, $state ) = run_case( 'TUOUGM\\Core\\Membership', array( 'logged' => false, 'submit' => 'invalid' ) );
expect_case( $values[3]['error'] && empty( $state['events'] ), 'invalid code has no writes' );
list( $values, $state ) = run_case( 'TUOUGM\\Core\\Membership', array(
    'logged' => true, 'admin' => true, 'meta' => array( 'sin_level' => 2 ), 'save' => true
) );
expect_case( $state['events'] === array( array( 'meta', 42, 'sin_level', 1 ), array( 'meta', 42, 'membership_level', 1 ) ), 'profile defaults' );

echo 'Membership policy and persistence fixtures passed (' . count( $cases ) . " cases).\n";
