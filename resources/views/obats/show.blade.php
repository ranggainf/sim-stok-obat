@extends('layouts.app')

@section('title', 'Detail Obat')

@section('content')
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('obats.index') }}" class="mb-4 inline-block text-sm font-semibold text-teal-700 hover:text-teal-900">← Kembali ke daftar</a>
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-bold">{{ $obat->nama_obat }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $obat->kode_obat }}</p>

            <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-sm text-slate-500">Kategori</dt><dd class="mt-1 font-semibold">{{ $obat->kategori ?? '-' }}</dd></div>
                <div><dt class="text-sm text-slate-500">Satuan</dt><dd class="mt-1 font-semibold">{{ $obat->satuan }}</dd></div>
                <div><dt class="text-sm text-slate-500">Stok</dt><dd class="mt-1 font-semibold">{{ $obat->stok }}</dd></div>
                <div><dt class="text-sm text-slate-500">Stok Minimum</dt><dd class="mt-1 font-semibold">{{ $obat->stok_minimum }}</dd></div>
            </dl>
        </div>
    </div>
@endsection
