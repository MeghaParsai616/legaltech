(function ($) {
  $(document).ready(function() {
    document.querySelectorAll('.wvu-survey-modal__wrapper').forEach(function (item, index) {
      $(item).attr('data-modal-id', 'wvu-survey-modal-' + index);
      const TOGGLE = $(item).next().find('button');
      const MINIMIZE = $(item).find('.wvu-survey-modal__minimize');
      const SUBMIT = $(item).find('.webform-button--submit');
      const FORM = $(item).find('form.webform-submission-form');

      const DISMISS = function() {
        Cookies.set('wvu-survey', true, { expires: 365 });
      }

      TOGGLE.on('click', function(e) {
        e.preventDefault();
        document.getElementById('wvu-survey-modal-' + index).open();
      });
      MINIMIZE.on('click', function(e) {
        e.preventDefault();
        document.getElementById('wvu-survey-modal-' + index).close();
      });
      SUBMIT.on('click', function(e) {
        if (FORM.find('.js-form-type-email input').val() !== '') {
          DISMISS();
        }
      })

    });
    modalComponent({
      targets: '.wvu-survey-modal__wrapper',
      openCallback: function() {
        $('.wvu-survey-modal__cta').css('display', 'none');
      },
      closeCallback: function()  {
        $('.wvu-survey-modal__cta').css('display', 'block');
      },
      initCallback: function() {
        const surveyCookie = Cookies.get('wvu-survey');
        if (!surveyCookie) {
          setTimeout(function() {
            let currentPopupCount = JSON.parse(sessionStorage.getItem('atlas-popup-count'));
            if (!currentPopupCount || !currentPopupCount.count) {
              sessionStorage.setItem('atlas-popup-count', JSON.stringify({ count: 1 }))
            } else {
              sessionStorage.setItem('atlas-popup-count', JSON.stringify({ count: currentPopupCount.count + 1 }))
            }
            let newCount = JSON.parse(sessionStorage.getItem('atlas-popup-count')).count;
            if (newCount < 3) {
              document.querySelector('.wvu-survey-modal__outer-wrapper').open();
            }
          }, 30000);
        }
      },
      template: `<div class="modal__wrapper wvu-survey-modal__outer-wrapper">
  <div class="modal__overlay" data-close-modal="true" role="button"></div>
  <div class="modal__inner-wrapper">
    <div class="modal__content">
    %content%
    </div>
  </div>
</div>`
    });
  });
}(jQuery));
