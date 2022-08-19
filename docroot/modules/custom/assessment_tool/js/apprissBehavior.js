var ATLAS = ATLAS || {};

(function ($, Drupal, drupalSettings, ATLAS) {

  'use strict';

  Drupal.behaviors.jsTest = {
    attach: function (context, settings) {
    }
  }
  //do the special multiselect
  $(document).ready(function(){
    //renderTheTool(document.getElementById('assessment'));
    formReset();

  });

  function formReset() {
    // console.log("formreset");
    renderTheTool(document.getElementById('assessment'));

    $('#assessment').on('select2:select', function(e) {
      //console.log('select item added');
      substanceChange(this);
      handleSelectNext();
    });
    $('#assessment').on('select2:unselect', function(e) {
      //console.log('select item removed');
      handleSelectNext();
    });
    $('#assessment').on('change', 'input[name="q3"]', function(){handleSelectNext(true);});
    document.addEventListener('click',function(e){
      if(e.target && (e.target.id == 'triage-u6s51o-next-btn' || e.target.id == 'triage-u6s51o-back-btn')){
        //get which chunk
        var currChunk = $('.triage-u6s51o-form-chunk.current').data('chunk');
        document.body.scrollTop = document.documentElement.scrollTop = 0;
        //manage buttons for chunk 1
        if(currChunk == 1){
          handleSelectNext();
        }
      }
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
            // console.log('select2 init');
            $(".triage-u6s51o-multi-select").select2({
              placeholder: "Substances",
              width: '100%'
            });
            $('.select2-search__field').attr('placeholder','Substances').width('auto');
          }
          if($node.find('.triage-u6s51o-result-panel').length){
            $('#assessment-title').text(ATLAS.t('assessment_results'));
            if($node.find('#atna-print-button').length === 0){
              formCompleted();
            }
          }
          if($node.find('.assessment-popup').length){
            $.each($('.assessment-popup p'), function(){
              var popupText = $(this).text();
              if(popupText.indexOf('nearest hospital') >= 0){
                $(this).html(ATLAS.t('call_or_go_to_your_nearest_hospital'));
              }
            });
          }
          if($node.find('.triage-u6s51o-table-logo-right').length){
            $('.triage-u6s51o-table-logo-right').prepend('<p>Developed by:</p>');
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
    //console.log("formcomplete");
    var resultHeader = $(".triage-u6s51o-result-panel-header").first();
    var resultRepeat = $(".triage-u6s51o-navigation button");
    resultHeader.append('<button id="atna-print-button" class="btn btn-success" data-category="ATNA Results" data-action="Print Results">' + ATLAS.t("save_results") +'</button>');
    /*resultHeader.on("click", "button", function() {
      window.print();
    });*/
    var typeCheck = document.querySelectorAll('.triage-u6s51o-recommend-type')[0].innerText.toLowerCase().trim();
    if(typeCheck.indexOf('early') === -1 ){
      $('.triage-u6s51o-result-panel-body').first().append('<div class="mt-3 text-center"><button id="find-treatment" class="btn btn-success btn-lg">' + ATLAS.t('find_treatment_now') + '</button></div>');
    }
    $('.triage-u6s51o-result-panel-body > p:first-child').text(ATLAS.t('based_on_your_responses'));
    var helpText = $('.triage-u6s51o-result-panel-body .triage-u6s51o-table + p b').text().toLowerCase();
    if(helpText.indexOf('1-800-273-talk') >= 0){
      $('.triage-u6s51o-result-panel-body .triage-u6s51o-table + p b').html(ATLAS.t('please_seek_help_immediately'));
    }

    if($('.triage-u6s51o-main-container').hasClass('third-person')){
      $('.triage-u6s51o-result-response .first-person').hide();
    }else{
      $('.triage-u6s51o-result-response .third-person').hide();
    }

    $('#atna-print-button').on('click', function() {
      $('#find-treatment').hide();
      generatePDF();
    });
  }//end formCompleted

  $('#assessment').on('click', '#find-treatment', function(e){
    showFind(e);
  });

  $('#findTreatmentBtn').click(function(){
    var extraParams = buildParams();
    //get location stuff
    var tloc = $('#treatmentLocation').val().trim();
    var tdist = $('#treatmentDistance').val();
    var builtURL = 'https://treatmentatlas.org/';
    console.log(window.location.pathname);
    if(window.location.pathname.indexOf('es/') !== -1){
      builtURL += 'es/';
    } else {
      console.log('DEBUG: Not Spanish');
      console.log('Would be: ' + builtURL + 'es/');
    }
    builtURL += 'facility-search?';
    console.log(builtURL);
    //var builtURL = 'https://atlasdev.prod.acquia-sites.com/facility-search?';
    if(tloc !== ''){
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
    //console.log('builtParams = '+builtParams);
    return builtParams;
  }//end buildParams

  function handleSelectNext(){
    if(!$('input[name="q3"]:checked').val()){
      var radioStatus = false;
    }else{
      var radioStatus = true;
    }
    if($('.triage-u6s51o-multi-select').find(':selected').length){
      var selectStatus = true;
    }else{
      var selectStatus = false;
    }

    if(selectStatus === true && radioStatus === true){
      $('#triage-u6s51o-next-btn').removeAttr('disabled');
      $('#triage-u6s51o-next-btn + div').addClass('triage-u6s51o-hidden');
    }else{
      $('#triage-u6s51o-next-btn').prop('disabled','true');
      $('#triage-u6s51o-next-btn + div').removeClass('triage-u6s51o-hidden');
    }
  }//end handleSelectNext


  function generatePDF() {
    var pageBreak = '<div style="page-break-after: always;"></div>';
    var pageHeader = '<div style="height: 100px"><h3 style="float: left; width: 60%;">Addiction Treatment Needs Assessment</h3><img style="width:40%;"src="/modules/custom/shpf_appriss/assets/images/atna-three-partner-logos_sm.jpg" /></div>';
    var quizResults = $(".triage-u6s51o-result-panel-body").first().html();
    var quizAnswers = $(".triage-u6s51o-result-response").first().html();
    var findProvider = $("#appriss_find_provider_instructions").html();
    var askProviders = $("#apriss_questions_to_providers").html();
    var levelsOfCare = $("#appriss_treatment_needs_assessment").html();

    var htmlPDF = document.createElement("div");
    htmlPDF.setAttribute('id', 'pdfResutls');
    htmlPDF.style.fontSize = '12px';

    // page 1.
    var today = moment(new Date);
    quizResults = pageHeader + '<div style="display: flex; justify-content: space-between;"><h4>Results</h4><span>' + today.format('hh:mm:ss A MM/DD/YYYY') + '</span></div>' + quizResults;
    $(quizResults).appendTo(htmlPDF);
    $(findProvider).appendTo(htmlPDF);
    $(pageBreak).appendTo(htmlPDF);

    // page 2.
    askProviders = pageHeader + askProviders;
    $(askProviders).appendTo(htmlPDF);
    $(pageBreak).appendTo(htmlPDF);

    // page 3.
    quizAnswers = pageHeader + quizAnswers;
    $(quizAnswers).appendTo(htmlPDF);
    $(pageBreak).appendTo(htmlPDF);

    // page 4.
    levelsOfCare = pageHeader + levelsOfCare;
    $(levelsOfCare).appendTo(htmlPDF);


    if (document.querySelector('.triage-u6s51o-main-container').classList.contains('third-person')) {
      console.log('third person');
      htmlPDF.querySelectorAll('.first-person').forEach(function(item) {
        item.style.display = 'none';
      })
    } else {
      console.log('first person');
      htmlPDF.querySelectorAll('.third-person').forEach(function(item) {
        item.style.display = 'none';
      })
    }

    var opt = {
      margin: 0.3,
      filename: "Assessment-Results.pdf",
      image: { type: "jpeg", quality: 0.98 },
      html2canvas: { scale: 2 },
      jsPDF: { unit: "in", format: "A4", orientation: "portrait" },
    };

    html2pdf()
      .from(htmlPDF)
      .set(opt)
      .toPdf()
      .save();
  }

  function renderTheTool(siteOnPageForTheTool) {
    var sJWT = drupalSettings.jwt;
    AssessmentTool.setCanvas(siteOnPageForTheTool);
    AssessmentTool.setApiToken(sJWT);
    AssessmentTool.render('s');
    // Once we get the assessment form, we send it to
    // the assessment/translate for translation.
    AssessmentTool.setRenderCallback((response) => {
      var translateUrl = '/assessment/translateResult';
      if (ATLAS.currentLanguage === 'es' && drupalSettings.gtranslate_pro === true) {
        console.log('gtranslate pro');
        translateUrl = '/' + ATLAS.currentLanguage + translateUrl;
      }
      $.ajax({
        url: translateUrl,
        method: "POST",
        data: { html: response.data }
      }).done(function (data) {
        console.log(data);
        $(siteOnPageForTheTool).html(data);
        ChunkTool.init();
      });
    });
    AssessmentTool.setSubmitCallback((response) => {
      var translateUrl = '/assessment/translateResult';
      if (ATLAS.currentLanguage === 'es' && drupalSettings.gtranslate_pro === true) {
        console.log('gtranslate pro');
        translateUrl = '/' + ATLAS.currentLanguage + translateUrl;
      }
      $.ajax({
        url: translateUrl,
        method: "POST",
        data: { html: response.data }
      }).done(function (data) {
        $(siteOnPageForTheTool).html(data);
        ChunkTool.init();
      });
    });
  }

})(jQuery, Drupal, drupalSettings, ATLAS);



function getATResults()
{
  if(document.querySelector(".triage-u6s51o-result-panel") != null) {
    document.getElementById("statusText").innerHTML = ATLAS.t('assessment_results_are');
    var treatmentType = document.querySelectorAll(".triage-u6s51o-recommend-type")[0].innerText.trim();
    var additionalServices = document.querySelectorAll(".triage-u6s51o-recommend-type")[1].innerText.trim();

    document.querySelector("#ATResults-TT").innerHTML = "<b> " + treatmentType + "</b>";
    document.querySelector("#ATResults-AS").innerHTML = "<b> " + additionalServices + "</b>";
  }
  else
  {
    document.getElementById("statusText").innerHTML = ATLAS.t('take_assessment');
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

function showButtonTooltip (wrapper) {
  var button = wrapper.querySelector('.triage-u6s51o-btn');
  var target = button.nextElementSibling;
  var popups = wrapper.querySelectorAll('.triage-u6s51o-definition-popup');

  if (target.hidden) {
    for (var i = 0; i < popups.length; i ++ ) {
      popups[i].hidden = true;
    }

    var hasDisabledClass = target.classList.contains('triage-u6s51o-hidden');
    if (!hasDisabledClass) {
      target.hidden = false;
      target.style.display = 'inline-block';
    }
  } else {
    target.hidden = true;
    target.style.display = 'none';
  }
}

function hideDefinition (el) {
  let popups = document.querySelectorAll('.triage-u6s51o-definition-popup');
  for (var i = 0; i < popups.length; i ++ ) {
    popups[i].hidden = true;
    popups[i].style.display = 'none';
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
