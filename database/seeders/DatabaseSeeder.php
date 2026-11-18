<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Cashier;
use App\Models\Branch;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Branches
        $branchRiyadh = Branch::create([
            'name' => 'الفرع الرئيسي - الرياض',
            'code' => 'BR-RUH',
            'address' => 'الرياض، العليا',
            'phone' => '0112223333',
            'status' => true,
        ]);

        $branchJeddah = Branch::create([
            'name' => 'فرع جدة',
            'code' => 'BR-JED',
            'address' => 'جدة، شارع التحلية',
            'phone' => '0124445555',
            'status' => true,
        ]);

        // 2. Create Warehouses
        $whRiyadhMain = Warehouse::create([
            'branch_id' => $branchRiyadh->id,
            'name' => 'مستودع الرياض الرئيسي',
            'code' => 'WH-RUH-01',
            'address' => 'الرياض، السلي',
            'status' => true,
        ]);

        $whRiyadhSub = Warehouse::create([
            'branch_id' => $branchRiyadh->id,
            'name' => 'مستودع الرياض الفرعي',
            'code' => 'WH-RUH-02',
            'address' => 'الرياض، العليا',
            'status' => true,
        ]);

        $whJeddahMain = Warehouse::create([
            'branch_id' => $branchJeddah->id,
            'name' => 'مستودع جدة الرئيسي',
            'code' => 'WH-JED-01',
            'address' => 'جدة، المستودعات',
            'status' => true,
        ]);

        // 3. Create Users (Admins) and Cashiers
        User::create([
            'name' => 'مدير النظام',
            'email' => 'admin@cashier.com',
            'phone' => '0500000000',
            'password' => 'password',
            'branch_id' => $branchRiyadh->id,
        ]);

        Cashier::create([
            'name' => 'صراف 1 (الرياض)',
            'email' => 'cashier@cashier.com',
            'phone' => '0500000001',
            'password' => 'password',
            'status' => true,
            'branch_id' => $branchRiyadh->id,
        ]);

        Cashier::create([
            'name' => 'صراف 2 (جدة)',
            'email' => 'cashier2@cashier.com',
            'phone' => '0500000002',
            'password' => 'password',
            'status' => true,
            'branch_id' => $branchJeddah->id,
        ]);

        // 4. Create Categories
        $drinks = Category::create([
            'name' => 'مشروبات',
            'description' => 'مشروبات غازية وعصائر ومياه',
            'color_code' => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
        ]);

        $foods = Category::create([
            'name' => 'أطعمة',
            'description' => 'وجبات سريعة وشطائر',
            'color_code' => 'bg-emerald-500/10 text-emerald-500 border-emerald-500/20',
        ]);

        $sweets = Category::create([
            'name' => 'حلويات',
            'description' => 'كعك ودونات ومخبوزات حلوة',
            'color_code' => 'bg-amber-500/10 text-amber-500 border-amber-500/20',
        ]);

        $coffee = Category::create([
            'name' => 'قهوة',
            'description' => 'قهوة ساخنة وباردة بمختلف الأنواع',
            'color_code' => 'bg-purple-500/10 text-purple-500 border-purple-500/20',
        ]);

        // 5. Create Products and seed their stocks
        $products = [
            // Drinks
            [
                'category_id' => $drinks->id,
                'name' => 'مياه معدنية 500 مل',
                'sku' => 'DRK-WAT-01',
                'barcode' => '111111',
                'cost_price' => 0.30,
                'selling_price' => 1.00,
                'stocks' => [
                    $whRiyadhMain->id => 60,
                    $whRiyadhSub->id => 20,
                    $whJeddahMain->id => 20,
                ],
                'min_stocks' => [
                    $whRiyadhMain->id => 10,
                    $whRiyadhSub->id => 5,
                    $whJeddahMain->id => 5,
                ],
            ],
            [
                'category_id' => $drinks->id,
                'name' => 'بيبسي علبة',
                'sku' => 'DRK-PEP-02',
                'barcode' => '222222',
                'cost_price' => 1.20,
                'selling_price' => 2.50,
                'stocks' => [
                    $whRiyadhMain->id => 80,
                    $whRiyadhSub->id => 40,
                    $whJeddahMain->id => 30,
                ],
                'min_stocks' => [
                    $whRiyadhMain->id => 15,
                    $whRiyadhSub->id => 10,
                    $whJeddahMain->id => 10,
                ],
            ],
            [
                'category_id' => $drinks->id,
                'name' => 'عصير برتقال طبيعي',
                'sku' => 'DRK-ORA-03',
                'barcode' => '333333',
                'cost_price' => 2.00,
                'selling_price' => 5.00,
                'stocks' => [
                    $whRiyadhMain->id => 30,
                    $whRiyadhSub->id => 10,
                    $whJeddahMain->id => 10,
                ],
                'min_stocks' => [
                    $whRiyadhMain->id => 5,
                    $whRiyadhSub->id => 5,
                    $whJeddahMain->id => 5,
                ],
            ],
            // Foods
            [
                'category_id' => $foods->id,
                'name' => 'برجر دجاج سوبريم',
                'sku' => 'FOD-BUR-01',
                'barcode' => '444444',
                'cost_price' => 7.00,
                'selling_price' => 15.00,
                'stocks' => [
                    $whRiyadhMain->id => 15,
                    $whRiyadhSub->id => 10,
                    $whJeddahMain->id => 5,
                ],
                'min_stocks' => [
                    $whRiyadhMain->id => 5,
                    $whRiyadhSub->id => 2,
                    $whJeddahMain->id => 2,
                ],
            ],
            [
                'category_id' => $foods->id,
                'name' => 'بيتزا خضار حجم وسط',
                'sku' => 'FOD-PIZ-02',
                'barcode' => '555555',
                'cost_price' => 10.00,
                'selling_price' => 25.00,
                'stocks' => [
                    $whRiyadhMain->id => 10,
                    $whRiyadhSub->id => 5,
                    $whJeddahMain->id => 5,
                ],
                'min_stocks' => [
                    $whRiyadhMain->id => 3,
                    $whRiyadhSub->id => 2,
                    $whJeddahMain->id => 2,
                ],
            ],
            [
                'category_id' => $foods->id,
                'name' => 'شطيرة جبن شيدر الحارة',
                'sku' => 'FOD-SND-03',
                'barcode' => '666666',
                'cost_price' => 2.50,
                'selling_price' => 6.00,
                'stocks' => [
                    $whRiyadhMain->id => 20,
                    $whRiyadhSub->id => 10,
                    $whJeddahMain->id => 10,
                ],
                'min_stocks' => [
                    $whRiyadhMain->id => 5,
                    $whRiyadhSub->id => 3,
                    $whJeddahMain->id => 3,
                ],
            ],
            // Sweets
            [
                'category_id' => $sweets->id,
                'name' => 'دونات شوكولاتة بلجيكية',
                'sku' => 'SWT-DON-01',
                'barcode' => '777777',
                'cost_price' => 1.80,
                'selling_price' => 4.50,
                'stocks' => [
                    $whRiyadhMain->id => 15,
                    $whRiyadhSub->id => 5,
                    $whJeddahMain->id => 5,
                ],
                'min_stocks' => [
                    $whRiyadhMain->id => 5,
                    $whRiyadhSub->id => 2,
                    $whJeddahMain->id => 2,
                ],
            ],
            [
                'category_id' => $sweets->id,
                'name' => 'كوكيز برقائق الشوكولاتة',
                'sku' => 'SWT-COK-02',
                'barcode' => '888888',
                'cost_price' => 1.50,
                'selling_price' => 3.50,
                'stocks' => [
                    $whRiyadhMain->id => 4,
                    $whRiyadhSub->id => 2,
                    $whJeddahMain->id => 2,
                ],
                'min_stocks' => [
                    $whRiyadhMain->id => 5,
                    $whRiyadhSub->id => 3,
                    $whJeddahMain->id => 3,
                ],
            ],
            // Coffee
            [
                'category_id' => $coffee->id,
                'name' => 'إسبريسو سينجل',
                'sku' => 'COF-ESP-01',
                'barcode' => '999999',
                'cost_price' => 2.00,
                'selling_price' => 8.00,
                'stocks' => [
                    $whRiyadhMain->id => 50,
                    $whRiyadhSub->id => 20,
                    $whJeddahMain->id => 10,
                ],
                'min_stocks' => [
                    $whRiyadhMain->id => 10,
                    $whRiyadhSub->id => 5,
                    $whJeddahMain->id => 5,
                ],
            ],
            [
                'category_id' => $coffee->id,
                'name' => 'كابتشينو حجم كبير',
                'sku' => 'COF-CAP-02',
                'barcode' => '101010',
                'cost_price' => 3.50,
                'selling_price' => 12.00,
                'stocks' => [
                    $whRiyadhMain->id => 30,
                    $whRiyadhSub->id => 15,
                    $whJeddahMain->id => 15,
                ],
                'min_stocks' => [
                    $whRiyadhMain->id => 8,
                    $whRiyadhSub->id => 5,
                    $whJeddahMain->id => 5,
                ],
            ],
        ];

        foreach ($products as $item) {
            $product = Product::create([
                'category_id' => $item['category_id'],
                'name' => $item['name'],
                'sku' => $item['sku'],
                'barcode' => $item['barcode'],
                'cost_price' => $item['cost_price'],
                'selling_price' => $item['selling_price'],
                'status' => true,
            ]);

            foreach ($item['stocks'] as $whId => $qty) {
                WarehouseStock::create([
                    'warehouse_id' => $whId,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'minimum_quantity' => $item['min_stocks'][$whId] ?? 0,
                ]);
            }
        }

        // 7. Create Sales
        $productWater = Product::where('sku', 'DRK-WAT-01')->first();
        $productPepsi = Product::where('sku', 'DRK-PEP-02')->first();
        $productBurger = Product::where('sku', 'FOD-BUR-01')->first();
        $productEspresso = Product::where('sku', 'COF-ESP-01')->first();
 
        $cashierRiyadh = Cashier::where('email', 'cashier@cashier.com')->first();
        $cashierJeddah = Cashier::where('email', 'cashier2@cashier.com')->first();

        // 6. Create Customers
        $customerAhmed = Customer::create([
            'name' => 'أحمد الرويلي',
            'phone' => '0555555555',
            'email' => 'ahmed@customer.com',
            'address' => 'الرياض، العليا',
            'status' => true,
        ]);

        $customerKhaled = Customer::create([
            'name' => 'خالد العتيبي',
            'phone' => '0566666666',
            'email' => 'khaled@customer.com',
            'address' => 'جدة، الحمراء',
            'status' => true,
        ]);

        // Sale 1: Riyadh branch, Completed, debt, with Ahmed customer
        $sale1 = Sale::create([
            'branch_id' => $branchRiyadh->id,
            'warehouse_id' => $whRiyadhMain->id,
            'cashier_id' => $cashierRiyadh->id,
            'customer_id' => $customerAhmed->id,
            'invoice_number' => 'INV-2026-0001',
            'subtotal' => 31.00,
            'discount_amount' => 5.00,
            'discount_type' => 'fixed',
            'tax_rate' => 15.00,
            'tax_amount' => 3.90, // (31 - 5) * 15% = 3.9
            'total_amount' => 29.90,
            'payment_method' => 'debt',
            'payment_status' => 'partial',
            'amount_paid' => 10.00,
            'change_amount' => 0.00,
            'status' => 'completed',
        ]);

        SaleItem::create([
            'sale_id' => $sale1->id,
            'product_id' => $productBurger->id,
            'product_name' => $productBurger->name,
            'quantity' => 2,
            'unit_price' => 15.00,
            'cost_price' => $productBurger->cost_price,
            'tax_amount' => 4.50,
            'total' => 30.00,
        ]);

        SaleItem::create([
            'sale_id' => $sale1->id,
            'product_id' => $productWater->id,
            'product_name' => $productWater->name,
            'quantity' => 1,
            'unit_price' => 1.00,
            'cost_price' => $productWater->cost_price,
            'tax_amount' => 0.15,
            'total' => 1.00,
        ]);

        // Sale 2: Jeddah branch, Completed, card, with Khaled customer
        $sale2 = Sale::create([
            'branch_id' => $branchJeddah->id,
            'warehouse_id' => $whJeddahMain->id,
            'cashier_id' => $cashierJeddah->id,
            'customer_id' => $customerKhaled->id,
            'invoice_number' => 'INV-2026-0002',
            'subtotal' => 10.50,
            'discount_amount' => 0.00,
            'discount_type' => 'fixed',
            'tax_rate' => 15.00,
            'tax_amount' => 1.58, // 10.50 * 15% = 1.575
            'total_amount' => 12.08,
            'payment_method' => 'card',
            'payment_status' => 'paid',
            'amount_paid' => 12.08,
            'change_amount' => 0.00,
            'status' => 'completed',
        ]);

        SaleItem::create([
            'sale_id' => $sale2->id,
            'product_id' => $productPepsi->id,
            'product_name' => $productPepsi->name,
            'quantity' => 1,
            'unit_price' => 2.50,
            'cost_price' => $productPepsi->cost_price,
            'tax_amount' => 0.38,
            'total' => 2.50,
        ]);

        SaleItem::create([
            'sale_id' => $sale2->id,
            'product_id' => $productEspresso->id,
            'product_name' => $productEspresso->name,
            'quantity' => 1,
            'unit_price' => 8.00,
            'cost_price' => $productEspresso->cost_price,
            'tax_amount' => 1.20,
            'total' => 8.00,
        ]);

        // 8. Create Suppliers
        if (\App\Models\Supplier::count() === 0) {
            $supplier1 = \App\Models\Supplier::create([
                'name' => 'شركة توريدات المشروبات الوطنية',
                'company_name' => 'الوطنية للمشروبات',
                'vat_number' => '310123456700003',
                'email' => 'sales@nationaldrinks.com',
                'phone' => '0551112223',
                'address' => 'المنطقة الصناعية، الرياض',
            ]);
            $supplier2 = \App\Models\Supplier::create([
                'name' => 'مخابز وحلويات النخبة',
                'company_name' => 'مجموعة النخبة الغذائية',
                'vat_number' => '310987654300003',
                'email' => 'info@elitesweets.com',
                'phone' => '0554445556',
                'address' => 'الدمام، السعودية',
            ]);
        } else {
            $supplier1 = \App\Models\Supplier::first();
            $supplier2 = \App\Models\Supplier::skip(1)->first() ?? $supplier1;
        }

        // 9. Create Currencies
        if (\App\Models\Currency::count() === 0) {
            \App\Models\Currency::create([
                'name' => 'ريال يمني',
                'code' => 'YER',
                'symbol' => 'ر.ي',
                'exchange_rate' => 1.0000,
                'is_active' => true,
                'is_default' => true,
            ]);
            \App\Models\Currency::create([
                'name' => 'ريال سعودي',
                'code' => 'SAR',
                'symbol' => 'ر.س',
                'exchange_rate' => 66.0000,
                'is_active' => true,
                'is_default' => false,
            ]);
            \App\Models\Currency::create([
                'name' => 'دولار أمريكي',
                'code' => 'USD',
                'symbol' => '$',
                'exchange_rate' => 250.0000,
                'is_active' => true,
                'is_default' => false,
            ]);
            \App\Models\Currency::create([
                'name' => 'يورو',
                'code' => 'EUR',
                'symbol' => '€',
                'exchange_rate' => 270.0000,
                'is_active' => true,
                'is_default' => false,
            ]);
        }

        // 10. Create Settings
        if (\App\Models\Setting::count() === 0) {
            \App\Models\Setting::create([
                'business_name' => 'نظام كاشير الذكي المطور',
                'tax_number' => '300076543210003',
                'currency' => 'YER',
                'address' => 'الرياض، المملكة العربية السعودية',
                'phone' => '0119998888',
                'footer_text' => 'شكراً لكم على اختياركم نظام كاشير الذكي! نأمل رؤيتكم قريباً.',
            ]);
        }

        // 10. Create Expense Categories & Expenses
        if (\App\Models\ExpenseCategory::count() === 0) {
            $expCat1 = \App\Models\ExpenseCategory::create([
                'name' => 'فواتير ومنافع العامة',
                'description' => 'كهرباء، مياه، إنترنت واتصالات للفرع',
            ]);
            $expCat2 = \App\Models\ExpenseCategory::create([
                'name' => 'إيجارات ومصاريف تشغيلية',
                'description' => 'إيجار مقار الفروع والمخازن والمستودعات',
            ]);

            \App\Models\Expense::create([
                'branch_id' => $branchRiyadh->id,
                'category_id' => $expCat1->id,
                'amount' => 450.50,
                'expense_date' => now()->subDays(5)->format('Y-m-d'),
                'notes' => 'فاتورة كهرباء فرع الرياض لشهر يونيو 2026',
            ]);
            \App\Models\Expense::create([
                'branch_id' => $branchJeddah->id,
                'category_id' => $expCat2->id,
                'amount' => 5000.00,
                'expense_date' => now()->subDays(2)->format('Y-m-d'),
                'notes' => 'دفعة إيجار فرع جدة (نصف سنوي)',
            ]);
        }

        // 11. Create Purchases & Items
        if (\App\Models\Purchase::count() === 0 && isset($supplier1)) {
            $purchase1 = \App\Models\Purchase::create([
                'supplier_id' => $supplier1->id,
                'warehouse_id' => $whRiyadhMain->id,
                'purchase_number' => 'PUR-2026-0001',
                'subtotal' => 240.00,
                'tax_amount' => 36.00,
                'total_amount' => 276.00,
                'status' => 'completed',
                'payment_status' => 'paid',
                'user_id' => 1,
            ]);

            \App\Models\PurchaseItem::create([
                'purchase_id' => $purchase1->id,
                'product_id' => $productPepsi->id,
                'product_name' => $productPepsi->name,
                'quantity' => 200,
                'unit_cost_price' => 1.20,
                'tax_amount' => 36.00,
                'total' => 276.00,
            ]);

            $purchase2 = \App\Models\Purchase::create([
                'supplier_id' => $supplier2->id,
                'warehouse_id' => $whRiyadhMain->id,
                'purchase_number' => 'PUR-2026-0002',
                'subtotal' => 100.00,
                'tax_amount' => 15.00,
                'total_amount' => 115.00,
                'amount_paid' => 15.00,
                'status' => 'completed',
                'payment_status' => 'partial',
                'user_id' => 1,
            ]);

            \App\Models\PurchaseItem::create([
                'purchase_id' => $purchase2->id,
                'product_id' => $productBurger->id,
                'product_name' => $productBurger->name,
                'quantity' => 10,
                'unit_cost_price' => 10.00,
                'tax_amount' => 15.00,
                'total' => 115.00,
            ]);
        }

        // 12. Create Sale Returns
        if (\App\Models\SaleReturn::count() === 0 && isset($sale2)) {
            $return1 = \App\Models\SaleReturn::create([
                'sale_id' => $sale2->id,
                'cashier_id' => $cashierJeddah->id,
                'return_number' => 'RET-2026-0001',
                'subtotal' => 2.50,
                'tax_amount' => 0.38,
                'total_refunded' => 2.88,
                'reason' => 'رغبة العميل في استرجاع مشروب البيبسي لوجود مشكلة بالعلبة',
            ]);

            \App\Models\SaleReturnItem::create([
                'sale_return_id' => $return1->id,
                'product_id' => $productPepsi->id,
                'quantity_returned' => 1,
                'unit_price' => 2.50,
                'tax_amount' => 0.38,
                'total' => 2.88,
            ]);
        }

        // 13. Create Stock Adjustments
        if (\App\Models\StockAdjustment::count() === 0) {
            \App\Models\StockAdjustment::create([
                'warehouse_id' => $whRiyadhMain->id,
                'product_id' => $productBurger->id,
                'user_id' => 1,
                'type' => 'damage',
                'quantity' => 2,
                'notes' => 'تلف في شحنة برجر اللحم بسبب انقطاع التبريد المؤقت',
            ]);
        }

        // 14. Create Stock Transfers
        if (\App\Models\StockTransfer::count() === 0) {
            $transfer1 = \App\Models\StockTransfer::create([
                'from_warehouse_id' => $whRiyadhMain->id,
                'to_warehouse_id' => $whRiyadhSub->id,
                'user_id' => 1,
                'status' => 'completed',
                'transfer_date' => now()->format('Y-m-d'),
                'notes' => 'تحويل كمية من بيبسي علبة لمواجهة الطلب المتزايد بفرع العليا',
            ]);

            \App\Models\StockTransferItem::create([
                'stock_transfer_id' => $transfer1->id,
                'product_id' => $productPepsi->id,
                'quantity' => 50,
            ]);
        }

        // 15. Create Register Shifts
        if (\App\Models\RegisterShift::count() === 0) {
            \App\Models\RegisterShift::create([
                'cashier_id' => $cashierRiyadh->id,
                'branch_id' => $branchRiyadh->id,
                'opened_at' => now()->subHours(8),
                'closed_at' => now()->subHours(2),
                'opening_balance' => 500.00,
                'expected_balance' => 750.50,
                'actual_balance' => 750.50,
                'difference' => 0.00,
                'status' => 'closed',
                'notes' => 'تطابق صندوق الصراف بشكل ممتاز',
            ]);

            \App\Models\RegisterShift::create([
                'cashier_id' => $cashierJeddah->id,
                'branch_id' => $branchJeddah->id,
                'opened_at' => now()->subHours(2),
                'closed_at' => null,
                'opening_balance' => 300.00,
                'expected_balance' => 300.00,
                'actual_balance' => 0.00,
                'difference' => 0.00,
                'status' => 'open',
                'notes' => 'بدء وردية المساء',
            ]);
        }


    }
}
