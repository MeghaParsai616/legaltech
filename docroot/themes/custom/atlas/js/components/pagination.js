(function ($) {

  "use strict";

  $('#reviews .reviews-wrap').paginathing({
    perPage: 5,
    limitPagination: 6,
    containerClass: 'reviews-pagination'
  });

  Drupal.behaviors.viewsScrollOff = {
    attach: function () {
      /* Views Ajax Content Load Autoscroll Feature Disabled */
      Drupal.AjaxCommands.prototype.viewsScrollTop = null;
    }
  };

  Drupal.behaviors.paginationScroll = {
    attach: function () {
      var reviewsContainer = $('#patientReviews').offset().top - 135;
      var pages = $('.reviews-pagination a, #block-patientreviewsblock #reviews .pager__item a');

      $(pages).on('click', function () {
        $('html, body').animate({ scrollTop: reviewsContainer }, 'slow');
        resetAnimate();
      });

      function resetAnimate() {
        setTimeout(function () {
          var pages = $('.reviews-pagination a');
          $(pages).on('click', function () {
            $('html, body').animate({ scrollTop: reviewsContainer }, 'slow');
            resetAnimate()
          });
        }, 500);
      }
    }
  };
}(window.jQuery));
