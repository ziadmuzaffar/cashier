<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\WarehouseController;
use App\Http\Controllers\Admin\CashierController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\ExpenseCategoryController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\SaleReturnController;
use App\Http\Controllers\Admin\StockAdjustmentController;
use App\Http\Controllers\Admin\StockTransferController;
use App\Http\Controllers\Admin\RegisterShiftController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\CurrencyController;
use App\Http\Controllers\Admin\PosController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DebtController;

// Unprotected Auth Routes
Route::get('admin/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('admin/login', [LoginController::class, 'login']);

// Protected Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('auth')->group(function () {
        Route::post('logout', [LoginController::class, 'logout'])->name('logout');
        
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Users CRUD
        Route::resource('users', UserController::class);

        // POS Screen
        Route::get('pos', [PosController::class, 'index'])->name('pos.index');
        Route::post('pos', [PosController::class, 'store'])->name('pos.store');

        // Branches CRUD
        Route::patch('branches/{branch}/toggle-status', [BranchController::class, 'toggleStatus'])->name('branches.toggle-status');
        Route::resource('branches', BranchController::class);

        // Warehouses CRUD
        Route::patch('warehouses/{warehouse}/toggle-status', [WarehouseController::class, 'toggleStatus'])->name('warehouses.toggle-status');
        Route::resource('warehouses', WarehouseController::class);

        // Cashiers CRUD
        Route::patch('cashiers/{cashier}/toggle-status', [CashierController::class, 'toggleStatus'])->name('cashiers.toggle-status');
        Route::resource('cashiers', CashierController::class);

        // Categories CRUD
        Route::resource('categories', CategoryController::class);

        // Products CRUD
        Route::patch('products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');
        Route::resource('products', ProductController::class);

        // Products CRUD

        // Sales CRUD
        Route::patch('sales/{sale}/toggle-status', [SaleController::class, 'toggleStatus'])->name('sales.toggle-status');
        Route::resource('sales', SaleController::class);

        // Suppliers CRUD
        Route::get('suppliers/{supplier}/statement', [SupplierController::class, 'statement'])->name('suppliers.statement');
        Route::resource('suppliers', SupplierController::class);

        // Customers CRUD
        Route::get('customers/{customer}/statement', [DebtController::class, 'customerStatement'])->name('customers.statement');
        Route::resource('customers', CustomerController::class);

        // Debts System
        Route::get('debts', [DebtController::class, 'index'])->name('debts.index');
        Route::post('debts/customer-payment', [DebtController::class, 'storeCustomerPayment'])->name('debts.customer-payment');
        Route::post('debts/supplier-payment', [DebtController::class, 'storeSupplierPayment'])->name('debts.supplier-payment');

        // Expense Categories CRUD
        Route::resource('expense-categories', ExpenseCategoryController::class);

        // Expenses CRUD
        Route::resource('expenses', ExpenseController::class);

        // Purchases CRUD
        Route::resource('purchases', PurchaseController::class);

        // Sale Returns CRUD
        Route::resource('sale-returns', SaleReturnController::class);

        // Stock Adjustments CRUD
        Route::resource('stock-adjustments', StockAdjustmentController::class);

        // Stock Transfers CRUD
        Route::resource('stock-transfers', StockTransferController::class);

        // Register Shifts CRUD
        Route::resource('register-shifts', RegisterShiftController::class)->only(['index', 'show', 'destroy']);

        // Inventory Reports & Audits CRUD
        Route::get('inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::get('inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
        Route::post('inventory', [InventoryController::class, 'store'])->name('inventory.store');
        Route::get('inventory/{inventory_audit}', [InventoryController::class, 'show'])->name('inventory.show');

        // Settings

        // Settings
        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        // Currencies
        Route::patch('currencies/{currency}/toggle-status', [CurrencyController::class, 'toggleStatus'])->name('currencies.toggle-status');
        Route::resource('currencies', CurrencyController::class);
    });
});



