<?php
/** Global music data interfaces for existing theme and plugin consumers. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function tuougm_get_album_data($album_id) { return \TUOUGM\Core\Music\tuougm_get_album_data($album_id); }
function tuougm_get_track_data($track_id) { return \TUOUGM\Core\Music\tuougm_get_track_data($track_id); }
function tuougm_player_catalog() { return \TUOUGM\Core\Music\tuougm_player_catalog(); }
