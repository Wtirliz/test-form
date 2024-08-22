(function ($) {
    $(document).ready(function () {
        "use strict";

        // scroll Body Menu
        function scrollBodyMenu() {
            let windowHeight = $(window).height();
            let documentHeight = $(document).height();
            let isContentFit = documentHeight <= windowHeight;
            if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                $('body').addClass('mobile');
                $('body').removeClass('padding-scroll');
            } else {
                $('body').removeClass('mobile');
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

        //show hidden contact information
        $('.show-number').on('click', function() {
            $(this).find('.text').hide();
            $(this).find('.num').show();
        });

        //form
        function contactFormEmptySpace() {
            $('.wpcf7-form-control').each(function (index) {
                $(this).on("input", function () {
                    if ($(this).val().charAt(0) === ' ') {
                        $(this).val('');
                    }
                });
            });
        }
        contactFormEmptySpace();

        document.addEventListener( 'wpcf7submit', function( event ) {
            $(".wpcf7-not-valid-tip").remove();
        }, false );

        document.addEventListener( 'wpcf7mailsent', function( event ) {
            $('.wpcf7-response-output').show();
        }, false );
        //end form

        // Accordion - F.A.Q
        function accordionFaq() {
            let $BODY = $('body');

            $BODY.on('click', '.acc_faq .item', function () {
                let item = $(this),
                    info = item.find('.info'),
                    groupItems = item.closest('.acc_faq').find('.item'),
                    groupText = item.closest('.acc_faq').find('.info');

                if (!item.hasClass('active')) {
                    groupItems.removeClass('active');
                    item.addClass('active');
                    groupText.slideUp(400);
                    info.slideDown(400);
                } else {
                    item.removeClass('active');
                    info.slideUp(400);
                }
            });

            $('.acc_faq').each(function () {
                $(this).find('.item:first').click();
            });
        }
        accordionFaq();
        // End Accordion - F.A.Q
    });
}(jQuery));

