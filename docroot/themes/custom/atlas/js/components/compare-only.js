(function ($) {

    /* Tooltip Things */
    $('.infodot').tooltip({
        trigger: 'click',
        placement: 'auto'
    });
    $('.infodot').on('show.bs.tooltip', function(){
        //only show one tooltip at a time
        $('.infodot').not(this).tooltip('hide');
    });

    //allow dismissal when clicking outside the tooltip
    $(document).on('click', function(e){
        var testClass = $(e.target).attr('class');
        if((!$(e.target).hasClass('fa-info-circle')) && ($(e.target).closest('.tooltip-inner').length < 1)){
            $('.infodot').tooltip('hide');
        }
    });//end on click document

    /* Sticky Headers for Signs of High-quality Care */
    //find where the header stuff ends since the Drupal menu may be present or not
    var start = $('header').outerHeight(true);
    if($('#toolbar-bar').length){
        if($('#toolbar-item-administration-tray').length){
            var drupalbars = $('#toolbar-bar').outerHeight(true) + $('#toolbar-item-administration-tray').outerHeight(true);
        }else{
            var drupalbars = $('#toolbar-bar').outerHeight(true);
        }
        start += drupalbars;
    }

    if($('.desktoptostick').length){
        var desktopsticky = new Waypoint.Sticky({
            element: $('.desktoptostick'),
            offset: start
        });
        //console.log($('#endqualitymeasures').scrollTop)
        var waypoint2 = $("#endqualitymeasures").waypoint(function(direction) {
            //console.log("Direction: " + direction);
            if (direction == "down") {
                $(".desktoptostick").removeClass("stuck");
            } else {
                $(".desktoptostick").addClass("stuck");
            }
        }, {
              offset: 300,
            }
        );

        $('[id^=qualityCare] .collapse, .linearGradBottom .collapse').on('hidden.bs.collapse shown.bs.collapse', function () {
            Waypoint.refreshAll();
        });//end collapse shown/hidden
    }

}(jQuery));