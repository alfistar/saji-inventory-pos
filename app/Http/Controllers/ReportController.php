<?php

namespace App\Http\Controllers;

use App\Models\DailyClosing;
// use App\Models\Damage;
use App\Models\Item;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $dateFrom = $request->input('date_from', now()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());
        $itemType = $request->input('type');

        $start = "{$dateFrom} 00:00:00";
        $end = "{$dateTo} 23:59:59";

        $allPeriodSales = Sale::whereBetween('sold_at', [$start, $end])->get();
        $paidSales = $allPeriodSales->where('payment_status', Sale::STATUS_PAID);
        $cancelledSales = $allPeriodSales->where('payment_status', Sale::STATUS_CANCELLED);

        $salesTotal = (float) $paidSales->sum('total_amount');
        $salesCount = (int) $paidSales->count();
        $discountTotal = (float) $paidSales->sum('discount_amount');
        $cancelledCount = (int) $cancelledSales->count();
        $cancelledTotal = (float) $cancelledSales->sum('total_amount');

        $cashTotal = (float) $paidSales->where('payment_method', Sale::PAYMENT_CASH)->sum('total_amount');
        $qrisTotal = (float) $paidSales->where('payment_method', Sale::PAYMENT_QRIS)->sum('total_amount');

        $paymentBreakdown = [];
        foreach (Sale::PAYMENT_OPTIONS as $code => $label) {
            $methodRows = $paidSales->where('payment_method', $code);
            $paymentBreakdown[$code] = [
                'label' => $label,
                'trx_count' => $methodRows->count(),
                'amount' => (float) $methodRows->sum('total_amount'),
            ];
        }

        $channelBreakdown = [];
        foreach (Sale::CHANNEL_OPTIONS as $code => $label) {
            $channelRows = $paidSales->where('channel', $code);
            $channelBreakdown[$code] = [
                'label' => $label,
                'trx_count' => $channelRows->count(),
                'amount' => (float) $channelRows->sum('total_amount'),
            ];
        }

        $itemsQuery = Item::query();
        if (!empty($itemType) && array_key_exists($itemType, Item::TYPE_OPTIONS)) {
            $itemsQuery->where('type', $itemType);
        }
        $items = $itemsQuery->orderBy('type')->orderBy('name')->get();

        $lowStockItems = Item::whereColumn('stock', '<=', 'min_stock')->orderBy('name')->get();

        $recentMovements = StockMovement::with(['item', 'user'])
            ->whereBetween('occurred_at', [$start, $end])
            ->orderByDesc('occurred_at')
            ->limit(30)
            ->get();

        // $damagesCount = Schema::hasTable('damages')
        //     ? Damage::whereBetween('created_at', [$start, $end])->count()
        //     : 0;

        $dailyClosings = DailyClosing::with('cashier')
            ->whereBetween('closing_date', [$dateFrom, $dateTo])
            ->orderByDesc('closing_date')
            ->orderByDesc('closed_at')
            ->get();

        // $damagesCount = 0;

        return view('reports.index', compact(
            'dateFrom',
            'dateTo',
            'itemType',
            'salesTotal',
            'salesCount',
            'discountTotal',
            'cancelledCount',
            'cancelledTotal',
            'cashTotal',
            'qrisTotal',
            'paymentBreakdown',
            'channelBreakdown',
            'items',
            'lowStockItems',
            'recentMovements',
            'dailyClosings',
            // 'damagesCount'
        ));
    }
}