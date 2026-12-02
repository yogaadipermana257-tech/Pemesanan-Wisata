<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destinasi extends Model
{
    use HasFactory;

    protected $table = 'destinasi';
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_destinasi',
        'deskripsi',
        'lokasi',
        'harga',
        'gambar',
    ];

    // Relasi ke Paket Wisata (One to Many)
    public function paketWisata()
    {
        return $this->hasMany(PaketWisata::class, 'id_destinasi', 'id');
    }
}