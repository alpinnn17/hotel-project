<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';
    protected $primaryKey = 'id_kamar';
    
    protected $fillable = [
        'id_tipe_kamar',
        'nomor_kamar',
        'status_kamar'
    ];
    
    public function tipeKamar()
    {
        return $this->belongsTo(TipeKamar::class, 'id_tipe_kamar', 'id_tipe_kamar');
    }
    
    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'id_kamar', 'id_kamar');
    }
}