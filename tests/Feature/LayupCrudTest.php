<?php

namespace Tests\Feature;

use App\Models\CltLayup;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class LayupCrudTest extends TestCase
{
    use RefreshDatabase;
 
    private User $user;
    private Supplier $supplier;
 
    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->supplier = Supplier::factory()->create();
        $this->actingAs($this->user);
    }
 
    public function test_can_view_layup(): void
    {
        $layup = CltLayup::factory()->create(['supplier_id' => $this->supplier->id]);
 
        $response = $this->get(route('suppliers.layups.show', [$this->supplier, $layup]));
 
        $response->assertOk();
        $response->assertSee($layup->name);
    }
 
    public function test_can_create_layup(): void
    {
        $response = $this->post(route('suppliers.layups.store', $this->supplier), [
            'name' => 'Standard 3-Ply Wall',
            'species_grade' => 'Spruce / No. 2',
            'status' => 'draft',
        ]);
 
        $response->assertRedirect();
        $this->assertDatabaseHas('clt_layups', [
            'supplier_id' => $this->supplier->id,
            'name' => 'Standard 3-Ply Wall',
        ]);
    }
 
    public function test_create_layup_requires_name(): void
    {
        $response = $this->post(route('suppliers.layups.store', $this->supplier), ['name' => '']);
 
        $response->assertSessionHasErrors('name');
    }
 
    public function test_can_update_layup(): void
    {
        $layup = CltLayup::factory()->create(['supplier_id' => $this->supplier->id]);
 
        $response = $this->put(route('suppliers.layups.update', [$this->supplier, $layup]), [
            'name' => 'Updated Name',
            'status' => 'active',
        ]);
 
        $response->assertRedirect();
        $this->assertDatabaseHas('clt_layups', ['id' => $layup->id, 'name' => 'Updated Name']);
    }
 
    public function test_can_delete_layup(): void
    {
        $layup = CltLayup::factory()->create(['supplier_id' => $this->supplier->id]);
 
        $response = $this->delete(route('suppliers.layups.destroy', [$this->supplier, $layup]));
 
        $response->assertRedirect(route('suppliers.show', $this->supplier));
        $this->assertSoftDeleted('clt_layups', ['id' => $layup->id]);
    }
 
    public function test_cannot_access_layup_from_another_supplier(): void
    {
        $otherSupplier = Supplier::factory()->create();
        $layup = CltLayup::factory()->create(['supplier_id' => $otherSupplier->id]);
 
        $response = $this->get(route('suppliers.layups.show', [$this->supplier, $layup]));
 
        $response->assertNotFound();
    }
}
