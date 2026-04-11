<?php

namespace Tests\Feature;

use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ImportExportTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Supplier $supplier;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->supplier = Supplier::factory()->create(['name' => 'Test Supplier']);
        $this->actingAs($this->user);
    }

    // ─── Export ────────────────────────────────────────────────────────────────

    public function test_can_export_supplier(): void
    {
        $layup = CltLayup::factory()->create(['supplier_id' => $this->supplier->id]);
        CltLayer::factory()->create(['layup_id' => $layup->id, 'layer_order' => 1]);

        $response = $this->get(route('suppliers.export', $this->supplier));

        $response->assertOk();
        $response->assertJsonStructure([
            'supplier' => ['id', 'name'],
            'layups' => [['name', 'layers']],
        ]);
    }

    public function test_export_includes_all_layups_and_layers(): void
    {
        $layup1 = CltLayup::factory()->create(['supplier_id' => $this->supplier->id, 'name' => 'Layup A']);
        $layup2 = CltLayup::factory()->create(['supplier_id' => $this->supplier->id, 'name' => 'Layup B']);
        CltLayer::factory()->count(3)->sequence(
            ['layer_order' => 1],
            ['layer_order' => 2],
            ['layer_order' => 3]
        )->create(['layup_id' => $layup1->id]);
        CltLayer::factory()->count(2)->sequence(
            ['layer_order' => 1],
            ['layer_order' => 2]
        )->create(['layup_id' => $layup2->id]);

        $response = $this->get(route('suppliers.export', $this->supplier));

        $data = $response->json();
        $this->assertCount(2, $data['layups']);
        $this->assertCount(3, collect($data['layups'])->firstWhere('name', 'Layup A')['layers']);
        $this->assertCount(2, collect($data['layups'])->firstWhere('name', 'Layup B')['layers']);
    }

    // ─── Import ────────────────────────────────────────────────────────────────

    private function buildImportPayload(array $overrides = []): array
    {
        return array_merge([
            'supplier' => ['name' => $this->supplier->name],
            'layups' => [
                [
                    'name' => 'Imported Layup',
                    'species_grade' => 'Spruce / No. 2',
                    'status' => 'active',
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24'],
                        ['layer_order' => 2, 'thickness' => 20, 'width' => 1200, 'angle' => 90, 'grade' => 'C16'],
                        ['layer_order' => 3, 'thickness' => 40, 'width' => 1200, 'angle' => 0, 'grade' => 'C24'],
                    ],
                ],
            ],
        ], $overrides);
    }

    public function test_can_import_new_layup(): void
    {
        $payload = $this->buildImportPayload();

        $response = $this->postJson(route('suppliers.import', $this->supplier), [
            'import_data' => $payload,
            'strategy' => 'skip',
            'dry_run' => false,
        ]);

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseHas('clt_layups', [
            'supplier_id' => $this->supplier->id,
            'name' => 'Imported Layup',
        ]);
        $layup = CltLayup::where('name', 'Imported Layup')->first();
        $this->assertCount(3, $layup->layers);
    }

    public function test_dry_run_does_not_save(): void
    {
        $payload = $this->buildImportPayload();

        $this->postJson(route('suppliers.import', $this->supplier), [
            'import_data' => $payload,
            'strategy' => 'skip',
            'dry_run' => true,
        ]);

        $this->assertDatabaseMissing('clt_layups', ['name' => 'Imported Layup']);
    }

    public function test_import_overwrite_strategy_updates_conflicting_layer(): void
    {
        $layup = CltLayup::factory()->create([
            'supplier_id' => $this->supplier->id,
            'name' => 'Conflict Layup',
        ]);
        CltLayer::factory()->create([
            'layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 30, // will be overwritten
            'width' => 1200,
            'angle' => 0,
        ]);

        $payload = [
            'supplier' => ['name' => $this->supplier->name],
            'layups' => [[
                'name' => 'Conflict Layup',
                'layers' => [
                    ['layer_order' => 1, 'thickness' => 50, 'width' => 1200, 'angle' => 0],
                ],
            ]],
        ];

        $this->postJson(route('suppliers.import', $this->supplier), [
            'import_data' => $payload,
            'strategy' => 'overwrite',
            'dry_run' => false,
        ]);

        $this->assertDatabaseHas('clt_layers', ['layup_id' => $layup->id, 'layer_order' => 1, 'thickness' => 50]);
    }

    public function test_import_skip_strategy_keeps_existing_layer(): void
    {
        $layup = CltLayup::factory()->create([
            'supplier_id' => $this->supplier->id,
            'name' => 'Skip Layup',
        ]);
        CltLayer::factory()->create([
            'layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 30,
            'width' => 1200,
            'angle' => 0,
        ]);

        $payload = [
            'supplier' => ['name' => $this->supplier->name],
            'layups' => [[
                'name' => 'Skip Layup',
                'layers' => [
                    ['layer_order' => 1, 'thickness' => 99, 'width' => 1200, 'angle' => 0],
                ],
            ]],
        ];

        $this->postJson(route('suppliers.import', $this->supplier), [
            'import_data' => $payload,
            'strategy' => 'skip',
            'dry_run' => false,
        ]);

        // Thickness should still be 30, not 99
        $this->assertDatabaseHas('clt_layers', ['layup_id' => $layup->id, 'thickness' => 30]);
    }

    public function test_import_duplicate_strategy_creates_new_layup(): void
    {
        CltLayup::factory()->create([
            'supplier_id' => $this->supplier->id,
            'name' => 'Duplicate Layup',
        ]);

        $payload = [
            'supplier' => ['name' => $this->supplier->name],
            'layups' => [[
                'name' => 'Duplicate Layup',
                'layers' => [
                    ['layer_order' => 1, 'thickness' => 40, 'width' => 1200, 'angle' => 0],
                ],
            ]],
        ];

        $this->postJson(route('suppliers.import', $this->supplier), [
            'import_data' => $payload,
            'strategy' => 'duplicate',
            'dry_run' => false,
        ]);

        $this->assertDatabaseHas('clt_layups', [
            'supplier_id' => $this->supplier->id,
            'name' => 'Duplicate Layup (imported)',
        ]);
    }

    public function test_import_reject_strategy_aborts_on_conflict(): void
    {
        $layup = CltLayup::factory()->create([
            'supplier_id' => $this->supplier->id,
            'name' => 'Reject Layup',
        ]);
        CltLayer::factory()->create([
            'layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 30,
            'width' => 1200,
            'angle' => 0,
        ]);

        $payload = [
            'supplier' => ['name' => $this->supplier->name],
            'layups' => [[
                'name' => 'Reject Layup',
                'layers' => [
                    ['layer_order' => 1, 'thickness' => 99, 'width' => 1200, 'angle' => 0],
                ],
            ]],
        ];

        $response = $this->postJson(route('suppliers.import', $this->supplier), [
            'import_data' => $payload,
            'strategy' => 'reject',
            'dry_run' => false,
        ]);

        $response->assertStatus(422);
        $response->assertJson(['success' => false]);
        // Thickness should still be 30
        $this->assertDatabaseHas('clt_layers', ['layup_id' => $layup->id, 'thickness' => 30]);
    }

    public function test_detect_conflicts_endpoint(): void
    {
        $layup = CltLayup::factory()->create([
            'supplier_id' => $this->supplier->id,
            'name' => 'Existing Layup',
        ]);
        CltLayer::factory()->create([
            'layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 30,
            'width' => 1200,
            'angle' => 0,
        ]);

        $payload = json_encode([
            'supplier' => ['name' => $this->supplier->name],
            'layups' => [[
                'name' => 'Existing Layup',
                'layers' => [
                    ['layer_order' => 1, 'thickness' => 50, 'width' => 1200, 'angle' => 0],
                ],
            ]],
        ]);

        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent(
            'import.json',
            $payload
        );

        $response = $this->post(route('suppliers.detect-conflicts', $this->supplier), [
            'file' => $file,
        ]);

        $response->assertOk();
        $response->assertJson(['has_conflicts' => true]);
        $this->assertCount(1, $response->json('conflicts'));
    }
}
