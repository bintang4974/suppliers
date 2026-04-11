<?php

namespace Database\Factories;

use App\Models\CltLayer;
use App\Models\CltLayup;
use Illuminate\Database\Eloquent\Factories\Factory;

class CltLayerFactory extends Factory
{
    protected $model = CltLayer::class;

    public function definition(): array
    {
        return [
            'layup_id' => CltLayup::factory(),
            'layer_order' => $this->faker->numberBetween(1, 10),
            'thickness' => $this->faker->randomElement([20, 30, 40, 50]),
            'width' => $this->faker->randomElement([600, 900, 1200, 1500]),
            'angle' => $this->faker->randomElement([0, 90]),
            'grade' => $this->faker->optional()->randomElement(['C24', 'C16', 'C14', 'GL24h']),
        ];
    }

    public function longitudinal(): static
    {
        return $this->state(['angle' => 0]);
    }

    public function transverse(): static
    {
        return $this->state(['angle' => 90]);
    }
}
