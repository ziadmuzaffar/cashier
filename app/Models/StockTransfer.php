<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'from_warehouse_id',
    'to_warehouse_id',
    'user_id',
    'status',
    'transfer_date',
    'notes'
])]
class StockTransfer extends Model
{
    use HasFactory;

    /**
     * Get the origin warehouse.
     */
    public function fromWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'from_warehouse_id');
    }

    /**
     * Get the destination warehouse.
     */
    public function toWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'to_warehouse_id');
    }

    /**
     * Get the user who initiated the transfer.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the items in this transfer.
     */
    public function items()
    {
        return $this->hasMany(StockTransferItem::class);
    }
}
