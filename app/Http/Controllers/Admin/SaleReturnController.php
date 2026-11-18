<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SaleReturn;
use App\Models\SaleReturnItem;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\WarehouseStock;
use App\Models\Cashier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleReturnController extends Controller
{
    /**
     * Display a listing of the sale returns.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $returns = SaleReturn::with(['sale', 'cashier'])
            ->withCount('items')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('return_number', 'like', "%{$search}%")
                      ->orWhereHas('sale', function ($subQuery) use ($search) {
                          $subQuery->where('invoice_number', 'like', "%{$search}%");
                      })
                      ->orWhereHas('cashier', function ($subQuery) use ($search) {
                          $subQuery->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        if ($request->ajax()) {
            return view('pages.admin.sale-returns.partials.list', compact('returns', 'search'));
        }

        return view('pages.admin.sale-returns.index', compact('returns', 'search'));
    }

    /**
     * Display the specified sale return.
     */
    public function show(SaleReturn $saleReturn)
    {
        $saleReturn->load(['sale.branch', 'sale.warehouse', 'cashier', 'items.product']);
        return view('pages.admin.sale-returns.show', compact('saleReturn'));
    }

    /**
     * Show the form for creating a new sale return.
     */
    public function create(Request $request)
    {
        $sales = Sale::where('status', '!=', 'refunded')->get();
        $cashiers = Cashier::where('status', true)->get();

        $selectedSale = null;
        if ($request->has('sale_id')) {
            $selectedSale = Sale::with('items.product')->find($request->sale_id);
        }

        return view('pages.admin.sale-returns.create', compact('sales', 'cashiers', 'selectedSale'));
    }

    /**
     * Store a newly created sale return in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'cashier_id' => 'required|exists:cashiers,id',
            'return_number' => 'nullable|string|max:100|unique:sale_returns,return_number',
            'reason' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity_returned' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $sale = Sale::with('items')->findOrFail($request->sale_id);
            $returnNumber = $request->return_number ?: 'RET-' . time() . '-' . rand(1000, 9999);

            $subtotal = 0;
            $taxAmount = 0;
            $totalRefunded = 0;
            $itemsToReturn = [];

            foreach ($request->items as $itemInput) {
                $saleItem = $sale->items->where('product_id', $itemInput['product_id'])->first();

                if (!$saleItem) {
                    throw new \Exception("المنتج المختار غير موجود في الفاتورة الأصلية.");
                }

                if ($itemInput['quantity_returned'] > $saleItem->quantity) {
                    throw new \Exception("الكمية المرتجعة للمنتج ({$saleItem->product_name}) تتجاوز الكمية المباعة في الفاتورة.");
                }

                // Check if already returned before (or partial return)
                $alreadyReturned = SaleReturnItem::whereHas('saleReturn', function($q) use ($sale) {
                    $q->where('sale_id', $sale->id);
                })->where('product_id', $itemInput['product_id'])->sum('quantity_returned');

                if (($alreadyReturned + $itemInput['quantity_returned']) > $saleItem->quantity) {
                    throw new \Exception("الكمية المرتجعة الإجمالية تتجاوز الكمية المباعة في الفاتورة الأصلية.");
                }

                $itemSubtotal = $itemInput['quantity_returned'] * $saleItem->unit_price;
                $itemTax = ($itemSubtotal * $sale->tax_rate) / 100;
                $itemTotal = $itemSubtotal + $itemTax;

                $subtotal += $itemSubtotal;
                $taxAmount += $itemTax;
                $totalRefunded += $itemTotal;

                $itemsToReturn[] = [
                    'product_id' => $saleItem->product_id,
                    'quantity_returned' => $itemInput['quantity_returned'],
                    'unit_price' => $saleItem->unit_price,
                    'tax_amount' => $itemTax,
                    'total' => $itemTotal,
                ];
            }

            $saleReturn = SaleReturn::create([
                'sale_id' => $sale->id,
                'cashier_id' => $request->cashier_id,
                'return_number' => $returnNumber,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_refunded' => $totalRefunded,
                'reason' => $request->reason,
            ]);

            foreach ($itemsToReturn as $itemData) {
                $itemData['sale_return_id'] = $saleReturn->id;
                SaleReturnItem::create($itemData);

                // Increment stock back in warehouse
                $stock = WarehouseStock::where('warehouse_id', $sale->warehouse_id)
                    ->where('product_id', $itemData['product_id'])
                    ->first();

                if ($stock) {
                    $stock->increment('quantity', $itemData['quantity_returned']);
                } else {
                    WarehouseStock::create([
                        'warehouse_id' => $sale->warehouse_id,
                        'product_id' => $itemData['product_id'],
                        'quantity' => $itemData['quantity_returned'],
                        'minimum_quantity' => 0,
                    ]);
                }
            }

            // Check if sale is fully returned to change status
            $totalSaleItemsQty = $sale->items->sum('quantity');
            $totalReturnedQty = SaleReturnItem::whereHas('saleReturn', function($q) use ($sale) {
                $q->where('sale_id', $sale->id);
            })->sum('quantity_returned');

            if ($totalReturnedQty >= $totalSaleItemsQty) {
                $sale->update(['status' => 'refunded', 'refunded_at' => now()]);
            }

            DB::commit();

            return redirect()->route('admin.sale-returns.index')
                ->with('success', 'تم تسجيل مرتجع المبيعات بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء حفظ المرتجع: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified sale return from storage.
     */
    public function destroy(SaleReturn $saleReturn)
    {
        try {
            DB::beginTransaction();

            $sale = $saleReturn->sale;

            // Reverse stock changes
            foreach ($saleReturn->items as $item) {
                $stock = WarehouseStock::where('warehouse_id', $sale->warehouse_id)
                    ->where('product_id', $item->product_id)
                    ->first();

                if ($stock) {
                    $stock->decrement('quantity', $item->quantity_returned);
                }
            }

            // Restore sale status if it was refunded
            if ($sale->status === 'refunded') {
                $sale->update(['status' => 'completed', 'refunded_at' => null]);
            }

            $saleReturn->delete();

            DB::commit();

            return redirect()->route('admin.sale-returns.index')
                ->with('success', 'تم حذف فاتورة المرتجع بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.sale-returns.index')
                ->with('error', 'حدث خطأ أثناء حذف الفاتورة: ' . $e->getMessage());
        }
    }
}
