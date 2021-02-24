const defaultModalTemplate = () => `
<div class="modal__wrapper">
  <div class="modal__overlay" data-close-modal="true" role="button"></div>
  <div class="modal__inner-wrapper">
    <div class="modal__header">
    <h2>%title%</h2>
      <button class="modal__close" data-close-modal="true">x</button>
    </div>
    <div class="modal__content">
    %content%
    </div>
  </div>
</div>
`;

const defaultOptions = () => {
  return {
    targets: '.modal-element',
    template: (() => defaultModalTemplate())(),
    openCallback: () => {},
    closeCallback: () => {},
    initCallback: () => {},
    destroyCallback: () => {}
  };
};

const modalComponent = configOptions => {
  const config = Object.assign(defaultOptions(), configOptions);
  const {
    targets,
    template,
    openCallback,
    closeCallback,
    initCallback,
    destroyCallback
  } = config;
  /**
   * @param {String} HTML representing a single element
   * @return {Element}
   */

  const htmlToElement = html => {
    var template = document.createElement('template');
    html = html.trim(); // Never return a text node of whitespace as the result

    template.innerHTML = html;
    return template.content.firstChild;
  };

  const getKeyboardFocusableElements = (element = document) => {
    return [...element.querySelectorAll('a, button, input, textarea, select, details,[tabindex]:not([tabindex="-1"])')].filter(el => !el.hasAttribute('disabled'));
  };

  const destroy = element => {
    element.remove();
    const originalElement = element.querySelector('[data-modal-id]');
    const {
      modalId
    } = originalElement.dataset;
    document.querySelector(`[data-modal-destroy="${modalId}"]`).replaceWith(originalElement); // Deatach trigger event.

    document.querySelectorAll(`[data-modal-trigger-id="${modalId}"]`).forEach(trigger => {
      trigger.addEventListener("click", triggerModal);
      trigger.removeAttribute('data-modal-trigger-init');
    }); // Dispatch open event.

    let modalDestroyEvent = new CustomEvent("modalDestroy", {
      detail: {
        id: modalId,
        element: originalElement
      }
    });
    document.dispatchEvent(modalDestroyEvent); // Dispatch global modal open event.
    // Dispatch destroy callback.

    destroyCallback(modalId, element);
  };

  const open = element => {
    const {
      modalWrapperId
    } = element.dataset;
    element.classList.add('active');
    element.dataset.modalIsActive = true; // Set focus inside modal.

    const focusable = getKeyboardFocusableElements(element);
    if (focusable[0]) focusable[0].focus(); // Dispatch open event.

    let modalOpenEvent = new CustomEvent("modalOpen", {
      detail: {
        id: modalWrapperId,
        element
      }
    });
    document.dispatchEvent(modalOpenEvent); // Dispatch global modal open event.
    // Dispatch open callback.

    openCallback(modalWrapperId, element);
  };

  const close = element => {
    const {
      modalWrapperId
    } = element.dataset;
    element.classList.remove('active');
    delete element.dataset.modalIsActive; // Return focus to trigger element.

    const triggerElement = document.querySelector(`[data-modal-trigger-id="${modalWrapperId}"]`);
    if (triggerElement) triggerElement.focus(); // Dispatch open event.

    let modalCloseEvent = new CustomEvent("modalClose", {
      detail: {
        id: modalWrapperId,
        element
      }
    });
    document.dispatchEvent(modalCloseEvent); // Dispatch global modal open event.
    // Dispatch open callback.

    closeCallback(modalWrapperId, element);
  }; // Trigger elements.


  const attachTriggers = () => {
    document.querySelectorAll('[data-modal-trigger-id]').forEach(trigger => {
      const {
        modalTriggerInit
      } = trigger.dataset;
      console.log(trigger)
      if (!modalTriggerInit) {
        trigger.addEventListener("click", triggerModal);
        trigger.setAttribute('data-modal-trigger-init', 'true');
      }
    });
  };

  const triggerModal = event => {
    const {
      modalTriggerId
    } = event.target.dataset;

    if (modalTriggerId) {
      event.preventDefault();
      document.querySelectorAll(`[data-modal-wrapper-id="${modalTriggerId}"]`).forEach(m => m.open());
    }
  };

  const init = () => {
    const modals = document.querySelectorAll(targets);
    modals.forEach(m => {
      const {
        modalId,
        modalTitle
      } = m.dataset;

      if (modalId) {
        // Attach a placeholder destroy element.
        const anchor = htmlToElement(`<span data-modal-destroy="${modalId}"></span>`);
        anchor.style.display = 'none';
        m.parentNode.insertBefore(anchor, m);
        m.remove(); // Generate modal template.

        const modalTemplate = template.replace('%content%', `<div id="modal-replacement-${modalId}"></div>`).replace('%title%', modalTitle || '');
        const modalElement = htmlToElement(modalTemplate);
        modalElement.setAttribute('data-modal-wrapper-id', modalId);
        const contentReplacement = modalElement.querySelector(`#modal-replacement-${modalId}`);
        contentReplacement.replaceWith(m); // Attach behaviors.

        modalElement.open = () => open(modalElement);

        modalElement.close = () => close(modalElement);

        modalElement.destroy = () => destroy(modalElement); // Attach listener for close elements.


        modalElement.querySelectorAll('[data-close-modal]').forEach(c => c.addEventListener('click', e => {
          e.preventDefault();
          e.stopPropagation();
          modalElement.close();
        })); // Accesibility.

        modalElement.setAttribute('id', modalId);
        modalElement.setAttribute('role', 'dialog');
        modalElement.setAttribute('aria-modal', true);
        modalElement.setAttribute('aria-labelledby', modalTitle || 'dialog'); // Append modal to the page.

        document.body.appendChild(modalElement); // Dispatch init callback.

        initCallback(modalId, modalElement);
      } else {
        console.warn(m, `needs 'data-modal-id' attribute with unique value`);
      }
    }); // Attach open behavior to triggers.

    attachTriggers(); // Keyboard support.

    document.addEventListener('keydown', e => {
      if (e.keyCode == 27) {
        document.querySelectorAll('[data-modal-wrapper-id]').forEach(element => {
          const {
            modalIsActive
          } = element.dataset;

          if (modalIsActive) {
            element.close();
          }
        });
      }
    });
  }; // Initialize component.


  init();
};

