<?php

/**
 * 特集投稿タイプ定義
 */
add_action('init', 'create_news', 0);
function create_news() {
	$labels = array(
		'name' => _x('お知らせ', 'post type general name'),
		'singular_name' => _x('お知らせ', 'post type singular name'),
		'add_new' => _x('お知らせを追加', 'news'),
		'add_new_item' => __('お知らせを追加'),
		'edit_item' => __('お知らせの編集'),
		'new_item' => __('お知らせの記事'),
		'view_item' => __('投稿したお知らせを見る'),
		'search_items' => __('お知らせを検索'),
		'not_found' => __('お知らせが存在しません'),
		'not_found_in_trash' => __('ゴミ箱にお知らせは存在しません'),
		'parent_item_colon' => ''
	);
	$args = array(
		'labels' => $labels,
		'public' => true,
		'publicly_queryable' => true,
		'show_ui' => true,
		'query_var' => true,
		'rewrite' => array('slug' => 'news', 'with_front' => true),
		'capability_type' => 'post',
		'hierarchical' => false,
		'menu_position' => 4,
		'has_archive' => true,
		'supports' => array('title', 'editor', 'thumbnail', 'author')
	);
	register_post_type('news', $args);
	// END
	// カテゴリータクソノミー
	$news_category = array(
		'hierarchical' => true,
		'label' => 'お知らせカテゴリー',
		'rewrite' => array(
			'slug' => 'news_category'
		),
		'singular_label' => 'news_category'
	);
	register_taxonomy(
		'news_category',
		'news',
		$news_category
	);
}

