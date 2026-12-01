<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    use HasFactory;

    public const CHANNEL_OFFLINE = 'offline';
    public const CHANNEL_ONLINE = 'online';

    public const CHANNEL_OPTIONS = [
        self::CHANNEL_OFFLINE => 'Offline (Outlet)',
        self::CHANNEL_ONLINE => 'Online',
    ];

    public const PAYMENT_CASH = 'cash';
    public const PAYMENT_QRIS = 'qris';

    public const PAYMENT_OPTIONS = [
        self::PAYMENT_CASH => 'Cash',
        self::PAYMENT_QRIS => 'QRIS',
    ];

    public const STATUS_PAID = 'paid';
    public const STATUS_UNPAID = 'unpaid';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_OPTIONS = [
        self::STATUS_PAID => 'Lunas',
        self::STATUS_UNPAID => 'Belum Bayar',
        self::STATUS_CANCELLED => 'Dibatalkan',
    ];

    protected $fillable = [
        'invoice_number',
        'user_id',
        'channel',
        'payment_method',
        'payment_status',
        'total_amount',
        'paid_amount',
        'change_amount',
        'notes',
        'sold_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'change_amount' => 'decimal:2',
            'sold_at' => 'datetime',
        ];
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function getChannelLabelAttribute(): string
    {
        return self::CHANNEL_OPTIONS[$this->channel] ?? ucfirst((string) $this->channel);
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return self::PAYMENT_OPTIONS[$this->payment_method] ?? strtoupper((string) $this->payment_method);
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return self::STATUS_OPTIONS[$this->payment_status] ?? ucfirst((string) $this->payment_status);
    }
}