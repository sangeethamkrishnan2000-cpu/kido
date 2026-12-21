<?php

namespace Database\Factories;

use App\Models\Desk;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Desk>
 */
class DeskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' =>'T' . fake()->unique()->numberBetween(100, 9999),
            'no_of_seats' => fake()->numberBetween(2, 8),
            'branch_id' => \App\Models\Branch::factory(),
            'is_available' => true, // 80% chance of being available
        ];

        
    }
}
