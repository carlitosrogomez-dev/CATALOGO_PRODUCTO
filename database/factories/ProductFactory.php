<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'quote' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'price' => fake()->numberBetween(5, 30),
            'quality' => fake()->numberBetween(0, 4),
            'item_type' => fake()->randomElement(['Passive', 'Active']),
            'charges' => fake()->optional()->numberBetween(1, 6),
            'item_key' => fake()->slug(),
        ];
    }
}
