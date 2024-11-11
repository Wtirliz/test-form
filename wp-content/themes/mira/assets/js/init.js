(function ($) {
    $(document).ready(function () {
        "use strict";

        //cookie
        $(document).on('click', '.cky-policy', function (event) {
            event.preventDefault();
            $('body').addClass('cookie-open-hide');
            $('.cky-modal').addClass('cky-modal-open');
            $('.cky-overlay').removeClass('cky-hide');
        });
        $(document).on('classChange', '.cky-modal', function () {
            if ($(this).hasClass('cky-modal-open')) {
                $('body').addClass('cookie-open-hide');
            } else {
                $('body').removeClass('cookie-open-hide');cky-policy
            }
        });
        let observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.attributeName === "class") {
                    let currentClassState = $(mutation.target).prop(mutation.attributeName);
                    // Перевірка, чи має елемент клас 'cky-modal-open'
                    if ($(mutation.target).hasClass('cky-modal-open')) {
                        $('body').addClass('cookie-open-hide');
                    } else {
                        $('body').removeClass('cookie-open-hide');
                    }
                }
            });
        });

        let config = { attributes: true, attributeFilter: ['class'] };

        let targetNode = $('.cky-modal')[0];

        observer.observe(targetNode, config);
        // end cookie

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
                    circleSize = 0.25;
                } else {
                    circleSize = 0.2;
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
                let activePoint = $('.exterior-overview-house .image-wrapper .points .item.active');
                let positionX;
                let positionY;
                let positionXp;
                let positionYp;

                if (isMobile){
                    positionX = activeItem.data('position-x-mobile');
                    positionY = activeItem.data('position-y-mobile');
                    positionXp = activePoint.data('position-x-mobile');
                    positionYp = activePoint.data('position-y-mobile');
                } else {
                    positionX = activeItem.data('position-x');
                    positionY = activeItem.data('position-y');
                    positionXp = activePoint.data('position-x');
                    positionYp = activePoint.data('position-y');

                }

                let xPos = positionX;
                let yPos = positionY;
                let xPosP = positionXp;
                let yPosP = positionYp;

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
                    $('.exterior-overview-house .image-wrapper .absolute-wrap.reverse').css({
                        'left': `${xPos}%`,
                        'top': `${yPos}%`,
                    });

                    $('.exterior-overview-house .image-wrapper .absolute-wrap').css({
                        'left': `${xPos}%`,
                        'top': `${yPos}%`,
                    });

                    $('.exterior-overview-house .image-wrapper .absolute-wrap .item-circle, .exterior-overview-house .image-wrapper .absolute-wrap .info-wrap').css({
                        'opacity': 1,
                    });

                }

                if (positionXp !== undefined && positionYp !== undefined) {
                    const imageWrapper = $('.exterior-overview-house .image-wrapper');
                    const img = imageWrapper.find('img');

                    if (!isMobile){
                        const imgNaturalWidth = img[0].naturalWidth;
                        const imgNaturalHeight = img[0].naturalHeight;

                        const wrapWidth = imageWrapper.width();
                        const wrapHeight = imageWrapper.height();

                        const widthRatio = wrapWidth / imgNaturalWidth;
                        const heightRatio = wrapHeight / imgNaturalHeight;

                        xPosP = positionXp;
                        yPosP = positionYp;

                        if (widthRatio > heightRatio) {
                            const newHeight = imgNaturalHeight * widthRatio;
                            const cropY = (newHeight - wrapHeight) / 2;
                            yPosP = positionY - (cropY / newHeight * 100);
                        } else {
                            const newWidth = imgNaturalWidth * heightRatio;
                            const cropX = (newWidth - wrapWidth) / 2;
                            xPosP = positionX - (cropX / newWidth * 100);
                        }

                        xPosP = Math.max(0, Math.min(100, xPos));
                        yPosP = Math.max(0, Math.min(100, yPos));
                    }

                    $('.exterior-overview-house .image-wrapper .absolute-wrap').css({
                        'left': `${xPosP}%`,
                        'top': `${yPosP}%`,
                    });
                    $('.exterior-overview-house .image-wrapper .absolute-wrap.reverse').css({
                        'left': `${xPos}%`,
                        'top': `${yPos}%`,
                    });
                    $('.exterior-overview-house .image-wrapper .absolute-wrap .item-circle, .exterior-overview-house .image-wrapper .absolute-wrap .info-wrap').css({
                        'opacity': 1,
                    });

                }

                if (!positionX && !positionY){
                    $('.exterior-overview-house .image-wrapper .absolute-wrap .item-circle, .exterior-overview-house .image-wrapper .absolute-wrap .info-wrap').css({
                        'opacity': 1,
                    });
                }
                if (!positionXp && !positionYp){
                    $('.exterior-overview-house .image-wrapper .absolute-wrap .item-circle, .exterior-overview-house .image-wrapper .absolute-wrap .info-wrap').css({
                        'opacity': 1,
                    });
                }
            }

            window.onload = function() {
                if (!isMobile){
                    updateWrapperHeight();
                }
                updateCirclePosition();
            };

            $(window).on('resize', function() {
                if (!isMobile){
                    updateWrapperHeight();
                }
                updateCirclePosition();
            });


            $('.exterior-overview-house .image-wrapper').on('click', '.tabs .item, .points_desk .item, .points_mobile .item', function () {
                let clickedTitle = $(this);
                let index = clickedTitle.index();
                let correspondingItem = $('.exterior-overview-house .image-wrapper .info-wrap .info-item').eq(index);

                let title = $('.exterior-overview-house .image-wrapper .points_desk .item').eq(index);
                let title1 = $('.exterior-overview-house .image-wrapper .tabs .item').eq(index);
                let title2 = $('.exterior-overview-house .image-wrapper .points_mobile .item').eq(index);

                if (correspondingItem.length) {
                    $('.exterior-overview-house .image-wrapper .tabs .item, .points_desk .item, .info-wrap .info-item, .points_mobile .item').removeClass('active');

                    clickedTitle.addClass('active');
                    correspondingItem.addClass('active');
                    title.addClass('active');
                    title1.addClass('active');
                    title2.addClass('active');

                    if (typeof isMobile !== 'undefined' && isMobile) {
                        if (correspondingItem.hasClass('reverse-mobile')) {
                            updateAbsoluteWrap(clickedTitle, true);
                        } else {
                            updateAbsoluteWrap(clickedTitle, false);
                        }
                    } else {
                        if (correspondingItem.hasClass('reverse')) {
                            updateAbsoluteWrap(clickedTitle, true);
                        } else {
                            updateAbsoluteWrap(clickedTitle, false);
                        }
                    }

                    $('.exterior-overview-house .image-wrapper .info-wrap .info-item').css({
                        'display': 'none',
                        'opacity': 0
                    });
                    correspondingItem.css('display', 'flex').animate({ opacity: 1 }, 300, function() {
                        $(this).addClass('active');
                    });

                    updateCirclePosition();
                }
                return false;
            });

            function updateAbsoluteWrap(clickedElement, reverse) {
                let absoluteWrap = clickedElement.closest('.image-wrapper').find('.absolute-wrap');
                if (reverse) {
                    absoluteWrap.addClass('reverse').css('flex-direction', 'row-reverse');
                } else {
                    absoluteWrap.removeClass('reverse').css('flex-direction', 'row');
                }
            }

            $('.exterior-overview-house .image-wrapper .points_desk .item:first, .tabs .item:first, .points_mobile .item:first').click();

            var intervalTime = 2200;
            var currentIndex = 0;
            var items = $('.exterior-overview-house .image-wrapper .points_desk .item, .tabs .item, .points_mobile .item');
            var totalItems = items.length;
            var interval;

            function clickItem(index) {
                items.eq(index).click();
            }
            function startAutoClick() {
                interval = setInterval(function () {
                    currentIndex = (currentIndex + 1) % totalItems;
                    clickItem(currentIndex);
                }, intervalTime);
            }

            items.on('click', function () {
                clearInterval(interval);
                currentIndex = $(this).index();
                startAutoClick();
            });

            startAutoClick();

        }

        if ($('body').hasClass('home')) {
            if ($('.exterior-overview-house').length > 0) {
                exteriorTaber();
            }
            if ($('.premises-layout-overview').length > 0) {
                houseInteriorTaber();
            }
            if (($('.horizontal-scroll-block').length > 0) || ($('.cards-scroll-block').length > 0)) {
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

                    // if ($(window).width() >= 821) {
                    //     gsap.registerPlugin(ScrollTrigger);
                    //
                    //     gsap.fromTo(".cards-scroll-block .card-item:nth-child(2)",
                    //         { y: -170 },
                    //         {
                    //             y: 0,
                    //             ease: "none",
                    //             scrollTrigger: {
                    //                 trigger: ".swiper-scroll-cards",
                    //                 start: 'top center+=100',
                    //                 end: '+=200',
                    //                 scrub: true,
                    //             }
                    //         }
                    //     );
                    //
                    //     gsap.fromTo(".cards-scroll-block .card-item:nth-child(3)",
                    //         { y: -340 },
                    //         {
                    //             y: 0,
                    //             ease: "none",
                    //             scrollTrigger: {
                    //                 trigger: ".swiper-scroll-cards",
                    //                 start: 'top center+=100',
                    //                 end: '+=400',
                    //                 scrub: true,
                    //             }
                    //         }
                    //     );
                    // }
                });
            }

        }

        //cards scroll
        function cardsScroll () {
            $('.card-item').each(function(index) {
                let totalItems = $('.card-item').length;
                $(this).css('z-index', totalItems - index);
            });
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

        //Taber
        function taber(container) {
            $(container).find(".tabs .tab-title:first").addClass("active");
            let tabContents = $(container).find(".tab-content");
            let activeTabContent = tabContents.first().addClass('active').show();

            let tabContentWrapper = $("<div class='tab-content-wrapper'></div>").css({
                position: 'relative',
                overflow: 'hidden',
                height: activeTabContent.outerHeight()
            });

            tabContents.wrapAll(tabContentWrapper);

            $(container).find(".tabs .tab-title").click(function () {
                let index = $(this).index();

                if (!$(this).hasClass('active')) {
                    $(container).find(".tabs .tab-title").removeClass("active");
                    $(this).addClass("active");

                    let newTabContent = tabContents.eq(index);
                    let newHeight = newTabContent.outerHeight();

                    tabContents.parent().animate({ height: newHeight }, 500, function () {
                        tabContents.hide().removeClass('active');
                        newTabContent.fadeIn(500).addClass('active');
                    });
                }
            });
        }

        $(".slider-with-big-images").each(function() {
            taber(this);
        });

        // function scrollImage() {
        //     let isInSection = false; // Флаг для отслеживания секции
        //
        //     $(window).on('scroll', function() {
        //         let scrollTop = $(window).scrollTop();
        //         let windowHeight = $(window).height();
        //
        //         $('.swiper-scroll-cards').each(function() {
        //             let sectionTop = $(this).offset().top;
        //             let sectionHeight = $(this).outerHeight();
        //             let sectionBottom = sectionTop + sectionHeight;
        //
        //             let windowCenter = scrollTop + windowHeight / 2;
        //
        //             // Проверяем, когда центр окна попадает в секцию
        //             if (windowCenter > sectionTop && windowCenter < sectionBottom) {
        //                 isInSection = true;
        //             } else {
        //                 isInSection = false;
        //             }
        //
        //             // Анимация элемента при прокрутке
        //             if (isInSection) {
        //                 let scrollOffset = windowCenter - sectionTop;
        //                 let maxScroll = sectionHeight / 2;
        //
        //                 let offset2 = Math.min(170, (scrollOffset / maxScroll) * 170);
        //                 $('.card-item:nth-child(2)').css('transform', 'translateY(' + offset2 + 'px)');
        //
        //                 let offset3 = Math.min(340, (scrollOffset / sectionHeight) * 340);
        //                 $('.card-item:nth-child(3)').css('transform', 'translateY(' + offset3 + 'px)');
        //
        //                 // Замедляем прокрутку
        //                 slowScroll();
        //             }
        //         });
        //     });
        //
        //     function slowScroll() {
        //         if (isInSection) {
        //             let currentScroll = $(window).scrollTop();
        //             let targetScroll = currentScroll + 0.5; // Замедляем прокрутку
        //             window.scrollTo(0, targetScroll);
        //             requestAnimationFrame(slowScroll);
        //         }
        //     }
        // }
        //
        // scrollImage();

        //CHECKBOX
        function checkbox() {
            $.each($('.button-group .wpcf7-list-item'), function(index, val) {
                if($(this).find('input').prop('checked')==true){
                    $(this).addClass('active');
                }
            });
            $(document).on('click', '.button-group .wpcf7-list-item', function(event) {
                if($(this).hasClass('active')){
                    $(this).find('input').prop('checked',false);
                }else{
                    $(this).find('input').prop('checked',true);
                }
                $(this).toggleClass('active');

                return false;
            });
        }
        checkbox();
        document.addEventListener( 'wpcf7mailsent', function( event ) {
            $('.wpcf7-response-output').show();
            $.each($('.button-group .wpcf7-list-item'), function(index, val) {
                if($(this).find('input').prop('checked')==true){
                    $(this).removeClass('active');
                }
            });
        }, false );
        //CHECKBOX

        //POP UP FORM
        function openPopUp() {
            if (!sessionStorage.getItem('popupClosed')) {
                setTimeout(function() {
                    $('.pop-up-form').addClass('active');
                }, 20000);
            }

            $('.close-button-form').click(function() {
                $('.pop-up-form').removeClass('active');
                sessionStorage.setItem('popupClosed', 'true');
            });


            document.addEventListener('wpcf7mailsent', function(event) {
                setTimeout(function() {
                    $('.pop-up-form').removeClass('active');
                    localStorage.setItem('popupClosed', 'true');
                    sessionStorage.setItem('popupClosed', 'true');
                }, 5000);
                setTimeout(function() {
                    localStorage.removeItem('popupClosed');
                }, 86400000)
            }, false);
        }
        openPopUp();
    });
}(jQuery));

