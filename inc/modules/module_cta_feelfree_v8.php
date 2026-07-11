<div class="cta-feelfree contents-section">
    <div class="cta-feelfree__inner">
       
        <div class="cta-feelfree__titlebox">
            <h2 class="cta-feelfree__title"><?php echo $args['title'] ?? ''; ?></h2>
            <p class="cta-feelfree__note"><?php echo $args['note'] ?? ''; ?></p>

            <div class="cta-feelfree__link">
                <a class="btn btn--small btn--yellow btn--circle btn--arrow_right" href="<?php echo esc_url(home_url('/request/')); ?>">
                    <span>資料を請求する</span>
                </a>
                <a class="btn btn--small btn--blue btn--circle btn--arrow_right" href="<?php echo esc_url(home_url('/information/')); ?>">
                    <span>お問い合わせ</span>
                </a>
            </div>
        </div>
    </div>
</div>