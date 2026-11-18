<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.custom');
        Paginator::defaultSimpleView('vendor.pagination.custom_simple');

        if (!app()->runningInConsole() || app()->runningUnitTests()) {
            view()->composer('*', function ($view) {
                static $setting = null;
                static $currencySymbol = null;
                static $lowStockAlerts = null;

                if (Schema::hasTable('settings')) {
                    if ($setting === null) {
                        $setting = \App\Models\Setting::firstOrCreate([], [
                            'business_name' => 'نظام كاشير الذكي المطور',
                            'currency' => 'YER',
                            'tax_rate' => 15.00,
                        ]);
                        $currencySymbol = $setting->currency;
                        if (Schema::hasTable('currencies')) {
                            $curr = \App\Models\Currency::where('code', $setting->currency)->first();
                            if ($curr) {
                                $currencySymbol = $curr->symbol ?? $curr->code;
                            }
                        }
                    }
                    $view->with('system_setting', $setting);
                    $view->with('currency_symbol', $currencySymbol);
                }

                if (Schema::hasTable('warehouse_stocks')) {
                    if ($lowStockAlerts === null) {
                        $lowStockAlerts = \App\Models\WarehouseStock::with(['product', 'warehouse'])
                            ->whereColumn('quantity', '<=', 'minimum_quantity')
                            ->orderBy('quantity', 'asc')
                            ->get();
                    }
                    $view->with('low_stock_alerts', $lowStockAlerts);
                }
            });
        }
    }
}
