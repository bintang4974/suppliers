<?php

namespace App\Services;

use App\Contracts\Repositories\LayerRepositoryInterface;
use App\Contracts\Repositories\LayupRepositoryInterface;
use App\Contracts\Services\ImportExportServiceInterface;
use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class ImportExportService implements ImportExportServiceInterface
{
    public const STRATEGY_OVERWRITE = 'overwrite';
    public const STRATEGY_SKIP = 'skip';
    public const STRATEGY_DUPLICATE = 'duplicate';
    public const STRATEGY_REJECT = 'reject';

    public function __construct(
        private readonly LayupRepositoryInterface $layupRepository,
        private readonly LayerRepositoryInterface $layerRepository,
    ) {}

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
            'layups' => $supplier->layups->map(fn($layup) => [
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
            ])->values()->toArray(),
        ];
    }

    public function detectConflicts(Supplier $supplier, array $importData): array
    {
        $conflicts = [];

        foreach ($importData['layups'] ?? [] as $layupData) {
            $existingLayup = $this->layupRepository->findByNameAndSupplier(
                $layupData['name'],
                $supplier->id
            );

            if (!$existingLayup) {
                continue; // No conflict — it's a new layup
            }

            $layupConflicts = [];

            foreach ($layupData['layers'] ?? [] as $incomingLayer) {
                $existingLayer = $this->layerRepository->findByOrderAndLayup(
                    $incomingLayer['layer_order'],
                    $existingLayup->id
                );

                if (!$existingLayer) {
                    continue; // New layer, no conflict
                }

                $diffFields = $this->diffLayerFields($existingLayer, $incomingLayer);

                if (!empty($diffFields)) {
                    $layupConflicts[] = [
                        'layer_order' => $incomingLayer['layer_order'],
                        'existing' => [
                            'layer_order' => $existingLayer->layer_order,
                            'thickness' => (float) $existingLayer->thickness,
                            'width' => (float) $existingLayer->width,
                            'angle' => (float) $existingLayer->angle,
                            'grade' => $existingLayer->grade,
                        ],
                        'incoming' => [
                            'layer_order' => $incomingLayer['layer_order'],
                            'thickness' => (float) $incomingLayer['thickness'],
                            'width' => (float) $incomingLayer['width'],
                            'angle' => (float) $incomingLayer['angle'],
                            'grade' => $incomingLayer['grade'] ?? null,
                        ],
                        'diff_fields' => $diffFields,
                    ];
                }
            }

            if (!empty($layupConflicts)) {
                $conflicts[] = [
                    'layup_name' => $layupData['name'],
                    'layup_id' => $existingLayup->id,
                    'layer_conflicts' => $layupConflicts,
                ];
            }
        }

        return $conflicts;
    }

    public function import(Supplier $supplier, array $importData, string $strategy, bool $dryRun = false): array
    {
        $result = [
            'created_layups' => 0,
            'updated_layups' => 0,
            'created_layers' => 0,
            'updated_layers' => 0,
            'skipped_layers' => 0,
            'duplicated_layups' => 0,
            'conflicts' => [],
            'dry_run' => $dryRun,
        ];

        // Detect conflicts first if strategy is reject
        if ($strategy === self::STRATEGY_REJECT) {
            $conflicts = $this->detectConflicts($supplier, $importData);
            if (!empty($conflicts)) {
                $result['conflicts'] = $conflicts;
                $result['rejected'] = true;
                return $result;
            }
        }

        if ($dryRun) {
            return $this->simulateImport($supplier, $importData, $strategy, $result);
        }

        DB::transaction(function () use ($supplier, $importData, $strategy, &$result) {
            foreach ($importData['layups'] ?? [] as $layupData) {
                $this->processLayup($supplier, $layupData, $strategy, $result);
            }
        });

        return $result;
    }

    private function processLayup(Supplier $supplier, array $layupData, string $strategy, array &$result): void
    {
        $existingLayup = $this->layupRepository->findByNameAndSupplier(
            $layupData['name'],
            $supplier->id
        );

        if ($existingLayup) {
            if ($strategy === self::STRATEGY_DUPLICATE) {
                // Create a new layup with suffix
                $newName = $layupData['name'] . ' (imported)';
                $layup = $this->layupRepository->create(array_merge($layupData, [
                    'supplier_id' => $supplier->id,
                    'name' => $newName,
                    'ply_count' => 0,
                    'thickness' => 0,
                ]));
                $result['duplicated_layups']++;
                $this->processLayers($layup, $layupData['layers'] ?? [], self::STRATEGY_OVERWRITE, $result);
            } else {
                // Update existing layup metadata
                $this->layupRepository->update($existingLayup, array_filter([
                    'species_grade' => $layupData['species_grade'] ?? null,
                    'revision' => $layupData['revision'] ?? null,
                    'status' => $layupData['status'] ?? null,
                    'description' => $layupData['description'] ?? null,
                ]));
                $result['updated_layups']++;
                $this->processLayers($existingLayup, $layupData['layers'] ?? [], $strategy, $result);
            }
        } else {
            // New layup
            $layup = $this->layupRepository->create(array_merge($layupData, [
                'supplier_id' => $supplier->id,
                'ply_count' => 0,
                'thickness' => 0,
            ]));
            $result['created_layups']++;
            $this->processLayers($layup, $layupData['layers'] ?? [], self::STRATEGY_OVERWRITE, $result);
        }
    }

    private function processLayers(CltLayup $layup, array $layersData, string $strategy, array &$result): void
    {
        foreach ($layersData as $layerData) {
            $existingLayer = $this->layerRepository->findByOrderAndLayup(
                $layerData['layer_order'],
                $layup->id
            );

            if ($existingLayer) {
                $diffFields = $this->diffLayerFields($existingLayer, $layerData);

                if (!empty($diffFields)) {
                    if ($strategy === self::STRATEGY_OVERWRITE) {
                        $this->layerRepository->update($existingLayer, [
                            'thickness' => $layerData['thickness'],
                            'width' => $layerData['width'],
                            'angle' => $layerData['angle'],
                            'grade' => $layerData['grade'] ?? $existingLayer->grade,
                        ]);
                        $result['updated_layers']++;
                    } else {
                        // SKIP strategy
                        $result['skipped_layers']++;
                    }
                }
            } else {
                $this->layerRepository->create([
                    'layup_id' => $layup->id,
                    'layer_order' => $layerData['layer_order'],
                    'thickness' => $layerData['thickness'],
                    'width' => $layerData['width'],
                    'angle' => $layerData['angle'],
                    'grade' => $layerData['grade'] ?? null,
                ]);
                $result['created_layers']++;
            }
        }

        $layup->recalculateStats();
    }

    private function simulateImport(Supplier $supplier, array $importData, string $strategy, array $result): array
    {
        foreach ($importData['layups'] ?? [] as $layupData) {
            $existingLayup = $this->layupRepository->findByNameAndSupplier(
                $layupData['name'],
                $supplier->id
            );

            if ($existingLayup) {
                if ($strategy === self::STRATEGY_DUPLICATE) {
                    $result['duplicated_layups']++;
                } else {
                    $result['updated_layups']++;
                }

                foreach ($layupData['layers'] ?? [] as $layerData) {
                    $existingLayer = $this->layerRepository->findByOrderAndLayup(
                        $layerData['layer_order'],
                        $existingLayup->id
                    );
                    if ($existingLayer) {
                        $diff = $this->diffLayerFields($existingLayer, $layerData);
                        if (!empty($diff)) {
                            $strategy === self::STRATEGY_OVERWRITE
                                ? $result['updated_layers']++
                                : $result['skipped_layers']++;
                        }
                    } else {
                        $result['created_layers']++;
                    }
                }
            } else {
                $result['created_layups']++;
                $result['created_layers'] += count($layupData['layers'] ?? []);
            }
        }

        return $result;
    }

    private function diffLayerFields(CltLayer $existing, array $incoming): array
    {
        $fields = [];
        $checkFields = ['thickness', 'width', 'angle'];

        foreach ($checkFields as $field) {
            if (isset($incoming[$field]) && (float) $existing->{$field} !== (float) $incoming[$field]) {
                $fields[] = $field;
            }
        }

        return $fields;
    }

    /**
     * Apply manual conflict resolutions from UI
     */
    public function applyResolutions(Supplier $supplier, array $importData, array $resolutions): array
    {
        $result = [
            'created_layups' => 0,
            'updated_layups' => 0,
            'created_layers' => 0,
            'updated_layers' => 0,
            'skipped_layers' => 0,
        ];

        DB::transaction(function () use ($supplier, $importData, $resolutions, &$result) {
            foreach ($importData['layups'] ?? [] as $layupData) {
                $existingLayup = $this->layupRepository->findByNameAndSupplier(
                    $layupData['name'],
                    $supplier->id
                );

                if ($existingLayup) {
                    $result['updated_layups']++;
                    foreach ($layupData['layers'] ?? [] as $layerData) {
                        $key = $layupData['name'] . '_' . $layerData['layer_order'];
                        $resolution = $resolutions[$key] ?? 'keep';

                        $existingLayer = $this->layerRepository->findByOrderAndLayup(
                            $layerData['layer_order'],
                            $existingLayup->id
                        );

                        if ($existingLayer && $resolution === 'accept') {
                            $this->layerRepository->update($existingLayer, [
                                'thickness' => $layerData['thickness'],
                                'width' => $layerData['width'],
                                'angle' => $layerData['angle'],
                                'grade' => $layerData['grade'] ?? $existingLayer->grade,
                            ]);
                            $result['updated_layers']++;
                        } elseif (!$existingLayer) {
                            $this->layerRepository->create([
                                'layup_id' => $existingLayup->id,
                                'layer_order' => $layerData['layer_order'],
                                'thickness' => $layerData['thickness'],
                                'width' => $layerData['width'],
                                'angle' => $layerData['angle'],
                                'grade' => $layerData['grade'] ?? null,
                            ]);
                            $result['created_layers']++;
                        } else {
                            $result['skipped_layers']++;
                        }
                    }
                    $existingLayup->recalculateStats();
                } else {
                    $layup = $this->layupRepository->create(array_merge($layupData, [
                        'supplier_id' => $supplier->id,
                        'ply_count' => 0,
                        'thickness' => 0,
                    ]));
                    $result['created_layups']++;
                    $this->processLayers($layup, $layupData['layers'] ?? [], self::STRATEGY_OVERWRITE, $result);
                }
            }
        });

        return $result;
    }
}
