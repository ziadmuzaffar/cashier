<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'supplier_id',
    'warehouse_id',
    'purchase_number',
    'subtotal',
    'tax_amount',
    'total_amount',
    'amount_paid',
    'status',
    'payment_status',
    'user_id'
])]
class Purchase extends Model
{
    use HasFactory;

    /**
     * Get the supplier for the purchase.
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the warehouse for the purchase.
     */
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    /**
     * Get the user who created the purchase.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the items in this purchase.
     */
    public function items()
    {
        return $this->hasMany(PurchaseItem::class);
    }
}
