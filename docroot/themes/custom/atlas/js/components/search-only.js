(function( $ ) {

 "use strict";

  $(document).ready(function(){
    //handle expand/collapse filters
    $('#showall').click(function(){
      $('#searchAccordion .collapse').collapse('show');
    });
    $('#hideall').click(function(){
      $('#searchAccordion .collapse').collapse('hide');
    })

  });

  $('.infodot').tooltip({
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

}( window.jQuery ));