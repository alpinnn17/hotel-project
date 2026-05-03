<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';
    protected $primaryKey = 'id_pemesanan';
    
    protected $fillable = [
    'nomor_pemesanan',
    'nama_pemesanan',
    'email_pemesanan',
    'no_telepon_pemesan',
    'tgl_pemesanan',
    'tgl_check_in',
    'tgl_check_out',
    'jumlah_kamar',
    'jumlah_malam',
    'total_harga',
    'denda_check_in',
    'denda_check_out',
    'total_denda',
    'denda_sudah_dibayar',  // ← TAMBAHKAN, tanpa tanda // di dalam array
    'jam_telat_check_in',
    'jam_telat_check_out',
    'metode_pembayaran',
    'status_pembayaran',
    'bukti_transfer',
    'status_pemesanan',
    'id_user',
    'id_tipe_kamar',
    'id_kamar',
    'nomor_kamar'
];

    
    
    protected $casts = [
        'tgl_pemesanan' => 'datetime',
        'tgl_check_in' => 'date',
        'tgl_check_out' => 'date',
        'denda_sudah_dibayar' => 'boolean', // ✅ tambahkan ini
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
    
    public function tipeKamar()
    {
        return $this->belongsTo(TipeKamar::class, 'id_tipe_kamar', 'id_tipe_kamar');
    }
    
    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }
}