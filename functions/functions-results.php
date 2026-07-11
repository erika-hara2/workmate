<?php

/**
 * 【導入実績定義】
 */
add_action('init', 'create_results', 0);
function create_results()
{
    $top_type = array(
        'label' => '導入事例',
        'labels' => array(
            'name' => '導入事例',
            'singular_name' => '導入事例',
            'add_new_item' => '導入事例を追加',
            'new_item' => '新規導入事例',
            'view_item' => '導入事例を表示',
            'not_found' => '導入事例は見つかりませんでした',
            'not_found_in_trash' => 'ゴミ箱に導入事例はありません。',
            'search_items' => '導入事例を検索'
        ),
        'public' => true,
        'rewrite' => array('slug' => 'results', 'with_front' => false),
        'has_archive' => false,
        'show_ui' => true,
        'query_var' => false,
        'capability_type' => 'post',
        'hierarchical' => false,
        'menu_position' => 6,
        'can-export' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'author')
    );
    register_post_type('results', $top_type);

    // カテゴリータクソノミー(サービス)
    $results_category_taxonomy =
        array(
            'hierarchical' => true,
            'label' => 'サービスカテゴリー',
            'show_ui' => true,
            'query_var' => true,
            'rewrite' => true,
            'rewrite' => array(
                'slug' => 'results'
            ),
            'singular_label' => 'results_category'
        );
    register_taxonomy(
        'results_category',
        array('results', 'dxresults'),
        $results_category_taxonomy
    );

    // カテゴリータクソノミー(業種)
    $industry_category_taxonomy =
        array(
            'hierarchical' => true,
            'label' => '業種カテゴリー',
            'show_ui' => true,
            'query_var' => true,
            'public' => true,
            'rewrite' => true,
            'rewrite' => array(
                'slug' => 'results'
            ),
            'singular_label' => 'industry_category'
        );
    register_taxonomy(
        'industry_category',
        array('results', 'dxresults'),
        $industry_category_taxonomy
    );

    // カテゴリータクソノミー(企業規模)
    $number_category_taxonomy = array(
        'hierarchical' => true,
        'label' => '企業規模カテゴリー',
        'show_ui' => true,
        'query_var' => true,
        'public' => true,
        'rewrite' => array(
            'slug' => 'results'
        ),
        'singular_label' => 'number_category'
    );
    register_taxonomy(
        'number_category',
        array('results', 'dxresults'),
        $number_category_taxonomy
    );

    // カテゴリータクソノミー(特徴)
    $feature_category_taxonomy = array(
        'hierarchical' => true,
        'label' => '特徴カテゴリー',
        'show_ui' => true,
        'query_var' => true,
        'public' => true,
        'rewrite' => array(
            'slug' => 'results'
        ),
        'singular_label' => 'feature_category'
    );
    register_taxonomy(
        'feature_category',
        array('results', 'dxresults'),
        $feature_category_taxonomy
    );
}

add_action("init", 'create_results');



function page_post_control($query)
{
    if (is_admin() || !$query->is_main_query()) {
        return;
    }

    if ($query->is_post_type_archive('results')) {
        $paged = get_query_var('paged') ? get_query_var('paged') : 1;
        $query->set('paged', $paged);
        $query->set('post_type', 'results');
        $query->set('posts_per_page', '6');
        $query->set('orderby', 'date');
        $query->set('order', 'DESC');
    }
}
add_action('pre_get_posts', 'page_post_control');
