<?php

namespace Database\Factories;

use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class SupplierFactory extends Factory
{
    protected $model = Supplier::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company() . ' Timber',
            'contact_email' => $this->faker->companyEmail(),
            'location' => $this->faker->city() . ', ' . $this->faker->country(),
            'material_certifications' => $this->faker->randomElement(['SPF No. 1/2', 'D. Fir-L', 'Hem-Fir', 'SPF No. 2']),
            'last_audit_date' => $this->faker->optional()->date(),
            'status' => $this->faker->randomElement(['active', 'active', 'inactive']),
        ];
    }

    public function active(): static
    {
        return $this->state(['status' => 'active']);
    }

    public function inactive(): static
    {
        return $this->state(['status' => 'inactive']);
    }
}
