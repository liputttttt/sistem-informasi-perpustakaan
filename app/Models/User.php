<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $primaryKey = 'id';
    public $incrementing = false;

    protected $fillable = [
        'id', 'username', 'password', 'nama', 'email',
        'jenis_kelamin', 'no_hp', 'hak_akses', 'jabatan', 'alamat', 'foto',
    ];

    protected $hidden = ['password', 'remember_token'];
}
