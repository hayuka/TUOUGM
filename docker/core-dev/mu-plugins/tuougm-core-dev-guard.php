<?php
/** Plugin Name: TUOUGM Core Development Safety Guard */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
add_filter( 'pre_wp_mail', static function () {
    return true;
}, PHP_INT_MAX );
add_filter( 'pre_http_request', static function ( $pre, $args, $url ) {
    $host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
    if ( 'wordpress' === $host && false === wp_parse_url( $url, PHP_URL_PORT ) ) {
        return $pre;
    }
    return new WP_Error( 'core_dev_external_blocked', 'External HTTP is blocked in Core development.' );
}, PHP_INT_MAX, 3 );
add_filter( 'pre_option_blog_public', static function () {
    return '0';
}, PHP_INT_MAX );
add_filter( 'automatic_updater_disabled', '__return_true', PHP_INT_MAX );
