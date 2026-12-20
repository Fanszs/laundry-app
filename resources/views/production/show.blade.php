@extends('layouts.app')

@section('title', 'Produksi Order ' . $order->order_number)

@section('content')
<div class="max-w-5xl mx-auto">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-4">
        <div>
            <a href="{{ route('production.index') }}"
               class="text-sm text-blue-600 hover:underline">
                ← Papan Produksi
            </a>

            <h1 class="text-xl font-bold font-mono mt-1">
                {{ $order->order_number }}
            </h1>

            <p class="text-xs text-gray-600">
                {{ $order->customer->name ?? '-' }} · Estimasi
                {{ $order->estimated_completion_at?->format('d-m-Y H:i') ?? '-' }}
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('orders.show', $order) }}"
               class="px-3 py-2 border rounded text-sm">
                Lihat Order
            </a>

            @if($order->status === \App\Models\Order::STATUS_READY)
                <form method="POST"
                      action="{{ route('production.handover', $order) }}"
                      onsubmit="return confirm('Serahkan order ini kepada pelanggan?')">
                    @csrf

                    <button type="submit"
                            class="bg-green-600 text-white px-3 py-2 rounded text-sm hover:bg-green-700">
                        Serahkan ke Pelanggan
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 p-2 rounded mb-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-300 text-red-800 p-2 rounded mb-3 text-sm">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-800 p-2 rounded mb-3 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Daftar Item --}}
    <div class="space-y-4">

        @forelse($order->items as $item)

            @php
                $data = $itemData[$item->id] ?? [];

                $stages = $data['stages'] ?? [];
                $next = $data['next'] ?? null;
                $previous = $data['previous'] ?? null;

                $currentIdx = array_search($item->status, $stages, true);

                if ($currentIdx === false) {
                    $currentIdx = -1;
                }

                $stageLabels = \App\Services\ItemStatusService::LABELS;
            @endphp

            <div class="bg-white rounded-lg shadow-sm border p-4">

                {{-- Informasi Item --}}
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-3 mb-4">

                    <div>
                        <div class="font-semibold text-gray-800">
                            {{ $item->service_name_snapshot }}
                        </div>

                        <div class="text-xs text-gray-500 mt-1">
                            {{ rtrim(rtrim(number_format($item->quantity, 3, '.', ','), '0'), '.') }}
                            {{ $item->unit_snapshot }}
                            · {{ $item->service?->category?->name ?? '-' }}
                        </div>

                        <div class="text-xs text-gray-600 mt-2">
                            Status saat ini:
                            <span class="font-semibold text-blue-700">
                                {{ $stageLabels[$item->status] ?? $item->status }}
                            </span>
                        </div>

                        @if($item->item_notes)
                            <div class="mt-2 text-xs bg-yellow-50 text-gray-700 p-2 rounded">
                                Catatan: {{ $item->item_notes }}
                            </div>
                        @endif
                    </div>

                    {{-- Aksi Status --}}
                    <div class="flex flex-wrap gap-2">

                        @if($previous)
                            <form method="POST"
                                  action="{{ route('production.regress', [$order, $item]) }}"
                                  onsubmit="
                                    const note = prompt('Masukkan catatan alasan mengembalikan status:');
                                    if (note === null || note.trim() === '') {
                                        return false;
                                    }
                                    this.querySelector('[name=note]').value = note.trim();
                                    return true;
                                  ">
                                @csrf

                                <input type="hidden" name="note" value="">

                                <button type="submit"
                                        class="text-xs px-3 py-2 border border-gray-300 rounded hover:bg-gray-50">
                                    ← {{ $stageLabels[$previous] ?? $previous }}
                                </button>
                            </form>
                        @endif

                        @if($next)
                            <form method="POST"
                                  action="{{ route('production.advance', [$order, $item]) }}">
                                @csrf

                                <input type="hidden" name="note" value="">

                                <button type="submit"
                                        class="text-xs px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                    {{ $stageLabels[$next] ?? $next }} →
                                </button>
                            </form>
                        @endif

                    </div>
                </div>

                {{-- Progress Tahapan --}}
                <div class="border-t pt-3">

                    <div class="text-xs font-semibold text-gray-700 mb-2">
                        Progres Produksi
                    </div>

                    <div class="flex items-center gap-1 overflow-x-auto pb-2">

                        @foreach($stages as $i => $stage)

                            @php
                                $done = $i < $currentIdx;
                                $active = $i === $currentIdx;
                            @endphp

                            <div class="flex items-center shrink-0">

                                <div class="text-[10px] px-2 py-1 rounded whitespace-nowrap
                                    {{ $active
                                        ? 'bg-blue-600 text-white font-semibold'
                                        : ($done
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-gray-100 text-gray-500') }}">

                                    {{ $stageLabels[$stage] ?? $stage }}

                                </div>

                                @if(!$loop->last)
                                    <div class="w-4 border-t-2
                                        {{ $done ? 'border-green-400' : 'border-gray-200' }}">
                                    </div>
                                @endif

                            </div>

                        @endforeach

                    </div>
                </div>

                {{-- Riwayat Status --}}
                @php
                    $hist = $histories[$item->id] ?? collect();
                @endphp

                <div class="border-t mt-2 pt-3">

                    <div class="text-xs font-semibold text-gray-700 mb-2">
                        Riwayat Perubahan Status
                    </div>

                    @if($hist->count() > 0)

                        <ul class="space-y-2">

                            @foreach($hist as $history)

                                <li class="text-xs text-gray-600 border-l-2 border-blue-300 pl-3">

                                    <div>
                                        <span class="font-medium">
                                            {{ $stageLabels[$history->from_status] ?? 'Awal' }}
                                            →
                                            {{ $stageLabels[$history->to_status] ?? $history->to_status }}
                                        </span>
                                    </div>

                                    <div class="text-gray-500 mt-1">
                                        {{ $history->created_at?->format('d-m-Y H:i') ?? '-' }}
                                        · Oleh:
                                        {{ $history->changedBy?->name ?? '-' }}
                                    </div>

                                    @if($history->note)
                                        <div class="mt-1 text-gray-600">
                                            Catatan: {{ $history->note }}
                                        </div>
                                    @endif

                                </li>

                            @endforeach

                        </ul>

                    @else

                        <p class="text-xs text-gray-400">
                            Belum ada riwayat perubahan status.
                        </p>

                    @endif

                </div>

            </div>

        @empty

            <div class="bg-white rounded-lg border p-6 text-center text-sm text-gray-500">
                Order ini belum memiliki item.
            </div>

        @endforelse

    </div>

</div>
@endsection
