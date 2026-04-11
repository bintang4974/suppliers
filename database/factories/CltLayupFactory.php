<?php

namespace Database\Factories;

use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class CltLayupFactory extends Factory
{
    protected $model = CltLayup::class;

    public function definition(): array
    {
        $plies = $this->faker->randomElement([3, 5, 7]);
        $thickness = $plies * $this->faker->randomElement([20, 30, 40]);

        return [
            'supplier_id' => Supplier::factory(),
            'name' => $this->faker->randomElement(['Standard', 'Heavy', 'Custom', 'Economy']) . ' '
                    . $plies . '-Ply '
                    . $this->faker->randomElement(['Wall', 'Floor', 'Roof', 'Beam']),
            'thickness' => $thickness,
            'ply_count' => $plies,
            'species_grade' => $this->faker->randomElement(['Spruce / No. 2', 'Spruce / Select', 'Pine / No. 1', 'Fir / No. 2']),
            'revision' => 'Rev ' . $this->faker->numberBetween(1, 5),
            'status' => $this->faker->randomElement(['active', 'active', 'draft', 'archived']),
            'description' => $this->faker->optional()->sentence(),
        ];
    }

    public function active(): static
    {
        return $this->state(['status' => 'active']);
    }

    public function draft(): static
    {
        return $this->state(['status' => 'draft']);
    }
}
