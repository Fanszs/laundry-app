
@extends('layouts.app')

@section('title', 'Edit Layanan')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Edit Layanan
    </h1>

    <p class="mt-1 text-sm text-gray-500">
        Perbarui informasi layanan laundry.
    </p>
</div>

<div class="max-w-4xl rounded-lg bg-white p-6 shadow">
    <form action="{{ route('services.update', $service) }}" method="POST">
        @csrf
        @method('PUT')

        @include('services._form')
    </form>
</div>

@endsection
