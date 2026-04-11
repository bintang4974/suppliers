<?php

namespace App\Repositories;

use App\Contracts\Repositories\LayerRepositoryInterface;
use App\Models\CltLayer;
use App\Models\CltLayup;
use Illuminate\Database\Eloquent\Collection;

class LayerRepository implements LayerRepositoryInterface
{
    public function allForLayup(CltLayup $layup): Collection
    {
        return $layup->layers()->orderBy('layer_order')->get();
    }

    public function findById(int $id): CltLayer
    {
        return CltLayer::findOrFail($id);
    }

    public function create(array $data): CltLayer
    {
        return CltLayer::create($data);
    }

    public function update(CltLayer $layer, array $data): CltLayer
    {
        $layer->update($data);
        return $layer->fresh();
    }

    public function delete(CltLayer $layer): bool
    {
        return $layer->delete();
    }

    public function findByOrderAndLayup(int $order, int $layupId): ?CltLayer
    {
        return CltLayer::where('layup_id', $layupId)
            ->where('layer_order', $order)
            ->first();
    }

    public function reorder(CltLayup $layup, array $orderedIds): void
    {
        foreach ($orderedIds as $index => $id) {
            CltLayer::where('id', $id)
                ->where('layup_id', $layup->id)
                ->update(['layer_order' => $index + 1]);
        }
    }
}
