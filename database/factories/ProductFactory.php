<?php

namespace Database\Factories;

use App\Models\Catgory;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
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
        $productName = fake()->productName;
        return [
            'name' => $productName,
            'slug' => Str::slug($productName) . '-' . fake()->unique()->randomNumber(3),
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 10, 100),
            'compare_price' => fake()->randomFloat(2, 10, 100),
            'image' => fake()->imageUrl(),
            'store_id' => Store::inRandomOrder()->first()->id,
            'category_id' => Catgory::inRandomOrder()->first()->id,
            'featured'=>rand(0,1)
        ];
    }
}
