(function ($) {

    Drupal.behaviors.licenseModalBehavior = {
        attach: function (context, settings) {
            $('.licensing .modal--body', context).once('licenseModalBehavior').mCustomScrollbar({
                scrollTo: "top"
            });
        }
    };

}(jQuery));
