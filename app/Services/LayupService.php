<?php

namespace App\Services;

use App\Contracts\Repositories\LayupRepositoryInterface;
use App\Contracts\Services\LayupServiceInterface;
use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Pagination\LengthAwarePaginator;

class LayupService implements LayupServiceInterface
{
    public function __construct(
        private readonly LayupRepositoryInterface $layupRepository,
    ) {}

    public function listForSupplier(Supplier $supplier, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->layupRepository->paginateForSupplier($supplier, $filters, $perPage);
    }

    public function create(Supplier $supplier, array $data): CltLayup
    {
        $data['supplier_id'] = $supplier->id;
        return $this->layupRepository->create($data);
    }

    public function update(CltLayup $layup, array $data): CltLayup
    {
        return $this->layupRepository->update($layup, $data);
    }

    public function delete(CltLayup $layup): bool
    {
        return $this->layupRepository->delete($layup);
    }
}
