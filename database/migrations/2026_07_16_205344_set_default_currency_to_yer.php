<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Setting;
use App\Models\Currency;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update setting currency
        $setting = Setting::first();
        if ($setting) {
            $setting->update(['currency' => 'YER']);
        }

        // Make sure YER exists and is default
        $yer = Currency::where('code', 'YER')->first();
        if (!$yer) {
            $yer = Currency::create([
                'name' => 'ريال يمني',
                'code' => 'YER',
                'symbol' => 'ر.ي',
                'exchange_rate' => 1.0000,
                'is_active' => true,
                'is_default' => true,
            ]);
        } else {
            $yer->update([
                'is_default' => true,
                'exchange_rate' => 1.0000,
                'is_active' => true,
            ]);
        }

        // Set others to not default
        Currency::where('code', '!=', 'YER')->update(['is_default' => false]);

        // If SAR exists, set its exchange rate relative to YER (1 SAR = 66.0000 YER)
        $sar = Currency::where('code', 'SAR')->first();
        if ($sar) {
            $sar->update([
                'exchange_rate' => 66.0000
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore setting currency
        $setting = Setting::first();
        if ($setting) {
            $setting->update(['currency' => 'SAR']);
        }

        // Make SAR default
        $sar = Currency::where('code', 'SAR')->first();
        if ($sar) {
            $sar->update([
                'is_default' => true,
                'exchange_rate' => 1.0000
            ]);
        }

        // Make YER non-default
        $yer = Currency::where('code', 'YER')->first();
        if ($yer) {
            $yer->update([
                'is_default' => false,
                'exchange_rate' => 0.0152 // 1 / 66
            ]);
        }
    }
};
