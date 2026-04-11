<?php

namespace Tests\Feature;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SupplierCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_can_list_suppliers(): void
    {
        Supplier::factory()->count(3)->create();

        $response = $this->get(route('suppliers.index'));

        $response->assertOk();
        $response->assertViewHas('suppliers');
    }

    public function test_can_view_supplier(): void
    {
        $supplier = Supplier::factory()->create();

        $response = $this->get(route('suppliers.show', $supplier));

        $response->assertOk();
        $response->assertSee($supplier->name);
    }

    public function test_can_create_supplier(): void
    {
        $data = [
            'name' => 'Test Supplier',
            'contact_email' => 'test@supplier.com',
            'location' => 'Oslo, Norway',
            'status' => 'active',
        ];

        $response = $this->post(route('suppliers.store'), $data);

        $response->assertRedirect();
        $this->assertDatabaseHas('suppliers', ['name' => 'Test Supplier']);
    }

    public function test_create_supplier_requires_name(): void
    {
        $response = $this->post(route('suppliers.store'), ['name' => '']);

        $response->assertSessionHasErrors('name');
    }

    public function test_can_update_supplier(): void
    {
        $supplier = Supplier::factory()->create(['name' => 'Old Name']);

        $response = $this->put(route('suppliers.update', $supplier), [
            'name' => 'New Name',
            'status' => 'active',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('suppliers', ['id' => $supplier->id, 'name' => 'New Name']);
    }

    public function test_can_delete_supplier(): void
    {
        $supplier = Supplier::factory()->create();

        $response = $this->delete(route('suppliers.destroy', $supplier));

        $response->assertRedirect(route('suppliers.index'));
        $this->assertSoftDeleted('suppliers', ['id' => $supplier->id]);
    }

    public function test_requires_authentication(): void
    {
        auth()->logout();

        $this->get(route('suppliers.index'))->assertRedirect(route('login'));
    }

    public function test_can_filter_suppliers_by_status(): void
    {
        Supplier::factory()->create(['name' => 'Active Supplier', 'status' => 'active']);
        Supplier::factory()->create(['name' => 'Inactive Supplier', 'status' => 'inactive']);

        $response = $this->get(route('suppliers.index', ['status' => 'active']));

        $response->assertSee('Active Supplier');
        $response->assertDontSee('Inactive Supplier');
    }
}
