<?php
namespace TUOUGM\Core\Rest;

/** Shared presentation and access rules for standalone and modal track details. */
function tuougm_music_track_detail( $track_id, $album_id = 0, $locale = 'ja' ) {
    $missing = new \WP_Error( 'tuougm_track_unavailable', 'Track unavailable.', array( 'status' => 404 ) );
    $track = tuougm_get_track_data( $track_id );
    if ( ! $track ) {
        return $missing;
    }
    $level = tuougm_player_access_level();
    if ( $album_id ) {
        $ids = array( (int) $album_id );
    } else {
        // Preserve the standalone page's original query filters and album order.
        $query = new \WP_Query( array(
            'post_type' => 'music_album', 'post_status' => 'publish', 'has_password' => false,
            'posts_per_page' => -1, 'fields' => 'ids', 'ignore_sticky_posts' => true, 'no_found_rows' => true,
            'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'DESC' ),
        ) );
        $ids = $query->posts;
    }
    foreach ( $ids as $id ) {
        $post = get_post( $id );
        $required = \TUOUGM\Core\Music\public_level_value( (int) $id );
        if ( ! $post || 'music_album' !== $post->post_type || 'publish' !== $post->post_status || '' !== $post->post_password
            || null === $required || $required > $level ) {
            continue;
        }
        $related = get_field( 'album_tracks', $id, false );
        if ( ! is_array( $related ) ) {
            continue;
        }
        $related = array_map( static function ( $item ) {
            return \TUOUGM\Core\Music\public_positive_id( is_object( $item ) ? ( $item->ID ?? null ) : $item );
        }, $related );
        if ( ! in_array( (int) $track_id, $related, true ) ) {
            continue;
        }
        $english = 'en_US' === $locale;
        $album = array( 'id' => (string) $id, 'title' => get_the_title( $id ),
            'title_en' => get_field( 'album_title_en', $id ), 'artwork' => get_the_post_thumbnail_url( $id, 'full' ) );
        return array(
            'track' => $track, 'album' => $album, 'is_english' => $english,
            'title' => $english && ! empty( $track['title_en'] ) ? $track['title_en'] : $track['title'],
            'album_title' => $english && ! empty( $album['title_en'] ) ? $album['title_en'] : $album['title'],
            'description' => (string) get_field( $english ? 'track_description_en' : 'track_description_ja', $track_id ),
        );
    }
    return $missing;
}

/** Return a validated theme rendering or a non-disclosing error. */
function render_track_detail( array $context ): string|\WP_Error {
    $unavailable = new \WP_Error( 'tuougm_renderer_unavailable', 'Track renderer unavailable.', array( 'status' => 503 ) );
    $renderer = apply_filters( 'tuougm_core_track_detail_renderer', null );
    if ( ! is_callable( $renderer ) ) {
        return $unavailable;
    }
    try {
        $html = $renderer( $context );
    } catch ( \Throwable $error ) {
        return $unavailable;
    }
    return is_string( $html ) && '' !== $html ? $html : $unavailable;
}

function player_response(): \WP_REST_Response {
    $level = tuougm_player_access_level();
    $albums = array_values( array_filter( tuougm_player_catalog(), static function ( $album ) use ( $level ) {
        return intval( $album['required_level'] ) <= $level;
    } ) );
    $response = new \WP_REST_Response( array( 'version' => 1, 'access_level' => $level, 'albums' => $albums ) );
    $response->header( 'Cache-Control', 'private, no-store, max-age=0' );
    return $response;
}

function detail_response( \WP_REST_Request $request ): \WP_REST_Response {
    $detail = tuougm_music_track_detail( $request['track_id'], $request['album_id'], $request['locale'] );
    if ( is_wp_error( $detail ) ) {
        $response = new \WP_REST_Response( array( 'code' => $detail->get_error_code(), 'message' => $detail->get_error_message() ), 404 );
    } else {
        $detail['title_id'] = 'music-modal-track-title';
        $detail['about_id'] = 'music-modal-track-about-title';
        $html = render_track_detail( $detail );
        if ( is_wp_error( $html ) ) {
            $response = rest_convert_error_to_response( $html );
        } else {
            $response = new \WP_REST_Response( array(
                'track_id' => (int) $request['track_id'], 'album_id' => (int) $request['album_id'],
                'title' => $detail['title'], 'html' => $html,
                'url' => tuougm_get_track_language_url( $request['track_id'], $request['locale'] ),
            ) );
        }
    }
    $response->header( 'Cache-Control', 'private, no-store, max-age=0' );
    return $response;
}

/**
 * Deliberately rebuild the public projection on each request.
 *
 * A failed generation write cannot reliably invalidate a persistent cache
 * for other workers. Until that guarantee is available, use only the bounded
 * HTTP cache and never publish server-side generations or transients.
 */
function public_tracks_uncached(): array {
    return \TUOUGM\Core\Music\public_tracks();
}

function public_tracks_response( \WP_REST_Request $request ): \WP_REST_Response {
    try {
        $data = 'OPTIONS' === $request->get_method() ? null : public_tracks_uncached();
        $response = new \WP_REST_Response( 'HEAD' === $request->get_method() ? null : $data );
        $response->header( 'Cache-Control', 'public, max-age=300, must-revalidate' );
    } catch ( \Throwable $error ) {
        $response = new \WP_REST_Response( array(
            'code' => 'tuougm_public_tracks_unavailable', 'message' => 'Public tracks unavailable.',
        ), 503 );
        $response->header( 'Cache-Control', 'no-store' );
    }
    return $response;
}

/** Override WordPress's default credentialed CORS only for this route. */
function public_tracks_serve_headers( $served, $response, $request, $server ) {
    if ( '/tuougm/v1/public-tracks' !== $request->get_route() ) {
        return $served;
    }
    header_remove( 'Access-Control-Allow-Credentials' );
    $server->send_header( 'Access-Control-Allow-Origin', '*' );
    $server->send_header( 'Access-Control-Allow-Methods', 'GET, HEAD, OPTIONS' );
    // Do not let a shared cache retain authenticated response headers or cookies.
    $private = is_user_logged_in() || ! empty( $_SERVER['HTTP_COOKIE'] )
        || ! empty( $_SERVER['HTTP_AUTHORIZATION'] ) || ! empty( $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] );
    $status = $response->get_status();
    if ( $status >= 400 || $private || 'OPTIONS' === $request->get_method() ) {
        $server->send_header( 'Cache-Control', 'no-store, private' );
    } else {
        $server->send_header( 'Cache-Control', 'public, max-age=300, must-revalidate' );
    }
    return $served;
}

function register_routes(): void {
    add_filter( 'rest_pre_serve_request', __NAMESPACE__ . '\\public_tracks_serve_headers', 100, 4 );
    register_rest_route( 'tuougm/v1', '/public-tracks', array(
        'methods' => array( 'GET', 'HEAD', 'OPTIONS' ), 'permission_callback' => '__return_true',
        'callback' => __NAMESPACE__ . '\\public_tracks_response',
    ) );
    register_rest_route( 'tuougm/v1', '/player', array(
        'methods' => 'GET', 'permission_callback' => '__return_true', 'callback' => __NAMESPACE__ . '\player_response',
    ) );
    register_rest_route( 'tuougm/v1', '/track-detail', array(
        'methods' => \WP_REST_Server::READABLE, 'permission_callback' => '__return_true',
        'args' => array(
            'track_id' => array( 'required' => true, 'type' => 'integer', 'minimum' => 1 ),
            'album_id' => array( 'required' => true, 'type' => 'integer', 'minimum' => 1 ),
            'locale' => array( 'required' => true, 'type' => 'string', 'enum' => array( 'ja', 'en_US' ) ),
        ),
        'callback' => __NAMESPACE__ . '\detail_response',
    ) );
}
