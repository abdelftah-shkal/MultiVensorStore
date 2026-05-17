<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use App\Models\Catgory;
use App\Models\Tag;
use Illuminate\Support\Str;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $products = Product::query()
            ->when($request->search, function ($q, $search) {
                $q->where('name', 'like', "%{$search}%");
            })
            ->with(['category:id,name', 'store:id,name'])
            ->paginate(10)
            ->withQueryString();
        return inertia('Admin/Dashboard/product/index', [
            'products' => $products,
            'filters' => [
                'search' => $request->search,
            ],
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {

        return inertia('Admin/Dashboard/product/edit', [
            "product" => $product,
            "categories" => Catgory::all("id", "name"),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            "name" => "required",
            "description" => "required",
            "price" => "required",
            "image" => "required",
            "category_id" => "required",
        ]);
        $saved_tags = Tag::pluck("name");
        $tag_ids = [];
        $tags = json_decode($request->tags);
        foreach ($tags as $tag) {
            $slug = Str::slug($tag->value);
            $tag_in_db = $saved_tags->where("name", $slug)->first();
            if (!$tag_in_db) {
                $tag = Tag::create(["name" => $tag->value, "slug" => $slug]);
            }
            $tag_ids[] = $tag->id;
        }
        $product->tags()->sync($tag_ids);
        $product->update($request->except('tags'));
        return redirect()->route("dashboard.products.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
