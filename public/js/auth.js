function updateNavbarAuth() {
    const guest = document.getElementById('guest-auth-wrap');
    const userWrap = document.getElementById('user-auth-wrap');
    const heroLoginBtn = document.getElementById('hero-secondary-cta');
    const heroUserBanner = document.getElementById('hero-user-banner');
    const heroGreeting = document.getElementById('hero-user-greeting');
    const heroDashBtn = document.getElementById('hero-user-dash-btn');

    if (currentUser) {
        guest.classList.add('hidden');
        userWrap.classList.remove('hidden');
        userWrap.classList.add('flex');
        document.getElementById('user-display-name').textContent = currentUser.nama;
        document.getElementById('user-role-badge').textContent = currentUser.role === 'admin' ? 'Admin' : 'Mahasiswa';
        document.getElementById('user-avatar').textContent = currentUser.nama.split(' ').map(w => w[0]).slice(0, 2).join('').toUpperCase();

        if (heroLoginBtn) heroLoginBtn.classList.add('hidden');
        if (heroUserBanner) {
            heroUserBanner.classList.remove('hidden');
            heroUserBanner.classList.add('inline-flex');
            heroGreeting.textContent = `Selamat datang kembali, ${currentUser.nama}!`;
            heroDashBtn.textContent = currentUser.role === 'admin' ? 'Buka Dashboard Admin' : 'Buka Dashboard Mahasiswa';
            heroDashBtn.onclick = () => navigate(currentUser.role === 'admin' ? 'adm-dashboard' : 'mhs-dashboard');
        }
    } else {
        guest.classList.remove('hidden');
        userWrap.classList.add('hidden');
        userWrap.classList.remove('flex');

        if (heroLoginBtn) heroLoginBtn.classList.remove('hidden');
        if (heroUserBanner) {
            heroUserBanner.classList.add('hidden');
            heroUserBanner.classList.remove('inline-flex');
        }
    }
    renderNavMenus();
}

function logout() {
    currentUser = null;
    saveState();
    updateNavbarAuth();
    navigate('public-home');
    showToast('Anda telah logout.');
}

function switchMhsAuthTab(tab) {
    const isLogin = tab === 'login';
    document.getElementById('form-mhs-login').classList.toggle('hidden', !isLogin);
    document.getElementById('form-mhs-register').classList.toggle('hidden', isLogin);
    document.getElementById('mhs-tab-login').className = isLogin ? 'py-2 rounded-lg text-xs font-extrabold bg-white text-crimson shadow-sm' : 'py-2 rounded-lg text-xs font-extrabold text-slate-500';
    document.getElementById('mhs-tab-register').className = !isLogin ? 'py-2 rounded-lg text-xs font-extrabold bg-white text-crimson shadow-sm' : 'py-2 rounded-lg text-xs font-extrabold text-slate-500';
    document.getElementById('mhs-auth-error').classList.add('hidden');
}

document.getElementById('form-mhs-register').addEventListener('submit', function(e) {
    e.preventDefault();
    const nama = document.getElementById('mhs-reg-name').value.trim();
    const nim = document.getElementById('mhs-reg-nim').value.trim();
    const prodi = document.getElementById('mhs-reg-prodi').value;
    const pw = document.getElementById('mhs-reg-pw').value;
    const err = document.getElementById('mhs-auth-error');
    if (mhsUsers.some(u => u.nim === nim)) {
        err.textContent = 'NIM sudah terdaftar! Silakan login melalui tab Masuk.';
        err.classList.remove('hidden');
        return;
    }
    mhsUsers.push({ nama, nim, prodi, pw, role: 'mahasiswa' });
    currentUser = { nama, nim, prodi, role: 'mahasiswa' };
    saveState();
    updateNavbarAuth();
    closeModal('modal-auth-mhs');
    this.reset();
    navigate('mhs-dashboard');
    showToast(`Akun berhasil dibuat. Selamat datang, ${nama}!`);
});

document.getElementById('form-mhs-login').addEventListener('submit', function(e) {
    e.preventDefault();
    const idVal = document.getElementById('mhs-login-id').value.trim().toLowerCase();
    const pw = document.getElementById('mhs-login-pw').value;
    const err = document.getElementById('mhs-auth-error');
    const user = mhsUsers.find(u => u.nim.toLowerCase() === idVal || u.nama.toLowerCase() === idVal);
    if (!user) {
        err.textContent = 'NAMA/NIM belum terdaftar! Silakan daftar akun terlebih dahulu.';
        err.classList.remove('hidden');
        return;
    }
    if (user.pw !== pw) {
        err.textContent = 'Password yang Anda masukkan salah!';
        err.classList.remove('hidden');
        return;
    }
    currentUser = { nama: user.nama, nim: user.nim, prodi: user.prodi, role: 'mahasiswa' };
    saveState();
    updateNavbarAuth();
    closeModal('modal-auth-mhs');
    this.reset();
    navigate('mhs-dashboard');
    showToast(`Berhasil login sebagai ${user.nama}.`);
});

document.getElementById('form-admin-login').addEventListener('submit', async function(e) {
    e.preventDefault();
    const err = document.getElementById('admin-auth-error');
    const now = Date.now();
    if (now < adminLockUntil) {
        const sec = Math.ceil((adminLockUntil - now) / 1000);
        err.textContent = `Terlalu banyak percobaan gagal. Silakan tunggu ${sec} detik.`;
        err.classList.remove('hidden');
        return;
    }
    const nama = document.getElementById('adm-login-name').value.trim();
    const nim = document.getElementById('adm-login-nim').value.trim();
    const pw = document.getElementById('adm-login-pw').value;
    const adm = VERIFIED_ADMINS.find(a => a.nim === nim && a.nama.toLowerCase() === nama.toLowerCase());
    if (!adm) {
        adminFailCount++;
        if (adminFailCount >= 3) { adminLockUntil = Date.now() + 15000; adminFailCount = 0; }
        err.textContent = 'Nama atau NIM Admin tidak terverifikasi!';
        err.classList.remove('hidden');
        return;
    }
    const h = await sha256Hex(pw);
    if (h !== adminHashMap[adm.nim]) {
        adminFailCount++;
        if (adminFailCount >= 3) { adminLockUntil = Date.now() + 15000; adminFailCount = 0; }
        err.textContent = 'Password Admin yang Anda masukkan salah!';
        err.classList.remove('hidden');
        return;
    }
    adminFailCount = 0;
    currentUser = { nama: adm.nama, nim: adm.nim, role: 'admin' };
    saveState();
    updateNavbarAuth();
    closeModal('modal-auth-admin');
    this.reset();
    navigate('adm-dashboard');
    showToast(`Selamat datang Admin, ${adm.nama}.`);
});

// MAHASISWA D TAHAP 1
async function handleRegisterSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const payload = {
        nama: form.nama.value.trim(),
        nim: form.nim.value.trim(),
        prodi: form.prodi.value.trim(),
        password: form.password.value,
    };
    const res = await api('/daftar', { method: 'POST', body: JSON.stringify(payload) });
    currentUser = res.user;
    updateNavbarAuth();
    navigate('student-dashboard');
}

async function handleLoginSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const payload = {
        identifier: form.identifier.value.trim(),
        password: form.password.value,
    };
    const res = await api('/login', { method: 'POST', body: JSON.stringify(payload) });
    currentUser = res.user;
    updateNavbarAuth();
    navigate('student-dashboard');
}

async function handleAdminLoginSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const payload = {
        nama: form.nama.value.trim(),
        nim: form.nim.value.trim(),
        password: form.password.value,
    };
    const res = await api('/login-admin', { method: 'POST', body: JSON.stringify(payload) });
    currentUser = res.user;
    await muatData();
    navigate('admin-dashboard');
}

async function logout() {
    await api('/logout', { method: 'POST' });
    currentUser = null;
    activityLogs = [];
    updateNavbarAuth();
    navigate('public-home');
}
