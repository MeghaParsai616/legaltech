/**
 * @file Appriss quiz behavior JS.
 */

(function ($, Drupal) {
  Drupal.behaviors.apprissBehavior = {
    attach: function (context, settings) {

      var appriss = context.querySelector('#appriss_canvas');
      if (appriss) {
        // This MutationObserver will monitor the div we're using to
        // contain the form and the result. We can't hijack their validation
        // and we can't just make the switch on form submit, so we have to
        // look for an indicator of the successful HTML being added to the DOM.
        var observer = new MutationObserver(function(mutations) {
          mutations.forEach(function(mutation) {
            var $form = $(mutation.target);
            var step = $('.triage-u6s51o-form-chunk.current').attr('data-chunk');
            console.log(step);
            if (step != undefined) {
              if (step == 0) {
                formReset();
              }
              $('.triage-u6s51o-form-chunk').each(function() {
                stepObserver.observe($(this)[0], { attributes: true });
              })
            } else {
              formCompleted();
            }
          })
        });

        //Mutation observer for class changes that determine which step of the survey we are on
        var stepObserver = new MutationObserver(function(mutations) {
          mutations.forEach(function(mutation) {
            if (mutation.attributeName == 'class') {
              if (mutation.target.classList.contains('current')) {
                currentStep = mutation.target.attributes['data-chunk'].value;
                formStep(currentStep);
              }
            }
          });
        })

        // Config for MutationObserver
        var config = {
          attributes: true,
          childList: true,
          characterData: true
        };

        //Variable to keep track of the current step of the survey
        var currentStep = -1;

        observer.observe($("#appriss_canvas")[0], config);
      }

      //Non-survey blocks displayed before and after survey is complete
      var $preassessmentTitle = $('.title-banner', context).first();
      var $postassessmentTitle = $('.title-banner', context).last();
      var $postassessmentList = $('.atna-ordered-list-ctas', context);
      var $postassessmentWYSIWYG = $('.atna-body-wysiwyg', context);

      function generatePDF() {
        var pageBreak = '<div style="page-break-after: always;"></div>';
        var pageHeader = '<div style="height: 100px"><h3 style="float: left; width: 60%;">Addiction Treatment Needs Assessment</h3><img style="width:40%;"src="/modules/custom/atlas_atna/assets/images/atna-three-partner-logos_sm.jpg" /></div>';
        var quizResults = $(".triage-u6s51o-result-panel-body").first().html();
        var quizAnswers = $(".triage-u6s51o-result-response").first().html();
        var findProvider = $("#appriss_find_provider_instructions").html();
        var askProviders = $("#appriss_questions_to_providers").html();
        var levelsOfCare = $("#appriss_treatment_needs_assessment").html();

        var style = document.createElement("style");
        /*jshint multistr: true */
        style.textContent = "\
#pdfResults h3 {\
  font-family: museo-sans,MuseoSans500,Helvetica,Arial,sans-serif;\
  font-style: normal;\
  font-weight: 700;\
  color: #000;\
  font-size: 1rem;\
  line-height: 2rem;\
}\
#pdfResults p,\
#pdfResults div,\
#pdfResults h4,\
#pdfResults li {\
  color: #000;\
  font-size: 12px;\
  font-weight: 300;\
  line-height: 1rem;\
}\
#pdfResults h4 {\
  margin: 1.33em 0;\
  font-weight: bold;\
}\
#pdfResults p strong {\
  font-weight: bold;\
}\
#pdfResults a {\
  color: #269184;\
}\
#pdfResults table {\
  width: 100%;\
  border-top: 1px solid #999;\
}\
#pdfResults table tr {\
  border-top: 1px solid #999;\
}\
#pdfResults table td {\
  padding: 1.25em;\
}\
";

        var htmlPDF = document.createElement("div");
        htmlPDF.setAttribute('id', 'pdfResults');
        htmlPDF.classList.add('atna');
        htmlPDF.classList.add('survey');
        htmlPDF.style.fontSize = '12px';

        htmlPDF.prepend(style);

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

        var output = html2pdf()
          .from(htmlPDF)
          .set(opt)
          .toPdf()
          .save();

        $('#find-treatment').show();
      }

      //Handle events for each step of the form (ex. GA event to track form completion)
      function formStep(step) {
        console.log("On form step: ", step);
        switch (step) {
          case '0':
            formReset();
            break;
          case '1':
            // ga('send', {
            //   hitType: 'event',
            //   eventCategory: 'ATNA Form Progress',
            //   eventAction: 'Question 2-3'
            // });
            break;
          case '2':
            // ga('send', {
            //   hitType: 'event',
            //   eventCategory: 'ATNA Form Progress',
            //   eventAction: 'Question 4'
            // });
            break;
          case '3':
            // ga('send', {
            //   hitType: 'event',
            //   eventCategory: 'ATNA Form Progress',
            //   eventAction: 'Question 5'
            // });
            break;
          case '4':
            // ga('send', {
            //   hitType: 'event',
            //   eventCategory: 'ATNA Form Progress',
            //   eventAction: 'Question 6'
            // });
            break;
          case '5':
            // ga('send', {
            //   hitType: 'event',
            //   eventCategory: 'ATNA Form Progress',
            //   eventAction: 'Question 7'
            // });
            break;
          case '6':
            // ga('send', {
            //   hitType: 'event',
            //   eventCategory: 'ATNA Form Progress',
            //   eventAction: 'Question 8'
            // });
            break;
          case '7':
            // ga('send', {
            //   hitType: 'event',
            //   eventCategory: 'ATNA Form Progress',
            //   eventAction: 'Question 9'
            // });
            break;
          case '8':
            // ga('send', {
            //   hitType: 'event',
            //   eventCategory: 'ATNA Form Progress',
            //   eventAction: 'Questions 10-13'
            // });
            break;
          default:
            $('.third-person').removeClass('survey-in-progress');
            break;

        }
      }

      function formResults() {
        //Treatment Types
        const treatmentTypesMarkup = $('.triage-u6s51o-result-panel-body > table > tbody > tr:nth-child(1) > td:nth-child(2) > .triage-u6s51o-recommend-type');
        var queryParameters = [];
        treatmentTypesMarkup[0].childNodes.forEach(function(node) {
          if (node.nodeName == "#text") {
            const treatmentType = node.data.trim();
            switch (treatmentType) {
              case 'Outpatient Treatment':
                queryParameters.push('tt:1922');
                break;
              case 'Outpatient Services':
                queryParameters.push('tt:1922');
                break;
              case 'Intensive Outpatient Treatment':
                queryParameters.push('tt:1923');
                break;
              case 'Intensive Outpatient':
                queryParameters.push('tt:1923');
                break;
              case 'Hospital Inpatient Treatment':
                queryParameters.push('tt:1924');
                break;
              case 'Residential Treatment':
                queryParameters.push('tt:1925');
                break;
              default:
                break;
            }
          }
        });

        //Additional Services
        const additionalServicesMarkup = $('.triage-u6s51o-result-panel-body > table > tbody > tr:nth-child(2) > td:nth-child(2) > .triage-u6s51o-recommend-type');
        additionalServicesMarkup[0].childNodes.forEach(function(node) {
          if (node.nodeName == "#text") {
            const additionalService = node.data.trim();
            switch (additionalService) {
              case 'Mental Health Treatment':
                queryParameters.push('cc:2214');
                break;
              case 'Medications for Opioid Use Disorder':
                queryParameters.push('mo:2216');
                break;
              case 'Physical Health Needs Integrated':
                queryParameters.push('cc:2215');
                break;
              default:
                break;
            }
          }
        });

        //Query Parameters
        var queryString = 'at:1,';
        for (var i = 0; i < queryParameters.length; i++) {
          queryString += queryParameters[i]+',';
        }
        queryString = queryString.substring(0, queryString.length - 1);
        $('input[name=search_by_extra_filters]').val(queryString);
        console.log($('input[name=search_by_extra_filters]').val());

        $('.atna-form').css({
          display: 'flex'
        })
      }

      //Callback when the survey is completed
      function formCompleted() {
        console.log("formcomplete");

        $('#edit-actions-submit').on('click', function() {
          $('#findTreatmentH2, .atna.survey .atna-survey footer').hide();
          $('body').addClass('atna-form--address-submitted');
        })

        $('h1').text('Assessment Results');
        $(window).scrollTop(0);

        var typeCheck = document.querySelectorAll('.triage-u6s51o-recommend-type')[0].innerText.toLowerCase().trim();
        if (typeCheck.indexOf('early') === -1 ) {
          $('.triage-u6s51o-result-panel-body').first().append('<div class="mt-3 text-center"><button id="find-treatment" class="btn btn-success btn-lg">' + ATLAS.t('find_treatment_now') + '</button></div>');
        }

        var atnaHeader = $('#atnaHeader');
        atnaHeader.show();
        if (!$('#atna-print-button').length) atnaHeader.append('<button id="atna-print-button" class="atna-survey--print-button" data-category="ATNA Results" data-action="Print Results">Save Results</button>');
        $('#atna-print-button').on('click', function() {
          $('#find-treatment').hide();
          generatePDF();
          // ga('send', {
          //   hitType: 'event',
          //   eventCategory: 'ATNA Form',
          //   eventAction: 'Save Results',
          //   eventLabel: 'ATNA Results'
          // });
        })

        $(".preassessment").hide();
        $(".postassessment").show();
        $preassessmentTitle.hide();
        $postassessmentTitle.show();
        $postassessmentList.show();
        $postassessmentWYSIWYG.show();

        $('.triage-u6s51o-modal-body b').each(function() {
          var text = $(this).text();
          if (text.indexOf('–') > 0) {
            var split = text.split(' – ');
            $(this).html(split[1] + ' – <span>' + split[0] + '</span>');
          }
        });

        formResults();
      }//end formCompleted

      $('#appriss_canvas').on('click', '#find-treatment', function(e){
        showFind(e);
      });

      $('#findTreatmentBtn').click(function() {
        var extraParams = buildParams();
        //get location stuff
        var tloc = $('#treatmentLocation').val().trim();
        var tdist = $('#treatmentDistance').val();
        var builtURL = window.location.protocol + '//' + window.location.host + '/';
        console.log(window.location.pathname);
        if (window.location.pathname.indexOf('es/') !== -1) {
          builtURL += 'es/';
        } else {
          console.log('DEBUG: Not Spanish');
          console.log('Would be: ' + builtURL + 'es/');
        }
        builtURL += 'facility-search?';
        console.log(builtURL);
        //var builtURL = 'https://atlasdev.prod.acquia-sites.com/facility-search?';
        if (tloc !== '') {
          builtURL = builtURL + 'latlon[distance][from]=' + tdist + '&latlon[value]=' + tloc + '&f[0]=at:1' + extraParams;
        } else {
          builtURL = builtURL + 'f[0]=at:1' + extraParams;
        }
        var encodedURL = encodeURI(builtURL);
        //console.log('built: '+builtURL+', encoded: '+encodedURL);
        window.location.href = encodedURL;
        //window.location.replace(encodedURL);
      });
      //end on findTreatment click

      function buildParams() {
        var allTypes = document.querySelectorAll('.triage-u6s51o-recommend-type')[0].innerText.toLowerCase().trim();
        var tType = allTypes.split('\n');
        var other = document.querySelectorAll('.triage-u6s51o-recommend-type')[1].innerText.toLowerCase().trim();
        var builtParams = '';
        var params = [];
        //console.log('tType: '+tType);
        //console.log('other: '+other);
        if ($.inArray('residential treatment', tType) !== -1) {
          params.push('tt:1925');
        }
        if (($.inArray('outpatient treatment', tType) !== -1) || ($.inArray('outpatient services', tType) !== -1)) {
          params.push('tt:1922');
        }
        if (($.inArray('intensive outpatient', tType) !== -1) || ($.inArray('intensive outpatient treatment', tType) !== -1)) {
          params.push('tt:1923');
        }
        if ($.inArray('hospital inpatient treatment', tType) !== -1) {
          params.push('tt:1924');
        }
        if (other.indexOf('mental health monitoring') !== -1 || other.indexOf('mental health treatment') !== -1) {
          params.push('cc:2214');
        }
        if (other.indexOf('physical health monitoring') !== -1 || other.indexOf('physical health treatment') !== -1) {
          params.push('cc:2215');
        }
        if (other.indexOf('medications for opioid use disorder') !== -1) {
          params.push('mo:2216');
        }
        if (other.indexOf('medications for alcohol use disorder') !== -1) {
          params.push('ma:2221');
        }

        for (var i = 0; i < params.length; i++) {
          var inc = i + 1;
          builtParams = builtParams + '&f[' + inc + ']=' + params[i];
        }
        //console.log('builtParams = '+builtParams);
        return builtParams;
      }
      //end buildParams

      //Callback when survey is restarted
      function formReset() {
        console.log("formreset");
        renderTheTool(document.getElementById('appriss_canvas'));

        $('#triage-u6s51o-back-btn, #triage-u6s51o-next-btn').on('click', function() {
          $([document.documentElement, document.body]).animate({
            //scrollTop: $('#triage-u6s51o-form').offset().top
          });
        });

        $('#triage-u6s51o-form').addClass('survey-in-progress');

        window.ChunkTool.setUseCustomSelectValidation(true);

        $('select.triage-u6s51o-multi-select').on('change', function(e) {
          var selectedEl = Array.from(document.querySelectorAll('select.triage-u6s51o-multi-select option'));
          selectedEl = selectedEl.filter(function(option) {
            if (option.selected === true) return option;
          });

          console.log(selectedEl);

          window.ChunkTool.setNumOptionsChecked(selectedEl.length);
        })

        $(".preassessment").show();
        $(".postassessment").hide();
        $preassessmentTitle.show();
        $postassessmentTitle.hide();
        $postassessmentList.hide();
        $postassessmentWYSIWYG.hide();

        // function check_ga() {
        //   if (typeof ga === 'function') {
        //     console.log('Loaded :'+ ga);
        //     ga('create', 'UA-37548047-3', 'auto');
        //     ga('send', {
        //       hitType: 'event',
        //       eventCategory: 'ATNA Form Progress',
        //       eventAction: 'Question 1'
        //     });
        //   } else {
        //     console.log('Not loaded');
        //     //setTimeout(check_ga,500);
        //   }
        // }
        // check_ga();

        var formContainer = document.getElementById('triage-u6s51o-form');
        var nextBtn = document.getElementById('triage-u6s51o-next-btn');
        var firstQuestion = document.querySelector('.triage-u6s51o-form-chunk[data-chunk="0"]');

        if (firstQuestion.style.display === 'block') {
          console.log('true');
          formContainer.classList.add('triage-u6s51o-form__start');
        }

        nextBtn.addEventListener('click', function() {
          if (firstQuestion.style.display === 'none') formContainer.classList.remove('triage-u6s51o-form__start');
        })

        $(".triage-u6s51o-multi-select").select2({
          placeholder: "Substances"
        });

        $(".triage-u6s51o-multi-select").on('select2:select', function(e) {
          console.log('selected');
          substanceChange(this);
        })

        $("#edit-search-by-state").select2({
          placeholder: "None"
        });
      }

      function renderTheTool(siteOnPageForTheTool) {
        var sJWT = drupalSettings.jwt;
        AssessmentTool.setCanvas(siteOnPageForTheTool);
        AssessmentTool.setApiToken(sJWT);
        AssessmentTool.render('s');
        // Once we get the assessment form, we send it to
        // the assessment/translate for translation.
        AssessmentTool.setRenderCallback((response) => {
          var translateUrl = '/atna/translateResult';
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
          var translateUrl = '/atna/translateResult';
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

    }
  };
})(jQuery, Drupal);

function showFind(e) {
  var findModal  = document.getElementsByClassName('treatment-modal');
  findModal[0].hidden = false;
  document.body.classList.add("modal-open");
}

function hideFind(e) {
  var findModal  = document.getElementsByClassName('treatment-modal');
  findModal[0].hidden = true;
  document.body.classList.remove("modal-open");
}
