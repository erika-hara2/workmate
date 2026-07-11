<section class="useful-info contents-section">
    <div class="container">
        <div class="useful-info__head">
            <h2 class="heading">おすすめ記事</h2>
            <p class="note">さまざまな業務に役立つ情報を<br class="sp-block">配信しています。</p>
        </div>

        <!-- サービスを詳しく知る -->
        <div class="document">
            <div class="document__inner">

                <div class="document__body">
                    <?php
                    $more_url = $args['more_url'] ?? '';

                    $args = [
                        'section_id' => 'support_service_ebook',
                        'ebook_id01' => 'support_service_ebook_jinji',
                        'ebook_id02' => 'support_service_ebook_kintai',
                        'ebook_id03' => 'support_service_ebook_keihi',
                        'ebook_id04' => 'support_service_ebook_payroll',
                        'more_url' => $more_url,

                    ]; ?>
                    <?php get_template_part('./inc/modules/module_ebook_support_new', null, $args); ?>
                </div>
            </div>
        </div>

    </div>
</section>