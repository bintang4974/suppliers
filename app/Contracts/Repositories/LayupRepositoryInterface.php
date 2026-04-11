<?php

namespace App\Contracts\Repositories;

use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Pagination\LengthAwarePaginator;

interface LayupRepositoryInterface
{
    public function paginateForSupplier(Supplier $supplier, array $filters = [], int $perPage = 10): LengthAwarePaginator;
    public function findById(int $id): CltLayup;
    public function create(array $data): CltLayup;
    public function update(CltLayup $layup, array $data): CltLayup;
    public function delete(CltLayup $layup): bool;
    public function findByNameAndSupplier(string $name, int $supplierId): ?CltLayup;
}
