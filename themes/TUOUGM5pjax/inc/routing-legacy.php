<?php
/** Legacy routing retained for inactive or rejected Core ownership. */
/**
 * Include STORY entries in Bogo's per-post language handling.
 *
 * @param array $post_types Bogo-localizable post types.
 * @return array
 */
if ( ! function_exists( 'tuougm_bogo_localizable_post_types' ) ) {
function tuougm_bogo_localizable_post_types( $post_types ) {
    $post_types = (array) $post_types;

    if ( ! in_array( 'story', $post_types, true ) ) {
        $post_types[] = 'story';
    }

    return $post_types;
}
}
add_filter( 'bogo_localizable_post_types', 'tuougm_bogo_localizable_post_types' );

/**
 * Return a music track URL for the requested display language.
 * English uses a Bogo-style path without requiring a translated post.
 *
 * @param int    $track_id Track post ID.
 * @param string $locale  Locale code.
 * @return string
 */
if ( ! function_exists( 'tuougm_get_track_language_url' ) ) {
function tuougm_get_track_language_url( $track_id, $locale ) {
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
}

/**
 * Put the English track route before Bogo's broader language-prefixed rules.
 *
 * @param array $rules Existing rewrite rules.
 * @return array
 */
if ( ! function_exists( 'tuougm_prepend_english_track_rewrite_rule' ) ) {
function tuougm_prepend_english_track_rewrite_rule( $rules ) {
    $english_slug = function_exists( 'bogo_lang_slug' ) ? bogo_lang_slug( 'en_US' ) : 'en';
    $rule = '^' . preg_quote( $english_slug, '#' ) . '/tracks/([^/]+)/?$';
    $query = 'index.php?post_type=music_track&name=$matches[1]&lang=' . rawurlencode( $english_slug );
    return array( $rule => $query ) + $rules;
}
}
add_filter( 'rewrite_rules_array', 'tuougm_prepend_english_track_rewrite_rule', 20, 1 );

if ( ! function_exists( 'tuougm_story_request_filter' ) ) {
function tuougm_story_request_filter($query_vars) {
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

            // Prefer a story post over a matching category.
            $post = get_page_by_path($slug, OBJECT, 'story');
            if ($post) {
                // Preserve the story query and language.
                return array_merge(
                    $language_query,
                    array('post_type' => 'story', 'name' => $slug)
                );
            }

            // Resolve the category when no story matches.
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
}
add_filter('request', 'tuougm_story_request_filter');
