<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPemesanan extends Model
{
    use HasFactory;

    protected $table = 'detail_pemesanan';
    protected $primaryKey = 'id_detail';
    public $timestamps = false; // Menonaktifkan timestamps jika tabel tidak memiliki kolom created_at/updated_at

    protected $fillable = [
        'id_pemesanan',
        'id_paket_wisata',
        'jumlah',
        'subtotal',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
    ];

    // Relasi ke Pemesanan
    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'id_pemesanan', 'id');
    }

    // Relasi ke Paket Wisata
    public function paketWisata()
    {
        return $this->belongsTo(PaketWisata::class, 'id_paket_wisata', 'id');
    }
}