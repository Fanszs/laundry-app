<?php

namespace App\Services;

use App\Models\ItemStatusHistory;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ItemStatusService
{
    /**
     * Label tampilan semua tahap.
     */
    public const LABELS = [
        'received' => 'Diterima',
        'item_check' => 'Cek Item',
        'washing' => 'Dicuci',
        'drying' => 'Dikeringkan',
        'ironing' => 'Disetrika',
        'finishing' => 'Finishing',
        'packing' => 'Packing',
        'quality_check' => 'QC',
        'ready' => 'Siap Diambil',
    ];

    /**
     * Daftar tahap untuk sebuah item sesuai kategori layanannya.
     */
    public function stagesFor(OrderItem $item): array
    {
        $item->loadMissing('service.category');

        $stages = $item->service?->category?->production_stages;

        if (is_array($stages) && count($stages) > 0) {
            return $stages;
        }

        return ['received', 'quality_check', 'ready'];
    }

    public function stageLabel(string $code): string
    {
        return self::LABELS[$code] ?? $code;
    }

    public function stageLabels(array $codes): array
    {
        return array_map(
            fn ($code) => $this->stageLabel($code),
            $codes
        );
    }

    public function nextStage(OrderItem $item): ?string
    {
        $stages = $this->stagesFor($item);
        $idx = array_search($item->status, $stages, true);

        return $idx !== false && isset($stages[$idx + 1])
            ? $stages[$idx + 1]
            : null;
    }

    public function previousStage(OrderItem $item): ?string
    {
        $stages = $this->stagesFor($item);
        $idx = array_search($item->status, $stages, true);

        return $idx !== false && $idx > 0
            ? $stages[$idx - 1]
            : null;
    }

    public function canTransition(OrderItem $item, string $to): bool
    {
        $stages = $this->stagesFor($item);

        $fromIdx = array_search($item->status, $stages, true);
        $toIdx = array_search($to, $stages, true);

        if ($toIdx === false) {
            return false;
        }

        // Item belum pernah disentuh: hanya boleh ke tahap pertama.
        if ($fromIdx === false) {
            return $toIdx === 0;
        }

        // Hanya boleh maju atau mundur satu tahap.
        return abs($toIdx - $fromIdx) === 1;
    }

    /**
     * Ubah status item dan simpan histori perubahan.
     */
    public function transition(
        OrderItem $item,
        string $to,
        ?string $note = null,
        ?int $userId = null
    ): void {
        if (!$this->canTransition($item, $to)) {
            throw ValidationException::withMessages([
                'status' => 'Transisi status tidak valid: '
                    . $this->stageLabel($item->status)
                    . ' → ' . $this->stageLabel($to),
            ]);
        }

        DB::transaction(function () use ($item, $to, $note, $userId) {
            $from = $item->status;

            $item->update([
                'status' => $to,
            ]);

            ItemStatusHistory::create([
                'order_item_id' => $item->id,
                'from_status' => $from,
                'to_status' => $to,
                'note' => $note,
                'changed_by' => $userId ?? auth()->id(),
            ]);

            $order = $item->order()->first();

            if ($order) {
                $this->refreshOrderStatus($order);
            }
        });
    }

    /**
     * Rekonsiliasi status order berdasarkan status seluruh item.
     */
    public function refreshOrderStatus(Order $order): void
    {
        if (in_array(
            $order->status,
            [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED],
            true
        )) {
            return;
        }

        $statuses = $order->items()->pluck('status')->all();

        if (count($statuses) === 0) {
            return;
        }

        $allReady = count(array_filter(
            $statuses,
            fn ($status) => $status === OrderItem::STATUS_READY
        )) === count($statuses);

        $order->update([
            'status' => $allReady
                ? Order::STATUS_READY
                : Order::STATUS_IN_PROCESS,
        ]);
    }

    /**
     * Urutan tahap untuk papan produksi.
     */
    public function stageOrder(): array
    {
        return array_keys(self::LABELS);
    }
}