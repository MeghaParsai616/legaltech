var ATLAS = ATLAS || {};

ATLAS.translations = {
  "outpatient": "Outpatient",
  "inpatient": "Inpatient",
  "residential": "Residential",
  "outpatient_program": "Outpatient program",
  "inpatient_program": "Inpatient program",
  "residential_program": "Residential program",
  "outpatient_facility": "Outpatient Treatment Only",
  "inpatient_facility": "Inpatient Treatment Only",
  "residential_facility": "Residential Treatment Only",
  "all_facility": "All Facility Treatment Types",
  "gt_translate_keys": [
    "outpatient",
    "inpatient",
    "residential",
    "outpatient_program",
    "inpatient_program",
    "residential_program",
    "outpatient_facility",
    "inpatient_facility",
    "residential_facility",
    "all_facility",
  ]
};

(function ($, Drupal, ATLAS) {
  var getCurrentLanguage = function () {
    return document.getElementsByTagName('html')[0].getAttribute('lang');
  };

  var getLanguagePrefix = function () {
    return getCurrentLanguage() !== 'en' ? '/' + getCurrentLanguage() : '';
  };

  var translate = function(str_key) {
    return ATLAS.translations[str_key];
  };

  ATLAS.currentLanguage = getCurrentLanguage();
  ATLAS.languagePrefix = getLanguagePrefix();
  ATLAS.t = translate;

  //keep track of browser width
  var phone = true;
  var mq = window.matchMedia('(max-width: 768px)');
  mq.addListener(widthChange);
  widthChange(mq);

  /*on load, make sure we're up to date with the session */
  var get = JSON.parse(localStorage.getItem('session_facilities'));
  //update modal
  updateCompareModal(get);
  //update compare link
  updateCompareLink(get);
  //handle tags on search page if needed
  if($('#selectedCompare').length){
    updateSearchTags(get);
  }
  //handle facility page button if needed
  if($('#addToCompare').length){
    handleFacilityButton(get);
  }

  //update return to search link
  var currSearch = localStorage.getItem('atlas_search');
  $('.return-search').attr('href',currSearch);


  /* Sessions for Compare */
  $(document).on('click', '.set-session', function(e) {
    e.preventDefault();
    var selectButton = $(this);
    setSession(selectButton,'no');
  });//end on click set-session

  function setSession(selectButton,reload){
    var sbData = selectButton.data();
    var fid = sbData.fid;
    var alias = sbData.alias;
    var loc = sbData.loc;
    var action = sbData.action;
    var get = JSON.parse(localStorage.getItem('session_facilities'));
    if(action == 'add' || action == 'choose'){
      var active = determineActive(get,loc,action);
    }
    var dataSubmit = { "fid":fid, "loc":loc, "action":action, "active":active, "alias": alias };
    sendAjax(dataSubmit,reload);
  }

  function sendAjax(dataSubmit,reload){
    $.ajax({
      url: '/set-compare',
      dataType: 'json',
      type: 'post',
      contentType: 'application/json',
      data: JSON.stringify(dataSubmit),
      processData: false,
      error: function(xhr, status, error) {
        console.log(xhr.responseText);
        console.log(status);
        console.log(error);
      },
      success: function(data) {
        var sessionData = JSON.parse(data);
        localStorage.setItem('session_facilities', JSON.stringify(sessionData));
        processSetSession(reload);
      }
    });//end ajax
  }

  function processSetSession(reload) {
    var get = JSON.parse(localStorage.getItem('session_facilities'));
    //update modal
    if(reload == 'yes'){
      var link = buildCompareLink(get);
      window.location.href = link;
    }
    updateCompareModal(get);

    //update compare link
    updateCompareLink(get);

    //handle tags on search page if needed
    if($('#selectedCompare').length){
      updateSearchTags(get);
    }
    //handle facility page button
    if($('#addToCompare').length){
      handleFacilityButton(get);
    }
  }

  function updateCompareModal(data){
    $('#modalTable tbody').empty();
    $('#modalTable').hide();
    $('#nofacils').show();
    $('#loc-selection').hide();
    $('#loc-selection fieldset').empty();
    if(data != null && data.length > 0){
      //go through the items
      for(var i = 0, len = data.length; i < len; ++i) {
        var fid = data[i].fid;
        var alias = data[i].alias;
        var loc = data[i].loc;
        var name = data[i].name;
        var active = data[i].actve;
        //assign human-readable data label
        if(loc == 'op'){
          var fullloc = ATLAS.t('outpatient_facility');
        }else if(loc == 'ip'){
          var fullloc = ATLAS.t('inpatient_facility');
        }else if(loc == 'res'){
          var fullloc = ATLAS.t('residential_facility');
        }else if(loc == 'fac'){
          var fullloc = ATLAS.t('all_facility');
        }
        //build and add the row
        $('#modalTable tbody').append('<tr><td><div class="custom-control custom-checkbox"><input type="checkbox" class="custom-control-input" id="active-'+fid+'-'+loc+'"><label class="custom-control-label" for="active-'+fid+'-'+loc+'"></label></div></td><td><a href="'+alias+'" target="_blank">'+name+'</td><td><span class="d-none">'+loc+'</span> '+fullloc+'</td><td><a class="set-session" data-fid="'+fid+'" data-loc="'+loc+'" data-action="remove"><i class="fas fa-trash text-danger"></i></a></td></tr>');
      }//end loop over elements
      $('#nofacils').hide();
      manageCheckboxes(data);
      $('#modalTable').show();
    }//end check for facilities
  }//end updateCompareModal

  function updateCompareLink(data){
    if(data != null && data.length > 0){
      //first, build the link
      var link = buildCompareLink(data);
      //now stick it in and make sure the links are visible
      $('.compare-link').attr('href', link).show();
      $('.secondarynav .compare-modal').show();
      //update badge number
      $('.secondarynav .badge').text(data.length);
    }else{
      //put no link just in case and hide them
      $('.compare-link').attr('href', '#').hide();
      $('.secondarynav .compare-modal').hide();
      //update badge number
      $('.secondarynav .badge').text('');
    }
  }//end updateCompareLink

  function buildCompareLink(data){
    var baseurl = window.location.origin + ATLAS.languagePrefix + '/compare-facilities?';
    var params = '';
    //go over them but we're only gonna do the checked ones
    var count = 0;
    for(var i = 0, len = data.length; i < len; ++i) {
      var fid = data[i].fid;
      var loc = data[i].loc;
      var active = data[i].active;
      if(active == 'yes' && count < 3){
        params += 'fac'+count+'='+fid+'-'+loc;
        if(count < 2){
          params += '&';
        }
        count++;
      }
    }//end for each of the first three facilities

    return baseurl+params;
  }//end buildCompareLink

  //handle search page tags
  function updateSearchTags(data){
    //empty the container
    $('.compare-tags').empty();
    //take off any pins
    $('.tocompare').removeClass('tocompare');
    //reset the buttons
    $('#search-results .compare-modal').show();
    if(data != null && data.length > 0){
      //go through the items
      for(var i = 0, len = data.length; i < len; ++i) {
        var fid = data[i].fid;
        var loc = data[i].loc;
        var name = data[i].name;
        //assign human-readable data label
        var fullloc = '';
        if(loc == 'op'){
          fullloc = Atlas.t('outpatient');
        }else if(loc == 'ip'){
          fullloc = Atlas.t('inpatient');
        }else if(loc == 'res'){
          fullloc = Atlas.t('residential');
        }
        //build and add the tag
        if(fullloc != ''){
          $('.compare-tags').append('<div class="btn btn-secondary text-left set-session" title="click to remove" data-fid="'+fid+'" data-loc="'+loc+'" data-action="remove"><span class="small"><span>'+name+' ('+fullloc+') <i class="fas fa-times"></i></span></span></div>');
        }else{
          $('.compare-tags').append('<div class="btn btn-secondary text-left set-session" title="click to remove" data-fid="'+fid+'" data-loc="'+loc+'" data-action="remove"><span class="small"><span>'+name+' <i class="fas fa-times"></i></span></span></div>');
        }
        //add the pin if it's on this page and change the button text
        $.each($('#search-results .compare-modal'), function(){
          var currFid = $(this).data('fid');
          if(currFid == fid){
            //found a match; put the pin on
            $(this).closest('.search-item').addClass('tocompare');
            //update button
            $(this).hide();
          }
        });//end each facility name
      }//end loop over elements
    }else{
      //add the no selections message
      $('.compare-tags').append('<div class="btn btn-secondary placeholder"><span class="small"><span>You have not yet added facilities to Compare. Select facilities below using the Add to Compare button.</span></span></div>');
    }//end check for facilities
  }//end updateSearchTags

  function handleFacilityButton(data){
    //check if this facility is on the list
    var thisFid = $('#addToCompare').data('fid');
    $('#addToCompare').show();
    if(data != null && data.length > 0){
      //go through the items
      for(var i = 0, len = data.length; i < len; ++i) {
        var fid = data[i].fid;
        if(fid == thisFid){
          $('#addToCompare').hide();
        }
      }
    }
  }//end handleFacilityButton

  //handle checking modal checkboxes
  function manageCheckboxes(data){
    for(var i = 0, len = data.length; i < len; ++i){
      var fid = data[i].fid;
      var loc = data[i].loc;
      var active = data[i].active;
      if(active == 'yes'){
        $('#compareModal #active-'+fid+'-'+loc).prop('checked',true);
      }
    }
    enforceMax();
  }//end manageCheckboxes

  //make sure only three (or two) are selected
  function enforceMax(){
    //set up our max number selectable
    var max = 2;
    if(phone == false){
      max = 3;
    }
    //check how many selected checkboxes
    var selected = $('#compareModal [type="checkbox"]:checked').length;
    if(selected >= max){
      //they already have the max, disable the others
      $('#compareModal [type="checkbox"]:not(:checked)').each(function(){
        $(this).prop('disabled', true);
      });//end each unchecked checkbox
    }else{
      //less than the max selected; make sure they are all enabled
      $('#compareModal [type="checkbox"]').each(function(){
        $(this).prop('disabled', false);
      });
    }
  }//end enforceMax

  function determineActive(data,loc,action){
    var active = 'no';
    var numNew = ((loc.match(/&/g) || []).length) + 1;
    if(data != null && data.length > 0){
      //how many are already checked?
      var selected = 0;
      for(var i = 0, len = data.length; i < len; ++i) {
        if(data[i].active == 'yes'){
          selected++;
        }
      }//end each facility item
      //how many can we have?
      var max = 0;
      if(phone == true){
        max = 2;
      }else{
        max = 3;
      }
      var avail = max - selected;
      if(numNew > 1){
        if(numNew <= avail){
          var active ='yes';
        }else{
          if(numNew == 3){
            if(avail == 2){
              var active = 'yes&yes&no';
            }else{
              var active = 'yes&no&no';
            }
          }else{
            if(avail == 1){
              var active = 'yes&no';
            }
          }
        }//end if numNew < avail
      }else{
        if(avail > 0){
          var active = 'yes';
        }else{
          var active = 'no';
        }
      }
    }else{
      if(phone == false){
        var active = 'yes';
      }else{
        if(numNew > 2){
          var active = 'yes&yes&no';
        }else{
          var active = 'yes';
        }
      }
    }
    return active;
  }//end determineActive


  //handle removal from compare modal table via remove button
  $('#compareModal').on('click', '[data-action="remove"]', function(){
    //remove the row
    $(this).closest('tr').remove();
    //was it the last one?
    if($('#modalTable tr').length == 0){
      $('#modalTable').hide();
      $('#nofacils').show();
    }
  });

  //handle update from compare modal table via checkbox
  $('#modalTable').on('change', '[type="checkbox"]', function(){
    if($(this).is(':checked')){
      var active = 'yes';
    }else{
      var active = 'no';
    }
    var action = 'update';
    var $temp = $(this).closest('tr').find('.set-session');
    var fid = $temp.data('fid');
    var loc = $temp.data('loc');
    var dataSubmit = { "fid":fid, "loc":loc, "action":action, "active":active };
    sendAjax(dataSubmit,'no');
  });//end modal checkbox change


  //handle removal from compare page
  $('#compareremoval [data-action="remove"]').click(function(e){
    e.preventDefault();
    var selectButton = $(this);
    setSession(selectButton,'yes');
  });

	//watch for add to compare
	$('.compare-modal').on('click', function(e){
    e.preventDefault();
    $('#loc-selection').hide();
    $('#loc-selection fieldset').empty();
    $('.modal-footer .compare-link').show();
    //do we need to make a loc choice?
    if($(this).data('action') == 'choose'){
      //fill in the radios
      var locstring = $(this).data('loc');
      if(locstring.indexOf(Atlas.t('inpatient')) !== -1){
        $('#loc-selection fieldset').append('<div class="custom-control custom-checkbox"><input type="checkbox" id="ip" name="locchoice" class="custom-control-input"><label class="custom-control-label" for="ip">' + Atlas.t('inpatient_program') + '</label></div>');
      }
      if(locstring.indexOf(Atlas.t('outpatient')) !== -1){
        $('#loc-selection fieldset').append('<div class="custom-control custom-checkbox"><input type="checkbox" id="op" name="locchoice" class="custom-control-input"><label class="custom-control-label" for="op">' + Atlas.t('outpatient_program') + '</label></div>');
      }
      if(locstring.indexOf(Atlas.t('residential')) !== -1){
        $('#loc-selection fieldset').append('<div class="custom-control custom-checkbox"><input type="checkbox" id="res" name="locchoice" class="custom-control-input"><label class="custom-control-label" for="res">' + Atlas.t('residential_program') + '</label></div>');
      }
      //put the fid in
      $('#loc-selection button').data('fid',$(this).data('fid'));
      //show the choice section and hide the Go To Compare button
      $('#loc-selection').show();
      $('.modal-footer .compare-link').hide();
    }//end if action is choose
    $('#compareModal').modal('show');
	});

  //handle loc choice
  $('#loc-selection').on('click', 'input', function(){
    var last = ($('[name="locchoice"]:checked').length) - 1;
    var loc = '';
    $.each($('[name="locchoice"]:checked'), function(i, val){
      loc += $(this).attr('id');
      if(i != last){
        loc += '&';
      }
    });
    //update button
    $('#loc-selection button').data('loc',loc);
  });//end on select loc

  //handle add loc choice
  $('#loc-selection button').click(function(){
    //show the Go to Compare button again
    $('.modal-footer .compare-link').show();
  });


  function widthChange(mq){
    if (mq.matches) {
      phone = true;
    } else {
      phone = false;
    }
    //console.log('value of phone is '+phone);
  }//end widthChange

})(jQuery, Drupal, ATLAS);
