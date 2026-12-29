<div id="modal-revisi" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 bg-navy/70 backdrop-blur-sm">
    <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl overflow-hidden page-view">
        <div class="p-6 bg-crimson text-white flex items-center justify-between">
            <h3 class="font-heading font-extrabold text-lg">Unggah Ulang Dokumen Revisi</h3>
            <button onclick="closeModal('modal-revisi')" class="p-2 rounded-xl hover:bg-white/15">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="form-revisi" class="p-6 space-y-4">
            <input type="hidden" id="rev-id">
            <p id="rev-note-display" class="text-xs bg-orange-50 border border-orange-200 text-orange-800 p-3 rounded-xl font-medium"></p>
            <div>
                <label class="block text-xs font-bold text-navy mb-1.5">Pilih File PDF Revisi (Maks. 2MB)</label>
                <input id="rev-file" type="file" accept=".pdf,application/pdf" required class="w-full text-xs file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-crimson-soft file:text-crimson file:font-bold">
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-crimson text-white font-bold text-sm hover:bg-crimson-dark">Kirim Dokumen Revisi</button>
        </form>
    </div>
</div>
