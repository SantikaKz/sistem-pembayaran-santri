<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KomponenTagihan extends Model
{
    protected $table = 'komponen_tagihan';

    protected $primaryKey = 'id_komponen';

    public $timestamps = false;

    protected $fillable = [
        'id_jenis',
        'nama_komponen',
        'nominal',
    ];
}
