<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Branch;
use App\Models\Warehouse;
use App\Models\Category;
use App\Models\Product;
use App\Models\WarehouseStock;
use App\Models\Customer;
use App\Models\RegisterShift;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    /**
     * Display the POS screen for cashier.
     */
    public function index()
    {
        $cashier = Auth::guard('cashier')->user();

        // Check if there is an active open shift
        $openShift = RegisterShift::where('cashier_id', $cashier->id)
            ->where('status', 'open')
            ->first();

        if (!$openShift) {
            return redirect()->route('cashier.dashboard')
                ->with('error', 'يجب فتح وردية صندوق أولاً قبل البدء بعمليات البيع.');
        }

        $branch = Branch::findOrFail($cashier->branch_id);
        
        // Only active warehouses belonging to the cashier's branch
        $warehouses = Warehouse::where('branch_id', $cashier->branch_id)
            ->where('status', true)
            ->get();

        $categories = Category::all();

        // Load all active products with their current warehouse stocks
        $products = Product::where('status', true)
            ->with(['category', 'stocks'])
            ->get();

        $customers = Customer::where('status', true)->get();
        $system_setting = Setting::first() ?: (object)[
            'company_name' => 'نظام الكاشير الذكي',
            'currency' => 'YER',
            'tax_rate' => 15.00
        ];

        return view('pages.cashier.pos.index', compact('branch', 'warehouses', 'cashier', 'categories', 'products', 'customers', 'system_setting'));
    }

    /**
     * Store a newly created sale from cashier POS (AJAX).
     */
    public function store(Request $request)
    {
        $cashier = Auth::guard('cashier')->user();
        $branchId = $cashier->branch_id;

        // Verify shift is open
        $openShift = RegisterShift::where('cashier_id', $cashier->id)
            ->where('status', 'open')
            ->first();

        if (!$openShift) {
            return response()->json([
                'success' => false,
                'message' => 'عذراً، يجب فتح وردية صندوق نشطة قبل إتمام عملية البيع.',
            ], 422);
        }

        $request->validate([
            'warehouse_id' => [
                'required',
                'exists:warehouses,id',
                function ($attribute, $value, $fail) use ($branchId) {
                    $warehouse = Warehouse::find($value);
                    if ($warehouse && $warehouse->branch_id != $branchId) {
                        $fail('المستودع المحدد لا يتبع لفرع الصراف الحالي.');
                    }
                }
            ],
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

            $setting = Setting::first();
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

            // Fix the undefined changeAmount variable bug
            $changeAmount = max(0.00, $request->amount_paid - $totalAmount);

            // Create Sale record
            $sale = Sale::create([
                'branch_id' => $branchId,
                'warehouse_id' => $request->warehouse_id,
                'cashier_id' => $cashier->id,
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
            foreach ($itemsData as $itemData) {
                $itemData['tax_amount'] = ($itemData['total'] * $taxRate) / 100;
                $itemData['sale_id'] = $sale->id;

                SaleItem::create($itemData);

                // Deduct stock
                $stock = WarehouseStock::where('warehouse_id', $request->warehouse_id)
                    ->where('product_id', $itemData['product_id'])
                    ->first();
                if ($stock) {
                    $stock->decrement('quantity', $itemData['quantity']);
                }
            }

            DB::commit();

            // Load relations for receipt
            $sale->load(['branch', 'warehouse', 'cashier', 'items.product']);

            return response()->json([
                'success' => true,
                'message' => 'تم حفظ المبيعات بنجاح.',
                'sale' => $sale,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'فشلت العملية: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Store a new customer quickly from POS screen (AJAX).
     */
    public function quickStoreCustomer(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20|unique:customers,phone',
        ]);

        try {
            $customer = Customer::create([
                'name' => $validated['name'],
                'phone' => $validated['phone'] ?? null,
                'status' => true,
            ]);

            return response()->json([
                'success' => true,
                'customer' => $customer,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشلت العملية: ' . $e->getMessage(),
            ], 422);
        }
    }
}

