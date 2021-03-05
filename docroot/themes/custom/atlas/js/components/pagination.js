(function( $ ) {

 "use strict";

  $(document).ready(function(){

    $('#reviews .reviews-wrap').paginathing({
        perPage: 5,
        limitPagination: 6,
        containerClass: 'reviews-pagination'
    });

    const reviewsContainer = $('#patientReviews').offset().top - 135;
    
    $('.reviews-pagination a').on('click', function() {
        console.log('foobar');
        $('html, body').animate({ scrollTop: reviewsContainer }, 'slow');
    });

    // var listOptions = {
    //     valueNames: [ 'card' ],
    //     page: 5,
    //     pagination: [{
    //       name: "pagination",
    //       paginationClass: "pagination",
    //       innerWindow: 3,
    //       outerWindow: 1,
    //       left: 1,
    //       right: 1,
    //     }]
    //   };
    
    // List('reviews', listOptions);

    // // gather vars
    // var totalReviewNum = $('#reviews > .card').length;
    // var numberOfPages = Math.ceil(totalReviewNum/5);
    // var currentPage = 1;

    // //pagination needed:
    // if(totalReviewNum > 5){
    //   //hide subsequent pages
    //   $('#reviews > .card').slice(5).hide();
    //   //put in the right number of page links and show it
    //   for(var i = 0; i < numberOfPages; i++){
    //     var page = i+1;
    //     $('<li class="page-item"><button class="page-link" data-page="'+page+'">'+page+'</button></li>').insertBefore('.pagination .page-item:last-child');
    //   }
    //   classPagination(currentPage, numberOfPages);
    //   $('#pagination').show();
    // }

    // //do stuff when they use the pagination
    // $('.page-link').click(function(){
    //   var reviewsContainer = $('#patientReviews').offset().top - 135;
    //   $('html, body').animate({ scrollTop: reviewsContainer }, 'slow');
    //   //get the page they want
    //   var goToPage = $(this).data('page');
    //   if(isNaN(goToPage)){
    //     //prev or next
    //     if(goToPage == 'prev'){
    //       var end = (currentPage - 1)*5;
    //       var begin = (end - 5)+1;
    //       currentPage--;
    //     }else{
    //       var end = (currentPage + 1)*5;
    //       var begin = (end - 5)+1;
    //       currentPage++;
    //     }
    //     $('#reviews > .card').hide();
    //     $('#reviews > .card').slice(begin-1,end).show();
    //     classPagination(currentPage, numberOfPages);
    //   }else{
    //     //actual page number
    //     var end = goToPage*5;
    //     var begin = (end-5)+1;
    //     currentPage = goToPage;
    //     $('#reviews > .card').hide();
    //     $('#reviews > .card').slice(begin-1,end).show();
    //     classPagination(currentPage, numberOfPages);
    //   }
    // });//end on pagination click


  });//end document ready

//   function classPagination(currentPage, numberOfPages){
//     //manage disabling back/next if needed
//     if(currentPage == 1){
//       $('.page-item:first-child').addClass('disabled');
//       $('.page-item:first-child > button').prop('disabled',true);
//     }else if(currentPage == numberOfPages){
//       $('.pagination > .page-item:last-child').addClass('disabled');
//       $('.page-item:last-child > button').prop('disabled',true);
//     }else{
//       $('.pagination > .page-item:first-child, .pagination > .page-item:last-child').removeClass('disabled');
//       $('.page-item:first-child > button, .page-item:last-child > button').prop('disabled',false);
//     }
//     //active class
//     $('.page-item.active').removeClass('active');
//     $('.pagination').find('[data-page="'+currentPage+'"]').closest('.page-item').addClass('active');
//   }

}( window.jQuery ));