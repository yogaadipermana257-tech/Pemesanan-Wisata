@extends('layouts.pelanggan')
@section('title','Riwayat Pemesanan')
@section('content')
<div class="container-main px-5 py-12"><h1 class="text-3xl font-extrabold">Riwayat Pemesanan</h1><p class="mt-2 text-slate-500">Daftar perjalanan yang pernah kamu pesan.</p>
<div class="mt-8 overflow-x-auto rounded-2xl border bg-white"><table class="w-full min-w-[650px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="p-4">Kode</th><th class="p-4">Paket</th><th class="p-4">Keberangkatan</th><th class="p-4">Total</th><th class="p-4">Status</th><th class="p-4">Aksi</th></tr></thead><tbody>
@forelse($riwayat as $r)<tr class="border-t"><td class="p-4 font-bold">INV-{{ str_pad($r->id_pemesanan,4,'0',STR_PAD_LEFT) }}</td><td class="p-4">{{ $r->nama_paket }}</td><td class="p-4">{{ \Carbon\Carbon::parse($r->tanggal_keberangkatan)->format('d M Y') }}</td><td class="p-4">Rp {{ number_format((float)$r->subtotal,0,',','.') }}</td><td class="p-4"><span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">{{ ucfirst($r->status_pemesanan) }}</span></td><td class="p-4"><a href="{{ route('status',$r->id_pemesanan) }}" class="font-bold text-blue-600">Lihat Status</a></td></tr>
@empty<tr><td colspan="6" class="p-8 text-center text-slate-400">Belum ada pemesanan. <a href="/paket-wisata" class="font-bold text-blue-600">Cari paket wisata</a></td></tr>@endforelse
</tbody></table></div></div>
@endsection
