(function ($) {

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

    $('#compareremoval [data-action="remove"]').click(function(){
        $(this).closest('.comparecol').remove();
        var remaining = $('#compareremoval .comparecol:not(.d-none)');
        var params = '';
        var count = 0;
        $.each(remaining, function(){
          var fid = $(this).find('a').data('fid');
          var loc = $(this).find('a').data('loc');
          params += 'fac'+count+'='+ fid + '-' + loc + '&';
          count++;
        });
        manageCompareLink();
        var newurl = window.location.origin+'/compare-facilities?'+params;
        //console.log(newurl);
        window.location.href = newurl;
    });//end click remove

    function manageCompareLink(){
        var comparecount = $('#modalTable tr').length;
        if(comparecount == 0){
          $('.secondarynav > li:first-child').hide();
        }else{
          $('.secondarynav > li:first-child').show();
        }
        if($('.secondarynav .badge-pill').length){
          $('.secondarynav .badge-pill').text(comparecount);
        }else{
          $('.secondarynav > li:first-child').append('<span class="badge badge-pill">'+comparecount+'</span>');
        }
        var compareurl = buildCompare();
        $('.secondarynav > li:first-child a').attr('href', compareurl);
      }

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
    
    /*
    console.log('$(window).width()', $(window).width())
	//still need responsive actions so window resize doesn't result in both sticky
    if ($(window).width() < 768) {
        var Mobilesticky = new Waypoint.Sticky({
                //			console.log("sticking")
                element: $('.mobiletostick'),
                offset: 108
            })
            //  console.log($('#endqualitymeasures').scrollTop)
        var waypoint2 = $('#endqualitymeasures').waypoint(function(direction) {
            console.log('Direction: ' + direction)
            if (direction == 'down') {
                $('.mobiletostick').removeClass('stuck')
            } else {
                $('.mobiletostick').addClass('stuck')
            }
        }, {
            offset: '-95%'
        })
    } else {
        var desktopsticky = new Waypoint.Sticky({
                //			console.log("sticking")
                element: $('.desktoptostick'),
                offset: 108
            })
            //  console.log($('#endqualitymeasures').scrollTop)
        var waypoint2 = $('#endqualitymeasures').waypoint(function(direction) {
            console.log('Direction: ' + direction)
            if (direction == 'down') {
                $('.desktoptostick').removeClass('stuck')
            } else {
                $('.desktoptostick').addClass('stuck')
            }
        }, {
            offset: '-95%'
        })
    }
    */
}(jQuery));