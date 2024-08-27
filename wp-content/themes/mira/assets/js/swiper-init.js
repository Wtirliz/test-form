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
                // autoplay: {
                //     delay: 1500,
                //     disableOnInteraction: false,
                // },
                thumbs: {
                    swiper: swiperBottom,
                },
                on: {
                    slideChange: function () {
                        swiperBottom.update(); // Обновляем конкретный экземпляр Swiper
                    }
                },
            });
        });
        //end swiper reviews

        //swiper testimonials
        const swiperTestimonials = new Swiper('.swiper-testimonials', {
            spaceBetween: 20,
            effect: "fade",
            initialSlide: 0,
            navigation: {
                nextEl: '.testimonials .swiper-btn-next, .slider-testimonials-services .swiper-btn-next',
                prevEl: '.testimonials .swiper-btn-prev, .slider-testimonials-services .swiper-btn-prev',
            },
        });
        $('.post-type-archive-testimonials .category-filter').on('click', function(e) {
            e.preventDefault();

            $('.category-filter').removeClass('active');
            $(this).addClass('active');

            let category = $(this).data('category');

            $('.testimonials .testimonial-item').each(function() {
                if (category === 'all' || $(this).hasClass(category)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
            swiperTestimonials.update();
            swiperTestimonials.slideTo(0);
        });
        //end swiper testimonials



        const swiperMaterials = new Swiper('.swiperMaterials', {
            spaceBetween: 30,
            speed: 800,
            slidesPerView: 1,
            navigation: {
                nextEl: '.swiperMaterials .swiper-btn-next',
                prevEl: '.swiperMaterials .swiper-btn-prev',
            },
        });

        const swiperBenefits = new Swiper(".benefits-swiper", {
            spaceBetween: 60,
            speed: 400,
            slidesPerView: 1,
            pagination: {
                el: ".benefits-swiper .swiper-pagination",
                clickable: true
            },
        });

        //swiper image slider cases
        const swiperImage = new Swiper('.swiper-image-block', {
            spaceBetween: 20,
            speed: 1000,
            slidesPerView: 1,
            pagination: {
                el: ".swiper-image-block .swiper-pagination",
                clickable: true
            },
        });
        //end swiper image slider cases



        // swiper team
        const swiperTeamImage = new Swiper('.swiper-team-image', {
            speed: 800,
            slidesPerView: 5,
            spaceBetween: 0,
            initialSlide: 1,
            watchSlidesProgress: true,
            breakpoints: {
                240: {
                    spaceBetween: 0,
                },
                630: {
                    spaceBetween: 20,
                },
            },
        });

        const swiperTeamInfo = new Swiper('.swiper-team-info', {
            spaceBetween: 20,
            effect: "fade",
            initialSlide: 1,
            navigation: {
                nextEl: '.slider-wrapper .swiper-btn-next',
                prevEl: '.slider-wrapper .swiper-btn-prev',
            },
            thumbs: {
                swiper: swiperTeamImage,
            },
            on: {
                slideChange: function () {
                    swiperTeamImage.update();
                }
            }
        });
        //end swiper team

   });
}(jQuery));