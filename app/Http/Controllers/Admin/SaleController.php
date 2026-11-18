<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Branch;
use App\Models\Warehouse;
use App\Models\Cashier;
use App\Models\Product;
use App\Models\WarehouseStock;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Display a listing of the sales.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $sales = Sale::with(['branch', 'warehouse', 'cashier', 'customer'])
            ->withCount('items')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('invoice_number', 'like', "%{$search}%")
                      ->orWhereHas('branch', function ($subQuery) use ($search) {
                          $subQuery->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('cashier', function ($subQuery) use ($search) {
                          $subQuery->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('customer', function ($subQuery) use ($search) {
                          $subQuery->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        if ($request->ajax()) {
            return view('pages.admin.sales.partials.list', compact('sales', 'search'));
        }

        return view('pages.admin.sales.index', compact('sales', 'search'));
    }

    /**
     * Display the specified sale.
     */
    public function show(Sale $sale)
    {
        $sale->load(['branch', 'warehouse', 'cashier', 'customer', 'items.product']);

        return view('pages.admin.sales.show', compact('sale'));
    }

    /**
     * Show the form for creating a new sale.
     */
    public function create()
    {
        $branches = Branch::where('status', true)->get();
        $warehouses = Warehouse::where('status', true)->get();
        $cashiers = Cashier::where('status', true)->get();
        $products = Product::where('status', true)->get();
        $customers = Customer::where('status', true)->get();

        return view('pages.admin.sales.create', compact('branches', 'warehouses', 'cashiers', 'products', 'customers'));
    }

    /**
     * Store a newly created sale in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'cashier_id' => 'required|exists:cashiers,id',
            'customer_id' => 'nullable|exists:customers,id',
            'invoice_number' => 'nullable|string|max:100|unique:sales,invoice_number',
            'payment_method' => 'required|string|in:cash,card,split,debt',
            'discount_amount' => 'required|numeric|min:0',
            'discount_type' => 'required|string|in:fixed,percent',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'amount_paid' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $invoiceNumber = $request->invoice_number ?: 'INV-' . time() . '-' . rand(1000, 9999);

            // Calculate Totals based on items
            $subtotal = 0;
            $itemsData = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $itemSubtotal = $item['quantity'] * $item['unit_price'];
                $subtotal += $itemSubtotal;

                $itemsData[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'cost_price' => $product->cost_price ?: 0,
                    'tax_amount' => 0, // Calculated below if needed
                    'total' => $itemSubtotal,
                ];
            }

            // Discount calculation
            $discount = 0;
            if ($request->discount_type === 'percent') {
                $discount = ($subtotal * $request->discount_amount) / 100;
            } else {
                $discount = $request->discount_amount;
            }
            $discount = min($discount, $subtotal); // discount cannot exceed subtotal

            $taxableAmount = $subtotal - $discount;
            $taxAmount = ($taxableAmount * $request->tax_rate) / 100;
            $totalAmount = $taxableAmount + $taxAmount;

            $changeAmount = max(0, $request->amount_paid - $totalAmount);

            $paymentStatus = 'paid';
            if ($request->payment_method === 'debt' || $request->payment_method === 'split') {
                if ($request->amount_paid >= $totalAmount) {
                    $paymentStatus = 'paid';
                } elseif ($request->amount_paid > 0) {
                    $paymentStatus = 'partial';
                } else {
                    $paymentStatus = 'unpaid';
                }
            } else {
                $paymentStatus = 'paid';
            }

            // Create Sale record
            $sale = Sale::create([
                'branch_id' => $request->branch_id,
                'warehouse_id' => $request->warehouse_id,
                'cashier_id' => $request->cashier_id,
                'customer_id' => $request->customer_id,
                'invoice_number' => $invoiceNumber,
                'subtotal' => $subtotal,
                'discount_amount' => $request->discount_amount,
                'discount_type' => $request->discount_type,
                'tax_rate' => $request->tax_rate,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'payment_status' => $paymentStatus,
                'amount_paid' => $request->amount_paid,
                'change_amount' => $changeAmount,
                'status' => 'completed',
            ]);

            // Save SaleItems and adjust stock
            foreach ($itemsData as $itemData) {
                // Calculate item-level tax proportionally if needed, or set to 0.00
                $itemData['tax_amount'] = ($itemData['total'] * $request->tax_rate) / 100;
                $itemData['sale_id'] = $sale->id;

                SaleItem::create($itemData);

                // Deduct stock
                $stock = WarehouseStock::where('warehouse_id', $request->warehouse_id)
                    ->where('product_id', $itemData['product_id'])
                    ->first();

                if ($stock) {
                    $stock->decrement('quantity', $itemData['quantity']);
                } else {
                    WarehouseStock::create([
                        'warehouse_id' => $request->warehouse_id,
                        'product_id' => $itemData['product_id'],
                        'quantity' => -$itemData['quantity'],
                        'minimum_quantity' => 0,
                    ]);
                }
            }

            // Check if any product's stock is low
            $lowStockWarning = '';
            foreach ($itemsData as $itemData) {
                $stock = WarehouseStock::where('warehouse_id', $request->warehouse_id)
                    ->where('product_id', $itemData['product_id'])
                    ->first();
                if ($stock && $stock->quantity <= $stock->minimum_quantity) {
                    $lowStockWarning .= " - {$itemData['product_name']} (المتبقي: {$stock->quantity} وحدة)\n";
                }
            }

            DB::commit();

            $msg = 'تم إضافة الفاتورة بنجاح.';
            if ($lowStockWarning !== '') {
                $msg .= ' تنبيه: المنتجات التالية قريبة من النفاد أو نفدت: ' . str_replace("\n", ' ', $lowStockWarning);
            }

            return redirect()->route('admin.sales.index')
                ->with('success', $msg);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء حفظ الفاتورة: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified sale.
     */
    public function edit(Sale $sale)
    {
        $sale->load('items');
        $branches = Branch::where('status', true)->get();
        $warehouses = Warehouse::where('status', true)->get();
        $cashiers = Cashier::where('status', true)->get();
        $products = Product::where('status', true)->get();

        return view('pages.admin.sales.edit', compact('sale', 'branches', 'warehouses', 'cashiers', 'products'));
    }

    /**
     * Update the specified sale in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'cashier_id' => 'required|exists:cashiers,id',
            'invoice_number' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('sales', 'invoice_number')->ignore($sale->id),
            ],
            'payment_method' => 'required|string|in:cash,card,split',
            'discount_amount' => 'required|numeric|min:0',
            'discount_type' => 'required|string|in:fixed,percent',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'amount_paid' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Reverse existing stocks before applying new ones (only if completed status)
            if ($sale->status === 'completed') {
                foreach ($sale->items as $oldItem) {
                    $stock = WarehouseStock::where('warehouse_id', $sale->warehouse_id)
                        ->where('product_id', $oldItem->product_id)
                        ->first();
                    if ($stock) {
                        $stock->increment('quantity', $oldItem->quantity);
                    }
                }
            }

            // Remove old items (they will be recreated)
            $sale->items()->delete();

            // Re-calculate totals
            $subtotal = 0;
            $itemsData = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $itemSubtotal = $item['quantity'] * $item['unit_price'];
                $subtotal += $itemSubtotal;

                $itemsData[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'cost_price' => $product->cost_price ?: 0,
                    'tax_amount' => 0,
                    'total' => $itemSubtotal,
                ];
            }

            // Discount calculation
            $discount = 0;
            if ($request->discount_type === 'percent') {
                $discount = ($subtotal * $request->discount_amount) / 100;
            } else {
                $discount = $request->discount_amount;
            }
            $discount = min($discount, $subtotal);

            $taxableAmount = $subtotal - $discount;
            $taxAmount = ($taxableAmount * $request->tax_rate) / 100;
            $totalAmount = $taxableAmount + $taxAmount;

            $changeAmount = max(0, $request->amount_paid - $totalAmount);

            // Update Sale
            $sale->update([
                'branch_id' => $request->branch_id,
                'warehouse_id' => $request->warehouse_id,
                'cashier_id' => $request->cashier_id,
                'invoice_number' => $request->invoice_number ?: $sale->invoice_number,
                'subtotal' => $subtotal,
                'discount_amount' => $request->discount_amount,
                'discount_type' => $request->discount_type,
                'tax_rate' => $request->tax_rate,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'amount_paid' => $request->amount_paid,
                'change_amount' => $changeAmount,
            ]);

            // Save new items and deduct stocks
            foreach ($itemsData as $itemData) {
                $itemData['tax_amount'] = ($itemData['total'] * $request->tax_rate) / 100;
                $itemData['sale_id'] = $sale->id;

                SaleItem::create($itemData);

                // Deduct stock (if status remains completed)
                if ($sale->status === 'completed') {
                    $stock = WarehouseStock::where('warehouse_id', $request->warehouse_id)
                        ->where('product_id', $itemData['product_id'])
                        ->first();
                    if ($stock) {
                        $stock->decrement('quantity', $itemData['quantity']);
                    } else {
                        WarehouseStock::create([
                            'warehouse_id' => $request->warehouse_id,
                            'product_id' => $itemData['product_id'],
                            'quantity' => -$itemData['quantity'],
                            'minimum_quantity' => 0,
                        ]);
                    }
                }
            }

            // Check if any product's stock is low
            $lowStockWarning = '';
            foreach ($itemsData as $itemData) {
                $stock = WarehouseStock::where('warehouse_id', $request->warehouse_id)
                    ->where('product_id', $itemData['product_id'])
                    ->first();
                if ($stock && $stock->quantity <= $stock->minimum_quantity) {
                    $lowStockWarning .= " - {$itemData['product_name']} (المتبقي: {$stock->quantity} وحدة)\n";
                }
            }

            DB::commit();

            $msg = 'تم تحديث بيانات الفاتورة بنجاح.';
            if ($lowStockWarning !== '') {
                $msg .= ' تنبيه: المنتجات التالية قريبة من النفاد أو نفدت: ' . str_replace("\n", ' ', $lowStockWarning);
            }

            return redirect()->route('admin.sales.index')
                ->with('success', $msg);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء تحديث الفاتورة: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified sale from storage.
     */
    public function destroy(Sale $sale)
    {
        try {
            DB::beginTransaction();

            // Return items back to stock if it wasn't already refunded
            if ($sale->status === 'completed') {
                foreach ($sale->items as $item) {
                    $stock = WarehouseStock::where('warehouse_id', $sale->warehouse_id)
                        ->where('product_id', $item->product_id)
                        ->first();
                    if ($stock) {
                        $stock->increment('quantity', $item->quantity);
                    }
                }
            }

            $sale->delete(); // Cascading delete will remove SaleItems

            DB::commit();

            return redirect()->route('admin.sales.index')
                ->with('success', 'تم حذف الفاتورة بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.sales.index')
                ->with('error', 'حدث خطأ أثناء حذف الفاتورة: ' . $e->getMessage());
        }
    }

    /**
     * Toggle the status of the specified sale (completed / refunded).
     */
    public function toggleStatus(Sale $sale)
    {
        try {
            DB::beginTransaction();

            $newStatus = $sale->status === 'completed' ? 'refunded' : 'completed';
            $refundedAt = $newStatus === 'refunded' ? now() : null;

            // Adjust stock based on status switch
            foreach ($sale->items as $item) {
                $stock = WarehouseStock::where('warehouse_id', $sale->warehouse_id)
                    ->where('product_id', $item->product_id)
                    ->first();

                if ($stock) {
                    if ($newStatus === 'refunded') {
                        // Returning item to warehouse stock
                        $stock->increment('quantity', $item->quantity);
                    } else {
                        // Deducting item from warehouse stock again
                        $stock->decrement('quantity', $item->quantity);
                    }
                }
            }

            $sale->update([
                'status' => $newStatus,
                'refunded_at' => $refundedAt,
            ]);

            DB::commit();

            return redirect()->route('admin.sales.index')
                ->with('success', 'تم تغيير حالة الفاتورة بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.sales.index')
                ->with('error', 'حدث خطأ أثناء تغيير حالة الفاتورة: ' . $e->getMessage());
        }
    }
}
