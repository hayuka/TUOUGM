<?php
/** Music shortcode policy and context. The theme owns the button presentation. */
namespace TUOUGM\Core\Shortcodes;

function render_button( string $kind, int $id, string $title ): string {
    $context = array( 'kind' => $kind, 'id' => $id, 'title' => $title );
    $renderer = apply_filters( 'tuougm_core_music_shortcode_renderer', null );
    if ( is_callable( $renderer ) ) {
        $html = $renderer( $context );
        if ( is_string( $html ) && '' !== $html ) {
            return $html;
        }
    }
    $album = 'album' === $kind;
    return sprintf(
        '<p class="mbtn_wrap"><button type="button" class="tuougm-track-trigger%1$s" data-player-%2$s="%3$d" aria-label="%4$s"><span aria-hidden="true">▶</span><span>%5$s</span></button></p>',
        $album ? ' tuougm-album-trigger' : '', $album ? 'album' : 'track', $id,
        esc_attr( $album ? 'アルバム「' . $title . '」を再生' : $title . 'を再生' ),
        esc_html( $title )
    );
}

function track( $atts ): string {
    $atts = shortcode_atts( array( 'id' => 0, 'label' => '' ), $atts, 'tuougm_track' );
    $id = absint( $atts['id'] );
    if ( ! $id || 'music_track' !== get_post_type( $id ) ) { return ''; }
    $post = get_post( $id );
    if ( ! $post || 'publish' !== $post->post_status
        || is_wp_error( tuougm_music_track_detail( $id ) ) ) { return ''; }
    $title = trim( (string) $atts['label'] );
    return render_button( 'track', $id, '' === $title ? get_the_title( $id ) : $title );
}

function album( $atts ): string {
    $atts = shortcode_atts( array( 'id' => 0 ), $atts, 'tuougm_album' );
    $id = absint( $atts['id'] );
    if ( ! $id || 'music_album' !== get_post_type( $id ) ) { return ''; }
    $album = tuougm_get_album_data( $id );
    if ( empty( $album ) || empty( $album['tracks'] ) ) { return ''; }
    if ( (int) $album['required_level'] > tuougm_player_access_level() ) { return ''; }
    return render_button( 'album', $id, get_the_title( $id ) );
}

function bind(): void {
    add_shortcode( 'tuougm_track', __NAMESPACE__ . '\\track' );
    add_shortcode( 'tuougm_album', __NAMESPACE__ . '\\album' );
}
