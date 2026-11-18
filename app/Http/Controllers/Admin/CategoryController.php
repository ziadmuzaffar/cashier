<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the categories.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $categories = Category::withCount(['products'])
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        if ($request->ajax()) {
            return view('pages.admin.categories.partials.list', compact('categories', 'search'));
        }

        return view('pages.admin.categories.index', compact('categories', 'search'));
    }

    /**
     * Display the specified category.
     */
    public function show(Category $category)
    {
        $category->loadCount(['products']);
        
        // Fetch latest products for this category
        $products = $category->products()->latest()->paginate(10);

        return view('pages.admin.categories.show', compact('category', 'products'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        return view('pages.admin.categories.create');
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'color_code' => 'nullable|string|max:7',
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم إضافة القسم بنجاح.');
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(Category $category)
    {
        return view('pages.admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'color_code' => 'nullable|string|max:7',
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم تحديث القسم بنجاح.');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(Category $category)
    {
        // Safety checks before deletion
        if ($category->products()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'لا يمكن حذف هذا القسم لوجود منتجات مرتبطة به.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'تم حذف القسم بنجاح.');
    }
}
