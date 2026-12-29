<div id="modal-beasiswa-form" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 bg-navy/70 backdrop-blur-sm">
    <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl overflow-hidden page-view max-h-[90vh] flex flex-col">
        <div class="p-6 bg-navy text-white flex items-center justify-between">
            <h3 id="bform-title" class="font-heading font-extrabold text-lg">Tambah Beasiswa</h3>
            <button onclick="closeModal('modal-beasiswa-form')" class="p-2 rounded-xl hover:bg-white/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="form-beasiswa-crud" class="p-6 space-y-3.5 overflow-y-auto">
            <input type="hidden" id="bform-id">
            <div>
                <label class="block text-xs font-bold text-navy mb-1">Nama Beasiswa</label>
                <input id="bform-nama" type="text" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">Kategori</label>
                    <select id="bform-kategori" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                        <option value="Prestasi">Prestasi</option>
                        <option value="Bantuan Biaya">Bantuan Biaya</option>
                        <option value="Riset">Riset</option>
                        <option value="Eksternal">Eksternal</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">Batas Waktu</label>
                    <input id="bform-deadline" type="date" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-navy mb-1">Sumber / Penyelenggara</label>
                <input id="bform-sumber" type="text" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-navy mb-1">Deskripsi</label>
                <textarea id="bform-deskripsi" rows="2" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-navy mb-1">Persyaratan</label>
                <textarea id="bform-persyaratan" rows="2" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-navy mb-1">Dokumen Dibutuhkan</label>
                <input id="bform-dokumen" type="text" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-crimson text-white font-bold text-sm hover:bg-crimson-dark transition-colors">Simpan Data Beasiswa</button>
        </form>
    </div>
</div>
