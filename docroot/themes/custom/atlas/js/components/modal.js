function stringToHTML(str) {
    let parser = new DOMParser();
    let doc = parser.parseFromString(str, 'text/html');
    return doc.body;
}

function buildDownload() {
    const downloadHTML = `
        <h2>Download Data Agreement</h2>
        <p>You have already agreed to our <a href="#">Data License Terms & Conditions</a>. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean quis tempus justo, ut blandit mauris.</p>
        <button class="btn btn-success">Proceed to Download</button>
    `;

    return downloadHTML;

}

function appendDownload() {
    const download = this.buildDownload();

    document.getElementById('modal--overlay').querySelector('.modal--body').appendChild(this.stringToHTML(download));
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
                this.mask();

                const maskEl = document.getElementById('modal--overlay');
                const modal = this.stringToHTML(this.build(type, parent));

                [...modal.childNodes].forEach((node) => {
                    if (!maskEl.querySelector(`[data-${type}-modal]`)) {
                        maskEl.appendChild(node);
                        setTimeout(() => {
                            maskEl.classList.add('active');
                        }, 200);
                        maskEl.addEventListener('click', this.close, false);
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
    this.open(parent, type, button, callback);
}

const downloadModal = document.querySelectorAll('.modal-toggle');
if (downloadModal) {
    this.modal('p', 'download', downloadModal, this.appendDownload);
}