
@extends('layouts.app')

@section('title', 'Edit Pelanggan')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Edit Pelanggan
    </h1>

    <p class="mt-1 text-sm text-gray-500">
        Perbarui informasi pelanggan.
    </p>
</div>

<div class="max-w-4xl rounded-lg bg-white p-6 shadow">

    <form action="{{ route('customers.update', $customer) }}" method="POST">
        @csrf
        @method('PUT')

        @include('customers._form')
    </form>

</div>

@endsection