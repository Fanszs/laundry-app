@extends('layouts.app')

@section('title', 'Harga Cabang')

@section('content')

<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Harga Cabang
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Kelola harga khusus layanan untuk setiap cabang.
        </p>
    </div>

    <a href="{{ route('branch-prices.create') }}"
       class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
        + Tambah Harga
    </a>
</div>

<div class="mb-4 rounded-lg bg-white p-4 shadow">
    <form method="GET" action="{{ route('branch-prices.index') }}"
          class="flex flex-wrap items-end gap-3">

        <div class="w-full max-w-sm">
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Pilih Cabang
            </label>

            <select name="branch_id"
                    class="w-full rounded-lg border-gray-300">
                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}"
                        @selected($selectedBranchId == $branch->id)>
                        {{ $branch->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit"
                class="rounded-lg bg-slate-700 px-4 py-2 text-sm text-white hover:bg-slate-800">
            Tampilkan
        </button>
    </form>
</div>

<div class="overflow-hidden rounded-lg bg-white shadow">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">

            <thead class="border-b bg-gray-50 text-gray-600">
                <tr>
                    <th class="p-4">No.</th>
                    <th class="p-4">Cabang</th>
                    <th class="p-4">Kode Layanan</th>
                    <th class="p-4">Nama Layanan</th>
                    <th class="p-4">Harga</th>
                    <th class="p-4">Mulai Berlaku</th>
                    <th class="p-4">Akhir Berlaku</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y">

                @forelse ($prices as $price)
                    <tr class="hover:bg-gray-50">

                        <td class="p-4">
                            {{ $prices->firstItem() + $loop->index }}
                        </td>

                        <td class="p-4">
                            {{ $price->branch->name }}
                        </td>

                        <td class="p-4 font-medium">
                            {{ $price->service->code }}
                        </td>

                        <td class="p-4">
                            {{ $price->service->name }}
                        </td>

                        <td class="p-4 font-medium text-gray-800">
                            Rp {{ number_format($price->price, 0, ',', '.') }}
                        </td>

                        <td class="p-4">
                            {{ $price->effective_from->format('d-m-Y H:i') }}
                        </td>

                        <td class="p-4">
                            {{ $price->effective_until
                                ? $price->effective_until->format('d-m-Y H:i')
                                : 'Tidak dibatasi' }}
                        </td>

                        <td class="p-4">
                            <div class="flex items-center gap-3">

                                <a href="{{ route('branch-prices.edit', $price) }}"
                                   class="font-medium text-blue-600 hover:underline">
                                    Edit
                                </a>

                                <form action="{{ route('branch-prices.destroy', $price) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus harga ini?')">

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
                        <td colspan="8" class="p-6 text-center text-gray-500">
                            Belum ada harga khusus untuk cabang ini.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    <div class="border-t p-4">
        {{ $prices->links() }}
    </div>
</div>

@endsection
