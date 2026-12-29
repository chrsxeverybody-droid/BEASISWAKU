<section id="page-public-beasiswa" class="hidden page-view max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
        <div>
            <span class="text-crimson text-xs font-extrabold uppercase tracking-widest">Katalog Lengkap &bull; Akses Tanpa Login</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-navy mt-1">Daftar Beasiswa Tersedia</h2>
            <p class="text-slate-600 text-sm mt-2 max-w-xl">Gunakan pencarian dan filter kategori di bawah ini untuk menemukan program beasiswa terbaik.</p>
        </div>
        <div class="relative w-full md:w-80">
            <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
            <input id="search-input" type="text" oninput="renderPublicBeasiswa()" placeholder="Cari nama atau penyelenggara..." class="w-full pl-11 pr-4 py-3 rounded-2xl bg-white border border-slate-200 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-crimson/25 focus:border-crimson">
        </div>
    </div>

    <div id="category-filters" class="flex flex-wrap items-center gap-2 mb-8">
        <button data-cat="Semua" onclick="setCategory('Semua')" class="cat-btn px-5 py-2 rounded-full text-xs sm:text-sm font-bold bg-crimson text-white shadow-crimson transition-all">Semua</button>
        <button data-cat="Prestasi" onclick="setCategory('Prestasi')" class="cat-btn px-5 py-2 rounded-full text-xs sm:text-sm font-bold bg-white text-slate-600 border border-slate-200 hover:border-crimson/40 hover:text-crimson transition-all">Prestasi</button>
        <button data-cat="Bantuan Biaya" onclick="setCategory('Bantuan Biaya')" class="cat-btn px-5 py-2 rounded-full text-xs sm:text-sm font-bold bg-white text-slate-600 border border-slate-200 hover:border-crimson/40 hover:text-crimson transition-all">Bantuan Biaya</button>
        <button data-cat="Riset" onclick="setCategory('Riset')" class="cat-btn px-5 py-2 rounded-full text-xs sm:text-sm font-bold bg-white text-slate-600 border border-slate-200 hover:border-crimson/40 hover:text-crimson transition-all">Riset</button>
        <button data-cat="Eksternal" onclick="setCategory('Eksternal')" class="cat-btn px-5 py-2 rounded-full text-xs sm:text-sm font-bold bg-white text-slate-600 border border-slate-200 hover:border-crimson/40 hover:text-crimson transition-all">Eksternal</button>
    </div>

    <div id="beasiswa-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
</section>
