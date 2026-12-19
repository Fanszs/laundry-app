@if ($errors->any())
    <div class="mb-4 rounded-lg bg-red-100 p-4 text-sm text-red-700">
        <ul class="list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ isset($price)
        ? route('branch-prices.update', $price)
        : route('branch-prices.store') }}"
      method="POST">

    @csrf

    @if (isset($price))
        @method('PUT')
    @endif

    <div class="mb-4">
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Cabang
        </label>

        <select name="branch_id"
                class="w-full rounded-lg border-gray-300"
                required>

            <option value="">-- Pilih Cabang --</option>

            @foreach ($branches as $branch)
                <option value="{{ $branch->id }}"
                    @selected(old('branch_id', $price->branch_id ?? session('active_branch_id')) == $branch->id)>
                    {{ $branch->name }}
                </option>
            @endforeach

        </select>
    </div>

    <div class="mb-4">
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Layanan
        </label>

        <select name="service_id"
                class="w-full rounded-lg border-gray-300"
                required>

            <option value="">-- Pilih Layanan --</option>

            @foreach ($services as $service)
                <option value="{{ $service->id }}"
                    @selected(old('service_id', $price->service_id ?? '') == $service->id)>
                    {{ $service->code }} - {{ $service->name }}
                    (Rp {{ number_format($service->base_price, 0, ',', '.') }})
                </option>
            @endforeach

        </select>
    </div>

    <div class="mb-4">
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Harga Khusus Cabang (Rupiah)
        </label>

        <input type="number"
               name="price"
               min="0"
               value="{{ old('price', $price->price ?? '') }}"
               class="w-full rounded-lg border-gray-300"
               placeholder="Contoh: 8500"
               required>
    </div>

    <div class="mb-4">
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Mulai Berlaku
        </label>

        <input type="datetime-local"
               name="effective_from"
               value="{{ old('effective_from',
                    isset($price) ? $price->effective_from->format('Y-m-d\TH:i') : '') }}"
               class="w-full rounded-lg border-gray-300"
               required>
    </div>

    <div class="mb-6">
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Akhir Berlaku
        </label>

        <input type="datetime-local"
               name="effective_until"
               value="{{ old('effective_until',
                    isset($price) && $price->effective_until
                        ? $price->effective_until->format('Y-m-d\TH:i')
                        : '') }}"
               class="w-full rounded-lg border-gray-300">

        <p class="mt-1 text-xs text-gray-500">
            Kosongkan jika harga berlaku tanpa batas waktu.
        </p>
    </div>

    <div class="flex gap-2">
        <button type="submit"
                class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
            {{ isset($price) ? 'Perbarui Harga' : 'Simpan Harga' }}
        </button>

        <a href="{{ route('branch-prices.index') }}"
           class="rounded-lg bg-gray-200 px-4 py-2 text-sm text-gray-700 hover:bg-gray-300">
            Kembali
        </a>
    </div>

</form>
