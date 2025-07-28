document.addEventListener('DOMContentLoaded', function() {

  const swiper = new Swiper('.swiper', {
    // slidesOffsetBefore: 20,
    // slidesOffsetAfter: 20,
    slidesPerView: 1,
    pagination: {
      el: '.swiper-pagination',
    },
    // Navigation arrows
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    breakpoints: {
      480: {
        slidesPerView: 2,
        spaceBetween: 20
      },
      640: {
        slidesPerView: 3,
        spaceBetween: 20
      },
      980: {
        slidesPerView: 4,
        spaceBetween: 20
      },
    }
  });

  const productSlider = new Swiper('.product-swiper', {
    slidesPerView: 1, // 1.25
    spaceBetween: 20,
    // slidesOffsetBefore: 20,
    // slidesOffsetAfter: 20,
    pagination: {
      el: '.swiper-pagination',
    },
    // Navigation arrows
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    breakpoints: {
      480: {
        slidesPerView: 2,
        spaceBetween: 20,
      },
      640: {
        slidesPerView: 3,
        spaceBetween: 30,
      },
      980: {
        slidesPerView: 4,
        spaceBetween: 40,
        // slidesOffsetBefore: 40,
        // slidesOffsetAfter: 40,
      },
    } 
  });

  const testimonialSlider = new Swiper('.testimonial-swiper', {
    slidesPerView: 1,
    effect: 'fade',
    fadeEffect: {
      crossFade: true
    },
    // speed: 2000,
    autoplay: {
      delay: 6000, 
      disableOnInteraction: true
    },
    loop: true
  });

  const testimonialsSlider = new Swiper('.testimonials-swiper', {
    slidesPerView: 1,
    spaceBetween: 20,
    speed: 1500,
    autoplay: {
      delay: 4000, 
    },
    loop: true,
    pagination: {
      el: '.swiper-pagination',
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    breakpoints: {
      480: {
        slidesPerView: 2,
        spaceBetween: 20,
      },
      640: {
        slidesPerView: 3,
        spaceBetween: 25,
      }
    } 
  });


});