<?php

use App\Models\Branch;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\WarehouseStock;
use App\Models\User;
use App\Models\Cashier;
use App\Models\Sale;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('database schema and relationships for branch and warehouse work correctly', function () {
    // 1. Create a Branch
    $branch = Branch::create([
        'name' => 'فرع الاختبار الرئيسي',
        'code' => 'TEST-BR-01',
    ]);
    expect($branch->name)->toBe('فرع الاختبار الرئيسي');

    // 2. Create a Warehouse for the Branch
    $warehouse = Warehouse::create([
        'branch_id' => $branch->id,
        'name' => 'مستودع الاختبار',
        'code' => 'TEST-WH-01',
    ]);
    expect($warehouse->branch->id)->toBe($branch->id);
    expect($branch->warehouses->first()->id)->toBe($warehouse->id);

    // 3. Create a Cashier for the Branch
    $cashier = Cashier::create([
        'branch_id' => $branch->id,
        'name' => 'صراف تجريبي',
        'email' => 'test-cashier@test.com',
        'password' => 'password',
    ]);
    expect($cashier->branch->id)->toBe($branch->id);
    expect($branch->cashiers->first()->id)->toBe($cashier->id);

    // 4. Create a Product and set stock in Warehouse
    $product = Product::create([
        'name' => 'منتج تجريبي',
        'sku' => 'TEST-PROD-01',
        'cost_price' => 10.00,
        'selling_price' => 15.00,
    ]);

    $stock = WarehouseStock::create([
        'warehouse_id' => $warehouse->id,
        'product_id' => $product->id,
        'quantity' => 50,
        'minimum_quantity' => 10,
    ]);

    // Check relationship and helpers
    expect($product->totalStock())->toBe(50);
    expect($product->stockInWarehouse($warehouse))->toBe(50);
    expect($product->isLowStock($warehouse))->toBeFalse();

    // Test low stock alert
    $stock->update(['quantity' => 5]);
    expect($product->isLowStock($warehouse))->toBeTrue();

    // 5. Test Sale associations
    $sale = Sale::create([
        'branch_id' => $branch->id,
        'warehouse_id' => $warehouse->id,
        'cashier_id' => $cashier->id,
        'invoice_number' => 'INV-TEST-001',
        'subtotal' => 15.00,
        'tax_amount' => 2.25,
        'total_amount' => 17.25,
        'amount_paid' => 20.00,
        'change_amount' => 2.75,
    ]);

    expect($sale->branch->id)->toBe($branch->id);
    expect($sale->warehouse->id)->toBe($warehouse->id);
    expect($sale->cashier->id)->toBe($cashier->id);
    expect($branch->sales->first()->id)->toBe($sale->id);
});
