<?php

namespace Database\Factories;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Branch>
 */
class BranchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $cuisines = ['South Indian', 'North Indian', 'Chinese', 'Italian', 'Mexican', 'Thai', 'Japanese', 'Mediterranean', 'French', 'American'];

        return [
            'name' => fake()->lastName() . ' ' . fake()->randomElement(['Kitchen', 'Cafe', 'Bistro', 'Biryani House']),
            'address' => $this->faker->streetAddress(),
            'cuisines' => $this->faker->randomElement($cuisines) . ', ' . $this->faker->randomElement($cuisines),
            'location' => fake()->randomElement(['Indiranagar', 'Koramangala', 'HSR Layout', 'Whitefield', 'Jayanagar', 'Ecity', 'Banashankari']),
            'opening_time' => fake()->randomElement(['08:00:00', '10:00:00', '11:30:00']),
            'closing_time' => fake()->randomElement(['21:00:00', '22:30:00', '23:00:00']),
            'facilities' => [
                'Bar seating',
                'Rooftop seating',
                'Smoking area',
                'Elevator access',
                'Indoor seating',
                'Live sports screening',
                'Stags allowed',
                'Step-free entry',
                'Outdoor seating',
                'Valet parking',
                'Work friendly',
                'Wi-Fi available',
            ],
        ];
    }
}
