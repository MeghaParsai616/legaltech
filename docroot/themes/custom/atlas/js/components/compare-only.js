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
        var newurl = window.location.origin+'/compare-facilities?'+params;
        //console.log(newurl);
        window.location.href = newurl;
    });//end click remove
    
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