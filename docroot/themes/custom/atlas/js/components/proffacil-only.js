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

	/* Fill in some JSON */
	if(($('.facility-top').length) || ($('.partner').length)){
		var state = $('.administrative-area').text().trim();
		fillSHQC(state);
		fillStateClaims(state);
		fillBG(state);
	}

	fillBG('US');

	//handle payer stuff
	if($('.payer').length){
		if($('#stateselect').length){
			showPayerState();
			$('#stateselect select').change(function(){
				showPayerState();
			});//end on state select change
		}else{
			var state = $('.administrative-area').text().trim();
			fillStateName(state);
			fillSHQC(state);
			fillStateClaims(state);
			fillBG(state);
		}//end check for multistate
	}//end check for payer
	
	//handle facility claims
	if($('.facility-top').length){
		//get parent org
		var parent = $('#claims').data('parent');
		//loop and fill
		$.each(orgClaims, function(i, val) {
			var num = val[parent];
			if(typeof num !== 'undefined'){
				if(num != 'N/A'){
					var pct = Math.round(num*100);
					$('#claims .'+i+' .facility').html(pct+'<sup>%</sup>');
				}else{
					$('#claims .'+i+' .facility').html(num);
				}
			}
		});//end each orgClaims
	}//end if facility

	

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

      /* Show the appropriate state based on Payer dropdown selection */
      function showPayerState(){
      	//get value of select
      	var currentState = $('#stateselect select').val();
      	//first, hide all of them
		$('[class*="state-"]').hide();
		//now show the right ones
		$('.state-'+currentState).show();
		//show/hide claims
		if((currentState == 'NC') || (currentState == 'LA')){
			$('.showClaims').hide();
			$('.pesCol').removeClass('col-md-6');
		}else{
			$('.showClaims').show();
			$('.pesCol').addClass('col-md-6');
		}
		//fill in other stuff
		fillStateName(currentState);
		fillSHQC(currentState);
		fillStateClaims(currentState);
		fillBG(currentState);
      }//end showPayerState

      function fillSHQC(state){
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
	}//end fillSHQC

	function fillBG(state){
		//loop and fill
		$.each(bgData[state], function(i, val){
			if(val != 'N/A'){
				var pct = Math.round(val*100);
				if(i == 'scs' && $('.facility-top').length){
					$('.'+i+'.surveypct').html(pct+'<sup>%</sup>');
				}else{
					$('.'+i+' .surveypct').html(pct+'<sup>%</sup>');
				}
			}else{
				if(i == 'scs' && $('.facility-top').length){
					$('.'+i+'.surveypct').html(val);
				}else{
					$('.'+i+' .surveypct').html(val);
				}
			}
		});//end each bgData
	}

	function fillStateClaims(state){
		$.each(stateClaims, function(i, val){
			var num = val[state];
			if(typeof num !== 'undefined'){
				if(num != 'N/A'){
					var pct = Math.round(num*100);
					$('#claims .'+i+' .state').html(pct+'<sup>%</sup>');
				}else{
					$('#claims .'+i+' .state').html(num);
				}
			}
		});//end each stateClaims
	}

	function fillStateName(state){
		//fill in the full state name
		switch(state){
			case 'DE':
				var statename = 'Delaware';
				break;
			case 'LA':
				var statename = 'Louisiana';
				break;
			case 'MA':
				var statename = 'Massachusetts';
				break;
			case 'NC':
				var statename = 'North Carolina';
				break;
			case 'NY':
				var statename = 'New York';
				break;
			case 'WV':
				var statename = 'West Virginia';
				break;
			default:
				var statename = 'this state';
		}//end switch on state abbreviation
		$('.statename').text(statename);
	}

}(jQuery));