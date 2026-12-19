@extends('layouts.app')

@section('title', 'Kategori Layanan')

@section('content')

<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Kategori Layanan
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Kelola kategori layanan laundry.
        </p>
    </div>

    <a href="{{ route('service-categories.create') }}"
       class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
        + Tambah Kategori
    </a>
</div>

<div class="overflow-hidden rounded-lg bg-white shadow">

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">

            <thead class="border-b bg-gray-50 text-gray-600">
                <tr>
                    <th class="p-4">No.</th>
                    <th class="p-4">Nama Kategori</th>
                    <th class="p-4">Deskripsi</th>
                    <th class="p-4">Urutan</th>
                    <th class="p-4">Jumlah Layanan</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y">

                @forelse ($categories as $category)

                    <tr class="hover:bg-gray-50">

                        <td class="p-4">
                            {{ $categories->firstItem() + $loop->index }}
                        </td>

                        <td class="p-4 font-medium text-gray-800">
                            {{ $category->name }}
                        </td>

                        <td class="p-4 text-gray-600">
                            {{ $category->description ?: '-' }}
                        </td>

                        <td class="p-4">
                            {{ $category->sort_order }}
                        </td>

                        <td class="p-4">
                            {{ $category->services_count }}
                        </td>

                        <td class="p-4">
                            @if ($category->is_active)
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs text-green-700">
                                    Aktif
                                </span>
                            @else
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs text-red-700">
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        <td class="p-4">
                            <div class="flex items-center gap-3">

                                <a href="{{ route('service-categories.edit', $category) }}"
                                   class="font-medium text-blue-600 hover:underline">
                                    Edit
                                </a>

                                <form action="{{ route('service-categories.destroy', $category) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="font-medium text-red-600 hover:underline">
                                        Hapus
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="p-6 text-center text-gray-500">
                            Belum ada kategori layanan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div class="border-t p-4">
        {{ $categories->links() }}
    </div>

</div>

@endsection
