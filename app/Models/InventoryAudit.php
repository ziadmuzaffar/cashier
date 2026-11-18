<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'warehouse_id',
    'user_id',
    'status',
    'audit_date',
    'notes',
    'total_items_counted',
    'total_discrepancy_qty',
    'total_discrepancy_value'
])]
class InventoryAudit extends Model
{
    use HasFactory;

    protected $casts = [
        'audit_date' => 'date',
        'total_discrepancy_value' => 'decimal:2',
    ];

    /**
     * Get the warehouse audited.
     */
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    /**
     * Get the user who conducted the audit.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the items counted in the audit.
     */
    public function items()
    {
        return $this->hasMany(InventoryAuditItem::class);
    }
}
