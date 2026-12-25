<?php
/**
 * Plugin Name: TUOUGM Core
 * Description: Passive ownership and compatibility foundation for TUOUGM.
 * Version: 0.8.0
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

    define( 'TUOUGM_CORE_VERSION', '0.8.0' );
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
    // Load definitions without installing any application hooks.
    $music_functions = array( 'resolve_audio_reference', 'tuougm_get_album_data', 'tuougm_get_track_data', 'tuougm_player_catalog', 'public_tracks', 'public_positive_id', 'public_field', 'public_level_value', 'public_normal_album', 'public_audio_available' );
    $music_collision = defined( 'TUOUGM_CORE_MUSIC_LOADED' );
    foreach ( $music_functions as $function ) {
        $music_collision = $music_collision || function_exists( 'TUOUGM\Core\Music\\' . $function );
    }
    if ( ! $music_collision && is_readable( __DIR__ . '/includes/music.php' ) ) {
        try {
            require_once __DIR__ . '/includes/music.php';
            $music_valid = true;
            foreach ( $music_functions as $function ) {
                $music_valid = $music_valid && is_callable( 'TUOUGM\Core\Music\\' . $function );
            }
            if ( $music_valid ) {
                define( 'TUOUGM_CORE_MUSIC_LOADED', true );
            }
        } catch ( ParseError $error ) {
            // Keep the legacy owner if the bundled module cannot be parsed.
        }
    }
    // Membership definitions install no hooks or request-specific persistence.
    $membership_functions = array(
        'tuougm_get_level', 'tuougm_get_membership_level', 'tuougm_save_user_levels',
        'tuougm_player_access_level', 'tuougm_process_access_code', 'tuougm_initialize_registration_level',
    );
    $membership_collision = defined( 'TUOUGM_CORE_MEMBERSHIP_LOADED' );
    foreach ( $membership_functions as $function ) {
        $membership_collision = $membership_collision || function_exists( 'TUOUGM\Core\Membership\\' . $function );
    }
    if ( ! $membership_collision && is_readable( __DIR__ . '/includes/membership.php' ) ) {
        try {
            require_once __DIR__ . '/includes/membership.php';
            $membership_valid = true;
            foreach ( $membership_functions as $function ) {
                $membership_valid = $membership_valid && is_callable( 'TUOUGM\Core\Membership\\' . $function );
            }
            if ( $membership_valid ) {
                define( 'TUOUGM_CORE_MEMBERSHIP_LOADED', true );
            }
        } catch ( ParseError $error ) {
            // Leave the theme's complete legacy path available.
        }
    }
    // REST definitions are passive until the complete ownership claim succeeds.
    $rest_functions = array( 'tuougm_music_track_detail', 'render_track_detail', 'register_routes', 'player_response', 'detail_response', 'public_tracks_uncached', 'public_tracks_response', 'public_tracks_serve_headers' );
    $rest_collision = defined( 'TUOUGM_CORE_REST_LOADED' );
    foreach ( $rest_functions as $function ) {
        $rest_collision = $rest_collision || function_exists( 'TUOUGM\\Core\\Rest\\' . $function );
    }
    if ( ! $rest_collision && is_readable( __DIR__ . '/includes/rest.php' ) ) {
        try {
            require_once __DIR__ . '/includes/rest.php';
            $rest_valid = true;
            foreach ( $rest_functions as $function ) {
                $rest_valid = $rest_valid && is_callable( 'TUOUGM\\Core\\Rest\\' . $function );
            }
            if ( $rest_valid ) {
                define( 'TUOUGM_CORE_REST_LOADED', true );
            }
        } catch ( ParseError $error ) {
            // Keep legacy REST ownership available.
        }
    }
    // Routing definitions are passive until the complete claim is accepted.
    $routing_functions = array( 'bogo_localizable_post_types', 'get_track_language_url',
        'prepend_english_track_rewrite_rule', 'story_request_filter', 'bind' );
    $routing_collision = defined( 'TUOUGM_CORE_ROUTING_LOADED' );
    foreach ( $routing_functions as $function ) {
        $routing_collision = $routing_collision || function_exists( 'TUOUGM\\Core\\Routing\\' . $function );
    }
    if ( ! $routing_collision && is_readable( __DIR__ . '/includes/routing.php' ) ) {
        try {
            require_once __DIR__ . '/includes/routing.php';
            $routing_valid = true;
            foreach ( $routing_functions as $function ) {
                $routing_valid = $routing_valid && is_callable( 'TUOUGM\\Core\\Routing\\' . $function );
            }
            if ( $routing_valid ) { define( 'TUOUGM_CORE_ROUTING_LOADED', true ); }
        } catch ( ParseError $error ) {
            // Preserve the legacy routing owner.
        }
    }
    // Shortcode and administration modules remain passive until a claim succeeds.
    foreach ( array(
        'shortcodes' => array( 'track', 'album', 'render_button', 'bind' ),
        'admin' => array( 'bind', 'tuougm_track_inserter_media_button', 'tuougm_track_inserter_admin_assets',
            'tuougm_track_inserter_ajax_list', 'tuougm_user_level', 'tuougm_user_levels_field' ),
    ) as $domain => $functions ) {
        $namespace = 'TUOUGM\\Core\\' . ( 'admin' === $domain ? 'Admin' : 'Shortcodes' ) . '\\';
        $constant = 'TUOUGM_CORE_' . strtoupper( $domain ) . '_LOADED';
        $collision = defined( $constant );
        foreach ( $functions as $function ) {
            $collision = $collision || function_exists( $namespace . $function );
        }
        if ( ! $collision && is_readable( __DIR__ . '/includes/' . $domain . '.php' ) ) {
            try {
                require_once __DIR__ . '/includes/' . $domain . '.php';
                $valid = true;
                foreach ( $functions as $function ) {
                    $valid = $valid && is_callable( $namespace . $function );
                }
                if ( $valid ) { define( $constant, true ); }
            } catch ( ParseError $error ) {
                // Keep the complete legacy owner available.
            }
        }
    }
    require_once __DIR__ . '/includes/api.php';
} )();
