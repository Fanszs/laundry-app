<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\BranchServicePrice;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BranchPriceController extends Controller
{
    /**
     * Mengambil cabang yang boleh dikelola pengguna.
     */
    private function accessibleBranches()
    {
        $user = auth()->user();

        if ($user->isOwner()) {
            return Branch::orderBy('name')->get();
        }

        $branchIds = $user->branches()
            ->pluck('branches.id');

        return Branch::whereIn('id', $branchIds)
            ->orderBy('name')
            ->get();
    }

    /**
     * Memastikan pengguna memiliki akses ke cabang.
     */
    private function authorizeBranch(int $branchId): void
    {
        abort_unless(
            auth()->user()->hasBranchAccess($branchId),
            403,
            'Anda tidak memiliki akses ke cabang ini.'
        );
    }

    /**
     * Menampilkan daftar harga cabang.
     */
    public function index(Request $request)
    {
        $branches = $this->accessibleBranches();

        $branchId = (int) $request->input(
            'branch_id',
            session('active_branch_id')
        );

        if (!$branches->contains('id', $branchId)) {
            abort(403, 'Cabang tidak dapat diakses.');
        }

        $prices = BranchServicePrice::with([
                'branch',
                'service.category',
            ])
            ->where('branch_id', $branchId)
            ->orderByDesc('effective_from')
            ->paginate(20)
            ->withQueryString();

        return view('branch-prices.index', [
            'prices' => $prices,
            'branches' => $branches,
            'selectedBranchId' => $branchId,
        ]);
    }

    /**
     * Form tambah harga cabang.
     */
    public function create()
    {
        return view('branch-prices.create', [
            'branches' => $this->accessibleBranches()
                ->where('is_active', true),

            'services' => Service::where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Menyimpan harga cabang.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        $this->authorizeBranch((int) $data['branch_id']);

        BranchServicePrice::create($data);

        return redirect()
            ->route('branch-prices.index', [
                'branch_id' => $data['branch_id'],
            ])
            ->with('success', 'Harga cabang berhasil dibuat.');
    }

    /**
     * Form edit harga cabang.
     */
    public function edit(BranchServicePrice $branchPrice)
    {
        $this->authorizeBranch((int) $branchPrice->branch_id);

        return view('branch-prices.edit', [
            'price' => $branchPrice,
            'branches' => $this->accessibleBranches(),
            'services' => Service::orderBy('name')->get(),
        ]);
    }

    /**
     * Memperbarui harga cabang.
     */
    public function update(
        Request $request,
        BranchServicePrice $branchPrice
    ) {
        $this->authorizeBranch((int) $branchPrice->branch_id);

        $data = $this->validated($request, $branchPrice);

        $this->authorizeBranch((int) $data['branch_id']);

        $branchPrice->update($data);

        return redirect()
            ->route('branch-prices.index', [
                'branch_id' => $data['branch_id'],
            ])
            ->with('success', 'Harga cabang berhasil diperbarui.');
    }

    /**
     * Menghapus harga cabang.
     */
    public function destroy(BranchServicePrice $branchPrice)
    {
        $this->authorizeBranch((int) $branchPrice->branch_id);

        $branchId = $branchPrice->branch_id;

        $branchPrice->delete();

        return redirect()
            ->route('branch-prices.index', [
                'branch_id' => $branchId,
            ])
            ->with(
                'success',
                'Harga cabang dihapus. Harga dasar layanan akan digunakan.'
            );
    }

    /**
     * Validasi data harga cabang dan periode berlakunya.
     */
    private function validated(
        Request $request,
        ?BranchServicePrice $price = null
    ): array {
        $data = $request->validate([
            'branch_id' => [
                'required',
                'exists:branches,id',
            ],

            'service_id' => [
                'required',
                'exists:services,id',
            ],

            'price' => [
                'required',
                'integer',
                'min:0',
            ],

            'effective_from' => [
                'required',
                'date',
            ],

            'effective_until' => [
                'nullable',
                'date',
                'after_or_equal:effective_from',
            ],
        ]);

        // Periksa apakah periode harga bertabrakan.
        $overlap = BranchServicePrice::query()
            ->where('branch_id', $data['branch_id'])
            ->where('service_id', $data['service_id'])
            ->when($price, function ($query) use ($price) {
                $query->where('id', '<>', $price->id);
            })
            ->where(function ($query) use ($data) {
                if (!empty($data['effective_until'])) {
                    $query->where(
                        'effective_from',
                        '<=',
                        $data['effective_until']
                    );
                }
            })
            ->where(function ($query) use ($data) {
                $query->whereNull('effective_until')
                    ->orWhere(
                        'effective_until',
                        '>=',
                        $data['effective_from']
                    );
            })
            ->exists();

        if ($overlap) {
            throw ValidationException::withMessages([
                'effective_from' =>
                    'Periode harga bertabrakan dengan harga lain untuk cabang dan layanan yang sama.',
            ]);
        }

        return $data;
    }
}
