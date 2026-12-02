@extends('layouts.app')

@section('title', 'Mutasi Stok')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Mutasi Stok</h1>
        <p class="mt-1 text-sm text-slate-500">Catat stok masuk atau stok keluar secara cepat.</p>
    </div>

    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <h2 class="mb-4 font-bold text-slate-900">Input Transaksi Cepat</h2>
        <form action="{{ route('stock-movements.store') }}" method="POST" class="grid gap-4 lg:grid-cols-12">
            @csrf
            <div class="lg:col-span-4">
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Obat</label>
                <select name="obat_id" required class="w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    <option value="">Pilih obat</option>
                    @foreach ($obats as $obat)
                        <option value="{{ $obat->id }}" @selected(old('obat_id') == $obat->id)> {{ $obat->nama_obat }} — Stok {{ $obat->stok }} {{ $obat->satuan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-2">
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Tipe</label>
                <select name="tipe" required class="w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
                    <option value="masuk" @selected(old('tipe', 'masuk') === 'masuk')>Stok Masuk</option>
                    <option value="keluar" @selected(old('tipe') === 'keluar')>Stok Keluar</option>
                </select>
            </div>
            <div class="lg:col-span-2">
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Jumlah</label>
                <input type="number" name="jumlah" value="{{ old('jumlah') }}" min="1" required placeholder="0" class="w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
            </div>
            <div class="lg:col-span-4">
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">Keterangan</label>
                <input type="text" name="keterangan" value="{{ old('keterangan') }}" maxlength="255" placeholder="Contoh: Pembelian dari pemasok" class="w-full rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
            </div>
            <div class="lg:col-span-12 flex justify-end">
                <button type="submit" class="rounded-lg bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">Simpan Transaksi</button>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-slate-900">Riwayat Mutasi Stok</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold text-slate-600">Waktu</th>
                        <th class="px-5 py-3 text-left font-semibold text-slate-600">Obat</th>
                        <th class="px-5 py-3 text-left font-semibold text-slate-600">Tipe</th>
                        <th class="px-5 py-3 text-right font-semibold text-slate-600">Jumlah</th>
                        <th class="px-5 py-3 text-left font-semibold text-slate-600">Nama Penginput / Role</th>
                        <th class="px-5 py-3 text-left font-semibold text-slate-600">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($movements as $movement)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4 text-slate-600">{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $movement->obat?->nama_obat ?? '-' }}</p>
                                <p class="text-xs text-slate-500">{{ $movement->obat?->kode_obat ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-4">
                                @if ($movement->tipe === 'masuk')
                                    <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Masuk</span>
                                @else
                                    <span class="rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">Keluar</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right font-bold {{ $movement->tipe === 'masuk' ? 'text-emerald-700' : 'text-red-700' }}">
                                {{ $movement->tipe === 'masuk' ? '+' : '-' }}{{ $movement->jumlah }}
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $movement->user?->name ?? '-' }}@if($movement->user) <span class="ml-1 text-xs text-slate-400">({{ ucfirst($movement->user->role) }})</span>@endif</td>
                            <td class="px-5 py-4 text-slate-600">{{ $movement->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada riwayat mutasi stok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($movements->hasPages())
            <div class="border-t border-slate-200 px-5 py-3">{{ $movements->links() }}</div>
        @endif
    </div>
@endsection
