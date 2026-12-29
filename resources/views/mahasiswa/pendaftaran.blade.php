<section id="page-mhs-pendaftaran" class="hidden page-view max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-6">
        <span class="inline-block px-3 py-1 rounded-full bg-crimson-soft text-crimson text-xs font-extrabold uppercase tracking-wider mb-2">Pengajuan Online</span>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-navy">Formulir Pendaftaran Beasiswa</h2>
        <p class="text-sm text-slate-500 mt-1">Pastikan seluruh data diri dan dokumen PDF yang diunggah sudah sesuai persyaratan.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-soft overflow-hidden">
        <div class="bg-gradient-to-r from-navy to-navy-slate p-6 text-white">
            <h3 class="font-heading font-bold text-lg">Data Pengajuan & Dokumen</h3>
            <p class="text-xs text-slate-300 mt-0.5">Format wajib: PDF (.pdf) &bull; Ukuran maksimal: 2 MB</p>
        </div>
        <form id="mhs-apply-form" class="p-6 sm:p-8 space-y-5">
            <div>
                <label class="block text-xs font-bold text-navy mb-1.5">Pilih Program Beasiswa</label>
                <select id="apply-beasiswa-id" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-crimson/25 focus:border-crimson"></select>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-navy mb-1.5">IPK Terakhir (Skala 4.00)</label>
                    <input id="apply-ipk" type="number" step="0.01" min="0" max="4" required placeholder="3.75" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-crimson/25 focus:border-crimson">
                </div>
                <div>
                    <label class="block text-xs font-bold text-navy mb-1.5">Semester Aktif</label>
                    <input id="apply-semester" type="number" min="1" max="14" required placeholder="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-crimson/25 focus:border-crimson">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-navy mb-1.5">Motivasi & Rencana Penggunaan Beasiswa</label>
                <textarea id="apply-motivasi" rows="3" required placeholder="Tuliskan alasan Anda mengajukan beasiswa ini..." class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-crimson/25 focus:border-crimson"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-navy mb-1.5">Upload Berkas Persyaratan (PDF, Maks. 2MB)</label>
                <div id="pdf-dropzone" class="border-2 border-dashed border-slate-300 rounded-2xl p-6 text-center cursor-pointer hover:border-crimson transition-colors bg-slate-50">
                    <input id="apply-pdf" type="file" accept=".pdf,application/pdf" class="hidden">
                    <svg class="w-9 h-9 text-crimson mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    <p id="pdf-filename" class="text-sm font-semibold text-slate-700">Klik atau seret file PDF ke sini</p>
                    <p class="text-xs text-slate-400 mt-1">Hanya file .pdf &bull; Maksimal 2 MB</p>
                </div>
                <p id="pdf-error" class="text-xs font-bold text-crimson mt-1.5 hidden"></p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <button type="button" onclick="navigate('mhs-dashboard')" class="sm:w-1/3 py-3 rounded-xl bg-slate-100 text-slate-700 font-bold text-sm hover:bg-slate-200 transition-colors">Batal</button>
                <button type="submit" class="btn-shimmer sm:w-2/3 py-3 rounded-xl bg-gradient-to-r from-crimson-dark via-crimson to-crimson-light text-white font-bold text-sm shadow-crimson">
                    Kirim Pengajuan Beasiswa
                </button>
            </div>
        </form>
    </div>
</section>
