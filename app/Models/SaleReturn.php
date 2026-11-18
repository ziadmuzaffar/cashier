<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'sale_id',
    'cashier_id',
    'return_number',
    'subtotal',
    'tax_amount',
    'total_refunded',
    'reason'
])]
class SaleReturn extends Model
{
    use HasFactory;

    /**
     * Get the sale associated with this return.
     */
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Get the cashier who handled the return.
     */
    public function cashier()
    {
        return $this->belongsTo(Cashier::class);
    }

    /**
     * Get the items in this return.
     */
    public function items()
    {
        return $this->hasMany(SaleReturnItem::class);
    }
}
