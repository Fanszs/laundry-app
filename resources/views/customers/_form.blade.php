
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
            Nama Pelanggan
        </label>

        <input type="text"
               name="name"
               maxlength="150"
               value="{{ old('name', $customer->name ?? '') }}"
               class="w-full rounded-lg border-gray-300"
               required>
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Nomor Telepon
        </label>

        <input type="text"
               name="phone"
               maxlength="30"
               value="{{ old('phone', $customer->phone ?? '') }}"
               class="w-full rounded-lg border-gray-300"
               required>

        @error('phone')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Email (Opsional)
        </label>

        <input type="email"
               name="email"
               maxlength="150"
               value="{{ old('email', $customer->email ?? '') }}"
               class="w-full rounded-lg border-gray-300">
    </div>

    <div>
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Tipe Pelanggan
        </label>

        <select name="type"
                class="w-full rounded-lg border-gray-300"
                required>

            @foreach (\App\Models\Customer::TYPES as $type)
                <option value="{{ $type }}"
                    @selected(old('type', $customer->type ?? 'umum') === $type)>
                    {{ ucfirst($type) }}
                </option>
            @endforeach

        </select>
    </div>

    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Alamat
        </label>

        <textarea name="address"
                  rows="3"
                  class="w-full rounded-lg border-gray-300">{{ old('address', $customer->address ?? '') }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-medium text-gray-700">
            Catatan
        </label>

        <textarea name="notes"
                  rows="3"
                  class="w-full rounded-lg border-gray-300">{{ old('notes', $customer->notes ?? '') }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2">

            <input type="checkbox"
                   name="is_active"
                   value="1"
                   @checked(old('is_active', $customer->is_active ?? true))
                   class="rounded border-gray-300">

            <span class="text-sm text-gray-700">
                Pelanggan aktif
            </span>

        </label>
    </div>

</div>

<div class="mt-6 flex gap-2">

    <button type="submit"
            class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
        {{ isset($customer) ? 'Perbarui Pelanggan' : 'Simpan Pelanggan' }}
    </button>

    <a href="{{ route('customers.index') }}"
       class="rounded-lg bg-gray-200 px-4 py-2 text-sm text-gray-700 hover:bg-gray-300">
        Kembali
    </a>

</div>