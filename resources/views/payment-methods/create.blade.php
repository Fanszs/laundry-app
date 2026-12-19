
@extends('layouts.app')

@section('title', 'Tambah Metode Pembayaran')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Tambah Metode Pembayaran
    </h1>

    <p class="mt-1 text-sm text-gray-500">
        Masukkan informasi metode pembayaran baru.
    </p>
</div>

<div class="max-w-2xl rounded-lg bg-white p-6 shadow">
    @include('payment-methods._form')
</div>

@endsection