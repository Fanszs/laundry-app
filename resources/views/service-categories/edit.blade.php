@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Edit Kategori Layanan
    </h1>
    <p class="mt-1 text-sm text-gray-500">
        Perbarui informasi kategori layanan.
    </p>
</div>

<div class="max-w-3xl rounded-lg bg-white p-6 shadow">

    @if ($errors->any())
        <div class="mb-4 rounded bg-red-100 p-4 text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('service-categories.update', $serviceCategory) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="mb-2 block text-sm font-medium">
                Nama Kategori
            </label>

            <input type="text"
                   name="name"
                   value="{{ old('name', $serviceCategory->name) }}"
                   class="w-full rounded-lg border-gray-300"
                   required>
        </div>

        <div class="mb-4">
            <label class="mb-2 block text-sm font-medium">
                Deskripsi
            </label>

            <textarea name="description"
                      rows="3"
                      class="w-full rounded-lg border-gray-300">{{ old('description', $serviceCategory->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="mb-2 block text-sm font-medium">
                Urutan Tampilan
            </label>

            <input type="number"
                   name="sort_order"
                   value="{{ old('sort_order', $serviceCategory->sort_order) }}"
                   min="0"
                   class="w-full rounded-lg border-gray-300"
                   required>
        </div>

        <div class="mb-6">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox"
                       name="is_active"
                       value="1"
                       @checked(old('is_active', $serviceCategory->is_active))
                       class="rounded border-gray-300">

                <span class="text-sm">Kategori aktif</span>
            </label>
        </div>

        <div class="flex gap-2">
            <button type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                Perbarui
            </button>

            <a href="{{ route('service-categories.index') }}"
               class="rounded-lg bg-gray-200 px-4 py-2 text-gray-700 hover:bg-gray-300">
                Kembali
            </a>
        </div>

    </form>
</div>

@endsection
