<?php
/**
 * Side-effect-free validation followed by one request-local ownership decision.
 * No application domains or compatibility wrappers are installed in STEP 01.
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
        private \Closure $legacy_conflicts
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

        // No state changes precede complete validation. Domain installation is
        // deliberately absent until a later step supplies real implementations.
        $this->accepted = $request;
        return array( 'ok' => true, 'claimed' => $domains, 'reasons' => array() );
    }
}

final class Foundation {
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
                    'implemented'  => false,
                    'dependencies' => $requires,
                    'external'     => 'music' === $name ? array( 'acf' ) : array(),
                );
            }

            // These names are a preflight aid, never an ownership decision.
            $legacy = array(
                'content' => array( 'tuougm_register_story_post_type', 'tuougm_register_music_cpts' ),
                'music' => array( 'tuougm_get_album_data', 'tuougm_get_track_data' ),
                'membership' => array( 'tuougm_user_level', 'tuougm_save_user_levels' ),
                'rest' => array( 'tuougm_music_track_detail', 'tuougm_player_catalog' ),
                'shortcodes' => array( 'tuougm_track_inserter_shortcode', 'tuougm_album_inserter_shortcode' ),
                'admin' => array( 'tuougm_track_inserter_media_button', 'tuougm_shortcode_inserter_media_button' ),
                'routing' => array( 'tuougm_get_track_language_url', 'tuougm_story_request_filter' ),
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
                }
            );
        }
        return $instance;
    }
}
