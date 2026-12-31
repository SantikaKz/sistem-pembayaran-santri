<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $table = 'tagihan';
    protected $primaryKey = 'id_tagihan';
    public $timestamps = false;

    protected $fillable = [
        'id_santri',
        'id_jenis',
        'periode',
        'tahun',
        'total_tagihan',
        'status',
        'tanggal_dibuat',
    ];

    public function detailTagihan()
    {
        return $this->hasMany(DetailTagihan::class, 'id_tagihan', 'id_tagihan');
    }
}
