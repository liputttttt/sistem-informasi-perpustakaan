<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    // Nama tabel kalau tidak sesuai konvensi Laravel
    protected $table = 'buku';

    // Primary key kalau bukan 'id'
    protected $primaryKey = 'id_buku';

    // Tipe primary key jika bukan integer
    protected $keyType = 'string';

    // Kalau primary key bukan auto increment
    public $incrementing = false;

    // Mass assignable attributes
    protected $fillable = [
        'id_buku',
        'judul_buku',
        'id_pengarang',
        'id_penerbit',
        'thn_terbit',
        'bahasa',
        'jumlah',
        'id_kategori',
        'id_rak',
    ];

    // Relasi ke Pengarang (banyak buku milik satu pengarang)
    public function pengarang()
    {
        return $this->belongsTo(Pengarang::class, 'id_pengarang', 'id_pengarang');
    }

    // Relasi ke Penerbit (banyak buku milik satu penerbit)
    public function penerbit()
    {
        return $this->belongsTo(Penerbit::class, 'id_penerbit', 'id_penerbit');
    }

    // Relasi ke Kategori (banyak buku milik satu kategori)
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    // Relasi ke Rak (banyak buku ada di satu rak)
    public function rak()
    {
        return $this->belongsTo(Rak::class, 'id_rak', 'id_rak');
    }
    // app/Models/Buku.php

public function peminjaman()
{
    return $this->hasMany(Peminjaman::class, 'id_buku', 'id_buku');
}

}
