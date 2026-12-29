<div id="modal-auth-admin" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 bg-navy/75 backdrop-blur-sm">
    <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl overflow-hidden page-view">
        <div class="bg-gradient-to-r from-navy to-navy-slate p-6 text-white flex items-center justify-between">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-crimson-light/30 text-rose-200 text-[10px] font-extrabold uppercase tracking-wider mb-1">Akses Terbatas</span>
                <h3 class="font-heading font-extrabold text-xl">Login Admin</h3>
            </div>
            <button onclick="closeModal('modal-auth-admin')" class="p-2 rounded-xl hover:bg-white/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="form-admin-login" class="p-6 space-y-4">
            <p class="text-xs text-slate-500 leading-relaxed">Hanya akun Admin terverifikasi yang dapat masuk. Pendaftaran admin tidak tersedia untuk publik.</p>
            <div id="admin-auth-error" class="hidden p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-crimson text-xs font-bold"></div>
            <div>
                <label class="block text-xs font-bold text-navy mb-1">Nama</label>
                <input id="adm-login-name" type="text" required placeholder="Nama Lengkap Admin" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-crimson/25 focus:border-crimson">
            </div>
            <div>
                <label class="block text-xs font-bold text-navy mb-1">NIM</label>
                <input id="adm-login-nim" type="text" required placeholder="NIM Admin" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-crimson/25 focus:border-crimson">
            </div>
            <div>
                <label class="block text-xs font-bold text-navy mb-1">Password</label>
                <input id="adm-login-pw" type="password" required placeholder="Masukkan Password" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-crimson/25 focus:border-crimson">
            </div>
            <button type="submit" class="btn-shimmer w-full py-3 rounded-xl bg-gradient-to-r from-navy to-crimson-dark text-white font-bold text-sm shadow-lg">Verifikasi & Masuk Admin</button>
        </form>
    </div>
</div>
