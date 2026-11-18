<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cashier;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class CashierController extends Controller
{
    /**
     * Display a listing of the cashiers.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $cashiers = Cashier::with('branch')
            ->withCount(['sales'])
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        if ($request->ajax()) {
            return view('pages.admin.cashiers.partials.list', compact('cashiers', 'search'));
        }

        return view('pages.admin.cashiers.index', compact('cashiers', 'search'));
    }

    /**
     * Display the specified cashier.
     */
    public function show(Cashier $cashier)
    {
        $cashier->loadCount(['sales']);
        $cashier->load('branch');

        // Calculate total sales amount
        $totalSalesAmount = $cashier->sales()->sum('total_amount');

        // Fetch latest 10 sales for this cashier
        $sales = $cashier->sales()->latest()->paginate(10);

        return view('pages.admin.cashiers.show', compact('cashier', 'sales', 'totalSalesAmount'));
    }

    /**
     * Show the form for creating a new cashier.
     */
    public function create()
    {
        $branches = Branch::where('status', true)->get();
        return view('pages.admin.cashiers.create', compact('branches'));
    }

    /**
     * Store a newly created cashier in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:cashiers,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
            'status' => 'sometimes|boolean',
        ]);

        $validated['status'] = $request->has('status');
        $validated['password'] = Hash::make($validated['password']);

        Cashier::create($validated);

        return redirect()->route('admin.cashiers.index')
            ->with('success', 'تم إضافة الصراف بنجاح.');
    }

    /**
     * Show the form for editing the specified cashier.
     */
    public function edit(Cashier $cashier)
    {
        $branches = Branch::where('status', true)->get();
        return view('pages.admin.cashiers.edit', compact('cashier', 'branches'));
    }

    /**
     * Update the specified cashier in storage.
     */
    public function update(Request $request, Cashier $cashier)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('cashiers', 'email')->ignore($cashier->id),
            ],
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:6',
            'status' => 'sometimes|boolean',
        ]);

        $validated['status'] = $request->has('status');

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        } else {
            unset($validated['password']);
        }

        $cashier->update($validated);

        return redirect()->route('admin.cashiers.index')
            ->with('success', 'تم تحديث بيانات الصراف بنجاح.');
    }

    /**
     * Remove the specified cashier from storage.
     */
    public function destroy(Cashier $cashier)
    {
        // Safety checks before deletion
        if ($cashier->sales()->exists()) {
            return redirect()->route('admin.cashiers.index')
                ->with('error', 'لا يمكن حذف هذا الصراف لوجود مبيعات مرتبطة به. يمكنك تعطيل حالة الصراف بدلاً من ذلك.');
        }

        $cashier->delete();

        return redirect()->route('admin.cashiers.index')
            ->with('success', 'تم حذف الصراف بنجاح.');
    }

    /**
     * Toggle the status of the specified cashier.
     */
    public function toggleStatus(Cashier $cashier)
    {
        $cashier->update([
            'status' => !$cashier->status
        ]);

        return redirect()->route('admin.cashiers.index')
            ->with('success', 'تم تغيير حالة الصراف بنجاح.');
    }
}
