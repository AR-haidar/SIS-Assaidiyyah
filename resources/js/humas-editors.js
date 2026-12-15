import { confirmAction } from './confirmation-dialog';
import { showFieldMessage } from './inline-validation';

const berandaForm = document.querySelector('[data-humas-form="beranda"]');
if (berandaForm && berandaForm.querySelector('input[name="_method"]')) {
    ['headline', 'intro'].forEach(function (fieldName) {
        const el = berandaForm.querySelector('[name="' + fieldName + '"]');
        const counter = berandaForm.querySelector('[data-count-for="' + fieldName + '"]');
        if (el && counter) {
            el.addEventListener('input', function () {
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
    const bannerSize = caption?.querySelector('[data-banner-size]');
    const bannerStatus = caption?.querySelector('[data-banner-status]');
    const emptyTitle = emptyBox?.querySelector('[data-banner-empty-title]');
    const emptyHint = emptyBox?.querySelector('[data-banner-empty-hint]');
    const sizeNumber = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 1 });
    const removeBtn = document.getElementById('home-banner-remove');
    const hapusFlag = document.getElementById('home-hapus-banner');
    const maxBannerBytes = 5 * 1024 * 1024;

    let activeObjectUrl = null;

    function updateBannerSize() {
        if (!bannerSize || !preview) return;
        const bytes = Number(bannerSize.dataset.bytes || 0);
        const metadata = [];
        if (preview.naturalWidth && preview.naturalHeight) {
            metadata.push(`${preview.naturalWidth} × ${preview.naturalHeight} px`);
        }
        if (bytes >= 1024 * 1024) {
            metadata.push(`${sizeNumber.format(bytes / (1024 * 1024))} MB`);
        } else if (bytes > 0) {
            metadata.push(`${sizeNumber.format(bytes / 1024)} KB`);
        }
        bannerSize.textContent = metadata.join(' · ');
    }

    function showEmptyBanner(title, hint) {
        if (preview) preview.hidden = true;
        if (caption) caption.hidden = true;
        if (emptyTitle) emptyTitle.textContent = title;
        if (emptyHint) emptyHint.textContent = hint;
        if (emptyBox) emptyBox.hidden = false;
    }

    if (preview) {
        preview.addEventListener('load', updateBannerSize);
        preview.addEventListener('error', () => {
            showEmptyBanner('Pratinjau gambar tidak tersedia', 'Pilih ulang gambar untuk melihat pratinjau.');
        });
        if (!preview.hidden && preview.complete && !preview.naturalWidth && preview.getAttribute('src')) {
            showEmptyBanner('Pratinjau gambar tidak tersedia', 'Pilih ulang gambar untuk melihat pratinjau.');
        }
        updateBannerSize();
    }

    function handleFile(file, sourceInput) {
        if (!file) return;

        if (!/^image\/(jpeg|png|webp)$/.test(file.type)) {
            if (sourceInput) {
                sourceInput.value = '';
                showFieldMessage(sourceInput, 'Format foto harus JPG, PNG, atau WebP.');
            }
            return;
        }

        if (file.size > maxBannerBytes) {
            if (sourceInput) {
                sourceInput.value = '';
                showFieldMessage(sourceInput, 'Ukuran foto banner maksimal 5 MB.');
            }
            return;
        }

        if (inputMain) showFieldMessage(inputMain, '');
        if (inputDrop) showFieldMessage(inputDrop, '');

        if (activeObjectUrl) {
            URL.revokeObjectURL(activeObjectUrl);
        }
        activeObjectUrl = URL.createObjectURL(file);
        if (fileNameEl) fileNameEl.textContent = file.name;
        if (bannerSize) bannerSize.dataset.bytes = String(file.size);
        if (bannerStatus) bannerStatus.textContent = 'Belum Disimpan';
        if (preview) {
            preview.src = activeObjectUrl;
            preview.hidden = false;
        }
        if (emptyBox) emptyBox.hidden = true;
        if (caption) caption.hidden = false;
        if (removeBtn) removeBtn.disabled = false;
        if (hapusFlag) hapusFlag.value = '0';
    }

    if (inputMain) {
        inputMain.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                if (inputDrop) inputDrop.value = '';
                handleFile(this.files[0], this);
            }
        });
    }

    if (inputDrop) {
        inputDrop.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                if (inputMain) inputMain.value = '';
                handleFile(this.files[0], this);
            }
        });
    }

    if (dropzone && inputDrop) {
        ['dragenter', 'dragover'].forEach(function (evtName) {
            dropzone.addEventListener(evtName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function (evtName) {
            dropzone.addEventListener(evtName, function (e) {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.remove('is-dragover');
            });
        });

        dropzone.addEventListener('drop', function (e) {
            const files = e.dataTransfer ? e.dataTransfer.files : null;
            if (!files || !files.length) return;
            const dt = new DataTransfer();
            dt.items.add(files[0]);
            inputDrop.files = dt.files;
            if (inputMain) inputMain.value = '';
            handleFile(files[0], inputDrop);
        });
    }

    if (removeBtn) {
        removeBtn.addEventListener('click', async function () {
            if (!await confirmAction('remove-banner')) return;
            if (activeObjectUrl) {
                URL.revokeObjectURL(activeObjectUrl);
                activeObjectUrl = null;
            }
            if (inputMain) inputMain.value = '';
            if (inputDrop) inputDrop.value = '';
            if (preview) preview.removeAttribute('src');
            showEmptyBanner('Banner akan dihapus saat disimpan', 'Simpan draf atau publikasikan untuk menerapkan perubahan.');
            removeBtn.disabled = true;
            if (hapusFlag) hapusFlag.value = '1';
        });
    }
}

const profileForm = document.querySelector('[data-profile-form]');
if (profileForm?.elements.namedItem('_method') && !profileForm.dataset.missionBound) {
    profileForm.dataset.missionBound = '1';

    const visionInput = profileForm.elements.namedItem('visi');
    const visionCount = profileForm.querySelector('[data-vision-count]');
    const missionList = profileForm.querySelector('[data-mission-list]');
    const addMission = profileForm.querySelector('[data-mission-add]');
    const missionTemplate = profileForm.querySelector('[data-mission-template]');
    const missionEmpty = profileForm.querySelector('[data-mission-empty]');
    const announcement = profileForm.querySelector('[data-mission-announcement]');

    let drag = null;
    let dropTarget = null;
    let ignoreGripClick = false;

    if (visionInput && visionCount) {
        visionInput.addEventListener('input', () => {
            visionCount.textContent = String(Array.from(visionInput.value).length);
        });
    }

    function getMissionItems() {
        if (!missionList) return [];
        return Array.from(missionList.querySelectorAll(':scope > [data-mission-item]'));
    }

    function updateMissionNumbers() {
        const items = getMissionItems();
        if (missionEmpty) missionEmpty.hidden = items.length > 0;
        items.forEach((item, index) => {
            const number = index + 1;
            const editButton = item.querySelector('[data-mission-edit]');
            const editLabel = editButton?.getAttribute('aria-pressed') === 'true' ? 'Selesai mengedit' : 'Edit';
            const numEl = item.querySelector('[data-mission-number]');
            const inputEl = item.querySelector('[data-mission-input]');
            const gripEl = item.querySelector('[data-mission-grip]');
            const removeEl = item.querySelector('[data-mission-remove]');
            const upEl = item.querySelector('[data-mission-up]');
            const downEl = item.querySelector('[data-mission-down]');

            if (numEl) numEl.textContent = String(number);
            if (inputEl) inputEl.setAttribute('aria-label', 'Butir misi ke-' + number);
            if (gripEl) gripEl.setAttribute('aria-label', 'Ubah urutan butir misi ke-' + number);
            if (editButton) editButton.setAttribute('aria-label', editLabel + ' butir misi ke-' + number);
            if (removeEl) removeEl.setAttribute('aria-label', 'Hapus butir misi ke-' + number);
            if (upEl) upEl.disabled = index === 0;
            if (downEl) downEl.disabled = index === items.length - 1;
        });
    }

    function setMissionEditing(item, editing) {
        const input = item.querySelector('[data-mission-input]');
        const text = item.querySelector('[data-mission-text]');
        const button = item.querySelector('[data-mission-edit]');
        if (!input || !text || !button) return;

        const label = editing ? 'Selesai mengedit' : 'Edit';
        const number = item.querySelector('[data-mission-number]')?.textContent || '';

        text.textContent = input.value.trim() || 'Butir misi belum diisi.';
        text.hidden = editing;
        input.hidden = !editing;
        button.setAttribute('aria-pressed', String(editing));
        button.setAttribute('aria-label', label + ' butir misi ke-' + number);
        button.title = label + ' butir misi';
    }

    function markMissionChanged(item, label) {
        const status = item?.querySelector('[data-mission-status]');
        if (!status) return;
        status.textContent = label;
        status.classList.remove('is-saved');
    }

    function moveMission(item, sibling, position) {
        if (position === 'before') sibling.before(item);
        else sibling.after(item);

        markMissionChanged(item, 'Urutan belum disimpan');
        updateMissionNumbers();
        if (announcement) {
            announcement.textContent = 'Butir misi dipindahkan ke urutan ' + (item.querySelector('[data-mission-number]')?.textContent || '') + '.';
        }
    }

    function clearDropTarget() {
        if (dropTarget) delete dropTarget.dataset.dropPosition;
        dropTarget = null;
    }

    function finishDragging() {
        drag?.item.classList.remove('is-dragging');
        drag = null;
        clearDropTarget();
    }

    if (missionList) {
        getMissionItems().forEach(item => {
            const val = item.querySelector('[data-mission-input]')?.value.trim() ?? '';
            setMissionEditing(item, val === '');
        });
        updateMissionNumbers();

        if (addMission && missionTemplate) {
            addMission.addEventListener('click', () => {
                const templateItem = missionTemplate.content.querySelector('[data-mission-item]');
                if (!templateItem) return;
                const item = templateItem.cloneNode(true);
                missionList.append(item);
                setMissionEditing(item, true);
                updateMissionNumbers();
                item.querySelector('[data-mission-input]')?.focus();
                if (announcement) announcement.textContent = 'Butir misi baru ditambahkan.';
            });
        }

        missionList.addEventListener('input', event => {
            if (event.target.matches('[data-mission-input]')) {
                markMissionChanged(event.target.closest('[data-mission-item]'), 'Perubahan belum disimpan');
            }
        });

        missionList.addEventListener('click', async event => {
            if (ignoreGripClick && event.detail > 0 && event.target.closest('[data-mission-grip]')) {
                ignoreGripClick = false;
                event.preventDefault();
                return;
            }

            const button = event.target.closest('button');
            const item = button?.closest('[data-mission-item]');
            if (!item) return;

            if (button.matches('[data-mission-edit]')) {
                const editing = button.getAttribute('aria-pressed') !== 'true';
                setMissionEditing(item, editing);
                if (editing) item.querySelector('[data-mission-input]')?.focus();
            } else if (button.matches('[data-mission-up], [data-mission-down]')) {
                const up = button.hasAttribute('data-mission-up');
                const sibling = up ? item.previousElementSibling : item.nextElementSibling;
                if (!sibling || !sibling.matches('[data-mission-item]')) return;
                moveMission(item, sibling, up ? 'before' : 'after');
                const orderDetails = item.querySelector('[data-mission-order]');
                if (orderDetails) orderDetails.open = false;
                item.querySelector('[data-mission-grip]')?.focus();
            } else if (button.matches('[data-mission-remove]')) {
                const text = item.querySelector('[data-mission-input]')?.value.trim() || '';
                const number = item.querySelector('[data-mission-number]')?.textContent || '';
                if (text && !await confirmAction('remove-mission', 'Hapus butir misi ke-' + number + ': ' + text + '?')) return;

                const next = item.nextElementSibling ?? item.previousElementSibling;
                item.remove();
                updateMissionNumbers();
                (next?.querySelector('[data-mission-edit]') ?? addMission)?.focus();
                if (announcement) announcement.textContent = 'Butir misi dihapus dari daftar.';
            }
        });

        missionList.addEventListener('pointerdown', event => {
            const grip = event.target.closest('[data-mission-grip]');
            if (!grip || !event.isPrimary || event.button !== 0) return;

            ignoreGripClick = false;
            drag = {
                item: grip.closest('[data-mission-item]'),
                pointerId: event.pointerId,
                startX: event.clientX,
                startY: event.clientY,
                active: false,
            };
            grip.setPointerCapture(event.pointerId);
        });

        function updateDrag(event) {
            if (drag?.pointerId !== event.pointerId) return;
            if (!drag.active) {
                const distance = Math.hypot(event.clientX - drag.startX, event.clientY - drag.startY);
                if (distance < 6) return;
                drag.active = true;
                const orderDetails = drag.item.querySelector('[data-mission-order]');
                if (orderDetails) orderDetails.open = false;
                drag.item.classList.add('is-dragging');
            }

            const item = document.elementFromPoint(event.clientX, event.clientY)?.closest('[data-mission-item]');
            if (!item || item === drag.item || !missionList.contains(item)) {
                clearDropTarget();
                return;
            }

            if (item !== dropTarget) {
                clearDropTarget();
                dropTarget = item;
            }
            const bounds = item.getBoundingClientRect();
            item.dataset.dropPosition = event.clientY < bounds.top + bounds.height / 2 ? 'before' : 'after';
        }

        missionList.addEventListener('pointermove', updateDrag);
        missionList.addEventListener('pointerup', event => {
            if (drag?.pointerId !== event.pointerId) return;
            updateDrag(event);
            if (drag.active) {
                ignoreGripClick = true;
                if (dropTarget) moveMission(drag.item, dropTarget, dropTarget.dataset.dropPosition);
            }
            finishDragging();
        });

        missionList.addEventListener('lostpointercapture', event => {
            if (drag?.pointerId === event.pointerId) finishDragging();
        });
        missionList.addEventListener('pointercancel', event => {
            if (drag?.pointerId === event.pointerId) finishDragging();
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
        btnMap.addEventListener('click', function () {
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
