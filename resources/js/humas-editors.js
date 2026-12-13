import { confirmAction } from './confirmation-dialog';
import { showFieldMessage } from './inline-validation';

if (document.querySelector('[data-humas-form="beranda"] input[name="_method"]')) {
    ['headline', 'intro'].forEach(function(fieldName) {
        const el = document.querySelector('[name="' + fieldName + '"]');
        const counter = document.querySelector('[data-count-for="' + fieldName + '"]');
        if (el && counter) {
            el.addEventListener('input', function() {
                counter.textContent = String(this.value.length);
            });
        }
    });

    const inputMain = document.getElementById('home-banner-input');
    const inputDrop = document.getElementById('home-banner-drop');
    const dropzone = document.getElementById('home-banner-dropzone');
    const preview = document.getElementById('home-banner-preview');
    const emptyBox = document.getElementById('home-banner-empty');
    const caption = document.getElementById('home-banner-caption');
    const fileNameEl = document.getElementById('home-banner-file-name');
    const removeBtn = document.getElementById('home-banner-remove');
    const hapusFlag = document.getElementById('home-hapus-banner');

    let activeObjectUrl = null;

    function handleFile(file) {
        if (!file || !preview) return;
        if (activeObjectUrl) {
            URL.revokeObjectURL(activeObjectUrl);
        }
        activeObjectUrl = URL.createObjectURL(file);
        preview.src = activeObjectUrl;
        preview.hidden = false;
        if (emptyBox) emptyBox.hidden = true;
        if (caption) {
            caption.textContent = 'Pratinjau banner baru: ' + file.name;
            caption.hidden = false;
        }
        if (fileNameEl) fileNameEl.textContent = file.name;
        if (hapusFlag) hapusFlag.value = '0';
    }

    if (inputMain) {
        inputMain.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                if (inputDrop) inputDrop.value = '';
                handleFile(this.files[0]);
            }
        });
    }

    if (inputDrop) {
        inputDrop.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                if (inputMain) inputMain.value = '';
                handleFile(this.files[0]);
            }
        });
    }

    if (dropzone && inputDrop) {
        ['dragenter', 'dragover'].forEach(function(evtName) {
            dropzone.addEventListener(evtName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function(evtName) {
            dropzone.addEventListener(evtName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.remove('is-dragover');
            });
        });

        dropzone.addEventListener('drop', function(e) {
            const files = e.dataTransfer ? e.dataTransfer.files : null;
            if (!files || !files.length) return;
            const dt = new DataTransfer();
            dt.items.add(files[0]);
            inputDrop.files = dt.files;
            if (inputMain) inputMain.value = '';
            handleFile(files[0]);
        });
    }

    if (removeBtn) {
        removeBtn.addEventListener('click', async function() {
            if (!await confirmAction('remove-banner')) return;
            if (activeObjectUrl) {
                URL.revokeObjectURL(activeObjectUrl);
                activeObjectUrl = null;
            }
            if (inputMain) inputMain.value = '';
            if (inputDrop) inputDrop.value = '';
            if (fileNameEl) fileNameEl.textContent = 'No file chosen';
            if (preview) {
                preview.removeAttribute('src');
                preview.hidden = true;
            }
            if (caption) {
                caption.textContent = '';
                caption.hidden = true;
            }
            if (emptyBox) {
                emptyBox.innerHTML =
                    '<span>Banner akan dihapus saat disimpan</span><small>Klik Simpan Draft atau Publikasikan untuk menerapkan</small>';
                emptyBox.hidden = false;
            }
            if (hapusFlag) hapusFlag.value = '1';
        });
    }
}

if (document.querySelector('[data-profile-form] input[name="_method"]')) {
    const visionInput = document.getElementById('profileVision');
    const visionCount = document.querySelector('[data-vision-count]');
    const visionPreview = document.querySelector('[data-vision-preview]');
    const visionPreviewText = document.querySelector('[data-vision-preview-text]');
    const missionList = document.querySelector('[data-mission-list]');
    const addMissionBtn = document.querySelector('[data-mission-add]');

    if (visionInput) {
        visionInput.addEventListener('input', function() {
            const val = this.value;
            if (visionCount) {
                visionCount.textContent = String(val.length);
            }
            if (visionPreview && visionPreviewText) {
                const trimmed = val.trim();
                visionPreviewText.textContent = trimmed;
                visionPreview.hidden = trimmed === '';
            }
        });
    }

    function refreshMissionNumbers() {
        if (!missionList) return;
        const items = Array.from(missionList.querySelectorAll('.hm-mission-item'));
        items.forEach(function(li, index) {
            const numBadge = li.querySelector('.hm-mission-num');
            const input = li.querySelector('input[name="misi[]"]');
            if (numBadge) numBadge.textContent = String(index + 1);
            if (input) input.placeholder = 'Butir misi ke-' + (index + 1);
        });
    }

    function createMissionItem(value) {
        const li = document.createElement('li');
        li.className = 'hm-mission-item';
        li.innerHTML =
            '<span class="hm-mission-num">1</span>' +
            '<input type="text" name="misi[]" value="" placeholder="Butir misi">' +
            '<div class="hm-mission-controls">' +
            '<button type="button" data-mission-up title="Geser ke atas" aria-label="Geser ke atas">&uarr;</button>' +
            '<button type="button" data-mission-down title="Geser ke bawah" aria-label="Geser ke bawah">&darr;</button>' +
            '<button type="button" class="hm-btn-remove-misi" data-mission-remove title="Hapus butir" aria-label="Hapus butir">&times;</button>' +
            '</div>';
        const input = li.querySelector('input');
        if (input) input.value = value || '';
        return li;
    }

    if (addMissionBtn && missionList) {
        addMissionBtn.addEventListener('click', function() {
            const item = createMissionItem('');
            missionList.appendChild(item);
            refreshMissionNumbers();
            const input = item.querySelector('input');
            if (input) input.focus();
        });
    }

    if (missionList) {
        missionList.addEventListener('click', async function(e) {
            const target = e.target;
            if (!(target instanceof HTMLElement)) return;
            const item = target.closest('.hm-mission-item');
            if (!item) return;

            if (target.matches('[data-mission-up]') && item.previousElementSibling) {
                missionList.insertBefore(item, item.previousElementSibling);
                refreshMissionNumbers();
            } else if (target.matches('[data-mission-down]') && item.nextElementSibling) {
                missionList.insertBefore(item.nextElementSibling, item);
                refreshMissionNumbers();
            } else if (target.matches('[data-mission-remove]')) {
                const input = item.querySelector('input[name="misi[]"]');
                const nilaiTeks = input ? input.value.trim() : '';
                const items = Array.from(missionList.querySelectorAll('.hm-mission-item'));
                const nomorUrut = items.indexOf(item) + 1;

                if (nilaiTeks && !await confirmAction('remove-mission', 'Hapus butir misi ke-' + nomorUrut + ': ' + nilaiTeks + '?')) return;

                if (items.length <= 1) {
                    if (input) {
                        input.value = '';
                        input.focus();
                    }
                } else {
                    item.remove();
                    refreshMissionNumbers();
                }
            }
        });
    }
}

if (document.querySelector('[data-contact-form] input[name="_method"]')) {
    const btnMap = document.getElementById('kontak-open-map');
    const inputMap = document.getElementById('kontak-peta-url');

    document.querySelector('[data-contact-form] button[type="reset"]')?.addEventListener('click', async (event) => {
        event.preventDefault();
        const form = event.currentTarget.form;
        if (await confirmAction('reset-form')) form.reset();
    });

    if (btnMap && inputMap) {
        btnMap.addEventListener('click', function() {
            const raw = inputMap.value.trim();
            if (!raw) {
                showFieldMessage(inputMap, 'Masukkan tautan Google Maps terlebih dahulu.');
                inputMap.focus();
                return;
            }
            showFieldMessage(inputMap, '');
            const fullUrl = /^https?:\/\//i.test(raw) ? raw : 'https://' + raw;
            window.open(fullUrl, '_blank', 'noopener');
        });
    }
}
