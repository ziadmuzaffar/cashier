<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryAudit;
use App\Models\InventoryAuditItem;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\WarehouseStock;
use App\Models\StockAdjustment;
use App\Models\PurchaseItem;
use App\Models\SaleItem;
use App\Models\SaleReturnItem;
use App\Models\StockTransferItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    /**
     * Display the inventory dashboard, report, and list of audits.
     */
    public function index(Request $request)
    {
        $warehouses = Warehouse::where('status', true)->get();
        
        $warehouseId = $request->input('warehouse_id');
        $period = $request->input('period', 'today'); // today, week, month, year, custom
        $startDateInput = $request->input('start_date');
        $endDateInput = $request->input('end_date');

        // Calculate date range based on period
        $startDate = Carbon::today();
        $endDate = Carbon::today()->endOfDay();

        switch ($period) {
            case 'week':
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
                break;
            case 'month':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;
            case 'year':
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
                break;
            case 'custom':
                if ($startDateInput && $endDateInput) {
                    $startDate = Carbon::parse($startDateInput)->startOfDay();
                    $endDate = Carbon::parse($endDateInput)->endOfDay();
                } else {
                    $startDate = Carbon::now()->startOfMonth();
                    $endDate = Carbon::now()->endOfMonth();
                }
                break;
            case 'today':
            default:
                $startDate = Carbon::today()->startOfDay();
                $endDate = Carbon::today()->endOfDay();
                break;
        }

        // 1. Current stock metrics
        $stockQuery = WarehouseStock::join('products', 'warehouse_stocks.product_id', '=', 'products.id')
            ->where('products.status', true);
        if ($warehouseId) {
            $stockQuery->where('warehouse_stocks.warehouse_id', $warehouseId);
        }

        $totalUniqueProducts = (clone $stockQuery)->distinct('warehouse_stocks.product_id')->count('warehouse_stocks.product_id');
        $totalCurrentUnits = (clone $stockQuery)->sum('warehouse_stocks.quantity');
        
        // Sum using raw DB for performance
        $totalCostValue = (clone $stockQuery)->sum(DB::raw('warehouse_stocks.quantity * products.cost_price'));
        $totalSellingValue = (clone $stockQuery)->sum(DB::raw('warehouse_stocks.quantity * products.selling_price'));
        $expectedProfit = $totalSellingValue - $totalCostValue;

        // Low stock count
        $lowStockCount = (clone $stockQuery)->whereRaw('warehouse_stocks.quantity <= warehouse_stocks.minimum_quantity')->count();

        // 2. Stock activity summary during the selected period
        // Purchases
        $purchasesQuery = PurchaseItem::join('purchases', 'purchase_items.purchase_id', '=', 'purchases.id')
            ->whereBetween('purchases.created_at', [$startDate, $endDate]);
        if ($warehouseId) {
            $purchasesQuery->where('purchases.warehouse_id', $warehouseId);
        }
        $totalPurchasedQty = $purchasesQuery->sum('purchase_items.quantity');
        $totalPurchasedVal = $purchasesQuery->sum(DB::raw('purchase_items.quantity * purchase_items.unit_cost_price'));

        // Sales
        $salesQuery = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.status', '!=', 'refunded')
            ->whereBetween('sales.created_at', [$startDate, $endDate]);
        if ($warehouseId) {
            $salesQuery->where('sales.warehouse_id', $warehouseId);
        }
        $totalSoldQty = $salesQuery->sum('sale_items.quantity');
        $totalSoldVal = $salesQuery->sum(DB::raw('sale_items.quantity * sale_items.unit_price'));

        // Returns
        $returnsQuery = SaleReturnItem::join('sale_returns', 'sale_return_items.sale_return_id', '=', 'sale_returns.id')
            ->join('sales', 'sale_returns.sale_id', '=', 'sales.id')
            ->whereBetween('sale_returns.created_at', [$startDate, $endDate]);
        if ($warehouseId) {
            $returnsQuery->where('sales.warehouse_id', $warehouseId);
        }
        $totalReturnedQty = $returnsQuery->sum('sale_return_items.quantity_returned');
        $totalReturnedVal = $returnsQuery->sum(DB::raw('sale_return_items.quantity_returned * sale_return_items.unit_price'));

        // Adjustments
        $adjustQuery = StockAdjustment::whereBetween('created_at', [$startDate, $endDate]);
        if ($warehouseId) {
            $adjustQuery->where('warehouse_id', $warehouseId);
        }
        $totalAdjustedAdd = (clone $adjustQuery)->where('type', 'addition')->sum('quantity');
        $totalAdjustedSub = (clone $adjustQuery)->whereIn('type', ['subtraction', 'damage', 'loss', 'audit'])->sum('quantity');

        // Transfers In
        $transfersInQuery = StockTransferItem::join('stock_transfers', 'stock_transfer_items.stock_transfer_id', '=', 'stock_transfers.id')
            ->where('stock_transfers.status', 'completed')
            ->whereBetween('stock_transfers.created_at', [$startDate, $endDate]);
        if ($warehouseId) {
            $transfersInQuery->where('stock_transfers.to_warehouse_id', $warehouseId);
        }
        $totalTransfersInQty = $transfersInQuery->sum('stock_transfer_items.quantity');

        // Transfers Out
        $transfersOutQuery = StockTransferItem::join('stock_transfers', 'stock_transfer_items.stock_transfer_id', '=', 'stock_transfers.id')
            ->where('stock_transfers.status', 'completed')
            ->whereBetween('stock_transfers.created_at', [$startDate, $endDate]);
        if ($warehouseId) {
            $transfersOutQuery->where('stock_transfers.from_warehouse_id', $warehouseId);
        }
        $totalTransfersOutQty = $transfersOutQuery->sum('stock_transfer_items.quantity');

        // 3. Completed Inventory Audits List
        $auditsQuery = InventoryAudit::with(['warehouse', 'user'])
            ->whereBetween('audit_date', [$startDate->toDateString(), $endDate->toDateString()]);
        if ($warehouseId) {
            $auditsQuery->where('warehouse_id', $warehouseId);
        }
        $completedAudits = $auditsQuery->latest()->get();

        // 4. Products stock levels list
        $productsStockQuery = WarehouseStock::with(['product.category', 'warehouse'])
            ->join('products', 'warehouse_stocks.product_id', '=', 'products.id')
            ->select('warehouse_stocks.*')
            ->where('products.status', true);
        if ($warehouseId) {
            $productsStockQuery->where('warehouse_stocks.warehouse_id', $warehouseId);
        }
        $productsStock = $productsStockQuery->get();

        return view('pages.admin.inventory.index', compact(
            'warehouses', 'warehouseId', 'period', 'startDateInput', 'endDateInput',
            'startDate', 'endDate', 'totalUniqueProducts', 'totalCurrentUnits',
            'totalCostValue', 'totalSellingValue', 'expectedProfit', 'lowStockCount',
            'totalPurchasedQty', 'totalPurchasedVal', 'totalSoldQty', 'totalSoldVal',
            'totalReturnedQty', 'totalReturnedVal', 'totalAdjustedAdd', 'totalAdjustedSub',
            'totalTransfersInQty', 'totalTransfersOutQty', 'completedAudits', 'productsStock'
        ));
    }

    /**
     * Show the form to start a new physical inventory audit.
     */
    public function create(Request $request)
    {
        $warehouses = Warehouse::where('status', true)->get();
        $warehouseId = $request->input('warehouse_id');
        
        $products = [];
        if ($warehouseId) {
            $products = Product::where('status', true)
                ->with(['warehouseStocks' => function ($q) use ($warehouseId) {
                    $q->where('warehouse_id', $warehouseId);
                }])
                ->get();
        }

        return view('pages.admin.inventory.create', compact('warehouses', 'warehouseId', 'products'));
    }

    /**
     * Store a newly created inventory audit and reconcile stock levels.
     */
    public function store(Request $request)
    {
        $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'audit_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
            'counts' => 'required|array|min:1',
            'counts.*.product_id' => 'required|exists:products,id',
            'counts.*.physical_qty' => 'required|integer|min:0',
            'counts.*.notes' => 'nullable|string|max:250',
        ]);

        try {
            DB::beginTransaction();

            $audit = InventoryAudit::create([
                'warehouse_id' => $request->warehouse_id,
                'user_id' => auth()->id() ?? 1,
                'status' => 'completed',
                'audit_date' => $request->audit_date,
                'notes' => $request->notes,
                'total_items_counted' => 0,
                'total_discrepancy_qty' => 0,
                'total_discrepancy_value' => 0,
            ]);

            $totalItemsCounted = 0;
            $totalDiscrepancyQty = 0;
            $totalDiscrepancyValue = 0;

            foreach ($request->counts as $countData) {
                $productId = $countData['product_id'];
                $physicalQty = (int)$countData['physical_qty'];
                $itemNotes = $countData['notes'] ?? null;

                $product = Product::findOrFail($productId);
                $stock = WarehouseStock::where('warehouse_id', $request->warehouse_id)
                    ->where('product_id', $productId)
                    ->first();

                $bookQty = $stock ? $stock->quantity : 0;
                $discrepancy = $physicalQty - $bookQty;
                $costPrice = $product->cost_price ?? 0;

                // Create the audit item detail
                InventoryAuditItem::create([
                    'inventory_audit_id' => $audit->id,
                    'product_id' => $productId,
                    'book_quantity' => $bookQty,
                    'physical_quantity' => $physicalQty,
                    'discrepancy' => $discrepancy,
                    'cost_price' => $costPrice,
                    'notes' => $itemNotes,
                ]);

                $totalItemsCounted++;

                // If there's a discrepancy, perform adjustments
                if ($discrepancy !== 0) {
                    $totalDiscrepancyQty += $discrepancy;
                    $totalDiscrepancyValue += ($discrepancy * $costPrice);

                    // Adjust the warehouse stock level
                    if ($stock) {
                        $stock->quantity = $physicalQty;
                        $stock->save();
                    } else {
                        WarehouseStock::create([
                            'warehouse_id' => $request->warehouse_id,
                            'product_id' => $productId,
                            'quantity' => $physicalQty,
                            'minimum_quantity' => 0,
                        ]);
                    }

                    // Log a StockAdjustment for consistency and tracing
                    StockAdjustment::create([
                        'warehouse_id' => $request->warehouse_id,
                        'product_id' => $productId,
                        'user_id' => auth()->id() ?? 1,
                        'type' => $discrepancy > 0 ? 'addition' : 'subtraction',
                        'quantity' => abs($discrepancy),
                        'notes' => "تسوية جرد تلقائي للجلسة رقم #{$audit->id}." . ($itemNotes ? " ملاحظة الصنف: {$itemNotes}" : ""),
                    ]);
                }
            }

            // Update main audit aggregates
            $audit->update([
                'total_items_counted' => $totalItemsCounted,
                'total_discrepancy_qty' => $totalDiscrepancyQty,
                'total_discrepancy_value' => $totalDiscrepancyValue,
            ]);

            DB::commit();

            return redirect()->route('admin.inventory.show', $audit->id)
                ->with('success', 'تم تسجيل جلسة الجرد وتعديل تسويات كميات المستودع بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء حفظ جلسة الجرد: ' . $e->getMessage());
        }
    }

    /**
     * Display details of a specific inventory audit session.
     */
    public function show($id)
    {
        $audit = InventoryAudit::with(['warehouse', 'user', 'items.product.category'])->findOrFail($id);
        return view('pages.admin.inventory.show', compact('audit'));
    }
}
