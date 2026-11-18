<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['supplier_id', 'amount', 'payment_method', 'payment_date', 'notes', 'user_id'])]
class SupplierPayment extends Model
{
    use HasFactory;

    protected $casts = [
        'payment_date' => 'datetime',
    ];

    /**
     * Get the supplier who received the payment.
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the admin user who paid.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
