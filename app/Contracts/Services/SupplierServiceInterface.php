<?php

namespace App\Contracts\Services;

use App\Models\Supplier;
use Illuminate\Pagination\LengthAwarePaginator;

interface SupplierServiceInterface
{
    public function list(array $filters = [], int $perPage = 10): LengthAwarePaginator;
    public function create(array $data): Supplier;
    public function update(Supplier $supplier, array $data): Supplier;
    public function delete(Supplier $supplier): bool;
    public function export(Supplier $supplier): array;
}
