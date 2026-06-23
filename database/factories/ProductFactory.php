<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => fake()->unique()->words(3, true),
            'price' => fake()->numberBetween(5000, 150000),
            'stock' => fake()->numberBetween(5, 100),
            'image' => null,
            'description' => fake()->sentence(),
        ];
    }
}
