$ = jQuery;
$(document).ready(function () {
    "use strict";

    /* Accordion - F.A.Q ------------------------------------------------------------*/
    function accordionFaq() {
        let $BODY = $('body .small-faq-section');
        let event = $('.acc_faq .item:first h3');

        $BODY.on('click', '.acc_faq h3', function () {
            let title = $(this),
                info = title.next(),
                groupTitle = $('.acc_faq h3'),
                group = $('.acc_faq .item'),
                groupThis = title.parent('.item'),
                groupText = $('.acc_faq .info');

            if (!title.hasClass('active')) {
                groupTitle.removeClass('active');
                group.removeClass('act');
                title.addClass('active');
                groupThis.addClass('act');
                groupText.slideUp(400);
                info.slideDown(400);
            } else {
                groupTitle.removeClass('active').next().slideUp(400);
                group.removeClass('act');
            }
            return false;
        });
    }

    accordionFaq();

    // $('body:not( .woocommerce )select').selectric({
    //     disableOnMobile: false
    // });
    // $('.datepicker').pickadate();
    // AOS.init({
    //     offset: 0,
    //     duration: 350,
    //     easing: 'ease-in-out-quart',
    //     delay: 0,
    //     once: true,
    //     disable: 'mobile',
    //     anchor: 'top-bottom'
    // });

});
/* end ready*/
$(window).on('load', function () {
    //swiper_example
    // var swiper_example = new Swiper('.swiper_example', {
    //     loop: true,
    //     speed: 1000,
    //     slidesPerView: 4,
    //     autoplay: {
    //         delay: 4000
    //     },
    //     pagination: {
    //         el: '.swiper-pagination',
    //         dynamicBullets: true,
    //         clickable: true
    //     },
    //     navigation: {
    //         prevEl: '.swiper-prev',
    //         nextEl: '.swiper-next'
    //     },
    //     on: {
    //         init: function () {
    //             $('.swiper_example').addClass('slider_loaded');
    //         }
    //     }
    // });
});