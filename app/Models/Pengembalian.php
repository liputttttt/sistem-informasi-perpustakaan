<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'kd_pengembalian';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kd_pengembalian',
        'tgl_pengembalian',
        'kd_peminjaman',
        'user_id',
        'denda',
        'status_pengembalian',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'kd_peminjaman', 'kd_peminjaman');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
