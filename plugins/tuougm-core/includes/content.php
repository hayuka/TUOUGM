<?php
/** Content registration definitions. Binding occurs only after an accepted claim. */
namespace TUOUGM\Core\Content;

function customize_post_archive($args, $post_type) {

    if($post_type === 'post'){

        $args['labels'] = [
            'name'               => 'ガンプラ×メタルプロジェクト最新情報',
            'singular_name'      => '最新情報',
            'add_new'            => '新規追加',
            'add_new_item'       => '新規投稿を追加',
            'edit_item'          => '投稿を編集',
            'new_item'           => '新規投稿',
            'view_item'          => '投稿を見る',
            'search_items'       => '投稿を検索',
            'not_found'          => '投稿が見つかりません',
            'all_items'          => '投稿一覧',
            'menu_name'          => '最新情報',
        ];
		$args['has_archive'] = 'archives';

        $args['rewrite'] = [
            'slug' => 'archives',
            'with_front' => false
        ];

        $args['show_in_rest'] = true;

    }

    return $args;

}

function create_post_type() {
  register_post_type( 'gallery',
    array(
      'labels' => array(
        'name' => __( 'gallery' ),
        'singular_name' => __( 'gallery' )
      ),
      'public' => true,
      'supports' => array( 'title', 'thumbnail', 'excerpt'),
      'menu_position' =>5,
      'has_archive' => true,
	  'rewrite' => array('with_front' => false),
    )
  );
  register_taxonomy(
    'gallery-cat',
    'gallery',
    array(
      'hierarchical' => true,
      'update_count_callback' => '_update_post_term_count',
      'label' => 'galleryのカテゴリー',
      'singular_label' => 'galleryのカテゴリー',
      'public' => true,
      'show_ui' => true
    )
  );
}

function tuougm_register_story_post_type() {

    $labels = array(
        'name'               => 'Story Archives',
        'singular_name'      => 'Story Archive',
        'menu_name'          => 'Story Archives',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Story Archive',
        'edit_item'          => 'Edit Story Archive',
        'new_item'           => 'New Story Archive',
        'view_item'          => 'View Story Archive',
        'search_items'       => 'Search Story Archives',
        'not_found'          => 'No story archives found',
        'all_items'          => 'All Story Archives',
    );

    $args = array(
        'labels'             => $labels,

        'public'             => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_rest'       => true,
        'publicly_queryable' => true,

        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-book-alt',

        'supports'           => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt',
            'author',
            'revisions',
        ),

        'has_archive'        => true,



        'rewrite' => array(
            'slug'       => 'story',
            'with_front' => false,
        ),
    );

    register_post_type(
        'story',
        $args
    );
}



function tuougm_register_story_category() {

    $labels = array(
        'name'              => 'Story Categories',
        'singular_name'     => 'Story Category',
        'menu_name'         => 'Story Categories',

        'all_items'         => 'All Categories',
        'parent_item'       => 'Parent Category',
        'parent_item_colon' => 'Parent Category:',
        'edit_item'         => 'Edit Category',
        'update_item'       => 'Update Category',
        'add_new_item'      => 'Add New Category',
        'new_item_name'     => 'New Category Name',
    );

    register_taxonomy(
        'story_category',
        array('story'),
        array(
            'labels'            => $labels,

            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,



            'hierarchical'      => true,



            'rewrite' => array(
                'slug'         => 'story',
                'with_front'   => false,
                'hierarchical' => true,
            ),
        )
    );
}



function tuougm_register_story_timeline() {

    $labels = array(
        'name'          => 'Timeline',
        'singular_name' => 'Timeline',
        'menu_name'     => 'Timeline',
    );

    register_taxonomy(
        'story_timeline',
        array('story'),
        array(
            'labels'            => $labels,

            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,


            'hierarchical'      => true,

            'rewrite' => array(
                'slug'       => 'timeline',
                'with_front' => false,
            ),
        )
    );
}



function tuougm_register_story_type() {

    $labels = array(
        'name'          => 'type',
        'singular_name' => 'type',
        'menu_name'     => 'type',
    );

    register_taxonomy(
        'story_type',
        array('story'),
        array(
            'labels'            => $labels,

            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,


            'hierarchical'      => true,

            'rewrite' => array(
                'slug'       => 'type',
                'with_front' => false,
            ),
        )
    );
}



function tuougm_register_related_character() {

    $labels = array(
        'name'          => 'Related Characters',
        'singular_name' => 'Related Character',
        'menu_name'     => 'Related Characters',
    );

    register_taxonomy(
        'related_character',
        array('story'),
        array(
            'labels'            => $labels,

            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,

            'hierarchical'      => false,

            'rewrite' => array(
                'slug'       => 'character',
                'with_front' => false,
            ),
        )
    );
}



function tuougm_register_related_location() {

    $labels = array(
        'name'          => 'Related Locations',
        'singular_name' => 'Related Location',
        'menu_name'     => 'Related Locations',
    );

    register_taxonomy(
        'related_location',
        array('story'),
        array(
            'labels'            => $labels,

            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,

            'hierarchical'      => false,

            'rewrite' => array(
                'slug'       => 'location',
                'with_front' => false,
            ),
        )
    );
}



function tuougm_register_music_cpts() {


	register_post_type('music_album', [
		'labels' => [
			'name'          => 'Albums',
			'singular_name' => 'Album',
			'add_new'       => 'Add Album',
			'add_new_item'  => 'Add New Album',
			'edit_item'     => 'Edit Album',
			'new_item'      => 'New Album',
			'view_item'     => 'View Album',
			'search_items'  => 'Search Albums',
			'not_found'     => 'No albums found',
		],
		'public'        => true,
		'show_ui'       => true,
		'show_in_menu'  => true,
		'show_in_rest'  => true,
		'menu_position' => 5,
		'menu_icon'     => 'dashicons-album',
		'supports'      => [
			'title',
			'editor',
			'thumbnail',
			'author',
		],
		'has_archive'   => true,
		'rewrite'       => [
			'slug' => 'albums',
		],
	]);


	register_post_type('music_track', [
		'labels' => [
			'name'          => 'Tracks',
			'singular_name' => 'Track',
			'add_new'       => 'Add Track',
			'add_new_item'  => 'Add New Track',
			'edit_item'     => 'Edit Track',
			'new_item'      => 'New Track',
			'view_item'     => 'View Track',
			'search_items'  => 'Search Tracks',
			'not_found'     => 'No tracks found',
		],
		'public'        => true,
		'show_ui'       => true,
		'show_in_menu'  => true,
		'show_in_rest'  => true,
		'menu_position' => 6,
		'menu_icon'     => 'dashicons-format-audio',
		'supports'      => [
			'title',
			'editor',
			'thumbnail',
			'author',
		],
		'has_archive'   => true,
		'rewrite'       => [
			'slug' => 'tracks',
		],
	]);
}


/** Bind the original callbacks once, in their original content order. */
function bind(): void {
    add_filter('register_post_type_args', __NAMESPACE__ . '\\customize_post_archive', 10, 2);
    add_action('init', 'create_post_type');
    add_action('init', 'tuougm_register_story_post_type');
    add_action('init', 'tuougm_register_story_category');
    add_action('init', 'tuougm_register_story_timeline');
    add_action('init', 'tuougm_register_story_type');
    add_action('init', 'tuougm_register_related_character');
    add_action('init', 'tuougm_register_related_location');
    add_action('init', 'tuougm_register_music_cpts');
}
