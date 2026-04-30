<?php

namespace Database\Factories;

use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Store>
 */
class StoreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $storeName = fake()->company();
        return [
            'name' => $storeName,
            'slug' => Str::slug($storeName),
            'description' => fake()->sentence(),
            'cover_image' => fake()->imageUrl(),
            'logo_image' => fake()->imageUrl(),
            'status' => fake()->randomElement(['active', 'inactive']),
        ];
    }
}
