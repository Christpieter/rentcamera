

import Alpine from 'alpinejs';
import QRCode from 'qrcode';

window.Alpine = Alpine;

Alpine.start();

const dokuQr = document.querySelector('[data-doku-qris]');

if (dokuQr instanceof HTMLCanvasElement) {
    QRCode.toCanvas(dokuQr, dokuQr.dataset.dokuQris ?? '', {
        width: 280,
        margin: 2,
        errorCorrectionLevel: 'M',
    }).catch(() => {
        dokuQr.hidden = true;
        const error = document.querySelector('[data-doku-qris-error]');
        if (error instanceof HTMLElement) {
            error.hidden = false;
        }
    });
}
