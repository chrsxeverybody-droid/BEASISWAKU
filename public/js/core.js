function navigate(page) {
    if (page.startsWith('mhs-') && (!currentUser || currentUser.role !== 'mahasiswa')) {
        openAuthModal('mahasiswa');
        return;
    }
    if (page.startsWith('adm-') && (!currentUser || currentUser.role !== 'admin')) {
        openAuthModal('admin');
        return;
    }

    currentPage = page;
    ALL_PAGES.forEach(id => {
        const el = document.getElementById(`page-${id}`);
        el.classList.toggle('hidden', id !== page);
    });
    document.getElementById('mobile-nav').classList.add('hidden');
    document.getElementById('mob-icon-open').classList.remove('hidden');
    document.getElementById('mob-icon-close').classList.add('hidden');

    renderNavMenus();
    if (page === 'public-home') renderHomePreview();
    if (page === 'public-beasiswa') renderPublicBeasiswa();
    if (page === 'mhs-dashboard') renderMahasiswaDashboard();
    if (page === 'mhs-pendaftaran') renderPendaftaranSelect();
    if (page === 'mhs-riwayat') renderMahasiswaRiwayat();
    if (page === 'adm-dashboard') renderAdminDashboard();
    if (page === 'adm-beasiswa') renderAdminBeasiswaTable();
    if (page === 'adm-pengajuan') renderAdminPengajuanTable();

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function getNavItems() {
    if (currentUser && currentUser.role === 'mahasiswa') {
        return [
            { id: 'public-home', label: 'Beranda' },
            { id: 'public-beasiswa', label: 'Beasiswa' },
            { id: 'mhs-dashboard', label: 'Dashboard' },
            { id: 'mhs-pendaftaran', label: 'Pendaftaran' },
            { id: 'mhs-riwayat', label: 'Riwayat' }
        ];
    }
    if (currentUser && currentUser.role === 'admin') {
        return [
            { id: 'public-home', label: 'Beranda' },
            { id: 'public-beasiswa', label: 'Daftar Beasiswa' },
            { id: 'adm-dashboard', label: 'Dashboard Admin' },
            { id: 'adm-beasiswa', label: 'Kelola Beasiswa' },
            { id: 'adm-pengajuan', label: 'Verifikasi' }
        ];
    }
    return [
        { id: 'public-home', label: 'Beranda' },
        { id: 'public-beasiswa', label: 'Daftar Beasiswa' }
    ];
}

function renderNavMenus() {
    const items = getNavItems();
    const desktop = document.getElementById('desktop-nav');
    const mobile = document.getElementById('mobile-nav');
    if (desktop) {
        desktop.innerHTML = items.map(item => `
            <button onclick="navigate('${item.id}')" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 hover:text-crimson hover:bg-crimson-soft transition-colors ${currentPage === item.id ? 'nav-link-active' : ''}">
                ${item.label}
            </button>
        `).join('');
    }
    if (mobile) {
        mobile.innerHTML = items.map(item => `
            <button onclick="navigate('${item.id}')" class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:text-crimson hover:bg-crimson-soft transition-colors ${currentPage === item.id ? 'nav-link-active' : ''}">
                ${item.label}
            </button>
        `).join('');
    }
}

function toggleMobileMenu() {
    const m = document.getElementById('mobile-nav');
    const open = document.getElementById('mob-icon-open');
    const close = document.getElementById('mob-icon-close');
    const isHidden = m.classList.contains('hidden');
    m.classList.toggle('hidden', !isHidden);
    open.classList.toggle('hidden', isHidden);
    close.classList.toggle('hidden', !isHidden);
}

function toggleLoginDropdown(e) {
    e.stopPropagation();
    const menu = document.getElementById('login-dropdown-menu');
    const chev = document.getElementById('login-chevron');
    const isHidden = menu.classList.contains('hidden');
    menu.classList.toggle('hidden', !isHidden);
    chev.classList.toggle('rotate-180', isHidden);
}

document.addEventListener('click', (e) => {
    const wrap = document.getElementById('guest-auth-wrap');
    if (wrap && !wrap.contains(e.target)) {
        document.getElementById('login-dropdown-menu').classList.add('hidden');
        document.getElementById('login-chevron').classList.remove('rotate-180');
    }
});

function showToast(msg) {
    const t = document.getElementById('toast');
    document.getElementById('toast-msg').textContent = msg;
    t.classList.remove('hidden');
    t.classList.add('flex');
    setTimeout(() => { t.classList.add('hidden'); t.classList.remove('flex'); }, 3300);
}

function openAuthModal(role) {
    document.getElementById('login-dropdown-menu').classList.add('hidden');
    document.getElementById('login-chevron').classList.remove('rotate-180');
    const id = role === 'mahasiswa' ? 'modal-auth-mhs' : 'modal-auth-admin';
    document.getElementById(role === 'mahasiswa' ? 'mhs-auth-error' : 'admin-auth-error').classList.add('hidden');
    const el = document.getElementById(id);
    el.classList.remove('hidden');
    el.classList.add('flex');
}

function closeModal(id) {
    const el = document.getElementById(id);
    el.classList.add('hidden');
    el.classList.remove('flex');
}
