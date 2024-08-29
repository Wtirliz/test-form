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

            console.log($(form).closest('.pop-up-form'));
            console.log($('#m-thanks'));
            console.log($(form).find('.btn-group').length > 0);
            console.log($(form).find('#m-thanks'));

            if ($(form).find('.wrap-btn').length > 0) {
                $('.wpcf7-response-output').show();
            }
            if ($(form).find('.btn-group').length > 0) {
                $(form).closest('.form-content').find('#m-thanks').show();
            }
            $(form).closest('.form-content').find('#close').on('click', function() {
                $(form).closest('.form-content').find('#m-thanks').hide();
                $('#m-thanks').hide();
            });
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

        function houseInteriorTaber() {
            function updateCirclePosition() {
                var isMobile = window.innerWidth <= 768;
                var activeItem;

                if (isMobile) {
                    activeItem = $('.premises-layout-overview .mobile-wrapper .acc .item.active');
                } else {
                    activeItem = $('.premises-layout-overview .desktop-wrapper .acc .item-title.active').parent();
                }

                var positionX = activeItem.data('position-x');
                var positionY = activeItem.data('position-y');

                if (positionX !== undefined && positionY !== undefined) {
                    if (isMobile) {
                        $('.premises-layout-overview .mobile-wrapper .item-circle').css({
                            'left': positionX + '%',
                            'top': positionY + '%',
                            'opacity': 1,
                        });
                    } else {
                        $('.premises-layout-overview .desktop-wrapper .item-circle').css({
                            'left': positionX + '%',
                            'top': positionY + '%',
                            'opacity': 1,
                        });
                    }
                }
                if (!positionX && !positionY){
                    $('.premises-layout-overview .item-circle').css({
                        'opacity': 0,
                    });
                }
            }

            function updateItemCircleSize() {
                var isMobile = window.innerWidth <= 768;
                var rightContent;
                var itemCircle;

                if (isMobile) {
                    rightContent = document.querySelector('.premises-layout-overview .mobile-wrapper .right-content');
                    itemCircle = document.querySelector('.premises-layout-overview .mobile-wrapper .item-circle svg');
                } else {
                    rightContent = document.querySelector('.premises-layout-overview .desktop-wrapper .right-content');
                    itemCircle = document.querySelector('.premises-layout-overview .desktop-wrapper .item-circle svg');
                }

                var circleSize;
                if (isMobile) {
                    circleSize = 0.4;

                } else {
                    circleSize = 0.26;
                }

                if (rightContent && itemCircle) {
                    const rightContentWidth = rightContent.offsetWidth;
                    const rightContentHeight = rightContent.offsetHeight;

                    itemCircle.style.width = `${rightContentWidth * circleSize}px`;
                    itemCircle.style.height = `${rightContentHeight * circleSize}px`;
                }

            }

            $(window).on('resize load', function() {
                updateCirclePosition();
                updateItemCircleSize();
            });

            if (window.innerWidth <= 768) {
                $('.premises-layout-overview .mobile-wrapper').on('click', '.acc-buttons-wrap .item-title', function () {
                    var clickedTitle = $(this);
                    var index = clickedTitle.index();
                    var correspondingItem = $('.premises-layout-overview .mobile-wrapper .acc .item').eq(index);

                    if (correspondingItem.length) {
                        var info = correspondingItem.find('.info');

                        $('.premises-layout-overview .mobile-wrapper .acc-buttons-wrap .item-title').removeClass('active');
                        $('.premises-layout-overview .mobile-wrapper .acc .item').removeClass('active');

                        clickedTitle.addClass('active');
                        correspondingItem.addClass('active');
                        $('.premises-layout-overview .mobile-wrapper .acc .info').removeClass('active').css('display', 'none').css('opacity', '0');
                        info.css('display', 'flex').animate({opacity: 1}, 300, function() {
                            $(this).addClass('active');
                        });

                        updateCirclePosition();
                    }

                    return false;
                });

                $('.premises-layout-overview .mobile-wrapper .acc-buttons-wrap .item-title:first').click();
            } else {
                $('.premises-layout-overview .desktop-wrapper').on('click', '.acc .item-title', function () {
                    var title = $(this),
                        info = title.next();

                    if (!title.hasClass('active')) {
                        $('.premises-layout-overview .desktop-wrapper .acc .item-title').removeClass('active');
                        title.addClass('active');
                        $('.premises-layout-overview .desktop-wrapper .acc .info').slideUp(400);
                        info.slideDown(400);

                        updateCirclePosition();
                    } else {
                        $('.premises-layout-overview .desktop-wrapper .acc .item-title').removeClass('active').next().slideUp(400);
                    }

                    return false;
                });

                $('.premises-layout-overview .desktop-wrapper .acc .item:first .item-title').click();
            }
        }

        houseInteriorTaber();

        function exteriorTaber() {
            var isMobile = window.innerWidth <= 768;
            function updateWrapperHeight() {
                var img = document.querySelector('.exterior-overview-house .image-wrapper img');
                var imageWrapper = document.querySelector('.exterior-overview-house .image-wrapper');

                img.onload = function() {
                    var imgNaturalWidth = img.naturalWidth;
                    var imgNaturalHeight = img.naturalHeight;
                    var wrapperWidth = imageWrapper.clientWidth;

                    var aspectRatio = imgNaturalWidth / imgNaturalHeight;
                    var newHeight = wrapperWidth / aspectRatio;
                    imageWrapper.style.height = newHeight + 'px';

                    updateCirclePosition();
                };

                if (img.complete) {
                    img.onload();
                }
            }

            function updateCirclePosition() {
                var activeItem = $('.exterior-overview-house .image-wrapper .tabs .item.active');

                var positionX;
                var positionY;

                if (isMobile){
                    positionX = activeItem.data('position-x-mobile');
                    positionY = activeItem.data('position-y-mobile');
                } else {
                    positionX = activeItem.data('position-x');
                    positionY = activeItem.data('position-y');
                }

                let xPos = positionX;
                let yPos = positionY;

                if (positionX !== undefined && positionY !== undefined) {
                    const imageWrapper = $('.exterior-overview-house .image-wrapper');
                    const img = imageWrapper.find('img');

                    if (!isMobile){
                        const imgNaturalWidth = img[0].naturalWidth;
                        const imgNaturalHeight = img[0].naturalHeight;

                        const wrapWidth = imageWrapper.width();
                        const wrapHeight = imageWrapper.height();

                        const widthRatio = wrapWidth / imgNaturalWidth;
                        const heightRatio = wrapHeight / imgNaturalHeight;

                        xPos = positionX;
                        yPos = positionY;

                        if (widthRatio > heightRatio) {
                            const newHeight = imgNaturalHeight * widthRatio;
                            const cropY = (newHeight - wrapHeight) / 2;
                            yPos = positionY - (cropY / newHeight * 100);
                        } else {
                            const newWidth = imgNaturalWidth * heightRatio;
                            const cropX = (newWidth - wrapWidth) / 2;
                            xPos = positionX - (cropX / newWidth * 100);
                        }

                        xPos = Math.max(0, Math.min(100, xPos));
                        yPos = Math.max(0, Math.min(100, yPos));
                    }

                    $('.exterior-overview-house .image-wrapper .absolute-wrap').css({
                        'left': `${xPos}%`,
                        'top': `${yPos}%`,
                        'transform': `translate(-50%, -50%)`,
                    });
                    $('.exterior-overview-house .image-wrapper .absolute-wrap .item-circle, .exterior-overview-house .image-wrapper .absolute-wrap .info-wrap').css({
                        'opacity': 1,
                    });

                }
                if (!positionX && !positionY){
                    $('.exterior-overview-house .image-wrapper .absolute-wrap .item-circle, .exterior-overview-house .image-wrapper .absolute-wrap .info-wrap').css({
                        'opacity': 0,
                    });
                }
            }



            function updateItemCircleSize() {
                var rightContent = document.querySelector('.exterior-overview-house .image-wrapper');
                var itemCircle = document.querySelector('.exterior-overview-house .image-wrapper .absolute-wrap .item-circle svg');

                var circleSize;

                if (isMobile){
                    circleSize = 0.17;
                } else {
                    circleSize = 0.153;
                }

                if (rightContent && itemCircle) {
                    const rightContentWidth = rightContent.offsetWidth;
                    const rightContentHeight = rightContent.offsetHeight;

                    const minDimension = Math.min(rightContentWidth, rightContentHeight);

                    itemCircle.style.width = `${minDimension * circleSize}px`;
                    itemCircle.style.height = `${minDimension * circleSize}px`;
                }
            }

            window.onload = function() {
                if (!isMobile){
                    updateWrapperHeight();
                }
                updateCirclePosition();
                updateItemCircleSize();
            };

            $(window).on('resize', function() {
                if (!isMobile){
                    updateWrapperHeight();
                }
                updateCirclePosition();
                updateItemCircleSize();
            });

            $('.exterior-overview-house .image-wrapper').on('click', '.tabs .item', function () {
                var clickedTitle = $(this);
                var index = clickedTitle.index();
                var correspondingItem = $('.exterior-overview-house .image-wrapper .info-wrap .info-item').eq(index);

                if (correspondingItem.length) {
                    $('.exterior-overview-house .image-wrapper .tabs .item').removeClass('active');
                    $('.exterior-overview-house .image-wrapper .info-wrap .info-item').removeClass('active');

                    clickedTitle.addClass('active');
                    correspondingItem.addClass('active');

                    if (isMobile){
                        if (correspondingItem.hasClass('reverse-mobile')) {
                            $('.exterior-overview-house .image-wrapper .absolute-wrap').css('flex-direction', 'row-reverse');
                        } else {
                            $('.exterior-overview-house .image-wrapper .absolute-wrap').css('flex-direction', 'row');
                        }
                    } else {
                        if (correspondingItem.hasClass('reverse')) {
                            $('.exterior-overview-house .image-wrapper .absolute-wrap').css('flex-direction', 'row-reverse');
                        } else {
                            $('.exterior-overview-house .image-wrapper .absolute-wrap').css('flex-direction', 'row');
                        }
                    }

                    $('.exterior-overview-house .image-wrapper .info-wrap .info-item').removeClass('active').css('display', 'none').css('opacity', '0');
                    correspondingItem.css('display', 'flex').animate({opacity: 1}, 300, function() {
                        $(this).addClass('active');
                    });

                    updateCirclePosition();
                }

                return false;
            });

            $('.exterior-overview-house .image-wrapper .tabs .item:first').click();
        }

        exteriorTaber();

        window.addEventListener("load", function() {
            var isMobile = window.innerWidth <= 768;
            function updateContainerHeight() {
                let scrollCards = document.querySelectorAll(".horizontal-scroll-block .scroll-card");
                let maxHeight = 0;

                scrollCards.forEach(card => {
                    let cardHeight = card.offsetHeight;
                    if (cardHeight > maxHeight) {
                        maxHeight = cardHeight;
                    }
                });

                let horizontalContainer = document.querySelector(".horizontal-scroll-block .horizontal-container");
                horizontalContainer.style.height = `${maxHeight}px`;

            }
            function updateContainerWidth() {
                let container = document.querySelector(".horizontal-scroller");
                let row1283 = document.querySelector(".horizontal-scroll-block .row1283");

                let rect = row1283.getBoundingClientRect();
                let leftMargin = rect.left;
                let rightMargin = window.innerWidth - rect.right;

                let containerWidth = container.scrollWidth - document.documentElement.clientWidth;

                containerWidth += rightMargin + 40;

                gsap.to(container, {
                    x: () => -containerWidth,
                    scrollTrigger: {
                        markers: false,
                        trigger: '.horizontal-scroll-block .horizontal-wrapper',
                        start: 'center center',
                        scrub: 0.5,
                        pin: '.horizontal-scroll-block .horizontal-container',
                        end: () => "+=" + containerWidth,
                        invalidateOnRefresh: true,
                    }
                });

            }

            if (!isMobile){
                updateContainerWidth();
                updateContainerHeight();

                window.addEventListener("resize", function (){
                    updateContainerWidth();
                    updateContainerHeight();
                });
            }
        });


        function popUpForm(){
            var popUpFormButton = $('.pop-up-form-button');
            var popUpFormElement = $('#pop-up-form');
            var wrapper = $('#pop-up-form .wrapper');
            var closeButton = $('#pop-up-form .close-button-form');
            var bodyElement = $('body');

            popUpFormButton.on('click', function(e) {
                e.preventDefault();
                popUpFormElement.addClass('active');
                bodyElement.addClass('pop-up-form-active');
            });

            closeButton.on('click', function() {
                popUpFormElement.removeClass('active');
                bodyElement.removeClass('pop-up-form-active');
            });

            $(document).on('click', function(e) {
                if (!wrapper.is(e.target) && wrapper.has(e.target).length === 0 && !popUpFormButton.is(e.target)) {
                    popUpFormElement.removeClass('active');
                    bodyElement.removeClass('pop-up-form-active');
                }
            });
        }

        popUpForm();

    });
}(jQuery));

