<?php

namespace App\Contracts\Services;

use App\Models\CltLayer;
use App\Models\CltLayup;
use Illuminate\Database\Eloquent\Collection;

interface LayerServiceInterface
{
    public function listForLayup(CltLayup $layup): Collection;
    public function create(CltLayup $layup, array $data): CltLayer;
    public function update(CltLayer $layer, array $data): CltLayer;
    public function delete(CltLayer $layer): bool;
    public function reorder(CltLayup $layup, array $orderedIds): void;
}
