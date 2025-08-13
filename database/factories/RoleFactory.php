<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Role>
 */
class RoleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->randomElement(['employee', 'owner', 'admin']),
            'description' => $this->faker->sentence(),
        ];
    }

    /**
     * Create an employee role.
     */
    public function employee(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'employee',
            'description' => 'Regular employee with basic access',
        ]);
    }

    /**
     * Create an owner role.
     */
    public function owner(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'owner',
            'description' => 'Business owner with management access',
        ]);
    }

    /**
     * Create an admin role.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'admin',
            'description' => 'System administrator with full access',
        ]);
    }
}
