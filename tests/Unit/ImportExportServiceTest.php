<?php

namespace Tests\Unit;

use App\Contracts\Repositories\LayerRepositoryInterface;
use App\Contracts\Repositories\LayupRepositoryInterface;
use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Services\ImportExportService;
use Mockery;
use PHPUnit\Framework\TestCase;

class ImportExportServiceTest extends TestCase
{
    private ImportExportService $service;
    private $layupRepo;
    private $layerRepo;
 
    protected function setUp(): void
    {
        parent::setUp();
        $this->layupRepo = Mockery::mock(LayupRepositoryInterface::class);
        $this->layerRepo = Mockery::mock(LayerRepositoryInterface::class);
        $this->service = new ImportExportService($this->layupRepo, $this->layerRepo);
    }
 
    public function test_detects_layer_thickness_conflict(): void
    {
        $supplier = Mockery::mock(Supplier::class)->makePartial();
        $supplier->id = 1;
 
        $layup = Mockery::mock(CltLayup::class)->makePartial();
        $layup->id = 10;
 
        $existingLayer = Mockery::mock(CltLayer::class)->makePartial();
        $existingLayer->layer_order = 1;
        $existingLayer->thickness = '30.00';
        $existingLayer->width = '1200.00';
        $existingLayer->angle = '0.00';
        $existingLayer->grade = 'C24';
 
        $this->layupRepo->shouldReceive('findByNameAndSupplier')
            ->with('Test Layup', 1)
            ->andReturn($layup);
 
        $this->layerRepo->shouldReceive('findByOrderAndLayup')
            ->with(1, 10)
            ->andReturn($existingLayer);
 
        $importData = [
            'layups' => [[
                'name' => 'Test Layup',
                'layers' => [[
                    'layer_order' => 1,
                    'thickness' => 50, // different
                    'width' => 1200,
                    'angle' => 0,
                ]],
            ]],
        ];
 
        $conflicts = $this->service->detectConflicts($supplier, $importData);
 
        $this->assertCount(1, $conflicts);
        $this->assertEquals('Test Layup', $conflicts[0]['layup_name']);
        $this->assertContains('thickness', $conflicts[0]['layer_conflicts'][0]['diff_fields']);
    }
 
    public function test_no_conflict_when_values_match(): void
    {
        $supplier = Mockery::mock(Supplier::class)->makePartial();
        $supplier->id = 1;
 
        $layup = Mockery::mock(CltLayup::class)->makePartial();
        $layup->id = 10;
 
        $existingLayer = Mockery::mock(CltLayer::class)->makePartial();
        $existingLayer->layer_order = 1;
        $existingLayer->thickness = '40.00';
        $existingLayer->width = '1200.00';
        $existingLayer->angle = '0.00';
 
        $this->layupRepo->shouldReceive('findByNameAndSupplier')->andReturn($layup);
        $this->layerRepo->shouldReceive('findByOrderAndLayup')->andReturn($existingLayer);
 
        $importData = [
            'layups' => [[
                'name' => 'Test Layup',
                'layers' => [[
                    'layer_order' => 1,
                    'thickness' => 40, // same
                    'width' => 1200,
                    'angle' => 0,
                ]],
            ]],
        ];
 
        $conflicts = $this->service->detectConflicts($supplier, $importData);
 
        $this->assertEmpty($conflicts);
    }
 
    public function test_no_conflict_when_layup_is_new(): void
    {
        $supplier = Mockery::mock(Supplier::class)->makePartial();
        $supplier->id = 1;
 
        $this->layupRepo->shouldReceive('findByNameAndSupplier')->andReturn(null);
 
        $importData = [
            'layups' => [[
                'name' => 'Brand New Layup',
                'layers' => [['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0]],
            ]],
        ];
 
        $conflicts = $this->service->detectConflicts($supplier, $importData);
 
        $this->assertEmpty($conflicts);
    }
 
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
