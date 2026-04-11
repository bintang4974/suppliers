<?php

namespace App\Http\Controllers;

use App\Contracts\Services\LayupServiceInterface;
use App\Http\Requests\Layup\StoreLayupRequest;
use App\Http\Requests\Layup\UpdateLayupRequest;
use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Http\Request;

class LayupController extends Controller
{
    public function __construct(
        private readonly LayupServiceInterface $layupService,
    ) {}

    public function show(Supplier $supplier, CltLayup $layup)
    {
        $this->authorize('view', $layup);

        abort_if($layup->supplier_id !== $supplier->id, 404);

        $layup->load(['layers' => fn($q) => $q->orderBy('layer_order'), 'supplier']);

        return view('layups.show', compact('supplier', 'layup'));
    }

    public function store(StoreLayupRequest $request, Supplier $supplier)
    {
        $layup = $this->layupService->create($supplier, $request->validated());

        return redirect()->route('suppliers.layups.show', [$supplier, $layup])
            ->with('success', "Layup \"{$layup->name}\" created successfully.");
    }

    public function update(UpdateLayupRequest $request, Supplier $supplier, CltLayup $layup)
    {
        abort_if($layup->supplier_id !== $supplier->id, 404);

        $this->layupService->update($layup, $request->validated());

        return redirect()->route('suppliers.layups.show', [$supplier, $layup])
            ->with('success', "Layup \"{$layup->name}\" updated successfully.");
    }

    public function destroy(Supplier $supplier, CltLayup $layup)
    {
        $this->authorize('delete', $layup);
        abort_if($layup->supplier_id !== $supplier->id, 404);

        $name = $layup->name;
        $this->layupService->delete($layup);

        return redirect()->route('suppliers.show', $supplier)
            ->with('success', "Layup \"{$name}\" deleted successfully.");
    }
}
