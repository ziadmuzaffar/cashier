<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'inventory_audit_id',
    'product_id',
    'book_quantity',
    'physical_quantity',
    'discrepancy',
    'cost_price',
    'notes'
])]
class InventoryAuditItem extends Model
{
    use HasFactory;

    protected $casts = [
        'cost_price' => 'decimal:2',
    ];

    /**
     * Get the audit session.
     */
    public function audit()
    {
        return $this->belongsTo(InventoryAudit::class, 'inventory_audit_id');
    }

    /**
     * Get the product details.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
