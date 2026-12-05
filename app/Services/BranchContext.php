<?php

namespace App\Services;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class BranchContext
{
    public function id(): ?int
    {
        return session('active_branch_id');
    }

    public function branch(): ?Branch
    {
        $id = $this->id();

        return $id ? Branch::find($id) : null;
    }

    public function userCanAccess(int $branchId): bool
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        return $user->hasBranchAccess($branchId);
    }

    /**
     * Terapkan branch scope ke query yang memiliki kolom branch_id.
     * Owner dapat melihat seluruh cabang.
     * User lain hanya dapat melihat cabang yang ditugaskan.
     */
    public function scope(Builder $query): Builder
    {
        $user = Auth::user();

        if (!$user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->isOwner()) {
            return $query;
        }

        $branchIds = $user->branches()
            ->pluck('branches.id')
            ->all();

        return $query->whereIn('branch_id', $branchIds);
    }
}
