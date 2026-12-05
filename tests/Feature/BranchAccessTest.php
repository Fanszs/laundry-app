<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Branch;
use Tests\TestCase;

class BranchAccessTest extends TestCase
{
    public function test_kasir_banjarmasin_tidak_bisa_pindah_ke_samarinda(): void
    {
        $user = User::where('email', 'kasir.bjm@laundry.test')->firstOrFail();
        $samarinda = Branch::where('code', 'SMD')->firstOrFail();

        $this->actingAs($user)
            ->post(route('branch.switch'), [
                'branch_id' => $samarinda->id,
            ])
            ->assertForbidden();
    }

    public function test_kasir_samarinda_tidak_bisa_pindah_ke_banjarmasin(): void
    {
        $user = User::where('email', 'kasir.smd@laundry.test')->firstOrFail();
        $banjarmasin = Branch::where('code', 'BJM')->firstOrFail();

        $this->actingAs($user)
            ->post(route('branch.switch'), [
                'branch_id' => $banjarmasin->id,
            ])
            ->assertForbidden();
    }

    public function test_owner_bisa_pindah_cabang(): void
    {
        $user = User::where('email', 'owner@laundry.test')->firstOrFail();
        $samarinda = Branch::where('code', 'SMD')->firstOrFail();

        $this->actingAs($user)
            ->post(route('branch.switch'), [
                'branch_id' => $samarinda->id,
            ])
            ->assertSessionHas('active_branch_id', $samarinda->id);
    }
}
