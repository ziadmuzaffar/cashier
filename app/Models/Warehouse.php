<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['branch_id', 'name', 'code', 'address', 'status'])]
class Warehouse extends Model
{
    use HasFactory;

    /**
     * Get the branch that owns the warehouse.
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Get the stock records for this warehouse.
     */
    public function stocks()
    {
        return $this->hasMany(WarehouseStock::class);
    }

    /**
     * The products stored in this warehouse.
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'warehouse_stocks')
                    ->withPivot('quantity', 'minimum_quantity')
                    ->withTimestamps();
    }

    /**
     * Get the sales where stock was deducted from this warehouse.
     */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Get the stock adjustments made in this warehouse.
     */
    public function stockAdjustments()
    {
        return $this->hasMany(StockAdjustment::class);
    }

    /**
     * Get the inventory audits for this warehouse.
     */
    public function inventoryAudits()
    {
        return $this->hasMany(InventoryAudit::class);
    }
}
