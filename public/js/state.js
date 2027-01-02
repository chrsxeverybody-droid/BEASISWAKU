<<<<<<< HEAD
const VERIFIED_ADMINS = [
    { nama: 'Kaka Christiano Andromeda', nim: '108052500081', role: 'admin' },
    { nama: 'Muhammad Kurnia Sandy', nim: '108052500043', role: 'admin' },
    { nama: 'Sheilia Naraziza Margaretha', nim: '108052500013', role: 'admin' },
    { nama: 'Windha Nur Khasanah', nim: '108052500143', role: 'admin' }
];

let adminHashMap = {};
let adminFailCount = 0;
let adminLockUntil = 0;

async function sha256Hex(text) {
    const data = new TextEncoder().encode(text);
    const buf = await crypto.subtle.digest('SHA-256', data);
    return Array.from(new Uint8Array(buf)).map(b => b.toString(16).padStart(2, '0')).join('');
}

async function initAdminHashes() {
    const h = await sha256Hex('AdminTelU2026!');
    VERIFIED_ADMINS.forEach(a => { adminHashMap[a.nim] = h; });
}

const DEFAULT_BEASISWA = [
    { id: 1, nama: 'Beasiswa Unggulan Telkom University', kategori: 'Prestasi', deskripsi: 'Pembebasan biaya pendidikan penuh bagi mahasiswa berprestasi akademik maupun non-akademik tingkat nasional/internasional.', persyaratan: 'Mahasiswa aktif min. semester 2, IPK min. 3.50, melampirkan sertifikat prestasi.', dokumen: 'KTM, Transkrip Nilai, Sertifikat Prestasi (PDF)', deadline: '2027-02-28', sumber: 'Yayasan Pendidikan Telkom' },
    { id: 2, nama: 'Beasiswa KIP-Kuliah Kemendikbudristek', kategori: 'Bantuan Biaya', deskripsi: 'Program bantuan biaya kuliah dan tunjangan hidup bulanan dari pemerintah bagi mahasiswa berpotensi akademik baik.', persyaratan: 'Memiliki kartu KIP/terdaftar DTKS, tidak sedang menerima beasiswa serupa.', dokumen: 'Kartu KIP / SKTM, KK, KTM, Rekening Listrik (PDF)', deadline: '2027-01-31', sumber: 'Kemendikbudristek RI' },
    { id: 3, nama: 'Beasiswa Riset & Inovasi Digital', kategori: 'Riset', deskripsi: 'Pendanaan penelitian skripsi dan proyek teknologi AI, IoT, atau Cyber Security bagi mahasiswa tingkat akhir.', persyaratan: 'Mahasiswa semester 5-7, memiliki proposal riset yang disetujui dosen pembimbing.', dokumen: 'Proposal Riset, Surat Persetujuan Dosen, Transkrip (PDF)', deadline: '2027-03-15', sumber: 'LPPM Telkom University Surabaya' },
    { id: 4, nama: 'Generasi Baru Indonesia (GenBI) BI', kategori: 'Eksternal', deskripsi: 'Beasiswa dari Bank Indonesia lengkap dengan program pelatihan kepemimpinan dan komunitas sosial mahasiswa.', persyaratan: 'Minimal semester 3, IPK min. 3.25, aktif organisasi kampus.', dokumen: 'CV, Motivation Letter, Transkrip, Surat Rekomendasi (PDF)', deadline: '2027-02-15', sumber: 'Bank Indonesia Jawa Timur' },
    { id: 5, nama: 'Djarum Beasiswa Plus 2027', kategori: 'Eksternal', deskripsi: 'Beasiswa prestasi disertai soft skill training eksklusif selama 1 tahun bagi mahasiswa semester 4.', persyaratan: 'IPK min. 3.20 pada semester 3, aktif berorganisasi.', dokumen: 'KTM, Transkrip Nilai, Surat Aktif Organisasi (PDF)', deadline: '2027-04-10', sumber: 'Djarum Foundation' },
    { id: 6, nama: 'Beasiswa Bantuan UKT Mahasiswa', kategori: 'Bantuan Biaya', deskripsi: 'Keringanan biaya UKT bagi mahasiswa yang mengalami kendala finansial keluarga sementara.', persyaratan: 'Mahasiswa aktif, melampirkan surat keterangan kondisi ekonomi terbaru.', dokumen: 'Surat Permohonan, Surat Keterangan Orang Tua, KTM (PDF)', deadline: '2027-01-25', sumber: 'Kemahasiswaan Telkom University Surabaya' }
];

const DEFAULT_APPS = [
    { id: 101, beasiswaId: 1, beasiswaNama: 'Beasiswa Unggulan Telkom University', mhsNama: 'Raka Pratama', mhsNim: '108052500901', ipk: '3.82', semester: '3', motivasi: 'Mengembangkan riset sistem informasi kampus.', dokumen: 'Berkas_Raka_Prestasi.pdf', tanggal: '20 Des 2026', status: 'Menunggu verifikasi', catatan: '' }
];

let beasiswaList = JSON.parse(localStorage.getItem('bk_beasiswa_v2')) || DEFAULT_BEASISWA;
let applications = JSON.parse(localStorage.getItem('bk_apps_v2')) || DEFAULT_APPS;
let activityLogs = JSON.parse(localStorage.getItem('bk_logs_v2')) || ['Sistem BEASISWA-KU siap digunakan.'];
let mhsUsers = JSON.parse(localStorage.getItem('bk_mhs_users_v2')) || [];
let currentUser = JSON.parse(localStorage.getItem('bk_session_v2')) || null;
let currentPage = 'public-home';
let activeCategory = 'Semua';
let selectedPdfFile = null;

function saveState() {
    localStorage.setItem('bk_beasiswa_v2', JSON.stringify(beasiswaList));
    localStorage.setItem('bk_apps_v2', JSON.stringify(applications));
    localStorage.setItem('bk_logs_v2', JSON.stringify(activityLogs));
    localStorage.setItem('bk_mhs_users_v2', JSON.stringify(mhsUsers));
    localStorage.setItem('bk_session_v2', JSON.stringify(currentUser));
}

function addLog(text) {
    const t = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    activityLogs.unshift(`[${t}] ${text}`);
    activityLogs = activityLogs.slice(0, 8);
    saveState();
}

const ALL_PAGES = [
    'public-home', 'public-beasiswa',
    'mhs-dashboard', 'mhs-pendaftaran', 'mhs-riwayat',
    'adm-dashboard', 'adm-beasiswa', 'adm-pengajuan'
];

// MAHASISWA D TAHAP 1
function esc(val) {
    return String(val ?? '')
=======
function esc(str) {
    return String(str ?? '')
>>>>>>> 7456cc00937cf03bea695617238ff9de13696a41
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
<<<<<<< HEAD
        .replace(/'/g, '&#39;');
}

async function api(url, options = {}) {
    const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const isFormData = options.body instanceof FormData;

    const headers = {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': token,
        ...(options.headers || {}),
    };

    if (!isFormData && options.body && !headers['Content-Type']) {
        headers['Content-Type'] = 'application/json';
    }

    const res = await fetch(url, {
        credentials: 'same-origin',
        ...options,
        headers,
    });

    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        const err = new Error(data.message || 'Permintaan gagal diproses.');
        err.status = res.status;
        err.data = data;
        throw err;
=======
        .replace(/'/g, '&#039;');
}

async function api(url, options = {}) {
    const headers = Object.assign({
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
    }, options.headers || {});

    if (!(options.body instanceof FormData) && options.body && typeof options.body === 'object') {
        headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(options.body);
    }

    const res = await fetch(url, Object.assign({}, options, { headers }));
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        throw new Error(data.message || 'Permintaan gagal diproses.');
>>>>>>> 7456cc00937cf03bea695617238ff9de13696a41
    }
    return data;
}

async function muatData() {
    const data = await api('/data');
    currentUser = data.user || null;
    if (Array.isArray(data.logs)) {
        activityLogs = data.logs;
    }
    updateNavbarAuth();
}