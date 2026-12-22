<?php
/** Global compatibility interfaces. Loaded only after complete collision preflight. */
if (!defined('ABSPATH')) { exit; }

function create_post_type() { \TUOUGM\Core\Content\create_post_type(); }
function tuougm_register_story_post_type() { \TUOUGM\Core\Content\tuougm_register_story_post_type(); }
function tuougm_register_story_category() { \TUOUGM\Core\Content\tuougm_register_story_category(); }
function tuougm_register_story_timeline() { \TUOUGM\Core\Content\tuougm_register_story_timeline(); }
function tuougm_register_story_type() { \TUOUGM\Core\Content\tuougm_register_story_type(); }
function tuougm_register_related_character() { \TUOUGM\Core\Content\tuougm_register_related_character(); }
function tuougm_register_related_location() { \TUOUGM\Core\Content\tuougm_register_related_location(); }
function tuougm_register_music_cpts() { \TUOUGM\Core\Content\tuougm_register_music_cpts(); }
