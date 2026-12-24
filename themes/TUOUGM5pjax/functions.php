<?php
/** Inspect the optional Core contract. Legacy ownership remains unchanged in STEP 01. */
function tuougm_theme_core_contract(): ?array {
    if ( ! function_exists( 'tuougm_core_contract' ) || ! function_exists( 'tuougm_core_claim' ) ) {
        return null;
    }
    $contract = tuougm_core_contract();
    return isset( $contract['major'], $contract['minor'], $contract['domains'], $contract['ready'] )
        && 1 === $contract['major'] && $contract['minor'] >= 0 ? $contract : null;
}

// Discovery only. No application domain is transferred in this step.
tuougm_theme_core_contract();

/*---------------------------------------------
 * アイキャッチ使用を宣言
 *--------------------------------------------*/
add_theme_support('post-thumbnails');
add_image_size('newthumb', 600, 400, true);

/** Enable native excerpt and custom-field editing for pages. */
add_action( 'init', function () {
	add_post_type_support( 'page', array( 'excerpt', 'custom-fields' ) );
}, 20 );

add_filter('pvc_post_views_display', '__return_false');

/*---------------------------------------------
 * 管理画面禁止
 *--------------------------------------------*/
add_action('admin_init', function () {
    if (
        current_user_can('subscriber') &&
        !wp_doing_ajax()
    ) {
        wp_redirect(home_url('/members/'));
        exit;
    }
});

/*---------------------------------------------
 * 固定ページビジュアルエディタ禁止
 *--------------------------------------------*/
function disable_visual_editor() {
	global $typenow;
	if ($typenow == 'page') {
		add_filter('user_can_richedit', 'disable_visual_editor_filter');
	}
}
function disable_visual_editor_filter() {
	return false;
}
add_action('load-post.php', 'disable_visual_editor');
add_action('load-post-new.php', 'disable_visual_editor');

/*---------------------------------------------
 * ウィジェット
 *--------------------------------------------*/
if(function_exists('register_sidebar')){
    register_sidebar( array( 'id' => 'sidebar-1' ) );
}
add_filter( 'widget_title', 'remove_widget_title_all' );
function remove_widget_title_all( $widget_title ) {
    return;
}

add_filter( 'bogo_use_flags','bogo_use_flags_false');
function bogo_use_flags_false(){
 return false;
}

/**
 * Include STORY entries in Bogo's per-post language handling.
 *
 * @param array $post_types Bogo-localizable post types.
 * @return array
 */
function tuougm_bogo_localizable_post_types( $post_types ) {
    $post_types = (array) $post_types;

    if ( ! in_array( 'story', $post_types, true ) ) {
        $post_types[] = 'story';
    }

    return $post_types;
}
add_filter( 'bogo_localizable_post_types', 'tuougm_bogo_localizable_post_types' );

add_filter('bogo_language_switcher_links', 'bogo_language_link_text_change');
function bogo_language_link_text_change ($links) {
    foreach ($links as $key => $value) {
        if('ja' === $value['locale']){
            $links[$key]['title'] = 'JP';
            $links[$key]['native_name'] = 'JP';
        }
        if('en_US' === $value['locale']){
            $links[$key]['title'] = 'EN';
            $links[$key]['native_name'] = 'EN';
        }

        // Track pages use the same post for both languages, with the English
        // version addressed through the /en/tracks/<slug>/ route.
        if ( is_singular( 'music_track' ) ) {
            $links[$key]['href'] = tuougm_get_track_language_url(
                get_queried_object_id(),
                $value['locale']
            );
        }
    }
    return $links;
}

/**
 * Return a music track URL for the requested display language.
 * English uses a Bogo-style path without requiring a translated post.
 *
 * @param int    $track_id Track post ID.
 * @param string $locale  Locale code.
 * @return string
 */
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

/**
 * Put the English track route before Bogo's broader language-prefixed rules.
 *
 * @param array $rules Existing rewrite rules.
 * @return array
 */
function tuougm_prepend_english_track_rewrite_rule( $rules ) {
    $english_slug = function_exists( 'bogo_lang_slug' ) ? bogo_lang_slug( 'en_US' ) : 'en';
    $rule = '^' . preg_quote( $english_slug, '#' ) . '/tracks/([^/]+)/?$';
    $query = 'index.php?post_type=music_track&name=$matches[1]&lang=' . rawurlencode( $english_slug );
    return array( $rule => $query ) + $rules;
}
add_filter( 'rewrite_rules_array', 'tuougm_prepend_english_track_rewrite_rule', 20, 1 );

/**
 * Refresh the stored rewrite rules once when the English track route changes.
 */
function tuougm_add_english_track_rewrite_rule() {
    // Refresh the stored rewrite rules once when this route is introduced.
    $rewrite_version = '2';
    if ( get_option( 'tuougm_english_track_rewrite_version' ) !== $rewrite_version ) {
        flush_rewrite_rules( false );
        update_option( 'tuougm_english_track_rewrite_version', $rewrite_version, false );
    }
}
add_action( 'init', 'tuougm_add_english_track_rewrite_rule', 20 );

/*---------------------------------------------
 * 余計なcssを削除
 *--------------------------------------------*/
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
remove_filter( 'wp_mail', 'wp_staticize_mail_emoji' );

add_action('wp_enqueue_scripts', function() {

    // 管理画面は除外
    if (is_admin()) return;

    // Gutenberg関連CSS削除
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');

    // Global Styles削除（念のため）
    wp_dequeue_style('global-styles');

}, 100);


// global-styles-inline-css を完全停止
add_filter('wp_enqueue_global_styles', '__return_false');


// 念のための保険（しつこい環境用）
remove_action('wp_enqueue_scripts', 'wp_enqueue_global_styles');
remove_action('wp_footer', 'wp_enqueue_global_styles', 1);


// embed系も不要なら削除
add_action('wp_enqueue_scripts', function() {

    if (is_admin()) return;

    wp_deregister_script('wp-embed');

}, 100);


/*---------------------------------------------
 * ツールバー非表示
 *--------------------------------------------*/
add_filter('show_admin_bar', '__return_false');

/*---------------------------------------------
 * ショートコード [url] [tmp_dir] [get_tmp] [title]
 *--------------------------------------------*/
add_filter('widget_text', 'do_shortcode' ); 
 
function shortcode_url() {
	return get_bloginfo('url');
}
add_shortcode('url', 'shortcode_url');

function shortcode_title() {
	return get_the_title();
}
add_shortcode('title', 'shortcode_title');

function shortcode_template_directory() {
	return get_template_directory_uri();
}
add_shortcode('tmp_dir', 'shortcode_template_directory');

function shortcode_get_template_part($atts) {
	extract(shortcode_atts(array(
	"slug" => 'templates/part',
	"name" => ''
			), $atts));
			ob_start();
			get_template_part($slug,$name);
			return ob_get_clean();
}
add_shortcode('get_tmp', 'shortcode_get_template_part'); // 例 [get_tmp slug="templates/part" name="breadcrumb"]

function clearboth() {
    return "<br class='clear'>";
}
add_shortcode('clear', 'clearboth');

function subFunc( $atts, $content = null ) {
    return '<div class="detail-sub">' . $content . '</div>';
}
add_shortcode('sub', 'subFunc');

function tuougm_wrap_shortcode( $atts, $content = null ) {
    $atts = shortcode_atts(
        array( 'class' => '' ),
        $atts,
        'wrap'
    );

    $classes = array( 'tuougm-wrap' );
    $custom_classes = preg_split( '/\s+/', trim( (string) $atts['class'] ), -1, PREG_SPLIT_NO_EMPTY );

    foreach ( $custom_classes as $class_name ) {
        $class_name = sanitize_html_class( $class_name );

        if ( '' !== $class_name && ! in_array( $class_name, $classes, true ) ) {
            $classes[] = $class_name;
        }
    }

    return '<div class="' . esc_attr( implode( ' ', $classes ) ) . '">' . do_shortcode( (string) $content ) . '</div>';
}
add_shortcode( 'wrap', 'tuougm_wrap_shortcode' );

function blockFunc( $atts, $content = null ) {
	extract( shortcode_atts( array(
        'ttl'     => '',
        'url'   => '',
    ), $atts ) );
    return '<blockquote>' . $content . '</blockquote><cite><a href="'.$url.'" target="_blank">'.$ttl.'</a></cite>';
}
add_shortcode('block', 'blockFunc');

/*---------------------------------------------
 * ページネーション
 *--------------------------------------------*/

function pagination($pages = '', $range = 4){
     $showitems = ($range * 2)+1;  
     global $paged;
     if(empty($paged)) $paged = 1;
     if($pages == ''){
         global $wp_query;
         $pages = $wp_query->max_num_pages;
         if(!$pages){
             $pages = 1;
         }
     }   

     if(1 != $pages){
         echo "<div class=\"pagination flex_wrap_center\">";
		 if($paged > 1) echo "<a href='".get_pagenum_link($paged - 1)."' class='pg_pre'></a>";
         //if($paged > 2 && $paged > $range+1 && $showitems < $pages) echo "<a href='".get_pagenum_link(1)."'>1</a><span>…</span>";
		 
         for ($i=1; $i <= $pages; $i++){
			 if($paged == $pages){
				 $range = 2;
			 }
             if (1 != $pages &&( !($i >= $paged+$range+1 || $i <= $paged-$range-1) || $pages <= $showitems )){
                 echo ($paged == $i)? "<span class=\"current\">".$i."</span>":"<a href='".get_pagenum_link($i)."' class=\"inactive\">".$i."</a>";
             }
         }
		 if ($paged < $pages-1 &&  $paged+$range-1 < $pages && $showitems < $pages) echo "<span>…</span><a href='".get_pagenum_link($pages)."'>".$pages."</a>";
         if ($paged < $pages) echo "<a href=\"".get_pagenum_link($paged + 1)."\" class='pg_next'></a>";
         echo "</div>\n";
     }
}

/*---------------------------------------------
 * ビジュアルエディターcss読み込み
 *--------------------------------------------*/ 
add_editor_style('editor-style.css');
 
function custom_editor_settings( $initArray ) {
    $initArray['body_class'] = 'editor-area';
    return $initArray;
}
 
add_filter( 'tiny_mce_before_init', 'custom_editor_settings' );




//★投稿画面のカテゴリー階層を正常表示
function lig_wp_category_terms_checklist_no_top( $args, $post_id = null ) {
	$args['checked_ontop'] = false;
	return $args;
}
add_action( 'wp_terms_checklist_args', 'lig_wp_category_terms_checklist_no_top' );


/*---------------------------------------------
 * カスタム投稿追加
 *--------------------------------------------*/ 

$tuougm_core_membership_claimed = ( static function (): bool {
    $contract = tuougm_theme_core_contract();
    $domains = array( 'content', 'membership', 'music', 'rest', 'shortcodes', 'admin' );
    sort( $domains, SORT_STRING );
    if ( ! $contract || array_diff( $domains, $contract['ready'] ) ) {
        return false;
    }
    $claim = tuougm_core_claim( $domains, 1, 0 );
    return ! empty( $claim['ok'] ) && $domains === $claim['claimed'];
} )();
if ( $tuougm_core_membership_claimed ) {
    // Core supplies authorized context; the theme owns the shared HTML.
    add_filter( 'tuougm_core_track_detail_renderer', static function () {
        return static function ( array $context ) {
            $initial_level = ob_get_level();
            ob_start();
            try {
                $loaded = get_template_part( 'template-parts/music/track-detail', null, $context );
                $html = ob_get_contents();
            } finally {
                while ( ob_get_level() > $initial_level ) {
                    ob_end_clean();
                }
            }
            return false === $loaded ? new WP_Error( 'tuougm_renderer_unavailable' ) : $html;
        };
    } );
}
if ( ! $tuougm_core_membership_claimed ) {
    require get_template_directory() . '/inc/content-legacy.php';
    require get_template_directory() . '/inc/membership-legacy.php';
}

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

            // 投稿が存在するか確認
            $post = get_page_by_path($slug, OBJECT, 'story');
            if ($post) {
                // 投稿として処理
                return array_merge(
                    $language_query,
                    array('post_type' => 'story', 'name' => $slug)
                );
            }

            // タームとして処理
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
add_filter('request', 'tuougm_story_request_filter');
/*---------------------------------------------
 * 管理画面カスタマイズ
 *--------------------------------------------*/ 
if ( ! $tuougm_core_membership_claimed ) {
add_action(
    'show_user_profile',
    'tuougm_user_level'
);

add_action(
    'edit_user_profile',
    'tuougm_user_level'
);

function tuougm_user_level($user){
?>
    <h2>TUOUGM</h2>

    <table class="form-table">
        <tr>
            <th>SIN LEVEL</th>
            <td>
                <?php echo esc_html(
                    get_user_meta(
                        $user->ID,
                        'sin_level',
                        true
                    )
                ); ?>
            </td>
        </tr>
		<tr>
            <th>MENBERSHIP LEVEL</th>
            <td>
                <?php echo esc_html(
                    get_user_meta(
                        $user->ID,
                        'membership_level',
                        true
                    )
                ); ?>
            </td>
        </tr>
    </table>
<?php
}


}

add_filter('wp_mail_from', function() {
    return 'info@zakubaka.com';
});

add_filter('wp_mail_from_name', function() {
    return 'TUOUGM';
});

if ( ! $tuougm_core_membership_claimed ) {
/**
 * SIN LEVEL カラム追加
 */
add_filter('manage_users_columns', function($columns){

    $columns['sin_level'] = 'SIN LEVEL';
    $columns['membership_level'] = 'CLEARANCE';

    return $columns;

});

/**
 * SIN LEVEL / CLEARANCE 表示
 */
add_filter(
    'manage_users_custom_column',
    function($output, $column_name, $user_id){

        if($column_name === 'sin_level'){

            $level = get_user_meta(
                $user_id,
                'sin_level',
                true
            );

            if($level === ''){
                $level = 1;
            }

            return sprintf(
                'LEVEL %02d',
                intval($level)
            );

        }

        if($column_name === 'membership_level'){

            $level = intval(
                get_user_meta(
                    $user_id,
                    'membership_level',
                    true
                )
            );

            $names = [
                1 => 'MEMBER',
                2 => 'SUPPORTER',
				3 => 'PREMIUM',
            ];

            return $names[$level] ?? 'MEMBER';

        }

        return $output;

    },
    10,
    3
);

add_action(
    'show_user_profile',
    'tuougm_user_levels_field'
);

add_action(
    'edit_user_profile',
    'tuougm_user_levels_field'
);

function tuougm_user_levels_field($user){

    if(!current_user_can('manage_options')){
        return;
    }

    $sinLevel = get_user_meta(
        $user->ID,
        'sin_level',
        true
    );

    $membershipLevel = get_user_meta(
        $user->ID,
        'membership_level',
        true
    );
?>
<h2>TUOUGM STATUS</h2>

<table class="form-table">

<tr>
<th>SIN LEVEL</th>
<td>
<input
    type="number"
    name="sin_level"
    value="<?php echo esc_attr($sinLevel); ?>"
    min="1"
>
</td>
</tr>

<tr>
<th>CLEARANCE</th>
<td>
<select name="membership_level">
    <option value="1" <?php selected($membershipLevel,1); ?>>
        MEMBER
    </option>

    <option value="2" <?php selected($membershipLevel,2); ?>>
        ARCHIVIST
    </option>

    <option value="3" <?php selected($membershipLevel,3); ?>>
        KEEPER
    </option>
</select>
</td>
</tr>

</table>
<?php
}
add_action(
    'personal_options_update',
    'tuougm_save_user_levels'
);

add_action(
    'edit_user_profile_update',
    'tuougm_save_user_levels'
);






}

/*---------------------------------------------
 * TUOUGM MUSIC DATA
 *---------------------------------------------*/
if ( ! $tuougm_core_membership_claimed ) {
    require_once get_template_directory() . '/inc/music-data.php';
}
if ( ! $tuougm_core_membership_claimed ) {
    require_once get_template_directory() . '/inc/music-track-detail.php';
}


/*---------------------------------------------
 * TUOUGM PLAYER DATA API
 * 会員レベルに応じてプレイヤーへ返すアルバムを絞り込む
 * access: 0=PUBLIC / 1=MEMBER / 2=SUPPORTER / 3=PREMIUM
 *---------------------------------------------*/
if ( ! $tuougm_core_membership_claimed ) {
function tuougm_player_catalog() {

    $albums = [];

    $query = new WP_Query([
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
}



if ( ! $tuougm_core_membership_claimed ) {
add_action('rest_api_init', function() {
    register_rest_route('tuougm/v1', '/player', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'callback' => function() {
            $level = tuougm_player_access_level();
            // Archive classification is display-only; authorize both album types here.
            $albums = array_values(array_filter(
                tuougm_player_catalog(),
                function($album) use ($level) {
                    return intval($album['required_level']) <= $level;
                }
            ));

            $response = new WP_REST_Response([
                'version' => 1,
                'access_level' => $level,
                'albums' => $albums,
            ]);
            $response->header('Cache-Control', 'private, no-store, max-age=0');
            return $response;
        },
    ]);
});
}
if ( $tuougm_core_membership_claimed ) {
    add_filter( 'tuougm_core_music_shortcode_renderer', static function () {
        return static function ( array $context ): string {
            $album = 'album' === $context['kind'];
            return sprintf(
                $album
                    ? '<p class="mbtn_wrap"><button type="button" class="tuougm-track-trigger tuougm-album-trigger" data-player-album="%1$d" aria-label="アルバム「%2$s」を再生"><span class="tuougm-track-trigger__icon" aria-hidden="true">▶</span><span class="tuougm-track-trigger__title">%3$s</span></button></p>'
                    : '<p class="mbtn_wrap"><button type="button" class="tuougm-track-trigger" data-player-track="%1$d" aria-label="%2$sを再生"><span class="tuougm-track-trigger__icon" aria-hidden="true">▶</span><span class="tuougm-track-trigger__title">%3$s</span></button></p>',
                $context['id'], esc_attr( $context['title'] ), esc_html( $context['title'] )
            );
        };
    } );
}
if ( ! $tuougm_core_membership_claimed ) {
    require_once get_template_directory() . '/inc/tuougm-track-inserter.php';
}
require_once get_template_directory() . '/inc/tuougm-shortcode-inserter.php';

/** Load frontend assets through WordPress dependency management. */
function tuougm_enqueue_frontend_assets() {
    $uri = get_template_directory_uri();
    $dir = get_template_directory();
    $version = static function ( $path ) use ( $dir ) {
        return (string) filemtime( $dir . $path );
    };

    wp_enqueue_style( 'tuougm-modaal', $uri . '/vendor/modaal/0.4.4/modaal.min.css', array(), '0.4.4' );
    wp_enqueue_style( 'tuougm-module', $uri . '/css/module.css', array( 'tuougm-modaal' ), $version( '/css/module.css' ) );
    wp_enqueue_style( 'tuougm-style', $uri . '/css/style.css', array( 'tuougm-module' ), $version( '/css/style.css' ) );

    if ( is_front_page() ) {
        wp_enqueue_style( 'tuougm-stackism-feature', $uri . '/css/stackism-feature.css', array( 'tuougm-style' ), $version( '/css/stackism-feature.css' ) );
        wp_enqueue_script( 'tuougm-stackism-feature', $uri . '/js/stackism-feature.js', array( 'jquery', 'tuougm-pjax' ), $version( '/js/stackism-feature.js' ), true );
        wp_localize_script( 'tuougm-stackism-feature', 'tuougmStackismConfig', array(
            'videoId' => 'ar8pi5OeDuY',
        ) );
    }

    wp_enqueue_script( 'jquery' );
    wp_enqueue_script( 'tuougm-modaal', $uri . '/vendor/modaal/0.4.4/modaal.min.js', array( 'jquery' ), '0.4.4', true );
    wp_enqueue_script( 'tuougm-swup', $uri . '/vendor/swup/4.10.0/Swup.umd.js', array(), '4.10.0', true );
    wp_enqueue_script( 'tuougm-swup-head', $uri . '/vendor/swup/2.3.1/SwupHeadPlugin.umd.js', array( 'tuougm-swup' ), '2.3.1', true );
    wp_enqueue_script( 'tuougm-pjax', $uri . '/js/pjax.js', array( 'jquery', 'tuougm-swup-head' ), $version( '/js/pjax.js' ), true );
    wp_enqueue_script( 'tuougm-common', $uri . '/js/common.js', array( 'jquery', 'tuougm-modaal', 'tuougm-pjax' ), $version( '/js/common.js' ), true );
    wp_enqueue_script( 'tuougm-accordion', $uri . '/js/accordion.js', array( 'jquery', 'tuougm-common' ), $version( '/js/accordion.js' ), true );
    wp_enqueue_script( 'tuougm-player', $uri . '/js/audio(5)-track-trigger.js', array( 'jquery', 'tuougm-accordion' ), $version( '/js/audio(5)-track-trigger.js' ), true );
    wp_add_inline_script( 'tuougm-player', 'window.tuougmPlayerConfig = ' . wp_json_encode( array( 'restNonce' => wp_create_nonce( 'wp_rest' ) ) ) . ';', 'before' );
    wp_enqueue_script( 'tuougm-home-singles', $uri . '/js/home-singles-carousel.js', array( 'tuougm-player' ), $version( '/js/home-singles-carousel.js' ), true );
    wp_enqueue_script( 'tuougm-lyrics', $uri . '/js/lyric.js', array( 'jquery', 'tuougm-player' ), $version( '/js/lyric.js' ), true );
    wp_enqueue_style( 'tuougm-track-modal', $uri . '/css/music-track-modal.css', array( 'tuougm-style' ), $version( '/css/music-track-modal.css' ) );
    wp_enqueue_script( 'tuougm-track-modal', $uri . '/js/music-track-modal.js', array( 'jquery', 'tuougm-modaal', 'tuougm-pjax' ), $version( '/js/music-track-modal.js' ), true );
    wp_add_inline_script( 'tuougm-track-modal', 'window.tuougmTrackModalConfig = ' . wp_json_encode( array(
        'endpoint' => rest_url( 'tuougm/v1/track-detail' ), 'nonce' => wp_create_nonce( 'wp_rest' ),
    ) ) . ';', 'before' );
}
add_action( 'wp_enqueue_scripts', 'tuougm_enqueue_frontend_assets' );
