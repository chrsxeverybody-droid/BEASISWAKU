<div id="modal-auth-mhs" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 bg-navy/70 backdrop-blur-sm">
    <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl overflow-hidden page-view">
        <div class="bg-gradient-to-r from-crimson-dark via-crimson to-crimson-light p-6 text-white flex items-center justify-between">
            <div>
                <h3 class="font-heading font-extrabold text-xl">Portal Mahasiswa</h3>
                <p class="text-xs text-rose-100 mt-0.5">Masuk atau daftar akun mahasiswa baru.</p>
            </div>
            <button onclick="closeModal('modal-auth-mhs')" class="p-2 rounded-xl hover:bg-white/15">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 gap-1 p-1 bg-slate-100 rounded-xl mb-5">
                <button id="mhs-tab-login" onclick="switchMhsAuthTab('login')" class="py-2 rounded-lg text-xs font-extrabold bg-white text-crimson shadow-sm">Masuk</button>
                <button id="mhs-tab-register" onclick="switchMhsAuthTab('register')" class="py-2 rounded-lg text-xs font-extrabold text-slate-500">Daftar</button>
            </div>
            <div id="mhs-auth-error" class="hidden mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-crimson text-xs font-bold"></div>

            <form id="form-mhs-login" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">Nama Lengkap atau NIM</label>
                    <input id="mhs-login-id" type="text" required placeholder="Masukkan Nama atau NIM" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-crimson/25 focus:border-crimson">
                </div>
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">Password</label>
                    <input id="mhs-login-pw" type="password" required placeholder="Masukkan Password" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-crimson/25 focus:border-crimson">
                </div>
                <button type="submit" class="btn-shimmer w-full py-3 rounded-xl bg-gradient-to-r from-crimson-dark via-crimson to-crimson-light text-white font-bold text-sm shadow-crimson">Masuk Mahasiswa</button>
            </form>

            <form id="form-mhs-register" class="hidden space-y-3.5">
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">Nama Lengkap</label>
                    <input id="mhs-reg-name" type="text" required placeholder="Contoh: Raka Pratama" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">NIM</label>
                    <input id="mhs-reg-nim" type="text" required placeholder="Contoh: 108052500999" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">Program Studi</label>
                    <select id="mhs-reg-prodi" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                        <option value="S1 Sistem Informasi">S1 Sistem Informasi</option>
                        <option value="S1 Informatika">S1 Informatika</option>
                        <option value="S1 Rekayasa Perangkat Lunak">S1 Rekayasa Perangkat Lunak</option>
                        <option value="S1 Sains Data">S1 Sains Data</option>
                        <option value="S1 Teknik Industri">S1 Teknik Industri</option>
                        <option value="S1 Teknik Telekomunikasi">S1 Teknik Telekomunikasi</option>
                        <option value="S1 Teknik Elektro">S1 Teknik Elektro</option>
                        <option value="S1 Bisnis Digital">S1 Bisnis Digital</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-navy mb-1">Password</label>
                    <input id="mhs-reg-pw" type="password" required minlength="4" placeholder="Minimal 4 karakter" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <button type="submit" class="btn-shimmer w-full py-3 rounded-xl bg-gradient-to-r from-crimson-dark via-crimson to-crimson-light text-white font-bold text-sm shadow-crimson">Buat Akun & Masuk</button>
            </form>
        </div>
    </div>
</div>
