<ul class="document-list">
    <li class="document-list__item">
        <a href="<?php echo esc_url(home_url('/document/')); ?>" id="<?php echo $args['ebook_id01'] ?? ''; ?>">
            <div class="document-list__img">
                <p class="document-list__imgset">
                    <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/images/common/ebook/jinji-thumbnail.png" width="260" height="146" alt="勤怠管理システム比較ガイド">
                </p>
            </div>
            <div class="document-list__content">
                <p class="document-list__lead">勤怠管理システム<br>比較ガイド</p>
                <div class="document-list__link">
                    <p class="btn btn--yellow btn--circle btn--min btn--arrow_right btn--noshadow">
                        <span>資料を請求する</span>
                    </p>
                </div>
            </div>
        </a>
    </li>

    <li class="document-list__item">
        <a href="<?php echo esc_url(home_url('/document/')); ?>" id="<?php echo $args['ebook_id02'] ?? ''; ?>">
            <div class="document-list__img">
                <p class="document-list__imgset">
                    <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/images/common/ebook/kintai-thumbnail.png" width="260" height="146" alt="人事労務DXを成功させる5つのポイント">
                </p>

            </div>
            <div class="document-list__content">
                <p class="document-list__lead">人事労務DXを成功させる5つのポイント</p>
                <div class="document-list__link">
                    <p class="btn btn--yellow btn--circle btn--min btn--noshadow">
                        <span>資料を請求する</span>
                    </p>
                </div>
            </div>
        </a>
    </li>

    <li class="document-list__item">
        <a href="<?php echo esc_url(home_url('/document/')); ?>" id="<?php echo $args['ebook_id03'] ?? ''; ?>">
            <div class="document-list__img">
                <p class="document-list__imgset">
                    <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/images/common/ebook/keihi-thumbnail.png" width="260" height="146" alt="給与計算業務を効率化するための実践ガイド">
                </p>

            </div>
            <div class="document-list__content">
                <p class="document-list__lead">給与計算業務を効率化するための実践ガイド</p>
                <div class="document-list__link">
                    <p class="btn btn--yellow btn--circle btn--min btn--noshadow">
                        <span>資料を請求する</span>
                    </p>
                </div>
            </div>
        </a>
    </li>

    <li class="document-list__item">
        <a href="<?php echo esc_url(home_url('/document/')); ?>" id="<?php echo $args['ebook_id04'] ?? ''; ?>">
            <div class="document-list__img">
                <p class="document-list__imgset">
                    <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/images/common/ebook/kyuuyo-thumbnail.png" width="260" height="146" alt="バックオフィス改革ではじめる業務改善ガイド">
                </p>

            </div>
            <div class="document-list__content">
                <p class="document-list__lead">バックオフィス改革ではじめる業務改善ガイド</p>
                <div class="document-list__link">
                    <p class="btn btn--yellow btn--circle btn--min btn--noshadow">
                        <span>資料を請求する</span>
                    </p>
                </div>
            </div>
        </a>
    </li>

</ul>

<div class="document-more">
    <a class="btn btn--large btn--blue btn--circle btn--arrow_right" id=" <?php echo $args['ebook_btn_id'] ?? ''; ?>" href="<?php echo esc_url(home_url('/ebook/service/' . ($args['more_url'] ?? ''))); ?>">
        <span>サービス資料をもっと見る</span>
    </a>

</div>