<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\WarehouseStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the purchases.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $purchases = Purchase::with(['supplier', 'warehouse', 'user'])
            ->withCount('items')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('purchase_number', 'like', "%{$search}%")
                      ->orWhereHas('supplier', function ($subQuery) use ($search) {
                          $subQuery->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('warehouse', function ($subQuery) use ($search) {
                          $subQuery->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        if ($request->ajax()) {
            return view('pages.admin.purchases.partials.list', compact('purchases', 'search'));
        }

        return view('pages.admin.purchases.index', compact('purchases', 'search'));
    }

    /**
     * Display the specified purchase.
     */
    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'warehouse', 'user', 'items.product']);
        return view('pages.admin.purchases.show', compact('purchase'));
    }

    /**
     * Show the form for creating a new purchase.
     */
    public function create()
    {
        $suppliers = Supplier::all()->map(function ($supplier) {
            $supplier->debt = $supplier->purchases()
                ->where('status', 'completed')
                ->sum('total_amount') - $supplier->purchases()
                ->where('status', 'completed')
                ->sum('amount_paid');
            return $supplier;
        });
        $warehouses = Warehouse::where('status', true)->get();
        $products = Product::where('status', true)->get();

        return view('pages.admin.purchases.create', compact('suppliers', 'warehouses', 'products'));
    }

    /**
     * Store a newly created purchase in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'purchase_number' => 'nullable|string|max:100|unique:purchases,purchase_number',
            'status' => 'required|string|in:pending,completed',
            'payment_status' => 'required|string|in:paid,unpaid,partial',
            'amount_paid' => 'nullable|required_if:payment_status,partial|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_cost_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $purchaseNumber = $request->purchase_number ?: 'PUR-' . time() . '-' . rand(1000, 9999);

            $subtotal = 0;
            $itemsData = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $itemSubtotal = $item['quantity'] * $item['unit_cost_price'];
                $subtotal += $itemSubtotal;

                $itemsData[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $item['quantity'],
                    'unit_cost_price' => $item['unit_cost_price'],
                    'tax_amount' => 0, // Calculated below proportional to tax
                    'total' => $itemSubtotal,
                ];
            }

            // Retrieve dynamic tax rate from settings
            $setting = \App\Models\Setting::first();
            $taxRate = $setting ? (float) $setting->tax_rate : 15.00;
            $taxAmount = ($subtotal * $taxRate) / 100;
            $totalAmount = $subtotal + $taxAmount;

            $amountPaid = 0.00;
            if ($request->payment_status === 'paid') {
                $amountPaid = $totalAmount;
            } elseif ($request->payment_status === 'partial') {
                $amountPaid = floatval($request->amount_paid);
            }

            $purchase = Purchase::create([
                'supplier_id' => $request->supplier_id,
                'warehouse_id' => $request->warehouse_id,
                'purchase_number' => $purchaseNumber,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'amount_paid' => $amountPaid,
                'status' => $request->status,
                'payment_status' => $request->payment_status,
                'user_id' => auth()->id(),
            ]);

            foreach ($itemsData as $itemData) {
                $itemData['tax_amount'] = ($itemData['total'] * $taxRate) / 100;
                $itemData['total'] = $itemData['total'] + $itemData['tax_amount'];
                $itemData['purchase_id'] = $purchase->id;

                PurchaseItem::create($itemData);

                // Increment stock if purchase is completed
                if ($request->status === 'completed') {
                    $stock = WarehouseStock::where('warehouse_id', $request->warehouse_id)
                        ->where('product_id', $itemData['product_id'])
                        ->first();

                    if ($stock) {
                        $stock->increment('quantity', $itemData['quantity']);
                    } else {
                        WarehouseStock::create([
                            'warehouse_id' => $request->warehouse_id,
                            'product_id' => $itemData['product_id'],
                            'quantity' => $itemData['quantity'],
                            'minimum_quantity' => 0,
                        ]);
                    }

                    // Also update product cost price dynamically based on latest purchase
                    $product = Product::find($itemData['product_id']);
                    if ($product) {
                        $product->update([
                            'cost_price' => $itemData['unit_cost_price']
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.purchases.index')
                ->with('success', 'تم تسجيل فاتورة الشراء بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء حفظ فاتورة الشراء: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified purchase from storage.
     */
    public function destroy(Purchase $purchase)
    {
        try {
            DB::beginTransaction();

            // Reverse stock changes if purchase was completed
            if ($purchase->status === 'completed') {
                foreach ($purchase->items as $item) {
                    $stock = WarehouseStock::where('warehouse_id', $purchase->warehouse_id)
                        ->where('product_id', $item->product_id)
                        ->first();

                    if ($stock) {
                        $stock->decrement('quantity', $item->quantity);
                    }
                }
            }

            $purchase->delete();

            DB::commit();

            return redirect()->route('admin.purchases.index')
                ->with('success', 'تم حذف فاتورة الشراء بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.purchases.index')
                ->with('error', 'حدث خطأ أثناء حذف الفاتورة: ' . $e->getMessage());
        }
    }
}
