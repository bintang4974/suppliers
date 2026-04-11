<?php

namespace Tests\Feature;

use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class LayerCrudTest extends TestCase
{
    use RefreshDatabase;
 
    private User $user;
    private Supplier $supplier;
    private CltLayup $layup;
 
    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->supplier = Supplier::factory()->create();
        $this->layup = CltLayup::factory()->create(['supplier_id' => $this->supplier->id]);
        $this->actingAs($this->user);
    }
 
    public function test_can_create_layer(): void
    {
        $response = $this->post(route('suppliers.layups.layers.store', [$this->supplier, $this->layup]), [
            'thickness' => 40,
            'width' => 1200,
            'angle' => 0,
            'grade' => 'C24',
        ]);
 
        $response->assertRedirect();
        $this->assertDatabaseHas('clt_layers', [
            'layup_id' => $this->layup->id,
            'thickness' => 40,
        ]);
    }
 
    public function test_create_layer_requires_thickness_width_angle(): void
    {
        $response = $this->post(route('suppliers.layups.layers.store', [$this->supplier, $this->layup]), []);
 
        $response->assertSessionHasErrors(['thickness', 'width', 'angle']);
    }
 
    public function test_can_update_layer(): void
    {
        $layer = CltLayer::factory()->create(['layup_id' => $this->layup->id, 'layer_order' => 1]);
 
        $response = $this->put(route('suppliers.layups.layers.update', [$this->supplier, $this->layup, $layer]), [
            'thickness' => 50,
            'width' => 1200,
            'angle' => 90,
        ]);
 
        $response->assertRedirect();
        $this->assertDatabaseHas('clt_layers', ['id' => $layer->id, 'thickness' => 50]);
    }
 
    public function test_can_delete_layer(): void
    {
        $layer = CltLayer::factory()->create(['layup_id' => $this->layup->id, 'layer_order' => 1]);
 
        $response = $this->delete(route('suppliers.layups.layers.destroy', [$this->supplier, $this->layup, $layer]));
 
        $response->assertRedirect();
        $this->assertSoftDeleted('clt_layers', ['id' => $layer->id]);
    }
 
    public function test_layer_order_auto_assigned(): void
    {
        CltLayer::factory()->create(['layup_id' => $this->layup->id, 'layer_order' => 1]);
 
        $this->post(route('suppliers.layups.layers.store', [$this->supplier, $this->layup]), [
            'thickness' => 30,
            'width' => 1200,
            'angle' => 90,
        ]);
 
        $this->assertDatabaseHas('clt_layers', [
            'layup_id' => $this->layup->id,
            'layer_order' => 2,
        ]);
    }
 
    public function test_layup_thickness_recalculated_after_adding_layer(): void
    {
        $this->post(route('suppliers.layups.layers.store', [$this->supplier, $this->layup]), [
            'thickness' => 40,
            'width' => 1200,
            'angle' => 0,
        ]);
 
        $this->post(route('suppliers.layups.layers.store', [$this->supplier, $this->layup]), [
            'thickness' => 20,
            'width' => 1200,
            'angle' => 90,
        ]);
 
        $this->assertDatabaseHas('clt_layups', ['id' => $this->layup->id, 'thickness' => 60.00]);
    }
}
