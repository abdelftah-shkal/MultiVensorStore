<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {   
        $products = Product::with('category')->active()->get();
        return inertia('Front/Product/index', [
            'products' => $products
        ]);
    }
    public function show(Product $product)
    {
        $product->load('category');
        return inertia('Front/Product/show', [
            'product' => $product
        ]);
    }
}
