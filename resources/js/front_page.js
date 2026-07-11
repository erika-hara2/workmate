import './module/_module_nav';
import '../js/module/_module_match_height';
import '../js/module/_module_slick';
import '../js/module/_module_results_logo_silder';

import '../js/module/_module_results_case_silder';//　 .results-case__list使用

import "../../node_modules/swiper/swiper-bundle.js";



//match-height
$(function () {
  $('.matchheight-text').matchHeight();
  $('.matchheight-title').matchHeight();
  $('.results-case__title').matchHeight();
  $('.matchHeight').matchHeight();
  $('.matchHeight-img').matchHeight();

});


//勤怠、人事、給与、ワークフローの料金表タブ切り替え
$('.tab_box .tab_btn').click(function () {
  var index = $('.tab_box .tab_btn').index(this);
  $('.tab_box .tab_btn, .tab_box .tab_panel').removeClass('active');
  $(this).addClass('active');
  $('.tab_box .tab_panel').eq(index).addClass('active');
});


///料金表のアイコンタブを、URL(プロダクト)に合わせて初期でアクティブになるSTEP02のサービス
$(function () {
  var url = location.href;
  var splitUrl = url.split('/');
  var product = splitUrl[3];
  if (product == '') {
    $('.tab_box .tab_btn.kintai').addClass('active');
    $('.tab_box .tab_panel.kintai').addClass('active');
  }
});

/*受付中のセミナーのコンテンツがない場合非表示 */
$(function () {
  var learning_video = $(".article-item__lists li").length;
  if (learning_video < 1) {
    $(".seminar").addClass('is-hidden');
    $(".basic-ranking , .basic-keywords").addClass('change-background');
  }
})
////mv タブ切り替え
$(function () {
  $('.main-visual__wrap__right__icons li').on("click", function () {
    $(this).addClass("active");
    $(this).siblings().removeClass("active");
    if ($(this).hasClass("kintai")) {
      $(".main-visual__wrap__right__inner--imgs.kintai").removeClass('is-hidden');
      $(".main-visual__wrap__right__inner--imgs.jinji").addClass('is-hidden');
      $(".main-visual__wrap__right__inner--imgs.kyuyo").addClass('is-hidden');
    } else if ($(this).hasClass("jinji")) {
      $(".main-visual__wrap__right__inner--imgs.kintai").addClass('is-hidden');
      $(".main-visual__wrap__right__inner--imgs.jinji").removeClass('is-hidden');
      $(".main-visual__wrap__right__inner--imgs.kyuyo").addClass('is-hidden');
    } else {
      $(".main-visual__wrap__right__inner--imgs.kintai").addClass('is-hidden');
      $(".main-visual__wrap__right__inner--imgs.jinji").addClass('is-hidden');
      $(".main-visual__wrap__right__inner--imgs.kyuyo").removeClass('is-hidden');
    }

  });
})
////mv タブ切り替え
$(function () {
  $('.main-visual-sp__icons li').on("click", function () {
    $(this).addClass("active");
    $(this).siblings().removeClass("active");
    if ($(this).hasClass("kintai")) {
      $(".main-visual-sp--img.kintai").removeClass('is-hidden');
      $(".main-visual-sp--img.jinji").addClass('is-hidden');
      $(".main-visual-sp--img.kyuyo").addClass('is-hidden');
    } else if ($(this).hasClass("jinji")) {
      $(".main-visual-sp--img.kintai").addClass('is-hidden');
      $(".main-visual-sp--img.jinji").removeClass('is-hidden');
      $(".main-visual-sp--img.kyuyo").addClass('is-hidden');
    } else {
      $(".main-visual-sp--img.kintai").addClass('is-hidden');
      $(".main-visual-sp--img.jinji").addClass('is-hidden');
      $(".main-visual-sp--img.kyuyo").removeClass('is-hidden');
    }

  });
})


//////////////////////////////
// メインビジュアルのスライダー
///////////////////////////
//メインビジュアルのスライダーのイージング宣言
jQuery.extend(jQuery.easing,
  {
    easeOutCubic: function (x, t, b, c, d) {
      return c * ((t = t / d - 1) * t * t + 1) + b;
    },
    easeOutCirc: function (x, t, b, c, d) {
      return c * Math.sqrt(1 - (t = t / d - 1) * t) + b;
    }
  });

$(function () {
  const WinW = $(window).width();

  $(".top-mainvisual-silder")


    .on("beforeChange", function (event, slick, currentSlide, nextSlide) {
      if (WinW > 768) {
        if ((nextSlide + 1) === 1) {
          $(".top-mainvisual__bg").css("transform", "translate(-22%, -50%)");
        }

        if ((nextSlide + 1) === 2) {
          $(".top-mainvisual__bg").css("transform", "translate(-14%,-27%)");
        }

        if ((nextSlide + 1) === 3) {
          $(".top-mainvisual__bg").css("transform", "translate(3%,-53%)");
        }

        if ((nextSlide + 1) === 4) {
          $(".top-mainvisual__bg").css("transform", "translate(-14%,-48%)");
        }

      }


    });




  $(".top-mainvisual-silder").slick({
    fade: true,
    autoplay: true,
    easing: 'easeOutCirc',
    speed: 250,
    autoplaySpeed: 4500,
    dots: true,
    arrows: true,
    infinite: true,
  });
})


//////////////////////////////
// メインビジュアルのswiperスライダー
///////////////////////////

// サムネイルスライダーの初期化
const sliderThumbnail = new Swiper(".slider-thumbnail", {
  slidesPerView: 5, // サムネイルの枚数
});

// メインスライダーの初期化(PC用)
const slider = new Swiper(".slider", {
  loop: true, // ループ
  effect: "fade", // フェード
  speed: 300, // アニメーション速度
  autoplay: {
    delay: 6000, // 自動再生の間隔 (6秒)
    disableOnInteraction: true, // ユーザー操作後も自動再生を停止しない
  },
  thumbs: {
    swiper: sliderThumbnail, // サムネイルスライダーと連動
  },
});

// サムネイルの `a` タグにホバーイベントを追加
document.querySelectorAll(".slider-thumbnail .img-list-link").forEach((link, index) => {
  link.addEventListener("mouseenter", () => {
    slider.slideToLoop(index); // 該当スライドに移動
  });
});


// メインスライダーの初期化（SP用）
const slider2 = new Swiper(".slider2", {
  loop: true, // ループ
  effect: "fade", // フェード
  speed: 300, // アニメーション速度
  autoplay: {
    delay: 6000, // 自動再生の間隔 (6秒)
    disableOnInteraction: false, // ユーザー操作後も自動再生を停止しない
  },
});


// スライダーアイコンのホバーアニメーション
document.addEventListener('DOMContentLoaded', function () {
  // ページロード時にすべての画像を初期状態に戻す
  document.querySelectorAll('.img-list-btn2 img').forEach(img => {
    img.src = img.getAttribute('data-original-src');
  });

  //ボタンのホバーアニメーション
  // すべての .img-list-btn2 に対して処理を行う
  document.querySelectorAll('.img-list-btn2').forEach(function (item) {
    item.addEventListener('mouseover', function () {
      const img = item.querySelector('img');  // <img>タグを取得
      img.src = img.getAttribute('data-hover-src');  // ホバー時に切り替える画像URLを取得
    });

    item.addEventListener('mouseout', function () {
      const img = item.querySelector('img');  // <img>タグを取得
      img.src = img.getAttribute('data-original-src');  // 元の画像に戻す
    });
  });
});