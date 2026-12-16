<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    use HasFactory;

    public const TYPE_IN = 'in';
    public const TYPE_OUT = 'out';
    public const TYPE_USAGE = 'usage';
    public const TYPE_DAMAGE = 'damage';
    public const TYPE_ADJUSTMENT = 'adjustment';

    public const TYPE_OPTIONS = [
        self::TYPE_IN => 'Barang Masuk',
        self::TYPE_OUT => 'Barang Keluar',
        self::TYPE_USAGE => 'Pemakaian Operasional',
        self::TYPE_DAMAGE => 'Barang Rusak / Kedaluwarsa',
        self::TYPE_ADJUSTMENT => 'Penyesuaian Stok',
    ];

    protected $fillable = [
        'item_id',
        'user_id',
        'type',
        'quantity',
        'stock_before',
        'stock_after',
        'notes',
        'evidence_path',
        'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'stock_before' => 'decimal:2',
            'stock_after' => 'decimal:2',
            'occurred_at' => 'datetime',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPE_OPTIONS[$this->type] ?? ucfirst((string) $this->type);
    }

    public function isStockIncrease(): bool
    {
        return in_array($this->type, [self::TYPE_IN], true)
            || ($this->type === self::TYPE_ADJUSTMENT && (float) $this->stock_after >= (float) $this->stock_before);
    }
}