<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\BranchServicePrice;
use App\Models\Service;
use App\Services\PricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_uses_branch_price_when_active(): void
    {
        $this->seed();

        $smd = Branch::where('code', 'SMD')->firstOrFail();
        $service = Service::where('code', 'KIL-CS')->firstOrFail();

        $price = app(PricingService::class)
            ->getPrice($service, $smd->id);

        $this->assertSame(8800, $price);
    }

    public function test_falls_back_to_base_price_when_no_branch_price(): void
    {
        $this->seed();

        $bjm = Branch::where('code', 'BJM')->firstOrFail();
        $service = Service::where('code', 'KIL-CS')->firstOrFail();

        $price = app(PricingService::class)
            ->getPrice($service, $bjm->id);

        $this->assertSame(8000, $price);
    }

    public function test_expired_branch_price_is_ignored(): void
    {
        $this->seed();

        $bjm = Branch::where('code', 'BJM')->firstOrFail();
        $service = Service::where('code', 'KIL-CS')->firstOrFail();

        BranchServicePrice::create([
            'branch_id' => $bjm->id,
            'service_id' => $service->id,
            'price' => 9900,
            'effective_from' => now()->subDays(30),
            'effective_until' => now()->subDays(10),
        ]);

        $price = app(PricingService::class)
            ->getPrice($service, $bjm->id);

        $this->assertSame(8000, $price);
    }

    public function test_future_branch_price_is_ignored(): void
    {
        $this->seed();

        $bjm = Branch::where('code', 'BJM')->firstOrFail();
        $service = Service::where('code', 'KIL-CS')->firstOrFail();

        BranchServicePrice::create([
            'branch_id' => $bjm->id,
            'service_id' => $service->id,
            'price' => 9900,
            'effective_from' => now()->addDays(10),
            'effective_until' => null,
        ]);

        $price = app(PricingService::class)
            ->getPrice($service, $bjm->id);

        $this->assertSame(8000, $price);
    }
}
