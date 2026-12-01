<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['sku', 'name', 'category', 'price', 'is_active', 'notes'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'is_active' => 'boolean'];
    }

    // Daftar bahan baku / kemasan penyusun produk (satu namespace App\Models)
    public function compositions(): HasMany
    {
        return $this->hasMany(ProductMaterial::class);
    }
}