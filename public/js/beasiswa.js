function cardTemplate(b) {
    return `
        <div class="tilt-card bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex flex-col justify-between" onmousemove="handleTilt(event, this)" onmouseleave="resetTilt(this)">
            <div>
                <div class="flex items-center justify-between gap-2 mb-4">
                    <span class="px-3 py-1 rounded-full bg-crimson-soft text-crimson text-[11px] font-extrabold uppercase tracking-wider">${b.kategori}</span>
                    <span class="text-[11px] font-semibold text-slate-400">Batas: ${b.deadline}</span>
                </div>
                <h3 class="font-heading font-extrabold text-lg text-navy leading-snug mb-2">${b.nama}</h3>
                <p class="text-sm text-slate-600 leading-relaxed mb-5 line-clamp-3">${b.deskripsi}</p>
            </div>
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                <span class="text-xs font-semibold text-slate-500 truncate">${b.sumber}</span>
                <button onclick="openDetailModal(${b.id})" class="shrink-0 inline-flex items-center gap-1 text-xs font-extrabold text-crimson hover:text-crimson-dark">
                    <span>Detail</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>`;
}

function handleTilt(e, el) {
    const rect = el.getBoundingClientRect();
    const x = e.clientX - rect.left, y = e.clientY - rect.top;
    el.style.setProperty('--mouse-x', `${x}px`);
    el.style.setProperty('--mouse-y', `${y}px`);
    const rx = ((y / rect.height) - 0.5) * -7;
    const ry = ((x / rect.width) - 0.5) * 7;
    el.style.transform = `perspective(900px) rotateX(${rx}deg) rotateY(${ry}deg) translateY(-4px)`;
}
function resetTilt(el) {
    el.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg) translateY(0px)';
}

function renderHomePreview() {
    document.getElementById('home-stat-count').textContent = beasiswaList.length;
    document.getElementById('home-beasiswa-preview').innerHTML = beasiswaList.slice(0, 3).map(cardTemplate).join('');
}

function setCategory(cat) {
    activeCategory = cat;
    document.querySelectorAll('.cat-btn').forEach(btn => {
        const act = btn.getAttribute('data-cat') === cat;
        btn.className = act
            ? 'cat-btn px-5 py-2 rounded-full text-xs sm:text-sm font-bold bg-crimson text-white shadow-crimson transition-all'
            : 'cat-btn px-5 py-2 rounded-full text-xs sm:text-sm font-bold bg-white text-slate-600 border border-slate-200 hover:border-crimson/40 hover:text-crimson transition-all';
    });
    renderPublicBeasiswa();
}

function renderPublicBeasiswa() {
    const q = document.getElementById('search-input').value.trim().toLowerCase();
    const filtered = beasiswaList.filter(b =>
        (activeCategory === 'Semua' || b.kategori === activeCategory) &&
        (b.nama.toLowerCase().includes(q) || b.deskripsi.toLowerCase().includes(q) || b.sumber.toLowerCase().includes(q))
    );
    const grid = document.getElementById('beasiswa-grid');
    grid.innerHTML = filtered.length
        ? filtered.map(cardTemplate).join('')
        : `<div class="col-span-full text-center py-12 bg-white rounded-3xl border border-slate-200 text-slate-500 font-semibold">Tidak ada beasiswa yang cocok.</div>`;
}

function openDetailModal(id) {
    const b = beasiswaList.find(i => i.id === id);
    if (!b) return;
    document.getElementById('detail-cat').textContent = b.kategori;
    document.getElementById('detail-title').textContent = b.nama;
    document.getElementById('detail-desc').textContent = b.deskripsi;
    document.getElementById('detail-req').textContent = b.persyaratan;
    document.getElementById('detail-doc').textContent = b.dokumen;
    document.getElementById('detail-deadline').textContent = b.deadline;
    document.getElementById('detail-source').textContent = b.sumber;
    document.getElementById('detail-apply-btn').onclick = () => {
        closeModal('modal-detail');
        if (!currentUser || currentUser.role !== 'mahasiswa') openAuthModal('mahasiswa');
        else {
            navigate('mhs-pendaftaran');
            document.getElementById('apply-beasiswa-id').value = b.id;
        }
    };
    const m = document.getElementById('modal-detail');
    m.classList.remove('hidden'); m.classList.add('flex');
}

function renderAdminBeasiswaTable() {
    document.getElementById('adm-crud-tbody').innerHTML = beasiswaList.map(b => `
        <tr class="hover:bg-slate-50/70">
            <td class="py-4 px-5 font-bold text-navy">${b.nama}</td>
            <td class="py-4 px-5"><span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">${b.kategori}</span></td>
            <td class="py-4 px-5 text-xs text-slate-500">${b.deadline}</td>
            <td class="py-4 px-5 text-xs text-slate-600">${b.sumber}</td>
            <td class="py-4 px-5 text-right space-x-1.5">
                <button onclick="openBeasiswaFormModal(${b.id})" class="px-3 py-1.5 rounded-lg bg-slate-100 text-navy text-xs font-bold hover:bg-slate-200">Edit</button>
                <button onclick="deleteBeasiswa(${b.id})" class="px-3 py-1.5 rounded-lg bg-rose-50 text-crimson text-xs font-bold hover:bg-crimson hover:text-white">Hapus</button>
            </td>
        </tr>`).join('');
}

function openBeasiswaFormModal(id = null) {
    const f = document.getElementById('form-beasiswa-crud');
    f.reset();
    if (id) {
        const b = beasiswaList.find(i => i.id === id);
        document.getElementById('bform-title').textContent = 'Edit Informasi Beasiswa';
        document.getElementById('bform-id').value = b.id;
        document.getElementById('bform-nama').value = b.nama;
        document.getElementById('bform-kategori').value = b.kategori;
        document.getElementById('bform-deadline').value = b.deadline;
        document.getElementById('bform-sumber').value = b.sumber;
        document.getElementById('bform-deskripsi').value = b.deskripsi;
        document.getElementById('bform-persyaratan').value = b.persyaratan;
        document.getElementById('bform-dokumen').value = b.dokumen;
    } else {
        document.getElementById('bform-title').textContent = 'Tambah Beasiswa Baru';
        document.getElementById('bform-id').value = '';
    }
    const m = document.getElementById('modal-beasiswa-form');
    m.classList.remove('hidden'); m.classList.add('flex');
}

document.getElementById('form-beasiswa-crud').addEventListener('submit', function(e) {
    e.preventDefault();
    const idVal = document.getElementById('bform-id').value;
    const payload = {
        id: idVal ? Number(idVal) : Date.now(),
        nama: document.getElementById('bform-nama').value.trim(),
        kategori: document.getElementById('bform-kategori').value,
        deadline: document.getElementById('bform-deadline').value,
        sumber: document.getElementById('bform-sumber').value.trim(),
        deskripsi: document.getElementById('bform-deskripsi').value.trim(),
        persyaratan: document.getElementById('bform-persyaratan').value.trim(),
        dokumen: document.getElementById('bform-dokumen').value.trim()
    };
    if (idVal) {
        const idx = beasiswaList.findIndex(b => b.id === Number(idVal));
        if (idx !== -1) beasiswaList[idx] = payload;
        addLog(`Admin memperbarui beasiswa: ${payload.nama}`);
    } else {
        beasiswaList.unshift(payload);
        addLog(`Admin menambahkan beasiswa baru: ${payload.nama}`);
    }
    saveState();
    closeModal('modal-beasiswa-form');
    renderAdminBeasiswaTable();
    showToast('Data beasiswa berhasil disimpan.');
});

function deleteBeasiswa(id) {
    const b = beasiswaList.find(i => i.id === id);
    beasiswaList = beasiswaList.filter(i => i.id !== id);
    addLog(`Admin menghapus beasiswa: ${b ? b.nama : ''}`);
    saveState();
    renderAdminBeasiswaTable();
    showToast('Beasiswa telah dihapus.');
}
