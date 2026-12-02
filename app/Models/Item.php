<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    public const TYPE_BAHAN = 'bahan';
    public const TYPE_KEMASAN = 'kemasan';
    public const TYPE_ASET = 'aset';

    public const TYPE_OPTIONS = [
        self::TYPE_BAHAN => 'Bahan Baku',
        self::TYPE_KEMASAN => 'Kemasan',
        self::TYPE_ASET => 'Aset Inventaris',
    ];

    protected $fillable = [
        'name',
        'type',
        'is_reusable',
        'category',
        'unit',
        'stock',
        'min_stock',
        'expired_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_reusable' => 'boolean',
            'stock' => 'decimal:2',
            'min_stock' => 'decimal:2',
            'expired_at' => 'date',
        ];
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPE_OPTIONS[$this->type] ?? ucfirst((string) $this->type);
    }

    public function isLowStock(): bool
    {
        return (float) $this->stock <= (float) $this->min_stock;
    }

    public function isExpired(): bool
    {
        return $this->expired_at !== null && $this->expired_at->isPast();
    }

    public function isExpiringSoon(int $days = 7): bool
    {
        if ($this->expired_at === null) {
            return false;
        }

        return !$this->expired_at->isPast() && now()->startOfDay()->diffInDays($this->expired_at->startOfDay(), false) <= $days;
    }
}