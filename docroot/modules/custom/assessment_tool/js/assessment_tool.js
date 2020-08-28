(function ($, Drupal, drupalSettings) {
  'use strict';
  Drupal.behaviors.jsTest = {
    attach: function (context, settings) {
    }
  }
  //do the special multiselect
  $(document).ready(function(){
  	//renderTheTool(document.getElementById('assessment'));
  	formReset();

  	$('#assessment').click('.triage-u6s51o-main-container > .triage-u6s51o-navigation > button', function(){
  		$('#assessmentSub').text("Choosing the right treatment increases success. Take this anonymous assessment to receive guidance about the level of care that's right for you or a loved one.");
  	});
  });



  	function formReset() {
        console.log("formreset");
        renderTheTool(document.getElementById('assessment'));
        
        $('#assessment').on('select2:select', function(e) {
          substanceChange(this);
        });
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
              	if($node.find('#atna-print-button').length === 0){
              		formCompleted();
              	}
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

      function formCompleted() {
        console.log("formcomplete");
        var resultHeader = $(".triage-u6s51o-result-panel-header");
        var resultRepeat = $(".triage-u6s51o-navigation button");
        resultHeader.append('<button id="atna-print-button" class="btn btn-success" data-category="ATNA Results" data-action="Print Results">Print</button>');
        resultHeader.on("click", "button", function() {
          window.print();
        });
        var typeCheck = document.querySelectorAll('.triage-u6s51o-recommend-type')[0].innerText.toLowerCase().trim();
        if(typeCheck.indexOf('early') === -1 ){
        	$('.triage-u6s51o-result-panel-body').append('<div class="mt-2 text-right"><button id="find-treatment" class="btn btn-success">Find Treatment Now</button></div>');
        }

      }

      $('#assessment').on('click', '#find-treatment', function(e){
      	showFind(e);
      });

      $('#findTreatmentBtn').click(function(){
      	var extraParams = buildParams();
      	//get location stuff
      	var tloc = $('#treatmentLocation').val().trim();
      	var tdist = $('#treatmentDistance').val();
      	var builtURL = 'https://treatmentatlas.org/facility-search?';
      	if(tloc != ''){
      		builtURL = builtURL+'latlon[distance][from]='+tdist+'&latlon[value]='+tloc+'&f[0]=at:1'+extraParams;
      	}else{
      		builtURL = builtURL+'f[0]=at:1'+extraParams;
      	}
      	var encodedURL = encodeURI(builtURL);
      	//console.log('built: '+builtURL+', encoded: '+encodedURL);
      	//window.location.href = encodedURL;
        window.open(encodedURL, "_blank") || window.location.replace(encodedURL);
      });//end on findTreatment click

      function buildParams(){
      	var allTypes = document.querySelectorAll('.triage-u6s51o-recommend-type')[0].innerText.toLowerCase().trim();
      	var tType = allTypes.split('\n');
      	var other = document.querySelectorAll('.triage-u6s51o-recommend-type')[1].innerText.toLowerCase().trim();
      	var builtParams = '';
      	var params = [];
      	//console.log('tType: '+tType);
      	//console.log('other: '+other);
		    if($.inArray('residential treatment', tType) !== -1){
      		params.push('tt:1925');
      	}
      	if(($.inArray('outpatient treatment', tType) !== -1) || ($.inArray('outpatient services', tType) !== -1)){
      		params.push('tt:1922');
      	}
      	if(($.inArray('intensive outpatient', tType) !== -1) || ($.inArray('intensive outpatient treatment', tType) !== -1)){
      		params.push('tt:1923');
      	}
      	if($.inArray('hospital inpatient treatment', tType) !== -1){
      		params.push('tt:1924');
      	}
      	if(other.indexOf('mental health monitoring') !== -1 || other.indexOf('mental health treatment') !== -1){
      		params.push('cc:2214');
      	}
      	if(other.indexOf('physical health monitoring') !== -1 || other.indexOf('physical health treatment') !== -1){
      		params.push('cc:2215');
      	}
      	if(other.indexOf('medications for opioid use disorder') !== -1){
      		params.push('mo:2216');
      	}
      	if(other.indexOf('medications for alcohol use disorder') !== -1){
      		params.push('ma:2221');
      	}

      	for (var i = 0; i < params.length; i++) {
      		var inc = i+1;
    		  builtParams = builtParams+'&f['+inc+']='+params[i];
    		}
    		console.log('builtParams = '+builtParams);
    		return builtParams;
      }//end buildParams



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

function showFind (e) {
	var findModal  = document.getElementsByClassName('treatment-modal');
	findModal[0].hidden = false;
	document.body.classList.add("modal-open");
}

function hideFind (e) {
	var findModal  = document.getElementsByClassName('treatment-modal');
	findModal[0].hidden = true;
	document.body.classList.remove("modal-open");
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