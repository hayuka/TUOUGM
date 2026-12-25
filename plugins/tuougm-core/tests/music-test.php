<?php
// Standalone compatibility fixtures. Run directly with PHP.
if ( 'cli' !== PHP_SAPI || defined( 'ABSPATH' ) ) { exit; }
define( 'ABSPATH', __DIR__ . '/' );

$posts = array(
    10 => (object) array( 'post_type' => 'music_album', 'post_status' => 'publish', 'post_password' => '' ),
    11 => (object) array( 'post_type' => 'music_track', 'post_status' => 'publish', 'post_password' => '' ),
    12 => (object) array( 'post_type' => 'music_track', 'post_status' => 'publish', 'post_password' => '' ),
    13 => (object) array( 'post_type' => 'music_track', 'post_status' => 'draft', 'post_password' => '' ),
    14 => (object) array( 'post_type' => 'music_track', 'post_status' => 'publish', 'post_password' => 'locked' ),
);
$fields = array(
    10 => array( 'album_tracks' => array( (object) array( 'ID' => 12 ), 13, 11, 14 ), 'artist_name' => '' ),
    11 => array( 'track_audio' => 123, 'track_title_en' => 'English' ),
    12 => array( 'track_audio' => array( 'url' => 'https://example.invalid/a.mp3' ) ),
);
function get_post( $id ) { global $posts; return $posts[ $id ] ?? null; }
function get_field_object( $name, $id, $format = false, $load = false ) {
    return 'required_level' === $name ? array( 'type' => 'select', 'choices' => array( 0 => 'public' ), 'required' => false, 'default_value' => 0 ) : false;
}
function metadata_exists( $type, $id, $key ) { return isset( $GLOBALS['fields'][$id][$key] ); }
function get_post_meta( $id, $key, $single ) { return $GLOBALS['fields'][$id][$key] ?? ''; }
function get_field( $name, $id ) { global $fields; return $fields[ $id ][ $name ] ?? false; }
function get_the_title( $id ) { return 11 === $id ? 'It&#8217;s' : 'Title'; }
function get_bloginfo( $key ) { return 'UTF-8'; }
function get_the_post_thumbnail_url( $id, $size ) { return false; }
function get_the_date( $format, $id ) { return '2020-01-01'; }
function get_post_field( $field, $id ) { return '<p>A<br>B</p>'; }
function apply_filters( $name, $value ) { return $value; }
function wp_get_attachment_url( $id ) { return 123 === $id ? 'https://example.invalid/id.mp3' : false; }
function wp_strip_all_tags( $value ) { return strip_tags( $value ); }
function assert_music( $condition, $message ) { if ( ! $condition ) { throw new RuntimeException( $message ); } }

require dirname( __DIR__ ) . '/includes/music.php';
require dirname( __DIR__ ) . '/includes/music-compat.php';
$album = tuougm_get_album_data( 10 );
assert_music( array_column( $album['tracks'], 'id' ) === array( '12', '11' ), 'relationship order and visibility' );
assert_music( $album['artist_name'] === 'THE ULTIMATE SIN OF UNBUILT GUNPLA MOUNTAIN', 'artist default' );
assert_music( $album['tracks'][0]['src'] === 'https://example.invalid/a.mp3', 'array audio' );
assert_music( $album['tracks'][1]['src'] === 'https://example.invalid/id.mp3', 'attachment audio' );
assert_music( $album['tracks'][1]['title'] === 'It’s', 'title decoding' );
assert_music( array() === tuougm_get_track_data( 13 ) && array() === tuougm_get_track_data( 14 ), 'unavailable tracks' );
assert_music( array() === tuougm_get_album_data( 11 ) && array() === tuougm_get_track_data( 0 ), 'invalid inputs' );
$fields[11]['track_audio'] = 'https://example.invalid/direct.mp3';
assert_music( tuougm_get_track_data( 11 )['src'] === $fields[11]['track_audio'], 'URL audio' );
$fields[11]['track_audio'] = array();
assert_music( tuougm_get_track_data( 11 )['src'] === '', 'missing array URL' );
echo "Music data fixtures passed.\n";
