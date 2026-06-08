<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = ['New Arrival', 'Best Seller', 'Sale', 'Limited Edition', 'Eco-Friendly',
                 'Premium', 'Budget', 'Trending', 'Top Rated', 'Exclusive'];

        foreach ($tags as $tag) {
            Tag::create([
                'name' => $tag,
                'slug' => Str::slug($tag),
            ]);
        }
    }
}
