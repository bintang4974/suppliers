<?php

namespace App\Http\Controllers;

use App\Contracts\Services\LayerServiceInterface;
use App\Http\Requests\Layer\StoreLayerRequest;
use App\Http\Requests\Layer\UpdateLayerRequest;
use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Http\Request;

class LayerController extends Controller
{
    public function __construct(
        private readonly LayerServiceInterface $layerService,
    ) {}

    public function store(StoreLayerRequest $request, Supplier $supplier, CltLayup $layup)
    {
        abort_if($layup->supplier_id !== $supplier->id, 404);

        $this->layerService->create($layup, $request->validated());

        return redirect()->route('suppliers.layups.show', [$supplier, $layup])
            ->with('success', 'Layer added successfully.');
    }

    public function update(UpdateLayerRequest $request, Supplier $supplier, CltLayup $layup, CltLayer $layer)
    {
        abort_if($layup->supplier_id !== $supplier->id, 404);
        abort_if($layer->layup_id !== $layup->id, 404);

        $this->layerService->update($layer, $request->validated());

        return redirect()->route('suppliers.layups.show', [$supplier, $layup])
            ->with('success', 'Layer updated successfully.');
    }

    public function destroy(Supplier $supplier, CltLayup $layup, CltLayer $layer)
    {
        $this->authorize('delete', $layer);
        abort_if($layup->supplier_id !== $supplier->id, 404);
        abort_if($layer->layup_id !== $layup->id, 404);

        $this->layerService->delete($layer);

        return redirect()->route('suppliers.layups.show', [$supplier, $layup])
            ->with('success', 'Layer deleted successfully.');
    }

    public function reorder(Request $request, Supplier $supplier, CltLayup $layup)
    {
        abort_if($layup->supplier_id !== $supplier->id, 404);

        $validated = $request->validate([
            'ordered_ids' => ['required', 'array'],
            'ordered_ids.*' => ['integer'],
        ]);

        $this->layerService->reorder($layup, $validated['ordered_ids']);

        return response()->json(['message' => 'Layers reordered successfully.']);
    }
}
