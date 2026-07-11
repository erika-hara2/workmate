import slick from 'slick-carousel';
$(function () {
  $('.slider-for').slick({
    infinite: true,
    lazyLoad: 'ondemand',
    slidesToShow: 1,
    slidesToScroll: 1,
    speed: 500,
    arrows: true,
    fade: true,
    asNavFor: '.slider-nav',
    responsive: [{
      breakpoint: 769,
      settings: {
        dots: true,
        asNavFor: false,
      }
    }]
  });

  function sliderSetting() {
    var width = $(window).width();
    if (width > 767) {
      $('.slider-nav').not('.slick-initialized').slick({
        infinite: true,
        lazyLoad: 'ondemand',
        slidesToShow: 5,
        slidesToScroll: 1,
        speed: 500,
        asNavFor: '.slider-for',
        dots: false,
        arrows: false,
        focusOnSelect: true,
        responsive: [{
          breakpoint: 769,
          settings: {
            settings: 'unslick',
            asNavFor: false,
          }
        }]
      });
    } else {
      $('.slider-nav.slick-initialized').slick('unslick');
    }
  }
  sliderSetting();
});