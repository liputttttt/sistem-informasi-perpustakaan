<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penerbit extends Model
{
    protected $table = 'penerbit';
    protected $primaryKey = 'id_penerbit';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id_penerbit', 'nm_penerbit'];
}
