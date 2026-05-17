<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Facades\Currency;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->active()->limit(8)->get();
        return inertia('Front/Home/index', [
            'products' => $products
        ]);
    }
}

