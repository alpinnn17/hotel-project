<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipeKamar extends Model
{
    use HasFactory;

    protected $table = 'tipe_kamar';
    protected $primaryKey = 'id_tipe_kamar';
    public $timestamps = true;

    protected $fillable = [
        'nama_tipe_kamar',
        'harga',
        'deskripsi',
        'foto',
        'fasilitas_tipe',
        'stok',
    ];

    // Tambahkan accessor untuk konsistensi dengan frontend
    public function getNamaTipeAttribute()
    {
        return $this->nama_tipe_kamar;
    }

    public function kamars()
    {
        return $this->hasMany(Kamar::class, 'id_tipe_kamar', 'id_tipe_kamar');
    }
}