<?php

namespace Database\Seeders;

use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('type', 'user')->get();

        $stores = [
            ['name' => 'Tech Haven', 'description' => 'Latest gadgets and electronics'],
            ['name' => 'Fashion Boutique', 'description' => 'Trendy clothing and accessories'],
            ['name' => 'Home & Living', 'description' => 'Furniture and home decor'],
            ['name' => 'Sports Central', 'description' => 'Sports equipment and activewear'],
            ['name' => 'Book Nook', 'description' => 'Books, stationery and gifts'],
        ];

        foreach ($stores as $i => $store) {
            Store::create([
                'name' => $store['name'],
                'slug' => Str::slug($store['name']),
                'description' => $store['description'],
                'cover_image' => 'https://picsum.photos/seed/' . Str::slug($store['name']) . '/1200/400',
                'logo_image' => 'https://picsum.photos/seed/' . Str::slug($store['name']) . '-logo/200/200',
                'status' => 'active',
                'user_id' => $users[$i]?->id ?? $users->first()->id,
            ]);
        }
    }
}
