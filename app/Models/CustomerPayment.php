<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['customer_id', 'amount', 'payment_method', 'payment_date', 'notes', 'cashier_id'])]
class CustomerPayment extends Model
{
    use HasFactory;

    protected $casts = [
        'payment_date' => 'datetime',
    ];

    /**
     * Get the customer who made the payment.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the cashier who received the payment.
     */
    public function cashier()
    {
        return $this->belongsTo(Cashier::class);
    }
}
