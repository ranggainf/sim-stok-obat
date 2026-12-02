@extends('layouts.app')

@section('title', 'Kelola Akun Petugas')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div><h1 class="text-2xl font-bold text-slate-900">Kelola Akun Petugas</h1><p class="mt-1 text-sm text-slate-500">Tambah dan kelola akun pengguna dengan role petugas.</p></div>
        <a href="{{ route('petugas.create') }}" class="rounded-lg bg-teal-700 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-teal-800">+ Tambah Petugas</a>
    </div>

    <form method="GET" class="mb-4 flex gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="flex-1 rounded-lg border-slate-300 text-sm focus:border-teal-600 focus:ring-teal-600">
        <button type="submit" class="rounded-lg bg-slate-800 px-5 text-sm font-semibold text-white">Cari</button>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50"><tr><th class="px-5 py-3 text-left font-semibold text-slate-600">Nama</th><th class="px-5 py-3 text-left font-semibold text-slate-600">Email</th><th class="px-5 py-3 text-left font-semibold text-slate-600">Role</th><th class="px-5 py-3 text-right font-semibold text-slate-600">Aksi</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($petugas as $user)
                        <tr>
                            <td class="px-5 py-4 font-semibold">{{ $user->name }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $user->email }}</td>
                            <td class="px-5 py-4"><span class="rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">Petugas</span></td>
                            <td class="px-5 py-4"><div class="flex justify-end gap-3"><a href="{{ route('petugas.edit', $user) }}" class="font-semibold text-blue-600">Edit</a><form action="{{ route('petugas.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus akun petugas ini?')">@csrf @method('DELETE')<button class="font-semibold text-red-600">Hapus</button></form></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">Belum ada akun petugas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($petugas->hasPages())<div class="border-t border-slate-200 px-5 py-3">{{ $petugas->links() }}</div>@endif
    </div>
@endsection
