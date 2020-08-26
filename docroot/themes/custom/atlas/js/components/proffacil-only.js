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

	//select the first tab on load.
	$('.facInfoheader .careleveltab:first-child').addClass('active');
	var firstPanel = $('.facInfoheader .careleveltab:first-child').attr('href');
	$(firstPanel).tab('show');

	//handle special groups expander
	if($('.groupsserved').length){
		var fullHeight = $('.groupsserved').get(0).scrollHeight;
		if(fullHeight > 136){
			$('.specialgroupsexpander').click(function(){
				if($(this).closest('td').find('.groupsserved').hasClass('expanded')){
					$(this).closest('td').find('.groupsserved').removeClass('expanded').animate({
						height: '8.22rem'
					}, 800);
				}else{
					$(this).closest('td').find('.groupsserved').addClass('expanded').animate({
					    height: fullHeight
					}, 800, function(){
					    $(this).height('auto');
					});
				}//end check if expanded
			});//end specialgroupsexpander click
		}else{
			//we don't need the expansion stuff so remove the controls
			$('.growtr').each(function(){
				$(this).find('.groupsserved').height('auto').addClass('expanded');
				$(this).find('.answ').remove();
			});
		}
	}

	//handle hide/show columns
	$('.colSelect input').prop('checked',true);
	$('.colSelect input').change(function(){
		var whichCol = this.id;
		console.log('changed '+whichCol);
		if(this.checked){
			console.log(whichCol + ' is checked; show them');
			$('.'+whichCol).removeClass('d-none').addClass('d-flex');
		}else{
			console.log(whichCol + ' is unchecked; hide them');
			$('.'+whichCol).removeClass('d-flex').addClass('d-none');
		}
	});//end colSelect change

	/* Fill in Signs of High Quality Care Percentages */
	//get state
	var state = $('.administrative-area').text();
	//loop and fill
	$.each(shqcData[state], function(i, val) {
		var loc = i;
		$.each(val, function(row, num){
			if(num != 'N/A'){
				var pct = Math.round(num*100);
				$('.'+row+' .'+loc+' .surveypct').html(pct+'<sup>%</sup>');
			}else{
				$('.'+row+' .'+loc+' .surveypct').html(num);
			}
		});
	});

	//waypoints
	var sticky = new Waypoint.Sticky({
        element: $(".toStick"),
        offset: 108,
      });
      //console.log($('#endqualitymeasures').scrollTop)

      var waypoint2 = $("#endqualitymeasures").waypoint(
        function (direction) {
          console.log("Direction: " + direction);
          if (direction == "down") {
            $(".toStick").removeClass("stuck");
          } else {
            $(".toStick").addClass("stuck");
          }
        },
        {
          offset: 108,
        }
      );
}(jQuery));