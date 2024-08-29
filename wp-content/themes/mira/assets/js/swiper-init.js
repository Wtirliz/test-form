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

        //swiper cards-plan
        if ($(window).width() <= 820) {
            const swiperCardsScroll = new Swiper('.swiper-scroll-cards', {
                speed: 800,
                pagination: {
                    el: ".cards-scroll-block .swiper-pagination",
                    clickable: true
                },
                breakpoints: {
                    240: {
                        slidesPerView: 1.07,
                        spaceBetween: 15,
                    },
                    675: {
                        slidesPerView: 2,
                        spaceBetween: 20,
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



        const textItems = document.querySelectorAll('.slide-text-item');
        const slideText = document.querySelector('.slide-text');
        const swiperWithBigImages = new Swiper('.swiper-with-big-images', {
            direction: "vertical",
            speed: 1400,
            effect: "creative",
            creativeEffect: {
                prev: {
                    shadow: true,
                    translate: [0, "-20%", -1],
                },
                next: {
                    translate: [0, "100%", 0],
                },
            },
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            slidesPerView: 1,
            spaceBetween: 0,
            on: {
                init: function () {
                    textItems[0].classList.add('active');
                    updateSlideTextHeight();
                },
                slideChange: function () {
                    textItems.forEach(item => item.classList.remove('active'));
                    textItems[this.realIndex].classList.add('active');
                    updateSlideTextHeight();
                }
            }
        });
        function updateSlideTextHeight() {
            const activeItem = document.querySelector('.slide-text-item.active');

            if (activeItem) {
                const itemHeight = activeItem.offsetHeight;

                const computedStyle = window.getComputedStyle(slideText);
                const paddingTop = parseFloat(computedStyle.paddingTop);
                const paddingBottom = parseFloat(computedStyle.paddingBottom);

                slideText.style.height = `${itemHeight + paddingTop + paddingBottom}px`;
            }
        }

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