<?php
/** Global membership interfaces for existing theme consumers and hooks. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function tuougm_get_level(  ) { return \TUOUGM\Core\Membership\tuougm_get_level(  ); }
function tuougm_get_membership_level(  ) { return \TUOUGM\Core\Membership\tuougm_get_membership_level(  ); }
function tuougm_save_user_levels( $user_id ) { \TUOUGM\Core\Membership\tuougm_save_user_levels( $user_id ); }
function tuougm_player_access_level(  ) { return \TUOUGM\Core\Membership\tuougm_player_access_level(  ); }
function tuougm_process_access_code( $submitted, $levelCodes, $unlocked ) { return \TUOUGM\Core\Membership\tuougm_process_access_code( $submitted, $levelCodes, $unlocked ); }
function tuougm_initialize_registration_level( $user_id ) { \TUOUGM\Core\Membership\tuougm_initialize_registration_level( $user_id ); }
