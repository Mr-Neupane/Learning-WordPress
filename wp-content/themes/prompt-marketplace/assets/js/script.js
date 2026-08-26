jQuery(document).ready(function($) {
  var scroll = $(window).scrollTop();
  var scrollup = $('.scroll-top');
  /*------------------------------------------------
            Scroll Top
  ------------------------------------------------*/
  scrollup.click(function () {
    $('html, body').animate({
      scrollTop: '0px'
    }, 800);
    return false;
  });
  $(window).scroll(function () {
    var scroll = $(window).scrollTop();
    if (scroll >= 200) {
      scrollup.fadeIn();
    } else {
      scrollup.fadeOut();
    }
  });
});

jQuery(document).ready(function() {
  jQuery('.testimonial-section .owl-carousel').owlCarousel({
    loop: true,
    margin: 20,
    nav: true,
    navText: ["<i class='fa-solid fa-angles-left'></i>", "<i class='fa-solid fa-angles-right'></i>"], 
    dots: true,
    rtl: false,
    responsive: {
      0: { 
        items: 1 
      },
      600: { 
        items: 2 
      },
      992: { 
        items: 3 
      },
      1200: { 
        items: 4 
      }
    },
    autoplay: true,
  });
});

jQuery(document).ready(function() {
  jQuery('.latest-news .owl-carousel').owlCarousel({
    loop: true,
    margin: 40,
    nav: true,
    navText: ["<i class='fa-solid fa-angles-left'></i>", "<i class='fa-solid fa-angles-right'></i>"], 
    dots: true,
    rtl: false,
    responsive: {
    0: { 
      items: 1 
    },
    600: { 
      items: 2 
    },
    992: { 
      items: 3 
    },
    1200: { 
      items: 3
    }
  },
    autoplay: true,
  });
});

jQuery(document).ready(function () {
  var prompt_marketplace_owl = jQuery('.product-main-list.owl-carousel');

  prompt_marketplace_owl.owlCarousel({
    loop: true,
    margin: 20,
    nav: true,
    navText: ["<i class='fa-solid fa-arrow-left'></i>", "<i class='fa-solid fa-arrow-right'></i>"],
    dots: true,
    rtl: false,
    responsive: {
      0: { items: 1 },
      600: { items: 2 },
      992: { items: 3 },
      1024: { items: 4 },
      1440: { items: 7 }
    },
    autoplay: true,
    onInitialized: function () {
      var prompt_marketplace_controls = jQuery('<div class="owl-controls"></div>');
      prompt_marketplace_owl.find('.owl-nav').appendTo(prompt_marketplace_controls);
      prompt_marketplace_owl.find('.owl-dots').appendTo(prompt_marketplace_controls);
      prompt_marketplace_owl.append(prompt_marketplace_controls);
    }
  });
});

jQuery(document).ready(function ($) {
    var slider = $('.slider-section.owl-carousel');
    slider.owlCarousel({
        loop: true,
        items: 1,
        nav: false,
        margin: 30,
        dots: true,
        autoplay: true,
        autoplayTimeout: 4000,
    });

    $('.custom-next').click(function () {
        slider.trigger('next.owl.carousel');
    });

    $('.custom-prev').click(function () {
        slider.trigger('prev.owl.carousel');
    });
});