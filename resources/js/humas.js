import './humas-editors';
import { confirmAction, requestText } from './confirmation-dialog';
import { showFieldMessage } from './inline-validation';
import { notify } from './notifications';
import './humas-announcements';

const keyFor = section => `humas-demo-${section}`;
const activityKey = 'humas-demo-activity';
const getActivities = () => {
    try {
        const stored = JSON.parse(localStorage.getItem(activityKey) ?? '[]');
        return Array.isArray(stored) ? stored : [];
    } catch {
        return [];
    }
};
const safeText = value => String(value ?? '').replace(/[&<>"']/g, character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[character]));
let activityPage = 1;

function renderHumasDashboard() {
    const body = document.querySelector('[data-humas-activities]');
    if (!body) return;

    const query = (document.querySelector('[data-humas-activity-search]')?.value || '').trim().toLowerCase();
    const statusFilter = document.querySelector('[data-humas-activity-filter]').value;
    const all = getActivities();
    const filtered = all.filter(item => {
        const matchesQuery = `${item.section} ${item.title} ${item.description || ''} ${item.status}`.toLowerCase().includes(query);
        return matchesQuery && (!statusFilter || item.status === statusFilter);
    });
    const pageSize = 5;
    const pageCount = Math.max(1, Math.ceil(filtered.length / pageSize));
    activityPage = Math.min(activityPage, pageCount);
    const start = (activityPage - 1) * pageSize;
    const pageItems = filtered.slice(start, start + pageSize);

    body.innerHTML = pageItems.length ? pageItems.map((item, index) => {
        const status = item.status === 'Published' ? 'Published' : 'Draft';
        const date = new Date(item.updatedAt);
        const formattedDate = Number.isNaN(date.valueOf()) ? '—' : new Intl.DateTimeFormat('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }).format(date);
        const when = item.displayTime || formattedDate;
        const slug = ['beranda', 'profil', 'program', 'guru', 'prestasi', 'kontak'].includes(item.slug) ? item.slug : '';
        const title = safeText(item.title);
        const description = item.description ? `<small>${safeText(item.description)}</small>` : '';
        return `<tr>
            <td>${start + index + 1}</td>
            <td><span class="humas-activity-section ${slug}"><i aria-hidden="true">●</i>${safeText(item.section)}</span></td>
            <td><strong>${title}</strong>${description}</td>
            <td><span class="humas-status ${status.toLowerCase()}">${status === 'Published' ? 'Pratinjau' : 'Draf'}</span></td>
            <td>${safeText(when)}</td>
            <td class="humas-activity-actions">${slug ? `<a href="/humas/${slug}">Buka</a>` : ""}</td>
        </tr>`;
    }).join('') : '<tr><td colspan="6" class="humas-empty">Belum ada aktivitas yang cocok.</td></tr>';

    const count = document.querySelector('[data-humas-activity-count]');
    if (count) {
        count.textContent = pageItems.length
            ? `Menampilkan ${start + 1}-${start + pageItems.length} dari ${filtered.length} riwayat konten`
            : 'Menampilkan 0 aktivitas';
    }
    const pageButton = document.querySelector('[data-humas-page]');
    if (pageButton) {
        pageButton.textContent = String(activityPage);
        pageButton.setAttribute('aria-label', `Halaman ${activityPage} dari ${pageCount}`);
    }
    const previous = document.querySelector('[data-humas-prev]');
    const next = document.querySelector('[data-humas-next]');
    if (previous) previous.disabled = activityPage <= 1;
    if (next) next.disabled = activityPage >= pageCount;
}
const programPage = document.querySelector('[data-humas-programs]');
if (programPage?.querySelector('[data-program-form]')) {
    const samplePrograms = [
        { name: "Tahfidzul Qur'an Juz 30 & 29", category: 'Program Keagamaan', kind: 'unggulan', description: 'Bimbingan hafalan intensif bersama pendamping berpengalaman.', status: 'Published', icon: '▧' },
        { name: 'Pramuka Siaga & Penggalang', category: 'Ekstrakurikuler Wajib', kind: 'ekstrakurikuler', description: 'Pendidikan kepanduan penanaman disiplin, mandiri, dan cinta alam.', status: 'Published', icon: '⚑' },
        { name: 'Klub Sains & Robotik Madrasah', category: 'Ekstrakurikuler Pilihan', kind: 'ekstrakurikuler', description: 'Eksplorasi eksperimen fisika sederhana, coding blok dasar, dan robotik.', status: 'Published', icon: '♧' },
        { name: 'Pencak Silat Pagar Nusa', category: 'Ekstrakurikuler Pilihan', kind: 'ekstrakurikuler', description: 'Seni bela diri tradisional warisan ulama nusantara untuk santri.', status: 'Published', icon: '⚝' },
        { name: 'Hadroh & Seni Musik Islami', category: 'Ekstrakurikuler Pilihan', kind: 'ekstrakurikuler', description: 'Latihan ketukan rebana, vokal shalawat nabi, dan kekompakan.', status: 'Draft', icon: '♫' },
        { name: 'Pembiasaan Ibadah Harian', category: 'Program Keagamaan', kind: 'unggulan', description: 'Pembinaan ibadah dan akhlak mulia dalam keseharian siswa.', status: 'Published', icon: '☼' },
        { name: 'Kelas Bilingual', category: 'Program Unggulan', kind: 'unggulan', description: 'Pembiasaan bahasa Arab dan Inggris dalam kegiatan belajar.', status: 'Published', icon: '文' },
        { name: 'Literasi dan Tahsin', category: 'Program Keagamaan', kind: 'unggulan', description: 'Penguatan kemampuan membaca Al-Quran dan literasi dasar.', status: 'Published', icon: '▤' },
        { name: 'Dokter Kecil', category: 'Ekstrakurikuler Pilihan', kind: 'ekstrakurikuler', description: 'Mengenal pola hidup sehat dan pertolongan pertama sederhana.', status: 'Published', icon: '＋' },
        { name: 'Futsal Madrasah', category: 'Ekstrakurikuler Pilihan', kind: 'ekstrakurikuler', description: 'Latihan olahraga untuk membangun kebugaran dan kerja sama.', status: 'Published', icon: '⚽' },
        { name: 'Pembinaan Olimpiade', category: 'Program Unggulan', kind: 'unggulan', description: 'Pendampingan persiapan kompetisi akademik tingkat daerah.', status: 'Draft', icon: '☆' },
        { name: 'Jumat Bersih', category: 'Program Unggulan', kind: 'unggulan', description: 'Kegiatan rutin menjaga kebersihan dan kepedulian lingkungan.', status: 'Published', icon: '♻' }
    ];
    const storageKey = 'humas-program-catalog';
    let programs = JSON.parse(localStorage.getItem(storageKey) || 'null') || samplePrograms;
    const activeCategory = new URLSearchParams(location.search).get('kelompok') || 'all';
    let page = 1;
    let sortAscending = null;
    let editing = null;
    const pageSize = 5;
    const rows = programPage.querySelector('[data-program-rows]');
    const search = programPage.querySelector('[data-program-search]');
    const statusFilter = programPage.querySelector('[data-program-status]');
    const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, char => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char]));
    const getFiltered = () => {
        const query = search.value.trim().toLowerCase();
        const filtered = programs.filter(item => (activeCategory === 'all' || item.kind === activeCategory) && (!statusFilter.value || item.status === (statusFilter.value === 'draft' ? 'Draft' : 'Published')) && (!query || `${item.name} ${item.category} ${item.description}`.toLowerCase().includes(query)));
        if (sortAscending !== null) filtered.sort((a, b) => sortAscending ? a.name.localeCompare(b.name) : b.name.localeCompare(a.name));
        return filtered;
    };
    const renderPrograms = () => {
        const filtered = getFiltered();
        const pages = Math.max(1, Math.ceil(filtered.length / pageSize));
        page = Math.min(page, pages);
        const visible = filtered.slice((page - 1) * pageSize, page * pageSize);
        rows.innerHTML = visible.length ? visible.map((item, index) => {
            const number = (page - 1) * pageSize + index + 1;
            const thumbnail = /^data:image\/(?:jpeg|png|webp);base64,[a-z0-9+/=]+$/i.test(item.image ?? '')
                ? `<img class="program-thumb" src="${item.image}" alt="">`
                : `<span class="program-thumb">${escapeHtml(item.icon || '\u2606')}</span>`;
            return `<tr>
                <td>${number}</td><td>${thumbnail}</td><td>${escapeHtml(item.name)}</td>
                <td><span class="program-category">${escapeHtml(item.category)}</span></td>
                <td>${escapeHtml(item.description)}</td><td>${item.status === 'Draft' ? 'Draf' : 'Pratinjau'}</td>
                <td><div class="flex gap-2">
                    <button type="button" class="action-button" data-program-edit="${index}">Edit</button>
                    <button type="button" class="action-button action-button--danger" data-program-delete="${index}">Hapus</button>
                </div></td>
            </tr>`;
        }).join('') : '<tr><td colspan="7">Belum ada program yang sesuai filter.</td></tr>';
        rows.querySelectorAll('[data-program-edit]').forEach(button => {
            button.addEventListener('click', () => editProgram(visible[Number(button.dataset.programEdit)]));
        });
        rows.querySelectorAll('[data-program-delete]').forEach(button => {
            button.addEventListener('click', () => deleteProgram(visible[Number(button.dataset.programDelete)]));
        });
        programPage.querySelector('[data-program-count]').textContent = filtered.length ? `Menampilkan ${((page - 1) * pageSize) + 1} - ${Math.min(page * pageSize, filtered.length)} dari ${filtered.length} data program` : 'Tidak ada program yang sesuai filter';
        programPage.querySelector('[data-program-total]').textContent = programs.length;
        programPage.querySelector('[data-program-drafts]').textContent = String(programs.filter(item => item.status === 'Draft').length).padStart(2, '0');
        programPage.querySelector('[data-program-all-count]').textContent = programs.length;
        programPage.querySelector('[data-program-unggulan-count]').textContent = programs.filter(item => item.kind === 'unggulan').length;
        const pagination = programPage.querySelector('[data-program-pagination]');
        pagination.innerHTML = `<button type="button" data-program-page="${page - 1}" aria-label="Halaman sebelumnya" ${page <= 1 ? 'disabled' : ''}>‹</button>${Array.from({ length: pages }, (_, i) => `<button type="button" class="${i + 1 === page ? 'active' : ''}" data-program-page="${i + 1}" ${i + 1 === page ? 'aria-current="page"' : ''}>${i + 1}</button>`).join('')}<button type="button" data-program-page="${page + 1}" aria-label="Halaman berikutnya" ${page >= pages ? 'disabled' : ''}>›</button>`;
        pagination.querySelectorAll('[data-program-page]').forEach(button => button.addEventListener('click', () => { page = Number(button.dataset.programPage); renderPrograms(); }));
    };
    search.addEventListener('input', () => { page = 1; renderPrograms(); });
    statusFilter.addEventListener('change', () => { page = 1; renderPrograms(); });
    const description = programPage.querySelector('[data-program-description]');
    description.addEventListener('input', () => { programPage.querySelector('[data-program-description-count]').textContent = description.value.length; });
    const imageInput = programPage.querySelector('[data-program-image]');
    const preview = programPage.querySelector('[data-program-image-preview]');
    const uploadCopy = programPage.querySelector('[data-program-upload-copy]');
    let imageData = '';
    imageInput.addEventListener('change', () => {
        const file = imageInput.files[0];
        if (!file) return;
        readPhoto(imageInput, file, 2 * 1024 * 1024, (source) => {
            imageData = source; preview.src = source; preview.hidden = false; uploadCopy.hidden = true;
        });
    });
    const form = programPage.querySelector('[data-program-form]');
    const formTitle = form.querySelector('[data-program-form-title]');
    const cancel = form.querySelector('[data-program-cancel]');

    function setImage(source) {
        imageData = source;
        if (source) preview.src = source;
        else preview.removeAttribute('src');
        preview.hidden = !source;
        uploadCopy.hidden = Boolean(source);
    }

    function resetEditor() {
        form.reset();
        editing = null;
        setImage('');
        description.dispatchEvent(new Event('input'));
        formTitle.textContent = 'Formulir Program & Ekstrakurikuler';
        cancel.hidden = true;
    }

    function editProgram(item) {
        editing = item;
        form.elements.nama.value = item.name;
        form.elements.kategori.value = item.category;
        form.elements.sasaran.value = item.audience ?? '';
        form.elements.pembimbing.value = item.instructor ?? '';
        description.value = item.description;
        description.dispatchEvent(new Event('input'));
        imageInput.value = '';
        setImage(item.image ?? '');
        formTitle.textContent = 'Edit Program & Ekstrakurikuler';
        cancel.hidden = false;
        form.elements.nama.focus();
    }

    async function deleteProgram(item) {
        if (!await confirmAction('local-delete')) return;
        const updated = programs.filter(program => program !== item);
        try {
            localStorage.setItem(storageKey, JSON.stringify(updated));
        } catch {
            notify('error', 'Gagal menghapus program dari browser');
            return;
        }
        programs = updated;
        if (editing === item) resetEditor();
        renderPrograms();
        search.focus();
        notify('success', 'Program dihapus dari pratinjau');
    }

    cancel.addEventListener('click', async () => {
        if (await confirmAction('reset-form')) resetEditor();
    });
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const data = new FormData(form);
        const status = event.submitter?.value === 'terbit' ? 'Published' : 'Draft';
        const name = data.get('nama').trim();
        const category = data.get('kategori');
        const descriptionText = data.get('deskripsi').trim();
        if (!name || !descriptionText) {
            notify('error', 'Lengkapi nama dan deskripsi program');
            return;
        }
        const item = {
            name, category, kind: category.startsWith('Program') ? 'unggulan' : 'ekstrakurikuler',
            audience: data.get('sasaran').trim(), instructor: data.get('pembimbing').trim(),
            description: descriptionText, status, image: imageData, icon: editing?.icon ?? '\u2606',
        };
        const updated = editing ? programs.map(program => program === editing ? item : program) : [item, ...programs];
        if (!saveLocal(storageKey, updated, status)) return;
        programs = updated;
        logActivity('program', 'Program & Ekstrakurikuler', name, status);
        resetEditor();
        page = 1;
        renderPrograms();
    });
    programPage.querySelector('.humas-program-filter').addEventListener('submit', (event) => {
        event.preventDefault();
        sortAscending = sortAscending === null ? true : !sortAscending;
        page = 1;
        renderPrograms();
    });
    renderPrograms();
}
renderHumasDashboard();
document.querySelector('[data-humas-activity-search]')?.addEventListener('input', () => { activityPage = 1; renderHumasDashboard(); });
document.querySelector('[data-humas-activity-filter]')?.addEventListener('change', () => {
    activityPage = 1;
    renderHumasDashboard();
});
document.querySelector('[data-humas-prev]')?.addEventListener('click', () => { activityPage--; renderHumasDashboard(); });
document.querySelector('[data-humas-next]')?.addEventListener('click', () => { activityPage++; renderHumasDashboard(); });
function logActivity(slug, section, title, status) {
    const activities = getActivities();
    activities.unshift({ slug, section, title, status, updatedAt: new Date().toISOString() });
    try {
        localStorage.setItem(activityKey, JSON.stringify(activities));
    } catch {
        notify('error', 'Gagal memperbarui riwayat', 'Aktivitas belum dapat dicatat pada browser ini.');
    }
}

function saveLocal(key, value, status) {
    try {
        localStorage.setItem(key, JSON.stringify(value));
        notify('success', status === 'Draft' ? 'Draft berhasil disimpan' : 'Pratinjau berhasil disimpan', 'Perubahan tersimpan di browser ini.');
        return true;
    } catch {
        notify('error', status === 'Draft' ? 'Gagal menyimpan draft' : 'Gagal menyimpan pratinjau', 'Periksa ruang penyimpanan browser dan coba lagi.');
        return false;
    }
}

function readPhoto(input, file, maximum, onLoad) {
    if (!file) return;
    if (!/^image\/(jpeg|png|webp)$/.test(file.type) || file.size > maximum) {
        showFieldMessage(input, file.size > maximum
            ? 'Ukuran file melebihi batas yang ditentukan.'
            : 'File yang diunggah tidak sesuai format.');
        return;
    }
    showFieldMessage(input, '');
    const reader = new FileReader();
    reader.onload = () => onLoad(reader.result);
    reader.onerror = () => notify('error', 'Gagal mengunggah gambar', 'Foto tidak dapat dibaca. Silakan pilih ulang.');
    reader.readAsDataURL(file);
}

const homeForm = document.querySelector('[data-humas-form="beranda"]');
if (homeForm && !homeForm.elements.namedItem('_method')) {
    const imagePreview = homeForm.querySelector('[data-home-image-preview]');
    const imageEmpty = homeForm.querySelector('[data-home-image-empty]');
    const imageCaption = homeForm.querySelector('[data-home-image-caption]');
    const fileNameLabel = homeForm.querySelector('[data-home-file-name]');
    const imageInputs = [...homeForm.querySelectorAll('[data-home-image], [data-home-image-drop]')];
    const stored = JSON.parse(localStorage.getItem(keyFor('beranda')) || 'null');
    let imageData = stored?.image || '';

    function refreshImage(name) {
        if (imageData) imagePreview.src = imageData;
        else imagePreview.removeAttribute('src');
        imagePreview.hidden = !imageData;
        imageEmpty.hidden = Boolean(imageData);
        imageCaption.hidden = !imageData;
        imageCaption.textContent = imageData ? name : '';
        fileNameLabel.hidden = !imageData;
        fileNameLabel.textContent = imageData ? name : '';
    }

    for (const [name, value] of Object.entries(stored?.fields ?? {})) {
        if (homeForm.elements[name]) homeForm.elements[name].value = value;
    }

    function updateCounts() {
        for (const counter of homeForm.querySelectorAll('[data-count-for]')) {
            counter.textContent = homeForm.elements[counter.dataset.countFor].value.length;
        }
    }
    homeForm.addEventListener('input', updateCounts);
    updateCounts();
    refreshImage(stored?.imageName || 'Banner beranda');
    for (const input of imageInputs) {
        input.addEventListener('change', () => {
            const file = input.files[0];
            readPhoto(input, file, 5 * 1024 * 1024, (photo) => {
                imageData = photo;
                refreshImage(file.name);
            });
        });
    }
    homeForm.querySelector('[data-home-remove]')?.addEventListener('click', async () => {
        if (!await confirmAction('local-delete')) return;
        for (const input of imageInputs) input.value = '';
        imageData = '';
        refreshImage('');
        notify('info', 'Banner dihapus dari formulir');
    });
    homeForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const fields = Object.fromEntries([...new FormData(homeForm)].filter(([, value]) => typeof value === 'string'));
        const status = event.submitter?.value === 'draft' ? 'Draft' : 'Published';
        if (saveLocal(keyFor('beranda'), { fields, image: imageData, imageName: imageCaption.textContent }, status)) {
            logActivity('beranda', 'Beranda', fields.headline, status);
        }
    });
}

const profileEditor = document.querySelector('[data-profile-editor]');
if (profileEditor && !profileEditor.querySelector('input[name="_method"]')) {
    const missionKey = 'humas-demo-profile-missions';
    const defaultMissions = [
        'Menyelenggarakan pendidikan Islam yang integratif antara ilmu umum dan ilmu agama.',
        "Membimbing santri dalam pembiasaan ibadah harian dan tahsin/tahfidz Al-Qur'an.",
        'Mengembangkan potensi bakat, minat, dan kreativitas santri melalui ragam ekstrakurikuler.',
        'Menumbuhkan budaya disiplin, peduli lingkungan, dan sopan santun islami.',
        'Mewujudkan tata kelola madrasah yang transparan, akuntabel, dan berbasis teknologi informasi.'
    ];
    const readMissions = () => JSON.parse(localStorage.getItem(missionKey) || 'null') || defaultMissions;
    const list = profileEditor.querySelector('[data-mission-list]');
    const vision = profileEditor.querySelector('[name="visi"]');
    const visionPreview = profileEditor.querySelector('[data-vision-preview]');
    const visionCount = profileEditor.querySelector('[data-vision-count]');
    const refreshVision = () => { visionPreview.textContent = vision.value.trim() || 'Pratinjau visi akan tampil di sini.'; visionCount.textContent = vision.value.length; };
    vision.addEventListener('input', refreshVision);
    refreshVision();
    function renderMissions() {
        list.innerHTML = readMissions().map((mission, index) => `<li><span class="humas-mission-grip" aria-hidden="true">⠿</span><span class="humas-mission-index">${index + 1}</span><span class="humas-mission-text">${safeText(mission)}<small>Dibuat: Humas Madrasah　•　Tampil Aktif</small></span><span class="humas-mission-actions"><button type="button" data-mission-up="${index}" aria-label="Naikkan urutan" ${index === 0 ? 'disabled' : ''}>⌃</button><button type="button" data-mission-edit="${index}" aria-label="Edit misi" title="Edit misi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m16 4 4 4M4 20l4-.8L19 8a2.12 2.12 0 0 0-3-3L5 16l-1 4Z"/></svg></button><button type="button" data-mission-delete="${index}" aria-label="Hapus misi" title="Hapus misi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/></svg></button><button type="button" data-mission-down="${index}" aria-label="Turunkan urutan" ${index === readMissions().length - 1 ? 'disabled' : ''}>⌄</button></span></li>`).join('');
        let draggedMissionIndex = null;
        list.querySelectorAll('li').forEach((row, index) => {
            row.draggable = true;
            row.addEventListener('dragstart', event => { draggedMissionIndex = index; event.dataTransfer.effectAllowed = 'move'; row.classList.add('dragging'); });
            row.addEventListener('dragend', () => { draggedMissionIndex = null; row.classList.remove('dragging'); });
            row.addEventListener('dragover', event => event.preventDefault());
            row.addEventListener('drop', event => {
                event.preventDefault();
                const targetIndex = index;
                if (draggedMissionIndex === null || draggedMissionIndex === targetIndex) return;
                const items = readMissions();
                const [moved] = items.splice(draggedMissionIndex, 1);
                items.splice(targetIndex, 0, moved);
                localStorage.setItem(missionKey, JSON.stringify(items));
                renderMissions();
            });
        });
        list.querySelectorAll('[data-mission-edit]').forEach((button) => button.addEventListener('click', async () => {
            const items = readMissions();
            const index = Number(button.dataset.missionEdit);
            const changed = await requestText('Edit Butir Misi', items[index]);
            if (!changed) return;
            items[index] = changed;
            localStorage.setItem(missionKey, JSON.stringify(items));
            renderMissions();
            notify('success', 'Butir misi diperbarui di browser');
        }));
        list.querySelectorAll('[data-mission-delete]').forEach((button) => button.addEventListener('click', async () => {
            if (!await confirmAction('local-delete')) return;
            const items = readMissions();
            items.splice(Number(button.dataset.missionDelete), 1);
            localStorage.setItem(missionKey, JSON.stringify(items));
            renderMissions();
            notify('success', 'Butir misi dihapus dari pratinjau');
        }));
        list.querySelectorAll('[data-mission-up], [data-mission-down]').forEach(button => button.addEventListener('click', () => { const items = readMissions(); const index = Number(button.dataset.missionUp ?? button.dataset.missionDown); const target = index + (button.hasAttribute('data-mission-up') ? -1 : 1); if (target < 0 || target >= items.length) return;[items[index], items[target]] = [items[target], items[index]]; localStorage.setItem(missionKey, JSON.stringify(items)); renderMissions(); }));
    }
    renderMissions();
    profileEditor.querySelector('[data-mission-add]').addEventListener('click', async () => {
        const mission = await requestText('Tambah Butir Misi');
        if (!mission) return;
        const items = readMissions();
        items.push(mission);
        localStorage.setItem(missionKey, JSON.stringify(items));
        renderMissions();
        notify('success', 'Butir misi ditambahkan di browser');
    });
    profileEditor.querySelector('[data-profile-form]').addEventListener('submit', (event) => {
        event.preventDefault();
        const status = event.submitter?.value === 'draft' ? 'Draft' : 'Published';
        const fields = { vision: vision.value.trim(), missions: readMissions(), status };
        if (saveLocal(keyFor('profil'), { fields }, status)) {
            logActivity('profil', 'Profil & Visi Misi', 'Pembaruan visi dan misi madrasah', status);
        }
    });
    const saved = JSON.parse(localStorage.getItem(keyFor('profil')) || 'null');
    if (saved?.fields?.vision) { vision.value = saved.fields.vision; refreshVision(); }
    if (saved?.fields?.missions && !localStorage.getItem(missionKey)) {
        localStorage.setItem(missionKey, JSON.stringify(saved.fields.missions));
        renderMissions();
    }
}

const teacherForm = document.querySelector('[data-teacher-create-form]');
if (teacherForm) {
    const photo = teacherForm.querySelector('[data-teacher-create-photo]') || teacherForm.querySelector('input[type="file"]');
    const preview = teacherForm.querySelector('[data-teacher-create-preview]');
    const upload = teacherForm.querySelector('[data-teacher-upload]');
    const description = teacherForm.elements.bio_singkat;
    const count = teacherForm.querySelector('[data-teacher-description-count]');

    if (description && count) {
        const updateCount = () => {
            count.textContent = String(description.value.length);
        };
        description.addEventListener('input', updateCount);
        updateCount();
    }

    if (photo) {
        const maxBytes = Number(photo.dataset.fileMaxBytes) || (3 * 1024 * 1024);
        teacherForm.querySelector('[data-teacher-pick]')?.addEventListener('click', () => photo.click());

        photo.addEventListener('change', () => {
            const file = photo.files?.[0];
            if (!file) return;
            readPhoto(photo, file, maxBytes, (source) => {
                if (preview) {
                    preview.src = source;
                    preview.hidden = false;
                }
                const copy = teacherForm.querySelector('[data-teacher-upload-copy]');
                if (copy) copy.hidden = true;
                const fileName = teacherForm.querySelector('[data-teacher-file-name]');
                if (fileName) fileName.textContent = file.name;
            });
        });

        if (upload) {
            upload.addEventListener('dragover', (event) => event.preventDefault());
            upload.addEventListener('drop', (event) => {
                event.preventDefault();
                if (!event.dataTransfer?.files?.length) return;
                const selected = new DataTransfer();
                selected.items.add(event.dataTransfer.files[0]);
                photo.files = selected.files;
                photo.dispatchEvent(new Event('change', { bubbles: true }));
            });
        }
    }
}

const achievementForm = document.querySelector('[data-achievement-form]');
if (achievementForm) {
    const photo = achievementForm.querySelector('[data-achievement-image]') || achievementForm.querySelector('input[type="file"]');
    const preview = achievementForm.querySelector('[data-achievement-image-preview]');
    const uploadBox = achievementForm.querySelector('[data-achievement-upload]') || photo?.closest('label, span, div');

    if (photo) {
        const maxBytes = Number(photo.dataset.fileMaxBytes) || (3 * 1024 * 1024);
        photo.addEventListener('change', () => {
            const file = photo.files?.[0];
            if (!file) return;
            readPhoto(photo, file, maxBytes, (source) => {
                if (preview) {
                    preview.src = source;
                    preview.hidden = false;
                }
                const copy = achievementForm.querySelector('[data-achievement-upload-copy]');
                if (copy) copy.hidden = true;
                const fileName = achievementForm.querySelector('[data-achievement-file-name]');
                if (fileName) fileName.textContent = file.name;
            });
        });

        if (uploadBox) {
            uploadBox.addEventListener('dragover', (event) => event.preventDefault());
            uploadBox.addEventListener('drop', (event) => {
                event.preventDefault();
                if (!event.dataTransfer?.files?.length) return;
                const selected = new DataTransfer();
                selected.items.add(event.dataTransfer.files[0]);
                photo.files = selected.files;
                photo.dispatchEvent(new Event('change', { bubbles: true }));
            });
        }
    }
}

const contactForm = document.querySelector('[data-contact-form]');
if (contactForm && !contactForm.elements.namedItem('_method')) {
    const contactKey = 'humas-demo-contact';
    function restoreContact() {
        for (const [name, value] of Object.entries(JSON.parse(localStorage.getItem(contactKey) || '{}'))) {
            if (contactForm.elements[name]) contactForm.elements[name].value = value;
        }
    }
    restoreContact();
    contactForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const values = Object.fromEntries(new FormData(contactForm));
        const status = event.submitter?.value === 'draft' ? 'Draft' : 'Published';
        if (saveLocal(contactKey, values, status)) {
            logActivity('kontak', 'Kontak', 'Informasi kontak & media resmi', status);
        }
    });
    contactForm.querySelector('[type="reset"]')?.addEventListener('click', async (event) => {
        event.preventDefault();
        if (!await confirmAction('reset-form')) return;
        contactForm.reset();
        restoreContact();
    });
    contactForm.querySelector('[data-contact-open-map]')?.addEventListener('click', () => {
        const value = contactForm.elements.peta_url.value.trim();
        if (value) window.open(/^https?:\/\//i.test(value) ? value : 'https://' + value, '_blank', 'noopener');
    });
}
