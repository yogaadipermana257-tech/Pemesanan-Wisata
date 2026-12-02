<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    /** Form pemesanan untuk satu paket */
    public function form($idPaket)
    {
        $paket = $this->ambilPaket($idPaket);
        abort_if(!$paket, 404);
        return view('pelanggan.pemesanan', compact('paket'));
    }

    /** Simpan pemesanan + detail pemesanan */
    public function simpan(Request $request)
    {
        $data = $request->validate([
            'id_paket'              => 'required|exists:paket_wisata,id_paket',
            'jumlah'                => 'required|integer|min:1|max:50',
            'tanggal_keberangkatan' => 'required|date|after_or_equal:today',
        ], [
            'tanggal_keberangkatan.after_or_equal' => 'Tanggal keberangkatan tidak boleh sebelum hari ini.',
        ]);

        $paket = DB::table('paket_wisata')->where('id_paket', $data['id_paket'])->first();
        $subtotal = (float) $paket->harga * (int) $data['jumlah'];

        $idPemesanan = DB::transaction(function () use ($data, $paket, $subtotal) {
            $id = DB::table('pemesanan')->insertGetId([
                'id_users'          => session('user')['id'],
                'tanggal_pemesanan' => now()->toDateString(),
                'status_pemesanan'  => 'Menunggu',
            ], 'id_pemesanan');

            DB::table('detail_pemesanan')->insert([
                'id_pemesanan'          => $id,
                'id_paket'              => $paket->id_paket,
                'tanggal_keberangkatan' => $data['tanggal_keberangkatan'],
                'harga_saat_pesan'      => $paket->harga,
                'subtotal'              => $subtotal,
            ]);

            return $id;
        });

        return redirect()->route('pembayaran', $idPemesanan)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.');
    }

    /** Halaman pembayaran */
    public function pembayaran($id)
    {
        $pesanan = $this->ambilPesanan($id);
        abort_if(!$pesanan, 404);

        $bayar = $this->pembayaranTerakhir($id);
        if ($bayar && $bayar->status_pembayaran !== 'ditolak') {
            return redirect()->route('status', $id)->with('success', 'Pembayaran untuk pesanan ini sudah dikirim.');
        }

        return view('pelanggan.pembayaran', compact('pesanan', 'bayar'));
    }

    /** Simpan pembayaran + upload bukti */
    public function simpanPembayaran(Request $request, $id)
    {
        $pesanan = $this->ambilPesanan($id);
        abort_if(!$pesanan, 404);

        $data = $request->validate([
            'metode_pembayaran' => 'required|in:Transfer Bank,E-Wallet,QRIS',
            'bukti_pembayaran'  => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'bukti_pembayaran.required' => 'Bukti pembayaran wajib diunggah.',
            'bukti_pembayaran.mimes'    => 'Bukti harus berupa JPG, PNG, atau PDF.',
            'bukti_pembayaran.max'      => 'Ukuran bukti maksimal 2 MB.',
        ]);

        $path = $request->file('bukti_pembayaran')->store('bukti', 'public');

        DB::table('pembayaran')->insert([
            'id_pemesanan'       => $id,
            'tanggal_pembayaran' => now(),
            'metode_pembayaran'  => $data['metode_pembayaran'],
            'jumlah_pembayaran'  => $pesanan->total,
            'bukti_pembayaran'   => $path,
            'status_pembayaran'  => 'menunggu',
        ]);

        return redirect()->route('status', $id)
            ->with('success', 'Bukti pembayaran terkirim. Menunggu konfirmasi admin.');
    }

    /** Riwayat pemesanan milik user yang login */
    public function riwayat()
    {
        $riwayat = DB::table('pemesanan')
            ->join('detail_pemesanan', 'pemesanan.id_pemesanan', '=', 'detail_pemesanan.id_pemesanan')
            ->join('paket_wisata', 'detail_pemesanan.id_paket', '=', 'paket_wisata.id_paket')
            ->where('pemesanan.id_users', session('user')['id'])
            ->select('pemesanan.*', 'paket_wisata.nama_paket', 'detail_pemesanan.tanggal_keberangkatan', 'detail_pemesanan.subtotal')
            ->orderByDesc('pemesanan.id_pemesanan')
            ->get();

        return view('pelanggan.riwayat', compact('riwayat'));
    }

    /** Status satu pesanan (default: pesanan terbaru) */
    public function status($id = null)
    {
        $uid = session('user')['id'];

        if (!$id) {
            $id = DB::table('pemesanan')->where('id_users', $uid)->max('id_pemesanan');
        }

        $pesanan = $id ? $this->ambilPesanan($id) : null;
        $bayar = $pesanan ? $this->pembayaranTerakhir($id) : null;

        // Langkah yang sudah tercapai (0-4)
        $langkah = 0;
        if ($pesanan) {
            $langkah = 1;
            if ($bayar && $bayar->status_pembayaran === 'berhasil') $langkah = 2;
            if (in_array($pesanan->status_pemesanan, ['diproses', 'selesai'])) $langkah = max($langkah, 3);
            if ($pesanan->status_pemesanan === 'selesai') $langkah = 4;
        }

        return view('pelanggan.status', compact('pesanan', 'bayar', 'langkah'));
    }

    // ---------- helper ----------
    private function ambilPaket($id)
    {
        return DB::table('paket_wisata')
            ->leftJoin('destinasi', 'paket_wisata.id_destinasi', '=', 'destinasi.id_destinasi')
            ->select('paket_wisata.*', 'destinasi.nama_destinasi', 'destinasi.lokasi', 'destinasi.foto')
            ->where('paket_wisata.id_paket', $id)->first();
    }

    /** Pesanan milik user login, lengkap dengan paket & total */
    private function ambilPesanan($id)
    {
        return DB::table('pemesanan')
            ->join('detail_pemesanan', 'pemesanan.id_pemesanan', '=', 'detail_pemesanan.id_pemesanan')
            ->join('paket_wisata', 'detail_pemesanan.id_paket', '=', 'paket_wisata.id_paket')
            ->leftJoin('destinasi', 'paket_wisata.id_destinasi', '=', 'destinasi.id_destinasi')
            ->where('pemesanan.id_pemesanan', $id)
            ->where('pemesanan.id_users', session('user')['id'])
            ->select(
                'pemesanan.*',
                'paket_wisata.nama_paket',
                'destinasi.foto',
                'destinasi.nama_destinasi',
                'detail_pemesanan.tanggal_keberangkatan',
                'detail_pemesanan.harga_saat_pesan',
                'detail_pemesanan.subtotal as total'
            )->first();
    }

    private function pembayaranTerakhir($idPemesanan)
    {
        return DB::table('pembayaran')->where('id_pemesanan', $idPemesanan)->orderByDesc('id_pembayaran')->first();
    }
}
