<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPaketController extends Controller
{
    public function index()
    {
        $paket = DB::table('paket_wisata')
            ->leftJoin('destinasi', 'paket_wisata.id_destinasi', '=', 'destinasi.id_destinasi')
            ->select('paket_wisata.*', 'destinasi.nama_destinasi')
            ->orderByDesc('paket_wisata.id_paket')->get();
        return view('admin.paket', compact('paket'));
    }

    public function create()
    {
        $destinasi = DB::table('destinasi')->orderBy('nama_destinasi')->get();
        return view('admin.paket-form', ['paket' => null, 'destinasi' => $destinasi]);
    }

    public function store(Request $request)
    {
        DB::table('paket_wisata')->insert($this->validasi($request));
        return redirect()->route('admin.paket')->with('success', 'Paket wisata berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $paket = DB::table('paket_wisata')->where('id_paket', $id)->first();
        abort_if(!$paket, 404);
        $destinasi = DB::table('destinasi')->orderBy('nama_destinasi')->get();
        return view('admin.paket-form', compact('paket', 'destinasi'));
    }

    public function update(Request $request, $id)
    {
        abort_if(!DB::table('paket_wisata')->where('id_paket', $id)->exists(), 404);
        DB::table('paket_wisata')->where('id_paket', $id)->update($this->validasi($request));
        return redirect()->route('admin.paket')->with('success', 'Paket wisata berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (DB::table('detail_pemesanan')->where('id_paket', $id)->exists()) {
            return back()->with('error', 'Paket tidak bisa dihapus karena sudah pernah dipesan.');
        }
        DB::table('paket_wisata')->where('id_paket', $id)->delete();
        return back()->with('success', 'Paket wisata berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'id_destinasi'    => 'required|exists:destinasi,id_destinasi',
            'nama_paket'      => 'required|string|max:100',
            'harga'           => 'required|numeric|min:0',
            'durasi'          => 'required|string|max:50',
            'fasilitas'       => 'nullable|string',
            'deskripsi_paket' => 'nullable|string',
        ]);
    }
}
