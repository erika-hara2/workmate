<?php get_header(); ?>

<main id="cta_20240703">


  <div class="uxr-a-visible uxr-a-hidden">
    <!-- メインビジュアル -->
    <?php
    $args = [
      'img_mv' => 'top/mv_top.png',
      'img_mv_sp' => 'top/mv_top.png',
      'img_mv_width' => 'auto',
      'img_mv_height' => 'auto',
      'img_mv_sp_width' => '345',
      'img_mv_sp_height' => 'auto',
      'mv_title_deco' => '正確な人事データで',
      'mv_title' => '組織の意思決定をスマートに',
    ];
    ?>
    <?php get_template_part('./inc/modules/module_top_mv_renewal_v8', null, $args); ?>
  </div>



  <div class="uxr-a-visible uxr-a-hidden">
    <section class="top-reason contents-section">
      <div class="top-reason__inner">
        <div class="top-reason__head">
          <h2 class="heading">人事・労務業務を支える、<br>統合型データベースならではの強みをご紹介します。</h2>

        </div>
        <div class="top-reason__body">


          <div class="top-reason__heading">

            <p class="top-reason__item--img">
              <img src="<?php echo get_template_directory_uri(); ?>/images/top/ico-reason-item.png" alt="人事・労務業務を自動化" width="auto" height="auto">
            </p>
          </div>



        </div>
        <div class="top-reason__more">
          <a class="btn btn--large btn--blue btn--circle btn--arrow_right" href="<?php echo esc_url(home_url()); ?>/features/" id="">
            <span>選ばれる理由をもっと見る</span>
          </a>
        </div>
      </div>

    </section>
  </div>


  <div class="uxr-a-visible uxr-a-hidden">
    <!-- 導入事例 -->
    <section class="top-results contents-section">
      <div class="container container--full">
        <div class="top-results__head">
          <h2 class="heading">導入事例</h2>
          <p class="note">さまざまな業種・企業規模のお客様にご利用いただき、業務効率化や組織改善を支援しています。</p>
        </div>
        <div class="top-results__body">
          <!-- スライド -->
          <?php $args = [

            "case_url" => "results",
          ]; ?>
          <?php get_template_part('./inc/modules/module_results_case_silder', null, $args); ?>
        </div>
      </div>
    </section>
    <!-- CTA 解決 -->
    <?php $args = [
      'title' => 'お気軽にお問い合わせください',
      'note' => '料金や機能、導入事例、デモなど、ご希望に応じた内容をご案内いたします。<br class="pc-block">ご検討中の方も、お気軽にお問い合わせください。',
    ]; ?>
    <?php get_template_part('./inc/modules/module_cta_feelfree_v8', null, $args); ?>



    <!-- 充実のサポート体制 -->
    <div class="uxr-a-visible uxr-a-hidden">
      <?php $args = []; ?>
      <?php get_template_part('./inc/modules/module_support_system_v7', null, $args); ?>


      <!-- 料金(共通) -->
      <?php $args = []; ?>
      <?php get_template_part('./inc/modules/module_price_system_new_v8', null, $args); ?>

    </div>


    <!-- CTA 解決 -->
    <?php $args = [
      'title' => 'お気軽にお問い合わせください',
      'note' => '料金や機能、導入事例、デモなど、ご希望に応じた内容をご案内いたします。<br class="pc-block">ご検討中の方も、お気軽にお問い合わせください。',
    ]; ?>
    <?php get_template_part('./inc/modules/module_cta_feelfree_v8', null, $args); ?>

  </div>




  <!-- お役立ち情報 -->
  <?php $argss = [
    'more_url' => ''
  ]; ?>
  <?php get_template_part('./inc/modules/module_useful_new', null, $argss); ?>


  <div class="uxr-a-visible uxr-a-hidden">
    <!-- お知らせ -->
    <?php $args = []; ?>
    <?php get_template_part('./inc/modules/module_news_topice', null, $args); ?>
  </div>
</main>



<?php get_footer(); ?>