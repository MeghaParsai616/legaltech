(function ($) {
	$('.infodot').tooltip({
    	trigger: 'click'
	});
	$('.infodot').on('show.bs.tooltip', function(){
		//only show one tooltip at a time
		$('.tooltip').not(this).tooltip('hide');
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
	console.log('firstPanel: '+firstPanel);
	if(firstPanel == '#tsip'){
		console.log('stickyip');
	  	var stickyip = new Waypoint.Sticky({
	      element: $(".toStickip"),
	      offset: 121,
	    });
	}else if(firstPanel == '#tsop'){
		console.log('stickyop');
	    var stickyop = new Waypoint.Sticky({
	      element: $(".toStickop"),
	      offset: 121,
	    });
	}else if(firstPanel == '#tsres'){
		console.log('stickyres');
	    var stickyres = new Waypoint.Sticky({
	      element: $(".toStickres"),
	      offset: 121,
	    });
	}

	//handle special groups expander
	if($('.groupsserved').length){
		var fullHeight = $('.groupsserved').get(0).scrollHeight;
		if(fullHeight > 136){
			$('.specialgroupsexpander').click(function(){
				if($(this).closest('td').find('.groupsserved').hasClass('expanded')){
					$(this).closest('td').find('.groupsserved').removeClass('expanded').animate({
						height: '8.22rem'
					}, 800, function(){
					    Waypoint.refreshAll();
					});
				}else{
					$(this).closest('td').find('.groupsserved').addClass('expanded').animate({
					    height: fullHeight
					}, 800, function(){
					    $(this).height('auto');
					    Waypoint.refreshAll();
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
		var whichCol = this.id.split('-').shift();
		if($(this).hasClass('loc-box')){
			var modifyLabel = true;
		}else{
			var modifyLabel = false;
		}
		if(this.checked){
			$('.'+whichCol).removeClass('d-none').addClass('d-flex');
			if(modifyLabel){
				var extraCols = $('.toStick .loc + div').attr('class').split('-').pop();
				var labelCols = 12-(+extraCols);
				var locCount = $('.loc-box:checked').length;
				switch(locCount){
					case 1:
						$('.toStick .loc').removeClass('d-none').addClass('col-4');
						$('.toStick .loc + div').removeClass('col-12').addClass('col-8');
						break;
					case 2:
						$('.toStick .loc').removeClass('col-4').addClass('col-6');
						$('.toStick .loc + div').removeClass('col-8').addClass('col-6');
						break;
					case 3:
						$('.toStick .loc').removeClass('col-6').addClass('col-7');
						$('.toStick .loc + div').removeClass('col-6').addClass('col-5');
						break;
					case 4:
						$('.toStick .loc').removeClass('col-7').addClass('col-8');
						$('.toStick .loc + div').removeClass('col-5').addClass('col-4');
						break;
				}//end switch on loc count
			}
		}else{
			$('.'+whichCol).removeClass('d-flex').addClass('d-none');
			if(modifyLabel){
				var extraCols = $('.toStick .loc + div').attr('class').split('-').pop();
				var labelCols = 12-(+extraCols);
				var locCount = $('.loc-box:checked').length;
				switch(locCount){
					case 0:
						$('.toStick .loc').removeClass('col-4').addClass('d-none');
						$('.toStick .loc + div').removeClass('col-8').addClass('col-12');
						break;
					case 1:
						$('.toStick .loc').removeClass('col-6').addClass('col-4');
						$('.toStick .loc + div').removeClass('col-6').addClass('col-8');
						break;
					case 2:
						$('.toStick .loc').removeClass('col-7').addClass('col-6');
						$('.toStick .loc + div').removeClass('col-8').addClass('col-6');
						break;
					case 3:
						$('.toStick .loc').removeClass('col-8').addClass('col-7');
						$('.toStick .loc + div').removeClass('col-4').addClass('col-8');
						break;
				}//end switch on loc count
			}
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
			fillDownload(state);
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
	if($('#facility_multilevel').length){
	  
      

      $('a[data-toggle="list"]').on('shown.bs.tab', function (e) {
		var newTab = $(e.target).attr('href').split('#').pop(); // newly activated tab
		var oldTab = $(e.relatedTarget).attr('href').split('#').pop(); // previous active tab
		if(newTab == 'tsip'){
			if($('.toStickip').length){
		  	var stickyip = new Waypoint.Sticky({
		      element: $(".toStickip"),
		      offset: 121,
		    });
		  }
		}else if(newTab == 'tsop'){
			if($('.toStickop').length){
		    var stickyop = new Waypoint.Sticky({
		      element: $(".toStickop"),
		      offset: 121,
		    });
		  }
		}else if(newTab == 'tsres'){
			if($('.toStickres').length){
		    var stickyres = new Waypoint.Sticky({
		      element: $(".toStickres"),
		      offset: 121,
		    });
		  }
		}
		if(oldTab == 'tsip'){
			$('.toStickip').removeClass('stuck');
		}else if(oldTab == 'tsop'){
			$('.toStickip').removeClass('stuck');
		}else if(oldTab == 'tsres'){
			$('.toStickip').removeClass('stuck');
		}
		console.log('new tab: '+newTab);
		console.log('old tab: '+oldTab);
	  });

      var waypoint2 = $("#endqualitymeasures").waypoint(
        function (direction) {
          //console.log("Direction: " + direction);
          var currTab = $('.careleveltab.active').attr('href').split('#').pop();
          if (direction == "down") {
          	$('.stuck').removeClass('stuck');
          } else {
          	console.log('direction is up and currTab is '+currTab);
          	if(currTab == 'tsip'){
          		$('.toStickip').addClass('stuck');
          	}else if(currTab == 'tsop'){
          		$('.toStickop').addClass('stuck');
          	}else if(currTab == 'tsres'){
          		$('.toStickres').addClass('stuck');
          	}
          }
        },
        {
          offset: 349,
        }
      );

	}else{
	  var sticky = new Waypoint.Sticky({
        element: $(".toStick"),
        offset: 121,
      });
      //console.log($('#endqualitymeasures').scrollTop)

      var waypoint2 = $("#endqualitymeasures").waypoint(
        function (direction) {
          //console.log("Direction: " + direction);
          if (direction == "down") {
            $(".toStick").removeClass("stuck");
          } else {
            $(".toStick").addClass("stuck");
          }
        },
        {
          offset: 349,
        }
      );
	}
	

      $('[id^=qualityCare] .collapse, .linearGradBottom .collapse').on('hidden.bs.collapse shown.bs.collapse', function () {
      	Waypoint.refreshAll();
	  });//end collapse shown/hidden


	  /* Do TOC Stuff */
	  $('.tableofcontents a').click(function(){
	  	event.preventDefault();
	  	console.log($($.attr(this, 'href')).offset().top-121);
	    $('html, body').animate({
	        scrollTop: $($.attr(this, 'href')).offset().top-121
	    }, 500);
	  });//end toc click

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
		fillDownload(currentState);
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

	function fillDownload(state){
		state = state.toLowerCase();
		var pes = '/system/files/'+state+'/'+state+'_pes_csv.csv';
		var tfs = '/system/files/'+state+'/'+state+'_tfs_csv.csv';
		$('#pesDL').attr('data-file',pes);
		$('#tfsDL').attr('data-file',tfs);
	}

}(jQuery));