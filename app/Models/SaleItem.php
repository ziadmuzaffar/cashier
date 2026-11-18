<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'sale_id',
    'product_id',
    'product_name',
    'quantity',
    'unit_price',
    'cost_price',
    'tax_amount',
    'total'
])]
class SaleItem extends Model
{
    use HasFactory;

    /**
     * Get the sale that this line item belongs to.
     */
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Get the product sold in this line item.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
