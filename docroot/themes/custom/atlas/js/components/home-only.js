(function( $ ) {

 "use strict";

  $(document).ready(function(){
    //init insurance typeahead
    $('#edit-insurance').combobox({bsVersion: '4'});

    //handle search button
    $('#homeSearch').click(function(){
      var extraParams = buildParams();
      //get location stuff
      var location = $('#homeLocation').val().trim();
      var distance = $('#homeSelectDist').val();
      var builtURL = window.location.origin+'/facility-search?';
      if(location != ''){
        builtURL = builtURL+'latlon[distance][from]='+distance+'&latlon[value]='+location+'&f[0]=at:1'+extraParams;
      }else{
        builtURL = builtURL+'f[0]=at:1'+extraParams;
      }
      var encodedURL = encodeURI(builtURL);
      //console.log('built: '+builtURL+', encoded: '+encodedURL);
      window.location.href = encodedURL;
    });//end click homeSearch

    //slow down quotes carousel
    $('.carousel').carousel({
      interval: 10000
    });

  });

  Drupal.behaviors.tooltips = {
    attach: function (context, settings) {
      console.log("ENTRA");

      $('.infodot').tooltip({
        trigger: 'click'
      });
      $('.infodot').on('show.bs.tooltip', function () {
        //only show one tooltip at a time
        $('.tooltip').not(this).hide();
      });
    }
  }


  //allow dismissal when clicking outside the tooltip
  $(document).on('click', function(e){
    var testClass = $(e.target).attr('class');
    if((!$(e.target).hasClass('fa-info-circle')) && ($(e.target).closest('.tooltip-inner').length < 1)){
      $('.infodot').tooltip('hide');
    }
  });//end on click document


  function buildParams(){
    var builtParams = '';
    var params = [];
    /*$('input[name="sf"]:checked').each(function() {
       params.push('sf:'+this.value);
    });*/
    var pi = $('.combobox-selected > input').val();
    if(pi != null){
      params.push('pi:'+pi);
    }
    if(params.length){
      for (var i = 0; i < params.length; i++) {
        var inc = i+1;
        builtParams = builtParams+'&f['+inc+']='+params[i];
      }
    }
    //console.log('builtParams = '+builtParams);
    return builtParams;
  }//end buildParams

}( window.jQuery ));
