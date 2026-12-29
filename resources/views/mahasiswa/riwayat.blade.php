<section id="page-mhs-riwayat" class="hidden page-view max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-crimson-soft text-crimson text-xs font-extrabold uppercase tracking-wider mb-2">Pemantauan Status</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy">Riwayat & Status Pengajuan</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">*Status <strong>Terverifikasi</strong> bukan berarti otomatis diterima sebagai penerima beasiswa.</p>
        </div>
        <button onclick="navigate('mhs-pendaftaran')" class="btn-shimmer px-5 py-2.5 rounded-xl bg-gradient-to-r from-crimson-dark via-crimson to-crimson-light text-white text-sm font-bold shadow-crimson w-fit">
            + Pengajuan Baru
        </button>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-soft overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="py-4 px-5 font-bold">Program Beasiswa</th>
                        <th class="py-4 px-5 font-bold">Tanggal</th>
                        <th class="py-4 px-5 font-bold">Dokumen PDF</th>
                        <th class="py-4 px-5 font-bold">Status & Catatan Admin</th>
                        <th class="py-4 px-5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="mhs-history-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
            </table>
        </div>
    </div>
</section>
