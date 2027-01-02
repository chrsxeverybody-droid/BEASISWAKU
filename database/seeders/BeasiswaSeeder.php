<?php

namespace Database\Seeders;

use App\Models\Beasiswa;
use Illuminate\Database\Seeder;

class BeasiswaSeeder extends Seeder
{
    public function run(): void
    {
        // urutan: nama, kategori, deadline, sumber, deskripsi, persyaratan, dokumen
        $data = [
            ['Beasiswa Unggulan Telkom University', 'Prestasi', '2027-02-28', 'Yayasan Pendidikan Telkom', 'Pembebasan biaya pendidikan penuh bagi mahasiswa berprestasi akademik maupun non-akademik tingkat nasional/internasional.', 'Mahasiswa aktif min. semester 2, IPK min. 3.50, melampirkan sertifikat prestasi.', 'KTM, Transkrip Nilai, Sertifikat Prestasi (PDF)'],
            ['Beasiswa KIP-Kuliah Kemendikbudristek', 'Bantuan Biaya', '2027-01-31', 'Kemendikbudristek RI', 'Program bantuan biaya kuliah dan tunjangan hidup bulanan dari pemerintah bagi mahasiswa berpotensi akademik baik.', 'Memiliki kartu KIP/terdaftar DTKS, tidak sedang menerima beasiswa serupa.', 'Kartu KIP / SKTM, KK, KTM, Rekening Listrik (PDF)'],
            ['Beasiswa Riset & Inovasi Digital', 'Riset', '2027-03-15', 'LPPM Telkom University Surabaya', 'Pendanaan penelitian skripsi dan proyek teknologi AI, IoT, atau Cyber Security bagi mahasiswa tingkat akhir.', 'Mahasiswa semester 5-7, memiliki proposal riset yang disetujui dosen pembimbing.', 'Proposal Riset, Surat Persetujuan Dosen, Transkrip (PDF)'],
            ['Generasi Baru Indonesia (GenBI) BI', 'Eksternal', '2027-02-15', 'Bank Indonesia Jawa Timur', 'Beasiswa dari Bank Indonesia lengkap dengan program pelatihan kepemimpinan dan komunitas sosial mahasiswa.', 'Minimal semester 3, IPK min. 3.25, aktif organisasi kampus.', 'CV, Motivation Letter, Transkrip, Surat Rekomendasi (PDF)'],
            ['Djarum Beasiswa Plus 2027', 'Eksternal', '2027-04-10', 'Djarum Foundation', 'Beasiswa prestasi disertai soft skill training eksklusif selama 1 tahun bagi mahasiswa semester 4.', 'IPK min. 3.20 pada semester 3, aktif berorganisasi.', 'KTM, Transkrip Nilai, Surat Aktif Organisasi (PDF)'],
            ['Beasiswa Bantuan UKT Mahasiswa', 'Bantuan Biaya', '2027-01-25', 'Kemahasiswaan Telkom University Surabaya', 'Keringanan biaya UKT bagi mahasiswa yang mengalami kendala finansial keluarga sementara.', 'Mahasiswa aktif, melampirkan surat keterangan kondisi ekonomi terbaru.', 'Surat Permohonan, Surat Keterangan Orang Tua, KTM (PDF)'],
        ];

        $kolom = ['nama_beasiswa', 'kategori', 'batas_waktu', 'sumber', 'deskripsi', 'persyaratan', 'dokumen_dibutuhkan'];

        foreach ($data as $i => $baris) {
            Beasiswa::create(array_combine($kolom, $baris) + ['urutan' => $i + 1]);
        }
    }
}
