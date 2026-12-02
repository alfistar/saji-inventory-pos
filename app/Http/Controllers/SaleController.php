<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Sale::with(['cashier', 'items']);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where('invoice_number', 'like', "%{$search}%");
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
        // Ambil produk aktif beserta komposisi bahan/kemasannya
        $products = Product::with('compositions.item')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('sales.create', [
            'products' => $products,
            'channelOptions' => Sale::CHANNEL_OPTIONS,
            'paymentOptions' => Sale::PAYMENT_OPTIONS,
            'statusOptions' => Sale::STATUS_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'channel' => ['required', 'string', Rule::in(array_keys(Sale::CHANNEL_OPTIONS))],
            'payment_method' => ['required', 'string', Rule::in(array_keys(Sale::PAYMENT_OPTIONS))],
            'payment_status' => ['required', 'string', Rule::in(array_keys(Sale::STATUS_OPTIONS))],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'sold_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.product_id' => ['nullable', 'integer', Rule::exists('products', 'id')],
            'lines.*.quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        // Saring baris pesanan yang dipilih produk & qty-nya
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

            // Akumulasi kebutuhan stok bahan baku / kemasan dari seluruh item terjual
            $requiredMaterials = [];
            $totalAmount = 0.0;
            $detailRows = [];

            foreach ($selectedLines as $line) {
                /** @var Product $product */
                $product = $products->get((int) $line['product_id']);
                $qty = (int) $line['quantity'];
                $unitPrice = (float) $product->price;
                $subtotal = round($unitPrice * $qty, 2);
                $totalAmount += $subtotal;

                $detailRows[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ];

                foreach ($product->compositions as $comp) {
                    $itemId = (int) $comp->item_id;
                    $needed = round((float) $comp->quantity_used * $qty, 2);
                    $requiredMaterials[$itemId] = round(($requiredMaterials[$itemId] ?? 0) + $needed, 2);
                }
            }

            $totalAmount = round($totalAmount, 2);
            $status = $validated['payment_status'];

            // Hitung nominal bayar & kembalian
            if ($status === Sale::STATUS_PAID) {
                $paidAmount = $validated['payment_method'] === Sale::PAYMENT_QRIS
                    ? $totalAmount
                    : round((float) ($validated['paid_amount'] ?? $totalAmount), 2);

                if ($validated['payment_method'] === Sale::PAYMENT_CASH && $paidAmount < $totalAmount) {
                    throw ValidationException::withMessages([
                        'paid_amount' => 'Nominal bayar cash kurang dari total tagihan.',
                    ]);
                }

                $changeAmount = round(max(0, $paidAmount - $totalAmount), 2);
            } else {
                $paidAmount = round((float) ($validated['paid_amount'] ?? 0), 2);
                $changeAmount = 0.0;
            }

            // Kunci & potong stok bahan/kemasan hanya jika transaksi tidak dibatalkan
            if ($status !== Sale::STATUS_CANCELLED && !empty($requiredMaterials)) {
                $lockedItems = Item::whereIn('id', array_keys($requiredMaterials))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($requiredMaterials as $itemId => $neededQty) {
                    /** @var Item|null $item */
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

            $sale = Sale::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => $request->user()?->id,
                'channel' => $validated['channel'],
                'payment_method' => $validated['payment_method'],
                'payment_status' => $status,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'notes' => $validated['notes'] ?? null,
                'sold_at' => !empty($validated['sold_at']) ? $validated['sold_at'] : now(),
            ]);

            foreach ($detailRows as $row) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'item_id' => null,
                    'item_name' => $row['product']->name,
                    'unit' => 'porsi',
                    'quantity' => $row['quantity'],
                    'unit_price' => $row['unit_price'],
                    'subtotal' => $row['subtotal'],
                ]);
            }

            // Potong stok bahan & catat mutasi bertipe usage
            if ($status !== Sale::STATUS_CANCELLED && !empty($requiredMaterials)) {
                $lockedItems = Item::whereIn('id', array_keys($requiredMaterials))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($requiredMaterials as $itemId => $neededQty) {
                    /** @var Item|null $item */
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
                        'notes' => "Penjualan nota {$invoiceNumber}",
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
        $sale->load(['cashier', 'items']);

        return view('sales.show', [
            'sale' => $sale,
            'statusOptions' => Sale::STATUS_OPTIONS,
        ]);
    }

    public function updatePaymentStatus(Request $request, Sale $sale): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => ['required', 'string', Rule::in(array_keys(Sale::STATUS_OPTIONS))],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $total = (float) $sale->total_amount;
        $status = $validated['payment_status'];
        $paid = $status === Sale::STATUS_PAID
            ? max($total, (float) ($validated['paid_amount'] ?? $sale->paid_amount))
            : (float) ($validated['paid_amount'] ?? $sale->paid_amount);
        $change = $status === Sale::STATUS_PAID ? round(max(0, $paid - $total), 2) : 0.0;

        $sale->update([
            'payment_status' => $status,
            'paid_amount' => round($paid, 2),
            'change_amount' => $change,
        ]);

        return redirect()->route('sales.show', $sale)->with('success', 'Status pembayaran nota diperbarui.');
    }
}