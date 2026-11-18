<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'sale_return_id',
    'product_id',
    'quantity_returned',
    'unit_price',
    'tax_amount',
    'total'
])]
class SaleReturnItem extends Model
{
    use HasFactory;

    /**
     * Get the return order.
     */
    public function saleReturn()
    {
        return $this->belongsTo(SaleReturn::class);
    }

    /**
     * Get the product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
