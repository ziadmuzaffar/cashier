<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RegisterShift;
use Illuminate\Http\Request;

class RegisterShiftController extends Controller
{
    /**
     * Display a listing of the register shifts.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $shifts = RegisterShift::with(['cashier', 'branch'])
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('status', 'like', "%{$search}%")
                      ->orWhere('notes', 'like', "%{$search}%")
                      ->orWhereHas('cashier', function ($subQuery) use ($search) {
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
            return view('pages.admin.register-shifts.partials.list', compact('shifts', 'search'));
        }

        return view('pages.admin.register-shifts.index', compact('shifts', 'search'));
    }

    /**
     * Display the specified register shift.
     */
    public function show(RegisterShift $registerShift)
    {
        $registerShift->load(['cashier', 'branch']);
        return view('pages.admin.register-shifts.show', compact('registerShift'));
    }

    /**
     * Remove the specified register shift from storage.
     */
    public function destroy(RegisterShift $registerShift)
    {
        $registerShift->delete();

        return redirect()->route('admin.register-shifts.index')
            ->with('success', 'تم حذف سجل وردية الصندوق بنجاح.');
    }
}
