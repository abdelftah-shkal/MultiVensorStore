<?php

namespace Database\Seeders;

use App\Models\Catgory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electronics', 'children' => ['Smartphones', 'Laptops', 'Headphones', 'Cameras']],
            ['name' => 'Clothing', 'children' => ['Men', 'Women', 'Kids', 'Accessories']],
            ['name' => 'Home & Garden', 'children' => ['Furniture', 'Kitchen', 'Decor']],
            ['name' => 'Books', 'children' => ['Fiction', 'Non-Fiction', 'Educational']],
        ];

        foreach ($categories as $cat) {
            $parent = Catgory::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']) . '-' . rand(100, 999),
                'description' => 'All ' . strtolower($cat['name']) . ' products',
                'image' => 'https://picsum.photos/seed/' . Str::slug($cat['name']) . '/400/400',
                'status' => 'active',
            ]);

            foreach ($cat['children'] as $child) {
                Catgory::create([
                    'name' => $child,
                    'slug' => Str::slug($child) . '-' . rand(100, 999),
                    'description' => fake()->sentence(),
                    'image' => 'https://picsum.photos/seed/' . Str::slug($child) . '/400/400',
                    'status' => 'active',
                    'parent_id' => $parent->id,
                ]);
            }
        }
    }
}
