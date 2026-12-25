<?php
/**
 * Side-effect-free validation followed by one request-local ownership decision.
 * Installation occurs only after the complete claim passes preflight.
 */
namespace TUOUGM\Core;

final class OwnershipHandshake {
    private ?array $accepted = null;

    public function __construct(
        private array $domains,
        private int $major,
        private int $minor,
        private bool $runtime_compatible,
        private \Closure $dependency_available,
        private \Closure $legacy_conflicts,
        private ?\Closure $preflight = null,
        private ?\Closure $install = null
    ) {}

    private function missing_dependencies( string $domain, array $visited = array() ): array {
        if ( isset( $visited[ $domain ] ) ) {
            return array( 'cycle:' . $domain );
        }
        $visited[ $domain ] = true;
        $definition = $this->domains[ $domain ];
        $missing = array();
        foreach ( $definition['external'] as $dependency ) {
            if ( ! ( $this->dependency_available )( $dependency ) ) {
                $missing[] = $dependency;
            }
        }
        foreach ( $definition['dependencies'] as $dependency ) {
            if ( ! isset( $this->domains[ $dependency ] ) ) {
                $missing[] = $dependency;
                continue;
            }
            if ( ! $this->domains[ $dependency ]['implemented'] ) {
                $missing[] = $dependency;
            }
            $missing = array_merge( $missing, $this->missing_dependencies( $dependency, $visited ) );
        }
        return array_values( array_unique( $missing ) );
    }

    public function contract(): array {
        $domains = array();
        $ready = array();
        foreach ( $this->domains as $name => $definition ) {
            $missing = $this->missing_dependencies( $name );
            $available = $this->runtime_compatible && $definition['implemented'] && empty( $missing );
            $domains[ $name ] = array(
                'implemented'          => $definition['implemented'],
                'available'            => $available,
                'dependencies'         => $definition['dependencies'],
                'missing_dependencies' => $missing,
            );
            if ( $available ) {
                $ready[] = $name;
            }
        }
        return array(
            'major'   => $this->major,
            'minor'   => $this->minor,
            'domains' => $domains,
            'ready'   => $ready,
        );
    }

    private function reject( array $reasons ): array {
        return array( 'ok' => false, 'claimed' => array(), 'reasons' => $reasons );
    }

    public function claim( array $domains, int $major, int $min_minor, string $claimant ): array {
        $reasons = array();
        if ( ! $this->runtime_compatible ) {
            $reasons[] = 'runtime_incompatible';
        }
        if ( '' === $claimant ) {
            $reasons[] = 'invalid_claimant';
        }
        if ( $major !== $this->major || $min_minor < 0 || $min_minor > $this->minor ) {
            $reasons[] = 'contract_version_mismatch';
        }
        if ( empty( $domains ) ) {
            $reasons[] = 'empty_domains';
        }
        foreach ( $domains as $domain ) {
            if ( ! is_string( $domain ) || '' === $domain ) {
                $reasons[] = 'invalid_domain';
            }
        }
        if ( $reasons ) {
            return $this->reject( $reasons );
        }

        $domains = array_values( array_unique( $domains ) );
        sort( $domains, SORT_STRING );
        $request = array( 'claimant' => $claimant, 'domains' => $domains, 'major' => $major, 'min_minor' => $min_minor );
        if ( null !== $this->accepted ) {
            return $request === $this->accepted
                ? array( 'ok' => true, 'claimed' => $domains, 'reasons' => array() )
                : $this->reject( array( 'conflicting_claim' ) );
        }

        $contract = $this->contract();
        foreach ( $domains as $domain ) {
            if ( ! isset( $contract['domains'][ $domain ] ) ) {
                $reasons[] = 'unknown_domain:' . $domain;
                continue;
            }
            $entry = $contract['domains'][ $domain ];
            if ( ! $entry['implemented'] ) {
                $reasons[] = 'unimplemented:' . $domain;
            }
            if ( ! $entry['available'] ) {
                $reasons[] = 'unavailable:' . $domain;
            }
            if ( $entry['missing_dependencies'] ) {
                $reasons[] = 'missing_dependencies:' . $domain;
            }
            foreach ( $entry['dependencies'] as $dependency ) {
                if ( ! in_array( $dependency, $domains, true ) ) {
                    $reasons[] = 'incomplete_closure:' . $domain . ':' . $dependency;
                }
            }
            if ( $entry['implemented'] && ( $this->legacy_conflicts )( $domain ) ) {
                $reasons[] = 'legacy_conflict:' . $domain;
            }
        }
        if ( $reasons ) {
            return $this->reject( $reasons );
        }

        // Preflight every installation prerequisite before declaring wrappers.
        if ( null !== $this->preflight ) {
            $reasons = ( $this->preflight )( $domains );
            if ( $reasons ) {
                return $this->reject( $reasons );
            }
        }
        if ( null !== $this->install ) {
            ( $this->install )( $domains );
        }
        $this->accepted = $request;
        return array( 'ok' => true, 'claimed' => $domains, 'reasons' => array() );
    }
}

final class Foundation {
    /** Validate wrapper declarations without executing the file. */
    public static function valid_wrapper_source( string $source, array $expected ): bool {
        if ( ! function_exists( 'token_get_all' ) ) {
            return false;
        }
        try {
            $tokens = token_get_all( $source, TOKEN_PARSE );
        } catch ( \ParseError $error ) {
            return false;
        }
        $names = array();
        foreach ( $tokens as $index => $token ) {
            if ( ! is_array( $token ) ) {
                continue;
            }
            if ( in_array( $token[0], array( T_NAMESPACE, T_CLOSE_TAG, T_INLINE_HTML ), true ) ) {
                return false;
            }
            if ( T_FUNCTION !== $token[0] ) {
                continue;
            }
            $next = $index + 1;
            while ( isset( $tokens[ $next ] ) && is_array( $tokens[ $next ] ) && T_WHITESPACE === $tokens[ $next ][0] ) {
                ++$next;
            }
            if ( ! isset( $tokens[ $next ] ) || ! is_array( $tokens[ $next ] ) || T_STRING !== $tokens[ $next ][0] ) {
                return false;
            }
            $names[] = $tokens[ $next ][1];
        }
        sort( $names, SORT_STRING );
        sort( $expected, SORT_STRING );
        return $names === $expected;
    }

    public static function handshake(): OwnershipHandshake {
        static $instance = null;
        if ( null === $instance ) {
            $dependencies = array(
                'content'    => array(),
                'music'      => array( 'content' ),
                'membership' => array(),
                'rest'       => array( 'music', 'membership' ),
                'shortcodes' => array( 'music', 'membership' ),
                'admin'      => array( 'membership', 'shortcodes' ),
                'routing'    => array( 'content', 'music' ),
            );
            $domains = array();
            foreach ( $dependencies as $name => $requires ) {
                $domains[ $name ] = array(
                    'implemented'  => ( 'content' === $name && defined( 'TUOUGM_CORE_CONTENT_LOADED' )
                        && TUOUGM_CORE_CONTENT_LOADED && is_readable( __DIR__ . '/content-compat.php' ) )
                        || ( 'music' === $name && defined( 'TUOUGM_CORE_MUSIC_LOADED' )
                        && TUOUGM_CORE_MUSIC_LOADED && is_readable( __DIR__ . '/music-compat.php' ) )
                        || ( 'membership' === $name && defined( 'TUOUGM_CORE_MEMBERSHIP_LOADED' )
                        && TUOUGM_CORE_MEMBERSHIP_LOADED && is_readable( __DIR__ . '/membership-compat.php' ) )
                        || ( 'rest' === $name && defined( 'TUOUGM_CORE_REST_LOADED' )
                        && TUOUGM_CORE_REST_LOADED && is_readable( __DIR__ . '/rest-compat.php' ) )
                        || ( 'shortcodes' === $name && defined( 'TUOUGM_CORE_SHORTCODES_LOADED' )
                        && TUOUGM_CORE_SHORTCODES_LOADED && is_readable( __DIR__ . '/shortcodes-compat.php' ) )
                        || ( 'admin' === $name && defined( 'TUOUGM_CORE_ADMIN_LOADED' )
                        && TUOUGM_CORE_ADMIN_LOADED && is_readable( __DIR__ . '/admin-compat.php' ) )
                        || ( 'routing' === $name && defined( 'TUOUGM_CORE_ROUTING_LOADED' )
                        && TUOUGM_CORE_ROUTING_LOADED && is_readable( __DIR__ . '/routing-compat.php' ) ),
                    'dependencies' => $requires,
                    'external'     => 'music' === $name ? array( 'acf' ) : array(),
                );
            }

            // These names are a preflight aid, never an ownership decision.
            $legacy = array(
                'content' => array(
                    'create_post_type', 'tuougm_register_story_post_type', 'tuougm_register_story_category',
                    'tuougm_register_story_timeline', 'tuougm_register_story_type',
                    'tuougm_register_related_character', 'tuougm_register_related_location',
                    'tuougm_register_music_cpts',
                ),
                'music' => array( 'tuougm_get_album_data', 'tuougm_get_track_data', 'tuougm_player_catalog' ),
                'membership' => array(
                    'tuougm_get_level', 'tuougm_get_membership_level', 'tuougm_save_user_levels',
                    'tuougm_player_access_level', 'tuougm_process_access_code', 'tuougm_initialize_registration_level',
                ),
                'rest' => array( 'tuougm_music_track_detail', 'tuougm_core_render_track_detail' ),
                'shortcodes' => array( 'tuougm_track_inserter_shortcode', 'tuougm_album_inserter_shortcode' ),
                'admin' => array( 'tuougm_track_inserter_media_button', 'tuougm_track_inserter_admin_assets',
                    'tuougm_track_inserter_ajax_list', 'tuougm_user_level', 'tuougm_user_levels_field' ),
                'routing' => array( 'tuougm_bogo_localizable_post_types', 'tuougm_get_track_language_url',
                    'tuougm_prepend_english_track_rewrite_rule', 'tuougm_story_request_filter' ),
            );
            $instance = new OwnershipHandshake(
                $domains,
                TUOUGM_CORE_CONTRACT_MAJOR,
                TUOUGM_CORE_CONTRACT_MINOR,
                true,
                static fn( string $name ): bool => 'acf' === $name && function_exists( 'get_field' ),
                static function ( string $name ) use ( $legacy ): bool {
                    foreach ( $legacy[ $name ] ?? array() as $function ) {
                        if ( function_exists( $function ) ) {
                            return true;
                        }
                    }
                    return false;
                },
                static function ( array $requested ) use ( $legacy ): array {
                    if ( ! function_exists( 'add_action' ) || ! function_exists( 'did_action' )
                        || did_action( 'after_setup_theme' ) || did_action( 'init' ) ) {
                        return array( 'late_or_unavailable_claim' );
                    }
                    if ( in_array( 'content', $requested, true ) ) {
                        if ( ! defined( 'TUOUGM_CORE_CONTENT_LOADED' ) || ! TUOUGM_CORE_CONTENT_LOADED
                            || ! is_readable( __DIR__ . '/content-compat.php' ) ) {
                            return array( 'content_implementation_unavailable' );
                        }
                        $source = file_get_contents( __DIR__ . '/content-compat.php' );
                        if ( false === $source || ! Foundation::valid_wrapper_source( $source, $legacy['content'] ) ) {
                            return array( 'content_wrapper_unavailable' );
                        }
                        foreach ( array_merge( $legacy['content'], array( 'customize_post_archive', 'bind' ) ) as $function ) {
                            if ( ! is_callable( __NAMESPACE__ . '\\Content\\' . $function ) ) {
                                return array( 'content_implementation_unavailable' );
                            }
                        }
                        if ( has_action( 'after_setup_theme', 'TUOUGM\Core\Content\bind' ) !== false
                            || has_filter( 'register_post_type_args', 'TUOUGM\Core\Content\customize_post_archive' ) !== false ) {
                            return array( 'content_hook_conflict' );
                        }
                        foreach ( $legacy['content'] as $callback ) {
                            if ( has_action( 'init', $callback ) !== false ) {
                                return array( 'content_hook_conflict:' . $callback );
                            }
                        }
                        foreach ( array( 'gallery', 'story', 'music_album', 'music_track' ) as $type ) {
                            if ( post_type_exists( $type ) ) {
                                return array( 'content_type_conflict:' . $type );
                            }
                        }
                        foreach ( array( 'gallery-cat', 'story_category', 'story_timeline', 'story_type', 'related_character', 'related_location' ) as $taxonomy ) {
                            if ( taxonomy_exists( $taxonomy ) ) {
                                return array( 'content_taxonomy_conflict:' . $taxonomy );
                            }
                        }
                    }
                    if ( in_array( 'music', $requested, true ) ) {
                        if ( ! defined( 'TUOUGM_CORE_MUSIC_LOADED' ) || ! TUOUGM_CORE_MUSIC_LOADED
                            || ! is_readable( __DIR__ . '/music-compat.php' ) || ! function_exists( 'get_field' ) ) {
                            return array( 'music_implementation_unavailable' );
                        }
                        $source = file_get_contents( __DIR__ . '/music-compat.php' );
                        if ( false === $source || ! Foundation::valid_wrapper_source( $source, $legacy['music'] ) ) {
                            return array( 'music_wrapper_unavailable' );
                        }
                        foreach ( array_merge( $legacy['music'], array( 'resolve_audio_reference' ) ) as $function ) {
                            if ( ! is_callable( __NAMESPACE__ . '\\Music\\' . $function ) ) {
                                return array( 'music_implementation_unavailable' );
                            }
                        }
                    }
                    if ( in_array( 'membership', $requested, true ) ) {
                        if ( ! defined( 'TUOUGM_CORE_MEMBERSHIP_LOADED' ) || ! TUOUGM_CORE_MEMBERSHIP_LOADED
                            || ! is_readable( __DIR__ . '/membership-compat.php' ) ) {
                            return array( 'membership_implementation_unavailable' );
                        }
                        $source = file_get_contents( __DIR__ . '/membership-compat.php' );
                        if ( false === $source || ! Foundation::valid_wrapper_source( $source, $legacy['membership'] ) ) {
                            return array( 'membership_wrapper_unavailable' );
                        }
                        foreach ( $legacy['membership'] as $function ) {
                            if ( ! is_callable( __NAMESPACE__ . '\\Membership\\' . $function ) ) {
                                return array( 'membership_implementation_unavailable' );
                            }
                        }
                        // The theme retains profile hooks. Reject duplicate save bindings.
                        foreach ( array( 'personal_options_update', 'edit_user_profile_update' ) as $hook ) {
                            if ( has_action( $hook, 'tuougm_save_user_levels' ) !== false ) {
                                return array( 'membership_hook_conflict:' . $hook );
                            }
                        }
                    }
                    if ( in_array( 'shortcodes', $requested, true ) ) {
                        if ( ! defined( 'TUOUGM_CORE_SHORTCODES_LOADED' ) || ! TUOUGM_CORE_SHORTCODES_LOADED
                            || ! is_readable( __DIR__ . '/shortcodes-compat.php' ) || ! function_exists( 'shortcode_exists' ) ) {
                            return array( 'shortcodes_implementation_unavailable' );
                        }
                        $source = file_get_contents( __DIR__ . '/shortcodes-compat.php' );
                        if ( false === $source || ! Foundation::valid_wrapper_source( $source, $legacy['shortcodes'] ) ) {
                            return array( 'shortcodes_wrapper_unavailable' );
                        }
                        foreach ( array( 'track', 'album', 'render_button', 'bind' ) as $function ) {
                            if ( ! is_callable( __NAMESPACE__ . '\\Shortcodes\\' . $function ) ) {
                                return array( 'shortcodes_implementation_unavailable' );
                            }
                        }
                        if ( shortcode_exists( 'tuougm_track' ) || shortcode_exists( 'tuougm_album' )
                            || has_filter( 'tuougm_core_music_shortcode_renderer' ) !== false ) {
                            return array( 'shortcodes_registration_conflict' );
                        }
                    }
                    if ( in_array( 'admin', $requested, true ) ) {
                        if ( ! defined( 'TUOUGM_CORE_ADMIN_LOADED' ) || ! TUOUGM_CORE_ADMIN_LOADED
                            || ! is_readable( __DIR__ . '/admin-compat.php' ) ) {
                            return array( 'admin_implementation_unavailable' );
                        }
                        $source = file_get_contents( __DIR__ . '/admin-compat.php' );
                        if ( false === $source || ! Foundation::valid_wrapper_source( $source, $legacy['admin'] ) ) {
                            return array( 'admin_wrapper_unavailable' );
                        }
                        foreach ( array_merge( $legacy['admin'], array( 'bind', 'tuougm_track_inserter_admin_assets', 'tuougm_track_inserter_ajax_list', 'tuougm_user_level' ) ) as $function ) {
                            if ( ! is_callable( __NAMESPACE__ . '\\Admin\\' . $function ) ) {
                                return array( 'admin_implementation_unavailable' );
                            }
                        }
                        if ( has_action( 'wp_ajax_tuougm_track_inserter_list' ) !== false
                            || has_action( 'wp_ajax_nopriv_tuougm_track_inserter_list' ) !== false ) {
                            return array( 'admin_ajax_conflict' );
                        }
                        foreach ( array(
                            'media_buttons' => array( 'tuougm_track_inserter_media_button' ),
                            'admin_enqueue_scripts' => array( 'tuougm_track_inserter_admin_assets' ),
                            'show_user_profile' => array( 'tuougm_user_level', 'tuougm_user_levels_field' ),
                            'edit_user_profile' => array( 'tuougm_user_level', 'tuougm_user_levels_field' ),
                            'personal_options_update' => array( 'tuougm_save_user_levels' ),
                            'edit_user_profile_update' => array( 'tuougm_save_user_levels' ),
                        ) as $hook => $callbacks ) {
                            foreach ( $callbacks as $callback ) {
                                if ( has_action( $hook, $callback ) !== false ) {
                                    return array( 'admin_hook_conflict:' . $hook );
                                }
                            }
                        }
                    }
                    if ( in_array( 'routing', $requested, true ) ) {
                        if ( ! defined( 'TUOUGM_CORE_ROUTING_LOADED' ) || ! TUOUGM_CORE_ROUTING_LOADED
                            || ! is_readable( __DIR__ . '/routing-compat.php' ) ) {
                            return array( 'routing_implementation_unavailable' );
                        }
                        $source = file_get_contents( __DIR__ . '/routing-compat.php' );
                        if ( false === $source || ! Foundation::valid_wrapper_source( $source, $legacy['routing'] ) ) {
                            return array( 'routing_wrapper_unavailable' );
                        }
                        foreach ( array( 'bogo_localizable_post_types', 'get_track_language_url',
                            'prepend_english_track_rewrite_rule', 'story_request_filter', 'bind' ) as $function ) {
                            if ( ! is_callable( __NAMESPACE__ . '\\Routing\\' . $function ) ) {
                                return array( 'routing_implementation_unavailable' );
                            }
                        }
                        foreach ( array(
                            'bogo_localizable_post_types' => 'tuougm_bogo_localizable_post_types',
                            'rewrite_rules_array' => 'tuougm_prepend_english_track_rewrite_rule',
                            'request' => 'tuougm_story_request_filter',
                        ) as $hook => $callback ) {
                            if ( has_filter( $hook, $callback ) !== false ) {
                                return array( 'routing_hook_conflict:' . $hook );
                            }
                        }
                        if ( did_action( 'generate_rewrite_rules' ) ) {
                            return array( 'routing_late_rewrite_claim' );
                        }
                    }
                    if ( in_array( 'rest', $requested, true ) ) {
                        if ( ! defined( 'TUOUGM_CORE_REST_LOADED' ) || ! TUOUGM_CORE_REST_LOADED
                            || ! function_exists( 'get_field_object' )
                            || ! is_readable( __DIR__ . '/rest-compat.php' ) ) {
                            return array( 'rest_implementation_unavailable' );
                        }
                        $source = file_get_contents( __DIR__ . '/rest-compat.php' );
                        if ( false === $source || ! Foundation::valid_wrapper_source( $source, $legacy['rest'] ) ) {
                            return array( 'rest_wrapper_unavailable' );
                        }
                        foreach ( array( 'tuougm_music_track_detail', 'render_track_detail', 'register_routes', 'player_response', 'detail_response', 'public_tracks_uncached', 'public_tracks_response', 'public_tracks_serve_headers' ) as $function ) {
                            if ( ! is_callable( __NAMESPACE__ . '\\Rest\\' . $function ) ) {
                                return array( 'rest_implementation_unavailable' );
                            }
                        }
                        global $wp_rest_server;
                        if ( did_action( 'rest_api_init' ) || isset( $wp_rest_server )
                            || has_action( 'rest_api_init', 'TUOUGM\Core\Rest\register_routes' ) !== false
                            || has_filter( 'tuougm_core_track_detail_renderer' ) !== false
                            || has_filter( 'rest_pre_serve_request', 'TUOUGM\Core\Rest\public_tracks_serve_headers' ) !== false ) {
                            return array( 'rest_hook_or_lifecycle_conflict' );
                        }
                    }
                    return array();
                },
                static function ( array $requested ): void {
                    // Install only after every requested domain passes preflight.
                    if ( in_array( 'content', $requested, true ) ) {
                        require_once __DIR__ . '/content-compat.php';
                    }
                    if ( in_array( 'music', $requested, true ) ) {
                        require_once __DIR__ . '/music-compat.php';
                    }
                    if ( in_array( 'membership', $requested, true ) ) {
                        require_once __DIR__ . '/membership-compat.php';
                    }
                    if ( in_array( 'rest', $requested, true ) ) {
                        require_once __DIR__ . '/rest-compat.php';
                        add_action( 'rest_api_init', 'TUOUGM\Core\Rest\register_routes' );
                    }
                    if ( in_array( 'shortcodes', $requested, true ) ) {
                        require_once __DIR__ . '/shortcodes-compat.php';
                        add_action( 'after_setup_theme', 'TUOUGM\Core\Shortcodes\bind', 0 );
                    }
                    if ( in_array( 'admin', $requested, true ) ) {
                        require_once __DIR__ . '/admin-compat.php';
                        add_action( 'after_setup_theme', 'TUOUGM\Core\Admin\bind', 0 );
                    }
                    if ( in_array( 'routing', $requested, true ) ) {
                        require_once __DIR__ . '/routing-compat.php';
                        \TUOUGM\Core\Routing\bind();
                    }
                    if ( in_array( 'content', $requested, true ) ) {
                        add_action( 'after_setup_theme', 'TUOUGM\Core\Content\bind', 0 );
                    }
                }
            );
        }
        return $instance;
    }
}
