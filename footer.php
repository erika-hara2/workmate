<?php get_template_part('./inc/modules/module_cta_navy'); ?>

<?php if (is_front_page()) : ?>
  <?php get_template_part("./inc/modules/module_footer_renewal_cta"); ?>
<?php else : ?>
  <?php // CTAなし ?>
<?php endif; ?>

<footer class="footer">
  
  <div class="footer__box">
    <div class="container">
      <div class="footer__logo">
        <div class="footer__logo__wrap">
          <img src="<?php echo get_template_directory_uri(); ?>/images/common/logo_workmate.png" alt="workmate" width="280" height="82">
        </div>
        <div class="footer__sharebutton">
          <ul>
            <li class="list-no-dot">
              <a href="https://twitter.com" target="_blank" rel="nofollow">
                <img src="<?php echo get_template_directory_uri(); ?>/images/common/footer/logo-black.png" alt="X">
              </a>
            </li>
            <li class="list-no-dot">
              <a href="https://www.facebook.com/" target="_blank" rel="nofollow">
                <img src="<?php echo get_template_directory_uri(); ?>/images/common/footer/sns-fb-icon.png" alt="Facebook">
              </a>
            </li>
          </ul>
        </div>
      </div>
      <div class="footer__textbox">
        <p>人事・労務業務を効率化するためのクラウドサービスです。勤怠管理や給与計算、人事評価など、さまざまな機能を一つのプラットフォームで利用できます。</p>
      </div>
      <div class="footer__sharebutton--sp">
        <ul>
          <li class="list-no-dot">
            <a href="https://twitter.com/" target="_blank" rel="nofollow">
              <img src="<?php echo get_template_directory_uri(); ?>/images/common/footer/logo-black.png" alt="X" width="40" height="40">
            </a>
          </li>
          <li class="list-no-dot">
            <a href="https://www.facebook.com/" target="_blank" rel="nofollow">
              <img src="<?php echo get_template_directory_uri(); ?>/images/common/footer/sns-fb-icon.png" alt="Facebook" width="40" height="40">
            </a>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <?php get_template_part('./inc/modules/module_footer_nav', null); ?>
  <?php get_template_part('./inc/modules/module_footer_info', null); ?>

  <small>&copy; Workmate Co., Ltd.</small>
</footer>
<?php wp_footer(); ?>
</body>

</html>