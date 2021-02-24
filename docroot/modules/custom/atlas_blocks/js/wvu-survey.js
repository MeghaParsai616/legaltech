(function ($) {
  $(document).ready(function() {
    document.querySelectorAll('.wvu-survey-modal__wrapper').forEach(function (item, index) {
      $(item).attr('data-modal-id', 'wvu-survey-modal-' + index);
      const TOGGLE = $(item).next().find('button');
      const MINIMIZE = $(item).find('.wvu-survey-modal__minimize');
      const CLOSE = $(item).find('.wvu-survey-modal__close');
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
      CLOSE.on('click', function() {
        DISMISS();
        document.getElementById('wvu-survey-modal-' + index).close();
      });
      SUBMIT.on('click', function(e) {
        e.preventDefault()
        DISMISS();
        setTimeout(function() {
          console.log('works');
          FORM.submit();
        }, 50);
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
        if(!surveyCookie) {
          setTimeout(function() {
            document.querySelector('.wvu-survey-modal__outer-wrapper').open();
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
