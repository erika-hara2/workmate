import slick from 'slick-carousel';
$(function () {

    $('.results-case-slider__list').slick({

        autoplay: false,
        dots: true,
        slidesToShow: 4,
        slidesToScroll: 1,
        autoplaySpeed: 0,
        speed: 250,
        cssEase: 'linear',
        arrows: true,
        touchThreshold: 200,
        responsive: [
            {
                breakpoint: 1300, // 768〜1023px以下のサイズに適用
                settings: {
                    slidesToShow: 3,
                },
            },
            {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 3,
                },
            },
            {
                breakpoint: 900,
                settings: {
                    slidesToShow: 2,
                },
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 4,
                    centerPadding: '5px',
                },
            }
        ],
    });
});