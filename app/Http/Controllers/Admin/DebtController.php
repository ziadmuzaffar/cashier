<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\Sale;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DebtController extends Controller
{
    /**
     * Display the general debts dashboard.
     */
    public function index(Request $request)
    {
        $customerSearch = $request->input('customer_search');
        $supplierSearch = $request->input('supplier_search');

        // --- CUSTOMER DEBTS ---
        // Get all customers, we'll calculate their debts dynamically or via queries.
        // To do it efficiently and support pagination, we query customers with active sales
        $customersQuery = Customer::with(['sales' => function ($q) {
            $q->where('status', 'completed');
        }])
        ->when($customerSearch, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
        });

        $allCustomers = $customersQuery->get();

        // Filter to only those with remaining debts, and paginate manually or collect
        $indebtedCustomers = $allCustomers->map(function ($customer) {
            $totalSales = $customer->sales->sum('total_amount');
            $totalPaid = $customer->sales->sum('amount_paid');
            $customer->total_sales = $totalSales;
            $customer->total_paid = $totalPaid;
            $customer->debt = $totalSales - $totalPaid;
            return $customer;
        })->filter(function ($customer) {
            return $customer->debt > 0.01; // has debt
        });

        // Totals for customers
        $totalCustomerDebt = $indebtedCustomers->sum('debt');
        $indebtedCustomersCount = $indebtedCustomers->count();
        $totalCustomerPaymentsCollected = CustomerPayment::sum('amount');

        // --- SUPPLIER DEBTS ---
        $suppliersQuery = Supplier::with(['purchases' => function ($q) {
            $q->where('status', 'completed');
        }])
        ->when($supplierSearch, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                         ->orWhere('company_name', 'like', "%{$search}%");
        });

        $allSuppliers = $suppliersQuery->get();

        $creditorSuppliers = $allSuppliers->map(function ($supplier) {
            $totalPurchases = $supplier->purchases->sum('total_amount');
            $totalPaid = $supplier->purchases->sum('amount_paid');
            $supplier->total_purchases = $totalPurchases;
            $supplier->total_paid = $totalPaid;
            $supplier->debt = $totalPurchases - $totalPaid;
            return $supplier;
        })->filter(function ($supplier) {
            return $supplier->debt > 0.01;
        });

        // Totals for suppliers
        $totalSupplierDebt = $creditorSuppliers->sum('debt');
        $creditorSuppliersCount = $creditorSuppliers->count();
        $totalSupplierPaymentsMade = SupplierPayment::sum('amount');

        // Load list of all active customers and suppliers for the dropdown payments modals
        $activeCustomers = Customer::where('status', true)->get()->map(function($c) {
            // calculate debt
            $c->debt = $c->sales()->where('status', 'completed')->sum('total_amount') - $c->sales()->where('status', 'completed')->sum('amount_paid');
            return $c;
        })->filter(fn($c) => $c->debt > 0.01);

        $activeSuppliers = Supplier::all()->map(function($s) {
            $s->debt = $s->purchases()->where('status', 'completed')->sum('total_amount') - $s->purchases()->where('status', 'completed')->sum('amount_paid');
            return $s;
        })->filter(fn($s) => $s->debt > 0.01);

        return view('pages.admin.debts.index', compact(
            'indebtedCustomers',
            'creditorSuppliers',
            'totalCustomerDebt',
            'indebtedCustomersCount',
            'totalCustomerPaymentsCollected',
            'totalSupplierDebt',
            'creditorSuppliersCount',
            'totalSupplierPaymentsMade',
            'activeCustomers',
            'activeSuppliers',
            'customerSearch',
            'supplierSearch'
        ));
    }

    /**
     * Store a payment from a customer and apply it to their sales (FIFO).
     */
    public function storeCustomerPayment(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|in:cash,card,bank_transfer',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $customer = Customer::findOrFail($request->customer_id);
            $amountToApply = floatval($request->amount);

            // Record the payment log
            $payment = CustomerPayment::create([
                'customer_id' => $customer->id,
                'amount' => $amountToApply,
                'payment_method' => $request->payment_method,
                'payment_date' => $request->payment_date,
                'notes' => $request->notes,
                'cashier_id' => auth()->id() // Logged in user/cashier
            ]);

            // Find all unpaid or partially paid completed sales for this customer, oldest first
            $sales = Sale::where('customer_id', $customer->id)
                ->where('status', 'completed')
                ->whereIn('payment_status', ['unpaid', 'partial'])
                ->orderBy('created_at', 'asc')
                ->get();

            foreach ($sales as $sale) {
                if ($amountToApply <= 0) {
                    break;
                }

                $remainingSaleDebt = $sale->total_amount - $sale->amount_paid;

                if ($remainingSaleDebt <= 0) {
                    continue;
                }

                if ($amountToApply >= $remainingSaleDebt) {
                    // Pay off this sale completely
                    $sale->amount_paid = $sale->total_amount;
                    $sale->payment_status = 'paid';
                    $sale->save();

                    $amountToApply -= $remainingSaleDebt;
                } else {
                    // Partially pay this sale
                    $sale->amount_paid += $amountToApply;
                    $sale->payment_status = 'partial';
                    $sale->save();

                    $amountToApply = 0;
                }
            }

            DB::commit();

            return redirect()->route('admin.debts.index')
                ->with('success', 'تم تسجيل دفعة سداد العميل بنجاح وتوزيعها على الفواتير المستحقة.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء حفظ عملية السداد: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Store a payment to a supplier and apply it to their purchases (FIFO).
     */
    public function storeSupplierPayment(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|in:cash,card,bank_transfer',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $supplier = Supplier::findOrFail($request->supplier_id);
            $amountToApply = floatval($request->amount);

            // Record the payment log
            SupplierPayment::create([
                'supplier_id' => $supplier->id,
                'amount' => $amountToApply,
                'payment_method' => $request->payment_method,
                'payment_date' => $request->payment_date,
                'notes' => $request->notes,
                'user_id' => auth()->id()
            ]);

            // Find all unpaid or partially paid completed purchases, oldest first
            $purchases = Purchase::where('supplier_id', $supplier->id)
                ->where('status', 'completed')
                ->whereIn('payment_status', ['unpaid', 'partial'])
                ->orderBy('created_at', 'asc')
                ->get();

            foreach ($purchases as $purchase) {
                if ($amountToApply <= 0) {
                    break;
                }

                $remainingPurchaseDebt = $purchase->total_amount - $purchase->amount_paid;

                if ($remainingPurchaseDebt <= 0) {
                    continue;
                }

                if ($amountToApply >= $remainingPurchaseDebt) {
                    // Pay off this purchase completely
                    $purchase->amount_paid = $purchase->total_amount;
                    $purchase->payment_status = 'paid';
                    $purchase->save();

                    $amountToApply -= $remainingPurchaseDebt;
                } else {
                    // Partially pay this purchase
                    $purchase->amount_paid += $amountToApply;
                    $purchase->payment_status = 'partial';
                    $purchase->save();

                    $amountToApply = 0;
                }
            }

            DB::commit();

            return redirect()->route('admin.debts.index')
                ->with('success', 'تم تسجيل دفعة سداد المورد بنجاح وتحديث مبالغ الفواتير المستحقة.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'حدث خطأ أثناء حفظ عملية السداد للمورد: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * View detailed account statement for a customer.
     */
    public function customerStatement(Customer $customer, Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $paymentStatus = $request->input('payment_status', 'all');

        $salesQuery = $customer->sales()
            ->with(['warehouse', 'cashier'])
            ->where('status', 'completed')
            ->latest();

        if ($startDate) {
            $salesQuery->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $salesQuery->whereDate('created_at', '<=', $endDate);
        }

        if ($paymentStatus && $paymentStatus !== 'all') {
            $salesQuery->where('payment_status', $paymentStatus);
        }

        $sales = $salesQuery->get();

        // Calculate totals based on filtered results
        $totalSales = $sales->sum('total_amount');
        $totalPaid = $sales->sum('amount_paid');
        $totalRemaining = $totalSales - $totalPaid;

        // Fetch payments made by customer in the period
        $paymentsQuery = $customer->payments()->latest();
        if ($startDate) {
            $paymentsQuery->whereDate('payment_date', '>=', $startDate);
        }
        if ($endDate) {
            $paymentsQuery->whereDate('payment_date', '<=', $endDate);
        }
        $payments = $paymentsQuery->get();

        return view('pages.admin.customers.statement', compact(
            'customer',
            'sales',
            'payments',
            'startDate',
            'endDate',
            'paymentStatus',
            'totalSales',
            'totalPaid',
            'totalRemaining'
        ));
    }
}
