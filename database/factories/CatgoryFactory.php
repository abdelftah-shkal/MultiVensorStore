<?php

namespace Database\Factories;

use App\Models\Catgory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Catgory>
 */
class CatgoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $category=fake()->category();
        return [
            'name' => $category,
            'slug'=>Str::slug($category). '-' . fake()->unique()->randomNumber(3),
            'description' => fake()->sentence(),
            'image' => fake()->imageUrl(),
            'status' => fake()->randomElement(['active', 'inactive']),
        ];
    }
}
