<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $table = 'pemesanan';
    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'tanggal_pesan',
        'tanggal_wisata',
        'total_harga',
        'status',
    ];

    // Relasi ke User / Pelanggan
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // Relasi ke Detail Pemesanan (One to Many)
    public function detailPemesanan()
    {
        return $this->hasMany(DetailPemesanan::class, 'id_pemesanan', 'id');
    }

    // Relasi ke Pembayaran (One to One)
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_pemesanan', 'id');
    }
}