<?php
namespace App\Models;
<<<<<<< HEAD

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'nim',
        'prodi',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
=======
use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable
{
protected $fillable = ['nama', 'nim', 'prodi', 'password', 'role'];
protected $hidden = ['password', 'remember_token'];
protected function casts(): array
{
return ['password' => 'hashed'];
}
>>>>>>> 7456cc00937cf03bea695617238ff9de13696a41
}