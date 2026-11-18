<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Branch;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the expenses.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $expenses = Expense::with(['branch', 'category'])
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('amount', 'like', "%{$search}%")
                      ->orWhere('notes', 'like', "%{$search}%")
                      ->orWhereHas('category', function ($subQuery) use ($search) {
                          $subQuery->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('branch', function ($subQuery) use ($search) {
                          $subQuery->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        if ($request->ajax()) {
            return view('pages.admin.expenses.partials.list', compact('expenses', 'search'));
        }

        return view('pages.admin.expenses.index', compact('expenses', 'search'));
    }

    /**
     * Display the specified expense.
     */
    public function show(Expense $expense)
    {
        $expense->load(['branch', 'category', 'user']);
        return view('pages.admin.expenses.show', compact('expense'));
    }

    /**
     * Show the form for creating a new expense.
     */
    public function create()
    {
        $branches = Branch::where('status', true)->get();
        $categories = ExpenseCategory::all();
        return view('pages.admin.expenses.create', compact('branches', 'categories'));
    }

    /**
     * Store a newly created expense in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validated['user_id'] = auth()->id();

        Expense::create($validated);

        return redirect()->route('admin.expenses.index')
            ->with('success', 'تم إضافة المصروف بنجاح.');
    }

    /**
     * Show the form for editing the specified expense.
     */
    public function edit(Expense $expense)
    {
        $branches = Branch::where('status', true)->get();
        $categories = ExpenseCategory::all();
        return view('pages.admin.expenses.edit', compact('expense', 'branches', 'categories'));
    }

    /**
     * Update the specified expense in storage.
     */
    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'category_id' => 'required|exists:expense_categories,id',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $expense->update($validated);

        return redirect()->route('admin.expenses.index')
            ->with('success', 'تم تحديث بيانات المصروف بنجاح.');
    }

    /**
     * Remove the specified expense from storage.
     */
    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('admin.expenses.index')
            ->with('success', 'تم حذف المصروف بنجاح.');
    }
}
