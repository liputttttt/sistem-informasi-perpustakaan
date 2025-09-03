<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    protected $primaryKey = 'kd_peminjaman';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kd_peminjaman',
        'status',
        'tgl_pinjam',
        'tgl_kembali',
        'id_buku',
        'nisn',
        'user_id',
        'perpanjangan_count',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'nisn', 'nisn');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
