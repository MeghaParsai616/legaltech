(function( $ ) {

 "use strict";

  $(document).ready(function(){

    $('#reviews .reviews-wrap').paginathing({
      perPage: 5,
      limitPagination: 6,
      containerClass: 'reviews-pagination'
    });

    var reviewsContainer = $('#patientReviews').offset().top - 135;
    var pages = $('.reviews-pagination a');
    
    $(pages).on('click', function() {
      $('html, body').animate({ scrollTop: reviewsContainer }, 'slow');
      resetAnimate();
    });

    function resetAnimate() {
      setTimeout(function(){ 
        var pages = $('.reviews-pagination a');
        $(pages).on('click', function() {
          $('html, body').animate({ scrollTop: reviewsContainer }, 'slow');
          resetAnimate()
        });
      }, 500);
    }

  });//end document ready

}( window.jQuery ));