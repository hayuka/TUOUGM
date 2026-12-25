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
class FakeDb {
    public $options = 'wp_options';
    public $last_error = '';
    public $generation = null;
    public $fail = false;
    public function prepare( $sql, ...$args ) { return array( $sql, $args ); }
    public function get_var( $query ) {
        $this->last_error = $this->fail ? 'fixture failure' : '';
        return $this->generation;
    }
    public function query( $query ) { $this->generation = $query[1][1]; return 1; }
}
function get_post( $id ) { return $GLOBALS['posts'][$id] ?? null; }
function metadata_exists( $type, $id, $key ) { return array_key_exists( $key, $GLOBALS['meta'][$id] ?? array() ); }
function get_post_meta( $id, $key, $single ) { return $GLOBALS['meta'][$id][$key] ?? ''; }
function get_field_object( $key, $id, $format, $load ) { return $GLOBALS['definitions'][$id][$key] ?? false; }
function get_field( $key, $id, $format = true ) { return $GLOBALS['defaults'][$id][$key] ?? false; }
function wp_get_attachment_url( $id ) { return $GLOBALS['attachments'][$id] ?? false; }
function get_post_mime_type( $post ) { return $post->post_mime_type ?? ''; }
function wp_parse_url( $url ) { return parse_url( $url ); }
function wp_generate_uuid4() { return 'generation-' . ++$GLOBALS['serial']; }
function get_transient( $key ) { return $GLOBALS['cache'][$key][0] ?? false; }
function set_transient( $key, $value, $ttl ) { $GLOBALS['cache'][$key] = array( $value, $ttl ); }
function is_user_logged_in() { return $GLOBALS['logged_in']; }
function add_action( $hook, $callback, $priority = 10, $args = 1 ) { $GLOBALS['actions'][$hook][] = $callback; }
function add_filter( $hook, $callback, $priority = 10, $args = 1 ) { $GLOBALS['filters'][$hook][] = $callback; }
function register_rest_route( $ns, $route, $args ) { $GLOBALS['routes'][$ns . $route][] = $args; }
function verify_public( $condition, $message ) { if ( ! $condition ) { throw new RuntimeException( $message ); } }
require dirname( __DIR__ ) . '/includes/music.php';
require dirname( __DIR__ ) . '/includes/rest.php';
use function TUOUGM\Core\Music\public_tracks;
use function TUOUGM\Core\Rest\cached_public_tracks;
use function TUOUGM\Core\Rest\invalidate_public_tracks;
use function TUOUGM\Core\Rest\public_tracks_response;
use function TUOUGM\Core\Rest\public_tracks_serve_headers;
use function TUOUGM\Core\Rest\bind_public_tracks_cache;
use function TUOUGM\Core\Rest\register_routes;

$wpdb = new FakeDb();
$queries = $serial = 0;
$logged_in = false;
$cache = $meta = $definitions = $defaults = $attachments = $posts = array();
$albums = array( 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22 );
foreach ( $albums as $id ) {
    $posts[$id] = (object) array( 'post_type' => 'music_album', 'post_status' => 'publish', 'post_password' => '' );
    $meta[$id] = array( 'required_level' => '0', 'archive_only' => '0', 'album_tracks' => array( 100, 101 ) );
}
foreach ( range( 100, 108 ) as $id ) {
    $posts[$id] = (object) array( 'post_type' => 'music_track', 'post_status' => 'publish', 'post_password' => '', 'post_title' => 'Track &amp; ' . $id );
    $meta[$id]['track_audio'] = 'https://example.invalid/audio.mp3';
}
$meta[10]['album_tracks'] = array( 100, '101', 102, 103, 104, 105, 106, 107, 108, '01', 'invalid' );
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
$definitions[16] = array( 'required_level' => array( 'type' => 'select', 'default_value' => '0' ), 'archive_only' => array( 'type' => 'true_false', 'default_value' => 0 ) );
$meta[16]['album_tracks'] = array( 100 );
unset( $meta[17]['required_level'] ); // No field definition: ambiguous.
unset( $meta[18]['required_level'] );
$definitions[18]['required_level'] = array( 'type' => 'select', 'default_value' => '2' );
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
$before = $queries;
verify_public( cached_public_tracks() === $expected && cached_public_tracks() === $expected && $queries === $before + 1, 'cache hit' );
verify_public( array_values( $cache )[0][1] === 3600, 'TTL' );
invalidate_public_tracks();
verify_public( cached_public_tracks() === $expected && $queries === $before + 2, 'invalidation' );
bind_public_tracks_cache();
verify_public( isset( $actions['save_post'], $actions['post_updated'], $actions['updated_post_meta'], $actions['acf/save_post'] ), 'invalidation hooks' );
$generation = $wpdb->generation;
TUOUGM\Core\Rest\public_tracks_meta_changed( 1, 999 );
verify_public( $generation === $wpdb->generation, 'unrelated metadata' );
TUOUGM\Core\Rest\public_tracks_meta_changed( 1, 100 );
verify_public( $generation !== $wpdb->generation, 'track metadata' );
$generation = $wpdb->generation;
TUOUGM\Core\Rest\public_tracks_post_updated( 100, (object) array( 'post_type' => 'post' ), $posts[100] );
verify_public( $generation !== $wpdb->generation, 'post type removal' );
$before = $queries;
$query_hook = static function () { $GLOBALS['query_hook'] = null; invalidate_public_tracks(); };
verify_public( cached_public_tracks() === $expected && $queries === $before + 2, 'concurrent invalidation retries' );
invalidate_public_tracks();
$query_hook = static function () { invalidate_public_tracks(); };
$response = public_tracks_response( new WP_REST_Request() );
verify_public( 503 === $response->status && 'no-store' === $response->headers['Cache-Control'], 'unstable rebuild fails closed' );
$query_hook = null;
$wpdb->fail = true;
$before = $queries;
verify_public( cached_public_tracks() === $expected && $queries === $before + 1, 'generation read failure bypasses cache' );
$wpdb->fail = false;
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
