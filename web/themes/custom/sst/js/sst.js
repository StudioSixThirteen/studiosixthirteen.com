/**
 * @file
 * SST Theme js scripts.
 */

(function ($, Drupal) {
  "use strict";

  Drupal.behaviors.sstJSMenuSwap = {
    attach: function (context) {
      $(window).scroll(function() {
        var scroll = $(window).scrollTop();
        if (scroll >= 70) {
          $(".path-frontpage header.main").slideDown('fast','linear');
          $(".path-frontpage header.front").hide();
        } else {
           $(".path-frontpage header.main").hide();
          $(".path-frontpage header.front").show();
        }
      });
    }
  }

  Drupal.behaviors.sstJSCarousel = {
    attach: function (context) {
      $('#portfolioCarousel').carousel({
        interval: 5000
      })

      $('.carousel .carousel-item').each(function () {
        var next = $(this).next();
        if (!next.length) {
          next = $(this).siblings(':first');
        }
        next.children(':first-child').clone().appendTo($(this));

        for (var i = 0; i < 2; i++) {
          next = next.next();
          if (!next.length) {
            next = $(this).siblings(':first');
          }
          next.children(':first-child').clone().appendTo($(this));
        }
      });
    }
  }
})(jQuery, Drupal);
