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

