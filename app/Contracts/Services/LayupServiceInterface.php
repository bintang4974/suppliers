<?php

namespace App\Contracts\Services;

use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Pagination\LengthAwarePaginator;

interface LayupServiceInterface
{
    public function listForSupplier(Supplier $supplier, array $filters = [], int $perPage = 10): LengthAwarePaginator;
    public function create(Supplier $supplier, array $data): CltLayup;
    public function update(CltLayup $layup, array $data): CltLayup;
    public function delete(CltLayup $layup): bool;
}
