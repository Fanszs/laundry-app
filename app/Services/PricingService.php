<?php

namespace App\Services;

use App\Models\Service;
use Carbon\CarbonInterface;

class PricingService
{
    /**
     * Mengambil harga layanan berdasarkan cabang dan tanggal.
     *
     * Harga khusus cabang akan diprioritaskan.
     * Jika tidak ditemukan, gunakan harga dasar layanan.
     */
    public function getPrice(
        Service $service,
        int $branchId,
        ?CarbonInterface $date = null
    ): int {
        $date = $date ?? now();

        $branchPrice = $service->branchPrices()
            ->where('branch_id', $branchId)
            ->where('effective_from', '<=', $date)
            ->where(function ($query) use ($date) {
                $query->whereNull('effective_until')
                    ->orWhere('effective_until', '>=', $date);
            })
            ->orderByDesc('effective_from')
            ->first();

        return $branchPrice
            ? (int) $branchPrice->price
            : (int) $service->base_price;
    }
}
