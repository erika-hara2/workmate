<?php
// いらないメタタグ削除
remove_action('wp_head', 'feed_links_extra', 3);
remove_action('wp_head', 'feed_links', 2);
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'index_rel_link');
remove_action('wp_head', 'parent_post_rel_link', 10, 0);
remove_action('wp_head', 'start_post_rel_link', 10, 0);
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0);
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'print_emoji_detection_script', 7);    //絵文字
remove_action('wp_print_styles', 'print_emoji_styles');        //絵文字
// END

remove_action('wp_head', 'wp_print_auto_sizes_contain_css_fix', 1); //WordPress6.7.1で自動追加される<style>タグへの対応

add_action('wp_head', 'add_noindex_attachment');

/**
 * 管理画面メニューから非表示
 */
function remove_menus()
{
    remove_menu_page('edit.php'); // 投稿.
}
add_action('admin_menu', 'remove_menus', 999);

/**
 * アドミンバーから非表示
 */
function remove_admin_bar_menus($wp_admin_bar)
{
    $wp_admin_bar->remove_menu('new-post'); // 新規投稿 / 投稿.
}
add_action('admin_bar_menu', 'remove_admin_bar_menus', 999);

/* メディアページをインデックスしない */
function add_noindex_attachment()
{
    if (is_attachment()) {
        echo '<meta name="robots" content="noindex,follow" />';
    }
}

/**
 * ユーザーエージェント
 * スマホのみの分岐
 */
function is_mobile()
{
    $useragents = array(
        'iPhone', // iPhone
        'iPod', // iPod touch
        'Android.*Mobile', // 1.5+ Android *** Only mobile
        'Windows.*Phone', // *** Windows Phone
        'dream', // Pre 1.5 Android
        'CUPCAKE', // 1.5+ Android
        'blackberry9500', // Storm
        'blackberry9530', // Storm
        'blackberry9520', // Storm v2
        'blackberry9550', // Storm v2
        'blackberry9800', // Torch
        'webOS', // Palm Pre Experimental
        'incognito', // Other iPhone browser
        'webmate' // Other iPhone browser
    );
    $pattern = '/' . implode('|', $useragents) . '/i';
    return preg_match($pattern, $_SERVER['HTTP_USER_AGENT']);
}



/**
 * 親ベージから子ページを分岐する
 * @return $post->post_parent
 */
function is_subpage()
{
    global $post;
    if (is_page() && $post->post_parent) {
        return $post->post_parent;
    } else {
        return false;
    }
}

/**
 * 特定の親ベージのスラッグ名を取得
 * @return $post->post_name
 */
function is_parent_slug()
{
    global $post;
    if (isset($post->post_parent)) {
        $post_data = get_post($post->post_parent);
        return $post_data->post_name;
    }
}


/**
 * 導入事例　カテゴリー
 * @param string $resultCat 
 */
function resultsCat($resultCat)
{
    $terms = get_the_terms(get_the_ID(), $resultCat);
    if ($terms) :
        foreach ($terms as $term) {
            echo  $term->name;
        }
    endif;
}

/**
 * 導入事例　カテゴリー
 * @param string $resultCat 
 */
function resultsCatSlug($resultCat)
{
    $terms = get_the_terms(get_the_ID(), $resultCat);
    if ($terms) :
        foreach ($terms as $term) {
            echo esc_url(home_url('/results/' . $term->slug . '/'));
        }
    endif;
}

/**
 * 導入事例　サービスカテゴリー(クラス追加)
 * @param string $resultCat_addClass 
 */
function resultsCat_addClass($resultCat_addClass)
{
    $terms = get_the_terms(get_the_ID(), $resultCat_addClass);
    if ($terms) :
        foreach ($terms as $term) {
            echo  '<li><span>' . $term->name . '</span></li>';
        }
    endif;
}


/**
 * 導入事例　サービスカテゴリのラベル（配列の0番目のみ表示）
 * @param string $result_cat
 */
function resultTitle($result_cat)
{
    $term_vars = get_the_terms(get_the_ID(), $result_cat);
    if ($term_vars) {
        echo $term_vars[0]->name;
    }
}




/**
 * For debug console
 * @param $data
 */
function console_log($data)
{
    echo '<script>';
    echo 'console.log(' . json_encode($data) . ')';
    echo '</script>';
}


//エディタのbボタン(strong)を任意のspanクラスに変更する
function modify_formats($settings)
{
    $formats = array(
        'bold' => array('inline' => 'span', 'classes' => 'strong')
    );
    $settings['formats'] = json_encode($formats);
    return $settings;
}
add_filter('tiny_mce_before_init', 'modify_formats');


// 更新日を取得する
function get_m_time($format)
{
    $modified_time = get_the_modified_time('Ymd');
    $published_time = get_the_time('Ymd');
    if ($published_time > $modified_time) {
        return get_the_time($format);
    } elseif ($published_time === $modified_time) {
        return null;
    } else {
        return get_the_modified_time($format);
    }
}

// 公開日と更新日を任意のフォーマットで返す
function get_mp_time()
{
    $format = 'Y.n.j';
    $published_time = get_the_time($format);
    if (get_m_time('Ymd')) {
        return '更新日: ' . get_m_time($format) .  '　公開日: ' . $published_time;
    }
    return '公開日: ' . $published_time;
}
