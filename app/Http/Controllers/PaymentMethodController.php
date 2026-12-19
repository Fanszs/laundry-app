<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $methods = PaymentMethod::orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20);

        return view('payment-methods.index', compact('methods'));
    }

    public function create()
    {
        return view('payment-methods.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        PaymentMethod::create($data);

        return redirect()
            ->route('payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil dibuat.');
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        return view('payment-methods.edit', [
            'method' => $paymentMethod,
        ]);
    }

    public function update(
        Request $request,
        PaymentMethod $paymentMethod
    ) {
        $data = $this->validated($request, $paymentMethod);

        $paymentMethod->update($data);

        return redirect()
            ->route('payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        $paymentMethod->delete();

        return redirect()
            ->route('payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil dihapus.');
    }

    private function validated(
        Request $request,
        ?PaymentMethod $method = null
    ): array {
        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('payment_methods', 'code')
                    ->ignore($method?->id),
            ],

            'name' => [
                'required',
                'string',
                'max:80',
            ],

            'type' => [
                'required',
                Rule::in(PaymentMethod::TYPES),
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}