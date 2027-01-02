<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Beasiswa extends Model
{
    protected $fillable = ['nama_beasiswa', 'kategori', 'batas_waktu', 'sumber',
        'deskripsi', 'persyaratan', 'dokumen_dibutuhkan', 'urutan'];

    protected $casts = ['batas_waktu' => 'date'];

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }

    // Nama kunci disamakan dengan JavaScript asli
    public function keUi(): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama_beasiswa,
            'kategori' => $this->kategori,
            'deadline' => $this->batas_waktu->format('Y-m-d'),
            'sumber' => $this->sumber,
            'deskripsi' => $this->deskripsi,
            'persyaratan' => $this->persyaratan,
            'dokumen' => $this->dokumen_dibutuhkan,
        ];
    }
}
