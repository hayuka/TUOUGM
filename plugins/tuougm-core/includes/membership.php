<?php
/** Existing membership policy and persistence, without UI or hook registration. */
namespace TUOUGM\Core\Membership;

function tuougm_get_level() {
    if(!is_user_logged_in()){
        return intval(
            $_COOKIE['sin_level'] ?? 0
        );
    }
    $user_id = get_current_user_id();
    $unlocked = get_user_meta(
        $user_id,
        'sin_level',
        true
    );
    if(empty($unlocked)){

        if(isset($_COOKIE['sin_level'])){

            $unlocked = intval($_COOKIE['sin_level']);

        }else{

            $unlocked = 1;
        }

        update_user_meta(
            $user_id,
            'sin_level',
            $unlocked
        );
    }

    return intval($unlocked);
}

function tuougm_get_membership_level(){
	if(!is_user_logged_in()){
	return 0;
	}

	$level = get_user_meta(
	get_current_user_id(),
	'membership_level',
	true
	);

	if($level === ''){
	$level = 0;
	}

	return intval($level);
}

function tuougm_save_user_levels($user_id){

    if(!current_user_can('manage_options')){
        return;
    }

    update_user_meta(
        $user_id,
        'sin_level',
        intval($_POST['sin_level'] ?? 1)
    );

    update_user_meta(
        $user_id,
        'membership_level',
        intval($_POST['membership_level'] ?? 1)
    );
}

function tuougm_player_access_level() {
    if (!is_user_logged_in()) {
        return 0;
    }

    $value = get_user_meta( get_current_user_id(), 'membership_level', true );
    // Invalid or missing metadata cannot elevate music access.
    return in_array( $value, array( 0, 1, 2, 3, '0', '1', '2', '3' ), true ) ? (int) $value : 0;
}

function tuougm_process_access_code( $submitted, $levelCodes, $unlocked ) {
    $newLevel = 0;
    $success = false;
    $error = false;
    if ( isset( $levelCodes[ $submitted ] ) ) {
        $newLevel = $levelCodes[ $submitted ];
        if ( $newLevel > $unlocked ) {
            $success = true;
        }
        $unlocked = max( $unlocked, $newLevel );
        setcookie( 'sin_level', $unlocked, time() + 3600, '/' );
        if ( is_user_logged_in() ) {
            update_user_meta( get_current_user_id(), 'sin_level', $unlocked );
        }
    } else {
        $error = true;
    }
    return compact( 'unlocked', 'newLevel', 'success', 'error' );
}

function tuougm_initialize_registration_level( $user_id ) {
    $level = 1;
    if ( isset( $_COOKIE['sin_level'] ) ) {
        $level = intval( $_COOKIE['sin_level'] );
    }
    update_user_meta( $user_id, 'sin_level', $level );
}

