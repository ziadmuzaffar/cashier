<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'purchase_id',
    'product_id',
    'product_name',
    'quantity',
    'unit_cost_price',
    'tax_amount',
    'total'
])]
class PurchaseItem extends Model
{
    use HasFactory;

    /**
     * Get the purchase order.
     */
    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    /**
     * Get the product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
