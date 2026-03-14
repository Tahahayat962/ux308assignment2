jQuery(document).ready(function ($) {
  $(window).scroll(function () {
    if ($(this).scrollTop() > 100) {
      $(".back-to-top a").fadeIn();
    } else {
      $(".back-to-top a").fadeOut();
    }
  });

  $(".back-to-top a").click(function () {
    $("html, body").animate({ scrollTop: 0 }, 800);
    return false;
  });
});

// Main Slider
jQuery(document).ready(function() {
  jQuery('.main-slider .owl-carousel').owlCarousel({
    loop: true,
    margin: 30,
    nav: true,
    navText: ["<span class='dashicons dashicons-arrow-left-alt2'></span>","<span class='dashicons dashicons-arrow-right-alt2'></span>"],
    dots: false,
    rtl: false,
    items: 1,
    autoplay: true,
  });
});

// Project Slider
jQuery(document).ready(function() {
  jQuery('.project-section .owl-carousel').owlCarousel({
    loop: true,
    margin: 20,
    nav: true,
    center:true,
    navText: ["<span class='dashicons dashicons-arrow-left-alt2'></span>","<span class='dashicons dashicons-arrow-right-alt2'></span>"],
    dots: false,
    rtl: false,
    responsive: {
      0: {
        items: 1
      },
      768: {
        items: 2
      },
      1000: {
        items: 2
      },
      1200: {
        items: 2
      }
    },
    autoplay: true,
  });
});