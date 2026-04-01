(function ($) {
    $(document).ready(function () {
        
        // // SLIDE MANUAL PARA EL FEED DE INSTAGRAM WPZOOM
        // $('.zoom-instagram .zoom-instagram-widget__items-wrapper').addClass('swiper');
        // $('.zoom-instagram .zoom-instagram-widget__items-wrapper').children().addClass('swiper-wrapper');
        // $('.zoom-instagram .zoom-instagram-widget__items-wrapper').children().children().addClass('swiper-slide');

        // const swiper = new Swiper('.swiper', {
        //     slidesPerView: 4,
        //     spaceBetween: 8,
        // });

        const main_slider = new Swiper('.main-slider .swiper', {
            autoplay: {
                delay: 5000,
            },
            slidesPerView: 1,
            pagination: {
                el: '.main_slider__pagination',
                type: 'bullets',
                clickable: true
            },
        });

        const swiper_testimonial = new Swiper('.swiper-testimonial.swiper', {
            slidesPerView: 1,
            spaceBetween: 10,
            speed: 1300,
            autoplay: {
                delay: 5000,
            },
            navigation: {
                nextEl: '.swiper-testimonial__button-next',
                prevEl: '.swiper-testimonial__button-prev',
            },
            pagination: {
                el: '.swiper-testimonial__pagination',
                type: 'bullets',
                clickable: true
            },
            // width: 750,
            grabCursor: true, 
        });

        

        const swiper_estudios = new Swiper('.swiper-container-online', {
            slidesPerView: 1,
            spaceBetween: 10,
            // autoplay: {
            //     delay: 5000,
            // },
            breakpoints: {
                768: {
                  slidesPerView: 3,
                }
            },
            navigation: {
                nextEl: '.swiper-button-next-online',
                prevEl: '.swiper-button-prev-online',
            },
            pagination: {
                el: '.swiper-estudios__pagination-online',
                type: 'bullets',
                clickable: true,  
            }, 
        });

        const swiper_presencial = new Swiper('.swiper-container-presencial', {
            slidesPerView: 1,
            spaceBetween: 10,
            autoplay: {
                delay: 5000,
            },
            breakpoints: {
                768: {
                  slidesPerView: 3,
                }
            },
            navigation: {
                nextEl: '.swiper-button-next-presencial',
                prevEl: '.swiper-button-prev-presencial',
            },
            pagination: {
                el: '.swiper-estudios__pagination-presencial',
                type: 'bullets',
                clickable: true,
                
            },
        });

        const swiper_semipresencial = new Swiper('.swiper-container-semipresencial', {
            slidesPerView: 1,
            spaceBetween: 10,
            autoplay: {
                delay: 5000,
            },
            breakpoints: {
                768: {
                    slidesPerView: 3,
                }
            },
            navigation: {
                nextEl: '.swiper-button-next-semipresencial',
                prevEl: '.swiper-button-prev-semipresencial',
            },
            pagination: {
                el: '.swiper-estudios__pagination-semipresencial',
                type: 'bullets',
                clickable: true,
            },
        });
        

        const swiper_estudios_relacionados = new Swiper('.swiper-container-estudios_relacionados', {
            slidesPerView: 1,
            spaceBetween: 10,
            autoplay: {
                delay: 5000,
            },
            breakpoints: {
                768: {
                  slidesPerView: 3,
                }
            },
            navigation: {
                nextEl: '.swiper-button-next-estudios_relacionados',
                prevEl: '.swiper-button-prev-estudios_relacionados',
            },
            pagination: {
                el: '.swiper-estudios__pagination-estudios_relacionados',
                type: 'bullets',
                clickable: true
            },
        });

        const swiper_estudios_asignatura = new Swiper('.swipper-container-estudios-asignatura', {
            slidesPerView: 2,
            centerInsufficientSlides: true,
            autoplay: {
                delay: 3000,
            },
            breakpoints: {
                768: {
                  slidesPerView: 6,
                  slidesPerGroup: 6,
                }
            },
            grabCursor: true,
            navigation: {
                nextEl: '.swiper-button-next-estudios-asignatura',
                prevEl: '.swiper-button-prev-estudios-asignatura',
            },
        });

        const swiper_entradas_pastoral = new Swiper('.swiper-container-entradas-pastoral', {
            slidesPerView: 1,
            slidesPerGroup: 1,
            spaceBetween: 10,
            autoHeight: true,
            autoplay: {
                delay: 5000,
            },
            breakpoints: {
                768: {
                  slidesPerView: 4,
                  slidesPerGroup: 4,
                }
            },
            navigation: {
                nextEl: '.swiper-button-next-entradas-pastoral',
                prevEl: '.swiper-button-prev-entradas-pastoral',
            },
            pagination: {
                el: '.swiper-entradas-pastoral__pagination',
                type: 'bullets',
                clickable: true
            },
        });

        const swiper_ultimas_noticias = new Swiper('.swiper-container-ultimas_noticias', {
            slidesPerView: 1,
            spaceBetween: 10,
            autoHeight: true,
            breakpoints: {
                768: {
                  slidesPerView: 4,
                }
            },
            navigation: {
                nextEl: '.swiper-button-next-ultimas_noticias',
                prevEl: '.swiper-button-prev-ultimas_noticias',
            },
            pagination: {
                el: '.swiper-ultimas__pagination-ultimas_noticias',
                type: 'bullets',
                clickable: true
            },
        });

        const swiper_donde_cursar = new Swiper('.swiper-container-donde-cursar', {
            slidesPerView: 1,
            spaceBetween: 10,
            // autoHeight: true,
            breakpoints: {
                768: {
                  slidesPerView: 4,
                }
            },
            pagination: {
                el: '.swiper-pagination-donde-cursar',
                type: 'bullets',
                clickable: true
            },
        });
        
    });
})(jQuery);