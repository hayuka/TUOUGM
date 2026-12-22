<?php
/**
 * Plugin Name: TUOUGM Core
 * Description: Passive ownership and compatibility foundation for TUOUGM.
 * Version: 0.2.0
 * Requires at least: 7.1.5
 * Requires PHP: 8.3
 * Text Domain: tuougm-core
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

( static function () {
    global $wp_version;

    $error = '';
    if ( version_compare( PHP_VERSION, '8.3', '<' ) || ! isset( $wp_version ) || version_compare( $wp_version, '7.1.5', '<' ) ) {
        $error = 'TUOUGM Core requires PHP 8.3 and WordPress 7.1.5 or newer.';
    } elseif ( function_exists( 'tuougm_core_contract' ) || function_exists( 'tuougm_core_claim' )
        || class_exists( 'TUOUGM\Core\OwnershipHandshake', false )
        || class_exists( 'TUOUGM\Core\Foundation', false )
        || defined( 'TUOUGM_CORE_VERSION' ) || defined( 'TUOUGM_CORE_CONTRACT_MAJOR' )
        || defined( 'TUOUGM_CORE_CONTRACT_MINOR' ) ) {
        $error = 'TUOUGM Core cannot initialize because its interface is already declared.';
    }

    register_activation_hook( __FILE__, static function () use ( $error ) {
        if ( '' !== $error ) {
            wp_die( esc_html( $error ) );
        }
    } );

    // Do not load PHP 8.3 implementation files on an unsupported runtime.
    if ( '' !== $error ) {
        if ( is_admin() ) {
            add_action( 'admin_notices', static function () use ( $error ) {
                echo '<div class="notice notice-error"><p>' . esc_html( $error ) . '</p></div>';
            } );
        }
        return;
    }

    define( 'TUOUGM_CORE_VERSION', '0.2.0' );
    define( 'TUOUGM_CORE_CONTRACT_MAJOR', 1 );
    define( 'TUOUGM_CORE_CONTRACT_MINOR', 0 );

    require_once __DIR__ . '/includes/ownership.php';

    // Load definitions only when the full content module can be initialized.
    $content_functions = array(
        'customize_post_archive', 'create_post_type', 'tuougm_register_story_post_type',
        'tuougm_register_story_category', 'tuougm_register_story_timeline',
        'tuougm_register_story_type', 'tuougm_register_related_character',
        'tuougm_register_related_location', 'tuougm_register_music_cpts', 'bind',
    );
    $content_collision = defined( 'TUOUGM_CORE_CONTENT_LOADED' );
    foreach ( $content_functions as $function ) {
        $content_collision = $content_collision || function_exists( 'TUOUGM\Core\Content\\' . $function );
    }
    if ( ! $content_collision && is_readable( __DIR__ . '/includes/content.php' ) ) {
        try {
            require_once __DIR__ . '/includes/content.php';
            $content_valid = true;
            foreach ( $content_functions as $function ) {
                $content_valid = $content_valid && is_callable( 'TUOUGM\Core\Content\\' . $function );
            }
            if ( $content_valid ) {
                define( 'TUOUGM_CORE_CONTENT_LOADED', true );
            }
        } catch ( ParseError $error ) {
            // Keep the legacy owner when the bundled module cannot be parsed.
        }
    }
    require_once __DIR__ . '/includes/api.php';
} )();
