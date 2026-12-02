@extends('layouts.admin')
@section('title', $destinasi ? 'Edit Destinasi' : 'Tambah Destinasi')
@section('heading', $destinasi ? 'Edit Destinasi' : 'Tambah Destinasi')
@section('content')
<a href="{{ route('admin.destinasi') }}" class="text-sm font-bold text-blue-600">← Kembali</a>
<h1 class="mt-3 text-2xl font-extrabold">{{ $destinasi ? 'Edit Destinasi' : 'Tambah Destinasi' }}</h1>
<form method="POST" enctype="multipart/form-data" action="{{ $destinasi ? route('admin.destinasi.update',$destinasi->id_destinasi) : route('admin.destinasi.store') }}" class="mt-6 grid max-w-3xl gap-4 rounded-2xl bg-white p-6 shadow-sm">
@csrf @if($destinasi) @method('PUT') @endif
<label class="text-sm font-semibold">Nama Destinasi<input name="nama_destinasi" value="{{ old('nama_destinasi',$destinasi->nama_destinasi ?? '') }}" required class="mt-2 w-full rounded-xl border px-4 py-3 font-normal"></label>
<label class="text-sm font-semibold">Lokasi<input name="lokasi" value="{{ old('lokasi',$destinasi->lokasi ?? '') }}" placeholder="contoh: Nusa Tenggara Timur" required class="mt-2 w-full rounded-xl border px-4 py-3 font-normal"></label>
<label class="text-sm font-semibold">Deskripsi<textarea name="deskripsi" rows="4" class="mt-2 w-full rounded-xl border px-4 py-3 font-normal">{{ old('deskripsi',$destinasi->deskripsi ?? '') }}</textarea></label>
<label class="text-sm font-semibold">Foto (JPG/PNG, maks 2 MB)@if($destinasi && $destinasi->foto)<img src="{{ asset('storage/'.$destinasi->foto) }}" class="mt-2 h-28 rounded-xl object-cover" alt="">@endif<input type="file" name="foto" accept="image/*" class="mt-2 block w-full rounded-xl border p-3 text-sm font-normal"></label>
<div class="flex gap-3"><button class="rounded-xl bg-blue-600 px-6 py-3 font-bold text-white">Simpan</button><a href="{{ route('admin.destinasi') }}" class="rounded-xl bg-slate-100 px-6 py-3 font-bold">Batal</a></div>
</form>
@endsection
