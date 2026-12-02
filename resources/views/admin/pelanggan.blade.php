@extends('layouts.admin')
@section('title','Data Pelanggan')
@section('heading','Data Pelanggan')
@section('content')
<h1 class="text-2xl font-extrabold">Data Pelanggan</h1><p class="mt-1 text-sm text-slate-500">Daftar akun dengan role pelanggan.</p><div class="mt-6 overflow-x-auto rounded-2xl bg-white shadow-sm"><table class="w-full min-w-[650px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="p-4">No</th><th class="p-4">Nama</th><th class="p-4">Email</th><th class="p-4">Alamat</th><th class="p-4">Role</th></tr></thead><tbody class="divide-y">@forelse($pelanggan as $i=>$u)<tr><td class="p-4">{{ $i+1 }}</td><td class="p-4 font-bold">{{ $u->nama }}</td><td class="p-4">{{ $u->email }}</td><td class="p-4">{{ $u->alamat }}</td><td class="p-4"><span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">{{ $u->role }}</span></td></tr>@empty<tr><td colspan="5" class="p-8 text-center text-slate-400">Belum ada data pelanggan.</td></tr>@endforelse</tbody></table></div>
@endsection
