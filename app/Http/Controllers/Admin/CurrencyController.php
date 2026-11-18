<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CurrencyController extends Controller
{
    /**
     * Display a listing of the currencies.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $search = $request->input('search');

            $currencies = Currency::when($search, function ($query, $search) {
                    return $query->where(function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('code', 'like', "%{$search}%")
                          ->orWhere('symbol', 'like', "%{$search}%");
                    });
                })
                ->orderBy('is_default', 'desc')
                ->orderBy('id', 'desc')
                ->paginate(10)
                ->withQueryString();

            return view('pages.admin.currencies.partials.list', compact('currencies', 'search'));
        }

        return redirect()->route('admin.settings.edit', ['tab' => 'currencies']);
    }

    /**
     * Show the form for creating a new currency.
     */
    public function create()
    {
        return redirect()->route('admin.settings.edit', ['tab' => 'currencies']);
    }

    /**
     * Store a newly created currency in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:currencies,code',
            'symbol' => 'nullable|string|max:10',
            'exchange_rate' => 'required|numeric|min:0.0001',
            'is_active' => 'nullable|boolean',
            'is_default' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['is_default'] = $request->has('is_default');

        // If it is the first currency or marked as default
        if ($validated['is_default'] || Currency::count() === 0) {
            $validated['is_default'] = true;
            $validated['is_active'] = true;
            $validated['exchange_rate'] = 1.0000;
        }

        $currency = Currency::create($validated);

        if ($currency->is_default) {
            Currency::where('id', '!=', $currency->id)->update(['is_default' => false]);
            // Update general settings
            $setting = Setting::first();
            if ($setting) {
                $setting->update(['currency' => $currency->code]);
            }
        }

        return redirect()->route('admin.settings.edit', ['tab' => 'currencies'])
            ->with('success', 'تم إضافة العملة بنجاح.');
    }

    /**
     * Show the form for editing the specified currency.
     */
    public function edit(Currency $currency)
    {
        return redirect()->route('admin.settings.edit', ['tab' => 'currencies']);
    }

    /**
     * Update the specified currency in storage.
     */
    public function update(Request $request, Currency $currency)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => [
                'required',
                'string',
                'max:10',
                Rule::unique('currencies', 'code')->ignore($currency->id),
            ],
            'symbol' => 'nullable|string|max:10',
            'exchange_rate' => 'required|numeric|min:0.0001',
            'is_active' => 'nullable|boolean',
            'is_default' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['is_default'] = $request->has('is_default');

        // If the currency was default, it must remain default and active
        if ($currency->is_default) {
            $validated['is_default'] = true;
            $validated['is_active'] = true;
            $validated['exchange_rate'] = 1.0000;
        }

        // If newly set as default
        if ($validated['is_default']) {
            $validated['is_active'] = true;
            $validated['exchange_rate'] = 1.0000;
        }

        $currency->update($validated);

        if ($currency->is_default) {
            Currency::where('id', '!=', $currency->id)->update(['is_default' => false]);
            // Update general settings
            $setting = Setting::first();
            if ($setting) {
                $setting->update(['currency' => $currency->code]);
            }
        }

        return redirect()->route('admin.settings.edit', ['tab' => 'currencies'])
            ->with('success', 'تم تحديث بيانات العملة بنجاح.');
    }

    /**
     * Remove the specified currency from storage.
     */
    public function destroy(Currency $currency)
    {
        if ($currency->is_default) {
            return redirect()->route('admin.settings.edit', ['tab' => 'currencies'])
                ->with('error', 'لا يمكن حذف العملة الافتراضية للنظام.');
        }

        $currency->delete();

        return redirect()->route('admin.settings.edit', ['tab' => 'currencies'])
            ->with('success', 'تم حذف العملة بنجاح.');
    }

    /**
     * Toggle active status of the specified currency.
     */
    public function toggleStatus(Currency $currency)
    {
        if ($currency->is_default) {
            return redirect()->route('admin.settings.edit', ['tab' => 'currencies'])
                ->with('error', 'لا يمكن تعطيل العملة الافتراضية للنظام.');
        }

        $currency->update([
            'is_active' => !$currency->is_active
        ]);

        return redirect()->route('admin.settings.edit', ['tab' => 'currencies'])
            ->with('success', 'تم تغيير حالة العملة بنجاح.');
    }
}
