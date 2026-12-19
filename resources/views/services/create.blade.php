
@extends('layouts.app')

@section('title', 'Tambah Layanan')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Tambah Layanan
    </h1>

    <p class="mt-1 text-sm text-gray-500">
        Masukkan informasi layanan laundry.
    </p>
</div>

<div class="max-w-4xl rounded-lg bg-white p-6 shadow">
    <form action="{{ route('services.store') }}" method="POST">
        @csrf

        @include('services._form')
    </form>
</div>

@endsection
