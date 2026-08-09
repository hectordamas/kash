<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Movement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'type',
        'date',
        'amount',
        'currency',
        'exchange_rate',
        'exchange_rate_source',
        'amount_usd',
        'description',
        'customer_id',
        'supplier_id',
        'category_id',
        'account_id',
        'reference',
        'document_id',
        'status',
        'receivable_id',
        'payable_id',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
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

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function receivable()
    {
        return $this->belongsTo(Receivable::class);
    }

    public function payable()
    {
        return $this->belongsTo(Payable::class);
    }
}
