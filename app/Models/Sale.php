<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'branch_id',
    'warehouse_id',
    'cashier_id',
    'customer_id',
    'invoice_number',
    'subtotal',
    'discount_amount',
    'discount_type',
    'tax_rate',
    'tax_amount',
    'total_amount',
    'payment_method',
    'payment_status',
    'amount_paid',
    'change_amount',
    'status',
    'refunded_at'
])]
class Sale extends Model
{
    use HasFactory;

    /**
     * Get the customer for the sale.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the cashier who processed the sale.
     */
    public function cashier()
    {
        return $this->belongsTo(Cashier::class);
    }

    /**
     * Get the line items for this sale.
     */
    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }

    /**
     * Get the branch where the sale occurred.
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Get the warehouse from which stock was deducted.
     */
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    /**
     * Check if the sale is fully refunded.
     */
    public function isRefunded(): bool
    {
        return $this->status === 'refunded';
    }
}
