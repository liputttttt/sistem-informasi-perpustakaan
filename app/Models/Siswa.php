<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'nisn';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nisn',
        'nm_siswa',
        'jenis_kelamin',
        'tempat_lahir',
        'tgl_lahir',
        'foto_siswa',
        'kelas',
    ];
}
