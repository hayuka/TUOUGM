<?php
// Standalone fixtures only. No WordPress installation, network or database.
if ( 'cli' !== PHP_SAPI || defined( 'ABSPATH' ) ) { exit; }
define( 'TUOUGM_CORE_VERSION', '0.8.0' );
class WP_REST_Request {
    public function __construct( private $method = 'GET', private $route = '/tuougm/v1/public-tracks' ) {}
    public function get_method() { return $this->method; }
    public function get_route() { return $this->route; }
}
class WP_REST_Response {
    public array $headers = array();
    public function __construct( public $data, public $status = 200 ) {}
    public function header( $key, $value ) { $this->headers[$key] = $value; }
    public function get_status() { return $this->status; }
}
class WP_REST_Server { const READABLE = "GET"; }
class WP_Query {
    public array $posts;
    public function __construct( $args ) {
        ++$GLOBALS['queries'];
        if ( ! empty( $GLOBALS['query_hook'] ) ) { ( $GLOBALS['query_hook'] )(); }
        $this->posts = $GLOBALS['albums'];
    }
}
// Persistent cache operations must never be used, even when writes would fail.
class ForbiddenDb {
    public function __call( $name, $args ) { throw new RuntimeException( 'Unexpected database cache operation: ' . $name ); }
}
function get_post( $id ) { return $GLOBALS['posts'][$id] ?? null; }
function metadata_exists( $type, $id, $key ) { return array_key_exists( $key, $GLOBALS['meta'][$id] ?? array() ); }
function get_post_meta( $id, $key, $single ) { return $GLOBALS['meta'][$id][$key] ?? ''; }
function get_field_object( $key, $id, $format, $load ) { return $GLOBALS['definitions'][$id][$key] ?? false; }
function get_field( $key, $id, $format = true ) { return $GLOBALS['defaults'][$id][$key] ?? false; }
function acf_get_field_groups( $args ) { return $GLOBALS['fixture_groups'][$args['post_id']] ?? array(); }
function acf_get_fields( $group ) { return $GLOBALS['fixture_fields'][$group['key']] ?? array(); }
function get_attached_file( $id ) { return 200 === $id ? __FILE__ : false; }
function wp_get_attachment_url( $id ) { return $GLOBALS['attachments'][$id] ?? false; }
function get_post_mime_type( $post ) { return $post->post_mime_type ?? ''; }
function wp_parse_url( $url ) { return parse_url( $url ); }

function get_transient( $key ) { throw new RuntimeException( 'Unexpected cache read' ); }
function set_transient( $key, $value, $ttl ) { throw new RuntimeException( 'Unexpected cache write' ); }
function is_user_logged_in() { return $GLOBALS['logged_in']; }
function add_action( $hook, $callback, $priority = 10, $args = 1 ) { $GLOBALS['actions'][$hook][] = $callback; }
function add_filter( $hook, $callback, $priority = 10, $args = 1 ) { $GLOBALS['filters'][$hook][] = $callback; }
function register_rest_route( $ns, $route, $args ) { $GLOBALS['routes'][$ns . $route][] = $args; }
function verify_public( $condition, $message ) { if ( ! $condition ) { throw new RuntimeException( $message ); } }
require dirname( __DIR__ ) . '/includes/music.php';
require dirname( __DIR__ ) . '/includes/rest.php';
use function TUOUGM\Core\Music\public_tracks;
use function TUOUGM\Core\Rest\public_tracks_response;
use function TUOUGM\Core\Rest\public_tracks_serve_headers;
use function TUOUGM\Core\Rest\register_routes;

$wpdb = new ForbiddenDb();
$queries = $serial = 0;
$logged_in = false;
$cache = $meta = $definitions = $defaults = $attachments = $posts = array();
$albums = array( 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22 );
foreach ( $albums as $id ) {
    $posts[$id] = (object) array( 'post_type' => 'music_album', 'post_status' => 'publish', 'post_password' => '' );
    $meta[$id] = array( 'required_level' => '0', 'archive_only' => '0', '_archive_only' => 'field_fixture_archive', 'album_tracks' => array( 100, 101 ) );
    $definitions[$id] = array(
        'required_level' => array( 'type' => 'select', 'required' => 1, 'choices' => array( 0 => 'public', 2 => 'restricted', 3 => 'restricted' ) ),
        'archive_only' => array( 'type' => 'true_false', 'default_value' => 0 ),
        'album_tracks' => array( 'type' => 'relationship' ),
    );
}
foreach ( range( 100, 108 ) as $id ) {
    $posts[$id] = (object) array( 'post_type' => 'music_track', 'post_status' => 'publish', 'post_password' => '', 'post_title' => 'Track &amp; ' . $id );
    $meta[$id]['track_audio'] = 'https://example.invalid/audio.mp3';
    $definitions[$id]['track_audio'] = array( 'type' => 'file' );
}
$meta[10]['album_tracks'] = array( 100, '101', 102, 103, 104, 105, 106, 107, 108, '01', 'invalid', 100, 101 );
$posts[102]->post_status = 'draft';
$posts[103]->post_password = 'fixture';
$meta[104]['track_audio'] = '';
$meta[105]['track_audio'] = array( 'url' => 'https://example.invalid/file.mp3' );
$meta[106]['track_audio'] = 200;
$posts[200] = (object) array( 'ID' => 200, 'post_type' => 'attachment', 'post_status' => 'inherit', 'post_mime_type' => 'audio/mpeg' );
$attachments[200] = 'https://example.invalid/attachment.mp3';
$meta[107]['track_audio'] = 'file:///private';
$meta[108]['track_audio'] = array( 'url' => 'https://user:pass@example.invalid/file.mp3' );
$meta[11]['required_level'] = '2';
$meta[11]['album_tracks'] = array( 107 );
$meta[12]['archive_only'] = '1';
$meta[13]['required_level'] = 'garbage';
$posts[14]->post_status = 'draft';
$posts[15]->post_password = 'fixture';
unset( $meta[16]['required_level'], $meta[16]['archive_only'] );
$definitions[16]['required_level'] = array( 'type' => 'select', 'required' => 1, 'default_value' => '0', 'choices' => array( 0 => 'public' ) );
$meta[16]['album_tracks'] = array( 100 );
unset( $meta[17]['required_level'] ); // No field definition: ambiguous.
unset( $meta[18]['required_level'] );
$definitions[18]['required_level'] = array( 'type' => 'select', 'default_value' => '2', 'choices' => array( 0 => 'public' ) );
unset( $meta[19]['archive_only'] );
$definitions[19]['archive_only'] = array( 'type' => 'true_false', 'default_value' => 1 );
$meta[20]['required_level'] = '';
$meta[21]['archive_only'] = 'bad';
$meta[22]['album_tracks'] = '100';
$expected = array_map( static fn( $id ) => array( 'id' => $id, 'title' => 'Track & ' . $id ), array( 100, 101, 105, 106 ) );
verify_public( public_tracks() === $expected, 'eligibility, audio and order' );
$logged_in = true;
verify_public( public_tracks() === $expected, 'authentication independence' );
$logged_in = false;
// Required unset values fail closed; an explicit optional zero default is supported.
verify_public( null === \TUOUGM\Core\Music\public_level_value( 16 ), 'required missing level' );
$definitions[16]['required_level']['required'] = 0;
verify_public( 0 === \TUOUGM\Core\Music\public_level_value( 16 ), 'optional explicit zero default' );
$definitions[16]['required_level']['required'] = 1;
$definitions[10]['archive_only']['type'] = 'text';
verify_public( ! \TUOUGM\Core\Music\public_normal_album( 10 ), 'incompatible archive definition' );
$definitions[10]['archive_only']['type'] = 'true_false';
// A missing post reference is resolved only from one applicable active group.
$archive_field = array( 'key' => 'field_fixture_archive', 'name' => 'archive_only',
    'type' => 'true_false', 'default_value' => 0 );
$fixture_groups[23] = array( array( 'key' => 'group_a', 'active' => true ) );
$fixture_fields['group_a'] = array( $archive_field );
verify_public( \TUOUGM\Core\Music\public_normal_album( 23 ), 'applicable false default' );
$meta[23]['archive_only'] = '0';
verify_public( \TUOUGM\Core\Music\public_normal_album( 23 ), 'stored false' );
foreach ( array( '1', '', 'false', array( 0 ), 2 ) as $value ) {
    $meta[23]['archive_only'] = $value;
    verify_public( ! \TUOUGM\Core\Music\public_normal_album( 23 ), 'stored non-false rejected' );
}
unset( $meta[23]['archive_only'] );
$fixture_fields['group_a'][0]['default_value'] = 1;
verify_public( ! \TUOUGM\Core\Music\public_normal_album( 23 ), 'true default rejected' );
unset( $fixture_fields['group_a'][0]['default_value'] );
verify_public( ! \TUOUGM\Core\Music\public_normal_album( 23 ), 'missing default rejected' );
$fixture_fields['group_a'] = array( $archive_field );
$fixture_groups[23][0]['active'] = false;
verify_public( ! \TUOUGM\Core\Music\public_normal_album( 23 ), 'inactive group rejected' );
$fixture_groups[23] = array();
verify_public( ! \TUOUGM\Core\Music\public_normal_album( 23 ), 'non-applicable group rejected' );
$fixture_groups[23] = array( array( 'key' => 'group_a', 'active' => true ), array( 'key' => 'group_b', 'active' => true ) );
$fixture_fields['group_b'] = array( array_merge( $archive_field, array( 'key' => 'field_conflict' ) ) );
verify_public( ! \TUOUGM\Core\Music\public_normal_album( 23 ), 'conflicting definitions rejected' );
$fixture_groups[23] = array( array( 'key' => 'group_a', 'active' => true ) );
$fixture_fields['group_a'][0]['type'] = 'text';
verify_public( ! \TUOUGM\Core\Music\public_normal_album( 23 ), 'incompatible fallback rejected' );
$fixture_fields['group_a'] = array( $archive_field );
$meta[23]['_archive_only'] = 'field_unknown';
verify_public( ! \TUOUGM\Core\Music\public_normal_album( 23 ), 'unresolved explicit reference rejected' );
unset( $meta[23], $fixture_groups[23], $fixture_fields['group_a'], $fixture_fields['group_b'] );
$definitions[100]['track_audio']['type'] = 'text';
verify_public( ! \TUOUGM\Core\Music\public_audio_available( 100 ), 'incompatible audio definition' );
$definitions[100]['track_audio']['type'] = 'file';
$posts[201] = (object) array( 'ID' => 201, 'post_type' => 'attachment', 'post_status' => 'inherit', 'post_mime_type' => 'audio/mpeg' );
$meta[106]['track_audio'] = 201;
verify_public( ! \TUOUGM\Core\Music\public_audio_available( 106 ), 'missing attachment file' );
$meta[106]['track_audio'] = 200;
// Missing or incompatible definitions must fail closed even with stored zero.
$original = $definitions[10];
$definitions[10]['required_level']['type'] = 'text';
$definitions[11]['required_level'] = array();
$definitions[12]['required_level'] = array();
$definitions[13]['required_level'] = array();
$definitions[14]['required_level'] = array();
$definitions[15]['required_level'] = array();
verify_public( array() === public_tracks(), 'missing definitions fail closed' );
$definitions[10] = $original;
foreach ( array( 0, -1, '01', '1e3', '999999999999999999999999', 1.5, true ) as $bad ) {
    verify_public( null === \TUOUGM\Core\Music\public_positive_id( $bad ), 'invalid ID' );
}
$meta[106]['track_audio'] = '999999999999999999999999';
verify_public( ! \TUOUGM\Core\Music\public_audio_available( 106 ), 'overflow attachment ID' );
$meta[106]['track_audio'] = 200;
$before = $queries;
$a = public_tracks_response( new WP_REST_Request() );
$b = public_tracks_response( new WP_REST_Request() );
verify_public( $a->data === $b->data && $queries === $before + 2, 'no persistent cache' );
$query_hook = static function () { throw new RuntimeException( 'fixture failure' ); };
$response = public_tracks_response( new WP_REST_Request() );
verify_public( 503 === $response->status && 'no-store' === $response->headers['Cache-Control'], 'failure is not cached' );
$query_hook = null;
foreach ( array( 'GET', 'HEAD', 'OPTIONS' ) as $method ) {
    $response = public_tracks_response( new WP_REST_Request( $method ) );
    verify_public( 200 === $response->status && ( 'GET' === $method ? $response->data === $expected : null === $response->data ), $method );
}
$server = new class {
    public $headers = array();
    public function send_header( $key, $value ) { $this->headers[$key] = $value; }
};
$response = public_tracks_response( new WP_REST_Request() );
public_tracks_serve_headers( false, $response, new WP_REST_Request(), $server );
verify_public( '*' === $server->headers['Access-Control-Allow-Origin'] && str_contains( $server->headers['Cache-Control'], 'max-age=300' ), 'public headers' );
$logged_in = true;
public_tracks_serve_headers( false, $response, new WP_REST_Request(), $server );
verify_public( str_contains( $server->headers['Cache-Control'], 'no-store' ), 'authenticated cache' );
$server->headers = array();
public_tracks_serve_headers( false, $response, new WP_REST_Request( 'GET', '/tuougm/v1/player' ), $server );
verify_public( array() === $server->headers, 'other route unchanged' );
register_routes();
verify_public( 1 === count( $routes['tuougm/v1/public-tracks'] ) && 1 === count( $routes['tuougm/v1/player'] ) && 1 === count( $routes['tuougm/v1/track-detail'] ), 'single routes' );
echo "Public tracks fixtures passed.\n";
