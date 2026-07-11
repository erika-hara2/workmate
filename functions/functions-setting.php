<?php
function theme_name_files()
{
    //jQuery読み込み
    wp_enqueue_script('jquery');
}
add_action('wp_enqueue_scripts', 'theme_name_files');

function add_files()
{

    global $template;
    $_template = basename($template);
    date_default_timezone_set('Asia/Tokyo');
    $today = date("YmdHis");

    //トップ
    if (is_front_page()) {
        wp_enqueue_style('front_page', get_template_directory_uri() . '/css/front_page.css');
        wp_enqueue_script('frong_page_js', get_template_directory_uri() . '/js/front_page_js.js', array('jquery'), '', true);
    }


    //お知らせ一覧
    if (is_post_type_archive('news')) {
        wp_enqueue_style('archive_news', get_template_directory_uri() . '/css/archive_news.css');
        wp_enqueue_script('archive_news_js', get_template_directory_uri() . '/js/archive_news_js.js', array('jquery'), '', true);
    }



    //news カテゴリページ
    if (is_parent_slug() === 'news' || is_tax('news_category')) {
        wp_enqueue_style('page_news_category', get_template_directory_uri() . '/css/page_news_category.css');
        wp_enqueue_script('page_news_category_js', get_template_directory_uri() . '/js/page_news_category_js.js', array('jquery'), '', true);
    }


    //お知らせ詳細
    if ((is_singular('news'))) {
        wp_enqueue_style('single_news', get_template_directory_uri() . '/css/single_news.css');
        wp_enqueue_script('single_news_js', get_template_directory_uri() . '/js/single_news_js.js', array('jquery'), '', true);
    }


    //404
    if (is_404()) {
        wp_enqueue_style('no_page', get_template_directory_uri() . '/css/no_page.css');
        wp_enqueue_script('no_page_js', get_template_directory_uri() . '/js/no_page_js.js', array('jquery'), '', true);
    }
}

add_action('wp_enqueue_scripts', 'add_files');
