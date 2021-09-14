(function ($, Drupal, ATLAS) {
  function stringToHTML(str) {
    let parser = new DOMParser();
    let doc = parser.parseFromString(str, "text/html");
    return doc.body;
  }

  function buildDownload(button) {
    const url = button.getAttribute("data-file");
    const embed = ATLAS.t('before_you_download_pre') + url + ATLAS.t('before_you_download_post');

    return embed;
  }

  function appendDownload(button) {
    const download = buildDownload(button);

    document
      .getElementById("modal--overlay")
      .querySelector(".modal--body")
      .appendChild(stringToHTML(download));
  }

  function modalMask() {
    if (!document.getElementById("modal--overlay")) {
      const mask = document.createElement("div");
      mask.setAttribute("id", "modal--overlay");

      document.querySelector("body").appendChild(mask);
    }
  }

  function build(type) {
    const modalHTML = '<div class="modal--wrap '+type+'" data-'+type+'-modal>\
                            <div class="modal--dialog">\
                                <div class="modal--content">\
                                    <div class="modal--header">\
                                        <button class="close-modal" data-modal-close>Close modal</button>\
                                    </div>\
                                    <div class="modal--body"></div>\
                                </div>\
                            </div>\
                        </div>';

    return modalHTML;
  }

  function openModal(modalParent, type, button, callback) {
    if (button.length > 0) {
      button.each(function() {
        $(this).on("click", function(e) {
          modalMask();

          const maskEl = document.getElementById("modal--overlay");
          const modal = stringToHTML(build(type, parent));

          $(modal.childNodes).each(function() {
            if (!maskEl.querySelector('[data-'+type+'-modal]')) {
              maskEl.appendChild($(this)[0]);
              setTimeout(function() {
                maskEl.classList.add("active");
              }, 200);
              maskEl.addEventListener("click", closeModal, false);
            }
          });

          callback(e.target);
        });
      });
    }
  }

  function closeModal(e) {
    e.stopPropagation();

    const mask = document.getElementById("modal--overlay");

    if (
      e.target.getAttribute("id") === "modal--overlay" ||
      e.target.classList.contains("close-modal")
    ) {
      mask.classList.remove("active");
      setTimeout(function () {
        mask.innerHTML = "";
      }, 250);
    }
  }

  function customModal(parent, type, button, callback) {
    openModal(parent, type, button, callback);
  }

  const downloadModal = $(".download-toggle");
  if (downloadModal.length > 0) {
    customModal("data-download", "download", downloadModal, appendDownload);
  }

})(jQuery, Drupal, ATLAS);
