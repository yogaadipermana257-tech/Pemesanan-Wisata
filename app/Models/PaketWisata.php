<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketWisata extends Model
{
    use HasFactory;

    protected $table = 'paket_wisata';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_paket',
        'id_destinasi',
        'deskripsi',
        'harga',
        'durasi',
        'fasilitas',
        'gambar',
    ];

    // Relasi ke Destinasi (Belongs To)
    public function destinasi()
    {
        return $this->belongsTo(Destinasi::class, 'id_destinasi', 'id');
    }

    // Relasi ke Detail Pemesanan
    public function detailPemesanan()
    {
        return $this->hasMany(DetailPemesanan::class, 'id_paket_wisata', 'id');
    }
}