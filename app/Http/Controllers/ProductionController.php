<?php

namespace App\Http\Controllers;

use App\Models\ItemStatusHistory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\BranchContext;
use App\Services\ItemStatusService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductionController extends Controller
{
    public function __construct(
        private BranchContext $branchContext,
        private ItemStatusService $statusService,
    ) {}

    /**
     * Papan produksi (kanban per tahap) untuk cabang aktif.
     */
    public function index(Request $request)
    {
        $branchId = $this->branchContext->id();

        abort_unless($branchId, 400, 'Cabang aktif tidak ditemukan.');

        $activeBranch = $this->branchContext->branch();

        $orders = Order::with([
            'customer',
            'items.service.category',
        ])
            ->where('branch_id', $branchId)
            ->whereNotIn('status', [
                Order::STATUS_COMPLETED,
                Order::STATUS_CANCELLED,
            ])
            ->when($request->input('q'), function ($q, $term) {
                $q->where(function ($q2) use ($term) {
                    $q2->where('order_number', 'like', "%{$term}%")
                        ->orWhereHas('customer', function ($q3) use ($term) {
                            $q3->where('name', 'like', "%{$term}%")
                                ->orWhere('phone', 'like', "%{$term}%");
                        });
                });
            })
            ->orderBy('estimated_completion_at')
            ->orderBy('received_at')
            ->get();

        $board = [];

        foreach ($this->statusService->stageOrder() as $stage) {
            $board[$stage] = [];
        }

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $stage = $item->status;

                if (!isset($board[$stage])) {
                    $board[$stage] = [];
                }

                $board[$stage][] = [
                    'order' => $order,
                    'item' => $item,
                ];
            }
        }

        $stageLabels = $this->statusService->stageLabels(
            array_keys($board)
        );

        return view('production.index', compact(
            'board',
            'stageLabels',
            'activeBranch'
        ));
    }

    /**
     * Detail produksi satu order.
     */
    public function show(Order $order)
    {
        $this->guardOrderAccess($order);

        $order->load([
            'customer',
            'items.service.category',
        ]);

        $histories = ItemStatusHistory::with('changedBy')
            ->whereIn('order_item_id', $order->items->pluck('id'))
            ->orderBy('created_at')
            ->get()
            ->groupBy('order_item_id');

        $itemData = [];

        foreach ($order->items as $item) {
            $stages = $this->statusService->stagesFor($item);

            $itemData[$item->id] = [
                'stages' => $stages,
                'stage_labels' => $this->statusService->stageLabels($stages),
                'next' => $this->statusService->nextStage($item),
                'previous' => $this->statusService->previousStage($item),
            ];
        }

        return view('production.show', compact(
            'order',
            'histories',
            'itemData'
        ));
    }

    /**
     * Maju satu tahap produksi.
     */
    public function advance(Request $request, Order $order, OrderItem $item)
    {
        $this->guardOrderAccess($order);
        $this->authorizeProductionRole();

        abort_unless($item->order_id === $order->id, 404);

        $next = $this->statusService->nextStage($item);

        if (!$next) {
            throw ValidationException::withMessages([
                'status' => 'Item sudah berada pada tahap terakhir.',
            ]);
        }

        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->statusService->transition(
            $item,
            $next,
            $validated['note'] ?? null
        );

        return redirect()
            ->route('production.show', $order)
            ->with('success', 'Status item berhasil dimajukan.');
    }

    /**
     * Mundur satu tahap produksi.
     */
    public function regress(Request $request, Order $order, OrderItem $item)
    {
        $this->guardOrderAccess($order);
        $this->authorizeProductionRole();

        abort_unless($item->order_id === $order->id, 404);

        $validated = $request->validate([
            'note' => ['required', 'string', 'max:1000'],
        ]);

        $previous = $this->statusService->previousStage($item);

        if (!$previous) {
            throw ValidationException::withMessages([
                'status' => 'Item sudah berada pada tahap pertama.',
            ]);
        }

        $this->statusService->transition(
            $item,
            $previous,
            $validated['note']
        );

        return redirect()
            ->route('production.show', $order)
            ->with('success', 'Status item berhasil dikembalikan.');
    }

    /**
     * Serah terima order yang sudah siap diambil.
     */
    public function handover(Order $order)
    {
        $this->guardOrderAccess($order);
        $this->authorizeProductionRole();

        if ($order->status !== Order::STATUS_READY) {
            throw ValidationException::withMessages([
                'status' => 'Order belum siap untuk diserahkan.',
            ]);
        }

        $order->update([
            'status' => Order::STATUS_COMPLETED,
            'completed_at' => now(),
            'picked_up_at' => now(),
        ]);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Order berhasil diserahkan kepada pelanggan.');
    }

    /**
     * Pastikan order berasal dari cabang yang dapat diakses user.
     */
    private function guardOrderAccess(Order $order): void
    {
        abort_unless(
            $this->branchContext->userCanAccess($order->branch_id),
            403
        );
    }

    /**
     * Batasi aksi produksi berdasarkan role.
     */
    private function authorizeProductionRole(): void
    {
        abort_unless(
            in_array(
                auth()->user()->role?->name,
                ['owner', 'admin_cabang', 'kasir', 'operator'],
                true
            ),
            403
        );
    }
}