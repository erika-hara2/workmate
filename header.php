<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="format-detection" content="email=no,telephone=no,address=no">
  <title><?php wp_title("") ?></title>
  <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/images/favicon.ico">
  <link rel="apple-touch-icon" href="<?php echo get_template_directory_uri(); ?>/images/apple-touch-icon.png">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&display=swap');

    @font-face {
      font-family: "fontello";
      src: url("<?php echo get_template_directory_uri(); ?>/fonts/fontello/fontello.eot?30485918");
      src: url("<?php echo get_template_directory_uri(); ?>/fonts/fontello/fontello.eot?30485918#iefix") format("embedded-opentype"),
        url("<?php echo get_template_directory_uri(); ?>/fonts/fontello/fontello.woff?30485918") format("woff"),
        url("<?php echo get_template_directory_uri(); ?>/fonts/fontello/fontello.ttf?30485918") format("truetype"),
        url("<?php echo get_template_directory_uri(); ?>/fonts/fontello/fontello.svg?30485918#fontello") format("svg");
      font-weight: normal;
      font-style: normal;
    }
  </style>
  <?php wp_head(); ?>
</head>

<body ontouchstart="" id="l-body" data-tmpdir="<?php echo esc_url(get_template_directory_uri()); ?>">

  <header class="header">
    <div class="title__wrap">
      <div class="title__inner">
        <h1><?php echo wp_get_document_title(); ?></h1>
        <ul class="title__links">
          <li class="title__link">
            <a data-header="about" href="<?php echo esc_url(home_url('/about/')); ?>">Workmateとは</a>
          </li>
          <li class="title__link">
            <a href="<?php echo esc_url(home_url('/news/')); ?>">お知らせ</a>
          </li>

          <li class="title__link">
            <a href="<?php echo esc_url(home_url('/login/')); ?>">ログイン</a>
          </li>

        </ul>
      </div>
    </div><!-- End title__wrap -->
    <div class="header__wrap">
      <nav class="header__inner">
        <div class="header__logo" id="logo">
          <a href="<?php echo esc_url(home_url('/')); ?>">
            <img src="<?php echo get_template_directory_uri(); ?>/images/common/logo_workmate.png" alt="workmate" width="200" height="59">
          </a>
        </div>
        <ul class="header__lists">
          <li class="header__list">
            <a data-header="price" href="<?php echo esc_url(home_url('/service/')); ?>">機能</a>
          </li>

          <li class="header__list">
            <a data-header="price" href="<?php echo esc_url(home_url('/price/')); ?>">料金</a>
          </li>
          <li class="header__list">
            <a data-header="results" href="<?php echo esc_url(home_url('/results/')); ?>">導入事例</a>
          </li>

          <li class="header__list">
            <a data-header="results" href="<?php echo esc_url(home_url('/seminer/')); ?>">セミナー</a>
          </li>

          <li class="header__list">
            <a data-header="results" href="<?php echo esc_url(home_url('/faq/')); ?>">FAQ</a>
          </li>
        </ul><!-- End header__lists -->


        <ul class="header__buttons">
          <li class="btn-white">
            <a data-header="info" class="icon btn--header" href="<?php echo esc_url(home_url('/information/')); ?>">
              <span>お問い合わせ</span>
            </a>
          </li>
          <li class="btn-hov">
            <div class="btn-yellow icon">
              <a data-header="request-direct" class="btn--header" href="<?php echo esc_url(home_url('/request/')); ?>">
                <span>資料請求</span>
              </a>
            </div>
          </li>
        </ul><!-- End header__buttons -->



        <div class="header__hamburger">
          <div class="header__hamburger__line"></div>
          <div class="header__hamburger__line"></div>
          <div class="header__hamburger__line"></div>
        </div>

        <!-- スマートフォン -->
        <div class="header-sp">
          <div class="header-sp-wrap">
            <div class="header-sp-inner">
              <ul class="header-sp-lists">
                <li class="header-sp-list">
                  <p>製品一覧</p>
                </li>
                <li class="header-sp-list">
                  <p>特長</p>
                </li>
                <li class="header-sp-list">
                  <a data-header="sp-price" href="<?php echo esc_url(home_url('/price/')); ?>">料金</a>
                </li>
                <li class="header-sp-list">
                  <a data-header="sp-results" href="<?php echo esc_url(home_url('/results/')); ?>">導入事例</a>
                </li>
                <li class="header-sp-list">
                  <p>活用シーン</p>
                </li>
                <li class="header-sp-list">
                  <p>お役立ち情報</p>
                </li>
              </ul>

            </div>

          </div>
        </div><!-- End header-sp-->

      </nav><!-- End header__inner -->
    </div><!-- End header__inner -->
    <div class="megaMenu-open"></div>

  </header><!-- End header -->
  <script src="https://www.youtube.com/iframe_api">
  </script>