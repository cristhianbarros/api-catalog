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
            'sku' => fake()->unique()->bothify('SKU-#####'),
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(12),
            'stock' => fake()->numberBetween(0, 500),
            'price_cents' => fake()->numberBetween(500, 25000),
            'currency' => 'USD',
            // 'currency' => fake()->randomElement(['USD', 'EUR', 'GBP']),
            'is_active' => true,
        ];
    }
}
