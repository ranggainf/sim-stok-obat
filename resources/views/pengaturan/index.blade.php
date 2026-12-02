@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Pengaturan</h1>
        <p class="mt-1 text-sm text-slate-500">Kelola profil akun dan pengaturan sistem.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-lg font-bold">Profil Saya</h2>
            <form action="{{ route('pengaturan.profile') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div><label class="mb-1.5 block text-sm font-semibold">Nama</label><input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="w-full rounded-lg border-slate-300"></div>
                <div><label class="mb-1.5 block text-sm font-semibold">Email</label><input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full rounded-lg border-slate-300"></div>
                <button type="submit" class="rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white">Simpan Profil</button>
            </form>

            <hr class="my-6">
            <h3 class="mb-4 font-bold">Ganti Password</h3>
            <form action="{{ route('pengaturan.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div><label class="mb-1.5 block text-sm font-semibold">Password Saat Ini</label><input type="password" name="current_password" required class="w-full rounded-lg border-slate-300"></div>
                <div><label class="mb-1.5 block text-sm font-semibold">Password Baru</label><input type="password" name="password" required minlength="8" class="w-full rounded-lg border-slate-300"></div>
                <div><label class="mb-1.5 block text-sm font-semibold">Konfirmasi Password Baru</label><input type="password" name="password_confirmation" required minlength="8" class="w-full rounded-lg border-slate-300"></div>
                <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white">Ganti Password</button>
            </form>
        </div>

        @if(auth()->user()->isAdmin())
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-lg font-bold">Pengaturan Sistem</h2>
            <form action="{{ route('pengaturan.system') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div><label class="mb-1.5 block text-sm font-semibold">Nama Instansi / Apotek</label><input type="text" name="nama_instansi" value="{{ old('nama_instansi', $setting->nama_instansi) }}" required class="w-full rounded-lg border-slate-300"></div>
                <div><label class="mb-1.5 block text-sm font-semibold">Alamat / Kop PDF</label><textarea name="alamat" rows="4" class="w-full rounded-lg border-slate-300">{{ old('alamat', $setting->alamat) }}</textarea></div>
                <div><label class="mb-1.5 block text-sm font-semibold">Hari Peringatan Kedaluwarsa</label><input type="number" name="hari_peringatan_kedaluwarsa" value="{{ old('hari_peringatan_kedaluwarsa', $setting->hari_peringatan_kedaluwarsa) }}" min="1" max="365" required class="w-full rounded-lg border-slate-300"><p class="mt-1 text-xs text-slate-500">Digunakan sebagai acuan identifikasi obat mendekati kedaluwarsa.</p></div>
                <button type="submit" class="rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white">Simpan Pengaturan Sistem</button>
            </form>
        </div>
        @endif
    </div>
@endsection
