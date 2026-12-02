@extends('layouts.app')

@section('title', 'Laporan PDF')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Laporan PDF</h1>
        <p class="mt-1 text-sm text-slate-500">Cetak laporan stok obat dan riwayat mutasi.</p>
    </div>

    <form action="{{ route('laporan.pdf') }}" method="POST" class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        <div class="grid gap-5 md:grid-cols-2">
            <div><label class="mb-1.5 block text-sm font-semibold">Periode</label><select name="periode" required class="w-full rounded-lg border-slate-300"><option value="1_hari">Hari ini</option><option value="1_minggu">7 hari terakhir</option><option value="1_bulan">30 hari terakhir</option><option value="semua" selected>Semua periode</option></select></div>
            <div><label class="mb-1.5 block text-sm font-semibold">Estimasi</label><select name="estimasi" required class="w-full rounded-lg border-slate-300"><option value="none">Tanpa Estimasi</option><option value="kebutuhan_restok">Estimasi Kebutuhan Restok</option><option value="perputaran_stok">Estimasi Perputaran Stok</option></select></div>
        </div>
        <div class="mt-6 flex justify-end"><button type="submit" class="rounded-lg bg-red-700 px-5 py-2.5 text-sm font-bold text-white hover:bg-red-800">Unduh PDF</button></div>
    </form>
@endsection
