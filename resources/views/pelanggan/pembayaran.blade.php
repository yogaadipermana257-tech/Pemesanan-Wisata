@extends('layouts.pelanggan')
@section('title','Pembayaran')
@section('content')
@php $foto = $pesanan->foto ? asset('storage/'.$pesanan->foto) : 'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=300&q=80'; @endphp
<div class="container-main px-5 py-12"><p class="text-sm font-bold text-blue-600">PEMBAYARAN · PESANAN #{{ str_pad($pesanan->id_pemesanan,4,'0',STR_PAD_LEFT) }}</p><h1 class="mt-2 text-3xl font-extrabold">Pembayaran</h1>
@if($bayar && $bayar->status_pembayaran==='ditolak')<div class="mt-5 rounded-xl bg-rose-50 p-4 text-sm font-semibold text-rose-700">Pembayaran sebelumnya ditolak admin. Silakan unggah ulang bukti yang benar.</div>@endif
<div class="mt-8 grid gap-6 md:grid-cols-2">
<section class="rounded-2xl border bg-white p-6"><h2 class="font-extrabold">Metode Pembayaran</h2>
<form method="POST" action="{{ route('pembayaran.simpan',$pesanan->id_pemesanan) }}" enctype="multipart/form-data">@csrf
<div class="mt-5 space-y-3">@foreach(['Transfer Bank','E-Wallet','QRIS'] as $metode)<label class="flex items-center gap-3 rounded-xl border p-4"><input type="radio" name="metode_pembayaran" value="{{ $metode }}" @checked(old('metode_pembayaran',$loop->first?$metode:'')===$metode)> <b>{{ $metode }}</b></label>@endforeach</div>
<label class="mt-6 block text-sm font-semibold">Upload Bukti Pembayaran<input type="file" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,.pdf" required class="mt-3 block w-full rounded-xl border p-3 text-sm"></label>
<button class="mt-5 w-full rounded-xl bg-blue-600 py-4 font-bold text-white" type="submit">Konfirmasi Pembayaran</button></form></section>
<section class="h-fit rounded-2xl border bg-white p-6"><h2 class="font-extrabold">Ringkasan Pesanan</h2><div class="mt-5 flex gap-4"><img src="{{ $foto }}" onerror="this.src='https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=300&q=80'" class="h-20 w-24 rounded-xl object-cover" alt=""><div><b>{{ $pesanan->nama_paket }}</b><p class="text-sm text-slate-500">{{ (int) round($pesanan->total / max(1,$pesanan->harga_saat_pesan)) }} Orang · Berangkat {{ \Carbon\Carbon::parse($pesanan->tanggal_keberangkatan)->format('d M Y') }}</p></div></div><div class="mt-6 flex justify-between border-t pt-5"><b>Total Pembayaran</b><b class="text-blue-700">Rp {{ number_format((float)$pesanan->total,0,',','.') }}</b></div></section>
</div></div>
@endsection
