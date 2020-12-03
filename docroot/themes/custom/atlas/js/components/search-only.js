(function( $ ) {

 "use strict";

  $(document).ready(function(){
    //handle expand/collapse filters
    $('#showall').click(function(){
      $('#searchAccordion .collapse').collapse('show');
    });
    $('#hideall').click(function(){
      $('#searchAccordion .collapse').collapse('hide');
    });

    $('.path-facility-search #expandSearch').click(function(){
      $('.path-facility-search .hide-show-toggle').toggleClass('hide');
    });

  });


  //$('label[for="at-1"]').append('<a class="infodot" data-toggle="tooltip" data-html="true" title="" data-original-title="<button type=\'button\' class=\'close\' data-dismiss=\'modal\' aria-label=\'Close\'><span aria-hidden=\'true\'>×</span></button>This filters the list of addiction treatment facilities to only include those that submitted validated quality data to ATLAS. To view all addiction treatment facilities, please uncheck this filter."><i class="fa fa-info-circle" aria-hidden="true"></i></a>');

  $('#searchAccordion').tooltip({
    selector: '.infodot',
    trigger: 'click'
  });
  $('.infodot').on('show.bs.tooltip', function(){
    //only show one tooltip at a time
    $('.tooltip').not(this).hide();
  });

  //allow dismissal when clicking outside the tooltip
  $(document).on('click', function(e){
    var testClass = $(e.target).attr('class');
    if((!$(e.target).hasClass('fa-info-circle')) && ($(e.target).closest('.tooltip-inner').length < 1)){
      $('.infodot').tooltip('hide');
    }
  });//end on click document

  //keep a record of their search
  var currSearch = window.location.href;
  localStorage.setItem('atlas_search', currSearch);
  $('#compareModal .modal-footer .btn-success').attr('href',currSearch);

}( window.jQuery ));