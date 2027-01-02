<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Beasiswa;
use Illuminate\Http\Request;

class BeasiswaController extends Controller
{
    private function validasi(Request $r): array
    {
        $d = $r->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:Prestasi,Bantuan Biaya,Riset,Eksternal',
            'deadline' => 'required|date',
            'sumber' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'persyaratan' => 'required|string',
            'dokumen' => 'required|string',
        ]);

        return [
            'nama_beasiswa' => $d['nama'],
            'kategori' => $d['kategori'],
            'batas_waktu' => $d['deadline'],
            'sumber' => $d['sumber'],
            'deskripsi' => $d['deskripsi'],
            'persyaratan' => $d['persyaratan'],
            'dokumen_dibutuhkan' => $d['dokumen'],
        ];
    }

    public function store(Request $r)
    {
        $b = Beasiswa::create($this->validasi($r) + ['urutan' => (Beasiswa::min('urutan') ?? 0) - 1]);
        ActivityLog::catat("Admin menambahkan beasiswa baru: {$b->nama_beasiswa}");
        return response()->json($b->keUi(), 201);
    }

    public function update(Request $r, Beasiswa $beasiswa)
    {
        $beasiswa->update($this->validasi($r));
        ActivityLog::catat("Admin memperbarui beasiswa: {$beasiswa->nama_beasiswa}");
        return response()->json($beasiswa->keUi());
    }

    public function destroy(Beasiswa $beasiswa)
    {
        ActivityLog::catat("Admin menghapus beasiswa: {$beasiswa->nama_beasiswa}");
        $beasiswa->delete();
        return response()->json(['ok' => true]);
    }
}
