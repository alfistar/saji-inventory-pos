<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    public const STATION_OPTIONS = [
        'Bar' => 'Bar',
        'Dimsum' => 'Dimsum',
        'Mie' => 'Mie',
        'Checker' => 'Checker',
    ];

    protected $fillable = [
        'sku',
        'name',
        'online_name',
        'category',
        'station',
        'price',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function compositions(): HasMany
    {
        return $this->hasMany(ProductMaterial::class);
    }

    public function displayNameForChannel(?string $channel): string
    {
        $isOnline = in_array($channel, ['gofood', 'grabfood', 'shopeefood', 'online'], true);
        if ($isOnline && !empty($this->online_name)) {
            return $this->online_name;
        }

        return $this->name;
    }

    public function maxAvailablePortions(): int
{
    $this->loadMissing('compositions.item');

    if ($this->compositions->isEmpty()) {
        return 999;
    }

    $maxPortions = null;

    foreach ($this->compositions as $comp) {
        $item = $comp->item;
        $needed = (float) $comp->quantity_used;

        if (!$item || $needed <= 0) {
            continue;
        }

        // Alat makan pakai ulang (piring, gelas, dll.) tidak memotong stok & tidak memblokir porsi
        if ($item->is_reusable) {
            continue;
        }

        $available = (int) floor(((float) $item->stock) / $needed);
        $maxPortions = $maxPortions === null ? $available : min($maxPortions, $available);
    }

    return max(0, $maxPortions ?? 0);
}

public function isAvailableForSale(): bool
{
    return $this->is_active && $this->maxAvailablePortions() > 0;
}

public function unavailableReason(): ?string
{
    if (!$this->is_active) {
        return 'Menu nonaktif';
    }

    $this->loadMissing('compositions.item');
    foreach ($this->compositions as $comp) {
        $item = $comp->item;
        $needed = (float) $comp->quantity_used;
        if (!$item || $needed <= 0 || $item->is_reusable) {
            continue;
        }
        if ((float) $item->stock < $needed) {
            return "Stok {$item->name} kurang (butuh {$needed} {$item->unit}, sisa {$item->stock} {$item->unit})";
        }
    }

    return null;
}
}