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
        function showNum () {
            const $btn = $('.btn-num');
            const intervalTime = 10000;

            setInterval(function() {
                $btn.toggleClass('active');
            }, intervalTime);
        }
        showNum ()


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
                    $(this).stop().css('opacity', '0').show().animate({ opacity: 1 }, 300);
                });
            } else {
                $('.category-item').each(function(index) {
                    $(this).stop().animate({ opacity: 0 }, 300, function() {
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
        if ($(window).width() <= 1140) {
            buttonShowLocation ();
        }


        function houseInteriorTaber() {
            function updateCirclePosition() {
                let isMobile = window.innerWidth <= 768;
                let activeItem;

                if (isMobile) {
                    activeItem = $('.premises-layout-overview .mobile-wrapper .acc .item.active');
                } else {
                    activeItem = $('.premises-layout-overview .desktop-wrapper .acc .item-title.active').parent();
                }

                let positionX = activeItem.data('position-x');
                let positionY = activeItem.data('position-y');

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
                let isMobile = window.innerWidth <= 768;
                let rightContent;
                let itemCircle;

                if (isMobile) {
                    rightContent = document.querySelector('.premises-layout-overview .mobile-wrapper .right-content');
                    itemCircle = document.querySelector('.premises-layout-overview .mobile-wrapper .item-circle svg');
                } else {
                    rightContent = document.querySelector('.premises-layout-overview .desktop-wrapper .right-content');
                    itemCircle = document.querySelector('.premises-layout-overview .desktop-wrapper .item-circle svg');
                }

                let circleSize;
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
                    let clickedTitle = $(this);
                    let index = clickedTitle.index();
                    let correspondingItem = $('.premises-layout-overview .mobile-wrapper .acc .item').eq(index);

                    if (correspondingItem.length) {
                        let info = correspondingItem.find('.info');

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
                    let title = $(this),
                        info = title.next();

                    if (!title.hasClass('active')) {
                        $('.premises-layout-overview .desktop-wrapper .acc .item-title').removeClass('active');
                        title.addClass('active');
                        $('.premises-layout-overview .desktop-wrapper .acc .info').slideUp();
                        info.slideDown();

                        updateCirclePosition();
                    } else {
                        // $('.premises-layout-overview .desktop-wrapper .acc .item-title').removeClass('active').next().hide(400);
                    }

                    return false;
                });

                $('.premises-layout-overview .desktop-wrapper .acc .item:first .item-title').click();
            }
        }

        function exteriorTaber() {
            let isMobile = window.innerWidth <= 768;
            function updateWrapperHeight() {
                let img = document.querySelector('.exterior-overview-house .image-wrapper img');
                let imageWrapper = document.querySelector('.exterior-overview-house .image-wrapper');

                img.onload = function() {
                    let imgNaturalWidth = img.naturalWidth;
                    let imgNaturalHeight = img.naturalHeight;
                    let wrapperWidth = imageWrapper.clientWidth;

                    let aspectRatio = imgNaturalWidth / imgNaturalHeight;
                    let newHeight = wrapperWidth / aspectRatio;
                    imageWrapper.style.height = newHeight + 'px';

                    updateCirclePosition();
                };

                if (img.complete) {
                    img.onload();
                }
            }

            function updateCirclePosition() {
                let activeItem = $('.exterior-overview-house .image-wrapper .tabs .item.active');

                let positionX;
                let positionY;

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
                let rightContent = document.querySelector('.exterior-overview-house .image-wrapper');
                let itemCircle = document.querySelector('.exterior-overview-house .image-wrapper .absolute-wrap .item-circle svg');

                let circleSize;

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
                let clickedTitle = $(this);
                let index = clickedTitle.index();
                let correspondingItem = $('.exterior-overview-house .image-wrapper .info-wrap .info-item').eq(index);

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

        if ($('body').hasClass('home')) {
            if ($('.exterior-overview-house').length > 0) {
                exteriorTaber();
            }
            if ($('.premises-layout-overview').length > 0) {
                houseInteriorTaber();
            }

            window.addEventListener("load", function() {
                let isMobile = window.innerWidth <= 768;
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
        }

        //cards scroll
        function cardsScroll () {
            $('.card-item').each(function(index) {
                let totalItems = $('.card-item').length;
                $(this).css('z-index', totalItems - index);
            });
        //     $(window).on('scroll', function() {
        //         $('.card-item').each(function(index) {
        //             let elementTop = $(this).offset().top;
        //             let elementHeight = $(this).outerHeight();
        //             let windowHeight = $(window).height();
        //             let windowScroll = $(window).scrollTop();
        //             let scrollMidpoint = windowScroll + windowHeight / 4;
        //             let scrollMidpoint1 = scrollMidpoint - 120;
        //             let scrollMidpoint2 = scrollMidpoint + 150;
        //             let activationStart = elementTop - elementHeight;
        //
        //
        //             if (index === 0) {
        //                 $(this).addClass('active');
        //             }
        //             if (!(index === 0)) {
        //                 if (scrollMidpoint1 > activationStart) {
        //                     if ($(this).prev().hasClass('active')) {
        //                         setTimeout(() => {
        //                             $(this).addClass('active');
        //                         }, 300);
        //                     }
        //                 } else if (scrollMidpoint2 < activationStart) {
        //                     $(this).removeClass('active');
        //                 }
        //             }
        //         });
        //     });
        }
        cardsScroll ();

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


        if ($(window).width() >= 821) {
            gsap.registerPlugin(ScrollTrigger);

            gsap.fromTo(".cards-scroll-block .card-item:nth-child(2)",
                { y: 0 },
                {
                    y: 200,
                    ease: "none",

                    scrollTrigger: {
                        trigger: ".card-item:nth-child(2)",
                        start: '200px 80%',
                        end: '+=300',
                        scrub: true,
                    }
                }
            );

            gsap.fromTo(".cards-scroll-block .card-item:nth-child(3)",
                { y: 0 },
                {
                    y: 400,
                    ease: "none",
                    scrollTrigger: {
                        trigger: ".card-item:nth-child(3)",
                        start: '200px 80%',
                        end: '+=600',
                        scrub: true,
                    }
                }
            );
        }



    });
}(jQuery));

