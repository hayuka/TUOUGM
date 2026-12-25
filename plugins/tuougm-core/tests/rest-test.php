<?php
// Isolated REST contract fixtures. No WordPress database or network is used.
if ( 'cli' !== PHP_SAPI || defined( 'ABSPATH' ) ) { exit; }

class WP_Error {
    public function __construct( private $code, private $message, private $data = array() ) {}
    public function get_error_code() { return $this->code; }
    public function get_error_message() { return $this->message; }
    public function get_error_data() { return $this->data; }
}
class WP_REST_Response {
    public array $headers = array();
    public function __construct( public $data, public $status = 200 ) {}
    public function header( $key, $value ) { $this->headers[$key] = $value; }
}
class WP_REST_Request extends ArrayObject {}
class WP_REST_Server { const READABLE = 'GET'; }
class WP_Query {
    public $posts = array( 10 );
    public function __construct( $args ) {}
}
function is_wp_error( $v ) { return $v instanceof WP_Error; }
function get_post( $id ) { return $GLOBALS['posts'][$id] ?? null; }
function get_field_object( $name, $id, $format = false, $load = false ) {
    return array( 'type' => 'select', 'choices' => array( 0 => 'public' ), 'required' => true );
}
function metadata_exists( $type, $id, $key ) { return isset( $GLOBALS['fields'][$id][$key] ); }
function get_post_meta( $id, $key, $single ) { return $GLOBALS['fields'][$id][$key] ?? ''; }
require dirname( __DIR__ ) . '/includes/music.php';
function get_field( $key, $id ) { return $GLOBALS['fields'][$id][$key] ?? false; }
function get_the_title( $id ) { return 'Title ' . $id; }
function get_the_post_thumbnail_url( $id, $size ) { return false; }
function tuougm_get_track_data( $id ) {
    $p = get_post( $id );
    return $p && 'music_track' === $p->post_type && 'publish' === $p->post_status && '' === $p->post_password
        ? array( 'id' => (string) $id, 'title' => 'Track', 'title_en' => 'Track EN' ) : array();
}
function tuougm_player_access_level() { return $GLOBALS['level']; }
function tuougm_player_catalog() { return array( array( 'required_level' => 0 ), array( 'required_level' => 2 ) ); }
function tuougm_get_track_language_url( $id, $locale ) { return '/track/' . $id . '/' . $locale; }
function apply_filters( $name, $default ) { return $GLOBALS['renderer'] ?? $default; }
function rest_convert_error_to_response( $error ) {
    return new WP_REST_Response( array( 'code' => $error->get_error_code(), 'message' => $error->get_error_message() ),
        $error->get_error_data()['status'] );
}
function add_filter( $hook, $callback, $priority = 10, $args = 1 ) {}
function register_rest_route( $namespace, $route, $args ) { $GLOBALS['routes'][$namespace . $route][] = $args; }
function verify( $condition, $message ) { if ( ! $condition ) { throw new RuntimeException( $message ); } }

require dirname( __DIR__ ) . '/includes/rest.php';
use function TUOUGM\Core\Rest\register_routes;
use function TUOUGM\Core\Rest\detail_response;
use function TUOUGM\Core\Rest\player_response;

$posts = array();
foreach ( array( 10 => 'music_album', 11 => 'music_track', 12 => 'music_album', 13 => 'music_track',
    14 => 'music_album', 15 => 'music_track', 16 => 'music_album', 17 => 'music_track' ) as $id => $type ) {
    $posts[$id] = (object) array( 'post_type' => $type, 'post_status' => 'publish', 'post_password' => '' );
}
$posts[14]->post_password = 'protected';
$posts[15]->post_password = 'protected';
$posts[16]->post_status = 'draft';
$posts[17]->post_status = 'draft';
$fields = array(
    10 => array( 'required_level' => 2, 'album_tracks' => array( 11 ), 'album_title_en' => 'Album EN' ),
    12 => array( 'required_level' => 0, 'album_tracks' => array( 13 ) ),
    14 => array( 'album_tracks' => array( 11 ) ),
    16 => array( 'album_tracks' => array( 11 ) ),
);
register_routes();
verify( 1 === count( $routes['tuougm/v1/player'] ) && 1 === count( $routes['tuougm/v1/track-detail'] ), 'routes' );
$called = 0;
$renderer = static function ( $context ) use ( &$called ) { ++$called; return '<p>' . $context['title'] . '</p>'; };
$request = static fn( $track, $album, $locale ) => new WP_REST_Request(
    array( 'track_id' => $track, 'album_id' => $album, 'locale' => $locale )
);
foreach ( array( 0, 1, 2, 3 ) as $level ) {
    $response = player_response();
    verify( count( $response->data['albums'] ) === ( $level >= 2 ? 2 : 1 ), 'player filtering' );
    verify( 'private, no-store, max-age=0' === $response->headers['Cache-Control'], 'player cache' );
    $before = $called;
    $response = detail_response( $request( 11, 10, 'en_US' ) );
    verify( $response->status === ( $level >= 2 ? 200 : 404 ), 'authorization' );
    verify( $called === $before + ( $level >= 2 ? 1 : 0 ), 'renderer authorization order' );
}
foreach ( array( array( 11, 12 ), array( 11, 14 ), array( 11, 16 ), array( 15, 10 ), array( 17, 10 ), array( 99, 10 ) ) as $pair ) {
    $before = $called;
    verify( 404 === detail_response( $request( $pair[0], $pair[1], 'ja' ) )->status && $called === $before, 'unavailable content' );
}
foreach ( array( null, 'invalid', static fn() => new WP_Error( 'private', 'private' ), static fn() => array(),
    static function () { throw new RuntimeException(); } ) as $renderer ) {
    $response = detail_response( $request( 11, 10, 'ja' ) );
    verify( 503 === $response->status && 'private, no-store, max-age=0' === $response->headers['Cache-Control']
        && ! isset( $response->data['html'] ), 'renderer failure' );
    $level = 0;
    verify( 404 === detail_response( $request( 11, 10, 'ja' ) )->status, 'denial precedes renderer failure' );
    $level = 3;
}
echo "REST contract fixtures passed.\n";
