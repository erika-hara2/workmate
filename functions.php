<?php

/**
 * Base Setting
 */
add_theme_support('post-thumbnails');

/**
 * 暫定コード
 */
function my_admin_style()
{
    echo '<style>#edit-slug-box{display:block!important;}</style>' . PHP_EOL;
}
add_action('admin_print_styles', 'my_admin_style');

/**
 * functions.phpのコンポーネント化
 * functions-option・・・基本的な設定
 * functions-setting・・・cssの読み込み
 * function-hogehoge ・・・ その他、機能別で記述が必要な場合は別ファイルに記述してください
 */
add_action('after_setup_theme', 'load_custom_functions');
function load_custom_functions()
{
    require_once(get_template_directory() . "/functions/functions-setting.php");

    // オプション
    require_once(get_template_directory() . "/functions/functions-option.php");

    // ニュース
    require_once(get_template_directory() . "/functions/functions-news.php");

    // 導入実績バナー
    require_once(get_template_directory() . "/functions/functions-results.php");


    // ACF PRO オプションページ
    if (function_exists('acf_add_options_page')) {
        $option_page = acf_add_options_page(array(
            'page_title' => 'オプションページ',
            'menu_title' => 'オプションページ',
            'menu_slug' => 'opation_page_',
            'capability' => 'edit_posts',
            'redirect' => false
        ));
    }
}

function my_custom_revision()
{
    add_post_type_support('results',  'revisions');
    add_post_type_support('seminar', 'revisions');
    add_post_type_support('blog',    'revisions');
}
add_action('init', 'my_custom_revision');
