@extends('layouts.pelanggan')
@section('title','Daftar Paket Wisata')
@section('content')
<section class="bg-blue-50"><div class="container-main px-5 py-12"><p class="text-sm font-bold text-blue-600">JELAJAHI INDONESIA</p><h1 class="mt-2 text-4xl font-extrabold">Daftar Paket Wisata</h1><p class="mt-3 text-slate-500">Pilih destinasi favorit untuk perjalananmu.</p></div></section>
<section class="container-main px-5 py-12"><div class="mb-7 flex flex-wrap items-center justify-between gap-4"><h2 class="text-xl font-extrabold">Semua paket wisata</h2><form method="GET" class="flex gap-2"><input name="q" value="{{ request('q') }}" placeholder="Cari paket / destinasi..." class="rounded-xl border bg-white px-4 py-3 text-sm outline-none focus:border-blue-500"><button class="rounded-xl bg-blue-600 px-4 py-3 text-sm font-bold text-white">Cari</button></form></div>
@if($paket->count())<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@foreach($paket as $item)@include('partials.package-card',['item'=>$item])@endforeach</div>@else<div class="rounded-2xl border border-dashed bg-white p-10 text-center"><p class="text-lg font-bold">Data paket belum tersedia</p><p class="mt-2 text-sm text-slate-500">Pastikan tabel destinasi dan paket_wisata sudah berisi data.</p></div>@endif
</section>
@endsection
