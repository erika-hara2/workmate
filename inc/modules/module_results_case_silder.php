<div class="results-case-slider">
    <div class="results-case-slider__set">
        <?php
        $posts = get_posts(array(
            'post_type' => 'results',
            'posts_per_page' => 6,
            'post_status' => 'publish',
        ));
        ?>
        <?php if ($posts) : ?>
            <ul class="results-case-slider__list">
                <?php foreach ($posts as $post) : ?>
                    <?php if (get_post_status($post->ID) === 'publish') : ?>
                        <?php
                        $logo = get_field('results_logo');
                        $title = get_field('results_title_1');
                        ?>
                        <li class="results-case-slider__item">
                            <a href="<?php echo get_permalink($post->ID); ?>" class="results-case-slider__link">
                                <div class="results-case-slider__wrap">
                                    <div class="results-case-slider__img">
                                        <img src="<?php echo $logo['sizes']['large'] ?? ''; ?>" alt="" width="100%" height="auto">
                                    </div>
                                    <div class="results-case-slider__body">
                                        <h3 class="results-case-slider__title"><?php echo $title; ?></h3>
                                        <div class="results-case-slider__company"><?php echo get_field('results_company'); ?></div>
                                        <ul class="results-case-slider__detail">
                                            <li class=""><span>業種：<?php resultsCat('industry_category'); ?></span></li>
                                            <li class=""><span>拠点数：<?php echo get_field('results_base'); ?>拠点</span><span>従業員数：<?php resultsCat('number_category'); ?></span></li>
                                        </ul>
                                    </div>
                                </div>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php wp_reset_postdata(); ?>
            </ul>
        <?php endif; ?>
    </div>
    <div class="results-case-slider__more">
        <a class="btn btn--large btn--blue btn--circle btn--arrow_right" href="<?php echo esc_url(home_url('/' . $args['case_url'] . '/')); ?>">
            <span>導入事例をもっと見る</span>
        </a>
    </div>
</div>