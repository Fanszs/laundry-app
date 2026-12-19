<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\BranchServicePrice;
use App\Models\Service;
use Illuminate\Database\Seeder;

class BranchServicePriceSeeder extends Seeder
{
    public function run(): void
    {
        $smd = Branch::where('code', 'SMD')->first();

        if (!$smd) {
            return;
        }

        // Dibuat berlaku sejak awal tahun
        $effectiveFrom = now()->startOfYear();

        // Harga khusus SMD untuk Cuci Setrika Kiloan
        $cs = Service::where('code', 'KIL-CS')->first();

        if ($cs) {
            BranchServicePrice::updateOrCreate(
                [
                    'branch_id' => $smd->id,
                    'service_id' => $cs->id,
                    'effective_from' => $effectiveFrom,
                ],
                [
                    'price' => 8800,
                    'effective_until' => null,
                ]
            );
        }

        // Harga khusus SMD untuk Deep Clean Sepatu
        $dc = Service::where('code', 'SPT-DC')->first();

        if ($dc) {
            BranchServicePrice::updateOrCreate(
                [
                    'branch_id' => $smd->id,
                    'service_id' => $dc->id,
                    'effective_from' => $effectiveFrom,
                ],
                [
                    'price' => 40000,
                    'effective_until' => null,
                ]
            );
        }
    }
}