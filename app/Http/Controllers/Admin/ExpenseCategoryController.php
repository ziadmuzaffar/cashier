<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExpenseCategoryController extends Controller
{
    /**
     * Display a listing of the expense categories.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $categories = ExpenseCategory::withCount(['expenses'])
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        if ($request->ajax()) {
            return view('pages.admin.expense-categories.partials.list', compact('categories', 'search'));
        }

        return view('pages.admin.expense-categories.index', compact('categories', 'search'));
    }

    /**
     * Show the form for creating a new expense category.
     */
    public function create()
    {
        return view('pages.admin.expense-categories.create');
    }

    /**
     * Store a newly created expense category in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        ExpenseCategory::create($validated);

        return redirect()->route('admin.expense-categories.index')
            ->with('success', 'تم إضافة تصنيف المصاريف بنجاح.');
    }

    /**
     * Show the form for editing the specified expense category.
     */
    public function edit(ExpenseCategory $expenseCategory)
    {
        return view('pages.admin.expense-categories.edit', compact('expenseCategory'));
    }

    /**
     * Update the specified expense category in storage.
     */
    public function update(Request $request, ExpenseCategory $expenseCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        $expenseCategory->update($validated);

        return redirect()->route('admin.expense-categories.index')
            ->with('success', 'تم تحديث تصنيف المصاريف بنجاح.');
    }

    /**
     * Remove the specified expense category from storage.
     */
    public function destroy(ExpenseCategory $expenseCategory)
    {
        // Safety check before deletion
        if ($expenseCategory->expenses()->exists()) {
            return redirect()->route('admin.expense-categories.index')
                ->with('error', 'لا يمكن حذف هذا التصنيف لوجود مصاريف مرتبطة به.');
        }

        $expenseCategory->delete();

        return redirect()->route('admin.expense-categories.index')
            ->with('success', 'تم حذف تصنيف المصاريف بنجاح.');
    }
}
