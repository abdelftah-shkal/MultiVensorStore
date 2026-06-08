<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Catgory;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Inertia\Inertia;
class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productsQuery = Product::query();
        $categoriesQuery = Catgory::query();
        $storesQuery = Store::query();

        return Inertia::render('Admin/Dashboard/index', [
            'stats' => [
                'products' => (clone $productsQuery)->count(),
                'activeProducts' => (clone $productsQuery)->where('status', 'active')->count(),
                'categories' => (clone $categoriesQuery)->count(),
                'stores' => (clone $storesQuery)->count(),
                'lowStockProducts' => (clone $productsQuery)->where('quantity', '<=', 5)->count(),
            ],
            'recentProducts' => Product::with(['category:id,name', 'store:id,name'])
                ->latest()
                ->limit(5)
                ->get(),
            'recentCategories' => Catgory::latest()
                ->limit(5)
                ->get(['id', 'name', 'slug', 'status', 'created_at']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tag = Tag::findOrFail($id);
        return Inertia::render('Admin/Dashboard/tags/edit', [
            "tag"=>$tag
        ]); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
