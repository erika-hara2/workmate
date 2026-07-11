const { is } = require("immutable");
/**
* ナビゲーション
*/
$(function () {
  //headerの画像情報の取得
  const path = $('#l-body').attr('data-tmpdir');
  //ユーザーエージェントの取得
  const ua = window.navigator.userAgent.toLowerCase();
  //スマホ・タブレットでハンバーガーをクリックしたらナビゲーションが開閉する

  //ハンバーガーメニューの開閉処理
$('.header__hamburger').on("click", function () {
  $('.header-sp-wrap').toggleClass('active');
  $('.header__hamburger').toggleClass('opened');
  $('.header__logo').toggleClass('back');

  if (!$('.header__hamburger').hasClass('opened')) {
    document.getElementById('logo').innerHTML =
      '<a href="/"><img src="' + path + '/images/common/logo_workmate.png" alt="workmate" width="200" height="60"></a>';
  }
});

  
//スマホメニューを開いている状態で、ロゴをクリックしたらメニューを閉じる処理
$('.header__logo').on("click", function () {
  if ($(this).hasClass('back')) {
    $('.header__hamburger').removeClass('opened');
    $('.header-sp-wrap').removeClass('active');
    $(this).removeClass('back');

  }
});


//PCでは、スクロールしたらヘッダーだけ上に固定して、上部タイトル部分を消す処理
const windowSize = window.innerWidth;

if (windowSize > 1023) {
  const navpos = $('.header__wrap').offset().top;
  const navheight = $('.header__wrap').outerHeight();

  $(window).on('scroll', function () {
    if ($(this).scrollTop() > navpos) {
      $('body').css('padding-top', navheight);
      $('.header__wrap').addClass('fixed');
      $('.title__wrap').css('opacity', 0);
      $('.header-sp-wrap').css('top', '60px');
    } else {
      $('body').css('padding-top', 0);
      $('.header__wrap').removeClass('fixed');
      $('.title__wrap').css('opacity', '1');
      $('.header-sp-wrap').css('top', '77px');
    }
  });
}
});




