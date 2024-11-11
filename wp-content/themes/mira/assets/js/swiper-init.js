(function ($) {
    $(document).ready(function () {
        "use strict";

        //swiper cards-plan
        if ($(window).width() <= 992) {
            const swiperCardsPlan = new Swiper('.swiper-cards-plan', {
                spaceBetween: 20,
                speed: 800,

                centeredSlides: true,
                initialSlide: 1,
                pagination: {
                    el: ".cards-plan-block .swiper-pagination",
                    clickable: true
                },
                breakpoints: {
                    240: {
                        slidesPerView: 1,
                    },
                    675: {
                        slidesPerView: 2,
                    },
                },
            });
        }
        //end swiper cards-plan

        //swiper cards scroll
        if ($(window).width() <= 820) {

        }
        const swiperCardsScroll = new Swiper('.swiper-scroll-cards', {
            speed: 800,
            pagination: {
                el: ".cards-scroll-block .swiper-pagination",
                clickable: true
            },
            breakpoints: {
                240: {
                    slidesPerView: 1.06,
                    spaceBetween: 15,
                },
                675: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                992: {
                    slidesPerView: 3,
                    spaceBetween: 20,
                },
            },
        });
        //end swiper cards-plan

        //swiper reviews
        const swiperContainersBottom = document.querySelectorAll('.swiper-reviews-bottom');

        swiperContainersBottom.forEach(container => {
            const swiperWrapper = container.querySelector('.swiper-wrapper');
            let slides = swiperWrapper.querySelectorAll('.swiper-slide');
            let slideCount = slides.length;

            if (slideCount < 4) {
                while (swiperWrapper.querySelectorAll('.swiper-slide').length < 4) {
                    slides.forEach(slide => {
                        const clone = slide.cloneNode(true);
                        swiperWrapper.appendChild(clone);
                    });
                }
            }

            new Swiper(container, {
                spaceBetween: 0,
                effect: "fade",
                loop: true,
                speed: 800,
                pagination: {
                    el: ".swiper-reviews-bottom .swiper-pagination",
                    clickable: true
                },
            });
        });

        const swiperContainers = document.querySelectorAll('.swiper-reviews');

        swiperContainers.forEach(container => {
            const swiperWrapper = container.querySelector('.swiper-wrapper');
            let slides = swiperWrapper.querySelectorAll('.swiper-slide');
            let slideCount = slides.length;

            if (slideCount < 4) {
                while (swiperWrapper.querySelectorAll('.swiper-slide').length < 4) {
                    slides.forEach(slide => {
                        const clone = slide.cloneNode(true);
                        swiperWrapper.appendChild(clone);
                    });
                }
            }

            const swiperBottom = document.querySelector('.swiper-reviews-bottom').swiper;

            new Swiper(container, {
                speed: 1000,
                slidesPerView: 3,
                centeredSlides: true,
                // freeMode: true,
                loop: true,
                autoplay: {
                    delay: 1500,
                    disableOnInteraction: false,
                },
                thumbs: {
                    swiper: swiperBottom,
                },
                on: {
                    slideChange: function () {
                        swiperBottom.update();
                    }
                },

            });
        });
        //end swiper reviews


        //swiper full image tabs
        if ($('.slider-with-big-images').length > 0) {
            function taber(container, swiperInstance) {

                $(container).find(".tabs .tab-title:first").addClass("active");
                let tabContents = $(container).find(".tab-content");
                let activeTabContent = tabContents.first().show();
                $(container).find(".slide-btn .small:first").addClass("active");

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
                        swiperInstance.slideTo(index);
                    }
                });
                swiperInstance.on('slideChange', function () {
                    let activeIndex = swiperInstance.activeIndex;
                    $(container).find(".tabs .tab-title").removeClass("active");
                    $(container).find(".tabs .tab-title").eq(activeIndex).addClass("active");
                    $(container).find(".slide-btn .small").removeClass("active");
                    $(container).find(".slide-btn .small").eq(activeIndex).addClass("active");


                    let newTabContent = tabContents.eq(activeIndex);
                    let newHeight = newTabContent.outerHeight();

                    tabContents.parent().animate({ height: newHeight }, 100, function () {
                        tabContents.filter(':visible').fadeOut(800, function() {
                            newTabContent.fadeIn(800);
                        });
                    });
                });
            }

            const swiperWithBigImages = new Swiper('.swiper-with-big-images', {
                direction: "vertical",
                speed: 1400,
                effect: "fade",
                autoplay: {
                    delay: 2500,
                    disableOnInteraction: false,
                },
                slidesPerView: 1,
                spaceBetween: 0,
            });

            $(".slider-with-big-images").each(function () {
                taber(this, swiperWithBigImages);
            });
        }

        //end swiper full image tabs

        var horizontalSwiperHome = new Swiper(".horizontalSwiperHome", {
            slidesPerView: 1.7,
            spaceBetween: 20,
            pagination: {
                el: ".swiper-pagination",
            },
            breakpoints: {
                0: {
                    slidesPerView: 1.144,
                    spaceBetween: 20,
                },
                576: {
                    slidesPerView: 1.7,
                    spaceBetween: 20,
                },
            }
        });

   });
}(jQuery));