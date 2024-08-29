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
                speed: 800,
                slidesPerView: 3,
                centeredSlides: true,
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



   });
}(jQuery));