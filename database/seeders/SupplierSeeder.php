<?php

namespace Database\Seeders;

use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliersData = [
            [
                'name' => 'PT Serbaguna Engineering',
                'contact_email' => 'engineering@serbaguna.com',
                'location' => 'Montreal, QC, Canada',
                'material_certifications' => 'SPF No. 1/2, D. Fir-L',
                'status' => 'active',
                'layups' => [
                    [
                        'name' => 'Standard 3-Ply Wall',
                        'species_grade' => 'Spruce / No. 2',
                        'revision' => 'Rev 2',
                        'status' => 'active',
                        'layers' => [
                            ['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24'],
                            ['layer_order' => 2, 'thickness' => 20, 'width' => 1200, 'angle' => 90, 'grade' => 'C16'],
                            ['layer_order' => 3, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24'],
                        ],
                    ],
                    [
                        'name' => 'Heavy Floor Panel',
                        'species_grade' => 'Spruce / Select',
                        'revision' => 'Rev 1',
                        'status' => 'active',
                        'layers' => [
                            ['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24'],
                            ['layer_order' => 2, 'thickness' => 20, 'width' => 1200, 'angle' => 90, 'grade' => 'C16'],
                            ['layer_order' => 3, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24'],
                            ['layer_order' => 4, 'thickness' => 20, 'width' => 1200, 'angle' => 90, 'grade' => 'C16'],
                            ['layer_order' => 5, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24'],
                        ],
                    ],
                    [
                        'name' => 'Custom Span Beam',
                        'species_grade' => 'Pine / No. 1',
                        'revision' => 'Draft v2',
                        'status' => 'draft',
                        'layers' => [
                            ['layer_order' => 1, 'thickness' => 50, 'width' => 600, 'angle' => 0, 'grade' => 'GL24h'],
                            ['layer_order' => 2, 'thickness' => 30, 'width' => 600, 'angle' => 90, 'grade' => 'C24'],
                            ['layer_order' => 3, 'thickness' => 50, 'width' => 600, 'angle' => 0, 'grade' => 'GL24h'],
                            ['layer_order' => 4, 'thickness' => 30, 'width' => 600, 'angle' => 90, 'grade' => 'C24'],
                            ['layer_order' => 5, 'thickness' => 50, 'width' => 600, 'angle' => 0, 'grade' => 'GL24h'],
                            ['layer_order' => 6, 'thickness' => 30, 'width' => 600, 'angle' => 90, 'grade' => 'C24'],
                            ['layer_order' => 7, 'thickness' => 50, 'width' => 600, 'angle' => 0, 'grade' => 'GL24h'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Aksa CLT Solutions',
                'contact_email' => 'info@aksa-clt.com',
                'location' => 'Innsbruck, Austria',
                'material_certifications' => 'GL24h, C24',
                'status' => 'active',
                'layups' => [
                    [
                        'name' => 'Aksa Roof Panel',
                        'species_grade' => 'Spruce / No. 2',
                        'revision' => 'Rev 1',
                        'status' => 'active',
                        'layers' => [
                            ['layer_order' => 1, 'thickness' => 30, 'width' => 900, 'angle' => 0, 'grade' => 'C24'],
                            ['layer_order' => 2, 'thickness' => 20, 'width' => 900, 'angle' => 90, 'grade' => 'C16'],
                            ['layer_order' => 3, 'thickness' => 30, 'width' => 900, 'angle' => 0, 'grade' => 'C24'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'PT Solindo CLT.',
                'contact_email' => 'tech@solindo-clt.com',
                'location' => 'Munich, Germany',
                'material_certifications' => 'D. Fir-L, GL28h',
                'status' => 'active',
                'layups' => [],
            ],
        ];

        foreach ($suppliersData as $supplierData) {
            $layupsData = $supplierData['layups'];
            unset($supplierData['layups']);
            $supplier = Supplier::create($supplierData);

            foreach ($layupsData as $layupData) {
                $layersData = $layupData['layers'];
                unset($layupData['layers']);
                $layupData['supplier_id'] = $supplier->id;
                $layupData['ply_count'] = count($layersData);
                $layupData['thickness'] = array_sum(array_column($layersData, 'thickness'));
                $layup = CltLayup::create($layupData);

                foreach ($layersData as $layerData) {
                    $layerData['layup_id'] = $layup->id;
                    CltLayer::create($layerData);
                }
            }
        }

        Supplier::factory()->count(5)->create()->each(function ($supplier) {
            CltLayup::factory()->count(rand(2, 6))->create(['supplier_id' => $supplier->id])->each(function ($layup) {
                $count = rand(3, 7);
                for ($i = 1; $i <= $count; $i++) {
                    CltLayer::factory()->create([
                        'layup_id' => $layup->id,
                        'layer_order' => $i,
                        'angle' => $i % 2 === 0 ? 90 : 0,
                    ]);
                }
                $layup->recalculateStats();
            });
        });
    }
}
