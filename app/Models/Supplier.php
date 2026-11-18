<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'company_name', 'vat_number', 'email', 'phone', 'address'])]
class Supplier extends Model
{
    use HasFactory;

    /**
     * Get the purchases associated with this supplier.
     */
    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * Get the payments made to this supplier.
     */
    public function payments()
    {
        return $this->hasMany(SupplierPayment::class);
    }
}
