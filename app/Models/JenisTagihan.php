<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisTagihan extends Model
{
    protected $table = 'jenis_tagihan';

    protected $primaryKey = 'id_jenis';

    public $timestamps = false;

    protected $fillable = [
        'nama_jenis',
        'keterangan',
    ];

    public function komponenTagihan()
    {
        return $this->hasMany(KomponenTagihan::class, 'id_jenis', 'id_jenis');
    }

    public function tagihan()
    {
        return $this->hasMany(Tagihan::class, 'id_jenis', 'id_jenis');
    }
}
