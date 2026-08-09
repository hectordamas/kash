<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Receivable extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'customer_id',
        'document_number',
        'issue_date',
        'due_date',
        'currency',
        'total_amount',
        'paid_amount',
        'balance',
        'exchange_rate',
        'amount_usd',
        'status',
        'notes',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance' => 'decimal:2',
        'exchange_rate' => 'decimal:4',
        'amount_usd' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function payments()
    {
        return $this->hasMany(ReceivablePayment::class);
    }

    public function recalculateStatus(): void
    {
        $paid = $this->payments()->sum('amount');
        $balance = $this->total_amount - $paid;

        if ($balance <= 0) {
            $status = 'paid';
            $balance = 0;
        } elseif ($paid > 0) {
            $status = 'partial';
        } else {
            $status = ($this->due_date < now()->toDateString()) ? 'overdue' : 'pending';
        }

        $this->update([
            'paid_amount' => $paid,
            'balance' => $balance,
            'status' => $status,
        ]);
    }
}
