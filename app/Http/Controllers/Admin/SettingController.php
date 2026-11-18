<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Show the form for editing the settings.
     */
    public function edit(Request $request)
    {
        $setting = Setting::firstOrCreate([], [
            'business_name' => 'نظام كاشير الذكي المطور',
            'currency' => 'YER',
            'tax_rate' => 15.00,
        ]);

        $currencies = Currency::where('is_active', true)->get();

        // Get currencies with search & pagination for the management tab
        $search = $request->input('search');
        $allCurrencies = Currency::when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%")
                      ->orWhere('symbol', 'like', "%{$search}%");
                });
            })
            ->orderBy('is_default', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'currency_page')
            ->withQueryString();

        $activeTab = $request->input('tab', 'profile');

        return view('pages.admin.settings.edit', compact('setting', 'currencies', 'allCurrencies', 'search', 'activeTab'));
    }

    /**
     * Update the settings.
     */
    public function update(Request $request)
    {
        $setting = Setting::firstOrCreate([], [
            'business_name' => 'نظام كاشير الذكي المطور',
            'currency' => 'YER',
            'tax_rate' => 15.00,
        ]);

        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'tax_number' => 'nullable|string|max:50',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'currency' => 'required|string|max:10',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'footer_text' => 'nullable|string|max:500',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'printer_type' => 'sometimes|required|string|in:local,network,bluetooth',
            'printer_ip' => 'nullable|string|max:50',
            'printer_port' => 'nullable|string|max:10',
            'printer_paper_size' => 'sometimes|required|string|in:80mm,58mm,A4',
        ]);

        if ($request->input('active_tab') === 'hardware') {
            $validated['scanner_active'] = $request->has('scanner_active') ? true : false;
            $validated['scanner_auto_add'] = $request->has('scanner_auto_add') ? true : false;
            $validated['scanner_auto_focus'] = $request->has('scanner_auto_focus') ? true : false;
        }

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($setting->logo) {
                Storage::disk('public')->delete($setting->logo);
            }
            // Store new logo
            $path = $request->file('logo')->store('settings', 'public');
            $validated['logo'] = $path;
        }

        $setting->update($validated);

        // Update default currency in currencies table if it exists
        $currencyCode = $validated['currency'];
        $currency = Currency::where('code', $currencyCode)->first();
        if ($currency) {
            Currency::where('id', '!=', $currency->id)->update(['is_default' => false]);
            $currency->update([
                'is_default' => true,
                'exchange_rate' => 1.0000,
                'is_active' => true,
            ]);
        }

        // Return to settings page with general active tab
        return redirect()->route('admin.settings.edit', ['tab' => $request->input('active_tab', 'profile')])
            ->with('success', 'تم تحديث الإعدادات بنجاح.');
    }
}
