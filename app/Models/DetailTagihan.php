<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailTagihan extends Model
{
    protected $table = 'detail_tagihan';
    protected $primaryKey = 'id_detail_tagihan';
    public $timestamps = false;

    protected $fillable = [
        'id_tagihan',
        'id_komponen',
        'nominal',
        'jumlah_terbayar',
        'status',
    ];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class, 'id_tagihan', 'id_tagihan');
    }
}
