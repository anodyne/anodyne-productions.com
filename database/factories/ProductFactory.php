<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => (string) str(fake()->words(3, asText: true))->title(),
            'description' => fake()->paragraph(),
            'published' => fake()->boolean(),
        ];
    }
}
