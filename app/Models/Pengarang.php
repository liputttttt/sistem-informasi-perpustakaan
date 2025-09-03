<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengarang extends Model
{
    protected $table = 'pengarang';
    protected $primaryKey = 'id_pengarang';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pengarang',
        'nm_pengarang'
    ];
}
