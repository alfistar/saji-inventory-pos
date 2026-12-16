<?php

namespace App\Http\Controllers;

use App\Models\DailyClosing;
use App\Models\Item;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleActionLog;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Sale::with(['cashier', 'items', 'actionLogs']);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('reference_code', 'like', "%{$search}%")
                    ->orWhere('payment_proof', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ;
            });
        }

        if ($request->filled('channel') && array_key_exists($request->input('channel'), Sale::CHANNEL_OPTIONS)) {
            $query->where('channel', $request->input('channel'));
        }

        if ($request->filled('payment_method') && array_key_exists($request->input('payment_method'), Sale::PAYMENT_OPTIONS)) {
            $query->where('payment_method', $request->input('payment_method'));
        }

        if ($request->filled('payment_status') && array_key_exists($request->input('payment_status'), Sale::STATUS_OPTIONS)) {
            $query->where('payment_status', $request->input('payment_status'));
        }

        if ($request->filled('fulfillment_status') && array_key_exists($request->input('fulfillment_status'), Sale::FULFILLMENT_OPTIONS)) {
            $query->where('fulfillment_status', $request->input('fulfillment_status'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('sold_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('sold_at', '<=', $request->input('date_to'));
        }

        $sales = $query->orderByDesc('sold_at')->orderByDesc('id')->paginate(12)->withQueryString();

        return view('sales.index', [
            'sales' => $sales,
            'channelOptions' => Sale::CHANNEL_OPTIONS,
            'paymentOptions' => Sale::PAYMENT_OPTIONS,
            'statusOptions' => Sale::STATUS_OPTIONS,
        ]);
    }

    public function create(): View
    {
        $products = Product::with('compositions.item')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $categories = $products
            ->pluck('category')
            ->filter(fn ($cat) => filled($cat))
            ->unique()
            ->values();

        $productStockMeta = $products->mapWithKeys(function (Product $product) {
            return [
                $product->id => [
                    'available' => $product->isAvailableForSale(),
                    'max_portions' => (int) $product->maxAvailablePortions(),
                    'reason' => $product->unavailableReason(),
                ],
            ];
        });

        return view('sales.create', [
            'products' => $products,
            'categories' => $categories,
            'productStockMeta' => $productStockMeta,
            'channelOptions' => Sale::CHANNEL_OPTIONS,
            'paymentOptions' => Sale::PAYMENT_OPTIONS,
            'statusOptions' => Sale::STATUS_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'channel' => ['required', 'string', Rule::in(array_keys(Sale::CHANNEL_OPTIONS))],
            'reference_code' => ['nullable', 'string', 'max:80'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'payment_method' => ['required', 'string', Rule::in(array_keys(Sale::PAYMENT_OPTIONS))],
            'payment_proof' => ['nullable', 'string', 'max:120'],
            'payment_status' => ['required', 'string', Rule::in(array_keys(Sale::STATUS_OPTIONS))],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'sold_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.product_id' => ['nullable', 'integer', Rule::exists('products', 'id')],
            'lines.*.quantity' => ['nullable', 'integer', 'min:1'],
            'lines.*.notes' => ['nullable', 'string', 'max:200'],
        ]);

        $selectedLines = collect($validated['lines'])
            ->filter(fn ($line) => !empty($line['product_id']) && !empty($line['quantity']) && (int) $line['quantity'] > 0)
            ->values();

        if ($selectedLines->isEmpty()) {
            throw ValidationException::withMessages([
                'lines' => 'Pilih minimal 1 produk/menu beserta jumlah porsi.',
            ]);
        }

        $sale = DB::transaction(function () use ($validated, $selectedLines, $request) {
            $productIds = $selectedLines->pluck('product_id')->unique()->values();
            $products = Product::with('compositions.item')->whereIn('id', $productIds)->get()->keyBy('id');

            $requiredMaterials = [];
            $subtotalAmount = 0.0;
            $detailRows = [];

            foreach ($selectedLines as $line) {
                /** @var Product $product */
                $product = $products->get((int) $line['product_id']);
                $qty = (int) $line['quantity'];

                if (!$product || !$product->isAvailableForSale()) {
                    $reason = $product?->unavailableReason() ?? 'Menu tidak tersedia';
                    throw ValidationException::withMessages([
                        'lines' => "Menu " . ($product->name ?? 'terpilih') . " habis / belum bisa dijual: {$reason}.",
                    ]);
                }

                if ($qty > $product->maxAvailablePortions()) {
                    throw ValidationException::withMessages([
                        'lines' => "Jumlah {$product->name} ({$qty}) melebihi batas stok bahan tersedia (" . $product->maxAvailablePortions() . " porsi).",
                    ]);
                }

                $unitPrice = (float) $product->price;
                $subtotal = round($unitPrice * $qty, 2);
                $subtotalAmount += $subtotal;

                $baseName = $product->displayNameForChannel($validated['channel']);
                $lineNote = trim((string) ($line['notes'] ?? ''));
                $displayName = $lineNote !== '' ? "{$baseName} [Catatan: {$lineNote}]" : $baseName;

                $detailRows[] = [
                    'product' => $product,
                    'display_name' => $displayName,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ];

                foreach ($product->compositions as $comp) {
                    if ($comp->item?->is_reusable) {
                        continue;
                    }
                    $itemId = (int) $comp->item_id;
                    $needed = round((float) $comp->quantity_used * $qty, 2);
                    $requiredMaterials[$itemId] = round(($requiredMaterials[$itemId] ?? 0) + $needed, 2);
                }
            }

            $discountAmount = round(max(0, (float) ($validated['discount_amount'] ?? 0)), 2);
            $totalAmount = round(max(0, $subtotalAmount - $discountAmount), 2);
            $status = $validated['payment_status'];

            if ($status === Sale::STATUS_PAID) {
                $paidAmount = $validated['payment_method'] === Sale::PAYMENT_CASH
                    ? round((float) ($validated['paid_amount'] ?? $totalAmount), 2)
                    : $totalAmount;

                if ($validated['payment_method'] === Sale::PAYMENT_CASH && $paidAmount < $totalAmount) {
                    throw ValidationException::withMessages([
                        'paid_amount' => 'Nominal bayar cash kurang dari total tagihan.',
                    ]);
                }

                $changeAmount = $validated['payment_method'] === Sale::PAYMENT_CASH
                    ? round(max(0, $paidAmount - $totalAmount), 2)
                    : 0.0;
            } else {
                $paidAmount = round((float) ($validated['paid_amount'] ?? 0), 2);
                $changeAmount = 0.0;
            }

            if ($status !== Sale::STATUS_CANCELLED && !empty($requiredMaterials)) {
                $lockedItems = Item::whereIn('id', array_keys($requiredMaterials))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($requiredMaterials as $itemId => $neededQty) {
                    $item = $lockedItems->get($itemId);
                    if (!$item) {
                        continue;
                    }
                    $before = (float) $item->stock;
                    if ($before < $neededQty) {
                        throw ValidationException::withMessages([
                            'lines' => "Stok {$item->name} tidak cukup (butuh {$neededQty} {$item->unit}, sisa {$before} {$item->unit}).",
                        ]);
                    }
                }
            }

            $invoiceNumber = 'INV-' . now()->format('Ymd-His') . '-' . random_int(100, 999);
            $proofNumber = !empty($validated['payment_proof'])
                ? trim($validated['payment_proof'])
                : strtoupper($validated['payment_method']) . '-' . now()->format('His') . '-' . random_int(100, 999);

            $sale = Sale::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => $request->user()?->id,
                'customer_name' => !empty($validated['customer_name']) ? trim($validated['customer_name']) : null,
                'channel' => $validated['channel'],
                'reference_code' => $validated['reference_code'] ?? null,
                'payment_method' => $validated['payment_method'],
                'payment_proof' => $proofNumber,
                'payment_status' => $status,
                'total_amount' => $totalAmount,
                'discount_amount' => $discountAmount,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'notes' => $validated['notes'] ?? null,
                'sold_at' => !empty($validated['sold_at']) ? $validated['sold_at'] : now(),
            ]);

            foreach ($detailRows as $row) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'item_id' => null,
                    'item_name' => $row['display_name'],
                    'unit' => 'porsi',
                    'quantity' => $row['quantity'],
                    'unit_price' => $row['unit_price'],
                    'subtotal' => $row['subtotal'],
                ]);
            }

            if ($status !== Sale::STATUS_CANCELLED && !empty($requiredMaterials)) {
                $lockedItems = Item::whereIn('id', array_keys($requiredMaterials))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($requiredMaterials as $itemId => $neededQty) {
                    $item = $lockedItems->get($itemId);
                    if (!$item) {
                        continue;
                    }
                    $before = round((float) $item->stock, 2);
                    $after = round($before - $neededQty, 2);
                    $item->update(['stock' => $after]);

                    StockMovement::create([
                        'item_id' => $item->id,
                        'user_id' => $request->user()?->id,
                        'type' => StockMovement::TYPE_USAGE,
                        'quantity' => $neededQty,
                        'stock_before' => $before,
                        'stock_after' => $after,
                        'notes' => "Penjualan nota {$invoiceNumber} (Bukti: {$proofNumber})",
                        'occurred_at' => $sale->sold_at,
                    ]);
                }
            }

            return $sale;
        });

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', "Transaksi {$sale->invoice_number} berhasil disimpan & stok bahan diperbarui.");
    }

    public function show(Sale $sale): View
    {
        $sale->load(['cashier', 'items', 'actionLogs.user']);

        return view('sales.show', [
            'sale' => $sale,
            'statusOptions' => Sale::STATUS_OPTIONS,
            'paymentOptions' => Sale::PAYMENT_OPTIONS,
        ]);
    }

    public function updatePaymentStatus(Request $request, Sale $sale): RedirectResponse
    {
        $validated = $request->validate([
            'action_type' => ['nullable', 'string', Rule::in(['status', 'void', 'refund', 'compensation', 'method_correction'])],
            'payment_status' => ['required', 'string', Rule::in(array_keys(Sale::STATUS_OPTIONS))],
            'payment_method' => ['nullable', 'string', Rule::in(array_keys(Sale::PAYMENT_OPTIONS))],
            'payment_proof' => ['nullable', 'string', 'max:120'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'action_amount' => ['nullable', 'numeric', 'min:0'],
            'reason' => ['nullable', 'string', 'max:300'],
        ]);

        DB::transaction(function () use ($validated, $sale, $request) {
            $previousStatus = $sale->payment_status;
            $status = $validated['payment_status'];
            $total = (float) $sale->total_amount;

            $paid = $status === Sale::STATUS_PAID
                ? max($total, (float) ($validated['paid_amount'] ?? $sale->paid_amount))
                : (float) ($validated['paid_amount'] ?? $sale->paid_amount);

            $change = ($status === Sale::STATUS_PAID && $sale->payment_method === Sale::PAYMENT_CASH)
                ? round(max(0, $paid - $total), 2)
                : 0.0;

            $sale->update([
                'payment_status' => $status,
                'payment_method' => $validated['payment_method'] ?? $sale->payment_method,
                'payment_proof' => !empty($validated['payment_proof']) ? trim($validated['payment_proof']) : $sale->payment_proof,
                'paid_amount' => round($paid, 2),
                'change_amount' => $change,
            ]);

            // Kembalikan stok jika sebelumnya tidak dibatalkan lalu sekarang di-VOID/cancelled
            if ($previousStatus !== Sale::STATUS_CANCELLED && $status === Sale::STATUS_CANCELLED) {
                $this->restoreRecipeStock($sale, $request->user()?->id);
            }

            $actionName = $validated['action_type'] ?? ($status === Sale::STATUS_CANCELLED ? 'void' : 'status_update');

            SaleActionLog::create([
                'sale_id' => $sale->id,
                'user_id' => $request->user()?->id,
                'action' => $actionName,
                'amount' => round((float) ($validated['action_amount'] ?? 0), 2),
                'proof_code' => $validated['payment_proof'] ?? $sale->payment_proof,
                'reason' => $validated['reason'] ?? "Update status ke {$status}",
                'acted_at' => now(),
            ]);
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Status / bukti transaksi diperbarui & dicatat di log.');
    }

    public function updateFulfillmentStatus(Request $request, Sale $sale): RedirectResponse
    {
        $role = $request->user()?->role;
        if (!in_array($role, ['kasir', 'staff_kitchen', 'supervisor', 'owner'], true)) {
            abort(403, 'Anda tidak memiliki akses mengubah status pesanan.');
        }

        $validated = $request->validate([
            'fulfillment_status' => ['required', 'string', Rule::in(array_keys(Sale::FULFILLMENT_OPTIONS))],
        ]);

        $sale->update([
            'fulfillment_status' => $validated['fulfillment_status'],
            'fulfillment_updated_at' => now(),
        ]);

        $label = Sale::FULFILLMENT_OPTIONS[$validated['fulfillment_status']] ?? $validated['fulfillment_status'];

        return back()->with('success', "Status pesanan {$sale->invoice_number} diubah menjadi {$label}.");
    }

    public function dailyReport(Request $request): View
    {
        $date = $request->input('date', now()->toDateString());
        $user = $request->user();

        $baseQuery = Sale::with(['cashier', 'items'])
            ->whereDate('sold_at', $date);

        if ($user && $user->role === 'kasir') {
            $baseQuery->where('user_id', $user->id);
        }

        $sales = (clone $baseQuery)
            ->orderByDesc('sold_at')
            ->orderByDesc('id')
            ->get();

        $paidSales = $sales->where('payment_status', Sale::STATUS_PAID);

        $summary = [
            'total_transactions' => $sales->count(),
            'paid_transactions' => $paidSales->count(),
            'unpaid_transactions' => $sales->where('payment_status', Sale::STATUS_UNPAID)->count(),
            'cancelled_transactions' => $sales->where('payment_status', Sale::STATUS_CANCELLED)->count(),
            'gross_sales' => (float) $paidSales->sum('total_amount'),
            'discount_total' => (float) $paidSales->sum('discount_amount'),
            'cash_total' => (float) $paidSales->where('payment_method', Sale::PAYMENT_CASH)->sum('total_amount'),
            'non_cash_total' => (float) $paidSales->where('payment_method', '!=', Sale::PAYMENT_CASH)->sum('total_amount'),
        ];

        $paymentBreakdown = [];
        foreach (Sale::PAYMENT_OPTIONS as $code => $label) {
            $rows = $paidSales->where('payment_method', $code);
            $paymentBreakdown[$code] = [
                'label' => $label,
                'count' => $rows->count(),
                'amount' => (float) $rows->sum('total_amount'),
            ];
        }

        $closingQuery = DailyClosing::with('cashier')
            ->whereDate('closing_date', $date);

        if ($user && $user->role === 'kasir') {
            $closingQuery->where('user_id', $user->id);
        }

        $closing = $closingQuery->latest('closed_at')->first();

        return view('sales.daily-report', [
            'date' => $date,
            'sales' => $sales,
            'summary' => $summary,
            'paymentBreakdown' => $paymentBreakdown,
            'closing' => $closing,
        ]);
    }

    public function closeDay(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'physical_cash' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $user = $request->user();
        $date = $validated['date'];

        $salesQuery = Sale::whereDate('sold_at', $date);
        if ($user && $user->role === 'kasir') {
            $salesQuery->where('user_id', $user->id);
        }

        $sales = $salesQuery->get();
        $paidSales = $sales->where('payment_status', Sale::STATUS_PAID);

        $paidCount = $paidSales->count();
        $unpaidCount = $sales->where('payment_status', Sale::STATUS_UNPAID)->count();
        $cancelledCount = $sales->where('payment_status', Sale::STATUS_CANCELLED)->count();
        $grossSales = round((float) $paidSales->sum('total_amount'), 2);
        $cashTotal = round((float) $paidSales->where('payment_method', Sale::PAYMENT_CASH)->sum('total_amount'), 2);
        $nonCashTotal = round((float) $paidSales->where('payment_method', '!=', Sale::PAYMENT_CASH)->sum('total_amount'), 2);

        $physicalCash = isset($validated['physical_cash']) && $validated['physical_cash'] !== null
            ? round((float) $validated['physical_cash'], 2)
            : null;
        $cashDiff = $physicalCash !== null
            ? round($physicalCash - $cashTotal, 2)
            : null;

        DailyClosing::updateOrCreate(
            [
                'closing_date' => $date,
                'user_id' => $user->id,
            ],
            [
                'paid_transactions' => $paidCount,
                'unpaid_transactions' => $unpaidCount,
                'cancelled_transactions' => $cancelledCount,
                'gross_sales' => $grossSales,
                'cash_total' => $cashTotal,
                'non_cash_total' => $nonCashTotal,
                'physical_cash' => $physicalCash,
                'cash_diff' => $cashDiff,
                'notes' => $validated['notes'] ?? null,
                'closed_at' => now(),
            ]
        );

        return redirect()
            ->route('sales.daily-report', ['date' => $date])
            ->with('success', 'Tutup toko berhasil disimpan dan diteruskan ke Laporan Owner & Supervisor.');
    }

    private function restoreRecipeStock(Sale $sale, ?int $userId): void
    {
        $sale->load('items');
        $allProducts = Product::with('compositions')->get();

        foreach ($sale->items as $saleItem) {
            $product = $allProducts->first(function ($prod) use ($saleItem) {
                return $prod->name === $saleItem->item_name
                    || (!empty($prod->online_name) && $prod->online_name === $saleItem->item_name);
            });

            if (!$product) {
                continue;
            }

            foreach ($product->compositions as $comp) {
                $item = Item::lockForUpdate()->find($comp->item_id);
                if (!$item || $item->is_reusable) {
                    continue;
                }

                $restoreQty = round((float) $comp->quantity_used * (float) $saleItem->quantity, 2);
                $before = round((float) $item->stock, 2);
                $after = round($before + $restoreQty, 2);
                $item->update(['stock' => $after]);

                StockMovement::create([
                    'item_id' => $item->id,
                    'user_id' => $userId,
                    'type' => StockMovement::TYPE_IN,
                    'quantity' => $restoreQty,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'notes' => "Void/Batal nota {$sale->invoice_number} (pengembalian stok resep)",
                    'occurred_at' => now(),
                ]);
            }
        }
    }
}