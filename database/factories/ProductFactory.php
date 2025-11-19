<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'description' => fake()->words(5, true),
            'price' => fake()->numberBetween(10,1000),
            'category_id' => fake()->numberBetween(1,4),
            'full_description' => fake()->paragraph(5),
            'details' => fake()->paragraph(8)
        ];
    }
}
