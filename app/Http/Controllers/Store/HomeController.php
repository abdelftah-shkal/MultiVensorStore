<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Catgory;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->active()->limit(8)->get();
        $categories = Catgory::query()
            ->select('id', 'name', 'slug', 'description')
            ->where('status', 'active')
            ->latest()
            ->limit(6)
            ->get();

        return inertia('Front/Home/index', [
            'products' => $products,
            'categories' => $categories,
            'stats' => [
                'products' => Product::active()->count(),
                'categories' => Catgory::where('status', 'active')->count(),
                'featured' => $products->count(),
            ],
        ]);
    }
}
