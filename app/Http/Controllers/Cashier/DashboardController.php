<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\RegisterShift;
use App\Models\Sale;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display cashier dashboard.
     */
    public function index()
    {
        $cashier = Auth::guard('cashier')->user();
        $system_setting = Setting::first() ?: (object)[
            'company_name' => 'نظام الكاشير الذكي',
            'currency' => 'YER',
            'tax_rate' => 15.00
        ];

        // Find the open shift for this cashier
        $openShift = RegisterShift::where('cashier_id', $cashier->id)
            ->where('status', 'open')
            ->first();

        $stats = [
            'total_sales_count' => 0,
            'total_sales_amount' => 0,
            'cash_sales_amount' => 0,
            'card_sales_amount' => 0,
            'split_sales_amount' => 0,
            'debt_sales_amount' => 0,
            'cash_collected' => 0,
            'expected_cash' => 0,
        ];

        $recentSales = collect();

        if ($openShift) {
            // Get sales made during this shift
            $shiftSales = Sale::where('cashier_id', $cashier->id)
                ->where('created_at', '>=', $openShift->opened_at)
                ->where('status', 'completed')
                ->get();

            $stats['total_sales_count'] = $shiftSales->count();
            $stats['total_sales_amount'] = $shiftSales->sum('total_amount');

            // Categorize by payment method
            foreach ($shiftSales as $sale) {
                if ($sale->payment_method === 'cash') {
                    $stats['cash_sales_amount'] += $sale->total_amount;
                    $stats['cash_collected'] += $sale->total_amount;
                } elseif ($sale->payment_method === 'card') {
                    $stats['card_sales_amount'] += $sale->total_amount;
                } elseif ($sale->payment_method === 'split') {
                    $stats['split_sales_amount'] += $sale->total_amount;
                    // For split, amount_paid is cash, rest is card
                    $stats['cash_collected'] += $sale->amount_paid;
                } elseif ($sale->payment_method === 'debt') {
                    $stats['debt_sales_amount'] += $sale->total_amount;
                    // Down payment in cash
                    $stats['cash_collected'] += $sale->amount_paid;
                }
            }

            $stats['expected_cash'] = $openShift->opening_balance + $stats['cash_collected'];

            // Get recent 5 sales for dashboard view
            $recentSales = Sale::where('cashier_id', $cashier->id)
                ->where('created_at', '>=', $openShift->opened_at)
                ->with('customer')
                ->latest()
                ->take(5)
                ->get();
        }

        return view('pages.cashier.dashboard', compact('openShift', 'stats', 'recentSales', 'system_setting'));
    }

    /**
     * Open a new register shift.
     */
    public function openShift(Request $request)
    {
        $cashier = Auth::guard('cashier')->user();

        // Check if cashier already has an open shift
        $existingOpenShift = RegisterShift::where('cashier_id', $cashier->id)
            ->where('status', 'open')
            ->first();

        if ($existingOpenShift) {
            return redirect()->back()->with('error', 'لديك وردية مفتوحة بالفعل، يرجى إغلاقها أولاً.');
        }

        $request->validate([
            'opening_balance' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ], [
            'opening_balance.required' => 'رصيد الافتتاح مطلوب.',
            'opening_balance.numeric' => 'يجب إدخال قيمة رقمية صحيحة.',
            'opening_balance.min' => 'رصيد الافتتاح يجب ألا يقل عن 0.',
        ]);

        RegisterShift::create([
            'cashier_id' => $cashier->id,
            'branch_id' => $cashier->branch_id,
            'opened_at' => now(),
            'opening_balance' => $request->opening_balance,
            'expected_balance' => $request->opening_balance,
            'actual_balance' => 0.00,
            'difference' => 0.00,
            'notes' => $request->notes,
            'status' => 'open',
        ]);

        return redirect()->route('cashier.dashboard')->with('success', 'تم فتح وردية الصندوق بنجاح.');
    }

    /**
     * Close the active register shift.
     */
    public function closeShift(Request $request)
    {
        $cashier = Auth::guard('cashier')->user();

        $openShift = RegisterShift::where('cashier_id', $cashier->id)
            ->where('status', 'open')
            ->first();

        if (!$openShift) {
            return redirect()->back()->with('error', 'عذراً، لا توجد وردية مفتوحة حالياً لإغلاقها.');
        }

        $request->validate([
            'actual_balance' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ], [
            'actual_balance.required' => 'الرصيد الفعلي في الصندوق مطلوب.',
            'actual_balance.numeric' => 'يجب إدخال قيمة رقمية صحيحة.',
            'actual_balance.min' => 'الرصيد الفعلي يجب ألا يقل عن 0.',
        ]);

        // Calculate expected balance
        $shiftSales = Sale::where('cashier_id', $cashier->id)
            ->where('created_at', '>=', $openShift->opened_at)
            ->where('status', 'completed')
            ->get();

        $cashCollected = 0;
        foreach ($shiftSales as $sale) {
            if ($sale->payment_method === 'cash') {
                $cashCollected += $sale->total_amount;
            } elseif ($sale->payment_method === 'split' || $sale->payment_method === 'debt') {
                $cashCollected += $sale->amount_paid;
            }
        }

        $expectedBalance = $openShift->opening_balance + $cashCollected;
        $actualBalance = $request->actual_balance;
        $difference = $actualBalance - $expectedBalance;

        $closedNotes = $openShift->notes;
        if ($request->notes) {
            $closedNotes .= ($closedNotes ? "\n" : "") . "[ملاحظة الإغلاق]: " . $request->notes;
        }

        $openShift->update([
            'closed_at' => now(),
            'expected_balance' => $expectedBalance,
            'actual_balance' => $actualBalance,
            'difference' => $difference,
            'notes' => $closedNotes,
            'status' => 'closed',
        ]);

        return redirect()->route('cashier.dashboard')->with('success', 'تم إغلاق الوردية وتسوية النقدية بنجاح.');
    }
}
