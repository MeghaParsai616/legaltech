(function ($) {
	/*watch for add to compare
	$('#addToCompare').on('click', function(){
      	//get the fid
      	var fid = $(this).data('fid');
      	if($('#facility_multilevel').length){
      		//there are tabs so do the modal choice
      		$('#locModal').modal('show');
      	}
      	//make the cookie
      	$.cookie('facility', { fid });
      	console.log($.cookie('facility'));
	});*/

  //add compare badge (fake for now)
  //$('.secondarynav > li:first-child').append('<span class="badge badge-pill">3</span>')

  //for the footer signup form
  wFORMS.behaviors.prefill.skip = false;
}(jQuery));

/* Handle cookies for Compare View
(($, Drupal) => {
  Drupal.behaviors.compareView = {
    attach: () => {
      // Set a cookie.
      $.cookie('cutest', 'red panda');
      // Retrieve a cookie.
      const myCookieValue = $.cookie('cutest');
      // Remove a cookie.
      $.removeCookie('cutest');
      // Store and retrieve as a JSON object.
      $.cookie.json = true;
      $.cookie('cutest', { animal: 'red panda' });
      const fluffiness = $.cookie('cutest');

    },
  };
})(jQuery, Drupal); */

