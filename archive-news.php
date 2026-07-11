<?php get_header(); ?>

<div class="news">
  <?php get_template_part("./inc/breadcrumbs"); ?>
  <section class="news-list contents-section">

    <div class="aside-wrappear">
      <main class="aside-left small-side-padding">
        <div class="contents-title-wrappear">
          <div class="contents-title-inner">
            <h2 class="contents-title">お知らせ</h2>
          </div>
        </div>

        <?php get_query_var('year'); ?>
        <?php if (is_year()) : ?>
          <h3 class="contents-sub-title--bg-gray">アーカイブ：<?php echo $year; ?>年</h3>
        <?php endif; ?>


        <ul class="news-list__list">
          <?php
          $loop = new WP_Query(array(
            'post_type'   => 'news',
            'posts_per_page' => '15',
            'order' => 'DESC',
            'taxonomy' => 'news_category',
            'year' => $year,
            'paged' => get_query_var('paged', 1),
            'tax_query' => array(
              array(
                'taxonomy' => 'news',
                'field' => 'slug',
                'taxonomy' => 'news_category',
                'terms' => 'product',
                'operator' => 'NOT IN',
              ),
            ),

          ));
          while ($loop->have_posts()) : $loop->the_post();
          ?>
            <li class="news-list__item list-no-dot">
              <a href="<?php the_permalink(); ?>" id="news-post-<?php the_ID(); ?>" class="news-list__link">
                <div class="news-list__body">
                  <div class="news-list__detail">
                    <div class="news-list__date"><?php echo date('Y.m.d', strtotime($post->post_date)); ?></div>

                    <?php
                    $terms = get_the_terms($loop->ID, 'news_category');
                    if ($terms && is_array($terms)) :
                    ?>
                      <div class="news-list__category">
                        <?php
                        foreach ($terms as $news_category) :
                          $term_link = get_term_link($news_category);
                        ?>
                          <?php echo esc_html($news_category->name); ?>
                        <?php
                        endforeach;
                        ?>
                      </div>
                    <?php
                    endif;
                    ?>
                  </div>

                  <h3 class="news-list__title">
                    <?php if (mb_strlen($post->post_title) > 60) : ?>
                      <?php echo mb_substr(strip_tags($post->post_title), 0, 60) . '…'; ?>
                    <?php else : ?>
                      <?php echo $post->post_title; ?>
                    <?php endif; ?>
                  </h3>
                </div>
              </a>
            </li>
          <?php endwhile; ?>
        </ul>

        <nav class="pagination">
          <?php
          echo paginate_links(array(
            'format' => '/page/%#%',
            'current' => max(1, get_query_var('paged')),
            'total' => $loop->max_num_pages,
            'prev_text' => '',
            'next_text' => '',
            'type' => 'list'
          ));
          ?>
        </nav>

        <!-- pagination end -->
      </main>


      <?php get_sidebar('news'); ?>

    </div>
    <!-- aside-wrappear -->


  </section>

</div>

<?php get_footer(); ?>