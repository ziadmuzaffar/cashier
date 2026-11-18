<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WarehouseController extends Controller
{
    /**
     * Display a listing of the warehouses.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $warehouses = Warehouse::with('branch')
            ->withCount(['stocks', 'sales'])
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        if ($request->ajax()) {
            return view('pages.admin.warehouses.partials.list', compact('warehouses', 'search'));
        }

        return view('pages.admin.warehouses.index', compact('warehouses', 'search'));
    }

    /**
     * Display the specified warehouse.
     */
    public function show(Warehouse $warehouse)
    {
        $warehouse->loadCount(['stocks', 'sales', 'stockAdjustments']);
        $warehouse->load('branch');
        
        // Fetch warehouse stocks with products
        $stocks = $warehouse->stocks()->with('product')->latest()->paginate(10);

        return view('pages.admin.warehouses.show', compact('warehouse', 'stocks'));
    }

    /**
     * Show the form for creating a new warehouse.
     */
    public function create()
    {
        $branches = Branch::where('status', true)->get();
        return view('pages.admin.warehouses.create', compact('branches'));
    }

    /**
     * Store a newly created warehouse in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:warehouses,code',
            'address' => 'nullable|string|max:255',
            'status' => 'sometimes|boolean',
        ]);

        $validated['status'] = $request->has('status');

        Warehouse::create($validated);

        return redirect()->route('admin.warehouses.index')
            ->with('success', 'تم إضافة المستودع بنجاح.');
    }

    /**
     * Show the form for editing the specified warehouse.
     */
    public function edit(Warehouse $warehouse)
    {
        $branches = Branch::where('status', true)->get();
        return view('pages.admin.warehouses.edit', compact('warehouse', 'branches'));
    }

    /**
     * Update the specified warehouse in storage.
     */
    public function update(Request $request, Warehouse $warehouse)
    {
        $validated = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'name' => 'required|string|max:255',
            'code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('warehouses', 'code')->ignore($warehouse->id),
            ],
            'address' => 'nullable|string|max:255',
            'status' => 'sometimes|boolean',
        ]);

        $validated['status'] = $request->has('status');

        $warehouse->update($validated);

        return redirect()->route('admin.warehouses.index')
            ->with('success', 'تم تحديث بيانات المستودع بنجاح.');
    }

    /**
     * Remove the specified warehouse from storage.
     */
    public function destroy(Warehouse $warehouse)
    {
        // Safety checks before deletion
        if ($warehouse->stocks()->where('quantity', '>', 0)->exists() ||
            $warehouse->sales()->exists() ||
            $warehouse->stockAdjustments()->exists()) {
            return redirect()->route('admin.warehouses.index')
                ->with('error', 'لا يمكن حذف هذا المستودع لوجود مخزون فعال، أو مبيعات، أو تسويات مخزنية مرتبطة به. يمكنك تعطيل حالة المستودع بدلاً من ذلك.');
        }

        $warehouse->delete();

        return redirect()->route('admin.warehouses.index')
            ->with('success', 'تم حذف المستودع بنجاح.');
    }

    /**
     * Toggle the status of the specified warehouse.
     */
    public function toggleStatus(Warehouse $warehouse)
    {
        $warehouse->update([
            'status' => !$warehouse->status
        ]);

        return redirect()->route('admin.warehouses.index')
            ->with('success', 'تم تغيير حالة المستودع بنجاح.');
    }
}
