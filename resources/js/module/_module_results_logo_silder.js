import slick from 'slick-carousel';
$(function () {

    $('.resultslogosautoplay').slick({
        autoplay: true,
        autoplaySpeed: 0,
        speed: 2200,
        cssEase: 'linear',
        arrows: false,
        swipe: false,
        pauseOnFocus: false,
        pauseOnHover: false,
        centerMode: false,
        initialSlide: 1,
        variableWidth: true,
    });
});