<?php
/**
 * TUOUGM Music Data
 *
 * Album / Track CPT のデータを取得・整形する
 */


function tuougm_legacy_track_id( $value ): ?int {
    $value = is_object( $value ) ? ( $value->ID ?? null ) : $value;
    if ( is_int( $value ) ) {
        return $value > 0 ? $value : null;
    }
    if ( ! is_string( $value ) || ! preg_match( '/^[1-9][0-9]*$/D', $value ) ) {
        return null;
    }
    $id = (int) $value;
    return $id > 0 && (string) $id === $value ? $id : null;
}

/** Resolve an unambiguous ACF album access level for the legacy owner. */
function tuougm_legacy_required_level( int $id ): ?int {
    if ( ! function_exists( 'get_field_object' ) ) {
        return null;
    }
    $field = get_field_object( 'required_level', $id, false, false );
    if ( ! is_array( $field ) || 'select' !== ( $field['type'] ?? '' )
        || ! is_array( $field['choices'] ?? null ) || ! array_key_exists( 0, $field['choices'] ) ) {
        return null;
    }
    if ( metadata_exists( 'post', $id, 'required_level' ) ) {
        $value = get_post_meta( $id, 'required_level', true );
    } else {
        if ( ! empty( $field['required'] ) || ! array_key_exists( 'default_value', $field )
            || ! in_array( $field['default_value'], array( 0, '0' ), true ) ) {
            return null;
        }
        $value = get_field( 'required_level', $id, false );
        if ( false === $value || null === $value || '' === $value ) {
            return 0;
        }
    }
    return in_array( $value, array( 0, 1, 2, 3, '0', '1', '2', '3' ), true ) ? (int) $value : null;
}

/**
 * Albumデータを取得
 *
 * @param int $album_id Album post ID
 * @return array
 */
function tuougm_get_album_data($album_id) {

    $album_id = (int) $album_id;
	$album_post = $album_id ? get_post($album_id) : null;

    if (!$album_post || $album_post->post_type !== 'music_album' || $album_post->post_status !== 'publish' || $album_post->post_password !== '') {
        return [];
    }

    $required_level = tuougm_legacy_required_level( $album_id );
    if ( null === $required_level ) {
        return array();
    }
    $artist_name = trim( (string) get_field( 'artist_name', $album_id ) );

    $album = [
        'id'             => (string) $album_id,
        'title'          => html_entity_decode( get_the_title( $album_id ), ENT_QUOTES | ENT_HTML5, get_bloginfo( 'charset' ) ?: 'UTF-8' ),
        'artist_name'    => '' !== $artist_name ? $artist_name : 'THE ULTIMATE SIN OF UNBUILT GUNPLA MOUNTAIN',
        'archive_only'   => (bool) get_field( 'archive_only', $album_id ),
        'title_en'       => get_field('album_title_en', $album_id),
        'type'           => get_field('album_type', $album_id),
        'artwork'        => get_the_post_thumbnail_url($album_id, 'full'),
        'release_date'   => get_the_date('Y-m-d', $album_id),
        'description'    => apply_filters(
            'the_content',
            get_post_field('post_content', $album_id)
        ),
        'required_level' => $required_level,
        'tracks'         => [],
    ];

    // Albumに紐付けられたTrack
    $track_ids = get_field( 'album_tracks', $album_id, false );

    if (!empty($track_ids) && is_array($track_ids)) {

        foreach ($track_ids as $track_id) {

            // RelationshipがWP_Postを返す場合に対応
            if (is_object($track_id)) {
                $track_id = $track_id->ID;
            }

            $track_id = tuougm_legacy_track_id( $track_id );
            if ( null === $track_id ) {
                continue;
            }
            $track = tuougm_get_track_data($track_id);

            if (!empty($track)) {
                $album['tracks'][] = $track;
            }
        }
    }

    return $album;
}


/**
 * Trackデータを取得
 *
 * @param int $track_id Track post ID
 * @return array
 */
function tuougm_get_track_data($track_id) {

    $track_id = (int) $track_id;
	$track_post = $track_id ? get_post($track_id) : null;

    if (!$track_post || $track_post->post_type !== 'music_track' || $track_post->post_status !== 'publish' || $track_post->post_password !== '') {
        return [];
    }

    // Audio
    $audio = get_field('track_audio', $track_id);

    /*
     * ACF File field の Return Format が
     * ID / URL / Array のどれでも動くように対応
     */
    if (is_array($audio)) {

        $audio_url = $audio['url'] ?? '';

    } elseif (is_numeric($audio)) {

        $audio_url = wp_get_attachment_url($audio);

    } else {

        $audio_url = $audio;
    }

    $track = [
    'id'           => (string) $track_id,
    'title'        => html_entity_decode( get_the_title( $track_id ), ENT_QUOTES | ENT_HTML5, get_bloginfo( 'charset' ) ?: 'UTF-8' ),
    'title_en'     => get_field('track_title_en', $track_id),
    'type'         => get_field('track_type', $track_id),
    'src'          => $audio_url,
    'lyrics' => str_replace(
		["\xc2\xa0", '&nbsp;'],
		'',
		wp_strip_all_tags(
			str_replace(
				['</p>', '<br>', '<br />', '<br/>'],
				["\n", "\n", "\n", "\n"],
				get_post_field('post_content', $track_id)
			)
		)
	),
    'external_url' => get_field('track_external_url', $track_id),
];

    return $track;
}
