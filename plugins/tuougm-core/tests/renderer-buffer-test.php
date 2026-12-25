<?php
// Exercise the actual theme callback and Core response with isolated WordPress stubs.
if ( 'cli' !== PHP_SAPI || defined( 'ABSPATH' ) ) { exit; }
class WP_Error {
    public function __construct( public $code, public $message, public $data = array() ) {}
    public function get_error_code() { return $this->code; }
    public function get_error_message() { return $this->message; }
}
class WP_REST_Response {
    public array $headers = array();
    public function __construct( public $data, public $status = 200 ) {}
    public function header( $key, $value ) { $this->headers[$key] = $value; }
}
class WP_REST_Request extends ArrayObject {}
function add_filter( $name, $callback ) { $GLOBALS['filter'] = $callback; }
function apply_filters( $name, $default ) {
    return isset( $GLOBALS['filter'] ) ? ( $GLOBALS['filter'] )( $default ) : $default;
}
function get_template_part( ...$args ) {
    ++$GLOBALS['calls'];
    switch ( $GLOBALS['mode'] ) {
        case 'before': throw new RuntimeException( 'private exception' );
        case 'partial': echo 'PARTIAL_PRIVATE'; throw new RuntimeException( 'private exception' );
        case 'nested':
            echo 'PARTIAL_PRIVATE';
            ob_start(); echo 'NESTED_PRIVATE';
            ob_start(); echo 'INNER_PRIVATE';
            throw new RuntimeException( 'private exception' );
        case 'missing': return false;
        default: echo '<p>Successful rendering</p>'; return 'template';
    }
}
function is_wp_error( $v ) { return $v instanceof WP_Error; }
function rest_convert_error_to_response( $e ) {
    return new WP_REST_Response( array( 'code' => $e->code, 'message' => $e->message, 'data' => $e->data ), $e->data['status'] );
}
function tuougm_get_track_data( $id ) { return array( 'id' => (string) $id, 'title' => 'Track', 'title_en' => 'Track EN' ); }
function tuougm_player_access_level() { return $GLOBALS['level']; }
function get_post( $id ) { return (object) array( 'post_type' => 'music_album', 'post_status' => 'publish', 'post_password' => '' ); }
function get_field( $key, $id ) { return match ( $key ) { 'required_level' => 2, 'album_tracks' => array( 11 ), default => '' }; }
function get_the_title( $id ) { return 'Album'; }
function get_the_post_thumbnail_url( $id, $size ) { return false; }
function tuougm_get_track_language_url( $id, $locale ) { return '/track/'; }
function verify_buffer( $ok, $message ) { if ( ! $ok ) { throw new RuntimeException( $message ); } }

function get_field_object( $name, $id, $format = false, $load = false ) {
    return array( 'type' => 'select', 'choices' => array( 0 => 'public' ), 'required' => true );
}
function metadata_exists( $type, $id, $key ) { return true; }
function get_post_meta( $id, $key, $single ) { return 2; }
require dirname( __DIR__ ) . '/includes/music.php';
require dirname( __DIR__ ) . '/includes/rest.php';
$theme = file_get_contents( dirname( __DIR__, 3 ) . '/themes/TUOUGM5pjax/functions.php' );
$start = strpos( $theme, 'if ( $tuougm_core_membership_claimed ) {' );
$end = strpos( $theme, 'if ( ! $tuougm_core_membership_claimed )', $start );
verify_buffer( false !== $start && false !== $end, 'Theme renderer not found' );
$tuougm_core_membership_claimed = true;
eval( substr( $theme, $start, $end - $start ) );
$theme_filter = $GLOBALS['filter'];
$request = new WP_REST_Request( array( 'track_id' => 11, 'album_id' => 10, 'locale' => 'en_US' ) );
foreach ( array( 'success', 'before', 'partial', 'nested', 'missing', 'invalid', 'no_renderer', 'not_found' ) as $mode ) {
    $GLOBALS['mode'] = $mode;
    $GLOBALS['calls'] = 0;
    $GLOBALS['level'] = 'not_found' === $mode ? 0 : 2;
    $GLOBALS['filter'] = $theme_filter;
    if ( 'invalid' === $mode ) { $GLOBALS['filter'] = static fn() => 'invalid'; }
    if ( 'no_renderer' === $mode ) { unset( $GLOBALS['filter'] ); }
    ob_start(); echo 'parent';
    ob_start(); echo 'existing';
    $initial = ob_get_level();
    $response = \TUOUGM\Core\Rest\detail_response( $request );
    verify_buffer( $initial === ob_get_level(), 'Buffer level changed' );
    verify_buffer( 'existing' === ob_get_clean(), 'Existing buffer altered' );
    verify_buffer( 'parent' === ob_get_clean(), 'Parent buffer altered' );
    verify_buffer( 'private, no-store, max-age=0' === $response->headers['Cache-Control'], 'Cache policy' );
    if ( 'success' === $mode ) {
        verify_buffer( 200 === $response->status && '<p>Successful rendering</p>' === $response->data['html'], 'Successful output' );
    } elseif ( 'not_found' === $mode ) {
        verify_buffer( 404 === $response->status && 0 === $GLOBALS['calls'], 'Authorization before rendering' );
    } else {
        $json = json_encode( $response->data );
        verify_buffer( 503 === $response->status && ! str_contains( $json, 'PRIVATE' )
            && ! str_contains( $json, 'exception' ), 'Failure response disclosure' );
    }
}
echo "Renderer buffer regression fixtures passed.\n";
