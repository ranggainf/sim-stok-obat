@extends('layouts.app')

@section('title', 'Tambah Obat')

@section('content')
    <div class="mb-6"><h1 class="text-2xl font-bold text-slate-900">Tambah Obat</h1></div>
    <form action="{{ route('obats.store') }}" method="POST" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        @csrf
        @include('obats.form', ['buttonText' => 'Simpan Obat'])
    </form>
@endsection
