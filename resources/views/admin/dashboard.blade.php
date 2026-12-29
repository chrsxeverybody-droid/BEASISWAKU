<section id="page-adm-dashboard" class="hidden page-view max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-navy text-white text-xs font-extrabold uppercase tracking-wider mb-2">Panel Administrator</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy">Dashboard Admin BEASISWA-KU</h2>
            <p class="text-sm text-slate-500 mt-1">Ringkasan data beasiswa, statistik pengajuan mahasiswa, dan aktivitas pengelolaan terbaru.</p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="navigate('adm-beasiswa')" class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm font-bold text-navy hover:border-crimson hover:text-crimson transition-colors">Kelola Beasiswa</button>
            <button onclick="navigate('adm-pengajuan')" class="btn-shimmer px-4 py-2.5 rounded-xl bg-gradient-to-r from-crimson-dark via-crimson to-crimson-light text-white text-sm font-bold shadow-crimson">Verifikasi Pengajuan</button>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Jumlah Beasiswa</p>
            <p id="adm-stat-beasiswa" class="text-3xl font-extrabold text-navy mt-2">0</p>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Pengajuan Masuk</p>
            <p id="adm-stat-pengajuan" class="text-3xl font-extrabold text-crimson mt-2">0</p>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Menunggu Verifikasi</p>
            <p id="adm-stat-pending" class="text-3xl font-extrabold text-amber-600 mt-2">0</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-6 bg-white rounded-3xl p-6 border border-slate-200 shadow-soft">
            <h3 class="font-heading font-bold text-lg text-navy mb-4">Distribusi Status Pengajuan</h3>
            <div id="adm-bar-chart" class="space-y-3.5"></div>
        </div>
        <div class="lg:col-span-6 bg-white rounded-3xl p-6 border border-slate-200 shadow-soft">
            <h3 class="font-heading font-bold text-lg text-navy mb-4">Log Aktivitas Terbaru</h3>
            <ul id="adm-activity-log" class="space-y-3 text-sm"></ul>
        </div>
    </div>
</section>
