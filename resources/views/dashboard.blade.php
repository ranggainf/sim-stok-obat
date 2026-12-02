@extends('layouts.app')

@section('title', 'Dashboard - Sim Obat')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
        <p class="mt-1 text-sm text-slate-500">Ringkasan kondisi stok obat Anda.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Jenis Obat</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($totalJenisObat) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Stok Unit</p>
            <p class="mt-2 text-3xl font-bold text-blue-700">{{ number_format($totalStok) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Obat Stok Menipis</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">{{ number_format($obatMenipis) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Hampir Kedaluwarsa</p>
            <p class="mt-2 text-3xl font-bold text-red-600">{{ number_format($obatHampirKedaluwarsa) }}</p>
        </div>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-slate-900">Perlu Perhatian Segera</h2>
            <p class="mt-1 text-sm text-slate-500">Obat dengan stok menipis atau kedaluwarsa dalam {{ $warningDays }} hari.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold text-slate-600">Obat</th>
                        <th class="px-5 py-3 text-left font-semibold text-slate-600">Stok</th>
                        <th class="px-5 py-3 text-left font-semibold text-slate-600">Kedaluwarsa</th>
                        <th class="px-5 py-3 text-left font-semibold text-slate-600">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($peringatanObat as $obat)
                        @php
                            $menipis = $obat->stok <= $obat->stok_minimum;
                            $kedaluwarsa = $obat->tanggal_kedaluwarsa && $obat->tanggal_kedaluwarsa->lte(now()->addDays($warningDays));
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $obat->nama_obat }}</p>
                                <p class="text-xs text-slate-500">{{ $obat->kode_obat }}</p>
                            </td>
                            <td class="px-5 py-4">{{ $obat->stok }} {{ $obat->satuan }}</td>
                            <td class="px-5 py-4">{{ $obat->tanggal_kedaluwarsa?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-5 py-4">
                                @if ($kedaluwarsa)
                                    <span class="mr-1 inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">Kedaluwarsa</span>
                                @elseif ($menipis)
                                    <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Menipis</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Tidak ada obat yang perlu diperingatkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
