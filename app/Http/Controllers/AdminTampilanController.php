<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminTampilanController extends Controller
{
    public function dashboard()
    {
        $totalPaket = DB::table('paket_wisata')->count();
        $totalPelanggan = DB::table('users')->where('role', 'pelanggan')->count();
        $totalPemesanan = DB::table('pemesanan')->count();
        $totalPembayaran = DB::table('pembayaran')->where('status_pembayaran', 'berhasil')->count();

        $pesananTerbaru = DB::table('pemesanan')
            ->leftJoin('users', 'pemesanan.id_users', '=', 'users.id_users')
            ->select('pemesanan.*', 'users.nama')
            ->orderByDesc('pemesanan.id_pemesanan')->limit(5)->get();

        $grafik = [];
        for ($i = 5; $i >= 0; $i--) {
            $d = now()->startOfMonth()->subMonths($i);
            $grafik[] = [
                'label'  => $d->translatedFormat('M'),
                'jumlah' => DB::table('pemesanan')
                    ->whereYear('tanggal_pemesanan', $d->year)
                    ->whereMonth('tanggal_pemesanan', $d->month)->count(),
            ];
        }

        return view('admin.dashboard', compact(
            'totalPaket', 'totalPelanggan', 'totalPemesanan', 'totalPembayaran', 'pesananTerbaru', 'grafik'
        ));
    }

    public function pelanggan()
    {
        $pelanggan = DB::table('users')->where('role', 'pelanggan')->orderByDesc('id_users')->get();
        return view('admin.pelanggan', compact('pelanggan'));
    }

    public function pemesanan()
    {
        $pemesanan = DB::table('pemesanan')
            ->leftJoin('users', 'pemesanan.id_users', '=', 'users.id_users')
            ->leftJoin('detail_pemesanan', 'pemesanan.id_pemesanan', '=', 'detail_pemesanan.id_pemesanan')
            ->leftJoin('paket_wisata', 'detail_pemesanan.id_paket', '=', 'paket_wisata.id_paket')
            ->select('pemesanan.*', 'users.nama', 'users.email', 'paket_wisata.nama_paket',
                'detail_pemesanan.tanggal_keberangkatan', 'detail_pemesanan.subtotal')
            ->orderByDesc('pemesanan.id_pemesanan')->get();
        return view('admin.pemesanan', compact('pemesanan'));
    }

    public function pembayaran()
    {
        $pembayaran = DB::table('pembayaran')
            ->leftJoin('pemesanan', 'pembayaran.id_pemesanan', '=', 'pemesanan.id_pemesanan')
            ->leftJoin('users', 'pemesanan.id_users', '=', 'users.id_users')
            ->select('pembayaran.*', 'users.nama', 'pemesanan.status_pemesanan')
            ->orderByDesc('pembayaran.id_pembayaran')->get();
        return view('admin.pembayaran', compact('pembayaran'));
    }

    public function ubahStatus(Request $request, $id)
    {
        $data = $request->validate([
            'status_pemesanan' => 'required|in:Menunggu,diproses,selesai,dibatalkan',
        ]);
        DB::table('pemesanan')->where('id_pemesanan', $id)->update($data);
        return back()->with('success', 'Status pemesanan #' . $id . ' diperbarui.');
    }

    public function konfirmasi($id)
    {
        $bayar = DB::table('pembayaran')->where('id_pembayaran', $id)->first();
        abort_if(!$bayar, 404);

        DB::transaction(function () use ($id, $bayar) {
            DB::table('pembayaran')->where('id_pembayaran', $id)->update(['status_pembayaran' => 'berhasil']);
            DB::table('pemesanan')->where('id_pemesanan', $bayar->id_pemesanan)
                ->where('status_pemesanan', 'Menunggu')->update(['status_pemesanan' => 'diproses']);
        });

        return back()->with('success', 'Pembayaran dikonfirmasi, pesanan diproses.');
    }

    public function tolak($id)
    {
        abort_if(!DB::table('pembayaran')->where('id_pembayaran', $id)->exists(), 404);
        DB::table('pembayaran')->where('id_pembayaran', $id)->update(['status_pembayaran' => 'ditolak']);
        return back()->with('success', 'Pembayaran ditolak.');
    }

    public function laporan()
    {
        $jumlahPesanan = DB::table('pemesanan')->count();
        $pendapatan = DB::table('pembayaran')->where('status_pembayaran', 'berhasil')->sum('jumlah_pembayaran');
        $jumlahPelanggan = DB::table('users')->where('role', 'pelanggan')->count();
        $laporan = DB::table('detail_pemesanan')
            ->join('paket_wisata', 'detail_pemesanan.id_paket', '=', 'paket_wisata.id_paket')
            ->select('paket_wisata.nama_paket', DB::raw('COUNT(detail_pemesanan.id_detail) as jumlah'), DB::raw('SUM(detail_pemesanan.subtotal) as total'))
            ->groupBy('paket_wisata.id_paket', 'paket_wisata.nama_paket')->get();

        return view('admin.laporan', compact('jumlahPesanan', 'pendapatan', 'jumlahPelanggan', 'laporan'));
    }
}
