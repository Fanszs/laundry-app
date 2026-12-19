@extends('layouts.app')

@section('title', 'Tambah Harga Cabang')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Tambah Harga Cabang
    </h1>

    <p class="mt-1 text-sm text-gray-500">
        Tentukan harga khusus layanan untuk cabang tertentu.
    </p>
</div>

<div class="max-w-3xl rounded-lg bg-white p-6 shadow">

    @include('branch-prices._form')

</div>

@endsection
