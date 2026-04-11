<?php

namespace App\Contracts\Repositories;

use App\Models\CltLayer;
use App\Models\CltLayup;
use Illuminate\Database\Eloquent\Collection;

interface LayerRepositoryInterface
{
    public function allForLayup(CltLayup $layup): Collection;
    public function findById(int $id): CltLayer;
    public function create(array $data): CltLayer;
    public function update(CltLayer $layer, array $data): CltLayer;
    public function delete(CltLayer $layer): bool;
    public function findByOrderAndLayup(int $order, int $layupId): ?CltLayer;
    public function reorder(CltLayup $layup, array $orderedIds): void;
}
