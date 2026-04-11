<?php

namespace Tests\Unit;

use App\Contracts\Repositories\SupplierRepositoryInterface;
use App\Models\Supplier;
use App\Services\SupplierService;
use Illuminate\Pagination\LengthAwarePaginator;
use Mockery;
use PHPUnit\Framework\TestCase;

class SupplierServiceTest extends TestCase
{
    private SupplierService $service;
    private $repo;
 
    protected function setUp(): void
    {
        parent::setUp();
        $this->repo = Mockery::mock(SupplierRepositoryInterface::class);
        $this->service = new SupplierService($this->repo);
    }
 
    public function test_list_delegates_to_repository(): void
    {
        $paginator = Mockery::mock(LengthAwarePaginator::class);
        $this->repo->shouldReceive('paginate')->with(['search' => 'test'], 10)->andReturn($paginator);
 
        $result = $this->service->list(['search' => 'test']);
 
        $this->assertSame($paginator, $result);
    }
 
    public function test_create_delegates_to_repository(): void
    {
        $supplier = Mockery::mock(Supplier::class);
        $data = ['name' => 'Test Supplier'];
 
        $this->repo->shouldReceive('create')->with($data)->andReturn($supplier);
 
        $result = $this->service->create($data);
 
        $this->assertSame($supplier, $result);
    }
 
    public function test_update_delegates_to_repository(): void
    {
        $supplier = Mockery::mock(Supplier::class);
        $updated = Mockery::mock(Supplier::class);
        $data = ['name' => 'Updated'];
 
        $this->repo->shouldReceive('update')->with($supplier, $data)->andReturn($updated);
 
        $result = $this->service->update($supplier, $data);
 
        $this->assertSame($updated, $result);
    }
 
    public function test_delete_delegates_to_repository(): void
    {
        $supplier = Mockery::mock(Supplier::class);
 
        $this->repo->shouldReceive('delete')->with($supplier)->andReturn(true);
 
        $result = $this->service->delete($supplier);
 
        $this->assertTrue($result);
    }
 
    public function test_export_builds_correct_structure(): void
    {
        $supplier = Mockery::mock(Supplier::class)->makePartial();
        $supplier->id = 1;
        $supplier->name = 'Test Supplier';
        $supplier->contact_email = 'test@test.com';
        $supplier->location = 'Oslo';
        $supplier->material_certifications = 'SPF';
        $supplier->last_audit_date = null;
        $supplier->status = 'active';
        $supplier->layups = collect([]);
 
        $supplier->shouldReceive('load')->andReturn($supplier);
 
        $result = $this->service->export($supplier);
 
        $this->assertArrayHasKey('supplier', $result);
        $this->assertArrayHasKey('layups', $result);
        $this->assertEquals('Test Supplier', $result['supplier']['name']);
    }
 
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
