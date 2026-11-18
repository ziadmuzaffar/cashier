<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['branch_id', 'category_id', 'user_id', 'amount', 'expense_date', 'notes'])]
class Expense extends Model
{
    use HasFactory;

    /**
     * Get the branch that logged this expense.
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Get the category of this expense.
     */
    public function category()
    {
        return $this->belongsTo(ExpenseCategory::class, 'category_id');
    }

    /**
     * Get the user who logged this expense.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
