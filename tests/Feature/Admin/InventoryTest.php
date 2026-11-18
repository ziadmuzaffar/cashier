<?php

use App\Models\User;
use App\Models\Branch;
use App\Models\Warehouse;
use App\Models\Category;
use App\Models\Product;
use App\Models\WarehouseStock;
use App\Models\InventoryAudit;
use App\Models\InventoryAuditItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::create([
        'name' => 'Super Admin',
        'email' => 'admin@test.com',
        'password' => bcrypt('password'),
    ]);
    $this->actingAs($this->admin);

    $this->branch = Branch::create(['name' => 'فرع الرياض']);
    $this->warehouse = Warehouse::create([
        'branch_id' => $this->branch->id,
        'name' => 'المستودع الرئيسي',
        'code' => 'WH01',
        'status' => true
    ]);
    $this->category = Category::create(['name' => 'إلكترونيات']);
    $this->product = Product::create([
        'category_id' => $this->category->id,
        'name' => 'شاحن سريع',
        'sku' => 'CH01',
        'barcode' => '123456789',
        'cost_price' => 20.00,
        'selling_price' => 35.00,
        'status' => true
    ]);
    $this->stock = WarehouseStock::create([
        'warehouse_id' => $this->warehouse->id,
        'product_id' => $this->product->id,
        'quantity' => 10,
        'minimum_quantity' => 2
    ]);
});

test('admin can see inventory dashboard', function () {
    $response = $this->get(route('admin.inventory.index'));
    $response->assertStatus(200);
    $response->assertSee('شاحن سريع');
});

test('admin can see inventory create page', function () {
    $response = $this->get(route('admin.inventory.create', ['warehouse_id' => $this->warehouse->id]));
    $response->assertStatus(200);
    $response->assertSee('شاحن سريع');
});

test('admin can store inventory audit and adjust stock', function () {
    $response = $this->post(route('admin.inventory.store'), [
        'warehouse_id' => $this->warehouse->id,
        'audit_date' => date('Y-m-d'),
        'notes' => 'جرد تجريبي',
        'counts' => [
            [
                'product_id' => $this->product->id,
                'physical_qty' => 15,
                'notes' => 'زيادة 5 حبات'
            ]
        ]
    ]);

    // Check redirection and session
    $audit = InventoryAudit::first();
    $this->assertNotNull($audit);
    $response->assertRedirect(route('admin.inventory.show', $audit->id));

    // Check database changes
    $this->assertDatabaseHas('inventory_audits', [
        'warehouse_id' => $this->warehouse->id,
        'total_items_counted' => 1,
        'total_discrepancy_qty' => 5,
        'total_discrepancy_value' => 100.00, // 5 * 20.00 cost price
    ]);

    $this->assertDatabaseHas('inventory_audit_items', [
        'inventory_audit_id' => $audit->id,
        'product_id' => $this->product->id,
        'book_quantity' => 10,
        'physical_quantity' => 15,
        'discrepancy' => 5,
    ]);

    // Warehouse stock must be updated to 15
    $this->assertDatabaseHas('warehouse_stocks', [
        'warehouse_id' => $this->warehouse->id,
        'product_id' => $this->product->id,
        'quantity' => 15,
    ]);

    // Stock adjustment record must be created
    $this->assertDatabaseHas('stock_adjustments', [
        'warehouse_id' => $this->warehouse->id,
        'product_id' => $this->product->id,
        'type' => 'addition',
        'quantity' => 5,
    ]);
});
