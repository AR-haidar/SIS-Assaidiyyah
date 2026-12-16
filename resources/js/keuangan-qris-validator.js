import jsQR from 'jsqr';

function hitungCrc16(data) {
    let crc = 0xffff;
    for (let i = 0; i < data.length; i++) {
        crc ^= data.charCodeAt(i) << 8;
        for (let bit = 0; bit < 8; bit++) {
            crc = (crc & 0x8000) !== 0 ? ((crc << 1) ^ 0x1021) & 0xffff : (crc << 1) & 0xffff;
        }
    }
    return crc.toString(16).toUpperCase().padStart(4, '0');
}

function parseTlv(data) {
    const tags = {};
    let pos = 0;
    while (pos < data.length) {
        if (pos + 4 > data.length) return null;
        const tag = data.slice(pos, pos + 2);
        const lenStr = data.slice(pos + 2, pos + 4);
        if (!/^\d{2}$/.test(tag) || !/^\d{2}$/.test(lenStr)) return null;
        const len = parseInt(lenStr, 10);
        pos += 4;
        if (pos + len > data.length) return null;
        tags[tag] = data.slice(pos, pos + len);
        pos += len;
    }
    return tags;
}

function validasiPayloadQris(payload) {
    const teks = (payload || '').trim();
    if (teks.length < 40 || !teks.startsWith('000201')) {
        return {
            valid: false,
            alasan: 'Kode QR pada gambar ini bukan merupakan QRIS resmi (standar Bank Indonesia). Pastikan Anda mengunggah gambar QRIS pembayaran.',
        };
    }

    const tags = parseTlv(teks);
    if (!tags) {
        return {
            valid: false,
            alasan: 'Format kode QR tidak sesuai standar QRIS EMVCo.',
        };
    }

    if (tags['00'] !== '01') {
        return { valid: false, alasan: 'Format indikator QRIS tidak valid.' };
    }
    if ((tags['58'] || '').toUpperCase() !== 'ID') {
        return { valid: false, alasan: 'Kode QR bukan merupakan QRIS Indonesia (kode negara bukan ID).' };
    }
    if (tags['53'] !== '360') {
        return { valid: false, alasan: 'Kode QR bukan merupakan QRIS mata uang Rupiah (IDR).' };
    }

    const merchantName = (tags['59'] || '').trim();
    if (!merchantName) {
        return { valid: false, alasan: 'Informasi nama merchant pada QRIS tidak ditemukan.' };
    }

    let punyaAkunQris = false;
    for (let id = 26; id <= 51; id++) {
        const kode = String(id).padStart(2, '0');
        if (!tags[kode]) continue;
        const subTags = parseTlv(tags[kode]);
        if (!subTags) continue;
        const gui = (subTags['00'] || '').trim();
        if (gui && gui.includes('.')) {
            punyaAkunQris = true;
            break;
        }
    }

    if (!punyaAkunQris) {
        return { valid: false, alasan: 'Informasi akun penyelenggara QRIS tidak ditemukan pada kode QR.' };
    }

    const crcTersimpan = (tags['63'] || '').toUpperCase();
    if (crcTersimpan.length !== 4 || !/^[0-9A-F]{4}$/.test(crcTersimpan) || !teks.toUpperCase().endsWith('6304' + crcTersimpan)) {
        return { valid: false, alasan: 'Checksum CRC pada kode QRIS tidak valid.' };
    }

    if (hitungCrc16(teks.slice(0, -4)) !== crcTersimpan) {
        return { valid: false, alasan: 'Checksum CRC kode QRIS tidak cocok. Pastikan gambar QRIS asli dan tidak rusak.' };
    }

    return {
        valid: true,
        merchantName,
        merchantCity: (tags['60'] || '').trim() || null,
    };
}

function bacaQrDariImage(img) {
    const lebar = img.naturalWidth || img.width;
    const tinggi = img.naturalHeight || img.height;
    if (!lebar || !tinggi) return null;

    const kandidat = [
        { x: 0, y: 0, w: 1, h: 1, max: 1100 },
        { x: 0.06, y: 0.14, w: 0.88, h: 0.72, max: 1000 },
        { x: 0.12, y: 0.20, w: 0.76, h: 0.62, max: 1000 },
        { x: 0.08, y: 0.25, w: 0.84, h: 0.65, max: 1000 },
    ];

    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    if (!ctx) return null;

    for (const k of kandidat) {
        const srcX = Math.round(lebar * k.x);
        const srcY = Math.round(tinggi * k.y);
        const srcW = Math.max(1, Math.round(lebar * k.w));
        const srcH = Math.max(1, Math.round(tinggi * k.h));

        const skala = Math.min(1, k.max / Math.max(srcW, srcH));
        canvas.width = Math.max(1, Math.round(srcW * skala));
        canvas.height = Math.max(1, Math.round(srcH * skala));

        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(img, srcX, srcY, srcW, srcH, 0, 0, canvas.width, canvas.height);

        const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
        const code = jsQR(imageData.data, imageData.width, imageData.height, {
            inversionAttempts: 'attemptBoth',
        });

        if (code && code.data && code.data.trim() !== '') {
            return code.data.trim();
        }
    }

    return null;
}

function loadImageFile(file) {
    return new Promise((resolve, reject) => {
        const url = URL.createObjectURL(file);
        const img = new Image();
        img.onload = () => {
            resolve({ img, url });
        };
        img.onerror = () => {
            URL.revokeObjectURL(url);
            reject(new Error('File gambar tidak dapat dibuka.'));
        };
        img.src = url;
    });
}

(() => {
    const input = document.querySelector('[data-qris-validator-input]');
    if (!(input instanceof HTMLInputElement)) return;

    const form = input.closest('form');
    const statusBox = document.querySelector('[data-qris-validator-status]');
    const previewWrap = document.querySelector('[data-qris-preview-wrap]');
    const previewImg = document.querySelector('[data-qris-preview-img]');
    const submitBtn = form?.querySelector('button[type="submit"]');
    let qrisInvalid = false;
    let lastPreviewUrl = null;

    const setStatus = (type, message) => {
        if (!statusBox) return;
        statusBox.hidden = !message;
        statusBox.className = 'keuangan-qris-feedback' + (type ? ` is-${type}` : '');
        statusBox.textContent = message || '';
    };

    const resetPreview = () => {
        if (lastPreviewUrl) {
            URL.revokeObjectURL(lastPreviewUrl);
            lastPreviewUrl = null;
        }
        if (previewWrap) previewWrap.hidden = true;
        if (previewImg) previewImg.removeAttribute('src');
    };

    const syncSubmit = () => {
        if (submitBtn) {
            submitBtn.disabled = qrisInvalid;
            submitBtn.style.opacity = qrisInvalid ? '0.6' : '';
            submitBtn.style.cursor = qrisInvalid ? 'not-allowed' : '';
        }
    };

    input.addEventListener('change', async () => {
        resetPreview();
        qrisInvalid = false;

        const file = input.files?.[0];
        if (!file) {
            setStatus('', '');
            syncSubmit();
            return;
        }

        if (!/^image\/(jpeg|png|webp)$/i.test(file.type)) {
            qrisInvalid = true;
            setStatus('error', 'Format berkas harus berupa gambar JPG, PNG, atau WebP.');
            syncSubmit();
            return;
        }

        setStatus('checking', 'Memeriksa keaslian kode QRIS pada gambar...');
        if (submitBtn) submitBtn.disabled = true;

        try {
            const { img, url } = await loadImageFile(file);
            lastPreviewUrl = url;

            const payload = bacaQrDariImage(img);
            if (!payload) {
                qrisInvalid = true;
                setStatus(
                    'error',
                    'Gambar tidak mengandung kode QR yang terbaca. Pastikan Anda mengunggah gambar QRIS resmi yang jelas dan tidak terpotong.'
                );
                syncSubmit();
                return;
            }

            const hasil = validasiPayloadQris(payload);
            if (!hasil.valid) {
                qrisInvalid = true;
                setStatus('error', hasil.alasan);
                syncSubmit();
                return;
            }

            qrisInvalid = false;
            const infoKota = hasil.merchantCity ? ` (${hasil.merchantCity})` : '';
            setStatus('valid', `QRIS resmi terverifikasi — Merchant: ${hasil.merchantName}${infoKota}.`);

            if (previewWrap && previewImg) {
                previewImg.src = url;
                previewWrap.hidden = false;
            }
            syncSubmit();
        } catch {
            qrisInvalid = true;
            setStatus('error', 'Gambar tidak dapat dibaca. Pastikan berkas gambar QRIS tidak rusak.');
            syncSubmit();
        }
    });

    form?.addEventListener('submit', (event) => {
        if (qrisInvalid) {
            event.preventDefault();
            input.focus();
        }
    });
})();
