<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    /**
     * Display a listing of the suppliers.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $suppliers = Supplier::withCount(['purchases'])
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('company_name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        if ($request->ajax()) {
            return view('pages.admin.suppliers.partials.list', compact('suppliers', 'search'));
        }

        return view('pages.admin.suppliers.index', compact('suppliers', 'search'));
    }

    /**
     * Display the specified supplier.
     */
    public function show(Supplier $supplier)
    {
        $supplier->loadCount(['purchases']);
        $recentPurchases = $supplier->purchases()->latest()->take(5)->get();

        return view('pages.admin.suppliers.show', compact('supplier', 'recentPurchases'));
    }

    /**
     * Display the supplier account statement.
     */
    public function statement(Supplier $supplier, Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $paymentStatus = $request->input('payment_status', 'all');

        $query = $supplier->purchases()
            ->with(['warehouse', 'user'])
            ->latest();

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        if ($paymentStatus && $paymentStatus !== 'all') {
            $query->where('payment_status', $paymentStatus);
        }

        $purchases = $query->get();

        // Calculate totals
        $totalPurchases = $purchases->sum('total_amount');
        $totalPaid = $purchases->sum('amount_paid');
        $totalRemaining = $totalPurchases - $totalPaid;

        return view('pages.admin.suppliers.statement', compact(
            'supplier',
            'purchases',
            'startDate',
            'endDate',
            'paymentStatus',
            'totalPurchases',
            'totalPaid',
            'totalRemaining'
        ));
    }

    /**
     * Show the form for creating a new supplier.
     */
    public function create()
    {
        return view('pages.admin.suppliers.create');
    }

    /**
     * Store a newly created supplier in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'vat_number' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255|unique:suppliers,email',
            'phone' => 'nullable|string|max:20|unique:suppliers,phone',
            'address' => 'nullable|string',
        ]);

        Supplier::create($validated);

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'تم إضافة المورد بنجاح.');
    }

    /**
     * Show the form for editing the specified supplier.
     */
    public function edit(Supplier $supplier)
    {
        return view('pages.admin.suppliers.edit', compact('supplier'));
    }

    /**
     * Update the specified supplier in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'vat_number' => 'nullable|string|max:50',
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('suppliers', 'email')->ignore($supplier->id),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('suppliers', 'phone')->ignore($supplier->id),
            ],
            'address' => 'nullable|string',
        ]);

        $supplier->update($validated);

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'تم تحديث بيانات المورد بنجاح.');
    }

    /**
     * Remove the specified supplier from storage.
     */
    public function destroy(Supplier $supplier)
    {
        // Safety checks before deletion
        if ($supplier->purchases()->exists()) {
            return redirect()->route('admin.suppliers.index')
                ->with('error', 'لا يمكن حذف هذا المورد لوجود مشتريات مرتبطة به. يمكنك تعديل بيانات المورد بدلاً من ذلك.');
        }

        $supplier->delete();

        return redirect()->route('admin.suppliers.index')
            ->with('success', 'تم حذف المورد بنجاح.');
    }
}
