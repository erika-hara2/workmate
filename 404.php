<?php get_header(); ?> 
<main>
  <div class="wrapper-404">
    <div class="contents-404">
      <div class="contents-404__title">
        <h2>404</h2>
      </div>
      


      <div class="contents-404__text">
        <h2>404</h2>
        <p>アクセスしようとしたページが見つかりません。<br>
          目的のページは削除されたか、アドレスが変更されている可能性があります。</p>
      </div>

    </div>


    <div class="wrapper-404__button">
      <a class="btn btn--large btn--blue btn--circle btn--arrow_left" href="<?php echo esc_url(home_url('/')); ?>"><span>トップに戻る</span></a>
    </div>
  </div>
</main>
<?php get_footer(); ?>