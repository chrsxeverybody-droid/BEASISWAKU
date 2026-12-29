<div id="modal-verif" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 bg-navy/70 backdrop-blur-sm">
    <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl overflow-hidden page-view">
        <div class="p-6 bg-navy text-white flex items-center justify-between">
            <div>
                <h3 class="font-heading font-extrabold text-lg">Verifikasi Pengajuan</h3>
                <p id="verif-sub" class="text-xs text-slate-300 mt-0.5"></p>
            </div>
            <button onclick="closeModal('modal-verif')" class="p-2 rounded-xl hover:bg-white/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="form-verif" class="p-6 space-y-4">
            <input type="hidden" id="verif-id">
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-1">
                <p><strong class="text-navy">Dokumen PDF:</strong> <span id="verif-doc-name" class="text-crimson font-semibold"></span></p>
                <p><strong class="text-navy">IPK / Semester:</strong> <span id="verif-meta"></span></p>
            </div>
            <div>
                <label class="block text-xs font-bold text-navy mb-1.5">Status Verifikasi</label>
                <select id="verif-status" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                    <option value="Menunggu verifikasi">Menunggu verifikasi</option>
                    <option value="Sedang diverifikasi">Sedang diverifikasi</option>
                    <option value="Perlu perbaikan dokumen">Perlu perbaikan dokumen</option>
                    <option value="Terverifikasi">Terverifikasi</option>
                    <option value="Ditolak">Ditolak</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-navy mb-1.5">Catatan / Keterangan Revisi</label>
                <textarea id="verif-note" rows="3" placeholder="Berikan keterangan hasil pemeriksaan dokumen..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm"></textarea>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-crimson text-white font-bold text-sm hover:bg-crimson-dark transition-colors">Simpan Hasil Verifikasi</button>
        </form>
    </div>
</div>
