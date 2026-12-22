<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Return the versioned domain inventory without claiming ownership. */
function tuougm_core_contract(): array {
    return \TUOUGM\Core\Foundation::handshake()->contract();
}

/** Claim a complete domain set for the current theme, or reject it atomically. */
function tuougm_core_claim( array $domains, int $major, int $min_minor = 0 ): array {
    $claimant = function_exists( 'get_stylesheet' ) ? (string) get_stylesheet() : '';
    return \TUOUGM\Core\Foundation::handshake()->claim( $domains, $major, $min_minor, $claimant );
}
