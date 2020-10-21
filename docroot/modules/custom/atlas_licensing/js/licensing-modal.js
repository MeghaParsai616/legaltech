(function ($) {

    Drupal.behaviors.licenseModalBehavior = {
        attach: function (context, settings) {
            $('.form-item-accepts-license input', context).change(function () {
                $('#edit-acceps-license-button').prop('disabled', !this.checked);
            }).change()
        }
    };

}(jQuery));
