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
        if ( ! $post || 'music_album' !== $post->post_type || 'publish' !== $post->post_status || '' !== $post->post_password
            || (int) get_field( 'required_level', $id ) > $level ) {
            continue;
        }
        $related = get_field( 'album_tracks', $id );
        if ( ! is_array( $related ) ) {
            continue;
        }
        $related = array_map( static function ( $item ) { return is_object( $item ) ? (int) $item->ID : (int) $item; }, $related );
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

/** Read the authoritative generation, bypassing request-local option caches. */
function public_tracks_generation(): ?string {
    global $wpdb;
    if ( ! isset( $wpdb ) ) {
        return null;
    }
    $value = $wpdb->get_var( $wpdb->prepare(
        "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s",
        'tuougm_core_public_tracks_generation'
    ) );
    if ( '' !== $wpdb->last_error ) {
        return null;
    }
    return null === $value ? 'initial' : (string) $value;
}

/** Rotate the generation atomically. Old in-flight builds use obsolete keys. */
function invalidate_public_tracks(): void {
    global $wpdb;
    if ( ! isset( $wpdb ) ) {
        return;
    }
    $generation = wp_generate_uuid4();
    $wpdb->query( $wpdb->prepare(
        "INSERT INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, %s, 'no')
         ON DUPLICATE KEY UPDATE option_value = VALUES(option_value)",
        'tuougm_core_public_tracks_generation', $generation
    ) );
}

function public_tracks_post_changed( $id, $post = null ): void {
    $post = $post ?: get_post( $id );
    if ( $post && in_array( $post->post_type, array( 'music_album', 'music_track', 'attachment', 'acf-field', 'acf-field-group' ), true ) ) {
        invalidate_public_tracks();
    }
}

function public_tracks_post_updated( $id, $after, $before ): void {
    // A post changed away from a music type is no longer detected by save_post.
    if ( $before && $after && $before->post_type !== $after->post_type ) {
        public_tracks_post_changed( $id, $before );
    }
}

function public_tracks_meta_changed( $meta_id, $id ): void {
    public_tracks_post_changed( $id );
}

function public_tracks_option_changed( $name ): void {
    if ( in_array( $name, array( 'home', 'siteurl', 'blog_charset', 'upload_path', 'upload_url_path', 'uploads_use_yearmonth_folders' ), true )
        || str_starts_with( (string) $name, 'acf_' ) || str_starts_with( (string) $name, 'options_' ) ) {
        invalidate_public_tracks();
    }
}

/** Called only after the complete REST ownership claim is accepted. */
function bind_public_tracks_cache(): void {
    add_action( 'save_post', __NAMESPACE__ . '\\public_tracks_post_changed', 20, 2 );
    add_action( 'post_updated', __NAMESPACE__ . '\\public_tracks_post_updated', 20, 3 );
    add_action( 'deleted_post', __NAMESPACE__ . '\\public_tracks_post_changed', 20, 2 );
    foreach ( array( 'added_post_meta', 'updated_post_meta', 'deleted_post_meta' ) as $hook ) {
        add_action( $hook, __NAMESPACE__ . '\\public_tracks_meta_changed', 20, 2 );
    }
    foreach ( array( 'added_option', 'updated_option', 'deleted_option' ) as $hook ) {
        add_action( $hook, __NAMESPACE__ . '\\public_tracks_option_changed', 20, 1 );
    }
    add_action( 'acf/save_post', __NAMESPACE__ . '\\invalidate_public_tracks', 20, 0 );
    // Integrations that change external storage mappings can explicitly purge.
    add_action( 'tuougm_core_invalidate_public_tracks', __NAMESPACE__ . '\\invalidate_public_tracks' );
}

/** Return a generation-scoped cache entry, or rebuild without publishing stale data. */
function cached_public_tracks(): array {
    for ( $attempt = 0; $attempt < 2; ++$attempt ) {
        $generation = public_tracks_generation();
        if ( null === $generation ) {
            // No reliable shared generation means no server cache.
            return \TUOUGM\Core\Music\public_tracks();
        }
        $key = 'tuougm_public_tracks_' . md5( TUOUGM_CORE_VERSION . ':' . $generation );
        $cached = get_transient( $key );
        if ( is_array( $cached ) && isset( $cached['tracks'] ) && is_array( $cached['tracks'] ) ) {
            if ( $generation === public_tracks_generation() ) {
                return $cached['tracks'];
            }
            continue;
        }
        $tracks = \TUOUGM\Core\Music\public_tracks();
        if ( $generation !== public_tracks_generation() ) {
            continue;
        }
        set_transient( $key, array( 'tracks' => $tracks ), 3600 );
        return $tracks;
    }
    // A changing catalog must not publish or return an obsolete build.
    throw new \RuntimeException( 'Public catalog changed during rebuild.' );
}

function public_tracks_response( \WP_REST_Request $request ): \WP_REST_Response {
    try {
        $data = 'OPTIONS' === $request->get_method() ? null : cached_public_tracks();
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
