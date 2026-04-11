<?php

namespace App\Services;

use App\Contracts\Repositories\SupplierRepositoryInterface;
use App\Contracts\Services\SupplierServiceInterface;
use App\Models\Supplier;
use Illuminate\Pagination\LengthAwarePaginator;

class SupplierService implements SupplierServiceInterface
{
    public function __construct(
        private readonly SupplierRepositoryInterface $supplierRepository,
    ) {}

    public function list(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $this->supplierRepository->paginate($filters, $perPage);
    }

    public function create(array $data): Supplier
    {
        return $this->supplierRepository->create($data);
    }

    public function update(Supplier $supplier, array $data): Supplier
    {
        return $this->supplierRepository->update($supplier, $data);
    }

    public function delete(Supplier $supplier): bool
    {
        return $this->supplierRepository->delete($supplier);
    }

    public function export(Supplier $supplier): array
    {
        $supplier->load(['layups.layers']);

        return [
            'supplier' => [
                'id' => $supplier->id,
                'name' => $supplier->name,
                'contact_email' => $supplier->contact_email,
                'location' => $supplier->location,
                'material_certifications' => $supplier->material_certifications,
                'last_audit_date' => $supplier->last_audit_date?->toDateString(),
                'status' => $supplier->status,
            ],
            'layups' => $supplier->layups->map(function ($layup) {
                return [
                    'name' => $layup->name,
                    'species_grade' => $layup->species_grade,
                    'revision' => $layup->revision,
                    'status' => $layup->status,
                    'description' => $layup->description,
                    'layers' => $layup->layers->map(fn($layer) => [
                        'layer_order' => $layer->layer_order,
                        'thickness' => (float) $layer->thickness,
                        'width' => (float) $layer->width,
                        'angle' => (float) $layer->angle,
                        'grade' => $layer->grade,
                    ])->values()->toArray(),
                ];
            })->values()->toArray(),
        ];
    }
}
