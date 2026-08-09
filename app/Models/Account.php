<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'type',
        'currency',
        'initial_balance',
        'current_balance',
        'is_active',
    ];

    protected $casts = [
        'initial_balance' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function movements()
    {
        return $this->hasMany(Movement::class);
    }

    public function recalculateBalance(): float
    {
        $incomes = $this->movements()
            ->where('type', 'income')
            ->where('status', 'confirmed')
            ->sum('amount');

        $expenses = $this->movements()
            ->where('type', 'expense')
            ->where('status', 'confirmed')
            ->sum('amount');

        $newBalance = $this->initial_balance + $incomes - $expenses;
        $this->update(['current_balance' => $newBalance]);

        return $newBalance;
    }
}
