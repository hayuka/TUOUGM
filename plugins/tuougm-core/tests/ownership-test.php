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
echo "Ownership handshake fixtures passed.\n";
