<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    /**
     * Display a listing of the branches.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $branches = Branch::withCount(['warehouses', 'cashiers'])
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        if ($request->ajax()) {
            return view('pages.admin.branches.partials.list', compact('branches', 'search'));
        }

        return view('pages.admin.branches.index', compact('branches', 'search'));
    }

    /**
     * Display the specified branch.
     */
    public function show(Branch $branch)
    {
        $branch->loadCount(['warehouses', 'cashiers', 'users', 'sales']);
        $warehouses = $branch->warehouses()->latest()->take(5)->get();
        $cashiers = $branch->cashiers()->latest()->take(5)->get();
        $users = $branch->users()->latest()->take(5)->get();

        return view('pages.admin.branches.show', compact('branch', 'warehouses', 'cashiers', 'users'));
    }

    /**
     * Show the form for creating a new branch.
     */
    public function create()
    {
        return view('pages.admin.branches.create');
    }

    /**
     * Store a newly created branch in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:branches,code',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'status' => 'sometimes|boolean',
        ]);

        $validated['status'] = $request->has('status');

        Branch::create($validated);

        return redirect()->route('admin.branches.index')
            ->with('success', 'تم إضافة الفرع بنجاح.');
    }

    /**
     * Show the form for editing the specified branch.
     */
    public function edit(Branch $branch)
    {
        return view('pages.admin.branches.edit', compact('branch'));
    }

    /**
     * Update the specified branch in storage.
     */
    public function update(Request $request, Branch $branch)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('branches', 'code')->ignore($branch->id),
            ],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'status' => 'sometimes|boolean',
        ]);

        $validated['status'] = $request->has('status');

        $branch->update($validated);

        return redirect()->route('admin.branches.index')
            ->with('success', 'تم تحديث بيانات الفرع بنجاح.');
    }

    /**
     * Remove the specified branch from storage.
     */
    public function destroy(Branch $branch)
    {
        // Safety checks before deletion
        if ($branch->warehouses()->exists() ||
            $branch->cashiers()->exists() ||
            $branch->users()->exists() ||
            $branch->sales()->exists()) {
            return redirect()->route('admin.branches.index')
                ->with('error', 'لا يمكن حذف هذا الفرع لوجود مستودعات أو صرافين أو مستخدمين أو مبيعات مرتبطة به. يمكنك تعطيل حالة الفرع بدلاً من ذلك.');
        }

        $branch->delete();

        return redirect()->route('admin.branches.index')
            ->with('success', 'تم حذف الفرع بنجاح.');
    }

    /**
     * Toggle the status of the specified branch.
     */
    public function toggleStatus(Branch $branch)
    {
        $branch->update([
            'status' => !$branch->status
        ]);

        return redirect()->route('admin.branches.index')
            ->with('success', 'تم تغيير حالة الفرع بنجاح.');
    }
}
