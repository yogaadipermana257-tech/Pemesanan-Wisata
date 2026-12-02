<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminDestinasiController extends Controller
{
    public function index()
    {
        $destinasi = DB::table('destinasi')->orderByDesc('id_destinasi')->get();
        return view('admin.destinasi', compact('destinasi'));
    }

    public function create()
    {
        return view('admin.destinasi-form', ['destinasi' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['foto'] = $request->hasFile('foto') ? $request->file('foto')->store('destinasi', 'public') : null;
        DB::table('destinasi')->insert($data);
        return redirect()->route('admin.destinasi')->with('success', 'Destinasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $destinasi = DB::table('destinasi')->where('id_destinasi', $id)->first();
        abort_if(!$destinasi, 404);
        return view('admin.destinasi-form', compact('destinasi'));
    }

    public function update(Request $request, $id)
    {
        $lama = DB::table('destinasi')->where('id_destinasi', $id)->first();
        abort_if(!$lama, 404);

        $data = $this->validasi($request);
        if ($request->hasFile('foto')) {
            if ($lama->foto) Storage::disk('public')->delete($lama->foto);
            $data['foto'] = $request->file('foto')->store('destinasi', 'public');
        }
        DB::table('destinasi')->where('id_destinasi', $id)->update($data);
        return redirect()->route('admin.destinasi')->with('success', 'Destinasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (DB::table('paket_wisata')->where('id_destinasi', $id)->exists()) {
            return back()->with('error', 'Destinasi tidak bisa dihapus karena masih dipakai paket wisata.');
        }
        $d = DB::table('destinasi')->where('id_destinasi', $id)->first();
        if ($d && $d->foto) Storage::disk('public')->delete($d->foto);
        DB::table('destinasi')->where('id_destinasi', $id)->delete();
        return back()->with('success', 'Destinasi berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        $valid = $request->validate([
            'nama_destinasi' => 'required|string|max:100',
            'lokasi'         => 'required|string|max:150',
            'deskripsi'      => 'nullable|string',
            'foto'           => 'nullable|image|max:2048',
        ]);
        unset($valid['foto']); // file ditangani terpisah
        return $valid;
    }
}
