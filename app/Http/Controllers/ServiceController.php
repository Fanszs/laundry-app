<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::with('category')
            ->when($request->input('q'), function ($query, $term) {
                $query->where(function ($q) use ($term) {
                    $q->where('name', 'like', "%{$term}%")
                        ->orWhere('code', 'like', "%{$term}%");
                });
            })
            ->when($request->input('category_id'), function ($query, $id) {
                $query->where('category_id', $id);
            })
            ->orderBy('category_id')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $categories = ServiceCategory::orderBy('sort_order')->get();

        return view('services.index', compact('services', 'categories'));
    }

    public function create()
    {
        $categories = ServiceCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('services.create', compact('categories'));
    }

    public function store(Request $request)
    {
        Service::create($this->validated($request));

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        $categories = ServiceCategory::orderBy('sort_order')->get();

        return view('services.edit', compact('service', 'categories'));
    }

    public function update(Request $request, Service $service)
    {
        $service->update($this->validated($request, $service));

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        // Harga cabang terkait akan ikut terhapus sesuai relasi cascade
        // pada migration branch_service_prices.
        $service->delete();

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    private function validated(
        Request $request,
        ?Service $service = null
    ): array {
        $data = $request->validate([
            'category_id' => [
                'required',
                'exists:service_categories,id',
            ],
            'code' => [
                'required',
                'string',
                'max:40',
                Rule::unique('services', 'code')->ignore($service?->id),
            ],
            'name' => [
                'required',
                'string',
                'max:150',
            ],
            'unit' => [
                'required',
                Rule::in(Service::UNITS),
            ],
            'base_price' => [
                'required',
                'integer',
                'min:0',
            ],
            'minimum_quantity' => [
                'required',
                'numeric',
                'min:0',
            ],
            'quantity_step' => [
                'required',
                'numeric',
                'min:0.001',
            ],
            'estimated_hours' => [
                'required',
                'integer',
                'min:1',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}