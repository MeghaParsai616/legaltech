(function ($, Drupal, drupalSettings) {
  'use strict';
  Drupal.behaviors.jsTest = {
    attach: function (context, settings) {
    }
  }
})(jQuery, Drupal, drupalSettings);

function renderTheTool(siteOnPageForTheTool)
{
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
