
@extends('layouts.app')

@section('title', 'Daftar Layanan')

@section('content')

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Daftar Layanan
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Kelola layanan dan harga dasar laundry.
        </p>
    </div>

    <a href="{{ route('services.create') }}"
       class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
        + Tambah Layanan
    </a>
</div>

<form method="GET"
      action="{{ route('services.index') }}"
      class="mb-4 flex flex-wrap items-end gap-3 rounded-lg bg-white p-4 shadow">

    <div class="w-full max-w-sm">
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Cari Layanan
        </label>

        <input type="text"
               name="q"
               value="{{ request('q') }}"
               placeholder="Kode atau nama layanan"
               class="w-full rounded-lg border-gray-300 text-sm">
    </div>

    <div class="w-full max-w-xs">
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Kategori
        </label>

        <select name="category_id"
                class="w-full rounded-lg border-gray-300 text-sm">

            <option value="">Semua Kategori</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(request('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach

        </select>
    </div>

    <button type="submit"
            class="rounded-lg bg-slate-700 px-4 py-2 text-sm text-white hover:bg-slate-800">
        Cari
    </button>

    <a href="{{ route('services.index') }}"
       class="rounded-lg bg-gray-200 px-4 py-2 text-sm text-gray-700 hover:bg-gray-300">
        Reset
    </a>

</form>

<div class="overflow-hidden rounded-lg bg-white shadow">
    <div class="overflow-x-auto">

        <table class="w-full text-left text-sm">

            <thead class="border-b bg-gray-50 text-gray-600">
                <tr>
                    <th class="p-4">No.</th>
                    <th class="p-4">Kode</th>
                    <th class="p-4">Nama Layanan</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4">Satuan</th>
                    <th class="p-4">Harga Dasar</th>
                    <th class="p-4">Estimasi</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y">

                @forelse ($services as $service)
                    <tr class="hover:bg-gray-50">

                        <td class="p-4">
                            {{ $services->firstItem() + $loop->index }}
                        </td>

                        <td class="p-4 font-medium">
                            {{ $service->code }}
                        </td>

                        <td class="p-4">
                            {{ $service->name }}
                        </td>

                        <td class="p-4">
                            {{ $service->category->name }}
                        </td>

                        <td class="p-4">
                            {{ $service->unit }}
                        </td>

                        <td class="p-4">
                            Rp {{ number_format($service->base_price, 0, ',', '.') }}
                        </td>

                        <td class="p-4">
                            {{ $service->estimated_hours }} jam
                        </td>

                        <td class="p-4">
                            @if ($service->is_active)
                                <span class="text-green-600">Aktif</span>
                            @else
                                <span class="text-red-600">Nonaktif</span>
                            @endif
                        </td>

                        <td class="p-4">
                            <div class="flex items-center gap-3">

                                <a href="{{ route('services.edit', $service) }}"
                                   class="font-medium text-blue-600 hover:underline">
                                    Edit
                                </a>

                                <form action="{{ route('services.destroy', $service) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus layanan ini? Harga khusus cabang terkait juga akan terhapus.')">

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
                        <td colspan="9" class="p-6 text-center text-gray-500">
                            Belum ada layanan.
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

    <div class="border-t p-4">
        {{ $services->links() }}
    </div>
</div>

@endsection