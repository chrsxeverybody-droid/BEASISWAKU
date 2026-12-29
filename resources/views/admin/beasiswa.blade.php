<section id="page-adm-beasiswa" class="hidden page-view max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-navy text-white text-xs font-extrabold uppercase tracking-wider mb-2">CRUD Master Data</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy">Kelola Informasi Beasiswa</h2>
            <p class="text-sm text-slate-500 mt-1">Tambah, perbarui, atau hapus program beasiswa beserta syarat dan batas waktu pendaftaran.</p>
        </div>
        <button onclick="openBeasiswaFormModal()" class="btn-shimmer px-5 py-2.5 rounded-xl bg-gradient-to-r from-crimson-dark via-crimson to-crimson-light text-white text-sm font-bold shadow-crimson w-fit">
            + Tambah Beasiswa
        </button>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-soft overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="py-4 px-5 font-bold">Nama Beasiswa</th>
                        <th class="py-4 px-5 font-bold">Kategori</th>
                        <th class="py-4 px-5 font-bold">Batas Waktu</th>
                        <th class="py-4 px-5 font-bold">Sumber Informasi</th>
                        <th class="py-4 px-5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="adm-crud-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
            </table>
        </div>
    </div>
</section>
