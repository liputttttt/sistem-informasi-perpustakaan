<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rak extends Model
{
    protected $table = 'rak';
    protected $primaryKey = 'id_rak';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id_rak', 'nmr_rak', 'baris_rak'];
}
