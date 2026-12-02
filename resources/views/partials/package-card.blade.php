@php
    $foto = !empty($item->foto) ? asset('storage/'.$item->foto) : 'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=900&q=80';
    $nama = $item->nama_destinasi ?? $item->nama_paket ?? 'Paket Wisata';
@endphp
<article class="group overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
<img src="{{ $foto }}" onerror="this.src='https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=900&q=80'" class="h-48 w-full object-cover" alt="{{ $nama }}">
<div class="p-4"><div class="flex justify-between gap-2"><h3 class="font-extrabold">{{ $item->nama_paket ?? $nama }}</h3><span class="text-sm font-bold text-amber-500">★ 4.8</span></div>
<p class="mt-1 text-xs text-slate-500">{{ $nama }} · {{ $item->durasi ?? 'Paket wisata' }}</p>
<div class="mt-4 flex items-center justify-between border-t pt-3"><div><p class="text-[11px] text-slate-400">Harga per orang</p><p class="font-extrabold text-blue-700">Rp {{ number_format((float)($item->harga ?? 0),0,',','.') }}</p></div>
<a href="{{ route('paket.detail', $item->id_paket) }}" class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-bold text-white hover:bg-blue-700">Lihat Detail</a></div></div></article>
