<?php
// Compare the Core and standalone theme fallback policies without a database.
if ( 'cli' !== PHP_SAPI || defined( 'ABSPATH' ) ) { exit; }
define( 'ABSPATH', __DIR__ . '/' );
function get_field_object( $name, $id, $format = false, $load = false ) { return $GLOBALS['definition']; }
function metadata_exists( $type, $id, $key ) { return $GLOBALS['exists']; }
function get_post_meta( $id, $key, $single ) { return $GLOBALS['value']; }
function get_field( $name, $id, $format = true ) { return $GLOBALS['value']; }
function is_user_logged_in() { return $GLOBALS['logged']; }
function get_current_user_id() { return 1; }
function get_user_meta( $id, $key, $single ) { return $GLOBALS['value']; }
function check_policy( $ok, $message ) { if ( ! $ok ) { throw new RuntimeException( $message ); } }
require dirname( __DIR__ ) . '/includes/music.php';
require dirname( __DIR__ ) . '/includes/membership.php';
require dirname( __DIR__, 3 ) . '/themes/TUOUGM5pjax/inc/music-data.php';
// The theme's membership fallback declares other globals, so test its scalar rule separately via HTTP.
$definition = array( 'type' => 'select', 'choices' => array( 0 => 'public', 1 => 'member', 2 => 'supporter', 3 => 'premium' ), 'required' => true, 'default_value' => 0 );
$exists = true;
foreach ( array( 0, 1, 2, 3, '0', '1', '2', '3', '', null, false, true, -1, 4, '04', '1.5', 1.5, '1e2', '3x', '999999999999999999999999', array( 3 ), new stdClass() ) as $value ) {
    $expected = in_array( $value, array( 0, 1, 2, 3, '0', '1', '2', '3' ), true ) ? (int) $value : null;
    check_policy( \TUOUGM\Core\Music\public_level_value( 1 ) === $expected, 'Core album value' );
    check_policy( tuougm_legacy_required_level( 1 ) === $expected, 'Legacy album value' );
    $logged = true;
    check_policy( \TUOUGM\Core\Membership\tuougm_player_access_level() === ( $expected ?? 0 ), 'User value' );
    $logged = false;
    check_policy( \TUOUGM\Core\Membership\tuougm_player_access_level() === 0, 'Guest' );
}
$exists = false; $value = false;
check_policy( null === \TUOUGM\Core\Music\public_level_value( 1 ) && null === tuougm_legacy_required_level( 1 ), 'Required missing' );
$definition['required'] = false;
check_policy( 0 === \TUOUGM\Core\Music\public_level_value( 1 ) && 0 === tuougm_legacy_required_level( 1 ), 'Conclusive optional default' );
$definition['default_value'] = 3;
check_policy( null === \TUOUGM\Core\Music\public_level_value( 1 ) && null === tuougm_legacy_required_level( 1 ), 'Ambiguous default' );
$definition = false;
check_policy( null === \TUOUGM\Core\Music\public_level_value( 1 ) && null === tuougm_legacy_required_level( 1 ), 'Missing definition' );
echo "Music access policy fixtures passed.\n";
