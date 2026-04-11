<?php

namespace App\Services;

use App\Contracts\Repositories\LayerRepositoryInterface;
use App\Contracts\Services\LayerServiceInterface;
use App\Models\CltLayer;
use App\Models\CltLayup;
use Illuminate\Database\Eloquent\Collection;

class LayerService implements LayerServiceInterface
{
    public function __construct(
        private readonly LayerRepositoryInterface $layerRepository,
    ) {}

    public function listForLayup(CltLayup $layup): Collection
    {
        return $this->layerRepository->allForLayup($layup);
    }

    public function create(CltLayup $layup, array $data): CltLayer
    {
        if (empty($data['layer_order'])) {
            $maxOrder = $layup->layers()->max('layer_order') ?? 0;
            $data['layer_order'] = $maxOrder + 1;
        }
        $data['layup_id'] = $layup->id;
        $layer = $this->layerRepository->create($data);
        $layup->recalculateStats();
        return $layer;
    }

    public function update(CltLayer $layer, array $data): CltLayer
    {
        $updated = $this->layerRepository->update($layer, $data);
        $updated->layup->recalculateStats();
        return $updated;
    }

    public function delete(CltLayer $layer): bool
    {
        $layup = $layer->layup;
        $result = $this->layerRepository->delete($layer);
        $layup->recalculateStats();
        return $result;
    }

    public function reorder(CltLayup $layup, array $orderedIds): void
    {
        $this->layerRepository->reorder($layup, $orderedIds);
    }
}
