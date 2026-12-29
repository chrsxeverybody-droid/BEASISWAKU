<section id="page-mhs-dashboard" class="hidden page-view max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <span class="inline-block px-3 py-1 rounded-full bg-crimson-soft text-crimson text-xs font-extrabold uppercase tracking-wider mb-2">Dashboard Mahasiswa</span>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-navy">Selamat Datang, <span id="mhs-dash-name">Mahasiswa</span></h2>
        <p id="mhs-dash-meta" class="text-sm text-slate-500 mt-1"></p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Pengajuan</p>
            <p id="mhs-stat-total" class="text-3xl font-extrabold text-navy mt-2">0</p>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Sedang Diproses</p>
            <p id="mhs-stat-proses" class="text-3xl font-extrabold text-amber-600 mt-2">0</p>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Terverifikasi</p>
            <p id="mhs-stat-verified" class="text-3xl font-extrabold text-emerald-600 mt-2">0</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-10">
        <button onclick="navigate('mhs-pendaftaran')" class="text-left p-6 rounded-3xl bg-gradient-to-br from-crimson-dark via-crimson to-crimson-light text-white shadow-crimson hover:-translate-y-0.5 transition-all">
            <h3 class="font-heading font-extrabold text-xl">Ajukan Beasiswa Baru &rarr;</h3>
            <p class="text-xs sm:text-sm text-rose-100 mt-1.5">Lengkapi data diri dan unggah berkas PDF persyaratan (maks. 2MB).</p>
        </button>
        <button onclick="navigate('mhs-riwayat')" class="text-left p-6 rounded-3xl bg-white border border-slate-200 shadow-sm hover:border-crimson/40 hover:-translate-y-0.5 transition-all">
            <h3 class="font-heading font-extrabold text-xl text-navy">Pantau Riwayat & Status &rarr;</h3>
            <p class="text-xs sm:text-sm text-slate-500 mt-1.5">Lihat perkembangan 5 status verifikasi resmi dan unggah revisi jika diperlukan.</p>
        </button>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-soft overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-heading font-bold text-lg text-navy">Aktivitas Pengajuan Terbaru</h3>
            <button onclick="navigate('mhs-riwayat')" class="text-xs font-extrabold text-crimson hover:underline">Lihat Semua</button>
        </div>
        <div id="mhs-dash-recent" class="p-6"></div>
    </div>
</section>
