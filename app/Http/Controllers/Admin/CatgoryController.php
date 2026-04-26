<?php

namespace App\Http\Controllers\Admin;

use App\Models\Catgory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CatgoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = Catgory::query()
            ->when($request->search, function ($q, $search) {
                $q->where('name', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();;
        return inertia('Admin/Dashboard/category/category', [
            'categories' => $categories,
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
        return inertia('Admin/Dashboard/category/create', [
            'categories' => Catgory::select('id', 'name')->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = Catgory::rules();
        $request->merge(['slug' => Str::slug($request->name)]);
        $request->validate($rules);
        $data = $request->except(['image']);
        $imagePath = $this->handleImageUpload($request);
        $data['image'] = $imagePath;
        Catgory::create($data);
        return redirect()->route('dashboard.categories.index')->with('success', 'Category created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Catgory $catgory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $category = Catgory::findOrFail($id);
            $categories = Catgory::select('id', 'name')
                ->where('id', '!=', $category->id)
                ->where(function ($query) use ($category) {
                    $query->where('parent_id', '!=', $category->id)
                        ->orWhereNull('parent_id');
                })
                ->orderBy('name')
                ->get();
            return inertia('Admin/Dashboard/category/edit', [
                'category' => $category,
                'categories' => $categories,
            ]);
        } catch (\Exception $e) {
            return redirect()->route('dashboard.categories.index')->with('error', 'Category not found');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $rules = Catgory::rules($id);
        $request->validate($rules);
        try {
            $category = Catgory::findOrFail($id);
            $imagePath = $this->handleImageUpload($request);
            $data = $request->all();
            if ($imagePath) {
                $data['image'] = $imagePath;
            }
            $oldImage = $category->image;
            $category->update($data);
            if ($oldImage && $oldImage !== $imagePath) {
                Storage::disk('public')->delete($oldImage);
            }
            return redirect()->route('dashboard.categories.index')->with('success', 'Category updated successfully');
        } catch (\Exception $e) {
            return redirect()->route('dashboard.categories.index')->with('error', 'Category not found');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Catgory $category)
    {
        try {
            $category->delete();
            return redirect()->route('dashboard.categories.index')->with('success', 'Category deleted successfully');
        } catch (\Exception $e) {
            return redirect()->route('dashboard.categories.index')->with('error', 'Category not found');
        }
    }

    public function trash(Request $request)
    {
        $categories = Catgory::onlyTrashed()
            ->when($request->search, function ($q, $search) {
                $q->where('name', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();;
        return inertia('Admin/Dashboard/category/category', [
            'categories' => $categories,
            'filters' => [
                'search' => $request->search,
            ],
            'trash' =>true,
        ]);
    }

    public function restore($id)
    {
        try {
            $category = Catgory::onlyTrashed()->findOrFail($id);
            $category->restore();
            return redirect()->route('dashboard.categories.index')->with('success', 'Category restored successfully');
        } catch (\Exception $e) {
            return redirect()->route('dashboard.categories.index')->with('error', 'Category not found');
        }
    }

    public function forceDelete($id)
    {
        try {
            $category = Catgory::onlyTrashed()->findOrFail($id);
            $oldImage = $category->image;
            Catgory::destroy($id);
            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
            return redirect()->route('dashboard.categories.index')->with('success', 'Category deleted successfully');
        } catch (\Exception $e) {
            return redirect()->route('dashboard.categories.index')->with('error', 'Category not found');
        }
    }

    protected function handleImageUpload($request)
    {
        if (!$request->hasFile('image')) {
            return null;
        }
        $path = $request->file('image')->store('images/categories', 'public');
        return $path;
    }
}
