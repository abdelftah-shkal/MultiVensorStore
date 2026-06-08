<?php

namespace Database\Seeders;

use App\Models\Catgory;
use App\Models\Product;
use App\Models\Store;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $stores = Store::all();
        $categories = Catgory::whereNotNull('parent_id')->get();
        $tags = Tag::all();

        $productNames = [
            'Wireless Bluetooth Headphones', 'Organic Cotton T-Shirt', 'Stainless Steel Water Bottle',
            'Leather Messenger Bag', 'Smart LED Desk Lamp', 'Running Shoes Pro',
            'Yoga Mat Premium', 'Ceramic Coffee Mug Set', 'Portable Power Bank 10000mAh',
            'Slim Fit Chinos', 'Noise Cancelling Earbuds', 'Bamboo Cutting Board',
            'Fitness Tracker Watch', 'Cashmere Scarf', 'Mechanical Keyboard RGB',
            'Hiking Backpack 40L', 'Scented Candle Collection', 'USB-C Hub Adapter',
            'Denim Jacket Classic', 'Cast Iron Skillet', 'Wireless Charging Pad',
            'Canvas Tote Bag', 'Smart Thermostat', 'Wool Blend Beanie',
            'Bluetooth Speaker Waterproof', 'Cotton Bed Sheet Set', 'Digital Kitchen Scale',
            'Aviator Sunglasses', 'Electric Kettle 1.7L', 'Resistance Bands Set',
            'Laptop Stand Adjustable', 'Merino Wool Socks', 'Indoor Plant Pot',
            'Webcam 4K Ultra HD', 'Leather Wallet RFID', 'Food Storage Container Set',
            'Hoodie Fleece Lined', 'External SSD 1TB', 'Wall Art Canvas Print',
            'Running Shorts Quick-Dry', 'Dash Cam 1080p', 'Throw Blanket Soft',
            'Gaming Mouse Wireless', 'Picnic Basket Wicker', 'Desk Organizer Bamboo',
            'Winter Gloves Touchscreen', 'Air Purifier HEPA', 'Crossbody Bag Mini',
            'Protein Shaker Bottle', 'Phone Grip Stand',
        ];

        foreach ($productNames as $i => $name) {
            $store = $stores->random();
            $category = $categories->random();

            $product = Product::create([
                'name' => $name,
                'slug' => Str::slug($name) . '-' . ($i + 1),
                'description' => fake()->paragraphs(2, true),
                'price' => fake()->randomFloat(2, 5, 500),
                'compare_price' => fake()->boolean(30) ? fake()->randomFloat(2, 10, 600) : null,
                'image' => 'https://picsum.photos/seed/' . Str::slug($name) . '/640/480',
                'store_id' => $store->id,
                'category_id' => $category->id,
                'featured' => fake()->boolean(20),
                'status' => fake()->randomElement(['active', 'active', 'active', 'inactive']),
                'quantity' => rand(0, 100),
            ]);

            $product->tags()->attach($tags->random(min(3, $tags->count())));
        }
    }
}
