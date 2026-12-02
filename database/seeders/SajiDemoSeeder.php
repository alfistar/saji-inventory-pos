<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Product;
use App\Models\ProductMaterial;
use App\Models\Sale;
use App\Models\SaleActionLog;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class SajiDemoSeeder extends Seeder
{
    public function run(): void
    {
        $cashier = User::where('username', 'rani_2')->first() ?? User::first();
        $leader = User::where('username', 'mayang_leader')->first() ?? $cashier;
        $supervisor = User::where('username', 'spv_rungkut')->first() ?? $leader;

        // 1. Master Item: Bahan Baku (10), Kemasan (2), dan Aset Inventaris (9)
        $itemsData = [
            // Bahan Baku
            [
                'name' => 'Biji Kopi House Blend',
                'type' => Item::TYPE_BAHAN,
                'is_reusable' => false,
                'category' => 'Kopi',
                'unit' => 'gr',
                'stock' => 3000,
                'min_stock' => 500,
                'expired_at' => now()->addDays(90)->toDateString(),
                'notes' => 'Blend espresso utama',
            ],
            [
                'name' => 'Biji Kopi Arabika Gayo',
                'type' => Item::TYPE_BAHAN,
                'is_reusable' => false,
                'category' => 'Kopi',
                'unit' => 'gr',
                'stock' => 1200,
                'min_stock' => 400,
                'expired_at' => now()->addDays(75)->toDateString(),
                'notes' => 'Single origin',
            ],
            [
                'name' => 'Susu Cair Full Cream',
                'type' => Item::TYPE_BAHAN,
                'is_reusable' => false,
                'category' => 'Susu & Dairy',
                'unit' => 'ml',
                'stock' => 6000,
                'min_stock' => 2000,
                'expired_at' => now()->addDays(5)->toDateString(),
                'notes' => 'Uji badge Dekat Exp',
            ],
            [
                'name' => 'Kental Manis Putih',
                'type' => Item::TYPE_BAHAN,
                'is_reusable' => false,
                'category' => 'Susu & Dairy',
                'unit' => 'gr',
                'stock' => 2500,
                'min_stock' => 500,
                'expired_at' => now()->addDays(60)->toDateString(),
                'notes' => 'Pemanis kopi susu',
            ],
            [
                'name' => 'Gula Aren Cair',
                'type' => Item::TYPE_BAHAN,
                'is_reusable' => false,
                'category' => 'Pemanis',
                'unit' => 'ml',
                'stock' => 1800,
                'min_stock' => 500,
                'expired_at' => now()->addDays(30)->toDateString(),
                'notes' => 'Gula aren SAJI',
            ],
            [
                'name' => 'Bubuk Matcha Ceremonial',
                'type' => Item::TYPE_BAHAN,
                'is_reusable' => false,
                'category' => 'Powder',
                'unit' => 'gr',
                'stock' => 400, // di bawah min_stock (500 gr) untuk uji badge Stok Minimum
                'min_stock' => 500,
                'expired_at' => now()->addDays(120)->toDateString(),
                'notes' => 'Uji badge Stok Minimum',
            ],
            [
                'name' => 'Bubuk Cokelat Dark',
                'type' => Item::TYPE_BAHAN,
                'is_reusable' => false,
                'category' => 'Powder',
                'unit' => 'gr',
                'stock' => 1500,
                'min_stock' => 300,
                'expired_at' => now()->addDays(150)->toDateString(),
                'notes' => 'Cokelat minuman',
            ],
            [
                'name' => 'Daun Teh Hitam',
                'type' => Item::TYPE_BAHAN,
                'is_reusable' => false,
                'category' => 'Teh',
                'unit' => 'gr',
                'stock' => 800,
                'min_stock' => 200,
                'expired_at' => now()->addDays(180)->toDateString(),
                'notes' => 'Base teh',
            ],
            [
                'name' => 'Es Batu Kristal',
                'type' => Item::TYPE_BAHAN,
                'is_reusable' => false,
                'category' => 'Pendingin',
                'unit' => 'gr',
                'stock' => 10000,
                'min_stock' => 2000,
                'expired_at' => null,
                'notes' => 'Stok es harian',
            ],
            [
                'name' => 'Air Mineral Galon',
                'type' => Item::TYPE_BAHAN,
                'is_reusable' => false,
                'category' => 'Air',
                'unit' => 'ml',
                'stock' => 19000,
                'min_stock' => 5000,
                'expired_at' => null,
                'notes' => '1 galon = 19.000 ml',
            ],

            // Kemasan
            [
                'name' => 'Cup Plastik 14oz + Lid',
                'type' => Item::TYPE_KEMASAN,
                'is_reusable' => false,
                'category' => 'Cup Minuman',
                'unit' => 'pcs',
                'stock' => 200,
                'min_stock' => 50,
                'expired_at' => null,
                'notes' => 'Cup minuman dingin',
            ],
            [
                'name' => 'Cup Kertas Hot 8oz',
                'type' => Item::TYPE_KEMASAN,
                'is_reusable' => false,
                'category' => 'Cup Minuman',
                'unit' => 'pcs',
                'stock' => 120,
                'min_stock' => 40,
                'expired_at' => null,
                'notes' => 'Cup minuman panas',
            ],

            // Aset Inventaris
            [
                'name' => 'Mesin Espresso 2 Group',
                'type' => Item::TYPE_ASET,
                'is_reusable' => true,
                'category' => 'Peralatan Bar',
                'unit' => 'unit',
                'stock' => 1,
                'min_stock' => 1,
                'expired_at' => null,
                'notes' => 'Kondisi prima',
            ],
            [
                'name' => 'Grinder Kopi Elektrik',
                'type' => Item::TYPE_ASET,
                'is_reusable' => true,
                'category' => 'Peralatan Bar',
                'unit' => 'unit',
                'stock' => 2,
                'min_stock' => 1,
                'expired_at' => null,
                'notes' => '2 unit bar',
            ],
            [
                'name' => 'Meja Kayu 4 Kursi',
                'type' => Item::TYPE_ASET,
                'is_reusable' => true,
                'category' => 'Furniture',
                'unit' => 'set',
                'stock' => 8,
                'min_stock' => 5,
                'expired_at' => null,
                'notes' => 'Area dine-in utama',
            ],
            [
                'name' => 'Kursi Bar Besi',
                'type' => Item::TYPE_ASET,
                'is_reusable' => true,
                'category' => 'Furniture',
                'unit' => 'pcs',
                'stock' => 6,
                'min_stock' => 4,
                'expired_at' => null,
                'notes' => 'Area bar',
            ],
            [
                'name' => 'Kulkas Chiller Bahan',
                'type' => Item::TYPE_ASET,
                'is_reusable' => true,
                'category' => 'Pendingin',
                'unit' => 'unit',
                'stock' => 2,
                'min_stock' => 1,
                'expired_at' => null,
                'notes' => 'Penyimpanan susu & bahan',
            ],
            [
                'name' => 'Freezer Box Es Batu',
                'type' => Item::TYPE_ASET,
                'is_reusable' => true,
                'category' => 'Pendingin',
                'unit' => 'unit',
                'stock' => 1,
                'min_stock' => 1,
                'expired_at' => null,
                'notes' => 'Penyimpanan es',
            ],
            [
                'name' => 'Timbangan Digital Kopi',
                'type' => Item::TYPE_ASET,
                'is_reusable' => true,
                'category' => 'Alat Ukur',
                'unit' => 'unit',
                'stock' => 3,
                'min_stock' => 2,
                'expired_at' => null,
                'notes' => 'Akurasi gram',
            ],
            [
                'name' => 'Blender / Milk Steamer',
                'type' => Item::TYPE_ASET,
                'is_reusable' => true,
                'category' => 'Peralatan Bar',
                'unit' => 'unit',
                'stock' => 2,
                'min_stock' => 1,
                'expired_at' => null,
                'notes' => 'Peralatan minuman',
            ],
            [
                'name' => 'Printer Kasir Thermal',
                'type' => Item::TYPE_ASET,
                'is_reusable' => true,
                'category' => 'Kasir & IT',
                'unit' => 'unit',
                'stock' => 2,
                'min_stock' => 1,
                'expired_at' => null,
                'notes' => 'Cetak nota kasir',
            ],
        ];

        $items = [];
        foreach ($itemsData as $data) {
            $items[$data['name']] = Item::updateOrCreate(
                ['name' => $data['name'], 'type' => $data['type']],
                $data
            );
        }

        // 2. Master Produk / Menu Bar (MNU-01 s.d. MNU-09) & Komposisi Bahan
        $productsSpec = [
            [
                'sku' => 'MNU-01',
                'name' => 'Es Kopi Susu SAJI',
                'online_name' => 'Es Kopi Susu SAJI (14oz)',
                'category' => 'Kopi',
                'station' => 'Bar',
                'price' => 18000,
                'is_active' => true,
                'notes' => 'Signature kopi susu gula aren',
                'materials' => [
                    'Biji Kopi House Blend' => 18,
                    'Susu Cair Full Cream' => 120,
                    'Gula Aren Cair' => 25,
                    'Cup Plastik 14oz + Lid' => 1,
                    'Es Batu Kristal' => 120,
                ],
            ],
            [
                'sku' => 'MNU-02',
                'name' => 'Kopi Susu Gula Aren',
                'online_name' => 'Kopi Susu Gula Aren (14oz)',
                'category' => 'Kopi',
                'station' => 'Bar',
                'price' => 20000,
                'is_active' => true,
                'notes' => 'Porsi gula aren & susu lebih creamy',
                'materials' => [
                    'Biji Kopi House Blend' => 18,
                    'Susu Cair Full Cream' => 130,
                    'Gula Aren Cair' => 30,
                    'Cup Plastik 14oz + Lid' => 1,
                    'Es Batu Kristal' => 120,
                ],
            ],
            [
                'sku' => 'MNU-03',
                'name' => 'Americano Panas',
                'online_name' => 'Hot Americano Arabika Gayo (8oz)',
                'category' => 'Kopi',
                'station' => 'Bar',
                'price' => 15000,
                'is_active' => true,
                'notes' => 'Single origin Arabika Gayo panas',
                'materials' => [
                    'Biji Kopi Arabika Gayo' => 16,
                    'Air Mineral Galon' => 180,
                    'Cup Kertas Hot 8oz' => 1,
                ],
            ],
            [
                'sku' => 'MNU-04',
                'name' => 'Es Americano',
                'online_name' => 'Iced Americano Arabika Gayo (14oz)',
                'category' => 'Kopi',
                'station' => 'Bar',
                'price' => 16000,
                'is_active' => true,
                'notes' => 'Single origin Arabika Gayo dingin',
                'materials' => [
                    'Biji Kopi Arabika Gayo' => 16,
                    'Air Mineral Galon' => 150,
                    'Cup Plastik 14oz + Lid' => 1,
                    'Es Batu Kristal' => 120,
                ],
            ],
            [
                'sku' => 'MNU-05',
                'name' => 'Cappuccino Hangat',
                'online_name' => 'Hot Cappuccino (8oz)',
                'category' => 'Kopi',
                'station' => 'Bar',
                'price' => 21000,
                'is_active' => true,
                'notes' => 'Espresso house blend dengan susu hangat',
                'materials' => [
                    'Biji Kopi House Blend' => 18,
                    'Susu Cair Full Cream' => 150,
                    'Cup Kertas Hot 8oz' => 1,
                ],
            ],
            [
                'sku' => 'MNU-06',
                'name' => 'Es Matcha Latte',
                'online_name' => 'Iced Ceremonial Matcha Latte (14oz)',
                'category' => 'Non-Kopi',
                'station' => 'Bar',
                'price' => 22000,
                'is_active' => true,
                'notes' => 'Bubuk matcha ceremonial & susu full cream',
                'materials' => [
                    'Bubuk Matcha Ceremonial' => 10,
                    'Susu Cair Full Cream' => 140,
                    'Kental Manis Putih' => 20,
                    'Cup Plastik 14oz + Lid' => 1,
                    'Es Batu Kristal' => 120,
                ],
            ],
            [
                'sku' => 'MNU-07',
                'name' => 'Es Cokelat Dark',
                'online_name' => 'Iced Dark Chocolate (14oz)',
                'category' => 'Non-Kopi',
                'station' => 'Bar',
                'price' => 20000,
                'is_active' => true,
                'notes' => 'Cokelat dark pekat dengan susu dingin',
                'materials' => [
                    'Bubuk Cokelat Dark' => 25,
                    'Susu Cair Full Cream' => 140,
                    'Cup Plastik 14oz + Lid' => 1,
                    'Es Batu Kristal' => 120,
                ],
            ],
            [
                'sku' => 'MNU-08',
                'name' => 'Es Teh Manis',
                'online_name' => 'Es Teh Manis (14oz)',
                'category' => 'Teh',
                'station' => 'Bar',
                'price' => 8000,
                'is_active' => true,
                'notes' => 'Seduhan daun teh hitam dingin',
                'materials' => [
                    'Daun Teh Hitam' => 5,
                    'Kental Manis Putih' => 15,
                    'Air Mineral Galon' => 150,
                    'Cup Plastik 14oz + Lid' => 1,
                    'Es Batu Kristal' => 100,
                ],
            ],
            [
                'sku' => 'MNU-09',
                'name' => 'Teh Tarik Hangat',
                'online_name' => 'Teh Tarik Hangat (8oz)',
                'category' => 'Teh',
                'station' => 'Bar',
                'price' => 12000,
                'is_active' => true,
                'notes' => 'Teh hitam hangat berpadu susu & kental manis',
                'materials' => [
                    'Daun Teh Hitam' => 6,
                    'Susu Cair Full Cream' => 100,
                    'Kental Manis Putih' => 20,
                    'Cup Kertas Hot 8oz' => 1,
                ],
            ],
        ];

        $products = [];
        foreach ($productsSpec as $spec) {
            $materials = $spec['materials'];
            unset($spec['materials']);

            $product = Product::updateOrCreate(
                ['sku' => $spec['sku']],
                $spec
            );
            $products[$spec['sku']] = $product;

            foreach ($materials as $itemName => $qtyUsed) {
                if (isset($items[$itemName])) {
                    ProductMaterial::updateOrCreate(
                        ['product_id' => $product->id, 'item_id' => $items[$itemName]->id],
                        ['quantity_used' => $qtyUsed]
                    );
                }
            }
        }

        // 3. Catatan Stock Movement (waste & restock)
        StockMovement::firstOrCreate(
            [
                'item_id' => $items['Bubuk Matcha Ceremonial']->id,
                'type' => StockMovement::TYPE_DAMAGE,
                'notes' => 'Seed waste bar: tumpah saat penakaran pagi',
            ],
            [
                'user_id' => $leader?->id,
                'quantity' => 50,
                'stock_before' => 450,
                'stock_after' => 400,
                'occurred_at' => now()->setTime(8, 45),
            ]
        );

        StockMovement::firstOrCreate(
            [
                'item_id' => $items['Susu Cair Full Cream']->id,
                'type' => StockMovement::TYPE_IN,
                'notes' => 'Seed restock bar: pengiriman susu chiller',
            ],
            [
                'user_id' => $supervisor?->id,
                'quantity' => 2000,
                'stock_before' => 4000,
                'stock_after' => 6000,
                'occurred_at' => now()->subDays(1)->setTime(13, 30),
            ]
        );

        // 4. Transaksi Penjualan 7 Hari Terakhir + Hari Ini + Log Void
        $dailyConfigs = [
            ['days_ago' => 6, 'inv' => 'INV-BAR-006', 'channel' => Sale::CHANNEL_OFFLINE, 'pay' => Sale::PAYMENT_CASH, 'sku' => 'MNU-01', 'qty' => 8, 'status' => Sale::STATUS_PAID],
            ['days_ago' => 5, 'inv' => 'INV-BAR-005', 'channel' => Sale::CHANNEL_DINE_IN, 'pay' => Sale::PAYMENT_QRIS, 'sku' => 'MNU-06', 'qty' => 4, 'status' => Sale::STATUS_PAID],
            ['days_ago' => 4, 'inv' => 'INV-BAR-004', 'channel' => Sale::CHANNEL_GOFOOD, 'pay' => Sale::PAYMENT_GOPAY, 'sku' => 'MNU-02', 'qty' => 6, 'status' => Sale::STATUS_PAID],
            ['days_ago' => 3, 'inv' => 'INV-BAR-003', 'channel' => Sale::CHANNEL_GRABFOOD, 'pay' => Sale::PAYMENT_OVO, 'sku' => 'MNU-07', 'qty' => 5, 'status' => Sale::STATUS_PAID],
            ['days_ago' => 2, 'inv' => 'INV-BAR-002', 'channel' => Sale::CHANNEL_SHOPEEFOOD, 'pay' => Sale::PAYMENT_SHOPEEPAY, 'sku' => 'MNU-04', 'qty' => 5, 'status' => Sale::STATUS_PAID],
            ['days_ago' => 1, 'inv' => 'INV-BAR-001', 'channel' => Sale::CHANNEL_OFFLINE, 'pay' => Sale::PAYMENT_CASH, 'sku' => 'MNU-08', 'qty' => 6, 'status' => Sale::STATUS_PAID],
            ['days_ago' => 0, 'inv' => 'INV-BAR-TODAY-1', 'channel' => Sale::CHANNEL_DINE_IN, 'pay' => Sale::PAYMENT_QRIS, 'sku' => 'MNU-01', 'qty' => 4, 'status' => Sale::STATUS_PAID],
            ['days_ago' => 0, 'inv' => 'INV-BAR-TODAY-2', 'channel' => Sale::CHANNEL_TAKEAWAY, 'pay' => Sale::PAYMENT_CASH, 'sku' => 'MNU-05', 'qty' => 2, 'status' => Sale::STATUS_PAID],
        ];

        foreach ($dailyConfigs as $cfg) {
            /** @var Product $prod */
            $prod = $products[$cfg['sku']];
            $total = round((float) $prod->price * $cfg['qty'], 2);
            $soldAt = Carbon::today()->subDays($cfg['days_ago'])->setTime(11 + ($cfg['days_ago'] % 6), 15);

            $sale = Sale::firstOrCreate(
                ['invoice_number' => $cfg['inv']],
                [
                    'user_id' => $cashier?->id,
                    'channel' => $cfg['channel'],
                    'customer_name' => 'Pelanggan Bar',
                    'payment_method' => $cfg['pay'],
                    'payment_status' => $cfg['status'],
                    'total_amount' => $total,
                    'discount_amount' => 0,
                    'paid_amount' => $total,
                    'change_amount' => 0,
                    'notes' => 'Data demo SAJI POS Bar',
                    'sold_at' => $soldAt,
                ]
            );

            SaleItem::firstOrCreate(
                [
                    'sale_id' => $sale->id,
                    'item_name' => $prod->displayNameForChannel($cfg['channel']),
                ],
                [
                    'item_id' => null,
                    'unit' => 'gelas',
                    'quantity' => $cfg['qty'],
                    'unit_price' => $prod->price,
                    'subtotal' => $total,
                ]
            );
        }

        $cancelledSale = Sale::firstOrCreate(
            ['invoice_number' => 'INV-BAR-VOID-1'],
            [
                'user_id' => $cashier?->id,
                'channel' => Sale::CHANNEL_DINE_IN,
                'customer_name' => 'Bar Seat 02',
                'payment_method' => Sale::PAYMENT_CASH,
                'payment_status' => Sale::STATUS_CANCELLED,
                'total_amount' => 22000,
                'discount_amount' => 0,
                'paid_amount' => 22000,
                'change_amount' => 0,
                'notes' => 'Dibatalkan sebelum diracik',
                'sold_at' => now()->subHours(1),
            ]
        );

        SaleActionLog::firstOrCreate(
            [
                'sale_id' => $cancelledSale->id,
                'action' => 'void',
                'reason' => 'Pelanggan mengganti pesanan sebelum dibuat',
            ],
            [
                'user_id' => $leader?->id,
                'amount' => 22000,
                'proof_code' => 'VOID-BAR-01',
                'acted_at' => now()->subHours(1),
            ]
        );
    }
}