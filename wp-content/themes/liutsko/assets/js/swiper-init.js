(function ($) {
    $(document).ready(function () {
        "use strict";


        //swiper partners
        const swiperLighting = new Swiper(".swiper-reviews", {
            slidesPerView: 3,
            spaceBetween: 40,
            speed: 1000,
            direction: 'horizontal',
            mousewheel: {
                forceToAxis: true,
            },
            simulateTouch: true,
            touchRatio: 1,
            touchAngle: 45,
            grabCursor: true,
            shortSwipes: true,
            longSwipes: true,
            longSwipesRatio: 0.5,
            longSwipesMs: 300,
            navigation: {
                nextEl: '.review .swiper-btn-next',
                prevEl: '.review .swiper-btn-prev',
            },
            breakpoints: {
                0: {
                    slidesPerView: 1.2,
                    spaceBetween: 8,
                },
                577: {
                    slidesPerView: 1.5,
                    spaceBetween: 10,
                },
                768: {
                    slidesPerView: 2.2,
                    spaceBetween: 10,
                },
                1025: {
                    slidesPerView: 3,
                    spaceBetween: 20,
                },
            }
        });

        //label card
        if ($('#logo-carousel').length ) {
            if ( $(window).width() > 576) {
                const $carousel = $('#logo-carousel');
                if (!$carousel.length) return;

                const splideOptions = {
                    type: 'loop',
                    drag: 'free',
                    focus: 'center',
                    perPage: 1,
                    pagination: false,
                    pauseOnHover: false,
                    autoWidth: true,
                    pauseOnFocus: false,
                    arrows: false,
                    autoScroll: {
                        speed: 0.2,
                        pauseOnHover: false,
                        pauseOnFocus: false,
                    },
                };

                let splide = null;
                function needSlider() {
                    const track = $carousel.find('.splide__track')[0];
                    const list  = $carousel.find('.splide__list')[0];
                    return list.scrollWidth > track.clientWidth;
                }

                function toggleSlider() {
                    if (needSlider()) {
                        if (!splide) {
                            splide = new Splide('#logo-carousel', splideOptions);
                            splide.mount(window.splide.Extensions);
                            $carousel.removeClass('logos-static');
                        } else {
                            splide.refresh();
                        }
                    } else if (splide) {
                        splide.destroy(true);
                        splide = null;
                        $carousel.addClass('logos-static');
                    }
                }

                function debounce(fn, delay = 150) {
                    let t; return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), delay); };
                }

                $(window).on('load', toggleSlider);

                $(window).on('resize', debounce(toggleSlider));
            }
        }


    });
}(jQuery));