(function ($) {

    Drupal.behaviors.licenseModalBehavior = {
        attach: function (context, settings) {
            $('.licensing .modal--body', context).once('licenseModalBehavior').mCustomScrollbar();

            // $('.form-item-accepts-license label', context).click(function(){
            //     //If the checkbox is checked.
            //     if($(this).is(':checked')){
            //         //Enable the submit button.
            //         $('#edit-acceps-license-button').attr("disabled", false);
            //     } else{
            //         //If it is not checked, disable the button.
            //         $('#edit-acceps-license-button').attr("disabled", true);
            //     }
            // });

            // $('#edit-acceps-license-button').prop('disabled', !this.checked);

            $('.form-item-accepts-license input', context).change(function () {
                $('#edit-acceps-license-button').prop('disabled', !this.checked);
            }).change()
        }
    };

}(jQuery));
