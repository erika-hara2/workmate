<div class="top-main-visual-v8" id="">
    <div class="for-pc">
        <div class="top-main-visual-v8__inner">
            <div class="top-main-visual-v8__text">
                <h2>
                    <span><?php echo $args['mv_title_deco'] ?? ''; ?></span>
                    <br><?php echo $args['mv_title'] ?? ''; ?>
                </h2>
                <div class="cta-base__link">
                    <a class="btn  btn--yellow btn--circle btn--xs" href="<?php echo esc_url(home_url('/request/')); ?>">
                        <span>資料を請求する</span>
                    </a>
                    <a class="btn btn--blue btn--circle btn--xs" href="<?php echo esc_url(home_url('/trial/')); ?>">
                        <!-- <span class="btn--blue__label">いますぐ試してみる</span> -->
                        <span>無料トライアル</span>
                    </a>
                </div>
            </div>
            <div class="top-main-visual-v8__img">
                <img class="" src="<?php echo get_template_directory_uri(); ?>/images/<?php echo $args['img_mv'] ?? ''; ?>" alt="" width="<?php echo $args['img_mv_width'] ?? ''; ?>" height="<?php echo $args['img_mv_height'] ?? ''; ?>">
            </div>
        </div>
        <!-- スライド -->


    </div>
    <div class="for-sp">
        <div class="top-main-visual-v8__sp">
            <div class="top-main-visual-v8__text">
                <h2>
                    <strong><?php echo $args['mv_title_deco'] ?? ''; ?></strong><br><?php echo $args['mv_title'] ?? ''; ?>
                </h2>
                <img class="" src="<?php echo get_template_directory_uri(); ?>/images/<?php echo $args['img_mv_sp'] ?? ''; ?>" alt="" width="<?php echo $args['img_mv_sp_width'] ?? ''; ?>" height="<?php echo $args['img_mv_sp_height'] ?? ''; ?>">
                <div class="cta-base__link">
                    <a class="btn btn--yellow btn--circle  btn--xs btn--arrow_right" href="<?php echo esc_url(home_url('/request/')); ?>">
                        <span>資料請求をする</span>
                    </a>
                    <a class="btn btn--blue btn--circle  btn--xs btn--arrow_right" href="<?php echo esc_url(home_url('/trial/')); ?>">
                        <!-- <span class="btn--blue__label">いますぐ試してみる</span> -->
                        <span>トライアル</span>
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>