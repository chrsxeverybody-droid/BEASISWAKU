function statusBadge(s) {
    const map = {
        'Menunggu verifikasi': 'bg-amber-50 text-amber-700 border-amber-200',
        'Sedang diverifikasi': 'bg-blue-50 text-blue-700 border-blue-200',
        'Perlu perbaikan dokumen': 'bg-orange-50 text-orange-700 border-orange-200',
        'Terverifikasi': 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'Ditolak': 'bg-rose-50 text-crimson border-rose-200'
    };
    return `<span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-bold border ${map[s] || 'bg-slate-100 text-slate-600'}">${s}</span>`;
}

function renderMahasiswaDashboard() {
    document.getElementById('mhs-dash-name').textContent = currentUser.nama;
    document.getElementById('mhs-dash-meta').textContent = `NIM: ${currentUser.nim} • ${currentUser.prodi || 'Mahasiswa Aktif'}`;
    const myApps = applications.filter(a => a.mhsNim === currentUser.nim);
    document.getElementById('mhs-stat-total').textContent = myApps.length;
    document.getElementById('mhs-stat-proses').textContent = myApps.filter(a => a.status === 'Menunggu verifikasi' || a.status === 'Sedang diverifikasi').length;
    document.getElementById('mhs-stat-verified').textContent = myApps.filter(a => a.status === 'Terverifikasi').length;

    const box = document.getElementById('mhs-dash-recent');
    box.innerHTML = myApps.length
        ? `<div class="space-y-3">${myApps.slice(0, 3).map(a => `
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                <div>
                    <p class="font-bold text-navy text-sm">${a.beasiswaNama}</p>
                    <p class="text-xs text-slate-500">Diajukan ${a.tanggal} &bull; ${a.dokumen}</p>
                </div>
                ${statusBadge(a.status)}
            </div>`).join('')}</div>`
        : `<p class="text-sm text-slate-400">Belum ada pengajuan beasiswa. Klik tombol "Ajukan Beasiswa Baru" di atas.</p>`;
}

function renderPendaftaranSelect() {
    document.getElementById('apply-beasiswa-id').innerHTML = beasiswaList.map(b => `<option value="${b.id}">${b.nama}</option>`).join('');
}

function renderMahasiswaRiwayat() {
    const myApps = applications.filter(a => a.mhsNim === currentUser.nim);
    const tb = document.getElementById('mhs-history-tbody');
    tb.innerHTML = myApps.length ? myApps.map(a => `
        <tr class="hover:bg-slate-50/70">
            <td class="py-4 px-5 font-bold text-navy">${a.beasiswaNama}</td>
            <td class="py-4 px-5 text-xs text-slate-500">${a.tanggal}</td>
            <td class="py-4 px-5 text-xs font-semibold text-crimson">${a.dokumen}</td>
            <td class="py-4 px-5">
                ${statusBadge(a.status)}
                ${a.catatan ? `<p class="text-[11px] text-slate-500 mt-1 italic">"${a.catatan}"</p>` : ''}
            </td>
            <td class="py-4 px-5 text-right">
                ${a.status === 'Perlu perbaikan dokumen'
                    ? `<button onclick="openRevisiModal(${a.id})" class="px-3 py-1.5 rounded-lg bg-orange-100 text-orange-800 text-xs font-extrabold hover:bg-orange-200">Upload Revisi</button>`
                    : `<span class="text-xs text-slate-400">-</span>`}
            </td>
        </tr>`).join('') : `<tr><td colspan="5" class="py-10 text-center text-slate-400 text-sm">Belum ada riwayat pengajuan.</td></tr>`;
}

const dropzone = document.getElementById('pdf-dropzone');
const pdfInput = document.getElementById('apply-pdf');
const pdfErr = document.getElementById('pdf-error');
const pdfName = document.getElementById('pdf-filename');

dropzone.addEventListener('click', () => pdfInput.click());
dropzone.addEventListener('dragover', e => { e.preventDefault(); dropzone.classList.add('dropzone-active'); });
dropzone.addEventListener('dragleave', () => dropzone.classList.remove('dropzone-active'));
dropzone.addEventListener('drop', e => {
    e.preventDefault();
    dropzone.classList.remove('dropzone-active');
    if (e.dataTransfer.files[0]) validatePdf(e.dataTransfer.files[0]);
});
pdfInput.addEventListener('change', e => { if (e.target.files[0]) validatePdf(e.target.files[0]); });

function validatePdf(file) {
    pdfErr.classList.add('hidden');
    if (!file.name.toLowerCase().endsWith('.pdf')) {
        pdfErr.textContent = 'Format file wajib PDF (.pdf)!';
        pdfErr.classList.remove('hidden'); selectedPdfFile = null; return;
    }
    if (file.size > 2 * 1024 * 1024) {
        pdfErr.textContent = 'Ukuran file melebihi batas 2 MB!';
        pdfErr.classList.remove('hidden'); selectedPdfFile = null; return;
    }
    selectedPdfFile = file;
    pdfName.textContent = `${file.name} (${(file.size / 1024).toFixed(0)} KB)`;
    pdfName.classList.add('text-crimson');
}

document.getElementById('mhs-apply-form').addEventListener('submit', function(e) {
    e.preventDefault();
    if (!selectedPdfFile) {
        pdfErr.textContent = 'Silakan unggah berkas PDF persyaratan!';
        pdfErr.classList.remove('hidden'); return;
    }
    const bId = Number(document.getElementById('apply-beasiswa-id').value);
    const b = beasiswaList.find(i => i.id === bId);
    applications.unshift({
        id: Date.now(),
        beasiswaId: bId,
        beasiswaNama: b ? b.nama : 'Beasiswa',
        mhsNama: currentUser.nama,
        mhsNim: currentUser.nim,
        ipk: document.getElementById('apply-ipk').value,
        semester: document.getElementById('apply-semester').value,
        motivasi: document.getElementById('apply-motivasi').value.trim(),
        dokumen: selectedPdfFile.name,
        tanggal: new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }),
        status: 'Menunggu verifikasi',
        catatan: ''
    });
    addLog(`${currentUser.nama} mengajukan ${b ? b.nama : 'beasiswa'}.`);
    saveState();
    this.reset();
    selectedPdfFile = null;
    pdfName.textContent = 'Klik atau seret file PDF ke sini';
    pdfName.classList.remove('text-crimson');
    launchConfetti();
    showToast('Pengajuan beasiswa berhasil dikirim!');
    navigate('mhs-riwayat');
});

function openRevisiModal(id) {
    const a = applications.find(i => i.id === id);
    if (!a) return;
    document.getElementById('rev-id').value = a.id;
    document.getElementById('rev-note-display').textContent = `Catatan Admin: "${a.catatan || 'Harap perbarui dokumen PDF Anda.'}"`;
    const m = document.getElementById('modal-revisi');
    m.classList.remove('hidden'); m.classList.add('flex');
}

document.getElementById('form-revisi').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = Number(document.getElementById('rev-id').value);
    const file = document.getElementById('rev-file').files[0];
    if (!file || !file.name.toLowerCase().endsWith('.pdf') || file.size > 2 * 1024 * 1024) {
        showToast('File revisi harus PDF maks. 2 MB!'); return;
    }
    const a = applications.find(i => i.id === id);
    if (a) {
        a.dokumen = file.name;
        a.status = 'Menunggu verifikasi';
        addLog(`${a.mhsNama} mengunggah ulang revisi dokumen.`);
        saveState();
    }
    this.reset();
    closeModal('modal-revisi');
    renderMahasiswaRiwayat();
    showToast('Dokumen revisi berhasil dikirim ulang!');
});
