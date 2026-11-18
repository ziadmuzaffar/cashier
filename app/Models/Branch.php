<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'code', 'address', 'phone', 'status'])]
class Branch extends Model
{
    use HasFactory;

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Get the warehouses for this branch.
     */
    public function warehouses()
    {
        return $this->hasMany(Warehouse::class);
    }

    /**
     * Get the cashiers assigned to this branch.
     */
    public function cashiers()
    {
        return $this->hasMany(Cashier::class);
    }

    /**
     * Get the users assigned to this branch.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the sales made at this branch.
     */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}
