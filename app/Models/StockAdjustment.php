<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['warehouse_id', 'product_id', 'user_id', 'type', 'quantity', 'notes'])]
class StockAdjustment extends Model
{
    use HasFactory;

    /**
     * Get the product that was adjusted.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the user who made the adjustment.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the warehouse where stock was adjusted.
     */
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
}
