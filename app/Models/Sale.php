<?php

namespace App\Models;

use App\Models\SaleActionLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    use HasFactory;

    public const CHANNEL_DINE_IN = 'dine_in';
    public const CHANNEL_TAKEAWAY = 'takeaway';
    public const CHANNEL_GOFOOD = 'gofood';
    public const CHANNEL_GRABFOOD = 'grabfood';
    public const CHANNEL_SHOPEEFOOD = 'shopeefood';
    public const CHANNEL_OFFLINE = 'offline';
    public const CHANNEL_ONLINE = 'online';

    public const CHANNEL_OPTIONS = [
        self::CHANNEL_DINE_IN => 'Dine-In (Eyala)',
        self::CHANNEL_TAKEAWAY => 'Takeaway (Eyala)',
        self::CHANNEL_GOFOOD => 'GoFood (Miejol)',
        self::CHANNEL_GRABFOOD => 'GrabFood (Miejol)',
        self::CHANNEL_SHOPEEFOOD => 'ShopeeFood (Miejol)',
        self::CHANNEL_OFFLINE => 'Offline (Outlet)',
        self::CHANNEL_ONLINE => 'Online',
    ];

    public const PAYMENT_CASH = 'cash';
    public const PAYMENT_DEBIT = 'debit';
    public const PAYMENT_GOPAY = 'gopay';
    public const PAYMENT_OVO = 'ovo';
    public const PAYMENT_QRIS = 'qris';
    public const PAYMENT_SHOPEEPAY = 'shopeepay';
    public const PAYMENT_QPON = 'qpon';

    public const PAYMENT_OPTIONS = [
        self::PAYMENT_CASH => 'CASH',
        self::PAYMENT_DEBIT => 'DEBIT',
        self::PAYMENT_GOPAY => 'GOPAY',
        self::PAYMENT_OVO => 'OVO',
        self::PAYMENT_QRIS => 'QRIS',
        self::PAYMENT_SHOPEEPAY => 'SHOPEEPAY',
        self::PAYMENT_QPON => 'QPON',
    ];

    public const STATUS_PAID = 'paid';
    public const STATUS_UNPAID = 'unpaid';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_REFUNDED = 'refunded';
    public const STATUS_COMPENSATED = 'compensated';

    public const STATUS_OPTIONS = [
        self::STATUS_PAID => 'Lunas (PAID)',
        self::STATUS_UNPAID => 'Belum Bayar',
        self::STATUS_CANCELLED => 'Void / Dibatalkan',
        self::STATUS_REFUNDED => 'Refund',
        self::STATUS_COMPENSATED => 'Kompensasi',
    ];

    public const FULFILLMENT_CHECKER = 'checker';
    public const FULFILLMENT_READY = 'ready';
    public const FULFILLMENT_COMPLETED = 'completed';

    public const FULFILLMENT_OPTIONS = [
        self::FULFILLMENT_CHECKER => 'Di Checker',
        self::FULFILLMENT_READY => 'Siap',
        self::FULFILLMENT_COMPLETED => 'Selesai',
    ];

    protected $fillable = [
        'invoice_number',
        'user_id',
        'channel',
        'reference_code',
        'customer_name',
        'payment_method',
        'payment_proof',
        'payment_status',
        'fulfillment_status',
        'fulfillment_updated_at',
        'total_amount',
        'discount_amount',
        'paid_amount',
        'change_amount',
        'notes',
        'sold_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'change_amount' => 'decimal:2',
            'fulfillment_updated_at' => 'datetime',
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

    public function actionLogs(): HasMany
    {
        return $this->hasMany(SaleActionLog::class)->latest('acted_at');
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

    public function getFulfillmentStatusLabelAttribute(): string
    {
        $key = (string) ($this->fulfillment_status ?? self::FULFILLMENT_CHECKER);

        return self::FULFILLMENT_OPTIONS[$key] ?? self::FULFILLMENT_OPTIONS[self::FULFILLMENT_CHECKER];
    }

    public function getFulfillmentBadgeClassAttribute(): string
    {
        return match ($this->fulfillment_status ?? self::FULFILLMENT_CHECKER) {
            self::FULFILLMENT_READY => 'bg-info text-dark',
            self::FULFILLMENT_COMPLETED => 'bg-success',
            default => 'bg-warning text-dark',
        };
    }
}