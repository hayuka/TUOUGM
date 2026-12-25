<?php
/** Read-only music data and audio reference resolution. */
namespace TUOUGM\Core\Music;

function resolve_audio_reference( $track_id ) {
    $audio = get_field( 'track_audio', $track_id );

    // Preserve ACF file values returned as arrays, IDs or URLs.
    if (is_array($audio)) {

        $audio_url = $audio['url'] ?? '';

    } elseif (is_numeric($audio)) {

        $audio_url = wp_get_attachment_url($audio);

    } else {

        $audio_url = $audio;
    }

    return $audio_url;
}

function tuougm_get_album_data($album_id) {

    $album_id = (int) $album_id;
	$album_post = $album_id ? get_post($album_id) : null;

    if (!$album_post || $album_post->post_type !== 'music_album' || $album_post->post_status !== 'publish' || $album_post->post_password !== '') {
        return [];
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
        'required_level' => (int) get_field('required_level', $album_id),
        'tracks'         => [],
    ];

    // Preserve the stored album relationship order.
    $track_ids = get_field('album_tracks', $album_id);

    if (!empty($track_ids) && is_array($track_ids)) {

        foreach ($track_ids as $track_id) {

            // ACF relationships may return WP_Post objects.
            if (is_object($track_id)) {
                $track_id = $track_id->ID;
            }

            $track = tuougm_get_track_data($track_id);

            if (!empty($track)) {
                $album['tracks'][] = $track;
            }
        }
    }

    return $album;
}


function tuougm_get_track_data($track_id) {

    $track_id = (int) $track_id;
	$track_post = $track_id ? get_post($track_id) : null;

    if (!$track_post || $track_post->post_type !== 'music_track' || $track_post->post_status !== 'publish' || $track_post->post_password !== '') {
        return [];
    }

    $audio_url = resolve_audio_reference( $track_id );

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

function tuougm_player_catalog() {

    $albums = [];

    $query = new \WP_Query([
        'post_type'      => 'music_album',
        'post_status'    => 'publish',
        'has_password'   => false,
        'posts_per_page' => -1,
        'orderby'        => [
            'menu_order' => 'ASC',
            'ID'         => 'DESC',
        ],
    ]);

    if ($query->have_posts()) {

        while ($query->have_posts()) {
            $query->the_post();

            $album = tuougm_get_album_data(get_the_ID());

            if (!empty($album)) {
                $albums[] = $album;
            }
        }
    }

    wp_reset_postdata();

    return $albums;
}

/** Parse an ACF value without treating malformed values as public zero. */
function public_level_value( int $id ): ?int {
    if ( metadata_exists( 'post', $id, 'required_level' ) ) {
        $value = get_post_meta( $id, 'required_level', true );
    } else {
        $field = function_exists( 'get_field_object' ) ? get_field_object( 'required_level', $id, false, false ) : false;
        if ( ! is_array( $field ) || 'select' !== ( $field['type'] ?? '' ) ) {
            return null;
        }
        // A missing required select is ambiguous even if ACF returns false.
        // Only an optional field with an explicit zero default is conclusive.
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

/** True only for an unambiguously normal album. */
function public_normal_album( int $id ): bool {
    if ( metadata_exists( 'post', $id, 'archive_only' ) ) {
        $value = get_post_meta( $id, 'archive_only', true );
    } else {
        $field = function_exists( 'get_field_object' ) ? get_field_object( 'archive_only', $id, false, false ) : false;
        if ( ! is_array( $field ) || 'true_false' !== ( $field['type'] ?? '' ) ) {
            return false;
        }
        $value = get_field( 'archive_only', $id, false );
        if ( null === $value || '' === $value || false === $value ) {
            if ( ! in_array( $field['default_value'] ?? false, array( false, 0, '0', null, '' ), true ) ) {
                return false;
            }
            $value = false;
        }
    }
    return in_array( $value, array( false, 0, '0' ), true );
}

/** Check the existing audio reference formats without contacting an audio host. */
function public_audio_available( int $id ): bool {
    $audio = get_post_meta( $id, 'track_audio', true );
    if ( is_array( $audio ) ) {
        $audio = $audio['url'] ?? null;
    } elseif ( is_int( $audio ) || ( is_string( $audio ) && preg_match( '/^[1-9][0-9]*$/D', $audio ) ) ) {
        $attachment = get_post( (int) $audio );
        if ( ! $attachment || 'attachment' !== $attachment->post_type || 'trash' === $attachment->post_status
            || ! str_starts_with( (string) get_post_mime_type( $attachment ), 'audio/' ) ) {
            return false;
        }
        $audio = wp_get_attachment_url( $attachment->ID );
    }
    if ( ! is_string( $audio ) || ! filter_var( $audio, FILTER_VALIDATE_URL ) ) {
        return false;
    }
    $parts = wp_parse_url( $audio );
    return is_array( $parts ) && in_array( strtolower( $parts['scheme'] ?? '' ), array( 'http', 'https' ), true )
        && ! empty( $parts['host'] ) && ! isset( $parts['user'] ) && ! isset( $parts['pass'] );
}

/** Read only the public projection; never construct the private player catalog. */
function public_tracks(): array {
    $query = new \WP_Query( array(
        'post_type' => 'music_album', 'post_status' => 'publish', 'has_password' => false,
        'posts_per_page' => -1, 'fields' => 'ids', 'no_found_rows' => true,
        'suppress_filters' => true, 'ignore_sticky_posts' => true,
        'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'DESC' ),
    ) );
    $tracks = array();
    foreach ( $query->posts as $album_id ) {
        $album_id = (int) $album_id;
        $album = get_post( $album_id );
        if ( ! $album || 'music_album' !== $album->post_type || 'publish' !== $album->post_status
            || '' !== $album->post_password || 0 !== public_level_value( $album_id ) || ! public_normal_album( $album_id ) ) {
            continue;
        }
        // ACF stores relationship IDs in post meta, independently of its return format.
        $related = get_post_meta( $album_id, 'album_tracks', true );
        if ( ! is_array( $related ) ) {
            continue;
        }
        foreach ( $related as $item ) {
            $item = is_object( $item ) ? ( $item->ID ?? null ) : $item;
            if ( ! ( is_int( $item ) && $item > 0 ) && ! ( is_string( $item ) && preg_match( '/^[1-9][0-9]*$/D', $item )
                && (string) (int) $item === $item ) ) {
                continue;
            }
            $id = (int) $item;
            if ( isset( $tracks[ $id ] ) ) {
                continue;
            }
            $track = get_post( $id );
            if ( ! $track || 'music_track' !== $track->post_type || 'publish' !== $track->post_status
                || '' !== $track->post_password || ! public_audio_available( $id ) ) {
                continue;
            }
            $title = html_entity_decode( (string) $track->post_title, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
            if ( '' === trim( $title ) ) {
                continue;
            }
            $tracks[ $id ] = array( 'id' => $id, 'title' => $title );
        }
    }
    return array_values( $tracks );
}

