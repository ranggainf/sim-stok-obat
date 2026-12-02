@extends('layouts.app')
@section('title', 'Edit Petugas')
@section('content')
    <h1 class="mb-6 text-2xl font-bold text-slate-900">Edit Akun Petugas</h1>
    <form action="{{ route('petugas.update', $petugas) }}" method="POST" class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('petugas.form', ['petugas' => $petugas, 'buttonText' => 'Perbarui Petugas'])
    </form>
@endsection
