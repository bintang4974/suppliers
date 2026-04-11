<?php

namespace App\Http\Controllers;

use App\Contracts\Services\SupplierServiceInterface;
use App\Http\Requests\Supplier\StoreSupplierRequest;
use App\Http\Requests\Supplier\UpdateSupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function __construct(
        private readonly SupplierServiceInterface $supplierService,
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Supplier::class);

        $filters = $request->only(['search', 'status', 'sort', 'direction']);
        $suppliers = $this->supplierService->list($filters, 10);

        return view('suppliers.index', compact('suppliers', 'filters'));
    }

    public function show(Supplier $supplier)
    {
        $this->authorize('view', $supplier);

        $supplier->load(['layups' => fn($q) => $q->withCount('layers')->orderBy('created_at', 'desc')]);

        return view('suppliers.show', compact('supplier'));
    }

    public function store(StoreSupplierRequest $request)
    {
        $supplier = $this->supplierService->create($request->validated());

        return redirect()->route('suppliers.show', $supplier)
            ->with('success', "Supplier \"{$supplier->name}\" created successfully.");
    }

    public function update(UpdateSupplierRequest $request, Supplier $supplier)
    {
        $this->supplierService->update($supplier, $request->validated());

        return redirect()->route('suppliers.show', $supplier)
            ->with('success', "Supplier \"{$supplier->name}\" updated successfully.");
    }

    public function destroy(Supplier $supplier)
    {
        $this->authorize('delete', $supplier);
        $name = $supplier->name;
        $this->supplierService->delete($supplier);

        return redirect()->route('suppliers.index')
            ->with('success', "Supplier \"{$name}\" deleted successfully.");
    }

    public function export(Supplier $supplier)
    {
        $this->authorize('export', $supplier);

        $data = $this->supplierService->export($supplier);
        $filename = 'supplier-' . str($supplier->name)->slug() . '-' . now()->format('Y-m-d') . '.json';

        return response()->json($data)
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }
}
