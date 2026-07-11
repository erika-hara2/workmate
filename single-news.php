<?php get_header(); ?>

<div class="news">
  <?php get_template_part("./inc/breadcrumbs"); ?>
  <section class="news-list contents-section">
    <div class="container">
      <div class="aside-wrappear">
        <main class="aside-left small-side-padding">

          <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>

              <div class="contents-title-wrappear">
                <div class="contents-title-inner">
                  <h2 class="contents-title">お知らせ</h2>
                </div>
              </div>

              <li class="news-list__item list-no-dot">
                <div class="news-list__body">
                  <div class="news-list__detail">
                    <div class="news-list__date">
                      <?php echo get_the_date('Y.m.d'); ?>
                    </div>

                    <?php
                    $terms = get_the_terms(get_the_ID(), 'news_category');
                    if ($terms && !is_wp_error($terms)) :
                    ?>
                      <div class="news-list__category">
                        <?php the_terms(get_the_ID(), 'news_category'); ?>
                      </div>
                    <?php endif; ?>
                  </div>

                  <h3 class="news-list__title-02">
                    <?php the_title(); ?>
                  </h3>
                </div>
              </li>

              <?php the_content(); ?>

              <!-- <?php socialButton(); ?> -->
              <!-- <?php pagerSingle(); ?> -->

            <?php endwhile; ?>
          <?php endif; ?>

        </main>

        <?php get_sidebar('news'); ?>

      </div>
    </div>
  </section>
</div>

<?php get_footer(); ?>