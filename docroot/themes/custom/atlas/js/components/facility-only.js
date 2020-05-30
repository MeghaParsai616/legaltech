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
}(jQuery));