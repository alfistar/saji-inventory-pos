<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalItems = Item::count();
        $lowStockCount = Item::whereColumn('stock', '<=', 'min_stock')->count();

        $criticalStockItems = Item::whereColumn('stock', '<=', 'min_stock')
            ->orderByRaw('CASE WHEN stock <= 0 THEN 0 ELSE 1 END')
            ->orderBy('name')
            ->get();
        $criticalStockCount = $criticalStockItems->count();

        $damageTodayCount = StockMovement::where('type', StockMovement::TYPE_DAMAGE)
            ->whereDate('occurred_at', today())
            ->count();

        $todaySalesTotal = (float) Sale::whereDate('sold_at', today())
            ->where('payment_status', '!=', Sale::STATUS_CANCELLED)
            ->sum('total_amount');

        // Siapkan data tren penjualan 7 hari terakhir (dalam satuan ribu Rp agar chart ringkas)
        $trendLabels = [];
        $trendValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = today()->subDays($i);
            $trendLabels[] = $day->translatedFormat('D');
            $daySum = (float) Sale::whereDate('sold_at', $day)
                ->where('payment_status', '!=', Sale::STATUS_CANCELLED)
                ->sum('total_amount');
            $trendValues[] = round($daySum / 1000, 1);
        }

        // Hitung komposisi jumlah item per jenis
        $bahanCount = Item::where('type', Item::TYPE_BAHAN)->count();
        $kemasanCount = Item::where('type', Item::TYPE_KEMASAN)->count();
        $asetCount = Item::where('type', Item::TYPE_ASET)->count();

        return view('dashboard', compact(
            'totalItems',
            'lowStockCount',
            'criticalStockItems',
            'criticalStockCount',
            'damageTodayCount',
            'todaySalesTotal',
            'trendLabels',
            'trendValues',
            'bahanCount',
            'kemasanCount',
            'asetCount'
        ));
    }
}