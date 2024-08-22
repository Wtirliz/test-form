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

        //show hidden contact information single pet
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
        // function accordionFaq() {
        //     let $BODY = $('body');
        //     let event = $('.acc_faq .item:first');
        //
        //     $BODY.on('click', '.acc_faq .item', function () {
        //         let item = $(this),
        //             info = item.next(),
        //             groupTitle = $('.acc_faq .title'),
        //             groupText = $('.acc_faq .info');
        //
        //         if (!item.hasClass('active')) {
        //             groupTitle.removeClass('active');
        //             item.addClass('active');
        //             groupText.slideUp(400);
        //             info.slideDown(400);
        //         } else {
        //             groupTitle.removeClass('active').next().slideUp(400);
        //         }
        //         return false;
        //     });
        //     event.click();
        // }
        //
        // accordionFaq();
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

            // Оставляем начальную активацию первого элемента
            $('.acc_faq').each(function () {
                $(this).find('.item:first').click();
            });
        }

        accordionFaq();


        // End Accordion - F.A.Q
    });
}(jQuery));

