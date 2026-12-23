<?php
/** Global interfaces retained for standalone theme pages and renderer consumers. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function tuougm_music_track_detail( $track_id, $album_id = 0, $locale = 'ja' ) {
    return \TUOUGM\Core\Rest\tuougm_music_track_detail( $track_id, $album_id, $locale );
}
function tuougm_core_render_track_detail( array $context ): string|WP_Error {
    return \TUOUGM\Core\Rest\render_track_detail( $context );
}
