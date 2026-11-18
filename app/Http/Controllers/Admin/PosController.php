<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Branch;
use App\Models\Warehouse;
use App\Models\Cashier;
use App\Models\Category;
use App\Models\Product;
use App\Models\WarehouseStock;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    /**
     * Display the POS screen.
     */
    public function index()
    {
        $branches = Branch::where('status', true)->get();
        $warehouses = Warehouse::where('status', true)->get();
        $cashiers = Cashier::where('status', true)->get();
        $categories = Category::all();

        // Load all active products with their current warehouse stocks
        $products = Product::where('status', true)
            ->with(['category', 'stocks'])
            ->get();

        $customers = Customer::where('status', true)->get();

        return view('pages.admin.pos.index', compact('branches', 'warehouses', 'cashiers', 'categories', 'products', 'customers'));
    }

    /**
     * Store a newly created sale from POS (AJAX).
     */
    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'cashier_id' => 'required|exists:cashiers,id',
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method' => 'required|string|in:cash,card,split,debt',
            'discount_amount' => 'required|numeric|min:0',
            'discount_type' => 'required|string|in:fixed,percent',
            'amount_paid' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $invoiceNumber = 'INV-POS-' . time() . '-' . rand(1000, 9999);

            $subtotal = 0;
            $itemsData = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                // Check stock levels first
                $stock = WarehouseStock::where('warehouse_id', $request->warehouse_id)
                    ->where('product_id', $product->id)
                    ->first();

                if (!$stock || $stock->quantity < $item['quantity']) {
                    $available = $stock ? $stock->quantity : 0;
                    throw new \Exception("عذراً، المخزون غير كافٍ للمنتج ({$product->name}). الكمية المتوفرة: {$available} وحدة.");
                }

                $itemSubtotal = $item['quantity'] * $item['unit_price'];
                $subtotal += $itemSubtotal;

                $itemsData[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'cost_price' => $product->cost_price ?: 0,
                    'tax_amount' => 0, // Calculated proportionally
                    'total' => $itemSubtotal,
                ];
            }

            // Calculations
            $discount = 0;
            if ($request->discount_type === 'percent') {
                $discount = ($subtotal * $request->discount_amount) / 100;
            } else {
                $discount = $request->discount_amount;
            }
            $discount = min($discount, $subtotal);

            $setting = \App\Models\Setting::first();
            $taxRate = $setting ? (float) $setting->tax_rate : 15.00;
            $taxableAmount = $subtotal - $discount;
            $taxAmount = ($taxableAmount * $taxRate) / 100;
            $totalAmount = $taxableAmount + $taxAmount;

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

            $changeAmount = max(0.00, $request->amount_paid - $totalAmount);

            // Create Sale record
            $sale = Sale::create([
                'branch_id' => $request->branch_id,
                'warehouse_id' => $request->warehouse_id,
                'cashier_id' => $request->cashier_id,
                'customer_id' => $request->customer_id,
                'invoice_number' => $invoiceNumber,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'discount_type' => 'fixed', // Convert all discount views to absolute fixed internally
                'tax_rate' => $taxRate,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'payment_status' => $paymentStatus,
                'amount_paid' => $request->amount_paid,
                'change_amount' => $changeAmount,
                'status' => 'completed',
            ]);

            // Save items & update stock
            $lowStockAlerts = [];
            foreach ($itemsData as $itemData) {
                $itemData['tax_amount'] = ($itemData['total'] * $taxRate) / 100;
                $itemData['sale_id'] = $sale->id;

                SaleItem::create($itemData);

                // Deduct stock
                $stock = WarehouseStock::where('warehouse_id', $request->warehouse_id)
                    ->where('product_id', $itemData['product_id'])
                    ->first();
                $stock->decrement('quantity', $itemData['quantity']);

                $freshStock = $stock->fresh();
                if ($freshStock && $freshStock->quantity <= $freshStock->minimum_quantity) {
                    $lowStockAlerts[] = [
                        'name' => $itemData['product_name'],
                        'quantity' => $freshStock->quantity,
                        'minimum_quantity' => $freshStock->minimum_quantity,
                    ];
                }
            }

            DB::commit();
 
            // Load relations for receipt
            $sale->load(['branch', 'warehouse', 'cashier', 'items.product']);

            return response()->json([
                'success' => true,
                'message' => 'تم حفظ المبيعات بنجاح.',
                'sale' => $sale,
                'low_stock_alerts' => $lowStockAlerts,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'فشلت العملية: ' . $e->getMessage(),
            ], 422);
        }
    }
}
