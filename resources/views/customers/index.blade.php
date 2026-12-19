
@extends('layouts.app')

@section('title', 'Pelanggan')

@section('content')

<div class="max-w-6xl mx-auto">

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Pelanggan
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Kelola data pelanggan laundry.
            </p>
        </div>

        <a href="{{ route('customers.create') }}"
           class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
            + Pelanggan Baru
        </a>
    </div>

    <form method="GET"
          action="{{ route('customers.index') }}"
          class="mb-4 flex flex-wrap items-end gap-3 rounded-lg bg-white p-4 shadow">

        <div class="w-full max-w-sm">
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Pencarian
            </label>

            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Nama, telepon, atau email"
                   class="w-full rounded-lg border-gray-300 text-sm">
        </div>

        <div class="w-full max-w-xs">
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Tipe Pelanggan
            </label>

            <select name="type"
                    class="w-full rounded-lg border-gray-300 text-sm">

                <option value="">Semua Tipe</option>

                @foreach (\App\Models\Customer::TYPES as $type)
                    <option value="{{ $type }}"
                        @selected(request('type') === $type)>
                        {{ ucfirst($type) }}
                    </option>
                @endforeach

            </select>
        </div>

        <button type="submit"
                class="rounded-lg bg-slate-700 px-4 py-2 text-sm text-white hover:bg-slate-800">
            Cari
        </button>

        <a href="{{ route('customers.index') }}"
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
                        <th class="p-4">Nama Pelanggan</th>
                        <th class="p-4">Telepon</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Tipe</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse ($customers as $customer)
                        <tr class="hover:bg-gray-50">

                            <td class="p-4">
                                {{ $customers->firstItem() + $loop->index }}
                            </td>

                            <td class="p-4">
                                <div class="font-medium text-gray-800">
                                    {{ $customer->name }}
                                </div>

                                <div class="mt-1 text-xs text-gray-500">
                                    {{ $customer->address ?: '-' }}
                                </div>
                            </td>

                            <td class="p-4">
                                {{ $customer->phone }}
                            </td>

                            <td class="p-4">
                                {{ $customer->email ?: '-' }}
                            </td>

                            <td class="p-4">
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs">
                                    {{ ucfirst($customer->type) }}
                                </span>
                            </td>

                            <td class="p-4">
                                @if ($customer->is_active)
                                    <span class="text-green-600">Aktif</span>
                                @else
                                    <span class="text-red-600">Nonaktif</span>
                                @endif
                            </td>

                            <td class="p-4">
                                <div class="flex items-center gap-3">

                                    <a href="{{ route('customers.edit', $customer) }}"
                                       class="font-medium text-blue-600 hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('customers.destroy', $customer) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">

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
                            <td colspan="7"
                                class="p-6 text-center text-gray-500">
                                Belum ada data pelanggan.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="border-t p-4">
            {{ $customers->links() }}
        </div>
    </div>

</div>

@endsection