<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = ['pesan'];

    public static function catat(string $pesan): void
    {
        static::create(['pesan' => $pesan]);
    }
}