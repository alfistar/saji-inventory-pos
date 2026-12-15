<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyClosing extends Model
{
    protected $fillable = [
        'closing_date',
        'user_id',
        'paid_transactions',
        'unpaid_transactions',
        'cancelled_transactions',
        'gross_sales',
        'cash_total',
        'non_cash_total',
        'physical_cash',
        'cash_diff',
        'notes',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'closing_date' => 'date',
            'paid_transactions' => 'integer',
            'unpaid_transactions' => 'integer',
            'cancelled_transactions' => 'integer',
            'gross_sales' => 'decimal:2',
            'cash_total' => 'decimal:2',
            'non_cash_total' => 'decimal:2',
            'physical_cash' => 'decimal:2',
            'cash_diff' => 'decimal:2',
            'closed_at' => 'datetime',
        ];
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}