<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\WarehouseStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockTransferController extends Controller
{
    /**
     * Display a listing of the stock transfers.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $transfers = StockTransfer::with(['fromWarehouse', 'toWarehouse', 'user'])
            ->withCount('items')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('status', 'like', "%{$search}%")
                      ->orWhere('notes', 'like', "%{$search}%")
                      ->orWhereHas('fromWarehouse', function ($subQuery) use ($search) {
                          $subQuery->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('toWarehouse', function ($subQuery) use ($search) {
                          $subQuery->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        if ($request->ajax()) {
            return view('pages.admin.stock-transfers.partials.list', compact('transfers', 'search'));
        }

        return view('pages.admin.stock-transfers.index', compact('transfers', 'search'));
    }

    /**
     * Display the specified stock transfer.
     */
    public function show(StockTransfer $stockTransfer)
    {
        $stockTransfer->load(['fromWarehouse', 'toWarehouse', 'user', 'items.product']);
        return view('pages.admin.stock-transfers.show', compact('stockTransfer'));
    }

    /**
     * Show the form for creating a new stock transfer.
     */
    public function create()
    {
        $warehouses = Warehouse::where('status', true)->get();
        $products = Product::where('status', true)->get();

        return view('pages.admin.stock-transfers.create', compact('warehouses', 'products'));
    }

    /**
     * Store a newly created stock transfer in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'from_warehouse_id' => 'required|exists:warehouses,id',
            'to_warehouse_id' => 'required|exists:warehouses,id|different:from_warehouse_id',
            'status' => 'required|string|in:pending,completed,cancelled',
            'transfer_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            // Calculate & Verify items
            $itemsData = [];
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                // If completed, verify stock level in from_warehouse
                if ($request->status === 'completed') {
                    $sourceStock = WarehouseStock::where('warehouse_id', $request->from_warehouse_id)
                        ->where('product_id', $product->id)
                        ->first();

                    if (!$sourceStock || $sourceStock->quantity < $item['quantity']) {
                        $available = $sourceStock ? $sourceStock->quantity : 0;
                        throw new \Exception("الكمية المتوفرة من المنتج ({$product->name}) في مستودع المصدر هي: {$available} وحدة فقط.");
                    }
                }

                $itemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                ];
            }

            $transfer = StockTransfer::create([
                'from_warehouse_id' => $request->from_warehouse_id,
                'to_warehouse_id' => $request->to_warehouse_id,
                'user_id' => auth()->id() ?? 1,
                'status' => $request->status,
                'transfer_date' => $request->transfer_date,
                'notes' => $request->notes,
            ]);

            foreach ($itemsData as $itemData) {
                $itemData['stock_transfer_id'] = $transfer->id;
                StockTransferItem::create($itemData);

                // If completed, adjust stock levels
                if ($request->status === 'completed') {
                    // Deduct from source
                    $sourceStock = WarehouseStock::where('warehouse_id', $request->from_warehouse_id)
                        ->where('product_id', $itemData['product_id'])
                        ->first();
                    $sourceStock->decrement('quantity', $itemData['quantity']);

                    // Add to destination
                    $destStock = WarehouseStock::where('warehouse_id', $request->to_warehouse_id)
                        ->where('product_id', $itemData['product_id'])
                        ->first();

                    if ($destStock) {
                        $destStock->increment('quantity', $itemData['quantity']);
                    } else {
                        WarehouseStock::create([
                            'warehouse_id' => $request->to_warehouse_id,
                            'product_id' => $itemData['product_id'],
                            'quantity' => $itemData['quantity'],
                            'minimum_quantity' => 0,
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.stock-transfers.index')
                ->with('success', 'تم تسجيل طلب التحويل بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'حدث خطأ أثناء حفظ طلب التحويل: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified stock transfer from storage (reverse it if completed).
     */
    public function destroy(StockTransfer $stockTransfer)
    {
        try {
            DB::beginTransaction();

            if ($stockTransfer->status === 'completed') {
                foreach ($stockTransfer->items as $item) {
                    // Deduct from destination
                    $destStock = WarehouseStock::where('warehouse_id', $stockTransfer->to_warehouse_id)
                        ->where('product_id', $item->product_id)
                        ->first();
                    if ($destStock) {
                        $destStock->decrement('quantity', $item->quantity);
                    }

                    // Add back to source
                    $sourceStock = WarehouseStock::where('warehouse_id', $stockTransfer->from_warehouse_id)
                        ->where('product_id', $item->product_id)
                        ->first();
                    if ($sourceStock) {
                        $sourceStock->increment('quantity', $item->quantity);
                    }
                }
            }

            $stockTransfer->delete();

            DB::commit();

            return redirect()->route('admin.stock-transfers.index')
                ->with('success', 'تم حذف طلب التحويل بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.stock-transfers.index')
                ->with('error', 'حدث خطأ أثناء حذف طلب التحويل: ' . $e->getMessage());
        }
    }
}
