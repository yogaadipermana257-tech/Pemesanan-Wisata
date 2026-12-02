<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (login: admin@wisata.test / admin123)
        if (!DB::table('users')->where('email', 'admin@wisata.test')->exists()) {
            DB::table('users')->insert([
                'nama' => 'Administrator', 'email' => 'admin@wisata.test',
                'password' => Hash::make('admin123'), 'alamat' => '-', 'role' => 'admin',
            ]);
        }

        // Contoh data destinasi + paket (hanya jika masih kosong)
        if (DB::table('destinasi')->count() === 0) {
            $d1 = DB::table('destinasi')->insertGetId(['nama_destinasi' => 'Labuan Bajo', 'lokasi' => 'Nusa Tenggara Timur', 'deskripsi' => 'Gerbang menuju Pulau Komodo dengan pemandangan laut yang memukau.'], 'id_destinasi');
            $d2 = DB::table('destinasi')->insertGetId(['nama_destinasi' => 'Raja Ampat', 'lokasi' => 'Papua Barat Daya', 'deskripsi' => 'Surga bawah laut dengan ratusan pulau karst.'], 'id_destinasi');
            $d3 = DB::table('destinasi')->insertGetId(['nama_destinasi' => 'Bromo', 'lokasi' => 'Jawa Timur', 'deskripsi' => 'Gunung berapi ikonik dengan matahari terbit yang indah.'], 'id_destinasi');

            DB::table('paket_wisata')->insert([
                ['id_destinasi' => $d1, 'nama_paket' => 'Open Trip Labuan Bajo', 'harga' => 2500000, 'durasi' => '3 Hari 2 Malam', 'fasilitas' => "Kapal wisata\nMakan 3x sehari\nGuide lokal\nTiket masuk Komodo", 'deskripsi_paket' => 'Jelajahi Pulau Komodo, Pink Beach, dan Padar.'],
                ['id_destinasi' => $d2, 'nama_paket' => 'Eksplor Raja Ampat', 'harga' => 6500000, 'durasi' => '4 Hari 3 Malam', 'fasilitas' => "Homestay\nSnorkeling\nBoat antar pulau", 'deskripsi_paket' => 'Snorkeling dan menikmati Wayag.'],
                ['id_destinasi' => $d3, 'nama_paket' => 'Sunrise Bromo', 'harga' => 750000, 'durasi' => '2 Hari 1 Malam', 'fasilitas' => "Jeep 4x4\nPenginapan\nGuide", 'deskripsi_paket' => 'Menikmati sunrise Penanjakan dan lautan pasir.'],
            ]);
        }
    }
}
