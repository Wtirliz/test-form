(function ($) {
    $(document).ready(function () {
        "use strict";

        // scroll Body Menu
        function scrollBodyMenu() {
            let windowHeight = $(window).height();
            let documentHeight = $(document).height();
            let isContentFit = documentHeight <= windowHeight;
            if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                $('body').removeClass('padding-scroll');
            } else {
                if (!isContentFit) {
                    $('body').addClass('padding-scroll');
                }
            }
        }
        scrollBodyMenu();
        // End scroll Body Menu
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

        //show hidden contact information single pet
        $('.show-number').on('click', function() {
            $(this).find('.text').hide();
            $(this).find('.num').show();
        });
    });
}(jQuery));

