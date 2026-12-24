<?php
/** Compatibility entry points for existing theme and plugin callers. */
function tuougm_track_inserter_shortcode( $atts ) { return \TUOUGM\Core\Shortcodes\track( $atts ); }
function tuougm_album_inserter_shortcode( $atts ) { return \TUOUGM\Core\Shortcodes\album( $atts ); }
