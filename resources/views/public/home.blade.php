<section id="page-public-home" class="page-view">
    <div class="aurora-bg min-h-[540px] flex items-center relative">
        <div class="aurora-blob aurora-1"></div>
        <div class="aurora-blob aurora-2"></div>
        <div class="aurora-blob aurora-3"></div>
        <canvas id="hero-particles" class="absolute inset-0 w-full h-full pointer-events-none"></canvas>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 relative z-10 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 text-center lg:text-left space-y-6">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/20 backdrop-blur-md text-rose-200 text-xs font-bold uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-crimson-light animate-ping"></span>
                        Portal Beasiswa Resmi &bull; SDG 4 Quality Education
                    </div>
                    <h1 class="text-3xl sm:text-5xl font-extrabold text-white leading-[1.15] tracking-tight">
                        Temukan & Ajukan <span class="text-transparent bg-clip-text bg-gradient-to-r from-rose-300 via-rose-100 to-white">Beasiswa Impianmu</span> di Telkom University Surabaya
                    </h1>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-xl mx-auto lg:mx-0">
                        Satu platform terpusat untuk mencari informasi, memeriksa persyaratan, mengunggah dokumen PDF, dan memantau status pengajuan beasiswa secara transparan.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3.5 pt-1">
                        <button onclick="navigate('public-beasiswa')" class="btn-shimmer w-full sm:w-auto px-7 py-3.5 rounded-2xl bg-gradient-to-r from-crimson-light via-crimson to-crimson-dark text-white font-bold text-sm shadow-crimson hover:-translate-y-0.5 transition-all">
                            Lihat Semua Beasiswa &rarr;
                        </button>
                        <button id="hero-secondary-cta" onclick="openAuthModal('mahasiswa')" class="w-full sm:w-auto px-7 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/25 backdrop-blur-md text-white font-bold text-sm transition-all">
                            Login / Daftar Mahasiswa
                        </button>
                    </div>
                    <div id="hero-user-banner" class="hidden mt-2 inline-flex flex-wrap items-center justify-center lg:justify-start gap-3 px-4 py-2.5 rounded-2xl bg-white/10 border border-white/20 backdrop-blur-md text-xs text-rose-100">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span id="hero-user-greeting">Selamat datang kembali!</span>
                        <button id="hero-user-dash-btn" class="px-3 py-1 rounded-lg bg-white text-navy font-bold hover:bg-rose-50 transition-colors">Buka Dashboard</button>
                    </div>
                </div>

                <div class="lg:col-span-5 grid grid-cols-2 gap-4">
                    <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-3xl p-6 text-white">
                        <p id="home-stat-count" class="font-heading font-extrabold text-3xl sm:text-4xl text-rose-200">6</p>
                        <p class="text-xs sm:text-sm text-slate-300 mt-1">Program Beasiswa Aktif</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-3xl p-6 text-white">
                        <p class="font-heading font-extrabold text-3xl sm:text-4xl text-white">95%</p>
                        <p class="text-xs sm:text-sm text-slate-300 mt-1">Kemudahan Akses</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-3xl p-6 text-white col-span-2 flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-widest text-rose-200 font-bold">Transparansi Penuh</p>
                            <p class="font-heading font-bold text-lg mt-0.5">5 Tahap Status Verifikasi</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-crimson-light/30 border border-rose-300/30 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-rose-100" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-navy-slate border-y border-white/10 py-4 overflow-hidden">
        <div class="marquee-track flex items-center gap-12 text-slate-300 text-xs sm:text-sm font-bold tracking-widest uppercase">
            <span>&bull; Yayasan Pendidikan Telkom</span>
            <span>&bull; Kemendikbudristek KIP-K</span>
            <span>&bull; Telkom Indonesia Group</span>
            <span>&bull; Bank Indonesia GenBI</span>
            <span>&bull; Djarum Beasiswa Plus</span>
            <span>&bull; Pertamina Foundation</span>
            <span>&bull; Yayasan Pendidikan Telkom</span>
            <span>&bull; Kemendikbudristek KIP-K</span>
            <span>&bull; Telkom Indonesia Group</span>
            <span>&bull; Bank Indonesia GenBI</span>
            <span>&bull; Djarum Beasiswa Plus</span>
            <span>&bull; Pertamina Foundation</span>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-crimson text-xs font-extrabold uppercase tracking-widest">Informasi Terbaru</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-navy mt-1">3 Beasiswa Pilihan Terkini</h2>
            </div>
            <button onclick="navigate('public-beasiswa')" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white border border-slate-200 text-sm font-bold text-navy hover:border-crimson hover:text-crimson transition-colors w-fit">
                <span>Jelajahi Semua Katalog</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
        <div id="home-beasiswa-preview" class="grid grid-cols-1 md:grid-cols-3 gap-6"></div>
    </div>
</section>
