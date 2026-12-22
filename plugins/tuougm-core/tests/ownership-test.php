<?php
// Standalone CLI fixtures. Production has no readiness override.
if ( 'cli' !== PHP_SAPI ) {
    exit;
}
require_once dirname( __DIR__ ) . '/includes/ownership.php';

use TUOUGM\Core\OwnershipHandshake;

function check_case( bool $condition, string $message ): void {
    if ( ! $condition ) {
        throw new RuntimeException( $message );
    }
}

function fixture( bool $runtime = true, bool $acf = true, bool $conflict = false ): OwnershipHandshake {
    $domains = array(
        'content' => array( 'implemented' => true, 'dependencies' => array(), 'external' => array() ),
        'music' => array( 'implemented' => true, 'dependencies' => array( 'content' ), 'external' => array( 'acf' ) ),
        'future' => array( 'implemented' => false, 'dependencies' => array(), 'external' => array() ),
    );
    return new OwnershipHandshake(
        $domains, 1, 2, $runtime,
        static fn( string $name ): bool => 'acf' === $name && $acf,
        static fn( string $name ): bool => $conflict && 'music' === $name
    );
}

$h = fixture();
check_case( $h->contract()['ready'] === array( 'content', 'music' ), 'ready inventory' );
$accepted = $h->claim( array( 'music', 'content' ), 1, 1, 'theme' );
check_case( $accepted['ok'] && $accepted['claimed'] === array( 'content', 'music' ), 'valid claim' );
check_case( $h->claim( array( 'content', 'music' ), 1, 1, 'theme' ) === $accepted, 'idempotent' );
check_case( ! $h->claim( array( 'content' ), 1, 1, 'theme' )['ok'], 'changed set' );
check_case( ! $h->claim( array( 'content', 'music' ), 1, 1, 'other' )['ok'], 'other claimant' );

foreach ( array(
    array( fixture(), array( 'content' ), 2, 0, 'theme' ),
    array( fixture(), array( 'content' ), 1, 3, 'theme' ),
    array( fixture(), array( 'unknown' ), 1, 0, 'theme' ),
    array( fixture(), array( 'future' ), 1, 0, 'theme' ),
    array( fixture( false ), array( 'content' ), 1, 0, 'theme' ),
    array( fixture( true, false ), array( 'content', 'music' ), 1, 0, 'theme' ),
    array( fixture(), array( 'music' ), 1, 0, 'theme' ),
    array( fixture( true, true, true ), array( 'content', 'music' ), 1, 0, 'theme' ),
    array( fixture(), array( 'content', 'future' ), 1, 0, 'theme' ),
    array( fixture(), array( 'content' ), 1, 0, '' ),
) as $case ) {
    list( $instance, $domains, $major, $minor, $owner ) = $case;
    $result = $instance->claim( $domains, $major, $minor, $owner );
    check_case( ! $result['ok'] && array() === $result['claimed'], 'rejection must be atomic' );
    if ( $instance->contract()['ready'] ) {
        check_case( $instance->claim( array( 'content' ), 1, 0, 'other' )['ok'], 'no residual ownership' );
    }
}
// Installation is deferred until every preflight check succeeds.
$installed = 0;
$late = true;
$definitions = array(
    'content' => array( 'implemented' => true, 'dependencies' => array(), 'external' => array() ),
    'missing' => array( 'implemented' => false, 'dependencies' => array(), 'external' => array() ),
);
$h = new OwnershipHandshake(
    $definitions, 1, 0, true,
    static fn( string $name ): bool => false,
    static fn( string $name ): bool => false,
    static function ( array $domains ) use ( &$late ): array {
        return $late ? array( 'late_claim' ) : array();
    },
    static function ( array $domains ) use ( &$installed ): void {
        ++$installed;
    }
);
check_case( $h->contract()['ready'] === array( 'content' ) && 0 === $installed, 'passive discovery' );
check_case( ! $h->claim( array( 'content' ), 1, 0, 'theme' )['ok'] && 0 === $installed, 'late rejection' );
$late = false;
check_case( ! $h->claim( array( 'content', 'missing' ), 1, 0, 'theme' )['ok'] && 0 === $installed, 'atomic rejection' );
check_case( $h->claim( array( 'content' ), 1, 0, 'theme' )['ok'] && 1 === $installed, 'installed once' );
check_case( $h->claim( array( 'content' ), 1, 0, 'theme' )['ok'] && 1 === $installed, 'idempotent installation' );
check_case( ! $h->claim( array( 'content' ), 1, 0, 'other' )['ok'] && 1 === $installed, 'conflicting owner' );

$source = file_get_contents( dirname( __DIR__ ) . '/includes/content-compat.php' );
$wrappers = array(
    'create_post_type', 'tuougm_register_story_post_type', 'tuougm_register_story_category',
    'tuougm_register_story_timeline', 'tuougm_register_story_type',
    'tuougm_register_related_character', 'tuougm_register_related_location', 'tuougm_register_music_cpts',
);
check_case( \TUOUGM\Core\Foundation::valid_wrapper_source( $source, $wrappers ), 'complete wrapper source' );
check_case( ! \TUOUGM\Core\Foundation::valid_wrapper_source( '<?php function x(', array( 'x' ) ), 'invalid source' );
check_case( ! \TUOUGM\Core\Foundation::valid_wrapper_source( '<?php function x() {}', array( 'x', 'y' ) ), 'missing wrapper' );

$music_source = file_get_contents( dirname( __DIR__ ) . '/includes/music-compat.php' );
check_case( \TUOUGM\Core\Foundation::valid_wrapper_source(
    $music_source, array( 'tuougm_get_album_data', 'tuougm_get_track_data', 'tuougm_player_catalog' )
), 'complete music wrappers' );
check_case( ! \TUOUGM\Core\Foundation::valid_wrapper_source(
    $music_source, array( 'tuougm_get_album_data', 'tuougm_get_track_data' )
), 'unexpected music wrapper' );

// A combined claim must never install a partial domain set.
$definitions = array(
    'content' => array( 'implemented' => true, 'dependencies' => array(), 'external' => array() ),
    'music' => array( 'implemented' => true, 'dependencies' => array( 'content' ), 'external' => array( 'acf' ) ),
    'membership' => array( 'implemented' => true, 'dependencies' => array(), 'external' => array() ),
);
foreach ( array( 'missing_membership', 'missing_acf', 'collision', 'late', 'valid' ) as $scenario ) {
    $defs = $definitions;
    if ( 'missing_membership' === $scenario ) { $defs['membership']['implemented'] = false; }
    $installs = 0;
    $h = new OwnershipHandshake(
        $defs, 1, 0, true,
        static fn( string $name ): bool => 'missing_acf' !== $scenario,
        static fn( string $name ): bool => 'collision' === $scenario && 'membership' === $name,
        static fn( array $domains ): array => 'late' === $scenario ? array( 'late_claim' ) : array(),
        static function ( array $domains ) use ( &$installs ): void { ++$installs; }
    );
    $result = $h->claim( array( 'content', 'music', 'membership' ), 1, 0, 'theme' );
    check_case( ( 'valid' === $scenario ) === $result['ok'], 'combined claim outcome' );
    check_case( $installs === ( 'valid' === $scenario ? 1 : 0 ), 'combined atomic installation' );
    if ( 'valid' === $scenario ) {
        check_case( $h->claim( array( 'music', 'membership', 'content' ), 1, 0, 'theme' )['ok'] && 1 === $installs, 'combined idempotence' );
    }
}

echo "Ownership handshake fixtures passed.\n";
