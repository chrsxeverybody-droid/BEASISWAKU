<div id="modal-detail" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 bg-navy/70 backdrop-blur-sm">
    <div class="bg-white rounded-3xl max-w-lg w-full shadow-2xl overflow-hidden page-view max-h-[90vh] flex flex-col">
        <div class="p-6 border-b border-slate-100 flex items-start justify-between gap-4">
            <div>
                <span id="detail-cat" class="inline-block px-3 py-1 rounded-full bg-crimson-soft text-crimson text-xs font-bold mb-2">Kategori</span>
                <h3 id="detail-title" class="font-heading font-extrabold text-xl text-navy">Nama Beasiswa</h3>
            </div>
            <button onclick="closeModal('modal-detail')" class="p-2 rounded-xl text-slate-400 hover:bg-slate-100 hover:text-navy">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="p-6 space-y-4 overflow-y-auto text-sm text-slate-600">
            <p id="detail-desc" class="leading-relaxed"></p>
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                <p class="font-bold text-navy text-xs uppercase tracking-wider mb-1">Persyaratan & Kriteria</p>
                <p id="detail-req" class="leading-relaxed"></p>
            </div>
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                <p class="font-bold text-navy text-xs uppercase tracking-wider mb-1">Dokumen Dibutuhkan</p>
                <p id="detail-doc" class="leading-relaxed"></p>
            </div>
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-crimson-soft/60 border border-crimson/15">
                    <p class="font-bold text-crimson uppercase">Periode & Batas Waktu</p>
                    <p id="detail-deadline" class="font-semibold text-navy mt-0.5"></p>
                </div>
                <div class="p-3 rounded-xl bg-slate-100 border border-slate-200">
                    <p class="font-bold text-slate-500 uppercase">Sumber Informasi</p>
                    <p id="detail-source" class="font-semibold text-navy mt-0.5"></p>
                </div>
            </div>
        </div>
        <div class="p-5 border-t border-slate-100 flex items-center justify-end gap-3 bg-slate-50">
            <button onclick="closeModal('modal-detail')" class="px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-sm font-bold text-slate-600 hover:bg-slate-100">Tutup</button>
            <button id="detail-apply-btn" class="btn-shimmer px-6 py-2.5 rounded-xl bg-gradient-to-r from-crimson-dark via-crimson to-crimson-light text-white text-sm font-bold shadow-crimson">Ajukan Sekarang</button>
        </div>
    </div>
</div>
