<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Product;
use App\Models\ProductMaterial;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;

class SajiDemoSeeder extends Seeder
{
    public function run(): void
    {
        $cashier = User::first();

        // Seed data bahan baku, kemasan, dan aset inventaris dasar
        $kopi = Item::firstOrCreate(
            ['name' => 'Biji Kopi Espresso', 'type' => Item::TYPE_BAHAN],
            ['category' => 'Kopi', 'unit' => 'gr', 'stock' => 2500, 'min_stock' => 500, 'expired_at' => now()->addMonths(3)]
        );
        $susu = Item::firstOrCreate(
            ['name' => 'Susu Cair UHT', 'type' => Item::TYPE_BAHAN],
            ['category' => 'Susu', 'unit' => 'ml', 'stock' => 8000, 'min_stock' => 2000, 'expired_at' => now()->addDays(10)]
        );
        $cup = Item::firstOrCreate(
            ['name' => 'Cup Plastik 14oz', 'type' => Item::TYPE_KEMASAN],
            ['category' => 'Cup', 'unit' => 'pcs', 'stock' => 300, 'min_stock' => 50]
        );
        Item::firstOrCreate(
            ['name' => 'Mesin Espresso Kopi', 'type' => Item::TYPE_ASET],
            ['category' => 'Peralatan Bar', 'unit' => 'unit', 'stock' => 1, 'min_stock' => 1]
        );

        // Seed produk & komposisi bahan agar alur kasir memotong stok otomatis
        $latte = Product::firstOrCreate(
            ['sku' => 'MNU-LATTE'],
            ['name' => 'Es Kopi Susu SAJI', 'category' => 'Kopi', 'price' => 18000, 'is_active' => true]
        );

        ProductMaterial::firstOrCreate(
            ['product_id' => $latte->id, 'item_id' => $kopi->id],
            ['quantity_used' => 18]
        );
        ProductMaterial::firstOrCreate(
            ['product_id' => $latte->id, 'item_id' => $susu->id],
            ['quantity_used' => 150]
        );
        ProductMaterial::firstOrCreate(
            ['product_id' => $latte->id, 'item_id' => $cup->id],
            ['quantity_used' => 1]
        );

        // Seed 1 transaksi contoh jika belum ada nota dummy
        if (!Sale::where('invoice_number', 'INV-DEMO-001')->exists()) {
            $sale = Sale::create([
                'invoice_number' => 'INV-DEMO-001',
                'user_id' => $cashier?->id,
                'channel' => Sale::CHANNEL_OFFLINE,
                'payment_method' => Sale::PAYMENT_CASH,
                'payment_status' => Sale::STATUS_PAID,
                'total_amount' => 36000,
                'paid_amount' => 50000,
                'change_amount' => 14000,
                'notes' => 'Data uji alur kasir',
                'sold_at' => now(),
            ]);

            SaleItem::create([
                'sale_id' => $sale->id,
                'item_id' => null,
                'item_name' => $latte->name,
                'unit' => 'porsi',
                'quantity' => 2,
                'unit_price' => 18000,
                'subtotal' => 36000,
            ]);

            StockMovement::create([
                'item_id' => $cup->id,
                'user_id' => $cashier?->id,
                'type' => StockMovement::TYPE_USAGE,
                'quantity' => 2,
                'stock_before' => 302,
                'stock_after' => 300,
                'notes' => 'Penjualan nota INV-DEMO-001',
                'occurred_at' => now(),
            ]);
        }
    }
}