<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'description'])]
class ExpenseCategory extends Model
{
    use HasFactory;

    /**
     * Get the expenses in this category.
     */
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'category_id');
    }
}
