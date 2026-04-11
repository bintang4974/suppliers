<?php

namespace App\Repositories;

use App\Contracts\Repositories\LayupRepositoryInterface;
use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Pagination\LengthAwarePaginator;

class LayupRepository implements LayupRepositoryInterface
{
    public function paginateForSupplier(Supplier $supplier, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = $supplier->layups()->withCount('layers');

        if (!empty($filters['search'])) {
            $query->where('name', 'like', "%{$filters['search']}%");
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';
        $query->orderBy($sort, $direction);

        return $query->paginate($perPage)->withQueryString();
    }

    public function findById(int $id): CltLayup
    {
        return CltLayup::findOrFail($id);
    }

    public function create(array $data): CltLayup
    {
        return CltLayup::create($data);
    }

    public function update(CltLayup $layup, array $data): CltLayup
    {
        $layup->update($data);
        return $layup->fresh();
    }

    public function delete(CltLayup $layup): bool
    {
        return $layup->delete();
    }

    public function findByNameAndSupplier(string $name, int $supplierId): ?CltLayup
    {
        return CltLayup::where('supplier_id', $supplierId)
            ->where('name', $name)
            ->first();
    }
}
