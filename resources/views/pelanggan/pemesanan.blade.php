@extends('layouts.pelanggan')
@section('title','Form Pemesanan')
@section('content')
@php $foto = $paket->foto ? asset('storage/'.$paket->foto) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=700&q=80'; @endphp
<div class="container-main px-5 py-12"><p class="text-sm font-bold text-blue-600">PEMESANAN</p><h1 class="mt-2 text-3xl font-extrabold">Form Pemesanan</h1>
<div class="mt-8 grid gap-7 lg:grid-cols-[1.4fr_.8fr]">
<section class="rounded-2xl border bg-white p-6"><h2 class="font-extrabold">Data Pemesan</h2>
<form method="POST" action="{{ route('pemesanan.simpan') }}" class="mt-5 grid gap-4 sm:grid-cols-2">@csrf
<input type="hidden" name="id_paket" value="{{ $paket->id_paket }}">
<label class="text-sm font-semibold sm:col-span-2">Nama Pemesan<input value="{{ session('user.nama') }}" readonly class="mt-2 w-full rounded-xl border bg-slate-50 px-4 py-3 font-normal"></label>
<label class="text-sm font-semibold">Jumlah Peserta<input type="number" id="jumlah" name="jumlah" min="1" max="50" value="{{ old('jumlah',1) }}" required class="mt-2 w-full rounded-xl border px-4 py-3 font-normal"></label>
<label class="text-sm font-semibold">Tanggal Keberangkatan<input type="date" name="tanggal_keberangkatan" min="{{ now()->toDateString() }}" value="{{ old('tanggal_keberangkatan') }}" required class="mt-2 w-full rounded-xl border px-4 py-3 font-normal"></label>
<button type="submit" class="rounded-xl bg-blue-600 py-4 text-center font-bold text-white sm:col-span-2">Pesan & Lanjutkan ke Pembayaran →</button>
</form></section>
<aside class="h-fit rounded-2xl border bg-white p-6"><h2 class="font-extrabold">Ringkasan Pesanan</h2><img src="{{ $foto }}" onerror="this.src='https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=700&q=80'" class="mt-4 h-40 w-full rounded-xl object-cover" alt=""><h3 class="mt-4 font-bold">{{ $paket->nama_paket }}</h3><p class="mt-1 text-sm text-slate-500">{{ $paket->nama_destinasi }} · {{ $paket->durasi }}</p><p class="mt-1 text-sm text-slate-500">Rp {{ number_format((float)$paket->harga,0,',','.') }} / orang</p><div class="mt-5 flex justify-between border-t pt-4"><b>Total Harga</b><b id="total" class="text-blue-700">Rp {{ number_format((float)$paket->harga,0,',','.') }}</b></div></aside>
</div></div>
<script>
const harga={{ (float)$paket->harga }}, j=document.getElementById('jumlah'), t=document.getElementById('total');
function hitung(){const n=Math.max(1,parseInt(j.value)||1);t.textContent='Rp '+(harga*n).toLocaleString('id-ID');}
j.addEventListener('input',hitung);hitung();
</script>
@endsection
