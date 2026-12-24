<?php
/** Global routing interfaces for existing theme and plugin callers. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function tuougm_bogo_localizable_post_types( $types ) { return \TUOUGM\Core\Routing\bogo_localizable_post_types( $types ); }
function tuougm_get_track_language_url( $id, $locale ) { return \TUOUGM\Core\Routing\get_track_language_url( $id, $locale ); }
function tuougm_prepend_english_track_rewrite_rule( $rules ) { return \TUOUGM\Core\Routing\prepend_english_track_rewrite_rule( $rules ); }
function tuougm_story_request_filter( $query ) { return \TUOUGM\Core\Routing\story_request_filter( $query ); }
