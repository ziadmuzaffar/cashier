<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'cashier_id',
    'branch_id',
    'opened_at',
    'closed_at',
    'opening_balance',
    'expected_balance',
    'actual_balance',
    'difference',
    'notes',
    'status'
])]
class RegisterShift extends Model
{
    use HasFactory;

    /**
     * Get the cashier of this shift.
     */
    public function cashier()
    {
        return $this->belongsTo(Cashier::class);
    }

    /**
     * Get the branch of this shift.
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'opened_at' => 'datetime',
            'closed_at' => 'datetime',
            'opening_balance' => 'decimal:2',
            'expected_balance' => 'decimal:2',
            'actual_balance' => 'decimal:2',
            'difference' => 'decimal:2',
        ];
    }
}
