<?php
// Standalone routing and ownership regression fixtures.
if ( 'cli' !== PHP_SAPI || defined( 'ABSPATH' ) ) { exit; }
define( 'OBJECT', 'OBJECT' );
require dirname( __DIR__ ) . '/includes/ownership.php';
require dirname( __DIR__ ) . '/includes/routing.php';
use TUOUGM\Core\Foundation;
use TUOUGM\Core\OwnershipHandshake;
use TUOUGM\Core\Routing as Routing;
function verify_route( $ok, $message ) {
    if ( ! $ok ) { throw new RuntimeException( $message ); }
}
function get_post( $id ) { return 12 === $id ? (object) array( 'post_type' => 'music_track', 'post_name' => 'sample' ) : null; }
function get_option( $key ) { return 'http://example.test'; }
function trailingslashit( $s ) { return rtrim( $s, '/' ) . '/'; }
function get_page_by_path( $slug, $type, $post_type ) { return 'both' === $slug ? (object) array( 'ID' => 7 ) : null; }
function get_term_by( $field, $slug, $taxonomy ) { return in_array( $slug, array( 'both', 'category' ), true ) ? (object) array( 'term_id' => 2 ) : null; }
function add_filter( $hook, $callback, $priority = 10, $args = 1 ) { $GLOBALS['hooks'][] = array( $hook, $callback, $priority, $args ); }
if ( 'no-bogo' !== ( $argv[1] ?? '' ) ) {
    function bogo_available_locales() { return array( 'ja', 'en_US' ); }
    function bogo_lang_slug( $locale ) { return 'en_US' === $locale ? 'en' : 'ja'; }
    function bogo_url( $url, $locale ) { return 'en_US' === $locale ? 'http://example.test/en' . parse_url( $url, PHP_URL_PATH ) : $url; }
}
$has_bogo = function_exists( 'bogo_url' );
verify_route( array( 'page', 'story' ) === Routing\bogo_localizable_post_types( array( 'page' ) ), 'story added' );
verify_route( array( 'story' ) === Routing\bogo_localizable_post_types( array( 'story' ) ), 'no duplicate type' );
verify_route( '' === Routing\get_track_language_url( 99, 'en_US' ), 'invalid track' );
$expected = $has_bogo ? 'http://example.test/en/tracks/sample/' : 'http://example.test/tracks/sample/';
verify_route( $expected === Routing\get_track_language_url( 12, 'en_US' ), 'track URL' );
$rules = Routing\prepend_english_track_rewrite_rule( array( '^en/tracks/([^/]+)/?$' => 'old', 'other' => 'retained' ) );
verify_route( '^en/tracks/([^/]+)/?$' === array_key_first( $rules ) && 'retained' === $rules['other'], 'rewrite precedence' );
$_SERVER['REQUEST_URI'] = '/story/both/';
verify_route( array( 'post_type' => 'story', 'name' => 'both' ) === Routing\story_request_filter( array( 'name' => 'both' ) ), 'post before term' );
$_SERVER['REQUEST_URI'] = '/en/story/category/';
$q = Routing\story_request_filter( array( 'story_category' => 'category', 'lang' => 'en' ) );
verify_route( $has_bogo ? array( 'lang' => 'en', 'story_category' => 'category' ) === $q : array( 'story_category' => 'category', 'lang' => 'en' ) === $q, 'category and language' );
$_SERVER['REQUEST_URI'] = '/unrelated/page/';
verify_route( array( 'name' => 'page' ) === Routing\story_request_filter( array( 'name' => 'page' ) ), 'unrelated request' );
Routing\bind();
verify_route( 3 === count( $GLOBALS['hooks'] ) && 20 === $GLOBALS['hooks'][1][2], 'hook timing' );
$source = file_get_contents( dirname( __DIR__ ) . '/includes/routing-compat.php' );
verify_route( Foundation::valid_wrapper_source( $source, array( 'tuougm_bogo_localizable_post_types',
    'tuougm_get_track_language_url', 'tuougm_prepend_english_track_rewrite_rule', 'tuougm_story_request_filter' ) ), 'wrapper inventory' );
$defs = array();
foreach ( array( 'content' => array(), 'music' => array( 'content' ), 'routing' => array( 'content', 'music' ) ) as $name => $deps ) {
    $defs[$name] = array( 'implemented' => true, 'dependencies' => $deps, 'external' => array() );
}
$count = 0;
$h = new OwnershipHandshake( $defs, 1, 0, true, static fn() => true, static fn() => false, null,
    static function () use ( &$count ) { ++$count; } );
$c = $h->claim( array( 'routing', 'music', 'content' ), 1, 0, 'theme' );
verify_route( $c['ok'] && $c['claimed'] === array( 'content', 'music', 'routing' ), 'canonical claim' );
verify_route( $c === $h->claim( array( 'content', 'music', 'routing' ), 1, 0, 'theme' ) && 1 === $count, 'idempotence' );
$h = new OwnershipHandshake( $defs, 1, 0, true, static fn() => true, static fn() => false );
verify_route( ! $h->claim( array( 'routing' ), 1, 0, 'theme' )['ok'], 'incomplete dependency' );
echo "Routing fixtures passed.\n";
