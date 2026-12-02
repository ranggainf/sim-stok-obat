@extends('layouts.app')

@section('title', 'Edit Obat')

@section('content')
    <div class="mb-6"><h1 class="text-2xl font-bold text-slate-900">Edit Obat</h1></div>
    <form action="{{ route('obats.update', $obat) }}" method="POST" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        @csrf
        @method('PUT')
        @include('obats.form', ['obat' => $obat, 'buttonText' => 'Perbarui Obat'])
    </form>
@endsection
