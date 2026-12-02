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
}