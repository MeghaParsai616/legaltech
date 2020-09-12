(function ($, Drupal) {
	//watch for add to compare
	$('.compare-modal').on('click', function(){
    var fid = $(this).data('fid');
    var loc = $(this).data('loc');
    var name = $('.facilitytitle').text();
    if(loc == 'op'){
      var fullloc = 'Outpatient program only';
    }else if(loc == 'ip'){
      var fullloc = 'Inpatient program only';
    }else if(loc == 'res'){
      var fullloc = 'Residential program only';
    }else if(loc == 'fac'){
      var fullloc = 'Facility level data';
    }
    $('#modalTable').append('<tr><td><a href="/facility/'+fid+'">'+name+'</td><td><span class="d-none">'+loc+'</span> '+fullloc+'</td><td><a class="set-session" data-fid="'+fid+'" data-loc="'+loc+'" data-action="remove"><i class="fas fa-trash text-danger"></i></a></td></tr>')
    $('#compareModal').modal('show');
    var newurl = buildCompare();
    $('.secondarynav > li:first-child a').attr('href', newurl);
    var comparecount = $('#modalTable tr').length;
    $('.secondarynav > li:first-child').append('<span class="badge badge-pill">'+comparecount+'</span>');
    if(comparecount > 0){
      $('.secondarynav > li:first-child').hide();
    }
	});

  $('#compareModal').on('click', '[data-action="remove"]', function(){
    $(this).closest('tr').remove();
    var compareurl = buildCompare();
    $('.secondarynav > li:first-child a').attr('href', compareurl);
  });

  $('.build-compare').click(function(){
    var newurl = buildCompare();
    $('.secondarynav > li:first-child a').attr('href', newurl);
    //console.log(newurl);
    window.location.href = newurl;
  });

  //add compare badge
  var comparecount = $('#modalTable tr').length;
  var compareurl = buildCompare();
  if(comparecount == 0){
    $('.secondarynav > li:first-child').hide();
  }
  $('.secondarynav > li:first-child').append('<span class="badge badge-pill">'+comparecount+'</span>');
  $('.secondarynav > li:first-child a').attr('href', compareurl);

    $(document).on('click', '.set-session', function(e) {
      console.log('inside click set session');
      e.preventDefault();
      var selectButton = $(this);
      var sbData = selectButton.data();
      var fid = sbData.fid;
      var loc = sbData.loc;
      var action = sbData.action;
      var dataSubmit = { "fid":fid, "loc":loc, "action":action };
      console.log('dataSubmit:');
      console.log(dataSubmit);
      $.ajax({
        url: '/set-compare',
        dataType: 'json',
        type: 'post',
        contentType: 'application/json',
        data: JSON.stringify(dataSubmit),
        processData: false,
        success: function(data) {
          console.log('success!');
        }
      });
    });

  function buildCompare(){
    var firstThree = $('#modalTable tr').slice(0,4);
    var params = '';
    var count = 0;
    $.each(firstThree, function(){
      var fid = $(this).find('td:first-child a').attr('href').split('/').pop();
      var loc = $(this).find('td:nth-child(2) span').text();
      params += 'fac'+count+'='+ + fid + '-' + loc + '&';
      count++;
    });
    var newurl = window.location.origin+'/compare-facilities?'+params;
    return newurl;
  }

})(jQuery, Drupal);
