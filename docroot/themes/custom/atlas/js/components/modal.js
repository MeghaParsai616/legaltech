function stringToHTML(str) {
    let parser = new DOMParser();
    let doc = parser.parseFromString(str, 'text/html');
    return doc.body;
}

function buildDownload(button) {
    const url = button.getAttribute('data-file');
    const embed = `
        <h2>Before you download!</h2>
        <p>This information is proprietary information of Shatterproof, is subject to the Data License Terms and Conditions and may be used solely for internal business and/or research purposes, as described therein.</p>
        <p>Please review the <a href="/terms-and-conditions">Data License Terms and Conditions</a> before download, access and/or use of the information.</p>
        <p>The term of these Data License Terms and Conditions will renew automatically unless terminated earlier in accordance with the Data License Terms and Conditions.</p>
        <a class="btn btn-success btn-lg" href="${url}">Proceed to Download</a>
    `;

    return embed;
}

function appendDownload(button) {
    const download = buildDownload(button);

    document.getElementById('modal--overlay').querySelector('.modal--body').appendChild(stringToHTML(download));
}

function mask() {
    if (!document.getElementById('modal--overlay')) {
        const mask = document.createElement('div');
        mask.setAttribute('id', 'modal--overlay');

        document.querySelector('body').appendChild(mask);
    }
}

function build(type) {
    const modalHTML = `<div class="modal--wrap ${type}" data-${type}-modal>
                            <div class="modal--dialog">
                                <div class="modal--content">
                                    <div class="modal--header">
                                        <button class="close-modal" data-modal-close>Close modal</button>
                                    </div>
                                    <div class="modal--body"></div>
                                </div>
                            </div>
                        </div>`;

    return modalHTML;
}

function open(modalParent, type, button, callback) {
    if (button.length > 0) {
        [...button].forEach((item) => {
            item.addEventListener('click', (e) => {
                mask();

                const maskEl = document.getElementById('modal--overlay');
                const modal = stringToHTML(build(type, parent));

                [...modal.childNodes].forEach((node) => {
                    if (!maskEl.querySelector(`[data-${type}-modal]`)) {
                        maskEl.appendChild(node);
                        setTimeout(() => {
                            maskEl.classList.add('active');
                        }, 200);
                        maskEl.addEventListener('click', close, false);
                    }
                });

                callback(e.target);
            })
        })
    }
}

function close(e) {
    e.stopPropagation();

    const mask = document.getElementById('modal--overlay');

    if (e.target.getAttribute('id') === 'modal--overlay' || e.target.classList.contains('close-modal')) {
        mask.classList.remove('active');
        setTimeout(function() {
            mask.innerHTML = '';
        }, 250);
    }
}

function modal(parent, type, button, callback) {
    open(parent, type, button, callback);
}

const downloadModal = document.querySelectorAll('.download-toggle');
if (downloadModal) {
    modal('data-download', 'download', downloadModal, appendDownload);
}