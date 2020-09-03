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

  //browser update
  var $buoop = {required:{e:80,i:11,f:76,o:67,s:12,c:81},insecure:true,api:2020.09 }; 
  function $buo_f(){ 
   var e = document.createElement("script"); 
   e.src = "//browser-update.org/update.min.js"; 
   document.body.appendChild(e);
  };
  try {document.addEventListener("DOMContentLoaded", $buo_f,false)}
  catch(e){window.attachEvent("onload", $buo_f)}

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

