(function ($, Drupal, drupalSettings) {
  'use strict';
  Drupal.behaviors.jsTest = {
    attach: function (context, settings) {
    }
  }
  //do the special multiselect
  $(document).ready(function(){
  	console.log('document ready!');
  	//renderTheTool(document.getElementById('assessment'));
  	formReset();
  });



  	function formReset() {
        console.log("formreset");
        renderTheTool(document.getElementById('assessment'));
        
        $(".triage-u6s51o-multi-select").on('select2:select', function(e) {
          substanceChange(this);
        })
      }

      // This MutationObserver will monitor the div we're using to
      // contain the form and the result. We can't hijack their validation
      // and we can't just make the switch on form submit, so we have to
      // look for an indicator of the successful HTML being added to the DOM.
      var observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
          var newNodes = mutation.addedNodes; // this is a NodeList
          if( newNodes !== null ) { // Did we add new nodes?
            var $nodes = $(newNodes);
            $nodes.each(function() {
              var $node = $(this);
              if($node.find('.triage-u6s51o-multi-select').length){
              	$(".triage-u6s51o-multi-select").select2({
		          placeholder: "Substances"
		        });
              }
              if($node.find('.triage-u6s51o-result-panel').length){
              	$('#assessmentSub').text('Use your assessment results to make an informed choice about addiction treatment.');
              }
            });
          }
        });
      });

      // Config for MutationObserver
      var config = {
        attributes: true,
        childList: true,
        characterData: true
      };

      var theAssessment = document.getElementById("assessment");
      observer.observe(theAssessment, config);

})(jQuery, Drupal, drupalSettings);

function renderTheTool(siteOnPageForTheTool)
{
	console.log('inside renderTheTool');
	var sJWT = drupalSettings.jwt;
	AssessmentTool.setCanvas( siteOnPageForTheTool );
	AssessmentTool.setApiToken( sJWT );
	AssessmentTool.render( 's' );
}
	
function getATResults()
{
	if(document.querySelector(".triage-u6s51o-result-panel") != null) {
		document.getElementById("statusText").innerHTML = "Assessment Results are:"
		var treatmentType = document.querySelectorAll(".triage-u6s51o-recommend-type")[0].innerText.trim();
		var additionalServices = document.querySelectorAll(".triage-u6s51o-recommend-type")[1].innerText.trim();
	
		document.querySelector("#ATResults-TT").innerHTML = "<b> " + treatmentType + "</b>";
		document.querySelector("#ATResults-AS").innerHTML = "<b> " + additionalServices + "</b>";
	}
	else 
	{
		document.getElementById("statusText").innerHTML = "Take the Assessment first"
		document.querySelector("#searchUrl").innerHTML = "<b> " + window.location.href + "</b>";
	}
}

/*
var responseTarget = document.querySelector('.triage-u6s51o-result-panel');
var responseObserver = new MutationObserver(function(mutations) {
  mutations.forEach(function(mutation) {
    console.log(mutation);
  });
});

responseObserver.observe(responseTarget, {
  attributes: true,
  characterData: true,
  childList: true,
  subtree: true,
  attributeOldValue: true,
  characterDataOldValue: true
});
*/