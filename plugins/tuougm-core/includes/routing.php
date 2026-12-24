<?php
/** Site-specific routing; Bogo retains standard multilingual behavior. */
namespace TUOUGM\Core\Routing;

function bogo_localizable_post_types( $post_types ) {
    $post_types = (array) $post_types;

    if ( ! in_array( 'story', $post_types, true ) ) {
        $post_types[] = 'story';
    }

    return $post_types;
}

function get_track_language_url( $track_id, $locale ) {
    $track = get_post( (int) $track_id );
    if ( ! $track || 'music_track' !== $track->post_type ) {
        return '';
    }

    $track_url = trailingslashit( get_option( 'home' ) )
        . 'tracks/' . trailingslashit( $track->post_name );

    return function_exists( 'bogo_url' )
        ? bogo_url( $track_url, $locale )
        : $track_url;
}

function prepend_english_track_rewrite_rule( $rules ) {
    $english_slug = function_exists( 'bogo_lang_slug' ) ? bogo_lang_slug( 'en_US' ) : 'en';
    $rule = '^' . preg_quote( $english_slug, '#' ) . '/tracks/([^/]+)/?$';
    $query = 'index.php?post_type=music_track&name=$matches[1]&lang=' . rawurlencode( $english_slug );
    return array( $rule => $query ) + $rules;
}

function story_request_filter($query_vars) {
    if (!isset($query_vars['story_category']) && !isset($query_vars['name'])) {
        return $query_vars;
    }

    // Support both /story/.../ and Bogo's /{language}/story/.../ routes.
    if (isset($_SERVER['REQUEST_URI'])) {
        $uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
        $parts = explode('/', $uri);

        $language_segment = '';
        $language_slugs = function_exists('bogo_available_locales') && function_exists('bogo_lang_slug')
            ? array_map('bogo_lang_slug', bogo_available_locales())
            : array();

        if (!empty($parts[0]) && in_array($parts[0], $language_slugs, true)) {
            $language_segment = array_shift($parts);
        }

        $language_query = array();
        if (!empty($query_vars['lang'])) {
            $language_query['lang'] = $query_vars['lang'];
        } elseif ($language_segment) {
            $language_query['lang'] = $language_segment;
        }

        if (count($parts) >= 2 && $parts[0] === 'story') {
            $slug = end($parts);

            // Prefer a story post when a post and a term share a slug.
            $post = get_page_by_path($slug, OBJECT, 'story');
            if ($post) {
                // Preserve the selected story and language.
                return array_merge(
                    $language_query,
                    array('post_type' => 'story', 'name' => $slug)
                );
            }

            // Resolve the category path when no story matches.
            $term_slug = implode('/', array_slice($parts, 1));
            $term = get_term_by('slug', $slug, 'story_category');
            if ($term) {
                return array_merge(
                    $language_query,
                    array('story_category' => $term_slug)
                );
            }
        }
    }
    return $query_vars;
}

function bind(): void {
    add_filter( 'bogo_localizable_post_types', 'tuougm_bogo_localizable_post_types' );
    add_filter( 'rewrite_rules_array', 'tuougm_prepend_english_track_rewrite_rule', 20, 1 );
    add_filter( 'request', 'tuougm_story_request_filter' );
}
