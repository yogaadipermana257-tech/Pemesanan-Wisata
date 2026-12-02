@extends('layouts.pelanggan')
@section('title','Status Pemesanan')
@section('content')
<div class="mx-auto max-w-4xl px-5 py-12">
@if(!$pesanan)
<h1 class="text-3xl font-extrabold">Status Pemesanan</h1><div class="mt-8 rounded-2xl border bg-white p-10 text-center text-slate-500">Belum ada pesanan. <a href="/paket-wisata" class="font-bold text-blue-600">Pilih paket wisata</a></div>
@else
<p class="text-sm font-bold text-blue-600">PESANAN #{{ str_pad($pesanan->id_pemesanan,4,'0',STR_PAD_LEFT) }}</p><h1 class="mt-2 text-3xl font-extrabold">Status Pemesanan</h1>
<div class="mt-8 rounded-2xl border bg-white p-7"><h2 class="text-xl font-extrabold">{{ $pesanan->nama_paket }}</h2>
<p class="mt-1 text-sm text-slate-500">Berangkat {{ \Carbon\Carbon::parse($pesanan->tanggal_keberangkatan)->format('d M Y') }} · Total Rp {{ number_format((float)$pesanan->total,0,',','.') }}</p>
@if($pesanan->status_pemesanan==='dibatalkan')<div class="mt-6 rounded-xl bg-rose-50 p-4 text-sm font-semibold text-rose-700">Pesanan ini dibatalkan.</div>@endif
<div class="mt-9 grid grid-cols-4 gap-2 text-center">@foreach(['Pesanan Dibuat','Pembayaran Diverifikasi','Diproses','Selesai'] as $i=>$s)<div><div class="mx-auto grid h-10 w-10 place-items-center rounded-full {{ $i<$langkah?'bg-blue-600 text-white':'bg-slate-100 text-slate-400' }}">{{ $i<$langkah?'✓':$i+1 }}</div><p class="mt-2 text-xs font-bold">{{ $s }}</p></div>@endforeach</div>
<div class="mt-8 rounded-xl bg-blue-50 p-4 text-sm text-blue-800">
@if(!$bayar)Pembayaran belum dikirim. <a href="{{ route('pembayaran',$pesanan->id_pemesanan) }}" class="font-bold underline">Bayar sekarang</a>
@elseif($bayar->status_pembayaran==='menunggu')Bukti pembayaran sudah dikirim, menunggu konfirmasi admin.
@elseif($bayar->status_pembayaran==='ditolak')Pembayaran ditolak. <a href="{{ route('pembayaran',$pesanan->id_pemesanan) }}" class="font-bold underline">Kirim ulang bukti</a>
@else Pembayaran terverifikasi. Status pesanan: <b>{{ ucfirst($pesanan->status_pemesanan) }}</b>.@endif
</div></div>
<a href="{{ route('riwayat') }}" class="mt-6 inline-block text-sm font-bold text-blue-600">← Kembali ke Riwayat</a>
@endif
</div>
@endsection
