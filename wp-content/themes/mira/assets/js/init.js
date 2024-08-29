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
            let form = event.target;
            if ($(form).find('.wrap-btn').length > 0) {
                $('.wpcf7-response-output').show();
            }
            if ($(form).find('.btn-group').length > 0) {
                $('#m-thanks').show();
            }
        }, false );

        $('#close').on('click', function() {
            $('#m-thanks').hide();
        });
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
        }
        accordionFaq();
        // End Accordion - F.A.Q

        //Archive cases category
        $(document).on('click', '.btn-filter', function() {
            $(this).toggleClass('active');
            if ($(this).hasClass('active')) {
                $('.category-item').each(function(index) {
                    $(this).stop().css('opacity', '0').show().animate({ opacity: 1 }, 100);
                });
            } else {
                $('.category-item').each(function(index) {
                    $(this).stop().animate({ opacity: 0 }, 100, function() {
                        $(this).hide();
                    });
                });
            }
        });

        //scroll To Section
        function scrollToSection () {
            $('.btn-arrow').click(function (event) {
                event.preventDefault();

                let target = $(this).attr('href');
                if (target && target !== '#') {
                    let targetElement = $(target);
                    if (targetElement.length) {
                        let targetOffset = targetElement.offset().top - 60;

                        $('html, body').animate({
                            scrollTop: targetOffset
                        }, 800);
                    }
                }
            });
        }
        scrollToSection ();


        //button show location
        if (/iPhone|iPad|iPod/i.test(navigator.userAgent)) {
            $('body').addClass('iphone');
        } else {
            $('body').removeClass('iphone');
        }

        function buttonShowLocation () {
            let $container = $('.info-map');
            let $firstH2 = $container.find('h2:first');
            let h2Height = $firstH2.outerHeight() + 20;
            $container.css('height', h2Height);
            if ($(window).width() >= 1140) {
                $container.addClass('active').css('height', '100%');
            }

            $('.btn-show').on('click', function() {
                $container.toggleClass('active');

                if ($container.hasClass('active')) {
                    $container.animate({
                        height: '100%'
                    }, 300);
                } else {
                    $container.animate({
                        height: h2Height
                    }, 300);
                }
            });
        }
        buttonShowLocation ();

    });
}(jQuery));

