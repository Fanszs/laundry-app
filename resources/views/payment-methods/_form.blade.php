
@if ($errors->any())
    <div class="mb-4 rounded-lg bg-red-100 p-4 text-sm text-red-700">
        <ul class="list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ isset($method)
        ? route('payment-methods.update', $method)
        : route('payment-methods.store') }}"
      method="POST">

    @csrf

    @if (isset($method))
        @method('PUT')
    @endif

    <div class="space-y-4">

        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Kode Metode
            </label>

            <input type="text"
                   name="code"
                   value="{{ old('code', $method->code ?? '') }}"
                   maxlength="30"
                   class="w-full rounded-lg border-gray-300"
                   placeholder="Contoh: CASH"
                   required>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Nama Metode
            </label>

            <input type="text"
                   name="name"
                   value="{{ old('name', $method->name ?? '') }}"
                   maxlength="80"
                   class="w-full rounded-lg border-gray-300"
                   placeholder="Contoh: Tunai"
                   required>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Tipe Pembayaran
            </label>

            <select name="type"
                    class="w-full rounded-lg border-gray-300"
                    required>

                <option value="">-- Pilih Tipe --</option>

                @foreach (\App\Models\PaymentMethod::TYPES as $type)
                    <option value="{{ $type }}"
                        @selected(old('type', $method->type ?? '') === $type)>
                        {{ ucfirst($type) }}
                    </option>
                @endforeach

            </select>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Urutan Tampilan
            </label>

            <input type="number"
                   name="sort_order"
                   min="0"
                   value="{{ old('sort_order', $method->sort_order ?? 0) }}"
                   class="w-full rounded-lg border-gray-300"
                   required>
        </div>

        <div>
            <label class="inline-flex items-center gap-2">
                <input type="checkbox"
                       name="is_active"
                       value="1"
                       @checked(old('is_active', $method->is_active ?? true))
                       class="rounded border-gray-300">

                <span class="text-sm text-gray-700">
                    Metode pembayaran aktif
                </span>
            </label>
        </div>

    </div>

    <div class="mt-6 flex gap-2">

        <button type="submit"
                class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">
            {{ isset($method) ? 'Perbarui Metode' : 'Simpan Metode' }}
        </button>

        <a href="{{ route('payment-methods.index') }}"
           class="rounded-lg bg-gray-200 px-4 py-2 text-sm text-gray-700 hover:bg-gray-300">
            Kembali
        </a>

    </div>

</form>