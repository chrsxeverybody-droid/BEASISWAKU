function renderAdminDashboard() {
    document.getElementById('adm-stat-beasiswa').textContent = beasiswaList.length;
    document.getElementById('adm-stat-pengajuan').textContent = applications.length;
    document.getElementById('adm-stat-pending').textContent = applications.filter(a => a.status === 'Menunggu verifikasi').length;
    const statuses = ['Menunggu verifikasi', 'Sedang diverifikasi', 'Perlu perbaikan dokumen', 'Terverifikasi', 'Ditolak'];
    const total = Math.max(applications.length, 1);
    document.getElementById('adm-bar-chart').innerHTML = statuses.map(s => {
        const c = applications.filter(a => a.status === s).length;
        const pct = Math.round((c / total) * 100);
        return `
            <div class="flex items-center gap-3 text-xs">
                <span class="w-40 truncate text-slate-600 font-medium">${s}</span>
                <div class="flex-1 h-2.5 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-crimson-dark to-crimson-light rounded-full" style="width:${pct}%"></div>
                </div>
                <span class="w-6 text-right font-bold text-navy">${c}</span>
            </div>`;
    }).join('');
    document.getElementById('adm-activity-log').innerHTML = activityLogs.map(l => `
        <li class="flex items-start gap-2.5 text-slate-600"><span class="w-2 h-2 rounded-full bg-crimson mt-1.5 shrink-0"></span><span>${l}</span></li>
    `).join('');
}

function renderAdminPengajuanTable() {
    document.getElementById('adm-verif-tbody').innerHTML = applications.map(a => `
        <tr class="hover:bg-slate-50/70">
            <td class="py-4 px-5"><p class="font-bold text-navy">${a.mhsNama}</p><p class="text-[11px] text-slate-500">${a.mhsNim} &bull; IPK ${a.ipk}</p></td>
            <td class="py-4 px-5 text-slate-700 font-medium">${a.beasiswaNama}</td>
            <td class="py-4 px-5 text-xs text-crimson font-semibold">${a.dokumen}</td>
            <td class="py-4 px-5">${statusBadge(a.status)}</td>
            <td class="py-4 px-5 text-right"><button onclick="openVerifModal(${a.id})" class="px-3.5 py-1.5 rounded-lg bg-crimson-soft text-crimson text-xs font-extrabold hover:bg-crimson hover:text-white transition-colors">Periksa</button></td>
        </tr>`).join('');
}

function openVerifModal(id) {
    const a = applications.find(i => i.id === id);
    if (!a) return;
    document.getElementById('verif-id').value = a.id;
    document.getElementById('verif-sub').textContent = `${a.mhsNama} — ${a.beasiswaNama}`;
    document.getElementById('verif-doc-name').textContent = a.dokumen;
    document.getElementById('verif-meta').textContent = `IPK ${a.ipk} / Semester ${a.semester}`;
    document.getElementById('verif-status').value = a.status;
    document.getElementById('verif-note').value = a.catatan || '';
    const m = document.getElementById('modal-verif');
    m.classList.remove('hidden'); m.classList.add('flex');
}

document.getElementById('form-verif').addEventListener('submit', function(e) {
    e.preventDefault();
    const id = Number(document.getElementById('verif-id').value);
    const a = applications.find(i => i.id === id);
    if (a) {
        a.status = document.getElementById('verif-status').value;
        a.catatan = document.getElementById('verif-note').value.trim();
        addLog(`Admin memperbarui status ${a.mhsNama} menjadi "${a.status}".`);
        saveState();
    }
    closeModal('modal-verif');
    renderAdminPengajuanTable();
    showToast('Hasil verifikasi disimpan.');
});
