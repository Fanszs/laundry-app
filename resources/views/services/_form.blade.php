
@if ($errors->any())
    <div class="mb-4 rounded-lg bg-red-100 p-4 text-sm text-red-700">
        <ul class="list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 gap-4 md:grid-cols-2">

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Kategori
        </label>

        <select name="category_id"
                class="w-full rounded-lg border-gray-300"
                required>

            <option value="">-- Pilih Kategori --</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $service->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach

        </select>

        @error('category_id')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Kode Layanan
        </label>

        <input type="text"
               name="code"
               maxlength="40"
               value="{{ old('code', $service->code ?? '') }}"
               class="w-full rounded-lg border-gray-300"
               placeholder="Contoh: KIL-CS"
               required>

        @error('code')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Nama Layanan
        </label>

        <input type="text"
               name="name"
               maxlength="150"
               value="{{ old('name', $service->name ?? '') }}"
               class="w-full rounded-lg border-gray-300"
               required>
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Satuan
        </label>

        <select name="unit"
                class="w-full rounded-lg border-gray-300"
                required>

            @foreach (\App\Models\Service::UNITS as $unit)
                <option value="{{ $unit }}"
                    @selected(old('unit', $service->unit ?? 'kg') === $unit)>
                    {{ $unit }}
                </option>
            @endforeach

        </select>
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Harga Dasar (Rp)
        </label>

        <input type="number"
               name="base_price"
               min="0"
               value="{{ old('base_price', $service->base_price ?? 0) }}"
               class="w-full rounded-lg border-gray-300"
               required>
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Minimum Kuantitas
        </label>

        <input type="number"
               name="minimum_quantity"
               min="0"
               step="0.001"
               value="{{ old('minimum_quantity', $service->minimum_quantity ?? 0) }}"
               class="w-full rounded-lg border-gray-300"
               required>
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Kelipatan Kuantitas
        </label>

        <input type="number"
               name="quantity_step"
               min="0.001"
               step="0.001"
               value="{{ old('quantity_step', $service->quantity_step ?? 1) }}"
               class="w-full rounded-lg border-gray-300"
               required>
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Estimasi Pengerjaan (Jam)
        </label>

        <input type="number"
               name="estimated_hours"
               min="1"
               value="{{ old('estimated_hours', $service->estimated_hours ?? 48) }}"
               class="w-full rounded-lg border-gray-300"
               required>
    </div>

    <div class="flex items-end">
        <label class="inline-flex items-center gap-2">
            <input type="checkbox"
                   name="is_active"
                   value="1"
                   @checked(old('is_active', $service->is_active ?? true))
                   class="rounded border-gray-300">

            <span class="text-sm text-gray-700">
                Layanan aktif
            </span>
        </label>
    </div>

</div>

<div class="mt-6 flex gap-2">

    <button type="submit"
            class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
        {{ isset($service) ? 'Perbarui Layanan' : 'Simpan Layanan' }}
    </button>

    <a href="{{ route('services.index') }}"
       class="rounded-lg bg-gray-200 px-4 py-2 text-sm text-gray-700 hover:bg-gray-300">
        Kembali
    </a>

</div>