<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        $products = Product::with('category')
            ->withCount(['saleItems'])
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%")
                      ->orWhere('barcode', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, function ($query, $categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Category::all();

        if ($request->ajax()) {
            return view('pages.admin.products.partials.list', compact('products', 'search', 'categories', 'categoryId'));
        }

        return view('pages.admin.products.index', compact('products', 'search', 'categories', 'categoryId'));
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        $product->load('category');
        $product->loadCount(['saleItems']);

        // Fetch quantity in each warehouse
        // Product has warehouse relationship through warehouseStocks
        $warehouseStocks = $product->warehouseStocks()->with('warehouse')->get();

        // Calculate total sales count and sum of total amount
        $salesCount = $product->saleItems()->count();
        $totalSalesAmount = $product->saleItems()->sum('total');

        // Fetch latest 10 sales containing this product
        $recentSales = $product->saleItems()
            ->with(['sale.cashier', 'sale.customer'])
            ->latest()
            ->paginate(10);

        return view('pages.admin.products.show', compact('product', 'warehouseStocks', 'recentSales', 'salesCount', 'totalSalesAmount'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $categories = Category::all();
        return view('pages.admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku',
            'barcode' => 'nullable|string|max:255',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'minimum_quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'status' => 'sometimes|boolean',
        ]);

        $validated['status'] = $request->has('status');

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/uploads/products');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            
            $image->move($destinationPath, $filename);
            $validated['image_path'] = 'uploads/products/' . $filename;
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'تم إضافة المنتج بنجاح.');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('pages.admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255',
            'sku' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'sku')->ignore($product->id),
            ],
            'barcode' => 'nullable|string|max:255',
            'cost_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'minimum_quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'status' => 'sometimes|boolean',
        ]);

        $validated['status'] = $request->has('status');

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image_path && file_exists(public_path($product->image_path))) {
                @unlink(public_path($product->image_path));
            }

            $image = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('/uploads/products');
            
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            
            $image->move($destinationPath, $filename);
            $validated['image_path'] = 'uploads/products/' . $filename;
        }

        $product->update($validated);

        // Sync minimum_quantity to all warehouse stocks for this product
        \App\Models\WarehouseStock::where('product_id', $product->id)
            ->update(['minimum_quantity' => $validated['minimum_quantity']]);

        return redirect()->route('admin.products.index')
            ->with('success', 'تم تحديث بيانات المنتج بنجاح.');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        // Safety checks before deletion
        if ($product->saleItems()->exists()) {
            return redirect()->route('admin.products.index')
                ->with('error', 'لا يمكن حذف هذا المنتج لوجود عمليات بيع مرتبطة به. يمكنك تعطيل حالة المنتج بدلاً من ذلك.');
        }

        // Delete image if exists
        if ($product->image_path && file_exists(public_path($product->image_path))) {
            @unlink(public_path($product->image_path));
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'تم حذف المنتج بنجاح.');
    }

    /**
     * Toggle the status of the specified product.
     */
    public function toggleStatus(Product $product)
    {
        $product->update([
            'status' => !$product->status
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'تم تغيير حالة المنتج بنجاح.');
    }
}
