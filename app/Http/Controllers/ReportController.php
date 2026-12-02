<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $dateFrom = $request->input('date_from', now()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());
        $itemType = $request->input('type');

        $salesQuery = Sale::whereBetween('sold_at', ["{$dateFrom} 00:00:00", "{$dateTo} 23:59:59"])
            ->where('payment_status', Sale::STATUS_PAID);

        $salesTotal = (float) (clone $salesQuery)->sum('total_amount');
        $salesCount = (int) (clone $salesQuery)->count();
        $cashTotal = (float) (clone $salesQuery)->where('payment_method', Sale::PAYMENT_CASH)->sum('total_amount');
        $qrisTotal = (float) (clone $salesQuery)->where('payment_method', Sale::PAYMENT_QRIS)->sum('total_amount');

        $paymentBreakdown = [];
        foreach (Sale::PAYMENT_OPTIONS as $code => $label) {
            $methodQuery = (clone $salesQuery)->where('payment_method', $code);
            $paymentBreakdown[$code] = [
                'label' => $label,
                'trx_count' => (int) (clone $methodQuery)->count(),
                'amount' => (float) (clone $methodQuery)->sum('total_amount'),
            ];
        }

        $itemsQuery = Item::query();
        if (!empty($itemType) && array_key_exists($itemType, Item::TYPE_OPTIONS)) {
            $itemsQuery->where('type', $itemType);
        }
        $items = $itemsQuery->orderBy('type')->orderBy('name')->get();

        $lowStockItems = Item::whereColumn('stock', '<=', 'min_stock')->orderBy('name')->get();
        $recentMovements = StockMovement::with(['item', 'user'])
            ->whereBetween('occurred_at', ["{$dateFrom} 00:00:00", "{$dateTo} 23:59:59"])
            ->orderByDesc('occurred_at')
            ->limit(25)
            ->get();

        return view('reports.index', compact(
            'dateFrom',
            'dateTo',
            'itemType',
            'salesTotal',
            'salesCount',
            'cashTotal',
            'qrisTotal',
            'paymentBreakdown',
            'items',
            'lowStockItems',
            'recentMovements'
        ));
    }
}