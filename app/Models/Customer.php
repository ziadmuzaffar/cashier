<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'phone', 'email', 'address', 'status'])]
class Customer extends Model
{
    use HasFactory;

    /**
     * Get the sales associated with this customer.
     */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Get the payment logs associated with this customer.
     */
    public function payments()
    {
        return $this->hasMany(CustomerPayment::class);
    }

    /**
     * Calculate total sales amount.
     */
    public function totalSalesAmount()
    {
        return $this->sales()->where('status', 'completed')->sum('total_amount');
    }

    /**
     * Calculate total paid amount on sales.
     */
    public function totalPaidAmount()
    {
        return $this->sales()->where('status', 'completed')->sum('amount_paid');
    }

    /**
     * Calculate remaining debt.
     */
    public function remainingDebt()
    {
        return $this->totalSalesAmount() - $this->totalPaidAmount();
    }
}
