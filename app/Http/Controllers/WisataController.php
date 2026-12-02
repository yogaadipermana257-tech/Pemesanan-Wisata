<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WisataController extends Controller
{
    public function beranda()
    {
        $paket = DB::table('paket_wisata')
            ->leftJoin('destinasi', 'paket_wisata.id_destinasi', '=', 'destinasi.id_destinasi')
            ->select('paket_wisata.*', 'destinasi.nama_destinasi', 'destinasi.lokasi', 'destinasi.foto')
            ->orderByDesc('paket_wisata.id_paket')
            ->limit(6)->get();

        return view('pelanggan.beranda', compact('paket'));
    }

    public function paket(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $paket = DB::table('paket_wisata')
            ->leftJoin('destinasi', 'paket_wisata.id_destinasi', '=', 'destinasi.id_destinasi')
            ->select('paket_wisata.*', 'destinasi.nama_destinasi', 'destinasi.lokasi', 'destinasi.foto')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('paket_wisata.nama_paket', 'like', "%$q%")
                      ->orWhere('destinasi.nama_destinasi', 'like', "%$q%")
                      ->orWhere('destinasi.lokasi', 'like', "%$q%");
                });
            })
            ->orderByDesc('paket_wisata.id_paket')->get();

        return view('pelanggan.paket', compact('paket'));
    }

    public function detail($id)
    {
        $paket = DB::table('paket_wisata')
            ->leftJoin('destinasi', 'paket_wisata.id_destinasi', '=', 'destinasi.id_destinasi')
            ->select('paket_wisata.*', 'destinasi.nama_destinasi', 'destinasi.lokasi', 'destinasi.foto', 'destinasi.deskripsi')
            ->where('paket_wisata.id_paket', $id)->first();

        abort_if(!$paket, 404);
        return view('pelanggan.detail', compact('paket'));
    }
}
