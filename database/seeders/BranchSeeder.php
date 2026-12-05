<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            [
                'code' => 'BJM',
                'name' => 'Cabang Banjarmasin',
                'phone' => null,
                'address' => 'Jl. Contoh No. 1, Banjarmasin',
                'timezone' => 'Asia/Makassar',
            ],
            [
                'code' => 'SMD',
                'name' => 'Cabang Samarinda',
                'phone' => null,
                'address' => 'Jl. Contoh No. 2, Samarinda',
                'timezone' => 'Asia/Makassar',
            ],
        ];

        foreach ($branches as $branch) {
            Branch::updateOrCreate(
                ['code' => $branch['code']],
                $branch
            );
        }
    }
}