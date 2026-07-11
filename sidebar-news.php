<aside class="aside-right">
  <div class="sidebar-wrappear">
    <div class="contents-sub__title">カテゴリー</div>
    <ul class="sidebar-list__lists">
      <?php
      $terms = get_terms('news_category');
      ?>
      <?php foreach ($terms as $term) : ?>
        <li class="sidebar-list__list list-no-dot">
          <div class="sidebar-list__body"><a href="<?php echo get_term_link($term); ?>"><?php echo $term->name; ?></a></div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="sidebar-wrappear">
    <div class="contents-sub__title">新着記事</div>
    <ul class="sidebar-list__lists">
      <?php
      $loop = new WP_Query(array(
        'post_type'   => 'news',
        'posts_per_page' => '5',
        'order' => 'DESC',
        'taxonomy' => 'news_category',
      ));
      while ($loop->have_posts()) : $loop->the_post();
      ?>
        <li class="sidebar-list__list2 list-no-dot">
          <div class="sidebar-list__body">
            <div class="sidebar-list__detail">
              <div class="sidebar-list__date">
                <?php echo date('Y.m.d', strtotime($post->post_date)); ?>
              </div>
              <?php
              $terms = get_the_terms($loop->ID, 'news_category');
              if ($terms && is_array($terms)) :
              ?>
                <div class="sidebar-list__category">
                  <?php foreach ($terms as $news_category) : ?>
                    <?php
                    $term_link = get_term_link($news_category);
                    echo esc_html($news_category->name);
                    ?>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
            <a href="<?php the_permalink(); ?>" id="news-post-<?php the_ID(); ?>">
              <div class="sidebar-list__title">
                <?php if (mb_strlen($post->post_title) > 60) : ?>
                  <?php echo mb_substr(strip_tags($post->post_title), 0, 60) . '…'; ?>
                <?php else : ?>
                  <?php echo $post->post_title; ?>
                <?php endif; ?>
              </div>
            </a>
          </div>
        </li>
      <?php endwhile; ?>
    </ul>
  </div>
  <div class="sidebar-wrappear">
    <div class="contents-sub__title">アーカイブ</div>
    <?php
    $year = NULL;
    $args = array(
      'post_type' => 'news',
      'orderby' => 'date',
      'posts_per_page' => -1
    );
    $the_query = new WP_Query($args);
    ?>
    <?php if ($the_query->have_posts()) : ?>
      <ul class="sidebar-list__lists">
        <?php while ($the_query->have_posts()) : $the_query->the_post(); ?>
          <?php if ($year != get_the_date('Y')) : ?>
            <?php $year = get_the_date('Y'); ?>
            <?php echo '<li class="sidebar-list__list list-no-dot"><div class="sidebar-list__body"><a href="' . home_url('/', 'http') . 'news/' . $year . '">' . $year . '</a></div></li>'; ?>
          <?php endif; ?>
        <?php endwhile; ?>
      </ul>
    <?php endif; ?>
    <?php wp_reset_postdata(); ?>
  </div>
</aside>