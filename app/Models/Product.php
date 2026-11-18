<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'category_id',
    'name',
    'sku',
    'barcode',
    'cost_price',
    'selling_price',
    'minimum_quantity',
    'image_path',
    'status'
])]
class Product extends Model
{
    use HasFactory;

    /**
     * Get the category that owns the product.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the sale items that sold this product.
     */
    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    /**
     * Get the stock adjustments for this product.
     */
    public function stockAdjustments()
    {
        return $this->hasMany(StockAdjustment::class);
    }

    /**
     * Get the stock records for this product across warehouses.
     */
    public function warehouseStocks()
    {
        return $this->hasMany(WarehouseStock::class);
    }

    /**
     * Alias for warehouseStocks to support POS queries.
     */
    public function stocks()
    {
        return $this->hasMany(WarehouseStock::class);
    }

    /**
     * The warehouses storing this product.
     */
    public function warehouses()
    {
        return $this->belongsToMany(Warehouse::class, 'warehouse_stocks')
                    ->withPivot('quantity', 'minimum_quantity')
                    ->withTimestamps();
    }

    /**
     * Check if product is low in stock (either globally or in a specific warehouse).
     */
    public function isLowStock(Warehouse|int|null $warehouse = null): bool
    {
        if ($warehouse) {
            $warehouseId = $warehouse instanceof Warehouse ? $warehouse->id : $warehouse;
            $stock = $this->warehouseStocks()->where('warehouse_id', $warehouseId)->first();
            return $stock ? ($stock->quantity <= $stock->minimum_quantity) : true;
        }

        return $this->totalStock() <= ($this->minimum_quantity ?? 0);
    }

    /**
     * Get the total stock quantity across all warehouses.
     */
    public function totalStock(): int
    {
        return $this->warehouseStocks()->sum('quantity');
    }

    /**
     * Get the stock quantity in a specific warehouse.
     */
    public function stockInWarehouse(Warehouse|int $warehouse): int
    {
        $warehouseId = $warehouse instanceof Warehouse ? $warehouse->id : $warehouse;
        return $this->warehouseStocks()->where('warehouse_id', $warehouseId)->value('quantity') ?? 0;
    }

    /**
     * Scope for active products.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
