<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockAdjustment;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\WarehouseStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockAdjustmentController extends Controller
{
    /**
     * Display a listing of the stock adjustments.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $adjustments = StockAdjustment::with(['warehouse', 'product', 'user'])
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('type', 'like', "%{$search}%")
                      ->orWhere('notes', 'like', "%{$search}%")
                      ->orWhereHas('warehouse', function ($subQuery) use ($search) {
                          $subQuery->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('product', function ($subQuery) use ($search) {
                          $subQuery->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        if ($request->ajax()) {
            return view('pages.admin.stock-adjustments.partials.list', compact('adjustments', 'search'));
        }

        return view('pages.admin.stock-adjustments.index', compact('adjustments', 'search'));
    }

    /**
     * Display the specified stock adjustment.
     */
    public function show(StockAdjustment $stockAdjustment)
    {
        $stockAdjustment->load(['warehouse', 'product', 'user']);
        return view('pages.admin.stock-adjustments.show', compact('stockAdjustment'));
    }

    /**
     * Show the form for creating a new stock adjustment.
     */
    public function create()
    {
        $warehouses = Warehouse::where('status', true)->get();
        $products = Product::where('status', true)->get();

        return view('pages.admin.stock-adjustments.create', compact('warehouses', 'products'));
    }

    /**
     * Store a newly created stock adjustment in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'product_id' => 'required|exists:products,id',
            'type' => 'required|string|in:addition,subtraction,damage,loss,audit',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $adjustment = StockAdjustment::create([
                'warehouse_id' => $request->warehouse_id,
                'product_id' => $request->product_id,
                'user_id' => auth()->id() ?? 1, // Fallback if no auth
                'type' => $request->type,
                'quantity' => $request->quantity,
                'notes' => $request->notes,
            ]);

            // Adjust stock
            $stock = WarehouseStock::where('warehouse_id', $request->warehouse_id)
                ->where('product_id', $request->product_id)
                ->first();

            $changeQty = ($request->type === 'addition') ? $request->quantity : -$request->quantity;

            if ($stock) {
                $stock->increment('quantity', $changeQty);
            } else {
                WarehouseStock::create([
                    'warehouse_id' => $request->warehouse_id,
                    'product_id' => $request->product_id,
                    'quantity' => $changeQty,
                    'minimum_quantity' => 0,
                ]);
            }

            DB::commit();

            return redirect()->route('admin.stock-adjustments.index')
                ->with('success', 'تم تسجيل تسوية المخزون وتعديل الكميات بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء حفظ التسوية: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified stock adjustment from storage (reverse it).
     */
    public function destroy(StockAdjustment $stockAdjustment)
    {
        try {
            DB::beginTransaction();

            // Reverse adjustment qty in stock
            $stock = WarehouseStock::where('warehouse_id', $stockAdjustment->warehouse_id)
                ->where('product_id', $stockAdjustment->product_id)
                ->first();

            if ($stock) {
                // If it was addition, reverse by subtracting. If it was subtraction/damage/loss, reverse by adding.
                $reverseQty = ($stockAdjustment->type === 'addition') ? -$stockAdjustment->quantity : $stockAdjustment->quantity;
                $stock->increment('quantity', $reverseQty);
            }

            $stockAdjustment->delete();

            DB::commit();

            return redirect()->route('admin.stock-adjustments.index')
                ->with('success', 'تم حذف تسوية المخزون وإعادة الكميات السابقة بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.stock-adjustments.index')
                ->with('error', 'حدث خطأ أثناء حذف التسوية: ' . $e->getMessage());
        }
    }
}
