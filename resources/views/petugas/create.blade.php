@extends('layouts.app')
@section('title', 'Tambah Petugas')
@section('content')
    <h1 class="mb-6 text-2xl font-bold text-slate-900">Tambah Akun Petugas</h1>
    <form action="{{ route('petugas.store') }}" method="POST" class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @include('petugas.form', ['buttonText' => 'Simpan Petugas'])
    </form>
@endsection
