@extends('layouts.app')

@section('title', 'Data Obat')

@section('content')
    @php
        $search = request('search');
    @endphp

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Data Obat</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola master data dan status persediaan obat.</p>
        </div>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('obats.create') }}" class="inline-flex items-center justify-center rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-teal-800">+ Tambah Obat</a>
        @endif
    </div>

    <div class="mb-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('obats.index') }}" class="grid gap-3 md:grid-cols-[1fr_220px_auto]">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode atau nama obat..." class="rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
            <select name="status" class="rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                <option value="">Semua Status</option>
                <option value="menipis" @selected($status === 'menipis')>Stok Menipis</option>
                <option value="kedaluwarsa" @selected($status === 'kedaluwarsa')>Hampir Kedaluwarsa</option>
            </select>
            <button type="submit" class="rounded-lg bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-900">Cari</button>
        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Kode</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Nama Obat</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Kategori</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Stok</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Kedaluwarsa</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Status</th>
                        <th class="px-4 py-3 text-right font-semibold text-slate-600">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($obats as $obat)
                        @php
                            $kedaluwarsa = $obat->tanggal_kedaluwarsa && $obat->tanggal_kedaluwarsa->lte(now()->addDays($warningDays));
                            $menipis = $obat->stok <= $obat->stok_minimum;
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4 font-mono text-xs font-semibold text-slate-700">{{ $obat->kode_obat }}</td>
                            <td class="px-4 py-4"><a href="{{ route('obats.show', $obat) }}" class="font-semibold text-slate-900 hover:text-teal-700">{{ $obat->nama_obat }}</a></td>
                            <td class="px-4 py-4 text-slate-600">{{ $obat->kategori ?? '-' }}</td>
                            <td class="px-4 py-4"><span class="font-semibold">{{ $obat->stok }}</span> {{ $obat->satuan }}</td>
                            <td class="px-4 py-4">{{ $obat->tanggal_kedaluwarsa?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-4 py-4">
                                @if ($kedaluwarsa)
                                    <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">Kedaluwarsa</span>
                                @elseif ($menipis)
                                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Menipis</span>
                                @else
                                    <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Aman</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                @if(auth()->user()->isAdmin())
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('obats.edit', $obat) }}" class="font-semibold text-blue-600 hover:text-blue-800">Edit</a>
                                    <form action="{{ route('obats.destroy', $obat) }}" method="POST" onsubmit="return confirm('Hapus data obat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-semibold text-red-600 hover:text-red-800">Hapus</button>
                                    </form>
                                </div>
                                @else
                                <span class="block text-right text-slate-400">Baca saja</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">Belum ada data obat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($obats->hasPages())
            <div class="border-t border-slate-200 px-4 py-3">{{ $obats->links() }}</div>
        @endif
    </div>
@endsection
