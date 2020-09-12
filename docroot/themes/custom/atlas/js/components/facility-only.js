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

	//handle share via email
	if($('.share-via').length){
		var currentURL = window.location.href;
		$('.share-via').attr('href', 'mailto:?body='+currentURL);
	}

	setCompareData();

	$('.careleveltab').on('shown.bs.tab', function(){
		console.log('inside on shown tab');
		setCompareData();
	});

	function setCompareData(){
		console.log('inside setCompareData')
		//check for tabs
	  	if(!$('#facility_multilevel').length){
	  		console.log('this is not multilevel');
	  		$('#addToCompare').data('loc', 'fac');
	  	}else{
	  		//what tab are they on
	  		var href = $('.careleveltab.active').attr('href');
	  		var level = href.replace('#ts', '');
	  		$('#addToCompare').data('loc', level);
	  	}
	}

}(jQuery));