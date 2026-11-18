<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\Cashier;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Expense;
use App\Models\SaleReturn;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\WarehouseStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index(Request $request)
    {
        $range = $request->input('range', 'this_month');
        $start_date_input = $request->input('start_date');
        $end_date_input = $request->input('end_date');

        $startDate = null;
        $endDate = null;

        if ($range === 'today') {
            $startDate = Carbon::today();
            $endDate = Carbon::today()->endOfDay();
        } elseif ($range === 'yesterday') {
            $startDate = Carbon::yesterday();
            $endDate = Carbon::yesterday()->endOfDay();
        } elseif ($range === 'last_7_days') {
            $startDate = Carbon::today()->subDays(6);
            $endDate = Carbon::today()->endOfDay();
        } elseif ($range === 'last_30_days') {
            $startDate = Carbon::today()->subDays(29);
            $endDate = Carbon::today()->endOfDay();
        } elseif ($range === 'this_month') {
            $startDate = Carbon::now()->startOfMonth();
            $endDate = Carbon::now()->endOfMonth();
        } elseif ($range === 'this_year') {
            $startDate = Carbon::now()->startOfYear();
            $endDate = Carbon::now()->endOfYear();
        } elseif ($range === 'custom') {
            $startDate = $start_date_input ? Carbon::parse($start_date_input)->startOfDay() : null;
            $endDate = $end_date_input ? Carbon::parse($end_date_input)->endOfDay() : null;
        }

        // Base queries
        $salesQuery = Sale::where('status', 'completed');
        $purchasesQuery = Purchase::where('status', 'completed');
        $expensesQuery = Expense::query();
        $returnsQuery = SaleReturn::query();

        // Apply date filters
        if ($startDate) {
            $salesQuery->where('created_at', '>=', $startDate);
            $purchasesQuery->where('created_at', '>=', $startDate);
            $expensesQuery->where('expense_date', '>=', $startDate->toDateString());
            $returnsQuery->where('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $salesQuery->where('created_at', '<=', $endDate);
            $purchasesQuery->where('created_at', '<=', $endDate);
            $expensesQuery->where('expense_date', '<=', $endDate->toDateString());
            $returnsQuery->where('created_at', '<=', $endDate);
        }

        // Financial Calculations
        $totalSales = (float) $salesQuery->sum('total_amount');
        $totalRefunds = (float) $returnsQuery->sum('total_refunded');
        $netSales = $totalSales - $totalRefunds;

        $totalPurchases = (float) $purchasesQuery->sum('total_amount');
        $totalExpenses = (float) $expensesQuery->sum('amount');
        $expensesCount = $expensesQuery->count();

        // COGS (Cost of Goods Sold)
        $salesCogs = (float) DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.status', 'completed')
            ->when($startDate, fn($q) => $q->where('sales.created_at', '>=', $startDate))
            ->when($endDate, fn($q) => $q->where('sales.created_at', '<=', $endDate))
            ->selectRaw('SUM(sale_items.quantity * sale_items.cost_price) as total')
            ->first()->total ?? 0;

        $returnedCogs = (float) DB::table('sale_return_items')
            ->join('sale_returns', 'sale_return_items.sale_return_id', '=', 'sale_returns.id')
            ->join('products', 'sale_return_items.product_id', '=', 'products.id')
            ->when($startDate, fn($q) => $q->where('sale_returns.created_at', '>=', $startDate))
            ->when($endDate, fn($q) => $q->where('sale_returns.created_at', '<=', $endDate))
            ->selectRaw('SUM(sale_return_items.quantity_returned * products.cost_price) as total')
            ->first()->total ?? 0;

        $cogs = max(0, $salesCogs - $returnedCogs);
        $grossProfit = $netSales - $cogs;
        $netProfit = $grossProfit - $totalExpenses;

        // Debt status (Always all time / cumulative)
        $customerDebts = (float) DB::table('sales')
            ->where('status', 'completed')
            ->selectRaw('SUM(total_amount - amount_paid) as debt')
            ->first()->debt ?? 0;

        $supplierDebts = (float) DB::table('purchases')
            ->where('status', 'completed')
            ->selectRaw('SUM(total_amount - amount_paid) as debt')
            ->first()->debt ?? 0;

        // Overall Entity Counts
        $productsCount = Product::count();
        $customersCount = Customer::count();
        $suppliersCount = Supplier::count();
        $branchesCount = Branch::count();
        
        $lowStockCount = WarehouseStock::whereColumn('quantity', '<=', 'minimum_quantity')->count();

        // Top Selling Products in period
        $topProducts = DB::table('sale_items')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.status', 'completed')
            ->when($startDate, fn($q) => $q->where('sales.created_at', '>=', $startDate))
            ->when($endDate, fn($q) => $q->where('sales.created_at', '<=', $endDate))
            ->select('sale_items.product_name', 'sale_items.product_id', DB::raw('SUM(sale_items.quantity) as total_quantity'), DB::raw('SUM(sale_items.total) as total_revenue'))
            ->groupBy('sale_items.product_id', 'sale_items.product_name')
            ->orderByDesc('total_quantity')
            ->limit(5)
            ->get();

        // Expenses by Category in period
        $expenseStats = DB::table('expenses')
            ->join('expense_categories', 'expenses.category_id', '=', 'expense_categories.id')
            ->when($startDate, fn($q) => $q->where('expenses.expense_date', '>=', $startDate->toDateString()))
            ->when($endDate, fn($q) => $q->where('expenses.expense_date', '<=', $endDate->toDateString()))
            ->select('expense_categories.name as category_name', DB::raw('SUM(expenses.amount) as total_amount'))
            ->groupBy('expense_categories.id', 'expense_categories.name')
            ->orderByDesc('total_amount')
            ->get();

        // Build Trend Charts Data (Sales and Purchases)
        $labels = [];
        $salesTrend = [];
        $purchasesTrend = [];

        // Determine grouping type
        $groupType = 'day';
        if ($startDate && $endDate) {
            $diffDays = $startDate->diffInDays($endDate);
            if ($diffDays <= 2) {
                $groupType = 'hour';
            } elseif ($diffDays > 45) {
                $groupType = 'month';
            }
        } else {
            $groupType = 'month';
        }

        // Retrieve raw transaction lists
        $salesList = $salesQuery->get(['total_amount', 'created_at']);
        $purchasesList = $purchasesQuery->get(['total_amount', 'created_at']);

        if ($groupType === 'hour') {
            $hours = [];
            for ($i = 0; $i < 24; $i++) {
                $label = sprintf('%02d:00', $i);
                $hours[$i] = [
                    'label' => $label,
                    'sales' => 0,
                    'purchases' => 0
                ];
            }
            foreach ($salesList as $sale) {
                $h = (int)$sale->created_at->format('H');
                if (isset($hours[$h])) {
                    $hours[$h]['sales'] += (float)$sale->total_amount;
                }
            }
            foreach ($purchasesList as $purchase) {
                $h = (int)$purchase->created_at->format('H');
                if (isset($hours[$h])) {
                    $hours[$h]['purchases'] += (float)$purchase->total_amount;
                }
            }
            $labels = array_column($hours, 'label');
            $salesTrend = array_column($hours, 'sales');
            $purchasesTrend = array_column($hours, 'purchases');
        } elseif ($groupType === 'month') {
            $months = [];
            // Create range of months
            $start = $startDate ? $startDate->copy()->startOfMonth() : Carbon::now()->subMonths(11)->startOfMonth();
            $end = $endDate ? $endDate->copy()->endOfMonth() : Carbon::now()->endOfMonth();
            
            $curr = $start->copy();
            while ($curr->lte($end)) {
                $key = $curr->format('Y-m');
                $months[$key] = [
                    'label' => $curr->translatedFormat('F Y'),
                    'sales' => 0,
                    'purchases' => 0
                ];
                $curr->addMonth();
            }

            foreach ($salesList as $sale) {
                $key = $sale->created_at->format('Y-m');
                if (isset($months[$key])) {
                    $months[$key]['sales'] += (float)$sale->total_amount;
                }
            }
            foreach ($purchasesList as $purchase) {
                $key = $purchase->created_at->format('Y-m');
                if (isset($months[$key])) {
                    $months[$key]['purchases'] += (float)$purchase->total_amount;
                }
            }
            $labels = array_column($months, 'label');
            $salesTrend = array_column($months, 'sales');
            $purchasesTrend = array_column($months, 'purchases');
        } else {
            // Group by day
            $days = [];
            $start = $startDate ? $startDate->copy()->startOfDay() : Carbon::now()->subDays(29)->startOfDay();
            $end = $endDate ? $endDate->copy()->endOfDay() : Carbon::now()->endOfDay();

            $curr = $start->copy();
            while ($curr->lte($end)) {
                $key = $curr->format('Y-m-d');
                $days[$key] = [
                    'label' => $curr->format('d/m'),
                    'sales' => 0,
                    'purchases' => 0
                ];
                $curr->addDay();
            }

            foreach ($salesList as $sale) {
                $key = $sale->created_at->format('Y-m-d');
                if (isset($days[$key])) {
                    $days[$key]['sales'] += (float)$sale->total_amount;
                }
            }
            foreach ($purchasesList as $purchase) {
                $key = $purchase->created_at->format('Y-m-d');
                if (isset($days[$key])) {
                    $days[$key]['purchases'] += (float)$purchase->total_amount;
                }
            }
            $labels = array_column($days, 'label');
            $salesTrend = array_column($days, 'sales');
            $purchasesTrend = array_column($days, 'purchases');
        }

        // Recent logs
        $recentSales = Sale::with(['customer', 'cashier'])
            ->where('status', 'completed')
            ->latest()
            ->limit(5)
            ->get();

        $recentExpenses = Expense::with(['category', 'user'])
            ->latest()
            ->limit(5)
            ->get();

        $lowStockItems = WarehouseStock::with(['product', 'warehouse'])
            ->whereColumn('quantity', '<=', 'minimum_quantity')
            ->orderBy('quantity', 'asc')
            ->limit(5)
            ->get();

        return view('pages.admin.dashboard', compact(
            'range',
            'start_date_input',
            'end_date_input',
            'totalSales',
            'totalRefunds',
            'netSales',
            'totalPurchases',
            'totalExpenses',
            'expensesCount',
            'cogs',
            'grossProfit',
            'netProfit',
            'customerDebts',
            'supplierDebts',
            'productsCount',
            'customersCount',
            'suppliersCount',
            'branchesCount',
            'lowStockCount',
            'topProducts',
            'expenseStats',
            'labels',
            'salesTrend',
            'purchasesTrend',
            'recentSales',
            'recentExpenses',
            'lowStockItems'
        ));
    }
}

