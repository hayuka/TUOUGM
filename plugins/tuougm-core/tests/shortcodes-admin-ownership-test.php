<?php
/** Standalone regression for theme/Core claim ordering. */
if ( 'cli' !== PHP_SAPI ) { exit; }
require_once dirname( __DIR__ ) . '/includes/ownership.php';

use TUOUGM\Core\Foundation;
use TUOUGM\Core\OwnershipHandshake;

function expect_ownership( bool $condition, string $message ): void {
    if ( ! $condition ) { throw new RuntimeException( $message ); }
}

$dependencies = array(
    'content' => array(),
    'music' => array( 'content' ),
    'membership' => array(),
    'rest' => array( 'music', 'membership' ),
    'shortcodes' => array( 'music', 'membership' ),
    'admin' => array( 'membership', 'shortcodes' ),
);
$definitions = array();
foreach ( $dependencies as $name => $requires ) {
    $definitions[ $name ] = array( 'implemented' => true, 'dependencies' => $requires, 'external' => array() );
}
$installs = 0;
$make = static function ( array $domains ) use ( &$installs ): OwnershipHandshake {
    return new OwnershipHandshake(
        $domains, 1, 0, true,
        static fn( string $name ): bool => true,
        static fn( string $name ): bool => false,
        static fn( array $names ): array => array(),
        static function ( array $names ) use ( &$installs ): void { ++$installs; }
    );
};
$original = array( 'content', 'membership', 'music', 'rest', 'shortcodes', 'admin' );
$sorted = $original;
sort( $sorted, SORT_STRING );
$h = $make( $definitions );
$claim = $h->claim( $original, 1, 0, 'theme' );
expect_ownership( $claim['ok'] && $claim['claimed'] !== $original, 'original comparison reproduces mismatch' );
expect_ownership( $claim['claimed'] === $sorted && 1 === $installs, 'canonical order and one install' );
expect_ownership( $h->claim( $sorted, 1, 0, 'theme' ) === $claim && 1 === $installs, 'repeated claim' );
$h = $make( $definitions );
$requested = $original;
sort( $requested, SORT_STRING );
$claim = $h->claim( $requested, 1, 0, 'theme' );
expect_ownership( $claim['ok'] && $claim['claimed'] === $requested && 2 === $installs, 'normalized theme comparison' );
$broken = $definitions;
$broken['music']['implemented'] = false;
$h = $make( $broken );
$rejected = $h->claim( $requested, 1, 0, 'theme' );
expect_ownership( ! $rejected['ok'] && array() === $rejected['claimed'] && 2 === $installs, 'missing dependency leaves legacy owner' );
$h = $make( $definitions );
expect_ownership( ! $h->claim( array( 'admin' ), 1, 0, 'theme' )['ok'] && 2 === $installs, 'partial claim rejected' );
foreach ( array(
    'shortcodes-compat.php' => array( 'tuougm_track_inserter_shortcode', 'tuougm_album_inserter_shortcode' ),
    'admin-compat.php' => array( 'tuougm_track_inserter_media_button', 'tuougm_track_inserter_admin_assets', 'tuougm_track_inserter_ajax_list', 'tuougm_user_level', 'tuougm_user_levels_field' ),
) as $file => $names ) {
    expect_ownership( Foundation::valid_wrapper_source( file_get_contents( dirname( __DIR__ ) . '/includes/' . $file ), $names ), 'wrapper declarations: ' . $file );
}
$theme = file_get_contents( dirname( __DIR__, 3 ) . '/themes/TUOUGM5pjax/functions.php' );
if ( false !== $theme ) {
    $sort = strpos( $theme, 'sort( $domains, SORT_STRING );' );
    $claim = strpos( $theme, 'tuougm_core_claim( $domains, 1, 0 )' );
    expect_ownership( false !== $sort && false !== $claim && $sort < $claim, 'theme sorts before claiming' );
}
echo "Shortcode and administration ownership regression passed.\n";
