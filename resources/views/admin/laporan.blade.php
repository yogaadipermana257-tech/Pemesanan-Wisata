@extends('layouts.admin')
@section('title','Laporan Pemesanan')
@section('heading','Laporan Pemesanan')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3"><div><h1 class="text-2xl font-extrabold">Laporan Pemesanan</h1><p class="mt-1 text-sm text-slate-500">Ringkasan data pemesanan dan pendapatan.</p></div><button onclick="window.print()" class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white print:hidden">Cetak Laporan</button></div>
<div class="mt-6 grid gap-4 sm:grid-cols-3">@foreach([['Total Pemesanan',$jumlahPesanan],['Total Pendapatan','Rp '.number_format((float)$pendapatan,0,',','.')],['Pelanggan',$jumlahPelanggan]] as $s)<div class="rounded-2xl bg-white p-5 shadow-sm"><p class="text-sm text-slate-500">{{ $s[0] }}</p><p class="mt-3 text-2xl font-extrabold">{{ $s[1] }}</p></div>@endforeach</div>
<div class="mt-6 overflow-x-auto rounded-2xl bg-white p-6 shadow-sm"><h2 class="font-extrabold">Rekap Paket Wisata</h2><table class="mt-5 w-full min-w-[500px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="p-4">Paket Wisata</th><th class="p-4">Jumlah Pesanan</th><th class="p-4">Total Pendapatan</th></tr></thead><tbody class="divide-y">@forelse($laporan as $r)<tr><td class="p-4 font-bold">{{ $r->nama_paket }}</td><td class="p-4">{{ $r->jumlah }}</td><td class="p-4">Rp {{ number_format((float)$r->total,0,',','.') }}</td></tr>@empty<tr><td colspan="3" class="p-6 text-center text-slate-400">Belum ada data laporan.</td></tr>@endforelse</tbody></table></div>
@endsection
