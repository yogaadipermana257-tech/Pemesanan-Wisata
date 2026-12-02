@extends('layouts.admin')
@section('title', $paket ? 'Edit Paket Wisata' : 'Tambah Paket Wisata')
@section('heading', $paket ? 'Edit Paket Wisata' : 'Tambah Paket Wisata')
@section('content')
<a href="{{ route('admin.paket') }}" class="text-sm font-bold text-blue-600">← Kembali</a>
<h1 class="mt-3 text-2xl font-extrabold">{{ $paket ? 'Edit Paket Wisata' : 'Tambah Paket Wisata' }}</h1>
@if($destinasi->isEmpty())<div class="mt-6 rounded-xl bg-amber-50 p-4 text-sm text-amber-800">Belum ada destinasi. <a href="{{ route('admin.destinasi.create') }}" class="font-bold underline">Tambah destinasi dulu</a>.</div>@endif
<form method="POST" action="{{ $paket ? route('admin.paket.update',$paket->id_paket) : route('admin.paket.store') }}" class="mt-6 grid max-w-3xl gap-4 rounded-2xl bg-white p-6 shadow-sm sm:grid-cols-2">
@csrf @if($paket) @method('PUT') @endif
<label class="text-sm font-semibold sm:col-span-2">Nama Paket<input name="nama_paket" value="{{ old('nama_paket',$paket->nama_paket ?? '') }}" required class="mt-2 w-full rounded-xl border px-4 py-3 font-normal"></label>
<label class="text-sm font-semibold">Destinasi<select name="id_destinasi" required class="mt-2 w-full rounded-xl border px-4 py-3 font-normal"><option value="">-- Pilih destinasi --</option>@foreach($destinasi as $d)<option value="{{ $d->id_destinasi }}" @selected(old('id_destinasi',$paket->id_destinasi ?? '')==$d->id_destinasi)>{{ $d->nama_destinasi }}</option>@endforeach</select></label>
<label class="text-sm font-semibold">Durasi<input name="durasi" value="{{ old('durasi',$paket->durasi ?? '') }}" placeholder="contoh: 3 Hari 2 Malam" required class="mt-2 w-full rounded-xl border px-4 py-3 font-normal"></label>
<label class="text-sm font-semibold sm:col-span-2">Harga per orang (Rp)<input type="number" min="0" name="harga" value="{{ old('harga',isset($paket)?(int)$paket->harga:'') }}" required class="mt-2 w-full rounded-xl border px-4 py-3 font-normal"></label>
<label class="text-sm font-semibold sm:col-span-2">Fasilitas<textarea name="fasilitas" rows="4" placeholder="Satu fasilitas per baris" class="mt-2 w-full rounded-xl border px-4 py-3 font-normal">{{ old('fasilitas',$paket->fasilitas ?? '') }}</textarea></label>
<label class="text-sm font-semibold sm:col-span-2">Deskripsi Paket<textarea name="deskripsi_paket" rows="4" class="mt-2 w-full rounded-xl border px-4 py-3 font-normal">{{ old('deskripsi_paket',$paket->deskripsi_paket ?? '') }}</textarea></label>
<div class="flex gap-3 sm:col-span-2"><button class="rounded-xl bg-blue-600 px-6 py-3 font-bold text-white">Simpan</button><a href="{{ route('admin.paket') }}" class="rounded-xl bg-slate-100 px-6 py-3 font-bold">Batal</a></div>
</form>
@endsection
